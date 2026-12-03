---
category: Events
keywords: email settings, reply-to, CC, BCC, confirmation email, email preview, registrant email, outbound headers
sort: 16
---

# How to Configure Email Settings

Use this guide to set who receives copies of registration confirmation emails and where registrant replies go, from the **Email Settings** tab of the Event Profile dashboard. Each event has its own settings.

## How to open Email Settings

1. Open **Events** from the sidebar.
2. Open the event profile you need.
3. Go to the **Email Settings** tab (`tab=email-settings`).

The tab has two panels side by side:

- **Email Preview** on the left — a sample of the confirmation email registrants will receive.
- **Email Addresses** on the right — the Reply-To, CC, and BCC form.

## Email Preview

The preview uses sample data and shows:

| Item | What it shows |
|---|---|
| Subject | The confirmation email subject line. |
| Reply-To | Where replies to the confirmation email will go. |
| CC | The staff addresses that will visibly receive a copy. Shows `—` when empty. |
| BCC | The staff addresses that will receive a hidden copy. Shows `—` when empty. |
| Email body | The payment confirmation email content rendered with sample registrant data. |

The preview header updates automatically when you save new addresses, so you can confirm the change before the next registration.

## Outbound headers

Fill in the **Outbound headers** section:

| Field | What it controls |
|---|---|
| Reply-To | The inbox that receives replies when a registrant clicks Reply on the confirmation email. Leave blank to use the default (`registration@biblesociety.sg`). |
| CC | Staff copies that are visible to the registrant and to each other. Enter one email per line, or separate addresses with commas. |
| BCC | Blind copies hidden from the registrant and from CC recipients. Format is the same as CC. |

Addresses are saved in lowercase, and duplicates are removed automatically.

## Update email settings

1. Edit **Reply-To**, **CC**, and/or **BCC** as needed.
2. Click **Save email settings** at the bottom of the form.
3. A confirmation `Email settings saved.` appears, and the Email Preview headers update to match.

## Validation

Saving fails with an error when an address is invalid:

- `Reply-To must be a valid email address.` — fix the Reply-To field.
- `CC contains invalid email(s): ...` or `BCC contains invalid email(s): ...` — the message lists the invalid addresses. Remove or correct them, then save again.

No change is applied until a valid save succeeds, so a typo will not silently break future confirmation emails.

## Tips

- Use **Reply-To** for a monitored inbox, such as a team or programme-specific mailbox, instead of a personal address.
- Put the event owner or programme lead on **CC** when they need to see every confirmation. Use **BCC** for internal logs or mailing lists that registrants should not see.
- Do not add every registrant's email to CC — CC is for staff who should receive a copy of every email for this event.
- After changing the addresses, check the left-hand preview header, then reload the tab to confirm the values persisted.
- Email settings are per event, so repeat the steps for each event that needs its own Reply-To, CC, or BCC list.
