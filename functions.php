<?php
/**
 * Theme functions and definitions
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_ELEMENTOR_VERSION', '3.4.4' );
define( 'EHP_THEME_SLUG', 'hello-elementor' );

define( 'HELLO_THEME_PATH', get_template_directory() );
define( 'HELLO_THEME_URL', get_template_directory_uri() );
define( 'HELLO_THEME_ASSETS_PATH', HELLO_THEME_PATH . '/assets/' );
define( 'HELLO_THEME_ASSETS_URL', HELLO_THEME_URL . '/assets/' );
define( 'HELLO_THEME_SCRIPTS_PATH', HELLO_THEME_ASSETS_PATH . 'js/' );
define( 'HELLO_THEME_SCRIPTS_URL', HELLO_THEME_ASSETS_URL . 'js/' );
define( 'HELLO_THEME_STYLE_PATH', HELLO_THEME_ASSETS_PATH . 'css/' );
define( 'HELLO_THEME_STYLE_URL', HELLO_THEME_ASSETS_URL . 'css/' );
define( 'HELLO_THEME_IMAGES_PATH', HELLO_THEME_ASSETS_PATH . 'images/' );
define( 'HELLO_THEME_IMAGES_URL', HELLO_THEME_ASSETS_URL . 'images/' );

if ( ! isset( $content_width ) ) {
	$content_width = 800; // Pixels.
}

if ( ! function_exists( 'hello_elementor_setup' ) ) {
	/**
	 * Set up theme support.
	 *
	 * @return void
	 */
	function hello_elementor_setup() {
		if ( is_admin() ) {
			hello_maybe_update_theme_version_in_db();
		}

		if ( apply_filters( 'hello_elementor_register_menus', true ) ) {
			register_nav_menus( [ 'menu-1' => esc_html__( 'Header', 'hello-elementor' ) ] );
			register_nav_menus( [ 'menu-2' => esc_html__( 'Footer', 'hello-elementor' ) ] );
		}

		if ( apply_filters( 'hello_elementor_post_type_support', true ) ) {
			add_post_type_support( 'page', 'excerpt' );
		}

		if ( apply_filters( 'hello_elementor_add_theme_support', true ) ) {
			add_theme_support( 'post-thumbnails' );
			add_theme_support( 'automatic-feed-links' );
			add_theme_support( 'title-tag' );
			add_theme_support(
				'html5',
				[
					'search-form',
					'comment-form',
					'comment-list',
					'gallery',
					'caption',
					'script',
					'style',
					'navigation-widgets',
				]
			);
			add_theme_support(
				'custom-logo',
				[
					'height'      => 100,
					'width'       => 350,
					'flex-height' => true,
					'flex-width'  => true,
				]
			);
			add_theme_support( 'align-wide' );
			add_theme_support( 'responsive-embeds' );

			/*
			 * Editor Styles
			 */
			add_theme_support( 'editor-styles' );
			add_editor_style( 'editor-styles.css' );

			/*
			 * WooCommerce.
			 */
			if ( apply_filters( 'hello_elementor_add_woocommerce_support', true ) ) {
				// WooCommerce in general.
				add_theme_support( 'woocommerce' );
				// Enabling WooCommerce product gallery features (are off by default since WC 3.0.0).
				// zoom.
				add_theme_support( 'wc-product-gallery-zoom' );
				// lightbox.
				add_theme_support( 'wc-product-gallery-lightbox' );
				// swipe.
				add_theme_support( 'wc-product-gallery-slider' );
			}
		}
	}
}
add_action( 'after_setup_theme', 'hello_elementor_setup' );

function hello_maybe_update_theme_version_in_db() {
	$theme_version_option_name = 'hello_theme_version';
	// The theme version saved in the database.
	$hello_theme_db_version = get_option( $theme_version_option_name );

	// If the 'hello_theme_version' option does not exist in the DB, or the version needs to be updated, do the update.
	if ( ! $hello_theme_db_version || version_compare( $hello_theme_db_version, HELLO_ELEMENTOR_VERSION, '<' ) ) {
		update_option( $theme_version_option_name, HELLO_ELEMENTOR_VERSION );
	}
}

if ( ! function_exists( 'hello_elementor_display_header_footer' ) ) {
	/**
	 * Check whether to display header footer.
	 *
	 * @return bool
	 */
	function hello_elementor_display_header_footer() {
		$hello_elementor_header_footer = true;

		return apply_filters( 'hello_elementor_header_footer', $hello_elementor_header_footer );
	}
}

