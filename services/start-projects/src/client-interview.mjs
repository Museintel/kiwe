import { z } from 'zod';
import { siteSetups } from './site-setup.mjs';

export const interviewStages = {
  setup: 'Website setup',
  business: 'Business details',
  services: 'Services',
  team: 'Team',
  products: 'Products',
  design: 'Design direction',
};
const stage = z.enum(Object.keys(interviewStages));
const identifier = z.string().regex(/^[a-z][a-zA-Z0-9-]{0,47}$/);
export const interviewReadInput = z.strictObject({
  projectId: z.uuid(),
  stage: stage.optional(),
  questionId: identifier.optional(),
  includeReview: z.boolean().optional(),
});
export const interviewAnswerInput = interviewReadInput.omit({ includeReview: true }).extend({
  projectRevision: z.number().int().positive(),
  interviewRevision: z.number().int().nonnegative(),
  questionId: identifier,
  answer: z.union([z.string().max(500), z.array(z.string().max(48)).max(4), z.null()]),
});

const text = (stage, id, prompt, { limit = 200, kind = 'text', help } = {}) => ({
  id, stage, prompt, kind, limit, ...(help ? { help } : {}),
});
const choose = (stage, id, prompt, entries, help, kind = 'choice') => ({
  id, stage, prompt, kind,
  options: Object.entries(entries).map(([value, label]) => ({ value, label })),
  ...(help ? { help } : {}),
});
const yesNo = { yes: 'Yes', no: 'No', unsure: 'I’m not sure yet' };
const addRecords = {
  one: 'Add one now', two: 'Add two now', three: 'Add three now',
  existing: 'I’ve already added them', later: 'Come back later',
};
const recordCount = { one: 1, two: 2, three: 3 };
const yes = (answer) => answer === 'yes';
const amount = /^(?:0|[1-9][0-9]{0,8})(?:\.[0-9]{1,3})?$/;
const e164 = /^\+[1-9][0-9]{6,14}$/;
const color = /^#[0-9a-fA-F]{6}$/;
const countries = /^[a-zA-Z]{2}$/;
const industries = {
  food_beverage: 'Food and drink', retail: 'Retail and shopping', manufacturing: 'Manufacturing',
  healthcare: 'Health and care', education: 'Education and training', hospitality: 'Travel and hospitality',
  professional_services: 'Professional services', technology: 'Technology', media: 'Media and publishing',
  nonprofit: 'Nonprofit or community', real_estate: 'Property and real estate', other: 'Something else',
};
const productCategories = {
  food: 'Food and drink', clothing: 'Clothing or accessories', home: 'Home or gifts',
  beauty: 'Beauty or personal care', digital: 'Digital products', memberships: 'Memberships',
  other: 'Something else',
};
const visitorGoals = {
  contact: 'Send an enquiry', book: 'Book a service', visit: 'Visit in person',
  subscribe: 'Subscribe or join', donate: 'Make a donation', read: 'Read or learn',
};
const moods = {
  understated: 'Calm, with room to breathe', warm: 'Warm and personal',
  lively: 'Bold and full of energy', show: 'Show me a design first',
};
const opening = {
  words: 'Start with a strong message', imagery: 'Let a photograph or illustration tell the story',
  concept: 'Show an original idea in action', show: 'Show me what you recommend',
};
const colorChoices = {
  decided: 'I know my colours', logo: 'Suggest colours from my logo',
  packaging: 'Suggest colours from my logo and packaging', recommend: 'Recommend a palette for my business',
};
const placements = { home: 'Homepage', contact: 'Contact page', team: 'A dedicated team page' };
const assetPlan = {
  own: 'I have something to use', create: 'Show me ideas for new media', later: 'Decide later',
};
const senderChoices = {
  managed: 'Keep Kiwe’s sender', public: 'Use my public contact after verification',
  different: 'Verify a different sender',
};

