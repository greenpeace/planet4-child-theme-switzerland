import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { Button, ComboboxControl, Notice, PanelBody, SelectControl, Spinner } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useEffect, useState } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';
import { createChoicesCache } from './choices-cache';
import './style.scss';

const choicesCache = createChoicesCache( issueId => apiFetch( { path: `/gpch/v1/magazine-issues/${ issueId }/tiles` } ) );

function Edit( { attributes, setAttributes } ) {
	const { postId, type, size } = attributes;
	const issueId = useSelect( select => select( 'core/editor' ).getCurrentPostId(), [] );
	const [ snapshot, setSnapshot ] = useState( null );
	const [ filter, setFilter ] = useState( '' );

	useEffect( () => {
		if ( ! issueId ) {
			return;
		}
		const unsubscribe = choicesCache.subscribe( issueId, state => setSnapshot( { issueId, state } ) );
		setSnapshot( { issueId, state: choicesCache.getState( issueId ) } );
		choicesCache.load( issueId );
		return unsubscribe;
	}, [ issueId ] );

	const { choices, error, loading } = snapshot?.issueId === issueId ? snapshot.state : { choices: null, error: null, loading: false };
	const selected = choices && choices.find( item => item.id === postId && item.type === type );
	const options = ( choices || [] )
		.filter( item => item.type === type && item.title.toLocaleLowerCase().includes( filter.toLocaleLowerCase() ) )
		.map( item => ( {
			value: String( item.id ),
			label: item.title + ( item.status !== 'publish' ? ` (${ item.status })` : '' ),
		} ) );
	const blockProps = useBlockProps( { className: `magazine-tile-editor magazine-grid-item--${ size }` } );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Tile settings', 'planet4-child-theme-switzerland' ) }>
					<SelectControl
						label={ __( 'Content type', 'planet4-child-theme-switzerland' ) }
						value={ type }
						options={ [
							{ label: __( 'Article', 'planet4-child-theme-switzerland' ), value: 'article' },
							{ label: __( 'Call to Action', 'planet4-child-theme-switzerland' ), value: 'cta' },
						] }
						onChange={ value => {
							setFilter( '' );
							setAttributes( { type: value, postId: 0 } );
						} }
					/>
					<ComboboxControl
						label={
							type === 'cta'
								? __( 'Call to Action', 'planet4-child-theme-switzerland' )
								: __( 'Article assigned to this issue', 'planet4-child-theme-switzerland' )
						}
						value={ postId ? String( postId ) : '' }
						options={ options }
						onFilterValueChange={ setFilter }
						onChange={ value => setAttributes( { postId: value ? Number( value ) : 0 } ) }
					/>
					<Button variant="secondary" disabled={ ! issueId || loading } onClick={ () => choicesCache.load( issueId, true ) }>
						{ loading
							? __( 'Refreshing articles…', 'planet4-child-theme-switzerland' )
							: __( 'Refresh articles list', 'planet4-child-theme-switzerland' ) }
					</Button>
					<SelectControl
						label={ __( 'Grid size', 'planet4-child-theme-switzerland' ) }
						value={ size }
						options={ [
							{ label: '1x1', value: '1x1' },
							{ label: __( '1x2 (tall)', 'planet4-child-theme-switzerland' ), value: '1x2' },
							{ label: __( '2x2 (large)', 'planet4-child-theme-switzerland' ), value: '2x2' },
						] }
						onChange={ value => setAttributes( { size: value } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				{ error && (
					<Notice status="error" isDismissible={ false }>
						{ error.message || __( 'Could not load magazine tiles.', 'planet4-child-theme-switzerland' ) }
					</Notice>
				) }
				{ ! choices && ! error && <Spinner /> }
				{ choices && ! selected && (
					<div className="magazine-grid-item magazine-grid-item--cta">
						<span className="magazine-grid-item-title">
							{ postId
								? __( 'This selection is unavailable.', 'planet4-child-theme-switzerland' )
								: __( 'Select an article or Call to Action in the block settings.', 'planet4-child-theme-switzerland' ) }
						</span>
					</div>
				) }
				{ /* When changing preview markup, also check the frontend renderer in includes/blocks/magazine-tile.php. */ }
				{ selected && (
					<div
						className={ `magazine-grid-item${ type === 'cta' ? ' magazine-grid-item--cta' : '' }` }
						style={ selected.image ? { backgroundImage: `url("${ selected.image }")` } : undefined }
					>
						{ type === 'article' && (
							<span className="magazine-grid-item-sections">
								{ selected.sections.map( section => (
									<span className="magazine-grid-item-section" key={ section }>
										{ section }
									</span>
								) ) }
							</span>
						) }
						<span className="magazine-grid-item-title">{ selected.title }</span>
						{ type === 'cta' && <span className="magazine-grid-item-action">{ selected.action }</span> }
						{ type === 'article' && (
							<svg className="magazine-grid-item-arrow" viewBox="0 0 28 28" aria-hidden="true" focusable="false">
								<circle cx="14" cy="14" r="13" />
								<path d="M7 14h13m-5-5 5 5-5 5" />
							</svg>
						) }
					</div>
				) }
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
