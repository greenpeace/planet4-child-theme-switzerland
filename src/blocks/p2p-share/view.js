import { parsePhoneNumber } from 'libphonenumber-js/mobile';
import apiFetch from '@wordpress/api-fetch';
import { __ } from '@wordpress/i18n';

/* global gpchP2PShare */

function initializeP2PShare( p2pShareElement ) {
	const p2pStepElements = p2pShareElement.querySelectorAll( ':scope .p2p-share-step' );

	// Hide form steps
	p2pStepElements.forEach( item => {
		item.classList.add( 'hidden' );
	} );
	p2pShareElement.querySelector( '.p2p-share-step-1' ).classList.remove( 'hidden' );

	// Resize parent element currently shown step height
	function setParentHeight( upsizeOnly = false ) {
		let maxHeight = 0;
		const currentHeight = p2pShareElement.offsetHeight;

		p2pStepElements.forEach( item => {
			if ( ! item.classList.contains( 'hidden' ) && item.offsetHeight > maxHeight ) {
				maxHeight = item.offsetHeight;
			}
		} );

		if ( ! upsizeOnly || maxHeight > currentHeight ) {
			p2pShareElement.style.minHeight = maxHeight + 'px';
		}
	}

	window.addEventListener( 'resize', () => setParentHeight() );
	if ( document.readyState === 'complete' ) {
		setParentHeight();
	} else {
		window.addEventListener( 'load', () => setParentHeight(), { once: true } );
	}

	// Next step button clicks
	const stepButtons = p2pShareElement.querySelectorAll( ':scope .buttons.next-step button:not(.donate)' );

	stepButtons.forEach( item => {
		item.addEventListener( 'click', event => {
			const nextElementSelector = event.currentTarget.getAttribute( 'data-next-element' );

			if ( nextElementSelector !== null ) {
				const elementToShow = p2pShareElement.querySelector( nextElementSelector );

				event.currentTarget.closest( '.p2p-share-step' ).classList.add( 'hidden', 'prev' );
				elementToShow.style.visibility = 'visible';
				elementToShow.classList.remove( 'hidden' );
			}

			setParentHeight( true );
		} );
	} );

	// Donate Button event
	const donateButton = p2pShareElement.querySelector( ':scope .buttons.next-step button.donate' );

	if ( donateButton !== null ) {
		donateButton.addEventListener( 'click', event => {
			if ( event.currentTarget.dataset.buttonBehavior === 'scroll-to-form' || event.currentTarget.dataset.buttonBehavior === '' ) {
				const element = document.querySelector( '.rnw-widget-container' );

				element.scrollIntoView( { behavior: 'smooth', block: 'start', inline: 'nearest' } );
			} else if ( event.currentTarget.dataset.buttonBehavior === 'scroll-to-anchor' ) {
				const donateAnchor = event.currentTarget.dataset.donateAnchor;
				if ( donateAnchor !== '' ) {
					// Set a random string first in case the anchor is already set
					window.location.hash = '#randomstring';
					window.location.hash = '#' + donateAnchor;
				}
			}
		} );
	}

	// Action button events
	const nextButtons = p2pShareElement.querySelectorAll( ':scope .controls .next' );

	nextButtons.forEach( item => {
		item.addEventListener( 'click', event => {
			event.preventDefault();

			const fieldToValidate = event.currentTarget.getAttribute( 'data-next-step-field' );

			const selectedField = p2pShareElement.querySelector( 'input[name="' + fieldToValidate + '"]:checked' );
			if ( ! selectedField ) {
				return;
			}
			const nextElementSelector = selectedField.getAttribute( 'data-next-element' );
			const elementToShow = p2pShareElement.querySelector( nextElementSelector );

			event.currentTarget.closest( '.p2p-share-step' ).classList.add( 'hidden', 'prev' );
			elementToShow.style.visibility = 'visible';
			elementToShow.classList.remove( 'hidden' );
		} );
	} );

	// Back button events
	const backButtons = p2pShareElement.querySelectorAll( ':scope .controls .previous' );

	backButtons.forEach( item => {
		item.addEventListener( 'click', event => {
			event.preventDefault();

			const previousElementSelector = event.currentTarget.getAttribute( 'data-previous-element' );

			const prevStep = p2pShareElement.querySelectorAll( ':scope ' + previousElementSelector );

			event.currentTarget.closest( '.p2p-share-step' ).classList.add( 'hidden' );
			prevStep[ 0 ].classList.remove( 'hidden', 'prev' );
		} );
	} );

	// Copy to clipboard buttons
	const clipboardButtons = p2pShareElement.querySelectorAll( ':scope .controls .copy-to-clipboard' );

	clipboardButtons.forEach( item => {
		item.addEventListener( 'click', event => {
			event.preventDefault();

			const textField = p2pShareElement.querySelector( `[id="${ event.currentTarget.dataset.copyField }"]` );

			let apiPermissionGranted = false;
			let success = false;

			// Check Clipboard API permissions
			navigator.permissions.query( { name: 'clipboard-write' } ).then( result => {
				if ( result.state === 'granted' || result.state === 'prompt' ) {
					apiPermissionGranted = true;
				}
			} );

			// If the clipboard API is not available, try the deprecated execCommand method
			if ( navigator.clipboard === undefined || apiPermissionGranted === false ) {
				textField.select();
				success = document.execCommand( 'copy' );
			} else {
				navigator.clipboard.writeText( textField.value ).then(
					() => {
						success = true;
					},
					() => {
						success = false;
					}
				);
			}

			if ( success !== false ) {
				event.currentTarget.innerText = '👍 ' + __( 'Copied!', 'planet4-gpch-plugin-blocks' );
				event.currentTarget.classList.remove( 'primary' );
			}
		} );
	} );

	// Send by SMS
	const smsButtons = p2pShareElement.querySelectorAll( ':scope .controls .send-sms' );

	smsButtons.forEach( item => {
		item.addEventListener( 'click', event => {
			event.preventDefault();

			const sendButton = event.currentTarget;

			// Disable button
			sendButton.disabled = true;

			const defaultStateElements = sendButton.querySelectorAll( ':scope .state-default' );
			const progressStateElements = sendButton.querySelectorAll( ':scope .state-progress' );
			// Kept here for better readability
			// eslint-disable-next-line @wordpress/no-unused-vars-before-return
			const doneStateElements = sendButton.querySelectorAll( ':scope .state-done' );

			defaultStateElements.forEach( item2 => {
				item2.classList.add( 'hidden' );
			} );
			progressStateElements.forEach( item2 => {
				item2.classList.remove( 'hidden' );
			} );

			const channel = sendButton.dataset.channel;
			const numberField = p2pShareElement.querySelector( `[id="${ sendButton.dataset.mobileNumberField }"]` );
			const statusElement = sendButton.closest( '.option' ).querySelector( ':scope .status' );

			let phoneNumber;

			try {
				phoneNumber = parsePhoneNumber( numberField.value, 'CH' );

				if ( phoneNumber === undefined || ! phoneNumber.isValid() ) {
					throw 'Invalid phone number.';
				}
			} catch {
				statusElement.classList.remove( 'hidden', 'success' );
				statusElement.classList.add( 'error' );
				statusElement.innerText = __( 'Please use a valid Swiss mobile number.', 'planet4-gpch-plugin-blocks' );

				// Reenable button
				sendButton.disabled = false;

				// Change button state
				progressStateElements.forEach( item2 => {
					item2.classList.add( 'hidden' );
				} );
				defaultStateElements.forEach( item2 => {
					item2.classList.remove( 'hidden' );
				} );

				return;
			}

			// Hide error message
			statusElement.classList.add( 'hidden' );

			// Send SMS
			apiFetch.use( apiFetch.createNonceMiddleware( gpchP2PShare.restNonce ) );
			apiFetch( {
				url: gpchP2PShare.restURL + 'gpch-p2p/v1/sendSMS',
				method: 'POST',
				data: {
					phone: phoneNumber.number,
					channel,
					postId: gpchP2PShare.postID,
				},
			} ).then(
				result => {
					if ( result.status === 'success' ) {
						statusElement.innerText = __( 'Your message was sent. Check your phone!', 'planet4-gpch-plugin-blocks' );
						statusElement.classList.remove( 'hidden', 'error' );
						statusElement.classList.add( 'success' );

						// Change button state
						progressStateElements.forEach( item2 => {
							item2.classList.add( 'hidden' );
						} );
						doneStateElements.forEach( item2 => {
							item2.classList.remove( 'hidden' );
						} );

						setParentHeight( true );
					} else if ( result.status === 'error' ) {
						statusElement.innerText = result.data.msg;
						statusElement.classList.remove( 'hidden', 'success' );
						statusElement.classList.add( 'error' );

						// Reenable button
						sendButton.disabled = false;

						// Change button state
						progressStateElements.forEach( item2 => {
							item2.classList.add( 'hidden' );
						} );
						defaultStateElements.forEach( item2 => {
							item2.classList.remove( 'hidden' );
						} );

						setParentHeight( true );
					}
				},
				() => {
					statusElement.innerText = __( 'Application error. Please try again later.', 'planet4-gpch-plugin-blocks' );
					statusElement.classList.remove( 'hidden', 'success' );
					statusElement.classList.add( 'error' );

					// Reenable button
					sendButton.disabled = false;

					// Change button state
					progressStateElements.forEach( item2 => {
						item2.classList.add( 'hidden' );
					} );
					defaultStateElements.forEach( item2 => {
						item2.classList.remove( 'hidden' );
					} );

					setParentHeight( true );
				}
			);
		} );
	} );
	// Listen to enter key press in sms fields
	const smsInputFields = p2pShareElement.querySelectorAll( ':scope .phone-number-field' );

	smsInputFields.forEach( item => {
		item.addEventListener( 'keyup', function ( event ) {
			event.preventDefault();

			// Enter key
			if ( event.keyCode === 13 ) {
				item.parentNode.querySelector( ':scope button.send-sms' ).click();
			}
		} );
	} );

	// Listen to enter key press in email fields
	const emailInputFields = p2pShareElement.querySelectorAll( ':scope .email-field' );

	emailInputFields.forEach( item => {
		item.addEventListener( 'keyup', function ( event ) {
			event.preventDefault();

			// Enter key
			if ( event.keyCode === 13 ) {
				item.parentNode.querySelector( ':scope button.send-email' ).click();
			}
		} );
	} );

	// Send by email
	const emailButtons = p2pShareElement.querySelectorAll( ':scope .controls .send-email' );

	emailButtons.forEach( item => {
		item.addEventListener( 'click', event => {
			event.preventDefault();

			const sendButton = event.currentTarget;

			// Disable button
			sendButton.disabled = true;

			const defaultStateElements = sendButton.querySelectorAll( ':scope .state-default' );
			const progressStateElements = sendButton.querySelectorAll( ':scope .state-progress' );
			// Kept here for better readability

			const doneStateElements = sendButton.querySelectorAll( ':scope .state-done' );

			defaultStateElements.forEach( item2 => {
				item2.classList.add( 'hidden' );
			} );
			progressStateElements.forEach( item2 => {
				item2.classList.remove( 'hidden' );
			} );

			const channel = sendButton.dataset.channel;
			const emailField = p2pShareElement.querySelector( `[id="${ sendButton.dataset.emailField }"]` );
			const statusElement = sendButton.closest( '.option' ).querySelector( ':scope .status' );

			const emailAddress = emailField.value;

			// Hide error message
			statusElement.classList.add( 'hidden' );

			// Send Email
			apiFetch.use( apiFetch.createNonceMiddleware( gpchP2PShare.restNonce ) );
			apiFetch( {
				url: gpchP2PShare.restURL + 'gpch-p2p/v1/sendEmail',
				method: 'POST',
				data: {
					email: emailAddress,
					channel,
					postId: gpchP2PShare.postID,
				},
			} ).then(
				result => {
					if ( result.status === 'success' ) {
						statusElement.innerText = __( 'Your message was sent. Check your email!', 'planet4-gpch-plugin-blocks' );
						statusElement.classList.remove( 'hidden', 'error' );
						statusElement.classList.add( 'success' );

						// Change button state
						progressStateElements.forEach( item2 => {
							item2.classList.add( 'hidden' );
						} );
						doneStateElements.forEach( item2 => {
							item2.classList.remove( 'hidden' );
						} );

						setParentHeight( true );
					} else if ( result.status === 'error' ) {
						statusElement.innerText = result.data.msg;
						statusElement.classList.remove( 'hidden', 'success' );
						statusElement.classList.add( 'error' );

						// Reenable button
						sendButton.disabled = false;

						// Change button state
						progressStateElements.forEach( item2 => {
							item2.classList.add( 'hidden' );
						} );
						defaultStateElements.forEach( item2 => {
							item2.classList.remove( 'hidden' );
						} );

						setParentHeight( true );
					}
				},
				() => {
					statusElement.innerText = __( 'Application error. Please try again later.', 'planet4-gpch-plugin-blocks' );
					statusElement.classList.remove( 'hidden', 'success' );
					statusElement.classList.add( 'error' );

					// Reenable button
					sendButton.disabled = false;

					// Change button state
					progressStateElements.forEach( item2 => {
						item2.classList.add( 'hidden' );
					} );
					defaultStateElements.forEach( item2 => {
						item2.classList.remove( 'hidden' );
					} );

					setParentHeight( true );
				}
			);
		} );
	} );
}

const p2pShareElement = document.querySelector( '.wp-block-planet4-child-theme-switzerland-p2p-share' );
if ( p2pShareElement ) {
	initializeP2PShare( p2pShareElement );
}
