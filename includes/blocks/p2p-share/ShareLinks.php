<?php

namespace Greenpeace\Planet4ChildSwitzerland\P2PShare;

use PHPLicengine\Api\Api;
use PHPLicengine\Service\Bitlink;

class ShareLinks {
	private $attributes;
	private $bitly_token;

	public function __construct( $attributes, $bitly_token ) {
		$this->attributes = $attributes;
		$this->bitly_token = $bitly_token;
	}

	public function get_share_message( $channel, $shortVersion = false, $postID = false ) {
		if ( $shortVersion ) {
			$text = $this->attributes['shareTextShort'];
		} else {
			$text = $this->attributes['shareText'];
		}

		if ( ! empty( $this->attributes['shareLink']['url'] ) ) {
			$link = $this->get_shortened_link( $this->attributes['shareLink']['url'], $channel, true, $postID );
		} else {
			$link = '';
		}

		return $text . ' ' . $link;
	}

	/**
	 * Generates a share link for WhatsApp
	 *
	 * @param $text
	 *
	 * @return string
	 */
	public function generate_whatsapp_share_link( $text ) {
		// See https://faq.whatsapp.com/general/chats/how-to-use-click-to-chat
		return 'https://wa.me/?text=' . urlencode( $text );
	}

	/**
	 * Generates a share link for Threema
	 *
	 * @param $text
	 *
	 * @return string
	 */
	public function generate_threema_share_link( $text ) {
		return 'threema://compose?text=' . urlencode( $text );
	}


	/**
	 * Generates a share link for Telegram
	 *
	 * @param $text
	 *
	 * @return string
	 */
	public function generate_telegram_share_link( $url, $text ) {
		return 'https://t.me/share/url?url=' . rawurlencode( $this->get_shortened_link( $url, 'telegram', false ) ) . '&text=' . rawurlencode( $text );
	}

	/**
	 * Adds UTM parameters to a link
	 *
	 * @param $url
	 * @param $channel
	 *
	 * @return string
	 */
	public function create_utm_link( $url, $channel ) {
		$parameters = [
			'utm_medium'   => $this->attributes['utmMedium'],
			'utm_campaign' => ( isset( $this->attributes['utmCampaign'] ) ) ? $this->attributes['utmCampaign'] : 'GreenpeaceWebsite',
			'utm_source'   => $channel,
		];

		return $url . "?" . http_build_query( $parameters );
	}

	/**
	 * Getter for shortened links. Checks page meta for already generated shortlinks, otherwise shortens link.
	 *
	 * @param $url
	 * @param $channel
	 * @param $postID
	 * @param bool $use_utm_tags
	 *
	 * @return mixed
	 * @throws \Exception
	 */
	public function get_shortened_link( $url, $channel, $use_utm_tags = true, $postID = false ) {
		if ( $use_utm_tags ) {
			$url = $this->create_utm_link( $url, $channel );
		}

		if ($postID === false) {
			$postID = get_the_ID();
		}

		$meta_key = 'gpch_p2p_shortlink_' . md5( $url . $channel . $postID );

		$link = get_post_meta( $postID, $meta_key, true );

		if ( empty( $link ) || $link === false ) {
			$link = $this->shorten_link( $url );

			update_post_meta( $postID, $meta_key, $link );

			return $link;
		} else {
			return $link;
		}
	}


	/**
	 * Uses Bitly to shorten links
	 *
	 * @param $link
	 *
	 * @return mixed
	 */
	public function shorten_link( $link ) {
		try {
			$api     = new Api( $this->bitly_token );
			$bitlink = new Bitlink( $api );
			$result  = $bitlink->createBitlink( [ 'long_url' => $link ] );

			if ( $api->isCurlError() ) {
				print( $api->getCurlErrno() . ': ' . $api->getCurlError() );
			} else {
				// if Bitly response contains error message.
				if ( $result->isError() ) {
					throw new \Exception( $result->getResponse() . ': ' . $result->getDescription() );
				} else {
					// if Bitly response is 200 or 201
					if ( $result->isSuccess() ) {
						$response = $result->getResponseArray();

						return $response['link'];
					} else {
						throw new \Exception( $result->getResponse() );
					}
				}
			}
		} catch ( \Exception $e ) {
			if (function_exists('\Sentry\captureException')) {
				\Sentry\captureException( $e );
			}

			return $link;
		}
	}
}