function setupQuestions(project, answers) {
  const modeOptions = Object.fromEntries((project.setup?.allowedModes ?? Object.keys(siteSetups))
    .map(mode => [mode, siteSetups[mode].label]));
  const mode = project.setup?.locked ? project.setup.mode : answers.siteMode ?? project.setup?.mode;
  const store = Boolean(mode && siteSetups[mode].store);
  return {
    mode, store, questions: [
      ...(!project.setup?.locked ? [choose('setup', 'siteMode', 'What do you need your website to do?', modeOptions,
        project.setup ? 'This choice sets up your new website after you review it.' : 'This guides your interview for the connected website.')] : []),
      choose('setup', 'hasServices', 'Do you offer services customers can enquire about or book?', yesNo),
      ...(yes(answers.hasServices) ? [choose('setup', 'industry', 'Which industry is closest to your services?', industries),
        ...(answers.industry === 'other' ? [text('setup', 'otherIndustry', 'How would you describe your industry?')] : [])] : []),
      choose('setup', 'hasTeam', 'Do you have a team?', yesNo),
      choose('setup', 'hasPremises', 'Do customers visit a shop, office or other location in person?', yesNo),
      ...(store ? [choose('setup', 'productCategory', 'What do you mainly sell?', productCategories)] : []),
    ],
  };
}

function businessQuestions(answers, store) {
  return [
    text('business', 'businessName', 'What name should customers see on your website?'),
    choose('business', 'logo', 'Do you have a logo for your website?', {
      existing: 'It’s already in WordPress', upload: 'I’ll upload my logo', later: 'I’ll add it later',
    }),
    text('business', 'publicEmail', 'Which email address can visitors use to contact you?', { kind: 'email', limit: 254 }),
    text('business', 'publicPhone', 'What phone number should visitors be able to call?', {
      kind: 'phone', limit: 24, help: 'Include the country code, for example +91.',
    }),
    choose('business', 'publicWhatsAppChoice', 'How should visitors reach you on WhatsApp?', {
      ...(answers.publicPhone ? { phone: 'Use the public phone number' } : {}),
      different: 'Use a different number', none: 'Leave WhatsApp off the contact details',
    }),
    ...(answers.publicWhatsAppChoice === 'different' ? [
      text('business', 'publicWhatsApp', 'Which WhatsApp number should visitors use?', { kind: 'phone', limit: 24 }),
    ] : []),
    choose('business', 'emailSender', 'Which address should send emails such as orders and account messages?', senderChoices,
      'Choose Kiwe’s sender for now, or verify yours in WordPress Email settings.'),
    choose('business', 'whatsappSender', 'Which WhatsApp account should send sign-in codes and messages?', senderChoices,
      'Choose Kiwe’s sender for now, or connect yours in Key.'),
    ...(yes(answers.hasPremises) ? [
      text('business', 'street', 'What is your street address?'),
      text('business', 'city', 'Which town or city is it in?'),
      text('business', 'state', 'Which state or region?', { limit: 100 }),
      text('business', 'postcode', 'What is the postal code?', { limit: 24 }),
      text('business', 'country', 'What is the two-letter country code?', { kind: 'country', limit: 2, help: 'For example, IN for India.' }),
    ] : []),
    text('business', 'offering', 'What do you offer? Tell me as you would tell a new customer.', { kind: 'long', limit: 400 }),
    text('business', 'audience', 'Who usually buys from you or asks for your help?', { kind: 'long', limit: 300 }),
    choose('business', 'visitorGoal', 'What is the most important thing visitors should do?', {
      ...(store ? { buy: 'Buy online' } : {}), ...visitorGoals,
    }),
    text('business', 'searchPlaces', 'Which cities or areas do you serve?'),
    text('business', 'searchReasons', 'What would someone type into Google when they need what you offer?', {
      kind: 'long', limit: 240, help: 'A short example in your customers’ own words is enough.',
    }),
    text('business', 'difference', 'What makes a real customer choose your business?', { kind: 'long', limit: 400 }),
  ];
}

