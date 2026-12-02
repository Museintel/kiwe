import { createHash, randomBytes } from 'node:crypto';
import { z } from 'zod';
import { buildHomepage, homepageBrief, homepageDesign } from './homepage-source.mjs';
import { claimInput, parse, siteLinkInput, StartError } from './projects.mjs';
import { createWordPressLink } from './wordpress-link.mjs';
import { buildDocument, documentBrief, documentDesign } from './document-source.mjs';
import { documentId, documentPath, documentTarget } from './document-targets.mjs';
import { designSkill, readAuthoringGraph, readBrandPalette, verifyCreativeMedia } from './design-evidence.mjs';
import { authoredDesign, buildAuthored } from './authored-design.mjs';
import { designReview, expansionIds } from './design-review.mjs';

export const homepageReturn = '/projects/homepage-return';
const scope = 'mcp.design.read';
const nonce = () => randomBytes(32).toString('base64url');
const token = /^[A-Za-z0-9_-]{43}$/;
const codePattern = /^kiwe_mcp_code_c_[a-f0-9]{32}\.[A-Za-z0-9_-]{43}$/;
export const homeRequestInput = siteLinkInput.extend({
  feedback: z.string().trim().max(1200).default(''),
  exploreDirections: z.boolean().optional(),
  paletteSource: z.enum(['logo', 'packaging']).optional(),
});
export const homeRevisionInput = homeRequestInput.omit({ paletteSource: true }).extend({
  draftId: z.uuid(), regenerate: z.boolean().optional(), expansion: z.enum(expansionIds).optional(),
});
export const homeSubmitInput = claimInput.extend({ draftId: z.uuid(), design: z.union([authoredDesign,homepageDesign]) });
export const documentRequestInput = homeRequestInput.omit({ paletteSource: true, exploreDirections: true }).extend({ target: documentId });
export const documentRevisionInput = homeRevisionInput.omit({ exploreDirections: true }).extend({ target: documentId });
export const documentSubmitInput = claimInput.extend({ target: documentId, draftId: z.uuid(), design: z.union([authoredDesign,documentDesign]) });
const sha256 = z.string().regex(/^[a-f0-9]{64}$/);
export const homeApproveInput = claimInput.extend({ draftId: z.uuid(), sha256 });
const directionId = z.enum(['a', 'b', 'c']);
const artboardOption = z.strictObject({
  lead: z.enum(['words', 'imagery', 'concept']),
  name: z.string().trim().min(1).max(80),
  rationale: z.string().trim().min(1).max(300),
  design: authoredDesign,
});
const directionOptions = z.array(artboardOption).length(3)
  .refine(options => new Set(options.map(option => option.lead)).size === 3, 'Use three different first-screen approaches.')
  .refine(options => Buffer.byteLength(JSON.stringify(options)) <= 380000, 'Keep the three preview sources within the review size limit.');
export const homeDirectionInput = claimInput.extend({ draftId: z.uuid(), options: directionOptions });
export const chooseDirectionInput = homeApproveInput.extend({ choice: directionId });
const artboardHash = (...parts) => createHash('sha256').update(JSON.stringify(parts)).digest('hex');
const directionInstruction = 'Create three original homepage previews from the same saved business information and brand assets. Lead one with the message, one with imagery, and one with an original idea shown in action. Change the composition and hierarchy so the owner can compare real choices. Use the Kiwe design skill and native evidence for each artboard. Submit the three rendered options together, then ask which feels like their business.';

const unavailable = () => new StartError(409, 'homepage_context_unavailable', 'Open a new WordPress authorization and read your current Design Context.');
const deadline = 10 * 60_000;

function previousArtboard(revision) {
  const source = revision?.source;
  if (!source?.authoredHtml) return null;
  return {
    html: source.authoredHtml,
    css: source.files['styles.css'],
    previewJs: source.files['preview.js'],
    plan: JSON.parse(source.files['authoring/design-decisions.json']),
  };
}

