# SEO Overhaul — Open Items for Owner (Phase 0)

Generated during the Phase 0 audit. Nothing below has been executed — all of it needs your input or approval before Phase 1/2 work starts.

## Decisions needed before Phase 1
- [ ] **Homepage keyword target**: keep homepage on a broad "Atlanta SEO & Shopify Growth Agency" rewrite, or point it at `atlanta seo company` directly and let `/atlanta-seo-company/` be the deeper supporting page? (Semrush data below favors making the homepage the `atlanta seo company` target — see audit summary.)
- [ ] **Law-firm cluster survivor**: recommend `/best-law-firm-seo-company-atlanta-guide/` as the hub (see rationale in chat). Confirm before any merge/redirect work starts.
- [ ] **Verticals to build**: HVAC and plumber pages are "ask first" per the brief — in or out?
- [ ] **`/seo-company-cumming/`**: brief assumed this page exists; it currently 404s. Confirm whether it never existed, was deleted, or the slug is wrong, before deciding how to treat the Cumming market.

## Proof/content you must supply (placeholders will stay hidden/draft until filled)
- [ ] `/seo-growth-sprint/` — live page currently shows raw `[PROOF_1]`, `[PROOF_2]`, `[TESTIMONIAL_1]` placeholders in the Results section. Needs real proof or the section hidden.
- [ ] Case study numbers / client names / testimonials for any new service or industry page (none will be invented).
- [ ] Pricing or "what's included" specifics for `/shopify-seo-ads/` expansion.
- [ ] Real NAP phone number and/or street address — none appears anywhere in the current header or footer templates (see audit summary). Needed for LocalBusiness/ProfessionalService schema and footer consistency.

## Things found broken/odd, not yet touched
- [ ] Footer "Niche Campaigns" dropdown (`template-parts/csic-landing-footer.php`) links "Cookie Policy" to `https://csicservices.com/elementor-5228/` — a default Elementor numeric slug. Works (200) but should probably get a real slug/title.
- [ ] `/shopify-seo-ads/` has no meta description at all (Rank Math is falling back to blank).

---

# Phase 1 — Open Items for Owner

## Pricing — on hold per owner (2026-11-28)
Every one of the 6 service-vertical pages (Atlanta SEO, dental, healthcare, website design, reputation, law firm) has a "What This Costs" section with a hidden `<!-- [NEEDS REAL PROOF: ...] -->` comment instead of invented numbers. Owner said to hold pricing for now — may need to stay hidden a while. No action needed until told otherwise:
- [ ] Atlanta SEO company — retainer/sprint pricing tiers
- [ ] Dental SEO — pricing tiers
- [ ] Healthcare SEO — pricing tiers
- [ ] Website design & SEO — pricing ranges (new build vs. migration, WordPress vs. Shopify)
- [ ] Reputation management — pricing
- [ ] Law firm SEO — pricing tiers

## Case studies / proof — needed before these can go in
- [ ] **Sirins Legal case (4.0X traffic, +6k monthly sessions)** — per your ground rules, I have NOT put this on the new `/law-firm-seo-services/` draft or anywhere else without your confirmation. It's flagged in a hidden comment on that page as the one documented result available. Confirm the numbers and whether/where to use them.
- [ ] Before/after ranking or traffic case studies for: Atlanta SEO, dental, healthcare, website design/migration, reputation management — all currently hidden `[NEEDS REAL PROOF]` placeholders in their "How We Measure Results" sections.

## Decisions needed
- [x] **`/law-firm-seo-services/` published (post ID 6240)** and linked from the Footer Menu (live) and homepage "Industries We Specialize In" pills (on branch `seo-fixes`, goes live on merge — see note below). Added alongside, not instead of, the existing `/csic-law-firm-seo-growth/` pill, since repointing/retiring that one is still the Phase 2 "propose first" decision.
- [ ] I didn't have "the earlier prompt" with the law-firm keyword targets in hand, so I set the focus keyword to `law firm seo company` (matching the naming pattern of the other 5) and the SEO title/description myself. Confirm or give me the actual target keywords if different.
- [ ] Rank Math's sitewide default schema for the **Page** post type is "Article" (Titles & Meta → Pages) — that's a global setting, not specific to these 6 pages, and I didn't touch it since changing it would affect every Page on the site. Instead I disabled the Article schema per-page (`rank_math_rich_snippet = off`) and added a theme-level `Service` schema scoped to just `template-service.php`. Confirm this scoped approach is fine rather than changing the sitewide default.