function serviceQuestions(answers) {
  if (!yes(answers.hasServices)) return [];
  const questions = [choose('services', 'serviceRecords', 'Would you like to add a few services?', addRecords)];
  for (let index = 1; index <= (recordCount[answers.serviceRecords] ?? 0); index++) {
    questions.push(
      text('services', 'service-' + index + '-name', 'What is service ' + index + ' called?'),
      text('services', 'service-' + index + '-summary', 'What does the customer get from this service?', { kind: 'long', limit: 500 }),
    );
  }
  return questions;
}

function teamQuestions(answers) {
  if (!yes(answers.hasTeam)) return [];
  const questions = [
    choose('team', 'showTeam', 'Should visitors see members of your team?', yesNo, 'You choose who is visible on the website.'),
    ...(yes(answers.showTeam) ? [choose('team', 'teamPlacement', 'Where would a team introduction help your visitors?',
      placements, 'Select every page that fits.', 'multiple')] : []),
    choose('team', 'teamRecords', 'Who should we plan for?', addRecords,
      'Names and website visibility are for the design. Use the private WordPress invitation screen for email and access.'),
  ];
  for (let index = 1; index <= (recordCount[answers.teamRecords] ?? 0); index++) {
    questions.push(text('team', 'team-' + index + '-name', 'What is team member ' + index + '’s name?'));
    if (yes(answers.showTeam)) {
      questions.push(choose('team', 'team-' + index + '-visible', 'Should this person appear on the website?', yesNo));
      if (yes(answers['team-' + index + '-visible'])) {
        questions.push(text('team', 'team-' + index + '-title', 'What job title should visitors see?'));
      }
    }
  }
  return questions;
}

function productQuestions(answers, mode) {
  const questions = [choose('products', 'productRecords', 'Would you like to add a few products?', addRecords)];
  const types = {
    ...(mode !== 'membership' ? { physical: 'Buy a physical item', digital: 'Buy a digital product' } : {}),
    ...(mode !== 'ecommerce' ? { recurring: 'Pay for a membership or subscription' } : {}),
  };
  for (let index = 1; index <= (recordCount[answers.productRecords] ?? 0); index++) {
    const key = 'product-' + index + '-';
    const type = answers[key + 'type'];
    const photo = answers[key + 'photo'];
    questions.push(
      text('products', key + 'name', 'What is product ' + index + ' called?'),
      choose('products', key + 'type', 'How do customers buy this product?', types),
      text('products', key + 'price', 'What is the price in your store’s currency?', {
        kind: 'amount', limit: 13, help: 'For options with different prices, enter the starting price and set the options in your product editor.',
      }),
      ...(type === 'physical' && types.physical ? [
        text('products', key + 'weight', 'What does one packed item weigh?', { kind: 'amount', limit: 13 }),
        ...(answers[key + 'weight'] ? [choose('products', key + 'unit', 'Which weight unit did you use?', {
          g: 'Grams', kg: 'Kilograms', oz: 'Ounces', lb: 'Pounds',
        })] : []),
      ] : []),
      text('products', key + 'category', 'What collection should shoppers find this in?', { limit: 100 }),
      choose('products', key + 'photo', 'Which images should we start with?', {
        own: 'Use my own images', enhance: 'Improve a photo I supply',
        generate: 'Create ideas from my product references', later: 'Add images later',
      }),
      ...(photo === 'generate' || photo === 'enhance' ? [choose('products', key + 'photoStyle', 'What kind of product photograph fits?',
        answers.productCategory === 'clothing' ? {
          editorial: 'Styled editorial photography', traditional: 'Traditional Indian styling',
          lifestyle: 'Show it worn in everyday life', studio: 'Clean studio product photograph',
        } : {
          studio: 'Clean solid background', detail: 'Close-up texture or packaging',
          lifestyle: 'Show the product in use', editorial: 'Styled scene with props',
        }, 'Choose a direction. For a real product, provide a reference of its actual colour, shape and packaging.'),
      choose('products', key + 'photoReview', 'How would you like to handle photo review?', {
        explore: 'Compare up to three options', own: 'Use my own photo for now', later: 'Keep designing and return later',
      })] : []),
    );
  }
  return questions;
}

