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

## Pricing — needed before these placeholders can be filled in
Every one of the 6 service-vertical pages (Atlanta SEO, dental, healthcare, website design, reputation, law firm) now has a "What This Costs" section with a hidden `<!-- [NEEDS REAL PROOF: ...] -->` comment in the page source instead of invented numbers. These stay hidden/draft-only until you supply real figures:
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
- [ ] **`/law-firm-seo-services/` is built as a draft (post ID 6240)** but is **not yet linked from the footer or homepage** as the brief asked. Reason: it's a draft, so those links would 404 for anonymous visitors until it's published — footer especially, since that's site-wide. Tell me when to publish it (after you've reviewed the content and pricing/proof placeholders), and I'll publish it and add the links in the same step.
- [ ] I didn't have "the earlier prompt" with the law-firm keyword targets in hand, so I set the focus keyword to `law firm seo company` (matching the naming pattern of the other 5) and the SEO title/description myself. Confirm or give me the actual target keywords if different.
- [ ] Rank Math's sitewide default schema for the **Page** post type is "Article" (Titles & Meta → Pages) — that's a global setting, not specific to these 6 pages, and I didn't touch it since changing it would affect every Page on the site. Instead I disabled the Article schema per-page (`rank_math_rich_snippet = off`) and added a theme-level `Service` schema scoped to just `template-service.php`. Confirm this scoped approach is fine rather than changing the sitewide default.

## Found, not yet fixed (needs your go-ahead — bigger blast radius)
- [ ] **Dead link `/company/` and the duplicated nav labels ("Services Services", "Get Audit Get Audit")** both live in the site's global Header/Footer templates, which are **ElementsKit builder templates** (post IDs 1038 "Header" and 1291 "Footer" — NOT Elementor Theme Builder as the theme's own docs assumed, and not files in this repo). These render on every page site-wide, including the 6 service pages. I did not edit them: they're shared, high-blast-radius, and the duplicate-label issue is explicitly scheduled for Phase 2 in your brief ("find the cause... fix it once at the template level"). Confirm you want me to go into the ElementsKit builder data for this, and I'll scope it properly rather than hand-editing the builder's JSON blind.
- [ ] `/category/uncategorized/` returns 200 (not dead) — no action needed there; the audit's screenshot may have been for a different/older state.
- [ ] Rank Math's SEO Details column showing "Schema: Article" and healthcare missing a canonical (from your audit) — I checked live: canonical tags are correct and self-referencing on all 5 original pages today, and Article schema is now off on all 6. Not sure if the audit screenshot was taken before some earlier fix or is just stale; flagging in case you want to double-check your own screenshots' timestamps.

## What I verified instead of just assuming
- Confirmed via SSH/WP-CLI: Rank Math SEO (free `1.0.273`) **+ Rank Math PRO `3.0.108`** both active.
- Confirmed all 5 target pages existed already (`/atlanta-seo-company/`, `/dental-seo-services/`, `/healthcare-seo-services/`, `/website-design-atlanta/`, `/reputation-management-atlanta/`); `/law-firm-seo-services/` did not exist (now built as a draft).
- Checked every internal link already on these 5 pages (Chamblee/Roswell/Shopify/sprint/dental-growth/get-audit) — all return 200, nothing dead.
- `/company/` returns 404 site-wide; not linked from any of the 6 service pages themselves (it's in the global Header/Footer, see above).
