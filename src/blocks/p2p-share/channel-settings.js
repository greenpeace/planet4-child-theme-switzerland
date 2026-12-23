import { __ } from '@wordpress/i18n';
import { RichText as BaseRichText } from '@wordpress/block-editor';
import withCharacterCounter from './withCharacterCounter';

const RichText = withCharacterCounter( BaseRichText );

export default function ChannelSettings( { attributes, setAttributes, separatorStyle, descriptionStyle, textboxStyle } ) {
	return (
		<>
			<h3 style={ separatorStyle }>WhatsApp Share</h3>
			<p style={ descriptionStyle }>
				{ __( 'WhatsApp SMS CTA (178 characters max, link to WhatsApp will be added at the end):', 'planet4-gpch-plugin-blocks' ) }
			</p>
			<RichText
				value={ attributes.whatsAppSmsCTA }
				placeholder={ __( 'THE TEXT TO SEND BY SMS', 'planet4-gpch-plugin-blocks' ) }
				allowedFormats={ [] }
				onChange={ val =>
					setAttributes( {
						whatsAppSmsCTA: val,
					} )
				}
				style={ textboxStyle }
				characterLimit={ 178 }
			/>
			<h3 style={ separatorStyle }>Email Share</h3>
			<p style={ descriptionStyle }>{ __( 'Email Subject:', 'planet4-gpch-plugin-blocks' ) }</p>
			<RichText
				value={ attributes.emailSubject }
				placeholder={ __( 'EMAIL SUBJECT', 'planet4-gpch-plugin-blocks' ) }
				allowedFormats={ [] }
				onChange={ val =>
					setAttributes( {
						emailSubject: val,
					} )
				}
				style={ textboxStyle }
			/>
			<p style={ descriptionStyle }>
				{ __( 'Email Text. Put CTA_LINK anywhere you would like to put a shortened link.', 'planet4-gpch-plugin-blocks' ) }
			</p>
			<RichText
				value={ attributes.emailText }
				placeholder={ __( 'EMAIL TEXT', 'planet4-gpch-plugin-blocks' ) }
				allowedFormats={ [] }
				onChange={ val =>
					setAttributes( {
						emailText: val,
					} )
				}
				style={ textboxStyle }
			/>
			<h3 style={ separatorStyle }>SMS Share</h3>
			<p style={ descriptionStyle }>{ __( 'First SMS, share CTA (178 characters max):', 'planet4-gpch-plugin-blocks' ) }</p>
			<RichText
				value={ attributes.smsMessage }
				placeholder={ __(
					'FOR EXAMPLE: Thank you for sharing with your friends. Please forward the following SMS text to them.',
					'planet4-gpch-plugin-blocks'
				) }
				allowedFormats={ [] }
				onChange={ val =>
					setAttributes( {
						smsMessage: val,
					} )
				}
				style={ textboxStyle }
				characterLimit={ 178 }
			/>
			<p style={ descriptionStyle }>{ __( 'A second SMS is sent with the share text and link.', 'planet4-gpch-plugin-blocks' ) }</p>
			<h3 style={ separatorStyle }>Signal Share</h3>
			<p style={ descriptionStyle }>{ __( 'First SMS, share CTA (178 characters max):', 'planet4-gpch-plugin-blocks' ) }</p>
			<RichText
				value={ attributes.signalMessage }
				placeholder={ __(
					'FOR EXAMPLE: Thank you for sharing with your friends. Please copy/paste the following text into Signal and send it to your friends.',
					'planet4-gpch-plugin-blocks'
				) }
				allowedFormats={ [] }
				onChange={ val =>
					setAttributes( {
						signalMessage: val,
					} )
				}
				style={ textboxStyle }
				characterLimit={ 178 }
			/>
			<p style={ descriptionStyle }>{ __( 'A second SMS is sent with the share text and link.', 'planet4-gpch-plugin-blocks' ) }</p>
			<h3 style={ separatorStyle }>Threema Share</h3>
			<p style={ descriptionStyle }>{ __( 'First SMS, share CTA (178 characters max):', 'planet4-gpch-plugin-blocks' ) }</p>
			<RichText
				value={ attributes.threemaMessage }
				placeholder={ __(
					'FOR EXAMPLE: Thank you for sharing with your friends. Please copy/paste the following text into Threema and send it to your friends.',
					'planet4-gpch-plugin-blocks'
				) }
				allowedFormats={ [] }
				onChange={ val =>
					setAttributes( {
						threemaMessage: val,
					} )
				}
				style={ textboxStyle }
				characterLimit={ 178 }
			/>
			<p style={ descriptionStyle }>{ __( 'A second SMS is sent with the share text and link.', 'planet4-gpch-plugin-blocks' ) }</p>
			<h3 style={ separatorStyle }>Telegram Share</h3>
			<p style={ descriptionStyle }>
				{ __( 'Telegram SMS CTA (178 characters max, link to Telegram will be added at the end):', 'planet4-gpch-plugin-blocks' ) }
			</p>
			<RichText
				value={ attributes.telegramSmsCTA }
				placeholder={ __( 'THE TEXT TO SEND BY SMS', 'planet4-gpch-plugin-blocks' ) }
				allowedFormats={ [] }
				onChange={ val =>
					setAttributes( {
						telegramSmsCTA: val,
					} )
				}
				style={ textboxStyle }
				characterLimit={ 178 }
			/>
		</>
	);
}
