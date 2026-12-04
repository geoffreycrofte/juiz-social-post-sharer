/** @jsxRuntime classic */
/** @jsx createElement */
import ServerSideRender from '@wordpress/server-side-render';
import { useBlockProps } from '@wordpress/block-editor';
import { createElement } from '@wordpress/element';

/**
 * Preview of the buttons, rendered by PHP with the plugin settings.
 *
 * @since 2.6.0 Block API v3 (iframe editor).
 */
const edit = ( { attributes } ) => (
    <div { ...useBlockProps() }>
        <ServerSideRender
            block="nobs/share-buttons"
            attributes={ attributes }
        />
    </div>
);

export default edit;
