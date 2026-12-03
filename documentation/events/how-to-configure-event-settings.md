---
category: Events
keywords: event settings, registration mode, pricing model, currency, base price, event coverage, language, form preset, custom fields, field labels, guest registration, add-ons, v2 registration
sort: 15
---

# How to Configure Event Settings

Use this guide to configure the default registration settings for an event from the **Settings** tab of the Event Profile dashboard. These settings control how the public registration form behaves when no package is selected, including registration mode, pricing, language, guest add-ons, and which form fields are collected.

## How to open Event Settings

1. Open **Events** from the sidebar.
2. Open the event profile you need.
3. Go to the **Settings** tab (`tab=settings`).

Settings is also the default tab when you open an event profile without a `tab` parameter.

## Enable v2 registration first

Before the settings fields are visible, enable v2 registration:

1. If the amber **Enable v2 registration** banner is shown at the top of the tab, check the box.
2. The Main Event Settings, Accept Guests, and Form Preset sections appear.
3. When you click **Save settings**, the event is switched to the v2 flow, which also unlocks **Promotion Packages** and other v2 features.

If v2 is already enabled, the banner is hidden and the fields are shown directly.

## Main Event Settings

| Field | What it controls |
|---|---|
| Registration Mode | `Individual` for one registrant, `Group (flat package)` where the package price covers the whole group, or `Group (per-head tiers)` where the price applies per person. |
| Event Coverage | `Local Event (Singapore Only)` or `International`. |
| Event Language Translation | Default language for the public form (for example English or Chinese). Visitors can override it with `?lang=zh_CN` or `?lang=en` in the form URL. |
| Pricing model | `Flat` for a single simple price, or `Package slots` for per-head tiered pricing. |
| Currency | Currency shown and charged for this event. SGD is the main currency for HitPay payments. |
| Base price override | Overrides the event price for the public form. Leave blank to use the event price. |
| Group min / Group max | Smallest and largest group size. Only shown when the Registration Mode is a group mode. |

## Accept Guests

Enable this section if registrants should be able to add extra people, such as kids or relatives, who are not full group members.

| Field | What it controls |
|---|---|
| Enable guest registration | Turns guest add-ons on or off for this event. |
| Label (singular / plural) | Wording shown on the form, for example `Child` / `Children` or `Relative` / `Relatives`. |
| Add-on Guest Limit | Overall cap across the event. `0` means unlimited. |
| Min. Add-on / Max Add-on | Minimum and maximum guests per registration. |
| Price Per Add-on | Charge per guest. `0` means guests are free. |
| Allow add-ons after registration | When checked, a primary registrant can look up their registration later and add guests through a separate form and checkout. |

### Guest form fields

1. Click **Show more** under **Guest form fields**.
2. Click **Add field** to define a field such as Name or Age.
3. Set the **Label**, the field **Type** (text, number, select, radio, etc.), and whether it is a **Required field**.
4. For `select` and `radio` types, enter one option per line (or comma-separated) in **Options**.
5. Click **Remove** to delete a field.

## Form Preset

Choose which fields appear on the public registration form:

| Preset | Fields included |
|---|---|
| Minimal | Given name, Family name, Email address, Contact number |
| Standard | Minimal, plus Title and NRIC (last 4 digits) |
| Full | Standard, plus Christian name, Certificate name, Address 1, Address 2, Postal code, and Church name |
| Custom | Pick the core fields you want and add your own fields |

### Field labels and placeholders

Expand **Field labels & placeholders** to override the wording of a core field for this event only. Leave a field blank to keep the default label from the public form language. Switching the preset updates this list automatically.

### Custom preset options

When **Custom** is selected, two extra sections appear:

- **Core fields** — Tick the built-in fields to show on the form. Given name, Family name, and Email are always required and cannot be removed.
- **Additional custom fields** — Click **Add field** to define your own fields (for example Age, Employer, or Civil Status). Set the Label, Type, whether it is Required, and the Options for select/radio types, just like guest fields.

## Save settings

1. Review each section.
2. Click **Save settings** at the bottom of the tab.

Changes apply to the public registration form immediately after saving. Promotion Packages override these defaults for their own package link, so check the Packages tab after changing the pricing model or base price.

## Tips

- Enable v2 registration before trying to create Promotion Packages. The Packages tab stays disabled until v2 is on.
- Always preview the public registration form after saving, especially after changing the Form Preset or custom fields.
- Use `0` for the Add-on Guest Limit to allow unlimited guests, but set Max Add-on if you want a per-registration limit.
- Keep the currency consistent between the event price and the Base price override, or registrants will see mismatched amounts.
- If you switch from Individual to a group mode, set Group min and Group max before saving, or groups will use the previous limits.