function designQuestions(answers) {
  return [
    choose('design', 'palette', 'Where should your website colours come from?', colorChoices),
    ...(answers.palette === 'decided' ? [
      text('design', 'primary', 'Which primary colour should the website use?', { kind: 'color', limit: 7, help: 'Use a colour code like #AE252C, or skip and share a sample.' }),
      text('design', 'accent', 'Which accent colour should buttons and highlights use?', { kind: 'color', limit: 7 }),
    ] : []),
    choose('design', 'lifestyle', 'Would you like photographs of people, places or products in use?', assetPlan),
    choose('design', 'video', 'Would a short video help customers understand your business?', assetPlan),
    choose('design', 'mood', 'Which feels more like your business?', moods),
    choose('design', 'opening', 'What should visitors notice first?', opening),
    text('design', 'keep', 'Is there anything important to keep or avoid?', { kind: 'long', limit: 400 }),
  ];
}

function questionsFor(project, answers) {
  const setup = setupQuestions(project, answers);
  return [
    ...setup.questions, ...businessQuestions(answers, setup.store), ...serviceQuestions(answers),
    ...teamQuestions(answers), ...(setup.store ? productQuestions(answers, setup.mode) : []),
    ...designQuestions(answers),
  ];
}

export function validatedAnswer(question, value) {
  if (value === null) return value;
  if (question.kind === 'multiple') {
    if (!Array.isArray(value) || !value.length || new Set(value).size !== value.length
        || value.some(item => !question.options.some(option => option.value === item))) return undefined;
    return question.options.map(option => option.value).filter(item => value.includes(item));
  }
  if (typeof value !== 'string') return undefined;
  if (question.kind === 'choice') return question.options.some(option => option.value === value) ? value : undefined;
  if (question.id === 'searchReasons') value = searchPhrase(value);
  if (value === undefined) return undefined;
  value = value.trim();
  if (!value || value.length > question.limit || /[\u0000-\u0008\u000b\u000c\u000e-\u001f\u007f]/u.test(value)) return undefined;
  if (question.kind !== 'long' && /[\r\n\t]/u.test(value)) return undefined;
  if (question.kind === 'email' && !z.email().safeParse(value).success) return undefined;
  if (question.kind === 'phone') {
    value = value.replace(/[\s()-]/gu, '');
    if (!e164.test(value)) return undefined;
  }
  if (question.kind === 'amount' && !amount.test(value)) return undefined;
  if (question.kind === 'color' && !color.test(value)) return undefined;
  if (question.kind === 'country') return countries.test(value) ? value.toUpperCase() : undefined;
  return value;
}

const asOption = (question, answer) => Array.isArray(answer)
  ? question.options.filter(option => answer.includes(option.value)).map(option => option.label).join(', ')
  : question.options?.find(option => answer === option.value)?.label ?? answer;

function visibleAnswers(questions, stored) {
  return Object.fromEntries(questions.flatMap(question => {
    const value = validatedAnswer(question, stored[question.id]);
    return value === undefined ? [] : [[question.id, value]];
  }));
}

function directionNotes(answers) {
  const notes = [
    [answers.palette, colorChoices], [answers.mood, moods], [answers.opening, opening],
    [answers.lifestyle, assetPlan, 'Lifestyle photographs'], [answers.video, assetPlan, 'Video'],
  ].filter(([value, choices]) => value && choices[value])
    .map(([value, choices, label]) => label ? label + ' — ' + choices[value] : choices[value]);
  if (answers.primary) notes.push('Primary colour ' + answers.primary);
  if (answers.accent) notes.push('Accent colour ' + answers.accent);
  if (answers.palette === 'logo' || answers.palette === 'packaging') {
    notes.push('Sample the actual supplied brand assets. Explain which colour should lead and which should highlight actions. Review the pair before mapping it to Bricks styles.');
  }
  if (answers.teamPlacement?.length) {
    notes.push('If saved public team profiles are available, show them on ' + answers.teamPlacement.map(key => placements[key]).join(', '));
  }
  if (answers.keep) notes.push('Owner preference — ' + answers.keep);
  return notes.join('\n');
}

