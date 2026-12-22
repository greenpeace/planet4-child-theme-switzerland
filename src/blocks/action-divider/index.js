import { registerBlockType } from '@wordpress/blocks';
import {
	InspectorControls,
	RichText,
	useBlockProps,
	// eslint-disable-next-line @wordpress/no-unsafe-wp-apis
	__experimentalLinkControl as LinkControl,
} from '@wordpress/block-editor';
import { PanelBody, TextControl, ToggleControl } from '@wordpress/components';
import { useMemo } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import './style.scss';
import './editor.scss';

const escapeText = text => ( text || '' ).replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' );
const plainText = html => {
	const element = document.createElement( 'div' );
	element.innerHTML = html;
	return element.textContent;
};

function Edit( { attributes, setAttributes, clientId, isSelected } ) {
	const { text, actionLink, icon, showQuestion, question, yesText, noText, negativeText, showFeedbackForm, formId } = attributes;
	const link = useMemo(
		() => ( {
			...actionLink,
			opensInNewTab: actionLink?.target === '_blank',
		} ),
		[ actionLink ]
	);
	const updateText = ( key, value ) => setAttributes( { [ key ]: plainText( value ) } );
	const updateLink = value => {
		const { opensInNewTab, ...rest } = value;
		let target = actionLink?.target || '_self';
		if ( opensInNewTab ) {
			target = '_blank';
		} else if ( target === '_blank' ) {
			target = '_self';
		}
		setAttributes( { actionLink: { ...rest, target } } );
	};

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Action Divider settings', 'planet4-child-theme-switzerland' ) }>
					<div className="action-divider-link-control">
						<p>{ __( 'Action link', 'planet4-child-theme-switzerland' ) }</p>
						<p>{ __( 'Search for an existing page or enter a URL.', 'planet4-child-theme-switzerland' ) }</p>
						<LinkControl
							key={ clientId }
							value={ link }
							onChange={ updateLink }
							onRemove={ () => setAttributes( { actionLink: {} } ) }
							searchInputPlaceholder={ __( 'Search pages or enter a URL', 'planet4-child-theme-switzerland' ) }
							hasTextControl
							showSuggestions
							showInitialSuggestions
						/>
					</div>
					<TextControl
						label={ __( 'Dashicon class', 'planet4-child-theme-switzerland' ) }
						help={ __( 'Use a Dashicons class, for example dashicons-heart, or no-icon for no icon.', 'planet4-child-theme-switzerland' ) }
						value={ icon }
						onChange={ value => setAttributes( { icon: value } ) }
					/>
					<ToggleControl
						label={ __( 'Ask a question before CTA', 'planet4-child-theme-switzerland' ) }
						checked={ showQuestion }
						onChange={ value => setAttributes( { showQuestion: value } ) }
					/>
					{ showQuestion && (
						<>
							<ToggleControl
								label={ __( 'Show Feedback Form', 'planet4-child-theme-switzerland' ) }
								checked={ showFeedbackForm }
								onChange={ value => setAttributes( { showFeedbackForm: value } ) }
							/>
							{ showFeedbackForm && (
								<TextControl
									label={ __( 'Gravity Forms ID', 'planet4-child-theme-switzerland' ) }
									type="number"
									min="1"
									max="9999999"
									value={ formId || '' }
									onChange={ value => setAttributes( { formId: value ? Number( value ) : 0 } ) }
								/>
							) }
						</>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps( { className: 'action-divider action-divider-editor' } ) }>
				{ showQuestion && (
					<div className="action-divider-question-wrapper">
						<RichText
							tagName="p"
							className="action-divider-question"
							aria-label={ __( 'CTA Question', 'planet4-child-theme-switzerland' ) }
							placeholder={ __( 'Add a question', 'planet4-child-theme-switzerland' ) }
							value={ escapeText( question ) }
							allowedFormats={ [] }
							disableLineBreaks
							onChange={ value => updateText( 'question', value ) }
						/>
						<div className="wp-block-buttons is-content-justification-center is-layout-flex wp-block-buttons-is-layout-flex">
							<div className="wp-block-button action-divider-question-button-yes">
								<RichText
									tagName="span"
									className="wp-block-button__link wp-element-button"
									aria-label={ __( 'Button "yes" text', 'planet4-child-theme-switzerland' ) }
									placeholder={ __( 'Yes', 'planet4-child-theme-switzerland' ) }
									value={ escapeText( yesText ) }
									allowedFormats={ [] }
									disableLineBreaks
									onChange={ value => updateText( 'yesText', value ) }
								/>
							</div>
							<div className="wp-block-button action-divider-question-button-no">
								<RichText
									tagName="span"
									className="wp-block-button__link wp-element-button"
									aria-label={ __( 'Button "no" text', 'planet4-child-theme-switzerland' ) }
									placeholder={ __( 'No', 'planet4-child-theme-switzerland' ) }
									value={ escapeText( noText ) }
									allowedFormats={ [] }
									disableLineBreaks
									onChange={ value => updateText( 'noText', value ) }
								/>
							</div>
						</div>
					</div>
				) }
				{ showQuestion && isSelected && <p className="action-divider-editor__label">{ __( 'After “yes”', 'planet4-child-theme-switzerland' ) }</p> }
				{ ( ! showQuestion || isSelected ) && (
					<div className={ showQuestion ? 'action-divider-step2 action-divider-step2-yes' : undefined }>
						<p className="action-divider-text">
							<span className={ `dashicons-before ${ icon }` } />{ ' ' }
							<RichText
								tagName="span"
								aria-label={ __( 'Text', 'planet4-child-theme-switzerland' ) }
								placeholder={ __( 'Add action text', 'planet4-child-theme-switzerland' ) }
								value={ escapeText( text ) }
								allowedFormats={ [] }
								disableLineBreaks
								onChange={ value => updateText( 'text', value ) }
							/>
						</p>
						<div className="wp-block-buttons is-content-justification-center is-layout-flex wp-block-buttons-is-layout-flex">
							<div className="wp-block-button is-style-cta">
								<RichText
									tagName="span"
									className="wp-block-button__link wp-element-button"
									aria-label={ __( 'Action link text', 'planet4-child-theme-switzerland' ) }
									placeholder={ __( 'Add link text', 'planet4-child-theme-switzerland' ) }
									value={ escapeText( actionLink?.title ) }
									allowedFormats={ [] }
									disableLineBreaks
									onChange={ value => setAttributes( { actionLink: { ...actionLink, title: plainText( value ) } } ) }
								/>
							</div>
						</div>
					</div>
				) }
				{ showQuestion && isSelected && (
					<>
						<p className="action-divider-editor__label">{ __( 'After “no”', 'planet4-child-theme-switzerland' ) }</p>
						<div className="action-divider-step2 action-divider-step2-no">
							<RichText
								tagName="div"
								className="action-divider-text action-divider-editor__negative-text"
								aria-label={ __( '"No" text', 'planet4-child-theme-switzerland' ) }
								placeholder={ __( 'Add text for the no response', 'planet4-child-theme-switzerland' ) }
								value={ negativeText }
								onChange={ value => setAttributes( { negativeText: value } ) }
							/>
							{ showFeedbackForm && (
								<p className="action-divider-editor__form">
									{ __( 'Feedback form', 'planet4-child-theme-switzerland' ) }
									{ formId ? ` #${ formId }` : '' }
								</p>
							) }
						</div>
					</>
				) }
			</div>
		</>
	);
}

registerBlockType( metadata, { edit: Edit, save: () => null } );
