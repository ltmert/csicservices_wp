<?php
/**
 * Template Name: CSIC Tennessee Intake Check (Isolated)
 *
 * Single-purpose Google Ads landing page for the "Are your leads actually
 * reaching you?" campaign targeting Tennessee solo/small-firm attorneys.
 * Fully isolated (no get_header()/get_footer(), no theme nav, no
 * landing-menu, no footer links) — the only exit path on this page is the
 * form submit, by design, since every click away is paid traffic wasted.
 * See CLAUDE.md "CSIC custom page templates" for the isolation pattern this
 * follows (same shape as page-shopify-seo-audit.php).
 *
 * REQUIRED SETUP (do this in wp-admin before pointing ads traffic here):
 *   1. Create a new WPForms form with fields (exact labels matter — the
 *      hidden-field CSS classes below are what the gclid/UTM capture script
 *      targets):
 *        - Text,   label "Full Name"            (required)
 *        - Text,   label "Firm Name"             (required)
 *        - Text,   label "Phone"                 (required)
 *        - Email,  label "Email"                 (required)
 *        - Text,   label "Website"               (required)
 *        - Text,   label "Main Practice Areas"   (required)
 *        - Text,   label "City in Tennessee"     (required)
 *        - Hidden, label "gclid",            CSS class csic-f-gclid
 *        - Hidden, label "utm_source",       CSS class csic-f-utm_source
 *        - Hidden, label "utm_medium",       CSS class csic-f-utm_medium
 *        - Hidden, label "utm_campaign",     CSS class csic-f-utm_campaign
 *        - Hidden, label "utm_term",         CSS class csic-f-utm_term
 *        - Hidden, label "Landing Page URL", CSS class csic-f-landing-page
 *      Settings > Notifications: set "Send To Email Address" to whoever
 *      should be notified of a new lead.
 *      Settings > Spam Protection: leave Honeypot on, do NOT enable
 *      reCAPTCHA (keeps friction/conversion rate consistent with the other
 *      landing pages).
 *      Settings > Confirmations: type "Message" (inline) — NOT "Show Page",
 *      or the thank-you redirect and Google Ads conversion event below
 *      never fire (same requirement as page-shopify-seo-audit.php).
 *   2. Set CSIC_TN_INTAKE_WPFORMS_ID below to that form's ID.
 *   3. Create a Page at /tennessee-intake-thank-you/ assigned the
 *      "CSIC Thank You" template (template-thank-you.php) — the redirect
 *      map in functions.php (csic_landing_thank_you_map()) already points
 *      this template at that URL.
 *   4. Payment: there is no Stripe/WooCommerce checkout on this site today
 *      (confirmed — the "Lead Leak Audit" $49 product is lead-capture only,
 *      invoiced manually). The form below shows a placeholder "pay $49 to
 *      start" notice rather than collecting payment; wire a real payment
 *      step in here once one exists.
 *   5. Tracking: no Google Tag Manager container loads on this site today
 *      (only Microsoft Clarity, see functions.php). The script at the
 *      bottom of this file pushes a custom event to window.dataLayer on
 *      submit and on thank-you view — wire an actual Google Ads conversion
 *      action to those events once GTM/gtag is installed. Do not hardcode a
 *      conversion ID/label here until one exists.
 */

