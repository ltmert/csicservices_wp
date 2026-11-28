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

## Fixed
- [x] **Dead `/company/` footer link removed** (2026-11-28). It was a plain WordPress nav menu item in "Footer Menu 1" (`wp menu item delete 1030`), not a builder template — no real "About/Company" page exists to repoint it to, so it was removed rather than pointed somewhere invented. Live now, cache purged.

## Found, not yet fixed (needs your go-ahead)
- [ ] `/category/uncategorized/` returns 200 (not dead) — no action needed there; the audit's screenshot may have been for a different/older state.

## Elementor / page-builder audit (owner asked, 2026-11-28) — DONE, mostly good news
- **The Elementor plugin is not installed on this site at all** (checked the full plugin list, active + inactive). Nothing currently depends on it.
- **`header.php` and `front-page.php`/`page-csic-master.php` are fully custom-written** — no Elementor code at all, confirmed by reading them directly. `footer.php` (stock Hello Elementor) still has one `elementor_theme_do_location()` call, but it's guarded by `function_exists()` and is already a silent no-op since Elementor isn't present; it falls straight through to this repo's own `template-parts/footer.php`.
- **GutenKit Blocks is active** and owns two `elementskit_template` DB posts named "Header"/"Footer" (IDs 1038/1291) — confirmed these are **orphaned/unused**: the live site's actual nav markup (fixed header, `.csic-nav-link`/`.csic-flip` classes, `template-parts/csic-nav-links.php`) matches `header.php` exactly, with zero reference to GutenKit anywhere in the theme's PHP. Nothing in this repo calls into GutenKit to render the header/footer.
- **One real, small GutenKit dependency found:** a `services` custom-post-type entry titled "CRO" (ID 1353) has a GutenKit/Gutenberg block in its content. Haven't checked yet whether that CPT entry is actually displayed anywhere on the live site, or what breaks if GutenKit is deactivated while it's still there. Say the word and I'll check that one post and clean it up (rewrite in plain HTML) so GutenKit has zero real dependents left.
- **Net finding: you can most likely deactivate GutenKit Blocks today with only that one "CRO" post potentially affected.** Removing the Elementor plugin was never a risk — it isn't there to remove.
- Not yet reviewed: `includes/elementor-functions.php` / `includes/customizer-functions.php` (stock files) for dead Elementor-only code paths — low priority since they're already safe no-ops, but flagging if you want a full cleanup pass later.
- The "Services Services" / "Get Audit Get Audit" duplicate-label bug from the original audit **looks already fixed** as a side effect of earlier work in this repo: `csic-nav-links.php`'s flip-hover effect intentionally renders each label twice in the DOM (`.csic-flip-top`/`.csic-flip-bottom`, for a departure-board hover animation) but CSS (`overflow:hidden` mask) only shows one at a time. I checked the live homepage and Atlanta SEO page HTML — no visible duplicate text. The one loose end: both copies are real text nodes in the DOM, which a text-scraping SEO/accessibility tool (or a screen reader) would still see as duplicated. Minor; can add `aria-hidden="true"` to the decorative copy if you want it fully clean.
- [ ] Rank Math's SEO Details column showing "Schema: Article" and healthcare missing a canonical (from your audit) — I checked live: canonical tags are correct and self-referencing on all 5 original pages today, and Article schema is now off on all 6. Not sure if the audit screenshot was taken before some earlier fix or is just stale; flagging in case you want to double-check your own screenshots' timestamps.

## What I verified instead of just assuming
- Confirmed via SSH/WP-CLI: Rank Math SEO (free `1.0.273`) **+ Rank Math PRO `3.0.108`** both active.
- Confirmed all 5 target pages existed already (`/atlanta-seo-company/`, `/dental-seo-services/`, `/healthcare-seo-services/`, `/website-design-atlanta/`, `/reputation-management-atlanta/`); `/law-firm-seo-services/` did not exist (now built as a draft).
- Checked every internal link already on these 5 pages (Chamblee/Roswell/Shopify/sprint/dental-growth/get-audit) — all return 200, nothing dead.
- `/company/` returns 404 site-wide; not linked from any of the 6 service pages themselves (it's in the global Header/Footer, see above).
