---
category: Registration
keywords: registrants, registrant list, registrant profile, payment details, HitPay, guests, search registrants, package filter, registration summary, order number, pagination
sort: 13
---

# How to View and Manage Event Registrants

Use this guide to look up registrants for an event from the **Registrants** tab of the Event Profile dashboard. You can search, filter by package, review payment status, open a registrant profile, and check guests.

## How to open the Registrants tab

1. Open **Events** from the sidebar.
2. Open the event profile you need.
3. Go to the **Registrants** tab (`tab=registrants`).

The page shows the event summary at the top, followed by the search and filters and the registrants table.

## Summary cards

Three cards at the top of the tab give a quick overview:

| Card | Meaning |
|---|---|
| Total registrants | Total registrant records for the selected event, after the current search and package filter. |
| Paid / confirmed | Registrants whose payment succeeded. |
| Total revenue | Gross revenue from paid registrations in the event currency. |

## Search and filter registrants

**Search** — Type part of a name, email, order number, or a custom field value, then click **Search**. The search is saved in the page URL as `reg_search`, so bookmarking or sharing the URL keeps the same result.

**Package** — Use the dropdown or the **By registration package** chips to show only registrants who registered through one package. Each chip shows how many registrations and how many people are in that package. Select `All packages` or click `Clear` / `Clear filter` to reset.

**Pagination** — The table shows 15 registrants per page. Use **Previous** and **Next** to move between pages. The current page is kept in the URL as `reg_page`, for example `&reg_page=2`.

If a search returns nothing, the page shows `No matching registrants`. If the event has no registrants at all, it shows `No registrants yet`.

## Reading the registrants table

| Column | What it shows |
|---|---|
| Order number | Unique order ID for the registration. |
| Registrant | Full name, email, and phone number. |
| Package | Package used for the registration, for example `Individual`, `Couple`, or `Early Bird`. A guests button appears here if the registration has guests. |
| Payment Method | How the registrant paid, shown with the payment provider's logo. Hidden for free events. |
| Status | Payment status — green for paid/confirmed, amber for pending. Hidden for free events. |
| Email sent | Whether the confirmation email was sent — green for sent, red for not sent. |
| Registered | Date and time the registrant registered. |
| Actions | Row menu with the actions below. |

Rows from the same group registration are tinted with the same background color so it is easy to see who registered together.

## Row actions

Click the three-dot menu at the right end of a registrant row:

- **View Profile** — Opens the full registrant profile dialog with every field submitted on the registration form, including custom fields and notes.
- **View Guests** — Only shown when the registration has guests. Opens a dialog listing each guest with the role, amount, and every guest form field.
- **Payment Details** — Only shown for paid events when a payment exists. Opens the HitPay payment details dialog with the payment request and charge information: customer, amount, reference number, payment method, paid date, and charge ID.

Close any dialog with the `×` button, the **Close** button, or the `Esc` key.

## Tips

- Search is the fastest way to confirm a single person's registration. Try their order number or email first.
- Use the **By registration package** chips to answer questions like "how many people came through the Couple package?"
- If the numbers from a package chip look different from the summary cards, remember the summary cards follow the current search and package filter.
- Keep the `reg_page` and `reg_search` parts of the URL when sharing a filtered view with a colleague.
- For unpaid or pending payments, open **Payment Details** to check the HitPay charge status before following up with the registrant.
