# ACF Field Groups

Conventions for ACF field group JSON.

## Group structure

- **Title:** `Block: {Block Name}`
- **`graphql_field_name`:** `block:PascalCaseName` (e.g. `block:AccordionStack`)
- **`show_in_graphql`:** `1`
- **`map_graphql_types_from_location_rules`:** `0`
- **`graphql_types`:** `""`
- **Location:** `param: "block"`, `operator: "=="`, `value: "acf/{block-slug}"`

## Field order

1. A **message** field first (`type: "message"`, `label: "Block Type"`, `name: ""`). Body: `<strong style="font-size:24px;">{Block Name}</strong>` followed by a short description.
2. **Tabs** for the rest, organized semantically.
3. **Data fields** under their tabs.

## Naming

- Top-level fields are prefixed with the block slug: `{block_slug}_{field_name}` (e.g. `accordion_stack_headline`).
- Repeater and group sub-fields use short names with no prefix (`title`, `copy`).
- Tabs and message fields have `name: ""`.

## Every data field needs

```json
"show_in_graphql": 1,
"graphql_description": "",
"graphql_field_name": "camelCaseName",
"graphql_non_null": 0
```

This includes `custom_icon` fields.

## Other notes

- No `is_example` field in the group.
- `allow_in_bindings` depends on the field.
- Tabs use `placement: "top"`, `endpoint: 0`, `selected: 0`.
- Repeaters get a descriptive `button_label` (e.g. `Add New Item`); set `collapsed` to the title field's key, or `""`.
- Sub-fields can use the `group` type to nest related fields inside a repeater row.
- Link fields return an array, but read them through `dfree_link()` so a plain string URL doesn't break the template.
