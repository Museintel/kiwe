import assert from 'node:assert/strict';
import test from 'node:test';
import { cookie, fixture, purchase } from './fixture.mjs';

const code = 'kiwe_mcp_code_c_' + '1'.repeat(32) + '.' + 'Z'.repeat(43);
const token = 'isolated-native-intake-token';
const intentId = 'i_' + '7'.repeat(32);
const operation = 'mcp.start.intake.save';
const call = (client, tool, args) => client.callTool({ name: 'kiwe_start_' + tool, arguments: args });
const callback = (path, browser) => {
  const url = new URL(browser);
  return path + '?' + new URLSearchParams({ state: url.searchParams.get('state'), iss: url.origin, code });
};

function nativeSite() {
  const fields = {
    identity: { siteName: 'Saved bakery', logoId: 23 },
    story: { 'identity.description': 'Bread baked in our studio', 'audience.primary': 'Local families',
      'seo.searchIntent': 'Fresh bread near me' },
    brand: { 'brand.colors.brand': '#5e281b', 'brand.colors.accent': '#83754e' },
    contact: { 'contact.phone': '+911111122222', 'contact.email': 'public@example.test',
      'contact.whatsappSameAsPhone': true, 'contact.whatsapp': '+911111122222' },
  };
  let status = 'prepared';
  let approved = false;
  let plan;
  let currentOperation = operation;
  let scopes = [];
  let writes = 0;
  let revokes = 0;
  let loseResponse = false;
  const receipt = (origin, area, values, saved = false) => ({
    resultJson: JSON.stringify({ schema: 'kiwe.start-intake.v1', website: origin + '/', area,
      expected: 'a'.repeat(64), store: false, values, ...(saved ? { status: 'saved' } : {}) }),
  });
  return {
    fields, scopes, writes: () => writes, revokes: () => revokes,
    approve() { approved = true; },
    cancel() { status = 'cancelled'; },
    interrupt() { loseResponse = true; },
    async begin(domain, redirect, state, verifier, scope) {
      const origin = 'https://' + domain;
      if (scope) scopes.push(scope);
      return { origin, issuer: origin, redirect, authorizationUrl: origin + '/authorize?state=' + state };
    },
    async verify(connection, confirmation) {
      assert.equal(confirmation, code);
      return { url: connection.origin, coreVersion: '8.0.0-rc.518', wordpressVersion: '7.1.5' };
    },
    async exchange(connection, confirmation, scope) {
      assert.equal(confirmation, code);
      assert.equal(new URL(connection.redirect).pathname, '/projects/setup-interview-return');
      assert.ok(['mcp.start.intake.read', 'mcp.start.context', 'mcp.start.intake.catalogue'].includes(scope));
      return { token, expiresIn: 900 };
    },
    async call(connection, grant, name, args) {
      assert.equal(grant, token);
      if (name === 'kiwe-mcp-read') {
        assert.equal(args.operation, 'mcp.start.intake.read');
        return receipt(connection.origin, args.arguments.area, fields[args.arguments.area]);
      }
      if (name === 'kiwe-mcp-prepare-change') {
        currentOperation = args.operation;
        assert.match(args.requestId, /^[A-Za-z0-9_-]{43}$/);
        status = 'prepared';
        approved = false;
        if (currentOperation === operation) {
          plan = { area: args.arguments.area, values: JSON.parse(args.arguments.fieldsJson) };
        } else {
          assert.match(currentOperation, /^mcp\.start\.intake\.catalogue\.(product|service)$/);
          assert.match(args.arguments.key, /^[a-f0-9]{64}$/);
          plan = { kind: currentOperation.split('.').at(-1), values: args.arguments };
        }
        return { id: intentId, operation: currentOperation, state: status, approved, approvalRequired: true, after: JSON.stringify(plan.values),
          approvalUrl: connection.origin + '/wp-admin/admin-post.php?action=kiwe_mcp_change_review&intent=' + intentId };
      }
      assert.deepEqual(args, { intent: intentId });
      if (name === 'kiwe-mcp-apply-change') {
        assert.equal(approved, true);
        assert.equal(status, 'prepared');
        if (plan.area) Object.assign(fields[plan.area], plan.values);
        writes++;
        status = 'complete';
        if (loseResponse) throw new Error('The test dropped the applied response');
      } else assert.equal(name, 'kiwe-mcp-change-status');
      let result = null;
      if (status === 'complete') {
        result = plan.kind ? { resultJson: JSON.stringify({
          schema: 'kiwe.start-draft.v1', website: connection.origin, kind: plan.kind, status: 'draft',
          name: plan.values.name, id: 17, nativeUrl: connection.origin + '/wp-admin/post.php?post=17&action=edit',
        }) } : receipt(connection.origin, plan.area, plan.values, true);
      }
      return { id: intentId, operation: currentOperation, state: status, approved, approvalRequired: true, result };
    },
    async revoke(connection, grant) { assert.equal(grant, token); revokes++; },
  };
}

