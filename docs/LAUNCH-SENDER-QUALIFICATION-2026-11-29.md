# Kiwe Launch sender qualification

29 November 2026. The hosted checks used the existing Plum Giraffe WordPress lab and the Kiwe Launch owner account. The release candidate changes Start's managed WordPress provisioner for paid client projects.

## Verified

- The Kiwe Launch Auth workspace rendered its form in authenticated Chrome. Before repair, Hostinger returned HTTP 404 for the Auth script and stylesheet even though their files matched Plum Giraffe. Enabling path traversal with mode `0711` on `wp-content` and `wp-content/mu-plugins` restored the existing public assets without granting directory listing. The Auth asset and REST settings endpoint then returned HTTP 200. No plugin version or Auth settings changed. The same problem affected nine public homepage images. Traversal on their upload path and read permission on the nine published files restored all nine. WooCommerce's protected upload and log directories retained their original permissions and deny rules.
- Both live Kiwe Launch and Plum Giraffe verified their existing site credential against Key. Both showed the configured managed sender `delivery@kiwelaunch.com`.
- The Start paid-client MCP regression kept provisioning pending while email was unavailable, then completed on retry with the same project and no second Key setup code. All 39 Start automated tests passed.
- Plum Giraffe exercised the exact candidate PHP setup against signed Core RC518 using a temporary native options table. It reused the lab's Key connection, simulated an unavailable mail status, and resumed with live Key when the block cleared. A real WordPress message went through the signed managed relay exactly once and was found in the managed mailbox. The lab's persisted options matched their original digest afterward.

## Release boundaries

The public Start service still uses the closed Key pilot and has no production purchase or managed-hosting configuration loaded. The paid-purchase-to-new-website sequence needs a single hosted rehearsal once Batch 7 can provision a site. The account verification and reset messages were proved separately in the Batch 2 hosted fixture. The public native Launch account and checkout remain pending activation. Test actual site-origin WhatsApp delivery, purchase-triggered mail, and the client's sender handoff in Batches 5 and 6. The exact-invoice Razorpay retry remains a separate Batch 3 qualification item.
