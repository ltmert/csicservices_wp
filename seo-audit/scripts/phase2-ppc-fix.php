<?php
/**
 * Phase 2: fix /atlanta-ppc-company/ (post 4221) -- remove the duplicated
 * intro paragraph sitting under a truncated "What Does an Atlanta PPC"
 * heading, reassign the byline off the system account, and add a hidden
 * proof placeholder. Run via: wp eval-file phase2-ppc-fix.php
 */

$post_id = 4221;
$content = get_post_field( 'post_content', $post_id );

$duplicate_block = '<h3 dir="ltr">What Does an Atlanta PPC</h3>' . "\n" .
	'<p dir="ltr">Atlanta\'s economy spans logistics, tech, finance, film, and healthcare — all competing for attention in one of the Southeast\'s most saturated digital ad markets. Generic PPC management, the kind that sets a budget and checks back monthly, rarely holds up against corporations with massive ad spend already dominating the obvious keywords. A results-focused <strong>Atlanta PPC company</strong> has to go deeper than bid management to actually compete here.</p>' . "\n\n";

if ( false === strpos( $content, $duplicate_block ) ) {
	echo "WARNING: exact duplicate block not found -- no content change made.\n";
} else {
	$content = str_replace( $duplicate_block, '', $content );
	echo "Duplicate block removed.\n";
}

// Add a hidden proof placeholder near the top, right after the first paragraph closes.
if ( false === strpos( $content, 'NEEDS REAL PROOF' ) ) {
	$content = preg_replace(
		'/(<p dir="ltr">Atlanta\'s economy spans logistics.*?<\/p>)/s',
		'$1' . "\n" . '<!-- [NEEDS REAL PROOF: before/after PPC performance case study for an Atlanta client once confirmed by owner] -->',
		$content,
		1
	);
}

wp_update_post(
	array(
		'ID'           => $post_id,
		'post_content' => $content,
		'post_author'  => 2, // csic_786, display name updated separately to "CSIC Services Team"
	)
);

echo "Updated post {$post_id}.\n";
echo "New word count: " . str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) ) . "\n";
