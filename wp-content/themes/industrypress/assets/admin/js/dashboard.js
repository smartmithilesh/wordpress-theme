/**
 * IndustryPress dashboard behaviour.
 *
 * Settings search, color pickers, per-setting reset, conditional fields,
 * media picker, confirmations, unsaved-change tracking and the mobile menu.
 * Uses only jQuery, Iris (wp-color-picker) and the media modal shipped with
 * WordPress.
 *
 * @package IndustryPress
 */
( function ( $ ) {
	'use strict';

	var data = window.industrypressAdmin || { searchIndex: [], i18n: {} };
	var i18n = data.i18n || {};
	var dirty = false;
	var submitting = false;

	/* ---------------------------------------------------------------------
	 * Field values
	 * ------------------------------------------------------------------- */

	/**
	 * Default value of a field, decoded from its JSON data attribute.
	 */
	function getDefault( $field ) {
		try {
			return JSON.parse( $field.attr( 'data-default' ) );
		} catch ( e ) {
			return '';
		}
	}

	function parseRule( $field ) {
		try {
			return JSON.parse( $field.attr( 'data-show-if' ) );
		} catch ( e ) {
			return null;
		}
	}

	function fieldInputs( $field ) {
		return $field.find( '.ip-field-control' ).find( 'input, select, textarea' ).not( '[data-ip-hb-move]' );
	}

	/**
	 * Read the current value of a field row in the shape of its default.
	 */
	function getValue( $field ) {
		var type = $field.data( 'type' );
		var $inputs = fieldInputs( $field );

		switch ( type ) {
			case 'checkbox':
				return $inputs.filter( ':checkbox' ).prop( 'checked' );
			case 'radio':
			case 'radio_image':
				return String( $inputs.filter( ':checked' ).val() || '' );
			case 'multicheck':
				return $inputs.filter( ':checked' ).map( function () {
					return this.value;
				} ).get();
			case 'typography':
				var value = {};
				$inputs.filter( '[data-part]' ).each( function () {
					value[ $( this ).data( 'part' ) ] = this.value;
				} );
				return value;
			case 'media':
				return String( $inputs.filter( '[data-ip-media-input]' ).val() || '' );
			default:
				return String( $inputs.first().val() || '' );
		}
	}

	function sameValue( type, current, def ) {
		if ( 'checkbox' === type ) {
			return !! current === !! def;
		}
		if ( 'multicheck' === type ) {
			var a = ( current || [] ).map( String ).sort();
			var b = ( def || [] ).map( String ).sort();
			return a.join( '|' ) === b.join( '|' );
		}
		if ( 'typography' === type ) {
			for ( var key in def ) {
				if ( Object.prototype.hasOwnProperty.call( def, key ) && String( def[ key ] ) !== String( current[ key ] === undefined ? '' : current[ key ] ) ) {
					// Numbers may be formatted differently ("16" vs "16.0").
					if ( '' === current[ key ] || isNaN( parseFloat( current[ key ] ) ) || parseFloat( current[ key ] ) !== parseFloat( def[ key ] ) ) {
						return false;
					}
				}
			}
			return true;
		}
		if ( 'media' === type ) {
			return ( parseInt( current, 10 ) || 0 ) === ( parseInt( def, 10 ) || 0 );
		}
		if ( 'number' === type ) {
			return parseFloat( current ) === parseFloat( def );
		}
		if ( 'color' === type ) {
			return String( current ).toLowerCase() === String( def === null ? '' : def ).toLowerCase();
		}
		return String( current ) === String( def === null || def === undefined ? '' : def );
	}

	function updateModified( $field ) {
		if ( ! $field.is( '[data-ip-field]' ) ) {
			return;
		}
		var def = getDefault( $field );
		$field.toggleClass( 'is-modified', ! sameValue( $field.data( 'type' ), getValue( $field ), def ) );
	}

	/**
	 * Put a field back to its default value.
	 */
	function resetField( $field ) {
		var type = $field.data( 'type' );
		var def = getDefault( $field );
		var $inputs = fieldInputs( $field );

		switch ( type ) {
			case 'checkbox':
				$inputs.filter( ':checkbox' ).prop( 'checked', !! def );
				break;
			case 'radio':
			case 'radio_image':
				$inputs.filter( ':radio' ).each( function () {
					this.checked = String( this.value ) === String( def );
				} );
				break;
			case 'multicheck':
				def = ( def || [] ).map( String );
				$inputs.filter( ':checkbox' ).each( function () {
					this.checked = def.indexOf( String( this.value ) ) !== -1;
				} );
				break;
			case 'typography':
				$inputs.filter( '[data-part]' ).each( function () {
					var part = $( this ).data( 'part' );
					$( this ).val( def && def[ part ] !== undefined ? def[ part ] : '' );
				} );
				updateTypographyPreview( $field.find( '.ip-typography' ) );
				break;
			case 'color':
				var $color = $inputs.filter( '.ip-color-input' );
				if ( def ) {
					$color.wpColorPicker( 'color', def );
				} else {
					$color.val( '' );
					$color.closest( '.wp-picker-container' ).find( '.wp-color-result' ).css( 'background-color', '' );
				}
				break;
			case 'media':
				setMedia( $field.find( '[data-ip-media]' ), def ? parseInt( def, 10 ) : 0, '' );
				break;
			default:
				$inputs.first().val( def === null || def === undefined ? '' : def );
		}

		$inputs.first().trigger( 'change' );
		markDirty( $field );
		updateModified( $field );
		refreshConditions();
		announce( i18n.resetDone || '' );
	}

	/* ---------------------------------------------------------------------
	 * Conditional fields (show_if)
	 * ------------------------------------------------------------------- */

	function controllerValue( $form, name ) {
		var $inputs = $form.find( '[name="' + name + '"]' );
		if ( ! $inputs.length ) {
			return null;
		}
		if ( $inputs.is( ':checkbox' ) ) {
			return $inputs.prop( 'checked' );
		}
		if ( $inputs.is( ':radio' ) ) {
			return String( $inputs.filter( ':checked' ).val() || '' );
		}
		return String( $inputs.val() || '' );
	}

	function refreshConditions() {
		$( '[data-show-if]' ).each( function () {
			var $field = $( this );
			var rule = parseRule( $field );
			if ( ! rule || ! rule.name ) {
				return;
			}
			var current = controllerValue( $field.closest( 'form' ), rule.name );
			if ( null === current ) {
				return; // Controller lives on another page: leave visible.
			}
			var visible = rule.values.some( function ( value ) {
				if ( typeof current === 'boolean' ) {
					return current === ( value === true || value === 1 || value === '1' );
				}
				return String( value ) === current;
			} );
			$field.prop( 'hidden', ! visible );
		} );
	}

	/* ---------------------------------------------------------------------
	 * Dirty state
	 * ------------------------------------------------------------------- */

	/**
	 * Mark the settings form that contains `el` as changed. A page can hold
	 * more than one form (the theme's and a companion plugin's), each saved on
	 * its own; without `el` every form on the page is marked.
	 *
	 * @param {Element} [el] Changed element.
	 */
	function markDirty( el ) {
		var $form = el ? $( el ).closest( '[data-ip-settings-form]' ) : $();
		if ( ! $form.length ) {
			$form = $( '[data-ip-settings-form]' );
		}
		dirty = true;
		$form.addClass( 'is-dirty' ).find( '[data-ip-savebar]' ).addClass( 'is-dirty' ).find( '[data-ip-dirty-status]' ).text( i18n.unsaved || '' );
	}

	window.industrypressMarkDirty = markDirty;

	/* ---------------------------------------------------------------------
	 * Live region
	 * ------------------------------------------------------------------- */

	var $live;

	function announce( message ) {
		if ( ! message ) {
			return;
		}
		if ( ! $live ) {
			$live = $( '<div class="ip-live" role="status" aria-live="polite"></div>' ).appendTo( '.ip-wrap' );
		}
		$live.text( '' );
		window.setTimeout( function () {
			$live.text( message );
		}, 50 );
	}

	window.industrypressAnnounce = announce;

	/* ---------------------------------------------------------------------
	 * Media picker
	 * ------------------------------------------------------------------- */

	function setMedia( $control, id, url ) {
		$control.find( '[data-ip-media-input]' ).val( id ? id : '' );
		var $preview = $control.find( '[data-ip-media-preview]' ).empty();
		if ( id && url ) {
			$( '<img alt="">' ).attr( 'src', url ).appendTo( $preview );
		}
		$control.find( '[data-ip-media-remove]' ).prop( 'hidden', ! id );
	}

	function openMedia( $control ) {
		if ( ! window.wp || ! wp.media ) {
			return;
		}
		var frame = $control.data( 'ipFrame' );
		if ( ! frame ) {
			frame = wp.media( {
				title: $control.find( '[data-ip-media-select]' ).data( 'title' ) || i18n.selectImage,
				button: { text: i18n.useImage },
				library: { type: 'image' },
				multiple: false
			} );
			frame.on( 'select', function () {
				var attachment = frame.state().get( 'selection' ).first().toJSON();
				var url = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
				setMedia( $control, attachment.id, url );
				$control.find( '[data-ip-media-input]' ).trigger( 'change' );
			} );
			$control.data( 'ipFrame', frame );
		}
		frame.open();
	}

	/* ---------------------------------------------------------------------
	 * Typography preview
	 * ------------------------------------------------------------------- */

	function updateTypographyPreview( $group ) {
		var $preview = $group.find( '[data-ip-typography-preview]' );
		if ( ! $preview.length ) {
			return;
		}
		var part = function ( name ) {
			return $group.find( '[data-part="' + name + '"]' );
		};
		var stack = part( 'family' ).find( 'option:selected' ).data( 'stack' ) || '';
		var size = parseFloat( part( 'size' ).val() );
		var line = parseFloat( part( 'line_height' ).val() );
		var spacing = parseFloat( part( 'letter_spacing' ).val() );

		$preview.css( {
			fontFamily: stack,
			fontSize: size ? Math.min( size, 48 ) + 'px' : '',
			fontWeight: part( 'weight' ).val() || '',
			lineHeight: line ? String( line ) : '',
			letterSpacing: isNaN( spacing ) ? '' : spacing + 'em',
			textTransform: part( 'transform' ).val() || ''
		} );
	}

	/* ---------------------------------------------------------------------
	 * Settings search
	 * ------------------------------------------------------------------- */

	function initSearch() {
		var $wrap = $( '[data-ip-search]' );
		var $input = $wrap.find( 'input[type="search"]' );
		var $results = $wrap.find( '.ip-search-results' );
		var index = data.searchIndex || [];
		var active = -1;

		if ( ! $input.length ) {
			return;
		}

		function close() {
			$results.prop( 'hidden', true ).empty();
			$input.attr( 'aria-expanded', 'false' ).removeAttr( 'aria-activedescendant' );
			active = -1;
		}

		function highlight( next ) {
			var $items = $results.children( '[role="option"]' );
			if ( ! $items.length ) {
				return;
			}
			active = ( next + $items.length ) % $items.length;
			$items.attr( 'aria-selected', 'false' );
			var $item = $items.eq( active ).attr( 'aria-selected', 'true' );
			$input.attr( 'aria-activedescendant', $item.attr( 'id' ) );
			$item[ 0 ].scrollIntoView( { block: 'nearest' } );
		}

		function search() {
			var query = $.trim( $input.val() ).toLowerCase();
			if ( query.length < 2 ) {
				close();
				return;
			}
			var words = query.split( /\s+/ );
			var matches = [];

			index.forEach( function ( entry ) {
				var label = String( entry.label ).toLowerCase();
				var haystack = label + ' ' + String( entry.context || '' ).toLowerCase() + ' ' + String( entry.terms || '' ).toLowerCase();
				var all = words.every( function ( word ) {
					return haystack.indexOf( word ) !== -1;
				} );
				if ( all ) {
					var score = 0 === label.indexOf( query ) ? 0 : ( label.indexOf( query ) !== -1 ? 1 : 2 );
					matches.push( { entry: entry, score: score } );
				}
			} );

			matches.sort( function ( a, b ) {
				return a.score - b.score;
			} );

			$results.empty();
			if ( ! matches.length ) {
				$( '<li class="ip-search-empty" role="presentation"></li>' ).text( i18n.noResults || '' ).appendTo( $results );
			}
			matches.slice( 0, 12 ).forEach( function ( match, i ) {
				var $li = $( '<li role="option" aria-selected="false"></li>' ).attr( 'id', 'ip-search-option-' + i );
				var $a = $( '<a tabindex="-1"></a>' ).attr( 'href', match.entry.url );
				$a.append( $( '<span></span>' ).text( match.entry.label ) );
				$a.append( $( '<small></small>' ).text( match.entry.context || '' ) );
				$li.append( $a ).appendTo( $results );
			} );
			$results.prop( 'hidden', false );
			$input.attr( 'aria-expanded', 'true' );
			active = -1;
		}

		$input.on( 'input', search );

		$input.on( 'keydown', function ( event ) {
			if ( 'ArrowDown' === event.key ) {
				event.preventDefault();
				if ( $results.prop( 'hidden' ) ) {
					search();
				}
				highlight( active + 1 );
			} else if ( 'ArrowUp' === event.key ) {
				event.preventDefault();
				highlight( active - 1 );
			} else if ( 'Enter' === event.key ) {
				var $target = $results.children( '[role="option"]' ).eq( active >= 0 ? active : 0 ).find( 'a' );
				if ( $target.length ) {
					event.preventDefault();
					go( $target.attr( 'href' ) );
				}
			} else if ( 'Escape' === event.key ) {
				if ( ! $results.prop( 'hidden' ) ) {
					event.preventDefault();
					close();
				}
			}
		} );

		$results.on( 'click', 'a', function ( event ) {
			event.preventDefault();
			go( $( this ).attr( 'href' ) );
		} );

		$( document ).on( 'click', function ( event ) {
			if ( ! $( event.target ).closest( '[data-ip-search]' ).length ) {
				close();
			}
		} );

		function go( url ) {
			close();
			var link = document.createElement( 'a' );
			link.href = url;
			// Same page: scroll to the field without a reload.
			if ( link.pathname === window.location.pathname && link.search === window.location.search && link.hash ) {
				window.location.hash = link.hash;
				focusTarget();
				return;
			}
			window.location.href = url;
		}
	}

	function focusTarget() {
		var hash = window.location.hash;
		if ( ! hash || 0 !== hash.indexOf( '#ip-field-' ) ) {
			return;
		}
		var $field = $( document.getElementById( hash.slice( 1 ) ) );
		if ( ! $field.length ) {
			return;
		}
		$field.prop( 'hidden', false ).removeClass( 'is-target' );
		$field[ 0 ].scrollIntoView( { block: 'center' } );
		window.setTimeout( function () {
			$field.addClass( 'is-target' );
		}, 10 );
		var $focusable = $field.find( 'input:not([type="hidden"]), select, textarea, button' ).filter( ':visible' ).first();
		if ( $focusable.length ) {
			$focusable[ 0 ].focus( { preventScroll: true } );
		}
	}

	/* ---------------------------------------------------------------------
	 * Boot
	 * ------------------------------------------------------------------- */

	$( function () {
		var $doc = $( document );

		// Color pickers.
		$( '.ip-color-input' ).each( function () {
			var $input = $( this );
			if ( ! $.fn.wpColorPicker ) {
				return;
			}
			$input.wpColorPicker( {
				change: function () {
					window.setTimeout( function () {
						markDirty( $input );
						updateModified( $input.closest( '[data-ip-field]' ) );
					}, 0 );
				},
				clear: function () {
					markDirty( $input );
					updateModified( $input.closest( '[data-ip-field]' ) );
				}
			} );
		} );

		// Modified markers and conditional fields.
		$( '[data-ip-field]' ).each( function () {
			updateModified( $( this ) );
		} );
		refreshConditions();

		$doc.on( 'input change', '[data-ip-settings-form] :input', function () {
			if ( $( this ).is( '[data-ip-hb-move], [data-ip-hpb-type]' ) ) {
				return;
			}
			markDirty( this );
			var $field = $( this ).closest( '[data-ip-field]' );
			if ( $field.length ) {
				updateModified( $field );
			}
			refreshConditions();
		} );

		// Reset one setting.
		$doc.on( 'click', '[data-ip-reset-field]', function () {
			resetField( $( this ).closest( '[data-ip-field]' ) );
		} );

		// Confirmations on destructive buttons.
		$doc.on( 'click', '[data-ip-confirm]', function ( event ) {
			// eslint-disable-next-line no-alert
			if ( ! window.confirm( $( this ).data( 'ipConfirm' ) ) ) {
				event.preventDefault();
				event.stopImmediatePropagation();
			}
		} );

		// Unsaved changes warning.
		// Saving one settings form still warns about unsaved changes in another
		// form on the same page; reset, preset and import forms do not warn.
		$doc.on( 'submit', 'form', function () {
			submitting = this;
		} );
		$( window ).on( 'beforeunload', function ( event ) {
			var lost = dirty && ! submitting;
			if ( submitting && $( submitting ).is( '[data-ip-settings-form]' ) ) {
				lost = $( '[data-ip-settings-form].is-dirty' ).not( submitting ).length > 0;
			}
			if ( lost ) {
				event.preventDefault();
				event.originalEvent.returnValue = i18n.unsaved || '';
				return i18n.unsaved || '';
			}
		} );

		// Media control.
		$doc.on( 'click', '[data-ip-media-select]', function () {
			openMedia( $( this ).closest( '[data-ip-media]' ) );
		} );
		$doc.on( 'click', '[data-ip-media-remove]', function () {
			var $control = $( this ).closest( '[data-ip-media]' );
			setMedia( $control, 0, '' );
			$control.find( '[data-ip-media-input]' ).trigger( 'change' );
			$control.find( '[data-ip-media-select]' ).trigger( 'focus' );
		} );

		// Typography previews.
		$( '.ip-typography' ).each( function () {
			updateTypographyPreview( $( this ) );
		} );
		$doc.on( 'input change', '.ip-typography [data-part]', function () {
			updateTypographyPreview( $( this ).closest( '.ip-typography' ) );
		} );

		// Mobile navigation.
		$doc.on( 'click', '[data-ip-nav-toggle]', function () {
			var $toggle = $( this );
			var open = 'true' !== $toggle.attr( 'aria-expanded' );
			$toggle.attr( 'aria-expanded', open ? 'true' : 'false' );
			$( '#' + $toggle.attr( 'aria-controls' ) ).toggleClass( 'is-open', open );
		} );

		initSearch();
		focusTarget();
		$( window ).on( 'hashchange', focusTarget );
	} );
}( jQuery ) );

