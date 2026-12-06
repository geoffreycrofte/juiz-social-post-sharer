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

		// Since 3.0.0: a link to an anchor of the page (#jsps-extras, #nobs-extras…) opens the tab holding it.
		var forced = 0,
			anchor = /^#[A-Za-z][\w-]*$/.test( window.location.hash ) ? window.location.hash : '';
		if ( anchor ) {
			$titles.each(function( idx ){
				if ( $(this).nextUntil('h2').find( anchor ).addBack( anchor ).length ) {
					forced = idx + 1;
					jsps_set_current_tab( forced );
				}
			});
		}

		// Check if tabs don't exist.
		if ( $('#jsps-all-tabs').length === 0 ) {
			$titles.each(function(){
				var $siblings = $(this).nextUntil('h2'),
					curri = forced || jsps_get_current_tab_selected();

				i++;

				// Since 3.0.0: a section of an extra (title with a .jsps-extra-badge) gets a gold tab.
				var $badge  = $(this).find('.jsps-extra-badge'),
					is_extra = $badge.length > 0,
					label    = $('<span>').text( $(this).clone().find('.jsps-extra-badge').remove().end().text().trim() ).html();

				if ( is_extra ) {
					label += ' <span class="screen-reader-text">(' + $('<span>').text( $badge.first().text().trim() ).html() + ')</span>';
				}

				// Add a new future tab.
				tabs = tabs + '<li' + ( is_extra ? ' class="jsps-tab-extra"' : '' ) + '><a data-index="' + i + '" role="tab" href="#jsps-tab-container-' + i + '" aria-controls="jsps-tab-container-' + i + '" aria-selected="' + ( i ===curri ? 'true' : 'false' ) + '" tabindex="-1">' + label + '</a></li>';

				// Put the h2 into a tab container.
				$(this).wrap('<div role="tabpanel" tabindex="0" id="jsps-tab-container-' + i + '" class="jsps-tab-container"' + ( i ===curri ? '' : ' hidden="hidden"' ) + '>');
				// Put its siblings into that container.
				$('#jsps-tab-container-' + i ).append( $siblings );
			});

			// Regroup all the tab containers
			$('[id^="jsps-tab-container-"]').wrapAll('<div id="jsps-all-tabs">');

			// Build the tabs menu
			if ( $('.jsps-tabs-slot').length ) {
				$('.jsps-tabs-slot').append('<div class="jsps-tabs"><ul role="tablist"></ul></div>');
			} else {
				$('#jsps-all-tabs').before('<div class="jsps-tabs"><ul role="tablist"></ul></div>');
			}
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
				jsps_sync_preview_band();

				return false;
			});

			jsps_sync_preview_band();
		} else {
			console.log('unbuild tabs');
		}
	}

	/**
	 * The live preview band only shows with the tab of the skins and networks.
	 * @since 3.0.0
	 */
	function jsps_sync_preview_band() {
		var band  = document.querySelector( '.jsps-preview' ),
			head  = document.querySelector( '.jsps-tab-head' ),
			card  = document.querySelector( '.jsps-skin-card' ),
			panel = card && card.closest( '.jsps-tab-container' );

		if ( ! band ) {
			return;
		}

		// Once: the title and intro of this tab come above the preview, like the other tabs start with theirs.
		if ( head && panel && ! head.childElementCount ) {
			var title = panel.querySelector( 'h2' ),
				intro = title && title.nextElementSibling;

			if ( title ) {
				head.appendChild( title );
			}
			if ( intro && intro.classList.contains( 'juiz_sps_section_intro' ) ) {
				head.appendChild( intro );
			}
		}

		band.hidden = !! ( panel && panel.hidden );

		if ( head ) {
			head.hidden = band.hidden;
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
	 * "Share" button (recommend the plugin): the share menu of the device, or the link copied.
	 * @since 3.0.0
	 */
	$(document).on('click', '.juiz_share_plugin', function(){
		const btn  = this;
		const data = { title: btn.dataset.shareTitle, text: btn.dataset.shareText, url: btn.dataset.shareUrl };

		const copy = function(){
			if ( ! navigator.clipboard ) {
				window.open( data.url, '_blank', 'noopener' );
				return;
			}

			navigator.clipboard.writeText( data.url ).then( copied, function(){
				window.open( data.url, '_blank', 'noopener' );
			});
		};

		const copied = function(){
			const text = btn.querySelector('.juiz_share_plugin_text');
			const before = text.textContent;

			// The new text is announced: the button keeps the focus, its name changes.
			text.textContent = btn.dataset.copied;
			btn.setAttribute('aria-live', 'polite');
			setTimeout( function(){ text.textContent = before; btn.removeAttribute('aria-live'); }, 3000 );
		};

		if ( navigator.share ) {
			// Cancelled by the user: nothing to do. Refused by the browser: the link is copied.
			navigator.share( data ).catch( function( err ){
				if ( ! err || err.name !== 'AbortError' ) {
					copy();
				}
			});
			return;
		}

		copy();
	});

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
	 * Unsaved changes: the header shows it, and leaving the page asks first.
	 * @since 3.0.0
	 */
	const settingsForm = document.getElementById( 'jsps-settings-form' );
	const unsaved      = document.querySelector( '.jsps-unsaved' );
	let isDirty        = false;

	const setDirty = function() {
		isDirty = true;
		if ( unsaved ) {
			unsaved.hidden = false;
		}
	};

	if ( settingsForm ) {
		settingsForm.addEventListener( 'input', setDirty );
		settingsForm.addEventListener( 'change', setDirty );
		settingsForm.addEventListener( 'submit', () => { isDirty = false; } );
		document.addEventListener( 'jsps:dirty', setDirty );
		window.addEventListener( 'beforeunload', function( e ) {
			if ( isDirty ) {
				e.preventDefault();
				e.returnValue = '';
			}
		} );
	}

	/**
	 * "Your buttons": the chosen networks in order (move, remove, drag), quick additions,
	 * and the picker of every network. Each change updates the hidden fields of the form
	 * (`juiz_sps_order[]` follows the list, `juiz_sps_networks[]` is disabled when removed),
	 * then tells the preview and the shortcode (`jsps:networks` event).
	 *
	 * @since 3.0.0 Replaces the grid of every network (2.6.1).
	 */
	( function() {
		const root = document.querySelector( '.jsps-networks' );

		if ( ! root || typeof jsps === 'undefined' ) {
			return;
		}

		const list         = root.querySelector( '.jsps-chosen' );
		const empty        = root.querySelector( '.jsps-chosen-empty' );
		const oftenList    = root.querySelector( '.jsps-often-list' );
		const status       = root.querySelector( '.jsps-networks-status' );
		const openButton   = root.querySelector( '.jsps-open-picker' );
		const picker       = document.querySelector( '.jsps-picker' );
		const often        = ( root.dataset.often || '' ).split( ',' );
		const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
		const all          = () => Array.from( list.children );
		const chosen       = () => all().filter( ( li ) => ! li.hidden );
		const byNet        = ( k ) => all().find( ( li ) => li.dataset.network === k );
		let drag           = null;

		const say = function( text ) {
			status.textContent = '';
			window.setTimeout( () => { status.textContent = text; }, 50 );
		};

		/**
		 * FLIP animation of the items moved by `mutate` (none with reduced motion).
		 */
		const flip = function( mutate, skip ) {
			const els   = chosen();
			const first = new Map( els.map( ( el ) => [ el, el.getBoundingClientRect() ] ) );

			mutate();

			if ( reduceMotion.matches || typeof Element.prototype.animate !== 'function' ) {
				return;
			}

			els.forEach( function( el ) {
				const a = first.get( el );
				const b = el.getBoundingClientRect();

				if ( el !== skip && ! el.hidden && a.top !== b.top ) {
					el.animate( [ { transform: 'translateY(' + ( a.top - b.top ) + 'px)' }, { transform: 'none' } ], { duration: 180, easing: 'ease-out' } );
				}
			} );
		};

		/**
		 * Moves an item before `ref`, keeping the focus where it was.
		 */
		const place = function( li, ref ) {
			const focused = li.contains( document.activeElement ) ? document.activeElement : null;

			list.insertBefore( li, ref );

			if ( focused && document.activeElement !== focused ) {
				focused.focus();
			}
		};

		const renderOften = function() {
			oftenList.textContent = '';

			often.filter( ( k ) => byNet( k ) && byNet( k ).hidden ).slice( 0, 5 ).forEach( function( k ) {
				const li     = byNet( k );
				const button = document.createElement( 'button' );
				const plus   = document.createElement( 'span' );

				button.type         = 'button';
				button.className    = 'jsps-often-chip';
				button.dataset.add  = k;
				button.setAttribute( 'aria-label', jsps.networkAdd.replace( '%s', li.dataset.name ) );
				plus.className = 'dashicons dashicons-plus-alt2';
				plus.setAttribute( 'aria-hidden', 'true' );
				button.append( li.querySelector( '.jsps-net-icon' ).cloneNode( true ), document.createTextNode( li.dataset.name ), plus );
				oftenList.appendChild( button );
			} );

			oftenList.parentNode.querySelector( '.jsps-often-label' ).hidden = ! oftenList.children.length;
		};

		const changed = function() {
			const items = chosen();

			empty.hidden = items.length > 0;
			items.forEach( function( li, i ) {
				li.querySelector( '[data-move="-1"]' ).setAttribute( 'aria-disabled', i === 0 ? 'true' : 'false' );
				li.querySelector( '[data-move="1"]' ).setAttribute( 'aria-disabled', i === items.length - 1 ? 'true' : 'false' );
			} );

			renderOften();
			document.dispatchEvent( new CustomEvent( 'jsps:networks', { detail: items.map( ( li ) => li.dataset.network ) } ) );
		};

		const userChanged = function() {
			changed();
			document.dispatchEvent( new Event( 'jsps:dirty' ) );
		};

		/**
		 * Shows or hides a network in the list. A new one comes after the last chosen one.
		 */
		const setOn = function( li, on ) {
			if ( on && li.hidden ) {
				const last = chosen().pop();
				place( li, last ? last.nextElementSibling : list.firstElementChild );
			}

			li.hidden = ! on;
			li.querySelector( '.jsps-chosen-flag' ).disabled = ! on;
		};

		const move = function( li, delta ) {
			const items = chosen();
			const i     = items.indexOf( li );
			const other = items[ i + delta ];

			if ( ! other ) {
				return;
			}

			flip( () => place( li, delta < 0 ? other : other.nextElementSibling ) );
			userChanged();
			say( jsps.orderPosition.replace( '%1$s', li.dataset.name ).replace( '%2$d', i + delta + 1 ).replace( '%3$d', items.length ) );
		};

		const remove = function( li ) {
			const items = chosen();
			const i     = items.indexOf( li );
			const next  = items[ i + 1 ] || items[ i - 1 ];

			flip( () => setOn( li, false ) );
			userChanged();
			say( jsps.networkRemoved.replace( '%s', li.dataset.name ) );
			( next ? next.querySelector( '[data-remove]' ) : openButton ).focus();
		};

		root.addEventListener( 'click', function( e ) {
			const button = e.target.closest( 'button' );

			if ( ! button ) {
				return;
			}

			if ( button.dataset.move && button.getAttribute( 'aria-disabled' ) !== 'true' ) {
				move( button.closest( 'li' ), parseInt( button.dataset.move, 10 ) );
			} else if ( button.hasAttribute( 'data-remove' ) ) {
				remove( button.closest( 'li' ) );
			} else if ( button.dataset.add ) {
				const li     = byNet( button.dataset.add );
				const others = Array.from( oftenList.children );
				const next   = others[ others.indexOf( button ) + 1 ] || openButton;

				setOn( li, true );
				userChanged();
				say( jsps.networkAdded.replace( '%s', li.dataset.name ) );
				( next.isConnected ? next : openButton ).focus();
			} else if ( button === openButton && picker ) {
				openPicker();
			}
		} );

		/**
		 * Drag with the handle (mouse, pen, touch): the item follows the pointer and takes
		 * the place of a neighbour once the pointer passes its middle. Positions come from
		 * the layout (offsetTop), never from boxes still moving with the animations.
		 */
		const follow = function() {
			const listTop = list.getBoundingClientRect().top;
			const y       = drag.y - listTop - drag.grab;
			const items   = chosen();
			const i       = items.indexOf( drag.li );
			const prev    = items[ i - 1 ];
			const next    = items[ i + 1 ];

			if ( prev && y < prev.offsetTop + prev.offsetHeight / 2 ) {
				flip( () => place( drag.li, prev ), drag.li );
			} else if ( next && y + drag.li.offsetHeight > next.offsetTop + next.offsetHeight / 2 ) {
				flip( () => place( drag.li, next.nextElementSibling ), drag.li );
			}

			drag.li.style.transform = 'translateY(' + ( y - drag.li.offsetTop ) + 'px)';
		};

		list.addEventListener( 'pointerdown', function( e ) {
			const handle = e.target.closest( '.jsps-drag-handle' );

			if ( ! handle || drag || ! e.isPrimary || e.button !== 0 ) {
				return;
			}

			const li = handle.closest( 'li' );

			e.preventDefault();
			handle.setPointerCapture( e.pointerId );
			drag = {
				li: li,
				pointer: e.pointerId,
				y: e.clientY,
				grab: e.clientY - li.getBoundingClientRect().top,
				start: chosen().map( ( el ) => el.dataset.network ).join(),
			};
			li.classList.add( 'is-dragging' );
			list.classList.add( 'is-sorting' );
		} );

		list.addEventListener( 'pointermove', function( e ) {
			if ( drag && e.pointerId === drag.pointer ) {
				drag.y = e.clientY;
				follow();
			}
		} );

		const endDrag = function( e, cancel ) {
			if ( ! drag || ( e && e.pointerId !== drag.pointer ) ) {
				return;
			}

			const li      = drag.li;
			const start   = drag.start;
			const current = li.style.transform;

			drag = null;
			li.style.transform = '';
			li.classList.remove( 'is-dragging' );
			list.classList.remove( 'is-sorting' );

			if ( cancel ) {
				start.split( ',' ).forEach( ( k ) => list.insertBefore( byNet( k ), null ) );
				all().filter( ( el ) => el.hidden ).forEach( ( el ) => list.appendChild( el ) );
			} else if ( current && ! reduceMotion.matches && typeof li.animate === 'function' ) {
				li.animate( [ { transform: current }, { transform: 'none' } ], { duration: 150, easing: 'ease-out' } );
			}

			if ( chosen().map( ( el ) => el.dataset.network ).join() !== start ) {
				userChanged();
				say( jsps.orderPosition.replace( '%1$s', li.dataset.name ).replace( '%2$d', chosen().indexOf( li ) + 1 ).replace( '%3$d', chosen().length ) );
			}
		};

		list.addEventListener( 'pointerup', ( e ) => endDrag( e, false ) );
		list.addEventListener( 'pointercancel', ( e ) => endDrag( e, true ) );
		document.addEventListener( 'keydown', function( e ) {
			if ( drag && 'Escape' === e.key ) {
				endDrag( null, true );
			}
		} );

		/**
		 * The picker: search, filter by kind, then "Update my buttons" applies the checked networks.
		 */
		const openPicker = function() {
			if ( typeof picker.showModal !== 'function' ) {
				return;
			}

			const search = picker.querySelector( 'input[type="search"]' );

			picker.querySelectorAll( '.jsps-picker-list input' ).forEach( ( input ) => { input.checked = ! byNet( input.value ).hidden; } );
			search.value = '';
			setKind( '' );
			count();
			picker.showModal();
			search.focus();
		};

		const filter = function() {
			const q    = picker.querySelector( 'input[type="search"]' ).value.toLowerCase().normalize( 'NFD' ).replace( /[̀-ͯ]/g, '' ).trim();
			const kind = picker.querySelector( '.jsps-picker-kinds [aria-pressed="true"]' ).dataset.kind;
			let shown  = 0;

			picker.querySelectorAll( '.jsps-picker-list li' ).forEach( function( li ) {
				li.hidden = ! ( ( '' === kind || li.dataset.kind === kind ) && ( '' === q || li.dataset.search.indexOf( q ) >= 0 ) );
				shown += li.hidden ? 0 : 1;
			} );

			picker.querySelector( '.jsps-picker-none' ).hidden = shown > 0;
		};

		const setKind = function( kind ) {
			picker.querySelectorAll( '.jsps-picker-kinds button' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', b.dataset.kind === kind ? 'true' : 'false' ) );
			filter();
		};

		const count = function() {
			const n = picker.querySelectorAll( '.jsps-picker-list input:checked' ).length;
			picker.querySelector( '.jsps-picker-count' ).textContent = jsps.pickerCount.replace( '%d', n );
		};

		if ( picker ) {
			picker.querySelector( 'input[type="search"]' ).addEventListener( 'input', filter );
			picker.querySelector( '.jsps-picker-list' ).addEventListener( 'change', count );
			picker.querySelector( '.jsps-picker-kinds' ).addEventListener( 'click', function( e ) {
				const b = e.target.closest( 'button' );
				if ( b ) {
					setKind( b.dataset.kind );
				}
			} );

			picker.addEventListener( 'click', function( e ) {
				if ( e.target === picker || e.target.closest( '.jsps-picker-close, .jsps-picker-cancel' ) ) {
					picker.close();
				}
			} );

			picker.querySelector( '.jsps-picker-apply' ).addEventListener( 'click', function() {
				let moved = false;

				picker.querySelectorAll( '.jsps-picker-list input' ).forEach( function( input ) {
					const li = byNet( input.value );
					if ( input.checked === li.hidden ) {
						setOn( li, input.checked );
						moved = true;
					}
				} );

				picker.close();

				if ( moved ) {
					userChanged();
					say( jsps.pickerDone.replace( '%d', chosen().length ) );
				}
			} );

			// Back to the button that opened it.
			picker.addEventListener( 'close', () => openButton.focus() );
		}

		changed();
	} )();

	/**
	 * Live previews: the buttons as visitors get them (markup of the front, #jsps-preview-template),
	 * each one in a shadow root with its skin stylesheet, so the skins don't clash with each other
	 * or with the admin. The main preview follows the chosen skin, networks and options;
	 * the skin cards show the first chosen networks in their own skin.
	 *
	 * @since 3.0.0 Replaces the screenshots of the skins (kept as fallback).
	 */
	( function() {
		const template = document.getElementById( 'jsps-preview-template' );
		const cssData  = document.getElementById( 'jsps-skins-css' );
		const hosts    = document.querySelectorAll( '.jsps-preview-host' );

		if ( ! template || ! cssData || ! hosts.length || typeof Element.prototype.attachShadow !== 'function' ) {
			return;
		}

		const css      = JSON.parse( cssData.textContent );
		const styleIn  = document.querySelector( 'input[name$="[juiz_sps_style]"]:checked' );
		const state    = {
			skin: styleIn ? styleIn.value : '',
			networks: Array.from( document.querySelectorAll( '.jsps-chosen-item:not([hidden])' ) ).map( ( li ) => li.dataset.network ),
			iconsOnly: !! document.querySelector( 'input[name$="[juiz_sps_hide_social_name]"][value="1"]:checked' ),
			compact: !! document.querySelector( 'input[name$="[juiz_sps_compact_display]"][value="1"]:checked' ),
		};

		const build = function( host ) {
			const root  = host.attachShadow( { mode: 'open' } );
			const base  = document.createElement( 'style' );
			const link  = document.createElement( 'link' );
			const stage = document.createElement( 'div' );
			const main  = 'main' === host.dataset.jspsPreview;

			base.textContent = ':host{display:block}[hidden]{display:none!important}.is-card{pointer-events:none;zoom:.85}.juiz_sps_links{margin:0!important}';
			link.rel         = 'stylesheet';
			stage.className  = main ? 'jsps-stage' : 'jsps-stage is-card';
			stage.appendChild( template.content.cloneNode( true ) );
			root.append( base, link, stage );

			if ( main ) {
				// Try the buttons (hover, focus, hidden names), without leaving the settings.
				root.addEventListener( 'click', function( e ) {
					if ( e.target.closest( 'a, button' ) ) {
						e.preventDefault();
					}
				} );
			} else {
				// The cards are pictures: not focusable, not read twice (the skin name labels the card).
				stage.inert = true;
				stage.setAttribute( 'aria-hidden', 'true' );
			}
		};

		const update = function( host ) {
			const root  = host.shadowRoot;
			const main  = 'main' === host.dataset.jspsPreview;
			const skin  = main ? state.skin : host.dataset.jspsPreview;
			const list  = root.querySelector( '.juiz_sps_links_list' );
			const nets  = main ? state.networks : state.networks.slice( 0, 4 );
			const items = root.querySelectorAll( '.juiz_sps_links_list > li' );

			if ( css[ skin ] && root.querySelector( 'link' ).getAttribute( 'href' ) !== css[ skin ] ) {
				root.querySelector( 'link' ).setAttribute( 'href', css[ skin ] );
			}

			if ( ! list ) {
				return;
			}

			list.classList.toggle( 'juiz_sps_hide_name', state.iconsOnly );
			list.classList.toggle( 'juiz_sps_compact', state.compact );
			items.forEach( ( li ) => { li.hidden = true; } );

			nets.forEach( function( k ) {
				const li = root.querySelector( '.juiz_sps_link_' + k );
				if ( li ) {
					li.hidden = false;
					li.style.removeProperty( 'display' ); // The Share API button waits for the front script.
					list.appendChild( li );
				}
			} );
		};

		const updateAll = () => hosts.forEach( update );

		const band = document.querySelector( '.jsps-preview' );
		if ( band ) {
			let ticking = false;
			const checkStuck = function() {
				ticking = false;
				const top = parseFloat( getComputedStyle( band ).top ) || 0;
				band.classList.toggle( 'is-stuck', 'sticky' === getComputedStyle( band ).position && ! band.hidden && band.getBoundingClientRect().top <= top + 1 );
			};
			window.addEventListener( 'scroll', function() {
				if ( ! ticking ) {
					ticking = true;
					window.requestAnimationFrame( checkStuck );
				}
			}, { passive: true } );
			checkStuck();
		}

		hosts.forEach( build );
		updateAll();

		document.addEventListener( 'jsps:networks', function( e ) {
			state.networks = e.detail;
			updateAll();
		} );

		document.addEventListener( 'change', function( e ) {
			const t = e.target;

			if ( t.matches( 'input[name$="[juiz_sps_style]"]' ) ) {
				state.skin = t.value;
			} else if ( /\[juiz_sps_hide_social_name\]$/.test( t.name ) ) {
				state.iconsOnly = '1' === t.value;
			} else if ( /\[juiz_sps_compact_display\]$/.test( t.name ) ) {
				state.compact = '1' === t.value;
			} else {
				return;
			}

			updateAll();
		} );
	} )();

	/**
	 * The shortcode of the chosen networks, and its Copy button.
	 * @since 3.0.0
	 */
	( function() {
		const code   = document.querySelector( '.jsps-shortcode-code' );
		const button = document.querySelector( '.jsps-copy-shortcode' );

		if ( ! code || ! button ) {
			return;
		}

		const label = button.textContent;

		document.addEventListener( 'jsps:networks', function( e ) {
			code.textContent = '[juiz_sps buttons="' + e.detail.join( ', ' ) + '"]';
		} );

		button.addEventListener( 'click', function() {
			const done = function() {
				button.textContent = jsps.copied;
				window.setTimeout( () => { button.textContent = label; }, 2000 );
			};

			if ( navigator.clipboard && window.isSecureContext ) {
				navigator.clipboard.writeText( code.textContent ).then( done );
			} else {
				const range = document.createRange();
				range.selectNodeContents( code );
				window.getSelection().removeAllRanges();
				window.getSelection().addRange( range );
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
		// The tab holding the shop (since 3.0.0, modules can add tabs after it).
		const shop_panel    = document.getElementById('jsps-skin-list-drop');
		const shop_tab_link = shop_panel && document.querySelector('.jsps-tabs a[aria-controls="' + shop_panel.closest('.jsps-tab-container').id + '"]');
		const skin_shop_tab = shop_tab_link ? shop_tab_link.parentNode : document.querySelector('.jsps-tabs li:last-child');
		const do_stuff = function(){
			// AJAX Post action.
			let orderdata = {
				'action': jsps.skinLoadingAction,
				'nonce' : jsps.skinLoadingNonce
			};

			const drop = document.getElementById('jsps-skin-list-drop');
			const fail = function( message ) {
				drop.textContent = '';
				const p = document.createElement('p');
				p.textContent = message || '';
				drop.appendChild( p );
			};

			// Loaded once. Markup escaped server side (store data). Errors are shown, not only logged (since 3.0.0).
			skin_shop_tab.querySelector('a').removeEventListener('click', do_stuff);
			$.post(jsps.ajaxurl, orderdata, function(response) {
				if ( response.success === true && response.data.html ) {
					drop.innerHTML = response.data.html;
				} else {
					fail( response.data && response.data.message );
				}
			}).fail(function() { fail( jsps.skinLoadingError ); });
		};

		// if current tab, do the request directly.
		if ( skin_shop_tab.querySelector('[aria-selected="true"]') ) {
			do_stuff();
		} else {
			// else do the request on click.
			skin_shop_tab.querySelector('a').addEventListener('click', do_stuff);
		}

		/**
		 * A link to an anchor in another tab (like "Discover the Extras"): opens that tab, then moves the focus there.
		 * @since 3.0.0
		 */
		$(document).on('click', 'a[href*="#"]', function( e ){
			const url = new URL( this.href, window.location.href );

			if ( url.pathname !== window.location.pathname || url.search !== window.location.search || ! /^#[A-Za-z][\w-]*$/.test( url.hash ) ) {
				return;
			}

			const target = document.querySelector( url.hash );
			const panel  = target && target.closest('.jsps-tab-container');
			const tab    = panel && document.querySelector('.jsps-tabs a[aria-controls="' + panel.id + '"]');

			if ( ! tab || this.closest('.jsps-tabs') ) {
				return;
			}

			e.preventDefault();

			if ( tab.getAttribute('aria-selected') !== 'true' ) {
				tab.click(); // Native click: also runs the shop loader.
			}

			if ( ! target.hasAttribute('tabindex') ) {
				target.setAttribute('tabindex', '-1');
			}
			target.focus();
		});
	}

	/**
	 * Extras shop: the item previews open bigger in a native modal dialog
	 * (focus kept inside, Escape closes, focus back to the button). Markup loaded by AJAX: delegation.
	 * @since 3.0.0
	 */
	( function() {
		const box = document.getElementById( 'jsps-lightbox' );

		if ( ! box || typeof box.showModal !== 'function' ) {
			return;
		}

		const img   = box.querySelector( '.jsps-lightbox-image' );
		const title = box.querySelector( '.jsps-lightbox-title' );

		document.addEventListener( 'click', function( e ) {
			const opener = e.target.closest && e.target.closest( '.jsps-extra-zoom' );

			if ( opener ) {
				img.src           = opener.getAttribute( 'data-full' );
				img.alt           = opener.getAttribute( 'data-alt' ) || '';
				title.textContent = opener.getAttribute( 'data-title' ) || '';
				box.showModal();
				return;
			}

			// Close button, or a click on the backdrop (outside the box content).
			if ( e.target.closest && e.target.closest( '.jsps-lightbox-close' ) || e.target === box ) {
				box.close();
			}
		} );
	} )();

	/**
	 * Extras shop, after a first purchase: a buy button first reminds to pay with the same email
	 * (#jsps-buy-reminder), whose button then opens Stripe. Markup loaded by AJAX: delegation.
	 * Without the dialog (no purchase yet, or no support), the buy buttons open Stripe directly.
	 * @since 3.0.0
	 */
	document.addEventListener( 'click', function( e ) {
		const box = document.getElementById( 'jsps-buy-reminder' );

		if ( ! box || typeof box.showModal !== 'function' || ! e.target.closest ) {
			return;
		}

		const buy = e.target.closest( '.jsps-extra-buy' );

		if ( buy ) {
			const go = box.querySelector( '.jsps-buy-reminder-go' );

			e.preventDefault();
			go.href      = buy.href;
			// Same label, with its "(opens a new tab)": nodes copied, no HTML parsed.
			go.replaceChildren( ...Array.from( buy.childNodes, function( node ) { return node.cloneNode( true ); } ) );
			box.showModal();
			go.focus();
			return;
		}

		// Stripe opens in a new tab: the reminder can close. Cancel and backdrop close it too.
		if ( e.target.closest( '.jsps-buy-reminder-go, .jsps-buy-reminder-cancel' ) || e.target === box ) {
			box.close();
		}
	} );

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
