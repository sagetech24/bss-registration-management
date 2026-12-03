---
category: Events
keywords: promotion packages, event packages, package price, group flat, group per-head, package slug, package URL, valid from, valid until
sort: 12
---

# How to Create and Update Event Promotion Packages

Use this guide to create and manage named registration packages (for example Couple, Company, or Early Bird) for an event in the **Event Profile** dashboard. Each package has its own price, member rules, validity dates, and shareable registration URL.

## Before you start

Promotion Packages need v2 registration on the event.

1. Open the event profile.
2. Go to the **Settings** tab.
3. If **Enable v2 registration** is not checked, check it and click **Save settings**.

If v2 is off, the **Packages** tab shows `Enable v2 registration in Event Settings before creating packages` and the **Add package** button is disabled.

## How to open Promotion Packages

1. Open **Events** from the sidebar.
2. Open the event profile you need.
3. Go to the **Packages** tab (`tab=packages`).

## Create a package

1. Click **Add package** in the top-right of the **Promotion Packages** card.
2. The **Add package** dialog opens. Fill in:

   | Field | What to enter |
   |---|---|
   | Title | Display name for the package, for example `Couple` or `Early Bird`. Required. |
   | Slug | Short URL code for this package. Leave blank to auto-generate from the Title. Must be unique per event and use lowercase letters, numbers, and hyphens. |
   | Description | Optional details shown for this package. |
   | Registration mode | See Registration modes below. |
   | Member min / Member max | Smallest and largest members allowed in the group. For `Individual`, both are locked to `1`. |
   | Original price | Optional compare-at price shown as a strikethrough discount. Leave blank if there is no discount. |
   | Package price | Price actually charged at checkout. |
   | Sort order | Controls package listing order. Lower numbers appear first. |
   | Require all members at checkout | Group modes only. When checked, all expected members must be present at checkout (strict mode). When unchecked, members can be added later. |
   | Active | Checked packages are available for registration. Unchecked packages stay saved but are hidden from registrants. |
   | Valid from / Valid until | Optional date and time window when the package is available. Leave blank for no start/end limit. |

3. Click **Save package**.

The new package appears in the table with its **Mode**, **Members**, **Price**, **Status**, and start/end dates.

## Registration modes

- **Individual** — Price applies to `1` registrant.
- **Group flat** — Package price applies to all members in the group.
- **Group per-head** — Package price applies to each registrant in the group.

## Update a package

1. In the **Packages** table, click **Edit** next to the package.
2. The **Edit package** dialog opens with the current values.
3. Change any fields — title, slug, price, dates, Active status, and sort order are all editable.
4. Click **Save package**.

Notes:

- The slug must stay unique for the event. If you change it to a slug already used by another package, the save will fail with `A package with this slug already exists for the event.`
- A deleted package cannot be edited. Restore it first, then edit.
- Price cannot be negative. Title is required.

## Activate, deactivate, or delete

From the **Actions** column of a package row:

- **Deactivate** — Keeps the package saved but stops new registrations through it. The status becomes `Inactive`.
- **Activate** — Makes an inactive package available again.
- **Delete** — Soft-deletes the package after confirmation. Existing registrations keep their package history, and the slug is freed so it can be reused. Deleted packages move to the **Deleted packages** collapsible section at the bottom of the tab.

## Restore a deleted package

1. Expand **Deleted packages (n)** at the bottom of the **Packages** tab.
2. Click **Restore** next to the package.

The restored package comes back as **Inactive** so you can review it before publishing. If another package has since reused the same slug, rename or delete that package first, then restore.

## Copy and share the package URL

- Click the package title in the table to open its registration link in a new tab.
- Click **Copy URL** under the title to copy the link to the clipboard.

Share that URL for this package only. The default event registration link still works for the standard registration flow.

## Tips

- To pause a promotion without deleting it, **Deactivate** it or set **Valid until** — do not delete unless you are sure.
- Use **Sort order** to control which package appears first when packages are listed.
- Keep slugs short and memorable, for example `couple`, `early-bird`, `company-10`, because they appear in shared registration URLs.
- Always open the copied package URL in a private/incognito window after saving to preview the flow before sharing it.
