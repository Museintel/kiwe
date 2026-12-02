export const expansionIds = [
  'linked-products', 'catalogue', 'lifestyle', 'video', 'services',
  'team', 'testimonials', 'enquiry', 'app-install',
];

/**
 * The native brief determines the choices. An unverified capability, source or
 * claim cannot become a recommendation merely because the business is a store.
 */
export function designReview(brief, source, project, draftId) {
  const home = !brief.target;
  const target = brief.target?.id;
  const screen = source.files['index.html'];
  const plan = JSON.parse(source.files['authoring/design-decisions.json'] ?? '{}');
  const context = brief.designContext ?? {};
  const assets = Object.entries(brief.authoring?.assets ?? {});
  const placed = new Set(plan.assets?.filter(group => group.use === 'placed').flatMap(group => group.keys));
  const suggestions = [];
  const offer = (id, label, direction) => suggestions.push({ id, label, direction });
  const store = brief.featureCapabilities?.commerce;
  const hasVideo = assets.some(([, entry]) => /^video\/(mp4|webm)$/.test(entry.mime)) && !/<video\b/i.test(screen);
  const unusedLifestyle = assets.some(([id, entry]) => !placed.has(id) &&
    (entry.role === 'lifestyle' || /\blifestyle\b/i.test(entry.label ?? '')));
  const hasInstallActions = ['ios','android'].every(platform => screen.includes('data-dsa-install-pwa="' + platform + '"'));

  if (home || target === 'shop' || target === 'single-product') {
    if (store?.productRelationships?.length || store?.configuredPairs) {
      offer('linked-products', 'Show linked products and eligible offers',
        'Use actual product relationships and verified offers. Give the recommendation or pairing a place in the design and let WooCommerce and Kiwe determine eligibility and savings.');
    }
    if (brief.products.length) {
      offer('catalogue', 'Show more of the catalogue',
        'Keep the curated highlights and use a live product rail for wider discovery. Check the paginated public catalogue and design the rail for the actual inventory and its empty state.');
    }
  }
  if (home || ['about','shop','single-product'].includes(target)) {
    if (unusedLifestyle) offer('lifestyle','Add lifestyle photography',
      'Use the documented lifestyle assets to show how people use the product or service. Place images purposefully and keep the current art direction.');
    if (hasVideo) offer('video','Add a video rail or feature film',
      'Select relevant public clips from the current evidence. Use a playable film or accessible rail with manual controls and defer nonessential video loading.');
  }
  if (home || target === 'about' || target === 'contact') {
    if (context.services?.enabled && context.services.items?.length) {
      offer('services','Show services and what to expect',
        'Use existing services and published process details to help visitors decide. Keep the next step specific to this business, such as an appointment when a booking route is verified.');
    }
    if (context.about?.team?.members?.length) offer('team','Introduce the team',
      'Use the approved team details and any supplied portraits. Put credentials and trust information where they help a visitor decide.');
    if (brief.featureCapabilities?.testimonials) offer('testimonials','Add customer testimonials',
      'Use the native approved testimonials and their public attributions. Choose a placement that supports the next visitor decision.');
    if (context.contact?.phone || context.contact?.email || brief.featureCapabilities?.recordActions.enquiries?.length) {
      offer('enquiry','Add a clearer next step',
        'Give visitors a clear reason to contact the business and use its verified booking, enquiry or contact channel.');
    }
  }
  if ((home || target === 'footer') && brief.featureCapabilities?.install && !hasInstallActions) {
    suggestions.unshift({ id: 'app-install', label: 'Add iPhone and Android app logos',
      direction: 'Use both Kiwe install logos as accessible native buttons in the footer. Use the shared footer if it already provides both.' });
  }

  return {
    question: 'How does this direction feel? Would you keep the layout, colours, fonts and imagery, or change something?',
    instruction: 'Show the private preview and ask the owner before taking the next action. Keep the chosen art direction when expanding the page.',
    choices: [
      { id:'revise', label:'Refine the design' },
      ...(suggestions.length ? [{id:'expand',command:'/expand',label:'Keep the direction and expand the page'}] : []),
      { id:'approve', label:'Approve this exact preview in Start' },
    ],
    suggestions,
    revisionTool: home ? 'kiwe_start_revise_homepage' : 'kiwe_start_revise_document',
    revisionInput: { projectId: project.id, revision: project.revision, draftId, ...(target ? {target} : {}) },
  };
}
