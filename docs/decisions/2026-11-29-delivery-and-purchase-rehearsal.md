# Batch 6 delivery and purchase rehearsal

29 November 2026. The test used the existing private Plum Giraffe site, the designated operator mailbox and a user-approved test recipient. The candidate gateway ran over a private Unix socket using an ephemeral site credential and authenticated SMTP. The existing Key deployment and WordPress package were retained.

| Check | Recorded result |
| --- | --- |
| Existing Razorpay checkout | One unrefunded ₹5,148 captured Test Mode payment still matches the original native Woo order, Launch entitlement and the buyer’s Start project. The original flow reached Thank You. A private Start replay admitted it once, returned the same project on replay and denied access to another buyer. |
| Email login code | Native Kiwe Auth sent a six-digit code through the installed managed relay. The owner mailbox contained it. The authentication rehearsal rolled back its WordPress SQL writes. |
| WhatsApp login code | The first native site send returned no provider. A second request through the signed Plum Giraffe tenant got HTTP 202 and provider WhatsApp. The operator confirmed receipt on the target handset. |
| WooCommerce reply and PDF | Native Woo email headers and attachment selection passed through the candidate gateway. Inbox readback found the expected Reply-To and the exact sample PDF bytes. The message used a rehearsal Woo order object. |
| Bricks | The native form email action sent HTML to the operator mailbox and the approved Gmail test recipient. The operator inbox confirmed the configured Reply-To. Hostinger recorded the Gmail message as Delivering after its outbound relay timed out and deferred the message. The operator had yet to see it in Gmail. |
| Campaign | The mailbox received the rehearsal with the site’s same-origin List-Unsubscribe link and List-Unsubscribe-Post set to One-Click. The send went to the test mailbox. |

## Managed PDF support

A compatible Key SMTP sender advertises support for one PDF up to 512 KiB. WordPress reads the file only from the originating site's uploads directory and forwards bytes and a safe filename with its existing signed site credential. Key validates the size, encoding and format before creating the MIME attachment. Older gateways, additional recipients, other attachment formats, multiple attachments and other unsupported headers continue through the existing WordPress mail path. Use configured site SMTP where those formats are required. Once the matched versions are deployed, existing managed sites can reselect the transport to refresh the saved capabilities. Fresh managed sites get the capability during setup.

## Remaining live acceptance

The dedicated WhatsApp number and QR scan were explicitly deferred by the owner. Gmail is available as a test recipient. Confirm its inbox delivery after the provider retry. To use Gmail as a sender, complete authenticated SMTP and mailbox verification in the private WordPress Email screen. Batch 7 still needs to take a paid purchase through new hosted WordPress provisioning and first communication. Public sales remain closed. No Test Mode payments were initiated in this rehearsal. The exact-invoice recurring retry from Batch 3 remains open.
