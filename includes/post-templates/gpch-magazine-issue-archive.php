<?php
// phpcs:ignoreFile

/**
 * The Template for displaying the Issue overview page.
 *
 * @package  WordPress
 * @subpackage  Timber
 */

use Timber\Timber;

$issue = get_queried_object();
$is_issue_preview = is_preview() && current_user_can('edit_post', $issue->ID);
if ($is_issue_preview) {
	// Issue previews can include unpublished articles.
	nocache_headers();
	header('Cache-Control: no-store, private, max-age=0, must-revalidate');
}
$context = Timber::context();
$timber_issue = Timber::get_post($issue->ID);
$context['post'] = $timber_issue;
$page_meta_data = array_map(fn($value) => reset($value), get_post_meta($issue->ID));
$context['page_category'] = 'Post Page';
$context['page_date'] = explode('+', get_the_date('c', $issue->ID))[0];
$context['post_tags'] = implode(', ', $timber_issue->tags());
$context['post_categories'] = implode(', ', $timber_issue->categories());
$context['p4_blocks'] = '';
gpch_set_post_metadata_context($context, $timber_issue, $page_meta_data);

if (empty($page_meta_data['p4_og_image_id']) || empty($context['og_image_data'])) {
	$cover_id = get_field('issue_title_image', $issue->ID);
	$cover_image = $cover_id ? wp_get_attachment_image_src($cover_id, 'full') : false;
	if ($cover_image) {
		$context['og_image_data'] = array(
			'url' => $cover_image[0],
			'width' => $cover_image[1],
			'height' => $cover_image[2],
		);
	}
}

if (post_password_required($issue->ID)) {
	$context['is_password_valid'] = $timber_issue->is_password_valid();
	remove_action('wp_head', 'feed_links_extra', 3);
	$context['login_url'] = wp_login_url();
	do_action('enqueue_google_tag_manager_script', $context);
	Timber::render('single-password.twig', $context);
	return;
}

$issue_pdf = get_field('issue_pdf', $issue->ID);

$context['issue'] = array(
	'name' => $issue->post_title,
	'issue_number' => get_field('issue_number', $issue->ID),
	'pdf_url' => is_array($issue_pdf) && !empty($issue_pdf['url']) ? $issue_pdf['url'] : null,
	'title' => get_field('issue_title', $issue->ID),
	'excerpt' => has_excerpt($issue) ? get_the_excerpt($issue->ID) : '',
	'title_image' => gpch_magazine_issue_title_image($issue->ID),
	'publication_date' => get_the_date('Y-m-d', $issue),
);

$context['issue_content'] = apply_filters('the_content', get_the_content(null, false, $issue));

// Enqueue Google Tag Manager script and render the magazine issue template
do_action('enqueue_google_tag_manager_script', $context);

Timber::render('single-gpch_magazine_issue.twig', $context);
