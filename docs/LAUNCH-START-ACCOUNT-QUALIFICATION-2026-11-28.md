# Kiwe Launch accounts and Start qualification

28 November 2026. The candidate extends `522630e` in Museintel/kiwe. Launch owns buyer credentials and email verification. The browser opens the native Launch account from Start, and Launch hands the signed-in buyer back to the selected Start project using an expiring, single-use POST ticket. The Key sign-in remains available for the closed owner pilot.

An account-only setting allows the native route to rehearse verification, reset and returning sign-in before the domain registrar and payment configuration are present. This reuses the same account database and route planned for native checkout. Account mode suppresses purchase controls and denies the legacy checkout entry.

| Verification | Result |
| --- | --- |
| Local Start | 39 tests passed for purchase delivery, project ownership, existing pilot and scoped MCP access. |
| Local Launch browser | A returning buyer signed in from Start and reopened the exact project for each of their two website purchases. Signup, one-time verification, password reset and invalidation of the original Launch session passed in account-only mode. The Pass stayed in the Launch account and the cross-account checks passed. |
| Hostinger Start and PHP | 11 targeted Start tests passed on Node 22.23.5. PHP 8.2 delivered the simulated WooCommerce receipts over a private Unix socket, preserved one project per entitlement, and verified the Pass and referral billing boundaries. The TCP fixture had encountered Hostinger’s local PHP network restriction. |
| Hostinger mailbox | Both native Launch account messages reached the managed mailbox. The proof consumed the signup code, reset the same synthetic account, retired its old Launch session and signed in again. The temporary scoped credentials were revoked. [Hostinger Mail API](https://github.com/hostinger/mail-api-php-sdk/blob/main/docs/Api/SendApi.md) |

Public Start currently serves Key pilot sign-in. Kiwe Launch’s native account URL remains unpublished. Activate both ends together using the native account route, its durable private store and the dedicated Start purchase credential. Payment, provider callbacks and the production buyer journey belong to the Razorpay billing rehearsal before public sales.

The repository-wide SEAM registry check also failed on the original `522630e` checkout. The separate generated refresh prepares the registry for GitHub checks while preserving prior pinned versions.