if ( ! function_exists( 'hello_elementor_scripts_styles' ) ) {
	/**
	 * Theme Scripts & Styles.
	 *
	 * @return void
	 */
	function hello_elementor_scripts_styles() {
		if ( apply_filters( 'hello_elementor_enqueue_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor',
				HELLO_THEME_STYLE_URL . 'reset.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( apply_filters( 'hello_elementor_enqueue_theme_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor-theme-style',
				HELLO_THEME_STYLE_URL . 'theme.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( hello_elementor_display_header_footer() ) {
			wp_enqueue_style(
				'hello-elementor-header-footer',
				HELLO_THEME_STYLE_URL . 'header-footer.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_scripts_styles' );

if ( ! function_exists( 'hello_elementor_register_elementor_locations' ) ) {
	/**
	 * Register Elementor Locations.
	 *
	 * @param ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager theme manager.
	 *
	 * @return void
	 */
	function hello_elementor_register_elementor_locations( $elementor_theme_manager ) {
		if ( apply_filters( 'hello_elementor_register_elementor_locations', true ) ) {
			$elementor_theme_manager->register_all_core_location();
		}
	}
}
add_action( 'elementor/theme/register_locations', 'hello_elementor_register_elementor_locations' );

if ( ! function_exists( 'hello_elementor_content_width' ) ) {
	/**
	 * Set default content width.
	 *
	 * @return void
	 */
	function hello_elementor_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'hello_elementor_content_width', 800 );
	}
}
add_action( 'after_setup_theme', 'hello_elementor_content_width', 0 );

if ( ! function_exists( 'hello_elementor_add_description_meta_tag' ) ) {
	/**
	 * Add description meta tag with excerpt text.
	 *
	 * @return void
	 */
	function hello_elementor_add_description_meta_tag() {
		if ( ! apply_filters( 'hello_elementor_description_meta_tag', true ) ) {
			return;
		}

		if ( ! is_singular() ) {
			return;
		}

		$post = get_queried_object();
		if ( empty( $post->post_excerpt ) ) {
			return;
		}

		echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $post->post_excerpt ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'hello_elementor_add_description_meta_tag' );

// Settings page
require get_template_directory() . '/includes/settings-functions.php';

// Header & footer styling option, inside Elementor
require get_template_directory() . '/includes/elementor-functions.php';

if ( ! function_exists( 'hello_elementor_customizer' ) ) {
	// Customizer controls
	function hello_elementor_customizer() {
		if ( ! is_customize_preview() ) {
			return;
		}

		if ( ! hello_elementor_display_header_footer() ) {
			return;
		}

		require get_template_directory() . '/includes/customizer-functions.php';
	}
}
add_action( 'init', 'hello_elementor_customizer' );

if ( ! function_exists( 'hello_elementor_check_hide_title' ) ) {
	/**
	 * Check whether to display the page title.
	 *
	 * @param bool $val default value.
	 *
	 * @return bool
	 */
	function hello_elementor_check_hide_title( $val ) {
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			$current_doc = Elementor\Plugin::instance()->documents->get( get_the_ID() );
			if ( $current_doc && 'yes' === $current_doc->get_settings( 'hide_title' ) ) {
				$val = false;
			}
		}
		return $val;
	}
}
add_filter( 'hello_elementor_page_title', 'hello_elementor_check_hide_title' );

/**
 * BC:
 * In v2.7.0 the theme removed the `hello_elementor_body_open()` from `header.php` replacing it with `wp_body_open()`.
 * The following code prevents fatal errors in child themes that still use this function.
 */
if ( ! function_exists( 'hello_elementor_body_open' ) ) {
	function hello_elementor_body_open() {
		wp_body_open();
	}
}

require HELLO_THEME_PATH . '/theme.php';

HelloTheme\Theme::instance();

// Register the Master Landing Page Menu
function register_csic_menus() {
  register_nav_menus(
    array(
      'landing-menu' => __( 'CSIC Landing Menu' ),
    )
  );
}

// Google tag (gtag.js): GA4 + Google Ads, sitewide. GA4 events pushed from
// individual landing-page templates (e.g. template-tn-intake-check.php) land
// here automatically; link them to a Google Ads conversion action either by
// importing the GA4 event as a conversion in Google Ads, or by adding a
// gtag('event', 'conversion', {'send_to': 'AW-1068887017/LABEL'}) call once a
// conversion action + label exists for that specific event.
function csic_google_tag() {
  ?>
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-E5391QK3HL"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-E5391QK3HL');
    gtag('config', 'AW-1068887017');
  </script>
  <?php
}
add_action( 'wp_head', 'csic_google_tag' );

// Microsoft Clarity analytics
function csic_microsoft_clarity() {
  ?>
  <script type="text/javascript">
    (function(c,l,a,r,i,t,y){
        c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
        t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
        y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
    })(window, document, "clarity", "script", "xsspi0list");
  </script>
  <?php
}
add_action( 'wp_head', 'csic_microsoft_clarity' );
add_action( 'init', 'register_csic_menus' );

/**
 * CSIC: send landing-page lead-form submissions to a vertical-specific
 * thank-you page instead of the default inline WPForms confirmation
 * (which just scrolls the visitor back to the top of the same page).
 *
 * The same WPForms form (id 5477) is embedded across several landing
 * templates, so the destination is chosen from the *source page's* assigned
 * template — falling back to a vertical keyword in the page slug — never from
 * the form id. Pages with no mapping keep WPForms' default behaviour.
 *
 * Two submit paths are covered:
 *   - AJAX submit (templates that load the WPForms script): a listener on the
 *     `wpformsAjaxSubmitSuccess` event redirects the browser.
 *   - Native POST submit (e.g. the Dentist SEO template, which never calls
 *     wp_head()/wp_footer() so the WPForms script never loads): a server-side
 *     redirect on `wpforms_process_complete`.
 */
function csic_landing_thank_you_map() {
  return array(
    'dental_growth_template.php' => '/dental-thank-you/',
    'template-law-seo.php'       => '/law-thank-you/',
    'seo_growth_template.php'    => '/seo-thank-you/',
    'salesforce_template.php'    => '/salesforce-thank-you/',
    'template-shopify-seo-ads.php' => '/shopify-growth-thank-you/',
    'template-tn-intake-check.php' => '/tennessee-intake-thank-you/',
  );
}

function csic_landing_thank_you_url_for_post( $post_id ) {
  $post_id = absint( $post_id );
  if ( ! $post_id ) {
    return '';
  }

  $template = get_page_template_slug( $post_id );

  // The Shopify SEO Audit landing page keeps WPForms' own inline confirmation
  // (see csic_shopify_audit_crm_webhook() below) so its Google Ads conversion
  // event fires without a page navigation — never route it into the redirect
  // map, including via the 'seo' slug-keyword fallback below.
  if ( 'page-shopify-seo-audit.php' === $template ) {
    return '';
  }

  $map = csic_landing_thank_you_map();
  if ( $template && isset( $map[ $template ] ) ) {
    return home_url( $map[ $template ] );
  }

  $slug = (string) get_post_field( 'post_name', $post_id );
  foreach ( array( 'dental', 'salesforce', 'ppc', 'law', 'seo' ) as $vertical ) {
    if ( '' !== $slug && false !== strpos( $slug, $vertical ) ) {
      return home_url( "/{$vertical}-thank-you/" );
    }
  }

  return '';
}

// Native (non-AJAX) submissions: redirect server-side once processing is done.
function csic_landing_thank_you_process_complete( $fields, $entry, $form_data, $entry_id ) {
  if ( wp_doing_ajax() ) {
    return;
  }
  $post_id = ! empty( $_POST['wpforms']['post_id'] ) ? absint( wp_unslash( $_POST['wpforms']['post_id'] ) ) : 0;
  $url     = csic_landing_thank_you_url_for_post( $post_id );
  if ( $url ) {
    wp_safe_redirect( $url );
    exit;
  }
}
add_action( 'wpforms_process_complete', 'csic_landing_thank_you_process_complete', 20, 4 );

// AJAX submissions: redirect from the browser when WPForms reports success.
function csic_landing_thank_you_ajax_script() {
  if ( ! is_page() ) {
    return;
  }
  $url = csic_landing_thank_you_url_for_post( get_queried_object_id() );
  if ( ! $url ) {
    return;
  }
  ?>
  <script>
  ( function () {
    function csicRedirectAfterSubmit() {
      window.location.assign( <?php echo wp_json_encode( esc_url_raw( $url ) ); ?> );
    }
    // WPForms' AJAX submission runs through jQuery, and it fires this event
    // via jQuery's own trigger() — confirmed live that a native
    // document.addEventListener() never catches it (DevTools test: manually
    // registering one after a real AJAX submission still never fired).
    // jQuery(document).on(...) is the one that actually works.
    document.addEventListener( 'wpformsAjaxSubmitSuccess', csicRedirectAfterSubmit );
    // The jQuery check has to wait for DOMContentLoaded rather than running
    // immediately: this script is printed on wp_footer at the default
    // priority (10), which runs BEFORE WordPress's own
    // wp_print_footer_scripts() (priority 20) prints jQuery's own <script>
    // tag — so window.jQuery is still undefined at parse time here even
    // though it loads moments later in the same page.
    document.addEventListener( 'DOMContentLoaded', function () {
      if ( window.jQuery ) {
        window.jQuery( document ).on( 'wpformsAjaxSubmitSuccess', csicRedirectAfterSubmit );
      }
    } );
  } )();
  </script>
  <?php
}
add_action( 'wp_footer', 'csic_landing_thank_you_ajax_script' );

/**
 * CSIC: these landing-page templates embed a WPForms form, and WPForms'
 * built-in spam protection stamps a time-sensitive token into the <form>
 * tag at render time (data-token / data-token-time). LiteSpeed Cache's
 * default policy serves that exact static HTML — and therefore the same
 * token — to every visitor for up to 7 days, so a real submission against
 * an older cached copy gets rejected by WPForms with "This form could not
 * be submitted due to a security issue." Opt these pages out of the
 * full-page cache so the token is always freshly generated per visitor.
 */
function csic_landing_forms_no_cache() {
  $templates   = array_keys( csic_landing_thank_you_map() );
  $templates[] = 'page-shopify-seo-audit.php';

  if ( is_page_template( $templates ) ) {
    do_action( 'litespeed_control_set_nocache', 'wpforms time-sensitive anti-spam token' );
  }
}
add_action( 'template_redirect', 'csic_landing_forms_no_cache' );

/**
 * CSIC: Rank Math is the source of truth for <head> SEO tags. On the vertical
 * thank-you pages (template-thank-you.php) force noindex plus a per-vertical
 * title/description, so the pages stay out of search without anyone touching
 * the Rank Math meta box on each one. noindex also drops them from the sitemap.
 */
function csic_is_thank_you_page() {
  return is_page() && is_page_template( 'template-thank-you.php' );
}

function csic_thank_you_seo_meta() {
  $slug = (string) get_post_field( 'post_name', get_queried_object_id() );
  $map  = array(
    'dental'     => 'Dental SEO Audit Request Received',
    'law'        => 'Law Firm SEO Audit Request Received',
    'seo'        => 'SEO Growth Audit Request Received',
    'ppc'        => 'PPC Audit Request Received',
    'salesforce' => 'Salesforce Consultation Request Received',
    'tennessee'  => 'Intake System Check Request Received',
  );

  $phrase = 'Request Received';
  foreach ( $map as $key => $text ) {
    if ( '' !== $slug && false !== strpos( $slug, $key ) ) {
      $phrase = $text;
      break;
    }
  }

  return array(
    'title' => 'Thank You — ' . $phrase . ' | CSIC Services',
    'desc'  => 'Your request has been received. A CSIC engineer will review your details and send your teardown within one business day.',
  );
}

function csic_thank_you_rank_math_robots( $robots ) {
  if ( csic_is_thank_you_page() ) {
    $robots['index']  = 'noindex';
    $robots['follow'] = 'follow';
  }
  return $robots;
}
add_filter( 'rank_math/frontend/robots', 'csic_thank_you_rank_math_robots' );

function csic_thank_you_rank_math_title( $title ) {
  if ( csic_is_thank_you_page() ) {
    $meta = csic_thank_you_seo_meta();
    return $meta['title'];
  }
  return $title;
}
add_filter( 'rank_math/frontend/title', 'csic_thank_you_rank_math_title' );

function csic_thank_you_rank_math_description( $description ) {
  if ( csic_is_thank_you_page() ) {
    $meta = csic_thank_you_seo_meta();
    return $meta['desc'];
  }
  return $description;
}
add_filter( 'rank_math/frontend/description', 'csic_thank_you_rank_math_description' );

/**
 * CSIC: Tennessee attorney intake-check Google Ads landing page — forces
 * the exact title/description the ad promises, in code rather than relying
 * on someone filling in the Rank Math metabox correctly in wp-admin.
 *
 * Previously this also forced noindex, so the page wouldn't compete with
 * the organic law-firm SEO pages. That broke Google Ads' crawl/verification
 * check on the final URL (AdsBot treats a noindex destination as blocked),
 * so this page is now index,follow — it's an active paid landing page and
 * needs to stay crawlable/indexable for Ads to serve against it.
 */
function csic_tn_intake_seo_meta() {
  return array(
    'title' => 'Intake System Check for Tennessee Solo Attorneys | CSIC Services',
    'desc'  => 'We test your phones, forms, and text follow-up like a real prospect would, then show you what\'s leaking. $49. Search visibility report included.',
  );
}

function csic_tn_intake_rank_math_robots( $robots ) {
  if ( is_page_template( 'template-tn-intake-check.php' ) ) {
    $robots['index']  = 'index';
    $robots['follow'] = 'follow';
  }
  return $robots;
}
add_filter( 'rank_math/frontend/robots', 'csic_tn_intake_rank_math_robots' );

function csic_tn_intake_rank_math_title( $title ) {
  if ( is_page_template( 'template-tn-intake-check.php' ) ) {
    return csic_tn_intake_seo_meta()['title'];
  }
  return $title;
}
add_filter( 'rank_math/frontend/title', 'csic_tn_intake_rank_math_title' );

function csic_tn_intake_rank_math_description( $description ) {
  if ( is_page_template( 'template-tn-intake-check.php' ) ) {
    return csic_tn_intake_seo_meta()['desc'];
  }
  return $description;
}
add_filter( 'rank_math/frontend/description', 'csic_tn_intake_rank_math_description' );

/**
 * CSIC: Rank Math doesn't register its SEO meta keys for REST, so
 * wp-json/wp/v2/{posts,pages}/{id}?context=edit never exposes
 * rank_math_title / rank_math_description and any REST write to them is
 * silently dropped by WordPress. Register them so external tools can read
 * and write the same fields Rank Math's metabox uses.
 */
function csic_register_rank_math_rest_meta() {
  foreach ( array( 'post', 'page' ) as $post_type ) {
    register_post_meta(
      $post_type,
      'rank_math_title',
      array(
        'show_in_rest'  => true,
        'single'        => true,
        'type'          => 'string',
        'auth_callback' => function () {
          return current_user_can( 'edit_posts' );
        },
      )
    );
    register_post_meta(
      $post_type,
      'rank_math_description',
      array(
        'show_in_rest'  => true,
        'single'        => true,
        'type'          => 'string',
        'auth_callback' => function () {
          return current_user_can( 'edit_posts' );
        },
      )
    );
  }
}
add_action( 'init', 'csic_register_rank_math_rest_meta' );

/**
 * CSIC: Security hardening.
 *
 * Covers what can be done from theme code alone. Items that require
 * server/vhost or wp-config.php access (readme.html deny, directory
 * listing, wp-content/uploads PHP-execution block, wp-config.php
 * readability) are outside this repo's scope — this repo only maps to
 * wp-content/themes/hello-elementor, not the WordPress root — and are
 * applied separately at the server level.
 */

// Stop advertising the WP version via the <meta name="generator"> tag and feed generator tags.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Disable the in-dashboard plugin/theme file editor. Canonical place for this
// is wp-config.php; defined here as a fallback since it works identically
// (the constant just needs to exist before wp-admin checks it) and this repo
// doesn't have wp-config.php in scope.
if ( ! defined( 'DISALLOW_FILE_EDIT' ) ) {
  define( 'DISALLOW_FILE_EDIT', true );
}

/**
 * Baseline security response headers. CSP is intentionally left out here —
 * the CSIC landing templates load Tailwind, Font Awesome, and Google Fonts
 * from multiple CDN hosts, so a real CSP needs an explicit allowlist and
 * should land as its own tested change rather than bundled in blind.
 */
function csic_security_headers() {
  header( 'X-Content-Type-Options: nosniff' );
  header( 'X-Frame-Options: SAMEORIGIN' );
  header( 'Referrer-Policy: strict-origin-when-cross-origin' );
}
add_action( 'send_headers', 'csic_security_headers' );

/**
 * CSIC: Shopify lead-gen pages sharing WPForms form 6094 (Shopify Store URL
 * + Email/Name/Phone + hidden UTM/gclid) — page-shopify-seo-audit.php's
 * Google Ads audit page and template-shopify-seo-ads.php's SEO+Ads package
 * page. Posts each submission from either page to the CRM webhook. Matched
 * by the *source page's* assigned template rather than the WPForms form ID,
 * same convention as csic_landing_thank_you_map() above, so this keeps
 * working even if the form is ever rebuilt with a new form ID.
 *
 * CRM_WEBHOOK_URL should be set in wp-config.php:
 *   define( 'CRM_WEBHOOK_URL', 'https://your-crm.example.com/webhook' );
 * The blank fallback below means the hook silently no-ops until that's set,
 * rather than erroring.
 */
if ( ! defined( 'CRM_WEBHOOK_URL' ) ) {
  define( 'CRM_WEBHOOK_URL', '' );
}

function csic_shopify_audit_field_value( $fields, $label ) {
  foreach ( (array) $fields as $field ) {
    if ( isset( $field['name'] ) && 0 === strcasecmp( trim( $field['name'] ), $label ) ) {
      return isset( $field['value'] ) ? $field['value'] : '';
    }
  }
  return '';
}

function csic_shopify_audit_crm_webhook( $fields, $entry, $form_data, $entry_id ) {
  if ( '' === CRM_WEBHOOK_URL ) {
    return;
  }

  $post_id = ! empty( $_POST['wpforms']['post_id'] ) ? absint( wp_unslash( $_POST['wpforms']['post_id'] ) ) : 0;
  $shopify_lead_templates = array( 'page-shopify-seo-audit.php', 'template-shopify-seo-ads.php' );
  if ( ! $post_id || ! in_array( get_page_template_slug( $post_id ), $shopify_lead_templates, true ) ) {
    return;
  }

  $payload = array(
    'form_id'      => isset( $form_data['id'] ) ? $form_data['id'] : 0,
    'entry_id'     => $entry_id,
    'store_url'    => csic_shopify_audit_field_value( $fields, 'Shopify Store URL' ),
    'email'        => csic_shopify_audit_field_value( $fields, 'Email' ),
    'first_name'   => csic_shopify_audit_field_value( $fields, 'First Name' ),
    'phone'        => csic_shopify_audit_field_value( $fields, 'Phone' ),
    'gclid'        => csic_shopify_audit_field_value( $fields, 'gclid' ),
    'utm_source'   => csic_shopify_audit_field_value( $fields, 'utm_source' ),
    'utm_medium'   => csic_shopify_audit_field_value( $fields, 'utm_medium' ),
    'utm_campaign' => csic_shopify_audit_field_value( $fields, 'utm_campaign' ),
    'utm_term'     => csic_shopify_audit_field_value( $fields, 'utm_term' ),
    'landing_page' => csic_shopify_audit_field_value( $fields, 'Landing Page URL' ),
    'submitted_at' => current_time( 'mysql' ),
  );

  wp_remote_post(
    CRM_WEBHOOK_URL,
    array(
      'timeout'  => 8,
      'blocking' => false,
      'headers'  => array( 'Content-Type' => 'application/json' ),
      'body'     => wp_json_encode( $payload ),
    )
  );
}
add_action( 'wpforms_process_complete', 'csic_shopify_audit_crm_webhook', 20, 4 );

/**
 * CSIC: ProfessionalService schema (NAP + service area).
 *
 * Rank Math's Organization graph (already in wp_head) doesn't carry a
 * telephone, address, or service area today, so local/map-pack signals are
 * missing. This adds a separate ProfessionalService entity with a distinct
 * @id rather than touching Rank Math's "#organization" node, so the two
 * don't collide. CSIC is a service-area business (no walk-in office), so
 * only city/region/country are given — no street address.
 *
 * Longer term this belongs in Rank Math's own Local SEO settings
 * (Titles & Meta > Local SEO) once someone fills those in from wp-admin;
 * this theme-level block is the stopgap since that's config, not code.
 */
function csic_professional_service_schema() {
	$schema = array(
		'@context' => 'https://schema.org',
		'@type'    => 'ProfessionalService',
		'@id'      => home_url( '/#professionalservice' ),
		'name'     => 'CSIC Services',
		'url'      => home_url( '/' ),
		'telephone' => '+1-404-590-2742',
		'address'  => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Kennesaw',
			'addressRegion'   => 'GA',
			'addressCountry'  => 'US',
		),
		'sameAs' => array(
			'https://linkedin.com/company/csicservices',
			'https://twitter.com/csicservices',
		),
	);

	echo "\n<script type=\"application/ld+json\" class=\"csic-professional-service-schema\">" . wp_json_encode( $schema ) . "</script>\n";
}
add_action( 'wp_head', 'csic_professional_service_schema' );

/**
 * CSIC: Optional per-page FAQ, exposed to the REST API as post meta so new
 * service/industry pages (template-service.php) can ship FAQ content +
 * FAQPage schema without a dedicated template per page. Absent on every one
 * of the 11 existing pages already using that template, so registering and
 * rendering this has zero effect on them until they opt in.
 */
function csic_register_faq_meta() {
	register_post_meta(
		'page',
		'csic_faq_json',
		array(
			'type'          => 'string',
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => function () {
				return current_user_can( 'edit_pages' );
			},
		)
	);

	/**
	 * Optional per-page override for template-service.php's "What's
	 * Included" hero bullets (a JSON array of up to 3 strings). Absent on
	 * every page until a specific page needs bullets that don't match the
	 * generic SEO-audit/local-search/reporting defaults -- e.g. reputation
	 * management, where "Technical SEO audit & fixes" doesn't fit.
	 */
	register_post_meta(
		'page',
		'csic_hero_bullets',
		array(
			'type'          => 'string',
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => function () {
				return current_user_can( 'edit_pages' );
			},
		)
	);
}
add_action( 'init', 'csic_register_faq_meta' );

/**
 * Renders an FAQ accordion plus matching FAQPage JSON-LD from the current
 * page's csic_faq_json meta (a JSON array of {question, answer} objects).
 * No-ops silently if the meta is missing/invalid so templates can call this
 * unconditionally.
 */
function csic_render_faq_section() {
	$raw = get_post_meta( get_the_ID(), 'csic_faq_json', true );
	if ( empty( $raw ) ) {
		return;
	}
	$faqs = json_decode( $raw, true );
	if ( empty( $faqs ) || ! is_array( $faqs ) ) {
		return;
	}

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => array(),
	);

	echo '<section class="py-20 px-6 bg-slate-50 border-t border-slate-100"><div class="max-w-3xl mx-auto"><h2 class="section-title text-center mb-10">Frequently Asked Questions</h2><div class="space-y-4">';
	foreach ( $faqs as $faq ) {
		if ( empty( $faq['question'] ) || empty( $faq['answer'] ) ) {
			continue;
		}
		$schema['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => wp_strip_all_tags( $faq['question'] ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => wp_strip_all_tags( $faq['answer'] ),
			),
		);
		echo '<details class="feature-card bg-white"><summary class="font-bold cursor-pointer">' . esc_html( $faq['question'] ) . '</summary><p class="text-sm text-slate-500 mt-3">' . wp_kses_post( $faq['answer'] ) . '</p></details>';
	}
	echo '</div></div></section>';

	if ( ! empty( $schema['mainEntity'] ) ) {
		echo '<script type="application/ld+json" class="csic-faq-schema">' . wp_json_encode( $schema ) . '</script>';
	}
}

