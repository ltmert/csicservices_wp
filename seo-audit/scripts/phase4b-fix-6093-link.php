<?php
/**
 * Phase 4b: apply the one owner<->owner link edit on post 6093 that
 * phase4-cannibalization-fix.php's first run skipped (the original script
 * had the wrong HTML for this sentence -- no <strong> tags, unlike the
 * similar sentence on 6121). See the corrected entry in
 * phase4-cannibalization-fix.php for the fixed version of this same edit.
 *
 * Run via: wp eval-file seo-audit/scripts/phase4b-fix-6093-link.php
 * Idempotent: warns and skips instead of double-applying.
 */

$id      = 6093;
$find    = 'our <a href="https://csicservices.com/atlanta-law-firm-seo/">law firm SEO Atlanta services</a> page for the Atlanta-specific detail.';
$replace = 'our <a href="https://csicservices.com/atlanta-law-firm-seo/">Atlanta law firm SEO</a> page for the Atlanta-specific detail.';

$content = get_post_field( 'post_content', $id );

if ( false === strpos( $content, $find ) ) {
	echo "WARNING: target text not found on {$id} -- no content change made (already applied, or text has changed).\n";
} else {
	$content = str_replace( $find, $replace, $content );
	wp_update_post( array( 'ID' => $id, 'post_content' => $content ) );
	echo "Updated internal link on {$id}\n";
}
