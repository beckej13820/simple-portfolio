/**
 * Default to the Oneonta color scheme when the design style changes.
 *
 * Go always switches to the scheme keyed "one" (its first built-in scheme)
 * when a student picks a new design style. Every design style's first
 * Oneonta scheme is keyed "oneonta_red", so select that instead.
 */
( function ( api, $ ) {
	api( 'design_style', function ( setting ) {
		setting.bind( function ( style ) {
			// Let Go's own handler run first, then override its choice.
			setTimeout( function () {
				var key = style + '-oneonta_red';
				var radio = $( '#color_scheme_control-' + key );

				if ( ! radio.length ) {
					return;
				}

				radio.prop( 'checked', true );
				api( 'color_scheme' ).set( key );
			}, 50 );
		} );
	} );
} )( wp.customize, jQuery );
