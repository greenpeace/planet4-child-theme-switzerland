<?php

namespace Greenpeace\Planet4ChildSwitzerland\P2PShare;

class RestController {
	private $block_attributes = [];
	private $bitly_token;

	public function __construct( $bitly_token ) {
		$this->bitly_token = $bitly_token;
	}

	private function links() {
		return new ShareLinks( $this->block_attributes, $this->bitly_token );
	}

	public function register_routes() {
		register_rest_route( 'gpch-p2p/v1', '/sendSms', [
			'methods' => 'POST',
			'callback' => [ $this, 'restAPI_send_sms' ],
			'permission_callback' => '__return_true',
		] );
		register_rest_route( 'gpch-p2p/v1', '/sendEmail', [
			'methods' => 'POST',
			'callback' => [ $this, 'restAPI_send_email' ],
			'permission_callback' => '__return_true',
		] );
	}

	private function get_first_p2p_block_in_post( $post_id ) {
		$post = get_post( $post_id );
		if ( ! $post ) {
			return false;
		}
		return $this->find_first_p2p_block( parse_blocks( $post->post_content ) );
	}

	private function find_first_p2p_block( $blocks ) {
		foreach ( $blocks as $block ) {
			if ( in_array( $block['blockName'], [ P2PShareBlock::FULL_BLOCK_NAME, P2PShareBlock::LEGACY_BLOCK_NAME ], true ) ) {
				return $block;
			}
			$found = $this->find_first_p2p_block( $block['innerBlocks'] );
			if ( $found ) {
				return $found;
			}
		}
		return false;
	}

	/**
	 * Fill in defaults for attributes read directly from stored block content.
	 */
	protected function fill_in_default_atrributes() {
		$block = \WP_Block_Type_Registry::get_instance()->get_registered( P2PShareBlock::FULL_BLOCK_NAME );
		foreach ( $block->attributes as $name => $parameters ) {
			if ( array_key_exists( 'default', $parameters ) && ! isset( $this->block_attributes[ $name ] ) ) {
				$this->block_attributes[ $name ] = $parameters['default'];
			}
		}
	}

	public function restAPI_send_sms( $data ) {
		$channel = $data['channel'];

		$block = $this->get_first_p2p_block_in_post( $data['postId'] );
		if ( ! $block ) {
			return new \WP_Error( 'p2p_block_not_found', __( 'P2P Share block not found.', 'planet4-gpch-plugin-blocks' ), [ 'status' => 404 ] );
		}

		$this->block_attributes = $block['attrs'] ?? [];
		$this->fill_in_default_atrributes();

		try {
			if ( $channel == 'sms' || $channel == 'signal' || $channel == 'threema' ) { // Channels that need two separate SMS
				$relatedBlockAttributes = [
					'sms'     => 'smsMessage',
					'signal'  => 'signalMessage',
					'threema' => 'threemaMessage',
				];

				// Get messages
				if ( isset( $this->block_attributes[ $relatedBlockAttributes[ $channel ] ] ) && $this->block_attributes[ $relatedBlockAttributes[ $channel ] ] != null ) {
					$message_sms_1 = __( $this->block_attributes[ $relatedBlockAttributes[ $channel ] ], 'planet4-gpch-plugin-blocks' );
				}

				$message_sms_2 = $this->links()->get_share_message( $channel, true );

				if ( ! isset( $message_sms_1 ) || ! isset( $message_sms_2 ) ) {
					throw new \Exception( 'Text messages are not defined.' );
				}

				// Send first message
				$sms1   = new SmsClient();
				$result = $sms1->sendSMS( $data['phone'], $message_sms_1 );

				if ( $result['status'] == 'error' ) {
					throw new \Exception( $result['msg'] );
				}

				// Send second message
				$sms2   = new SmsClient();
				$result = $sms2->sendSMS( $data['phone'], $message_sms_2 );

				if ( $result['status'] == 'error' ) {
					throw new \Exception( $result['msg'] );
				}
			} elseif ( ( $channel == 'whatsapp' || $channel == 'telegram' ) ) { // Channels that get sent a CTA link in a single SMS
				$relatedBlockAttributes = [
					'whatsapp' => 'whatsAppSmsCTA',
					'telegram' => 'telegramSmsCTA',
				];

				// Get messages
				if ( isset( $this->block_attributes[ $relatedBlockAttributes[ $channel ] ] ) && $this->block_attributes[ $relatedBlockAttributes[ $channel ] ] != null ) {
					if ( $channel == 'whatsapp' ) {
						$share_link = $this->links()->generate_whatsapp_share_link( $this->links()->get_share_message( $channel, false, $data['postId'] ) );
					} elseif ( $channel == 'telegram' ) {
						$share_link = $this->links()->generate_telegram_share_link( $this->block_attributes['shareLink']['url'], $this->links()->get_share_message( $channel, false, $data['postId'] ) );
					}


					$share_link_shortened = $this->links()->get_shortened_link( $share_link, $channel, false, $data['postId'] );


					$message = __( $this->block_attributes[ $relatedBlockAttributes[ $channel ] ], 'planet4-gpch-plugin-blocks' ) . ' ' . $share_link_shortened;

					if ( ! isset( $message ) ) {
						throw new \Exception( 'Text message for ' . $channel . ' is not defined.' );
					}

					// Send SMS
					$sms    = new SmsClient();
					$result = $sms->sendSMS( $data['phone'], $message );

					if ( $result['status'] == 'error' ) {
						throw new \Exception( $result['msg'] );
					}
				}
			} else {
				throw new \Exception( 'Unknown channel.' );
			}
		} catch ( \Exception $e ) {
			if (function_exists('\Sentry\captureException')) {
				\Sentry\captureException( $e );
			}

			$response = array(
				'status' => 'error',
				'data'   => array(
					'msg' => $e->getMessage(),
				)
			);

			echo json_encode( $response );
			die;
		}

		$response = [ 'status' => 'success' ];

		echo json_encode( $response );
		die;
	}

