;
/**
 * Admin.js
 *
 * Admin JS file for Nobs • Share Buttons
 * 
 * @since 2.0.0
 * @author Geoffrey Crofte
 */

/**
 * jQuery Part (structure)
 */
jQuery( document ).ready( function( $ ){
	/**
	 * OCreate tabs for the options.
	 * @since 2.0.0
	 * @author Geoffrey Crofte
	 */
	function juiz_maybe_build_tabs() {
		var $titles = $('.jsps-main-body h2'),
			i = 0,
			tabs = '';

		// Check if tabs don't exist.
		if ( $('#jsps-all-tabs').length === 0 ) {
			$titles.each(function(){
				var $siblings = $(this).nextUntil('h2'),
					curri = jsps_get_current_tab_selected();

				i++;

				// Add a new future tab.
				tabs = tabs + '<li><a data-index="' + i + '" role="tab" href="#jsps-tab-container-' + i + '" aria-controls="jsps-tab-container-' + i + '" aria-selected="' + ( i ===curri ? 'true' : 'false' ) + '" tabindex="-1">' + $(this).text() + '</a></li>';

				// Put the h2 into a tab container.
				$(this).wrap('<div role="tabpanel" tabindex="0" id="jsps-tab-container-' + i + '" class="jsps-tab-container"' + ( i ===curri ? '' : ' hidden="hidden"' ) + '>');
				// Put its siblings into that container.
				$('#jsps-tab-container-' + i ).append( $siblings );
			});

			// Regroup all the tab containers
			$('[id^="jsps-tab-container-"]').wrapAll('<div id="jsps-all-tabs">');

			// Build the tabs menu
			$('#jsps-all-tabs').before('<div class="jsps-tabs"><ul role="tablist"></ul></div>');
			$('.jsps-tabs ul').append( tabs );

			// Bind all tabs.
			$('.jsps-tabs a').on('click', function(){
				var $_this = $(this),
					tindex = $_this.data('index');

				// Attributes the right current class.
				$('.jsps-tabs a').removeClass('jsps-is-current').attr('aria-selected', 'false');
				$_this.addClass('jsps-is-current').attr('aria-selected', 'true');

				// Show the right tab content
				$('[id^="jsps-tab-container-"]').removeClass('jsps-is-current').attr('hidden', 'hidden');
				$('#jsps-tab-container-' + tindex).addClass('jsps-is-current').removeAttr('hidden')

				jsps_set_current_tab( tindex );

				return false;
			});
		} else {
			console.log('unbuild tabs');
		}
	}

	/**
	 * Return the current tab index.
	 * @since  2.0.0
	 */
	function jsps_get_current_tab_selected() {
		if ( typeof( Storage ) === "undefined") {
			return 1;
		}

		if ( window.localStorage.getItem('jsps-current-tab') ) {
			return parseInt( window.localStorage.getItem('jsps-current-tab') );
		}

		return 1;
	}

	/**
	 * Set the current tab index.
	 * @since  2.0.0
	 */
	function jsps_set_current_tab( value ) {
		if ( typeof( Storage ) !== "undefined") {
			window.localStorage.setItem('jsps-current-tab', value);
		}
	}

	/**
	 * False Placeholder removal on Promo banner
	 */
	if ( document.querySelector('#mce-EMAIL') ) {
		var label = document.querySelector('[for="mce-EMAIL"] span'),
			input = document.querySelector('#mce-EMAIL');

		input.addEventListener('keyup', function(e){
			if ( input.value.length === 0 ) {
				label.style.display = 'block';
			}
			if ( input.value.length > 0 ) {
				label.style.display = 'none';
			}
		});
	}

	/**
	 * ShareAPI Alert. Modal.
	 */
	let shareapi = document.getElementById('jsps_network_selection_shareapi');
	let lastFocused;
	let close_button = document.getElementById('nobs-modal-close');

	if ( close_button ) {
		close_button.addEventListener('click', function(){
			nobs_close_modal();
		});
	}

	const nobs_close_modal = function() {
		modal = document.querySelector('.nobs-modal-container');

		modal.classList.remove('is-modal-visible');
		modal.setAttribute('aria-hidden', 'true');
		lastFocused.focus();
	};

	if ( shareapi ) {
		let modal = document.querySelector('.nobs-modal-container');
		shareapi.addEventListener('change', function(){
			if ( this.checked ) {
				lastFocused = document.activeElement;
				modal.querySelector('.nobs-modal-icon').innerHTML = jsps.modalShareAPIIcon;
				modal.querySelector('.nobs-modal-title').innerHTML = jsps.modalShareAPITitle;
				modal.querySelector('.nobs-modal-content').innerHTML = jsps.modalShareAPIContent;
				modal.classList.add('is-modal-visible');
				modal.classList.add('has-modal-actions');
				modal.classList.add('has-close-action');
				modal.setAttribute('aria-hidden', 'false');
				modal.focus();
			}
		});
	}

	document.addEventListener('keydown', function(e){
		if ( e.key === 'Escape' ) {
			if ( document.querySelector('.nobs-modal-container') && document.querySelector('.nobs-modal-container').classList.contains('is-modal-visible') ) {
				nobs_close_modal();
			}
		}
	})


	// Init stuff
	juiz_maybe_build_tabs();

	/**
	 * Order of the networks: drag & drop with the handle, "move" buttons for the keyboard,
	 * and a switch grouping the selected networks first.
	 * Every change goes through the same move, announcement and (debounced) save.
	 *
	 * @since 2.6.1 Replaces the LMDD library.
	 */
	( function() {
		const list = document.querySelector( '#jsps-draggable-networks .juiz-sps-squared-options' );

		if ( ! list || typeof jsps === 'undefined' ) {
			return;
		}

		const container    = list.closest( '.jsps-drag-container' );
		const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
		const storageKey   = 'jsps-group-selection';
		const items        = () => Array.from( list.children ).filter( ( el ) => el.matches( '.juiz_sps_options_p' ) );
		const getOrder     = () => items().map( ( el ) => el.dataset.network );
		const isChecked    = ( el ) => el.querySelector( 'input[type="checkbox"]' ).checked;

		let savedOrder = getOrder().join( ',' );
		let saveTimer  = null;
		let grouped    = false;
		let drag       = null;

		/**
		 * Toast notification of the settings page.
		 */
		const notify = function( success, message ) {
			const notif = document.querySelector( '.juiz-sps-notif:not(.is-inline)' );

			if ( ! notif ) {
				return;
			}

			const icon = notif.querySelector( '.juiz-sps-notif-icon i' );

			notif.classList.toggle( 'is-success', success );
			notif.classList.toggle( 'is-error', ! success );
			icon.classList.toggle( 'dashicons-yes-alt', success );
			icon.classList.toggle( 'dashicons-warning', ! success );
			notif.querySelector( '.juiz-sps-notif-text' ).textContent = message;
			notif.classList.add( 'is-visible' );

			clearTimeout( notify.timer );
			notify.timer = setTimeout( () => notif.classList.remove( 'is-visible' ), success ? 3000 : 6000 );
		};

		/**
		 * Saves the order once the changes stop (one request for a series of moves).
		 * The hidden `juiz_sps_order[]` fields follow the DOM, so "Save Changes" also keeps it.
		 */
		const scheduleSave = function() {
			clearTimeout( saveTimer );
			saveTimer = setTimeout( function() {
				const order = getOrder();

				if ( order.join( ',' ) === savedOrder ) {
					return;
				}

				jQuery.post( jsps.ajaxurl, {
					action: jsps.networkOrderAction,
					nonce: jsps.networkOrderNonce,
					order: order,
				} ).done( function( response ) {
					if ( response && response.success ) {
						savedOrder = order.join( ',' );
					}
					notify( !! ( response && response.success ), response && response.data ? response.data.message : jsps.orderError );
				} ).fail( function() {
					notify( false, jsps.orderError );
				} );
			}, 700 );
		};

		/**
		 * Moves an item before `ref` (null: at the end), keeping the focus inside it.
		 */
		const place = function( item, ref ) {
			const focused = item.contains( document.activeElement ) ? document.activeElement : null;

			if ( typeof list.moveBefore === 'function' ) {
				list.moveBefore( item, ref );
			} else {
				list.insertBefore( item, ref );
			}

			if ( focused && document.activeElement !== focused ) {
				focused.focus();
			}
		};

		/**
		 * FLIP animation of the items moved by `mutate`. `skip` is the dragged item.
		 */
		const flip = function( mutate, skip ) {
			const els   = items();
			const first = new Map( els.map( ( el ) => [ el, el.getBoundingClientRect() ] ) );

			mutate();

			if ( reduceMotion.matches || typeof Element.prototype.animate !== 'function' ) {
				return;
			}

			els.forEach( function( el ) {
				if ( el === skip ) {
					return;
				}

				el.getAnimations().forEach( ( a ) => a.cancel() );

				const a  = first.get( el );
				const b  = el.getBoundingClientRect();
				const dx = a.left - b.left;
				const dy = a.top - b.top;

				if ( dx || dy ) {
					el.animate( [ { transform: 'translate(' + dx + 'px, ' + dy + 'px)' }, { transform: 'none' } ], { duration: 200, easing: 'ease-out' } );
				}
			} );
		};

		/**
		 * Polite announcement of the new position of an item.
		 */
		const status = document.createElement( 'p' );
		status.className = 'screen-reader-text';
		status.setAttribute( 'aria-live', 'polite' );
		container.appendChild( status );

		const announce = function( item ) {
			const els = items();

			status.textContent = jsps.orderPosition
				.replace( '%1$s', item.dataset.name )
				.replace( '%2$d', els.indexOf( item ) + 1 )
				.replace( '%3$d', els.length );
		};

		/**
		 * Index range an item can move in: the whole list, or its group when grouped.
		 */
		const bounds = function( item, els ) {
			if ( ! grouped ) {
				return [ 0, els.length - 1 ];
			}

			const checked = els.filter( isChecked ).length;

			return isChecked( item ) ? [ 0, checked - 1 ] : [ checked, els.length - 1 ];
		};

		const updateButtons = function() {
			const els = items();

			els.forEach( function( item, i ) {
				const [ min, max ] = bounds( item, els );

				item.querySelector( '.jsps-order-button[data-move="-1"]' ).setAttribute( 'aria-disabled', i <= min ? 'true' : 'false' );
				item.querySelector( '.jsps-order-button[data-move="1"]' ).setAttribute( 'aria-disabled', i >= max ? 'true' : 'false' );
			} );
		};

		const orderChanged = function() {
			updateButtons();
			scheduleSave();
		};

		/**
		 * Selected networks first, each group keeping its order.
		 *
		 * @return {boolean} True if the order changed.
		 */
		const applyGroup = function() {
			const els    = items();
			const sorted = els.filter( isChecked ).concat( els.filter( ( el ) => ! isChecked( el ) ) );

			if ( sorted.every( ( el, i ) => el === els[ i ] ) ) {
				return false;
			}

			flip( () => sorted.forEach( ( el ) => place( el, null ) ) );

			return true;
		};

		/**
		 * Keyboard (buttons): one step backward (-1) or forward (1).
		 */
		const move = function( item, delta ) {
			const els = items();
			const i   = els.indexOf( item );
			const j   = i + delta;
			const [ min, max ] = bounds( item, els );

			if ( j < min || j > max ) {
				return;
			}

			flip( () => place( item, delta < 0 ? els[ j ] : els[ j ].nextElementSibling ) );
			orderChanged();
			announce( item );
		};

		// "Move" buttons, before the handle of each item.
		items().forEach( function( item ) {
			const wrap = document.createElement( 'span' );
			wrap.className = 'jsps-order-buttons';

			[ [ -1, jsps.orderBackward, 'arrow-left-alt2' ], [ 1, jsps.orderForward, 'arrow-right-alt2' ] ].forEach( function( def ) {
				const button = document.createElement( 'button' );
				const icon   = document.createElement( 'span' );

				button.type          = 'button';
				button.className     = 'jsps-order-button';
				button.dataset.move  = def[0];
				button.setAttribute( 'aria-label', def[1].replace( '%s', item.dataset.name ) );
				icon.className = 'dashicons dashicons-' + def[2];
				icon.setAttribute( 'aria-hidden', 'true' );
				button.appendChild( icon );
				wrap.appendChild( button );
			} );

			item.insertBefore( wrap, item.querySelector( '.juiz-sps-handle' ) );
		} );

		list.addEventListener( 'click', function( e ) {
			const button = e.target.closest( '.jsps-order-button' );

			if ( button && button.getAttribute( 'aria-disabled' ) !== 'true' ) {
				move( button.closest( '.juiz_sps_options_p' ), parseInt( button.dataset.move, 10 ) );
			}
		} );

		// The buttons are shown as soon as the keyboard is used (and always when focused).
		document.addEventListener( 'keydown', function( e ) {
			if ( e.key === 'Tab' ) {
				container.classList.add( 'is-keyboard' );
			}
		} );
		document.addEventListener( 'pointerdown', function( e ) {
			if ( e.pointerType === 'mouse' ) {
				container.classList.remove( 'is-keyboard' );
			}
		} );

		// "Group the selection" switch: a display preference of this browser, not a setting.
		const switchWrap = document.createElement( 'p' );
		const toggle     = document.createElement( 'button' );
		const track      = document.createElement( 'span' );
		const text       = document.createElement( 'span' );

		switchWrap.className = 'jsps-group-switch-wrap';
		toggle.type          = 'button';
		toggle.className     = 'jsps-group-switch';
		toggle.setAttribute( 'role', 'switch' );
		track.className      = 'jsps-switch-track';
		track.setAttribute( 'aria-hidden', 'true' );
		text.textContent     = jsps.groupSelection;
		toggle.append( track, text );
		switchWrap.appendChild( toggle );
		container.parentNode.insertBefore( switchWrap, container );

		const setGrouped = function( value ) {
			grouped = value;
			toggle.setAttribute( 'aria-checked', value ? 'true' : 'false' );

			try {
				window.localStorage.setItem( storageKey, value ? '1' : '0' );
			} catch ( e ) {}

			if ( value && applyGroup() ) {
				scheduleSave();
			}
			updateButtons();
		};

		toggle.addEventListener( 'click', () => setGrouped( ! grouped ) );

		list.addEventListener( 'change', function( e ) {
			if ( grouped && e.target.matches( 'input[type="checkbox"]' ) ) {
				if ( applyGroup() ) {
					scheduleSave();
					announce( e.target.closest( '.juiz_sps_options_p' ) );
				}
				updateButtons();
			}
		} );

		let stored = false;
		try {
			stored = window.localStorage.getItem( storageKey ) === '1';
		} catch ( e ) {}
		setGrouped( stored );

		/**
		 * Drag & drop with the handle (mouse, pen and touch).
		 * The item follows the pointer and takes the place of the item it hovers.
		 */
		const follow = function() {
			const op  = drag.item.offsetParent;
			const opr = op.getBoundingClientRect();
			const x   = drag.x - drag.grabX - opr.left - op.clientLeft - drag.item.offsetLeft;
			const y   = drag.y - drag.grabY - opr.top - op.clientTop - drag.item.offsetTop;

			drag.item.style.transform = 'translate(' + x + 'px, ' + y + 'px)';

			// Hovered item, from the layout positions (not affected by the animations).
			const px   = drag.x - opr.left - op.clientLeft;
			const py   = drag.y - opr.top - op.clientTop;
			const els  = items();
			const over = els.find( ( el ) => el !== drag.item && px >= el.offsetLeft && px < el.offsetLeft + el.offsetWidth && py >= el.offsetTop && py < el.offsetTop + el.offsetHeight );

			if ( over ) {
				const from = els.indexOf( drag.item );
				const to   = els.indexOf( over );

				flip( () => place( drag.item, to > from ? over.nextElementSibling : over ), drag.item );
				follow();
			}
		};

		// Scrolls the page when the pointer is near the top or bottom of the window.
		const autoScroll = function() {
			if ( ! drag ) {
				return;
			}

			const edge  = 60;
			const speed = drag.y < edge ? drag.y - edge : ( drag.y > window.innerHeight - edge ? drag.y - window.innerHeight + edge : 0 );

			if ( speed ) {
				window.scrollBy( 0, Math.round( speed / 3 ) );
				follow();
			}

			drag.frame = window.requestAnimationFrame( autoScroll );
		};

		const endDrag = function( cancel ) {
			if ( ! drag ) {
				return;
			}

			const { item, start, startOrder } = drag;

			window.cancelAnimationFrame( drag.frame );
			drag = null;

			if ( cancel ) {
				flip( () => place( item, items().filter( ( el ) => el !== item )[ start ] || null ), item );
			}

			// Back from the pointer to its place.
			const current = item.style.transform;
			item.style.transform = '';
			item.classList.remove( 'is-dragging' );
			container.classList.remove( 'is-sorting' );

			if ( current && ! reduceMotion.matches && typeof item.animate === 'function' ) {
				item.animate( [ { transform: current }, { transform: 'none' } ], { duration: 180, easing: 'ease-out' } );
			}

			if ( getOrder().join( ',' ) !== startOrder ) {
				if ( grouped ) {
					applyGroup();
				}
				orderChanged();
			}
		};

		list.addEventListener( 'pointerdown', function( e ) {
			const handle = e.target.closest( '.juiz-sps-handle' );

			if ( ! handle || drag || ! e.isPrimary || e.button !== 0 ) {
				return;
			}

			const item = handle.closest( '.juiz_sps_options_p' );
			const rect = item.getBoundingClientRect();

			e.preventDefault();
			handle.setPointerCapture( e.pointerId );

			drag = {
				item: item,
				pointer: e.pointerId,
				x: e.clientX,
				y: e.clientY,
				grabX: e.clientX - rect.left,
				grabY: e.clientY - rect.top,
				start: items().indexOf( item ),
				startOrder: getOrder().join( ',' ),
			};

			item.classList.add( 'is-dragging' );
			container.classList.add( 'is-sorting' );
			drag.frame = window.requestAnimationFrame( autoScroll );
		} );

		list.addEventListener( 'pointermove', function( e ) {
			if ( drag && e.pointerId === drag.pointer ) {
				drag.x = e.clientX;
				drag.y = e.clientY;
				follow();
			}
		} );

		list.addEventListener( 'pointerup', ( e ) => drag && e.pointerId === drag.pointer && endDrag( false ) );
		list.addEventListener( 'pointercancel', ( e ) => drag && e.pointerId === drag.pointer && endDrag( true ) );
		document.addEventListener( 'keydown', function( e ) {
			if ( drag && e.key === 'Escape' ) {
				endDrag( true );
			}
		} );
	} )();

	$(window).on('resize', function(){
		window.requestAnimationFrame( juiz_maybe_build_tabs );
	});

	/**
	 * Display Skin List
	 */
	if ( document.querySelector('.jsps-tabs') ) {
		const skin_shop_tab = document.querySelector('.jsps-tabs li:last-child');
		const do_stuff = function(){
			// AJAX Post action.
			let orderdata = {
				'action': jsps.skinLoadingAction,
				'nonce' : jsps.skinLoadingNonce
			};

			$.post(jsps.ajaxurl, orderdata, function(response) {
				if ( response.success === true && response.data.html ) {
					document.getElementById('jsps-skin-list-drop').innerHTML = response.data.html;
					console.info(response.data);
				}
			});
		};

		// if current tab, do the request directly.
		if ( skin_shop_tab.querySelector('[aria-selected="true"]') ) {
			do_stuff();
		} else {
			// else do the request on click.
			skin_shop_tab.querySelector('a').addEventListener('click', do_stuff);
		}

	}

	/**
	 * Other scripts I don't remember what I do with.
	 * @since  1.0
	 * @lastupdate 2.0.0
	 */

	$('input[disabled]').closest('tr').addClass('juiz_disabled');
	$('#jsps_counter_both').closest('tr').addClass('juiz_hide juiz_counter_option');

	$('input[name="juiz_SPS_settings[juiz_sps_counter]"]').on('change', juiz_on_change_visibility);

	function juiz_on_change_visibility() {
		if ( $('#jsps_counter_y').filter(':checked').length == 1) {
			$('.juiz_counter_option').fadeIn(300);
		}
		else {
			$('.juiz_counter_option').fadeOut(300);
		}
	}
	juiz_on_change_visibility();
});