function searchPhrase(value) {
  const line = value?.trim().replace(/[\r\n\t ]+/g, ' ');
  return line && Buffer.byteLength(line) <= 240 ? line : undefined;
}

function contextChanges(answers) {
  const fields = [
    ['siteName', answers.businessName], ['industrySector', answers.industry],
    ['industry', answers.otherIndustry],
    ['contact.email', answers.publicEmail], ['contact.phone', answers.publicPhone],
    ['identity.description', answers.offering], ['audience.primary', answers.audience],
    ['seo.primaryGoal', answers.visitorGoal], ['audience.locations', answers.searchPlaces],
    ['seo.searchIntent', searchPhrase(answers.searchReasons)],
    ['about.usp', answers.difference],
  ];
  if (answers.publicWhatsAppChoice === 'phone') {
    fields.push(['contact.whatsappSameAsPhone', true]);
  } else if (answers.publicWhatsAppChoice === 'none' || (answers.publicWhatsAppChoice === 'different' && answers.publicWhatsApp)) {
    fields.push(['contact.whatsappSameAsPhone', false], ['contact.whatsapp', answers.publicWhatsAppChoice === 'none' ? '' : answers.publicWhatsApp]);
  }
  return fields.filter(([, value]) => value !== undefined && value !== null).map(([field, value]) => {
    const readArea = !field.includes('.') ? 'identity' : field.startsWith('contact.') ? 'contact' : 'story';
    const argumentsForChange = { field, valueJson: JSON.stringify(value) };
    return {
      readArea, field, value,
      prepare: readArea === 'identity'
        ? { operation: 'mcp.identity.change', arguments: argumentsForChange }
        : { operation: 'mcp.context.change', arguments: { area: readArea, ...argumentsForChange } },
    };
  });
}

export function prefillBusinessAnswers(project, changes, values) {
  const candidates = {
    businessName: values.siteName, logo: values.logoId > 0 ? 'existing' : undefined,
    industry: values.industrySector, otherIndustry: values.industry,
    publicEmail: values['contact.email'], publicPhone: values['contact.phone'],
    publicWhatsApp: values['contact.whatsapp'],
    publicWhatsAppChoice: values['contact.whatsappSameAsPhone'] === true
      ? 'phone' : values['contact.whatsapp'] ? 'different' : undefined,
    offering: values['identity.description'], audience: values['audience.primary'],
    visitorGoal: values['seo.primaryGoal'], searchPlaces: values['audience.locations'],
    searchReasons: values['seo.searchIntent'], difference: values['about.usp'],
    street: values['contact.address.line1'], city: values['contact.address.city'], state: values['contact.address.state'],
    postcode: values['contact.address.postcode'], country: values['contact.address.country'],
  };
  const first = questionsFor(project, { ...candidates, ...changes });
  return Object.fromEntries(first.flatMap(question => {
    if (Object.hasOwn(changes, question.id)) return [];
    const value = validatedAnswer(question, candidates[question.id]);
    return value === undefined ? [] : [[question.id, value]];
  }));
}

