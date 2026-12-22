<?php
/**
 * Renders the action divider block
 *
 * @var array $attributes Block attributes.
 */

$gpch_action_link = $attributes['actionLink'] ?? [];
$gpch_target      = ! empty( $gpch_action_link['target'] ) ? $gpch_action_link['target'] : '_self';
$gpch_no_text     = '';
$gpch_no_form     = '';
if ( ! empty( $attributes['showQuestion'] ) ) {
	$gpch_no_text = $attributes['negativeText'] ?? '';
	if ( ! empty( $gpch_no_text ) ) {
		if ( isset( $GLOBALS['wp_embed'] ) ) {
			$gpch_no_text = $GLOBALS['wp_embed']->run_shortcode( $gpch_no_text );
			$gpch_no_text = $GLOBALS['wp_embed']->autoembed( $gpch_no_text );
		}
		$gpch_no_text = wptexturize( $gpch_no_text );
		$gpch_no_text = wpautop( $gpch_no_text );
		$gpch_no_text = shortcode_unautop( $gpch_no_text );
		$gpch_no_text = wp_filter_content_tags( $gpch_no_text );
		$gpch_no_text = capital_P_dangit( $gpch_no_text );
		$gpch_no_text = do_shortcode( $gpch_no_text );
		$gpch_no_text = convert_smilies( $gpch_no_text );
		$gpch_no_text = str_replace( ']]>', ']]&gt;', $gpch_no_text );
	}
	if ( ! empty( $attributes['showFeedbackForm'] ) ) {
		$gpch_no_form = gravity_form( $attributes['formId'], false, false, false, null, true, 99, false );
	}
}
wp_enqueue_style( 'dashicons' );
?>
<div class="action-divider<?php echo ! empty( $attributes['showQuestion'] ) ? ' action-divider--question' : ''; ?>">
	<?php if ( ! empty( $attributes['showQuestion'] ) ) : ?>
		<div class="action-divider-question-wrapper">
			<p class="action-divider-question"> <?php echo esc_html( $attributes['question'] ); ?></p>
			<div class="wp-block-buttons is-content-justification-center is-layout-flex wp-container-core-buttons-is-layout-2 wp-block-buttons-is-layout-flex">
				<div class="wp-block-button action-divider-question-button-yes"><a class="wp-block-button__link wp-element-button" role="button" tabindex="0"><?php echo esc_html( $attributes['yesText'] ); ?></a></div>
				<div class="wp-block-button action-divider-question-button-no"><a class="wp-block-button__link wp-element-button" role="button" tabindex="0"><?php echo esc_html( $attributes['noText'] ); ?></a></div>
			</div>
		</div>
		<div class="action-divider-step2 action-divider-step2-yes" tabindex="-1">
	<?php endif; ?>
			<p class="action-divider-text"><span class="dashicons-before <?php echo esc_attr( $attributes['icon'] ); ?>"></span> <?php echo esc_html( $attributes['text'] ); ?></p>
			<div class="wp-block-buttons is-content-justification-center is-layout-flex wp-container-core-buttons-is-layout-1 wp-block-buttons-is-layout-flex">
				<div class="wp-block-button is-style-cta"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $gpch_action_link['url'] ?? '' ); ?>" target="<?php echo esc_attr( $gpch_target ); ?>"><?php echo esc_html( $gpch_action_link['title'] ?? '' ); ?></a></div>
			</div>
	<?php if ( ! empty( $attributes['showQuestion'] ) ) : ?>
		</div>
		<div class="action-divider-step2 action-divider-step2-no" tabindex="-1">
			<div class="action-divider-text"><?php echo $gpch_no_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<div class="action-divider-feedback-form">
				<?php echo $gpch_no_form; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	<?php endif; ?>
</div>
