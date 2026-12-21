import { getBlockType, registerBlockType } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit';
import './style.scss';

/* global gpchP2PShare */

const settings = {
	attributes: gpchP2PShare.attributes,
	edit: Edit,
	save: () => null,
};

registerBlockType( metadata, settings );
if ( gpchP2PShare.registerLegacy && ! getBlockType( 'planet4-gpch-plugin-blocks/p2p-share' ) ) {
	registerBlockType(
		{ ...metadata, name: 'planet4-gpch-plugin-blocks/p2p-share' },
		{
			...settings,
			supports: { inserter: false },
		}
	);
}
