<?php
/**
 * Floating tap-to-call button for phones and tablets (hidden from the lg breakpoint up,
 * where template-parts/csic-header-phone.php shows the number in the header).
 *
 * Include it OUTSIDE the <header>/<nav> element: header.php's header uses
 * backdrop-blur, and a backdrop-filter makes fixed-position children position
 * against the header instead of the screen.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$csic_phone_display = csic_phone_display();
?>
<a href="<?php echo esc_url( 'tel:' . csic_phone_tel() ); ?>"
   class="csic-mobile-call lg:hidden fixed bottom-5 right-5 inline-flex items-center justify-center w-14 h-14 rounded-full bg-blue-600 text-white shadow-lg text-decoration-none"
   style="z-index: 999998 !important; color: #ffffff !important;"
   aria-label="<?php echo esc_attr( 'Call CSIC Services at ' . $csic_phone_display ); ?>">
	<i class="fa-solid fa-phone text-lg" aria-hidden="true"></i>
</a>
