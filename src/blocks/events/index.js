import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { Button, ComboboxControl, Notice, PanelBody, SelectControl, Spinner, TextControl, ToggleControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useEffect, useState } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import { __ } from '@wordpress/i18n';
import metadata from './block.json';

function fetchChoices( endpoint, query, onLimited ) {
	const path = `/wp/v2/${ endpoint }?${ query }`;
	if ( endpoint !== 'gpch_event' ) {
		return apiFetch( { path } );
	}
	return apiFetch( { path: `${ path }&context=edit&status=any` } ).catch( error => {
		const forbiddenStatus = error.code === 'rest_invalid_param' && error.data?.details?.status?.code === 'rest_forbidden_status';
		if ( ! forbiddenStatus && ! [ 'rest_forbidden_context', 'rest_forbidden_status' ].includes( error.code ) ) {
			throw error;
		}
		onLimited();
		return apiFetch( { path } );
	} );
}

function Selection( { label, endpoint, ids, onChange } ) {
	const [ search, setSearch ] = useState( '' );
	const [ choices, setChoices ] = useState( [] );
	const [ selected, setSelected ] = useState( [] );
	const [ error, setError ] = useState( null );
	const [ selectedError, setSelectedError ] = useState( null );
	const [ limited, setLimited ] = useState( false );
	const idsKey = ids.join( ',' );

	useEffect( () => {
		let active = true;
		const query = `per_page=100&search=${ encodeURIComponent( search ) }`;
		fetchChoices( endpoint, query, () => active && setLimited( true ) ).then(
			items => {
				if ( active ) {
					setChoices( items );
					setError( null );
				}
			},
			err => active && setError( err )
		);
		return () => {
			active = false;
		};
	}, [ endpoint, search ] );

	useEffect( () => {
		let active = true;
		if ( ! idsKey ) {
			setSelected( [] );
			return () => {
				active = false;
			};
		}
		fetchChoices( endpoint, `per_page=100&include=${ encodeURIComponent( idsKey ) }`, () => active && setLimited( true ) ).then(
			items => {
				if ( active ) {
					setSelected( items );
					setSelectedError( null );
				}
			},
			err => active && setSelectedError( err )
		);
		return () => {
			active = false;
		};
	}, [ endpoint, idsKey ] );

	const labelFor = item => item.name || item.title?.rendered || String( item.id );
	const options = choices
		.filter( item => ! ids.includes( item.id ) )
		.map( item => ( {
			value: String( item.id ),
			label: labelFor( item ).replace( /<[^>]*>/g, '' ),
		} ) );

	return (
		<div>
			<ComboboxControl
				label={ label }
				value=""
				options={ options }
				onFilterValueChange={ setSearch }
				onChange={ value => value && onChange( [ ...ids, Number( value ) ] ) }
			/>
			{ error && (
				<Notice status="error" isDismissible={ false }>
					{ error.message || __( 'Could not load choices.', 'planet4-child-theme-switzerland' ) }
				</Notice>
			) }
			{ selectedError && (
				<Notice status="error" isDismissible={ false }>
					{ selectedError.message || __( 'Could not load choices.', 'planet4-child-theme-switzerland' ) }
				</Notice>
			) }
			{ limited && (
				<Notice status="warning" isDismissible={ false }>
					{ __( 'Only published events are available because you cannot edit events.', 'planet4-child-theme-switzerland' ) }
				</Notice>
			) }
			<ul>
				{ ids.map( id => {
					const item = selected.find( entry => entry.id === id ) || choices.find( entry => entry.id === id );
					const name = item ? labelFor( item ).replace( /<[^>]*>/g, '' ) : `#${ id }`;
					return (
						<li key={ id }>
							{ name }{ ' ' }
							<Button variant="link" isDestructive onClick={ () => onChange( ids.filter( value => value !== id ) ) }>
								{ __( 'Remove', 'planet4-child-theme-switzerland' ) }
								<span className="screen-reader-text"> { name }</span>
							</Button>
						</li>
					);
				} ) }
			</ul>
		</div>
	);
}