/**
 * CSIC: Service schema + correct og:type for the agency's service-vertical
 * pages (template-service.php — Atlanta SEO, dental, healthcare, website
 * design, reputation, law firm).
 *
 * Rank Math's sitewide default for the Page post type is "Article"
 * (Titles & Meta > Pages), and its OpenGraph type for any singular
 * non-front-page defaults to "article" regardless of that setting. Both
 * are wrong for these pages — they're service offerings, not articles.
 * Rather than change the sitewide Pages default (which would affect
 * every Page on the site, not just these), each service-vertical page
 * has its own rank_math_rich_snippet meta set to "off" to suppress the
 * Article schema, and this adds a Service schema (chained to the
 * existing #professionalservice entity as provider) plus forces og:type
 * to "website" for just this template.
 */
function csic_service_page_schema() {
	if ( ! is_page_template( 'template-service.php' ) ) {
		return;
	}

	$schema = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'Service',
		'name'       => get_the_title(),
		'url'        => get_permalink(),
		'provider'   => array(
			'@id' => home_url( '/#professionalservice' ),
		),
		'areaServed' => array(
			array(
				'@type' => 'City',
				'name'  => 'Atlanta',
			),
			array(
				'@type' => 'AdministrativeArea',
				'name'  => 'Atlanta Metropolitan Area',
			),
		),
	);

	echo "\n<script type=\"application/ld+json\" class=\"csic-service-schema\">" . wp_json_encode( $schema ) . "</script>\n";
}
add_action( 'wp_head', 'csic_service_page_schema' );

