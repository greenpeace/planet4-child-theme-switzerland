import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, TextareaControl, TextControl, ToggleControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import './style.scss';

function Edit( { attributes, setAttributes } ) {
	const updateNumber = key => value => setAttributes( { [ key ]: value === '' ? 0 : Number( value ) } );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Form Progress settings', 'planet4-child-theme-switzerland' ) }>
					<p>{ __( 'Available variables:', 'planet4-child-theme-switzerland' ) }</p>
					<code>%completed%, %target%, %remaining%</code>
					<TextareaControl
						label={ __( 'Text', 'planet4-child-theme-switzerland' ) }
						help={ __( 'Use two percent signs for a literal percent sign.', 'planet4-child-theme-switzerland' ) }
						value={ attributes.text }
						onChange={ text => setAttributes( { text } ) }
					/>
					<TextControl
						label={ __( 'Goal', 'planet4-child-theme-switzerland' ) }
						type="number"
						value={ attributes.goal }
						onChange={ updateNumber( 'goal' ) }
					/>
					<TextControl
						label={ __( 'Additional number', 'planet4-child-theme-switzerland' ) }
						type="number"
						value={ attributes.additionalNumber }
						onChange={ updateNumber( 'additionalNumber' ) }
					/>
					<ToggleControl
						label={ __( 'Count Gravity Forms entries', 'planet4-child-theme-switzerland' ) }
						checked={ attributes.useFormCounter }
						onChange={ useFormCounter => setAttributes( { useFormCounter } ) }
					/>
					{ attributes.useFormCounter && (
						<TextControl
							label={ __( 'Form IDs', 'planet4-child-theme-switzerland' ) }
							help={ __( 'Separate multiple form IDs with commas.', 'planet4-child-theme-switzerland' ) }
							value={ attributes.formIds }
							onChange={ formIds => setAttributes( { formIds } ) }
						/>
					) }
					<ToggleControl
						label={ __( 'Use global counter', 'planet4-child-theme-switzerland' ) }
						checked={ attributes.useGlobalCounter }
						onChange={ useGlobalCounter => setAttributes( { useGlobalCounter } ) }
					/>
					{ attributes.useGlobalCounter && (
						<>
							<TextControl
								label={ __( 'Global counter URL', 'planet4-child-theme-switzerland' ) }
								type="url"
								value={ attributes.globalCounterUrl }
								onChange={ globalCounterUrl => setAttributes( { globalCounterUrl } ) }
							/>
							<TextControl
								label={ __( 'Global counter JSON key', 'planet4-child-theme-switzerland' ) }
								value={ attributes.globalCounterKey }
								onChange={ globalCounterKey => setAttributes( { globalCounterKey } ) }
							/>
						</>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<ServerSideRender block={ metadata.name } attributes={ attributes } />
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
