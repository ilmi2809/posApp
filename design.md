# posApp — Design Spec

Restyle **posApp** (POS & Inventory, Toko Material A) with the visual language of the Wayfarer spec: warm paper, ink text, terracotta accent, a Gloock serif for display numbers and titles, Figtree for the interface, one focus ring, one icon sprite, and calm motion. The app keeps every screen, route, permission check and Blade variable it has today; only markup classes and styles change. Reference frame: 1440×900 (desktop cashier), 1024×768 (tablet at the counter), 390×844 (phone).

> Source: adapted from the Wayfarer "Cappadocia at first light" landing-page spec. Carried over: tokens, fonts, base rules, focus ring, `.pill`, `.more`, `.ico` sprite, `.label` star marker, hairline grid, `wf-swap` style replays, reduced-motion rules, the "Do not" discipline and the final check. Dropped: the scroll story, photo layers, Foldline CDN images, journeys, the day slider, When-to-go board and the dusk footer — a POS has no use for them.

## Output
- One stylesheet: `public/css/style.css` (already linked from `layouts/app.blade.php` and `auth/login.blade.php`). Rewrite it in place; do not move styling into Tailwind or Vite. `resources/css/app.css` stays untouched.
- Markup changes only in `resources/views/**`: replace inline `style="…"` with the classes below, replace emoji and text arrows with sprite icons, add the ARIA listed under Accessibility. Do not change controllers, routes, `@can` checks, form field names, element ids used by scripts (`itemSearchInput`, `itemsTable`, `cartList`, `cartEmptyState`, `stockErrorAlert`, `cartSubtotalText`, `cartTaxText`, `cartTotalText`, `cartItemCount`, `btnProcessOrder`, `orderForm`, `*Modal`), or `data-*` attributes.
- `<html lang="id">`. Add `<meta name="theme-color" content="#F4EBDD">` and viewport `width=device-width, initial-scale=1, viewport-fit=cover` to both layouts.
- Fonts (preconnect to fonts.googleapis.com and fonts.gstatic.com with `crossorigin`), in the `<head>` of both layouts before `style.css`: `https://fonts.googleapis.com/css2?family=Gloock&family=Figtree:wght@400;500;600;700&display=swap`.
- No frameworks or icon libraries. The only external request is Google Fonts.

## Design tokens
On `:root` (this stylesheet is the whole app, so `:root` is the right scope). Wayfarer tokens are kept by name; POS-only tokens are added below them.

- Wayfarer: `--paper: #F4EBDD`, `--ink: #1B1814`, `--soft: rgba(27,24,20,0.66)`, `--cream: #FFF4E6`, `--dim: rgba(255,244,230,0.72)`, `--night: #1D1814`, `--terra: #A4461F`, `--terra-lit: #E9A779`, `--line-cream: rgba(255,244,230,0.16)`
- Surfaces: `--surface: #FFFAF3` (cards, tables, inputs; lighter than cream so long tables stay readable), `--sunk: #F8F0E4` (table head, totals box, hover rows), `--hair: rgba(27,24,20,0.12)` (all 1px borders), `--hair-strong: rgba(27,24,20,0.22)` (input borders)
- Status (each text color passes 4.5:1 on its own background): `--ok: #3D6B35` / `--ok-bg: #E4EBD7`, `--warn: #8A5A00` / `--warn-bg: #F6E4BF`, `--bad: #B3261E` / `--bad-bg: #F6DAD4`, `--muted-bg: rgba(27,24,20,0.06)`
- Type: `--serif: "Gloock", Georgia, serif`, `--sans: "Figtree", "Helvetica Neue", Arial, sans-serif`, `--mono: ui-monospace, "SF Mono", Consolas, "Liberation Mono", Menlo, monospace`
- Motion and space: `--ease: cubic-bezier(0.22, 1, 0.36, 1)`, `--side: clamp(14px, 2vw, 28px)` (content padding), `--cell: clamp(12px, 1.2vw, 20px)` (card padding), `--radius: 14px` (cards), `--radius-sm: 10px` (inputs, totals box)
- `--ring: 0 0 0 2px #FFF4E6, 0 0 0 4px #1B1814`, `--star: polygon(50% 0, 61% 39%, 100% 50%, 61% 61%, 50% 100%, 39% 61%, 0 50%, 39% 39%)`
- Remove the old blue tokens (`--accent`, `--accent-hover`, `--bg`, `--border`, `--text-primary`, `--text-secondary`, `--success*`, `--warning*`, `--danger*`, `--disabled`). Any view that references them by `var(…)` in inline styles moves to a class; grep for `var(--` in `resources/views` must return nothing when done.