async function connect(t) {
  const native = nativeSite();
  const f = await fixture(t, { wordpressLink: native, intakeWordPress: native });
  const { projectId } = f.seedLegacyPurchase(purchase('native-intake'));
  f.seedLegacyPurchase(purchase('other-project', { accountId: 'buyer-two' }));
  const session = cookie(await f.redeem(await f.ticket('native-intake', 'buyer-one')));
  const otherSession = cookie(await f.redeem(await f.ticket('other-project', 'buyer-two')));
  const base = '/projects/' + projectId;
  const location = base + '/setup-interview/native';
  const browser = (url, owner = session) => f.request(url, { headers: { Cookie: owner } });
  const owner = await f.connect('buyer-one');
  const other = await f.connect('buyer-two');
  assert.equal((await f.form(base + '/domain', { domain: 'bakery.example.test', hosting: 'existing', revision: 1 }, { cookie: session })).status, 303);
  const open = await call(owner, 'connect_site', { projectId, revision: 2 });
  assert.equal((await browser(callback('/projects/site-return', open.structuredContent.authorizationUrl))).status, 303);
  const read = async () => (await call(owner, 'interview_wordpress', { projectId })).structuredContent;
  const modify = async (questionId, answer) => {
    const view = await read();
    const result = await call(owner, 'answer_client_interview', {
      projectId, projectRevision: view.projectRevision, interviewRevision: view.interviewRevision, questionId, answer,
    });
    assert.equal(result.isError, undefined, result.content[0].text);
  };
  const openReview = async (task) => {
    const { projectRevision, interviewRevision } = await read();
    const result = await f.form(location, { action: 'begin', task, projectRevision, interviewRevision }, { cookie: session });
    assert.equal(result.status, 303, await result.clone().text());
    const view = await read();
    const url = callback('/projects/setup-interview-return', view.attempt.authorizationUrl);
    return { view, url, input: { projectId, projectRevision, interviewRevision, task } };
  };
  return { f, native, projectId, owner, other, otherSession, browser, location, read, modify, openReview };
}

test('native prefill reads only the selected website and preserves answered or skipped fields', async (t) => {
  const q = await connect(t);
  await q.modify('businessName', 'Chosen bakery name');
  await q.modify('publicEmail', null);
  const { url } = await q.openReview('prefill');
  assert.equal((await q.browser(url, q.otherSession)).status, 409);
  assert.deepEqual(q.native.scopes, ['mcp.start.intake.read']);
  const complete = await q.browser(url);
  assert.equal(complete.status, 303);
  assert.match(complete.headers.get('location'), /\?stage=business$/);
  assert.equal((await q.browser(url)).status, 409);
  const state = (await call(q.owner, 'client_interview', { projectId: q.projectId, includeReview: true })).structuredContent;
  const value = id => state.review.find(field => field.id === id);
  assert.equal(value('businessName').value, 'Chosen bakery name');
  assert.equal(value('publicEmail').value, null);
  assert.equal(value('publicPhone').source, 'wordpress');
  assert.equal(value('logo').value, 'It’s already in WordPress');
  assert.equal(value('searchReasons').value, 'Fresh bread near me');
  assert.equal(value('searchReasons').source, 'wordpress');
  assert.deepEqual((await q.read()).tasks.find(task => task.task === 'identity').proposed, { siteName: 'Chosen bakery name' });
  assert.deepEqual((await q.read()).tasks.find(task => task.task === 'contact').proposed, {});
  assert.equal(q.native.writes(), 0);
  assert.equal(q.native.revokes(), 1);
});

