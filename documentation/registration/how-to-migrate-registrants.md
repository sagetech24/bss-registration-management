---
category: Registration
keywords: migrate registrants, legacy registrants, v2 migration, bss_registrant, conflict, ready, migrated, group migration
sort: 14
---

# How to Migrate Registrants from Legacy to v2

Use this guide to move paid registrants from the legacy system into the v2 registration records for the same event. Migration is done one registration at a time from the **Migrate Registrant** page.

## How to open Migrate Registrant

1. Open **Migrate Registrant** from the sidebar (`action=migrate-registrant`).
2. Search for the legacy event by title or program code, then press `Enter`.
3. Select the event from the results. Each result shows its program code and a `V2 enabled` or `Legacy only` badge.

The page loads the event (kept in the URL as `event_id`), shows its title, program code, V2 status, and counts for paid, migrated, and pending records.

## Reading the two panels

| Panel | What it shows |
|---|---|
| Legacy (paid) | Paid registrants from the legacy `bss_registrant` table. Each card shows name, email, order number, amount, registration date, and — for group bookings — the number of members. Only paid legacy records appear here. |
| V2 registrants | Records in the v2 `event_registration` / `event_registrant` tables. Migrated records show a `From legacy` tag, and a newly migrated record is highlighted with a green border so you can spot it right away. |

Each legacy card has a status pill:

| Status | Meaning |
|---|---|
| Ready (blue) | Not in v2 yet. The **Migrate to v2** button is enabled. |
| Migrated (green) | Already in v2, matched by confirmation number, order number, or stored legacy ID. The button is disabled. |
| Conflict (amber) | Only part of the registration is already in v2 — for example, some members of a group booking. The button is disabled until the mismatch is resolved. |

Tick **Show unmigrated only** to hide migrated and conflict cards and focus on the records still to move.

## Before you migrate

If the event banner shows `V2 registration is not enabled for this event yet`, you can still migrate the records now. Enable v2 later in **Event Settings** when you are ready to switch live registration traffic. Migration itself does not flip the event to v2.

## Migrate a registrant

1. Find the registrant card with status **Ready**.
2. Click **Migrate to v2**.
3. Confirm the dialog:
   - Individual: `Migrate {name} ({order number}) to v2?`
   - Group: `Migrate group ({members} members) for {name}?`
4. The button shows `Migrating...` while the record is saved. Only one migration runs at a time.
5. A green `Registrant migrated successfully.` message appears, and the legacy list, the V2 panel, and the counts refresh automatically.

What is carried over on migration:

- Core details: NRIC, title, Christian name, Given name, Family name, Certificate name, email, contact, Address 1, Address 2, Postal code, and Church name.
- Order number, confirmation number, payment reference, paid date, and whether the confirmation email was sent.
- The legacy ID is stored with the new record, so the same registrant cannot be migrated twice.

Group bookings are migrated as a unit: all members of the group move together, and their amounts are summed into the group total.

## Resolve conflicts

A **Conflict** card means part of the registration already exists in v2, so the automatic match is incomplete. The **Migrate to v2** button stays disabled. Check the **V2 registrants** panel for the matching record, resolve the overlap there, then return to the legacy card — once the match is complete, its status will change to **Migrated**.

## Verify the migration

1. After the success message, look for the highlighted card in the **V2 registrants** panel with the `From legacy` tag.
2. Click **Go to Registrants** at the top of the page. The migrated record appears in the event's Registrants tab alongside natively registered participants.
3. Check the counts at the top of the page: `migrated` should go up and `pending` should go down.

## Tips

- Migrate all **Ready** records before enabling v2 for live traffic, so old and new registrations live in one place.
- Use **Show unmigrated only** while working through a long list, and clear it when you want to double-check what has already moved.
- Treat **Conflict** cards as a manual review queue — never force-migrate them, and check the confirmation number, order number, and group members against the V2 panel.
- The picker only lists legacy events from 2026 onward, so older events cannot be migrated from this page.
- Only paid legacy registrants can be migrated. Unpaid or incomplete legacy records stay out of the list.