Roles of colour: **ink** is the primary action (Wayfarer's "Plan a trip" pill), **terra** is the accent (active nav marker, labels, grand total, invoice number), status colours only ever mean stock or result state.

## Base rules
- `*, *::before, *::after { box-sizing: border-box }`; `body { margin: 0; background: var(--paper); color: var(--ink); font: 400 15px/1.5 var(--sans); -webkit-font-smoothing: antialiased }`.
- Links `color: inherit; text-decoration: none`. `ul`, `ol`, `dl` inside the app shell have `margin: 0; padding: 0; list-style: none` (except the error list inside `.alert`, which keeps bullets with `padding-left: 18px`).
- `h1, h2, h3, .card-title` `text-wrap: balance`; `p { text-wrap: pretty }`.
- Numbers: every price, quantity, count and date uses `font-variant-numeric: tabular-nums` (class `.num`). SKU and invoice codes use `.code` (`font-family: var(--mono); font-size: 0.92em; letter-spacing: 0`). The old `.font-mono` becomes an alias of `.num` for prices and of `.code` for codes; rename in views as you go.
- Every focusable element (`a, button, input, select, textarea, [tabindex="0"]`) on `:focus-visible`: `outline: 2px solid transparent; outline-offset: 2px; box-shadow: var(--ring)`. Inputs keep their border and add the ring. `main:focus { outline: none }`.
- Every transition uses `var(--ease)`; hover changes take 200ms unless stated.
- `.sr-only` is the standard visually-hidden class. Keyframe names start with `pos-`.
- No emoji anywhere in the UI. No text arrows (`← → ↗ ✕`). Use the sprite.

## Shared pieces

**Icon sprite**, first child of `<body>` in both layouts, verbatim (`.sprite { position: absolute; width: 0; height: 0; overflow: hidden }`):
```html
<svg class="sprite" aria-hidden="true" focusable="false"><symbol id="i-arrow" viewBox="0 0 20 20"><path d="M3.5 10h13M11 4.5l5.5 5.5-5.5 5.5"/></symbol><symbol id="i-arrow-ne" viewBox="0 0 20 20"><path d="M5.5 14.5l9-9M7.5 5.5h7v7"/></symbol><symbol id="i-search" viewBox="0 0 20 20"><circle cx="8.5" cy="8.5" r="5"/><path d="M12.5 12.5l4 4"/></symbol><symbol id="i-plus" viewBox="0 0 20 20"><path d="M10 4v12M4 10h12"/></symbol><symbol id="i-minus" viewBox="0 0 20 20"><path d="M4 10h12"/></symbol><symbol id="i-x" viewBox="0 0 20 20"><path d="M5 5l10 10M15 5L5 15"/></symbol><symbol id="i-check" viewBox="0 0 20 20"><path d="M4 10.5l4 4 8-9"/></symbol><symbol id="i-alert" viewBox="0 0 20 20"><path d="M10 3.5l7.5 13h-15z"/><path d="M10 8.5v3.5M10 14.5v.01"/></symbol><symbol id="i-cart" viewBox="0 0 20 20"><path d="M2.5 3.5h2l2 9h9l1.5-6.5H5.5"/><circle cx="8" cy="16" r="1.2"/><circle cx="15" cy="16" r="1.2"/></symbol><symbol id="i-print" viewBox="0 0 20 20"><path d="M5.5 7V3.5h9V7M5.5 14h-2V8h13v6h-2M5.5 11.5h9v5h-9z"/></symbol><symbol id="i-edit" viewBox="0 0 20 20"><path d="M13.5 3.5l3 3L7 16H4v-3z"/></symbol><symbol id="i-calendar" viewBox="0 0 20 20"><rect x="3" y="4.5" width="14" height="12" rx="2"/><path d="M3 8.5h14M7 2.5v4M13 2.5v4"/></symbol><symbol id="i-menu" viewBox="0 0 20 20"><path d="M3 7h14M3 13h14"/></symbol><symbol id="i-logout" viewBox="0 0 20 20"><path d="M8 4H4.5v12H8M12 6.5l3.5 3.5-3.5 3.5M15.5 10H7"/></symbol></svg>
```
`.ico`: `flex: none; width: 1.15em; height: 1.15em; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round`. `.ico.back` adds `transform: rotate(180deg)`. Markup: `<svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg>`. Icon-only buttons carry an `aria-label`.

Emoji replacements: 🔍 → `i-search` inside the search field; 🛒 → `i-cart`; ✅ 💾 → `i-check`; ⚠️ 🔴 → `i-alert`; 🟢 → `i-check`; 🖨️ → `i-print`; ✏️ → `i-edit`; ✕ → `i-x`; 📅 → `i-calendar`; 🧾 → nothing (the title is enough); `←` → `.ico.back`.

**Buttons** (`.btn` keeps its name; Wayfarer `.pill` shape):
- `.btn`: `display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 44px; padding: 0 20px; border: 0; border-radius: 999px; font: 600 15px/1 var(--sans); white-space: nowrap; cursor: pointer`; transitions on background, color, transform, box-shadow (200ms).
- `.btn-primary`: `background: var(--ink); color: var(--cream)`; hover `background: #000000; transform: translateY(-1px)`.
- `.btn-secondary`: `background: transparent; color: var(--ink); box-shadow: inset 0 0 0 1px var(--hair-strong)`; hover `background: var(--muted-bg)`.
- `.btn-danger`: `background: var(--bad); color: #FFFFFF`; hover `background: #921E17`.
- `.btn-sm`: `min-height: 36px; padding: 0 14px; font-size: 14px; gap: 6px`. Inside tables only; never for the main action of a screen.
- `.btn-block`: `width: 100%`.
- `.btn-lg` (new, POS checkout only): `min-height: 56px; font-size: 17px; box-shadow: 0 12px 30px rgba(60,30,10,0.18)`.
- `.btn-icon` (new): 36×36 circle, `padding: 0`, used for qty −/+ and row remove.
- Disabled: `background: var(--muted-bg); color: rgba(27,24,20,0.4); box-shadow: none; transform: none; cursor: not-allowed`.
- Focus ring on buttons is `var(--ring)`; the button's own shadow is dropped while focused.

**Text link** `.more`: `display: inline-flex; align-items: center; gap: 8px; font-size: 15px; font-weight: 600; padding-bottom: 3px; border-bottom: 1px solid currentColor`; hover `gap: 12px`. Used for "Lihat Semua", "Kelola Stok" and other secondary navigation inside card headers (replacing `btn btn-secondary btn-sm` there).

**Label** `.label`, the Wayfarer section label: `<p class="label"><b>01</b> Ringkasan</p>`: `display: flex; align-items: center; gap: 10px; margin: 0 0 12px`, 700 12px, `letter-spacing: 0.14em`, uppercase, `color: var(--soft)`; `::before` a 13×13 star (`background: var(--terra); clip-path: var(--star)`); the number in `<b>` (`font-weight: inherit; color: var(--terra)`). One label per page block at most; the number is optional.

**Cards** `.card`: `background: var(--surface); border-radius: var(--radius); box-shadow: inset 0 0 0 1px var(--hair); padding: var(--cell); margin-bottom: 20px`. `.card-flush` (new) has `padding: 0; overflow: hidden` for cards that wrap a table. `.card-header`: `display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; margin-bottom: 16px`. `.card-title`: `margin: 0; font: 400 24px/1.05 var(--serif); letter-spacing: -0.01em`. `.card-sub` (new) under the title: 14px, `--soft`, `margin-top: 4px`.

**Forms**: `.form-group { margin-bottom: 18px }`. `.form-label`: block, 600 14px, `margin-bottom: 8px`. `.form-control, .form-select`: `width: 100%; min-height: 44px; padding: 0 14px; border: 0; border-radius: var(--radius-sm); background: var(--surface); box-shadow: inset 0 0 0 1px var(--hair-strong); font: 500 15px var(--sans); color: var(--ink)`; placeholder `rgba(27,24,20,0.5)`; hover `box-shadow: inset 0 0 0 1px rgba(27,24,20,0.4)`; `:focus-visible` `box-shadow: inset 0 0 0 1px var(--ink), var(--ring)`. `textarea.form-control` `padding: 12px 14px; min-height: 96px`. Invalid (`[aria-invalid="true"]` or Laravel `@error`): `box-shadow: inset 0 0 0 1px var(--bad)` and a `.form-error` line below (13px, `--bad`, `margin-top: 6px`, `i-alert` icon). `.form-select` gets a custom chevron (inline SVG data URI, stroke `#1B1814`) with `appearance: none; padding-right: 40px`. Checkboxes: `accent-color: var(--ink); width: 18px; height: 18px`.

**Search field** `.search` (new wrapper, POS and every list page with a filter): `position: relative`; the icon abs `left: 14px; top: 50%; translate: 0 -50%; color: var(--soft)`; the input `padding-left: 42px; min-height: 48px; font-size: 16px`.

**Tables** `.table`: `width: 100%; border-collapse: collapse; text-align: left`. `th`: `padding: 12px 16px; background: var(--sunk); border-bottom: 1px solid var(--hair)`, 700 12px, `letter-spacing: 0.12em`, uppercase, `color: var(--soft)`, `white-space: nowrap`. `td`: `padding: 14px 16px; border-bottom: 1px solid var(--hair); font-size: 15px; vertical-align: middle`. Last row no border. Row hover `background: var(--sunk)` (no hover on `<thead>`). Column helpers (replace inline `text-align`): `.t-right`, `.t-center`. Item name cells `.t-strong` (600). Empty row `.t-empty`: centered, `padding: 40px 16px; color: var(--soft)`. `.table-responsive { overflow-x: auto }` with a thin scrollbar under `(pointer: fine)`.

**Badges** `.badge`: `display: inline-flex; align-items: center; gap: 6px; min-height: 26px; padding: 0 10px; border-radius: 999px; font: 600 12px var(--sans); letter-spacing: 0.04em; white-space: nowrap`, a 6×6 dot `::before` in `currentColor`. `.badge-success` ok/ok-bg, `.badge-warning` warn/warn-bg, `.badge-danger` bad/bad-bg, `.badge-secondary` `--muted-bg` with `--soft` text and no dot. Stock status text is always written out ("Normal", "Menipis", "Habis"), never colour alone.

**Alerts** `.alert`: `display: flex; gap: 12px; align-items: flex-start; padding: 14px 16px; border-radius: var(--radius-sm); margin-bottom: 20px; font-size: 15px`, leading icon. `.alert-success` ok-bg/ok with `i-check`, `role="status"`; `.alert-danger` bad-bg/bad with `i-alert`, `role="alert"`.

**Modal** `.modal` (new; replaces the inline-styled `div[id$="Modal"]` wrappers, ids unchanged): backdrop `position: fixed; inset: 0; z-index: 200; display: none; align-items: center; justify-content: center; padding: 20px; background: rgba(29,24,20,0.55); backdrop-filter: blur(4px)`; `.modal.is-open { display: flex }`. Panel `.modal-panel`: `width: min(520px, 100%); max-height: calc(100svh - 40px); overflow-y: auto; border-radius: 20px; background: var(--surface); padding: 24px; box-shadow: 0 22px 60px rgba(20,10,4,0.22)`; `role="dialog" aria-modal="true" aria-labelledby` its title; title `.card-title`; close button `.btn-icon` with `i-x` and `aria-label="Tutup"`, abs top-right 14px. Opening focuses the first field; Escape and backdrop click close and return focus to the opener. Existing open/close functions keep their names; they toggle `is-open` instead of `style.display`.

**Stat** `.stat` (new, dashboard KPIs): a `.card` with `display: flex; flex-direction: column; gap: 10px; min-height: 132px`. `.stat-k` 700 12px, `letter-spacing: 0.14em`, uppercase, `--soft`. `.stat-v`: `margin-top: auto; font: 400 clamp(30px, 2.8vw, 44px)/0.95 var(--serif); letter-spacing: -0.02em` + `.num`; the unit ("Order", "Item") in a `<small>` (500 15px sans, `--soft`, `margin-left: 6px`). Colour modifiers: `.stat-v.is-accent` terra; `.is-warn` warn; `.is-ok` ok.

**Empty state** `.empty`: centered, `padding: 32px 12px; color: var(--soft)`; a 44px circle with `--muted-bg` and the relevant icon, a 600 15px ink line, and a 14px hint.

## Layout

**Skip link** `<a class="skip" href="#main">Lewati ke konten</a>`, first after the sprite: fixed `left: 16px; top: 12px; z-index: 400`, ink pill (`padding: 12px 18px; border-radius: 999px`, 600 15px, cream text), `transform: translateY(-160%)`, none on `:focus`.

**Shell** `.app-container`: `display: flex; min-height: 100svh` (`100vh` fallback first).

**Sidebar** `<aside class="sidebar" id="sidebar">` — the Wayfarer dusk footer, turned sideways: `position: fixed; inset: 0 auto 0 0; z-index: 100; width: 248px; display: flex; flex-direction: column; background: var(--night); color: var(--cream)`.
- `.sidebar-header`: `padding: 24px 22px 20px; border-bottom: 1px solid var(--line-cream)`. `.sidebar-brand` "Toko Material A" (keep the text; display it in title case via markup, not CSS uppercase): 400 26px/1 serif, `letter-spacing: -0.01em`. `.sidebar-subbrand`: `margin-top: 8px`, 700 11px, `letter-spacing: 0.14em`, uppercase, `color: var(--terra-lit)`.
- `<nav aria-label="Menu utama">` wraps `.sidebar-menu` (`flex: 1; overflow-y: auto; padding: 14px 12px`). Optional group headings `.sidebar-group-title` (Transaksi, Gudang, Master Data, Laporan): 700 11px, `letter-spacing: 0.14em`, uppercase, `color: rgba(255,244,230,0.5)`, `padding: 16px 12px 6px`; only render a heading when at least one link under it is visible to the role.
- `.sidebar-link`: `display: flex; align-items: center; gap: 10px; min-height: 42px; padding: 0 12px; border-radius: 10px; color: var(--dim); font: 500 15px var(--sans)`; hover `background: rgba(255,244,230,0.06); color: var(--cream)`. Active (`.active`, and `aria-current="page"`): `background: rgba(255,244,230,0.1); color: var(--cream); font-weight: 600`, with a 10×10 terra-lit star `::before` (`clip-path: var(--star)`); inactive links reserve the same 10px with a transparent `::before` so labels stay aligned.
- `.sidebar-user`: `padding: 18px 22px 22px; border-top: 1px solid var(--line-cream)`. Name 600 15px cream; role 13px `--dim`, written "Kasir", "Admin Stock", "Superadmin" (no "Role:" prefix; the line has `<span class="sr-only">Role: </span>`). Logout button: `.btn.btn-ghost-dark.btn-block` (new: `color: var(--cream); background: transparent; box-shadow: inset 0 0 0 1px rgba(255,244,230,0.3)`; hover `background: rgba(255,244,230,0.08)`), `margin-top: 14px`, `i-logout` icon, text "Keluar".

**Main** `.main-wrapper`: `margin-left: 248px; flex: 1; min-width: 0; display: flex; flex-direction: column`.

**Topbar** `<header class="topbar">`: `position: sticky; top: 0; z-index: 90; display: flex; align-items: center; gap: 16px; min-height: 72px; padding: 0 var(--side); background: rgba(244,235,221,0.86); backdrop-filter: blur(12px); border-bottom: 1px solid var(--hair)`.
- `.burger-btn` (hidden ≥1024px): `<button type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar">`, 44×44 circle, `background: rgba(255,244,230,0.62); border: 0; color: inherit`, `i-menu` icon. Replace the three-span burger.
- `.topbar-title` becomes `<h1 class="topbar-title">`: `flex: 1; min-width: 0; margin: 0; font: 400 clamp(24px, 2.2vw, 32px)/1 var(--serif); letter-spacing: -0.015em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis`. This is the page's single `<h1>`.
- `.topbar-actions`: a date chip `.chip` (44px tall pill, `padding: 0 16px; background: rgba(255,244,230,0.62); font: 600 14px var(--sans)`, `i-calendar`), rendered with Indonesian month names (`now()->translatedFormat('d F Y')`, `<time datetime="Y-m-d">`).

**Content** `<main class="content-area" id="main" tabindex="-1">`: `width: 100%; max-width: 1440px; margin: 0 auto; padding: 28px var(--side) 56px`. Flash alerts stay at the top of it.

**Page toolbar** `.page-tools` (new; replaces the inline `div` holding "Kembali" and page buttons): `display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px`. Back links are `.btn.btn-secondary` with `.ico.back` and the target name: "Riwayat transaksi", "Data barang".

**Grid** `.grid`: `display: grid; gap: 20px`; `.grid-cols-2/3/4` keep their names with `repeat(N, minmax(0, 1fr))`.

## Screens

**Login** (`auth/login.blade.php`): body `background: var(--paper)`; a page-wide `.lines` layer (abs `inset: 0 var(--side)`, 4 columns, `border-left: 1px solid var(--hair)` on each `<i>`, the last also `border-right`; `aria-hidden="true"`) behind a centered `.login-card` (`width: min(420px, 100%); padding: 36px 32px; border-radius: 24px; background: var(--surface); box-shadow: 0 22px 60px rgba(60,30,10,0.12)`). Header: `.label` "Sistem POS & Inventory", then `<h1>` "Toko Material A" (400 40px/0.95 serif, `margin: 0 0 8px`), subtitle 15px `--soft`. Fields as above; submit `.btn.btn-primary.btn-block.btn-lg`. Demo accounts block (`margin-top: 28px; padding-top: 18px; border-top: 1px dashed var(--hair-strong)`): 13px `--soft`, each account a `.code` chip on `--muted-bg`. Keep the demo block exactly as it is today (it is part of the recruitment test); remove it before a real deployment.

**Dashboard**: `.label` "01 Hari ini", then `.grid.grid-cols-4` of four `.stat` cards: "Penjualan hari ini" (Rp, `.is-accent`), "Transaksi hari ini" (`<small>Order</small>`), "Total item" (`<small>Item</small>`), "Stok menipis" (`.is-warn` when > 0 else `.is-ok`). Below, `.label` "02 Perlu perhatian" and `.grid.grid-cols-2` with two `.card.card-flush` tables: "Stok di bawah 10" (header link `.more` "Kelola stok") and "Transaksi terbaru" (`.more` "Lihat semua"). Card headers inside flush cards get `padding: var(--cell) var(--cell) 0`.

**POS — new order** (`orders/create`) — the most used screen; it is designed for a cashier standing at a counter.
- `.page-tools`: back to "Riwayat transaksi".
- `.pos-container`: `display: grid; grid-template-columns: minmax(0, 1fr) 400px; gap: 24px; align-items: start`.
- Left: a `.search` field (autofocus, placeholder "Cari SKU, nama barang, atau kategori", `aria-controls="itemsTable"`, `type="search"`) directly on the paper (no card around it), then a live count line `<p class="pos-count" aria-live="polite">` ("42 barang") 14px `--soft` `margin: 12px 0`, then the item table in `.card.card-flush`. Columns: SKU (`.code`), Nama barang (`.t-strong`), Kategori (`.badge-secondary`), Harga jual (`.t-right .num`), Stok (`.t-center`, badge with the UoM), Aksi (`.btn.btn-primary.btn-sm` with `i-plus`, "Tambah"; `aria-label="Tambah {nama} ke keranjang"`). Disabled when stock is 0. Hidden rows by search keep `hidden` (not `style.display`).
- Right: `.pos-cart` (renamed from `.pos-cart-sticky`, keep the old class as an alias): `position: sticky; top: 92px` (topbar + 20px). Inside, a `.card` with `border-top: 0; padding: 0; overflow: hidden`:
  - `.cart-head`: `padding: 20px var(--cell) 16px; border-bottom: 1px solid var(--hair)`; `<h2 class="card-title">Ringkasan order</h2>` and the item count chip (`#cartItemCount`, `.badge-secondary`).
  - `#stockErrorAlert` `.alert.alert-danger` with `role="alert"`, `margin: 16px var(--cell) 0`, text "Stok tidak mencukupi. Kurangi jumlah barang yang ditandai."
  - `#cartEmptyState` as `.empty` with `i-cart`: "Keranjang masih kosong." / "Pilih barang dari daftar di sebelah kiri."
  - `#cartList` (`max-height: min(340px, 38svh); overflow-y: auto; padding: 8px var(--cell)`): each rendered row `.cart-row` — grid `minmax(0,1fr) auto`, `padding: 12px 0; border-bottom: 1px solid var(--hair)`; name 600 15px, meta line (`.code` SKU · `.num` unit price) 13px `--soft`; right side `.qty` (`.btn-icon` minus, a 64px `.form-control` with `text-align: center; min-height: 36px; .num`, `.btn-icon` plus; `role="group" aria-label="Jumlah {nama}"`), then the line total `.num` 600 15px, then a `.btn-icon` remove (`i-x`, `aria-label="Hapus {nama}"`). A row over stock gets `.is-over`: qty input `aria-invalid="true"` and a 13px `--bad` line "Sisa stok N {uom}".
  - `.cart-totals` (replaces the inline grey box): `margin: 16px var(--cell); padding: 16px; border-radius: var(--radius-sm); background: var(--sunk)`; a `<dl>` of rows (`display: flex; justify-content: space-between; gap: 12px; font-size: 15px`, `dt` `--soft`, `dd` `margin: 0` `.num` 600): "Subtotal", "PPN 11%". Total row `.is-total`: `margin-top: 12px; padding-top: 12px; border-top: 1px dashed var(--hair-strong); align-items: baseline`; `dt` 700 12px `letter-spacing: 0.14em` uppercase ink ("Total"); `dd` `font: 400 clamp(30px, 2.6vw, 40px)/1 var(--serif); color: var(--terra)` + `.num`.
  - Payment method `.form-group` (`padding: 0 var(--cell)`), then the submit `.btn.btn-primary.btn-block.btn-lg` (`margin: 4px var(--cell) var(--cell); width: calc(100% - 2 * var(--cell))`), `i-check`, text "Proses transaksi". Disabled until the cart has items and no row is over stock.
- Totals are display only; the server stays the source of truth for subtotal, PPN and total.

**Orders list** (`orders/index`): `.page-tools` with a filter form (date inputs + `.btn-secondary` "Terapkan") on the left and `.btn.btn-primary` with `i-plus` "Order baru" on the right (only with `order.create`). Table in `.card.card-flush`: invoice `.code` in terra, date `.num`, cashier, payment `.badge-secondary`, total `.t-right .num` 600, action `.more` "Lihat struk".

**Receipt** (`orders/receipt`): on screen, `.page-tools` with back ("Riwayat transaksi") on the left and `.btn-primary` (`i-print`, "Cetak struk") plus `.btn-secondary` (`i-cart`, "Order baru") on the right. The receipt `.receipt` (new; replaces the inline card): `width: min(420px, 100%); margin: 0 auto; padding: 28px 24px; background: #FFFFFF; border-radius: 6px; box-shadow: 0 22px 60px rgba(60,30,10,0.12)`; store name 400 26px serif centered, address and phone 13px `--soft`; dashed separators (`border-top: 1px dashed var(--hair-strong)`); meta rows as `<dl>` (label `--soft`, value `.num`/`.code`); items table without backgrounds (13px, qty `.t-center`, prices `.t-right .num`); totals as in the cart, grand total 28px serif ink (not terra, so it prints black). Footer line "Terima kasih atas kunjungan Anda" 13px centered.

**Items & stock** (`items/index`, `stocks/add`, `prices/index`): list pages follow the orders list pattern (toolbar with `.search` + primary action, flush table). Stock column uses the three badges: Normal (> 10), Menipis (1–10), Habis (0). SKU is shown as `.code` and is read-only in the edit modal (`readonly` input with `--muted-bg` background and a note "SKU dibuat otomatis dan tidak bisa diubah"). Stock-in form: one `.card` `max-width: 640px`, quantity input `.num` with the UoM as a suffix inside the field (`.input-suffix`: abs right 14px, `--soft`).

**Stock movements** (`stocks/movements`): flush table; type column as badges: IN `.badge-success` "Masuk", OUT `.badge-danger` "Keluar"; before → after shown as two `.num` values separated by a 12px `i-arrow` (`--soft`), never a text arrow; order reference `.code` linking to the receipt.

**Master data** (UoM, payment methods, users, roles): toolbar + flush table + modals as above. Role privilege matrix (`roles/edit`): `max-width: 960px; margin: 0 auto`; each module is a row (`display: grid; grid-template-columns: minmax(0,1fr) repeat(N, auto); gap: 16px; padding: 14px var(--cell); border-bottom: 1px solid var(--hair)`) with the module name (600) and one labelled checkbox per permission (`<label>` wraps checkbox + action text, min 44px tall). Save button `.btn-primary` with `i-check` "Simpan privilege"; cancel `.btn-secondary` "Batal".

**Reports** (`reports/sales`, `reports/stock`): `.page-tools` with the date-range filter; a row of `.stat` cards for the range (total penjualan, jumlah transaksi, PPN) when the controller already provides those numbers — do not add new queries for them; then the flush table. Totals row in `<tfoot>`: `background: var(--sunk)`, 700, `.num`.

## Motion
Small and functional; nothing moves on its own.
- **Drawer** (below 1024px): `.sidebar` `transform: translateX(-100%); transition: transform 300ms var(--ease)`; `.sidebar.sidebar-open { transform: none }`. Overlay `.sidebar-overlay`: fixed `inset: 0; z-index: 99; background: rgba(29,24,20,0.45); opacity: 0; pointer-events: none; transition: opacity 300ms var(--ease)`; `.active` → `opacity: 1; pointer-events: auto`. Keep the function names `toggleSidebar()` / `closeSidebar()`; they also set `aria-expanded` on the burger, focus the first sidebar link on open, and return focus to the burger on close. Close on Escape, overlay click, link click, and resize to ≥1024px.
- **Cart row in**: `@keyframes pos-in { from { opacity: 0; transform: translateY(6px) } }`, 300ms `var(--ease)`, only on the row just added (class `is-new`, removed on `animationend`).
- **Total swap**: when the grand total text changes, replay `@keyframes pos-swap { from { opacity: 0.2; transform: translateY(6px) } }` (300ms) on `#cartTotalText` (remove the class, read `offsetWidth`, add it back) — the Wayfarer `wf-swap` pattern.
- **Modal**: backdrop fades 200ms; panel `pos-in` 300ms.
- **Hover**: buttons lift 1px (primary only); table rows change background only; no scaling of cards.
- Reduced motion (`prefers-reduced-motion: reduce`): no `pos-in`, no `pos-swap`, no translate on hover, drawer and overlay switch instantly (`transition: none`).

## Responsive
In this order:
- **≤1279px:** `.pos-container` `grid-template-columns: minmax(0, 1fr) 360px`. `.grid-cols-4` → 2 columns.
- **≤1023px:** the sidebar becomes the drawer (Motion), `.main-wrapper { margin-left: 0 }`, burger shows. `.pos-container` one column; `.pos-cart` `position: static`; add a fixed bottom bar `.pos-bar` (new, only on the POS screen, only below 1024px): `position: sticky; bottom: 0; z-index: 80; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 12px var(--side) calc(12px + env(safe-area-inset-bottom)); background: var(--night); color: var(--cream)` showing the item count and grand total (serif 26px, `--terra-lit`) and a cream `.btn` "Lihat keranjang" that scrolls to `#orderForm` and focuses its heading. The bar mirrors the values the cart script already computes; it is not a second form. `.grid-cols-3` → 1 column, `.grid-cols-2` → 1 column.
- **≤719px:** topbar `min-height: 60px`, title 22px, date chip hidden. Content padding `20px 14px 40px`. `.grid-cols-4` → 2 columns with `.stat-v` 28px. Tables keep horizontal scroll; first column (SKU or invoice) `position: sticky; left: 0; background: inherit` so rows stay identifiable. `.page-tools` stacks, buttons `flex: 1 1 auto`. Modals become bottom sheets: `align-items: flex-end; padding: 0`, panel `width: 100%; border-radius: 20px 20px 0 0; padding-bottom: calc(24px + env(safe-area-inset-bottom))`. Cart rows wrap: name on the first line, qty and line total on the second.
- **≤359px:** `.grid-cols-4` → 1 column; `.btn` `padding: 0 14px`.
- **`max-height: 500px`** (phone landscape): topbar not sticky; `#cartList` `max-height: 200px`.
- No horizontal page scroll from 320px up (tables scroll inside `.table-responsive` only).

## Print
`@media print` (receipt, and any page printed by accident):
- `@page { size: 80mm auto; margin: 4mm }`.
- Hide `.sidebar, .sidebar-overlay, .topbar, .no-print, .alert, .page-tools, .skip, .pos-bar`. `.main-wrapper { margin: 0 }`, `.content-area { padding: 0; max-width: none }`, `body { background: #FFFFFF }`.
- `.receipt { width: 100%; padding: 0; box-shadow: none; border-radius: 0; color: #000000; font: 400 11px/1.4 var(--mono) }`; store name 16px bold mono (no serif on thermal paper); all greys print as `#000000`; badges print as plain text without background or dot.
- Do not set `print-color-adjust: exact`; let thermal printers drop colour.

## Accessibility and performance
- One `<h1>` per page (the topbar title; the login page's store name). Card titles are `<h2>`; modal titles `<h2>`.
- Skip link to `#main`. Sidebar inside `<nav aria-label="Menu utama">`; active link `aria-current="page"`.
- Burger: `aria-expanded`, `aria-controls="sidebar"`, label switches between "Buka menu" and "Tutup menu".
- Tables: `<th scope="col">`; numeric columns right-aligned; every icon-only button has an `aria-label` naming the item it acts on.
- Live regions: search result count (`aria-live="polite"`), cart item count and grand total (`#cartItemCount` and the total wrapped in one `aria-live="polite"` region, updated after each change, not per keystroke — debounce 300ms), stock error `role="alert"`, flash alerts as above.
- Touch targets: 44px minimum for anything a cashier taps on the POS screen (`.btn-sm` 36px is allowed only in dense admin tables).
- Status is never colour alone: badges carry text, the over-stock row carries a text line, the disabled checkout keeps its label.
- Contrast: body text ink on paper/surface ≥ 12:1; `--soft` on `--surface` ≥ 4.5:1; terra on surface 5.6:1; status pairs ≥ 4.5:1; cream on night ≥ 13:1. Verify after any token change.
- Keyboard on POS: search is focused on load; Enter in the search with exactly one visible row adds that item; Escape clears the search. After adding, focus stays in the search so the cashier can keep scanning.
- Performance: one stylesheet, one font request (`display=swap`), no images in the UI. No JS libraries. Scripts stay inline per view (`@push('scripts')`) as today.
- Reduced motion covered under Motion.

## Do not
- Do not change business logic, validation, routes, permissions, ids used by scripts, or form field names.
- Do not compute totals only on the client; the server calculation stays authoritative.
- Do not use emoji, icon fonts or text arrows; use the sprite.
- Do not use the serif for body text, table cells, form inputs or the printed receipt — only for the brand, page titles, card titles, stat values and the grand total.
- Do not use terra or status colours for decoration; terra marks the accent (active nav star, labels, invoice number, grand total), status colours mark stock and results.
- Do not leave inline `style="…"` in views except for values that are truly per-record (none exist today).
- Do not hide content from screen readers with `display: none` when it should be read (e.g. the cart total region).
- Do not add Tailwind utility classes to the Blade views or move this stylesheet into the Vite pipeline.
- Do not add new features (charts, new reports, new queries) as part of the restyle.

## Integration
- Work on a branch (`feat/design-refresh`); one commit per area: tokens & base, shell, POS, lists & modals, reports, print.
- Rewrite `public/css/style.css` in this order: tokens, base, sprite/ico, buttons, forms, tables, badges, alerts, cards, modal, stat, empty, shell (skip, sidebar, topbar, content), screens (login, POS, receipt, roles), motion, responsive, print.
- Keep old class names as aliases where views or scripts depend on them (`.font-mono`, `.pos-cart-sticky`, `.font-weight-bold`) until every view is migrated, then remove them.
- Texts in this file that differ from the current UI copy (sentence case such as "Proses transaksi", "Lihat semua") are intentional; keep all other Indonesian copy as it is.
- The store name, address, phone number and demo accounts are sample content from the test brief; replace them before a real deployment.

## Final check
Confirm each statement before you finish:
1. At 1440×900 the app opens with the dark sidebar on the left, the paper topbar with a serif page title, and no emoji or text arrows anywhere; the active menu item shows the terra-lit star.
2. On the POS screen a cashier can search, add, change quantity and remove items with keyboard alone; the grand total in serif terra updates with a short swap; an over-stock row shows a text warning and disables "Proses transaksi"; the server still rejects an over-stock order.
3. Every list page uses the same toolbar, flush table, badges and modal; modals open and close with Escape and return focus.
4. The dashboard shows four stat cards with serif numbers and two flush tables; stock states read "Normal", "Menipis", "Habis".
5. The receipt prints on 80mm paper in black mono with nothing else from the page.
6. At 1024×768 the cart drops below the catalogue and the bottom bar shows the total; at 390×844 nothing overflows horizontally, the drawer opens and closes by click and Escape, and modals are bottom sheets.
7. With reduced motion nothing slides or fades; focus rings are visible on every control; `grep -rn 'style="' resources/views` and `grep -rn 'var(--' resources/views` return nothing; `php artisan test` still passes.
