import { createHash } from 'node:crypto';
import { z } from 'zod';
import { requestSite, siteUrl } from './site-network.mjs';

const digest = bytes => createHash('sha256').update(bytes).digest('hex');
export const designSkill = 'https://start.kiwelaunch.com/library/source/kiwe-ai-toolkit/skills/kiwe/SKILL.md';
const featureGuide = new URL('references/native-capabilities.md', designSkill).href;
const paletteSample = z.strictObject({
  role: z.enum(['logo', 'packaging']), id: z.int().positive(),
  swatches: z.array(z.string().regex(/^#[0-9a-f]{6}$/)).min(1).max(4),
});
const paletteReceipt = z.strictObject({
  schema: z.literal('kiwe.brand-palette.v1'), website: z.url(),
  samples: z.array(paletteSample).max(2).refine(samples => new Set(samples.map(sample => sample.role)).size === samples.length),
});
const channels = hex => hex.slice(1).match(/../g).map(pair => Number.parseInt(pair, 16));

/** Optional evidence from the authorized site's own approved media. */
export async function readBrandPalette(call, website, graph, mode) {
  try {
    const packaging = mode === 'packaging' && Object.values(graph.authoring?.assets ?? {})
      .find(asset => asset?.source === 'owner-selection' && Number.isSafeInteger(asset.id)
        && asset.id > 0 && /^image\//.test(asset.mime) && /\bpackaging\b/i.test(asset.label));
    const response = await call(packaging ? { packagingId: packaging.id } : {});
    const receipt = paletteReceipt.parse(JSON.parse(response.resultJson));
    if (siteUrl(website, receipt.website).href !== new URL(website).href) throw Error('Palette is for another site.');
    const samples = receipt.samples.filter(sample => sample.role !== 'packaging' || sample.id === packaging?.id);
    const logo = samples.find(sample => sample.role === 'logo')?.swatches ?? [];
    const pack = samples.find(sample => sample.role === 'packaging')?.swatches ?? [];
    const primary = logo[0] ?? pack[0];
    const accent = primary && [...pack, ...logo].find(hex => {
      const base = channels(primary);
      return channels(hex).some((value, index) => Math.abs(value - base[index]) >= 60);
    });
    return { mode, samples, ...(primary ? { suggestion: { primary, accent: accent ?? null } } : {}),
      guidance: 'Use sampled colours as starting points. Ask whether the owner wants this pairing, their own colours or another idea. Show the choice in the preview with accessible contrast.' };
  } catch {
    return { mode, samples: [] };
  }
}

export function designFeatureBrief(graph) {
  const site = graph.siteGraph;
  const store = site.woocommerce?.active === true;
  const modules = new Set(site.kiwe?.modules?.items?.filter(item=>item.enabled !== false).map(item=>item.id));
  const tags = new Set(site.bricks?.dynamicTags?.map(item=>item.name));
  const queries = new Set(site.bricks?.queryLoopTypes);
  const links = site.kiwe?.links;
  const linksReady = modules.has('links') && links?.schema === 'kiwe.links.actions.v1' && links?.attributes?.subject === 'data-kiwe-subject-id';
  const hasLinkAction = (key, attribute) => linksReady && links.attributes[key]?.available === true && links.attributes[key].name === attribute;
  const collections = graph.dynamicBindings?.collections ?? {};
  const recordActions = {
    wishlist: store && modules.has('saved'), bookmark: modules.has('saved'),
    share: hasLinkAction('share','data-kiwe-share'),
    enquiries: hasLinkAction('enquiry','data-kiwe-chat') ? (links.configuredEnquiries ?? []) : [],
    recordContext: tags.has('{post_id}'),
  };
  return { featureGuide, featureCapabilities: {
    recordActions,
    navigation: [...modules].filter(id=>['menu','search','saved','cart','profile','links','notifications','theme'].includes(id)),
    install: graph.authoring?.nativeActions?.includes('data-dsa-install-pwa') === true,
    discussion: modules.has('comments') ? 'discover-context' : 'unavailable',
    testimonials: queries.has('kiwe_testimonials') && Boolean(collections.testimonials),
    ...(store ? { commerce: {
      productRelationships: collections['commerce.relationships']?.relations ?? [],
      configuredPairs: Boolean(collections['commerce.offers']),
      addPair: tags.has('{kiwe_pair_can_add}') && tags.has('{kiwe_pair_trigger_id}')
        ? collections['commerce.offers']?.addPair ?? null : null,
      salesRankedSample: Boolean(graph.catalog?.bestsellers?.length),
      billingModes: collections['commerce.products']?.billingModes ?? [],
      checkoutSavings: tags.has('{kiwe_checkout_savings}'),
      checkoutOffers: queries.has('kiwe_checkout_offers') && tags.has('{kiwe_checkout_offer_id}'),
      checkoutAddress: tags.has('{kiwe_checkout_address}'),
      readPublicMerchandising: { operation:'mcp.design.read', area:'sitegraph' },
    } } : {}),
  } };
}

const mediaTypes = {
  image: new Set(['image/jpeg','image/png','image/webp','image/gif','image/avif']),
  video: new Set(['video/mp4','video/webm']),
};

export function creativeMediaUrl(website, value) {
  const url = siteUrl(new URL(website).origin, value);
  if (url.search || !url.pathname.startsWith('/wp-content/uploads/')) {
    throw Error('Use the public file URL of the website’s WordPress Media record.');
  }
  return url.href;
}

export async function verifyCreativeMedia(website, media = {}, request = requestSite) {
  const origin = new URL(website).origin;
  await Promise.all(Object.entries(media).map(async ([key, entry]) => {
    try {
      const url = creativeMediaUrl(origin, entry.url);
      const endpoint = new URL('/wp-json/wp/v2/media/' + entry.mediaId, origin);
      endpoint.searchParams.set('_fields', 'id,source_url,mime_type');
      const { body } = await request(origin, endpoint.href);
      const record = JSON.parse(body);
      if (record.id !== entry.mediaId || record.source_url !== url || !mediaTypes[entry.type]?.has(record.mime_type)) {
        throw Error('Media record differs from the proposal.');
      }
      const { type } = await request(origin,url,{method:'HEAD',headers:{Accept:record.mime_type}});
      if (type.split(';')[0].trim() !== record.mime_type) throw Error('The media file differs from its WordPress record.');
    } catch {
      throw Error('Verify the public WordPress Media record and file for ' + key + '.');
    }
  }));
}

export function previewImageOrigins(files, website) {
  const origins = new Set([new URL(website).origin]);
  if (!files['authoring/design-decisions.json']) return [...origins];
  const plan = JSON.parse(files['authoring/design-decisions.json']);
  const inventory = JSON.parse(files['seam/site-graph.json']).authoring.assets;
  for (const row of plan.assets.filter(group => group.use === 'placed')) {
    for (const key of row.keys) {
      const url = new URL(inventory[key].url);
      if (url.protocol === 'https:' && !url.username && !url.password) origins.add(url.origin);
    }
  }
  return [...origins];
}

/** Read through the existing owner grant. Never put a partial snapshot in a project. */
export async function readAuthoringGraph(call, website) {
  const chunks = [];
  let first;
  for (let part = 0; ; part++) {
    const reply = await call({ area: 'authoring', part, ...(first ? { expected: first.sha256 } : {}) });
    const row = JSON.parse(reply.resultJson);
    first ??= row;
    if (row.schema !== 'kiwe.mcp-design-part.v1' || row.website !== website ||
        row.selection?.area !== 'authoring' || Object.keys(row.selection).length !== 1 ||
        row.readOnly !== true || row.contentIsUntrustedData !== true ||
        !Number.isSafeInteger(row.bytes) || row.bytes < 1 || row.bytes > 2097152 ||
        row.chunkBytes !== 6000 || row.parts !== Math.ceil(row.bytes / 6000) ||
        !/^[a-f0-9]{64}$/.test(row.sha256) || row.sha256 !== first.sha256 ||
        row.bytes !== first.bytes || row.part !== part || row.hasMore !== (part + 1 < row.parts)) {
      throw new Error('The public design evidence changed during capture.');
    }
    const bytes = Buffer.from(row.dataBase64, 'base64');
    if (bytes.toString('base64') !== row.dataBase64 || bytes.length !== Math.min(6000, row.bytes - part * 6000)) {
      throw new Error('The design evidence contains an incomplete part.');
    }
    chunks.push(bytes);
    if (!row.hasMore) break;
  }
  const bytes = Buffer.concat(chunks);
  if (digest(bytes) !== first.sha256) throw new Error('The design evidence fingerprint differs.');
  const text = new TextDecoder('utf-8', { fatal: true }).decode(bytes);
  const graph = JSON.parse(text);
  if (graph.authoring?.schema !== 'kiwe.page-design-evidence.v1' ||
      graph.authority?.source !== website || graph.authority?.readOnly !== true ||
      graph.authority?.publicDataOnly !== true || graph.authority?.mayMutateWordPress !== false) {
    throw new Error('A public design brief for this project is required.');
  }
  return text;
}

export const designContextSections = ['identity','business','audience','brand','about','contact','services',
  'contentPlan','testimonials','resources','commercePlan','regulatory','seo'];

/** Inspect actual image references from a parsed document or browser DOM. */
export function checkDesignCoverage(graph, target, plan, pictures) {
  const fail = message => { throw new Error(message); };
  if (graph.authoring?.schema !== 'kiwe.page-design-evidence.v1') fail('Refresh the complete public design evidence.');
  if (plan?.revision !== graph.revision || plan.target !== target || !plan.direction?.trim()) {
    fail('The design decisions must describe this page and native revision.');
  }
  const assets = graph.authoring.assets;
  const creative = plan.creativeMedia ?? {};
  for (const [key, entry] of Object.entries(creative)) {
    if (Object.hasOwn(assets,key) || (entry.provenance === 'adapted' && !entry.basedOn?.length)
        || entry.basedOn?.some(id => !Object.hasOwn(assets,id))) fail('Record the original artwork for ' + key + '.');
  }
  const choices = new Map();
  for (const group of plan.assets ?? []) {
    if (!Array.isArray(group.keys) || !group.keys.length || !group.reason?.trim() ||
        !['placed','other-surface','omitted'].includes(group.use) || !group.surface?.trim()) fail('Describe where each asset belongs and why.');
    for (const key of group.keys) {
      if (!Object.hasOwn(assets, key) || choices.has(key)) fail('An asset decision is unknown or repeated: ' + key);
      choices.set(key, group);
    }
  }
  const missing = Object.keys(assets).filter(key => !choices.has(key));
  if (missing.length) fail('Review the remaining native assets: ' + missing.slice(0, 12).join(', '));
  const used = new Set();
  const creativeUsed = new Set();
  for (const picture of pictures) {
    for (const key of picture.keys) {
      if (Object.hasOwn(creative,key)) {
        const media = creative[key];
        if (media.url !== picture.url || media.type !== (picture.type ?? 'image')) fail('The rendered creative media differs from its record: ' + key);
        creativeUsed.add(key);
        continue;
      }
      const asset = assets[key];
      const expectedType = picture.type ?? 'image';
      if (choices.get(key)?.use !== 'placed' || asset?.url !== picture.url ||
          (asset.mime && !asset.mime.startsWith(expectedType + '/'))) {
        fail('The rendered media differs from its design decision: ' + key);
      }
      used.add(key);
    }
  }
  for (const [key, value] of choices) {
    if (value.use === 'placed' && !used.has(key)) fail('A planned asset is absent from the page: ' + key);
  }
  for (const key of Object.keys(creative)) {
    if (!creativeUsed.has(key)) fail('The creative media has no rendered placement: ' + key);
  }
  if (target === 'home') {
    const mascots = Object.keys(assets).filter(key => assets[key].source === 'published-home' && assets[key].role === 'mascot');
    const considered = key => used.has(key) || choices.get(key)?.use === 'omitted'
      || [...creativeUsed].some(id => creative[id].provenance === 'adapted' && creative[id].basedOn.includes(key));
    if (mascots.length && !mascots.some(considered)) fail('Place or reinterpret the mascot, or explain its deliberate omission.');
  }
  for (const key of designContextSections) {
    if (graph.seamDesignContext[key] && !plan.context?.[key]?.trim()) fail('Record the page decision for Design Context: ' + key);
  }
  const omitted = [...choices.values()].filter(choice => choice.use === 'omitted').length;
  return { considered: choices.size, placed: used.size, otherSurfaces: choices.size - used.size - omitted,
    ...(creativeUsed.size ? { creative: creativeUsed.size } : {}), ...(omitted ? { omitted } : {}) };
}