## Found, not yet fixed (needs your go-ahead)
- [ ] **Correction to an earlier note in this file:** the dead `/company/` link is NOT in an ElementsKit/GutenKit builder template. It's a plain WordPress nav menu item in "Footer Menu 1" (`wp menu item list`), rendered by this repo's own `template-parts/footer.php`. Trivial, low-risk fix (point it at a real page or remove the item) — just say go and I'll do it via wp-cli, live, in under a minute.
- [ ] The "Services Services" / "Get Audit Get Audit" duplicate-label bug (Phase 2 item) — haven't tracked down the exact cause yet; didn't find it on a quick spot-check of the Atlanta SEO page's rendered HTML. Will dig in properly when we get to Phase 2.
- [ ] `/category/uncategorized/` returns 200 (not dead) — no action needed there; the audit's screenshot may have been for a different/older state.

## Elementor / page-builder dependency (owner asked, 2026-11-28)
Owner wants everything non-Elementor, so removing the Elementor plugin wouldn't break anything. What I found:
- **The Elementor plugin is not installed at all on this site today** (checked full plugin list, active + inactive) — so nothing currently depends on it being active. The theme is still named "Hello Elementor," and `header.php`/`footer.php` both contain an `elementor_theme_do_location()` call guarded by `function_exists()`, which is already a silent no-op since Elementor isn't present — confirmed this via the actual dispatch logic, not just a guess.
- The real page-builder dependency is **GutenKit Blocks** (`gutenkit-blocks-addon`, active), which owns two `elementskit_template` posts named "Header" and "Footer" (DB IDs 1038/1291). I haven't yet confirmed whether those two are actually what renders the live site nav, or legacy/orphaned content — the fixed-position nav header on live pages may actually be coming from GutenKit's own global-conditions system rather than this theme's `template-parts/header.php`. This needs a proper audit before I can say "safe to remove GutenKit" one way or the other.
- `includes/elementor-functions.php` and `includes/customizer-functions.php` (stock Hello Elementor files) still contain Elementor-only code paths — safe no-ops today, but not yet reviewed line-by-line for anything that assumes Elementor is active.
- **Needs a dedicated audit pass** (separate from Phase 1-5 of the SEO work) to: (1) confirm what GutenKit actually controls on the live site, (2) confirm the real header/footer rendering path, (3) decide whether to keep Hello Elementor as the theme shell (with Elementor-specific code left as inert/dead) or migrate off it. Tell me if you want that as its own task before or alongside Phase 2.
- [ ] Rank Math's SEO Details column showing "Schema: Article" and healthcare missing a canonical (from your audit) — I checked live: canonical tags are correct and self-referencing on all 5 original pages today, and Article schema is now off on all 6. Not sure if the audit screenshot was taken before some earlier fix or is just stale; flagging in case you want to double-check your own screenshots' timestamps.

## What I verified instead of just assuming
- Confirmed via SSH/WP-CLI: Rank Math SEO (free `1.0.273`) **+ Rank Math PRO `3.0.108`** both active.
- Confirmed all 5 target pages existed already (`/atlanta-seo-company/`, `/dental-seo-services/`, `/healthcare-seo-services/`, `/website-design-atlanta/`, `/reputation-management-atlanta/`); `/law-firm-seo-services/` did not exist (now built as a draft).
- Checked every internal link already on these 5 pages (Chamblee/Roswell/Shopify/sprint/dental-growth/get-audit) — all return 200, nothing dead.
- `/company/` returns 404 site-wide; not linked from any of the 6 service pages themselves (it's in the global Header/Footer, see above).