test('the exact native review must be approved and can resume after a lost response', async (t) => {
  const q = await connect(t);
  await q.modify('businessName', 'Reviewed bakery name');
  const { url, input } = await q.openReview('identity');
  assert.equal((await q.browser(url)).status, 303);
  assert.match(await (await q.browser(q.location)).text(), /Open WordPress review/);
  const finish = (client = q.owner) => call(client, 'complete_interview_review', input);
  assert.equal((await finish(q.other)).isError, true);
  assert.ok((await finish()).structuredContent.attempt.approvalUrl);
  assert.equal(q.native.writes(), 0);
  q.native.approve();
  q.native.interrupt();
  assert.equal((await finish()).isError, true);
  const done = (await finish()).structuredContent;
  assert.equal(done.tasks.find(task => task.task === 'identity').receipt.status, 'saved');
  assert.equal(done.attempt, null);
  assert.equal(q.native.writes(), 1);
  assert.equal(q.native.fields.identity.siteName, 'Reviewed bakery name');
  assert.equal(q.native.revokes(), 1);
  assert.deepEqual(q.native.scopes, ['mcp.start.context']);
});

test('native denial and a changed interview leave the website alone', async (t) => {
  const q = await connect(t);
  await q.modify('businessName', 'Proposed bakery name');
  const first = await q.openReview('identity');
  assert.equal((await q.browser(first.url)).status, 303);
  q.native.cancel();
  let result = await call(q.owner, 'complete_interview_review', first.input);
  assert.equal(result.structuredContent.tasks.find(task => task.task === 'identity').receipt.status, 'cancelled');
  const second = await q.openReview('identity');
  assert.equal((await q.browser(second.url)).status, 303);
  q.native.approve();
  await q.modify('businessName', 'Later edit');
  result = await call(q.owner, 'complete_interview_review', second.input);
  assert.equal(result.isError, true);
  assert.equal(q.native.fields.identity.siteName, 'Saved bakery');
  assert.equal(q.native.writes(), 0);
});

test('the owner’s example search phrase is saved to the native Story field after review', async (t) => {
  const q = await connect(t);
  await q.modify('searchReasons', 'Bread workshops near Pune\nSaturday bread lessons');
  const { url, input } = await q.openReview('story');
  assert.equal((await q.browser(url)).status, 303);
  assert.match(await (await q.browser(q.location)).text(), /What customers search for/);
  assert.equal(q.native.fields.story['seo.searchIntent'], 'Fresh bread near me');
  q.native.approve();
  const done = await call(q.owner, 'complete_interview_review', input);
  assert.equal(done.structuredContent.tasks.find(task => task.task === 'story').receipt.status, 'saved');
  assert.equal(q.native.fields.story['seo.searchIntent'], 'Bread workshops near Pune Saturday bread lessons');
});

test('the owner can review one explicit palette role and save it without sending other colours', async (t) => {
  const q = await connect(t);
  await q.modify('palette', 'decided');
  await q.modify('primary', '#AF2127');
  const { url, input, view } = await q.openReview('brand');
  assert.deepEqual(view.tasks.find(task => task.task === 'brand').proposed, { 'brand.colors.brand': '#af2127' });
  assert.equal((await q.browser(url)).status, 303);
  assert.match(await (await q.browser(q.location)).text(), /Primary brand colour/);
  assert.equal(q.native.fields.brand['brand.colors.brand'], '#5e281b');
  q.native.approve();
  const done = await call(q.owner, 'complete_interview_review', input);
  assert.equal(done.structuredContent.tasks.find(task => task.task === 'brand').receipt.status, 'saved');
  assert.deepEqual(q.native.fields.brand, { 'brand.colors.brand': '#af2127', 'brand.colors.accent': '#83754e' });
});