	/**
	 * Rest API endpoint to send CTA email
	 *
	 * @param $data
	 */
	public function restAPI_send_email( $data ) {
		$block = $this->get_first_p2p_block_in_post( $data['postId'] );
		if ( ! $block ) {
			return new \WP_Error( 'p2p_block_not_found', __( 'P2P Share block not found.', 'planet4-gpch-plugin-blocks' ), [ 'status' => 404 ] );
		}

		$this->block_attributes = $block['attrs'] ?? [];
		$this->fill_in_default_atrributes();

		try {
			if ( isset( $this->block_attributes['emailText'] ) && $this->block_attributes['emailText'] != null ) {
				$email_text = $this->block_attributes['emailText'];

				// Replace <br> with \n
				$email_text = preg_replace('#<br\s*/?>#i', "\n", $email_text);
			}

			if ( isset( $this->block_attributes['emailSubject'] ) && $this->block_attributes['emailSubject'] != null ) {
				$email_subject = $this->block_attributes['emailSubject'];
			}

			if ( ! isset( $email_text ) || ! isset( $email_subject ) ) {
				throw new \Exception( 'Email text and/or subject is not defined' );
			}

			if ( ! filter_var( $data['email'], FILTER_VALIDATE_EMAIL ) ) {
				throw new \Exception( __( 'Invalid email address', 'planet4-gpch-plugin-blocks' ) );
			}

			// Replace CTA_LINK in email text
			if ( ! empty( $this->block_attributes['shareLink']['url'] ) ) {
				$cta_link = $this->links()->get_shortened_link( $this->block_attributes['shareLink']['url'], 'email', true, $data['postId'] );
			} else {
				$cta_link = '';
			}

			$email_text = str_replace( 'CTA_LINK', $cta_link, $email_text );

			$email_sender_name = _x(
				'Greenpeace Switzerland',
				'P2P Block email sender name',
				'planet4-gpch-plugin-blocks'
			);

			$headers = [
				'From: "' . $email_sender_name . '" <noreply@greenpeace.ch>' ,
			];

			// Send email
			$result = wp_mail( $data['email'], $email_subject, $email_text, $headers );
			if ( $result === false ) {
				throw new \Exception( 'Email could not be sent.' );
			}
		} catch ( \Exception $e ) {
			if (function_exists('\Sentry\captureException')) {
				\Sentry\captureException( $e );
			}

			$response = array(
				'status' => 'error',
				'data'   => array(
					'msg' => $e->getMessage(),
				)
			);

			echo json_encode( $response );
			die;
		}

		$response = [ 'status' => 'success' ];

		echo json_encode( $response );
		die;
	}

}
