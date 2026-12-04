import { registerBlockType } from '@wordpress/blocks';

import edit from './edit';

registerBlockType( 'nobs/share-buttons', {
    apiVersion: 3,
    title: 'Nobs • Share Buttons (beta)',
    icon: 'share',
    category: 'layout',
    attributes: {
        counters: {
            type: 'number',
            default: 0
        },
        buttons: {
            type: 'array',
            default: []
        },
        network: {
            type: 'string',
            default: ''
        },
        url: {
            type: 'string',
            default: ''
        }
    },
    edit: edit,
    save() { return null; } // rendered in PHP
} );
