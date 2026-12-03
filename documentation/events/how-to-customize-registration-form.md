---
category: Events
keywords: custom form, custom fields, registration form, core fields, form preset, additional custom fields, NRIC, certificate name
sort: 17
---

# How to Customize the Registration Form Fields

Use this guide to control which fields appear on an event's public registration form. The **Custom Form Options** tab in the Event Profile dashboard is the entry point, but the actual field editing happens in **Event Settings** under the **Form Preset** section.

## Summary

- The **Custom Form Options** tab (`tab=custom-form`) does not edit fields itself. It shows a pointer card with a button to open Event Settings.
- If the event already uses the **Custom** preset, the card confirms it and links to Event Settings where you can choose core fields and add extras such as Age, Employer, or Civil Status.
- If the event uses any other preset (Minimal, Standard, or Full), the card tells you to open Event Settings and switch to the **Custom** preset first.
- Given name, Family name, and Email are always required, on every preset.
- Field types you can create are: text, number, email, phone, textarea, select, radio, date, and checkbox.

## How to open Custom Form Options

1. Open **Events** from the sidebar.
2. Open the event profile you need.
3. Go to the **Custom Form Options** tab (`tab=custom-form`).

You will see one of two messages:

- **For a Custom-preset event:** `This event uses the Custom form preset. Choose core fields and add extras (Age, Employer, Civil Status, etc.) in Event Settings.`
- **For any other preset:** `To customize fields, open Event Settings and select the Custom form preset. Given name, Family name, and Email stay required; you can add your own fields there.`

In both cases, click **Open Event Settings**. This takes you to the **Settings** tab (`tab=settings`), where the **Form Preset** section is located.

## Choose the Custom preset

1. In Event Settings, go to the **Form Preset** section.
2. Select the **Custom** preset. The default preset for new events is **Full** (all core fields).
3. The **Custom preset options** sections appear below the preset list.
4. Click **Save settings** at the bottom of the tab.

## Choose core fields

Under **Core fields**, tick the built-in fields you want on the public form:

| Core field | Notes |
|---|---|
| NRIC (last 4 digits) | Free-text field for the last 4 digits. |
| Title | Dropdown of registration titles. |
| Christian name | Free-text. |
| Given name | Always required — cannot be removed. |
| Family name | Always required — cannot be removed. |
| Certificate name | Free-text. |
| Email address | Always required — cannot be removed. |
| Contact number | Phone field. |
| Address 1 | Free-text. |
| Address 2 | Free-text. |
| Postal code | Free-text. |
| Church name | Free-text. |

Given name, Family name, and Email are permanently checked and disabled. Every other core field can be ticked or unticked. Core fields always appear in a fixed order on the form, starting with NRIC and Title.

## Add your own custom fields

Under **Additional custom fields**:

1. Click **Add field**.
2. Set **Label** — for example `Age`, `Employer`, or `Civil Status`.
3. Set **Type** — `text`, `number`, `email`, `phone`, `textarea`, `select`, `radio`, `date`, or `checkbox`.
4. Tick **Required field** if the registrant must fill it in.
5. For `select` and `radio` types, enter **Options** one per line (or comma-separated), for example `Single`, `Married`, `Widow`.
6. Click **Remove** to delete a field.
7. Click **Show less** / **Show more** to collapse or expand the custom-field list.

## Override field labels and placeholders

Expand **Field labels & placeholders** to change the wording of a core field for this event only. Enter a custom **Label** and an optional **Placeholder**. Leave both blank to keep the default label from the public form language. Switching presets updates this list automatically.

## Save and verify

1. Click **Save settings** at the bottom of the Settings tab.
2. Open the public registration form for the event from the event profile header (**Go to registration form**) and check the field order, labels, and required markers.
3. If a field is missing, return to Event Settings and check that its core-field checkbox is ticked and that the Custom preset is still selected.

## Tips

- Use the **Custom** preset only when you need a custom field set. If you only need fewer fields, use the **Minimal** or **Standard** preset instead — they already decide the field list for you.
- Keep custom field labels short and clear, because they appear verbatim on the public form.
- For dropdown fields, always add at least two options so registrants have a real choice.
- Adding or removing a field does not change existing registrant records. Submissions made under an earlier preset keep the data they provided.