function csic_service_page_og_type( $type ) {
	if ( is_page_template( 'template-service.php' ) ) {
		return 'website';
	}
	return $type;
}
add_filter( 'rank_math/opengraph/type', 'csic_service_page_og_type' );

/**
 * CSIC: resolves the permalink of the Georgia Bar advertising-compliance
 * page (template-georgia-bar-compliance.php) so single.php can link to it
 * from "Legal CSIC" (slug legal-csic) category blog posts without
 * hardcoding a page slug that could
 * drift if the page is ever renamed/moved in wp-admin.
 */
function csic_get_georgia_bar_compliance_url() {
	static $url = null;
	if ( null !== $url ) {
		return $url;
	}

	$pages = get_posts( array(
		'post_type'      => 'page',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_wp_page_template',
		'meta_value'     => 'template-georgia-bar-compliance.php',
	) );

	$url = ! empty( $pages ) ? get_permalink( $pages[0] ) : '';

	return $url;
}

/**
 * CSIC: single source of truth for the Lead Leak Audit / Instant Text-Back
 * product prices. Defaults live here in code; a price change can be made
 * without a deploy via:
 *   wp option update csic_product_prices '{"lead-leak-audit":"$199 one-time"}' --format=json
 * The option only needs to carry the keys being overridden -- anything
 * missing falls back to the default below.
 */
