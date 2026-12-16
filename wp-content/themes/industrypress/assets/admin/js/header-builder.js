/**
 * IndustryPress Header Builder.
 *
 * Elements are dragged between row zones (jQuery UI Sortable, bundled with
 * WordPress) or placed with the per-element "Move" menu for keyboard users.
 * The layout is serialized as JSON into a hidden input and validated again on
 * the server against the allowed rows, zones and elements.
 *
 * @package IndustryPress
 */
( function ( $ ) {
	'use strict';

	function announce( message ) {
		if ( window.industrypressAnnounce ) {
			window.industrypressAnnounce( message );
		}
	}

	function itemData( $item ) {
		var item = { id: String( $item.data( 'id' ) ) };
		$item.find( '.ip-hb-device' ).each( function () {
			item[ $( this ).data( 'device' ) ] = 'true' === $( this ).attr( 'aria-pressed' );
		} );
		return item;
	}

	function setDevices( $item, item ) {
		$item.find( '.ip-hb-device' ).each( function () {
			var device = $( this ).data( 'device' );
			var on = ! item || item[ device ] !== false;
			$( this ).attr( 'aria-pressed', on ? 'true' : 'false' ).toggleClass( 'is-off', ! on );
		} );
	}

	function serialize( $builder ) {
		var layout = {};
		$builder.find( '.ip-hb-row' ).each( function () {
			var row = $( this ).data( 'row' );
			layout[ row ] = {};
			$( this ).find( '.ip-hb-zone' ).each( function () {
				var zone = $( this ).data( 'zone' );
				layout[ row ][ zone ] = $( this ).children( '.ip-hb-item' ).map( function () {
					return itemData( $( this ) );
				} ).get();
			} );
		} );
		$builder.find( '[data-ip-hb-value]' ).val( JSON.stringify( layout ) ).trigger( 'change' );
	}

	function zoneFor( $builder, target ) {
		if ( 'pool' === target ) {
			return $builder.find( '.ip-hb-zone-pool' );
		}
		var parts = String( target ).split( ':' );
		return $builder.find( '.ip-hb-row[data-row="' + parts[ 0 ] + '"] .ip-hb-zone[data-zone="' + parts[ 1 ] + '"]' );
	}

	function applyPreset( $builder, layout ) {
		var $pool = $builder.find( '.ip-hb-zone-pool' );
		var items = {};

		$builder.find( '.ip-hb-item' ).each( function () {
			items[ $( this ).data( 'id' ) ] = $( this );
		} );

		// Everything back to the pool first, then place the preset's elements.
		$.each( items, function ( id, $item ) {
			setDevices( $item, null );
			$pool.append( $item );
		} );

		$.each( layout, function ( row, zones ) {
			$.each( zones, function ( zone, list ) {
				var $zone = zoneFor( $builder, row + ':' + zone );
				$.each( list, function ( i, item ) {
					if ( items[ item.id ] ) {
						setDevices( items[ item.id ], item );
						$zone.append( items[ item.id ] );
					}
				} );
			} );
		} );

		serialize( $builder );
	}

	function init( $builder ) {
		var $zones = $builder.find( '.ip-hb-zone' );
		var presets = {};

		try {
			presets = JSON.parse( $builder.attr( 'data-presets' ) || '{}' );
		} catch ( e ) {
			presets = {};
		}

		if ( $.fn.sortable ) {
			$zones.sortable( {
				connectWith: $zones,
				items: '> .ip-hb-item',
				cancel: 'button, select, option',
				placeholder: 'ip-hb-item-placeholder',
				tolerance: 'pointer',
				forcePlaceholderSize: true,
				over: function () {
					$( this ).addClass( 'is-drop-target' );
				},
				out: function () {
					$( this ).removeClass( 'is-drop-target' );
				},
				stop: function () {
					$zones.removeClass( 'is-drop-target' );
					serialize( $builder );
				}
			} );
		}

		// Device visibility.
		$builder.on( 'click', '.ip-hb-device', function () {
			var $button = $( this );
			var on = 'true' !== $button.attr( 'aria-pressed' );
			$button.attr( 'aria-pressed', on ? 'true' : 'false' ).toggleClass( 'is-off', ! on );
			serialize( $builder );
		} );

		// Keyboard / menu placement.
		$builder.on( 'change', '[data-ip-hb-move]', function () {
			var $select = $( this );
			var target = $select.val();
			var $zone = target ? zoneFor( $builder, target ) : $();
			$select.val( '' );
			if ( ! $zone.length ) {
				return;
			}
			var $item = $select.closest( '.ip-hb-item' );
			if ( 'pool' === target ) {
				setDevices( $item, null );
			}
			$zone.append( $item );
			serialize( $builder );
			announce( $item.find( '.ip-hb-item-label' ).text() + ' → ' + $select.find( 'option[value="' + target + '"]' ).text() );
			$select.trigger( 'focus' );
		} );

		// Presets.
		$builder.on( 'click', '[data-ip-hb-preset]', function () {
			var id = $( this ).data( 'ipHbPreset' );
			if ( presets[ id ] ) {
				applyPreset( $builder, presets[ id ] );
				announce( $( this ).text() );
			}
		} );
	}

	$( function () {
		$( '[data-ip-header-builder]' ).each( function () {
			init( $( this ) );
		} );
	} );
}( jQuery ) );
