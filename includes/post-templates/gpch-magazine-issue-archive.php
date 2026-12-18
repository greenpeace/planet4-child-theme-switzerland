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
$is_draft_preview = is_preview() && in_array($issue->post_status, array('draft', 'pending', 'future'), true) && current_user_can('edit_post', $issue->ID);
if ($is_draft_preview) {
	// Don't cache draft previews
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

$context['issue_preview_incomplete'] = false;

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

$timber_posts = Timber::get_posts(array(
	'post_type' => 'gpch_magazinearticle',
	'post_status' => $is_draft_preview ? array('publish', 'draft', 'pending', 'future', 'private') : 'publish',
	'posts_per_page' => -1,
	'meta_key' => 'magazine_issue',
	'meta_value' => $issue->ID,
));
$articles = iterator_to_array($timber_posts, false);
if ($is_draft_preview) {
	$articles = array_values(array_filter($articles, function ($article) use (&$context) {
		$status = get_post_status($article->ID);
		if ($status === 'publish') {
			return true;
		}
		if (in_array($status, array('draft', 'pending', 'future', 'private'), true)
			&& current_user_can('edit_post', $article->ID)
			&& ($status !== 'private' || current_user_can('read_post', $article->ID))) {
			$article->issue_preview_url = get_preview_post_link($article->ID);
			if ($article->issue_preview_url) {
				return true;
			}
		}
		// If we reach this point, the article is not available for preview
		$context['issue_preview_incomplete'] = true;
		return false;
	}));
}
$articles = array_merge($articles, gpch_magazine_issue_cta_tiles($issue->ID));
usort($articles, function ($first, $second) {
	$first_position = get_post_type($first->ID) === 'gpch_cta' ? $first->issue_cta_position : (int) get_post_meta($first->ID, 'magazine_article_position', true);
	$second_position = get_post_type($second->ID) === 'gpch_cta' ? $second->issue_cta_position : (int) get_post_meta($second->ID, 'magazine_article_position', true);
	return ($first_position <=> $second_position)
		?: strcmp(get_post_field('post_date', $second->ID), get_post_field('post_date', $first->ID))
		?: ($second->ID <=> $first->ID);
});
$context['articles'] = array_map(
	function ($timber_post) {
		if (get_post_type($timber_post->ID) === 'gpch_cta') {
			$timber_post->layout_size = '1x1';
			return $timber_post;
		}
		$timber_post->layout_size = get_field('magazine_layout_size', $timber_post->ID) ?: '1x1';
		$section_terms = get_the_terms($timber_post, 'gpch_magazine_section');
		$timber_post->sections = is_array($section_terms) ? array_map(
			function ($section_term) {
				return array(
					'name' => $section_term->name,
					'link' => get_term_link($section_term),
				);
			},
			$section_terms
		) : array();

		return $timber_post;
	},
	$articles
);

// Enqueue Google Tag Manager script and render the magazine issue template
do_action('enqueue_google_tag_manager_script', $context);

Timber::render('single-gpch_magazine_issue.twig', $context);
