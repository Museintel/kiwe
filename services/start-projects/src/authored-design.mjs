import { z } from 'zod';
import { parseFragment } from 'parse5';
import { checkDesignCoverage, creativeMediaUrl } from './design-evidence.mjs';
import { escape, fingerprint, homepageDesign, seamBindings, seamPackage } from './homepage-source.mjs';
import { buildDocument } from './document-source.mjs';

const note = z.string().trim().min(1).max(1400);
export const authoredDesign = z.strictObject({
  format: z.literal('kiwe.authored-page.v1'), style: homepageDesign,
  html: z.string().min(1).max(150000), css: z.string().min(1).max(120000),
  previewJs: z.string().max(60000).default(''),
  plan: z.strictObject({
    revision: z.string(), target: z.string(), direction: note,
    context: z.record(z.string(),note),
    assets: z.array(z.strictObject({keys:z.array(z.string()).min(1), use:z.enum(['placed','other-surface','omitted']), surface:note, reason:note})),
    creativeMedia: z.record(z.string().regex(/^creative-[a-z0-9][a-z0-9-]{0,59}$/), z.strictObject({
      mediaId: z.int().positive(),
      url: z.string().max(2048),
      type: z.enum(['image','video']),
      provenance: z.enum(['original','generated','adapted']),
      basedOn: z.array(z.string()).max(12).optional(),
      reason: note,
    })).refine(media=>Object.keys(media).length<=12,'Submit up to 12 original media files per page.').optional(),
  }),
});
const elements = new Set('main section article div picture img video header footer nav aside h1 h2 h3 h4 h5 h6 p dl dt dd ul ol li a span strong b em i small figure figcaption blockquote br hr button'.split(' '));
const attributes = new Set('id class lang dir title role href src alt width height loading decoding fetchpriority type data-dsa-hide-dock data-kiwe-design-asset'.split(' '));
const voids = new Set(['img','hr','br']);
const projectUrl = (origin, value) => {
  const url = new URL(value,origin);
  if (url.origin !== origin || url.username || url.password) throw Error('Use a link or image belonging to this site.');
  return url.href;
};