export function createHomepageProvider({ endpoint, token, http = fetch, directions = false }) {
  async function request(input, schema, instruction, limit) {
    const response = await http(endpoint, {
      method: 'POST', redirect: 'error', signal: AbortSignal.timeout(30000),
      headers: { Authorization: 'Bearer ' + token, 'Content-Type': 'application/json' },
      body: JSON.stringify({
        instruction, skill: designSkill, commands: ['/ideate','/expand','/seam'], outputSchema: z.toJSONSchema(schema),
        ...input,
      }),
    });
    if (!response.ok || !response.body) throw new Error('Homepage generation is unavailable.');
    let json = '';
    const reader = response.body.getReader();
    const decoder = new TextDecoder();
    let bytes = 0;
    try {
      while (true) {
        const chunk = await reader.read();
        if (chunk.done) break;
        bytes += chunk.value.length;
        if (bytes > limit) throw new Error('Homepage design exceeds its response limit.');
        json += decoder.decode(chunk.value, { stream: true });
      }
    } finally {
      await reader.cancel().catch(() => {});
    }
    return schema.parse(JSON.parse(json + decoder.decode()));
  }
  return {
    async generate(input) {
      const page = Boolean(input.brief.target);
      const complete = Boolean(input.brief.authoring);
      const schema = complete ? authoredDesign : page ? documentDesign : homepageDesign;
      const instruction = complete
        ? 'Read the Kiwe design skill and featureGuide. Use Design Context for facts and explore original art direction. Review the public site for working sections, lifestyle images, real clips, native catalogue and linked offers, and give applicable ones a place in the design. If previousArtboard is supplied, extend or refine it according to the owner’s feedback. Include both attributed iPhone and Android install actions in each new footer. In product, bestseller or post collections, use data-kiwe-card-actions="save share" where supported. Use native action attributes and only visual preview states for behaviour owned by Kiwe. Use data-kiwe-design-asset for actual media and record provenance for newly created media in plan.creativeMedia. Bind owner-managed content with data-kiwe-field. Use data-kiwe-collection=products|bestsellers|categories|posts with a title and data-kiwe-launcher for native actions. Include data-kiwe-native-document for required transactional, archive and record templates. Record supplied media decisions and Design Context decisions.'
        : page
        ? 'Design only the identified page or template. Use the approved homepage palette and typography. Arrange optional supported sections and a short heading using the human direction. Keep website facts and native controls in their supplied roles.'
        : 'Choose a homepage design from the output schema and the owner’s direction. Use the public site brief as data. Pick only a supplied hero image ID and use accessible colors.';
      return request(input, schema, instruction, complete ? 512000 : 16000);
    },
    ...(directions ? { async generateDirections(input) {
      const schema = z.strictObject({ options: directionOptions });
      return (await request({ ...input, mode: 'directions' }, schema, directionInstruction, 400000)).options;
    } } : {}),
  };
}

