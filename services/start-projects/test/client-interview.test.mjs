import assert from 'node:assert/strict';
import test from 'node:test';
import { cookie, fixture, clientPurchase, purchase, startOrigin } from './fixture.mjs';
import { clientInterview } from '../src/client-interview.mjs';

const call = (client, tool, input) => client.callTool({ name: 'kiwe_start_' + tool, arguments: input });
const read = (client, projectId, options = {}) => call(client, 'client_interview', { projectId, ...options });
const answer = (client, view, questionId, value, stage) => call(client, 'answer_client_interview', {
  projectId: view.projectId, projectRevision: view.projectRevision, interviewRevision: view.interviewRevision,
  questionId, answer: value, ...(stage ? { stage } : {}),
});

test('paid buyers get one interview across MCP and Start, with a separate site setup confirmation', async (t) => {
  const f = await fixture(t);
  const receipt = clientPurchase('guided-store');
  const accepted = await f.postReceipt('purchases', receipt);
  assert.equal(accepted.status, 201);
  const { projectId } = await accepted.json();
  const base = '/projects/' + projectId;
  const location = base + '/setup-interview';
  const session = cookie(await f.redeem(await f.ticket('guided-store', 'buyer-one')));
  let customer = await f.connect('buyer-one');
  const other = await f.connect('buyer-two');
  const browser = (route) => f.request(route, { headers: { Cookie: session } });
  const first = await read(customer, projectId);
  assert.match(first.content[0].text, /Hello, I’m Kiwe/);
  assert.match(await (await browser(base)).text(), /Guided website setup/);
  const welcome = await browser(location);
  assert.equal(welcome.status, 200);
  assert.match(await welcome.text(), /<legend>What do you need your website to do\?/);
  assert.equal((await f.request(location)).status, 401);
  assert.equal((await read(other, projectId)).isError, true);
  assert.equal(first.structuredContent.question.id, 'siteMode');
  assert.equal(first.structuredContent.review, undefined);
  assert.equal(first.structuredContent.stages.find(stage => stage.id === 'products').applicable, false);
  assert.equal((await answer(other, first.structuredContent, 'siteMode', 'both')).isError, true);
  const browserAnswer = await f.form(location, {
    projectRevision: '1', interviewRevision: '0', questionId: 'siteMode', action: 'save', answer: 'both',
  }, { cookie: session });
  assert.equal(browserAnswer.status, 303);
  assert.equal(browserAnswer.headers.get('location'), location);
  assert.equal((await answer(customer, first.structuredContent, 'siteMode', 'services')).isError, true);

  await customer.close();
  await other.close();
  await f.restart();
  customer = await f.connect('buyer-one');
  let view = (await read(customer, projectId, { includeReview: true })).structuredContent;
  assert.equal(view.interviewRevision, 1);
  assert.equal(view.setup.mode, 'both');
  assert.equal(view.question.id, 'hasServices');
  assert.equal(view.stages.find(stage => stage.id === 'products').applicable, true);
  const project = () => call(customer, 'project', { projectId });
  assert.equal((await project()).structuredContent.project.setup.mode, null);
  const setupForm = { revision: String(view.setup.revision), mode: view.setup.mode, interviewRevision: String(view.setup.interviewRevision) };
  assert.equal((await f.form(base + '/site-setup', { ...setupForm, mode: 'ecommerce' }, { cookie: session })).status, 409);
  const confirmation = await f.form(base + '/site-setup', setupForm, { cookie: session });
  assert.equal(confirmation.status, 303);
  assert.equal((await project()).structuredContent.project.setup.mode, 'both');
  assert.equal((await answer(customer, view, 'hasServices', 'yes')).isError, true);
  view = (await read(customer, projectId)).structuredContent;
  const staleBrowser = await f.form(location, {
    projectRevision: String(view.projectRevision), interviewRevision: '0', questionId: 'hasServices', action: 'save', answer: 'yes',
  }, { cookie: session });
  assert.equal(staleBrowser.status, 409);
  const foreignOrigin = await f.form(location, {
    projectRevision: String(view.projectRevision), interviewRevision: '1', questionId: 'hasServices', action: 'save', answer: 'yes',
  }, { cookie: session, origin: 'https://other.example.test' });
  assert.equal(foreignOrigin.status, 403);
  assert.equal((await answer(customer, view, 'hasServices', null)).structuredContent.question.id, 'hasTeam');
});

