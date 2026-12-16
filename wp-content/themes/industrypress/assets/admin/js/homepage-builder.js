/**
 * IndustryPress Homepage Builder.
 *
 * Adds, duplicates, removes, reorders and edits homepage sections. Each
 * section is a group of ordinary form fields named
 * industrypress_options[homepage_sections][<id>][<key>], so the order of the
 * rows in the form is the order the sections are saved in.
 *
 * @package IndustryPress
 */
( function ( $ ) {
	'use strict';

	var settings = window.industrypressHomepage || { i18n: {} };
	var i18n = settings.i18n || {};

	function announce( message ) {
		if ( window.industrypressAnnounce ) {
			window.industrypressAnnounce( message );
		}
	}

	function markDirty() {
		if ( window.industrypressMarkDirty ) {
			window.industrypressMarkDirty();
		}
	}

	function newId() {
		return 's' + Date.now().toString( 36 ) + Math.random().toString( 36 ).slice( 2, 6 );
	}

	function rowId( $row ) {
		return String( $row.find( 'input[name$="[id]"]' ).first().val() );
	}

	function initColors( $scope ) {
		if ( ! $.fn.wpColorPicker ) {
			return;
		}
		$scope.find( '.ip-color-input' ).each( function () {
			if ( $( this ).closest( '.wp-picker-container' ).length ) {
				return;
			}
			$( this ).wpColorPicker( {
				change: markDirty,
				clear: markDirty
			} );
		} );
	}

	/**
	 * Show only the fields that apply to the row's section type.
	 */
	function applyType( $row ) {
		var type = String( $row.attr( 'data-type' ) );
		$row.find( '[data-types]' ).each( function () {
			var types = String( $( this ).attr( 'data-types' ) ).split( ' ' );
			$( this ).prop( 'hidden', types.indexOf( type ) === -1 );
		} );
	}

	function updateTitle( $row ) {
		var title = $.trim( $row.find( '[data-ip-hps-title-input]' ).val() || '' );
		$row.find( '[data-ip-hps-title]' ).text( title || i18n.noTitle || '' );
	}

	function setOpen( $row, open ) {
		$row.toggleClass( 'is-open', open );
		$row.find( '[data-ip-hps-toggle]' ).attr( 'aria-expanded', open ? 'true' : 'false' );
	}

	/**
	 * Set a row's field from a value, by section key.
	 */
	function setField( $row, id, key, value ) {
		var $input = $row.find( '[name$="[' + id + '][' + key + ']"]' );
		if ( ! $input.length ) {
			return;
		}
		if ( $input.is( ':checkbox' ) ) {
			$input.prop( 'checked', !! value && '0' !== value );
		} else {
			$input.val( null === value || undefined === value ? '' : String( value ) );
		}
	}

	function init( $builder ) {
		var $list = $builder.find( '[data-ip-hpb-list]' );
		var $empty = $builder.find( '[data-ip-hpb-empty]' );
		var template = $builder.find( '[data-ip-hpb-template]' ).html() || '';
		var defaults = {};

		try {
			defaults = JSON.parse( $builder.find( '[data-ip-hpb-defaults]' ).text() || '{}' );
		} catch ( e ) {
			defaults = {};
		}

		function refreshEmpty() {
			$empty.prop( 'hidden', $list.children( '[data-ip-hps]' ).length > 0 );
		}

		/**
		 * Build a new row of a section type from the template.
		 */
		function createRow( type ) {
			var id = newId();
			var $row = $( $.parseHTML( $.trim( template.split( '__ID__' ).join( id ) ) ) ).filter( '[data-ip-hps]' );
			var $option = $builder.find( '[data-ip-hpb-type] option[value="' + type + '"]' );
			var values = defaults[ type ] || {};

			$row.attr( 'data-type', type );
			$row.find( '[data-ip-hps-type]' ).val( type );
			$row.find( '[data-ip-hps-type-label]' ).text( $option.text() );
			$row.find( '[data-ip-hps-description]' ).text( $option.data( 'description' ) || '' );

			$.each( values, function ( key, value ) {
				if ( 'id' !== key && 'type' !== key ) {
					setField( $row, id, key, value );
				}
			} );
			$row.toggleClass( 'is-disabled', ! values.enabled );

			applyType( $row );
			updateTitle( $row );
			return $row;
		}

		if ( $.fn.sortable ) {
			$list.sortable( {
				items: '> [data-ip-hps]',
				handle: '.ip-hps-handle, .ip-hps-type, .ip-hps-title',
				placeholder: 'ip-hps-placeholder',
				axis: 'y',
				tolerance: 'pointer',
				stop: function () {
					markDirty();
				}
			} );
		}

		$list.children( '[data-ip-hps]' ).each( function () {
			applyType( $( this ) );
		} );

		// Add.
		$builder.on( 'click', '[data-ip-hpb-add]', function () {
			var type = $builder.find( '[data-ip-hpb-type]' ).val();
			var $row = createRow( type );
			$list.append( $row );
			initColors( $row );
			setOpen( $row, true );
			refreshEmpty();
			markDirty();
			$row[ 0 ].scrollIntoView( { block: 'nearest' } );
			$row.find( '[data-ip-hps-title-input]' ).trigger( 'focus' );
		} );

		// Duplicate.
		$builder.on( 'click', '[data-ip-hps-duplicate]', function () {
			var $source = $( this ).closest( '[data-ip-hps]' );
			var sourceId = rowId( $source );
			var $row = createRow( String( $source.attr( 'data-type' ) ) );
			var id = rowId( $row );
			var prefix = '[' + sourceId + '][';

			$source.find( '[name]' ).each( function () {
				var name = this.name;
				var at = name.indexOf( prefix );
				if ( -1 === at || /\[(id|type)\]$/.test( name ) ) {
					return;
				}
				var key = name.slice( at + prefix.length, -1 );
				setField( $row, id, key, $( this ).is( ':checkbox' ) ? this.checked : $( this ).val() );
			} );

			$row.toggleClass( 'is-disabled', ! $source.find( '[data-ip-hps-enabled]' ).prop( 'checked' ) );
			updateTitle( $row );
			$source.after( $row );
			initColors( $row );
			setOpen( $row, true );
			markDirty();
			$row.find( '[data-ip-hps-title-input]' ).trigger( 'focus' );
		} );

		// Remove.
		$builder.on( 'click', '[data-ip-hps-remove]', function () {
			// eslint-disable-next-line no-alert
			if ( ! window.confirm( i18n.confirmRemove || '' ) ) {
				return;
			}
			var $row = $( this ).closest( '[data-ip-hps]' );
			var $next = $row.next( '[data-ip-hps]' ).length ? $row.next( '[data-ip-hps]' ) : $row.prev( '[data-ip-hps]' );
			$row.remove();
			refreshEmpty();
			markDirty();
			if ( $next.length ) {
				$next.find( '[data-ip-hps-toggle]' ).trigger( 'focus' );
			} else {
				$builder.find( '[data-ip-hpb-type]' ).trigger( 'focus' );
			}
		} );

		// Move up / down.
		$builder.on( 'click', '[data-ip-hps-move]', function () {
			var $button = $( this );
			var $row = $button.closest( '[data-ip-hps]' );
			var direction = parseInt( $button.data( 'ipHpsMove' ), 10 );
			if ( direction < 0 && $row.prev( '[data-ip-hps]' ).length ) {
				$row.insertBefore( $row.prev( '[data-ip-hps]' ) );
			} else if ( direction > 0 && $row.next( '[data-ip-hps]' ).length ) {
				$row.insertAfter( $row.next( '[data-ip-hps]' ) );
			} else {
				return;
			}
			$button.trigger( 'focus' );
			markDirty();
			announce( i18n.moved || '' );
		} );

		// Expand / collapse.
		$builder.on( 'click', '[data-ip-hps-toggle]', function () {
			var $row = $( this ).closest( '[data-ip-hps]' );
			setOpen( $row, ! $row.hasClass( 'is-open' ) );
		} );

		$builder.on( 'click', '[data-ip-hpb-expand]', function () {
			var open = '1' === String( $( this ).data( 'ipHpbExpand' ) );
			$list.children( '[data-ip-hps]' ).each( function () {
				setOpen( $( this ), open );
			} );
		} );

		// Live title and enabled state.
		$builder.on( 'input', '[data-ip-hps-title-input]', function () {
			updateTitle( $( this ).closest( '[data-ip-hps]' ) );
		} );

		$builder.on( 'change', '[data-ip-hps-enabled]', function () {
			$( this ).closest( '[data-ip-hps]' ).toggleClass( 'is-disabled', ! this.checked );
		} );

		refreshEmpty();
	}

	$( function () {
		$( '[data-ip-homepage-builder]' ).each( function () {
			init( $( this ) );
		} );
	} );
}( jQuery ) );
