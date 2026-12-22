import { Button, Dashicon, Dropdown, SearchControl } from '@wordpress/components';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import dashicons from './dashicons';

const noIcon = 'no-icon';
const iconName = icon => ( icon.startsWith( 'dashicons-' ) ? icon.slice( 'dashicons-'.length ) : icon );
const iconLabel = icon => iconName( icon ).replace( /-/g, ' ' );

export default function IconPicker( { value, onChange } ) {
	const [ search, setSearch ] = useState( '' );
	const [ focused, setFocused ] = useState( '' );
	const current = value || noIcon;
	const options = [ noIcon, ...dashicons.map( name => `dashicons-${ name }` ) ];
	if ( current !== noIcon && ! options.includes( current ) ) {
		options.unshift( current );
	}
	const labelFor = option => {
		if ( option === noIcon ) {
			return __( 'No icon', 'planet4-child-theme-switzerland' );
		}
		return dashicons.includes( iconName( option ) ) && option.startsWith( 'dashicons-' ) ? iconLabel( option ) : option;
	};
	const label = labelFor( current );
	const query = search.trim().toLowerCase().replace( /-/g, ' ' );
	const filtered = options.filter( option => {
		return `${ labelFor( option ) } ${ option }`.toLowerCase().replace( /-/g, ' ' ).includes( query );
	} );
	let focusable = filtered.includes( current ) ? current : filtered[ 0 ];
	if ( filtered.includes( focused ) ) {
		focusable = focused;
	}
	const moveFocus = event => {
		const grid = event.currentTarget.parentElement;
		const buttons = Array.from( grid.querySelectorAll( 'button' ) );
		const index = buttons.indexOf( event.currentTarget );
		if ( index < 0 ) {
			return;
		}
		const style = grid.ownerDocument.defaultView.getComputedStyle( grid );
		const columns = style.gridTemplateColumns.split( ' ' ).length;
		const rtl = style.direction === 'rtl';
		const offsets = { ArrowLeft: rtl ? 1 : -1, ArrowRight: rtl ? -1 : 1, ArrowUp: -columns, ArrowDown: columns };
		let next = index;
		if ( event.key === 'Home' ) {
			next = 0;
		} else if ( event.key === 'End' ) {
			next = buttons.length - 1;
		} else if ( offsets[ event.key ] !== undefined ) {
			next = Math.max( 0, Math.min( buttons.length - 1, index + offsets[ event.key ] ) );
		} else {
			return;
		}
		event.preventDefault();
		buttons[ next ].focus();
	};

	return (
		<div className="action-divider-icon-picker">
			<p className="components-base-control__label">{ __( 'Icon', 'planet4-child-theme-switzerland' ) }</p>
			<Dropdown
				contentClassName="action-divider-icon-picker__popover"
				popoverProps={ { placement: 'bottom-start' } }
				onClose={ () => setSearch( '' ) }
				renderToggle={ ( { isOpen, onToggle } ) => (
					<Button variant="secondary" className="action-divider-icon-picker__toggle" onClick={ onToggle } aria-expanded={ isOpen }>
						{ current !== noIcon && <Dashicon icon={ iconName( current ) } aria-hidden="true" /> }
						<span>{ label }</span>
					</Button>
				) }
				renderContent={ ( { onClose } ) => (
					<div className="action-divider-icon-picker__content">
						<SearchControl
							label={ __( 'Search icons', 'planet4-child-theme-switzerland' ) }
							placeholder={ __( 'Search icons', 'planet4-child-theme-switzerland' ) }
							value={ search }
							onChange={ setSearch }
						/>
						<p className="action-divider-icon-picker__help">{ __( 'Use arrow keys to browse icons.', 'planet4-child-theme-switzerland' ) }</p>
						{ filtered.length ? (
							<div
								className="action-divider-icon-picker__grid"
								role="group"
								aria-label={ __( 'Choose an icon', 'planet4-child-theme-switzerland' ) }
							>
								{ filtered.map( option => {
									const name = labelFor( option );
									return (
										<Button
											key={ option }
											className="action-divider-icon-picker__option"
											variant={ option === current ? 'primary' : 'tertiary' }
											aria-label={ name }
											aria-pressed={ option === current }
											title={ name }
											tabIndex={ option === focusable ? 0 : -1 }
											onFocus={ () => setFocused( option ) }
											onKeyDown={ moveFocus }
											onClick={ () => {
												onChange( option );
												onClose();
											} }
										>
											{ option === noIcon ? <span>{ name }</span> : <Dashicon icon={ iconName( option ) } aria-hidden="true" /> }
										</Button>
									);
								} ) }
							</div>
						) : (
							<p>{ __( 'No matching icons.', 'planet4-child-theme-switzerland' ) }</p>
						) }
					</div>
				) }
			/>
		</div>
	);
}
