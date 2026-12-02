import { createHash, randomBytes } from 'node:crypto';
import { z } from 'zod';
import { nativeApproval } from './bricks-import.mjs';
import { productPhotoReview, proposedBusinessGroup, proposedCatalogueDraft } from './client-interview.mjs';
import { claimInput, parse, StartError } from './projects.mjs';
import { createWordPressLink } from './wordpress-link.mjs';
import { siteUrl } from './site-network.mjs';

export const interviewNativeReturn = '/projects/setup-interview-return';
export const interviewTasks = {
  prefill: 'Use saved WordPress details',
  identity: 'Review business name and industry',
  contact: 'Review public contact details',
  story: 'Review your business description and audience',
  brand: 'Review your brand colours',
  address: 'Review your public address',
  'service-1': 'Review service 1', 'service-2': 'Review service 2', 'service-3': 'Review service 3',
  'product-1': 'Review product 1', 'product-2': 'Review product 2', 'product-3': 'Review product 3',
};
export const interviewNativeInput = claimInput.extend({
  projectRevision: z.number().int().positive(),
  interviewRevision: z.number().int().nonnegative(),
  task: z.enum(Object.keys(interviewTasks)),
});
const statePattern = /^[A-Za-z0-9_-]{43}$/;
const codePattern = /^kiwe_mcp_code_c_[a-f0-9]{32}\.[A-Za-z0-9_-]{43}$/;
const intentPattern = /^i_[a-f0-9]{32}$/;
const readScope = 'mcp.start.intake.read';
const writeScope = 'mcp.start.context';
const catalogueScope = 'mcp.start.intake.catalogue';
const saveOperation = 'mcp.start.intake.save';
const catalogueKind = (task) => /^(service|product)-[1-3]$/.exec(task)?.[1];
const nativeAreas = ['identity', 'contact', 'story'];
const authorizationLifetime = 10 * 60_000;
const grantLifetime = 15 * 60_000;
const opaque = () => randomBytes(32).toString('base64url');

const fields = z.record(z.string().regex(/^[a-z][a-zA-Z0-9.]{0,80}$/), z.union([z.string().max(1600), z.boolean(), z.number().int().nonnegative()]));
const snapshot = z.strictObject({
  schema: z.literal('kiwe.start-intake.v1'), website: z.url(), area: z.enum([...nativeAreas, 'brand']),
  expected: z.string().regex(/^[a-f0-9]{64}$/), store: z.boolean(), values: fields,
  status: z.literal('saved').optional(),
});
const draftReceipt = z.strictObject({
  schema: z.literal('kiwe.start-draft.v1'), website: z.url(), kind: z.enum(['service', 'product']),
  status: z.enum(['draft', 'planned', 'check_wordpress']), id: z.number().int().nonnegative(), name: z.string().min(1).max(200), nativeUrl: z.url(),
});
const unavailable = () => new StartError(409, 'native_interview_review', 'Open the current setup in WordPress and prepare the review again.');

function exactSite(url, origin) {
  return siteUrl(origin, url).href === new URL(origin).href;
}

function receipt(raw, origin, area) {
  if (typeof raw?.resultJson !== 'string' || Buffer.byteLength(raw.resultJson) > 6000) throw unavailable();
  const value = parse(snapshot, JSON.parse(raw.resultJson));
  if (value.area !== area || !exactSite(value.website, origin)) throw unavailable();
  return value;
}

function readIntent(value, operation, expectedId) {
  if (!intentPattern.test(value?.id ?? '') || value.operation !== operation || (expectedId && value.id !== expectedId)
      || value.approvalRequired !== true || typeof value.approved !== 'boolean') throw unavailable();
  return value;
}

function draftResult(raw, attempt) {
  if (typeof raw?.resultJson !== 'string' || Buffer.byteLength(raw.resultJson) > 6000) throw unavailable();
  const result = parse(draftReceipt, JSON.parse(raw.resultJson));
  const origin = attempt.connection.origin;
  const target = siteUrl(origin, result.nativeUrl);
  if (!exactSite(result.website, origin) || result.kind !== attempt.kind || result.name !== attempt.values.name
      || !target.pathname.startsWith('/wp-admin/') || (result.status === 'draft' && !result.id)
      || (result.status === 'planned' && (result.kind !== 'service' || result.id))) throw unavailable();
  return { status: result.status === 'check_wordpress' ? 'check_wordpress' : 'saved',
    draftId: result.id, nativeStatus: result.status, nativeUrl: target.href };
}

