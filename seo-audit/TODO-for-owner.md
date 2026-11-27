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
