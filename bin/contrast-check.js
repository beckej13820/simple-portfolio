/**
 * Rendered-page contrast check.
 *
 * Paste into the browser console on any page (or run with a browser tool).
 * It walks visible text, finds the real background behind it, and lists
 * every element below WCAG AA (4.5:1, or 3:1 for large text).
 * Text over images is listed separately, since it needs a manual look.
 */
( () => {
	const parse = ( c ) => {
		const m = c.match( /rgba?\(([^)]+)\)/ );
		if ( ! m ) return null;
		const [ r, g, b, a = 1 ] = m[ 1 ].split( /[ ,/]+/ ).filter( Boolean ).map( Number );
		return { r, g, b, a };
	};
	const lum = ( { r, g, b } ) => {
		const f = ( v ) => ( ( v /= 255 ) <= 0.04045 ? v / 12.92 : ( ( v + 0.055 ) / 1.055 ) ** 2.4 );
		return 0.2126 * f( r ) + 0.7152 * f( g ) + 0.0722 * f( b );
	};
	const blend = ( top, bottom ) => ( {
		r: top.r * top.a + bottom.r * ( 1 - top.a ),
		g: top.g * top.a + bottom.g * ( 1 - top.a ),
		b: top.b * top.a + bottom.b * ( 1 - top.a ),
		a: 1,
	} );
	const ratio = ( a, b ) => {
		const [ hi, lo ] = [ lum( a ), lum( b ) ].sort( ( x, y ) => y - x );
		return ( hi + 0.05 ) / ( lo + 0.05 );
	};

	const background = ( el ) => {
		const layers = [];
		for ( let n = el; n; n = n.parentElement ) {
			const cs = getComputedStyle( n );
			if ( cs.backgroundImage !== 'none' && ! cs.backgroundImage.startsWith( 'linear-gradient(rgba(0, 0, 0, 0)' ) ) return { image: true };
			if ( n.classList && n.classList.contains( 'wp-block-cover' ) ) {
				const span = n.querySelector( ':scope > .wp-block-cover__background' );
				const img = n.querySelector( ':scope > img, :scope > video' );
				if ( img ) return { image: true, overlay: span && getComputedStyle( span ).backgroundColor, opacity: span && getComputedStyle( span ).opacity };
				if ( span ) {
					const sc = parse( getComputedStyle( span ).backgroundColor );
					if ( sc ) layers.push( { ...sc, a: sc.a * Number( getComputedStyle( span ).opacity ) } );
				}
			}
			const c = parse( cs.backgroundColor );
			if ( c && c.a > 0 ) {
				layers.push( c );
				if ( c.a >= 1 ) break;
			}
		}
		let bg = { r: 255, g: 255, b: 255, a: 1 };
		for ( const l of layers.reverse() ) bg = blend( l, bg );
		return { color: bg };
	};

	const fails = [];
	const overImages = [];
	let checked = 0;
	const walker = document.createTreeWalker( document.body, NodeFilter.SHOW_TEXT );
	const seen = new Set();
	while ( walker.nextNode() ) {
		const t = walker.currentNode;
		const el = t.parentElement;
		if ( ! t.textContent.trim() || seen.has( el ) || ! el.offsetParent ) continue;
		if ( el.closest( 'script,style,.screen-reader-text,[aria-hidden="true"]' ) ) continue;
		seen.add( el );
		const cs = getComputedStyle( el );
		const fg = parse( cs.color );
		const bg = background( el );
		const size = parseFloat( cs.fontSize );
		const large = size >= 24 || ( size >= 18.66 && Number( cs.fontWeight ) >= 700 );
		const label = `${ el.tagName.toLowerCase() } "${ t.textContent.trim().slice( 0, 40 ) }" in ${ el.closest( '[class*="is-style-section"]' )?.className.match( /is-style-section-\d/ )?.[ 0 ] || 'page' }`;
		if ( bg.image ) {
			overImages.push( label );
			continue;
		}
		checked++;
		const r = ratio( blend( fg, bg.color ), bg.color );
		if ( r < ( large ? 3 : 4.5 ) ) fails.push( `${ r.toFixed( 2 ) }  ${ label }  (${ cs.color } on rgb(${ Math.round( bg.color.r ) }, ${ Math.round( bg.color.g ) }, ${ Math.round( bg.color.b ) }))` );
	}
	return { checked, fails, overImages: overImages.length, overImageSamples: overImages.slice( 0, 8 ) };
} )();
