import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import metadata from './block.json';
import './style.scss';
import './editor.scss';

const TILE = 'planet4-child-theme-switzerland/magazine-tile';

function Edit() {
	const props = useInnerBlocksProps( useBlockProps( { className: 'magazine-issue-grid' } ), {
		allowedBlocks: [ TILE ],
		template: [ [ TILE ] ],
		renderAppender: InnerBlocks.ButtonBlockAppender,
	} );
	return <div { ...props } />;
}

registerBlockType( metadata.name, {
	edit: Edit,
	save() {
		return (
			<div { ...useBlockProps.save( { className: 'magazine-issue-grid' } ) }>
				<InnerBlocks.Content />
			</div>
		);
	},
} );