// Preserve the designer's HTML hierarchy and CSS. Native stitches are constructed only from the captured site.
export function buildAuthored(brief, graphText, input) {
  const design = authoredDesign.parse(input);
  const creative = design.plan.creativeMedia ?? {};
  for (const medium of Object.values(creative)) {
    if (creativeMediaUrl(brief.website,medium.url) !== medium.url) throw Error('Use the exact file URL from WordPress Media.');
  }
  const graph = JSON.parse(graphText);
  const target = brief.target?.id ?? 'home';
  const bindings = seamBindings(graph);
  const pictures = [];
  const anchors = new Set();
  const collections = new Set();
  const content = design.html;
  if (/<\/style|@import|url\s*\(|expression\s*\(|[\\<>]/i.test(design.css) || /<\/script/i.test(design.previewJs)) {
    throw Error('Use local preview JavaScript, CSS styles and native image elements in Start.');
  }
  const doc = parseFragment(content, { onParseError: error => { throw Error('Invalid page HTML: ' + error.code); } });
  let usedNative = false;
  function render(node) {
    if (node.nodeName === '#text') {
      if (/[{}\[\]<>]/.test(node.value)) throw Error('Use plain text and a field marker for a dynamic value.');
      return escape(node.value);
    }
    if (node.nodeName === '#comment') return '';
    const name = node.tagName;
    if (!elements.has(name) || node.namespaceURI !== 'http://www.w3.org/1999/xhtml') throw Error('Unsupported authored element: ' + name);
    const attrs = Object.fromEntries(node.attrs.map(row => [row.name,row.value]));
    const take = key => { const val = attrs[key]; delete attrs[key]; return val; };
    const list = take('data-kiwe-collection');
    const act = take('data-kiwe-launcher');
    const native = take('data-kiwe-native-document');
    const key = take('data-kiwe-field');
    if ([list,act,native,key].filter(value => value !== undefined).length > 1) throw Error('Use one native binding per element.');
    const children = () => node.childNodes.map(render).join('');
    if (list !== undefined) {
      if (!['categories','products','bestsellers','posts'].includes(list) || collections.has(list)) throw Error('Unknown or duplicate collection.');
      collections.add(list);
      const actions = take('data-kiwe-card-actions');
      const controls = actions?.trim() ? [...new Set(actions.trim().split(/\s+/))] : [];
      const section = bindings.collection(brief[list],list,escape(attrs.title || list),false,controls);
      // Only count record images actually present in the generated preview.
      const images = parseFragment(section);
      function noteImage(node) {
        if (node.tagName === 'img') {
          const url = node.attrs.find(a => a.name === 'src')?.value;
          const keys = Object.entries(graph.authoring.assets).filter(([,asset]) => asset.url === url).map(([id]) => id);
          if (keys.length) pictures.push({url,keys});
        }
        for (const child of node.childNodes ?? []) noteImage(child);
      }
      noteImage(images);
      return section;
    }
    if (act !== undefined) {
      if (!graph.siteGraph.kiwe.modules.items.some(item => item.id === act) || anchors.has('launcher.'+act)) throw Error('Unavailable or repeated native action.');
      anchors.add('launcher.'+act);
      return bindings.launcher(act,escape(attrs['aria-label'] || act),attrs.class);
    }
    if (native !== undefined) {
      if (!brief.target || usedNative) throw Error('Native document content requires a single target.');
      usedNative = true;
      const baseline = buildDocument(brief, graphText, {layout:brief.style.layout,sections:[],heading:''});
      const baseHtml = baseline.files['index.html'];
      const body = baseHtml.match(/<body[^>]*>([\s\S]*?)<script/);
      if (!body) throw Error('The native document template is unavailable.');
      bindings.stitches.push(...JSON.parse(baseline.files['seam/seam-map.json']).documents[0].stitches);
      return body[1].replace('<p class="start-preview-feedback" aria-live="polite"></p>','');
    }
    let extra = '';
    const share = attrs['data-kiwe-share'];
    const chat = attrs['data-kiwe-chat'];
    if (share !== undefined || chat !== undefined) {
      if (key !== undefined || attrs['data-kiwe-save'] !== undefined || share !== undefined && chat !== undefined || name !== 'button' || attrs.type !== 'button') {
        throw Error('Give contextual Share and Chat their own button.');
      }
      extra = bindings.linkAction('link.' + bindings.stitches.length,share !== undefined ? 'share' : 'chat',share ?? chat);
    }
    let text;
    if (key !== undefined) {
      const field = graph.dynamicBindings?.fields?.[key];
      if (!field || !['text','image'].includes(field.kind) || !bindings.tags.has(field.tag)) throw Error('Unverified native field: ' + key);
      const val = key.split('.').reduce((o,k) => o && Object.hasOwn(o,k) ? o[k] : null, graph.seamDesignContext);
      if (typeof val !== 'string' || !val || (name === 'img') !== (field.kind === 'image')) throw Error('Unavailable native field value.');
      const anchor = 'field.' + bindings.stitches.length;
      extra = bindings.field(anchor,field.tag,field.kind,val,key);
      if (field.kind === 'image') attrs.src = val;
      else text = escape(val);
    }
    const publicAttrs = Object.entries(attrs).map(([k,v]) => {
      const modules = graph.siteGraph.kiwe.modules.items;
      const control = ['button','a'].includes(name);
      const installer = k === 'data-dsa-install-pwa' && ['ios','android','desktop','auto'].includes(v) && control && graph.authoring.nativeActions?.includes(k);
      const installGroup = k === 'data-dsa-install-group' && v === 'true' && graph.authoring.nativeActions?.includes(k);
      const save = k === 'data-kiwe-save' && ['wishlist','bookmark','auto'].includes(v) && control && modules.some(m => m.id === 'saved') &&
        ['single-post','single-product'].includes(target) && (v !== 'wishlist' || (target === 'single-product' && graph.siteGraph.woocommerce.active));
      const record = k === 'data-kiwe-save-id' && v === '{post_id}' && attrs['data-kiwe-save'] && bindings.tags.has('{post_id}');
      const semantic = graph.authoring.semanticAttributes?.[k]?.includes(v);
      const link = k === 'data-kiwe-share' || k === 'data-kiwe-chat';
      const videoSetting = name === 'video' && (['controls','playsinline','muted','loop','autoplay'].includes(k)
        || k === 'preload' && ['none','metadata'].includes(v));
      if (!attributes.has(k) && !/^aria-[a-z-]+$/.test(k) && !installer && !installGroup && !save && !record && !semantic && !videoSetting && !link) throw Error('Unsupported design attribute: ' + k);
      if (k === 'href' && !v.startsWith('#')) projectUrl(brief.website,v);
      if (k === 'src') {
        const url = new URL(v);
        if (!['img','video'].includes(name) || url.protocol !== 'https:' || url.username || url.password) throw Error('Use a public native media URL.');
      }
      if (!record && /[{}\[\]<>]/.test(v)) throw Error('Use literal page attributes.');
      return ' ' + k + '="' + escape(v) + '"';
    }).join('');
    if (name === 'img') {
      if (!attrs.src || attrs.alt === undefined || !attrs['data-kiwe-design-asset']) throw Error('Identify the media source and alternative text for this image.');
      pictures.push({url: attrs.src, keys:attrs['data-kiwe-design-asset'].split(/\s+/)});
    }
    if (name === 'video') {
      const id = attrs['data-kiwe-design-asset'];
      const knownVideo = Object.hasOwn(creative,id) || ['video/mp4','video/webm'].includes(graph.authoring.assets[id]?.mime);
      if (!knownVideo || !attrs.src || creativeMediaUrl(brief.website,attrs.src) !== attrs.src ||
          !Object.hasOwn(attrs,'controls') || Object.hasOwn(attrs,'autoplay') && !Object.hasOwn(attrs,'muted')) {
        throw Error('Use verified site video with accessible controls.');
      }
      pictures.push({url:attrs.src, keys:[id], type:'video'});
    }
    return '<' + name + publicAttrs + extra + '>' + (voids.has(name) ? '' : (text ?? children()) + '</' + name + '>');
  }
  const body = doc.childNodes.map(render).join('');
  if (['home','footer'].includes(target) && graph.authoring.nativeActions?.includes('data-dsa-install-pwa')) {
    const footers = [...body.matchAll(/<footer\b[^>]*>[\s\S]*?<\/footer>/gi)].map(match => match[0]);
    if ((target === 'footer' && !footers.length) || footers.some(footer =>
      !['ios','android'].every(platform => footer.includes('data-dsa-install-pwa="' + platform + '"')))) {
      throw Error('Include both iPhone and Android app-install actions in every authored footer.');
    }
  }
  if (['single-post','single-product','shop','product-category','post-archive','search','not-found','cart','checkout','order-payment','thank-you','account','privacy','terms'].includes(target) && !usedNative) throw Error('Preserve the native document content for this template.');
  if (target === 'home' && graph.seamDesignContext.contentPlan?.showBlogRailOnHome && brief.posts.length && !collections.has('posts')) throw Error('The owner requested a homepage blog rail.');
  if (target === 'home' && graph.seamDesignContext.contentPlan?.highlightBestsellers && brief.bestsellers.length && !collections.has('bestsellers')) throw Error('The owner requested a homepage bestseller rail.');
  const coverage = checkDesignCoverage(graph,target,design.plan,pictures);
  const html = '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'+escape(brief.name)+'</title><link rel="stylesheet" href="styles.css"></head><body>'+body+'<script src="preview.js"></script></body></html>';
  const template = brief.target ? buildDocument(brief,graphText,{layout:brief.style.layout,sections:[],heading:''}) : null;
  const nativeMeta = template && JSON.parse(template.files['seam/seam-map.json']).documents[0].wordpress;
  const source = seamPackage(graphText,html,design.css,design.previewJs,bindings.stitches,nativeMeta ?? {templateType:'content',commerce:brief.products.length?'woocommerce':'preserve'});
  source.notes.coverage = coverage;
  source.files['authoring/design-decisions.json'] = JSON.stringify(design.plan);
  source.authoredHtml = design.html;
  source.sha256 = fingerprint(JSON.stringify(source.files));
  return template ? {...source,target,templateType:template.templateType} : source;
}