function csic_product_prices_defaults() {
	return array(
		'lead-leak-audit'   => '$49 one-time',
		'instant-text-back' => '$49 setup + $10/mo',
	);
}

function csic_price_shortcode( $atts ) {
	$atts   = shortcode_atts( array( 'product' => '' ), $atts, 'csic_price' );
	$prices = get_option( 'csic_product_prices' );
	if ( ! is_array( $prices ) ) {
		$prices = array();
	}
	$prices = wp_parse_args( $prices, csic_product_prices_defaults() );

	if ( empty( $atts['product'] ) || empty( $prices[ $atts['product'] ] ) ) {
		return '';
	}

	return esc_html( $prices[ $atts['product'] ] );
}
add_shortcode( 'csic_price', 'csic_price_shortcode' );

/**
 * CSIC: optional per-page product slug so template-service.php's built-in
 * #audit CTA can deep-link to /get-audit/?product=<slug> (which shows a
 * "Regarding: ..." note -- see template-audit-isolated.php) instead of the
 * generic audit pitch. Empty/absent on every existing service page, so this
 * has zero effect on them.
 */
function csic_register_product_meta() {
	register_post_meta(
		'page',
		'csic_product_slug',
		array(
			'type'          => 'string',
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => function () {
				return current_user_can( 'edit_pages' );
			},
		)
	);
}
add_action( 'init', 'csic_register_product_meta' );

