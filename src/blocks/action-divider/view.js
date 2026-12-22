document.addEventListener( 'DOMContentLoaded', function () {
	const yesButtons = document.querySelectorAll( '.action-divider .action-divider-question-button-yes' );
	const noButtons = document.querySelectorAll( '.action-divider .action-divider-question-button-no' );

	yesButtons.forEach( yesButton => {
		yesButton.addEventListener( 'click', () => {
			const block = yesButton.closest( '.action-divider' );
			block.querySelector( '.action-divider-question-wrapper' ).style.maxHeight = 0;
			block.querySelector( '.action-divider-step2-yes' ).style.maxHeight = '400px';
			block.querySelector( '.action-divider-step2-yes' ).style.display = 'block';
		} );
	} );

	noButtons.forEach( noButton => {
		noButton.addEventListener( 'click', () => {
			const block = noButton.closest( '.action-divider' );
			block.querySelector( '.action-divider-question-wrapper' ).style.maxHeight = 0;
			block.querySelector( '.action-divider-step2-no' ).style.maxHeight = '1000px';
			block.querySelector( '.action-divider-step2-no' ).style.display = 'block';
		} );
	} );
} );