test('the MCP browser handoff can close a review and proceed to another task', async (t) => {
  const q = await connect(t);
  await q.modify('publicEmail', 'inbox@example.test');
  const { projectRevision, interviewRevision } = await q.read();
  const input = { projectId: q.projectId, projectRevision, interviewRevision, task: 'prefill' };
  const open = await call(q.owner, 'prepare_interview_review', input);
  assert.ok(open.structuredContent.attempt.authorizationUrl);
  assert.equal((await call(q.owner, 'prepare_interview_review', { ...input, task: 'contact' })).isError, true);
  const oldCallback = callback('/projects/setup-interview-return', open.structuredContent.attempt.authorizationUrl);
  const session = cookie(await q.f.redeem(await q.f.ticket('native-intake', 'buyer-one')));
  const closed = await q.f.form(q.location, { action: 'close', task: 'prefill', projectRevision, interviewRevision }, { cookie: session });
  assert.equal(closed.status, 303);
  assert.equal((await q.browser(oldCallback)).status, 409);
  assert.equal((await q.openReview('contact')).view.attempt.task, 'contact');
});

test('the same interview approval can hand a physical product or service to the native draft writer', async (t) => {
  const q = await connect(t);
  await q.modify('hasServices', 'yes');
  await q.modify('serviceRecords', 'one');
  await q.modify('service-1-name', 'Baking workshop');
  await q.modify('service-1-summary', 'A weekend lesson');
  await q.modify('siteMode', 'both');
  await q.modify('productRecords', 'two');
  await q.modify('product-1-name', 'Weekend bake box');
  await q.modify('product-1-type', 'physical');
  await q.modify('product-1-price', '450');
  await q.modify('product-1-weight', '250');
  await q.modify('product-1-unit', 'g');
  await q.modify('product-2-name', 'Recurring baking box');
  await q.modify('product-2-type', 'recurring');
  await q.modify('product-2-price', '650');
  assert.equal((await q.read()).tasks.find(task => task.task === 'product-2').applicable, false);
  for (const task of ['service-1', 'product-1']) {
    const { url, input, view } = await q.openReview(task);
    assert.equal(view.tasks.find(entry => entry.task === task).applicable, true);
    assert.equal((await q.browser(url)).status, 303);
    q.native.approve();
    const finish = () => call(q.owner, 'complete_interview_review', input);
    const done = (await finish()).structuredContent;
    assert.equal(done.tasks.find(entry => entry.task === task).receipt.draftId, 17);
    assert.equal((await finish()).structuredContent.tasks.find(entry => entry.task === task).receipt.nativeStatus, 'draft');
  }
  await q.modify('product-1-photo', 'enhance');
  await q.modify('product-1-photoStyle', 'detail');
  await q.modify('product-1-photoReview', 'explore');
  const product = (await q.read()).tasks.find(entry => entry.task === 'product-1');
  assert.equal(product.receipt.draftId, 17);
  assert.equal(product.photography.maximumOptions, 3);
  assert.deepEqual(product.photography.nativeBrief, { operation: 'mcp.visual.inspect',
    arguments: { targetType: 'product', targetId: 17, direction: 'Close-up texture or packaging' } });
  assert.match(await (await q.browser(q.location)).text(), /Continue to design/);
  await q.modify('product-1-photoReview', 'later');
  assert.equal((await q.read()).tasks.find(entry => entry.task === 'product-1').photography.maximumOptions, 0);
  await q.modify('product-1-price', '500');
  assert.equal((await q.read()).tasks.find(entry => entry.task === 'product-1').receipt, null);
  assert.deepEqual(q.native.scopes, ['mcp.start.intake.catalogue', 'mcp.start.intake.catalogue']);
  assert.equal(q.native.writes(), 2);
});
