/* global gpchP2PShare */

export default function Preview( { attributes } ) {
	return (
		<div className="wp-block-planet4-child-theme-switzerland-p2p-share">
			<div className="p2p-share-step p2p-share-step-1">
				<h2>{ attributes.step1Title }</h2>
				<div className="buttons next-step">
					<button type="button" data-ga-category="P2P Block" data-ga-action="Contacts" data-ga-label="1-5" data-next-element=".p2p-share-step-2">
						<img alt="" className="social-icon" src={ `${ gpchP2PShare.assetsUrl }assets/img/icon/people-1.svg` } /> 1 - 5 People
					</button>
					<button type="button" data-ga-category="P2P Block" data-ga-action="Contacts" data-ga-label="6-10" data-next-element=".p2p-share-step-2">
						<img alt="" className="social-icon" src={ `${ gpchP2PShare.assetsUrl }assets/img/icon/people-2.svg` } /> 6 - 10 People
					</button>
					<button type="button" data-ga-category="P2P Block" data-ga-action="Contacts" data-ga-label="10-20" data-next-element=".p2p-share-step-2">
						<img alt="" className="social-icon" src={ `${ gpchP2PShare.assetsUrl }assets/img/icon/people-2.svg` } /> 10 - 20 People
					</button>
					<button type="button" data-ga-category="P2P Block" data-ga-action="Contacts" data-ga-label="20+" data-next-element=".p2p-share-step-2">
						<img alt="" className="social-icon" src={ `${ gpchP2PShare.assetsUrl }assets/img/icon/people-3.svg` } /> 20+ People
					</button>
					{ attributes.showDonation ? (
						<button
							type="button"
							className="donate"
							data-ga-category="P2P Block"
							data-ga-action="Contacts"
							data-ga-label="Donate"
							data-button-behavior="{{ attributes.donationButtonBehavior }}"
							data-donate-anchor="{{ attributes.donationAnchor }}"
						>
							<img alt="" className="social-icon" src={ `${ gpchP2PShare.assetsUrl }assets/img/icon/heart-red.svg` } />{ ' ' }
							{ attributes.donationButtonText }
						</button>
					) : (
						<div></div>
					) }
				</div>
			</div>
		</div>
	);
}
