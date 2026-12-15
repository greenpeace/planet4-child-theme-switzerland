document.addEventListener( 'DOMContentLoaded', () => {
	const placements = document.getElementById( 'gpch-cta-placements' );
	const template = document.getElementById( 'gpch-cta-placement-template' );
	const addButton = document.getElementById( 'gpch-cta-add' );
	if ( ! placements || ! template || ! addButton ) {
		return;
	}

	let nextIndex = placements.querySelectorAll( '.gpch-cta-placement' ).length;
	const updateChoices = () => {
		const selects = Array.from( placements.querySelectorAll( 'select' ) );
		const selected = selects.map( select => select.value ).filter( Boolean );
		selects.forEach( select => {
			Array.from( select.options ).forEach( option => {
				option.disabled = !! option.value && option.value !== select.value && selected.includes( option.value );
			} );
		} );
	};
	addButton.addEventListener( 'click', () => {
		const row = template.content.cloneNode( true );
		row.querySelectorAll( '[data-field]' ).forEach( field => {
			field.name = `gpch_cta_placements[${ nextIndex }][${ field.dataset.field }]`;
		} );
		nextIndex += 1;
		placements.appendChild( row );
		updateChoices();
	} );
	placements.addEventListener( 'change', updateChoices );
	placements.addEventListener( 'click', event => {
		const button = event.target.closest( '.gpch-cta-remove' );
		if ( button ) {
			button.closest( '.gpch-cta-placement' ).remove();
			updateChoices();
		}
	} );
	updateChoices();
} );