export function proposedBusinessGroup(state, task) {
  const current = questionsFor(state.project, state.answers);
  const drafts = visibleAnswers(current, state.edits ?? state.answers);
  if (task === 'brand') return Object.fromEntries([['brand', drafts.primary], ['accent', drafts.accent]]
    .flatMap(([role, hex]) => hex ? [['brand.colors.' + role, hex.toLowerCase()]] : []));
  if (task === 'address') {
    const mapping = { street: 'line1', city: 'city', state: 'state', postcode: 'postcode', country: 'country' };
    return Object.fromEntries(Object.entries(mapping).flatMap(([id, field]) =>
      drafts[id] ? [['contact.address.' + field, drafts[id]]] : []));
  }
  if (drafts.publicWhatsApp && !Object.hasOwn(drafts, 'publicWhatsAppChoice')) {
    drafts.publicWhatsAppChoice = 'different';
  }
  return Object.fromEntries(contextChanges(drafts)
    .filter(change => change.readArea === task)
    .map(change => [change.field, change.value]));
}

export function proposedCatalogueDraft(state, task) {
  const [kind, index] = task.split('-');
  const allowed = questionsFor(state.project, state.answers);
  const answers = visibleAnswers(allowed, state.answers);
  const prefix = kind + '-' + index + '-';
  const name = answers[prefix + 'name'];
  if (!name) return null;
  if (kind === 'service') return { name, summary: answers[prefix + 'summary'] ?? '' };
  const type = answers[prefix + 'type'];
  const price = answers[prefix + 'price'];
  const weight = answers[prefix + 'weight'];
  const unit = answers[prefix + 'unit'];
  if (!['physical', 'digital'].includes(type) || !price || (weight && !unit)) return null;
  return {
    name, type, price, ...(weight ? { weight, unit } : {}),
    ...(answers[prefix + 'category'] ? { category: answers[prefix + 'category'] } : {}),
  };
}

function draftRecords(answers, section, decision, properties) {
  return Array.from({ length: recordCount[answers[decision]] ?? 0 }, (_, index) => {
    const fields = properties.map(property => [property, answers[section + '-' + (index + 1) + '-' + property]]);
    return Object.fromEntries(fields.filter(([, value]) => value !== undefined && value !== null));
  }).filter(record => Object.keys(record).length > 0);
}

export function productPhotoReview(state, task, receipt) {
  if (receipt?.nativeStatus !== 'draft' || receipt.status !== 'saved' || !receipt.draftId) return null;
  const number = /^product-([1-3])$/.exec(task)?.[1];
  if (!number) return null;
  const key = 'product-' + number + '-';
  const answers = state.answers;
  const preference = answers[key + 'photo'];
  if (!preference) return null;
  const style = questionsFor(state.project, answers).find(question => question.id === key + 'photoStyle');
  const direction = style?.options.find(option => option.value === answers[key + 'photoStyle'])?.label ?? null;
  const action = answers[key + 'photoReview'];
  const requestedOptions = ['enhance', 'generate'].includes(preference) && action === 'explore';
  return {
    preference, direction, reviewChoice: action ?? null, maximumOptions: requestedOptions ? 3 : 0,
    productUrl: receipt.nativeUrl,
    mediaUrl: new URL('/wp-admin/admin.php?page=kiwe-media', state.project.site.url).href,
    ...(requestedOptions ? { nativeBrief: {
      operation: 'mcp.visual.inspect', arguments: {
        targetType: 'product', targetId: receipt.draftId, ...(direction ? { direction } : {}),
      },
    } } : {}),
    choices: [
      ...(requestedOptions ? [{ id: 'compare', label: 'Compare product photos' }] : []),
      { id: 'own', label: 'Use a photo from WordPress' },
      { id: 'continue', label: 'Continue and choose a photo later' },
    ],
    instructions: requestedOptions
      ? 'Use the connected website’s authorized featured image workflow for this exact draft. Ask for the real product photo and show one round of up to three options. Let the owner choose a photo, use their own photo, or continue. Each provider request and its final assignment follow native WordPress review.'
      : 'Offer the current product’s WordPress editor or continuing setup. The owner can return to photography before publishing.',
  };
}

