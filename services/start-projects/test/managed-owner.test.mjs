import assert from 'node:assert/strict';
import test from 'node:test';
import { createHostingerProvider } from '../src/managed-hosting.mjs';
import { clientPurchase, cookie, fixture } from './fixture.mjs';

const buyer = 'launch:' + '1'.repeat(32);
const secondBuyer = 'launch:' + '2'.repeat(32);
const originalEmail = 'buyer@example.test';
const refreshedEmail = 'buyer-new@example.test';
const temp = 'owner-qualification.hostingersite.com';

for (const scenario of ['registered .in', 'client-owned domain', 'mismatched WordPress owner']) {
  test('managed owner handover with ' + scenario, async t => {
    const registered = scenario === 'registered .in';
    const wrongOwner = scenario === 'mismatched WordPress owner';
    const domain = registered ? 'standard-qualification.in' : 'customer-qualification.example';
    const install = registered ? domain : temp;
    const origin = 'https://' + install;
    const expectedOwner = registered ? originalEmail : refreshedEmail;
    let hostingStatus;
    let created = 0;
    let reserved = 0;
    let prepared = 0;
    let ownerChecks = 0;
    let start;
    let entitlement;
    const provider = createHostingerProvider({
      token: 'fixture-only', orderId: 901, username: 'u100000000', adminEmail: 'operator@example.test',
      async verifyWordPressOwner(site, email) {
        assert.equal(site, install);
        assert.equal(email, expectedOwner);
        ownerChecks++;
        return !wrongOwner;
      },
      async prepareWordPress(site, retail, mode) {
        assert.equal(site, install);
        assert.equal(retail, true);
        assert.equal(mode, 'services');
        prepared++;
        return true;
      },
      async probe(site) { return { body: JSON.stringify({ home: site, namespaces: ['wp/v2'] }) }; },
      async http(address, init) {
        const url = new URL(address);
        if (url.pathname.endsWith('/free-subdomains')) {
          assert.equal(registered, false);
          reserved++;
          // A fresh authenticated handoff during reservation may update a buyer email.
          const handoff = await start.postReceipt('handoffs', { ...entitlement, verifiedEmail: refreshedEmail });
          assert.equal(handoff.status, 201);
          return Response.json({ domain: install });
        }
        if (url.pathname.endsWith('/websites')) return Response.json({ data: [] });
        const record = { domain: install, username: 'u100000000', type: 'wordpress', status: hostingStatus };
        if (url.pathname.endsWith('/orders/901/onboardings')) {
          const request = JSON.parse(init.body);
          assert.equal(request.domain, install);
          assert.equal(request.wordpress.admin.email, expectedOwner);
          assert.match(request.wordpress.admin.user, /^kiwe_owner_[a-f0-9]{10}$/);
          assert.ok(request.wordpress.admin.password.length >= 30);
          hostingStatus = 'running';
          created++;
          return Response.json({ ...record, status: hostingStatus }, { status: 201 });
        }
        assert.ok(url.pathname.endsWith('/onboardings'));
        assert.equal(url.searchParams.get('domain'), install);
        return Response.json({ data: hostingStatus ? [record] : [] });
      },
    });

    start = await fixture(t, { hostingProvider: provider });
    const domainChoice = registered ? { mode: 'register', name: domain, category: 'standard' } : { mode: 'owned', name: domain };
    const order = clientPurchase('managed-owner', { accountId: buyer, domain: domainChoice });
    entitlement = { entitlementId: order.entitlementId, accountId: buyer };
    const receipt = await start.postReceipt('purchases', order);
    assert.equal(receipt.status, 201);
    const { projectId } = await receipt.json();
    if (registered) {
      const verified = await start.postReceipt('domain-registration', { ...entitlement, purchaseId: order.purchaseId, domain });
      assert.equal(verified.status, 200);
    }
    const endpoint = '/projects/' + projectId;
    const session = cookie(await start.redeem(await start.ticket(order.entitlementId, buyer)));
    assert.equal((await start.form(endpoint + '/site-setup', { revision: 1, mode: 'services' }, { cookie: session })).status, 303);
    const args = { projectId, revision: 2 };
    const setup = () => start.form(endpoint + '/hosting', { revision: 2 }, { cookie: session });
    const startWithoutOwner = await setup();
    assert.equal(startWithoutOwner.status, 409);
    assert.match(await startWithoutOwner.text(), /verified Kiwe Launch account/);
    assert.equal(reserved + created, 0);
    assert.equal((await start.postReceipt('handoffs', { ...entitlement, accountId: secondBuyer, verifiedEmail: 'attacker@example.test' })).status, 404);
    assert.equal((await start.postReceipt('handoffs', { ...entitlement, verifiedEmail: originalEmail }, await start.token(buyer))).status, 401);
    assert.equal((await start.postReceipt('handoffs', { ...entitlement, verifiedEmail: originalEmail })).status, 201);
    assert.equal((await setup()).status, 303);
    assert.equal(created, 1);
    assert.equal(reserved, registered ? 0 : 1);
    // Once reserved, a returning shopper cannot retarget the installation.
    assert.equal((await start.postReceipt('handoffs', { ...entitlement, verifiedEmail: 'later@example.test' })).status, 201);
    hostingStatus = 'completed';
    const owner = await start.connect(buyer);
    const action = await owner.callTool({ name: 'kiwe_start_provision_site', arguments: args });
    const managed = action.structuredContent.project.managedSite;
    assert.equal(ownerChecks, 1);
    assert.ok(!JSON.stringify(action).includes('@example.test'));
    assert.equal(managed.status, wrongOwner ? 'needs_attention' : 'ready');
    assert.equal(prepared, wrongOwner ? 0 : 1);
    const html = await (await start.request(endpoint, { headers: { Cookie: session } })).text();
    if (wrongOwner) {
      assert.equal(managed.ownerSetupUrl, undefined);
      assert.doesNotMatch(html, /Set your WordPress password/);
    } else {
      assert.equal(managed.ownerSetupUrl, origin + '/wp-login.php?action=lostpassword');
      assert.match(html, /Set your WordPress password/);
    }
  });
}
