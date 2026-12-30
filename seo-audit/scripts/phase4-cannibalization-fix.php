<?php
/**
 * Phase 4: fix keyword cannibalization in the law-firm SEO page cluster.
 * Run via: wp eval-file seo-audit/scripts/phase4-cannibalization-fix.php
 *
 * Backup taken before this runs: seo-audit/backups/cannibalization-fix-2026-12-30-posts-dump.json
 * and -postmeta-dump.txt (full post_content + full postmeta for all 8 affected IDs).
 *
 * Covers:
 *  - Title/H1 (post_title) + Rank Math title/description/focus keyword for the
 *    4 keyword-owner pages and 2 supporting pages that needed a new angle.
 *  - One contextual internal link added/retargeted per page (item 2 of the plan).
 *  - A Rank Math 301 redirect merging reputation-management-atlanta-is-critical
 *    into the blueprint page (item 3).
 *
 * Idempotent: title/meta updates are safe to re-run (they just set the same
 * value again); the content str_replace edits warn and skip instead of
 * double-applying if the target text is already gone.
 */

// ---------------------------------------------------------------------------
// 1. Title / H1 + Rank Math fields
// ---------------------------------------------------------------------------

$pages = array(
	// best-law-firm-seo-company-atlanta-guide -- owns "law firm seo services", "law firm seo atlanta"
	6093 => array(
		'post_title'              => "Law Firm SEO Services in Atlanta: How to Choose the Right Company",
		'rank_math_title'         => "Law Firm SEO Services in Atlanta: How to Choose | CSIC Services",
		'rank_math_description'   => "Shopping for law firm SEO services in Atlanta? Compare scope, pricing and contract terms before you sign \xe2\x80\x94 plus a free visibility check.",
		'rank_math_focus_keyword' => 'law firm seo services',
	),
	// atlanta-law-firm-seo -- owns "atlanta law firm seo", "seo for law firms atlanta", "local seo for law firms atlanta"
	6121 => array(
		'post_title'              => "Atlanta Law Firm SEO & Local SEO for Law Firms",
		'rank_math_title'         => "Atlanta Law Firm SEO & Local SEO for Law Firms | CSIC",
		'rank_math_description'   => "Atlanta law firm SEO and local SEO for law firms in Atlanta \xe2\x80\x94 built for solo and small-firm attorneys. Improve Google Maps visibility. Free check.",
		'rank_math_focus_keyword' => 'atlanta law firm seo',
	),
	// georgia-lawyer-seo -- owns "georgia lawyer seo" (title already correct, just adding meta that was blank)
	6071 => array(
		'rank_math_title'         => "Georgia Lawyer SEO: 2026 Growth Guide | CSIC Services",
		'rank_math_description'   => "Georgia lawyer SEO strategy for 2026 \xe2\x80\x94 rankings, leads and local visibility for law firms across the state. See what's working now.",
		'rank_math_focus_keyword' => 'georgia lawyer seo',
	),
	// atlanta-attorney-seo-marketing-content-ideas -- supporting, content-ideas angle only
	5797 => array(
		'post_title'              => "Law Firm Content Marketing Ideas for Atlanta Attorneys",
		'rank_math_title'         => "Law Firm Content Ideas for Atlanta Attorneys | CSIC Services",
		'rank_math_description'   => "15+ content marketing ideas for Atlanta law firms: local legal FAQs, case studies, video and deep-dive guides for your firm's content calendar.",
		'rank_math_focus_keyword' => 'law firm content ideas',
	),
	// atlanta-attorney-seo-marketing -- supporting, new pricing/cost angle (kept live, not merged)
	6070 => array(
		'post_title'              => "Law Firm SEO Pricing: What Atlanta Attorneys Actually Pay",
		'rank_math_title'         => "Law Firm SEO Pricing & Cost Guide for Atlanta Attorneys | CSIC",
		'rank_math_description'   => "What does law firm SEO really cost in Atlanta? A breakdown of pricing models, typical retainers, and what drives the price up or down.",
		'rank_math_focus_keyword' => 'law firm seo pricing',
	),
	// csic-law-firm-seo-growth -- supporting, service + case-study angle (noindexed, PPC-only; meta only, H1 is in template-law-seo.php)
	5522 => array(
		'rank_math_title'         => "Law Firm SEO Growth Program & Case Study | CSIC Services",
		'rank_math_description'   => "See how CSIC's 90-day law firm growth program works, backed by a documented case study \xe2\x80\x94 not generic SEO promises. Get a free gap analysis.",
		'rank_math_focus_keyword' => 'law firm seo case study',
	),
);

foreach ( $pages as $id => $cfg ) {
	$update = array( 'ID' => $id );
	if ( isset( $cfg['post_title'] ) ) {
		$update['post_title'] = $cfg['post_title'];
	}
	wp_update_post( $update );

	update_post_meta( $id, 'rank_math_title', $cfg['rank_math_title'] );
	update_post_meta( $id, 'rank_math_description', $cfg['rank_math_description'] );
	update_post_meta( $id, 'rank_math_focus_keyword', $cfg['rank_math_focus_keyword'] );

	echo "Updated title/meta for {$id}\n";
}

