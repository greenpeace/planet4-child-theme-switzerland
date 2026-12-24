<?php
$gpch_form_progress_total  = gpch_form_progress_total( $attributes );
$gpch_form_progress_goal   = $attributes['goal'] ?? 1000;
$gpch_form_progress_goal   = is_numeric( $gpch_form_progress_goal ) && is_finite( (float) $gpch_form_progress_goal ) ? (float) $gpch_form_progress_goal : 0;
$gpch_form_progress_max    = max( 0, $gpch_form_progress_goal );
$gpch_form_progress_now    = min( $gpch_form_progress_max, max( 0, $gpch_form_progress_total ) );
$gpch_form_progress_ratio  = 0 < $gpch_form_progress_max ? 100 * $gpch_form_progress_now / $gpch_form_progress_max : 0;
$gpch_form_progress_values = [
	'%completed%' => $gpch_form_progress_total,
	'%target%'    => $gpch_form_progress_goal,
	'%remaining%' => max( 0, $gpch_form_progress_goal - $gpch_form_progress_total ),
];
$gpch_form_progress_parts  = preg_split( '/(%%|%completed%|%target%|%remaining%)/i', $attributes['text'] ?? '%completed% / %target%', -1, PREG_SPLIT_DELIM_CAPTURE );
$gpch_form_progress_text   = '';
foreach ( $gpch_form_progress_parts as $gpch_form_progress_part ) {
	$gpch_form_progress_key = strtolower( $gpch_form_progress_part );
	if ( isset( $gpch_form_progress_values[ $gpch_form_progress_key ] ) ) {
		$gpch_form_progress_text .= '<span class="form-progress__number">' . esc_html( number_format( $gpch_form_progress_values[ $gpch_form_progress_key ], 0, '.', "'" ) ) . '</span>';
	} else {
		$gpch_form_progress_text .= esc_html( '%%' === $gpch_form_progress_part ? '%' : $gpch_form_progress_part );
	}
}
$gpch_form_progress_classes   = $attributes['className'] ?? '';
$gpch_form_progress_text_only = in_array( 'is-style-text-only', preg_split( '/\s+/', $gpch_form_progress_classes ), true );
?>
<section <?php echo get_block_wrapper_attributes( [ 'class' => 'form-progress' ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
	<?php if ( ! $gpch_form_progress_text_only ) : ?>
		<div class="form-progress__track" role="progressbar" aria-label="<?php echo esc_attr__( 'Form progress', 'planet4-child-theme-switzerland-form-progress' ); // phpcs:ignore WordPress.WP.I18n.TextDomainMismatch ?>" aria-valuemin="0" aria-valuemax="<?php echo esc_attr( $gpch_form_progress_max > 0 ? $gpch_form_progress_max : 100 ); ?>" aria-valuenow="<?php echo esc_attr( $gpch_form_progress_now ); ?>">
			<div class="form-progress__bar" style="width: <?php echo esc_attr( $gpch_form_progress_ratio ); ?>%"></div>
		</div>
	<?php endif; ?>
	<p class="form-progress__text<?php echo 0 < $gpch_form_progress_max && $gpch_form_progress_total >= $gpch_form_progress_max ? ' form-progress__text--complete' : ''; ?>"><?php echo $gpch_form_progress_text; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
</section>