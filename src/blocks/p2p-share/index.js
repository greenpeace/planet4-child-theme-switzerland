import { registerBlockType } from '@wordpress/blocks';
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
