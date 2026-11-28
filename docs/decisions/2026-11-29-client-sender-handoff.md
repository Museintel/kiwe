# Batch 5 client sender handoff

29 November 2026. This candidate builds on the managed sender work from Batch 4. WordPress owns the public business contact and the SMTP settings. Key owns the site’s WhatsApp connection. Kiwe Start links clients to the existing verification screen for each channel.

## Client flow

Save the public business email in WordPress Design Context. Open **Kiwe Apps → Email** from that screen, the verified Kiwe Start project, or the mail status returned by MCP. Choose **My SMTP account** and enter the provider’s authenticated SSL port 465 or TLS port 587 settings. Opening the screen and saving Design Context never sends the challenge. Saving the SMTP sender sends a confirmation code through the proposed transport to the address already saved in Design Context. The active transport stays in use until an authorized administrator enters that code in WordPress. The code expires in 20 minutes. The change is bound to the requesting administrator and the current email settings. Existing independent SMTP installations keep their existing settings workflow.

WordPress MCP exposes the active, public and pending sender addresses and the private verification URL under the existing setup read scope and mail management permission. SMTP credentials and confirmation codes are entered in WordPress. On a managed site the client can also request a Key pairing link from their verified Start project or through the existing WhatsApp MCP command. Only the selected website switches after Key verifies the paired number. The email sender is independent.

## Qualification and limits

- Plum Giraffe exercised the candidate with signed Core RC518 and native WordPress in a temporary options table. Authenticated Hostinger SMTP sent the verification email to the managed test mailbox, and the code from the inbox activated SMTP in the fixture. The relay stayed active while pending. Wrong and repeated codes, guest access, a changed Design Context address and immediate repeat sending were rejected. The Key options and the lab’s persistent configuration matched their original values.
- The rehearsal reused the operator’s existing test mailbox for the candidate SMTP address. A separate client-owned provider or WhatsApp account still needs the Batch 6 delivery rehearsal. Key’s existing pairing tests simulate the paired handset identity.
- Source and package verification apply to the candidate. Public Start and the signed fleet remain on their current releases until coordinated rollout.
