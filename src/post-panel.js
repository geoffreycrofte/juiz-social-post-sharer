/** @jsxRuntime classic */
/** @jsx createElement */
/**
 * "Sharing buttons" panel of the block editor (since 2.6.0).
 * Replaces the classic metabox on WP 6.6+. Saved with the post through the `jsps_sharing` REST field.
 *
 * Since 3.0.0, modules add their fields with a `<Fill name="NobsSharingPanel">` (UTM Pro…).
 */
import { registerPlugin } from '@wordpress/plugins';
import * as editor from '@wordpress/editor';
import { useSelect, useDispatch } from '@wordpress/data';
import { CheckboxControl, Button, Slot } from '@wordpress/components';
import { createElement, useState, useId } from '@wordpress/element';
import { __, _n, sprintf } from '@wordpress/i18n';

const FIELD = 'jsps_sharing';
const { PluginDocumentSettingPanel } = editor;

const toCount = ( value ) => Math.max( 0, parseInt( value, 10 ) || 0 );

const SharingPanel = () => {
	const [ isOpen, setOpen ] = useState( false );
	const listId = useId();

	const { edited, saved } = useSelect( ( select ) => {
		const store = select( 'core/editor' );
		return {
			edited: store.getEditedPostAttribute( FIELD ),
			saved: store.getCurrentPostAttribute( FIELD ),
		};
	}, [] );
	const { editPost } = useDispatch( 'core/editor' );

	// Post type without buttons, or user not allowed to edit it.
	if ( ! edited || 'object' !== typeof edited ) {
		return null;
	}

	const networks = Array.isArray( edited.networks ) ? edited.networks : [];
	const counters = edited.counters || {};
	const update = ( changes ) => editPost( { [ FIELD ]: { ...edited, ...changes } } );
	const total = networks.reduce( ( sum, network ) => sum + toCount( counters[ network.slug ] ), 0 );

	return (
		<PluginDocumentSettingPanel
			name="jsps-sharing"
			title={ __( 'Sharing buttons', 'juiz-social-post-sharer' ) }
		>
			<CheckboxControl
				__nextHasNoMarginBottom
				label={ __( 'Hide sharing buttons for this post.', 'juiz-social-post-sharer' ) }
				checked={ !! edited.hide }
				onChange={ ( hide ) => update( { hide } ) }
			/>

			{ edited.can_edit && networks.length > 0 && (
				<div className="jsps-counters-edit">
					<Button
						variant="link"
						aria-expanded={ isOpen }
						aria-controls={ listId }
						onClick={ () => setOpen( ! isOpen ) }
						style={ { marginTop: '16px' } }
					>
						{ sprintf(
							/* translators: %s: number of shares. */
							_n( 'Share counters (%s share)', 'Share counters (%s shares)', total, 'juiz-social-post-sharer' ),
							total.toLocaleString()
						) }
					</Button>

					<div id={ listId } hidden={ ! isOpen }>
						<p className="description" style={ { margin: '8px 0' } }>
							{ __( 'Correct the number of shares counted for each network. Only the numbers you change are saved.', 'juiz-social-post-sharer' ) }
						</p>
						{ networks.map( ( network ) => {
							const id = `${ listId }-${ network.slug }`;
							return (
								<p
									key={ network.slug }
									style={ { display: 'flex', alignItems: 'center', justifyContent: 'space-between', gap: '8px', margin: '8px 0' } }
								>
									<label htmlFor={ id }>{ network.name }</label>
									<input
										id={ id }
										type="number"
										min="0"
										step="1"
										inputMode="numeric"
										className="components-text-control__input"
										style={ { width: '6em', margin: 0 } }
										value={ counters[ network.slug ] ?? 0 }
										onChange={ ( event ) =>
											update( {
												counters: { ...counters, [ network.slug ]: event.target.value },
												// Values loaded from the server: only the changed ones are saved.
												original: ( saved && saved.counters ) || {},
											} )
										}
									/>
								</p>
							);
						} ) }
					</div>
				</div>
			) }

			<Slot name="NobsSharingPanel" />
		</PluginDocumentSettingPanel>
	);
};

// WP 6.6+ only: older versions keep the classic metabox.
if ( PluginDocumentSettingPanel ) {
	registerPlugin( 'jsps-sharing-panel', { render: SharingPanel } );
}