function nativeSteps(project, answers, mode, startOrigin, drafts) {
  const base = '/projects/' + project.id;
  if (project.domainMove?.status === 'activating') return [];
  if (!project.site) return [{ label: 'Connect your WordPress site', url: startOrigin + base,
    description: 'Open your project to set up hosting or connect your existing site.' }];
  const admin = (path) => new URL('/wp-admin/' + path, project.site.url).href;
  const steps = [{
    label: 'Review or save business details in WordPress', url: project.site.designContextUrl,
    description: 'Open Design Context, check your public details and save any changes there.',
    instructions: 'Open the connected website’s Kiwe MCP. Read current values with mcp.setup.read in the supplied area. Show the owner the changes, then prepare and apply each confirmed change using the native tools. Follow any approval link returned by WordPress.',
    changes: contextChanges(drafts),
    ...(yes(answers.hasPremises) ? {
      addressDraft: { line1: answers.street, city: answers.city, state: answers.state, postcode: answers.postcode, country: answers.country },
    } : {}),
  }];
  if (answers.emailSender === 'different' || answers.emailSender === 'public') {
    steps.push({ label: 'Verify the address that sends email', url: project.site.emailSettingsUrl,
      description: 'Open Email settings in WordPress and follow the verification steps for the address you’d like to send from.',
      instructions: 'Open this site’s Email settings and complete sender verification there.' });
  }
  if (!project.key?.siteAuthenticated || answers.whatsappSender === 'different' || answers.whatsappSender === 'public') {
    steps.push({ label: 'Review the WhatsApp sender', url: startOrigin + base + '#key-connection',
      description: 'Open WhatsApp in your project. For your own sender, follow Key’s instructions to scan the QR code.',
      instructions: 'Open WhatsApp in your project. Follow Key’s connection or QR steps to verify the sending account.' });
  }
  if (yes(answers.hasServices)) {
    steps.push({ label: 'Review services in WordPress', url: admin('admin.php?page=kiwe-services'),
      description: 'Add a service or review your existing services.',
      instructions: 'Read Services first. If the owner wants to start the collection, use the native activation review. Prepare each confirmed service as a draft with mcp.service.save or mcp.service.plan, whichever the current site supports.',
      drafts: draftRecords(answers, 'service', 'serviceRecords', ['name', 'summary']),
    });
  }
  if (yes(answers.hasTeam)) {
    steps.push({ label: 'Invite a teammate', url: admin('admin-post.php?action=kiwe_invite_teammate'),
      description: 'Enter their email in WordPress and choose whether their name can appear after they join.',
      instructions: 'Open this private invitation form for the owner. WordPress sends the password setup link after the owner submits the invitation. The Team member role starts after acceptance.' });
    if (yes(answers.showTeam)) steps.push({ label: 'Choose which profiles appear publicly', url: admin('admin.php?page=kiwe-team'),
      description: 'In Teams, select the people you want visitors to see.',
      instructions: 'Review the selected people in Teams and use their approved name, job title and portrait.',
      drafts: draftRecords(answers, 'team', 'teamRecords', ['name', 'visible', 'title']),
    });
  }
  if (mode && siteSetups[mode].store) {
    steps.push({ label: 'Review products in WordPress', url: admin('edit.php?post_type=product'),
      description: 'Check the product, price and shipping details, and choose a photo before publishing.',
      instructions: 'Read Store status, products and categories before adding anything. Use the native Store tools for agreed product drafts. Check the store’s currency, weight unit and product type. For a photo request, use the authorized featured image workflow with the product draft ID and approved source media. Let the owner choose or continue with their own photograph before attaching a candidate.',
      drafts: draftRecords(answers, 'product', 'productRecords', ['name', 'type', 'price', 'weight', 'unit', 'category', 'photo', 'photoStyle', 'photoReview']),
    });
  }
  if (answers.logo === 'upload' || answers.lifestyle === 'own' || answers.video === 'own') {
    steps.push({ label: 'Add your approved brand files', url: admin('admin.php?page=kiwe-context-library'),
      description: 'Add your logo and any reference images or videos you want Kiwe to use.',
      instructions: 'Select the files for this website in the WordPress Media Library or Design Context.' });
  }
  if (answers.palette === 'packaging') {
    steps.push({ label: 'Choose a packaging photo', url: admin('admin.php?page=kiwe-context-library'),
      description: 'In Design Context, include a packaging photo with “Packaging” in its name so Kiwe can sample its colours.',
      instructions: 'Use one owner-selected packaging image from this website alongside its saved logo.' });
  }
  if (answers.palette === 'decided' && (drafts.primary || drafts.accent)) {
    steps.push({ label: 'Review your brand colours', url: startOrigin + base + '/setup-interview/native',
      description: 'Approve your main and highlight colours in WordPress.',
      instructions: 'Use the brand review from kiwe_start_interview_wordpress. Keep the existing native palette roles and show the client the exact colour values in their approval.' });
  }
  return steps;
}

