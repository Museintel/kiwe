# Kiwe Launch Razorpay Test Mode rehearsal

28 November 2026. The Launch account and billing candidate was tested from `5d97d91` in an isolated WordPress lab using WooCommerce 11.3.1, Bricks 2.5 beta, the official Razorpay WooCommerce gateway, and an isolated Start database. The live store uses Bricks 2.4.5 and its catalogue was still in draft when inspected.

| Flow | Evidence |
| --- | --- |
| Portfolio direct | ₹5,748 captured by Razorpay Test Mode. WooCommerce recorded the exact payment and returned to Thank You. Rechecking the receipt reused the same Start project. |
| Portfolio referred | ₹5,148 captured after an approved partner with a paid Pass shared a link for the matching buyer and domain. The buyer returned to Thank You and the paid receipt created the buyer’s Start project. |
| Freelancer Pass | ₹1,499 captured and returned to Thank You. The Pass remained on the Launch account. |
| Checkout failure and retry | Razorpay recorded a failed Test Mode payment and WooCommerce kept the order unpaid. Retrying that same order produced one capture, a Thank You return and one Start project. |
| Monthly renewal | The current ₹479 Portfolio mandate was created for the date after the prepaid year and cancelled in Razorpay Test Mode. On the referred purchase, the partner’s paid Pass ended before the first monthly bill and Kiwe correctly scheduled the standard ₹479 monthly rate. That mandate is awaiting authorization. Two earlier ₹700 renewals were independently read back as captured payments on consecutive paid invoices for the previously tested plan. |
| Annual renewal | The annual ₹1,499 Pass mandate was created for the date after the prepaid year. The documented Standard Checkout test card flow completed its mock bank authorization. Both Razorpay and Kiwe reported the mandate as authenticated with zero paid annual renewal invoices. |
| Refund and webhook handling | Razorpay processed the current ₹5,748 test refund and Launch reconciled it while retaining the existing Start project. A synthetic signed webhook carrying those independently verified refund facts was rejected with an incorrect signature and credited once across two valid deliveries in a copied ledger. |
| Partner withdrawal | The copied ledger used the captured referred order and simulated one completed month after verified delivery. It accrued ₹25 and completed request, review and payout recording using a synthetic transfer reference. A repeat did not book a second withdrawal. |

The native WooCommerce purchase regression suite passed again. The older ₹8,400 Test Mode Payment Link was paid and the ₹7,200 link expired unpaid. Those links belonged to the previous checkout and prices.

The isolated Plum Giraffe HTTPS receiver uses this candidate’s `KiweBilling::ingest` with a copy of the test ledger. It limits processing to the two current test subscriptions and permits read-only Test Mode invoice lookups. A synthetic event with the API-verified annual subscription snapshot returned HTTP 401 with a bad signature. The same event sent twice with the correct signature returned HTTP 200 both times and produced one ledger entry. No Razorpay-origin events were recorded when checked. The temporary receiver expires 30 November 2026 at 9:19 p.m. India time. Its signing secret and setup details are kept in the local rehearsal folder.

Public sales remain closed. Register the test webhook in the Razorpay Test Mode dashboard, complete the current monthly and annual charges, exercise a recurring failure and retry, and reconcile the incoming provider deliveries. The browser session could not access the dashboard. The ₹25 withdrawal evidence covers Kiwe’s ledger and operator workflow. A real payout remains a separate provider or bank check.

[Razorpay Standard Checkout](https://razorpay.com/docs/payments/payment-gateway/web-integration/standard/integration-steps) · [Razorpay subscription test procedure](https://razorpay.com/docs/payments/subscriptions/test)
