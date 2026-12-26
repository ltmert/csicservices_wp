<?php
/**
 * Shared CSIC header phone link.
 *
 * Included by header.php, front-page.php and page-csic-master.php, next to
 * the header CTA button, so the number shown at the top of the site can't
 * drift between templates (same reason as template-parts/csic-nav-links.php).
 *
 * It sits inside the existing header row rather than in a new top bar, so the
 * header height stays the same and the fixed header doesn't start covering
 * page content. It shows from the lg breakpoint up; below that the header row
 * is already full, so template-parts/csic-mobile-call.php adds a floating
 * tap-to-call button instead.
 *
 * The number matches CSIC's directory listings. If it moves to another
 * carrier (for example a port to Twilio), the number stays the same.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$csic_phone_display = csic_phone_display();
$csic_phone_tel     = csic_phone_tel();
?>
<a href="<?php echo esc_url( 'tel:' . $csic_phone_tel ); ?>"
   class="csic-header-phone hidden lg:inline-flex items-center gap-2 text-slate-900 font-extrabold text-sm tracking-tight whitespace-nowrap hover:text-blue-600 transition text-decoration-none"
   aria-label="<?php echo esc_attr( 'Call CSIC Services at ' . $csic_phone_display ); ?>">
	<i class="fa-solid fa-phone text-blue-600 text-xs" aria-hidden="true"></i>
	<span><?php echo esc_html( $csic_phone_display ); ?></span>
</a>