export function createInterviewNative(projects, startOrigin, wordpress = createWordPressLink(), now = Date.now) {
  const active = new Map();
  const pending = new Map();
  const working = new Set();

  function target(accountId, input) {
    const state = projects.readClientInterview(accountId, { projectId: input.projectId });
    if (!state.project.site || state.project.domainMove?.status === 'activating') {
      throw new StartError(409, 'native_site_required', 'Connect your WordPress website before reviewing its setup.');
    }
    if (input.projectRevision !== undefined && (state.project.revision !== input.projectRevision || state.revision !== input.interviewRevision)) {
      throw new StartError(409, 'interview_changed', 'The interview changed. Open the current answers and prepare a fresh review.');
    }
    return state;
  }

  const call = (attempt, name, args) => wordpress.call(attempt.connection, attempt.token, 'kiwe-mcp-' + name, args);

  async function expire(projectId, attempt) {
    active.delete(projectId);
    pending.delete(attempt.state);
    if (attempt.token) await wordpress.revoke(attempt.connection, attempt.token);
  }

  function current(projectId, state) {
    const attempt = active.get(projectId);
    return attempt && attempt.expiresAt > now() && attempt.projectRevision === state.project.revision
      && attempt.interviewRevision === state.revision && attempt.connection.origin === state.project.site.url ? attempt : null;
  }

  async function exclusive(projectId, action) {
    if (working.has(projectId)) throw new StartError(409, 'native_interview_busy', 'This review is finishing. Open the current setup in a moment.');
    working.add(projectId);
    try { return await action(); } finally { working.delete(projectId); }
  }

  function view(accountId, projectId) {
    const state = target(accountId, { projectId });
    const attempt = current(projectId, state);
    const receipts = projects.clientInterviewReceipts(accountId, projectId);
    const tasks = Object.entries(interviewTasks).map(([task, label]) => {
      const kind = catalogueKind(task);
      const proposed = kind ? proposedCatalogueDraft(state, task) ?? {} : proposedBusinessGroup(state, task);
      const receipt = receipts[task] ?? null;
      const photography = kind === 'product' ? productPhotoReview(state, task, receipt) : null;
      return { task, label, kind, proposed, applicable: task === 'prefill' || Object.keys(proposed).length > 0,
        receipt, ...(photography ? { photography } : {}) };
    });
    return {
      projectId, projectRevision: state.project.revision, interviewRevision: state.revision,
      website: state.project.site.url, reviewUrl: startOrigin + '/projects/' + projectId + '/setup-interview/native',
      tasks, attempt: attempt ? { task: attempt.task, approvalUrl: attempt.approvalUrl ?? null,
        authorizationUrl: attempt.token ? null : attempt.connection.authorizationUrl } : null,
    };
  }

  return {
    view,

    async begin(accountId, input) {
      const details = parse(interviewNativeInput, input);
      target(accountId, details);
      return exclusive(details.projectId, async () => {
        const state = target(accountId, details);
        if (catalogueKind(details.task) && projects.clientInterviewReceipts(accountId, details.projectId)[details.task]?.status === 'saved') {
          return view(accountId, details.projectId);
        }
        const existing = current(details.projectId, state);
        if (existing) {
          if (existing.task !== details.task) throw new StartError(409, 'native_interview_open', 'Finish or close the current WordPress review before opening another.');
          return view(accountId, details.projectId);
        }
        for (const [projectId, attempt] of active) {
          if (projectId === details.projectId || (!working.has(projectId) && attempt.expiresAt <= now())) {
            await expire(projectId, attempt);
          }
        }
        const kind = catalogueKind(details.task);
        const changes = kind ? proposedCatalogueDraft(state, details.task) : proposedBusinessGroup(state, details.task);
        if (details.task !== 'prefill' && (!changes || !Object.keys(changes).length)) {
          throw new StartError(409, 'native_interview_empty', 'Answer the questions in this section before preparing changes.');
        }
        const website = state.project.site.url;
        const scope = kind ? catalogueScope : details.task === 'prefill' ? readScope : writeScope;
        const operation = kind ? catalogueScope + '.' + kind : saveOperation;
        const nonce = opaque();
        const connection = await wordpress.begin(new URL(website).hostname, startOrigin + interviewNativeReturn, nonce,
          opaque(), scope, kind ? 'Kiwe Start catalogue drafts' : details.task === 'prefill' ? 'Kiwe Start read saved business details' : 'Kiwe Start public business review');
        if (connection.origin !== website || new URL(connection.issuer).href !== new URL(website).href) throw unavailable();
        siteUrl(website, connection.authorizationUrl);
        target(accountId, details);
        const attempt = { ...details, changes, kind, operation, requested: opaque(), connection, accountId, state: nonce, scope, expiresAt: now() + authorizationLifetime };
        active.set(details.projectId, attempt);
        pending.set(nonce, attempt);
        return view(accountId, details.projectId);
      });
    },

    async close(accountId, input) {
      const details = parse(interviewNativeInput, input);
      return exclusive(details.projectId, async () => {
        const state = target(accountId, details);
        const attempt = current(details.projectId, state);
        if (attempt?.task === details.task) await expire(details.projectId, attempt);
        return view(accountId, details.projectId);
      });
    },

    async complete(accountId, { state, iss, code, error }) {
      const attempt = statePattern.test(state ?? '') ? pending.get(state) : null;
      if (!attempt || attempt.accountId !== accountId || attempt.expiresAt <= now() || attempt.connection.issuer !== iss) throw unavailable();
      return exclusive(attempt.projectId, async () => {
        if (pending.get(state) !== attempt) throw unavailable();
        pending.delete(state);
        const { projectId, connection } = attempt;
        try {
          if (error || !codePattern.test(code ?? '')) throw unavailable();
          target(accountId, attempt);
          const auth = await wordpress.exchange(connection, code, attempt.scope);
          attempt.token = auth.token;
          const ttl = Math.min(grantLifetime, Number(auth.expiresIn) * 1000);
          if (!Number.isFinite(ttl) || ttl <= 0) throw unavailable();
          attempt.expiresAt = now() + ttl;
          const origin = connection.origin;
          if (attempt.task === 'prefill') {
            const details = {};
            for (const area of nativeAreas) {
              const data = receipt(await call(attempt, 'read', {
                operation: readScope, arguments: { area },
              }), origin, area);
              Object.assign(details, data.values);
            }
            const imported = projects.importClientInterviewDetails(accountId, attempt, origin, details);
            await expire(projectId, attempt);
            return { projectId, imported };
          }
          const area = attempt.task === 'address' ? 'contact' : attempt.task;
          const argumentsForReview = attempt.kind
            ? { key: createHash('sha256').update(projectId + ':' + attempt.task).digest('hex'), ...attempt.changes }
            : { area, fieldsJson: JSON.stringify(attempt.changes) };
          const plan = readIntent(await call(attempt, 'prepare-change', {
            operation: attempt.operation, requestId: attempt.requested, arguments: argumentsForReview,
          }), attempt.operation);
          if (plan.state !== 'prepared' || plan.approved) throw unavailable();
          const exactValues = attempt.kind
            ? parse(z.object({ name: z.string().min(1).max(200) }), JSON.parse(plan.after))
            : parse(fields, JSON.parse(plan.after));
          if (!attempt.kind && (Object.keys(exactValues).length !== Object.keys(attempt.changes).length
              || Object.keys(exactValues).some(key => !Object.hasOwn(attempt.changes, key) || typeof exactValues[key] !== typeof attempt.changes[key]))) throw unavailable();
          if (area === 'brand' && Object.entries(attempt.changes).some(([key, value]) => exactValues[key] !== value)) throw unavailable();
          attempt.intent = plan.id;
          attempt.values = exactValues;
          attempt.approvalUrl = nativeApproval(plan.approvalUrl, origin, plan.id);
          target(accountId, attempt);
          return { projectId, imported: null };
        } catch (cause) {
          await expire(projectId, attempt);
          if (cause instanceof StartError) throw cause;
          throw unavailable();
        }
      });
    },

    async finish(accountId, input) {
      const details = parse(interviewNativeInput, input);
      const state = target(accountId, details);
      return exclusive(details.projectId, async () => {
        const attempt = current(details.projectId, state);
        if (!attempt?.token || !attempt.intent || attempt.task !== details.task) {
          if (projects.clientInterviewReceipts(accountId, details.projectId)[details.task]) return view(accountId, details.projectId);
          throw unavailable();
        }
        const args = { intent: attempt.intent };
        let value = readIntent(await call(attempt, 'change-status', args), attempt.operation, attempt.intent);
        if (value.state === 'prepared' && value.approved) {
          target(accountId, details);
          try {
            value = readIntent(await call(attempt, 'apply-change', args), attempt.operation, attempt.intent);
          } catch {
            throw new StartError(409, 'native_interview_check_again', 'WordPress did not return a receipt. Check this same review again.');
          }
        }
        if (value.state === 'prepared') return view(accountId, details.projectId);
        let result;
        if (value.state === 'complete' && value.approved && attempt.kind) {
          result = draftResult(value.result, attempt);
        } else if (value.state === 'complete' && value.approved) {
          const area = attempt.task === 'address' ? 'contact' : attempt.task;
          const actual = receipt(value.result, attempt.connection.origin, area);
          if (actual.status !== 'saved' || Object.keys(actual.values).length !== Object.keys(attempt.values).length
              || Object.entries(attempt.values).some(([key, expected]) => actual.values[key] !== expected)) throw unavailable();
          result = { status: 'saved', fields: Object.keys(actual.values) };
        } else if (value.state === 'cancelled') {
          result = { status: 'cancelled' };
        } else if (['failed', 'needs-review'].includes(value.state) || (value.state === 'running' && value.interrupted === true)) {
          result = { status: 'check_wordpress' };
        } else if (value.state === 'running') {
          return view(accountId, details.projectId);
        } else throw unavailable();
        try { projects.saveClientInterviewReceipt(accountId, details, result); }
        finally { await expire(details.projectId, attempt); }
        return view(accountId, details.projectId);
      });
    },
  };
}
