import { registerBlockType } from '@wordpress/blocks';
import Edit from './edit';
import './style.scss';

registerBlockType( 'gb-addons/heading', {
	edit: Edit,
	save: () => null // dynamic block
} );
