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

---

# Phase 2 — Status (2026-11-28)

## Done
- [x] **Cleaned up the "CRO" GutenKit-dependent post (ID 1353).** Its content was GutenKit demo/placeholder text ("Blog post with meta info button..."), not real CSIC copy, on a custom post type (`services`) that isn't even registered anymore (confirmed `get_post_type_object('services')` returns null, URL 404s) — it was already invisible, orphaned leftover test data. Moved to trash (reversible), not permanently deleted. GutenKit now has zero live dependents anywhere on the site.
- [x] **Found and fixed the real cause of the "Email Layout URL" / "Website Layout Name" stray-label bug.** It's not a form-plugin bug — it's this theme's own CSS. WPForms correctly hides fields with `label_hide=1` via its `wpforms-label-hide` class, but `dental_growth_template.php`, `page-shopify-seo-audit.php`, and `template-audit-isolated.php` all had `.wpforms-field-label { display: block !important; }` with no exception, which re-exposed WPForms' internal composite accessibility label — confirmed on the live dental page it literally rendered `<label>Email Website /</label>`. Fixed by excluding `.wpforms-label-hide` from the forced-visible rule in all 3 files.
- [x] **"Please enable JavaScript" showing twice** — checked this closely: it's WPForms' own dual fallback (a `<noscript>` tag plus a JS-removable `<div>`), both carrying the same text by design. With JS enabled, neither should be visible to a real visitor; WPForms' own JS (confirmed loading) hides the div. I believe the original audit tool was reading raw HTML/text rather than a real rendered browser, same as the label issue above. No code change needed here — flagging in case you want it verified with an actual form submission (see below).
- [x] **`template-parts/csic-landing-footer.php`** — "Select Target Radius..." placeholder didn't describe what the dropdown does (it jumps to a campaign landing page, not a geo radius); the destination options were already correct. Relabeled to "Jump to a Campaign Page...".
- [x] **`dental_growth_template.php`** — removed "Get your special pricing for your practice" sitting directly under the already-public $2,500/mo price (contradicted it). Did NOT touch the $2,500/mo figure itself since that's pre-existing, already-public pricing, not a new reveal — flag if you want that hidden too given the "hold pricing" note from Phase 1.
- [x] **`template-law-seo.php`** — the unattributed pull quote ("Our website looks great, but the phone isn't ringing.") is now labeled "A common complaint we hear from firms before they switch agencies" instead of reading like a real, unsourced client quote.
- [x] **`front-page.php`** — hero image alt text "Dashboard" → descriptive alt text.
- [x] **`/atlanta-ppc-company/` (post 4221)** — removed the duplicated intro paragraph that sat under the truncated "What Does an Atlanta PPC" heading (verified live: one copy of the paragraph, complete heading). Byline changed off the raw `csic_786` username — see below. Added a hidden `[NEEDS REAL PROOF]` placeholder for a PPC case study.
- [x] **Bylines** — there is no real-person author account on this site at all (checked `wp user list`: `admin_fiver`, `csic_786`, `csic_api`, and a random-string admin, all system accounts). Rather than invent a fake person's name (which would be its own kind of fake proof), renamed the display name of both `csic_786` and `csic_api` to **"CSIC Services Team"** — honest, not a fabricated individual. This also pre-fixes the Phase 4 item about the law guide post's `csic_api` byline.

## Found, flagged, not touched
- [ ] `template-law-seo.php` has an unsourced stat: "Why 90% of Law Firms Fail to Rank" — same category as the pull quote (no source for that number). Not in the original Phase 2 list, so I didn't touch it; flagging since it's the same kind of claim.
- [ ] Old `/csic-dental-firm-seo-growth/` and `/csic-law-firm-seo-growth/` pages still have their own placeholder issues (stray "/ Name Email" field, dead-anchor check) not yet revisited after the WPForms CSS fix above — worth a quick re-check now that the label bug is fixed, since some of what the original audit saw may simply disappear.
---

# seo-fixes-2 — Before/After (2026-11-28)

Branch `seo-fixes-2` off `seo-fixes` (which is now merged into `main` — PR #16). Backup: `seo-audit/backups/phase3-pages-2026-11-28.xml` (all 6 service pages, taken before this round's edits).

**Live now (DB/content changes via wp-cli):**
1. Removed the duplicate empty "Frequently Asked Questions" heading from `/atlanta-seo-company/`'s content (the real one comes from the template's FAQ section — before: two headings, after: one).
2. Removed the "Law Firm SEO" item from the global Footer Menu (was showing on every page incl. dental/reputation, where it was irrelevant — before: present site-wide, after: gone, footer nav consistent again).
3. Set a reputation-specific hero-bullet override on `/reputation-management-atlanta/` ("Review monitoring & response" instead of "Technical SEO audit & fixes") — **inert until the code below deploys** (see note).