function csic_get_audit_url_for_current_page() {
	$url     = 'https://csicservices.com/get-audit/';
	$product = get_post_meta( get_the_ID(), 'csic_product_slug', true );
	return $product ? add_query_arg( 'product', $product, $url ) : $url;
}

/**
 * CSIC: Hello Elementor's stock hello_elementor_add_description_meta_tag()
 * prints its own <meta name="description"> from post_excerpt whenever one
 * is set, with no awareness of Rank Math. On posts/pages that have both an
 * excerpt and a Rank Math description (e.g. the service-vertical pages and
 * the Lead Leak Audit / Instant Text-Back pages), that produces two
 * conflicting description tags. A number of older blog posts have an
 * excerpt but no Rank Math description and genuinely rely on this stock
 * fallback, so it can't just be disabled site-wide -- only suppress it when
 * Rank Math's own description is actually present for that post.
 */
function csic_suppress_duplicate_description_meta( $show ) {
	$post = get_queried_object();
	if ( ! empty( $post->ID ) && get_post_meta( $post->ID, 'rank_math_description', true ) ) {
		return false;
	}
	return $show;
}
add_filter( 'hello_elementor_description_meta_tag', 'csic_suppress_duplicate_description_meta' );

/**
 * CSIC: Reading typography/layout refresh -- scoped to every single blog
 * post (single.php) and the /law-firm-seo-services/ page (template-service.php)
 * only. Originally Legal CSIC-only; broadened to every post so the whole
 * blog has one consistent look instead of two. Everything below is gated
 * behind this one check, and every new CSS rule is additionally prefixed
 * body.csic-legal-reading, so nothing here can leak onto the rest of the
 * site. CSS/layout only -- no text, titles, H1s, meta, links, slugs or SEO
 * fields are touched by this. Does not load or reference any font file;
 * uses a plain system font stack, fully decoupled from the separate
 * icon-font fix.
 */
function csic_is_legal_reading_context() {
	if ( is_singular( 'post' ) ) {
		return true;
	}
	if ( is_page( 'law-firm-seo-services' ) ) {
		return true;
	}
	return false;
}

function csic_legal_reading_body_class( $classes ) {
	if ( csic_is_legal_reading_context() ) {
		$classes[] = 'csic-legal-reading';
	}
	return $classes;
}
add_filter( 'body_class', 'csic_legal_reading_body_class' );

