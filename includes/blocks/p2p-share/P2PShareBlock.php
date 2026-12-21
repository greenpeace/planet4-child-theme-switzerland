<?php

namespace Greenpeace\Planet4ChildSwitzerland\P2PShare;

use Timber\Timber;

class P2PShareBlock {
	const FULL_BLOCK_NAME = 'planet4-child-theme-switzerland/p2p-share';
	const LEGACY_BLOCK_NAME = 'planet4-gpch-plugin-blocks/p2p-share';

	private $template_file;
	private $bitly_token;
	private $rest_controller;

	public function __construct() {
		$this->template_file = get_stylesheet_directory() . '/templates/blocks/p2p-share.twig';
		$options = get_option( 'gpch_child_options' );
		$this->bitly_token = is_array( $options ) ? ( $options['gpch_child_field_bitly_token'] ?? null ) : null;
		$this->rest_controller = new RestController( $this->bitly_token );
		add_filter( 'register_block_type_args', [ $this, 'register_block' ], 10, 2 );
		add_action( 'rest_api_init', [ $this->rest_controller, 'register_routes' ] );
	}

	public function register_block( $args, $name ) {
		if ( self::FULL_BLOCK_NAME !== $name ) {
			return $args;
		}
		$translated = [
			'step1Title', 'donationButtonText', 'step2Title', 'shareText', 'shareTextShort',
			'whatsAppSmsCTA', 'telegramSmsCTA', 'threemaMessage', 'smsMessage',
			'signalMessage', 'emailText', 'emailSubject',
		];
		foreach ( $translated as $attribute ) {
			$args['attributes'][ $attribute ]['default'] = __(
				$args['attributes'][ $attribute ]['default'],
				'planet4-gpch-plugin-blocks'
			);
		}
		return $args;
	}

	public function dynamic_render_callback( $block_attributes, $content ) {
		$links = new ShareLinks( $block_attributes, $this->bitly_token );

		// Prepare parameters for template
		$params = array(
			'base_url'        => get_stylesheet_directory_uri() . '/src/blocks/p2p-share/',
			'attributes'      => $block_attributes,
			'whatsAppMessage' => $links->get_share_message( 'whatsapp' ),
			'whatsAppLink'    => $links->generate_whatsapp_share_link( $links->get_share_message( 'whatsapp' ) ),
			'telegramLink'    => ! empty( $block_attributes['shareLink']['url'] ) ? $links->generate_telegram_share_link( $links->get_shortened_link( $block_attributes['shareLink']['url'], 'telegram', true ), $links->get_share_message( 'telegram' ) ) : '',
			'smsMessage'      => $links->get_share_message( 'sms' ),
			'signalMessage'   => $links->get_share_message( 'signal' ),
			'threemaMessage'  => $links->get_share_message( 'threema' ),
			'threemaAppLink'  => $links->generate_threema_share_link( $links->get_share_message( 'threema' ) ),
		);

		// Output template
		return Timber::fetch( $this->template_file, $params );
	}

}