**On branch, not live yet (needs merge to `main` to deploy):**
4. Homepage "Industries We Specialize In": before — 3 pills, 2 pointing at the old `/csic-law-firm-seo-growth/` and `/csic-dental-firm-seo-growth/` pages plus one at the new law page; after — 3 full cards (Law/Dental/Healthcare) pointing only at the new pages, old-growth-page links removed from the homepage.
5. New homepage "More Ways We Help" pill row: `/atlanta-seo-company/`, `/website-design-atlanta/`, `/reputation-management-atlanta/`, `/atlanta-ppc-company/` (before: none of these were linked from the homepage).
6. Footer "Niche Campaigns" dropdown: before — 3 options (old dental/law growth pages + Salesforce, all still returning 200); after — 4 new options added (Atlanta SEO, Dental SEO, Healthcare SEO, Law Firm SEO → new pages) alongside the existing ones, none removed.
7. "serving high-growth brands globally" → Atlanta/Georgia-focused wording, in both `csic_legal_template.php` and `template-parts/csic-landing-footer.php` (the homepage and 3 old isolated templates use the latter).
8. template-service.php's hero "What's Included" bullets are now per-page overridable (`csic_hero_bullets` postmeta) — this is what reputation's override from #3 depends on.

**Checked, already correct — no change made:**
9. `#audit` anchor: confirmed live on all 6 pages — the "Request Strategy" button's `href="#audit"` already matches a real `<section id="audit">` on every one. Nothing was broken here.
10. Rank Math/schema: confirmed live on all 6 pages — `Service` and `FAQPage` JSON-LD both present (via this theme's own schema code from the `seo-fixes` PR, not Rank Math's native schema builder, but functionally equivalent and already deployed).

## Still needs a merge
Items 4–8 above only take visual effect once `seo-fixes-2` is merged to `main` (same deploy-on-push setup as before). Say when you want that pushed/merged.

## Done (owner's 4 follow-up decisions, 2026-11-28)
- [x] **Noindex applied** to `/csic-dental-firm-seo-growth/` (5526) and `/csic-law-firm-seo-growth/` (5522) via `rank_math_robots` postmeta. Confirmed live: `<meta name="robots" content="follow, noindex"/>` on both. Internal links/dropdown entries left as-is (noindex doesn't break them as PPC landing pages, and you can still run ads to them).
- [x] **"Why 90% of Law Firms Fail to Rank"** → "Why Most Law Firms Fail to Rank" (`template-law-seo.php`).
- [x] **Dental page's public "$2,500/mo"** → "Custom Pricing" (`dental_growth_template.php`), consistent with holding pricing everywhere for now.
- [~] **Test form submission — attempted, inconclusive.** Tried a real POST to the dental page's non-JS form fallback (with a clearly-labeled "CSIC QA TEST - please ignore/delete" name and a non-real email) to confirm the fixed labels work end-to-end. It did not go through — no new row in `wpforms_entries`, response page re-rendered with validation errors. WPForms' anti-spam token/timing check is JS-computed and I can't fully replicate it with curl, so this was inconclusive rather than a failure — **nothing was actually submitted to your CRM/inbox.** The label-hide CSS fix itself is still confirmed correct by direct inspection of the rendered HTML (separate from this submission test). If you want a true end-to-end test, that needs an actual browser; let me know if you want me to pursue that, or you can submit one yourself.
- [ ] Rank Math's SEO Details column showing "Schema: Article" and healthcare missing a canonical (from your audit) — I checked live: canonical tags are correct and self-referencing on all 5 original pages today, and Article schema is now off on all 6. Not sure if the audit screenshot was taken before some earlier fix or is just stale; flagging in case you want to double-check your own screenshots' timestamps.

## What I verified instead of just assuming
- Confirmed via SSH/WP-CLI: Rank Math SEO (free `1.0.273`) **+ Rank Math PRO `3.0.108`** both active.
- Confirmed all 5 target pages existed already (`/atlanta-seo-company/`, `/dental-seo-services/`, `/healthcare-seo-services/`, `/website-design-atlanta/`, `/reputation-management-atlanta/`); `/law-firm-seo-services/` did not exist (now built as a draft).
- Checked every internal link already on these 5 pages (Chamblee/Roswell/Shopify/sprint/dental-growth/get-audit) — all return 200, nothing dead.
- `/company/` returns 404 site-wide; not linked from any of the 6 service pages themselves (it's in the global Header/Footer, see above).