// ---------------------------------------------------------------------------
// 2. Internal links -- one contextual link per supporting/owner page
// ---------------------------------------------------------------------------

// A flat list, not keyed by ID, since 6093 needs two separate edits.
$content_edits = array(
	// atlanta-law-firm-seo (6121): retarget the existing "law firm SEO services" anchor
	// off the dormant /law-firm-seo-services/ page and onto the actual owner (the guide).
	// This both satisfies the owner<->owner link requirement and fixes a real mislink
	// (see report: /law-firm-seo-services/, post 6240, found during this work).
	array(
		'id'      => 6121,
		'find'    => 'see our <a href="https://csicservices.com/law-firm-seo-services/"><strong>law firm SEO services</strong></a>.',
		'replace' => 'see our <a href="https://csicservices.com/best-law-firm-seo-company-atlanta-guide/"><strong>law firm SEO services</strong></a>.',
	),
	// best-law-firm-seo-company-atlanta-guide (6093): owner<->owner link back to
	// atlanta-law-firm-seo, retitling the existing anchor to the exact required phrase
	// instead of adding a duplicate link to the same target.
	array(
		'id'      => 6093,
		'find'    => 'our <a href="https://csicservices.com/atlanta-law-firm-seo/"><strong>law firm SEO Atlanta services</strong></a> page for the Atlanta-specific detail.',
		'replace' => 'our <a href="https://csicservices.com/atlanta-law-firm-seo/"><strong>Atlanta law firm SEO</strong></a> page for the Atlanta-specific detail.',
	),
	// best-law-firm-seo-company-atlanta-guide (6093): new link to georgia-lawyer-seo.
	array(
		'id'      => 6093,
		'find'    => "SEO for small law firms and solo attorneys</a>. Growth and full-service plans",
		'replace' => "SEO for small law firms and solo attorneys</a>. Firms outside the Atlanta metro may prefer our <a href=\"https://csicservices.com/georgia-lawyer-seo/\">Georgia lawyer SEO</a> guide instead. Growth and full-service plans",
	),
	// content-ideas (5797): new links to atlanta-law-firm-seo and georgia-lawyer-seo.
	array(
		'id'      => 5797,
		'find'    => 'capture the exact local audience actively seeking your specific legal expertise.</p><h2>Answering Specific Local Legal Questions</h2>',
		'replace' => 'capture the exact local audience actively seeking your specific legal expertise.</p><p>For the SEO services behind this strategy, see our <a href="https://csicservices.com/atlanta-law-firm-seo/">SEO for law firms in Atlanta</a> page; firms outside metro Atlanta may want our <a href="https://csicservices.com/georgia-lawyer-seo/">Georgia lawyer SEO</a> guide instead.</p><h2>Answering Specific Local Legal Questions</h2>',
	),
	// atlanta-attorney-seo-marketing (6070): new link to atlanta-law-firm-seo.
	array(
		'id'      => 6070,
		'find'    => "a highly technical and localized approach to digital marketing.</p>\n\n  <p>Effective optimization",
		'replace' => "a highly technical and localized approach to digital marketing.</p>\n\n  <p>For the full-service version of this approach, see our <a href=\"https://csicservices.com/atlanta-law-firm-seo/\">Atlanta law firm SEO</a> page.</p>\n\n  <p>Effective optimization",
	),
);

foreach ( $content_edits as $edit ) {
	$id      = $edit['id'];
	$content = get_post_field( 'post_content', $id );

	if ( false === strpos( $content, $edit['find'] ) ) {
		echo "WARNING: link-edit target text not found on {$id} -- no content change made (already applied, or text has changed).\n";
		continue;
	}

	$content = str_replace( $edit['find'], $edit['replace'], $content );
	wp_update_post( array( 'ID' => $id, 'post_content' => $content ) );
	echo "Updated internal link on {$id}\n";
}

// ---------------------------------------------------------------------------
// 3. Redirect: reputation-management-atlanta-is-critical -> the blueprint page
// ---------------------------------------------------------------------------

if ( class_exists( '\RankMath\Redirections\Redirection' ) ) {
	$redirection = \RankMath\Redirections\Redirection::from(
		array(
			'sources'     => array(
				array(
					'pattern'    => 'reputation-management-atlanta-is-critical/',
					'comparison' => 'exact',
					'ignore'     => '',
				),
			),
			'url_to'      => 'https://csicservices.com/atlanta-reputation-management-data-driven-blueprint/',
			'header_code' => '301',
			'status'      => 'active',
		)
	);
	$redirection->save();
	echo "Created redirect: reputation-management-atlanta-is-critical/ -> atlanta-reputation-management-data-driven-blueprint/\n";
} else {
	echo "WARNING: RankMath\\Redirections\\Redirection class not found -- redirect NOT created.\n";
}

echo "Phase 4 complete.\n";