function Edit( { attributes, setAttributes } ) {
	const { title, eventCount, display, order, tags, ignoreTags, selectPosts, noEventsText } = attributes;
	const postId = useSelect( select => select( 'core/editor' ).getCurrentPostId(), [] );
	const [ preview, setPreview ] = useState( null );
	const [ error, setError ] = useState( null );
	const [ countInput, setCountInput ] = useState( String( eventCount ) );
	const previewAttributes = JSON.stringify( attributes );

	useEffect( () => {
		setCountInput( String( eventCount ) );
	}, [ eventCount ] );

	useEffect( () => {
		let active = true;
		const timer = setTimeout( () => {
			apiFetch( {
				path: `/wp/v2/block-renderer/${ metadata.name }?context=edit&post_id=${ postId || 0 }`,
				method: 'POST',
				data: { attributes: JSON.parse( previewAttributes ) },
			} ).then(
				result => {
					if ( active ) {
						setPreview( result.rendered );
						setError( null );
					}
				},
				err => active && setError( err )
			);
		}, 300 );
		return () => {
			active = false;
			clearTimeout( timer );
		};
	}, [ postId, previewAttributes ] );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'GPCH Events', 'planet4-child-theme-switzerland' ) }>
					<TextControl
						label={ __( 'Title', 'planet4-child-theme-switzerland' ) }
						value={ title }
						onChange={ value => setAttributes( { title: value } ) }
					/>
					<TextControl
						type="number"
						min="1"
						step="1"
						label={ __( 'Number of events', 'planet4-child-theme-switzerland' ) }
						help={ __( 'The maximum number of events to display', 'planet4-child-theme-switzerland' ) }
						value={ countInput }
						onChange={ value => {
							setCountInput( value );
							const count = Number( value );
							if ( Number.isInteger( count ) && count >= 1 ) {
								setAttributes( { eventCount: count } );
							}
						} }
						onBlur={ () => setCountInput( String( eventCount ) ) }
					/>
					<SelectControl
						label={ __( 'Display', 'planet4-child-theme-switzerland' ) }
						value={ display }
						onChange={ value => setAttributes( { display: value } ) }
						options={ [
							{ label: __( 'Upcoming Events', 'planet4-child-theme-switzerland' ), value: 'upcoming' },
							{ label: __( 'Past Events', 'planet4-child-theme-switzerland' ), value: 'past' },
							{ label: __( 'All Events', 'planet4-child-theme-switzerland' ), value: 'all' },
						] }
					/>
					<SelectControl
						label={ __( 'Order', 'planet4-child-theme-switzerland' ) }
						value={ order }
						onChange={ value => setAttributes( { order: value } ) }
						options={ [
							{ label: __( 'Date Ascending', 'planet4-child-theme-switzerland' ), value: 'asc' },
							{ label: __( 'Date Descending', 'planet4-child-theme-switzerland' ), value: 'desc' },
						] }
					/>
					<ToggleControl
						label={ __( 'Ignore Tags', 'planet4-child-theme-switzerland' ) }
						help={ __( 'Ignore tags and show events of all tags', 'planet4-child-theme-switzerland' ) }
						checked={ ignoreTags }
						onChange={ value => setAttributes( { ignoreTags: value } ) }
					/>
					<Selection
						label={ __( 'Tags', 'planet4-child-theme-switzerland' ) }
						endpoint="tags"
						ids={ tags }
						onChange={ value => setAttributes( { tags: value } ) }
					/>
					<Selection
						label={ __( 'Select posts', 'planet4-child-theme-switzerland' ) }
						endpoint="gpch_event"
						ids={ selectPosts }
						onChange={ value => setAttributes( { selectPosts: value } ) }
					/>
					<p>{ __( 'Selected events are still filtered by date and tags.', 'planet4-child-theme-switzerland' ) }</p>
					<TextControl
						label={ __( 'No Events Text', 'planet4-child-theme-switzerland' ) }
						help={ __( 'This text will be shown when no events are available', 'planet4-child-theme-switzerland' ) }
						value={ noEventsText }
						onChange={ value => setAttributes( { noEventsText: value, noEventsTextIsPlain: true } ) }
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				{ error && (
					<Notice status="error" isDismissible={ false }>
						{ error.message || __( 'Could not render events.', 'planet4-child-theme-switzerland' ) }
					</Notice>
				) }
				{ preview === null && ! error && <Spinner /> }
				{ preview !== null && <div dangerouslySetInnerHTML={ { __html: preview } } /> }
			</div>
		</>
	);
}

registerBlockType( metadata.name, { edit: Edit, save: () => null } );
