import { __ } from '@wordpress/i18n';
import { TextControl, ToggleControl, SelectControl } from '@wordpress/components';
import {
	useBlockProps,
	RichText as BaseRichText,
	InspectorControls,
	// eslint-disable-next-line @wordpress/no-unsafe-wp-apis
	__experimentalLinkControl as LinkControl,
} from '@wordpress/block-editor';
import withCharacterCounter from './withCharacterCounter';
import Preview from './preview';
import ChannelSettings from './channel-settings';

const RichText = withCharacterCounter( BaseRichText );

export default function Edit( { attributes, isSelected, setAttributes } ) {
	const separatorStyle = {
		color: '#000',
		backgroundColor: '#dbebbe',
		margin: '1rem 0 .5rem 0',
		padding: '.2em .5em',
		fontSize: '1rem',
	};

	const editElementStyle = {
		margin: '.5rem 0 .5rem 0',
		padding: '0 .5rem',
	};

	const textboxStyle = {
		border: 'solid 1px #666',
		marginBottom: '.5em',
		margin: '.5rem',
		padding: '0 .5rem',
	};

	const descriptionStyle = {
		fontStyle: 'italic',
		margin: '1rem 0 .5rem 0',
		padding: '0 .5rem',
	};

	const blockProps = useBlockProps();

	return (
		<div { ...blockProps }>
			{ ! isSelected ? (
				<Preview attributes={ attributes } />
			) : (
				<div>
					<InspectorControls key="setting">
						<div id="gpch-blocks-p2p-controls">
							<fieldset>
								<legend className="blocks-base-control__label">{ __( 'UTM Tags', 'planet4-gpch-plugin-blocks' ) }</legend>
								<TextControl
									label={ __( 'UTM Medium', 'planet4-gpch-plugin-blocks' ) }
									value={ attributes.utmMedium }
									onChange={ val =>
										setAttributes( {
											utmMedium: val,
										} )
									}
								/>
								<TextControl
									label={ __( 'UTM Campaign', 'planet4-gpch-plugin-blocks' ) }
									value={ attributes.utmCampaign }
									onChange={ val =>
										setAttributes( {
											utmCampaign: val,
										} )
									}
								/>
								<p>
									<i>{ __( 'utm_source will be added automatically depending on the channel.', 'planet4-gpch-plugin-blocks' ) }</i>
								</p>
							</fieldset>
						</div>
					</InspectorControls>

					<h3 style={ separatorStyle }>{ __( 'Step 1', 'planet4-gpch-plugin-blocks' ) }</h3>
					<RichText
						style={ editElementStyle }
						tagName={ 'h4' }
						value={ attributes.step1Title }
						allowedFormats={ [] }
						onChange={ val => setAttributes( { step1Title: val } ) }
					/>

					<ToggleControl
						label="Show donation button"
						checked={ attributes.showDonation }
						onChange={ val => setAttributes( { showDonation: val } ) }
					/>

					{ attributes.showDonation ? (
						<TextControl
							label="Donation Button Text"
							value={ attributes.donationButtonText }
							onChange={ val => setAttributes( { donationButtonText: val } ) }
							//cassName: props.checkToggle ? ('dev-sidebar-keywords-show') : ('dev-sidebar-keywords-hide'),
						/>
					) : null }

					{ attributes.showDonation ? (
						<SelectControl
							label="Donation Button Behavior"
							value={ attributes.donationButtonBehavior }
							options={ [
								{ label: 'Scroll to donation form', value: 'scroll-to-form' },
								{ label: 'Scroll to custom HTML anchor', value: 'scroll-to-anchor' },
							] }
							onChange={ val => setAttributes( { donationButtonBehavior: val } ) }
						/>
					) : null }

					{ attributes.showDonation && attributes.donationButtonBehavior === 'scroll-to-anchor' ? (
						<TextControl
							label="Donation Anchor"
							help="The HTML anchor the donate button will be linked to (without #)."
							value={ attributes.donationAnchor }
							onChange={ val => setAttributes( { donationAnchor: val } ) }
						/>
					) : null }

					<h3 style={ separatorStyle }>{ __( 'Step 2', 'planet4-gpch-plugin-blocks' ) }</h3>
					<RichText
						style={ editElementStyle }
						tagName={ 'h4' }
						value={ attributes.step2Title }
						allowedFormats={ [] }
						onChange={ val => setAttributes( { step2Title: val } ) }
					/>
					<h3 style={ separatorStyle }>{ __( 'Share text/links', 'planet4-gpch-plugin-blocks' ) }</h3>
					<p style={ descriptionStyle }>
						{ __( 'Share text for all channels. The link will be shortened and added to the end of the text:', 'planet4-gpch-plugin-blocks' ) }
					</p>
					<RichText
						value={ attributes.shareText }
						placeholder={ __( 'THE SHARE TEXT FOR ALL CHANNELS', 'planet4-gpch-plugin-blocks' ) }
						allowedFormats={ [] }
						onChange={ val =>
							setAttributes( {
								shareText: val,
							} )
						}
						style={ textboxStyle }
					/>
					<p style={ descriptionStyle }>
						{ __(
							'Short version (max. 178 characters) of the share text when sent by SMS. The link will be shortened and added to the end of the text:',
							'planet4-gpch-plugin-blocks'
						) }
					</p>
					<RichText
						value={ attributes.shareTextShort }
						placeholder={ __( 'THE SHARE TEXT FOR ALL CHANNELS (when sent by SMS)', 'planet4-gpch-plugin-blocks' ) }
						allowedFormats={ [] }
						onChange={ val =>
							setAttributes( {
								shareTextShort: val,
							} )
						}
						style={ textboxStyle }
						characterLimit={ 178 }
					/>
					<p style={ descriptionStyle }>{ __( 'Share link (unshortened and without UTM tags)', 'planet4-gpch-plugin-blocks' ) }</p>
					<LinkControl
						value={ attributes.shareLink }
						onChange={ val =>
							setAttributes( {
								shareLink: val,
							} )
						}
						settings={ [] }
						showSuggestions={ true }
						style={ editElementStyle }
					></LinkControl>
					<ChannelSettings { ...{ attributes, setAttributes, separatorStyle, descriptionStyle, textboxStyle } } />
				</div>
			) }
		</div>
	);
}
