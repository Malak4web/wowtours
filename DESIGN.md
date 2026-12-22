# DESIGN.md — Wow Tour (`wow-tour.de`)

## Visual Identity (`Morgenlicht` — Brand Book v1.0)
- **Color Strategy:** Committed Nile Green structural fields (`#0F4F4C`) balanced with warm Desert Sand (`#F4EEE3`), crisp White (`#FFFFFF`), Night Ink body text (`#0F1F1E`), and Saffron (`#C27C0E` / `#9F6207` accessible button fill) & Morning Sun (`#F4B467`) sunrise accents.
- **Typography:**
  - German & English: `Alegreya Sans` (ExtraBold 800 display, Bold 700 subheads/buttons, Medium 500 emphasis, Regular 400 body, Italic 400 guest quotes).
  - Arabic (RTL): `Tajawal` (ExtraBold 800, Bold 700, Medium 500, Regular 400), strict `dir="rtl"`, `line-height: 1.7`, zero letter-spacing, Western digits (`0–9`), `"Wow Tour"` kept in Latin script.
- **Signature Graphic Elements:**
  - **Horizon Rule:** 72px × 4px rounded saffron/morning-sun bar anchoring section headings and the USP promise bar.
  - **Sun Arch:** Half-circle top-cropped photo frames (`border-radius: 999px 999px 16px 16px`) for hospitality imagery and Ahmed Shehata's portrait.
  - **Brand Iconography:** 8 custom 24px line icons (`1.75px` stroke, round caps) in `resources/js/components/BrandIcon.vue` rendered in Nile Green or Night Ink (Morning Sun on dark Nile Green bands).
- **Imagery Provenance:** All 11 photographic assets in `public/assets/images/` come directly from the approved `Wow Tour Brand Assets.zip` (Google Flow scenes + Ahmed Shehata's AI-enhanced portraits; strictly zero women).
- **Architecture:** Pure Laravel 13 backend (no third-party Composer packages) + MySQL (`wow_tour`) + Vue 3 SPA (`resources/js/App.vue`, `TourDrawer.vue`, `BrandIcon.vue`).