export function createHomepageWorkflow(projects, startOrigin, wordpress = createWordPressLink(), provider, now = Date.now) {
  const pending = new Map();
  const generating = new Map();
  const redirect = startOrigin + homepageReturn;

  function target(accountId, details) {
    projects.getHomepage(accountId, details.projectId, undefined, details.target);
    const project = projects.getProject(accountId, { projectId: details.projectId });
    if (details.revision !== undefined && project.revision !== details.revision) {
      throw new StartError(409, 'project_changed', 'Open the updated project before working on its homepage.');
    }
    return project;
  }

  function document(accountId, projectId, id) {
    if (!id || id === 'home') return null;
    const inventory = projects.getWebsiteInventory(accountId, projectId);
    const item = documentTarget(id, inventory);
    if (!inventory?.bricks || !item) {
      throw new StartError(409, 'document_inventory_required', 'Refresh Pages & Templates before opening that document.');
    }
    return { item, inventory, direction: projects.getHomepageDirection(accountId, projectId) };
  }

  function brief(project, draft) {
    const graph = JSON.parse(draft.graph);
    const facts = homepageBrief(project.site.url, graph);
    if (draft.palette_evidence) facts.paletteEvidence = draft.palette_evidence;
    if (!draft.document) return facts;
    const { item, inventory, direction } = draft.document;
    return documentBrief({ ...facts, story: graph.seamDesignContext.about?.story ?? '' }, item, inventory, direction);
  }

  function view(accountId, project, draft, id = 'home') {
    const specification = document(accountId, project.id, id);
    const reviewUrl = startOrigin + documentPath(project.id, id);
    const facts = draft ? brief(project, draft) : null;
    const previous = draft && !draft.document?.regenerate
      ? projects.previousHomepageRevision(accountId, project.id, draft.version, id) : null;
    const artboard = draft && !draft.source ? previousArtboard(previous) : null;
    const rawDirections = draft?.explore_directions ? projects.readHomepageDirections(accountId, project.id, draft.id) : null;
    const selected = rawDirections?.choices.find(choice => choice.id === rawDirections.selected);
    const directions = rawDirections ? {
      question: 'Which of these feels most like your business?',
      ...(!selected ? { instruction: directionInstruction } : { selected: { name: selected.name, rationale: selected.rationale } }),
      options: rawDirections.choices.map(({ id, source }) => ({
        id, label: 'Option ' + id.toUpperCase(), sha256: source.sha256,
        previewUrl: reviewUrl + '/preview?draft=' + draft.id + '&direction=' + id,
      })),
    } : null;
    return {
      projectId: project.id, website: project.site.url, reviewUrl,
      ...(specification ? { target: specification.item, homeApproved: Boolean(specification.direction) } : {}),
      previousDesign: previous?.design ?? null,
      ...(artboard ? { previousArtboard: artboard } : {}),
      draft: draft ? {
        id: draft.id, version: draft.version, feedback: draft.feedback,
        status: draft.approved_at !== null ? 'approved' : draft.source ? 'review' : 'waiting_for_design',
        brief: facts,
        ...(directions ? { directions } : {}),
        ...(draft.source && draft.approved_at === null ? { review: designReview(facts, draft.source, project, draft.id) } : {}),
        sourceSha256: draft.source?.sha256 ?? null, bindings: draft.source?.notes ?? null,
        sourceUrl: draft.approved_at !== null ? reviewUrl + '/source?draft=' + draft.id : null,
        seamSourceUrl: draft.approved_at !== null ? reviewUrl + '/source?draft=' + draft.id + '&format=seam' : null,
      } : null,
    };
  }

  async function buildSource(project, draft, design) {
    let source;
    try {
      const facts = brief(project,draft);
      if (facts.authoring && design.format !== 'kiwe.authored-page.v1') throw Error('Use the Kiwe design skill and account for the native design evidence.');
      source = (design.format === 'kiwe.authored-page.v1' ? buildAuthored : draft.document ? buildDocument : buildHomepage)(facts,draft.graph,design);
      if (design.plan?.creativeMedia) await verifyCreativeMedia(project.site.url,design.plan.creativeMedia);
    }
    catch (error) { throw new StartError(400, 'homepage_design_invalid', error.message || 'The homepage design is invalid.'); }
    return source;
  }

  async function save(accountId, project, draft, design) {
    const source = await buildSource(project, draft, design);
    return projects.saveHomepage(accountId, project.id, draft.id, design.style ?? design, source, draft.target);
  }

  async function saveDirections(accountId, project, draft, options) {
    if (!draft.explore_directions || draft.source) throw unavailable();
    const ordered = parse(directionOptions, options).sort((left, right) =>
      artboardHash(draft.id, left.lead).localeCompare(artboardHash(draft.id, right.lead)));
    const choices = await Promise.all(ordered.map(async (option, index) => ({
      id: directionId.options[index], name: option.name, rationale: option.rationale,
      design: option.design.style, source: await buildSource(project, draft, option.design),
    })));
    const fingerprints = choices.map(({ source }) => artboardHash(source.authoredHtml, source.files['styles.css']));
    if (new Set(fingerprints).size !== 3) throw new StartError(400, 'duplicate_artboards', 'Each homepage option needs a distinct visual design.');
    return projects.saveHomepageDirections(accountId, project.id, draft.id, choices);
  }

  async function generate(accountId, project, draft, previous = null, fromButton = false) {
    const compare = Boolean(draft.explore_directions);
    if (!provider || draft.source || (compare && (!fromButton || !provider.generateDirections))) return draft;
    if (compare && projects.readHomepageDirections(accountId, project.id, draft.id).choices.length) return draft;
    const current = generating.get(draft.id);
    if (current) return current;
    const run = (async () => {
      try {
        const artboard = previousArtboard(previous);
        const input = {
          brief: brief(project, draft), feedback: draft.feedback, previousDesign: previous?.design ?? null,
          ...(artboard ? { previousArtboard: artboard } : {}),
        };
        if (compare) return await saveDirections(accountId, project, draft, await provider.generateDirections(input));
        const design = await provider.generate(input);
        return await save(accountId, project, draft, design);
      } catch {
        const latest = projects.getHomepage(accountId, project.id, draft.id, draft.target);
        if (compare && !projects.readHomepageDirections(accountId, project.id, draft.id).choices.length) {
          throw new StartError(502, 'direction_generation_unavailable', 'Kiwe could not prepare three previews. Try again or continue with a connected AI.');
        }
        return latest;
      }
    })();
    generating.set(draft.id, run);
    try { return await run; } finally { generating.delete(draft.id); }
  }

  return {
    generatorConfigured: Boolean(provider),
    directionGeneratorConfigured: Boolean(provider?.generateDirections),
    status(accountId, input) {
      const details = parse(claimInput.extend({ target: documentId.optional() }), input);
      const project = target(accountId, details);
      return view(accountId, project, projects.getHomepage(accountId, project.id, undefined, details.target), details.target);
    },

    async begin(accountId, input) {
      const details = parse(homeRequestInput.extend({ target: documentId.default('home') }), input);
      if (details.target !== 'home' && (details.exploreDirections || details.paletteSource)) throw unavailable();
      const project = target(accountId, details);
      const specification = document(accountId, project.id, details.target);
      if (specification && !specification.direction) {
        throw new StartError(409, 'homepage_approval_required', 'Approve the homepage to set this website’s design direction first.');
      }
      const existing = projects.getHomepage(accountId, project.id, undefined, details.target);
      const previous = [...pending].find(([, flow]) =>
        flow.projectId === project.id && flow.target === details.target && flow.expiresAt > now()
        && flow.feedback === details.feedback && Boolean(flow.exploreDirections) === Boolean(details.exploreDirections)
        && flow.paletteSource === details.paletteSource && flow.fromDraft === existing?.id);
      if (previous) return previous[1].connection.authorizationUrl;
      for (const [id, flow] of pending) if (flow.expiresAt <= now()) pending.delete(id);
      const state = nonce();
      const connection = await wordpress.begin(new URL(project.site.url).hostname, redirect, state, nonce(), scope, specification ? 'Kiwe Start document brief' : 'Kiwe Start homepage brief');
      target(accountId, details);
      if (connection.origin !== project.site.url) throw unavailable();
      pending.set(state, { ...details, accountId, connection, fromDraft: existing?.id, document: specification, expiresAt: now() + deadline });
      return connection.authorizationUrl;
    },

    async complete({ state, iss, code, error }) {
      const flow = token.test(state ?? '') ? pending.get(state) : undefined;
      if (!flow || flow.expiresAt <= now() || flow.connection.issuer !== iss) throw unavailable();
      pending.delete(state);
      if (error || !codePattern.test(code ?? '')) throw unavailable();
      const project = target(flow.accountId, flow);
      let grant;
      let graphText;
      let paletteEvidence;
      try {
        grant = await wordpress.exchange(flow.connection, code, scope);
        const reply = await wordpress.call(flow.connection, grant.token, 'kiwe-mcp-read', {
          operation: flow.document ? 'mcp.design.document.read' : 'mcp.design.homepage.read', arguments: {},
        });
        graphText = reply?.resultJson;
        if (typeof graphText !== 'string' || Buffer.byteLength(graphText) > 32000) throw unavailable();
        if (JSON.parse(graphText).authoringEvidence?.area === 'authoring') {
          const read = args => wordpress.call(flow.connection, grant.token, 'kiwe-mcp-read', {
            operation: 'mcp.design.read', arguments: args,
          });
          graphText = await readAuthoringGraph(read, project.site.url);
        }
        if (flow.paletteSource) {
          const read = args => wordpress.call(flow.connection, grant.token, 'kiwe-mcp-read', {
            operation: 'mcp.design.palette.read', arguments: args,
          });
          paletteEvidence = await readBrandPalette(read, project.site.url, JSON.parse(graphText), flow.paletteSource);
        }
      } catch {
        throw unavailable();
      } finally {
        if (grant) await wordpress.revoke(flow.connection, grant.token);
      }
      try { homepageBrief(project.site.url, JSON.parse(graphText)); }
      catch (cause) { throw new StartError(409, 'homepage_context_incomplete', cause instanceof SyntaxError ? unavailable().message : cause.message); }
      const old = projects.getHomepage(flow.accountId, project.id, undefined, flow.target);
      if (old?.id !== flow.fromDraft) throw new StartError(409, 'homepage_changed', 'The homepage changed during authorization. Open the current draft.');
      const draft = projects.prepareHomepage(flow.accountId, { ...flow, graph: graphText, paletteEvidence });
      await generate(flow.accountId, project, draft, old);
      return { accountId: flow.accountId, projectId: project.id, target: flow.target };
    },

    async revise(accountId, input) {
      const details = parse(homeRevisionInput.extend({ target: documentId.optional() }), input);
      const project = target(accountId, details);
      const previous = projects.getHomepage(accountId, project.id, details.draftId, details.target);
      if (details.expansion) {
        const selected = previous?.source && !details.regenerate
          && designReview(brief(project, previous), previous.source, project, previous.id).suggestions
            .find(option => option.id === details.expansion);
        if (!selected) throw new StartError(400, 'design_expansion_unavailable', 'Choose a suggested expansion from this preview or describe your own changes.');
        details.feedback = 'Keep the current design direction and expand the artboard. ' + selected.direction
          + (details.feedback ? '\nOwner feedback: ' + details.feedback : '');
      }
      const specification = previous.document ? { ...previous.document, regenerate: details.regenerate === true } : null;
      const draft = projects.prepareHomepage(accountId, { ...details, graph: previous.graph, document: specification,
        paletteEvidence: previous.palette_evidence, fromDraft: previous.id });
      return view(accountId, project, await generate(accountId, project, draft, details.regenerate ? null : previous), details.target);
    },

    async generate(accountId, input) {
      const details = parse(claimInput.extend({ target: documentId.optional(), draftId: z.uuid().optional() }), input);
      const project = target(accountId, details);
      const draft = projects.getHomepage(accountId, project.id, details.draftId, details.target);
      if (!draft) throw unavailable();
      const previous = draft.document?.regenerate ? null : projects.previousHomepageRevision(accountId, project.id, draft.version, details.target);
      return view(accountId, project, await generate(accountId, project, draft, previous, true), details.target);
    },

    async submit(accountId, input) {
      const details = parse(input?.target && input.target !== 'home' ? documentSubmitInput : homeSubmitInput.extend({ target: z.literal('home').optional() }), input);
      const project = target(accountId, details);
      const draft = projects.getHomepage(accountId, project.id, details.draftId, details.target);
      return view(accountId, project, await save(accountId, project, draft, details.design), details.target);
    },

    async submitDirections(accountId, input) {
      const details = parse(homeDirectionInput, input);
      const project = target(accountId, details);
      const draft = projects.getHomepage(accountId, project.id, details.draftId);
      return view(accountId, project, await saveDirections(accountId, project, draft, details.options));
    },

    chooseDirection(accountId, input) {
      const details = parse(chooseDirectionInput, input);
      const project = target(accountId, details);
      return view(accountId, project, projects.selectHomepageDirection(accountId, details));
    },

    directionPreview(accountId, projectId, draftId, option) {
      const choice = parse(directionId, option);
      const preview = projects.readHomepageDirections(accountId, projectId, draftId)?.choices.find(item => item.id === choice);
      if (!preview) throw new StartError(404, 'unknown_homepage_option', 'Choose a preview from the current homepage review.');
      return preview.source;
    },

    approve(accountId, input) {
      const details = parse(homeApproveInput.extend({ target: documentId.optional() }), input);
      const project = target(accountId, details);
      return view(accountId, project, projects.approveHomepage(accountId, project.id, details.draftId, details.sha256, details.target), details.target);
    },

    source(accountId, projectId, draftId, approved = false, id) {
      const draft = approved ? projects.getApprovedHomepage(accountId, projectId, draftId, id)
        : projects.getHomepage(accountId, projectId, draftId, id);
      if (!draft?.source) {
        throw new StartError(409, 'homepage_source_unavailable', 'Open and approve the current homepage preview to download its source.');
      }
      return draft.source;
    },
  };
}