export function clientInterview(project, state, input, startOrigin) {
  const questions = questionsFor(project, state.answers);
  const answers = visibleAnswers(questions, state.answers);
  const stages = Object.entries(interviewStages).map(([id, label]) => {
    const group = questions.filter(question => question.stage === id);
    const answered = group.filter(question => answers[question.id] !== undefined).length;
    return { id, label, total: group.length, answered, applicable: group.length > 0 };
  });
  const scope = questions.filter(question => !input.stage || question.stage === input.stage);
  const question = input.questionId ? scope.find(question => question.id === input.questionId)
    : scope.find(question => answers[question.id] === undefined);
  const review = questions.filter(item => answers[item.id] !== undefined).map(item => ({
    id: item.id, stage: item.stage, label: item.prompt, value: asOption(item, answers[item.id]),
    ...(state.edits && !Object.hasOwn(state.edits, item.id) ? { source: 'wordpress' } : {}),
  }));
  const { mode } = setupQuestions(project, answers);
  const setup = project.setup && !project.setup.locked && mode && mode !== project.setup.mode
    ? { mode, label: siteSetups[mode].label, revision: project.revision, interviewRevision: state.revision } : null;
  const directions = directionNotes(answers);
  const exploreDirections = answers.mood === 'show' || answers.opening === 'show';
  const paletteSource = ['logo', 'packaging'].includes(answers.palette) ? answers.palette : null;
  const base = '/projects/' + project.id;
  const canStartDesign = project.site && project.key?.siteAuthenticated && project.key.state !== 'inactive'
    && project.domainMove?.status !== 'activating';
  return {
    schema: 'kiwe.client-interview.v1',
    greeting: 'Hello, I’m Kiwe.',
    introduction: 'I’ll help you set up your website and find a look that fits your business. Answer what you know and come back to the rest whenever you like.',
    projectId: project.id,
    projectRevision: project.revision,
    interviewRevision: state.revision,
    url: startOrigin + base + '/setup-interview',
    stages, question: question ? { ...question, answer: answers[question.id] ?? null } : null, review, setup,
    handoffs: nativeSteps(project, answers, mode, startOrigin, visibleAnswers(questions, state.edits ?? state.answers)),
    nativeSetup: project.site && project.domainMove?.status !== 'activating' ? {
      url: startOrigin + base + '/setup-interview/native',
    } : null,
    design: {
      feedback: directions,
      reviewUrl: canStartDesign ? startOrigin + base + '/homepage?from=interview' : null,
      exploreDirections, paletteSource,
      homepageTool: canStartDesign ? { name: 'kiwe_start_open_homepage', arguments: {
        projectId: project.id, revision: project.revision, feedback: directions, exploreDirections,
        ...(paletteSource ? { paletteSource } : {}),
      } } : null,
      searchNotes: answers.searchReasons ?? null,
      next: 'Open the homepage request in WordPress and use the saved Design Context. Offer a private visual comparison if the owner wants ideas before choosing a look.',
    },
  };
}

export function findInterviewQuestion(project, answers, input) {
  return questionsFor(project, answers).find(question => question.id === input.questionId
    && (!input.stage || question.stage === input.stage));
}