/**
 * Related-articles list for the legal-reading sidebar, scoped to the
 * legal-csic category. Excludes the current post when viewing one.
 */
function csic_legal_reading_related_posts( $limit = 4, $category = 'legal-csic' ) {
	return get_posts( array(
		'category_name'  => $category,
		'posts_per_page' => $limit,
		'post__not_in'   => is_singular( 'post' ) ? array( get_the_ID() ) : array(),
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );
}

function csic_legal_reading_css() {
	if ( ! csic_is_legal_reading_context() ) {
		return;
	}
	?>
	<style id="csic-legal-reading-css">
	body.csic-legal-reading .post-article, body.csic-legal-reading .post-article *:not(i),
	body.csic-legal-reading .service-page, body.csic-legal-reading .service-page *:not(i) {
		font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif !important;
	}
	body.csic-legal-reading .prose p, body.csic-legal-reading .content-body p,
	body.csic-legal-reading .prose li, body.csic-legal-reading .content-body li {
		font-size: 16px !important; line-height: 1.7 !important; margin-bottom: 1.3em !important;
	}
	body.csic-legal-reading .prose h2, body.csic-legal-reading .content-body h2 {
		font-size: 24px !important; font-weight: 700 !important; text-transform: none !important;
		letter-spacing: normal !important; margin-top: 1.75em !important; margin-bottom: .6em !important;
	}
	body.csic-legal-reading .prose h3, body.csic-legal-reading .content-body h3 {
		font-size: 19px !important; font-weight: 600 !important; text-transform: none !important; letter-spacing: normal !important;
	}
	body.csic-legal-reading article header h1, body.csic-legal-reading h1.hero-title { font-size: 32px !important; font-weight: 700 !important; }
	@media (min-width: 768px) {
		body.csic-legal-reading article header h1, body.csic-legal-reading h1.hero-title { font-size: 36px !important; }
	}
	body.csic-legal-reading .prose a, body.csic-legal-reading .content-body a {
		color: #1d4ed8; text-decoration: underline; text-decoration-color: rgba(29,78,216,.35);
	}
	body.csic-legal-reading .prose a:hover, body.csic-legal-reading .content-body a:hover { text-decoration-color: #1d4ed8; }
	body.csic-legal-reading .prose, body.csic-legal-reading .content-body { max-width: 700px !important; }

	body.csic-legal-reading .csic-legal-layout { display: flex; flex-direction: column; gap: 40px; max-width: 1100px; margin: 0 auto; padding: 0 24px; }
	@media (min-width: 1024px) {
		body.csic-legal-reading .csic-legal-layout { flex-direction: row; align-items: flex-start; }
		body.csic-legal-reading .csic-legal-main { flex: 1 1 auto; min-width: 0; }
		body.csic-legal-reading .csic-legal-sidebar { flex: 0 0 300px; width: 300px; position: sticky; top: 100px; }
	}
	body.csic-legal-reading .csic-sidebar-card { background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px; margin-bottom:24px; }
	body.csic-legal-reading .csic-sidebar-card h4 { font-size:14px !important; font-weight:700 !important; text-transform:uppercase; letter-spacing:.04em; color:#64748b; margin-bottom:12px !important; }
	body.csic-legal-reading a.csic-sidebar-cta { display:inline-block; background:#2563eb; color:#fff; font-size:14px; font-weight:700; text-decoration:none; padding:10px 18px; border-radius:8px; }
	body.csic-legal-reading .csic-sidebar-card ul { margin:0; padding:0; list-style:none; }
	body.csic-legal-reading .csic-sidebar-card ul li { margin-bottom:10px; font-size:14px !important; line-height:1.5 !important; }
	body.csic-legal-reading .csic-sidebar-card ul li a { color:#1e293b; text-decoration:none; }
	body.csic-legal-reading .csic-sidebar-card ul li a:hover { color:#2563eb; text-decoration:underline; }
	body.csic-legal-reading .csic-products-placeholder { border:1px dashed #cbd5e1; color:#94a3b8; font-size:12px; text-align:center; padding:16px; }

	body.csic-legal-reading #rank-math-toc { background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px 24px; margin:2em 0; }
	body.csic-legal-reading #rank-math-toc h2 { font-size:15px !important; font-weight:700 !important; text-transform:uppercase !important; letter-spacing:.04em; margin-bottom:10px !important; color:#475569; }
	body.csic-legal-reading #rank-math-toc ul { margin:0 0 0 1.1em; padding:0; }
	body.csic-legal-reading #rank-math-toc li { margin-bottom:6px; font-size:14px !important; }
	body.csic-legal-reading #rank-math-toc a { color:#1d4ed8; text-decoration:underline; }
	@media (max-width: 1023px) { body.csic-legal-reading .csic-legal-sidebar { margin-top:32px; } }
	</style>
	<?php
}
add_action( 'wp_head', 'csic_legal_reading_css' );

/**
 * CSIC: single shared Products block (Lead Leak Audit / Instant Text-Back),
 * used via [csic_products_block] on every law-firm page instead of each
 * page hand-coding its own copy of the cards. Prices come from
 * csic_price_shortcode()/csic_product_prices_defaults(), the same single
 * source already used sitewide -- never duplicated here.
 *
 * style="full" (default): the 2-column card grid for mid-page placement.
 * style="compact": stacked cards reusing the .csic-sidebar-card/.csic-sidebar-cta
 * styles from the legal-reading sidebar, for the ~300px right column.
 */
function csic_products_block_shortcode( $atts ) {
	$atts     = shortcode_atts( array( 'style' => 'full' ), $atts, 'csic_products_block' );
	$products = array(
		'lead-leak-audit'   => array(
			'name' => 'Lead Leak Audit',
			'desc' => 'A secret-shopper test of your phone, web form, and email, with a written fix list.',
			'url'  => 'https://csicservices.com/lead-leak-audit/',
		),
		'instant-text-back' => array(
			'name' => 'Instant Text-Back',
			'desc' => 'Reply to every lead in seconds, even when no one can pick up.',
			'url'  => 'https://csicservices.com/instant-text-back/',
		),
	);

	ob_start();
	if ( 'compact' === $atts['style'] ) {
		foreach ( $products as $csic_product_slug => $p ) :
			?>
			<div class="csic-sidebar-card">
				<h4><?php echo esc_html( $p['name'] ); ?></h4>
				<p style="font-size:13px;color:#475569;margin:0 0 10px;"><?php echo esc_html( $p['desc'] ); ?></p>
				<div style="font-weight:800;margin-bottom:10px;"><?php echo esc_html( csic_price_shortcode( array( 'product' => $csic_product_slug ) ) ); ?></div>
				<a class="csic-sidebar-cta" href="<?php echo esc_url( $p['url'] ); ?>">See Details</a>
			</div>
			<?php
		endforeach;
	} else {
		?>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6 my-10">
			<?php foreach ( $products as $csic_product_slug => $p ) : ?>
			<div class="bg-white border border-slate-200 rounded-2xl p-8 shadow-sm hover:shadow-lg transition">
				<div class="text-xs font-black uppercase tracking-widest text-blue-600 mb-3">New From CSIC</div>
				<h3 class="text-xl font-extrabold text-slate-900 mb-2"><?php echo esc_html( $p['name'] ); ?></h3>
				<p class="text-sm text-slate-600 leading-relaxed mb-5"><?php echo esc_html( $p['desc'] ); ?></p>
				<div class="text-2xl font-black text-slate-900 mb-6"><?php echo esc_html( csic_price_shortcode( array( 'product' => $csic_product_slug ) ) ); ?></div>
				<a href="<?php echo esc_url( $p['url'] ); ?>" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-bold text-sm uppercase tracking-widest transition">See Details</a>
			</div>
			<?php endforeach; ?>
		</div>
		<?php
	}
	return ob_get_clean();
}
add_shortcode( 'csic_products_block', 'csic_products_block_shortcode' );

/**
 * CSIC: 301 redirect for renamed Pages.
 *
 * Core's wp_old_slug_redirect() explicitly skips hierarchical post types
 * ("Do not attempt redirect for hierarchical post types" in
 * wp-includes/query.php), so renaming a Page's slug 404s on the old URL
 * instead of 301-redirecting the way a renamed Post does. This restores
 * the same _wp_old_slug lookup for pages specifically, running just before
 * core's own handler on the same hook.
 */
function csic_old_page_slug_redirect() {
	if ( ! is_404() ) {
		return;
	}

	// Depending on which rewrite rule matched, the attempted slug may land
	// in 'pagename' or in the generic 'name' query var -- check both.
	$old_slug = get_query_var( 'pagename' );
	if ( '' === $old_slug ) {
		$old_slug = get_query_var( 'name' );
	}
	if ( '' === $old_slug ) {
		return;
	}

	global $wpdb;
	$old_slug = basename( $old_slug );
	$post_id  = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_old_slug' AND meta_value = %s LIMIT 1",
			$old_slug
		)
	);

	if ( ! $post_id ) {
		return;
	}

	$post = get_post( $post_id );
	if ( ! $post || 'page' !== $post->post_type || 'publish' !== $post->post_status ) {
		return;
	}

	wp_safe_redirect( get_permalink( $post_id ), 301 );
	exit;
}
add_action( 'template_redirect', 'csic_old_page_slug_redirect', 9 );

/**
 * CSIC CRM visitor tracking.
 *
 * Prints the CRM's website tracker in the head of every page once a tracking
 * key is entered in Settings > General > CSIC CRM tracking key. The key comes
 * from the "csic" account's Visitors tab in the CRM. It isn't a secret: it only
 * says which CRM account a visit belongs to. Logged-in editors are skipped so
 * the team's own browsing stays out of the numbers.
 */
function csic_crm_tracking_register_setting() {
	register_setting(
		'general',
		'csic_crm_tracking_key',
		array(
			'type'              => 'string',
			'sanitize_callback' => 'csic_crm_tracking_sanitize_key',
			'default'           => '',
		)
	);

	add_settings_field(
		'csic_crm_tracking_key',
		'CSIC CRM tracking key',
		'csic_crm_tracking_key_field',
		'general'
	);
}
add_action( 'admin_init', 'csic_crm_tracking_register_setting' );

function csic_crm_tracking_sanitize_key( $value ) {
	$value = strtolower( trim( (string) $value ) );

	return preg_match( '/^[a-z0-9]{16,64}$/', $value ) ? $value : '';
}

function csic_crm_tracking_key_field() {
	printf(
		'<input type="text" id="csic_crm_tracking_key" name="csic_crm_tracking_key" value="%s" class="regular-text code" autocomplete="off" />',
		esc_attr( get_option( 'csic_crm_tracking_key', '' ) )
	);
	echo '<p class="description">From the CRM: the csic account, Visitors tab, Create tracking key. Leave empty to turn tracking off.</p>';
}

function csic_crm_tracking_script() {
	$key = get_option( 'csic_crm_tracking_key', '' );
	if ( '' === $key || ( is_user_logged_in() && current_user_can( 'edit_posts' ) ) ) {
		return;
	}

	$crm = 'https://crm.csicservices.com';
	printf(
		'<script async src="%s" data-endpoint="%s"></script>' . "\n",
		esc_url( $crm . '/tracker/csic-visitors.js?v=1' ),
		esc_url( $crm . '/api/collect/' . rawurlencode( $key ) )
	);
}
add_action( 'wp_head', 'csic_crm_tracking_script', 20 );

/**
 * CSIC main phone number, shown in the header (template-parts/csic-header-phone.php)
 * and the phone-only call button (template-parts/csic-mobile-call.php).
 * Same number as CSIC's directory listings; change it here only.
 */
function csic_phone_display() {
	return '(404) 590-2742';
}

function csic_phone_tel() {
	return '+14045902742';
}