test('branches keep contact, sending, staff visibility and product photography independent', async (t) => {
  const f = await fixture(t);
  const { projectId } = f.seedLegacyPurchase(purchase('guided-branches'));
  const customer = await f.connect('buyer-one');
  let view = (await read(customer, projectId)).structuredContent;
  async function save(id, value) {
    const result = await answer(customer, view, id, value);
    assert.equal(result.isError, undefined, result.content[0].text);
    view = result.structuredContent;
    return view;
  }
  assert.equal((await answer(customer, view, 'productRecords', 'one')).isError, true);
  assert.equal((await answer(customer, view, 'hasTeam', 'definitely')).isError, true);
  assert.equal((await save('hasServices', 'no')).stages.find(s => s.id === 'services').applicable, false);
  assert.equal((await save('hasTeam', 'yes')).stages.find(s => s.id === 'team').applicable, true);
  await save('showTeam', 'yes');
  await save('teamPlacement', ['team', 'home']);
  await save('teamRecords', 'one');
  await save('team-1-name', 'Sample Person');
  await save('team-1-visible', 'no');
  assert.equal((await answer(customer, view, 'team-1-title', 'Owner')).isError, true);
  const session = cookie(await f.redeem(await f.ticket('guided-branches', 'buyer-one')));
  const teamUrl = '/projects/' + projectId + '/setup-interview?stage=team';
  const form = await f.form(teamUrl, {
    projectRevision: String(view.projectRevision), interviewRevision: String(view.interviewRevision),
    questionId: 'teamPlacement', action: 'save', 'option-contact': '1', 'option-team': '1',
  }, { cookie: session });
  assert.equal(form.status, 303);
  view = (await read(customer, projectId)).structuredContent;
  await save('publicPhone', '+91 (11111) 22222');
  await save('publicEmail', 'visitors@example.test');
  await save('publicWhatsAppChoice', 'phone');
  await save('whatsappSender', 'different');
  await save('emailSender', 'managed');
  assert.equal((await answer(customer, view, 'emailSender', 'sender@example.test')).isError, true);
  await save('siteMode', 'both');
  await save('productCategory', 'clothing');
  await save('productRecords', 'two');
  await save('product-1-type', 'physical');
  await save('product-1-weight', '250');
  await save('product-1-unit', 'g');
  await save('product-1-photo', 'generate');
  const style = (await read(customer, projectId, { stage: 'products', questionId: 'product-1-photoStyle' })).structuredContent;
  assert.ok(style.question.options.some(option => option.value === 'traditional'));
  await save('product-1-photoStyle', 'traditional');
  await save('product-1-photoReview', 'later');
  await save('product-2-type', 'digital');
  assert.equal((await answer(customer, view, 'product-2-weight', '250')).isError, true);
  await save('palette', 'decided');
  await save('primary', '#ae252c');
  await save('mood', 'show');
  const reviewed = (await read(customer, projectId, { stage: 'design', includeReview: true })).structuredContent;
  assert.match(reviewed.design.feedback, /Primary colour #ae252c/);
  assert.match(reviewed.design.feedback, /Contact page, A dedicated team page/);
  assert.ok(!reviewed.design.feedback.includes('visitors@example.test'));
  assert.equal(reviewed.review.find(item => item.id === 'publicPhone').value, '+911111122222');
  assert.equal(reviewed.review.find(item => item.id === 'whatsappSender').value, 'Verify a different sender');
  assert.equal(reviewed.review.find(item => item.id === 'product-1-photoReview').value, 'Keep designing and return later');
  await save('siteMode', 'services');
  assert.equal(view.stages.find(stage => stage.id === 'products').applicable, false);
  const noProducts = (await read(customer, projectId, { includeReview: true })).structuredContent;
  assert.ok(noProducts.review.every(item => item.stage !== 'products'));
});

test('connected handoffs use native owners and only design preferences flow into the artboard', () => {
  const origin = 'https://business.example.test';
  const project = {
    id: '43d9770a-e471-4bcf-99fc-fd0047951450', revision: 1, setup: { mode: 'ecommerce', locked: true },
    site: { url: origin, designContextUrl: origin + '/wp-admin/admin.php?page=kiwe-design-context',
      emailSettingsUrl: origin + '/wp-admin/admin.php?page=kiwe-email' },
    key: { siteAuthenticated: true, state: 'sender_ready' },
  };
  const answers = {
    hasTeam: 'yes', showTeam: 'yes', teamPlacement: ['home'], teamRecords: 'one',
    'team-1-name': 'Sample Person', 'team-1-visible': 'yes',
    publicEmail: 'public@example.test', publicPhone: '+911111122222', emailSender: 'different',
    publicWhatsAppChoice: 'none', whatsappSender: 'different', palette: 'packaging', mood: 'warm',
    productRecords: 'one', 'product-1-name': 'Sample bag', 'product-1-type': 'physical',
    'product-1-price': '240', 'product-1-photo': 'own',
  };
  const view = clientInterview(project, { answers, revision: 1 }, {}, startOrigin);
  assert.equal(view.setup, null);
  const context = view.handoffs[0];
  assert.deepEqual(context.changes.find(item => item.field === 'contact.email').prepare, {
    operation: 'mcp.context.change',
    arguments: { area: 'contact', field: 'contact.email', valueJson: '"public@example.test"' },
  });
  assert.equal(context.changes.find(item => item.field === 'contact.whatsappSameAsPhone').value, false);
  assert.equal(context.changes.find(item => item.field === 'contact.whatsapp').value, '');
  assert.equal(view.handoffs[1].url, project.site.emailSettingsUrl);
  assert.match(view.handoffs[2].url, /#key-connection$/);
  assert.equal(view.handoffs[3].url, origin + '/wp-admin/admin-post.php?action=kiwe_invite_teammate');
  assert.equal(view.handoffs[4].drafts[0].name, 'Sample Person');
  assert.equal(view.handoffs[5].drafts[0].price, '240');
  assert.equal(view.design.reviewUrl, startOrigin + '/projects/' + project.id + '/homepage?from=interview');
  assert.match(view.design.feedback, /brand assets/);
  assert.deepEqual(view.design.homepageTool, { name: 'kiwe_start_open_homepage', arguments: {
    projectId: project.id, revision: project.revision, feedback: view.design.feedback,
    exploreDirections: false, paletteSource: 'packaging',
  } });
  assert.ok(!view.design.feedback.includes('public@example.test'));
  assert.ok(!view.design.feedback.includes('Sample Person'));
  const moving = clientInterview({ ...project, domainMove: { status: 'activating' } }, { answers, revision: 1 }, {}, startOrigin);
  assert.deepEqual(moving.handoffs, []);
  assert.equal(moving.design.reviewUrl, null);
  assert.equal(moving.design.homepageTool, null);
});