// Send only theme settings to a temporary preview without invoking options.php.
document.querySelectorAll( '[data-ip-preview]' ).forEach( button => {
	const dialog = button.nextElementSibling;
	const frame = dialog.querySelector( 'iframe' );
	button.addEventListener( 'click', () => {
		const preview = document.createElement( 'form' );
		preview.action = button.dataset.ipPreview;
		preview.target = frame.name;
		preview.method = 'post';
		preview.hidden = true;
		const add = ( name, value ) => {
			const field = document.createElement( 'input' );
			field.type = 'hidden';
			field.name = name;
			field.value = value;
			preview.append( field );
		};
		add( 'ip_preview_nonce', button.dataset.token );
		for ( const [ name, value ] of new FormData( button.form ) ) {
			if ( name.startsWith( 'industrypress_options[' ) ) add( name, value );
		}
		document.body.append( preview );
		dialog.showModal();
		preview.submit();
		preview.remove();
	} );
	dialog.querySelectorAll( '[data-size]' ).forEach( control => {
		control.addEventListener( 'click', () => { frame.style.width = control.dataset.size; } );
	} );
	dialog.querySelector( '[data-close]' ).addEventListener( 'click', () => dialog.close() );
	dialog.addEventListener( 'close', () => { frame.src = 'about:blank'; } );
} );
