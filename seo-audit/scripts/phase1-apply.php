<?php
/**
 * Phase 1 apply script. Run via: wp eval-file phase1-apply.php
 * Reads drafted content from /home/csicser1/seo-fixes-content/ and applies
 * it to the 5 existing service-vertical pages, then creates the new
 * law-firm-seo-services page as a draft.
 */

$content_dir = '/home/csicser1/seo-fixes-content/';

$pages = array(
	6224 => array(
		'slug'           => 'atlanta-seo-company',
		'post_title'     => 'A Technical-First Atlanta SEO Company',
		'focus_keyword'  => 'atlanta seo company',
	),
	6225 => array(
		'slug'           => 'dental-seo-services',
		'post_title'     => 'Dental SEO Company for New-Patient Growth',
		'focus_keyword'  => 'dental seo company',
	),
	6226 => array(
		'slug'           => 'healthcare-seo-services',
		'post_title'     => 'Healthcare SEO Company for Medical Practices',
		'focus_keyword'  => 'healthcare seo company',
	),
	6227 => array(
		'slug'           => 'website-design-atlanta',
		'post_title'     => 'Website Design & SEO Services for Atlanta Businesses',
		'focus_keyword'  => 'web design & seo service',
	),
	6228 => array(
		'slug'           => 'reputation-management-atlanta',
		'post_title'     => 'Reputation Management for Atlanta Businesses',
		'focus_keyword'  => 'reputation management companies atlanta',
	),
);

foreach ( $pages as $id => $cfg ) {
	$content = file_get_contents( $content_dir . $cfg['slug'] . '.html' );
	if ( false === $content ) {
		echo "ERROR: could not read content for {$cfg['slug']}\n";
		continue;
	}

	wp_update_post(
		array(
			'ID'           => $id,
			'post_title'   => $cfg['post_title'],
			'post_content' => $content,
		)
	);

	update_post_meta( $id, 'rank_math_focus_keyword', $cfg['focus_keyword'] );
	update_post_meta( $id, 'rank_math_rich_snippet', 'off' );

	echo "Updated {$id} ({$cfg['slug']})\n";
}

// New law-firm-seo-services page, created as a draft.
$law_content = file_get_contents( $content_dir . 'law-firm-seo-services.html' );
$law_faq     = file_get_contents( $content_dir . 'law-firm-seo-services-faq.json' );

$law_id = wp_insert_post(
	array(
		'post_title'   => 'Law Firm SEO Services for Atlanta Attorneys',
		'post_name'    => 'law-firm-seo-services',
		'post_content' => $law_content,
		'post_status'  => 'draft',
		'post_type'    => 'page',
		'meta_input'   => array(
			'_wp_page_template'       => 'template-service.php',
			'rank_math_title'         => 'Law Firm SEO Services | Law Firm SEO Company | CSIC',
			'rank_math_description'   => 'Law firm SEO services for Atlanta attorneys: technical SEO, practice pages, and local search built for case volume.',
			'rank_math_focus_keyword' => 'law firm seo company',
			'rank_math_rich_snippet'  => 'off',
			'csic_faq_json'           => trim( $law_faq ),
		),
	)
);

if ( is_wp_error( $law_id ) ) {
	echo "ERROR creating law-firm-seo-services page: " . $law_id->get_error_message() . "\n";
} else {
	echo "Created law-firm-seo-services page as draft, ID {$law_id}\n";
}