if ( ! defined( 'CSIC_TN_INTAKE_WPFORMS_ID' ) ) {
	define( 'CSIC_TN_INTAKE_WPFORMS_ID', 0 );
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php if ( ! defined( 'RANK_MATH_VERSION' ) ) : ?>
    <title>Intake System Check for Tennessee Solo Attorneys | CSIC Services</title>
    <meta name="description" content="We test your phones, forms, and text follow-up like a real prospect would, then show you what's leaking. $49. Search visibility report included.">
    <meta name="robots" content="noindex, follow">
    <link rel="canonical" href="<?php echo esc_url( get_permalink() ); ?>">
    <?php endif; ?>

    <script type="application/ld+json">
    <?php
    echo wp_json_encode(
        array(
            '@context' => 'https://schema.org',
            '@graph'   => array(
                array(
                    '@type'     => 'Organization',
                    'name'      => 'CSIC Services',
                    'url'       => 'https://csicservices.com',
                    'telephone' => '+14045902742',
                    'email'     => 'support@csicservices.com',
                ),
                array(
                    '@type'       => 'Service',
                    'serviceType' => 'Intake System Check',
                    'provider'    => array(
                        '@type' => 'Organization',
                        'name'  => 'CSIC Services',
                    ),
                    'areaServed'  => array(
                        '@type' => 'State',
                        'name'  => 'Tennessee',
                    ),
                    'audience'    => array(
                        '@type'       => 'Audience',
                        'audienceType' => 'Solo and small-firm attorneys',
                    ),
                    'description' => 'A test of a law firm\'s phone, web form, and text follow-up, plus a search visibility report for the firm\'s main practice areas.',
                    'offers'      => array(
                        '@type'         => 'Offer',
                        'price'         => '49',
                        'priceCurrency' => 'USD',
                    ),
                ),
            ),
        )
    );
    ?>
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root { --primary: #2563eb; --secondary: #066aab; }

        #tn-intake-shield {
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, sans-serif !important;
            font-size: 15px !important;
            line-height: 1.6 !important;
            color: #1f2937 !important;
            background-color: #ffffff;
        }
        #tn-intake-shield h1 { font-size: 34px !important; font-weight: 900 !important; line-height: 1.15 !important; color: #111827 !important; }
        #tn-intake-shield h2 { font-size: 28px !important; font-weight: 800 !important; color: #111827 !important; }
        #tn-intake-shield h3 { font-size: 17px !important; font-weight: 700 !important; color: #111827 !important; }

        @media (min-width: 768px) {
            #tn-intake-shield h1 { font-size: 44px !important; }
            #tn-intake-shield h2 { font-size: 32px !important; }
        }

        .text-primary { color: var(--primary) !important; }
        .bg-primary { background-color: var(--primary) !important; }
        .border-primary { border-color: var(--primary) !important; }
        .btn-hover { transition: all 0.2s ease; }
        .btn-hover:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -6px rgba(37, 99, 235, 0.45); }

        html { scroll-behavior: smooth; margin-top: 0 !important; }

        /* WPForms field styling for the intake form card */
        .intake-form-container .wpforms-field { padding: 0 !important; margin-bottom: 16px !important; clear: both; }
        .intake-form-container .wpforms-field-label:not(.wpforms-label-hide) { display: block !important; font-weight: 700 !important; font-size: 12px !important; text-transform: uppercase !important; letter-spacing: 0.05em !important; color: #4a5568 !important; margin-bottom: 6px !important; }
        .intake-form-container input, .intake-form-container textarea { width: 100% !important; padding: 12px 16px !important; border-radius: 8px !important; border: 1px solid #cbd5e0 !important; background: #ffffff !important; font-size: 16px !important; color: #2d3748 !important; box-shadow: none !important; height: auto !important; }
        .intake-form-container input:focus { border-color: var(--primary) !important; outline: none !important; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important; }
        .intake-form-container .wpforms-submit-container { text-align: center !important; padding: 0 !important; margin-top: 6px !important; }
        .intake-form-container button.wpforms-submit { width: 100% !important; background-color: var(--primary) !important; border: none !important; color: #fff !important; font-size: 14px !important; font-weight: 800 !important; text-transform: uppercase !important; letter-spacing: 0.12em !important; padding: 16px 30px !important; border-radius: 10px !important; cursor: pointer !important; transition: all 0.2s ease !important; }
        .intake-form-container button.wpforms-submit:hover { transform: translateY(-2px) !important; }
        .intake-form-container .wpforms-container { margin: 0 !important; }

        /* Hidden UTM/gclid fields never take visual space even before WPForms JS hides type=hidden inputs */
        .csic-f-gclid, .csic-f-utm_source, .csic-f-utm_medium, .csic-f-utm_campaign, .csic-f-utm_term, .csic-f-landing-page { display: none !important; }

        #tn-intake-shield #intake-form h2 { color: #ffffff !important; }

        .icon-badge { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; background: #eff6ff; color: var(--primary); font-size: 20px; margin-bottom: 16px; }
    </style>

    <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white' ); ?>>

<div id="tn-intake-shield">

    <!-- Minimal brand strip — logo + phone only, no nav, no off-page links -->
    <div class="w-full border-b border-gray-100 py-4">
        <div class="max-w-4xl mx-auto px-6 flex justify-between items-center">
            <span class="text-primary font-black text-lg uppercase tracking-tight">CSIC <span class="text-gray-700">Services</span></span>
            <a href="tel:+14045902742" class="text-xs sm:text-sm font-bold text-gray-500 hover:text-primary transition">
                <i class="fas fa-phone-alt mr-1"></i> (404) 590-2742
            </a>
        </div>
    </div>

    <!-- HERO -->
    <section class="pt-12 pb-10 md:pt-16 md:pb-14 bg-slate-50">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <h1>Are your leads actually reaching you?</h1>
            <p class="text-lg text-gray-500 mt-5 mb-6 leading-relaxed">
                We test your phones, forms, and text follow-up the way a real prospect would, then show you exactly what works and what doesn't.
            </p>
            <p class="font-bold text-gray-900 mb-6">
                $49 Intake System Check. <span class="text-primary">Search Visibility Report included.</span>
            </p>
            <a href="#intake-form" class="inline-block w-full sm:w-auto bg-primary text-white px-10 py-5 rounded-xl font-bold text-lg btn-hover">
                Check My Intake
            </a>
            <p class="text-xs text-gray-500 mt-4">No contract. Built for Tennessee solo and small-firm attorneys.</p>
        </div>
    </section>

    <!-- THE PROBLEM -->
    <section class="py-16 md:py-20 bg-white border-b border-gray-100">
        <div class="max-w-3xl mx-auto px-6">
            <div class="grid sm:grid-cols-3 gap-8 text-left mb-10">
                <div>
                    <div class="icon-badge"><i class="fas fa-phone-slash"></i></div>
                    <p class="text-sm text-gray-600 leading-relaxed">A call that rings out or hits a full voicemail.</p>
                </div>
                <div>
                    <div class="icon-badge"><i class="fas fa-envelope-circle-check"></i></div>
                    <p class="text-sm text-gray-600 leading-relaxed">A contact form that sends to a dead inbox or spam folder.</p>
                </div>
                <div>
                    <div class="icon-badge"><i class="fas fa-comment-slash"></i></div>
                    <p class="text-sm text-gray-600 leading-relaxed">A text inquiry that never gets answered.</p>
                </div>
            </div>
            <p class="text-center text-gray-700 font-semibold max-w-xl mx-auto">
                Most firms don't know it's happening until the client has already hired someone else.
            </p>
        </div>
    </section>

    <!-- WHAT WE CHECK -->
    <section class="py-16 md:py-20 bg-slate-50">
        <div class="max-w-4xl mx-auto px-6">
            <h2 class="text-center mb-10">What We Check</h2>
            <div class="grid sm:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-100">
                    <i class="fas fa-phone text-primary text-xl mb-3"></i>
                    <h3 class="mb-2">Phone Line</h3>
                    <p class="text-sm text-gray-500">Ring-through, voicemail, and after-hours handling.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100">
                    <i class="fas fa-file-lines text-primary text-xl mb-3"></i>
                    <h3 class="mb-2">Web Forms</h3>
                    <p class="text-sm text-gray-500">Submission, delivery, and response time.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100">
                    <i class="fas fa-comment-sms text-primary text-xl mb-3"></i>
                    <h3 class="mb-2">Text Messages</h3>
                    <p class="text-sm text-gray-500">Delivery and auto-reply.</p>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-100">
                    <i class="fas fa-magnifying-glass text-primary text-xl mb-3"></i>
                    <h3 class="mb-2">Search Visibility</h3>
                    <p class="text-sm text-gray-500">How findable you are for your main practice areas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- WHAT YOU GET -->
    <section class="py-16 md:py-20 bg-white border-t border-gray-100">
        <div class="max-w-2xl mx-auto px-6 text-center">
            <h2 class="mb-6">What You Get</h2>
            <p class="text-gray-600 leading-relaxed">
                A plain-English report showing what's working, what's leaking, and the fixes in priority order — plus a Search Visibility Report for your main practice areas.
            </p>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="py-16 md:py-20 bg-slate-50 border-t border-gray-100">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-center mb-12">How It Works</h2>
            <div class="grid md:grid-cols-3 gap-10 text-center">
                <div>
                    <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-black text-sm mx-auto mb-4">1</div>
                    <h3 class="mb-2">Tell Us the Basics</h3>
                    <p class="text-sm text-gray-500">Your phone number, website, and main practice areas.</p>
                </div>
                <div>
                    <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-black text-sm mx-auto mb-4">2</div>
                    <h3 class="mb-2">We Run the Tests</h3>
                    <p class="text-sm text-gray-500">The intake tests and the search visibility review.</p>
                </div>
                <div>
                    <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-black text-sm mx-auto mb-4">3</div>
                    <h3 class="mb-2">You Get the Report</h3>
                    <p class="text-sm text-gray-500">We walk you through it if you want.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FORM -->
    <section id="intake-form" class="py-16 md:py-20 bg-primary text-white text-center">
        <div class="max-w-2xl mx-auto px-6">
            <h2 class="mb-4">$49 Intake System Check</h2>
            <p class="text-blue-100 text-lg mb-8">Search Visibility Report included. No contract.</p>

            <div class="bg-white rounded-2xl shadow-2xl p-6 md:p-10 intake-form-container text-left">
                <?php
                if ( CSIC_TN_INTAKE_WPFORMS_ID ) {
                    echo do_shortcode( '[wpforms id="' . absint( CSIC_TN_INTAKE_WPFORMS_ID ) . '"]' );
                } elseif ( current_user_can( 'manage_options' ) ) {
                    echo '<p style="color:#b91c1c;font-weight:700;">Admin notice: set CSIC_TN_INTAKE_WPFORMS_ID in template-tn-intake-check.php to your WPForms form ID.</p>';
                }
                ?>
                <p class="text-xs text-gray-500 mt-4 text-center">
                    After you submit, we'll send a secure link to pay the $49 and start — no payment is collected on this page yet.
                </p>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="py-16 md:py-20 bg-white">
        <div class="max-w-2xl mx-auto px-6">
            <h2 class="text-center mb-12">Frequently Asked Questions</h2>

            <details class="group border-b border-gray-200 py-5">
                <summary class="flex justify-between items-center gap-4 cursor-pointer font-bold text-gray-900 list-none">
                    Is this really $49?
                    <i class="fas fa-chevron-down text-primary text-sm transition group-open:rotate-180"></i>
                </summary>
                <p class="mt-3 text-sm text-gray-500 leading-relaxed">Yes. $49 covers the full intake test and the search visibility report. There's no retainer or subscription required.</p>
            </details>

            <details class="group border-b border-gray-200 py-5">
                <summary class="flex justify-between items-center gap-4 cursor-pointer font-bold text-gray-900 list-none">
                    Do you need access to my systems?
                    <i class="fas fa-chevron-down text-primary text-sm transition group-open:rotate-180"></i>
                </summary>
                <p class="mt-3 text-sm text-gray-500 leading-relaxed">No. We test your phone, form, and text line the way a prospect would, from the outside — no logins or system access needed.</p>
            </details>

            <details class="group border-b border-gray-200 py-5">
                <summary class="flex justify-between items-center gap-4 cursor-pointer font-bold text-gray-900 list-none">
                    Will you contact my clients?
                    <i class="fas fa-chevron-down text-primary text-sm transition group-open:rotate-180"></i>
                </summary>
                <p class="mt-3 text-sm text-gray-500 leading-relaxed">No. We test only with our own test inquiries — your actual clients and leads are never contacted.</p>
            </details>

            <details class="group border-b border-gray-200 py-5">
                <summary class="flex justify-between items-center gap-4 cursor-pointer font-bold text-gray-900 list-none">
                    What if everything works?
                    <i class="fas fa-chevron-down text-primary text-sm transition group-open:rotate-180"></i>
                </summary>
                <p class="mt-3 text-sm text-gray-500 leading-relaxed">Then your report says so. The $49 pays for the test either way — confirming your intake is solid is useful on its own.</p>
            </details>

            <details class="group border-b border-gray-200 py-5">
                <summary class="flex justify-between items-center gap-4 cursor-pointer font-bold text-gray-900 list-none">
                    Do I have to sign anything?
                    <i class="fas fa-chevron-down text-primary text-sm transition group-open:rotate-180"></i>
                </summary>
                <p class="mt-3 text-sm text-gray-500 leading-relaxed">No. The check is a standalone deliverable. If you want help fixing what we find afterward, that's a separate conversation — never a requirement.</p>
            </details>
        </div>
    </section>

    <!-- FINAL CTA -->
    <section class="py-16 md:py-20 bg-slate-50 border-t border-gray-100 text-center">
        <div class="max-w-2xl mx-auto px-6">
            <h2 class="mb-4">Are your leads actually reaching you?</h2>
            <p class="text-gray-600 mb-8">$49 Intake System Check. Search Visibility Report included.</p>
            <a href="#intake-form" class="inline-block w-full sm:w-auto bg-primary text-white px-10 py-5 rounded-xl font-bold text-lg btn-hover">
                Check My Intake
            </a>
            <p class="text-xs text-gray-500 mt-4">No contract. Built for Tennessee solo and small-firm attorneys.</p>
        </div>
    </section>

    <!-- FOOTER: copyright only, no off-page links -->
    <footer class="bg-gray-900 text-gray-400 py-10 text-center">
        <p class="text-xs">&copy; <?php echo esc_html( date( 'Y' ) ); ?> CSIC Services. All Rights Reserved.</p>
    </footer>

</div>

<script>
document.addEventListener( 'DOMContentLoaded', function () {
    var params = new URLSearchParams( window.location.search );
    var hidden = {
        'csic-f-gclid':        params.get( 'gclid' ) || '',
        'csic-f-utm_source':   params.get( 'utm_source' ) || '',
        'csic-f-utm_medium':   params.get( 'utm_medium' ) || '',
        'csic-f-utm_campaign': params.get( 'utm_campaign' ) || '',
        'csic-f-utm_term':     params.get( 'utm_term' ) || '',
        'csic-f-landing-page': window.location.href
    };
    Object.keys( hidden ).forEach( function ( cls ) {
        var field = document.querySelector( '.' + cls + ' input' );
        if ( field && hidden[ cls ] ) {
            field.value = hidden[ cls ];
        }
    } );
} );

// TODO: once a Google Ads conversion action exists, point it at the
// "tn_intake_check_lead" dataLayer event (form submit) and set up a second
// conversion action on the thank-you page view itself
// (/tennessee-intake-thank-you/) for the "view" side of the funnel. Do not
// hardcode a conversion ID/label here until one is issued.
document.addEventListener( 'wpformsAjaxSubmitSuccess', function () {
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push( { event: 'tn_intake_check_lead', form_location: 'tennessee_intake_check_landing_page' } );
} );
</script>

<?php wp_footer(); ?>
</body>
</html>
