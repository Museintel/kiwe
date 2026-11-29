import { createHash } from 'node:crypto';

const digest = bytes => createHash('sha256').update(bytes).digest('hex');
export const designSkill = 'https://start.kiwelaunch.com/library/source/kiwe-ai-toolkit/skills/kiwe/SKILL.md';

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
  const choices = new Map();
  for (const group of plan.assets ?? []) {
    if (!Array.isArray(group.keys) || !group.keys.length || !group.reason?.trim() ||
        !['placed','other-surface'].includes(group.use) || !group.surface?.trim()) fail('Describe where each asset belongs and why.');
    for (const key of group.keys) {
      if (!Object.hasOwn(assets, key) || choices.has(key)) fail('An asset decision is unknown or repeated: ' + key);
      choices.set(key, group);
    }
  }
  const missing = Object.keys(assets).filter(key => !choices.has(key));
  if (missing.length) fail('Review the remaining native assets: ' + missing.slice(0, 12).join(', '));
  const used = new Set();
  for (const picture of pictures) {
    for (const key of picture.keys) {
      if (choices.get(key)?.use !== 'placed' || assets[key]?.url !== picture.url) fail('The rendered image differs from its design decision: ' + key);
      used.add(key);
    }
  }
  for (const [key, value] of choices) {
    if (value.use === 'placed' && !used.has(key)) fail('A planned asset is absent from the page: ' + key);
  }
  if (target === 'home') {
    const mascots = Object.keys(assets).filter(key => assets[key].source === 'published-home' && assets[key].role === 'mascot');
    if (mascots.length && !mascots.some(key => used.has(key))) fail('The established homepage mascot is missing. Review the original hero artwork.');
  }
  for (const key of designContextSections) {
    if (graph.seamDesignContext[key] && !plan.context?.[key]?.trim()) fail('Record the page decision for Design Context: ' + key);
  }
  return { considered: choices.size, placed: used.size, otherSurfaces: choices.size - used.size };
}
