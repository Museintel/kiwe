## Unreleased

- Forward one verified PDF attachment through compatible managed Key SMTP.

- Keep managed mail active until the client’s SMTP address is verified in WordPress. Show sender verification in Design Context and expose status through MCP.

## 8.0.0-rc.519 (2026-11-28)

- Use the Design Context business email for customer replies in WooCommerce.
- Forward ordinary Reply-To headers through compatible managed SMTP gateways.

## 8.0.0-rc.518 (2026-11-28)

- Add **Apps → Email** for site administrators, with sender settings and delivery diagnostics.
- Prepare new Key-enrolled sites to use a verified managed sender until the client chooses their own transport.
- Preserve one-click campaign unsubscribe headers through managed SMTP.

## 8.0.0-rc.517 (2026-11-28)

- Give verified Guest applicants independently reviewed article, product proposal and referral permissions.
- Share consent-based Guest referral links through DSA and report attributed registrations, paid WooCommerce orders and contributed product sales in Analytics and MCP.

## 8.0.0-rc.516 (2026-11-27)

- Add checkout savings, live amounts on native Bricks payment buttons and a responsive opt-in sticky order summary.
- Hide authored delivery sections for digital carts. Physical lines in mixed carts keep native shipping.

## 8.0.0-rc.515 (2026-11-27)

- Show Shiprocket setup in Kiwe Apps and expose connection status to permitted Store MCP users.
- Refresh native Bricks Shipping options and WooCommerce totals when authored checkout addresses, carts or shipping choices change. Add an optional product PIN-code estimate through the official Shiprocket plugin.

## 8.0.0-rc.514 (2026-11-27)

- Keep the native Bricks Checkout Coupon element and add an editable offers query for WooCommerce coupons selected by the store.
- Link a coupon to a paid Kiwe subscription product or variation and apply it through the verified paid term. Expose the listing and link through Store MCP authoring.

## 8.0.0-rc.513 (2026-11-27, candidate)

- Carry the native Bricks authoring reference and linked product control retirement into the membership checkout candidate.

## 8.0.0-rc.511 (2026-11-27, candidate)

- Keep unpaid subscription products in Bricks catalogues and keep paid membership groups out of the signed-in shopper's results.
- Show pending subscriptions in Profile with a way back to the existing approval. Preserve the guard against duplicate subscriptions.

## 8.0.0-rc.510 (2026-11-26, candidate)

- Reuse Bricks' Cart contents loop, Dynamic fragment and Cart quantity element in authored checkout.
- Switch eligible WooCommerce product variations and membership terms inside the order summary. Preserve quantity and refresh the totals, payment options and renewal consent.

## 8.0.0-rc.509 (2026-11-26, candidate)

- Limit simple and variable products, including subscriptions, to one purchase per account from Kiwe Store or MCP.
- Extend the native Bricks product query with one-time, subscription and combined views. Hide ineligible products for the signed-in shopper before pagination.
- Reject overlapping memberships at add to cart and validate purchase limits during cart updates and checkout.

## 8.0.0-rc.508 (2026-11-26, candidate)

- Use a shared Store release cache key for the checkout stylesheet and script so browsers can load the matching pair.

## 8.0.0-rc.507 (2026-11-26, candidate)

- Show only confirmed payment methods on authored checkout pages, including on the first load.
- Refresh the checkout total, payment methods and recurring quote after Cart DSA changes. Hold payment while cart changes are pending.

## 8.0.0-rc.506 (2026-11-26, candidate)

- Prefer native Bricks checkout coupon, cart total and terms controls where supported. Preserve existing checkout layouts.
- Apply a native Bricks coupon using the current Checkout DSA session and refresh the total and renewal quote.

## 8.0.0-rc.505 (2026-11-26, candidate)

- Author a checkout review in Bricks with Kiwe address, total, and recurring-term bindings. Fill private values from the current checkout session.
- Use Bricks attributes to open the DSA address editor, apply native WooCommerce coupons, and continue through an available payment gateway.

## 8.0.0-rc.504 (2026-11-26, candidate)

- Preserve browser history when a shopper continues from the Cart or Checkout sheet to the checkout page.
- Label the address sheet's first checkout step “Continue to checkout.”

## 8.0.0-rc.503 (2026-11-26, candidate)

- Keep subscription authorization and the verified Razorpay payment return in the website checkout.
- Open membership history, cancellation, pause, resume, and longer-term review in Profile.
- Show one account email editor in Profile.
- Let shoppers replace supported membership variations in the Cart sheet before reviewing the new total and billing terms.

## 8.0.0-rc.502 (2026-11-26, candidate)

- Add Hide Dock selectively in native App Settings and portable Dock profiles. Keep authored viewport attributes active by default.
- Prepare a reviewed, prepaid longer membership term from the buyer’s native Woo order. Keep current access through the paid date, stop the original renewals, and require fresh Razorpay authorization for the replacement.
- Show scheduled terms separately in Profile, add a paginated membership list, and expose the same plan review and approval through Store MCP.

## 8.0.0-rc.501 (2026-11-26, candidate)

- List native membership purchases and automatic renewal receipts under Daily → Orders → Subscriptions and permission-scoped Store MCP.
- Show purchased plan names in membership notices to the buyer and eligible staff.
- Load the buyer’s active memberships above recent orders in Profile. Open the buyer’s Woo order for confirmation before stopping, pausing or resuming renewals.
- Use each Woo product family and the optional Membership group to prevent overlapping recurring plans while allowing independent plans to coexist.

## 8.0.0-rc.500 (2026-11-26, candidate)

- Show Razorpay setup status in Kiwe Apps and Store MCP.
- Open the existing checkout sheet from the native WooCommerce checkout form and return saved details to the same page.
- Add an opt-in classic checkout summary, native coupon support on the Bricks shortcode route, and qualified Razorpay UPI/card choices alongside native COD.
- Author recurring terms on draft WooCommerce simple products and disabled variations. Expose native quote readback through Store MCP.
- Pilot subscriptions on the classic WooCommerce checkout with matching Razorpay Test Mode plans. Show the native first charge and separate renewal schedule, require fresh consent after a change, and resume approval from the customer's existing Woo order.
- Turning Kiwe Store off closes purchases of one-time products and subscriptions in WooCommerce.
- Respect the website setup chosen in Start on new managed sites. Services and portfolio installations omit WooCommerce. Membership setups enable native recurring product authoring.
- Let shoppers view their own paid memberships and stop automatic renewals in My Account. Allow eligible paid members to read selected native private pages.
- Use the bundled SVG sanitizer namespace from Bricks when importing compiled designs.

## 8.0.0-rc.499 (2026-11-25, candidate)

- Use an existing event session index to check protected incidents before retiring old page history. Preserve those pages when the lookup index is unavailable so other retention work can continue.

## 8.0.0-rc.498 (2026-11-24, candidate)

- Preserve native WooCommerce order payment permissions when Kiwe ownership is active.

- Add permission-scoped Design Context, website setup and Bricks document operations for Start and Kiwe MCP.
- Publish and restore individually reviewed Bricks pages, templates and homepage assignments through native WordPress owner approval.

## 8.0.0-rc.495 (2026-11-23, source candidate)

- Added an MCP package upload and a private Bricks preview for the exact approved draft import. The Framework workspace points site owners to the matching Seam draft download.

## 8.0.0-rc.494 (2026-11-23, source candidate)

- Add the `data-dsa-hide-dock` frontend attribute and its `cover` value for full-height sections. The behavior composes with first-scroll reveal and existing header launchers.
- Verify the normal public URL and clear host cache as part of a coordinated signed Core rollout.

## 8.0.0-rc.493 (2026-11-22, source candidate)

- Start downloading the existing Surface script sooner and keep the first Sheet press while the script loads.
- Open public Search while the private startup read is pending. A Search cart action waits for the current native session.
- Add optional first-scroll Dock reveal and portable Dock profiles through the authorized Dock workspace.

## 8.0.0-rc.492 (2026-11-22, source sync)

Published the reviewed WordPress source for the existing Core RC492 release, with Store 1.1.16 and MCP 1.0.0-rc.31. The combined source reproduces the signed Core ZIP using the Core profile builder. See the [RC492 source guide](docs/RC492-SOURCE.md) for artifact checksums and build instructions.

## 8.0.0-rc.454 / Kiwe1 final display correction (2026-10-29)

- Kiwe1 is accepted on the lab and all three named sites, with contextual conversations, feedback-derived testimonials, trusted native form identities, included Auth/Security Apps and native-capability Menu Edit. Store1.1.8, existing business state and Ascendants' Rank Math/native workflow remain.
- Normalize the bounded native Forms notification focus ID and decode WordPress title entities for the plain-text Comments/Reviews heading. The existing text-only renderer, moderation policies and unchanged PhoneKey engine retain their owners.
- Start9.9 and both existing Seam2.18.3 hosts are public. Native/source/browser/guest checks, authenticated recovery and exact hosted input/job retirement are accepted; original failures and limits remain in [the final release record](docs/KIWE-1-LIVE-2026-10-29.md).

## 8.0.0-rc.452 / Kiwe1 completion (2026-10-28, source candidate)

- Reuse one contextual native Comments/Reviews/Website conversation and live eligible testimonials. Website plan controls pinned, team-hearted and optional liked sources; existing native Bricks query/tags remain. Privacy, source changes and relevant native review settings invalidate only testimonial-tagged cache pages.
- Native saved form identity drives automatic private filters and team notices. Confirm the actual native insert before queuing; answers and contact data stay out of notices/public context.
- Included Auth and Security Apps offer one role-bound settings home. Ordinary clients cannot change providers or technical enforcement; secrets remain blank-preserve, stale/partial writes are checked and the tested PhoneKey engine remains exact.
- Contextual Menu Edit respects native object permissions and mandatory/optional editor policy. Start9.9/Seam2.18.3 add exact testimonial-source targets and native enquiry identities. Current tests and remaining lab/shared/live qualification are tracked in [the completion ledger](docs/KIWE-1-COMPLETION-2026-10-28.md). No production publication is claimed.

## 8.0.0-rc.451 (2026-10-28, unreleased Comments/Reviews candidate)

- One native contextual discussion DSA, existing PhoneKey verification/Skip, account-owned likes and reports, team hearts, root pins and private moderation. Ordinary PhoneKey says Subscribe Now; its tested engine, roles, passkeys and recovery stay unchanged.
- Daily Feedback is one newest-first timeline with likes, Post/Website/Store-only Product filters and role-scoped customer information. Native policies, reply hierarchy, publication and privacy ownership remain authoritative.
- Native form-validation errors become truthful REST refusals, with the draft retained. Missing phone delivery exposes only permitted moderation or the existing secure sign-in, and an unsubmitted draft stays editable. Uncertain Send retries retain their exact identity and body.
- Current development evidence and remaining installed/browser/performance/recovery gates are in [the lab ledger](docs/COMMENTS-LAB-DEVELOPMENT-2026-10-28.md). No production or shared publication; accepted450 artifacts remain immutable.

## 8.0.0-rc.450 (2026-10-28, live accepted on all three named sites)

- Home and Transition offer independent Glass/Solid background choices in App settings, sharing the Dock's material definitions and colour/blur tokens in early and lazy rendering. Original text roles, gesture cue, timing and load-bound/intentional-reading behavior remain.
- National/Dharwad use solid transitions and glass Home; Ascendants has both screens off and retains optional native WordPress with Rank Math. Every App/provider choice and original role/control/configuration remains.
- Source185, native material27, signed installation/boot, guest commerce, actual live control/computed-style review and exact recovery/cleanup pass. All15 inputs/11 jobs retire with independent zero-helper/sole-cron inventory. [Evidence and limits](docs/APPSHELL-MATERIALS-RC450-2026-10-28.md).

## 8.0.0-rc.449 (2026-10-28, live accepted on Ascendants)

- Optional dashboard mode keeps native WordPress login/dashboard entry for the technical owner and staff, and stops replacing native post/media/taxonomy routes or pruning their menus and toolbar. Kiwe remains an explicit toolbar destination. Mandatory mode, installed-app launch, native role/capability and protected-object boundaries remain unchanged.
- The Ascendants publishing regression is reproduced in the browser. Focused89/source184, hosted native66, actual browser, exact control/role preservation and cleanup pass. Full release and acceptance are tracked in [the correction record](docs/OPTIONAL-NATIVE-WORKFLOW-RC449-2026-10-28.md). No App version, content, policy or SEO provider change.

## 8.0.0-rc.448 (2026-10-27, live accepted)

- Search automatically includes assigned native tags and configured applicable public taxonomies, deduplicates text/tag matches, excludes protected content and offers bounded signed continuation. Latest retains chronological order; Popular progresses through ranked recent candidate windows. Native assignment/removal invalidates the existing cache owner. Per-root cancellation and expiry protect the search client from stale results and continuations.
- Super Admin can require the Kiwe staff dashboard or retain native WordPress dashboard entry with a Kiwe toolbar shortcut. The existing ownership policy owns this private choice; staff capabilities, native editors and explicit installed-app launch remain. Target authorization is recorded for Ascendants optional and Dharwad/National mandatory. [Decision](docs/decisions/2026-10-27-tag-search-dashboard-policy.md). Source184, signed lab/native/guest/browser/provider checks and authorized deployment to all three sites pass. Rank Math and native roles/settings remain on Ascendants, with Store/SEO absent. Complete owned-input/job retirement and immediate recovery remain. [Live evidence](docs/CF1-SEARCH-DASHBOARD-RC448-2026-10-27.md).

## 8.0.0-rc.447 (2026-10-27, live accepted)

- APP120 reduces proven same-parent inline CSS repetition through native WordPress metadata, preserving Bricks' loading mode, designer styles, builder, security and commerce paths.
- Bounded signed removal plans prevent repeated parsing; small stylesheets and unsupported/busy/error paths retain current native CSS. No new public files, visitor identity, job, table or settings control.
- Source187 composed, native component proof,15 responsive CSS fixture pairs, signed-package installation, actual installed routes/guest checkout and505 final preservation pass on the lab. Exact immediate Core446 recovery,1261 retirement and independent zero-owned-input/job closure pass. The approved rollout is accepted on National and Dharwad with all Apps/settings retained: four National routes reduce; its category retains native CSS, and five smaller Dharwad routes bypass. Native final19,606/6,022, guest required-phone checkout, fresh live desktop/phone review and complete13-input/14-job recovery/retirement pass. [Live evidence](docs/SHARED-PERFORMANCE-RC447-LIVE-2026-10-27.md). [Batch evidence](docs/SHARED-PERFORMANCE-APP120-2026-10-27.md), [runtime ownership](docs/SHARED-CSS-RUNTIME-CONTRACT.md).

## 8.0.0-rc.446 (2026-10-26, live accepted)

- PT5 guards native saved-list changes with explicit conflict/storage errors, browser confirmation/rollback and an incremental private report. Native permissions, shared attributes, ordering/list limit and dormant Store data remain.
- Explicit privileged preparation alone creates the derived report cache. Visitor saves never perform report aggregation or schema/job creation. Actor/content invalidation, exact complete rankings and bounded cache retirement are qualified on native MariaDB.
- Composed186 source entries,52 installed-artifact native checks, fresh desktop/phone wishlist/bookmark interactions, guest checkout and551 final preservation pass. Exact original saved rows are restored. Immediate Core445/native App recovery,1,159 authenticated offline members and18 protected inputs remain; all18 public inputs/17 temporary jobs retire, with original lab inventory exact. The named rollout is accepted on both stores: native final19,550/6,025, original saved-list/business/App preservation and actual guest checkout pass. Immediate Core445,2,270 authenticated offline originals and10 protected operator inputs remain; all ten live public inputs/jobs retire and original inventory matches. PT6 Key storage is the sole unstarted development batch. [Live acceptance](docs/PONYTAIL-PT5-RC446-LIVE-2026-10-26.md). No global feed, commit or push. [Evidence and limits](docs/PONYTAIL-PT5-SAVED-ITEMS-2026-10-26.md), [live review](docs/PONYTAIL-PT5-RC446-LIVE-REVIEW-2026-10-26.md).

## 8.0.0-rc.445 (2026-10-26, live accepted)

- PT4 gives campaign, first-publication and legacy push jobs a unique fenced claim in their existing private option row. Conditional progress, completion, cancellation, resume and release preserve a successor; uncertain recipients/devices are committed before I/O and are not automatically replayed. Batches stop between calls after a bounded runtime.
- Terminal jobs retain resumable history persistence; public job projections omit claims. Push cleanup respects active ownership, and ordinary non-autoload job writes avoid invalidating WordPress's full options cache. No visitor-path lock, new table or external service is added.
- Article audience-query failures leave their jobs pending. Push public points pad legitimate short OpenSSL P-256 coordinates while retaining strict input/key validation. Existing valid enrolments, provider policies, consents, Apps and commerce remain.
- Composed185 source entries,49 focused/50 existing cases,47 native SQL/mail/push checks and guest checkout pass on the lab. The approved Core-only rollout is accepted on National and Dharwad: native final19,548/6,023, original business/settings/App preservation and actual guest checkout pass. Exact immediate Core444/native App recovery,2,284 authenticated offline originals and13 protected inputs remain. All ten public inputs/ten temporary jobs retire; independent original roots/sole cron match. The initial stale National response stays failed; one unidentified native backup is preserved. PT5/PT6 are unstarted. No global feed, commit or push. [Source/lab evidence](docs/PONYTAIL-PT4-WORKER-OWNERSHIP-RC445-2026-10-26.md), [live acceptance and limits](docs/PONYTAIL-PT4-RC445-LIVE-2026-10-26.md).

## Store1.1.6 (2026-10-26, live accepted; Core444 unchanged)

- Cart additions and positive quantity changes honour native Woo validation, readable denial notices, backorders and stock shared across variations. Failed native mutations no longer claim success; unavailable items remain removable. Key-only quantity requests restore the native session before lookup.
- Cart plus controls follow native purchase maxima, shared stock and the existing99-unit route limit. Pricing, provider settings, checkout fields, browser assets and the complete Core authoring flow remain.
- Composed180 source behaviour gates/four syntax groups,73 focused checks,73 actual native checks per captured store profile,43 native totals/discount checks and actual guest HTTP pass on the lab. The approved Store-only rollout is accepted on National and Dharwad: native final19,541/6,016, exact original settings/business-state preservation and actual guest checkout pass. Core444 and the other four Apps remain exact. Store114/Core443 immediate recovery,79 authenticated offline evidence members,13 protected inputs and independent zero-owned-input/job closure remain; all12 public task inputs/14 jobs retire. Original failed guards and their bounded operator corrections stay explicit. [Source/lab evidence](docs/PONYTAIL-PT3-NATIVE-CART-2026-10-26.md), [live acceptance and limits](docs/PONYTAIL-PT3-STORE116-LIVE-2026-10-26.md).

## 8.0.0-rc.444 (2026-10-26, live accepted)

- PT2 makes permanent-key/capsule creation, revocation, accounting and expiry pruning conditional on the current native option snapshot. Bounded retries revalidate scope, expiry, revocation and request budget; failure cannot falsely confirm authentication, revocation or secret issuance. Existing formats, hashes and independent App settings remain.
- PhoneKey token and OTP consumers require one eligible unused/unexpired claim before effects. Existing password, signature, role, TOTP, enrolment and WordPress session authorities remain. No schema, provider, content or public asset change.
- Composed 179 behaviour gates/four syntax groups, 65 focused checks, signed installation568/seven boot, native credential/identity79, actual guest cart/checkout and final preservation/recovery96 pass on the lab. The founder-approved Core-only rollout is accepted on National and Dharwad: all five Apps/settings and captured native business/credential state remain, native final 19,547/6,022 and actual guest checkout pass. Exact immediate Core443 recovery and 2,275 authenticated offline originals remain; all ten public inputs/ten jobs retire and independent original-root/cron closure passes. Original source/fixture/provider/public failures stay explicit. [Source/lab evidence](docs/PONYTAIL-PT2-CREDENTIAL-STATE-2026-10-26.md), [live acceptance and limits](docs/PONYTAIL-PT2-RC444-LIVE-2026-10-26.md).

## 8.0.0-rc.443 (2026-10-26, live accepted)

- PT1 repairs the audited public SiteGraph password boundary and saved-item object-read boundary through one Core native visibility policy. Public queries exclude protected records before pagination and recheck records before serialization; Design Context's larger administrator exports remain public-only.
- Personal bookmarks/wishlists recheck WordPress read permission and protected parents without deleting dormant or newly private saved rows. Ordinary public content, authorized authors/administrators and Store-off Core bookmarks retain their existing owners and contracts.
- Forty focused synthetic cases, composed full source qualification, signed package verification and native WordPress boundary/preservation checks pass on the lab. The founder-approved Core-only rollout is accepted on National and Dharwad: all five App versions/settings and captured native business state remain, actual guest cart/checkout/removal passes, authenticated immediate Core442 recovery remains, and every owned hosting input/job retires. [Source/lab evidence](docs/PONYTAIL-PT1-VISIBILITY-RC443-2026-10-26.md); [live acceptance, original public failures and limits](docs/PONYTAIL-PT1-RC443-LIVE-2026-10-26.md).

## 8.0.0-rc.439 (2026-10-25)

- Qualify the independent Guest/AI/SiteGraph Apps, no-Setup navigation, shared responsive account header and native checkout/saved-cart work on the lab. Store/Guest1.1.1 correct invisible native checkout selection marks and carry their dependent builds; SEO/AI/SiteGraph stay1.1.0. Prior signed releases remain unchanged.
- Final source/native update/recovery and lab qualification pass. Founder-approved Core439 and all five Apps are now live on National and Dharwad; native phone is Required, original business data/settings remain and fresh owner/guest responsive reviews pass. Recovery custody and zero-owned-helper/job cleanup are complete. [Live acceptance and limits](docs/APPS-RC439-LIVE-2026-10-25.md).

## 8.0.0-rc.438 (2026-10-25)

- Final physical profile for the five independent Apps; retain the full Core authoring context and add Guest/SiteGraph availability to same-site settings recovery with readable labels.
- Qualified on the lab, then superseded by the browser-found native-control presentation fix in RC439. The compatibility bridge is RC437. No production change or public Core feed publication. [Current scope](docs/WORKSPACE-APPS-CHECKOUT-2026-10-25.md).

## 8.0.0-rc.437 (2026-10-25)

- Candidate only: unify private native/React headers and the Account menu, move App settings/native WordPress navigation into it, remove Setup and keep context progress on Home.
- Extend the independent App platform to Guest, AI and advanced SiteGraph workspaces. Preserve the full factual graph, Design Context, external authoring, passive Guest records, accounts and bookmarks in Core. Keep the prior Store/SEO catalogue separate; API2 releases require the newer Core.
- Present native Woo checkout phone/company/address-line-two controls and show actually captured encrypted checkout details in private saved-cart reviews, with exact active-session fallback and a nonblocking final draft flush. Base cart schema4 remains compatible with previous Store code.
- Move SEO handover UI out of AI; expose write-only provider setup and bounded existing AI controls. No paid provider request runs on opening the workspace.
- Source, lab, signed distribution/recovery and a concrete live review remain pending. Production is unchanged. [Scope](docs/WORKSPACE-APPS-CHECKOUT-2026-10-25.md).

## 8.0.0-rc.436 (2026-10-24)

- 25 October live acceptance: AP126 completes the approved Woo11.2.1/database prerequisite and independent Store1.0.0/SEO1.0.0 migration on National and Dharwad. Native/public guest flow, original business data and encrypted recovery/retirement pass. Runtime artifacts stay exact; final fresh browser capture remains unverified. [Deployment record](docs/APPS-RC436-LIVE-2026-10-25.md).

- 25 October qualification: physical Core436 with native-updated stable Store1.0.0/SEO1.0.0 is accepted on the lab. Complete selected-source qualification, exact signed ZIP reproduction, stable native updates/recovery/preservation and guest/account purchase checks pass. Start9.7 and Seam2.18.1 are public; task-owned helpers/jobs and5480 obsolete entries retire after encrypted offline recovery. Named live rollout and unavailable final Chrome visual capture remain explicit in the [review](docs/APPS-RC436-LIVE-REVIEW-2026-10-25.md).
- Make the development-only checks portable: own the DOM fixture dependency, select PHP through the configured runtime/PATH, sort the commerce inventory independently of filesystem order, and update the obsolete WhatsApp assignment assertion to the existing shared reminder loop. Ten affected checks pass with no runtime/package changes. The first Linux CI failure is retained and the correction requires a fresh CI result.
- Distinguish verifying/reinstalling an already installed App from a new install or update in the client review. Preserve all native software actions and settings.
- Actual fresh Windows WordPress7.1.3/MariaDB11.8.3 fixture installs official Woo11.2.1 and signed StoreRC2 through seven native dependency steps across12 requests; Core-only starts with both Apps/Woo absent. This proves native dependency orchestration, not Linux quota or public latency.
- RC435 native migration/cache/feed29 and final preservation67 pass; the private signed bootstrap fatal recovers with a healthy following native request. RC436 final native acceptance and publication are recorded above; final visual capture is unverified. No production or public MU feed change.

## 8.0.0-rc.435 (2026-10-24)

- Give the physical Core profile a distinct immutable release after the qualified RC434 bundled compatibility bridge. Runtime behavior matches RC434; Core excludes 45 Store/SEO engine files and selects the profile-specific update feed.
- RC434 passes 179 source gates and the lab compatibility install (682 checks), fresh boot (7) and native cart (43). RC435 cutover and remaining AP acceptance are under qualification; production stays RC427 and the public MU feeds remain unchanged.

## 8.0.0-rc.434 (2026-10-24)

- Keep legacy bundled and independent Core update pointers separate without adding a client setting. Physical Core refuses bundled replacements, and the metadata cache follows its profile and selected channel.
- Preserve the old bundled feed until each website completes a reviewed App migration. No public MU channel is published by this candidate.

## 8.0.0-rc.433 (2026-10-24)

- Restore the pre-update native activation choice after WordPress silently deactivates a plugin during an interactive upgrade; still require a fresh full boot before acceptance.

- Prepare Start 9.7 optional App capability guidance and backward-compatible sanitized Seam snapshots; publication remains separately verified.

- Keep Design Context and Site Graph usable while a physically installed Store App is disabled: do not construct its pairing-offer projection.
- Keep independent native tag-group bindings in Core, including when Store is absent or off.
- The native physical Store-off case reproduced the defect; the new candidate requires complete source and native requalification.

## 8.0.0-rc.432 (2026-10-24)

- Admit independent Apps only at the per-App versions required by this Core implementation; the signed physical manifest and runtime use the same generated floors.
- Clear completed installer plans and distinguish first-install removal from previous-version recovery.
- Count normal SEO plugin files when checking inactive authoring flows.
- Qualification candidate only: physical migration and native update/recovery acceptance remain open.

## 8.0.0-rc.431 (2026-10-24)

- Move durable App staging, boot markers and App/Core rollback copies outside WordPress updater scratch. Use site-bound private storage outside the document root, preserving the existing backup location and strict legacy preboot recovery. Native updater scratch cleanup must not erase a current download or immediate recovery.

## 8.0.0-rc.430 (2026-10-24)

- Admit authenticated native software managers to catalogue maintenance through the protected REST journey. Opening the Apps library checks its bounded metadata cache; visitors and operational staff gain no installation authority.

## 8.0.0-rc.429 (2026-10-24)

- Continue AP01–AP06 lab qualification. Resolve the Core enhancement service explicitly after SEO extraction; retain the immutable RC428 failure and its immediate recovery. Physical Core cutover and publication remain pending.

## 8.0.0-rc.428 — independent Apps candidate (24 October 2026)

- Prepare the original AP01–AP06 platform: versioned providers, physically separate Core/Store/SEO build profiles, a cached signed catalogue, native resumable dependency installation and independent WordPress updates.
- Preserve complete Core Design Context, authoring, bookmarks, record privacy and exact search-state recovery. Core and App code writers share one lease; each App retains its immediate code recovery without restoring a business database.
- Source implementation and qualification are in progress. This entry does not certify installation, native recovery or publication. National/Dharwad and the lab remain signed RC427 until separate recorded deployment. [AP outcome ledger](docs/AP-PLATFORM-2026-10-24.md).

# 8.0.0-rc.427 — client App setup route (24 October 2026)

- Founder-approved RC427 is live on National and Dharwad with Store/SEO enabled and original settings preserved. Native/guest/public/discovery checks and final retirement pass; immediate RC421 recovery remains. [Live acceptance](docs/STORE-APP-RC427-LIVE-2026-10-24.md).

- Admit the exact existing App setup page for accounts already allowed by the App workspace. The outer client guard no longer blocks Home/Dock/appearance controls while Store is off. Author and unrelated-route denials remain. This supplements the local Store App candidate; RC426 stays immutable. Full 178-gate current source, fresh native and restricted-client browser qualification pass. Final original-state restoration and 1,725 retirement checks pass; production is unchanged. [Evidence](docs/STORE-APP-RC427-2026-10-24.md).

# 8.0.0-rc.426 — local Store App and connected applicability (24 October 2026)

- Move the existing Store settings to App → Store. Existing Woo sites default on; non-Woo sites remain off. The local switch preserves native products, orders, store configuration, saved lists, contact choices and business context.
- Admit ecommerce workers and routes only while Store is active. Dock/cart sheets, wishlists, product queries, Store/FSSAI setup, commerce notifications and client operational tasks follow the same state. Core bookmarks, users, general analytics, complete authoring context and security/recovery remain available.
- Preserve hidden Dock/context/preference choices across Core saves. This is a bundled optional engine; remote App installation/update packaging is separate. Accepted as part of signed RC427 on the lab; production is unchanged. [Boundary](docs/decisions/2026-10-24-local-store-app.md).

# 8.0.0-rc.425 — complete authoring context without SEO (24 October 2026)

- Keep Search & sharing in guided Design Context and preserve the same context readiness with Kiwe SEO off or another provider active.
- Move the existing passive saved-report reader/validator into Core and let the active worker reuse it. Complete Design Context exports retain their saved evidence without loading an SEO worker or queuing a refresh while inactive.
- Preserve existing Site Graph/MCP, Start command and Seam/Bricks binding schemas and permissions. Signed RC425 is accepted on the lab with identical context/contract hashes across on/off/provider cases, actual client review and completed retirement. Production is unchanged. [Evidence and limits](docs/CONTEXT-INDEPENDENCE-RC425-2026-10-24.md).

# 8.0.0-rc.424 — native SEO App form admission (24 October 2026)

- Apply the same exact owner permission to the native Home fallback form and the tested REST switch. Preserve native method, nonce, origin and stale-state checks.
- The engine and dashboard presentation remain identical to RC423; this closes the additional native form route found in the final policy audit. Signed RC424 is accepted on the lab with actual client REST/native-form checks, exact native preservation and completed operator retirement. Production remains unchanged. [Evidence and limits](docs/SEO-APP-RC424-2026-10-24.md).

# 8.0.0-rc.423 — SEO App client route (24 October 2026)

- Admit the exact SEO App POST through the existing client workspace permission; preserve role, suffix, nonce, origin and stale-state denials.
- Apply the shared Home tile typography to the App card body. No new visitor asset or business setting.
- Supersedes the lab-only RC422 candidate after browser testing found the central client REST guard denial. No live site has received either candidate.

# 8.0.0-rc.422 — local SEO app admission (24 October 2026)

- Add Home → App → SEO with one native activation choice, muted off/provider-owned states and existing role permissions. Remove the competing SEO activation control from AI preferences.
- Defer SEO engine construction until ordinary plugins load; off/external-provider requests omit Kiwe SEO output, sitemap/News, redirect, migration, refinement and checklist hooks. Preserve saved state and native external-provider ownership.
- Keep explicit content/term noindex choices in Core when no SEO provider is active. Refresh native rewrites once on eligible administration after a confirmed app change, never on visitor rendering.
- This is a bundled local execution boundary, not independent app download/update packaging. Source/lab qualification is in progress; production remains RC421 on the stores and unchanged on Ascendants.

# 8.0.0-rc.421 — conservative dynamic-style boundaries (live accepted)

- Keep full native CSS for dynamic tags with fallback arguments, hyphenated/Unicode fields and quoted data values. Bound ambiguous style and class inspection without enumerating the dynamic-tag catalog on visitor requests.
- Final signed RC421 passes native, browser and actual-version three-pair lab qualification. Median render CPU reduces 7.9–13.3% on Home and 15.6–23.4% on Shop while exact native CSS/content/state stays intact. The founder-approved exact package is accepted on both production stores with native/browser preservation and complete retirement. [Live evidence and remaining latency limits](docs/PERFORMANCE-RC421-LIVE-2026-10-24.md).

# 8.0.0-rc.420 — existing Bricks compatibility (lab candidate)

- Extend invariant loop-style reuse to the actual Bricks2.3.4 and2.3.11 versions after eight original-source lab profiles preserve exact CSS, product links, images and native state. No theme upgrade or live write.
- RC420 source/native qualification passed; RC421 supersedes it with conservative dynamic-style handling and final acceptance. RC420 is the immediate private code rollback.

## 8.0.0-rc.418 — 2026-10-23

Resolve WooCommerce availability after regular plugins load and construct store services on demand. Non-store visits omit Woo callbacks, store workspace and cart refresh requests while retaining account, search, bookmarks, notifications and explicitly configured generic reporting. Stores retain automatic saved-cart capture, native prices and checkout authority. [RC418 qualification and deployment state](docs/CONDITIONAL-RUNTIME-RC418-2026-10-23.md).

## 8.0.0-rc.416 — 2026-10-23

Open the shared screen immediately while private startup data is pending. Hydrate only its current lifecycle, retaining the existing Sheet, history, scroll and native account/cart owners. Closing, switching screens and a newer journey cancel stale completion. Failed private reads expose a bounded explicit retry rather than guessing guest identity. Dock and attributed launchers share this owner. Retain RC415’s head-printer repair, intentional transition reading and bounded native cart work. Signed RC416 is accepted on lab, National and Dharwad with native/browser evidence and exact retirement; physical cross-document reading and separate native page/cache/media work retain their explicit limits. [Acceptance](docs/APP115-RESPONSIVENESS-RC416-2026-10-23.md).

## 8.0.0-rc.415 — 2026-10-23

Use the canonical DSA_DIR when printing the early transition reader. RC414 remains a lab-only failed candidate: syntax and source gates missed the undefined alias in the rendered head. A new actual-printer regression and native frontend boot check cover it. Keep RC414’s scoped reading and bounded cart-work changes for fresh native/browser qualification.

## 8.0.0-rc.414 — 2026-10-23

Use readable active-colour transition facts and preserve an explicit hover, touch hold or keyboard read across a native document change while the next page loads immediately. Normal navigation retains zero dwell; release and cancellation cannot replay a reader on a later visit. Home presentation remains unchanged.

Remove two full Cart reads from ordinary pageshow, retain one fresh private hydration for back/forward cache restores, and reuse a completed native Woo mutation calculation in its full response. Read-only startup admin-Ajax defers the technical editor while retaining original cookie, origin and no-store boundaries. Stock, pricing, fees, discounts, shipping, fragments and other administration remain native. Browser and native performance evidence remain distinct.

## 8.0.0-rc.413 — 2026-10-23

Android install actions call an available native browser prompt directly in the icon activation stack. Remove the extra Kiwe OK screen; keep honest browser guidance when direct installation is unavailable. Shared Home/footer install groups explain Home Screen installation and optional notifications inline. iOS help no longer selects external-notification preferences, respects the explicitly chosen platform and describes current Share/Add to Home Screen steps.

Start native page requests immediately and release transition screens synchronously when content is ready. Retire legacy dwell timers, pointer-hover holds and competing post-ready view animations. Message selection avoids consecutive repeats across documents. Home setup clearly distinguishes website entry from later inactivity. No new navigation engine, poller or permission master is added.

Defer the technical Admin class on public requests, preserving full admin/admin-Ajax registration and the original authorized frontend-toolbar callback. This avoids parsing the approximately 700 KB class on ordinary public requests, including hosts whose OPcache file-size ceiling excludes it. Performance and compatibility acceptance remain separate from source-size measurements.

## 8.0.0-rc.412 — 2026-10-23

Let Home return after each uninterrupted inactivity interval rather than consuming its browsing-session eligibility. Keep only the optional immediate entry welcome session-limited. Suspend the timer while a sheet is open, restart a full interval on dismissal, and invalidate a pending lazy appearance when browsing resumes. Keep existing typing, hidden-tab and protected-task guards and the ten-second default.

Restore Home's original differentiated supporting-text and accent-clock colours by removing the later uniform dark-text override. Retain transparent glass, the upward cue, keyboard/swipe dismissal and existing install actions. App setup now describes recurring inactivity and exposes its interval for either entry choice. No business-data, setting, schema or permission migration is introduced.

## 8.0.0-rc.411 — 2026-10-22

Let Menu links inherit their actual content owner’s readable foreground, including the native light/dark presentation. The decorative hero colour and the root Surface foreground are not reliable Menu text owners. Retain RC410’s normalization of WordPress string account references and all RC408 App/Users/Navigation corrections.

## 8.0.0-rc.410 — 2026-10-22

Normalize WordPress-localized account references before opening Users. A missing string zero must not claim an unavailable user, and a real string ID must open the correct account above the collection. Retain the readable Menu correction.

Use the shared Surface foreground for Menu links and their hover blend. Actual lab review found that the decorative 18%-opacity hero text default made navigation unreadable. Native dark/light presentation and brand hover remain the styling owners; no stylesheet or per-screen asset is added. Retain all RC408 App/Users/Navigation corrections.

## 8.0.0-rc.409 — 2026-10-22

Use the shared Surface foreground for Menu links and their hover blend. Actual lab review found that the decorative 18%-opacity hero text default made navigation unreadable. Native dark/light presentation and brand hover remain the styling owners; no stylesheet or per-screen asset is added. Retain all RC408 App/Users/Navigation corrections.

## 8.0.0-rc.408 — 2026-10-22

Place Media in Work, Users in Daily and Backups in Organize. Users reuses the semantic activity stack, native newest-first query and PhoneKey verification state, with one role/object-scoped new-account notice in the shared dashboard/DSA inbox. Account links preserve the whole collection. Accept the native one-argument verification event.

Move highlighted layout into Appearance, expose actual brand/accent swatches, and remove the Profile audience control. Native menu groups own their page guides in Navigation, with atomic selected saves and original-menu labels. Resolve Dock corner aliases at their shape owner so separated Pill/Box/Square layouts agree. Shared side-sheet dismissal bars move to the inner vertical edge while bottom sheets retain their top bar.

## 8.0.0-rc.407 — 2026-10-22

Resolve parameterized Sheet token aliases at the Surface that owns duration, height and width. This corrects the browser-observed frozen 320ms fallback and preserves one native modal/scroll owner. The local radius alias stays with its overlay. No additional stylesheet or per-screen workaround is introduced.

## 8.0.0-rc.406 — 2026-10-22

Preserve existing Dock visibility when upgrading older settings. Give the shared sheet one backdrop owner so Dim does not retain a second blur; side-sheet edge and inset placement now differ visibly. App appearance uses Classic/Modern theme names, contextual accessible Highlight labels and clear Fast/Standard/Slow choices. RC405 remains the first lab candidate; source/native/browser acceptance of this revision is recorded separately.

## 8.0.0-rc.405 — 2026-10-22

Unify client Dock and Appearance controls under Setup → App, retain native menu editing in Navigation, and show small option sets as visible radios. Transition screens choose animation or administrator messages with title placement; retire inactive duplicate switches, preserve fixed message identities and impose no navigation wait. Correct presentation cache invalidation, true Dock-only visibility and meaningful shared side-sheet width. Existing Home, consent and commerce owners remain intact. Lab qualification and live approval are separate; see [App control clarity](docs/APP-CONTROL-CLARITY-2026-10-22.md).

## 8.0.0-rc.404 — 2026-10-22

Follow the founder’s glass direction: lower the Home backdrop from the RC402/403 94% surface wash to 68%, cap its blur at 6px and retain fully readable shared text tokens. The underlying site remains recognizable while Home is open. The separate transition owner already has a transparent background and retains page readiness authority. Keep the approved no-button swipe/scroll/keyboard entry, reduced-motion-aware bounce, once-per-session rule and 10-second inactivity default. The final lab uses delayed 10-second Home as requested; both live sites remain RC392 pending App review and approval.

## 8.0.0-rc.403 — 2026-10-22

Apply the founder’s no-Continue direction to the separate delayed-Home renderer as well as the initial server screen. Both now use matching accessible swipe/scroll/keyboard instructions and heading semantics; their existing shared focus, motion and dismissal owner remains unchanged. Add an actual delayed-renderer regression so a button cannot survive in only that path. RC402’s phone readability, motion preference, scrolling, keyboard and no-repeat checks pass. This final parity delta requires its own signed lab qualification; both live sites remain RC392 pending the concrete App review and new approval.

## 8.0.0-rc.402 — 2026-10-22

Remove the added Continue button following the founder’s correction. Home retains swipe/scroll/keyboard entry, takes focus itself, and gives a gentle upward bounce cue that stops during dragging/dismissal and respects reduced motion. The instruction is available to assistive technology. The phone review also found instructional text using the deliberately faint decorative hero token; pair Home’s readable text and glass background with existing Seam text/surface tokens. Immediate and delayed Home share this renderer. RC401’s once-per-session entry, inactivity guards and independent transitions remain unchanged. Source/lab qualification and live approval are separate; both live sites remain RC392.

## 8.0.0-rc.401 — 2026-10-22

Correct RC400’s mistaken per-page Home behaviour. The existing browsing-session marker now gates both the immediate welcome and inactivity path; it is consumed only after Home actually enters its surface mode. Previously seen server markup stays hidden before paint and is removed without locking the page. Navigating, refreshing, or waiting again after dismissal does not reopen Home. Transitions keep their separate page-navigation owner. The settings explain the two alternatives and show the delay only for delayed entry. Browser access has recovered; current lab review and new live approval remain pending. Both live sites remain RC392.

## 8.0.0-rc.400 — 2026-10-22

Follow the founder’s clarified Home model: one Show Home DSA choice, an independent Show before the page loads choice and a 10-second inactivity default. Before-load Home is rendered immediately while the page loads behind it; with that choice off, Home waits for inactivity. Remove the old first-visit option and after-load timing selector. Preserve explicit existing inactivity intervals, resolve legacy choices without writing on reads, keep install buttons independent and retain protected-flow, typing, open-sheet and hidden-tab guards. Include the Home choice in the existing typed settings recovery. RC399 passed 648 installation, 12 boot and 53 native checks; final Home/runtime and responsive review remains lab-only. Both live sites remain RC392.

## 8.0.0-rc.399 — 2026-10-22

Keep Setup App and Daily App at their own dashboard destinations, with no duplicate view tabs. App settings and the existing Cart display, Checkout policy and website email settings use plain sections. Daily App shows compact stacked device cards, native semantic colours and shared review/filter dialogs; analytics totals stay in Analytics. Notifications and history share a stacked timeline and current native order status. A saved-cart notification opens its review over the full collection rather than applying a hidden cart-ID filter. RC398 passed 648 installation, 12 boot and 53 native checks with exact original settings/audience preservation. This UI follow-up requires its own lab review; both live sites remain RC392.

## 8.0.0-rc.398 — 2026-10-22

Keep App saves within the existing exact recovery contract: whole-second inactivity intervals and download URLs of at most 1,200 bytes. Reject malformed API values before persistence or cache invalidation. The editor already uses whole seconds; this closes the native API/recovery mismatch without adding another settings owner. RC397 was signed offline and never installed; the final lab/native review and named live approval remain pending.

## 8.0.0-rc.397 — 2026-10-22

Invalidate the existing native LiteSpeed page cache after a successful bounded App save, because Home markup and install-action visibility are server-rendered. Failed/stale/unauthorized saves do not purge. This is an admin-save action, without visitor polling or a new cache service. RC396 passed 648 installation, 12 boot and 49 native checks; this final cache-invalidation delta requires its own artifact and native requalification. Both live sites remain RC392.

## 8.0.0-rc.396 — 2026-10-22

The phone review exposed low contrast in the legacy iPhone guide and an unsolicited notification reminder when closing installation help. Reuse its native neutral panel action, explain sign-in separately from optional notification delivery, and resume iOS notifications only for a visitor who already chose that channel. Closing help does not establish an install report or permission. Preserve custom authored screen copy. Native roles/activity and actual responsive requalification follow; both live sites remain RC392.

## 8.0.0-rc.395 — 2026-10-22

Admit the exact protected App-save route through Kiwe's existing client workspace guard, and allow the maintained public app-activity owner to serve authenticated nontechnical roles. Each handler retains its native nonce/origin/mutation, capability, field, rate and identity checks. RC394's real Client Admin save correctly exposed the missing outer route admission; its cleanup preserved original native settings and audience state. Both live sites remain RC392.

## 8.0.0-rc.394 — 2026-10-22

Use the existing client business-context capability for App setup/menu access and the notification-policy capability for authorized private audience preparation. Actual lab Client Admin rehearsal exposed that WordPress technical `manage_options` is deliberately unavailable to this role. Preserve that technical boundary, public migration denial and the separate audience permissions. RC393 remains the immutable failed lab candidate; both live sites remain RC392.

## 8.0.0-rc.393 — 2026-10-22

APP109 candidate: one native Setup App editor, Home timing and guarded idle return, transitions and feedback; reusable iPhone/Android install icons/actions and Start 9.6 footer guidance; sticky app membership, throttled native app observations, private Users filter/last use, Daily arrivals and truthful analytics. Standalone sign-in remains required; external notification choices remain optional. New schema is prepared by an authorized private request and preserves existing rows. Source/lab qualification and production approval are pending; no live publication is claimed.

## 8.0.0-rc.392 — 22 October 2026 (accepted on lab, National and Dharwad)

- Extend the RC391 Daily/capture candidate to native classic Woo checkout contact updates and validated Store API customer changes. Keep anonymous-to-account cart continuity in the existing Woo session while separating different shoppers on a shared IP. The exact signed candidate passes 640 installation, seven boot, 37 native and 15 acceptance/preservation lab checks and actual desktop/phone review. Retain initial fixture/bookkeeping refusals; only the named fixture's derived Bricks media stamp is normalized. Founder-approved rollout passes 644 installation/11 boot checks per site and independent preservation of 159 documents, 515 controls, roles and taxonomy. National has core capture/schema 4/hourly maintenance and its Forms badge shows two arrivals; Dharwad preserves 99 saved-cart rows. Six public routes and private UI checks pass. All lab examples, owned helpers/jobs and 1,668 superseded runtime files retire with authenticated offline originals and current RC390 rollback retained; 20 local inputs have verified protected custody. No public feed, order or delivery. [Evidence and limits](docs/DAILY-ARRIVALS-AND-CART-JOURNEY-2026-10-22.md).

## 8.0.0-rc.391 — 22 October 2026 (source and lab preparation)

- Make saved-cart capture core without an on/off control, with private automatic schema preparation. Add native enquiry badges and capability-scoped Daily arrivals using signed per-account visit ceilings. Show known/unknown contact tones and distinct checkout-sheet/page stages in saved carts; protect separate Woo sessions on a shared IP, native totals and consent. Support exact schema-3/4 recovery without copied phone authority. Native and responsive acceptance remain pending; both live sites remain RC390. [Scope and current evidence](docs/DAILY-ARRIVALS-AND-CART-JOURNEY-2026-10-22.md).

## 8.0.0-rc.390 — 22 October 2026 (accepted on lab, Dharwad and National)

- Preserve quoted PHP/JSON string types during recovery URL migration, including scalar-looking style text. Count logical serialized nodes once without increasing the existing limits. The original implementation demonstrably refuses the new regression;74 corrected source checks and all87,870 authenticated actual-source row transformations pass. Native restore/ownership, isolated activation, exact preboot reversal and51 paused Store checks pass; newer-state refusal remains strict and complete postboot custody precedes explicit fixture cleanup. The171-check baseline, signed lab644 installation/seven boot checks and independent final3,378 checks pass. The founder-approved exact runtime is now on both live sites:644 installation/seven boot checks each, preserved159 authored records/515 settings/all captured roles,14 public routes, two private native checkout redirects and5,718 final retirement checks pass. No public feed is published. [Live handover and task22 disposition](docs/KIWE-RC390-ROLLOUT-2026-10-22.md). [WO107 evidence and limits](docs/WOO-RESTORE-REHEARSAL-2026-10-21.md).

## 8.0.0-rc.389 — 21 October 2026 (accepted on lab, Dharwad and National)

- Pass a mutable upload descriptor to WordPress's by-reference sideload API. Actual lab Media import exposed a PHP error before attachment registration; private progress and exact cleanup were retained. Keep the native original-file, metadata, reuse and recovery checks. Correct the synthetic PNG's CRC separately; it did not cause the API error. Both production sites remain unchanged.
- Fresh171 source gates,644 deployment/seven boot,118 actual native import/interruption/reuse/undo and102 untouched real compiler ZIP roundtrip checks pass on the lab. All owned transport/jobs retire; original state and private recovery remain intact. Current-design responsive review and public publication remain separate acceptance boundaries.

- SC104 actual importer/Bricks and desktop/tablet/phone review passes after correcting same-name class ownership in the compiler. Native119 checks restore83 original lab records and all style/settings/role owners. Existing product/Search/cart smoke passes with an empty final cart. No client production rollout or performance claim.

- SC04 shared publication closes on Start9.5 and compiler2.18.0 with310 actual public-export parity checks. CL105 retires182 obsolete private roots after authenticated offline recovery, restoring72,475 free hosting entries. All owned jobs/helpers retire. Signed RC389 remains lab-only; DharwadRC379/NationalRC384 require the named live approval in the [runtime review](docs/KIWE-RC389-LIVE-REVIEW-2026-10-21.md). No page rewrite, schema change or product version bump is made by the operational cleanup.

- Founder-approved SC106 installs the exact signed RC389 package on Dharwad/National. Each644/seven native gates, exact159-document/515-control/all-role readback, actual desktop/phone Search/cart/Checkout, both native Shop links and12 anonymous routes pass. Per-site cache purges correct stale anonymous RC379 output. Original four-/one-item carts remain; no order/email is submitted. Retirement4,443 and independent original-cron/zero-helper checks pass; six inputs have verified DPAPI custody. [Final rollout](docs/KIWE-RC389-ROLLOUT-2026-10-21.md).

## 8.0.0-rc.388 — 21 October 2026 (superseded lab candidate; native media failure retained)

- Prefer actual native authenticated encryption for new Secret Store writes while retaining existing ciphertext and recovery-key support. Large compiler imports require a native primitive before job creation. The lab's PHP Sodium compatibility path took180.8 seconds to read a saved review despite native OpenSSL being available. [Cause, ownership and verification](docs/decisions/2026-10-21-native-encryption-for-authoring.md).

## 8.0.0-rc.387 — 21 October 2026 (superseded lab candidate; native import time limit retained)

- Treat Bricks' descriptive image filename as picker metadata while independently validating the real image URL and CSS resources. Actual folder compilation and the independent PHP reader now agree on the supplied two-page, shared-image package. Source package proof remains separate from target import/visual acceptance.
- Prepare Start9.5 source/portable guidance: preserve accepted visual quality and scoped/script-owned values, supply real assets with provenance, and leave final native dependency artifacts to the compiler. Public publication remains pending.

## 8.0.0-rc.386 — 21 October 2026 (lab candidate; native acceptance pending)

- Export each native Seam vocabulary class once. Reuse unchanged legacy duplicate Kiwe definitions without deleting their native entries; preserve the collision block for different names, settings or owners. Actual lab RC385 testing found the duplicated print utility; its signed bytes and failed receipts remain retained.

## 8.0.0-rc.385 — 21 October 2026 (superseded lab candidate; native acceptance failed)

- Review compiler dependency ZIPs against actual file hashes, native media consumers and target permissions. Stage native Media/Framework/Bricks draft copies through private resumable checkpoints; preserve newer edits and reusable media during selective undo. No visitor scanner, remote fetch, automatic publish or new background importer.
- Share the Framework merge/write owner with the manual push. Preserve unrelated project/native styles, reuse equivalent entries and block conflicting identities instead of removing all earlier project styles.
- Correct the existing Admin/Super Admin native template Trash primitives; other roles keep their current permissions. The remaining obsolete page-template rename follow-up stays separate. [Four batches, source evidence and native limits](docs/SEAM-DEPENDENCY-CONSOLIDATION-2026-10-21.md).

## Approved page/template cleanup — 21 October 2026 (runtime unchanged)

- Retire18 duplicate/obsolete records into native recoverable Trash across National and Dharwad, give23 retained records clear names, and preserve selected endpoints/template assignments with native redirects.
- Restore National's original policy sections as native Bricks accordions; correct stale policy selectors and Account links. Keep original content/store ownership and selective recovery. [Acceptance and limits](docs/PAGE-TEMPLATE-CLEANUP-2026-10-21.md).

## 8.0.0-rc.384 — 20 October 2026

- Preserve reviewed date/author archive redirects, public-parent attachment routing, author robots and empty-term indexing through the existing native SEO defaults, redirect service and conditional handover. Keep exact-rule precedence, explicit per-record indexing, provider ownership and no visitor write/job/provider work.
- Retain old child sitemap addresses through the WordPress renderer and expose the same policy fields in the existing defaults editor. National's reversible36-field handover and source-plugin removal pass native/public verification, with all97 sitemap page URLs preserved. Temporary hosting cleanup completes21 October. Image-extension differences are explicit in the [acceptance report](docs/NATIONAL-SEO-HANDOVER-RC384-2026-10-20.md); [ownership and recovery](docs/decisions/2026-10-20-native-seo-archive-policies.md).

## Approved Dharwad D1 publication — 20 October 2026 (runtime RC379 unchanged)

- Publish the reviewed native image/title product links, compact + actions and current related-category labels. Real live Home/Shop/related cart actions and responsive category/product routes pass; original globals, store settings and product facts remain exact. [Acceptance and selective recovery](docs/DHARWAD-CARDS-D1-2026-10-20.md).

## Dharwad D1 native review — 20 October 2026 (live unchanged)

- Prepare native current-product image/title links and compact + actions on Home, Shop/categories and related cards; retain wishlist/commerce owners and approved design. Lab responsive/cart/native checks pass, recovery and transport retirement are complete. [Review and production approval gate](docs/DHARWAD-CARDS-D1-2026-10-20.md).

## Shared Start/Seam publication — 20 October 2026

- Publish Start9.4 and compiler2.17.3/v38 on both existing public hosts. Ground complete card actions/pack information, configured category/Checkout routes and sticky-header relationships in the shared command rules. Preserve native Bricks controls and the accepted art direction; reject changed values/units while admitting equivalent native Checkout payment-description spacing. Both builds, composed357 tests, public/offline-kit checks and actual export parity pass. [Acceptance and recovery](docs/SHARED-START-SEAM-PUBLICATION-2026-10-20.md).

## Native National site correction — 19 October 2026 (runtime RC383 unchanged)

- Close the omitted Checkout presentation and Shop sticky category rail through authored source, native Woo/Bricks elements and shared compiler2.17.2/v38. Preserve the original checkout endpoint/store settings; verify desktop/tablet/phone, native purchase entry, shipping fields and exact recovery/retirement. [Evidence](docs/NATIONAL-CHECKOUT-SHOP-2026-10-19.md).

## 8.0.0-rc.383 — 19 October 2026

- Accept the qualified runtime on the lab and National, with the reviewed native NC94L design. Header notification/cart launchers, readable product cards/counts, native guest checkout and page-position continuity pass; store/form ownership, recovery and retirement are verified. N4–N6 are closed; shared S1 then D1 remain. [Evidence and limits](docs/NATIONAL-EXPERIENCE-RC382-2026-10-19.md).

- Retire PhoneKey's legacy purchase-verification override and duplicate control. Native lab acceptance caught that it still defeated guest checkout in RC382. Required-account verification and privileged account protection remain. RC382 is retained as an immutable lab trial; it was not published to National.

## 8.0.0-rc.382 — 19 October 2026

- Respect WooCommerce guest checkout by default through the shared purchase identity gate. Required-account stores retain sign-in and verification. Expose the native guest choice in Store → Checkout policy with Woo/role authority and stale-save protection.
- Restore the underlying page instantly when a DSA closes, independent of document smooth scrolling. Synthetic sheet history temporarily owns scroll restoration and returns the previous browser policy; reopening cancels stale restoration.
- National design revision NC94 is being qualified separately on the lab. Source and deployment status: [run94 report](docs/NATIONAL-EXPERIENCE-RC382-2026-10-19.md).

## Approved content and weight publication — 19 October 2026 (no runtime release)

- Publish National’s reviewed Home/About/Product expansion, native weights and category-archive condition, with three responsive editorial images. Resolve calls to action against its configured WordPress/Woo routes.
- Apply Dharwad’s native weight fields and kilogram-unit correction while preserving numeric shipping masses and other store facts/settings. Fresh captures, scoped live checks, empty test carts, independent retirement and protected recovery pass.
- This publication closes run92. Two shared batches remain: S1 Start/compiler, then D1 Dharwad product-card actions. [Evidence and recovery](docs/NATIONAL-DHARWAD-WEIGHTS-ROLLOUT-2026-10-19.md).

## Native weight and National content review — 19 October 2026 (no runtime release)

- Prepare native weight fields for both sites and a shipping-aware Dharwad unit correction. Expand National Home/About/Product with three reusable editorial images and correct the existing category template’s native display condition.
- Lab source/native/browser acceptance, cart cleanup, original-owner preservation and protected recovery pass. Both live sites remain unchanged pending review/publication; existing S1/D1 scope remains two. [Evidence and limits](docs/NATIONAL-CONTENT-WEIGHTS-2026-10-19.md).

## National mobile repairs — 18 October 2026 (no runtime release)

- Correct the source/native phone bento and compact + bounds, preserve generated sticky-header settings and bind the Home rail to the existing category photos. Actual lab/live viewport and purchase checks pass; the test cart is empty.
- Qualify the narrow native square-button compiler correction with 346 combined tests, two builds and 19 focused checks. Shared distribution remains S1, followed by D1 Dharwad cards. [Evidence, preservation and recovery](docs/NATIONAL-MOBILE-REPAIR-2026-10-18.md).

## Start 9.3 — shared authoring handoff, 18 October 2026 (no runtime release)

- Publish the explicit first-message Start URL, single-command stages and a pinned offline ZIP with common delivery rules, schemas, dependency-free checks and public references. Preview quality checks belong to the approved command scope.
- Inspect native bindings before generation and validate formal preview/source/browser-proof consistency; unavailable browser checks export an honest unverified checkpoint. No visitor/runtime dependency is added.
- Source/public/desktop/phone acceptance, authenticated recovery and complete publishing transport retirement pass. Zero Start batches remain; National raw designs stay unchanged and the next receiving-AI trial belongs to a future project. [Evidence and limits](docs/START-AUTHORING-9.3-2026-10-18.md).

## Independent National Option 2 — 18 October 2026 (no runtime release)

- Preserve Option 1 and guide an isolated browser ChatGPT to create a separate public-context-driven raw appsite. Complete local source/viewport/interaction checks and package the creator source with review proof. [Scope and retained conversion limits](docs/NATIONAL-INDEPENDENT-OPTION2-2026-10-18.md). Zero Option 2 preview batches remain; founder design review precedes separate Seam/Bricks conversion.

## National preview browser acceptance — 18 October 2026 (no runtime release)

- Complete raw preview checks at desktop/phone widths, repair preview relationships/navigation/contrast, and renew the review ZIP. Zero preview batches remain; founder review precedes Seam/Bricks conversion. [Evidence and retained integration limits](docs/NATIONAL-RAW-PREVIEW-2026-10-18.md).

## National raw preview — 18 October 2026 (no runtime release)

- Build the complete local National preview from real public Kiwe MCP reads and published Start commands, preserving the supplied source direction. Static/schema/map checks pass; browser acceptance remains pending and known adapter/catalogue findings are explicit. [Evidence and continuation](docs/NATIONAL-RAW-PREVIEW-2026-10-18.md).

## 8.0.0-rc.381 — Contact correction, 18 October 2026

- Hide the separate WhatsApp number card when the public phone is used; reveal it when a different number is selected. Reuse the existing private schema, renderer and profile writer, with stale/hidden-field guards and no added browser bundle. [Qualification and rollout evidence](docs/CONTACT-WHATSAPP-RC381-2026-10-18.md).

## 8.0.0-rc.380 — lab and National Chikki accepted, 18 October 2026

- Adopt an existing native flat-rate weight increment without enabling it on unrelated delivery instances; show the rule in Kiwe’s existing delivery-rate editor and retain native tax IDs. No per-calculation debug logging.
- Preserve authored Bricks category-image filter controls through server rendering, including native AJAX output, without an extra resolver request or page-wide observer. Public media visibility remains enforced.
- National Chikki now uses the signed current runtime and native technical ownership for the existing Munaf account. All 21 reviewed snippets and Code Snippets are removed through native uninstall after verified recovery; six inert query flags are cleared with exact guards. Native/live acceptance and complete retirement pass; [evidence, failures and limits](docs/NATIONAL-CHIKKI-ONBOARDING-2026-10-18.md). No Dharwad or Ascendants deployment is included.

## 8.0.0-rc.379 — lab and approved Dharwad accepted, 17 October 2026

- Add the private Admin/technical-owner Daily Forms inbox over native Bricks submissions, with counts, bounded lists and on-demand plain message details. No duplicate store or send path.
- Publish Start 9.2’s command journey and complete current public reference. Preserve older hosted releases and independent Key.
- Founder-approved native/live acceptance verifies the unchanged signed runtime and selective Contact save-order/dynamic business-recipient settings. Desktop/390px Forms, public source hashes, exact recovery and retirement pass. Zero Start/Forms batches remain; National Chikki discovery follows. [Evidence and limits](docs/START-FORMS-RC379-ROLLOUT-2026-10-17.md).

# Changelog

## 8.0.0-rc.378 — F4 source-runtime dependency admission, 2026-10-17 (lab and approved Dharwad accepted)

- Founder-approved [Dharwad rollout](docs/DHARWAD-FRAMEWORK-RC378-ROLLOUT-2026-10-17.md) installs the immutable accepted runtime and reviewed 17-document native delta. Fresh preflight, exact code/native recovery, native apply/readback, actual served/browser acceptance and independent cleanup pass. No product/transaction/provider data is restored. Zero framework development or rollout batches remain; National Chikki discovery is next.

- Generated templates and package manifests distinguish embedded and Kiwe-cached source JavaScript. Cached delivery requires the exact target capability and an explicit dependency; malformed, unknown or contradictory declarations fail packaging/native validation. Native layout regeneration preserves delivery. Existing portable exports and Bricks code permissions retain their original authority. No new public request, polling or tracking owner is added. [Combined native/browser/publication acceptance](docs/SEAM-F4-RUNTIME-CONTRACTS-2026-10-17.md): signed lab RC378, 163 composed Kiwe gates, 339 compiler tests/both builds, 633+7+55 native checks and exact state preservation. Published source 0f7679c passes both-host corpus, cached-target and accessibility parity. Original failed attempts remain retained; helpers/jobs are retired and ten inputs protected. Zero framework development batches remain. [The approved Dharwad rollout](docs/DHARWAD-FRAMEWORK-RC378-ROLLOUT-2026-10-17.md) is accepted on RC378 with its reviewed native delta and exact prior-state recovery retained.

## 8.0.0-rc.377 — F3 saved CSS selector boundary, 2026-10-17 (lab accepted)

- Apply the same narrow selector lexer to rule preludes in saved CSS controls. Declarations, URLs, quoted data, comments, custom-property blocks and at-rule conditions remain unchanged. Native restricted Bricks saves and raw/Framework materialization use this boundary; no page-specific CSS patch is introduced. The signed RC376 candidate exposed the residual selector case during strict stylesheet parsing; its original receipts remain retained. [Final lab acceptance](docs/NATIVE-REUSE-F3-2026-10-17.md) passes native role/save, exact readback, actual stylesheet parsing, responsive/browser checks and independent cleanup. Production stays RC372.

## 8.0.0-rc.376 — F3 native combinator syntax, 2026-10-17 (superseded by RC377)

- Extend the same native selector lexer to encoded child combinators, including `&amp;&gt;div`; keep strings, attributes, comments and escapes intact. This completes the additional case found by strict parsing of the imported lab stylesheet. Shared source-runtime bytes and native style ownership remain unchanged from RC375.

## 8.0.0-rc.375 — F3 first native compiler candidate, 2026-10-17 (superseded by RC376)

- One generated, versioned compiler bridge serves explicitly dependent native templates; standalone conversion retains its guarded fallback. Target calibration advertises support before new conversions choose the cached bridge. Native Bricks HTML/code permission and sanitation remain authoritative.
- Repair encoded nesting anchors only in advanced selector syntax at the authorized builder-save boundary. Quoted values, escapes, comments and executable markup retain their original handling. The explicit project Framework pass can promote exact repeated typography to native editable global classes while leaving geometry, records, queries and residual CSS local. Lab acceptance is pending.

## 8.0.0-rc.374 — F2 public runtime and Search, 2026-10-17 (lab accepted)

- Generate one versioned public token/vocabulary catalog from the existing PHP owners. Keep sanitized site values in HTML and reconstruct the existing browser APIs before consumers run. Parse the complete public element registry only on inspection, and load health-check implementation through the existing requested module loader.
- Classic Search keeps its controls visible and scrolls results in one flexible body; modern Sheets retain their shared shell. Cart, checkout, authentication, notification and native page/template bodies keep their existing owners. The measured CSS split was rejected because its added requests outweighed the tiny initial saving. [Ownership and tradeoffs](docs/decisions/2026-10-16-public-runtime-metadata.md). [F2 acceptance](docs/LEAN-RUNTIME-F2-2026-10-17.md) records 161 composed source gates, 630 deployment/seven boot/24 native checks, fresh Chrome continuity, exact restoration and cleanup. Production remains RC372; combined review and approval belong to F4.

## 8.0.0-rc.373 — F1 private dashboard foundation, 2026-10-16 (lab accepted)

- Build the 17 private task apps through one shared CSS owner, retaining necessary declaration-order exceptions. Native document dependencies load the versioned foundation once; PHP Home receives only its token projection. Complete workspace tokens preserve the existing task/Home palettes. No public page or Dock dependency or new browser JavaScript is added.
- The [F1 report](docs/WORKSPACE-FOUNDATION-F1-2026-10-16.md) records 159 composed source gates, 627 deployment/seven boot/200 native style checks and thirteen desktop/phone views. Combined CSS artifacts shrink 41.7%; actual shared-file cache reuse is verified, while a cold Posts load increases by 5.3 KB. Recovery and complete cleanup are retained. Dharwad remains RC372 and requires review and approval of the new combined candidate.

## 8.0.0-rc.372 — saved icon state, 2026-10-16

- Apply Kiwe's saved brand colour to attribute-based wishlist/bookmark controls and their native SVG/font icons, even when Bricks defines an element-specific icon colour. The existing saved state and current-record identity remain authoritative; removing an item restores its authored colours. No page markup, CSS, additional polling or persistence is added.
- Dharwad's requested dock-only Notifications removal uses its existing Dock settings. The shared Notifications screen and header launcher remain available. [Accepted lab and approved Dharwad scope](docs/SAVED-ICON-STATE-RC372-2026-10-16.md) passes composed 158-gate source acceptance, 625 native plus seven boot checks per site and actual desktop/phone saved-state checks. Temporary tools are retired. The uninstalled private RC371 candidate and its two failed baseline checks remain retained; RC372 uses the existing active-colour token and refreshes generated version metadata.

## 8.0.0-rc.370 — D71 supplement, 2026-10-16

- Keep a preview's wishlist identity, title, destination, accessible label and pressed state aligned with its currently displayed native product. Invalid source records fail before any selection fields change; empty actions are disabled. Native icon children and existing save authorization remain intact. Seam can emit the same typed native source attributes. This supplements immutable RC369; the founder-approved [Dharwad rollout](docs/DHARWAD-RC370-ROLLOUT-2026-10-16.md) uses the same sealed RC370 bytes. Native/server acceptance passes; [D73 closure](docs/D03-PUBLICATION-AND-BROWSER-2026-10-16.md) adds fresh live desktop/phone checks, both public compiler deployments/parity and actual lab Chrome editing/save with exact restoration.

## 8.0.0-rc.369 — 2026-10-16 (local candidate)

- Expose the existing Dock SVG artwork through native Bricks Icon dynamic data, with a fixed Kiwe icons chooser and context-safe rendering. No font, upload, provider or enable switch is required.
- Private startup reads native cart state without explicitly recalculating totals, shipping or recommendations. Full Cart and Checkout retain the existing calculation owner; partial populated snapshots show an accessible refresh state. Trust resolves available gateways once per summary.
- Local acceptance and lab review are in progress. Dharwad remains on approved RC368; this candidate has no production approval or deployment claim.

## 8.0.0-rc.368 — 2026-10-15 (candidate)

- Resolve native Bricks lazy-loaded public preview images from their validated original data source. Switching or clearing a record retires stale lazy sources so the previous image cannot return; native alternative text and authored styling remain intact.
- The actual browser reproduced the RC367 placeholder issue before production. RC367 native acceptance passes 106 checks after two fixture-only corrections; its signed bytes and failed first receipts remain immutable. Final D03 native-layout, browser and public publication acceptance remains pending.

## 8.0.0-rc.367 — 2026-10-15 (candidate)

- Complete selected-testimonial native cache invalidation: selection, selected quote/rating changes, moderation and parent visibility refresh the existing public page-cache owner once per write request. Unselected comments do not purge public pages. No visitor polling, provider request or new store is introduced.
- Keep RC366's public-only native collection and RC365's data-only product previews. RC365 is installed on the lab; RC366 remains an immutable local candidate. Production remains RC364 pending final D03 acceptance.

## 8.0.0-rc.366 — 2026-10-15 (candidate)

- Add a bounded native Bricks collection for explicitly selected, approved testimonials on public content. Query objects contain public fields only; private email, unselected comments, revoked approval and hidden parents stay outside the projection. Native Feedback remains the editing and selection owner.
- Expose native current-comment name, quote, URL and optional real review rating, plus selected availability/count. Empty collections and unrated comments never acquire sample reviews or ratings. Chooser definitions perform no comment query; actual reads share one request-local, native-invalidated projection capped at 100.
- Retain RC365's optional, data-only public product preview and explicit native public-product selection. D03 page/template bindings, actual render/save, deployment and public compiler/Start acceptance remain in progress.

## 8.0.0-rc.365 — 2026-10-15 (candidate)

- Native public product selections fail closed without an explicit bounded list and exclude hidden, draft and password-protected records.
- Authored native previews share selected-record text, images, descriptions, links and accessible labels through one optional controller, without a product fetch, price calculation, cart write or extra business store.
- D03 source/native page binding and public compiler publication acceptance remains in progress.

## 8.0.0-rc.364 — 2026-10-15

- Escape decoded product/offer text in the shared public projection so entity-encoded markup in a product name stays text. Preserve native price HTML only in explicit price fields. The RC363 package remains immutable and its full green baseline/native results remain recorded. Final affected source/native/preservation checks qualify this release: 97 final lab checks, 31 live plus 7 boot, 214 independent final checks; all authored state and original lab globals retained.

## 8.0.0-rc.363 — 2026-10-15 (superseded by RC364)

- Expose native grouped, upsell, cross-sell and configured pair bindings in Bricks, with stable source-product identities, guarded public targets and empty relation handling. Keep relationships and discount calculation in their existing owners.
- Bind accessible image/price labels to the same current product and include native tag-group identities in SiteGraph. Shared Seam and canonical command validators support exact multi-slot markers, guarded alt/aria-label/title fields and complete loop-card conversion. Public compiler/Start publication remains D03.
- Source/native acceptance passes and signed RC364 is installed; public compiler/Start publication and all-page bindings remain D03.

## 8.0.0-rc.362 — 2026-10-15

- Keep empty optional logo slots free of numeric placeholder text in the shared native identity image control. This supersedes RC361 after its accepted native rollout; the original signed artifacts remain immutable.

## 8.0.0-rc.361 — 2026-10-15 (superseded by RC362)

- Give public Design Context fields explicit native Bricks bindings, with a shared typed catalogue and exact inert AI preview markers for Seam. Unknown future fields and private assets fail closed.
- Add independent business activities and optional brand assets to the existing native identity owner, guarded by roles and stale fingerprints. Preserve unchanged approved enhancements during the additive upgrade.
- Signed RC362 is installed on lab/live. Composed baseline, native permissions/catalogue/preservation, served assets and responsive Chrome acceptance pass. Authored-layout and public compiler publication remain D02/D03. [Evidence and limits](docs/DYNAMIC-CONTENT-DELIVERY-2026-10-15.md).

## Dharwad reliability operation — 2026-10-15 (no Kiwe release)

- Authenticate a current offline recovery point covering recent real commerce; accept native public caching and actual private-session boundaries, with current-state preservation and complete owned-tool retirement.
- Keep actual-source running recovery/reversal pending: current shared-account capacity is insufficient and no separate Linux destination is available. [Evidence and remaining gate](docs/WOO-RELIABILITY-RC360-2026-10-15.md).

## 8.0.0-rc.360 — 2026-10-14

- Preserve validated Google, Bing and Pinterest verification in native SEO defaults, reviewed settings handover, backups and homepage output.

## 8.0.0-rc.359 — 2026-10-14 (lab candidate; superseded before live)

- Share the approved Design Context goal across SEO, Analytics and AI, with a direct link to its editor and stale-goal proposal protection; move its review card to SEO.
- Enable bounded News XML automatically for publication sites, using the native website name/language and per-record visibility.
- Remove the client whole-site indexing field; retain WordPress technical privacy and native record permissions.

## Ascendants operational incident — 2026-10-14 (no Kiwe release)

- Requalify/resubmit the native Rank Math sitemap; Google now reports Success and 5,652 discovered pages. Retire the absent legacy News feed submission explicitly.
- Remove duplicate native Bricks/snippet AdSense loaders, retire the automatic ad popup reversibly, and apply verified Rank Math/LiteSpeed security updates. Preserve Kiwe RC55.5 and settings; retain attribution and Google-review limits in the [incident report](docs/ASCENDANTS-SEO-ADSENSE-INCIDENT-2026-10-14.md).

## 8.0.0-rc.358 — 2026-10-14

- Keep role-eligible notifications available in the core inbox without duplicate preference controls; saved choices govern delivery gates only.
- Give saved carts their known private shopper identity or Unknown, decode Woo currency text, and use stacked status cards.
- Move Saved carts to Daily and reuse native arrival counters and the existing notification queue for first-abandonment admin updates; keep state transitions bounded and conditional.

## 8.0.0-rc.357 — 2026-10-14

- Keep one shared Sheet dialog/close handle/scroller through same-screen updates and PhoneKey steps; retain semantic attributes, named focus and current click origin. Rebound Profile controls remain idempotent.
- Hide and disable unused separate-shipping fields, validate the native active destination, serialize/coalesce Woo draft saves, and use the Cart display policy for the visible Place order amount.
- Open alert choices reliably with a current private role catalog; separate default account/cart inbox choices from optional gateways, retain explicit empty opt-outs, isolate local actors and guard delayed/lazy updates.

## 8.0.0-rc.356 — 2026-10-14

- Preserve native rendered-page identity while hydrating private cart/session data, so checkout reminders and drafts keep their correct page context after REST refresh.
- Local passive updates rendered in an open, foreground Notifications inbox become seen immediately. Required and pending actions remain counted; native private read receipts retain their existing owner.


## 8.0.0-rc.355 — 2026-10-14

- Version shared icon-sprite URLs so existing browser caches cannot hide the new Notifications bell.
- Label notification counts as new or pending, retain explicit required actions after viewing, and keep native-checkout benefit reminders silent.


## 8.0.0-rc.354 — 2026-10-14

- Product companions and pair discounts become available from their saved product configuration, with no global activation switches or Store offers screen.
- Store → Cart display owns default-on configured frequently-bought-together recommendations and the existing default-off delivery display.
- Notifications supplies its missing bell icon, counts pending cart benefits until resolved, reconciles duplicate/stale popups and gives silent reminders on the native Woo checkout page. Custom notification launchers share its count and reminder behavior; legacy AI launchers remain compatible.
- Preserve Woo coupon/stock/price authority, typed backup recovery and explicit channel enrollment.


## 8.0.0-rc.353 — cart display policy and legacy snippet retirement

- Product-only Cart headline and Checkout amount by default. Store > Cart display enables the native delivery/fee/tax breakdown below products and the full current Checkout amount.
- Restore inherited Checkout text contrast in both cart layouts; preserve Woo financial settings and total.
- Preserve authored Bricks bestseller controls and badges through the shared native cached period ranking, including old dynamic tag names. Retain product offers and existing cart session compatibility.
- [Scope, snippet audit and deployment evidence](docs/CART-POLICY-SNIPPETS-RC353-2026-10-14.md).

## 8.0.0-rc.352 — cart totals and shared summary

- Show native product subtotal, delivery, discounts, fees and tax in Cart DSA; preserve Woo’s total and all financial settings.
- Use native cart tax display for product lines and keep Cart/Profile/Saved summaries compact at every viewport.
- [Evidence and exact limits](docs/CART-CLARITY-RC352-2026-10-14.md).

14 October: task 21 live operations accepted on existing RC351; natural paid-order/native finance proof, current role/phone review and four native Bricks accessibility/link bindings. Exact prior layout and business/order state retained; all owned helpers/jobs retired. No runtime release. One Woo milestone remains: current recovery and public cache/performance acceptance. See [acceptance](docs/WOO-LIVE-OPERATIONS-RC351-2026-10-14.md).


## 8.0.0-rc.351 — automatic visits and native reporting

- Clear new-notification badges automatically on foreground visits while retaining seen history and concurrent arrivals. Keep persistent setup warnings out of the new badge.
- Add account and site scoped new-record counts to native Home cards without polling or a duplicate activity database.
- Add guided owner preparation for existing SecureTrack and abandoned-cart reporting, preserving restored-data review, consent, reminders and linked-page Trash protection.
- [Decision](docs/decisions/2026-10-13-automatic-visits-and-native-reporting.md); native and live acceptance are recorded separately.

## 8.0.0-rc.347 — native notifications

- Keep the Kiwe inbox available for every signed-in role, with current role and site membership checks. Separate inbox topics from optional external delivery; remove global notification and SecureTrack incident pause controls while retaining severity and flood limits.
- Recover a bounded recent-order view on authorized inbox visits without sending historical alerts. Preserve read state across repeat events and expose precise task links.
- Turn the former AI Dock screen into Notifications, isolate browser history by account, and refresh private notices on demand. Keep text actions readable with 44px touch targets. Enable native Bricks AJAX add to cart automatically.
- Preserve linked website and store page Trash protection exactly. Lab and named live acceptance are recorded separately.

## 8.0.0-rc.344 — owner dashboard admission

- Site owners can open Kiwe Home and enter it through wp-admin and completed staff login.
- Preserve native technical screens and an owner-only WordPress dashboard shortcut; presentation grants no capabilities.
- Keep subscriber/customer denial, staff technical restrictions, site membership, authentication, AJAX/cron/REST and write boundaries.


- Add native Public/Private Media views with pre-pagination visibility and type-specific Trash entrances across supported content collections. Preserve automatic/explicit Design Context semantics and native deletion review.
- Replace decorative Orders, Campaigns and Feedback queues with compact semantic-status stacks, human native labels and consistent stock exception badges. Correct the Product card Trash disabled-state reference.
- [Shared UI contract](docs/STATUS-VISIBILITY-AND-TRASH.md); acceptance is recorded separately.

## 8.0.0-rc.342 — 2026-10-13

- Complete inherited image Design Context, explicit upload readiness and native type-tabbed Trash. Normalize native attachment restore-hook IDs so recovered files return to the library with selection metadata intact.
- Keep client Page/Product deletion permissions, assigned website/store protection, reviewed chunk deletion and shared Media dialogs from RC341. Earlier candidates remain lab-only failure evidence.
- [Acceptance and recovery](docs/MEDIA-CONTEXT-TRASH-RC342-2026-10-13.md).

## 8.0.0-rc.341 — 2026-10-13

- Complete automatic image context, explicit design upload readiness and native type-tabbed Trash. Add the native Page/Product deletion primitives for client Administrators and protect assigned website/store pages.
- Media uses the shared in-page review, disables Trash while file edits are unsaved, and returns confirmed native receipts to its editor. RC339/340 remain lab-only failure evidence.
- [Acceptance and recovery](docs/MEDIA-CONTEXT-TRASH-RC341-2026-10-13.md).

## 8.0.0-rc.340 — 2026-10-13

- Complete inherited image context, explicit design-upload readiness and native tabbed Trash from the RC339 lab candidate. Use the common in-page Media Trash review and preserve unsaved file edits.
- Native lab acceptance uses authorized Bricks Page data; release custody ignores only Woo’s scheduler processing cursor. RC339 remains lab-only failure evidence.
- Acceptance and named rollout: [Media context and Trash](docs/MEDIA-CONTEXT-TRASH-RC340-2026-10-13.md).

## 8.0.0-rc.339 — 2026-10-13

- Native content/profile images inherit Design Context with locked switches; explicit design selections alone supply Media readiness. Added bounded legacy inline-image indexing and upload-time design selection.
- Organize → Trash adds native type tabs, restore, selected deletion and reviewed tab clearing. Shared content-card actions preserve native permissions, protected pages and unsaved edits.
- Native acceptance and deployment state are recorded separately in the media/Trash acceptance report.

## 8.0.0-rc.338 — Design Context setup, 2026-10-12

Add a persistent private completion strip and resumable checklist across canonical context/content families. Reuse existing editing spaces, Services and Team applicability, selected evidence and conditional Woo setup. Preserve native records, role boundaries and journey choices on section saves; update progress from existing save receipts without polling. Accepted on the native lab and live Dharwad Pedha, including real saves and desktop/390/320px sticky progress. [Acceptance](docs/DESIGN-CONTEXT-JOURNEY-RC338-2026-10-12.md).

## 8.0.0-rc.335 — 2026-10-12

- Make attributed header search forms/inputs open the shared Search screen with one keyboard focus stop and no cosmetic typing or native form submission.
- Give external Cart launchers the Dock's existing live quantity, accessible labels and zero-state badge behavior, including late Bricks/AJAX nodes.
- Forward native launcher attributes from Bricks raw HTML elements without rewriting layouts, injecting frontend code or adding requests/polling. [Decision](docs/decisions/2026-10-12-authored-dsa-launchers.md); installation evidence is recorded separately.

## 8.0.0-rc.334 — 2026-10-12

- Capture quantity-action focus before the browser blurs a disabled button, and restore it after a same-sheet update or an unchanged failed request. Release the temporary focus owner when the request finishes.
- Keep RC333's verified nonce, shared queue, stable sheet and overflow behavior. [Combined acceptance and recovery](docs/CART-AJAX-RC334-2026-10-12.md).

## 8.0.0-rc.333 — 2026-10-12

- Keep Cart and Checkout refreshes in the existing Sheet without replaying its entrance, losing scroll or moving quantity focus. Coalesce native Woo fragment echoes through the existing cart owner.
- Repair signed-in nonce refresh for native Bricks product loops, share Kiwe's cart mutation queue, and make selected plus controls keyboard accessible with a local boundary for Woo assistive labels.
- Preserve Profile navigation's native subpage attributes; no page/template, business setting or Bricks theme update is included. [Interaction decision](docs/decisions/2026-10-12-cart-refresh-and-bricks-loop-controls.md). Deployment acceptance is recorded separately.

## 8.0.0-rc.332 — 2026-10-12

- Preserve the first signed Cart AJAX candidate and its failed lab settings receipt. WooCommerce completed its own database upgrade and attribute-index maintenance during the lab checks; the final candidate takes a fresh snapshot of that native state.

## 8.0.0-rc.331 — 2026-10-12

- Keep the Links social-card minimum independent of external theme font scaling, so narrow phones show complete names and Add link actions without squeezing.
- [Combined Dock, Links and Checkout evidence](docs/DOCK-LINKS-RC331-2026-10-12.md).

## 8.0.0-rc.330 — 2026-10-12

- Make the prototype Dock consume the shared responsive gap and padding; remove its fixed 2px override discovered during live acceptance of RC329.
- Preserve the immutable RC329 package and its accepted Links/Checkout behavior. [Combined evidence](docs/DOCK-LINKS-RC331-2026-10-12.md).

## 8.0.0-rc.329 — 2026-10-12

- Give Dock controls an 8px ideal gap while preserving viewport fitting.
- Use Place order as the Checkout action in both entry and return states.
- Keep Links score labels and social names readable; missing social links open the existing dashboard field editor for authorized admins.
- Reuse native social settings and Contact permissions; no new data store, role grant or background job. Deployment evidence is recorded separately.

## 8.0.0-rc.328 — 2026-10-11

- Unify Sheet widths, keep one accessible grabber close action, and compact Profile verification and Edit controls.
- Show the primary Dashboard shortcut to existing authorized workspace roles through private hydration.
- Make the Cart → details → native Woo checkout draft journey automatic; remove redundant enable switches while retaining identity, recovery and disabled-store boundaries.
- Signed lab/live installation, native draft and role checks, responsive browser evidence and recovery scope are recorded in the [RC328 report](docs/DSA-CONTINUITY-RC328-2026-10-11.md).

## 8.0.0-rc.325 — Shared Sheet vertical flow

- Make the shared scroll body a vertical flex flow. Legacy grid placement on nested module children can no longer create unintended columns. Nested forms and cards retain their own layouts; all Sheet modules share the fixed chrome and single scroller.
- Profile regression coverage includes the actual legacy recent-orders class and wide layout context.
- Signed lab/live installation, independent complete inventories and native Chrome interaction/layout acceptance are recorded in the [RC325 report](docs/SHEET-USABILITY-RC325-2026-10-11.md). RC323/RC324 live Profile failures remain recorded; this final correction establishes acceptance.

## 8.0.0-rc.324 — Sheet content layout correction

- Shared Sheet chrome spans every module and its content scroller owns one column, preventing Profile from inheriting old panel grid tracks.
- The observed live Profile regression now has width and column checks in the responsive source-bound fixture. Existing data, roles and providers remain unchanged.

## 8.0.0-rc.323 — Shared sheet usability

- Keep sheet close/drag controls fixed, give Search one results scroller with visible controls, and hide the Dock until the modal sheet closes.
- Anchor bottom sheets to the screen edge, align side sheets correctly, and keep Profile activity metrics together. Preserve focus, existing inert state and required authentication gates.
- Resolve legacy above-Dock/no-backdrop choices through native settings without writes on read; remove those ambiguous editing controls. [Decision](docs/decisions/2026-10-11-shared-sheet-interaction.md).

## 8.0.0-rc.319 — 11 October 2026

- Make native Bricks dynamic data, cart, icon, linked-product and search integrations automatic; remove global enable forms and ignore legacy false flags without rewriting site choices. Keep per-element behavior, optional services and Store recovery guards.
- Add public `data-kiwe-add-to-cart` with quantity/status attributes using the existing native Woo cart owner, queue, validation and fragment reconciliation. Document the supported frontend attribute names and values.
- Load mini-cart adapter assets only for a rendered Woo mini-cart; register required native cart routes with Bricks even when the dock is off.

## 8.0.0-rc.318 — 11 October 2026

- Preserve unchanged approved native HTML during restricted Bricks builder saves, with an exact KSES projection, stable element identity, native object permission and nonce checks. New or altered code receives no approval. Restore two header sanitation losses without discarding subsequent authoring choices. Add native client/designer save regressions and bounded verified package deduplication for maintenance transfers. [Repair evidence](docs/BRICKS-FRONTEND-REPAIR-RC318-2026-10-11.md).

## 8.0.0-rc.317 — 11 October 2026

- Make Kiwe's native public Bricks tags available independently of the legacy enable switch, without adding technical privileges or optional visitor runtime. Add service record bindings and automatic stable-ID tag-category choices; use native taxonomy relationships, bounded public results and draft/object checks. Keep Team selection on native public members and share the base catalog with SiteGraph. Bricks 2.3.10 and 2.3.11 use the same supported hook; no vendor update or Seam compiler change is needed. Bind live native logo/contact fields to their dashboard owners. [Signed rollout and acceptance](docs/BRICKS-DYNAMIC-TAGS-RC317-2026-10-11.md).

## 8.0.0-rc.316 — 11 October 2026

- Add installed surface theme, light/dark availability and complete sheet behaviour controls to client Dock Appearance. Keep native theme identity/foundation, shared validation and selective atomic settings writes; retain the site menu and layout. Unknown themes, stale catalog changes and invalid sizes are refused. Client role uses existing Dock authority without technical capabilities. RC315 native permission failure remains retained. [Acceptance](docs/DOCK-THEME-RC316-2026-10-11.md).

## 8.0.0-rc.313 — 2026-10-11

- Bind the client Dock quantity toggle to the existing `commerce.cart_quantity_controls` owner, so it reads and controls the same choice as native settings and the cart. Add coverage that every exposed field exists in native defaults and exercise the real quantity read/write path. RC312 remains an immutable intermediate release. [Dock acceptance](docs/DOCK-SETTINGS-RC313-2026-10-11.md).

## 8.0.0-rc.312 — 2026-10-11

- Add Setup → Dock for administrators and clients, with Buttons, Menu and Appearance tabs. Share the native normalizer with technical settings, save only changed choices atomically, preserve unrelated/private settings and reject stale or unauthorized edits. No new visitor query, background job or schema. [Scope and rollout](docs/DOCK-SETTINGS-RC312-2026-10-11.md).

## 8.0.0-rc.311 — 2026-10-10

- 11 October site authoring: publish Dharwad’s preserved native Bricks layouts, repair product/article bindings and authored discovery interactions, and enable the requested existing Kiwe owner. Signed RC311 runtime is unchanged. [Scoped migration and recovery](docs/DHARWAD-DESIGN-MIGRATION-2026-10-11.md).

- Let existing Administrators open Kiwe Home before client ownership is configured, so the shared logo and completed login reach a registered dashboard. Preserve native capabilities and the explicit owner, visitor and multisite boundaries; no account, ownership or permission is changed. Reproduced on Dharwad's RC310 upgrade. [Decision](docs/decisions/2026-10-10-pre-ownership-workspace-home.md). [Accepted Dharwad deployment](docs/DHARWAD-LIVE-UPGRADE-RC311-2026-10-10.md).

## 8.0.0-rc.310 — 2026-10-10

- Preserve the reviewed exclusion coverage when rechecking an exhaustive recovery file inventory. Unchanged included diagnostics now remain valid; included log or media changes still refuse. Reviews with declared operational exclusions retain those exclusions. No archive schema, visitor hook, database query or scheduled job is added. Regression reproduces the unchanged-tree refusal before the fix. [Decision](docs/decisions/2026-10-10-reviewed-recovery-file-coverage.md).

## 8.0.0-rc.309 — 2026-10-10

- Keep the same leased native database connection alive while verifying large recovery file stages. Reuse the bounded activation heartbeat and preserve the caller's interruption budget; refuse lost authority rather than reconnecting or changing host limits. Native regression covers real idle-session expiration and connection identity. No visitor work is added. [Decision](docs/decisions/2026-10-10-recovery-native-session-keepalive.md).

## 8.0.0-rc.308 — 2026-10-10

- Size inactive recovery table namespaces to authenticated source suffixes within MySQL's existing 64-character limit. Standard Woo download permissions and Orderable delivery-zone tables now fit; legacy recovery receipts remain supported. Return the actual table prefix from private CLI preparation/inspection. Oversized unsupported suffixes still refuse before allocation. No visitor work is added. [Decision](docs/decisions/2026-10-10-bounded-recovery-table-names.md).
- Correct native Store fixture prefixes and require standard Woo tables to exist. Missing tables and failed download-permission queries can no longer pass as empty data. Native actual-source recovery and production rollout require separate qualification.

## Operator tools — 2026-10-10; runtime RC307 unchanged

- Authenticate and review the captured active plugins, Bricks and five global snippets. Native PHP 8.2 parses all 9,668 exact selected files; actual target web signatures pass 57 checks through the captured WordPress fallback, without WordPress/provider/update bootstrap. Preserve legacy controls/current choices, failed operator evidence and exact helper/cron/credential retirement. Full copied-site runtime and actual-source restore/reversal remain open; no runtime/version/deployment change. [Qualification](docs/DHARWAD-COPIED-COMPATIBILITY-2026-10-10.md).

- Compose/authenticate the actual-source recovery envelope and qualify an isolated Linux destination from already saved archives. Preserve native A/B refusals, including the confirmed 30-minute inspection limit, exact cleanup and private custody; reject an unhelpful direct-I/O retry. Record native web PHP observation and unchanged original remote roots/cron. All owned VM/listener resources are stopped; full actual-source restoration remains unaccepted and requires a faster qualified destination. [Evidence and continuation](docs/DHARWAD-LINUX-RECOVERY-2026-10-10.md).

- Complete Dharwad's founder-authorized 682.9 MB offline source/original-code transfer through exact member profiles, a durable shared request budget and resumable ciphertext. Correct generated PHP suffix handling, LiteSpeed range-header compatibility and Windows budget path normalization. Independent archive authentication, native retirement and original root/cron preservation pass. Full actual-source recovery/compatibility remains open. [Evidence](docs/DHARWAD-OFFLINE-RECOVERY-MEMBERS-2026-10-10.md).

## 8.0.0-rc.307 — 2026-10-10

- Exclude exactly WooCommerce's operational `uploads/wc-logs` directory from the consistent recovery file set. Ordinary gateway log appends no longer invalidate an otherwise stable site capture; adjacent uploads and actual media changes retain strict checks. No visitor hooks, queries, writes or background jobs are added.
- Preserve bounded diagnostic initial extents separately through private CLI tooling using the existing authenticated archive/cipher owners. Temporary plaintext is retired on success or catchable interruption. Actual Dharwad file/database capture passes without starting source plugins or mutating source data; recovery-key custody, offline transfer and restoration retain separate evidence. [Source capture](docs/DHARWAD-SOURCE-MEMBERS-RC307-2026-10-10.md), [policy decision](docs/decisions/2026-10-10-operational-woo-logs-and-recovery.md).

## 8.0.0-rc.306 — 2026-10-09

- 10 October operator preparation: encrypt and independently authenticate Dharwad's actual native database (81 tables / 69,966 rows) through real source wpdb without starting live plugins. Independent key recovery, private custody/retirement and duplicate-runner checks pass; complete file pairing, offline custody and actual-source restore remain open. Existing runtime and signed artifacts stay exact. [Evidence](docs/DHARWAD-DATABASE-STATE-CAPTURE-2026-10-10.md).

- Add private CLI preparation for preserving actual installed old Kiwe code independently of its declared package, exercising source WordPress signature functions and retiring exact temporary custody after independent local key recovery. Dharwad's 349-member RC10 server code and CLI fallback checks pass; full-site/offline/state and web/FPM qualification remain separate. Existing RC306 runtime and signed artifacts are unchanged. [Preparation evidence](docs/DHARWAD-PREVIOUS-CODE-AND-CRYPTO-2026-10-09.md).
- Preserve provider shipping identities during inactive Store recovery with their instances disabled, configuration withheld and source-bound review markers. Invalid zero-parent tax locations stay in the encrypted source and are counted separately from valid destination tax rows; positive missing tax parents still refuse. Native CPT/HPOS history remains owned by Woo, without provider activation or replay. [Scope and qualification](docs/WOO-INERT-EXTENSION-RECOVERY-RC306-2026-10-09.md).
- Extend isolated native fixtures for shipping quarantine, valid tax preservation and eleven detached legacy CPT orders under HPOS. No visitor-request work or production changes.
- Qualify the frozen privately signed candidate against official Woo 11.0.1 in native CPT and HPOS, including encrypted recovery/reversal and independent fixture retirement. Local coverage spans 129 gates with the original telemetry timeout retained and a separate focused repair. Actual Dharwad recovery and deployment retain their own prerequisites; no installed-site update or public feed publication.

**Operator preparation — 9 October 2026:** Add a bounded offline file-metadata/capacity audit using the existing capture exclusion owner. It checks complete pages, parent paths, aggregates and quota, emits sanitized counts/hashes, and never accepts metadata as backup or restoration. Fifteen positive/refusal checks pass. Runtime, signed RC305B and installed sites are unchanged. [Dharwad-first preparation](docs/DHARWAD-FIRST-LIVE-PREPARATION-2026-10-09.md).

## 8.0.0-rc.305 — 2026-10-09

- Qualify native Store recovery for the explicitly reviewed Woo 11.0.1 and 11.1.0 versions. Matching captured code/database versions remain mandatory, and restored options and paused-state markers stay bound to the captured version. Other versions still refuse.
- Authenticate every file in the official Woo 11.0.1 dependency before isolated lab recovery. This adds no visitor work or installed dependency. [Qualification evidence and target limits](docs/WOO-VERSION-RECOVERY-RC305-2026-10-09.md).
- Correct the backup catalog's supported-version description. Private candidate B changes only that literal and its manifest; recovery and guard code remain exact to the CPT/HPOS native-executed candidate A. Both private artifacts remain retained; no update feed or live site changes.

## 8.0.0-rc.304 — 2026-10-09

- Keep product analytics scoped to the selected product by using Woo's native report data-store filter. A mixed-product checkout and partial refund exposed whole-order totals in the earlier candidate; its failed receipt is retained. All 129 local gates and native CPT/HPOS 48 joined checks each pass, including a separate unsold control and native role/nonce boundaries. All owned fixtures and jobs are retired. [Evidence and target/provider limits](docs/COMBINED-WOO-RC304-2026-10-09.md).
- Reuse the unchanged native recovery, payment and UI owners. No additional visitor queries, tables, background jobs or provider calls are introduced.

## 8.0.0-rc.303 — 2026-10-09

- Extend the existing private encrypted recovery engine with a typed native Woo 11.1.0 Store adapter. Preserve CPT/HPOS catalog, inventory, orders, refunds, shipping, tax and saved-cart facts; copied providers, payment keys, sessions, consent and queues remain quarantined.
- Block recovered native order-note writes through Woo's real pre-insert filter. Native testing exposed the earlier nonexistent WordPress hook; its failed receipt remains failed.
- Keep paused restored Woo sessions request-local through its native handler selector. Native shutdown had created a session row despite denied commerce actions; cookies, copied tokens, identity allocation and session persistence now remain disabled in this recovery context.
- Preserve the native CPT/HPOS download-grant history flag while withholding reusable permission rows. Paused native permission insertion and admin grant/revoke actions refuse before SQL; resetting HPOS history would disagree with CPT and permit permission regeneration.
- Refuse populated Store destinations and newer reviewed state. A small early MU gate keeps recovered native facts readable while blocking commerce and delivery actions. No new backup format, transaction mirror or unsafe resume switch is introduced. [Contract and current qualification limits](docs/WOO-STORE-RECOVERY-CONTRACT.md).
- Read native timestamps in a verified UTC capture session and restore the caller timezone on success/refusal; do not guess a current offset for `SYSTEM` or named zones. Old ambiguous timestamp archives still refuse restoration.
- Private frozen F qualification passes all 129 local gates, native CPT/HPOS 33 recovery / 42 bootstrap-refusal / 547 isolation checks each, independent retirement and final owner cleanup. Candidate remains unsigned and uninstalled; whole-site/provider/resumed-sales acceptance is separate. [Evidence](docs/WOO-STORE-RECOVERY-RC303-2026-10-09.md).

## 8.0.0-rc.302 — 2026-10-09

- Add reviewed native COD eligibility and saved-cart history tasks; keep campaign automation as the single editing home.
- Validate the final classic/Store API phone, preserve repeat classifications/outcomes and bind settings writes to raw native state.
- Require verified opt-in destinations; reserve uncertain reminders before I/O, block replay/fallback, bound maintenance and initialize schema only after reviewed setup. Signed cart links restore native items once. [Ownership, cost and recovery limits](docs/WOO-CHECKOUT-POLICY-CONTRACT.md). Private qualification passes combined local coverage of 128 gates, native CPT/HPOS 58/707 each, source Chrome and independent retirement. Final E changes CSS/manifest only relative to native-executed D; all PHP/JS remain exact. Candidate unsigned and uninstalled; lab RC277 and Ascendants RC55.5 remain unchanged. [Evidence and limits](docs/WOO-CHECKOUT-POLICY-RC302-2026-10-09.md).

## 8.0.0-rc.301 — 2026-10-09

- Complete native grouped draft/details and bounded ordered contents, upsell and cross-sell journeys. Shared selectors/dialogs retain role, nonce, fresh-state and native readback checks. Installed bundle providers remain native-owned and require their own acceptance.
- Move bestseller status to its own compact task with reviewed approval/maintenance; cold visitor recommendations do no order scans, and scheduled co-purchase work is limited to 50 products per pass. Preserve unavailable/conflicting category state and disclose partial cleanup.
- Capture previously omitted recommendation IDs in product archives and map recovered product relationships to native draft copies. Full Store recovery remains task 17/B3. Private qualification passes combined local coverage of 127 gates, CPT/HPOS 79/702 each, nineteen Chrome observations and independent retirement. Candidate B remains unsigned and uninstalled; lab RC277 and Ascendants RC55.5 remain. [Contract](docs/WOO-MERCHANDISING-CONTRACT.md); [evidence and limits](docs/WOO-MERCHANDISING-RC301-2026-10-09.md).

## 8.0.0-rc.300 — 2026-10-08

- Add shared native refund dialogs with amount/items/tax allocation, explicit returned quantities and native manual/gateway methods.
- Keep uncertain refunds blocked by a bounded signed native-order guard; reviewed no-transfer, native-record matching and record-only recovery never automatically replay gateway or stock actions. Scope the shared order lock to database identity.
- Private qualification passes combined local coverage of 126 gates, native CPT/HPOS 73/701 each, twelve Chrome observations and independent retirement. Rebuild every affected dashboard bundle after correcting shared popup checkbox labels. [Refund contract](docs/WOO-REFUND-OPERATIONS-CONTRACT.md); [evidence and limits](docs/WOO-REFUND-OPERATIONS-RC300-2026-10-08.md). Candidate C remains unsigned and uninstalled; real providers and complete Store recovery retain their later gates.

## 8.0.0-rc.299 — 2026-10-08

- Extend the native order journey with Overview, Fulfilment, Payment and Timeline, compact shared action dialogs, native status/payment/date queue filters and bounded private notes.
- Add native unpaid hold/cancel, verified core offline receipts and completion with exact order capabilities, stale/replay protection, native stock lifecycle and honest uncertain-outcome recovery. Gateway capture/refunds and complete Store recovery remain in their dedicated batches.
- Final private source/native qualification passes baseline 125, CPT 83/701 and HPOS 83/701, twelve shared Chrome checks, independent retirement and public health. [Order contract](docs/WOO-ORDER-OPERATIONS-CONTRACT.md); [evidence and limits](docs/WOO-ORDER-OPERATIONS-RC299-2026-10-08.md). Candidate B remains unsigned and uninstalled; refunds/provider failures and full Store recovery keep their dedicated task boundaries.

## 8.0.0-rc.298 — 2026-10-08

- Extend the existing product journey to native variable-product details, images, categories, tags, per-product attributes and defaults. Create simple or variable drafts in the shared dialog. Prices for variable parents remain derived from their variations.
- Add compact variation dialogs with Details, Pricing, Stock and Delivery steps. Native capabilities, parent ownership, current snapshots, checked transactions and readback protect saves. Disable variations reversibly; preserve parent SEO and unrelated metadata. Reuse native Woo CRUD, lookup synchronization, media and website-local sale-date validation.
- Preserve existing content archive capture of enabled/disabled variations, choices and relationships. Full Store recovery remains task 17/B3. Shared transport now sends the selected attribute ID. [Contract](docs/WOO-PRODUCT-VARIATION-CONTRACT.md); [final private source/native acceptance](docs/WOO-PRODUCT-VARIATIONS-RC298-2026-10-08.md) records baseline 124, native 71/700, shared Chrome checks and independent retirement. Candidate C remains unsigned and uninstalled.

## 8.0.0-rc.297 — 2026-10-08

- Add native product attribute definitions and values to Store tasks, using the shared tabs, filter row, compact cards and dialogs. Native capabilities, stale snapshots and transactional readback protect edits. Renames preserve native addresses, product and variation choices, and SEO metadata. Global definition deletion remains protected.
- Extend the existing encrypted settings backup with reviewed same-site recovery of existing attribute labels. Newer values and native structure remain current; missing definitions/values are refused. Full Store migration and transaction recovery remain in the planned Store recovery batch.

- Retain uncertain edit drafts through saved-state refresh. Restore matching and swapped labels through native IDs, and merge newer values during apply as well as preview. Final source/native acceptance and remaining deployment limits are recorded in [RC297 evidence](docs/WOO-PRODUCT-ATTRIBUTES-RC297-2026-10-08.md).

## 8.0.0-rc.296 — native startup and resource acceptance candidate, 8 October 2026

- Initialize the small Bricks test projection after WordPress loads its native signing function and plugin overrides, before theme template queries. Preserve the exact large restoration source.
- Source resource/reliability preparation is accepted after final baseline122, whole native1633, identity/cache55 and current reporting/lifecycle190. Retain failed RC294 performance, RC295 native startup and the current numerical5% latency breach; dated lead review explicitly accepts the investigated uncached cost at its measured scope. The509-file/512-member candidate remains private, unsigned and uninstalled. [Evidence and limits](docs/RESOURCE-ACCEPTANCE-RC296-2026-10-08.md).

## 8.0.0-rc.295 — shared-host request cost (qualification in progress)

- Keep full Bricks restoration snapshots out of ordinary visitor requests through a small signed native projection, invalidated before source mutations and refreshed by the existing snapshot owner. Preserve legacy source fallback and explicit admin/maintenance repair.
- Retain native control batching and allocate PhoneKey guest identity only when a journey requests it.
- Combined host resource acceptance remains in progress; prior failed measurements and immutable candidates are retained.

## 8.0.0-rc.294 work in progress — ordinary request controls, 8 October 2026

- Batch the small boot controls through WordPress's own option cache, preserving native writers and invalidation. Failed batches clear their negative entries and fall back to native individual reads; cache priming cannot stop early authentication from loading.
- Allocate PhoneKey's visitor cookie when an identity journey requests it. Ordinary anonymous pages acquire no PhoneKey visitor cookie; existing visitor identities remain valid, and a new identity is stable in its first request.
- STSEO-8 resource qualification is in progress. Initial extended-profile observations and failed fixtures remain diagnostic evidence. Fresh-install optional defaults are unchanged; explicit site choices are retained. No Ascendants or served-lab package upgrade, signature or release acceptance is claimed.

## 8.0.0-rc.293 candidate — reversible SEO handover and copied reporting isolation, 8 October 2026

- Review supported Rank Math metadata and saved defaults without replacing an active provider. Retain exact before-images, resume incomplete imports and retire each metadata journal pair atomically; newer native choices remain protected during undo.
- Suppress competing Bricks SEO/Open Graph output while a recognized SEO provider owns it. Actual Rank Math testing exposed duplicate sharing titles; native Bricks settings remain saved and available as fallbacks after a reviewed handover.
- Share the conditional native defaults writer between manual editing, handover and encrypted snapshots. Failure recovery reverses its own partial profile writes while preserving newer edits and the retained before-restore copy.
- Preserve copied search/security summary rows as private historical evidence. An authenticated recovery marker prevents unmapped source identities from becoming destination reporting authority or triggering reporting setup. Existing auth, consent, PhoneKey, PWA and campaign ownership boundaries remain intact.
- Acceptance: final frozen runtime baseline121, native actual Rank Math119/Kiwe118, compiled Chrome29 and independent retirement29; the exact508-file/511-member archive is private, unsigned and uninstalled. [Evidence and limits](docs/SEO-HANDOVER-RECOVERY-RC293-2026-10-08.md). Unsupported or implicit provider behavior keeps removal readiness false; no Ascendants Rank Math removal or production test is claimed.

## 8.0.0-rc.292 candidate — isolated shared-host search jobs, 7 October 2026

- Scope the search writer lock to the native database and table prefix, using the established SecureTrack isolation pattern. Websites sharing a database server and common WordPress prefix can run independent jobs; competing writers for the same tables still return immediately.
- Include the RC291 website-owned Search Console reports, encrypted read-only connection, bounded historical imports and typed backup choices. Connection controls now distinguish retained reporting choices from available credentials after disconnect or history-only import.
- Preserve the verified private RC291 archive. Current release/native/browser evidence is linked in the [search-report completion report](docs/SEO-SEARCH-PERFORMANCE-RC292-2026-10-07.md); actual Google authorization, full mapped history recovery and combined performance remain separately qualified.

## 8.0.0-rc.291 candidate — website-owned search reports, 7 October 2026

- Add an encrypted website-owned, read-only Search Console connection. Manager-confirmed background checkpoints fetch final daily property totals and bounded page/query detail; visitor rendering and report reads never fetch provider data.
- Keep Pacific calendar dates, search types and property/page aggregation separate. Repeated publications and historical Rank Math keyset imports are idempotent; incomplete detail never invents zero traffic or growth. Shared Analytics and SEO goals consume stored, labelled evidence.
- Bound retention, cardinality, transfer responses, pagination and retry work. Preserve source rows, refuse unknown source schema, retire expired/revoked grants safely, and pause changed search choices restored by the existing encrypted snapshot owner. Full mapped history recovery/handover remains STSEO-7.
- This private source candidate is uninstalled. Native/provider-contract, browser and final release acceptance are recorded separately; an actual configured Google account/property is still required for external provider acceptance. Ascendants remains unchanged.

## 8.0.0-rc.288 candidate — native SEO defaults and discovery, 7 October 2026

- Website managers can review and save native homepage, blog, content-type, taxonomy and archive defaults in the shared SEO dialog. Individual fields and native Bricks values retain their documented precedence; active external SEO providers keep frontend ownership.
- WordPress owns regular sitemap pagination and rendering. Kiwe adds bounded cached projections and optional stable news sitemaps, with native indexing, privacy, password, canonical and Bricks exclusions. Ordinary record rendering does not rebuild the Design Context library.
- Taxonomy and post metadata imports use separate bounded native queues. Failed source reads or writes stall without advancing the cursor; unknown variables remain unsupported and source metadata is preserved.
- Interrupted source writes now fail package integrity checks on null-filled or invalid text. Actual native testing also repaired missing mutation-proof denial, the core taxonomy callback signature and current-object password protection.
- Acceptance: 47 local output, 40 metadata, 19 synthetic Chrome, 104 native Kiwe and 32 actual Rank Math checks; all 117 current release gates are covered by the preserved failed full baseline plus repairs. Final independent source/code/retirement/API checks and the exact 496-file/499-member package pass. Provider classes follow the exact autoload filename contract. [Current evidence and remaining handover scope](docs/SEO-FOUNDATION-RC288-2026-10-07.md). This private unsigned candidate remains uninstalled; Ascendants and the served lab are unchanged.

## 8.0.0-rc.287 candidate — bounded SecureTrack history lifecycle, 7 October 2026

- Replace the native retention callback with an indexed, resumable owner: at most 200 candidates per source table, no-wait connection ownership, transactional reporting/disposal ordering, a 500 ms MariaDB statement limit and a two-second between-statement budget. Failed or lost connections roll back instead of replaying mutations.
- Retire projected low-risk expired history, detached pages, detached account clocks, inactive unreferenced address/network/learning state and old resolved incidents. Preserve pending reports/reviews, red or held evidence, active accounts, trust, bans and live counters; uncertain legacy network/learning clocks remain held.
- Use the website clock for native event/page/session cutoffs and new learning/network observations. Keep explicit zero-day and disabled choices. Add explicit schema maintenance (2.0.18), durable cursors, exponential failure backoff, stable site scheduling offsets and callbacks that survive switching the security engine off.
- Gate optional observations against recent maintenance health and sampled storage capacity. Reuse the native atomic counter for a saturated 20,000 recorded-visit daily budget. Expose affected traffic coverage as incomplete instead of fabricating zero traffic or growth comparisons. Essential enforcement and identity remain separate owners.
- This private candidate does not change Ascendants or retire Rank Math. SEO/source handover, backup compatibility and combined HTTP/concurrency acceptance remain the following STSEO tasks. Native acceptance and final package evidence are recorded in the lifecycle completion report when verified.
- Acceptance: 30 local lifecycle, 28 schema and 190 native checks plus four preservation checks, current composed coverage of 115 gates and exact package verification. The initial full baseline failed generated catalog provenance; official regeneration and 17/17 focused compiler checks pass. Failed native A-E/G and passing intermediate F/H are preserved; [current evidence and remaining scope](docs/SECURETRACK-LIFECYCLE-RC287-2026-10-07.md).

## 8.0.0-rc.286 candidate — bounded reporting and durable activity, 7 October 2026

- Aggregate recorded traffic and security events through SecureTrack's existing owner. The background job reads indexed dirty batches and commits raw markers, weighted duration totals and session membership together. A dedicated native database connection refuses automatic query replay after connection loss.
- Preserve exact distinct sessions across entire reporting periods, including sessions active on multiple days. Late page timing uses the existing beacon write to mark the native record dirty; no extra reporting write is added to a page view or beacon.
- Cap daily summary, session membership and account-activity cardinality. Keep 185 days of reporting data for 90-day and equal previous comparisons. Missing, pending, stale, capacity-limited or invalid coverage stays explicit; incomplete history does not produce growth comparisons or a claimed successful AI strategy.
- Read Users' last recorded activity from SecureTrack's durable account summary instead of retained sessions. Failed sign-ins do not identify their target as an authenticated actor; PhoneKey trust, WordPress accounts and consent remain separate authorities.
- Add explicit SecureTrack schema maintenance (2.0.17), bounded scheduled aggregation and reporting-before-prune checks. Wider history lifecycle, native SEO handover, new backup-state compatibility and complete HTTP performance acceptance remain STSEO-3 through STSEO-8. This private source candidate is not a live upgrade.
- Acceptance: 27 local and 99 native checks plus four preservation checks, one final 115/115 baseline and exact package verification. Failed native A/B receipts remain preserved; [completion report and remaining scope](docs/SECURETRACK-REPORTING-RC286-2026-10-07.md).

## 8.0.0-rc.285 candidate — lean SecureTrack ingestion, 6 October 2026

- Share one IP/session resolution between a visitor event and its detailed page record. Keep a first-request tracking cookie stable through the footer, increment page counts atomically, and create no page record or false count after failed event/session/page inserts.
- Leave routine diagnostic option/transient persistence off by default. `KIWE_SECURETRACK_DIAGNOSTICS=true` enables support diagnostics with per-key throttling, including errors; the security event ledger and explicit schema-maintenance receipt remain independent.
- Batch Site Brain's at-most-six keyed features into one prediction lookup and one atomic multi-row observation write, retaining occurrence counts, existing confidence and trusted/containment classification.
- Reuse SecureTrack's native atomic rate-counter owner for visit bursts, avoid unchanged risk/activity/flag writes, and stop ordinary requests from opportunistically deleting expired counters. Existing scheduled cleanup remains the expiry owner.
- Bound boolean threat/repeat result sets without changing their predicates or thresholds. Native schema, trust, PhoneKey audit, brute-force and disabled-feature acceptance remain required; complete aggregate/history lifecycle, Rank Math handover and full HTTP resource acceptance belong to later STSEO tasks. No Ascendants deployment is claimed.

## 8.0.0-rc.284 candidate — bounded original-site capture overhead, 6 October 2026

- Reduce retained-source observation memory by storing the exact six file identity fields as compact tuples and releasing a redundant authenticated inventory before the native database view. Reauthenticate and compare the complete inventory and ciphertext descriptor after that view; file drift and substitution still refuse.
- Read up to 64 rows per indexed database page instead of 16, bounded to 12 MiB of inline row bytes. Large rows retain chunked reads, connection/read-view checks, exact cursor bytes and independent encrypted-member verification.
- Keep the accepted RC283 file-only capture separate from the failed original database attempt. Its final receipt is absent, its cause is unestablished, and the media lease is explicitly retired. Full original backup, offline authentication and restored qualification remain pending; Ascendants remains RC55.5.

## 8.0.0-rc.283 candidate — generated-cache source drift, 6 October 2026

- Declare the native Rank Math sitemap cache and CompressX diagnostic directory outside recoverable website content. Installed plugin source confirms both owners and regeneration behavior. Keep original uploads and CompressX public derivatives included; new media requires a fresh encrypted file member.
- Operator preparation can capture a fresh file member without booting WordPress, then reuse the same shared authentication, current source-tree checks and ended native database view. A file-only receipt never claims a full recovery set. Release and original-site recovery acceptance remain separate.

## 8.0.0-rc.282 candidate — authenticated capture continuation, 6 October 2026

- Reuse an existing complete encrypted file member only after full authentication, an exact reviewed inventory match and a fresh native database read view. Reauthenticate the retained member after that view ends; corrupt, changed or mismatched input refuses. Partial databases are never resumed as completed captures.
- Give the existing bounded dashboard job a sixty-minute operation budget. Private operator preparation can complete observed members and the recovery envelope in separate invocations, using the same Backup owners and a checksum-bound member receipt. This does not establish a hosting command lifetime, account quota, writer freeze or atomic file/database snapshot.
- Keep child output in private files and require the native final shutdown receipt and exit status. Original-source offline authentication, restored qualification and production release remain separate acceptance boundaries; no Ascendants upgrade is claimed.
- Harden operator diagnostics for native exits before capture returns. An early guard can publish only refusal; success still waits for native shutdown. Private phase/ciphertext/memory progress contains no content or credentials. These operator-only repairs leave the immutable signed runtime package unchanged.

## 8.0.0-rc.281 candidate — dashboard backup capacity alignment, 6 October 2026

- Align private dashboard capture jobs with the reviewed original-source file bounds: a capture may reserve up to 64 GiB, with 128 GiB across retained website jobs, and receives a bounded thirty-minute worker budget. Existing native free-space checks, actual-byte accounting, locks, role checks, two-account/four-site attempt counts and refusal of unsupported database estimates remain active.
- Qualify the larger reservation through a real capture path using the maximum supported native database storage estimate. Journal values above the new reservation ceiling still refuse, and acknowledged removal releases the reservation. The original Ascendants capture and offline release are separately tracked; these ceilings do not certify account quota or deployment.

## 8.0.0-rc.280 candidate — original-site recovery preparation, 6 October 2026

- Portable website capture declares and skips the native WordPress debug log and an existing uploads ZIP, so large diagnostic or duplicate backup files do not prevent website recovery. Source files, uploads and native database limits remain bounded; the skipped paths remain visible in the authenticated inventory.
- The original Ascendants audit also identified an old BackWPup archive and a source larger than the former fixture limits. Known backup work directories stay outside the website set. Reviewed limits now allow 150,000 files, 16 GiB of website files, four million database rows and 48 GiB of private recovery work; per-file, per-table, frame, metadata, native transaction and operation budgets still apply. These bounds do not certify account storage quotas or every maximum-size combination.
- Independent CLI source preflight checks the original configuration, native tables and per-option fingerprints without booting or replacing live WordPress/Kiwe. Ascendants target capture and offline release acceptance are recorded separately; this entry does not claim deployment.
- Source compatibility follows native WordPress iteration for sparse numeric active-plugin keys. It preserves plugin values and rejects unsupported named/negative keys, duplicates and unsafe paths without rewriting the native option.

## 8.0.0-rc.277 candidate — combined non-Woo acceptance repair, 6 October 2026

- Deny media archive routes at the shared native upload permission boundary before an unauthorized request reaches the handler. Existing object ownership, nonce, origin and mutation checks still apply.
- Retain RC276 bounded PhoneKey/SecureTrack recovery and native revision/autosave preservation. Make reused native fixtures follow current Media naming, optional Woo availability and an explicitly prepared actor. RC276 failed native receipts remain failed.
- Run 6 is accepted and RC277 is installed on the authorized lab: one 113/113 baseline, 506 native feature checks in eight composed scopes, 17 Chrome observations, separate controlled per-option upgrade/preservation and independent retirement pass. First aggregate/diagnostic failures remain failed. Actual Ascendants source/offline preparation is run 7 and reversible upgrade is run 8; two planned runs remain through upload, 16 overall. Ascendants remains unchanged; no signing, commit or push. [Evidence and limits](docs/COMBINED-NONWOO-RC277-2026-10-06.md).

## 8.0.0-rc.276 candidate — native recovery choices and combined acceptance, 6 October 2026

- Restore bounded known PhoneKey and SecureTrack configuration through the existing inactive native-table owner. Source credentials, verification, trust, queued delivery, network enforcement and AI remain quarantined; the destination owner configures enrollment and providers afresh. Invalid known values refuse before activation.
- Extend the native non-Woo roundtrip fixture with saved revisions and unsaved autosaves and reuse current workspace, editorial, media, campaign, configuration, public profile, service-history and Bricks proofs in isolated replicas. Native and browser acceptance are pending until their receipts exist.
- Run 6 remains in progress; Ascendants RC55.5 is unchanged. Current full-site readiness is false. No signing, commit or push.

## 8.0.0-rc.275 candidate — Bricks shutdown repair and offline qualification, 6 October 2026

- Register the native integer Bricks popup resolver with zero accepted shutdown arguments for WordPress no-payload actions; preserve post-save handling. Meaningful dispatcher and actual active-theme native source/restored shutdown checks pass.
- Qualify saved encrypted Windows files, independent authentication, bounded re-upload, isolated native non-Woo WordPress/Bricks recovery/rendering, exact preboot reversal and failure refusal. Independent retirement restores the original lab root/sole cron; failed native attempts remain failed.
- [Run 5 evidence and limits](docs/WHOLE-SITE-ROUNDTRIP-RC275-2026-10-06.md): current 113/113 coverage combines the initial failed 110/113 full run and three corrected focused generated/documentation gates. Full-site readiness remains false; required native adapters and current combined acceptance are run 6. Lab RC268/recorded Ascendants RC55.5 unchanged; no signing/deployment/commit/push.

## 8.0.0-rc.274 candidate — interrupted activation and exact reversal, 5 October 2026

- Extend the private activation owner with authenticated version-2 checkpoints, immediate journal successors and inode-bound physical placement. Reacquire the existing native/table/stage leases after process death; the destination may be between directory renames. Keep original and recovered native descriptors exact and reject new original dependencies.
- Resume verified building copies by appending only bytes after an exact authenticated source prefix, complete an interrupted switch or reverse directly from supported pre/post-rename states. Repeated activation/reversal is safe only while the bound state remains exact. Reverse intent cannot reactivate. Interrupted retirement removes only a decreasing subset of acknowledged copies.
- Add a private recovery CLI resume action and real direct-worker termination/failure/conflict tests. No public fault flag, WordPress bootstrap or new account/provider authority is introduced. One 113-gate baseline, 143 local and 139 native interruption checks with 23 verified direct SIGKILL terminations pass; independent retirement and exact original root/cron readback pass. Candidate remains unsigned/uninstalled, full-site readiness false. [Evidence](docs/RECOVERY-INTERRUPTION-RC274-2026-10-05.md). Lab remains RC268, Ascendants recorded RC55.5; no production write, signing, commit or push.

## 8.0.0-rc.273 candidate — isolated file/database activation, 5 October 2026

- Add reviewed private owner activation after exact migrated/quarantined native preparation. Bind complete source and prepared file inventories, the original native table descriptors and both encrypted receipts. Require explicit code review, paused requests/writers/host cron and private withheld-state review; unknown overrides refuse.
- Assemble the complete file tree privately. Keep the destination's exact native connection and eight authentication secrets, change only its verified database prefix and replay/cache guards, retain its host directives, and hold captured configuration/cache drop-ins inert. Publish by same-volume root renames while the existing native/stage leases and table locks remain held. Keep the complete original root and native namespace for reversal.
- Add independent inspection, normal exact reversal and retirement of reversed copies. Newer/unknown files, original or recovered native data, links, receipt drift and unsupported configuration refuse. Encrypted chunked write-ahead state and directory synchronization retain uncertain activation for inspection; abrupt interruption/resume qualification remains run 4. Delivery run 3 is accepted: one 112-gate release baseline, 51 local policy, 36 native activation/reversal, 56 ownership and 52 migration checks pass, with exact independent cleanup and 490-file/493-entry packaging. The failed host-disabled symlink attempt remains separate; native link creation is unproved. Full-site readiness remains false. Next is run 4 interrupted activation/full reversal; 19 planned runs remain, five through Ascendants upload. [Evidence and limits](docs/RECOVERY-ACTIVATION-RC273-2026-10-05.md). This source is not installed. Lab remains RC268 and Ascendants recorded RC55.5; no production write, commit, push or signing.

## 8.0.0-rc.272 candidate — destination ownership and copied-state quarantine, 5 October 2026

- Add an optional private source-bound ownership plan after reviewed inactive URL/prefix migration. Verify the prepared destination's native owner membership and modern WordPress password privately; explicitly bind a matching archived account or allocate a noncolliding native owner while preserving authored content IDs.
- Reuse native role definitions, Site Owner policy and account suspension. Remove archived passwords, reset tokens, sessions, app passwords, PhoneKey trust/factors, consent indexes, provider credentials, cron and queued delivery from the prepared database. Keep exact original state inert in its authenticated private source. Known design/profile data survives; unknown operational state remains quarantined pending its native adapter.
- Transactional quarantine locks exact inactive tables and reads the prepared owner under native locks. Stale owner credentials, identity ambiguity and newer recovered data refuse readiness or retirement. No WordPress bootstrap, uploaded PHP execution, live prefix switch or public role bypass is introduced. All 111 current local gates have combined coverage after one focused changelog repair; 57 local ownership, 55 native ownership and 52 migration regression checks pass. The failed baseline/first native fixture are retained separately. Independent retirement and immutable 488-file/491-entry packaging pass. Delivery run 2 is accepted; 20 planned runs remain, six through Ascendants upload. Activation and complete interruption/reversal remain runs 3–4; withheld settings/history require native adapter qualification before whole-site recovery. Lab stays RC268 and Ascendants remains recorded RC55.5; no commit, push or signing. [Evidence and limits](docs/RECOVERY-OWNERSHIP-RC272-2026-10-05.md).

## 8.0.0-rc.271 candidate — reviewed portable migration, 5 October 2026

- Add a private source-bound migration plan to inactive native database preparation. Update canonical/legacy/scheme-relative URLs, normalized roots and native role/usermeta prefixes without changing GUIDs, primary keys, JSON numeric identities, credential columns or opaque binary data.
- Rebuild nested serialized byte lengths and map Bricks-shaped settings without instantiating objects. Refuse unsupported encodings, collisions, resource overruns, mismatched native URLs, unreviewed dependencies and unsupported layouts. Bind transformed native digests, the encrypted plan and change count to the existing receipt/locked retirement owner.
- Actual PHP 8.2.33/MariaDB evidence passes 52 native database checks, 63 value/policy checks and nine original-state checks. Fixtures, kit, helper and lock retire; independent root/cron inventories return exactly to their starting state. Candidate is not installed; lab remains RC268 and Ascendants remains recorded RC55.5. [Evidence and limits](docs/RECOVERY-MIGRATION-RC271-2026-10-05.md), [decision](docs/decisions/2026-10-05-portable-recovery-migration.md).
- All 110 current gates pass: one full baseline passed 109, followed by a focused repair of the generated token catalog version and 17/17 affected foundation checks. Original failure retained. Immutable 487-file/490-entry packaging and all native raw hashes verify. Delivery run 1 is accepted; 21 planned runs remain, seven through Ascendants upload. Copied-state quarantine is run 2; activation, interrupted reversal and combined non-Woo acceptance retain their planned rows. No atomic source freeze, universal plugin compatibility, live recovery, production deployment, commit, push or signing is claimed.

## 8.0.0-rc.270 candidate — inactive native database recovery, 5 October 2026

- Restore authenticated private-stage database data into a fresh, inactive native prefix through an independent owner CLI. Parse supported table definitions and build new statements; archived SQL is never executed verbatim. Preserve NULL, empty, binary and large cells, native keys, decimals, serialized bytes, explicit timestamp offsets and identity sequences.
- Bind encrypted write-ahead receipts to source/destination and native content. Use private/native leases, exact readback and locked cleanup; refuse changed data, unknown files/tables, new dependencies, dynamic/overlapping destination prefixes and unsupported definitions. Catchable interruption cleanup preserves uncertain data.
- All 109 release gates pass in one run. Current native source proof passes 35 actual MariaDB checks, 56 parser checks and nine original-state checks on PHP 8.2.33; local HTTP denials, immutable 486-file packaging and complete helper/job retirement pass. The first surrounding native readback failure remains separate. Candidate not installed: lab code remains RC268 and Ascendants remains recorded RC55.5. No production deployment, commit, push or signing.
- This unit restores an inactive database copy. Serialized URL/prefix mapping, copied credential/consent/delivery quarantine, live file/database activation and complete interrupted cutover reversal remain unfinished. [Decision](docs/decisions/2026-10-05-inactive-native-database-recovery.md), [scope and evidence](docs/INACTIVE-DATABASE-RECOVERY-RC270-2026-10-05.md).
- Documentation only: replace ambiguous launch-gate countdowns with a [22-run forecast and four repair slots](docs/DELIVERY-RUN-PLAN-2026-10-05.md), actual-attempt ledger and explicit interruption gaps. Current agent/handoff input falls from 156,129 to 10,421 bytes; exact histories, native authority and safety instructions are retained. Runtime, immutable candidate and installation state are unchanged; no product tests are repeated for this planning cleanup.

## 8.0.0-rc.269 candidate — independent private recovery preparation, 5 October 2026

- Add a CLI owner route that works without WordPress booting. A matching encrypted recovery set/source observation is authenticated completely before staging private inert files and binary database records.
- Preserve the running destination, connections and salts; refuse public/linked paths, mismatched or corrupt input, changed/unknown staged content and contended private leases. Verify expanded capacity, exclusive creation, synchronized writes and authenticated completion; bounded cleanup preserves foreign changes.
- This candidate prepares a recovery stage only. URL/prefix transformation, provider/consent quarantine, reviewed destination activation and complete rollback remain unfinished. The source consistency policy, earlier RC268 acceptance gaps and Ascendants deployment state are unchanged. [Decision](docs/decisions/2026-10-05-private-destination-recovery-stage.md).
- All 108 baseline gates pass in one run, with 38 local/39 actual Linux PHP 8.2.33 staging checks, 440 affected regressions and four local HTTP denials. The immutable candidate is verified but not installed; the temporary lab proof kit/helper/cron are retired. [Executed evidence and remaining implementation](docs/PRIVATE-RECOVERY-STAGE-RC269-2026-10-05.md).

## 8.0.0-rc.268 candidate — protected portable capture, 5 October 2026

- Fix default-off native role guards so unrelated routes never resolve the optional capture module, and absent enabled modules fail closed. Seven boundary regressions cover create, queue and removal.
- Package the previously source-accepted bounded native capture, same-connection supervision, CLI handoff, authenticated review stream and default-off shared Backups controls. Retain the native option loading-policy correction.
- RC268 is installed only on the lab, with combined 107-gate coverage, exact served assets, actual native capture and authenticated HTTP/nonce checks. Saved-file delivery is unverified and native options preservation failed; neither the release nor destination restoration is accepted. Test captures/helpers/preview/worker entries/crons are retired; RC266 recovery remains private. Ascendants is untouched. [Exact current evidence and remaining work](docs/PROTECTED-CAPTURE-RC268-2026-10-05.md).

## 8.0.0-rc.267 candidate — protected portable capture, 5 October 2026

- Package the previously source-accepted bounded native capture, same-connection supervision, CLI handoff, authenticated review stream and default-off shared Backups controls. Retain the native option loading-policy correction.
- RC267 was not installed: the full baseline had 99 passes and eight failures. Its immutable candidate and failed evidence remain retained; RC268 supersedes it with the optional-module fix and normal metadata correction. [Current test status](docs/PROTECTED-CAPTURE-RC268-2026-10-05.md).

## Unreleased

- Forward one verified PDF attachment through compatible managed Key SMTP. complete native capture and connection supervision, 5 October 2026

- Supervise the same native database connection throughout capture and inspect its owned read view during long file work; refuse idle reconnects or lost views and retire partial ciphertext without changing database defaults.
- Keep public failures generic; trusted operator diagnostics retain only a safe immediate library filename/line, never the original message, SQL, path or external callback exception.
- Actual complete lab capture/authentication passes for 17,643 files and 68 tables, with 364 affected local/six syntax checks, thirty native checks and 55 independent retirement checks. Prior failed attempts are retained as evidence. Source is unpackaged/uninstalled; lab RC266/Ascendants RC55.5 unchanged; five launch gates remain open and original preservation unresolved. [Evidence and remaining acceptance](docs/PORTABLE-FULL-CAPTURE-2026-10-05.md).

## Unreleased

- Forward one verified PDF attachment through compatible managed Key SMTP. default-off site capture controls, 5 October 2026

- Add bounded account-owned attempt listing, narrow native REST/attachment adapters and CLI-only queueing; retain current owner, nonce/Origin/expiry/source/stream authority and cleanup after access loss.
- Add compact preview cards/shared dialogs, safe reconciliation after a lost queue response, private phrase memory, paused polling and phone/keyboard targets; feature-off installations register no capture entrance or automatic worker.
- 225 local/seven syntax checks, 51 native WordPress/23 wrapper and twelve final Chrome mock checks pass; nineteen native/seven local retirement checks pass. Actual protected native browser/original-site capture and destination recovery remain unaccepted. Source is unpackaged/uninstalled; lab RC266/Ascendants RC55.5 unchanged; five launch gates open and original preservation unresolved. [Evidence](docs/PORTABLE-CAPTURE-CONTROLS-2026-10-05.md).

## Unreleased

- Forward one verified PDF attachment through compatible managed Key SMTP. protected offline capture transport, 5 October 2026

- Add bounded private review streams, busy-aware status and one-pass checksum completion withholding through existing native job/account/storage owners.
- Replace the unpublished source-bound observation seal with strict portable-frame authentication; preserve selective same-site encryption and refuse unproved source consistency or full recovery readiness.
- 429 affected local and native 21/53 account/transport checks pass; both failed native receipts retained, host-disabled link tests unexecuted, all exact helpers/jobs/crons retired. Source uninstalled; lab RC266/Ascendants RC55.5 unchanged; five launch gates open and original preservation unresolved. [Evidence](docs/PORTABLE-CAPTURE-DOWNLOAD-2026-10-05.md).

## Unreleased

- Forward one verified PDF attachment through compatible managed Key SMTP. native database traversal, 5 October 2026

- Replace growing row offsets with typed primary-key range traversal; require native plans and preserve exact numeric, Unicode/collation, binary and temporal keys. Alias every projection to fix the native WordPress duplicate-result-name row-shape failure.
- Add explicit v2 256 KiB large-row chunks up to 16 MiB, complete row/table/transport authentication and strict interruption refusal. Preserve legacy v1 reading and native owner/session boundaries.
- 356 affected local checks and native 29/42/65 database/traversal/recovery checks pass; both earlier failed results retained, owned artifacts/crons retired. Source uninstalled; lab RC266/Ascendants RC55.5 unchanged; five launch gates open and original preservation unresolved. [Evidence](docs/PORTABLE-DATABASE-TRAVERSAL-2026-10-05.md).

## Unreleased

- Forward one verified PDF attachment through compatible managed Key SMTP. native capture handoff, 5 October 2026

- Add one-use encrypted capture handoff through the existing Secret Store and private backup vault, driven by native CLI WordPress cron with observed readiness, expiry, nonblocking locks and one attempt per invocation. Keep recovery passphrases out of journals, scheduler arguments and output.
- Recheck initiating native account access after closing the database read view and before retaining completion; restore the prior cron principal on refusal/success. Fail safely for expired, damaged, missing, mismatched or replayed handoffs. Require private checkpoint permissions and keep request passphrase validation cheap.
- 310 affected local checks, 31 actual WordPress handoff checks, 18 wrapper and 10 retirement checks pass. All exact owned artifacts/cron are retired. This supersedes the earlier prototype’s no-handoff limitation, but browser capture/download, full-source proof and destination restore remain unfinished. Source is unpackaged; lab RC266/Ascendants RC55.5 unchanged; five launch gates remain open and original preservation unresolved. [Scope and evidence](docs/PORTABLE-CAPTURE-HANDOFF-2026-10-05.md).

## Unreleased

- Forward one verified PDF attachment through compatible managed Key SMTP. private capture jobs, 5 October 2026

- Pair source file drift checks with one inspected native database read view; source observation remains distinct from an atomic writer freeze.
- Add private capture attempts through the existing Backups/vault owners, with native account/source binding, quotas, nonblocking locks, redacted failure journals and fresh-attempt restart. Private outer/member verification precedes retaining the ciphertext. Repair Windows open-lock retirement and failed checkpoint temporary cleanup.
- 236 affected local and 150 native boundary checks pass, with exact owned cleanup; shared content/media regression passes. The prototype exposes no worker handoff, client full-site download or destination restore route and requires a new complete release before installation. All five launch gates remain open; original RC266 aggregate preservation remains unresolved. [Scope and evidence](docs/PORTABLE-CAPTURE-JOBS-2026-10-05.md).

## Unreleased

- Forward one verified PDF attachment through compatible managed Key SMTP. portable backup foundations, 4 October 2026

- Preserve literal POSIX filenames with an authenticated source name policy and add a bounded database/files/layout recovery-set transport. The original lab filename/layout blocker is resolved. 257 current local checks and focused native runs of 160 and 90 checks pass; source consistency, capture jobs/download and destination recovery remain unfinished. [Current evidence](docs/PORTABLE-NAMES-AND-RECOVERY-SET-2026-10-04.md).

- Add draft encrypted native table capture, source dependency preflight and whole-tree file-drift refusal.241 affected local checks and 129 native primitive checks pass; actual lab path incompatibility, a coherent full-site set, capture jobs/UI and migration remain open. A real Linux link refusal and 20-check artifact retirement pass. [Evidence](docs/PORTABLE-CAPTURE-CONTINUATION-2026-10-04.md).
- Preserve current native option loading policy in the draft settings restore writer; local restore/rollback regressions pass. These changed runtime bytes are not in the RC266 artifact. [Scope and evidence](docs/PORTABLE-BACKUP-FOUNDATION-2026-10-04.md).

## 8.0.0-rc.266 - selected native Kiwe choices, 4 October 2026 (installed lab candidate; final acceptance pending)

- Add technical-owner app presentation, installation/notification prompts, local analytics and page-schema choices to the existing encrypted settings task, with per-field review and common before-copy/rollback.
- Reuse the four original form validators and the native Settings persistence path. A fresh selected-field merge preserves unrelated legacy, protected and newer fields. Credentials, consent, verification, sessions, security policy and campaign/history records are excluded.
- Local release/behavior evidence and an isolated native fixture are recorded in the [candidate report](docs/BACKUPS-CONFIGURATION-RC266-2026-10-04.md). 33 native and 14 shared client Chrome checks pass on installed RC266; final aggregate preservation and technical-owner Chrome acceptance remain open, B4 is partial, Woo is paused and Ascendants RC55.5 is unchanged.

## 8.0.0-rc.265 - restore review focus, 4 October 2026

- Shared workspace dialogs regain keyboard focus when an asynchronous task finishes or changes its screen, while preserving focus already inside the popup.
- Settings coverage now includes the optional organization and account profile choices and explicitly excludes full account/security recovery. Current 106-gate local baseline, native recovery/rollback, Chrome focus/review, served-byte and exact preservation/retirement acceptance pass. [Evidence and remaining units](docs/BACKUPS-ACCOUNTS-RC265-2026-10-04.md). B4 stays partial; Ascendants RC55.5 is untouched.

## 8.0.0-rc.264 - native account profile backups, 4 October 2026

- Account profiles joins encrypted website snapshots. Names, biographies, public links and eligible public-team details recover through the existing Users writers, with per-person permission checks, identity/role fingerprints and a complete field review. Newer people remain; login, credentials, roles, verification, consent and security state are excluded.
- The bounded B4 candidate uses the shared private vault, protected downloads, retained before-copy and partial-write rollback. [Scope, acceptance and remaining work](docs/BACKUPS-ACCOUNTS-RC264-2026-10-04.md). Full account and whole-site recovery remain open.

## 8.0.0-rc.263 - shared snapshot confirmation and geometry, 4 October 2026

- Private settings-copy removal uses the common Kiwe popup with explicit confirmation, cancellation and guarded native removal. Snapshot checkboxes have even dimensions and a 44px label target; saved non-design restores omit unrelated design selectors.
- Bounded organization recovery is accepted on the lab, including native changed-data/rollback and actual Chrome computer-file recovery. [Evidence, exclusions and remaining units](docs/BACKUPS-ORGANIZATION-RC263-2026-10-04.md). B4 remains partial; Ascendants remains RC55.5 untouched.

## 8.0.0-rc.262 - native organization snapshots, 4 October 2026

- Tags, custom user groups and menu visibility/order use the existing encrypted settings backup task and their original native stores. Detailed review precedes recovery; newer groups/accounts survive and consent, verification, sessions and active campaigns stay unchanged.
- Bounded B4 organization scope, native record limits, identity checks and automatic partial-write rollback are defined in the [contract](docs/ORGANIZATION-BACKUP-CONTRACT.md). [RC262 acceptance record](docs/BACKUPS-ORGANIZATION-RC262-2026-10-04.md) retains native/file recovery attribution separately from the current RC263 UI correction. Full account and whole-site recovery remain open.

## 8.0.0-rc.261 - shared client design-backup access, 4 October 2026

- Limited clients can use the exact native design package mutations and protected download through the shared workspace guard. Related routes, wrong methods and actors without native design permission remain denied; owned cleanup stays available after permission loss.
- Bounded B2 composition is accepted on the lab, with separate copies and live-settings reviews, native preservation/rollback and documented browser boundaries. [Evidence and remaining work](docs/BACKUPS-DESIGN-PACKAGE-RC261-2026-10-04.md). Ascendants RC55.5 is untouched.

## 8.0.0-rc.260 - combined native Bricks design package, 4 October 2026

- Backups composes native global settings, eligible templates and their referenced images/fonts into one encrypted same-site file with durable progress. Source changes during capture are refused; interrupted child starts reuse native journals.
- Recover new copies first, then review live design settings separately. Referenced templates need native publication; native readback, before-copy and CSS refresh remain authoritative. Confirmed completion survives interruption in cleanup. [Acceptance and limitations](docs/BACKUPS-DESIGN-PACKAGE-RC260-2026-10-04.md). Woo remains paused and Ascendants RC55.5 untouched.

## 8.0.0-rc.259 - design recovery coverage wording, 3 October 2026

- Current Chrome acceptance found an older Media coverage sentence limiting recovered copies to content drafts. The catalog now also describes explicit global design recovery, while keeping existing published content records unchanged. The RC258 native recovery behavior is unchanged. [Release and attributed evidence](docs/BACKUPS-DESIGN-RECOVERY-RC259-2026-10-03.md): 103 RC258 local gates covered across the original run and metadata repairs, 34/38/51 native suites, all five RC259 affected gates and current lab/browser/retirement checks pass. Six Backup units remain overall, five non-Woo; composite B2/B5 and broader B7 remain open.

## 8.0.0-rc.258 - native design dependency recovery, 3 October 2026

- Global Bricks settings can select completed image, template and font recoveries in their existing restore dialog. Native template imports reconnect nested templates and popup interactions across archive parts; private actor-owned copy maps detect permission, expiry, status, authored-layout and placement-condition changes.
- Follow nested media/font/template dependencies, refuse cross-component/template cycles and executable content, retain draft/placement safeguards, and reconnect only typed IDs/registered URLs. Ordinary text and inactive class trash remain exact. Reviewed native publication, before-copy/readback and rollback remain authoritative. [Scope and acceptance](docs/BACKUPS-DESIGN-RECOVERY-RC258-2026-10-03.md); complete composite B2/B5 and broader B7 acceptance remain open. Ascendants RC55.5 is untouched; Woo remains paused.

## 8.0.0-rc.257 — custom-font dialog wording, 3 October 2026

- Current Chrome acceptance found that the shared custom-font download dialog promised date selection although this bounded font set captures all eligible published families. Use font-specific download/import wording and a Font archive label while retaining the accepted native recovery behavior and shared transport.
- Supersedes immutable RC256 after its 102 covered local gates, 51 font/context and 38 design native checks, and 21 bounded Chrome observations. RC257 passes all 102 local gates in one run, 51 font/context and 38 design native checks, nine current Chrome observations, thirty exact served assets and complete owned-artifact/job retirement. [Accepted scope and evidence](docs/CONTEXT-FONTS-RC257-2026-10-03.md). Ascendants stays RC55.5; complete B2 remains partial and Woo remains paused.

## 8.0.0-rc.256 — Media, Feedback and native font recovery, 3 October 2026

- Media opens all files directly and uses the shared Mark as design context switch. Feedback has type tabs, a Testimonials view and Mark as testimonial on eligible native comments; approval and existing Design Context permissions remain authoritative.
- Native Bricks custom-font records and registered binaries reuse encrypted resumable media jobs. Recovery creates new native copies and an explicit actor-owned map for typed design/content font references; original records stay intact. Native retry, stale, role and privacy acceptance is required before release acceptance. Complete B2 and whole-site recovery remain partial; Ascendants stays RC55.5 and Woo stays paused.

## 8.0.0-rc.255 — accepted native Bricks design settings, 3 October 2026

- Existing Bricks registries can contain different class rows sharing an ID. Preserve every class row and its order, matching the native save helper and last-row lookup. Keep strict component identities, missing-reference checks and code exclusions. A read-only candidate probe validates the original lab design without changing its settings.
- Includes RC254 capacity limits. All 101 local gates, 38 native checks, eleven bounded Chrome observations, thirty exact served assets, 119 retirement checks, forty public endpoints and fifteen homepage resources pass. [Scope, candidate failures, scrolling and cleanup](docs/BACKUPS-DESIGN-RC255-2026-10-03.md). B2 font transport and complete design recovery remain open; Ascendants stays RC55.5 and Woo stays paused.

## 8.0.0-rc.254 — bounded Bricks registry capacity candidate, 3 October 2026

- RC253's native tests passed, but Chrome found the existing lab registry exceeded its inherited small-settings structure. Allow bounded Bricks lists of 10,000 entries and encrypted design copies up to 16 MB, retaining ordinary settings limits. Preserve class trash without requiring files referenced only by inactive history. No immutable RC253 bytes are changed.
- All 101 local gates and 34 native checks pass. Chrome refuses an existing duplicate class identity; RC255 preserves native semantics and supersedes this immutable candidate. Font transport and complete design recovery remain B2 work.

## 8.0.0-rc.253 — bounded Bricks design snapshot candidate, 3 October 2026

- Add an explicit native Bricks design group to the existing encrypted settings recovery flow. Reuse Bricks class/variable writers and component upgrade logic, validate dependency graphs and existing font/media/template proofs, and retain reviewed before-copies. Global security/builder settings and executable code are excluded.
- Font records/binaries and complete design recovery remain open in B2; the coverage dialog states the exact scope. [Historical candidate record](docs/BACKUPS-DESIGN-RC253-2026-10-03.md). No Ascendants deployment or Woo resumption.

## 8.0.0-rc.252 — accepted bounded media recovery, 3 October 2026

- Media coverage explains native new-copy recovery and explicit content mapping. It no longer claims the settings before-copy behavior. Preserve immutable RC250/251 candidates and the failed native receipts while completing acceptance.
- Includes RC251's interrupted-attachment cleanup correction and media progress labels. 101 local gates, 50 actual non-Woo WordPress checks, 15 bounded Chrome observations, 41 saved-data checks plus 18 retirement-continuation checks, 30 exact served assets, 98 final retirement checks, 33 public endpoints and 15 normal-homepage resources pass. [Scope, failures, cleanup and remaining work](docs/BACKUPS-MEDIA-RC252-2026-10-03.md). Browser date/confirmation checks remain open; Ascendants stays RC55.5 and Woo work remains paused.

## 8.0.0-rc.251 — interrupted media cleanup correction, 3 October 2026

- Keep the canonical owned recovery path separate from the folder name used for native reference checks. The RC250 interruption fixture exposed the shadowed variable; original data and cleanup proof were retained.
- Use media-copy and attachment wording in saved progress. This immutable candidate was staged, not installed; its full local run passed 100 of 101 gates and found the missing current changelog entry. RC252 also corrects the coverage explanation found in Chrome.

## 8.0.0-rc.250 — bounded media recovery candidate, 3 October 2026

- Add encrypted resumable registered-file backups, private review, new native attachment copies and explicit recovered-media mapping for new content drafts. Share job storage, quotas, workspace guards and dialogs with existing content backups.
- Preserve originals and refuse to clean up changed or referenced interrupted copies. The catalog remains partial with bounded local-file and metadata exclusions. [Candidate evidence](docs/BACKUPS-MEDIA-RC250-2026-10-03.md) tracks required local, native, browser and retirement checks; acceptance is not yet claimed. Ascendants remains RC55.5 and Woo remains paused.

## 8.0.0-rc.249 — complete Service history request, 3 October 2026

- Preserve the exact Service editor review proof through the shared request client's bounded query allowlist. RC248's native writing passed, but Chrome correctly refused history when that proof was omitted. Both REST URL formats now have an executable transport regression.
- Services reuse WordPress actor recovery, saved revisions, the shared Timeline and contextual Edit, Organize and SEO journey. Verify derived registry cache through its original owner and prevent revision deletion from removing a parent's snapshot.
- Preserve the failed RC247 native receipts, rejected RC248 browser receipt and initial RC249 cache/retirement findings. [RC249 lab evidence](docs/SERVICE-HISTORY-RC249-2026-10-03.md) records 100 local gates across runs, 57 native checks, 21 bounded Chrome observations, 30 served assets, complete private recovery verification and final cleanup/health. Native confirmation browser checks remain unverified; Ascendants remains RC55.5 without a production rollout.

## 8.0.0-rc.248 — verified Service history projection, 3 October 2026

- Treat the native element registry snapshot as derived writing cache during restoration, verify it through its existing owner, and continue preserving every authored Service setting. RC247 rejected legitimate native snapshot refreshes and remains a failed immutable candidate.
- Preserve the isolated RC247 failure receipts and correct the external-source fixture to use a valid native post-type name. Current RC248 native/browser acceptance is tracked separately.

## 8.0.0-rc.247 — native Service writing history, 3 October 2026

- Connected Services use a contextual Edit, Organize and SEO journey with the existing WordPress visual editor. Saved versions and unsaved recovery open in a bounded comparison window rather than expanding overview cards.
- WordPress owns the actor autosave and saved revisions. Recovery captures name, description and summary without changing the parent draft or published writing. Reviewed restore preserves publication, dates, hierarchy, categories, images, SEO and other metadata; stale reviews, native authority, failed hooks and retention boundaries are guarded.
- Service history also uses the existing Timeline and keeps the RC246 encrypted conversion recovery intact. Native, release and browser acceptance are tracked separately; no production rollout is implied.

## 8.0.0-rc.246 — reviewed native Service conversion, 3 October 2026

- Services can review existing unbound plans and convert them into WordPress drafts through the existing native writer. Names, descriptions, image references, category hierarchy and display order remain intact; publication is a separate native action.
- A private non-autoloaded recovery transaction retains the exact original plans with shared authenticated encryption. Guarded undo preserves unrelated context edits and refuses edited records, revisions, metadata, shared assignments or known foreign links. Native transaction, stale-review, final hook readback and cache recovery protect failure paths.
- The common dialog keeps migration detail off overview cards. Native capability checks follow reviewed source activation; owners and administrators reuse the configured-source mapping. Service status/sort controls reach the native query. Settings-only restore cannot strand a protected converted collection. Full Service history and operational backup capture remain separate units.
- [Exact lab acceptance](docs/SERVICE-CONVERSION-RC246-2026-10-03.md): all 99 local gates, 58 native checks, twelve served assets, thirty retirement checks, fourteen public endpoint checks and fifteen public CSS/JS resources pass. Chrome remains pending. Ascendants stays RC55.5; no production rollout, real provider action, signing, commit or push is included.

## 8.0.0-rc.245 — native category SEO indexing, 3 October 2026

- Category indexing now reads and writes the active Rank Math robots metadata, preserves other directives and invalidates its native sitemap cache. Native plugin edits update the existing Design Context mirror and invalidate stale cards.
- Keep taxonomy frontend/sitemap output on that same choice, verify actual native readback, and refuse unsupported SEO owners without writing another setting. Add real Rank Math/non-Woo editorial, SEO, category and menu acceptance; production remains RC55.5.

## 8.0.0-rc.244 — confirmed Page recovery, 3 October 2026

- Complete RC243's three-field native recovery: Page readback treats the excerpt as restored text while continuing to protect publication, dates, hierarchy, template, image and indexing.
- Add Page excerpt-only restoration and failed native-hook readback regressions. RC243's immutable candidate and failed native receipt remain evidence; RC244 acceptance supersedes it.

## 8.0.0-rc.243 — non-Woo editorial recovery, 3 October 2026

- Protect excerpt-only WordPress recovery copies from unreviewed automatic replacement. Post/Page recovery uses one three-field text comparison and restores the reviewed title, writing and reader excerpt through WordPress while keeping publication, dates and relationships current.
- Show the reader excerpt in revision review, confirm complete native text readback, and keep each writer’s recovery authority separate.
- Ascendants non-Woo launch now precedes unfinished Woo work. Source, local and actual WordPress acceptance are recorded in the non-Woo launch report; production stays RC55.5 until its final rollout gate.

## 8.0.0-rc.242

- Add native Woo shipping-class creation, rename and reviewed unused deletion in a shared Metro catalog. Protect product/variation assignments, zero/formula/legacy charges, extension metadata/providers and larger or incomplete catalogs; preserve native identities and all existing pricing.
- Add narrow authenticated client routes, native taxonomy capabilities, stale-state/transaction/readback boundaries and uncertainty-safe compact dialogs.
- Publish recognized native/external tax ownership without contacting providers, keeping external policy/classes/rates review-only. Explicitly retain these store records in pending Backups B3 coverage.

## 8.0.0-rc.241

- Resolve overlapping backup module dependencies once per coverage request. A valid 24-module graph previously exceeded the isolated 15-second execution limit; the native graph traversal now rejects cycles/missing dependencies and preserves pending status without repeating shared paths.
- Add maximum-size graph, fresh-request invalidation and declaration-order regressions on Woo/non-Woo fixtures, plus native WordPress acceptance. Catalog schema, role authority, storage and existing archive formats remain unchanged.

## 8.0.0-rc.240 — Backup coverage and expansion contract

- Share server-owned content collection definitions across backup cards and task permissions. Add a compact Backup coverage dialog showing protected scope, restore policy, exclusions and unavailable destinations.
- Add bounded versioned module declarations and dependencies. New declarations remain pending; malformed, duplicate, missing or cyclic units cannot replace native adapters or acquire export/restore authority. Hook failures preserve native operations without exposing private errors.
- Keep accepted archive formats, native writers, roles and storage unchanged. Document seven remaining Backups units, estimated six to eight releases, and the six Woo batches within the existing fourteen-launch queue. Complete native Woo tasks before transactional recovery.

## 8.0.0-rc.239 — Connected native Service archives

- Add individual, collection and exact native category downloads/imports for the explicitly connected Service source, using the existing encrypted archive and resumable job owners.
- Preserve registered public scalar fields, native hierarchy, text, SEO, dates, authors, terms and existing image references in new draft imports. Reject changed connections or field definitions and recheck native field permissions.
- Add the shared actions to Services, Service Categories and Backups Content. Do not infer a Service source or convert a saved plan. Local candidate; native and Chrome acceptance remain required.

## 8.0.0-rc.238 — Complete resumable workspace routing

- Admit actor-owned resume and private-job removal through the central workspace gate, with the existing nonce/origin and native cleanup authority rechecked by the handler. Variable imports use their new draft parent's native authority.
- Extend native acceptance to the real route gate and cross-part draft dependencies. Keep the isolated options connection active between encrypted test steps; this test heartbeat does not add a runtime worker or stored recovery key.
- Accept the complete resumable batch on the disposable lab after local, native, Chrome, saved-data and retirement checks. [RC238 scope and evidence](docs/BACKUPS-RESUMABLE-RC238-2026-10-02.md) retain RC236/RC237 as failed candidates and document the remaining backup units.

## 8.0.0-rc.237 — Preserve native variation parent authority

- Correct the RC236 relationship check to authorize a Woo variation through its draft parent. Preserve the product editor's existing authority and add native resumable variable-product acceptance.

## 8.0.0-rc.236 — Resumable native content sets

- Freeze complete selections up to 1,000 primary records and capture authenticated content in bounded parts, with durable encrypted checkpoints, Pause/Resume and private saved-progress cards. Existing v1 files and native author/role boundaries remain supported.
- Validate a full same-site set before confirmation, then create drafts through the existing native content/Woo writers. Durable early journals and revision-checked steps recover lost responses and untouched partial work without duplicates; outside edits stop automatic cleanup. A final guarded pass restores Page/grouped-product relationships across parts.
- Keep keys out of storage and archives outside the document root. Enforce ZIP entry/size/hash limits, job capacity/retention and current permission checks. Media, Services, complete Bricks global dependencies, Drive, reviewed deletion and whole-site/provider recovery remain separate units. Lab acceptance is recorded in the RC236 report.

## 8.0.0-rc.235 — Date-selected native content and Bricks template archives

- Share inclusive creation-date collection downloads across Posts, Pages, Products, Categories and the Backups Content tab. The website timezone is recorded, author exports remain limited to their own work, and every selected source is reauthorized at download. Empty or oversized selections fail without a partial file; the 200-record/10 MiB bounds remain explicit.
- Add individual and collection-level Bricks template download/import through the installed native type catalog and existing template role authority. Layout/type/settings restore to new drafts; live placement conditions are excluded following Bricks' own clone rule. Existing v1 individual/category archives remain importable through the shared review.
- Extend the native fixtures for real date boundaries, collection permission changes, draft restore and Web Designer/template denials. Large durable jobs, media binaries, website-owned Drive transfers, reviewed deletion and whole-site recovery remain separate units.

## 8.0.0-rc.234 — Preserve owner page-import authority

- Use the existing Page workspace's manage-options or dedicated page-draft authority for page archive imports. The expanded native Bricks recovery check identified that the technical owner's native administrator does not carry Kiwe's distinct create-pages primitive; this grants no broader page-creation capability.
- Preserve grouped product child IDs in native edit context so frontend visibility filters cannot shorten the archive's stored dependencies.

## 8.0.0-rc.233 — Verify variable stock after restoring children

- Restore all variations before confirming a variable product's derived stock status. Native RC232 acceptance identified Woo's temporary out-of-stock state while an unmanaged parent has no children. Independent product fields still receive immediate readback; complete children and final stock are verified after native synchronization.

## 8.0.0-rc.232 — Preserve supported Woo attributes

- Export the six native product-attribute fields explicitly, excluding backward-compatibility aliases and extension metadata. This keeps variable-product archives within the reviewed native schema.

## 8.0.0-rc.231 — Verify native Woo product values

- Read allowed product fields through native edit-context getters so pending CRUD changes and saved values are compared consistently. Native RC230 acceptance exposed the false mismatch from reading pre-save storage data.

## 8.0.0-rc.230 — Enforce native content archive mutation proof

- Require explicit successful mutation proof; a WordPress error object cannot approve an archive write. The live native RC229 denial test identified this bug before acceptance.

## 8.0.0-rc.229 — Shared content archives and hosting backup requests

- Add one encrypted download and reviewed draft-import action across Posts, Pages, Products and native Post/Product Categories. Complete category collections retain their categories, tags and native SEO; writers can export only their own records. Woo products use native CRUD and include variations. Existing media references remain local.
- Record private hosting backup tickets for the configured Super Admin using Kiwe’s configured email sender and the existing tenant-scoped PhoneKey/Key general-notification contract. Keep request, notification handoff and owner-reported backup completion distinct.
- Document future VPS delegation. Large/date-selected content, media files, Bricks template collections and website-owned Google Drive transfers remain separate recovery units.

## 8.0.0-rc.228 — Familiar restore review and settings-backup acceptance

- Use client-readable names for every supported restore choice, including Short tagline, Main logo and Currency.
- Accept the settings-only Backups unit on the lab with the 94-gate baseline, 25 native checks, real Chrome download/upload/recovery, all 33 current settings readback, responsive reviews and complete test-artifact cleanup. Content/Bricks, media and off-site/provider units remain open.

## 8.0.0-rc.227 — Correct download and restored identity boundaries

- Return a plain nonce-bearing download URL in JSON and project restored native website identity into the shared header after readback.
- Add native download/header regressions and record the existing whole-package PHP cache-refresh requirement for deterministic folder-copy deployments.

## 8.0.0-rc.226 — Encrypted website settings snapshots

- Add Setup Backups with selected WordPress/Kiwe/optional Woo settings, encrypted private copies, computer download/upload, actor-bound change review and native restore with a retained before-copy and checked rollback.
- Keep secrets, content, files, orders and accounts outside this first unit; hosting status stays unavailable without a supported API. RC226's Chrome download failed and was corrected in RC227.

## 8.0.0-rc.225 — Let uploaders remove permitted media

- Restore WordPress's attachment-only delete action in the client workspace. Authors and Editors retain native object permissions; Store Managers and Web Designers may delete only attachments they uploaded, without gaining post or other-user deletion rights.
- Show a confirmed Delete file action in the Kiwe Media task when WordPress grants that attachment permission. Failed deletion keeps the file and unsaved detail edits visible.
- Backport the same narrow native-media correction to Ascendants' RC55.4 line as RC55.5; the current dashboard release remains separate.

## 8.0.0-rc.224 — Templates and contextual Analytics

- Present installed Bricks templates as native drafts with native type choices, name editing and the Bricks frontend builder. Add a scoped Web Designer role and Page/Template builder actions.
- Add a role-checked Analytics core tab for website, content, Store, app, audience and security aggregates. Contextual Post, Page and Product links open their own reports; missing measurements remain unavailable.
- Add explicit Enable SEO and Enable AI choices in Setup. Kiwe AI can draft an evidence-based strategy against the saved Design Context SEO goal; a person reviews and saves it before later SEO suggestions use it. Native SEO metadata is never changed by an Analytics read or suggestion.
- Correct the native WooCommerce Orders sold-item field and add focused Bricks/Analytics permission and stale-write regressions.

## 8.0.0-rc.223 — Keep every Home tab visible on phones

- Let the shared Home tabs wrap at narrow widths so Work, Daily, Setup, Organize and SEO remain directly visible without horizontal page overflow. Retain a single row where it fits.
- Add executable Chrome layout coverage at 320px, 390px and 768px. No audience, campaign or delivery behavior changes.

## 8.0.0-rc.222 — Shared dialogs, Users roles and consent-aware campaigns

- Replace the Post article's crowded insertion row with one focused Insert dialog while keeping native WordPress formatting and block authority.
- Move detailed Users account tasks and invitations into the shared modal; show Subscriber and other native role counts and filters. Add custom user groups shared by Users, Categories and Campaigns.
- Add the Daily Campaigns journey with channel-specific writing, bounded reach review, explicit queue/schedule, cancellation, history and draft archive. Reuse PhoneKey verification, notification preferences, PWA opt-in and native senders; existing publication and saved-cart automations remain their owners.
- Add per-topic/channel unsubscribe, delivery-time consent/contact/category checks and synthetic Chrome/native acceptance without sending to real subscribers.

## 8.0.0-rc.221 — Preserve native draft dates on recovery

- Preserve the reviewed Post/Page date fields during native WordPress title/body restoration. Older drafts no longer produce a false failed restore when WordPress would advance their draft date; the temporary filter is restricted to the reviewed record and always removed.
- Include the Post reader excerpt in its current-record proof, keeping concurrent summary edits protected.
- Add deterministic older-draft native acceptance and a focused filter-retirement regression. Retain RC220 privately for recovery.

## 8.0.0-rc.220 — Page recovery authority in Timeline

- Use the existing Page recovery authority consistently for Timeline list, full preview and guarded native restore. Client page layout editing remains protected.
- Retain the RC219 native writing canvas and visible formatting controls; expand the self-cleaning native acceptance fixture to cover unsaved/saved history, tag-category bundles and Users security operations.
- Supersede the RC219 lab checkpoint after its Page permission finding; retain RC219 privately for recovery.

## 8.0.0-rc.219 — Live writing and Timeline route repair

- Render the native WordPress block list and writing flow in the private article document, with its complete editor/format/component styles. The article remains usable where a blob iframe does not load, and the visible formatting toolbar acts on the same native writing selection.
- Admit the exact protected Timeline POST adapter through the client workspace route boundary. Native object, writer ownership, nonce, mutation and stale-version checks still decide each restore or recovery discard.
- Supersede the RC218 lab checkpoint after the live canvas and native route findings; retain RC218 privately for recovery.

## 8.0.0-rc.218 — Native revision and account acceptance repair

- Share one full revision fingerprint between Timeline previews and native Post/Page restore and recovery-discard writers, including the excerpt. Stale content and changed versions remain protected.
- Invalidate the opaque Users account proof after a native password change, preventing an old security form from replaying its password mutation.
- Use tag-category names consistently in client-facing failure messages. Keep the existing native tags and Kiwe grouping metadata.

## 8.0.0-rc.217 — Legacy article normalization repair

- Keep a parsed legacy article's harmless WordPress block serialization from counting as an unsaved writer edit. Create / edit can move to Organize or SEO without a false discard prompt; actual title, body and format changes remain guarded.
- Carry forward the RC216 Users, tag-category and native revision recovery work for live acceptance on the disposable lab.

## 8.0.0-rc.216 — Users, tag categories and recovery timeline

- Expose visible article formatting actions and native WordPress recovery copies, including preview, guarded restore and own-copy discard for Posts and Pages.
- Let Post and Product Organize create tag categories, place a new native tag into its selected category and select that category's tags together.
- Add capability-bound Users cards with PhoneKey verification, SecureTrack activity, role and account controls, and password reset/change flows.
- Reuse the PhoneKey and SecureTrack service bridges and keep saved Product/Service versions preview-only where a complete safe restore is unavailable.

## 8.0.0-rc.215 — Contextual journey acceptance repair

- Allow the read-only Revisions task through the same capability-derived client route guard that decides whether its menu and timeline are visible.
- Give Product Organize the shared searchable Category and Tag pickers, including confirmed native Woo term creation and immediate selection without submitting the product editor.
- Supersede the RC214 lab checkpoint after its live route finding and obsolete four-tab fixture assertion.

## 8.0.0-rc.214 — Contextual editor journeys and SEO Home

- Give Posts and product details Create / edit, Organize and SEO steps while preserving native publication, term assignment, product-task and SEO writers.
- Add immediate, confirmed native category/tag creation inside Post Organize and keep Enter in term search from submitting the post.
- Expand WordPress article formatting with a registered underline control and the native block toolbar.
- Promote SEO to a role-derived Home tab, with exact-record and category-scoped navigation, bounded filters and category SEO cards.
- Add a read-only native revision timeline under Organize for what, who and when; reviewed Post restore remains in its editor.
- Document the five-tab Home and contextual task model in the dashboard UI contract.

## 8.0.0-rc.213 — Services empty-state convergence

- Render one task-specific empty state on Services when a native service collection has no matching records. The generic collection fallback no longer duplicates the message.
- Add a real React empty Services scenario that requires exactly one message and rejects the generic duplicate before a package can pass acceptance.
- Preserve the RC212 dashboard-wide collection anatomy, native sorting, compact pagination, Navigation flow and tag SEO policy without changing their native authorities.

## 8.0.0-rc.212 — Unified dashboard collection anatomy

- Apply the dashboard contract to Services, Design Library, Navigation, Team, Orders, Feedback, Guest activity and Notifications: tabs and creation actions share one region, while search, native sort and useful filters share a separate discovery row.
- Keep Navigation link creation inside its destination menu category. The screen-level action creates a menu category, and Navigation now supports category search and visitor-visibility filtering.
- Treat ordinary Post and Product tags as lightweight organization metadata. Tag cards omit routine Indexable and SEO controls while preserving imported native metadata; Categories retain SEO for intentional landing pages.
- Add native filtering and deterministic sorting for Services, Design Library, Feedback, Guest activity, Orders and Team, and hide terminal pagination throughout the dashboard, including older Store setup subflows.
- Expand the executable design-system contract and real React browser checks so future collection screens must follow the shared header, title, tabs/action, discovery and card grammar.
- RC212 reached the disposable lab, where the signed-in tour found a duplicate empty-state message on Services. The immutable artifact was superseded by RC213 before acceptance.

## 8.0.0-rc.211 — Organize Home, native tags and product consistency

- Add the fourth Home tab, **Organize**, for Navigation, Categories and Tags. Work retains outgoing content work, Daily retains incoming Orders, Feedback and Guest activity, and Setup retains configuration. Guest cards keep the concise **Guests** label.
- Make Products follow the shared content-screen grammar: status tabs and New action, separate name/sort/stock discovery row, uniform cards, native result ordering, hidden single-page pagination and the shared View/SEO footer.
- Add native WooCommerce product-tag selection to the product editor with role, input, stale-state and exact-readback checks.
- Add a Tags workspace for native Post and Product tags. Kiwe tag groups are bounded folders stored separately from native term identity and assignments; the same folder manager is reachable from Categories.
- Record the canonical dashboard layout, navigation, cards, editors, pagination and extension checklist in [the dashboard UI contract](docs/DASHBOARD-UI-CONTRACT.md).
- Accept RC211 on the disposable lab with 557 self-cleaning native WordPress/Woo checks, 20 live tag-folder checks, ten exact served asset hashes, public/REST health and a signed-in client Chrome tour. RC210 is private recovery and all temporary release/login helpers are retired.

## 8.0.0-rc.210 — Honor selected content sorting

- Preserve the native Posts and Pages query order on their cards. Menu placement and Indexable state no longer override a selected sort such as Title A–Z.
- Add browser regressions with conflicting menu/indexing priority. RC209 was installed for a signed-in lab check but failed this ordering acceptance; RC210 passed the correction. RC209 is its immediate private recovery point, with RC208 retained behind it.

## 8.0.0-rc.209 — Shared editor navigation and content cards

- Allow clean Post editing to leave through the site brand and other header actions; prompt once for unsaved writing, and protect an active save. Use the same shared navigation rule for Pages, Identity and Team instead of route-specific hard locks.
- Give Pages status tabs and a separate search/sort row backed by bounded native WordPress status and ordering queries.
- Align Page and Post cards around shared controls and a divided View on website/SEO action row. Keep page publishing and saved-version tools in the card's disclosure.

## 8.0.0-rc.208 — Compact product image controls

- Keep the Product image preview and gallery together while giving the narrow image card a full-width horizontal action row. The visible Add/Change image label stays short; its accessible name identifies the exact image role.
- Add a browser layout check for the compact product image row. RC207 remains the immediately prior lab package and recovery candidate.

## 8.0.0-rc.207 — Client screen rhythm and contextual preview

- Align SEO record cards and editable fields even when titles wrap or an image is present. Keep header, title, content tabs and discovery filters in distinct screen areas.
- Put Posts status tabs and `+ New post` above a separate search/sort/author row. Remove the duplicate header Home action; the site brand remains the Home link.
- Replace the oversized article/product image panel with a compact preview and adjacent image, SEO and removal actions. Keep product gallery actions with its images.
- Remove the duplicate published-post link and the always-visible Saved versions explanation. Place View versions beside Save post, and show the version panel only when requested.
- Project public URLs for eligible SEO objects and categories so the shared View website action follows the focused record or open category; drafts and unavailable public URLs retain the site-home destination.

## 8.0.0-rc.206 — Page SEO role and save-route acceptance

- Let the client page administrator open and save exact Page search metadata without granting access to Bricks/page content; keep page excerpts outside the narrow SEO form.
- Admit only the new SEO object/term Save and proposal actions through the client workspace route guard. Adapter role, nonce, origin, stale-source and native readback checks remain authoritative.
- Add focused page-role, route-boundary and browser coverage after the signed-in lab tour exposed a Page SEO dead end in RC205.

## 8.0.0-rc.203 — Menu category cards and focused workspaces

- Present WordPress menu categories in the same Metro card/detail pattern as content categories. Rename and move up to 20 existing leaf links through one private native menu writer with role, snapshot, destination limit, duplicate, and readback checks; preserve original menu item IDs and metadata.
- Repair category move choices to full-width readable rows and keep Indexable and Show in menu controls adjacent across record cards.
- Put cover media first in post, product, and service editing; allow a product draft to save its chosen image through WooCommerce's native setter. Give Posts a calmer WordPress block writing canvas and put publishing beside Save/Create.
- Give Products, Orders, and Store settings distinct task screens and a Setup Store card while preserving their WooCommerce service and role gates.
- The complete local green baseline, 433-file package, six served asset hashes, public health, helper cleanup and signed-in lab tour passed. [RC203 report](docs/MENU-CATEGORIES-EDITOR-STORE-RC203-2026-09-27.md). Ascendants.in remains RC55.4 pending a separate production go.

## 8.0.0-rc.202 — Singular category move label

- The destination dialog now says “Move 1 item” when one record is selected and “Move N items” for more. The native writer, selection bound and original assignments are unchanged.

## 8.0.0-rc.201 — Contextual post preview correction

- Clear the previous post's public preview when a different editor opens. A draft now sends the shared “View website” link to the homepage instead of the article last saved in the same session.
- Extend the posts browser fixture to cover the published-post → draft transition. RC201 supersedes RC200 on the disposable lab; Ascendants.in remains RC55.4 without a production go.

## 8.0.0-rc.200 — Work, incoming Daily and unified Categories

- Separate outgoing Work tasks from the incoming Orders and Feedback Daily tab using the existing role-filtered Home catalog.
- Present post, product, service and WordPress menu categories in one Categories task. The menu view mounts the existing native navigation app; it does not store a second menu model. Rename/menu language now uses “category” for clients.
- Move selected category items through a focused destination dialog with a top Close and page-bounded Select all. Hide pagination on single-page lists and align Pages switches with the shared card controls.
- Point the shared View website action to an actively selected public page, post or product when one is available; retain the website homepage otherwise.

## 8.0.0-rc.199 — category-card switch geometry

- Keep the shared `Indexable` and `Show in menu` switches on one transparent row on narrower category tiles, matching the Post card control language.

## 8.0.0-rc.198 — contextual navigation and role-aware Home tabs

- Rename and delete WordPress menu groups from Frontend navigation. Deletion requires a fresh link fingerprint and explicit confirmation, preserves linked content, and protects menus assigned to theme locations.
- A group's New link dialog now adds to that group only. The global New link entrance retains group choice.
- Split Home into Daily and Setup tabs. Woo-enabled, permitted Products and Orders now have separate direct tiles; Guests uses one label; Notifications stays behind the bell.
- Unify card-level Indexable and Show in menu control styling with the shared Metro control source.

## 8.0.0-rc.197 — consistent category-dialog exit

- Put a top Close control on the remaining native Categories creation dialog, matching Frontend navigation and the shared menu picker. Escape and Close cannot dismiss a save in progress.

## 8.0.0-rc.196 — title-only menu search and settled card picker

- Search published pages, posts, products and connected services by title in Frontend navigation, matching the field label; category search already uses names.
- Wait for a fresh menu read before displaying groups in a card picker, so an older hidden/visible state does not flash while the dialog opens.
- Disable group creation and activation controls at the same limits enforced by the native writer.

## 8.0.0-rc.195 — client Frontend navigation acceptance repair

- Admit the exact private menu-group route through the client Administrator's outer REST boundary while keeping unrelated routes and roles denied.
- Give every navigation picker a fixed top Close action and existing menu links an explicit, confirmed Remove action.
- Distinguish WordPress menus from groups shown in the visitor DSA menu. A card picker can activate an existing group before adding its link, and only visible groups count as menu placement.
- Preserve the WordPress menu source, native permissions, stale-write fingerprints and public DSA projection.

## 8.0.0-rc.187 — load complete Guest editor dependencies

- Supply WordPress i18n and the native AJAX URL before the shared visual editor mounts in the private Guest document. RC186 showed the formatting toolbar but TinyMCE reported a failed wplink plugin; RC187 is the accepted visual-editor candidate. [RC187 role acceptance](docs/WORKSPACE-ROLE-ACCEPTANCE-RC187-2026-09-25.md) records the final lab tour.

## 8.0.0-rc.186 — visual Guest contribution diagnostic

- Reuse WordPress's visual editor for Guest articles, product proposals and reviewer content edits. Preserve untouched HTML on status-only saves and reject empty visual content without sending it. This stays inside the private Guest document and changes no visitor page. RC186 lab inspection found a missing WordPress editor dependency; RC187 completes the work.

## 8.0.0-rc.185 — GET media boundary without upload cost

- Let a GET of WordPress's Add Media URL load Kiwe's role guard and redirect to its private media task. Keep POST uploads, asynchronous uploads and image processing on the original lean boot path. Add a boot-lane regression contract. [Final role acceptance](docs/WORKSPACE-ROLE-ACCEPTANCE-RC187-2026-09-25.md) records the role tour.

## 8.0.0-rc.184 — direct media route diagnostic

- Added a WordPress Add Media load hook, but lab readback showed the native page still loaded. The subsequent RC185 diagnosis found that the MU loader intentionally skipped the full app for every `media-new.php` request, including GET; the extra hook was removed in RC185.

## 8.0.0-rc.183 — private media task for staff roles

- Route Editor and Author media work through a Kiwe screen that reuses WordPress's media picker and REST permissions for upload and file metadata. The Home tile and legacy media links enter this task instead of the default admin screen.
- Preserve the WordPress media authority and keep image loading off the Posts list. [Final role acceptance](docs/WORKSPACE-ROLE-ACCEPTANCE-RC187-2026-09-25.md) records the lab result.

## 8.0.0-rc.182 — shared dashboard phone geometry

- Keep one compact branded header and a single action row on phone across the private client and staff screens. Maintain the native writers and role checks beneath the shared Metro presentation.
- Place website alerts behind the Notifications bell and give an empty Design Library a direct browse action. [RC182 acceptance](docs/WORKSPACE-UI-ACCEPTANCE-RC182-2026-09-25.md) records the lab UI result.

## 8.0.0-rc.180 — single Store menu owner

- Prevent the legacy Design Context Store step from registering the native Store's `kiwe-store` slug when the Commerce app is enabled. Shop Managers can enter Store and New product without receiving the context-wide capability. Keep the legacy Store step when native Commerce is disabled.
- Skip legacy onboarding assets on the native Store document and add a two-mode menu ownership regression. [RC180 report](docs/WORKSPACE-SHOP-MENU-RC180-2026-09-25.md) records lab acceptance.

## 8.0.0-rc.179 — Shop Manager Home class resolution

- Resolve the Store Manager's SEO assistant task to its real `DSA\SEO\SEO_Refinement_Service` class. The RC178 lab role fixture uncovered a fatal in Home before the manager could reach Store; RC179 repairs it and retains the draft-aware product navigation.
- Add a release contract that checks the referenced PHP class resolves. [RC179 report](docs/WORKSPACE-PRODUCT-NAVIGATION-RC179-2026-09-25.md) records native lab acceptance.

## 8.0.0-rc.178 — product draft-aware navigation

- Let clients move between clean Store product tasks, return to products, refresh or leave the page without a false discard warning. All eight product editors report their existing draft state through one private hook; dirty edits still require confirmation.
- Keep the existing native WooCommerce writers, permissions and failed-save recovery. [RC178 report](docs/WORKSPACE-PRODUCT-NAVIGATION-RC178-2026-09-25.md) records the superseded lab diagnostic; RC179 carries the accepted correction.

## 8.0.0-rc.177 — readable Store order review

- Present native WooCommerce order totals, payment, delivery, billing and purchased items as distinct Metro cards. Label every available address/contact field and omit invalid `Product #0` references.
- Preserve the existing order completion permission, confirmation, stale-write and customer-notification behavior. [RC177 report](docs/WORKSPACE-ORDER-REVIEW-RC177-2026-09-25.md) records browser and lab acceptance.

## 8.0.0-rc.176 — role-safe product editing route

- Show the native WordPress product editor link only to the site owner. Client Administrators and Shop Managers continue to use Kiwe tasks and no longer receive a link into Kiwe's intentional 403 boundary.
- Label unsupported product details as a read-only overview, with guidance based on the actual available route. Keep the native editor guard unchanged. [RC176 report](docs/WORKSPACE-PRODUCT-ACCESS-RC176-2026-09-25.md) records acceptance separately.

## 8.0.0-rc.175 — WordPress visual product descriptions

- Use WordPress's classic visual editor in the private Store product detail task, with a Code tab for legacy shortcodes and custom layouts. The editor mounts only while a product is open; the standalone Store document loads WordPress-owned editor assets.
- Omit untouched descriptions from Kiwe product mutations. The WooCommerce writer now preserves the stored description exactly when a name, price, category or image changes, while validating and reading back edited descriptions.
- The synthetic workflow and Woo writer fixtures cover omitted content, a failed save and byte-for-byte preservation of legacy markup. [RC175 report](docs/WORKSPACE-PRODUCT-EDITOR-RC175-2026-09-25.md) tracks native lab acceptance separately.

## 8.0.0-rc.172 — Metro tiles for Guest and Notifications workflows

- Reuse the private shared Metro tile source for Guest applications and contribution availability, notification types, inbox/history, automatic post alerts and campaigns. Store overview cards inherit the same workflow primitive; native record writers, role gates and delivery rules are unchanged.
- Remove the former workflow-only card palette. Give the two Guest availability controls a compact two-column phone layout and preserve notification topic controls, campaign review and error recovery inside their existing tasks.
- [RC172 UI report](docs/WORKSPACE-METRO-TILES-RC172-2026-09-25.md) records responsive, release and disposable-lab acceptance. Ascendants remains a separate production decision.

## 8.0.0-rc.171 — shared Metro tiles on Home, Pages and Feedback

- Move the private Metro tile grammar into one shared stylesheet used by both the native Home shell and React task screens. Home shortcuts, Page records and Feedback moderation cards now follow the same color, border, shadow, type, focus and reduced-motion rules as Categories, Posts, People and Design Library.
- Keep WordPress page publishing/indexing/menu controls and native comment or WooCommerce review moderation unchanged. Compact the mobile task header when it has a single Home action. No public DSA style or Ascendants production change.
- [RC171 UI report](docs/WORKSPACE-METRO-TILES-RC171-2026-09-25.md) records release and disposable-lab acceptance.

## 8.0.0-rc.163 — site identity header and calmer client Home

- Show the site's proportional WordPress/Kiwe logo and native tagline in the private workspace headers. A role-permitted edit control opens the existing Website Identity task; staff without that capability see no edit link. When no logo exists, the site name remains the fallback.
- Consolidate the repeated story, contact, style, plan, services and conditional store Home tiles into one Website & Design Context entrance. Identity retains direct navigation to those original records and writers; other capability-derived tasks remain available.
- Project Seam's canonical spacing and radius tokens into the Home, Identity, Posts, Design Context and SEO documents without loading visitor theme overrides or a public app bundle. Browser and role checks cover wide-logo aspect ratio, mobile layout and permission gating. [Batch report](docs/WORKSPACE-BRAND-RC163-2026-09-25.md).

## 8.0.0-rc.162 — exact media SEO entry and site-branded workspace

- Add a record-specific Kiwe SEO AI route to editable Design Library files and their detail dialog. Unsaved attachment edits must be saved or discarded before leaving for AI review; media metadata and Design Context selection retain separate WordPress/Kiwe owners.
- Use the website's name/logo in the Design Library and SEO assistant headers. The assistant itself is titled **Kiwe SEO**.
- Complete local baseline, 19 responsive Design Library checks, 19 read-only native lab checks and authenticated client navigation pass. RC162 is installed on the disposable lab with private RC161 recovery; Ascendants remains separate, and Rank Math stays active until parity is proven. [Batch report](docs/MEDIA-SEO-ENTRY-RC162-2026-09-25.md).

## 8.0.0-rc.161 — editorial review and Kiwe SEO candidate

- Hide list controls while editing; add capability-scoped review, author search and native date/title sorting. Guest submissions open the Guest review task, with the Posts mutation path refusing a bypass.
- Reuse the taxonomy picker through a content-type adapter. Add exact-record Kiwe SEO AI links for saved articles and selected media. Reviewed suggestions update active Rank Math post fields while Rank Math remains installed; attachments retain WordPress media-field authority.
- Local baseline, post, SEO and responsive browser checks pass. The 426-file package and 19 read-only native checks pass on the disposable lab, with RC160 retained privately and public staging retired. Authenticated RC161 browser and actual Rank Math acceptance remain open; Ascendants activation is separate and Rank Math deactivation requires a later parity audit. [Batch report](docs/ASCENDANTS-EDITORIAL-PREDEPLOY-RC161-2026-09-25.md).

## 8.0.0-rc.160 — editorial multiword-term correction (accepted on disposable lab)

- Preserve spaces while typing new category and tag names in Posts; normalize and deduplicate the submitted names at the save boundary. The authenticated RC159 lab trial exposed this usability failure, so RC159 was not accepted for the Ascendants pilot.
- The corrected React browser check includes multiword category and tag entry. Authenticated client Administrator publishing/editing, 20 native readback and cleanup checks, the public article, served asset integrity and restored normal caching passed on the disposable lab. Rank Math is absent there; its real-site readback remains a rollout gate. Ascendants remains RC55.4 pending a separately approved production deployment. [Pilot report](docs/ASCENDANTS-EDITORIAL-PILOT-RC160-2026-09-24.md).

## 8.0.0-rc.159 — Ascendants editorial pilot candidate, superseded on lab

- Use WordPress's visual block editor in the private Posts task so existing Gutenberg articles show headings and inline images as content instead of source comments. Distinguish inline image blocks from the post's cover thumbnail.
- Put role-permitted new categories/tags above selected-first, searchable native term choices. Add a bounded private term-search route and native capability checks.
- Surface the existing Rank Math post SEO fields when Rank Math is active, otherwise Kiwe's existing SEO fields; include SEO values in stale fingerprints and read back saves. Replace the Posts/Home Kiwe header mark with the website's brand.
- Local focused PHP and synthetic browser checks passed. The disposable-lab browser trial confirmed visual Gutenberg rendering and website branding but found that new term entry removed typed spaces. RC159 was superseded before editorial acceptance. Ascendants remains RC55.4; this release is not approved for production.

## 8.0.0-rc.158 — tax classification, accepted on disposable lab

- Add private WooCommerce tax-class creation and dependency-aware deletion tiles, targeted saved-rate deletion, and native per-product tax status/class controls for the client workspace.
- Refuse Woo's class-deletion side effect on unrelated orphan tax locations; require stale-state, role, transaction and readback checks for destructive tax changes. Preserve unrelated product fields and report uncertain native saves.
- Local PHP, 78 responsive React checks and 23 self-cleaning native WooCommerce checks are recorded in [the RC158 report](docs/TAX-CLASSIFICATION-RC158-2026-09-24.md). The corrected 426-file package is active on the disposable lab with private RC157 recovery; authenticated client Store/Tax and role-boundary checks pass. Temporary public staging/jobs are retired. Ascendants remains RC55.4 awaiting a separate approved rollout.

## 8.0.0-rc.157 — configured provider and SEO continuity

- Add a credential-blind provider status card and one explicit readiness request to the existing AI workspace. The check uses the shared request/token allowance, records only sanitized outcome metadata, never retries from the UI and never runs automatically.
- Add an owner-only Rank Math migration preview and bounded 25-record worker. Supported title, description, focus phrase, robots, canonical and social fields fill only empty Kiwe fields; Rank Math source data remains untouched and authoritative while the plugin is active.
- Retain record-level pre-import state for an explicit bounded rollback. Interrupted records restore their saved state before retry, overlapping imports are refused, owner permission is rechecked in cron and opening status performs no provider request or metadata write.
- Extend Kiwe's native SEO fallback to honor migrated canonical, robots, sitemap and social metadata only when no dedicated SEO plugin is active.
- Accept RC157 on the disposable Hostinger lab with the complete local baseline, 81 focused AI checks, 31 migration checks, 17 responsive browser checks and 21 isolated native checks passing. A premature Ascendants deployment was immediately restored to exact RC55.4 package/options; its production rollout remains separate and approval-gated. [Batch report](docs/AI-SEO-PROVIDER-MIGRATION-RC157-2026-09-21.md).

## 8.0.0-rc.156 — category-aware publisher alerts

- Connect the existing `new_post` visitor choice to first-publication delivery. Kiwe snapshots the audience-table ceiling, scans at most 25 topic-index rows and addresses at most three eligible people per cron pass, while rechecking the current topic, category and channel consent before every handoff.
- Deliver registered accounts through their selected browser/PWA, email, WhatsApp or SMS routes and anonymous visitors only through an exact active PWA subscription. Publisher sites and WooCommerce sites both retain newsletter and new-post choices; commerce topics remain additive.
- Add an aggregate-only automatic-alert card and bounded status/resume control to the client Administrator's Notifications app. Contacts, user IDs, visitor hashes, message bodies, push endpoints and provider payloads never enter the client response or retained job history.
- Preserve shared-host safety: publication performs no provider call, one global worker prevents concurrent fan-out, progress is committed before external I/O, failed scheduling leaves a recoverable state, and an uncertain handoff is never replayed automatically.
- Accept RC156 on the disposable Hostinger lab with all 86 local release gates, 40 focused notification checks, 71 responsive synthetic browser checks and 29 native WordPress checks passing. Outbound transports were intercepted; fixtures, public helpers and temporary jobs were retired; only the intentional WordPress cron remains. [Batch report](docs/NOTIFICATION-PUBLISHER-ALERTS-RC156-2026-09-21.md).

## 8.0.0-rc.155 — consent-aware notification campaigns

- Add a client Administrator Campaigns task inside Notifications. The selected marketing topic and delivery channel must both be explicitly saved by each recipient; per-topic overrides, opt-outs and usable contacts determine an on-demand private audience preview.
- Queue one reviewed campaign at a time, with at most 100 recipients and three delivery attempts per cron pass. Recheck consent and channel readiness before each send, keep uncertain attempts from replaying, and show private status without message bodies or recipient data.
- Route email, WhatsApp, SMS and browser-app delivery through the existing services. An unconfigured channel, incomplete audience scan, stale preview, duplicate campaign or failed cron schedule sends nothing. The old technical form now points to the same client campaign home.
- Accept RC155 on the disposable Hostinger lab with all 86 local release gates, 70 responsive synthetic browser checks and 22 native WordPress checks passing; outbound transports were intercepted and temporary accounts, helpers and jobs were retired. [Batch report](docs/NOTIFICATION-CAMPAIGNS-RC155-2026-09-21.md).

## 8.0.0-rc.154 — notification delivery history

- Add an on-demand, two-page notification history for each permitted staff account. It reuses the bounded native inbox, reads only when opened and shows read state plus sanitized workspace, browser, email, WhatsApp and SMS outcomes.
- Record per-recipient channel acceptance, partial browser delivery, configured fallback, provider failure, missing-contact failure and unavailable-channel state without exposing contact details, endpoints or provider responses.
- Preserve role-derived topics, personal channel choices, native WordPress comment-email controls and the existing 40-item storage limit. No table, public route, polling loop or provider request is added to page load.
- Accept RC154 on the disposable Hostinger lab with all 85 local gates and 18 native WordPress checks passing; temporary accounts, audience rows, public helpers and cron jobs are retired. [Batch report](docs/NOTIFICATION-DELIVERY-HISTORY-RC154-2026-09-20.md).

## 8.0.0-rc.153 — default client app and host opcode refresh

- Make the React workspace and client shell the default Kiwe backend while retaining an explicit pre-load `false` recovery switch for either surface.
- Refresh PHP timestamps and invalidate available opcode entries after atomic activation or rollback. Shared-host workers can no longer combine old cached version constants with a newly installed integrity manifest.
- Accept the complete Guest application-to-publication journey and the default client document on the disposable lab: all 85 local gates and 19 final native WordPress checks pass, fixtures are removed, debug is off and public release artifacts are retired. [Batch report](docs/GUEST-EDITORIAL-LIFECYCLE-RC153-2026-09-20.md).

## 8.0.0-rc.152 — Guest React document bootstrap

- Open the Guest application, review and contribution area as the private React document even when WordPress assigns the native fallback menu an unexpected screen suffix. The authenticated browser check caught and closed this integration gap before the Guest batch was accepted.

## 8.0.0-rc.151 — Guest editorial lifecycle

- Complete the non-commerce Guest path from verified application through client approval, native Contributor access, immutable article submission, Editor review, native category assignment and publication status visible to the Guest.
- Deep-link private notification actions to the exact Kiwe Guest task and record. The workflow no longer depends on the default WordPress post editor.
- Restore the pending application and prior native role when role readback fails, reject hidden or terminal records from exact links, and verify category removal with two-way readback.

## 8.0.0-rc.150 — client historical SEO review

- Bring the existing bounded historical SEO job into the client SEO assistant. A client Administrator can explicitly choose a content library, see inspection and review counts, pause or resume scheduled work, and accept or dismiss suggestions within the same app document.
- Reuse the existing single-job cursor, 5-record steps, 20-proposal review buffer, shared AI allowance and WordPress-native field writers. Merely opening progress makes no provider request, and the creator retains the sitewide AI-management capability through scheduled dispatch.
- Require the exact private REST routes, nonce, same-site origin, mutation proof, current sitewide capability, per-record edit permission and proposal version. An unconfirmed native write remains pending and reports failure.
- All 85 local gates and 16 final native WordPress lab checks pass; authenticated client-browser inspection, fixture cleanup, debug-off state and public-helper retirement are verified. Configured-provider delivery/limits and supported SEO-metadata migration remain. [Batch report](docs/SEO-HISTORICAL-WORKSPACE-RC150-2026-09-20.md).

## 8.0.0-rc.149 — per-object SEO, native post tags and no-dock repair

- Add an explicit per-object SEO assistant for posts, pages, products and media. Opening the workspace spends no provider allowance; a signed-in user must request one review, inspect the proposed fields and confirm an allowlisted application to the unchanged object.
- Bind proposals to the requesting account for 20 minutes, require the original object hash at review and application, consume successful proposals once, and keep provider keys, URLs and historical batch controls out of the client document.
- Add native tag selection and bounded tag creation to Kiwe Posts. Existing-post writes verify WordPress term readback and restore the last confirmed tag set when association cannot be confirmed.
- Suppress the empty DSA dock cluster in no-dock mode while retaining the surface root, overlay launchers, PhoneKey and passkey behavior. Add focused contracts for the new SEO, post-tag and no-dock boundaries.

## 8.0.0-rc.148 — owner/client AI workspace and shared allowance

- Add a dedicated responsive React AI assistance document for the client Administrator and technical owner. Clients choose SEO and SecureTrack assistance and see aggregate request/token allowance without provider credentials or destinations.
- Reuse the original `dsa_settings.ai` policy/allowance authority and existing client opt-in options. Owner writes are allowlisted and stale-protected; client writes require the exact role capability, REST nonce, same-site origin and mutation proof.
- Keep provider keys and URLs on the protected technical setup page. Add no public route, visitor work, scheduled worker, custom table or duplicate settings authority.
- All 83 local release gates, 14 responsive browser checks and 19 final native WordPress checks pass. The 422-file package was installed atomically on the lab; settings were restored, temporary jobs/helpers retired, one intentional WordPress cron retained, and Ascendants remained untouched. [Batch report](docs/AI-WORKSPACE-RC148-2026-09-20.md).

## 8.0.0-rc.147 — grouped role, device and keyboard acceptance

20 September lab acceptance extension (no runtime change): a server WordPress cron published synthetic scheduled post/Page records at the next minute tick; native Page title, indexing and publication actions preserved block, shortcode and Bricks metadata. The guarded probe and temporary jobs were retired. One intentional lab WordPress cron job remains. [Evidence](docs/SCHEDULING-STRUCTURED-PAGES-2026-09-20.md).

- Add a native category-creation dialog with initial focus, forward/reverse tab containment, Escape handling, focus restoration and an explicit visible-focus treatment.
- Move keyboard focus into category details and post editors, then restore it to the exact originating tile when the task closes. Give the People invitation disclosure the same open/close focus continuity and explicit expanded/control relationship.
- Build React Home from each role's complete permitted task list instead of the legacy four-shortcut cap. Editors now retain Notifications and Upload media alongside Posts, Guest review and Feedback without receiving client business controls.
- Exercise Home, Identity, People, Posts, Pages, Design library, Services, Categories and DSA Menu together at desktop, tablet and phone sizes. Keep native WordPress capabilities, role redirects, route denials and cleanup as the authority for client Administrator, Editor, Author and Shop Manager acceptance.

## 8.0.0-rc.146 — Home, Design Context and DSA Menu closure

- Home now separates **Website & Design Context** from **Daily work** and links directly to identity, story, contact, brand, website plan, Services and Store setup when commerce is available. It remains a server-derived, request-free catalog.
- Identity writes only changed allowlisted fields through the existing native Design Context authority. It preserves sibling values, rejects stale or injected mutations, and supports explicit logo, dark-logo and site-icon removal while marking required setup incomplete.
- DSA Menu now selects the visitor-connected WordPress menu first, shows DSA and theme-location status without exposing technical connection controls, and supports bounded search, pagination, nesting and return-to-source-name labels.
- Exact Home and content-card navigation shortcuts now place their requested native page, category or Service first even when that record was already in the current result page, without duplicating it.
- RC145 was rejected by its new native navigation check and rolled back cleanly to RC144. RC146 carries the focused-source correction; all 83 local gates, 48 responsive browser checks and 521 native disposable-host checks pass. [Batch report](docs/HOME-DESIGN-CONTEXT-NAVIGATION-RC146-2026-09-20.md). Ascendants remains unchanged.

## 8.0.0-rc.144 — Services and service-plan closure

- Save each unconnected Design Context service plan through its own fingerprinted create, edit or remove mutation. One plan no longer rewrites neighbouring plans, and injected fields, stale state, disabled Services and invalid images remain denied.
- Keep connected Services on native WordPress posts, thumbnails, registered scalar metadata and configured taxonomies. The client editor remains text-only on overview cards and keeps media controls inside the opened service.
- Make **Manage service categories** a dedicated service-only destination. It appears only when the configured service post type has a manageable taxonomy and filters unrelated WordPress and WooCommerce groups from that screen.
- All 83 local release gates, 18 focused responsive browser checks and 513 native PHP 8.2.33 lab checks passed; fixture cleanup/settings preservation, RC143 retention, debug-off, public sample and helper/job retirement passed. [Batch report](docs/SERVICES-CLOSURE-RC144-2026-09-20.md). Ascendants remains unchanged.

## 8.0.0-rc.143 — native attachment details and explicit media curation

- Add an on-demand file-detail editor to Design Library for the native WordPress attachment title, image alt text, caption and description. The bounded library list remains lightweight and loads full metadata only after the client opens a file.
- Save one native field at a time with per-attachment capability, stale-state, input allowlist and stored-value confirmation. Non-image files cannot receive image alt metadata.
- Keep upload, metadata editing and Design Context selection independent. Editing never selects a file, and editing an already selected file preserves its explicit curation state.

## 8.0.0-rc.142 — WordPress account removal and content transfer

- Add a focused People task for client Administrators to remove an ordinary single-site account only after choosing a receiving Administrator and confirming the exact username. WordPress reassigns authored content through its native deletion API.
- Protect the current account, technical owner, identity-managed roles, multisite membership and accounts with WooCommerce orders. Deny stale, forged, cross-role and unconfirmed requests; show bounded recipients only on demand.
- All 83 release gates, 30 responsive browser checks and 502 native PHP 8.2.33 lab checks passed; fixtures/settings were preserved, RC141 retained and helpers/jobs retired. [Batch report](docs/WORDPRESS-ACCOUNT-REMOVAL-RC142-2026-09-20.md). Ascendants remains unchanged.

## 8.0.0-rc.141 — WordPress account recovery and login email

- Add focused sign-in and recovery controls to People. Client Administrators can request WordPress's password-reset email and change an editable account's native login email with repeated confirmation and readback.
- Keep reset keys and links out of the dashboard, limit reset requests per account, and protect the signed-in account, technical owner, identity-managed Kiwe User role and accounts outside the target capability boundary.
- Keep WooCommerce billing email separate from login email. All 83 release gates, 28 responsive browser checks and 494 native PHP 8.2.33 lab checks passed; fixtures/settings were preserved and helpers/jobs retired. [Batch report](docs/WORDPRESS-ACCOUNT-RECOVERY-RC141-2026-09-20.md). Ascendants remains unchanged.

## 8.0.0-rc.140 — native page publication and recovery

- Schedule, publish, hold for review, draft or keep eligible WordPress pages private from the Pages workspace using native page status and website-local/UTC dates.
- Protect the assigned home and posts-index pages from accidental unpublishing.
- List at most eight native page revisions on demand, expose only the signed-in writer's different autosave, and restore page title/content while preserving publication, hierarchy, menu order, template, image and indexing.
- Keep page cards text-only and grant the client Administrator narrow Kiwe publication/recovery authority without exposing generic page or Bricks editing. Add focused browser, transport and disposable-host native acceptance coverage. [Batch report](docs/WORDPRESS-PAGE-PUBLISHING-RECOVERY-RC140-2026-09-20.md).
- All 83 local gates, 12 focused responsive browser checks and 485 native PHP 8.2.33 lab checks passed; fixture cleanup/settings preservation and helper/job retirement passed. RC140 is on the lab, Ascendants remains recorded RC55.4 untouched. The [forecast](docs/LAUNCH-BATCH-FORECAST.md) now counts named release-sized packages.

## 8.0.0-rc.139 — withdrawn test candidate

- Disposable-host acceptance confirmed the narrow capability correction, then exposed WordPress's explicit `edit_date` requirement when scheduling a draft page. WordPress retained the draft date and normalized the requested future status, so the candidate was rejected and rolled back to RC137. RC140 marks the intentional date change through the native post API.

## 8.0.0-rc.138 — withdrawn test candidate

- Disposable-host acceptance exposed that the client Administrator's deliberate generic page-edit restriction also blocked the first page-publication implementation. The candidate was rejected and rolled back to RC137; RC139 replaces the broad dependency with explicit Kiwe publication and recovery capabilities.

## 8.0.0-rc.137 — automatic native post recovery

- Save changed title/body from an existing post editor to the signed-in writer's native WordPress autosave after five quiet seconds, without publishing or changing the visible post.
- Refuse to replace an unreviewed recovery copy; show recovery state in the editor and let the writer explicitly review, restore or discard it.
- Allow writing to resume after a restored autosave even when WordPress retains an identical hidden autosave, while keeping stale post and autosave fingerprints mandatory for every mutation.
- Keep post lists text-only and add no visitor work, shadow storage, scheduled worker or custom table. Add focused PHP, responsive browser and native WordPress acceptance coverage. [Batch report](docs/WORDPRESS-POST-AUTOMATIC-RECOVERY-RC137-2026-09-19.md).
- All 83 release gates, 23 responsive browser checks and 476 native PHP 8.2 lab checks passed; fixtures/settings were preserved and temporary helpers/jobs were retired. Ascendants remains RC55.4.

## 8.0.0-rc.136 — withdrawn test candidate

- Disposable-host acceptance exposed that the direct core autosave writer needs WordPress's post-administration functions loaded on a standalone REST request. The candidate was never accepted or deployed to Ascendants; RC137 is the forward correction.

## 8.0.0-rc.135 — private WordPress autosave recovery

- Show the signed-in writer's latest different WordPress autosave as a separate recovery copy inside the existing on-demand Saved versions task.
- Keep another writer's autosave private, require current-post and autosave fingerprints before recovery, and reuse native title/body restore while preserving publication, schedule, categories and featured image.
- Keep post cards text-only and add no list-page query; the private autosave is read only after the writer opens Saved versions.
- Add focused PHP, responsive browser and native WordPress acceptance coverage. [Batch report](docs/WORDPRESS-POST-AUTOSAVE-RECOVERY-RC135-2026-09-19.md).

## 8.0.0-rc.134 — post scheduling and saved-version recovery

- Schedule and reschedule WordPress posts in the website timezone, with future-date validation and native UTC/local date readback. Publishing a scheduled post now clears its former future date.
- Add an on-demand, bounded revision list and native title/body restore to Posts. Publication state, schedule, categories and featured image remain intact; stale post/revision proofs and role/route boundaries protect writes.
- Keep scheduled and private posts from being silently converted to drafts in the React editor. Repair lost-response reload so its post card refreshes with the editor.
- Add focused PHP and responsive browser coverage. [Batch report](docs/WORDPRESS-POST-SCHEDULING-REVISIONS-RC134-2026-09-19.md).

## 8.0.0-rc.133 — native WordPress account invitations and roles

- Add focused native account invitations to People: name, email and a bounded working role, followed by WordPress's password-setup notification.
- Keep generated credentials out of the browser and report email-request uncertainty without duplicating a confirmed account.
- Add safe single-role changes with native capability, target, owner, self, multi-role, stale-state and exact-route protections.
- Add responsive Metro controls and focused PHP/browser/native acceptance coverage; see docs/WORDPRESS-ACCOUNT-LIFECYCLE-RC133-2026-09-19.md.
- All 83 release gates, 24 responsive browser checks and 458 native lab checks passed; fixture/settings preservation and helper retirement verified. Ascendants remains RC55.4.

## 8.0.0-rc.132 — native feedback moderation and testimonials

- Add a private, paginated Feedback workspace for native WordPress comments and WooCommerce product reviews, with pending, approved, spam and trash views.
- Use WordPress status transitions and readback; keep customer words, email data and account fields out of Kiwe storage and responses.
- Place the existing Design Context testimonial selector on approved feedback cards; only the client Administrator/designer can curate testimony, while Editors retain native moderation.
- Add stale-state, nonwaiting lock, exact route, role, privacy, responsive React and native lab acceptance coverage.
- All 83 release gates, 12 browser and 449 native checks passed with native status transitions, approval-dependent testimony, role boundaries and fixture/helper cleanup; see docs/WORDPRESS-FEEDBACK-TESTIMONIALS-RC132-2026-09-19.md.

## 8.0.0-rc.131 — native WordPress website email settings

- Show the two active WordPress comment-email settings in the Notifications app, with one-setting native writes, exact readback and no duplicate delivery authority.
- Verify the intended client Administrator redirect to Kiwe while the designated designer/Super Admin retains WordPress administration access.
- All 82 release gates, 61 browser and 439 native checks passed with native option restoration, role routing and fixture/helper cleanup; see docs/WORDPRESS-SITE-EMAILS-RC131-2026-09-19.md.

## 8.0.0-rc.130 — native tax country and state

- Edit existing country/state together in the tax workspace, with explicit wildcard and preservation confirmations.
- Use native Woo rate columns, preserving all location records, calculation values and class; enforce stale/role checks and transaction/readback protections.
- All 82 release gates, 71 browser and 430 native checks passed, including matching, preservation and cleanup; see docs/TAX-GEOGRAPHY-RC130-2026-09-19.md.

## 8.0.0-rc.129 — native tax location rules

- Add and remove native city/postcode rules without replacing unseen pages; confirm broader matching when the last rule is removed.
- Preserve rate values, other-kind records and advanced rules, with role/stale/readback and transactional failure handling.
- All 82 release gates and 410 native checks passed, with matching, rollback, settings preservation and fixture/helper cleanup; see docs/TAX-LOCATION-RULES-RC129-2026-09-14.md.

## 8.0.0-rc.128 — native tax rate creation

- Create native rates and bounded city/postcode rules with effect confirmation, country-specific states, typed values and reviewed transaction/readback.
- Correct rate-order explanation; stabilize accessible field names and state focus. Refuse the literal zero label that Woo would replace with its default.
- All 82 release gates and 392 native checks passed, including matching/calculation, failed-location rollback, preservation and fixture/helper cleanup; see docs/TAX-RATE-CREATION-RC128-2026-09-14.md.

## 8.0.0-rc.127 — saved tax rate choices

- Six native rate fields now have focused client controls, effect confirmations, scope-preserving readback and stale/role protections. Manager review remains available.
- All 82 release gates and 376 native checks passed, including native calculation, preservation and fixture/helper cleanup; see docs/TAX-RATE-EDITING-RC127-2026-09-14.md.

## 8.0.0-rc.126 — native tax policy workspace

- Nine native tax options with one-setting confirmations and paged rate/region review; client/designers edit, managers review. Existing custom values protected.
- Move Store setup tax switches to the dedicated workspace; Design Context continues reading native Woo options. Add tax class query transport and active-editor focus.
- All 82 release gates and 353 native checks passed, with settings preservation, fixture cleanup and helper/job retirement; see docs/TAX-WORKSPACE-RC126-2026-09-14.md.

## 8.0.0-rc.125 — native shipping-class price tiles

- Flat-rate class/unclassified costs and calculation rule use bounded native Woo projections and field writes; preserve formulas, legacy rules, hidden fields and method setup. Clients/designers edit, managers review.
- Backend-first phases and derived remaining counts replace a mixed launch-only estimate. All 82 release gates and 332 native checks passed, with cleanup/settings preservation and helper retirement; see docs/SHIPPING-CLASSES-RC125-2026-09-14.md.

## 8.0.0-rc.124 — 2026-09-14

- Create a native delivery zone with its first configured method, or add a disabled method to an existing zone, through checked native transactions. Protect stale/duplicate creation and recover uncertain saves through the saved list.
- Replace the repeatedly carried 9–19 estimate with a dated current-size batch ledger and derived total.
- [Scope and evidence](docs/SHIPPING-CREATION-RC124-2026-09-14.md); 82 gates, 43 synthetic browser and 321 native checks passed with cleanup/settings preservation and final retirement.

## 8.0.0-rc.123 — 2026-09-13

- Add existing-zone name/priority and native country/state/postcode rule tasks with paged selection, checkout-impact confirmation and preserved off-page rules.
- Bound native zone rewrites; protect fallback, role, stale and failed-save boundaries. No public work added.
- [Scope and evidence](docs/SHIPPING-ZONES-RC123-2026-09-13.md); 82 gates, 34 synthetic browser and 309 native checks passed with cleanup/settings preservation and final retirement.

## 8.0.0-rc.122 — 2026-09-13

- Add focused native delivery charges, names, tax treatment and free-shipping requirement tiles. Preserve formulas, class surcharges and unknown settings with narrow native writes and strict readback.
- Keep manager review/client mutation boundaries and explicit checkout-impact confirmation.
- [Scope and evidence](docs/SHIPPING-RATES-RC122-2026-09-13.md); 82 gates, 23 synthetic browser and 299 native checks passed with cleanup/settings preservation and final retirement.

## 8.0.0-rc.121 — 2026-09-13

- Add paged native Woo delivery zones, method/region review and confirmed built-in availability changes; client/designer mutation, staff review, extension protection and no new public workload.
- Preserve native rate/options and shipping invalidation; reject stale, malformed and unconfirmed writes. Clear stale UI data during zone transitions.
- See [scope and evidence](docs/SHIPPING-WORKSPACE-RC121-2026-09-13.md); all 82 gates, 13 synthetic browser and 287 native checks passed with cleanup/settings preservation and helper retirement.

## 8.0.0-rc.120 - 13 September 2026 (coupon customer eligibility)

Add a private Who can use it task for native email restrictions: paged review/search, bounded exact/local-wildcard additions, explicit removals and last-rule warning. Preserve off-page rules and other coupon fields; managed and unauthorized reads/writes fail. [Scope and evidence](docs/COUPON-CUSTOMERS-RC120-2026-09-13.md).

## 8.0.0-rc.119 - 13 September 2026 (native unlimited-item normalization)

Normalize zero item allowance to WooCommerce's reloaded null value before save/readback. This prevents false save failures and repeat writes when removing the item limit. RC118 archive remains immutable and was not installed; [full batch receipt](docs/COUPON-DELIVERY-RC118-2026-09-13.md).

## 8.0.0-rc.118 - 13 September 2026 (coupon delivery and item allowance)

Add native free-shipping and per-basket item controls to promotion task tiles. Preserve older requests and cart-coupon item settings, reject malformed/stale/unauthorized writes, and verify native readback. Shipping-zone requirements remain explicit. [Scope and evidence](docs/COUPON-DELIVERY-RC118-2026-09-13.md).

## 8.0.0-rc.117 - 13 September 2026 (variation targeting permission repair)

Honor native parent-product authority when Woo leaves variation edit_product unmapped, only in the coupon selector. Preserve explicit/custom variation denials; do not grant a global primitive. RC116 native failure and recovery remain recorded in the [targeting report](docs/COUPON-TARGETING-RC116-2026-09-13.md).

## 8.0.0-rc.116 - 13 September 2026 (coupon product and category targeting)

Add paginated included/excluded product and category selection tasks, preserving off-page selections, customer restrictions and native discount rules. Enforce coupon, taxonomy and variation/parent permissions. [Scope and evidence](docs/COUPON-TARGETING-RC116-2026-09-13.md).

## 8.0.0-rc.115 - 13 September 2026 (coupon creation and availability)

Add native coupon drafts and focused availability, expiry, usage, basket and combination rules. Protect duplicate drafts and managed coupons, preserve targeting and usage, and verify native readback. [Scope and evidence](docs/COUPON-LIFECYCLE-RC115-2026-09-13.md).

## 8.0.0-rc.114 - 13 September 2026 (saved coupon review and editing)

Add private saved-coupon search/pages and narrow native amount/description edits for clients and store managers. Preserve eligibility/limits and keep reserved, virtual or extension-marked coupons read-only. [Scope and evidence](docs/COUPON-EDITING-RC114-2026-09-13.md).

## 8.0.0-rc.113 - 13 September 2026 (category detail pagination)

Page assigned items and search/page move destinations through the existing native taxonomy adapter. Preserve page-scoped selections and unsaved names, use server has-next signals, and fix narrow-screen checkbox layout. [Scope and evidence](docs/CATEGORY-PAGINATION-RC113-2026-09-13.md).

## 8.0.0-rc.112 - 13 September 2026 (product category workspace)

Connect Product categories Home/document access for clients and Shop Managers through native taxonomy permissions. Reuse existing category tiles and writers, and include search visibility in stale snapshots with strict boolean/object permission checks. [Scope and evidence](docs/PRODUCT-CATEGORIES-RC112-2026-09-13.md).

## 8.0.0-rc.111 - 13 September 2026 (store-manager fulfilment access)

Allow Shop Managers to read orders and use the existing protected completion task. Share the manager allowlist across capability filters, resolve native HPOS order ownership, and preserve technical/account/content restrictions. [Scope and evidence](docs/STORE-MANAGER-RC111-2026-09-13.md).

## 8.0.0-rc.110 - 13 September 2026 (native product sales and schedules)

Add a focused simple-product sale task with website-local scheduling, native Woo saves, zero/clear handling, stale/role/proof boundaries and pricing readback. Product cards remain text-only; no public scheduler is added. [Scope and evidence](docs/PRODUCT-SALES-RC110-2026-09-13.md).

## 8.0.0-rc.109 - 12 September 2026 (product nutrition-label editor)

Expose existing product nutrition metadata through an editor-only media task with native permissions, stale checks and readback. Preserve the label when an unrelated legacy product form omits its field. Product cards remain text-only. [Scope and evidence](docs/PRODUCT-NUTRITION-RC109-2026-09-12.md).

## 8.0.0-rc.108 - 12 September 2026 (global cart offer policy)

Expose existing companion-banner and pair-discount switches through reviewed client task cards and a narrow native-option writer. Show read-only shopping/COD context, retain product-only staff limits, and preserve unrelated configuration. Cross-sell activation stays deferred because its analytics path remains unbounded. [Scope and evidence](docs/STORE-OFFER-POLICY-RC108-2026-09-12.md).

## 8.0.0-rc.107 - 12 September 2026 (category approval access connection)

Connect the exact bestseller adoption POST route through the client workspace outer guard, retaining native product-category permissions and product-only staff denial. RC106 native acceptance exposed the missing route; its fixtures were cleaned and settings preserved. [Evidence](docs/BESTSELLER-REVIEW-RC106-2026-09-12.md).

## 8.0.0-rc.106 - 12 September 2026 (review existing bestseller categories)

Add inline native category ownership review and explicit one-category approval, preserving memberships and feature settings. Enforce native category permissions, stale review, shared nonwaiting lock and marker readback. Product-only staff retain status access. [Scope and evidence](docs/BESTSELLER-REVIEW-RC106-2026-09-12.md).

## 8.0.0-rc.105 - 12 September 2026 (bestseller ranking and ownership)

Preserve category memberships when period analytics is unavailable, remove lifetime fallback, validate cache provenance and require native category ownership before synchronization. Explain review/unavailable states in the client panel. Legacy category adoption and ranking scan bounds remain pending. [Scope and evidence](docs/BESTSELLER-OWNERSHIP-RC105-2026-09-12.md).

## 8.0.0-rc.104 - 12 September 2026 (bounded bestseller cleanup)

Limit stale bestseller membership removal to 50 per category/run, serialize Kiwe syncs without waiting, preserve the last-completed timestamp for pending/failed runs and show attempt status. Recompute bestseller caches when the configured limit changes. Ranking-query cost and client sync setup remain pending. [Scope and evidence](docs/BESTSELLER-CLEANUP-RC104-2026-09-12.md).

## 8.0.0-rc.103 - 12 September 2026 (category cross-sell tasks)

Add bounded same/selected-category preview and explicit single-product cross-sell merge through WooCommerce, preserving existing links with stale/role/readback checks. Expose saved bestseller category status on demand without running analytics or synchronization. [Scope and evidence](docs/CATEGORY-CROSS-SELLS-RC103-2026-09-12.md).

## 8.0.0-rc.102 - 12 September 2026 (existing cart offer controls)

Expose existing cart companion and fixed/percent pair-discount controls to permitted Administrator and product staff in Store. Add bounded companion search, native metadata readback, policy visibility and stale/role boundaries. Inventory the broader Kiwe commerce enhancements and explicitly record unlocated legacy/provider features. [Scope and evidence](docs/CART-OFFERS-RC102-2026-09-12.md).

## 8.0.0-rc.101 - 12 September 2026 (product delivery tasks)

Add a simple-product Delivery task using native Woo virtual/physical status, weight, dimensions and existing shipping classes. Include measurement units and delivery fields in stale-edit detection, confirm native writes, preserve price/inventory and require product/object/class permissions. [Scope and evidence](docs/PRODUCT-DELIVERY-RC101-2026-09-12.md).

## 8.0.0-rc.100 - 12 September 2026 (account profile tasks)

Add bounded account/customer directory views and focused name, biography, public-link and native Woo address editors in People. Preserve owner and cross-site restrictions, require per-section stale checks and confirm native writes. Customer billing email is separate from login identity; nonstaff accounts cannot join the public team. [Scope and evidence](docs/ACCOUNT-PROFILES-RC100-2026-09-12.md).

## 8.0.0-rc.99 - 12 September 2026 (service catalog transport)

Preserve the connected service catalog mode in the shared browser transport for both REST URL formats. RC98's large-catalog check also exposed a fixture that reused a category name after renaming it; use its current native path for creation. [Evidence](docs/SERVICES-PAGINATION-RC98-2026-09-12.md).

## 8.0.0-rc.98 - 12 September 2026 (paged service tasks)

Connected Services use searchable 20-record pages and individual native saves, including catalogs beyond 100 records. Each record has its own stale-edit fingerprint; unrelated service edits no longer invalidate it. Add parent search across pages, preserve native permissions and readback, and keep unconnected plans/general settings on their existing paths. [Scope and evidence](docs/SERVICES-PAGINATION-RC98-2026-09-12.md).

## 8.0.0-rc.97 - 12 September 2026 (HPOS client order access)

Resolve a Woo HPOS placeholder to its actual order type before applying the client content boundary. Preserve Woo's mapped capabilities and denials; orphan placeholders, unrelated order types and designer metadata remain blocked. RC96 native acceptance exposed the defect; its fixtures were cleaned and its failure is retained in the [order report](docs/ORDER-FULFILMENT-RC96-2026-09-12.md).

## 8.0.0-rc.96 - 12 September 2026 (order fulfilment)

Open private native order/item/delivery details from Store cards and explicitly complete eligible processing orders through Woo's existing lifecycle. Recheck role/object access, serialize Kiwe completion attempts, reject stale/replayed changes and confirm saved status/totals. Add a current ecosystem status ledger and update stale feature coverage. [Scope and evidence](docs/ORDER-FULFILMENT-RC96-2026-09-12.md).

## 8.0.0-rc.95 - 12 September 2026 (connected service work)

Give each service its own status tile and focused editor. Add restricted connected-taxonomy permissions for clients, confirm native metadata/category writes and actual record creation, preserve existing assignments when category creation fails, clear numeric fields correctly and reject invalid service hierarchies. [Evidence and remaining scope](docs/SERVICE-WORKSPACE-RC95-2026-09-12.md).

## 8.0.0-rc.94 - 12 September 2026 (client business access)

Restore client Administrator product/order content capabilities when WooCommerce is active, and record editing for the explicitly configured public service type. Technical settings, unrelated post types, Bricks metadata and other roles retain their existing boundaries. Remove the unused Posts-cover style. RC93 native checks exposed this missing client coverage; RC94 repeats creation/inventory/service acceptance as the client Administrator.

## 8.0.0-rc.93 - 12 September 2026 (lean product and service tasks)

Remove image previews from Posts cards while retaining editor image controls. Add native simple-product draft creation and stock/SKU editing, strengthen Services validation and preserve pending reviews, contain field-dialog focus, guard unsaved page names and complete Identity industry choices. Local checks and lab acceptance are recorded in [the RC93 continuation](docs/LEAN-COMMERCE-SERVICES-RC93-2026-09-12.md); full commerce and Services acceptance remain open.

## 8.0.0-rc.92 - 11 September 2026 (task continuity lab acceptance)

Add opt-in Pages cards, explicit Design Library selection and editable business tiles over existing WordPress, WooCommerce and Design Context authorities. Preserve role checks, field allowlists and stale-write safeguards. Separate Services from Service Categories and Store setup from product management; connect Contact, page-menu focus and new/review post shortcuts to actual tasks. Installed on the disposable lab: 82 baseline gates, 47 native checks and scoped client/browser acceptance passed; temporary helpers retired. [Evidence and remaining scope](docs/TASK-CONTINUITY-RC92-2026-09-11.md). Ascendants is unchanged.

## 8.0.0-rc.91 - 11 September 2026 (complete native media dependencies)

The real WordPress media modal exposed a missing media-audiovideo dependency and native modal styles in standalone documents. Print the complete media runtime/templates only on Posts, Store and Identity, leaving Home lean. RC90 native WordPress/Woo image checks passed after normalizing numeric types in the test. RC91 is installed on the lab: 31 native checks passed, client media selection/publication and public featured/inline rendering passed, and temporary deployment helpers/jobs were retired. [Evidence and limits](docs/PUBLISHING-MEDIA-HOME-RC91-2026-09-11.md). Ascendants is unchanged.

## 8.0.0-rc.90 - 11 September 2026 (images and lean Home)

One Posts tile opens the writing workspace. Add native featured/inline image picking to Posts and main-image/ordered gallery controls to simple products. Image IDs are validated before writes and included in stale/readback checks. Home prints only its explicit tile/notice assets, preserving native form dependencies elsewhere and fixing the security-link contrast. Installed and native-tested on the lab, then superseded there by RC91 for complete media-modal dependencies.

## 8.0.0-rc.89 — 11 September 2026 (Categories browser entry repair)

Bind the React Categories document to the exact screen hook returned by WordPress submenu registration. RC88 restored access but still displayed the older category form because WordPress never fires load-edit.php for that plugin page. Native acceptance now verifies the actual submenu hook. Permissions, taxonomy records and disabled-mode fallback stay unchanged. RC89 is installed on the disposable lab; 25 native checks, all 80 local baseline gates and scoped browser acceptance passed. Cleanup is confirmed. [Deployment, UI gaps and next batch](docs/WORKSPACE-LAB-BATCH6-2026-09-11.md). Ascendants is unchanged.

## 8.0.0-rc.88 — 11 September 2026 (Posts browser entry repair)

RC87 passed native REST acceptance, but an authenticated browser exposed an unregistered Posts admin page. Register the page with the existing edit_posts capability and retain it through the client menu policy. Add real WordPress menu registration acceptance. REST permissions and publish authority are unchanged. Installed and browser-checked on the lab; superseded there by RC89.

## 8.0.0-rc.87 — 11 September 2026 (lab candidate)

Packages the native workspace adapters and Batch 5 callback/recovery corrections under a new release identity. Adds a disposable native WordPress REST acceptance fixture for Team metadata, publishing/category readback, private responses and role denials. Installed and accepted for its scoped native checks, then superseded on the lab by RC88/RC89 browser repairs; Ascendants is unchanged. Automatic signed updates remain off during the controlled lab rollout.

## Local release preflight — 11 September 2026 (Batch 5 corrections)

Made the Posts REST permission callback callable by WordPress without changing authorization. Unified checked MU recovery, retained backups/transactions on failed entry-file restore, prevented visitors from rolling back an actively leased installation, and deferred successful update retirement until service registration and wp_loaded. The root loader now respects debug-off policy. Added a source-bound PHP 8.2/staged-package/recovery runner and portable Posts test runtime selection. Local candidate only; no release signing or deployment. [Evidence and limitations](docs/WORKSPACE-PREFLIGHT-BATCH5-2026-09-11.md).

## Local workspace UI — 11 September 2026 (Batch 4: Guests, notifications, basic commerce)

Connected private React tile screens to existing Guest applications/submissions, notification preferences/inbox and Woo product records. Added per-event channel choices with older-client preservation, read-only inbox loads, explicit acknowledgements, current-role work queues and safe basic product edits. Corrected unavailable Guest submission, duplicate notification services, GET writes, sentinel paging and success-status defects. Existing advanced product and notification policy controls stay reachable. Local service/browser checks and full baseline pass; package 8.0.0-rc.84 now contains 410 verified files. No live changes. [Scope, evidence and remaining native acceptance](docs/GUEST-NOTIFICATION-COMMERCE-BATCH4-2026-09-11.md).

## Local workspace UI — 11 September 2026 (native Categories, Services and DSA Menu candidate)

Added private React taxonomy and navigation adapters over native WordPress/WooCommerce records. Clients can see post, product and configured service groups, create/rename/search them, change taxonomy search visibility, move up to 20 assigned records with explicit failure outcomes, and manage the single DSA Menu's page/category/service membership and labels. Taxonomy visibility now feeds Kiwe's public robots/sitemap path. 11 taxonomy behavior checks, navigation authority checks, 9 browser checks at desktop/tablet/phone widths and artifact checks passed; no runtime version or deployment changed. [Batch report](docs/CATEGORIES-MENU-REACT-NATIVE-RC86-2026-09-11.md).

## Local workspace UI — 11 September 2026 (native Posts candidate)

Added the opt-in React Posts workspace over native WordPress posts. Clients with `edit_posts` get bounded cards, search/status filters, category assignment and a focused editor; WordPress still owns authors, revisions, capabilities and draft/review/publish state. Editor roles without `create_posts` can update existing records but cannot create new ones. Stale fingerprints, same-origin request proof, bounded content and explicit non-JSON/503 recovery keep uncertain writes reviewable. 20 native boundary checks and 15 browser checks passed; package manifest now verifies 395 files. Local candidate only; Hostinger lab and Ascendants remain unchanged. [Batch report](docs/POSTS-REACT-NATIVE-RC85-2026-09-11.md).

## Local workspace UI — 10 September 2026 (Guest and scope correction)

One DSA Menu replaces the invented split. Guest applications, role-scoped review and own contributions are added; notification types have per-event sample channels. Editor creation/settings scope is tightened. All 19 built-in topic IDs and 22 feature areas are inventoried; the existing persistent inbox queue corrects the prior incomplete audit. 180 browser and 22 sample boundary checks passed. Tooling/docs only, no runtime version/deployment change. [Details](docs/GUEST-MENU-NOTIFICATION-COVERAGE-2026-09-10.md).

## Local workspace UI — 10 September 2026 (card controls)

Page/card indexing and menu placement, linked service categories, a discoverable notification bell/workspace and personal preference tiles now work in the local sample. Comments/reviews retain their own work area. Existing native service taxonomy and page-indexing owners were identified; durable inbox and generic taxonomy/SEO integrations remain open. 137 grouped browser checks passed. Tooling/docs only; no MU version or deployment change. [Scope and source audit](docs/WORKSPACE-CARD-CONTROLS-2026-09-10.md).

# 10 September 2026 — full core Metro UI pass (local tooling)

Extended the approved tile language across Home and thirteen task areas. Home reflects shared sample records; category names flow through content/menu projections. People cards identify WordPress/WooCommerce roles and edit public team titles directly; a 35-field curated profile covers WordPress, Kiwe and Woo addresses with technical plugin fields excluded. [Scope, native ownership and 100 browser checks](docs/FULL-WORKSPACE-UI-2026-09-10.md). Development tooling only; no runtime package or installed version change.

# 10 September 2026 — Metro workspace correction (local tooling)

Replaced the preview's grouped Identity form with working tiles and focused editors; the site icon/name are directly tappable. People now uses existing-user tiles with immediate public-team selection, filtering, preview and undo, preserving account roles. Client identity controls are omitted for other preview roles. [Scope, 38 browser checks and native continuation](docs/METRO-WORKSPACE-CORRECTION-2026-09-10.md). No MU-plugin or installed version change; RC83 form direction is superseded and its guard remains off by default.

# 8.0.0-rc.83 — client UI bridge and editable identity

Local candidate only. An opt-in private Kiwe document wraps the original Home/business callbacks; React Home uses WordPress's existing dependency and permitted task catalog. Identity places its native name/tagline/logo controls in a brand area with adjacent variants and related contact access. No replacement data store, REST endpoint or permission grant; remaining native forms are an intermediate bridge. [Scope, evidence and rollout guard](docs/WORKSPACE-SHELL-RC83-2026-09-10.md).

# Design tooling — tile workspace direction, 10 September

A local React prototype captures the founder's corrected tile-navigation requirement: no permanent native sidebar, internal tasks, sample editing and a related visitor composition. [Direction and evidence](docs/TILE-WORKSPACE-DIRECTION-2026-09-10.md). No connected runtime or MU-plugin version change; local/lab RC82 and production RC55.4 remain unchanged.

# 8.0.0-rc.82 — bounded SecureTrack retention

Daily retention uses a zero-wait connection lock, capped deletes and an elapsed budget checked before each query. Session deletion rechecks age/status and requires no remaining pages; red evidence, active counters and the newest 1,000 pending AI entries stay protected. No schema or settings migration. [Scope and acceptance](docs/SECURETRACK-RETENTION-RC82-2026-09-10.md).

Production follow-up: RC55.4 installs the reviewed retention correction on Ascendants, preserving the existing security, identity and telemetry settings. [Deployment and lab client-access configuration](docs/RETENTION-DEPLOYMENT-RC554-2026-09-10.md).

Lab configuration follow-up: founder-authorized owner/client mapping is active; temporary client login, responsive Home and categorized draft persistence/cleanup are verified. [Account handoff and confirmed Woo permission gaps](docs/CLIENT-LAB-SETUP-2026-09-10.md). No runtime version change.

# 8.0.0-rc.81 — release workers promptly on denied requests

Severe-request retry responses return immediately with HTTP 429, Retry-After and no-store headers; the former eight-second tarpit no longer ties up shared-host PHP workers. Existing enforcement and the optional switch remain authoritative. Includes RC80 telemetry gates and native disposable-site acceptance. [Reliability evidence](docs/TRAFFIC-RELIABILITY-RC81-2026-09-10.md).

# 8.0.0-rc.80 — optional telemetry without disabling security

Existing visitor/page-tracking controls now stop ordinary visit work before IP/session persistence and discard stale disabled timing beacons before rate-limit/database work. Public timing requires both switches; honeypots and security/PhoneKey audit paths remain available. No new settings or schema. Whole-engine shutdown is withdrawn for this task. [Scope and verification](docs/SECURETRACK-TELEMETRY-RC80-2026-09-10.md).

# 8.0.0-rc.79 — PWA endpoint page-cache exclusion

Signal WordPress and LiteSpeed explicitly that worker/manifest endpoints must bypass page caching, including disabled-worker responses. The Hostinger browser check found a stale worker despite no-store HTTP headers. Integration correction in the RC77 PWA batch.

RC79 final retirement and settings restoration passed after transient hosting failures. The [deferred traffic incident handoff](docs/ASCENDANTS-TRAFFIC-2026-09-09.md) records a withdrawn whole-engine off-switch attempt. No production disable is claimed; the founder clarified telemetry-only reduction on 10 September.

# 8.0.0-rc.78 — offline phone layout correction

Long site names and article words wrap within the offline screen. The reconnect layout respects narrow viewport sizing and includes padding within its height. Browser-discovered integration correction within the RC77 PWA batch.

# 8.0.0-rc.77 — isolated PWA caches and dependable offline reading

Live APIs never fall back to browser caches. Workers use a site-specific cache namespace, replay only current static assets and public editorial images, and retire through a valid disable response. Install no longer downloads unused islands. Offline reconnect screens provide a retry link and return 503. Password-protected articles remain excluded even after the reader unlocks them. No new capabilities or database schema. Acceptance and migration limits are recorded in docs/PWA-LIFECYCLE-RC77-2026-09-09.md.

# 8.0.0-rc.76 — Woo staff access compatibility

Keep the dedicated staff Home accessible when WooCommerce would otherwise send product-only staff and Guests to My Account. Existing native object permissions and Kiwe route restrictions still apply; no new capabilities. Integration correction within the RC75 staff batch. [Evidence](docs/STAFF-WORKSPACE-RC75-2026-09-09.md).

# 8.0.0-rc.75 — dedicated staff Home and login continuity

Staff use a dedicated Kiwe Home even before the client ownership policy is enabled. Native/Woo/completed Key login destinations converge, and the legacy Dashboard route redirects only safe page requests. Staff menus keep Home and existing native task routes; Author creation works with policy off. No new capabilities or data stores. [Scope and acceptance](docs/STAFF-WORKSPACE-RC75-2026-09-09.md).

# 8.0.0-rc.74 — role-based posting entry points

Client Home exposes native New post, Posts and submission review according to capabilities. The mobile dock includes Posts alongside Website. Authors keep writing, Editors keep the existing review workflow, and Guests keep the dedicated submission path. No new permissions or post store. [Scope and acceptance](docs/POSTING-WORKSPACE-RC74-2026-09-09.md).

# 8.0.0-rc.73 — conversion-mode authentication surface

An explicit `?kiwe-auth=1` login request can load the existing DSA screen and assets while clean conversion pages remain bare. Both surface and Key feature switches still apply, as do frontend context exclusions and existing authentication checks. Login documents request private/no-store caching and no indexing. [Scope and acceptance](docs/AUTH-SURFACE-RC73-2026-09-09.md).

# 8.0.0-rc.72 — business workspace convergence

Business details now share the workspace design primitives, have direct section navigation and honest unsaved/submitting states around the existing native POST. Text-only sections skip media-picker assets. Story and Brand point to the existing Teams and Design library destinations; clients see service connection status while the owner retains its original binding control. Fix desktop Home column specificity. No new data store, visitor script, endpoint or capability. [Scope and acceptance](docs/BUSINESS-WORKSPACE-RC72-2026-09-09.md).

# 8.0.0-rc.71 — client Home native widget registration

The actual WordPress dashboard skipped Kiwe Home because its widget title was empty. Register a translated title so the native renderer invokes the Home callback. Add native meta-box rendering coverage and grouped RC65–RC68 lab acceptance; no data, permission or visitor-runtime change. [Lab acceptance and build comparison](docs/WORKSPACE-LAB-RC71-2026-09-09.md).

# 8.0.0-rc.70 — native schema acceptance and RC55 backport

Native PHP 8.2/MariaDB acceptance found that dbDelta deliberately DESCRIBEs missing tables. The coordinator now stops failed writes while permitting these metadata probes. Initial creation, zero-DDL repeats and independent-connection locking are verified. Production backport 8.0.0-rc.55.2 contains only the four SecureTrack files plus version/manifest changes; pending workspace features stay local. See docs/SECURETRACK-DEPLOYMENT-2026-09-08.md for exact deployment state.

# Changelog


## 8.0.0-rc.69 — SecureTrack schema repair, 8 September 2026

- Removed automatic schema repair from request/bootstrap and event/session failure paths. Explicit native POST or opted-in CLI maintenance now owns schema changes, with a connection lock, ownership checks, cooldown and verified completion.
- Corrected dbDelta declaration spacing and integer widths that caused repeated ALTER statements on matching tables. Reused equivalent indexes and corrected schema readiness caching.
- [Incident evidence, compatibility and acceptance](docs/SECURETRACK-SCHEMA-RC69-2026-09-08.md). Local only; the restored Ascendants RC55 installation still needs a separately verified deployment.


## 8.0.0-rc.68 — Categories and Team, 8 September 2026

- Converged Categories and Team on shared app tokens, responsive cards and native task controls. Added optional unsaved/undo/submitting feedback and post-selection counts around existing WordPress POST saves.
- Added stale-form comparison and confirmed native readback to category renames and team edits. Preserved native fields, capabilities and explicit partial-move outcomes.
- [Scope, compatibility and local acceptance](docs/WORKSPACE-ORGANIZATION-RC68-2026-09-08.md). No new settings store, endpoint or visitor bundle; local only, lab stays RC64.

## 8.0.0-rc.67 — setup reminders, 8 September 2026

- Replaced the long account-enrollment paragraph with a concise security warning, existing sign-in action and native expandable remaining steps. Security state and enrollment rules are unchanged.
- Made the business reminder a Home task for actors allowed to edit Design Context, linking to the existing Identity controls. Completion still comes from native onboarding state.
- Added shared, scoped notice styling with no JavaScript or new persistence, plus focused current-actor, completion, disabled and rendering regressions.
- [Scope, verification and pending native acceptance](docs/WORKSPACE-NOTICES-RC67-2026-09-08.md). Local only; lab remains RC64.

## 8.0.0-rc.66 — reactive tasks, 8 September 2026

- Added optional same-origin menu-label and Design library selection saves around the existing native writers, with exact role/object checks and private response projections.
- Preserved other pending edits, confirmed menu fingerprints through readback, checked stale selections and blocked related writes after an unconfirmed response. Native forms remain available without JavaScript.
- Extended shared app cards and responsive controls to both task screens without a public bundle, new persistence or client framework. Added executable server/script regressions and a prepared native fixture.
- [Scope, local verification and acceptance limits](docs/WORKSPACE-TASKS-RC66-2026-09-08.md). Local only; lab stays RC64 and Ascendants RC55.

## Operations and maintenance — 8 September 2026

- Disabled accidental WordPress debugging on all nine managed WordPress sites, verified native values and configuration syntax, and removed temporary diagnostic jobs. Existing logs and server fatal logging were preserved.
- Added a bounded public REST response checker and documented the unresolved Ascendants publishing 503 and Hostinger upload-service failure. This maintenance tool is outside the runtime package; RC65 remains local. [Incident evidence](docs/ASCENDANTS-PUBLISHING-INCIDENT-2026-09-08.md).


## 8.0.0-rc.65 — shared workspace, 8 September 2026

- Added a small client-workspace projection of the existing DSA/Seam token registry, role-aware Home cards and native mobile navigation. Technical owner and disabled ownership policy retain the native dashboard.
- Added progressive page-name saves through one cookie-authenticated WordPress REST adapter around the existing native writer, with stale-edit/readback checks and a native POST fallback. The UI preserves unsaved text, blocks duplicate submission, bounds network waiting and confirms saved state only from the server.
- Corrected native Home menu renaming and restricted publishing counters to roles allowed to inspect other authors. No new settings store, front-end bundle or AI call.
- Added grouped executable Home/REST/browser-script checks and a focused native lab fixture. Scope, evidence and remaining convergence work: [RC65 workspace record](docs/WORKSPACE-APP-RC65-2026-09-08.md).

## 8.0.0-rc.64 — acceptance repair, 7 September 2026

- Fixed the SEO checklist form call missing the required empty fields argument. The native browser screen previously stopped after its saved score; it now renders the update form and remaining review controls.
- Tightened the local form test double to the real helper signature and added native whole-screen rendering proof. No new SEO features.
- RC59–RC63 native acceptance: 37 checks and an eight-process allowance/lease race passed on the disposable lab. RC64 focused native rendering and responsive/browser submission acceptance passed; temporary artifacts and jobs removed, settings preserved, Ascendants unchanged. See [the grouped lab record](docs/RC64-LAB-ACCEPTANCE-2026-09-07.md).

## 8.0.0-rc.63 — local, 6 September 2026

- Replaced full-catalog score reads with 25-record projections, bounded counters, dirty generations and a leased read-only worker. Completed reports publish atomically; stale reports remain visible during refresh.
- Native content/business changes enqueue work. Full onboarding saves no longer calculate the entire score. The technical SEO home adds a progress/update control independent of AI.
- Excluded protected/private content and unavailable Woo products; empty phrase arrays and old AI approval no longer earn readiness points. Retained legacy snapshot fallback and documented downgrade semantics.
- Final SEO feature batch before combined RC59–RC63 native acceptance, then shared dashboard UX. [Contract and evidence](docs/SEO-CHECKLIST-RC63-2026-09-06.md); local only, lab remains RC58.

## 8.0.0-rc.62 — local, 6 September 2026

- Replaced growing SEO ID/proposal job state with paged discovery, a twenty-proposal review buffer, CAS state updates and fenced 120-second leases. Added pause/resume/cancel and quota-aware manual recovery.
- Reject stale reviews, recheck public visibility and permissions after AI, and verify native writes before recording acceptance. Long-running broker checks refresh owner/client policy caches.
- Reused scoped task cards and stored score snapshots; kept legacy jobs inert/preserved and documented rollback. Added deterministic job boundary regressions and a focused reserve recipe.
- Recorded shared DSA/workspace app architecture from founder input. Local source only; lab stays RC58. See [RC62 evidence](docs/SEO-JOBS-RC62-2026-09-06.md) for gaps.

## 8.0.0-rc.61 — local token allowance build

Reserves shared request and estimated token allowance together, then settles supported Gemini usage through bounded idempotent receipts. Failed/unknown responses retain estimates; usage above reservation is charged and pauses AI. Adds native owner token ceilings and read-only client usage. Preserves existing request/cooldown state during schema-2 migration; older runtimes pause inference on rollback. [Scope and acceptance](docs/AI-TOKEN-ALLOWANCE-RC61-2026-09-06.md). Local only; lab remains RC58.

## 8.0.0-rc.60 — local AI permission build

Separates SEO owner permission from SiteGraph enrichment. Adds one client AI assistance workspace with independent SEO/SecureTrack choices and aggregate request usage. The broker requires both owner permission and client opt-in; upgrade defaults remain off. Existing provider settings, deterministic SEO and security remain authoritative. [Scope, compatibility and acceptance](docs/AI-FEATURE-PERMISSIONS-RC60-2026-09-06.md). Local only; lab remains RC58.

## 8.0.0-rc.59 — local AI allowance build

Adds shared site request ceilings, atomic reservations, conservative failed-attempt accounting, direct-provider 429 cooldowns and existing AI-page controls. SEO displays next eligible attempt times. Fixes Gemini Interactions omitting the configured output-token limit. Request counts are not a monetary cap. [Scope and acceptance](docs/AI-ALLOWANCE-RC59-2026-09-06.md); not deployed or signed.

## RC58 lab acceptance and founder contract — 6 September 2026

Installed the unchanged RC58 artifact on the disposable lab; 36 real WordPress checks passed and Design library include/remove forms were exercised. Added a repeatable native fixture, [acceptance record](docs/RC58-LAB-ACCEPTANCE-2026-09-06.md) and [per-website AI/SEO contract](docs/AI-AFFORDABILITY-SEO.md). No new runtime version, production rollout, API call or routine full lab backup.

## 8.0.0-rc.58 — 2026-09-06 (local candidate)

- Add a responsive Design library with explicit native attachment selection across all WordPress file types, plus selection of approved public comments/Woo reviews as testimonial evidence. Bound queries and recheck public visibility; no automatic whole-library enrolment.
- Narrow Design Context media exports to selected records; expose a bounded, private-field-free testimonial projection with source links and excerpt disclosure. Existing identity/team/product/service image assignments retain their purpose.
- Add one native Navigation workspace for public page/category insertion, custom label changes and leaf removal. Preserve source URLs, hierarchy and metadata; enforce dedicated permissions, menu membership, stale-form and nonce checks.
- Add shared scoped task cards and Home/page/category shortcuts. Lab remains RC56; see docs/DESIGN-LIBRARY-NAVIGATION-2026-09-06.md for grouped verification and compatibility requirements.

## 8.0.0-rc.57 — 2026-09-06 (local candidate)

- Add bounded page-name editing to Page details, preserving the existing URL and layout. Dedicated capability, page-bound nonce, stale-form detection and actor-bound success receipts retain the client/technical-owner boundary.
- Route Guest product proposals to opted-in store reviewers through a dedicated topic and native review link. Require a matching pending Guest submission; article review remains separate.
- Add author-specific Guest product-status notifications through the existing inbox/channel system. Keep Woo-disabled sites dormant and retain current permissions and preferences at delivery time.
- Group implementation and verification as requested; see `docs/CONTENT-OPERATIONS-BATCH-2026-09-06.md`. RC57 remains local, while the lab continues to run the verified RC56 artifact.

## 8.0.0-rc.56 — 2026-09-06 (candidate)

- Validate the full origin (scheme, host and effective port) against configured WordPress home/site URLs. Explicit opaque or malformed Origin/Referer values and Host-derived foreign origins are rejected; configured frontend/admin origins, subdirectories, development ports, IPv6 and legacy absent-header requests remain supported. Existing mutation proof and downstream nonce/capability checks remain required. Adds 33 behavioral checks covering the production guard, hydration permission callback and mutation guard to the green baseline.
- Capture the founder's product vision, current engineering roadmap and maintained contribution/handoff contract. Add repository-local contributor instructions and PR templates, resolve conflicting branch guidance, and identify historical execution documents clearly.
- Add native Categories and Teams task screens: category name/create and bounded selected-post moves; eligible existing team members, public titles and display order. Server-side capability/object/nonce checks remain authoritative, with partial failures reported and page-scoped CSS only.
- Link routine Administrator tasks from Workspace Home; remove unsupported health/protection claims and label channel configuration/test evidence accurately.
- Maintain founder intent, task boundaries, reserve-session recipes and source-hashed evidence tooling. Correct Hostinger install order, canonical paths and the non-PHP emergency-disable filename.
- Add a verified unsigned folder-copy ZIP builder after the Hostinger lab rejected the Windows tar archive's consistency. Capture provider-aware backups, portable snapshots and media archive/offload boundaries as a researched proposal, without enabling a backup product or Drive integration.
- See `docs/WORKSPACE-ENGINEERING-2026-09-06.md` for exact verification/deployment state and `docs/ENGINEERING-BASELINE-2026-09-05.md` for the earlier lead-transition evidence. RC56 is a distinct candidate; published RC55 artifacts remain immutable. Signed-feed publication and production rollout are separate, unperformed operations.

## 8.0.0-rc.55 — 2026-09-05

- Keep WordPress as the sole password authority while presenting its isolated login, lost-password and reset-password document as a responsive, site-branded Key.kiwe surface. The Design Context logo replaces WordPress branding, and reset bearer keys remain off normal theme pages, advertisements and analytics.
- Correct new-device recovery to assert an existing or synced passkey first. A new credential is offered only when that device genuinely needs one, preventing WebAuthn's duplicate-credential rejection after a user already enrolled a passkey on the same relying party.
- Turn duplicate WebAuthn registration into a clear route back to existing-passkey assertion, and detect in-app browsers without passkey APIs before opening an unusable authenticator prompt. The recovery screen explains that moving into a full browser creates a separate secure browser context and therefore repeats verification.
- Make OTP destination language explicit: email identifiers use email, phone identifiers use the configured WhatsApp/SMS lane, and the configured email fallback is labelled as such instead of being presented as phone delivery.
- Extend strict-flow release gates for site-owned password branding, assertion-first device recovery, duplicate-credential handling and in-app browser guidance.

## 8.0.0-rc.54 — 2026-09-05

- Complete the Key.kiwe-to-WordPress privilege handoff without ever emailing or exposing a plaintext password. Elevating an account into any administrator-area role now revokes prior assurance, queues WordPress' native one-time set/reset-password link, and greets the user with the exact first-access instructions inside Key.kiwe.
- Repair already-promoted Key-created accounts on their next identification attempt. Password creation, native password reset and successful password proof now advance one explicit setup state while still invalidating old sessions, trusted devices and privileged assurance before strict recovery-contact and passkey verification.
- Make OTP journeys feel immediate even when SMTP or WhatsApp is slow. Key.kiwe renders the destination-aware code screen first, delivers through the existing bounded resend endpoint in a background request, and keeps verification/resend controls disabled until the provider accepts the message.
- Make approved Guest identity unambiguous with one read-only `✓ Guest` badge and no concurrent application action.
- Make Menu table-of-contents selection replace Kiwe's synthetic Sheet history entry with the real heading anchor, preventing a delayed browser history restoration from undoing the reader's jump while retaining sticky-header clearance.
- Extend release gates for privileged password enrollment, deferred OTP delivery, approved Guest presentation and TOC/history continuity.

## 8.0.0-rc.53 — 2026-09-04

- Introduce the first production Kiwe Workspace shell for every approved wp-admin role except the single Super Admin. It restyles native WordPress administration instead of duplicating posts, media, pages, categories, users or Design Context data.
- Replace the client dashboard redirect with a server-rendered, role-aware Home: Administrator, Editor, Author, Guest and Shop Manager receive only safe actions already authorized by Kiwe's capability and route boundary.
- Keep the dashboard honest and light. Publishing and category cards read canonical WordPress data; Email and Key.kiwe status pills require actual delivery/provider evidence; editorial sites do not render WooCommerce actions.
- Load one CSS file only for signed-in non-owner wp-admin requests. No front-end asset, REST hydration, animation, glass effect or new JavaScript is added, and responsive tablet/phone layouts reuse WordPress' native mobile navigation.
- Add release contracts covering owner isolation, dashboard access, canonical data, role-aware actions, channel evidence, responsive behavior and the zero-JavaScript shell.

## 8.0.0-rc.52 — 2026-09-03

- Establish one Kiwe-wide notification ingress for SecureTrack, Key.kiwe, editorial, Guest, WooCommerce, PWA and future modules. Sources publish a protected topic and event; the shared router owns the inbox, browser/app push and the Email, WhatsApp and SMS gateways.
- Replace SecureTrack's private `wp_mail()` lane with the shared notification pipeline. SecureTrack retains site-wide severity, repeat-suppression and hourly-budget authority, while each authorized administrator selects the SecureTrack topic and any configured delivery channels in WordPress → Notifications.
- Keep security evidence independent from notification delivery: every observation remains in SecureTrack even when a recipient disables a topic/channel or a gateway is unavailable. Simplified client Administrators can also read and acknowledge the shared inbox through their dedicated notification-policy capability.
- Document the stable extension contract so future notification types register one authorized topic and publish through `kiwe_notification_event` without owning credentials or duplicating channel logic.

## 8.0.0-rc.51 — 2026-09-03

- Make Guest contributions explicitly opt-in under WordPress → Guest. Guest posts and WooCommerce-only product proposals have independent site-owner controls; both are disabled until deliberately enabled, and product controls remain dormant when WooCommerce is unavailable.
- Restrict the Profile DSA application control to ordinary accounts that have verified at least one Key.kiwe factor and have no administrator-area role or capability. Pending, denied and approved Guest status remains visible without reopening the application action.
- Enforce the same feature flags at the REST application boundary and submission boundary, so hidden controls, forged requests and previously approved accounts cannot submit a contribution type the site owner has paused.
- Keep client Administrators subscribed to owner-relevant order and visitor topics through Kiwe's dedicated notification-policy capability even though their simplified workspace deliberately removes WordPress `manage_options`; Shop Managers remain product-only and do not inherit order alerts.

## 8.0.0-rc.50 — 2026-09-03

- Turn the built-in Contributor compatibility role into an application-gated Guest relationship. A partially verified Key.kiwe account can apply from Profile DSA for guest articles and, only when WooCommerce is active, product proposals; Administrator/Super Admin approval is required and the Profile badge reflects pending, denied or Guest state.
- Add an isolated create-once Guest workspace. Guests can submit read-only article drafts or product proposals and see only their own contribution status; native Posts, Media, REST mutation, builder and unrelated wp-admin capabilities remain unavailable. Product proposals never grant order, payout or store-settings access.
- Move role-relevant notification preferences into a first-class WordPress Notifications menu backed by Kiwe's existing preference and delivery services. Unconfigured email, WhatsApp, SMS and app lanes are disabled, and Guest/application/editorial events reuse the same inbox, push and channel dispatchers.
- Surface SecureTrack's existing severity, recipient and flood-control policy in the Notifications center for client Administrators and the Super Admin without creating a second security-alert store. Add executable application, role-injection, REST-bypass, gateway-availability and Profile DSA contracts.

## 8.0.0-rc.49 — 2026-09-03

- Lock Bricks builder and technical settings to the Super Admin under the active ownership policy, including Bricks' cached raw grants. Show effective builder access in Users.
- Use native WordPress Pages for clients: view pages, create titled draft pages and change indexing; no content/layout editing or deletion of existing pages.
- Remove the duplicate page inventory/editor and planned-page repeater from Website plan. Preserve legacy notes; infer current pages from WordPress.
- Synchronize index/noindex with Rank Math's native robots metadata, preserving unrelated directives and the native sitemap/context mirror. Add executable draft/nonce/forged-input/indexing tests and optional Bricks vendor-source proof.

## 8.0.0-rc.48 — 2026-09-03

- Added an explicitly activated single-owner client workspace. The full-access Super Admin is protected from deletion, demotion, competing assignments and client credential edits. Ownership transfer requires the current owner's password, uses an atomic lock and restores previous assignments on persistence failure; native Multisite ownership remains a singleton.
- Added capability, direct-admin-route and API enforcement for simplified client Administrators, read-only Pages, editorial roles and product-only Shop Managers. Rank Math offers owner-configured inline/dashboard/off access, with post-bound SEO writes. Frontend Key, saved items, native media, Bricks forms/query flows and telemetry retain their existing authorization.
- Added the verified User lifecycle without replacing staff roles. Extra role retirement records previous definitions and user assignments; no accounts/posts are deleted by migration.
- Moved Identity, Story, Contact, Brand, Website plan, Services and conditional Store into standalone WordPress menus. Removed Review, retained secure legacy handoff links, scoped form saves to their own native data and removed synchronous site-wide SEO scans from those saves.
- Added executable ownership/rollback, capability/API isolation, independent form saves and standalone-section JavaScript tests. Live deployment and role-session evidence are recorded separately from local test results.

## 8.0.0-rc.47 — 2026-09-03

- Made Design Context's Store step conditional on an active commerce integration, separated Services into an explicit opt-in section, and removed the duplicate Resources picker in favor of the existing bounded, paginated Media Library catalog (all MIME types).
- Replaced the parallel team editor with administrator-controlled WordPress User membership/title fields. Public team context and existing Bricks/WordPress bindings now resolve selected eligible staff directly from user records, preserving old stable selectors. Legacy unlinked notes are retained but no longer published.
- Added staff public-profile self-editing to the existing DSA profile form: biography, website, LinkedIn and Facebook. Selection/title remain administrator-only; account email, phone, passwords, roles, sessions and arbitrary plugin metadata are not part of public team exports.
- Native identity, page visibility and WooCommerce settings now override stale saved Design Context snapshots. Disabled service plans are retained without service-post writes. Public media queries exclude private, draft and password-protected parent records.
- Added executable user-authority, public-data, service opt-in and commerce/non-commerce wizard-navigation regression tests.

## 8.0.0-rc.46 — 2026-09-02

- Made every newly opened DSA panel start at its own top without disturbing the reader's preserved page position, and stopped the active table-of-contents tracker from forcing the Menu sheet down to a centered item.
- Added lightweight current-post category context to the existing Menu payload, so a category navigation item is highlighted while reading one of its posts without adding an extra query on non-post routes.
- Added `aria-current="page"` to the active category or route link while retaining `aria-current="location"` for the active table-of-contents heading.

## 8.0.0-rc.45 — 2026-09-02

- Rebranded the public authentication product from PhoneKey to Key.kiwe across Kiwe administrator and user-facing copy, and changed the default gateway to `https://key.kiwelaunch.com/v1/otp`.
- Added a compatibility migration that upgrades the exact former gateway URL automatically while retaining invisible legacy identifiers only where removing them would break existing WordPress identity, settings, sessions, or encrypted transport continuity.
- Migrated signed gateway requests to `X-Kiwe-Key-*` headers while keeping temporary server-side aliases during the controlled multi-site rollout.
- Paired Kiwe with the new Key.kiwe multi-tenant account model: one owner primary WhatsApp connection is inherited by default, while each website can switch to, replace, remove, or restore a dedicated client connection.

## 8.0.0-rc.44 — 2026-09-02

- Clarified the account lifecycle without inventing a WordPress role: an ordinary PhoneKey signup is a low-friction Subscriber, one verified email or phone makes that account purchase-ready, and only a completed WooCommerce order transitions a Subscriber-only account to Customer.
- Closed direct checkout entry: when the Kiwe identity gate or WooCommerce's own account requirement is active, typing the checkout URL now creates a same-origin checkout intent, opens PhoneKey/Profile, and exposes the Checkout DSA only after the identity boundary is satisfied.
- Closed the Checkout REST contract and draft lane until identity is allowed, preserving classic checkout and Checkout Block server enforcement as the final boundary.
- Deferred every WooCommerce purchase hook until WooCommerce has actually loaded, so editorial/non-commerce sites attach no purchase-gate, order-transition, or checkout-entry hooks.
- Preserved Bricks' native checkout-template authority after reviewing its WooCommerce registration-required path; Kiwe guards entry before Bricks renders and returns to the configured DSA/native checkout journey afterward.

## 8.0.0-rc.43 — 2026-09-02

- Made Subscriber the default PhoneKey signup role on editorial and WooCommerce sites, with a one-time migration from the former automatic Customer default while preserving the administrator's ability to change the signup role afterward.
- Added one-step first signup for an ordinary Subscriber: a new email or phone identity can enter immediately for bookmarks and wishlists, while an existing account still requires proof so identifier knowledge alone can never take over a user.
- Turned bookmark and wishlist clicks into authenticated intents. Logged-out visitors enter the existing PhoneKey Profile sheet, the same-origin intent survives the login redirect in session storage, and the item is written to canonical WordPress user meta only after authentication.
- Added a WooCommerce purchase identity gate: checkout requires a signed-in WordPress account and either a verified email or verified phone, while full email + phone + passkey completion remains a stronger optional Profile state for ordinary customers.
- Enforced the purchase gate in both classic WooCommerce checkout and Checkout Block/Store API order placement, keeping the Profile sheet as guidance rather than the only security boundary.
- Made WooCommerce Customer a purchase lifecycle role: only a Subscriber-only account transitions to Customer after its first classic or Checkout Block order, so purchases never overwrite editorial, store-management, administrator, or custom multi-role access.
- Separated the built-in post type's create capability from edit/publish capability: Editor can update and publish existing stories but cannot create new posts; Author retains native creation and ownership boundaries.
- Restricted Author and Editor wp-admin navigation to the post, media, and own-profile lane, and made every role with editorial admin access enter strict PhoneKey password, recovery, phone, and passkey enrollment.
- Restricted Shop Manager to WooCommerce product viewing, creation, editing, publishing, existing taxonomy assignment, and product-media support routes; deletion, taxonomy management, and every unrelated wp-admin capability, menu, and route are removed while Administrator and Multisite Super Admin remain deliberately unchanged for the later policy batch.
- Added Phone and PhoneKey verification columns to the native WordPress Users list, so contact and security state remain visible where WordPress roles are managed.
- Added release contracts for subscriber defaults, one-step signup safety, saved-intent replay, classic/block checkout enforcement, editorial capability boundaries, strict admin enrollment, and native Users integration.

## 8.0.0-rc.42 — 2026-09-02

- Preserved the reader's exact document position through Sheet close and Kiwe's synthetic history release, while keeping deliberate table-of-contents jumps exempt from the restoration step.
- Made Menu identify the current H1/H2/H3 immediately on open and bring its active table-of-contents entry into view, so opening navigation mid-article exposes the reader's current section.
- Added a real Kiwe > Menu navigation-size control with Compact, Balanced, and Expressive scales; Compact is the lightweight editorial default and is smaller than RC41's fixed scale.
- Restored native AdSense vignette authority for Search and other DSA result links by no longer removing or intercepting the clicked result, with an exact same-origin destination fail-safe after the ad closes.
- Added Latest and Popular sorting pills to Search. Popular reuses SecureTrack's existing page-view table through a decoupled filter, runs only on explicit Popular requests, compares a bounded candidate set, and remains covered by the five-minute Search cache.
- Added release contracts for reading-progress restoration, visible current-section state, configurable Menu scale, AdSense destination continuity, deterministic sort requests, and SecureTrack-backed popularity.

## 8.0.0-rc.41 — 2026-09-02

- Made new-device and ordinary OTP screens identify the server-selected destination with a privacy-safe email or phone hint, so users know where to retrieve the code without exposing the full contact unnecessarily.
- Removed inactive trust claims from PhoneKey and restricted the payment-protection badge to sites with an active commerce capability, keeping editorial publishers free of misleading ecommerce language.
- Reduced the legacy Menu navigation scale for long category lists while preserving Kiwe's responsive type tokens and administrator-authored navigation copy.
- Added lightweight, animation-frame-coalesced table-of-contents tracking that marks the in-view H1/H2/H3 entry with the configured active color and releases its listeners when the Menu sheet is gone.
- Made TOC navigation measure WordPress and theme sticky headers before scrolling, keeping the selected article heading visible instead of hiding it underneath the publisher header.
- Added release contracts for destination-aware OTP copy, editorial trust rails, Menu typography, active heading tracking, sticky-header clearance, and tracking cleanup.

## 8.0.0-rc.40 — 2026-09-02

- Rebuilt the Profile contact area around PhoneKey's canonical factors: email and phone now show their own verified state, missing or unverified contacts can start OTP verification inline, and successful proof continues into the existing recovery-contact and passkey journey.
- Kept WordPress authoritative for account email and user identity: inline email verification accepts only the current confirmed WordPress email, phone conflicts fail closed, and the new authenticated route never creates or merges a user.
- Kept every privileged account behind the existing strict WordPress-password journey rather than allowing an inline factor button to weaken administrator setup policy.
- Exposed the signed-in user's encrypted PhoneKey phone factor through the existing private runtime bridge so Profile does not introduce a second identity store.
- Restored visible Password and Sign out labels beside their icons in Sheet and Screen layouts, with icon-only fallback limited to the dock and genuinely small 360px containers.
- Added release contracts for inline factor ownership, shared OTP issuance, strict privileged routing, contact-state rendering, and responsive action labels.

## 8.0.0-rc.39 — 2026-09-02

- Added a zero-ambiguity migration handoff for WordPress administrators who existed before PhoneKey: an incomplete privileged user redirected from `/wp-admin` now enters the canonical strict PhoneKey journey immediately instead of landing on a Profile badge and appearing to loop.
- Exposed privileged-enrollment state through the existing PhoneKey bridge without duplicating identity storage; the journey still resolves the current WordPress user ID and preserves native WordPress email, password, role, and reset authority.
- Kept email/phone delivery behind password confirmation during this handoff, so opening strict enrollment does not send OTP traffic until the administrator proves the WordPress password.
- Added a release contract for legacy privileged-account migration and direct strict-enrollment routing.

## 8.0.0-rc.38 — 2026-09-02

- Made WordPress the explicit authority for PhoneKey identities, passwords, roles, and capabilities: PhoneKey-created accounts remain ordinary users and can never inherit an administrator-area role from signup settings.
- Closed the subscriber-to-privileged transition gap by destroying active WordPress sessions, PhoneKey trusted devices, IP trust, and prior password assurance whenever privileged role scope changes.
- Required every privileged account to confirm its WordPress password, verify an email or phone recovery factor, bind a phone number, and assert or enroll a passkey before PhoneKey creates an authenticated WordPress session or permits `/wp-admin` access.
- Reused an existing subscriber passkey after promotion instead of creating a duplicate credential, while preserving the non-skippable phone-binding and recovery-verification steps.
- Added a native WordPress set/reset-password lane inside strict PhoneKey, retained core reset and email-confirmation actions, and made password resets revoke remembered trust and require fresh privileged enrollment.
- Coalesced incomplete-enrollment admin guard telemetry into a low-severity five-minute event to prevent repetitive protection notices from becoming another alert or database flood.
- Added lifecycle contracts for role promotion, privileged scope changes, session invalidation, passkey reuse, mandatory phone binding, fail-closed auth cookies, and WordPress password recovery.

## 8.0.0-rc.37 — 2026-09-01

- Made OTP verification server-authoritative: PhoneKey now resolves email versus phone from the active signed flow instead of trusting stale browser state, preventing a successfully delivered WhatsApp code from being submitted to the email-code lane.
- Preserved the correct verification factor across counterpart binding, dual-contact progression, privileged phone binding, and recovery-email transitions by issuing channel-specific flow tokens at every boundary.
- Added a visible server-aligned resend countdown from the first OTP delivery onward, retained the lock through UI busy-state changes, and kept the entered code intact while the timer updates.
- Kept the existing server rate limits as the enforcement layer while removing the client-supplied resend channel, so button manipulation cannot switch factors or bypass backend abuse controls.
- Added release contracts for authoritative verification routing, counterpart target preservation, resend-channel selection, cooldown response coverage, and countdown behavior.

## 8.0.0-rc.36 — 2026-09-01

- Repaired the PhoneKey verification loop by separating current identity proof from complete account security: ordinary users can defer the remaining recovery-contact and passkey work into a stable Partially verified state, while privileged accounts remain non-skippable.
- Made full verification require the configured recovery contacts plus a passkey; Profile now distinguishes Unverified, Partially verified, and Verified and reopens the canonical completion journey from its status badge.
- Joined counterpart binding and passkey enrollment into one progressive in-sheet journey: email-first users are offered phone verification, phone-first users are offered email verification, and verified counterpart completion advances to passkey setup without a second login loop.
- Required fresh factor proof before an existing passkey-less account may enroll a credential, preventing identifier knowledge alone from becoming an enrollment path.
- Kept the PhoneKey close control enabled during requests, made auth-sheet dismissal immediate, and shortened the post-auth refresh delay while preserving the lightweight lazy Surface architecture.
- Added progressive-verification release contracts for partial/full state, strict-role invariants, completion routing, immediate close behavior, and standalone-app compatibility.

## 8.0.0-rc.35 — 2026-09-01

- Decoupled Kiwe REST nonce recovery from the commerce-only cart route, so PhoneKey, Profile, and other mutations on editorial sites no longer replace useful authentication errors with WordPress `rest_no_route` failures.
- Kept ordinary PhoneKey 401/403 verification results authoritative while limiting automatic retries to an expired REST nonce or a genuinely missing route.
- Moved the existing PhoneKey core into Kiwe's early critical boot lane so an already-open verification sheet retains its routes during a slow wider boot or an incomplete manual MU-plugin transfer, without creating a duplicate auth service.
- Normalized PhoneKey REST endpoint slashes and added a release gate for non-commerce nonce recovery, route resilience, and early-core reuse.

## 8.0.0-rc.34 — 2026-09-01

- Made the Menu screen's administrator-authored navigation title own the first real menu-group heading, removing the duplicate hardcoded hero heading and the WordPress menu-name override that exposed “Main Menu”.
- Added signed MU-plugin release delivery to Kiwe Developer with manual checks/installs, administrator-selectable stable or candidate channels, and optional background automatic updates.
- Added Ed25519 release verification, archive and inner-manifest checks, PHP/WordPress compatibility gates, a single-update lock, staged same-filesystem activation, and loader-level rollback for interrupted or failed first boots.
- Added a reproducible signed-release publisher for the canonical Kiwe application feed on app.kiwelaunch.com, keeping start.kiwelaunch.com exclusive to SEAM command and `/ideate` authority, plus release contracts covering menu-copy ownership and updater supply-chain safety.

## 8.0.0-rc.33 — 2026-09-01

- Turned the Profile “Unverified · verify now” state into an accessible action that enters the existing PhoneKey journey with the signed-in account identity, preserving privileged password, verification, recovery-contact, and passkey policy without a duplicate registration lane.
- Made editorial table-of-contents discovery prefer the real article body and its configured heading levels, while treating a single full-page Bricks section as structural instead of suppressing client-authored H2/H3 headings.
- Hardened the Profile password-reset handoff so success is shown only after WordPress accepts the reset email; failed mail acceptance clears the retry lock and returns an actionable error while WordPress/PhoneKey reset synchronization continues to revoke trust and require privileged reenrollment.
- Added release contracts for clickable profile verification, article-body heading discovery, and truthful password-reset mail acceptance.

## 8.0.0-rc.32 — 2026-09-01

- Integrated PhoneKey with WordPress' pending profile-email lifecycle so a requested administrator email resolves to the original strict account instead of silently creating a subscriber; ordinary pending-email collisions now stop safely without registration.
- Preserved same-origin WordPress return destinations through PhoneKey in a signed, short-lived, HttpOnly cookie, allowing profile-email confirmations and other protected admin destinations to resume after authentication without exposing their confirmation URL to JavaScript.
- Synchronized WordPress-native email confirmations and password resets back into PhoneKey factors, remembered devices, recovery challenges, and privileged reenrollment policy.
- Added one-time recovery for stale REST route manifests so a cached Surface refreshes Kiwe runtime data before showing a phone-binding failure.
- Added a release gate for WordPress/PhoneKey identity continuity, duplicate-account prevention, native reset synchronization, and safe login-return handling.

## 8.0.0-rc.31 — 2026-09-01

- Removed remote SecureTrack AI calls from foreground requests: “always” mode now schedules one coalesced priority queue in the background while the regular five-minute queue remains the durable fallback.
- Consolidated three overlapping post-save security hooks into one WordPress `wp_after_insert_post` audit after post, term, and metadata persistence, preserving content-change and status-transition evidence without triple processing.
- Added request-local SecureTrack table-existence memoization to eliminate repeated schema discovery queries while preserving explicit cache resets during install and repair.
- Added an administrator-selectable SecureTrack email policy: high/critical incidents remain the safe default, while yellow informational events can be explicitly enabled and still obey subject coalescing and the hourly mailbox ceiling.

## 8.0.0-rc.30 — 2026-09-01

- Reclassified successfully blocked, rate-limited, and otherwise contained SecureTrack requests as yellow protections unless there is explicit bypass or containment-failure evidence.
- Removed the duplicate generic every-red email path so actionable high/critical alert records remain the single escalation authority.
- Made the existing SecureTrack email switch authoritative over every alert-mail path, coalesced repeated subjects for 15 minutes, and capped security mail at eight messages per hour while preserving the complete local event ledger.
- Clarified the existing SecureTrack setting: email is for high/critical incidents requiring administrator attention; successful protections remain visible in the Protections view without mailbox noise.

## 8.0.0-rc.29 — 2026-09-01

- Made Profile geometry consume the commerce capability directly: editorial sites release the unused commerce column, rebalance identity fields across available wide space, and keep security actions aligned without dead rows.
- Preserved measured compact/narrow behavior, made every Profile field collapse to one column at a 520px Surface container, and kept privileged current-password plus email-verification rows from becoming orphaned half rows.
- Removed the Orders metric from the Kiwe 2027 profile when ecommerce is unavailable, matching the existing commerce-row and recent-orders capability gates.

## 8.0.0-rc.28 — 2026-09-01

- Made Profile commerce rails capability-driven: orders and commerce activity are not rendered when WooCommerce is unavailable, while ecommerce sites retain the existing order experience.
- Added a Surface-wide finite SVG icon contract so host themes cannot expose the browser's oversized intrinsic SVG dimensions.
- Standardized circular dismiss controls on one optically centered close-glyph contract across Search, PhoneKey, AI, and Saved screens.
- Normalized WordPress navigation titles to plain text at the PHP-to-JavaScript boundary so labels such as “Industry & Events” are never double-encoded.
- Added a release gate preserving the existing WordPress-menu and contextual table-of-contents architecture alongside these profile and geometry guarantees.

## 8.0.0-rc.27 — 2026-09-01

- Makes Kiwe's signed PhoneKey adapter resolve its canonical hosted gateway URL by default while still requiring a tenant key and encrypted secret before readiness, removing a fragile per-site URL entry step without weakening provider isolation.

## 8.0.0-rc.26 — 2026-09-01

- Added a native Google Workspace / Gmail SMTP preset using authenticated STARTTLS on `smtp.gmail.com:587`.
- Clarified that Google delivery requires a dedicated app password or an administrator-configured SMTP relay and must never use the normal Google Account password.
- Kept PhoneKey on its existing signed multi-tenant WhatsApp gateway so a new site can be added without pairing or displacing the connected sender.

## 8.0.0-rc.25 — 2026-08-31

- Made the Kiwe-to-AdSense fixed-layer handoff independent of optional navigation transitions, so it remains active on lightweight publisher configurations such as Ascendants.

## 8.0.0-rc.24 — 2026-08-31

- Added a native AdSense handoff for links activated inside a Kiwe Sheet: the original click remains untouched for Auto Ads, then Kiwe relinquishes its fixed layer without navigating browser history.

## 8.0.0-rc.23 — 2026-08-31

- Gave AdSense native navigation authority whenever Google ad containers are present, preventing Kiwe transitions from pre-empting Auto Ads click and vignette decisions.
- Isolated `#google_vignette` and related advertising history from Kiwe's synthetic Sheet history so closing ads cannot reload pages or dismiss a DSA module.

## 8.0.0-rc.22 — 2026-08-31

- Fixed the mobile Sheet backdrop remaining visible and intercepting navigation after close by making hidden overlay, loader, and scrim states authoritative over every theme display rule.
- Stopped Kiwe overlays from filtering or transforming the publisher document, preserving the layout and containing blocks used by AdSense anchor and sticky ads.
- Added explicit AdSense/Google ad boundaries so ad refresh mutations, ad dialogs, and ad clicks never drive Kiwe modal detection, navigation handling, or accessibility observers.
- Added a release gate covering mobile closed-state tap safety and advertising isolation.

## 8.0.0-rc.21 — 2026-08-31

- Made editorial Search paint its initial news stories from the existing page bootstrap, eliminating the empty-query REST request and giving readers useful results immediately.
- Removed per-request cache busting and added safe anonymous editorial response caching so repeated live searches can reuse browser and edge work without exposing commerce or authenticated results.
- Removed the duplicate frontend token catalogue while preserving both runtime aliases, reducing Kiwe's inline bootstrap without breaking the public API.
- Added release contracts preventing cache-busting search requests and duplicate token localization from returning.

## 8.0.0-rc.20 — 2026-08-31

- Fixed the live Search REST route disappearing when context-aware preselection was disabled; endpoint availability now follows the Surface master setting, while context awareness only selects the initial scope.
- Added capability-aware Search copy so news/editorial sites never inherit WooCommerce product wording, including migration-safe normalization of previously saved default copy.
- Added release contracts covering endpoint registration, default-result hydration, and non-commerce Search copy.

## 8.0.0-rc.19 — 2026-08-31

- Made the private Break Glass route fail open to the normal WordPress credential form when its alert-rate counter is unavailable or exhausted; the secret route never authenticates by itself.
- Retained complete recovery-access event logging while converting the old denial budget into duplicate critical-alert coalescing.

## 8.0.0-rc.18 — 2026-08-31

- Prevented the private SecureTrack Break Glass route from rate-limiting an already valid IP-and-browser-bound recovery window.
- Reset the stale recovery-entry limiter namespace and raised its bounded allowance so normal browser retries cannot lock the emergency door while high-entropy slug protection and critical access alerts remain intact.

## 8.0.0-rc.17 — 2026-08-31

- Made Kiwe > Security > Authentication the recovery-safe enable point for the existing canonical `phonekey.enabled` setting when PhoneKey is disabled.
- Kept WordPress login replacement and admin access protection staged off during enablement so administrators can validate PhoneKey before enforcing it.

## 8.0.0-rc.16 — 2026-08-31

- Reused PhoneKey's existing verification timing, email-or-phone mode, and Kiwe Dock admin-bar setting instead of adding parallel switches.
- Kept only the independently staged WordPress login and admin access gates, while preserving already-authenticated privileged sessions for recovery-safe enrollment.
- Added explicit Bricks Name/Value guidance for every live Kiwe capability attribute in Kiwe > Developer, including Profile and Search header icon examples.

## 8.0.0-rc.15 — 2026-08-31

- Added the PhoneKey strict authentication policy: privileged accounts confirm their existing WordPress password, verify email or phone, bind a phone, and enroll a passkey before WordPress administration is available.
- Added fail-safe new-device recovery that verifies a channel before enrolling another passkey, and immediate SecureTrack IP trust only after a privileged strict flow completes.
- Replaced unlimited verify-later behavior with one grace login for a newly created ordinary subscriber; the next sign-in requires verification.
- Added the one-field optional recovery-contact journey inside the Profile sheet, including proof-before-linking and non-destructive aliasing for ordinary duplicate accounts while privileged accounts require manual review.
- Added break-glass-aware `wp-login.php` replacement, `/wp-admin` protection, frontend admin-bar hiding, direct Profile-sheet login routing, and dock-independent Profile/Search header triggers.
- Consolidated authentication policy under Kiwe Auth and disabled the duplicate legacy PhoneKey settings form inside SecureTrack.
- Kept interactive WordPress, REST, AJAX, and admin traffic outside the early generic rate limiter while retaining XML-RPC protection.

## 8.0.0-rc.8 — 2026-08-29

- Replaced the multi-form Staging Seed operator surface with one guided Connect → Review changes → Import → Accept or roll back flow.
- Removed the redundant standalone preflight credential form; connecting now authenticates, preflights, pulls, verifies and calculates changes in one action without storing the Application Password.
- Made an active imported site show only its review, rollback and acceptance actions while package, preflight and closed-ledger internals remain in advanced history.
- Detects a separate test baseline before offering import and links directly to its controls with its label and capture time; direct import errors now provide the same precise route.

## 8.0.0-rc.7 — 2026-08-29

- Corrected staging revision authority so menu hashing excludes the SiteGraph response envelope's per-request `generatedAt` timestamp.
- A source that remains unchanged now produces the same opening and closing revision, while genuine content, menu, Design Context or page-authority changes still fail the transfer safely.
- Added a release regression gate preventing volatile SiteGraph envelopes from re-entering staging package revision hashes.

## 8.0.0-rc.6 — 2026-08-29

- Made source page authority and clean reconciliation explicit SiteGraph capabilities that fail preflight before any incomplete package can be saved.
- Replaced ambiguous legacy package rows with a v2 verified-package ledger that identifies the source Kiwe version and visibly proves whether clean reconciliation is ready.
- Added per-request cache busting and no-cache request headers to staging manifest/resource pulls so hosting caches cannot replay an older exporter contract.
- Automatically retired obsolete pre-authority package files and removed their reconciliation actions; importing continues to require the existing rollback boundary.

## 8.0.0-rc.5 — 2026-08-29

- Added opt-in, rollback-safe clean reconciliation for staging public pages/posts and WooCommerce products so historical compiler-test records cannot contaminate a verified source mirror.
- Added source authority for the WordPress front/posts pages and WooCommerce Shop, Cart, Checkout and My Account assignments, with destination ID remapping after import.
- Dry runs now report unmatched target content and product removal candidates before the explicit staging import confirmation.

## 8.0.0-rc.4 — 2026-08-29

- Added the controlled SiteGraph Staging Seed import lane, gated by a destination-bound verified package, a fresh blocker-free dry run, exact revision confirmation and an automatic private target baseline.
- Added crash-resilient per-object mutation ledgers plus rollback/accept controls for public content, referenced media, menus, Design Context and simple, variable, grouped and external WooCommerce products.
- Kept users, customers, orders, coupons, credentials, messages, payment state, webhooks and protected download-file URLs outside the transfer boundary; webhook delivery is suppressed while staging mutates.

## 8.0.0-rc.3 — 2026-08-29

- Added the second SiteGraph Staging Seed gate: a complete bounded server-to-server pull into a destination-bound, HMAC-verified package outside the public web root.
- Rechecks the source manifest after the final resource page and fails closed if production changed during transfer.
- Added deterministic create/update/reuse/conflict dry-run mapping for terms, referenced media, public content, WooCommerce products and menus, with no content mutation or credential persistence.

## 8.0.0-rc.2 — 2026-08-29

- Added the SiteGraph Staging Seed preflight: an administrator-authenticated, server-to-server manifest and paged resource contract for published business content, WooCommerce catalog/variation facts, media, menus, public CPTs/taxonomies and approved Design Context.
- Kept SiteGraph read-only and fail-closed: the export categorically excludes users, customers, orders, credentials, payment data, sessions, webhooks, provider settings, logs and downloadable-file URLs.
- Added a target-side HTTPS preflight using a temporary WordPress Application Password that Kiwe never stores, plus a credential-free audit ledger and explicit baseline/import/rollback gates.
- Did not add content import in this release rung; mutation remains reserved for the next Controlled Executor batch after live source-manifest proof.

## 8.0.0-rc.1 — 2026-08-25

- Replaced the historical SeamFlow command graph with six strict SEAM commands and one compiler authority.
- Made SiteGraph with embedded Design Context an adaptive input instead of a command; `/ideate` now discovers new-build, redesign and existing-source enhancement lanes and selects a safe available SiteGraph transport.
- Defined `/convert /bricks` as browser-AI binding preparation only: dynamic tags plus query loops by default, or one lane through `/dynamictags` or `/queryloop`; only the `seam.kiwe` application emits Bricks JSON.
- Made Framework an explicit `seam.kiwe` compilation option.
- Reduced the external AI API to scoped SiteGraph reads, deterministic validators and dry-run planning; removed remote mutation, studio and duplicate compiler routes.
- Consolidated WordPress administration into seven operator-facing sections while retaining specialist tools behind those hubs.
- Replaced accumulated settings compatibility migrations with one clean RC schema; fresh installations enable only read-only SiteGraph, existing explicit choices remain intact, and missing capabilities stay disabled.
- Rebuilt the public start registry without historical contracts and retained executable Bricks, bindings, Framework, theme-style and accessibility validators.

## 7.27

- Unified public SiteGraph and Design Context into one `kiwe.site-graph.v1` handoff for onboarding, browser AI, SEAM and connected tools.
- Removed the separate Design Context export, REST route, WordPress ability, MCP tool and command alias so one packet owns target-site evidence.
- Updated `/ideate` to consume the unified SiteGraph packet and regenerated the canonical SeamFlow 7.29 command registry.

## 7.26

- Added the client-first SiteGraph design-context and onboarding connections that were completed between the PhoneKey 7.25 release and the unified 7.27 handoff.

## 7.25

- Promoted PhoneKey from OTP-only transport to Kiwe's bounded, signed WhatsApp channel for opted-in campaigns, saved-cart recovery, WooCommerce order status, and private owner events.
- Added per-user topic/channel consent enforcement, verified contact resolution, independent gateway tenant/recipient limits, and email fallback only when the same recipient also opted into email.
- Added WooCommerce order-status notifications, PhoneKey-first abandoned-cart automation without duplicate channel sends, and owner delivery for orders, comments, live visitors, and visitor summaries.
- Added encrypted-at-rest RC capture for explicitly consented outbound notification text while preserving permanent OTP redaction, recipient hashing/masking, capped retention, and the protected operator timeline.
- Unified notification readiness in Kiwe admin, retained generic WhatsApp webhooks only as a legacy fallback, and kept fresh installations fail-closed with SiteGraph as the sole enabled capability.
- Added an explicit Email + phone two-field Kiwe Auth mode with sequential email and WhatsApp/SMS verification, restored true phone-first signup for the existing Phone-only and Email-or-phone modes, and corrected post-verification routing for returning passkey users.

## 7.24

- Added opt-in RC PhoneKey observability with a bounded single-file timeline, AES-256-GCM encryption for consented inbound test text, hashed recipients, delivery receipts, and strict non-retention of OTP bodies.
- Added signed WordPress-to-PhoneKey outcome reporting so the central RC view distinguishes WhatsApp unavailability from email-fallback acceptance or failure without receiving the OTP.
- Added Hostinger Email and Titan SMTP presets, encrypted credential reuse, a tested fallback-readiness diagnostic, and an explicit PhoneKey warning until Kiwe Email passes a live delivery test.
- Kept public-mode privacy as the target default: RC history is configurable, time/event capped, protected, and can disable inbound content independently.

## 7.23

- Added the Kiwe PhoneKey WhatsApp Gateway RC1: one low-memory WhatsApp session, no chat/history persistence, strict site/tenant allowlists, signed fresh requests, replay protection, idempotency, bounded rate limits, and no OTP or full-phone logging.
- Replaced PhoneKey's unauthenticated success-assuming WhatsApp webhook path with an encrypted tenant secret, exact-body HMAC, nonces, timestamps, redirect refusal, strict 2xx/result validation, and an immediate same-code email fallback whenever WhatsApp is unavailable, rejected, or times out.
- Added an isolated shared-hosting profile for current client-only use and a parallel pinned VPS profile using Evolution API 2.3.7, PostgreSQL 15, and Redis 7 without exposing Evolution's global management API publicly.
- Added CI contracts and behavioral tests for valid delivery, invalid signatures, stale/replayed requests, unapproved site origins, resource boundaries, and deterministic email-fallback signals.
- Provisioned `phonekey.kiwelaunch.com` as an independent Node.js service so PhoneKey transport load cannot share a PHP/WordPress request lifecycle or overwrite an active website.

## 7.22

- Made bare `/ideate` automatically recognize attached `kiwe.sitegraph-design-context.v1` and `kiwe.seam-design-context.v1` files, without requiring users to restate SiteGraph command tokens.
- Added an explicit three-layer ideation authority model: owner facts stay locked, owner preferences stay preserved, and layout/art direction remain AI-writable only for the current draft.
- Reduced Design-Context-led ideation to missing project relationship, reuse-versus-inspiration references, and material creative gaps; answered identity, audience, brand, commerce, SEO and content-plan questions may not be repeated.
- Embedded a read-only `kiwe.ideation-context.v1` contract in future Design Context exports so browser AIs can understand the attachment without a long prompt.
- Removed stale Framework-neutral-versus-Seam-ready choices from `/ideate`; creative output is always Framework-neutral and Seam Framework remains a later explicit migration.

## 7.21

- Expanded the live SEAM Appsite vocabulary with canonical `data-kiwe-contact` and `data-kiwe-social` actions for phone, email, WhatsApp, directions, and public business profiles.
- Added Bricks-native URL tags for phone, email, WhatsApp, and directions plus native Icon, Button, and Text Link controls backed by the approved Kiwe Design Context.
- Kept native Bricks Map authority: map elements compose their address from Kiwe store-address dynamic tags instead of receiving an iframe or competing JavaScript runtime.
- Added safe frontend resolution with enumerated actions, missing-destination fail-closed behavior, bounded WhatsApp starter messages, and server-owned public destinations.
- Added deterministic SEAM compiler inference for existing telephone, email, WhatsApp, map/directions, and recognized social links, plus no-loss Bricks conversion validation.
- Clarified that business social profiles are stored once in DSA Links/Design Context; visitor Profile remains account authority and does not duplicate store identity.

## 7.20

- Replaced the eight always-visible planned-page inputs with a progressive one-row repeater that supports up to 20 clean, removable page intentions.
- Added bounded nontechnical SEO evidence for legal name, founding year, primary website goal, likely customer search intent and verifiable proof points without meta-keyword stuffing or invented claims.
- Added the hash-bound `kiwe.design-context-enhancement.v1` proposal/import lane: SiteGraph exports its locked/writable contract, Kiwe > Framework validates and approves it, and stale or owner-authority-violating files fail closed.
- Kept owner evidence in a separate immutable layer. Approved AI wording/design suggestions and missing semantic colors resolve for SiteGraph, native SEO, Bricks and WordPress 7 bindings without rewriting owner data or silently enabling Seam Framework.
- Blocked Framework profile imports that conflict with owner-selected semantic colors, while permitting explicit nested Framework opt-in from a validated enhancement artifact.
- Connected completed onboarding SEO readiness to the DSA Links score only as a labelled fallback; a manually configured Site Score remains authoritative.
- Added canonical `/create /designcontextenhancement` command routing and synchronized Kiwe, SeamFlow and generated SEAM Compiler contracts to 7.20.

## 7.19

- Refined Owner Onboarding after the first Mishtanna live export: optional mood can be cleared, save/validation returns to the relevant step with visible progress, and saved journeys remain on the review screen.
- Expanded native owner context with inverse logo, WhatsApp phone reuse, Facebook/Instagram/X/YouTube/Pinterest/LinkedIn URLs, and corresponding SiteGraph, Bricks and WordPress binding surfaces.
- Aligned selectable colors to the real SEAM anchors (`color-brand`, `color-accent`, `color-hero`, `color-neutral`, and `color-surface`); technical contrast, state, border, raised/sunken and dark-mode colors remain derived rather than owner-engineered.
- Added WooCommerce-native selling/shipping country coverage, currency position/decimals and measurement units while preserving WooCommerce authority for products, rates, zones and checkout behavior.
- Separated brand story/audience from SEO metadata authority. Only the dedicated homepage search description may populate homepage meta/schema description when no recognized SEO suite is active.

## 7.18

- Added the seven-step Kiwe Owner Onboarding journey for native WordPress identity, public contact, SEO foundations, nontechnical brand preferences, page search roles and WooCommerce-aware store planning.
- Added secure seven-day, account-bound onboarding invitations deliverable through WordPress email, configured Kiwe SMS/WhatsApp channels, or manual copy.
- Added separate SEO-strength and SEAM Design Context readiness scores, native WordPress sitemap/noindex handling for secondary utility pages, and conflict-aware homepage metadata/schema output.
- Added `kiwe.seam-design-context.v1` to SiteGraph design-context exports while keeping SEAM Framework strictly opt-in and operational/private data redacted from anonymous reads.
- Added onboarding release contracts covering required fields, native authority ownership, invitation security, SEO-plugin coexistence, SiteGraph safety and the no-page/no-product/no-shipping-zone mutation boundary.

## 7.17

- Expanded SiteGraph design context from standard posts/pages/products into the full bounded public data model: public custom post types, all public taxonomies, safe custom-field contracts, bounded published values and safe term metadata.
- Added explicit public Kiwe business identity and contact data while continuing to exclude WordPress administrator email, credentials, drafts, orders, visitors, payment data, filesystem paths and arbitrary protected metadata.
- Added WooCommerce grouped/bundled product relationships, cross-sells, upsells, price facts, Kiwe linked offers/discounts and configured bestseller taxonomy evidence without transferring money or cart authority away from WooCommerce.
- Extended file exports, task capsules, OpenAPI, WordPress Abilities and command guidance with independent custom-content and taxonomy budgets plus contract gates for the expanded context.

## 7.16

- Added `kiwe.sitegraph-design-context.v1`, a public-only, read-only design evidence packet covering site identity/logo, menus, products, galleries/attributes, searchable media metadata, public content and target builder capabilities.
- Added downloadable browser-AI export, bounded public and task-capsule REST routes, MCP and WordPress Abilities surfaces, without credentials, private commerce/customer data, filesystem paths or mutation authority.
- Added canonical `/usesitegraph /for /designcontext` and file-only `/usesitegraph /for /designcontext /nonai` command contracts while keeping design context framework-neutral and separate from Bricks binding/conversion phases.
- Added stable raw-source media/dynamic markers, request/row/resource/rate budgets, package drift gates and release proof for the complete design-context lane.

## 7.15

- Added a reduced task-capsule-only OpenAPI contract so ordinary browser-AI, IDE and conversion clients cannot even discover staging, publishing, runtime or mutation tools.
- Added a public secret-free adapter catalog and included OpenAPI, generic HTTP, MCP, Claude, Cursor and maintained Chrome-extension setup descriptors in each downloaded SiteGraph connection.
- Added a local stdio MCP bridge that accepts only short-lived `kiwe_task_*` capsules, requires HTTPS outside localhost, refuses redirects, caps response/time budgets and exposes only read/convert/validate tools.
- Added adapter/runtime drift gates proving that every client remains subordinate to Kiwe's one task-capsule authority and cannot silently gain permanent-key or mutation capability.

## 7.14

- Added vendor-neutral OpenAPI 3.1 and client-manifest discovery routes for ChatGPT-compatible actions, Claude/Cursor adapters, MCP clients, IDEs and standards-based HTTP tools.
- Added downloadable SiteGraph client connection packages containing short-lived, hash-only task capsules with expiry, request, row, field, resource and sample budgets.
- Enforced a hard public-data/read-convert-validate boundary for task capsules; staging, themes, publishing, runtime execution and controlled mutation remain permanent-key-only capabilities.
- Added per-origin authentication throttling and per-credential/per-scope rate limiting across the complete Kiwe AI REST surface.
- Clarified in Kiwe > SiteGraph that `/wp-json/dsa/v1/ai` is an API namespace rather than a webpage, added active capsule usage/revocation diagnostics, and documented safe secret handling.
- Added runtime and release contracts for capsule hashing, revocation, expiry, request budgets, data-policy enforcement, OpenAPI path conversion, authority annotations and documentation drift.

## 7.13

- Added Kiwe > SiteGraph as the single admin control plane for graph export, content-free compiler pairing, binding validation, and trusted apply staging; SiteGraph actions now return to that workspace.
- Added a shared, stateless Kiwe AI broker with isolated Studio, SiteGraph, SecureTrack, and Bricks service profiles, per-service capabilities, data boundaries, prompt budgets, rate limits, output validation, correlation IDs, and metadata-only audit records.
- Connected WordPress 7's provider-agnostic AI Client through its official server-side prompt API, allowing WordPress Settings > Connectors to own provider credentials. Kiwe's encrypted provider transport remains a compatibility fallback.
- Removed SecureTrack's duplicated AI credential and direct cloud-provider request path. SecureTrack now submits only hashed/redacted security packets through its broker profile and retains deterministic local enforcement authority.
- Added an extension hook and Plugin broker accessor so approved plugins can register least-privilege AI profiles and request bounded results without reading the configured provider secret.
- Added mandatory release contracts proving SiteGraph relocation, request isolation, credential boundaries, WordPress 7 routing, SecureTrack broker use, and absence of direct SecureTrack provider calls.

## 7.12

- Added Kiwe > Database & Cache as a dedicated evidence-first workspace and moved persistence, residue, inode, runtime-recovery, and cache controls out of the Developer workflow.
- Added whole-site database inventory with exact WordPress Core and Kiwe ownership, strong WooCommerce-prefix evidence, active/inactive plugin-slug heuristics, unknown-owner protection, table sizes, autoload budget reporting, and read-only cleanup candidates.
- Added layered cache purging for Kiwe runtime data, expired WordPress transients, persistent object cache, and registered page-cache adapters. Every result reports completed, skipped, and failed layers instead of claiming an unsupported purge.
- Restricted native WordPress cache layers to all-device scope. Desktop/tablet/mobile choices activate only when an evidence-backed adapter proves it has a corresponding device namespace.
- Added a Kiwe Cache admin-toolbar entry and bound Kiwe asset plus service-worker cache generations to the runtime epoch so an all-device Kiwe purge produces real cache-busting URLs and cache names.
- Added high-impact object-cache confirmation, shared-host warm-up warnings, and mandatory database/cache release contracts.

## 7.11

- Added a read-only Kiwe persistence and inode-residue inventory under Kiwe > Developer, covering current and unknown legacy Kiwe/SecureTrack/PhoneKey tables, option and meta footprints, cron events, unexpected canonical-package files, and possible old top-level MU-plugin copies.
- Added a conservative maintenance action for expired Kiwe-family transients, expired operational rows, and cron events owned by disabled features. Content, orders, users, consent, logs, and active PhoneKey credentials/factors remain outside this cleanup boundary.
- Added separately confirmed removal for only listed unknown legacy tables and manifest-proven unexpected package files; possible old top-level copies remain report-only because filename similarity is not sufficient ownership proof.
- Corrected fresh-install lifecycle registration so disabled PhoneKey, push, preferences, analytics, abandoned-cart, commerce, surface, and Bricks features do not silently install storage or runtime hooks. The SiteGraph security rate-limit table remains the single bounded persistence dependency of the default read-only SiteGraph lane.
- Changed Developer reset to the SiteGraph-only safe baseline and added mandatory persistence-maintenance and fresh/existing-install release contracts.

## 7.10

- Added a fail-closed fresh-install profile: every optional Kiwe runtime capability starts disabled while the read-only SiteGraph remains available for browser-AI and export workflows.
- Preserved existing installations by applying the profile only when Kiwe has never stored its primary settings option; upgrades keep their configured and historical fallback behavior.
- Added release coverage proving the dock, AppShell, SecureTrack, PWA, commerce, communications, tracking, metrics, schema, tokens, Bricks enhancements, and all other boolean settings cannot activate on a fresh installation.

## 7.09

- Corrected clean-run template isolation to use Bricks 2.3.10's actual `bricks/database/bricks_get_all_templates_by_type_args` query hook. The previous similarly named hook was never called, so legacy default headers and footers could still win even when a newly imported product template was active.
- Kept the fix project-neutral and query-only: every pre-run header, footer, product, archive, popup, and other Bricks template remains published and unchanged, while only templates imported inside the acceptance window can resolve until exact restoration.
- Updated the deterministic isolation regression and synchronized the MU loader, package entry, SeamFlow contract, generated token catalog, and release proof to 7.09.

## 7.08

- Extended Clean Conversion Test Run from global-style isolation to Bricks template-resolution isolation. Every published template that existed before the snapshot remains published and editable but is excluded from Bricks' active-template query for the duration of the run, preventing an older project's header, footer, product, archive, or default condition from contaminating the current conversion.
- Kept the isolation query-only and hash-verified: no template status, content, condition, product, order, user, or media record is changed, and restoring the snapshot immediately returns the exact pre-test resolution state.
- Added a deterministic release test for template snapshot, exclusion merging, cache invalidation, and exact restoration; synchronized SeamFlow, generated contracts, package proof, and release metadata to 7.08.

## 7.07

- Added a hash-verified, reversible Clean Conversion Test Run to Kiwe Developer with isolated Raw, Woo native, and Woo native + Kiwe profiles. It snapshots and exactly restores Bricks classes, variables, palettes, theme styles, the element manager, and Kiwe settings without deleting content or commerce data.
- Extended the content-free SiteGraph calibration contract with disabled Bricks element names, allowing SEAM Compiler to report target capability blockers instead of misdiagnosing missing WooCommerce output as a CSS conversion defect.
- Woo test profiles temporarily activate the native Bricks commerce elements needed by product, archive, cart, checkout, and account templates while preserving all pre-test element-manager permissions and state for restoration.
- Synchronized the MU loader, package entry, command contract version, and package manifest for folder-based Hostinger deployment.

## 7.06

- Added a Framework-free Bricks accessibility lane that fills only missing native `dark` values in existing non-Kiwe Color Manager palettes. It preserves palette identity and order, every light value, every explicit designer dark value, and all variables, classes, and Theme Styles.
- Added an independent pre-write backup and an exact generated/preserved/skipped report. Legacy colors that Bricks has not converted to its current `light`/`dark` model are skipped instead of being rewritten ambiguously.
- Renamed the existing dark-palette action to identify it explicitly as the Framework lane, preventing a plain Bricks project from accidentally installing Kiwe palette data.

## 7.05

- Made `/accessibility` an independent current-artifact command for raw `/ideate` HTML/CSS/JS, framework-neutral Bricks output, and Seam Framework packages. Automated evidence scores now exclude named manual checks and never claim WCAG conformance.
- Added adaptive brand-aware Bricks dark palettes with tiered tinted surfaces and measured foreground contrast. Explicit project dark values remain authoritative.
- Added Kiwe > Framework actions to generate/push dark palettes, import the standalone compiler palette without installing Seam Framework, and explicitly enable the Kiwe dock for light/dark preview while Raw Convert Test Mode remains active.
- Kept visual-difference testing isolated by leaving the dock-preview override off by default and warning designers to disable it before clean captures.
- Bound accessibility-enhanced template variables to Bricks' native dark-mode root state so source-scoped variables cannot shadow the installed light/dark palette.

## 7.04

- Aligned SeamFlow browser-AI fallback with SEAM Compiler 0.13.0: hosted, official local, and Kiwe REST routes share one fail-closed authority contract; browser AI may never synthesize production Bricks JSON, converted-project Framework Profiles, measured accessibility ratios, or PASS proof.
- Updated the plugin authority bridge to the Munaf-owned public compiler and removed its generic accessibility-plan fabrication path. Accessibility creation now requires real project evidence and executable validation.
- Restricted `/create /frameworkprofile` to explicit blank-foundation work; converted projects use the one-pass deterministic `/convert /bricks /seamframework` path so raw rendered evidence is not lost.

All notable pre-1.0 release-candidate changes are recorded here. Architectural history remains in `docs/DSA-ARCHITECTURE.md`.

## Unreleased

- Forward one verified PDF attachment through compatible managed Key SMTP.

- Added an explicit Raw Convert Test Mode in Kiwe Developer that suppresses public AppShell assets and Surface markup while leaving WordPress and native Bricks page content active for uncontaminated source-to-output visual acceptance.
- Kept the mode independent from diagnostic logging so a test site can isolate conversion output without enabling frontend debug data or console traces.

## 7.03 - 2026-08-13

- Aligned Kiwe with SEAM Compiler 0.12.0: raw conversion remains self-contained and Framework-neutral, while `/seamframework` emits one project-wide profile, stable Bricks class IDs, dependent templates, and executable audit proof.
- Added the deterministic Framework package validator used by `/audit /seamframework`. It fails unless package integration is 100%, raw structure/content parity passes, references resolve, no variable fallback is present, and Theme Style, project classes, and elements have single style ownership.
- Updated Kiwe Framework import/push to preserve compiler-issued project-class IDs so dependent Bricks templates bind to the exact classes installed in Bricks Style Manager.
- Deferred accessibility from this release gate; it remains a separate later phase.

## 7.01 - 2026-08-12

- Added `/ideate` as a first-class adaptive Start-link workflow: it collects project identity, site type, audience, goal, logo/brand evidence, art direction, homepage content, and constraints before generating one HTML/CSS/JS homepage.
- Added a final explicit framework choice. Framework-neutral output remains free of Seam/Kiwe metadata; Seam-ready output adds only headless semantic context, exact universal/project tokens, and Geometry Engine fluid fallback without influencing the creative visual thesis.
- Added normal conversational refinement after the initial draft plus matching CLI, MCP, machine-manifest, and Kiwe Companion routes.

## 7.00 - 2026-08-09

- Made compiler-batch ownership evidence-based after live 6.99 inventory proved that ordinary five-letter Seam utility segments such as `seam-align-*` can resemble generated hashes. A namespace is now registered only through explicit compiler class metadata or class-ID references from an active Bricks template tagged `SEAM Compiler`; name shape alone can never authorize deletion or exclude Framework ownership.

## 6.99 - 2026-08-09

- Added a reference-aware Bricks compiler batch manager to Kiwe Developer: it inventories exact hashed `seam-xxxxx-` namespaces, backs up the active/trash registries, preserves the selected current batch, protects classes referenced by live Bricks content, moves only unused older classes to Bricks trash, and queues native Bricks CSS regeneration.
- Separated compiler-template ownership from Kiwe Framework ownership so Framework push/clear operations can no longer delete isolated converter classes merely because their names begin with `seam-`.

- Added `tools/release/verify-green-baseline.cjs` as the canonical local and CI source gate, including package integrity, Seam/token audits, positive and negative fixtures, toolkit/connector contracts, RC contracts, and JavaScript syntax.
- Made the SeamFlow source contract derive the active package version instead of pinning an obsolete release number, preventing routine version changes from creating false failures.
- Taught the runtime token-purity audit that the combined Kiwe/legacy dark-theme selector is a legitimate token authority while keeping component-level literals fail-closed.
- Added the M1 SEAM Compiler foundation with six strict versioned contracts, dependency-free validation, generated TypeScript/PHP declarations, and a generated 108-token catalog tied to Kiwe's canonical token service.
- Added deterministic Capture IR to Page/Behavior/Asset IR compilation, a Bricks 2.3.10 capability profile extracted from the supplied source, capability-proven native Bricks serialization, AppSite package output, a valid SEAM Framework Profile, and Page Geometry evidence.
- Quarantined the former browser converter as a legacy scaffold and made AI-direct Bricks JSON an explicit unsupported path; supported output can only serialize from a validated `seam.bricks-plan.v1` with provenance.
- Added two unrelated compiler fixtures plus the supplied National Chikki homepage as a hash-tracked golden source pending the M2 rendered capture engine.

## 6.98 - 2026-08-01

- Clarified that `/audit /frameworkprofile` is not an alias of `/audit /brickstheme`; Framework profile `bricks_theme_style` global slots are valid and must not be stripped down to only `enabled`, `id`, and `label`.
- Tightened `/audit /bricksconversion` so both conversion envelopes and direct native Bricks template exports fail when Bricks-native settings or Kiwe-owned global classes contain untokenized literal design lengths such as raw `28px`, `2rem`, or fixed grid/flex measurements. Framework profiles provide the design tokens, but they do not magically rewrite hardcoded Bricks JSON after conversion.
- Synced the native Bricks token-purity rule through the browser-AI workflow/context files, toolkit validator, WordPress REST validator, Bricks AI context, and Companion review cards so `/audit` and `/fix /bricksconversion` can identify the real grid/flex/token problem without spoon-fed symptoms.
- Rejected no-op clamp wrappers such as `clamp(22px, 22px, 22px)` in `/audit /bricksconversion`; these are disguised literals, not real Seam/Geometry tokenization. Browser/IDE AIs must use existing universal tokens, declared project tokens, or real fluid clamps with distinct min/preferred/max behavior.

## 6.88 - 2026-08-01

- Added a cross-phase route fallback ladder: if Plugin REST or Companion cannot be reached, tool-capable AIs must fall back to the official Git/Node compiler or validator for the current phase before returning `WARN/UNVERIFIED`.
- Applied the fallback law to Framework Profile, Bricks conversion, Accessibility, and every other validator-backed phase, not only `/rebuild /seamframework`.
- Synced the rule through Start, machine entry, command manifest, planner output, and smoke tests so browser AI cannot treat REST failure as a final blocker when `validate-framework-profile.cjs`, `validate-bricks-conversion.cjs`, or `validate-accessibility.cjs` can run.

## 6.87 - 2026-08-01

- Made the no-command SeamFlow startup smarter for non-technical users: raw HTML/CSS/JS drafts now recommend `/execute /stepbystep /audit /fix /eachstep /report` as the safest default instead of the low-level `/rebuild /seamframework` phase.
- Clarified that `/rebuild /seamframework` is the first internal phase of the guided command, so browser AI can start the full audited SeamFlow path without making the human choose lanes manually.
- Synced the raw-draft default through `KIWE-START.md`, `entry.json`, the command manifest, the local planner, and smoke tests.

## 6.86 - 2026-08-01

- Tightened the SeamFlow first interaction so browser/IDE AIs classify supplied artifacts, recommend the next command, then present route choices: Browser/raw, Git/Node, Plugin REST, or Plugin REST + Companion.
- Added explicit API-key prompting rules for Plugin REST and Companion routes, including where to create a Kiwe AI key and which scopes are accepted.
- Synced the route-choice prompt through `KIWE-START.md`, `entry.json`, command manifest, and local SeamFlow planner tests while keeping `/list` as the final compact-command hint.

## 6.85 - 2026-08-01

- Added plugin-hosted SeamFlow REST routes under `/wp-json/dsa/v1/ai/seamflow/*` for deterministic artifact classification, Seam rebuild, Framework profile generation, Bricks conversion handoff, accessibility plan/audit, and step/full-flow orchestration.
- Added the `seamflow` AI key scope, with `studio_ai`, `bricks_ai`, and `all` accepted for broader AI workflows.
- Updated `KIWE-START.md`, `entry.json`, and the command manifest so browser/IDE AIs can prefer the plugin validator routes when `KIWE_REST_BASE` and `KIWE_AI_KEY` are supplied, avoiding manual-only PASS claims when local validators are unavailable.
- Regenerated the MU-plugin package manifest for the folder-based Hostinger upload path.

## 6.54 - 2026-07-28

- Tightened `/audit /frameworkprofile` and `/fix /frameworkprofile` so browser/IDE AIs no longer need a spoon-fed list of missing live variables.
- Added deterministic core token coverage checks for Framework profiles: brand/accent/surface/text/border/font/type/spacing/radius/shadow tokens must be covered through official Kiwe universal token overrides or mapped Bricks theme-style slots.
- Updated Kiwe Companion review to return the same `missing_core_token_coverage` errors as the local toolkit when a Framework profile would import but leave Bricks/Seam variables incomplete after push.

## 6.51 - 2026-07-27

- Made Kiwe Framework profile imports self-contained for Bricks: `settings.tokens.bricks_theme_style` now auto-enables the Bricks theme-style lane when a profile carries global style metadata, derives a safe id/label from the profile when missing, and normalizes safe global style slots back into official Kiwe universal token overrides.
- Updated both Kiwe > Framework admin pushes and AI staging executor pushes to use Bricks global-variable helpers when available and explicitly regenerate Bricks theme-style CSS after writing `bricks_theme_styles`.
- Tightened `/create /frameworkprofile`, `/audit /frameworkprofile`, and generic output audit contracts so browser/IDE AIs must produce a complete Bricks foundation profile instead of a partial style blob that imports but does not create the expected Bricks Theme Style.

## 6.50 - 2026-07-27

- Split the browser-AI command flow so `/create /frameworkprofile` produces the single Kiwe > Framework import/push artifact, `framework/kiwe-framework-profile.json`, while `/create /brickstheme` produces only a native Bricks Theme Styles JSON file for direct Bricks import.
- Added Bricks Theme Styles context, schema, fixture, CLI validator, and MCP validator so browser/IDE AIs can generate a real Bricks global theme-style file instead of wrapping it in extra handoff folders.
- Hardened `/convert /bricks` so conversion stops when the page artifact has no framework/profile/theme foundation, nudging the user to create or push the Framework profile first instead of producing Bricks JSON that renders without the intended Seam tokens, colors, and typography.
- Extended the “documentation only when `/document` is requested” rule across framework profiles, Bricks theme styles, Site Graph bindings, Bricks conversion, accessibility, website, theme, and combined handoff contexts.

## 6.49 - 2026-07-27

- Added a Kiwe > Framework clear action that resets the active Framework token profile and removes only Kiwe-owned Framework data from Bricks: `kiwe-*` variables, Kiwe Universal palette/category entries, the active/default Kiwe global theme style, and Seam Class Vocabulary classes/categories.
- Preserved non-Kiwe Bricks variables, classes, palettes, and theme styles during clear, with a safety backup stored before mutation.
- Added `/document` as the explicit documentation phase and changed `/rebuild /seamframework` to emit only `website/bricks-paste.html` by default, reducing browser-AI token spend and preventing unnecessary `bricks-notes.md` output unless requested.
- Synced the lean Seam rebuild output shape through the public workflow context, root AI entrypoint, MCP routing copy, toolkit command list, handoff scaffold, website validator, and generic audit tool.

## 6.48 - 2026-07-27

- Hardened Bricks template-upload validation after National Chikki testing exposed direct-template JSON that imported with no title, missing template type, custom-CSS dependency, unsupported semantic element names, and too few native Bricks style/layout controls.
- Updated the Node validator, REST validator, Bricks conversion context, and audit context so `/audit /bricksconversion` rejects broken direct Bricks template objects instead of treating them like complete conversion packages.

## 6.47 - 2026-07-27

- Added first-class `/create /accessibility` and `/audit /accessibility` workflow lanes for existing page/theme/combined/framework/Bricks artifacts, focused on color contrast and native light/dark support while keeping font-size/readability scaling as a later lane.
- Added `accessibility/kiwe-accessibility-plan.json` plus `ACCESSIBILITY-NOTES.md` as the canonical output contract, with Kiwe/Seam token-pair proof and safe Bricks global theme-style color mapping.
- Added deterministic accessibility validation across toolkit CLI, MCP, REST API, WordPress Abilities, Site Graph discovery, Internal AI context, Companion review, Audit Companion, and valid/invalid fixtures.
- Hardened the AI/tool loop against white-on-white, light-on-light, black-on-black, and dark-on-dark literal color pairs, missing dark-mode proof, unmapped private color variables, and isolated Bricks palettes.

## 6.46 - 2026-07-27

- Source-verified the Bricks conversion fidelity rules against the local Bricks 2.4 beta `html-to-bricks` converter, generated control index, and breakpoint manager.
- Hardened `/convert /bricks` and `/audit /bricksconversion` so responsive Bricks layout controls are detected as `controlKey:breakpoint`, including native `_flexDirection:<breakpoint>`, grid controls, `_cssCustom:<breakpoint>`, spacing/sizing controls, and custom site breakpoint keys.
- Updated the seam-spread mobile-direction guard so Bricks-native `_flexDirection:*` mistakes are rejected the same way as copied `_direction:*` mistakes, preventing approved row/spread layouts from silently becoming mobile columns.
- Synced the stricter Bricks 2.4 responsive-control language across the Node validator, audit CLI, REST validator, Companion review, Bricks AI context, Site Graph capability copy, and public toolkit contexts.

## 6.45 - 2026-07-27

- Tightened Bricks conversion fidelity audits so bento/campaign/editorial grids, CSS grid placement, media-query layout changes, and Bricks breakpoint overrides require `fidelity.responsiveIntent`.
- Added deterministic failures when complex bento/grid/campaign regions are not named in `fidelity.sourceSelectors`, preventing visually broken Bricks imports that still look structurally valid.
- Synced the new responsive-grid rule across the Node validator, generic audit tool, REST validator, Companion review, Bricks AI context, and public `/convert /bricks` / `/audit /bricksconversion` contexts.

## 6.44 - 2026-07-27

- Tightened Kiwe Bricks conversion audits so `/audit /bricksconversion` also rejects conversion JSON that misses the required `target`, `conversion`, `fidelity.sourceSelectors`, or `report.manualReview` contract lanes.
- Hardened Seam selector purity checks to catch scoped project selectors such as `.brand .seam-card` or `.nc-page .seam-visually-hidden`, not just selectors that start directly with `.seam-*`.
- Updated Bricks conversion validation for Bricks 2.4 by accepting the native `html` element while keeping unknown-element warnings for genuinely unsupported element names.
- Clarified public toolkit contexts that Seam selector declarations remain invalid in project CSS even when scoped under a project class.

## 6.43 - 2026-07-27

- Hardened Kiwe AI Toolkit, Companion review, and Bricks conversion validation against project CSS that redefines bare Seam framework selectors, keeping Seam classes/attributes as shared headless vocabulary instead of one-off design hooks.
- Added rail-wrapper audit coverage so AIs cannot put `.seam-horizontal-rail` / `data-flow="horizontal-rail"` on an outer sticky nav/container and shrink the real Bricks rail into a single narrow item.
- Added a runtime dock-material guard: split dock shells stay transparent while solid/glass material is applied to inactive dock controls, preventing the dark slab effect and making the material setting visually meaningful.
- Updated public toolkit contexts and framework handoff notes with the project-class styling rule and rail-placement boundary for future AI/browser-tool workflows.

## 6.42 - 2026-07-27

- Added the browser-AI terminal entry pattern `explore: https://github.com/Museintel/kiwe` followed by `/list`, so users can start Kiwe like a command shell without prompt-engineering the whole toolkit path.
- Hardened slash-command parsing so `explore:` URL path segments are stripped before diagnostics, routing, and `/usecompanion` handling; GitHub paths cannot become fake Kiwe commands.
- Documented the exact `explore:` flow in `KIWE-AI.md`, the toolkit README, and `workflow-lite.md`, with explicit boundaries against repo crawling and token-wasting discovery.

## 6.41 - 2026-07-26

- Added first-class `/list` and `/fix` command routes to the Kiwe AI Toolkit so browser/IDE AIs can discover supported phases and repair failed artifacts without restarting creative work or creating unrelated packages.
- Promoted `/usesitegraph` as the canonical Site Graph command, with explicit `/replacepreviewdata`, `/websitename`, and `/nonai` variants; legacy `/dynamic /sitegraph` remains accepted internally but is no longer the public command to teach.
- Added `kiwe_list_commands` to the MCP surface and `kiwe list` / `kiwe commands` to the CLI, while keeping command diagnostics strict enough to reject typos with suggestions instead of guessing.
- Tightened Site Graph routing so target-site truth may come from API-key routes, exported `kiwe.site-graph.v1` JSON, or the AI-less public Site Graph Data lane, and frontend scraping remains forbidden as a fallback.
- Clarified `/create /brickstheme` as a Kiwe Framework / Bricks global token profile only, and restated `/convert /bricks` as a page-only conversion whose canonical output is `bricks-conversion/kiwe-bricks-conversion.json`.

## 6.40 - 2026-07-24

- Fixed sticky admin list settings by making submitted numeric/list settings replace the previous saved list instead of recursively merging old values back in. This addresses SecureTrack role checkboxes and similar admin options that appeared to save but could not be cleared.
- Added opt-in abandoned-cart email automation with hourly-maintenance batching, campaign-safe email delivery, site-logo branded HTML recovery emails, cart item details via `{cart_items}`, and a stronger default recovery message to encourage revisit and checkout completion.
- Added an explicit encrypted guest-checkout email recovery lane for abandoned carts, disabled by default, so live stores can choose guest reminders without storing plain-text checkout email in the cart table.
- Updated Abandoned Cart admin settings with automatic-email, encrypted guest-email, and batch-limit controls while keeping tracking/manual reminders separate from automation.
- Improved PhoneKey post-login routing so privileged users who complete the required high-assurance login path land back in WordPress admin instead of Woo/My Account. Admin access still intentionally requires the full privileged assurance policy, including verified phone setup where configured.
- Hardened sheet-mode panel entry so Cart/Profile/Search panels cannot remain stuck partially offscreen or semi-transparent after dock opens, async rerenders, or theme animations.
- Added staging evidence notes for public cart/checkout availability, mutation-proof rejection, same-site mutation protection, PhoneKey config reachability, and the confirmed Secure settings save regression found on live 6.39.

## 6.39 - 2026-07-24

- Promoted Seam from “tokens/classes only” into a universal Appsite capability attribute layer, with canonical live hooks for DSA launchers, save/wishlist/bookmark, browser-notification journeys, outside-dock light/dark toggles, menu context sections, and Bricks dynamic/query-loop intent.
- Wired the attribute library into `/rebuild /seamframework`, `/audit /seamframework`, `/dynamic /sitegraph`, `/convert /bricks`, Bricks AI context, Companion cards, MCP tools, CLI commands, framework handoffs, and Kiwe Developer docs.
- Added frontend support for `data-kiwe-theme-toggle` so real page/header/Bricks controls can toggle Kiwe/Bricks light-dark state without duplicating runtime JavaScript.
- Hardened Bricks conversion validation so live Kiwe/Appsite capability attributes from source HTML must survive conversion into the reviewable Bricks package.

## 0.6.38 - 2026-07-24

- Added a deterministic Kiwe command gate (`kiwe.command-diagnostic.v1`) so invalid, missing-input, forbidden-lane, and no-op slash commands stop before browser/internal AI spends tokens on nonexistent or useless work.
- Exposed command diagnostics through the toolkit CLI (`kiwe diagnose`), MCP (`kiwe_diagnose_command`), route output, and Companion `commandGate` cards/answers.
- Documented stable diagnostic codes for command typos, unsupported preview targets, duplicate website preview requests, missing Bricks conversion sources, missing conversion artifacts, missing Site Graph context, and staging authority gaps.

## 0.6.37 - 2026-07-24

- Hardened `/convert /bricks` so it can only convert the approved page lane, `website/bricks-paste.html`, and now rejects combined previews, AppShell theme previews/imports, screen/sheet/dock/navbar markup, `theme-package.json`, and `theme.css` as Bricks conversion sources.
- Added canonical `/create /preview /dsatheme` and `/create /preview /combined` routes across toolkit routing, MCP, Companion phase cards, workflow docs, and smoke tests so preview-proof work does not get confused with Bricks conversion.
- Added a negative Bricks conversion fixture and connector-contract checks proving the page-only Bricks boundary and normalized `/create` command language stay intact.

## 0.6.36 - 2026-07-24

- Added the `/convert /bricks` and `/audit /bricksconversion` lanes so approved HTML/CSS/JS page artifacts can become reviewable Bricks-native JSON packages without reading the full codebase or mutating WordPress/Bricks.
- Added deterministic Bricks conversion validation across toolkit CLI, MCP, REST API, WordPress Abilities, Site Graph discovery, Bricks AI context, Companion review, and connector contracts.
- Added a valid Bricks conversion fixture proving Seam class preservation, Kiwe launcher preservation, query-loop/dynamic intent, source-element fidelity maps, notes, and linked binding validation.

## 0.6.35 - 2026-07-24

- Added the Kiwe AI phased workflow/router for higher-quality external AI outputs: `/ideate /webdraft`, `/rebuild /seamframework`, `/audit /seamframework`, `/create /brickstheme`, `/create /dsatheme`, `/assemble /combined`, and `/dynamic /sitegraph` now route to smaller contexts before one-shot combined work.
- Exposed the workflow through `KIWE-AI.md`, `kiwe-ai-toolkit/contexts/workflow-lite.md`, CLI commands (`workflow`, `route`), and MCP tools (`kiwe_get_workflow`, `kiwe_route_command`) so browser and IDE AIs can avoid reading the full repo or being overloaded with every contract at once.
- Added `/usecompanion` as an optional phase flag: browser/IDE AI can ask Kiwe Companion for compact cards or Audit Companion findings at any command level, but failures fall back to the original route without blocking output or spending native model tokens.

## 0.6.34 - 2026-07-24

- Retired the htmx/Alpine enhancement pilot after lead review: DSA core remains the default authority, and future hybrid adoption requires a named adapter with evidence that it beats the native DSA/Seam/WordPress stack for that narrow job.
- Removed the `Kiwe > Developer` controlled web-app enhancement card, htmx package-proof AJAX refresh, enhancement settings lane, appsite profile import/export support, frontend/admin enqueues, public boot metadata, and vendored htmx/Alpine assets.
- Replaced the old htmx/Alpine source contract with a retirement contract that keeps those libraries out of runtime/admin/package manifests unless a future scoped adapter is deliberately introduced.

## 0.6.33 - 2026-07-24

- Removed the duplicate `Architecture status` and `Production readiness` panels from `Kiwe > Developer`; Developer now stays focused on diagnostics, runtime recovery, builder attributes, portable export/reset, and deployment tooling.
- Kept the underlying production-readiness report on the main Kiwe overview, where it belongs as a release-support view rather than a Developer-page wall of legacy audit text.
- Added a release regression check so the retired Developer-page architecture/readiness panels cannot quietly reappear.

## 0.6.32 - 2026-07-24

- Retired the S18 generated asset delivery pilot from `Kiwe > Developer`: removed its diagnostics checkboxes, build-status card, queue action, architecture-status row, readiness check, and APEX generated-build evidence.
- Stopped registering the S18 runtime service and removed the generated asset build service from the deployable package, so Kiwe always serves the packaged stylesheet authority while old generated uploads remain harmless inert files.
- Scrubbed legacy `asset_build_*` diagnostics keys on save and updated release/operations docs so generated delivery is no longer presented as a pending production lane.

## 0.6.31 - 2026-07-24

- Expanded AppShell theme token-purity validation from raw `px` literals to anonymous raw CSS literals, including hardcoded length units, color literals/functions, and literal shadow/effect recipes in importable `theme.css`.
- Updated `validate-package`, `validate-output`, `audit-output`, and the REST Audit Companion so browser AI, internal AI, and human theme authors receive the same deterministic failure before staging.
- Refreshed the Kiwe AI Toolkit contexts, UI-system prompt, and invalid fixture so concrete design values are placed in `theme-package.json settings.tokens` or core token registries while installed theme CSS consumes official Kiwe/Seam tokens or Geometry Engine variables.

## 0.6.30 - 2026-07-23

- Hardened the marketplace AppShell theme boundary so importable `theme.css` now fails on anonymous raw pixel literals such as `22px`, `35px`, `1px`, or `999px`; theme CSS must consume official Kiwe/Seam tokens, documented theme aliases, or Kiwe/DSA Geometry Engine variables instead.
- Updated the package validator, combined output validator, broad AI audit, and REST Audit Companion to report the same token-purity error before staging or live install.
- Clarified public toolkit contexts and UI-system prompts that concrete numeric values belong in `theme-package.json settings.tokens` or Kiwe core token registries, not inside installable AppShell theme declarations.
- Normalized the prototype Search input font weight to a standard browser weight and refreshed the RC9 presentation contract around the current token-bridge/font-token architecture.

## 0.6.29 - 2026-07-23

- Removed AppShell root painting from the BioVantage marketplace theme package and reinstalled the corrected `biovantage-clinical-botanics` theme on staging as `1.2.1`, so sheet mode no longer gets a page-sized background plate behind the sheet/dock.
- Tightened `validate-output`, `audit-output`, `tools/ui-theme/validate-package.cjs`, public lite contexts, UI prompt guidance, `screen-payloads.json`, and Audit Companion so importable AppShell theme CSS may set tokens/inherited typography on the protected surface root but must not paint it with background, border, shadow, opacity, or filters.
- Aligned the Seam/AppShell styling boundary: protected `data-seam-*` shadow metadata remains for tooling and AI understanding, while installable theme CSS must skin live DSA through documented `data-dsa-part` hooks and public Seam vocabulary.

## 0.6.28 - 2026-07-23

- Completed the BioVantage TEST 2 staging gate through the live Kiwe AI API: installed/activated the corrected AppShell theme package, validated bindings, prepared the Bricks apply plan, and successfully created a UTF-8 Bricks staging page through `bricks.page.from-html`.
- Hardened DSA Search opening behavior so narrow/coarse-pointer viewports no longer autofocus the search input on panel open, preventing mobile keyboards from immediately shrinking the sheet/screen.
- Confirmed the UTF-8 import path works when AI/API clients send JSON bodies as UTF-8 and split CSS through the controlled executor; the older mojibake staging artifact came from a non-UTF-8 client request, not the BioVantage source file.

## 0.6.27 - 2026-07-23

- Exposed live DSA screen/sheet theme hooks by adding `data-dsa-screen-name` and `data-dsa-part` metadata alongside the existing protected Seam shadow landmarks after each AppShell panel render.
- Tightened `validate-output`, `audit-output`, public lite contexts, `screen-payloads.json`, and Audit Companion so marketplace AppShell themes fail when importable `theme.css` only skins broad panels/colors and never targets live Seam/AppShell part hooks.
- Demoted the confusing `Kiwe > Theme` adapter choice into an advanced compatibility state: normal users now choose installed themes, while custom marketplace themes default to the modern Kiwe 2027 runtime foundation unless they explicitly declare Legacy.

## 0.6.26 - 2026-07-23

- Tightened the combined handoff validator, AI output audit, public lite contexts, and Audit Companion so primary combined previews fail when DSA screen/sheet visuals depend on preview-only `.kiwe-preview-panel-*` fixtures instead of live Kiwe runtime selectors.
- Reclassified the BioVantage combined handoff as a failed preview/live AppShell match: its preview styled fake panel interiors that do not exist on Hostinger, while the installable theme only lightly skinned real Kiwe 2027 panels.
- Clarified `Kiwe > Theme` admin copy so installed themes are the actual AppShell theme packages, while Legacy/Kiwe 2027 is labelled as the base UI adapter/fallback layer underneath marketplace themes.

## 0.6.25 - 2026-07-23

- Aligned the static handoff audit with live AI screen selectors by allowing `.dsa-ai-insight` and `.dsa-ai-chat-placeholder` in importable AppShell theme CSS when they target Kiwe runtime markup instead of preview-only fixtures.
- Neutralized brand-specific examples in the public combined-lite toolkit context so Audit Companion and browser AI guidance remain marketplace/general-purpose rather than biased toward prior National Chikki tests.
- Hardened the controlled Bricks staging executor after the BioVantage combined-handoff live test exposed that dynamic query-loop bindings were validated but not consumed during fallback conversion.
- Split embedded `<style>` blocks into the CSS lane before Bricks conversion so browser-AI handoffs can paste naturally while the executor still applies CSS through the controlled page-settings path.
- Passed `kiweBindings` into the fallback Bricks converter, mapped `data-kiwe-query-template` to sanitized Bricks query settings, and preserved dynamic URL/image tags such as `{post_url}` and `{featured_image}` instead of flattening them into static text.

## 0.6.24 - 2026-07-23

- Added an explicit Audit Companion lane with `/wp-json/dsa/v1/ai/audit-companion/context` and `/review` so browser AI can submit generated handoff files and receive compact `mustFix`, `shouldFix`, and `passed` maps before spending another broad revision pass.
- Tightened deterministic Companion review coverage for combined output shape, AppShell theme-package schema, screen-copy settings, token profile purity, custom dock-link authority, controlled Seam `data-role` values, private runtime token leakage, fixture selectors, and encoding artifacts.
- Mirrored Audit Companion through WordPress Abilities, Studio review, Kiwe > AI endpoint hints, and public toolkit contexts so self-audit is guided by deterministic gates instead of prompt-level spoon-feeding.

## 0.6.23 - 2026-07-22

- Aligned the public Kiwe AI Toolkit, AppShell/theme prompts, framework handoff docs, and audit loop around Seam token purity.
- Made package and handoff validators reject private generated `--dsa-runtime-token-*` bridge variables in theme output so AIs cannot mistake Kiwe core migration tokens for public design tokens.
- Added an invalid runtime-bridge-token fixture plus CI/release/AI contract checks to prove the validator catches that boundary.

## 0.6.22 - 2026-07-22

- Completed the runtime Seam purity pass for DSA Surface CSS: legacy raw component values now live in a token-authority bridge and runtime declarations consume variables.
- Added `tools/ui-theme/audit-runtime-token-purity.cjs` so future runtime CSS cannot reintroduce hardcoded colors, spacing, sizing, radii, shadows, blur, timing, or viewport values in component declarations.
- Moved Bricks Studio AI floating-editor CSS onto Seam/Kiwe tokens so the native AI UI follows the same runtime token discipline.
- Kept visual behavior stable while adding about 5.5 KB gzip to `surface.css`, preserving the current UI before staging tests.

## 0.6.21 - 2026-07-22

- Ran a focused Seam/token audit across theme/toolkit contracts, framework profiles, package validators, and core `surface.css`.
- Fixed the Search alphabet chip alignment by removing the manual letter offset and moving chip sizing/gap onto DSA geometry tokens.
- Tokenized desktop and mobile dock edge/context offsets so dock placement no longer depends on repeated component-level `18px`/safe-area magic values.
- Recorded the remaining module-interior token-hardening debt instead of claiming the whole legacy surface CSS is already token-pure.

## 0.6.20 - 2026-07-22

- Replaced the Sheet grabber's local chrome offset and bar metrics with Geometry Engine tokens so the handle position, hit area, and visible bar size flow from Kiwe/Seam variables instead of component-level hard values.
- Added `--dsa-sheet-chrome-inset-block-start`, `--dsa-sheet-grabber-hit-size`, `--dsa-sheet-grabber-bar-inline-size`, and `--dsa-sheet-grabber-bar-block-size` as shell-owned chrome tokens derived from existing dock/control geometry.
- Clarified the architectural boundary: base tokens may have numeric source values, but AppShell/theme components should consume named tokens rather than embedding one-off magic numbers.

## 0.6.19 - 2026-07-22

- Tightened Companion review so direct protected AppShell surface geometry in importable `theme.css` is an error, not a missed case hidden behind dock-specific selectors.
- Added Companion review coverage for private primary combined-preview fixture classes such as `.dsa-screen-head` and `.dsa-profile-card`, aligning the lightweight Companion audit with the official combined-output validator.
- Added connector contracts so the Companion cannot drift away from the validator/audit loop used by browser AIs.

## 0.6.18 - 2026-07-22

- Anchored the Sheet close/drag handle to the sheet chrome instead of letting generous theme/module top padding push it down into the content area.
- Verified staging `0.6.17` served the National Chikki theme and opened a single Cart sheet after the DSA entry layer was dismissed; the remaining grabber offset was confirmed as a core chrome-flow issue, not a National-theme-only defect.
- Kept the National v4.8 preview/live mismatch classified as an AI handoff issue now caught by the tightened combined-output validator.

## 0.6.17 - 2026-07-22

- Moved the core sheet grabber/close handle closer to the sheet edge by decoupling it from large responsive panel top gutters, preserving the touch target while removing the excessive empty band above sheet content.
- Tightened Studio native-token saving so context packets reserve provider prompt overhead before Gemini/OpenAI-compatible calls instead of only checking raw context JSON size.
- Cleaned Site Graph Data envelopes so product/page reads report `resource: products` or `resource: pages` instead of forcing clients to infer those from a generic posts envelope.
- Tightened the combined-mode handoff validator and lite audit/toolcall docs so the primary combined preview may not use private AppShell fixture wrappers that Kiwe core does not render live.
- Verified the rule against National Chikki v4.8: the validator now fails previews that visually depend on `.dsa-screen-head`, `.dsa-screen-body`, `.dsa-profile-card`, `.dsa-score-card`, `.dsa-links-identity`, `.dsa-account-rows`, `.dsa-link-list`, `.dsa-install-steps`, or `.dsa-game-frame`.

## 0.6.16 - 2026-07-22

- Hardened the AI-less Site Graph Data route so headless clients can use simple query-string reads like `resource=products&limit=3` and documented batch POST reads without falling back to default posts.
- Added a compact `resources` batch shorthand that expands into the same normalized Site Graph Data envelopes as explicit `queries`, keeping the strict GraphQL-like route and the lightweight external-AI route aligned.
- Updated the Site Graph schema examples and rebuilt the package manifest after live staging showed `0.6.14` was still one upload behind the local AI/Companion hardening.

## 0.6.15 - 2026-07-22

- Hardened `Kiwe > AI` API-key creation so the one-time full secret reliably renders on shared hosts by using a short-lived option fallback beside the transient.
- The plain key is still deleted immediately after display and never stored as the long-lived credential; Kiwe continues to store only the hash for authentication.
- Clarified `/wp-json/dsa/v1/ai/themes` output with an explicit per-record `active` boolean for external AI/tool clients.
- Tightened Studio native-context compaction so Bricks intelligence is reduced before native model calls, and added sanitized provider error details for empty/non-2xx AI responses.
- Tightened Companion output review so protected AppShell geometry is caught for both `#dsa-surface` and `[data-dsa-surface]` theme selectors.
- Added release proof and rebuilt the package manifest so external AI / Studio / Site Graph connector testing can start from a usable freshly created key instead of a prefix-only table value.

## 0.6.14 - 2026-07-22

- Simplified `Kiwe > AI` SecureTrack controls so SecureTrack is no longer presented as a separate provider/model/API-key lane.
- Redacted SecureTrack brief sharing is now a Companion/API-scope toggle, while SecureTrack Site Brain cloud review syncs from the shared Native AI provider/key when the selected provider is supported by SecureTrack.
- Kept SecureTrack-local Site Brain review mode, batch minutes, local auto-block recommendation, and future pattern-sharing settings available without creating a separate SecureTrack key field.
- Updated docs/contracts/release proof and rebuilt the package manifest for Hostinger MU-plugin deployment.

## 0.6.13 - 2026-07-22

- Added Bricks AI Intelligence as a read-only Bricks-native context service for external AI tools, exposing available elements, compact element controls, query-loop options, dynamic tags, conditions, interactions, Seam rules, and Kiwe launcher/runtime boundaries.
- Added `bricks_ai` API-key scope plus `/wp-json/dsa/v1/ai/bricks/context` and `/wp-json/dsa/v1/ai/bricks/plan`; `studio_ai` keys can also read the Bricks intelligence packet for Studio workflows.
- Embedded Bricks AI Intelligence into Kiwe Studio AI packets so native/browser companion flows can plan Bricks-native pages without crawling Bricks or Kiwe source.
- Added an optional Kiwe Studio companion panel for the Bricks front-end editor under `Kiwe > AI`, with nonce-auth context, plan, and bounded native-draft buttons; the panel is read-only and does not save Bricks content.
- Updated Kiwe AI docs, lite toolkit contexts, development plan, connector contracts, and release proof so browser AI, native Kiwe AI, and editor companion flows share one Bricks-aware planning contract.
- Bumped the MU loader and nested Kiwe package to `0.6.13` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.6.12 - 2026-07-22

- Added Kiwe Studio AI as the workflow layer above Companion, with `native`, `browser_companion`, and `browser_only` operating modes under `Kiwe > AI`.
- Added encrypted native provider controls for WordPress AI Client detection, OpenAI-compatible chat completions, Gemini, Groq, and xAI, plus max context/output budgets and explicit native-generation consent.
- Added `studio_ai` and `native_ai` API key scopes and `/wp-json/dsa/v1/ai/studio/status`, `/start`, `/draft`, and `/review` routes; normal Studio keys can request context/review while `native_ai` is required to spend provider tokens.
- Added WordPress 7 ability mirrors for `dsa/start-studio-project` and `dsa/review-studio-output` and advertised Studio/Companion routes through the Site Graph connector map.
- Updated Kiwe AI docs, toolkit lite contexts, development plan, and release proof so browser AI, IDE AI, and future GitHub/tool-call clients use token-saving Studio packets instead of reading the whole plugin.
- Bumped the MU loader and nested Kiwe package to `0.6.12` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.6.11 - 2026-07-22

- Added Kiwe Companion AI as a deterministic, token-efficient context broker and reviewer under `/wp-json/dsa/v1/ai/companion/*`, with compact mode cards, safe answers, review-output checks, and privacy-safe finding memory.
- Added `companion` and `companion_securetrack` API key scopes so external AIs can be granted Companion access without WordPress admin credentials, and revoked instantly by deleting the key.
- Moved SecureTrack cloud AI provider/model/key controls into `Kiwe > AI`, while `Kiwe > Secure` remains focused on security enforcement and local Site Brain controls.
- Gated redacted SecureTrack AI briefs behind both `Kiwe > AI` consent and a security-capable key/ability path; internal AI context now emits a gated/off stub instead of silently including security context.
- Mirrored Companion context, ask, and review surfaces through WordPress 7 Abilities where available, preserving REST as the fallback.
- Updated Kiwe AI docs/toolkit lite contexts and the connector contract runner so external AI tools discover Companion without reading the whole codebase.
- Bumped the MU loader and nested Kiwe package to `0.6.11` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.6.10 - 2026-07-22

- Hardened the AppShell runtime contract guard so split compact dock spacing remains Geometry Engine-owned after installed theme CSS is applied.
- Fixed mobile split dock right-bias where a later/generated theme gap could make the actual button span overflow the centered dock shell.
- Kept the split focus/action button spacing tokenized through `--dsa-dock-split-focus-gap` and `--dsa-dock-split-focus-gap-narrow` while preventing themes from owning dock arrangement.
- Bumped the MU loader and nested Kiwe package to `0.6.10` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.6.9 - 2026-07-22

- Fixed the hidden PhoneKey privileged reauth timeout path that could still log out administrators while `Kiwe > Secure` Role-Based Auto Logout was off.
- PhoneKey session timeout controls now consistently treat `0` as disabled, including the REST session-status response and the admin polling guard.
- Added a one-time migration that turns the old 30-minute privileged-session defaults off unless the site owner re-enables a timeout intentionally.
- Updated the PhoneKey admin copy so “Privileged reauth minutes” clearly says `0` disables Kiwe-initiated privileged-session logout; normal WordPress cookie expiry remains separate.
- Bumped the MU loader and nested Kiwe package to `0.6.9` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.6.8 - 2026-07-22

- Confirmed `Kiwe > Secure` Role-Based Auto Logout is disabled on Hostinger staging; the 30-minute field is inert unless `secure[auto_logout_enabled]` is checked.
- Added the safe runtime proof hook `window.DSA.previewNotification(...)`, which seeds Kiwe's real body-level notification stack for deterministic browser/UI tests without creating push-permission, AI-action, or theme-owned notification authority.
- Tightened notification-stack geometry so transient notices stay top-right on desktop, top-safe-area on mobile, collapse into a compact cascade, and expand on hover/focus for actions.
- Polished sub-340px split compact dock geometry so the final dock control does not hang over the viewport edge on 320px stress checks.
- Updated the AI Toolkit lite contexts so future combined/audit loops use Kiwe's live notification hook instead of inventing dock-attached notification fixtures.
- Bumped the MU loader and nested Kiwe package to `0.6.8` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.6.7 - 2026-07-22

- Added `site-graph-system/release-proof-0.6.7.md`, a built-in Hostinger/staging verification checklist for Site Graph, Site Graph Data, SecureTrack brief, internal advisor, advisor enrichment, WordPress 7 abilities, AI access keys, staging executor boundaries, dynamic handoffs, and browser smoke checks.
- Closed the Site Graph + internal AI phase with explicit release boundaries: Kiwe may inspect, advise, enrich summaries, validate, prepare, stage, and controlled-execute on confirmed staging, but still must not silently publish, save Bricks, mutate WooCommerce, run checkout/cart/auth, process payments, or change security enforcement.
- Bumped the MU loader and nested Kiwe package to `0.6.7` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.6.6 - 2026-07-22

- Added `kiwe.internal-ai.enrichment.v1` through `/wp-json/dsa/v1/ai/advisor/enrich`, returning deterministic summaries, priority ordering, and the bounded model envelope for future WordPress AI Client enrichment without calling a model or mutating the site.
- Added the WordPress 7 ability `dsa/enrich-internal-ai-advisor` and advertised it in Site Graph/internal context metadata so native AI clients can discover the enrichment seam beside the deterministic advisor.
- Updated the `Kiwe > AI` Advisor panel with enrichment style controls, deterministic summary output, native-client readiness, and the matching route/ability references.
- Bumped the MU loader and nested Kiwe package to `0.6.6` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.6.5 - 2026-07-22

- Added a server-rendered Kiwe Advisor panel to `Kiwe > AI`, showing deterministic read-only findings, recommendations, safe next actions, model availability, context hash, focus filters, and the matching `/ai/advisor` route / `dsa/run-internal-ai-advisor` ability.
- Styled the advisor as a first-class admin control surface while preserving the no-mutation boundary: refresh recomputes the safe context and advisor output only.
- Bumped the MU loader and nested Kiwe package to `0.6.5` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.6.4 - 2026-07-21

- Added the deterministic Kiwe internal AI advisor at `/wp-json/dsa/v1/ai/advisor`, producing read-only findings, recommendations, safe next actions, model availability, and mutation boundaries from the fused internal context packet.
- Added the WordPress 7 ability `dsa/run-internal-ai-advisor` so native AI/tool clients can run the same advisor without crawling plugin code or inventing their own audit rules.
- Updated Site Graph connector metadata, internal context route maps, AI toolkit docs, and Site Graph docs so browser AI clients discover the advisor alongside Site Graph Data, SecureTrack brief, and staging-plan lanes.
- Bumped the MU loader and nested Kiwe package to `0.6.4` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.6.3 - 2026-07-21

- Added the first Kiwe internal AI context pack at `/wp-json/dsa/v1/ai/internal-context`, combining Site Graph summary/hash, Site Graph Data schema, redacted SecureTrack intelligence, WordPress 7/Abilities availability, connector routes, and safe operating boundaries without calling a model.
- Added redacted SecureTrack AI security brief support at `/wp-json/dsa/v1/ai/security-brief`, summarizing posture, local Site Brain status, AI queue status, threat lanes, alerts, and recommendations without exposing raw IPs, usernames, secrets, full URLs, request payloads, or visitor trails.
- Added AI-key routes for Site Graph Data under `/wp-json/dsa/v1/ai/site-graph-data/schema` and `/wp-json/dsa/v1/ai/site-graph-data`, with new `site_graph_data`, `security_brief`, and `internal_ai` API scopes.
- Expanded WordPress 7 Abilities integration with `dsa/get-site-graph-data-schema`, `dsa/query-site-graph-data`, `dsa/get-securetrack-brief`, and `dsa/get-internal-ai-context` so native WordPress AI/tool clients can discover the same read-only context surfaces.
- Updated the Site Graph connector manifest, AI entrypoint, dynamic context, and Site Graph docs so future AIs discover the new routes instead of scraping frontend data or guessing security context.
- Bumped the MU loader and nested Kiwe package to `0.6.3` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.6.2 - 2026-07-21

- Added the public-safe Kiwe Site Graph Data API at `/wp-json/dsa/v1/site-graph/data`, allowing headless clients, Bricks tooling, browser AIs, and external frontends to fetch normalized WordPress/WooCommerce posts, pages, products, media, terms, menus, and site identity without using the AI-only route.
- Added `/wp-json/dsa/v1/site-graph/data/schema` so clients can discover supported Site Graph Data resources, fields, examples, and boundaries without reading the plugin codebase.
- Added batch data queries so one request can fetch page-ready datasets such as site identity, primary menu, category product rails, latest posts, and media-rich cards together in a GraphQL-like envelope.
- Kept Site Graph Data read-only and public-safe by default: anonymous requests only return public/published data, authenticated administrators can request broader read fields, and all writes remain in the Controlled Executor.
- Bumped the MU loader and nested Kiwe package to `0.6.2` and rebuilt the folder-based package manifest with 232 verified files for Hostinger MU-plugin deployment.

## 0.5.93 - 2026-07-18

- Centralized registered DSA screen/sheet copy under `Kiwe > Theme > DSA screen/sheet copy` for Profile, Cart, Checkout, Search, Menu, Saved, Links, Notifications, iOS Install, Games, and AI, replacing the prior Cart-only theme-copy lane.
- Added a shared PHP screen-copy schema used by manual admin settings and installed theme packages, so `theme-package.json` `settings.screens` imports are sanitized consistently and remain presentation-only.
- Wired live DSA runtime adapters to consume installed/manual screen copy across Profile, Cart, Checkout, Search, Menu, Saved, Links, Notifications, iOS Install, Games, and AI while preserving Kiwe/WordPress/WooCommerce authority for data, state, actions, totals, search results, links, and checkout.
- Updated the theme-package schema, UI-system docs, Kiwe AI Toolkit lite contexts, and audit-output loop so browser AIs treat live-intended screen/sheet copy as part of the installed theme package instead of preview-only or Cart-only text.
- Bumped the MU loader and nested Kiwe package to `0.5.93` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.5.92 - 2026-07-18

- Added standalone Kiwe Framework profile import/export under `Kiwe > Framework`, using `schema: "kiwe.framework-profile.v1"` with a narrow `settings.tokens` payload for official universal token overrides and safe Bricks global theme-style metadata.
- Added the AI staging operation `kiwe.framework-profile.apply`, which applies a sanitized Framework token profile to Kiwe settings without implicitly pushing to Bricks; `kiwe.framework.push-bricks` remains the explicit Bricks mutation step.
- Updated full Appsite profile export/import so the new `tokens` and `theme_screens` lanes are preserved instead of silently dropped.
- Updated the Kiwe AI Toolkit, dynamic/audit lite contexts, handoff mode docs, source map, and audit-output tool so website-only Framework profiles, combined/theme `theme-package.json` token settings, and stale loose settings folders are clearly distinguished and checked.
- Added schema-backed Framework profile validation to the Kiwe AI Toolkit, including mirrored Framework-system contracts, CLI support, valid/invalid fixtures, generic output-validator integration, and connector contract checks that reject custom/private token names or AppShell/theme/page leakage from standalone `Kiwe > Framework` profiles.
- Bumped the MU loader and nested Kiwe package to `0.5.92` and rebuilt the folder-based package manifest for Hostinger MU-plugin deployment.

## 0.5.91 - 2026-07-18

- Added a safe installed-theme screen-copy lane: theme packages may now import sanitized `settings.screens.cart` labels such as cart title, empty-state copy, FBT heading, and checkout labels, so live Kiwe cart sheets can match AI/combined-preview theme copy without giving themes cart, checkout, product, price, or WooCommerce authority.
- Exposed the active installed theme's sanitized screen settings to the frontend runtime and wired the real cart adapter to consume those labels while preserving WooCommerce-owned cart data, quantities, totals, and checkout behavior.
- Fixed theme package activation so safe `style.visual_profile` presets are actually applied, letting marketplace themes opt into the modern Kiwe 2027 screen adapter instead of inheriting stale/legacy panel composition.
- Updated the UI-system, Kiwe AI Toolkit lite/full contexts, marketplace package docs, scaffold generator, and audit contracts so future AI handoffs treat preview cart copy as live only when it is declared in `theme-package.json`.

## 0.5.90 - 2026-07-18

- Fixed installed AppShell theme visual authority: custom theme CSS is now runtime-scoped to the active `#dsa-surface[data-dsa-surface].dsa-installed-theme-*` root so valid `[data-dsa-surface]` selectors can override core visual defaults while Geometry Engine placement/state remain core-owned.
- Removed core split-dock visual `!important` pressure from the focus launcher so imported themes can skin dock focus states instead of being forced back to the built-in Kiwe 2027 colors.
- Added stable live cart theme hooks (`[data-dsa-cart-line]`, `.dsa-cart-line`, `.dsa-line-thumb`, `.dsa-quantity`, `[data-dsa-cart-fbt-card]`, `.dsa-fbt-card`, `.dsa-fbt-img`) and documented them in the UI/toolkit/audit loop so preview cart skins map to the real runtime cart adapter.
- Mirrored Kiwe light/dark mode onto the Surface root as `data-kiwe-theme`, allowing theme CSS dark-mode selectors to work in production the same way they work in combined previews.

## 0.5.89 - 2026-07-18

- Fixed the Bricks HTML/CSS staging executor loop so `bricks.page.from-html` and `bricks.template.from-html` convert from the real AI handoff source while publishing only a hidden Kiwe-managed placeholder as normal WordPress content. This prevents `<style>`/CSS text from leaking visibly above the rendered Bricks page after AI imports.
- Stored the original source hash and byte budget metadata beside generated Bricks JSON so future audits can prove which handoff source created the page/template without re-publishing the raw paste payload.

## 0.5.88 - 2026-07-18

- Added a controlled Kiwe HTML/CSS-to-Bricks conversion lane for staging AI execution: `bricks.page.from-html` and `bricks.template.from-html` create/update pages/templates, convert clean Seam/HTML handoffs into Bricks element JSON, preserve classes/IDs/data/ARIA launchers, store safe CSS in Bricks page settings, and write rollback backup metadata.
- Added `Bricks_Html_Css_Converter_Service`, preferring Bricks native conversion when available and using a Kiwe fallback converter on current Bricks installs that do not expose the native server converter.
- Updated Site Graph, Site Inspection, preflight, and toolkit contexts so AI clients discover the controlled conversion path instead of depending on browser clipboard paste or hand-authored raw `_bricks` JSON.
- Added production AppShell contract hooks for theme authors: `[data-dsa-dock]`, `[data-dsa-dock-item]`, `[data-dsa-dock-focus]`, `[data-dsa-dock-primary]`, and `[data-dsa-screen]`/`data-dsa-screen-module`, while preserving legacy `.dsa-ai-launcher` compatibility.
- Relaxed safe CSS sanitization for normal CSS child selectors and `scroll-behavior` while continuing to block imports, executable URLs, expressions, legacy `behavior:`, bindings, and HTML/script payloads.

## 0.5.87 - 2026-07-18

- Added custom content discovery to AI Site Graph and Site Inspection: custom post types, custom taxonomies, registered post meta, and observed safe custom-field keys are now exposed with values redacted and secret-like keys excluded.
- Fixed controlled staging sanitization so Bricks template settings, Bricks raw payloads, and nested adapter payloads preserve case-sensitive keys such as `templateConditions`.
- Updated Bricks/template staging readiness so AI-created templates can carry front-page/home conditions without key-casing drift.

## 0.5.86 - 2026-07-18

- Completed the controlled mutation executor stage for AI/staging testing: WooCommerce product/order/settings mutations, cart runtime harnesses, checkout validation/pending-order harnesses, auth test-user runtime harnesses, and raw Bricks meta writes now run through the same explicit staging executor.
- Converted `/ai/mutations/bricks-page-save`, `/ai/mutations/wordpress-publish`, `/ai/mutations/woocommerce`, `/ai/runtime/cart`, `/ai/runtime/checkout`, and `/ai/runtime/auth` from hard locks into confirmation-required shortcuts to the staging executor.
- Added operation-specific gates for high-risk writes: `confirmWooCommerceMutation`, `confirmRuntimeExecution`, `confirmAuthRuntime`, and `confirmRawBricksJsonWrite`.
- Added rollback/audit breadcrumbs for Woo settings patches and raw Bricks meta writes, including hashes and backup meta keys for controlled staging review.
- Updated the Kiwe AI toolkit and connector contracts so future AI clients discover these capabilities without guessing or silently reaching for production authority.

## 0.5.85 - 2026-07-18

- Added the controlled staging executor for Kiwe AI API clients, gated by explicit staging confirmation before creating or updating WordPress pages/posts, Bricks templates, or Kiwe theme packages.
- Added read-only site inspection for AI clients, including installed plugin inventory, Bricks presence/version signals, safe Bricks option summaries, Bricks template inventory, page/post samples, and staging-host detection without exposing raw secrets or `_bricks` payloads.
- Added sanitized preview CSS preservation for staged AI pages/templates and a narrow `bricks.settings.patch` operation for staging-only Bricks settings probes.
- Added API scopes and REST routes for `/ai/site-inspection`, `/ai/staging/execute`, and `/ai/stages/{stageId}/execute-staging`; existing `all` keys automatically include the new capabilities.
- Updated Kiwe AI docs and connector contracts so staging tests can discover site/plugin/Bricks context first, then run only confirmed staging-safe operations.

## 0.5.84 - 2026-07-18

- Added Kiwe theme package install/export/activate as the official replacement for loose DSA settings import/export. Theme packages now carry the manifest, presentation CSS, and a safe theme settings preset, and imported themes appear under `Kiwe > Theme > Installed themes`.
- Added `Theme_Package_Service` with reserved built-in themes, CSS import safety checks, protected AppShell geometry rejection, sanitized activation overlays, and support for URL-only custom dock links inside theme package settings.
- Added `/wp-json/dsa/v1/ai/themes`, `/ai/themes/install`, and `/ai/themes/{themeId}/activate` for revocable-key AI clients to push and activate DSA theme packages without receiving arbitrary WordPress settings authority.
- Added explicit locked AI discovery routes for Bricks page saves, WordPress publish operations, WooCommerce mutations, and cart/checkout/auth runtime actions. These routes advertise the boundary and remain locked behind a future controlled staging-site executor.
- Updated the AI toolkit, UI brain, marketplace docs, and audit tooling so combined/theme handoffs produce a single importable `theme-package.json` instead of a separate `kiwe-settings` profile folder.

## 0.5.83 - 2026-07-18

- Split Kiwe AI connector administration into `Kiwe > AI`, leaving `Kiwe > Framework` focused only on Seam/Kiwe Framework variables, palette, class vocabulary, and Bricks framework push/download settings.
- Added revocable, scoped Kiwe AI API keys generated from `Kiwe > AI`. Keys are shown once, stored only as hashes, track last use, and can authenticate external tool clients with `Authorization: Bearer ...` or `X-Kiwe-AI-Key`.
- Added `/wp-json/dsa/v1/ai/*` API-key-protected connector endpoints for Site Graph discovery, binding validation, dry-run apply-plan preparation, trusted stage creation, and the full non-mutating trusted-apply artifact chain.
- Updated AI/tooling docs so browser AIs, IDE agents, and developers use `Kiwe > AI` for Site Graph export, binding-plan upload, trusted staging review, and API-key connector access.

## 0.5.82 - 2026-07-18

- Began the Kiwe AI/connector integration track for dynamic WordPress + Bricks handoffs.
- Added the read-only `kiwe.site-graph.v1` service with admin-only REST access at `/wp-json/dsa/v1/site-graph` and a WordPress 7 Abilities API surface as `dsa/get-site-graph` when abilities are available.
- Added a `Kiwe > Framework` AI connector card and admin-only Site Graph JSON download so non-developers can hand a target site's real WordPress/Bricks/Woo/Kiwe context to an AI without exposing the full plugin or relying on public REST crawling.
- Added non-mutating `kiwe-bindings.json` intake on `Kiwe > Framework` with a PHP-side binding validator, so admins can upload an AI dynamic binding plan and see pass/fail/warning reports against the live Site Graph before any Bricks apply path exists.
- Added `connector-system/` as the third portable brain beside `ui-system/` and `framework-system/`, documenting how accepted Seam/AppShell handoffs become Bricks query-loop and dynamic-data binding plans without giving AI cart/search/auth/checkout/runtime authority.
- Added `kiwe-ai-toolkit/contexts/dynamic-lite.md`, CLI commands, and MCP tools for v5-style dynamic binding passes that consume a target Site Graph instead of guessing site categories, products, pages, Bricks dynamic tags, or query-loop object types.
- Added the `kiwe.bricks-bindings.v1` schema, `validate-bindings` CLI/MCP validator, and a fixture-backed test so dynamic passes can be checked for real Site Graph terms, Bricks query-loop object types, dynamic tags, canonical Kiwe launchers, and non-mutating apply authority.
- Added the `kiwe.bricks-apply-plan.v1` dry-run apply planner plus `prepare-apply-plan` CLI/MCP tooling. It turns a validated binding plan and Site Graph into preflight gates, Bricks query-loop/dynamic-data operations, Kiwe launcher/menu-context operations, manual-review items, and future adapter steps without mutating WordPress.
- Added the same dry-run apply-plan preview to `Kiwe > Framework > AI connector and Site Graph` after binding-plan upload, so admins can inspect planned Bricks/Kiwe operations and preflight gates against the live target site before any trusted adapter exists.
- Added a nonce-protected admin download for the live dry-run apply plan JSON, making the WordPress-reviewed `kiwe.bricks-apply-plan.v1` artifact portable for the next trusted-adapter stage without exposing secrets or writing Bricks data.
- Added the first trusted-adapter staging layer: admins can stage a validated dry-run apply plan as `kiwe.trusted-apply-stage.v1`, storing only a capped Kiwe-owned review candidate with plan hash, gates, blockers, counts, and future apply requirements. This still does not write Bricks/page data.
- Added the trusted-adapter proof layer: admins can run `kiwe.trusted-adapter-proof.v1` against a staged candidate and the current live Site Graph to verify Bricks/adapter capability signals, map operations for future review, surface blockers, and attach proof metadata without saving Bricks or WordPress page content.
- Added guarded future-apply authorization: a proven stage can receive `kiwe.guarded-apply-authorization.v1`, recording human/admin authorization for a future trusted adapter while explicitly refusing to mutate Bricks, WordPress, WooCommerce, or publish content in this batch.
- Added the pre-execution gate: authorized stages can receive `kiwe.pre-execution-gate.v1`, the final non-mutating checkpoint before any future trusted adapter exists. It revalidates stage/proof/authorization hashes and records rollback, rendered-preview, final-confirmation, smallest-mutation, post-apply audit, and browser-smoke requirements.
- Added the trusted execution preview: gated stages can receive `kiwe.trusted-execution-preview.v1`, a rehearsal artifact that maps operations to rollback, rendered-preview, final-confirmation, and post-apply audit requirements without saving Bricks, WordPress, WooCommerce, or publish state.
- Added the final apply confirmation lock: previewed stages can receive `kiwe.final-apply-confirmation.v1` only after an explicit admin checkbox confirms the exact execution preview. The artifact allows a future adapter to be built while still refusing immediate Bricks, WordPress, WooCommerce, or publish mutation.
- Added fresh Site Graph revalidation: confirmed stages can receive `kiwe.fresh-sitegraph-revalidation.v1`, checking the current live Site Graph for Bricks availability, post types, taxonomy terms, dynamic tags, warnings, and blockers before any future adapter is allowed to proceed.
- Added rollback readiness checkpoints: fresh-revalidated stages can receive `kiwe.rollback-readiness-checkpoint.v1`, locking artifact hashes and required rollback captures while clearly marking that no actual Bricks/WordPress revision has been captured or mutated yet.
- Added target resolution: rollback-ready stages can receive `kiwe.target-resolution.v1`, requiring an explicit target post/page/template ID and locking the future adapter scope to that exact WordPress object without saving or mutating content.
- Added rollback capture: target-locked stages can receive `kiwe.rollback-capture.v1`, storing a Kiwe-owned snapshot of the resolved target's WordPress fields plus relevant Bricks/Kiwe/DSA meta before any future adapter mutation. This writes only Kiwe staging metadata and still does not save Bricks/page content or create a WordPress revision.
- Added rendered target baseline inspection: rollback-captured stages can receive `kiwe.rendered-target-inspection.v1`, summarizing the locked target's current post content, Bricks meta shape, estimated Bricks nodes, and operation selector coverage as warnings/manual review before any future adapter mutation.
- Added the minimal adapter shell: render-inspected stages can receive `kiwe.minimal-adapter-shell.v1`, selecting the least-risk future apply route and allowed operation set while still refusing Bricks saves, WordPress updates, publish actions, and WooCommerce mutations.
- Added final save approval readiness: shelled stages can receive `kiwe.final-save-approval.v1`, an explicit-checkbox approval artifact that locks the exact shell, rollback capture, rendered inspection, post-apply audit plan, browser smoke plan, and rollback verification plan without executing a Bricks or WordPress save.
- Added safe connector WordPress Ability surfaces for MCP/AI clients: `dsa/validate-bindings`, `dsa/prepare-apply-plan`, and `dsa/stage-apply-plan` now sit beside `dsa/get-site-graph`, letting capable clients validate, dry-run plan, and stage Kiwe review candidates without saving Bricks, WordPress, WooCommerce, or publish state.
- Added the controlled executor skeleton: save-approved stages can receive `kiwe.controlled-executor.v1`, defining the future adapter interface, pre-mutation checklist, approved operation IDs, and audit/smoke/rollback obligations while explicitly keeping `adapterImplementationPresent`, `actualSaveExecuted`, and `mayExecuteMutationNow` false.
- Added the Bricks controlled adapter planning layer: executor-ready stages can receive `kiwe.bricks-controlled-adapter.v1`, translating approved query-loop, dynamic-field, launcher, and menu-context operation IDs into deterministic Bricks/Kiwe adapter instructions while keeping actual Bricks/WordPress mutation locked until post-apply verification and rollback proof are wired.
- Added post-apply verification and rollback proof planning: adapter-ready stages can receive `kiwe.post-apply-verification.v1`, selecting the smallest future controlled run, recording post-apply render/audit/smoke checks, and proving the rollback restore source from the captured snapshot while still refusing any Bricks/WordPress mutation.
- Source-reviewed local Bricks 2.4 beta AI abilities, query-loop, dynamic-data, HTML/CSS conversion, global-query, Woo setup, and import/export surfaces; updated Kiwe Bricks admin copy/version marker to reflect the 2.4 beta source review while preserving existing Bricks compatibility boundaries.

## 0.5.75 - 2026-07-16

- Completed the Seam/Kiwe Framework integration track: production-safe Seam CSS, canonical vocabulary, protected DSA shadow landmarks, public adoption map, runtime inspection helpers, and DSA-safe public class adoption for low-risk text/price landmarks.
- Exported the Kiwe Framework to Bricks as additive `kiwe-*` variables, the Kiwe Universal color palette, and curated Kiwe Seam global classes/categories while keeping Bricks as page-design authority.
- Added UI-system marketplace/handoff guardrails for theme authors: package validation, whole-handoff validation, adoption-map acknowledgement, standalone preview rules, FBT rail proof, dock mode/shape coverage, optional Links site-score absence, and invalid Seam fixture regression checks.
- Added `tools/ui-theme/audit-seam-adoption.cjs` and `ui-system/integration-proof-2026-07-16.md` so the framework brain can be verified before release prep.
- Renamed `Kiwe > Tokens` to `Kiwe > Framework` because the admin action now pushes the broader framework vocabulary to Bricks, not just raw tokens. The old `kiwe-tokens` admin slug redirects to the new Framework page for compatibility.
- Added `framework-system/` as a portable Kiwe Framework handoff folder for web developers, Bricks designers, and AI assistants. It separates framework usage from `ui-system/`, which remains the AppShell/theme brain.
- Tightened the framework after external review: Seam runtime now supports the flat vocabulary contract, mirrors collapsed state, avoids self-referential scene intensity, implements heading identity classes, and flags shadow-only public classes inside live Kiwe roots. Added `framework-system/HANDOFF-LITE.md`, clarified that Seam-built websites/pages are not Kiwe AppShell themes, and documented Bricks 2.4 beta HTML-to-Bricks conversion as the intended standalone website-preview path.
- Added `framework-system/handoffs/website-builder/` as a one-folder handoff for AI/web developers/Bricks designers building normal websites or pages with Kiwe/Seam. It contains only the practical prompt, token/vocabulary contracts, runtime CSS/JS, and Bricks docs needed for website work.
- Made Seam roles semantic/headless by default and removed the recipe layer entirely for now: `data-role` and `.seam-*` role classes now describe meaning without forcing generic card/button/modal padding, background, border, shadow, radius, flex layout, gap, or color. Bricks export stays focused on tokens, neutral flows, semantic roles, states, tones, motion, and explicit utilities; website art direction belongs in site CSS/classes backed by Kiwe/Seam tokens.
- Added the Seam Class Vocabulary as a neutral/searchable Bricks class library: 21 Kiwe Seam categories and 276 generic class handles covering core roles, content, commerce, navigation, disclosures, tables/data, media, forms, sizes, density, emphasis, placement, aspect, flow controls, and utilities. These classes are exported to Bricks for designers to style; they are not recipes and do not ship a default visual identity.
- Synchronized the root MU loader, nested package version, and package manifest for folder-based MU deployment.

## 0.5.61 - 2026-07-14

- Made the recent Sheet spacing/origin/width controls profile-neutral so Legacy and Prototype 2027 can both use the same shell geometry options.
- Restricted split dock rendering to `Presentation: Dock`; Navigation bar ignores split styling even if the split option is enabled.
- Fixed AI/action icon contrast in Navigation bar and split Dock modes so the emphasized icon remains visible.
- Refined Sheet handle and inset/above-dock corners with rounded bottom corners, stable scrollbar gutter, and a less intrusive sticky grab handle.

## 0.5.60 - 2026-07-14

- Fixed dock ordering so the frontend respects the exact `Kiwe > Dock` drag-and-drop sequence instead of re-centering AI after admin save.
- Added an inset sheet width percent control with a guarded 50-90% range and a 78% default, replacing the cramped fixed-width inset sheet behavior.
- Strengthened Prototype 2027 split-dock AI/action button contrast so the AI icon remains visible inside the emphasized center/action slot.

## 0.5.59 - 2026-07-14

- Added `Kiwe > Theme` Sheet controls for `space around` (`Edge-to-edge` or `Inset / space around`) and `starts from` (`Screen bottom` or `Above dock`) so bottom sheets can match the floating prototype card layout without forcing full viewport width.
- Added `Kiwe > Dock` split style for horizontal Prototype 2027 docks. The existing drag-and-drop dock order remains authoritative; split styling visually groups icons around the emphasized AI/action button wherever the site owner places it.
- Added renderer classes/data attributes for sheet spacing, sheet origin, and dock split state, with CSS scoped to the existing visual-profile/theme contracts.

## 0.5.58 - 2026-07-14

- Added `Kiwe > Theme` visual profiles: `Legacy UI` remains the default preserved baseline, while `Prototype 2027` becomes the isolated prototype-inspired app UI track.
- Scoped the prototype flat styling to the new `dsa-visual-prototype` runtime class instead of applying it globally to every contract-v2 Surface.
- Hardened context rail behavior so checkout, AI, and other relocated controls cannot float in Sheets or Prototype 2027. The rail can only run when explicitly enabled in Legacy Classic.
- Added `data-dsa-visual-profile` and visual-profile classes to the Surface renderer so future marketplace themes can target a profile without replacing the shell contract.

## 0.5.57 - 2026-07-14

- Restored real-world MU deploy tolerance: the package verifier now disables Kiwe only when required runtime files are missing or the manifest itself is unreadable/invalid. Non-critical manifest drift and host/FTP text normalization are logged as diagnostics instead of killing the Surface.
- Improved package failure diagnostics by logging and showing the missing required file sample, and by reporting runnable-with-drift status in `Kiwe > Developer`.

## 0.5.56 - 2026-07-14

- Emergency stabilization release after the first prototype-adoption batch: bumped loader/package/cache-busting version and rebuilt the folder-based MU package manifest.
- Changed dock context rails from default runtime behavior to an experimental opt-in Dock setting. Panel controls now remain inside their owning Surface screen by default, matching the prototype direction and reducing future theme fragility.
- Hardened the custom taxonomy alphabet SQL helper to use variadic `wpdb::prepare()` arguments instead of the array-argument form for broader WordPress compatibility.
- Removed frontend `:has()` selector dependency from the public Surface CSS so visitor UI does not depend on selector-list behavior in older embedded browsers.
- Updated the docs/contracts to treat context rails as optional legacy/experimental geometry instead of a required theme surface.

## 0.5.55 - 2026-07-14

- Began controlled adoption of the external `kiwe-surface-2027` prototype without editing or depending on the `ui/` reference folder.
- Replaced the heavier shadow/glass polish layer with a flatter contract-v2 Surface layer that uses solid token surfaces, hairline separators, stronger badges, and lower-paint hover/active states while leaving Appsite Home and transition screens unchanged.
- Added `Auto` Dock orientation to `Kiwe > Dock` for Desktop, Tablet, and Phone. The Geometry Engine now resolves Auto from measured viewport shape/space instead of user-agent assumptions.
- Added `Kiwe > Search` custom category filters through comma-separated public taxonomy slugs. Configured taxonomies expose a Categories filter and return term archive results alongside Products, Posts, and Authors.
- Fixed Menu table-of-contents clicks by waiting for the shared overlay-close lifecycle before scrolling to the target heading, with hash replacement and scroll-margin protection for dock/admin-bar reserves.
- Updated loader/package versions and package manifest for folder-based MU deployment; no ZIP artifact is required.

## 0.5.54 - 2026-07-13

- Lead handoff release: completed the pre-integration hardening plus controlled htmx/Alpine batch set, then synchronized loader/package/manifest versions for the canonical MU-plugin folder deployment.
- Hardened Schema/GEO JSON-LD output against script-tag breakout by encoding HTML-significant JSON characters before emitting the `application/ld+json` script.
- Removed browser-controlled frontend debug activation through `?dsa_debug=1` and `localStorage DSA_DEBUG=1`; console traces now require server-side diagnostics settings and pass through recursive secret redaction.
- Applied the same diagnostics redaction policy to Bricks mini-cart and add-to-cart inline runtimes.
- Wired the existing `service_worker` setting into the PWA runtime so the manifest can remain available while the service-worker endpoint/register path is disabled and stale Kiwe workers/caches are retired.
- Added latest-response guards for cart, checkout, lazy presentation, and account subview rendering to reduce stale async repaint races.
- Tightened SecureTrack containment before htmx/Alpine work: unauthenticated `stp_*` runtime bypasses are no longer broadly exempt, webhook URLs fail closed to HTTPS public hosts only, and CSV exports neutralize spreadsheet formula injection.
- Added Batch 1 htmx/Alpine foundation with local vendored htmx `2.0.10` and Alpine `3.15.12`, default-off Developer gates, sanitized/exportable enhancement settings, frontend enqueue handles, and public runtime capability metadata.
- Added Batch 2 and Batch 3 pilots: htmx now refreshes the Developer package-proof fragment through a nonce/capability-guarded admin AJAX endpoint, and Alpine is limited to local checkbox preview state inside the Developer enhancement card.
- Added a source contract for the htmx/Alpine boundaries so future work keeps these libraries local, gated, and out of PhoneKey/auth, checkout/payment, cart reconciliation, service-worker, history, focus, and Surface lifecycle authority.
- Corrected the MU release workflow after lead review: deployment remains the root MU loader plus the `dsa/` package folder, with no ZIP artifact required.
- Fixed page-level first-cart confetti by rendering cart celebration layers against the document body when no Cart/Checkout overlay is open.
- Preserved cart-mutation intent across WooCommerce fragment event bursts so `added_to_cart` cannot be overwritten by a later non-mutation refresh before first-cart confetti logic runs.
- Improved Appsite Home dismissal on laptops and desktops with trackpads: ArrowDown/PageDown/Space now dismiss the screen, precision wheel gestures accumulate reliably, and the prompt advertises the keyboard path.
- Scoped the Developer package-proof htmx refresh control so it is visible only when the htmx enhancement gate is enabled; otherwise the server-rendered static proof remains visible with explanatory copy.
- Hardened delegated Surface/Admin event handlers so non-Element event targets cannot break click/drag delegation through direct `event.target.closest(...)` calls.
- Added a lightweight modern app-shell visual layer for contract v2 surfaces: dock glass, sheet/classic panel materials, app-card/buttons, and Appsite Home styling now consume existing tokens without adding runtime work or new blocking assets.
- Updated the package manifest hashes for the edited source files and kept loader/package/manifest synchronized at `0.5.54`.
- Reopened htmx/Alpine as a controlled integration track after the earlier `0.5.43` rejection; adoption is now limited to server-owned fragments and isolated local UI state, not PhoneKey/auth, checkout/payment authority, or the Surface shell state machine.

## 0.5.53 - 2026-07-06

- Restored first cart-add confetti through a commerce-aware target that works from Cart, Checkout, and page-level cart mutation events.
- Centralized AI/push/permission notification dismissibility so ordinary notifications share swipe dismiss behavior while required-action prompts stay locked.
- Fixed Sheet checkout scroll origin so the first WooCommerce checkout fields, including first name, are reachable instead of starting above the visible sheet.
- Parked the remaining vertical full-height Navigation bar scroll/click interference in the UI audit instead of tracking it as fully fixed.
- Extended UI contracts for notification dismissibility, confetti targeting, and Sheet checkout scroll geometry.

## 0.5.52 - 2026-07-06

- Aligned Surface presentation CSS with the UI token contract without changing shell geometry or runtime ownership.
- Fixed reduced-motion handling so unread AI launcher ring motion is suppressed together with the badge pulse.
- Moved Search, Saved, notification, and iOS install headings to readable UI text tokens instead of active-state color.
- Tokenized approved semantic color paths for auth errors, checkout errors, logout, cart prices, loader title, and Classic radial glows.
- Normalized Surface control font stacks to `--kiwe-font-ui` and standard browser font weights.
- Added a WordPress-native admin accent alias so LPM and Theme admin accents follow `--wp-admin-theme-color` with the core blue fallback.

## 0.5.51 - 2026-07-05

- Bumped the coherent MU loader/package/cache-busting version to `0.5.51` so the corrective surface and checkout fixes are visible after deployment.
- Repaired Sheet-mode bottom handle geometry so Links and checkout sheets center the grabber on the visible panel instead of inheriting a shifted width.
- Scoped Sheet overlay height to the visual viewport and preserved vertical page gestures behind inactive full-height side navigation bars.
- Restored relocated Profile dock-context actions so Downloads, Addresses, and Password open their owned sheets from the desktop context rail.
- Persisted complete, valid logged-in billing and shipping draft address groups to WooCommerce customer addresses without changing final checkout authority.

## 0.5.50 - 2026-07-05

- Reasserted the cache-safe boot contract: the initial payload now carries neutral protected-flow state and public-only commerce availability/routes/settings, while live cart, protected-flow, and personalized commerce state hydrate through the private no-store runtime endpoint.
- Migrated DSA cart mutation throttles and Search analytics dedupe to the shared atomic rate limiter, and made Search result caching object-cache-only.
- Hardened controlled editorial host validation for current-host staging domains and gated the legacy `/fragment` client path behind the server fragment-navigation policy.
- Restored the strict RC9B payload contract by moving Menu, Saved, Games panel, notifications, iOS install, and dynamic Appsite Home markup into the pure first-use `surface-panels.js` presentation module.
- Extended RC5 and RC6 source contracts so neutral commerce boot, neutral protected-flow boot, cart throttles, Search result caching, and Search analytics dedupe cannot regress silently.

## 0.5.43 - 2026-07-05

- Added a first-class tablet Dock profile and normalized mobile/tablet/desktop geometry state for themes and marketplace modules.
- Consolidated Dock placement controls into clear Desktop, Tablet, and Phone cards.
- Replaced device-duplicated Navigation bar placement with one runtime-state CSS contract while retaining internal safe-area padding.
- Added an accessible Sheet handle with directional drag dismissal through the shared Surface lifecycle.
- Sheets no longer close from empty panel or backdrop clicks; Classic click-away behavior remains unchanged.
- Kept AI geometry equal to other Dock controls and improved long cart/FBT title containment.
- Reviewed and selectively absorbed the external UI proposal; HTMX, Alpine.js, repeated selector stacks, and a second deploy tree were rejected.
## 0.5.42 - 2026-07-05

- Removed the historical Kiwe Surface and Attributes menu entries; App, Dock, Theme, Games, Links, Search, Menu, and Developer now expose settings according to runtime ownership.
- Added an explicit Dock or Navigation bar presentation. Navigation bars fill their viewport axis, attach to a selected device-specific edge with zero outer gap, and retain safe-area padding inside.
- Isolated Classic-only visual controls from Sheet-only controls and stopped Sheet mode from receiving Classic glass, material, and directional motion classes.
- Made partial App, Theme, Menu, and Dock saves preserve settings owned by other admin pages.
- Moved PWA/permission journeys to App and production readiness plus builder-neutral attribute references to Developer.

## 0.5.35 - 2026-07-04

- Reproduced the Bricks Search-close regression on the live Hostinger shop and traced it to Kiwe's synthetic overlay-history cleanup leaking a `popstate` into Bricks.
- Programmatic Surface history release now stops third-party history handlers because it is overlay cleanup, not page navigation.
- Search now persists Bricks' native filter snapshot after the explicit `surface:history:released` lifecycle event rather than racing the pending history operation.
- Added source and browser contracts for the corrected history ownership boundary.

## 0.5.34 - 2026-07-04

- Made DSA-to-Bricks Search persistence own the post-close lifecycle instead of relying on delayed repainting.
- After a Surface close releases its synthetic history entry, DSA now performs one authoritative Bricks filter request and stores Bricks' native selected-filter and instance-value history snapshot.
- Extended the UI conformance harness to require durable Bricks history state as well as the visible filtered result.

## 0.5.33 - 2026-07-04

- Fixed the Bricks 2.3.7 Search bridge race where an older unfiltered query response could replace the DSA-filtered page results after the Search Surface closed.
- DSA now follows Bricks' native Filter Search sequence by aborting an in-flight query before registering and fetching the new term.
- Bridge reconciliation now repairs both stale input values and a dropped Bricks selected-filter registration, including a bounded check after the Surface closes.
- Extended the UI conformance harness to prove request abort, selected-filter recovery, close persistence, cards, alphabet drill-down, and product quick-add together.

## 0.5.32 - 2026-07-04

- Restored the RC5 cache-safe boot contract after the live regression sweep found that emergency hotfixes had reintroduced a session REST nonce and personalized PhoneKey/cart state into cacheable page HTML.
- Browser runtime hydration now uses a private, same-origin `admin-ajax` read. WordPress can authenticate existing login cookies there without embedding a user nonce in the reusable shell.
- The REST hydration route remains available for diagnostics; both hydration transports retain private/no-store, cookie-varying responses and cross-site rejection.
- PhoneKey now emits a neutral boot shape and receives identity, cart, admin capability, and fresh REST nonce only through private hydration.

## 0.5.31 - 2026-07-04

- Fixed a cross-admin settings bug where saving any non-Search Kiwe form could silently disable Products, Authors, progressive alphabet, product quick-add, context awareness, and the Bricks Search bridge.
- Added a one-time, signature-specific recovery for installations already collapsed to the unintended Posts-only state. Deliberate Search configurations are preserved.
- Search REST responses now declare enabled families and alphabet capability so live certification can distinguish disabled configuration from an empty catalog.
- Extended the RC13 public Hostinger preflight with Search capability-state diagnostics.

## 0.5.30 - 2026-07-03

- Recovery: completed the interrupted release so package proof and runtime files are coherent again; Kiwe no longer disables itself because edited files are missing from the generated manifest.
- Fixed stale WordPress REST nonce recovery across Cart, Saved, notifications, metrics, account reads, uploads, and other DSA runtime calls. A rejected cached nonce is refreshed once through the same-site nonce endpoint before the action is retried.
- DSA Search no longer sends a WordPress login nonce because search is a public same-site read. Cached HTML can no longer disable search with rest_cookie_invalid_nonce.
- Runtime hydration keeps logged-in identity when its nonce is current and refreshes once when cached HTML carries an expired nonce.
- PWA service workers now treat DSA assets and dsa/v1 REST traffic as network-fresh/no-store while preserving bounded offline fallbacks.
- Added Kiwe > Developer with targeted Kiwe runtime cleanup, this-browser service-worker/cache cleanup, portable settings export, and a separate configuration-only reset that preserves users, orders, PhoneKey credentials, analytics, and SecureTrack data.
## 0.5.29 - 2026-07-03

- Hotfix: hardened normal visitor runtime against host/page cache serving stale HTML. Runtime hydration, cart/search REST reads, cart/auth mutations, metrics, nonce refresh, and health probes now use explicit no-store headers plus a unique runtime cache marker.
- Hotfix: PhoneKey now forces a fresh runtime hydration and nonce refresh before surfacing cookie-check failures, reducing stale-page false failures after deployment or cache restore.
- Hotfix: DSA Search now receives the refreshed runtime nonce so cached boot payloads cannot leave the search module with stale credentials after hydration succeeds.
- Note: if a host is still serving an older script tag such as `surface.js?ver=0.5.26`, purge Hostinger/LiteSpeed/page cache once after upload so the browser can load this package.

## 0.5.28 - 2026-07-03

- Hotfix: added a browser-side Kiwe health report for Hostinger/live-site debugging. Open any page with `?dsa_debug=1` or run `await DSA.healthCheck()` in the console to verify boot payload, REST nonce, runtime hydration, cart/search endpoints, and lazy module asset availability without exposing cookie values.
- This does not change normal visitor behavior; it gives deployment proof when cart/search/PhoneKey/AI appear empty after upload so stale cache, mixed versions, blocked REST, or missing module assets can be identified directly.

## 0.5.27 - 2026-07-03

- Hotfix: restored critical first-paint PhoneKey, account, cart, protected-flow, and commerce state in the boot payload. Runtime hydration remains a refresh path, not the only source of live visitor state.
- This prevents empty cart/search/profile/AI states on hosts where hydration is delayed, cached, or blocked before the first interaction.

## 0.5.26 - 2026-07-03

- Hotfix: bootstrap now carries a REST nonce so cart, search, and PhoneKey can recover even if runtime hydration is delayed or rejected.
- Hotfix: same-site REST origin checks now accept the current request host as well as `home_url()`, covering Hostinger temporary/staging domains and www/non-www access without allowing cross-site mutations.
- Hotfix: PhoneKey retries once with a refreshed REST nonce when a cookie nonce fails during the first secure action.

## 0.5.25 - 2026-07-03

- Added deterministic full-package SHA-256 inventory and cached runtime verification.
- Added release metadata, compatibility matrix, CI contracts, upgrade/rollback runbook, and production-oriented README.
- Preserved fail-open WordPress boot behavior for incomplete or mixed-version uploads.

## 0.5.24 - 2026-07-03

- Added bounded WordPress 7 Abilities and a feature-detected Interactivity API bridge.

## 0.5.23 - 2026-07-03

- Closed source-level SEO, AdSense, consent, no-JS, and cache compatibility contracts.

## 0.5.22 - 2026-07-03

- Completed thin first-use presentation modules and the 71-variant UI conformance baseline.

## 0.5.12 - 0.5.21

- Closed mutation authorization, reward/commerce abuse, identity recovery, crypto, cache-safe boot, shared-host write budgets, PWA/Push efficiency, runtime boundaries, and the initial thin Surface milestones.

Earlier experimental history is preserved in the architecture document rather than reconstructed as release claims.
# 8.0.0-rc.84 — native React Team and Identity surfaces

Local candidate only. The opt-in People and Business identity screens now have same-origin WordPress React clients over the existing bounded Team and Design Context authorities. Identity tiles edit the native site name, tagline, logos, site icon and business classification. People cards disclose separate WordPress, Kiwe and WooCommerce profile sections while retaining title, membership and order writes. Both journeys use explicit projections, nonce/origin proof, stale fingerprints, readback and recoverable lost-response handling. Added a 22-area feature inventory and native admin-owner map that fail on unmapped controls and require native plus browser receipts before a stable launch claim. RC84 has not been committed, pushed, signed or deployed; the lab and Ascendants remain unchanged. [Batch report](docs/TEAM-REACT-NATIVE-RC84-2026-09-10.md).
## 8.0.0-rc.148 — AI assistance workspace

- Connect the existing client SEO and SecureTrack preferences, owner permissions, global request gate and shared request/token allowance to a dedicated role-aware React workspace. Provider credentials stay in protected technical setup; the client response never includes them.
- Preserve the original Kiwe AI settings and preference authorities. Owner controls use an allowlist and stale-state check; client controls continue through `AI_Feature_Policy`. No public visitor hook or automatic provider request was added.
- Focused permission and responsive browser checks pass locally. Disposable-host acceptance and rollout status are recorded in [the RC148 report](docs/AI-WORKSPACE-RC148-2026-09-20.md).
## 8.0.0-rc.164 — unified client navigation and article view actions (lab candidate superseded)

- Keep Home as one capability-derived bento grid across desktop and phone, with Seam-derived private spacing. Move active WordPress/Kiwe admin notices behind a counted header bell and render them only in the Notifications task.
- Open the public Kiwe Profile DSA from the Account control. Published articles gain public-view actions on their cards, in editing, and after a confirmed save; WordPress remains the permalink and publication authority.
- Use the website's own logo/tagline in the shared Notifications, Guest and Commerce document header. [Batch report](docs/WORKSPACE-NAVIGATION-RC164-2026-09-25.md).
## 8.0.0-rc.165 — explicit Profile DSA entry in clean-conversion mode

- RC164 lab acceptance found that Account reached a bare public page when the lab's clean-conversion mode suppressed the Surface. Permit only an explicit `kiwe-screen=profile` GET/HEAD document to register the existing Surface and mark that document private/no-cache. Keep ordinary conversion pages bare, and preserve the existing `kiwe-auth=1` route.
- Route the contributor's Profile Home tile to that same DSA entry instead of WordPress `profile.php`. [Lab correction](docs/WORKSPACE-NAVIGATION-RC165-2026-09-25.md).
- The complete local baseline, verified 426-file package, exact document-policy checks and 14 authenticated lab-browser checks pass. RC165 is active on the disposable lab with RC164 private recovery; temporary public files/jobs are retired. Ascendants remains RC55.4 pending a separate production go.
## 8.0.0-rc.166 — shared private-screen canvas candidate

- Replace independent React task headers with one site-branded, role-aware WorkspaceHeader across Team, content groups, DSA Menu, Posts, Identity, Pages/Design Library, Guest, Notifications, Commerce, AI and SEO. The native WordPress/WooCommerce writers and permissions remain authoritative.
- Project Seam spacing and radius tokens into one private screen stylesheet for page rhythm, tabs, controls and Metro tiles. Preserve full-width editing on small screens where two-column cards would crowd forms.
- Make content-group search visibility respond immediately and restore its prior state if the native save fails. Add a deterministic 11-document source/build inventory and responsive browser checks. This is the shared canvas pass; detailed task cards still need route-by-route visual and native acceptance before production.
## 8.0.0-rc.167 — lab alert-count correction and Team tile refinement

- Preserve the real website-alert count when WordPress localizes the count as a numeric string. The RC166 disposable-lab browser check found zero in React headers while Notifications had two active alerts; the shared header now parses that scalar safely.
- Present the collapsed Team invitation as a compact action tile, give account editing room in its expanded panel and use two readable desktop person columns. The underlying WordPress invitation and team writers are unchanged.
- RC166 was briefly installed on the disposable lab for acceptance and is retained as private recovery; it is not a production release. [RC167 follow-up](docs/WORKSPACE-DESIGN-SYSTEM-RC167-2026-09-25.md).
## 8.0.0-rc.168 — consistent task alert badge candidate

- Keep the recent Home/Notifications WordPress notice count for the same signed-in REST nonce in short-lived browser session storage. React tasks can show the count even when `admin_notices` varies by WordPress screen. Notifications reads its server-rendered count directly. No public script, database row, extra request or message content is stored.
- RC167 installed with matching assets but the live bell remained zero on Team/Notifications; it is retained as private lab recovery and is not accepted. [RC168 follow-up](docs/WORKSPACE-DESIGN-SYSTEM-RC168-2026-09-25.md).
## 8.0.0-rc.169 — Home app owns the cross-task alert snapshot

- Move alert-count handoff into Home's already-running private app. Its existing localized task data now carries the native notice count and viewer ID; the app stores only the count and timestamp for that viewer. React task headers use the same viewer-scoped key for a five-minute navigation badge and Notifications can refresh it from its server-rendered notice heading.
- The RC168 lab showed Team's badge correctly but Categories, which enters through `edit.php`, still showed zero. RC168 remains private lab recovery and is not the accepted candidate. [RC169 follow-up](docs/WORKSPACE-DESIGN-SYSTEM-RC169-2026-09-25.md).

## 8.0.0-rc.170 — shared Metro tile grammar

- Extend the Categories tile treatment across Posts, People and Design Library through the shared private screen layer: five accessible pastel surfaces, clear record hierarchy, quiet action edge, consistent borders/shadows and reduced-motion behavior. On narrow screens, the final tile fills a row when a two-column bento would leave it cramped.
- Keep the public team title and membership controls on each People tile while moving detailed WordPress/WooCommerce account tasks behind an explicit disclosure. Native roles, owners, writers and routes do not change. Post tiles still have no image previews.
- [RC170 UI acceptance](docs/WORKSPACE-METRO-TILES-RC170-2026-09-25.md) records the responsive/local and disposable-lab evidence; Ascendants remains a separate production decision.
## 8.0.0-rc.173 — Store task tiles and workspace UI coverage

- Give role-permitted Store settings responsive Metro task entrances; hide them during product and order editing instead of displaying disabled controls. Services categories and store tax links now share the same private tile grammar.
- Record the client dashboard route and acceptance inventory in [RC173 UI coverage](docs/WORKSPACE-UI-COVERAGE-RC173-2026-09-25.md). This is a bounded UI pass; no WordPress or WooCommerce writer changed.
## 8.0.0-rc.174 — Product task navigation

- Replace the long product-edit switch strip with compact role- and record-eligible Metro task tiles. The current task is marked; unsupported tasks are absent; returning to products restores the overview controls.
- Record the live product editor's raw HTML description as a separate content-format issue for the next editor pass. [RC174 UI report](docs/WORKSPACE-PRODUCT-TASKS-RC174-2026-09-25.md) distinguishes this navigation change from a complete product editor sign-off.
## 8.0.0-rc.181 — shared phone header and focused workspace states

- Restore compact shared header actions across older client screens where more specific legacy selectors enlarged them and forced three phone navigation rows.
- Keep WordPress website alerts behind the Notifications bell as a closeable sheet, and guide clients from an empty selected Design Library to the records they can include in Design Context.
- RC181 was a diagnostic build superseded by [RC182 UI acceptance](docs/WORKSPACE-UI-ACCEPTANCE-RC182-2026-09-25.md) and [RC187 role acceptance](docs/WORKSPACE-ROLE-ACCEPTANCE-RC187-2026-09-25.md).
## 8.0.0-rc.192 — service draft clarity and public link

- Hide the invalid “Remove plan” action from a single-service editor, and give published connected service cards their native WordPress public link. No separate URL inventory or record writer is added.

## 8.0.0-rc.191 — opt-in native service source for new sites

- Add an explicit first-service transition from an empty plan to WordPress-owned service posts and hierarchical service categories. Existing plans, configured external sources and preexisting service collections are never silently converted or replaced.
- Register the native type and taxonomy only for sites that selected them. The new source uses native capabilities, REST, revisions and permalinks; the one-time activation verifies state and refreshes rewrite rules. Ascendants remains untouched.

## 8.0.0-rc.190 — native record-card SEO and visitor-menu controls

- Posts, Woo products and connected native services share one private `Indexable` and configured visitor DSA `Show in menu` card control. Unconnected service plans show neither switch because they have no public URL or native SEO/menu owner.
- The indexing writer updates the active Kiwe SEO or Rank Math robots metadata, preserves unrelated directives, and keeps native/Rank Math robots and sitemap output aligned. The menu writer uses WordPress nav items with capability checks, exact DSA configuration, stale snapshots and readback.
- Add focused native WordPress role, stale-write, SEO and menu journeys. Launch batch #17 remains open for actual lab acceptance and the native new-site service category source; Ascendants is unchanged.

## 8.0.0-rc.189 — one creation entrance per task

- Put Pages and Store draft creation behind a top `+ New` action, matching Posts, Services and Categories. The forms still use their original WordPress/WooCommerce writers and are absent until opened.
- Remove the redundant Product categories Home tile for client Administrators; their unified Categories tile already includes product groups. Keep the direct product-category task for Shop Managers, who cannot manage post groups.
- Rebuild the shared Seam-spaced workspace presentation and repair the synthetic workflow fixture's WordPress visual-editor shim so the Store journey is exercised again.
- The record-level SEO/menu controls and a native category source for plan-only services remain open in launch batch #17. This release does not display a switch without a verified native writer.

## 8.0.0-rc.188 — Services and category card controls

- Give client Administrators a direct Services Home tile and a top-placed New service action. A saved service activates the existing Design Context connection; the old Offer services gate is no longer a client form step. Keep native service records and unconnected Design Context plans under their original writers.
- Use the unified Categories screen for configured service taxonomies. Category cards present Indexable and Show in menu controls; the latter changes only an actually configured visitor DSA menu through the native WordPress menu writer with stale-write and readback checks. Pages use the same short control labels.
- Keep the future post/product/service record-card SEO and menu parity as an explicit launch batch rather than displaying switches without native authority.
## 8.0.0-rc.193 — Frontend navigation groups and shared card placement

- Show WordPress menu groups as ordered client-facing Frontend navigation cards, with explicit visibility, link limits, new-group creation, bounded destination search and native link labels.
- Reuse one menu-placement picker for post, page, product, service and category cards. Keep indexing under existing WordPress/Kiwe SEO authority; prioritize menu and indexable records within each bounded result page.
- Preserve existing WordPress links when a group limit changes, and project configured group limits into the public DSA without loading extra visitor queries.
## 8.0.0-rc.194 — consistent indexing controls

- Align Page and category Indexable controls with the shared two-state card switch used in Posts, products and Services. Keep each native WordPress/SEO writer and permission check unchanged.
- Limit content-card menu placement to groups currently visible in the DSA; hidden WordPress menus remain available in Frontend navigation without making a card appear publicly linked.
## 8.0.0-rc.204 — Navigation entrance and Guest work split

- Restore the separate Frontend navigation card in Setup while keeping Menu categories in the unified Categories area. Both use the existing WordPress menu authority.
- Move Guest contribution availability to a focused Setup card and incoming applications/reviews to Daily. Contributors keep their own outgoing submissions under My contributions in Work. Existing Guest decisions and writes retain their role gates and native records.
- Add focused Home, Guest browser and PHP role/read-only checks. [RC204 report](docs/NAVIGATION-GUEST-SPLIT-RC204-2026-09-27.md).
## 8.0.0-rc.205 — One SEO form and connected editor images

- Label the Setup card Guests, group Woo product image and gallery at the top of editing, and expose the native short description without changing full product copy.
- Use one SEO popup for eligible content, category archives and images; show the same editable native fields on SEO assistant cards, with image previews and post/media/date filters. Kiwe AI suggests, retries with prior wording and waits for explicit Save; manual editing remains available without AI.
- Make pristine New service Close work immediately and retain changed-service discard protection. [RC205 evidence and limitations](docs/SEO-EDITOR-WORKFLOW-RC205-2026-09-27.md).
## 8.0.0-rc.216 — Writing recovery, tag categories and Users

- Put visible Bold, Italic, Underline, Strikethrough and link controls beside the WordPress article blocks, with a recovery action and short autosave pause for an existing Post draft.
- Let Post and Product Organize create a tag category, assign a new native tag to it and select its bounded tag bundle. Client labels use “tag category” while native tag identity and assignments remain unchanged until record save.
- Show authorized WordPress autosaves in the Revisions timeline, compare full saved/recovery writing and excerpt with current content, and expose reviewed Post/Page restore or own-recovery discard. Saved history is retained; Product/Service versions remain preview-only.
- Add Users to the shared People screen, showing native role and join details, PhoneKey verification, SecureTrack last activity and protected account actions. Reuse WordPress account roles, recovery, password and sessions, and reject suspended accounts at WordPress and PhoneKey sign-in.
## 8.0.0-rc.226 — Encrypted website settings snapshots

- Add Setup → Backups with separate WordPress, Kiwe and optional WooCommerce settings selection, private encrypted server copies, computer download and reviewed same-site upload/restore.
- Preserve unset defaults and native theme-logo choices; reject changed themes, missing image/page dependencies and stale reviews. Retain an encrypted before-restore copy, confirm native readback and roll back failed writes without overwriting a concurrent change during preparation.
- Restrict backup tasks to the technical owner and client Administrator. Show host backup status and cooldown as unavailable without a supported provider connection. This first unit excludes content, templates, media binaries, accounts, orders and secrets; Google Drive and content/media recovery remain pending.
## 8.0.0-rc.227 — Correct snapshot download URLs

- Pass a plain, nonce-bound backup download URL to the React client. RC226's HTML-escaped URL broke the native download query; preserve the encrypted settings and reviewed restore implementation.
- Refresh the shared site identity from native readback after a settings restore, so restored names, taglines and logos appear immediately.
## 8.0.0-rc.228 — Familiar settings restore labels

- Show the existing client field names, such as Short tagline, Main logo and Currency, in restore review instead of raw WordPress option names. The encrypted format, native settings writers and permission boundary are unchanged.
## 8.0.0-rc.290 candidate — bounded schema and exact redirects, 7 October 2026

- The existing schema owner emits one graph. Supported source news, article, organization, person, image and FAQ graphs retain live native variables; the approved homepage organization joins that owner. Ordinary visits create no schema transients.
- Managers can review, confirm, resume and undo bounded schema/redirect imports through an authenticated backend. Imports preserve Rank Math records, refuse unsupported effective behavior and protect newer native edits. Public redirects remain disabled until explicitly activated.
- Exact redirects use a dedicated unique-hash index, bounded chain checks and atomic pending-to-active publication. Ordinary visits perform no redirect DDL, hit-counter writes, 404 logging or URI-cache writes; native old-slug handling remains intact.
- Accepted: 67 local structured, 61 native import/SQL, 60 actual Rank Math and 24 final owner checks; all 118 current release gates have composed coverage. The verified 499-file/502-member candidate, twelve-check independent retirement and API root25/sole-cron readback pass. [Evidence and remaining scope](docs/SEO-STRUCTURED-RC290-2026-10-07.md). Full provider-removal readiness, client controls, selective backup integration and HTTP/resource qualification remain STSEO-7/8. The candidate is unsigned and uninstalled; Ascendants and the served lab are unchanged.
- A focused homepage proof exposed a native last-post query for optional collection dates. Collection schema now omits that clock. The private RC289 artifact stays frozen as an intermediate candidate; RC290 carries the correction, with affected acceptance recorded separately.
## 8.0.0-rc.417 — 2026-10-23

Start the existing private runtime read in the early public head, alongside page assets, and consume it once in the main AppShell. Keep session cookies, same-origin validation and no-store responses; discard stale, mismatched and departing-document requests. Explicit refresh, restored pages and nonce recovery retain fresh reads. A freshly confirmed guest uses the existing browser Saved shelf without requesting the server's always-empty guest list; signed-in or uncertain identity retains the native server read. Home, transitions, content and commerce owners are unchanged. Signed RC417 passes 173 current release gates, native lab/live preservation, browser cart/search and complete retirement. Cold/personalized full-page response remains explicit follow-up work. [Evidence and limits](docs/STARTUP-OVERLAP-APP117-2026-10-23.md).

# 8.0.0-rc.419 — invariant native loop styles (lab)

- Reuse static Bricks card styles during CSS generation, retaining the complete native result/history for content rendering. Dynamic styles and unsupported trees retain the original loop.
- Signed RC419 passes native lab installation, cart, capability and preservation checks; production remains RC417. Paired CPU/render measurements, source qualification and remaining waiting costs are recorded in [APP118](docs/PERFORMANCE-APP118-RC419-2026-10-23.md).

# 8.0.0-rc.442 — settings cleanup candidate, 25 October 2026

- Browser review also consolidates the independently registered SEO child links under WordPress → Kiwe, retaining their native registration and App editing homes.
- Distinguish notification preferences from the notification inbox in Screen text. Store 1.1.4 uses visible native On/Off choices in plain settings sections; Guest 1.1.3 receives the updated shared build. Earlier private RC440/441 artifacts and failed test/operator receipts remain immutable evidence.
- Final full source177+four syntax groups, native63 role/menu/save checks,13 actual public app-entry checks and desktop/phone browser review pass. Exact original business state, protected recovery and temporary-input/job retirement are verified. Founder-approved AP130 now runs Core442/Store1.1.4/Guest1.1.3 on National and Dharwad with original settings/data, other Apps and Woo11.2.1 retained. Actual guest checkout, client responsive review and protected recovery/retirement pass. [Live acceptance](docs/SETTINGS-HOME-RC442-LIVE-2026-10-25.md).

# 8.0.0-rc.440 — settings cleanup candidate, 25 October 2026

- Consolidate Kiwe-owned WordPress menus into Dashboard and owner-only Technical tools; old read entrances open their canonical Kiwe tasks while registered capabilities, write handlers and native WordPress/Woo/Bricks menus remain.
- Add missing Search and Screen text controls to App settings and stock/related-product/add-button presentation to Store, using selected native settings patches. Keep unique technical editors and dormant values.
- Route verified staff manifest launches into the existing role-aware dashboard, retain customer/guest and content-link flows, and reuse the existing functional App activity owner through a small private script. Private dashboard HTML stays uncached.
- Future Google, Meta and expanded MCP are planned as optional Apps. Source qualification and lab acceptance are in progress; production remains RC439 and a new named rollout approval is required.

## 8.0.0-rc.453 — 29 October 2026

The final Kiwe1 candidate retains Core452's community testimonials, named native forms, required Auth/Security Apps and contextual Menu Edit. Forms now accepts the text-valued native WordPress notification ID, opens the intended private message, and keeps the complete inbox behind it. The PhoneKey engine and Store1.1.8 remain unchanged. Publication and native/browser acceptance are recorded separately in the completion ledger.
