<?php
/**
 * Adds the "Pinterest Platform Data" section to the Privacy Policy page
 * (https://csicservices.com/privacy-policy-2/, post 5222) and updates its
 * Effective Date. The section text lives in
 * legal/content/privacy-pinterest-section.html.
 *
 * The section goes right after the Meta Platform Data paragraph, i.e. just
 * before the "Phone Calls, Recordings and Text Messages" heading.
 *
 * Run from the theme directory via: wp eval-file legal/scripts/add-pinterest-privacy-section.php
 * Safe to run twice: it does nothing if the Pinterest section is already there.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Only runs inside WordPress (wp eval-file), never over HTTP.
}

$post_id = 5222;
$post    = get_post( $post_id );

if ( ! $post || 'privacy-policy-2' !== $post->post_name ) {
	echo "WARNING: post {$post_id} is not the privacy-policy-2 page -- no change made.\n";
	return;
}

$content = $post->post_content;

if ( false !== stripos( $content, 'Pinterest Platform Data' ) ) {
	echo "Pinterest section already present -- no change made.\n";
	return;
}

$section_file = dirname( __DIR__ ) . '/content/privacy-pinterest-section.html';
$section      = file_get_contents( $section_file );

if ( false === $section || '' === trim( $section ) ) {
	echo "WARNING: could not read {$section_file} -- no change made.\n";
	return;
}

// Insert just before the heading that starts the Phone Calls section.
if ( ! preg_match( '/<h[1-6][^>]*>(?:(?!<\/h[1-6]>).)*Phone Calls/is', $content, $match, PREG_OFFSET_CAPTURE ) ) {
	echo "WARNING: \"Phone Calls\" heading not found -- no change made. Paste the section from legal/content/privacy-pinterest-section.html by hand instead.\n";
	return;
}

$offset  = $match[0][1];
$content = substr( $content, 0, $offset ) . trim( $section ) . "\n\n" . substr( $content, $offset );

// Move the Effective Date to today.
$today   = wp_date( 'F j, Y' );
$content = preg_replace( '/(Effective Date:\s*(?:<\/?[a-z]+[^>]*>\s*)*)[A-Z][a-z]+ \d{1,2}, \d{4}/', '${1}' . $today, $content, 1, $date_count );

$result = wp_update_post(
	array(
		'ID'           => $post_id,
		'post_content' => $content,
	),
	true
);

if ( is_wp_error( $result ) ) {
	echo 'ERROR: ' . $result->get_error_message() . "\n";
	return;
}

echo "Pinterest section added to post {$post_id}.\n";
echo $date_count ? "Effective Date set to {$today}.\n" : "WARNING: Effective Date line not found -- update it by hand.\n";
echo "Purge the LiteSpeed cache for /privacy-policy-2/ so the change shows.\n";
