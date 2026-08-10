# Design Tokens

Machine-readable source: [`tokens.json`](tokens.json)

Flutter maps these via `apps/mobile/lib/core/design/`.

---

## Colors (semantic)

| Token | Light | Dark | Use |
|-------|-------|------|-----|
| primary | `#0F766E` | `#2DD4BF` | Primary actions, brand |
| secondary | `#1E3A5F` | `#93C5FD` | Secondary emphasis |
| background | `#E8EEF2` → mist | `#0B1220` | App chrome / non-map |
| surface | `#FFFFFF` | `#152033` | Sheets, cards (interaction) |
| elevatedSurface | white / `#1C2A40` | Floating chrome on map |
| textPrimary / textSecondary | slate scale | mist scale | Hierarchy |
| border | `#CBD5E1` | `#334155` | Dividers, inputs |
| success / warning / danger / information | semantic | brighter on dark | System feedback |
| verified | teal | teal bright | Community confirmed |
| resolved | muted slate | muted | Done / historical |
| critical→low hazard | red→amber spectrum | brighter | Severity |
| navigationRoute | blue | light blue | Default route |
| saferRoute | emerald | mint | Recommended safer |

---

## Typography roles

Display · H1 · H2 · H3 · Title · Body · Body Small · Label · Caption · Button · Map Label

Families: **Sora** (display/titles/buttons) · **Source Sans 3** (body/labels/map)

---

## Spacing

Base unit **4**. Scale: 0, 4, 8, 12, 16, 20, 24, 32, 40, 48, 64.

Aliases: xxs→xxl. Avoid arbitrary padding in widgets.

---

## Shape

Radius: 8 / 12 / 16 / 20 / 28 · sheets 24 · markers 20.

Prefer soft rectangles over pill clusters on the map.

---

## Light / dark foundations

Both modes are first-class. Map tiles may use matching light/dark map styles in later phases; chrome tokens always follow `Brightness`.
