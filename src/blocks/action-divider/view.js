document.addEventListener( 'DOMContentLoaded', function () {
	document.querySelectorAll( '.action-divider .action-divider-question-wrapper [role="button"]' ).forEach( button => {
		button.addEventListener( 'click', () => {
			const block = button.closest( '.action-divider' );
			const answer = button.closest( '.action-divider-question-button-yes' ) ? 'yes' : 'no';
			const response = block.querySelector( `.action-divider-step2-${ answer }` );
			response.classList.add( 'is-active' );
			block.classList.add( 'is-answered' );
			response.focus( { preventScroll: true } );
		} );
		button.addEventListener( 'keydown', event => {
			if ( event.key === 'Enter' || event.key === ' ' ) {
				event.preventDefault();
				button.click();
			}
		} );
	} );
} );
