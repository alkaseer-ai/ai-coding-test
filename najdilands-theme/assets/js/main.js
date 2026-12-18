( function () {
	'use strict';

	var root = document.documentElement;
	root.classList.add( 'js' );

	/* ---------- Language switcher ---------- */
	var KEY = 'najdi_lang';
	var buttons = document.querySelectorAll( '[data-set-lang]' );
	var managed = root.getAttribute( 'data-ml' ) === '1';

	function setLang( lang ) {
		root.setAttribute( 'lang', lang );
		root.setAttribute( 'dir', lang === 'ar' ? 'rtl' : 'ltr' );
		document.body.classList.toggle( 'lang-ar', lang === 'ar' );
		document.body.classList.toggle( 'lang-en', lang === 'en' );
		buttons.forEach( function ( b ) {
			b.setAttribute( 'aria-pressed', b.getAttribute( 'data-set-lang' ) === lang ? 'true' : 'false' );
		} );
		try { localStorage.setItem( KEY, lang ); } catch ( e ) {}
	}

	if ( ! managed ) {
		var saved = null;
		try { saved = localStorage.getItem( KEY ); } catch ( e ) {}
		setLang( saved === 'en' ? 'en' : 'ar' );
		buttons.forEach( function ( b ) {
			b.addEventListener( 'click', function () {
				setLang( b.getAttribute( 'data-set-lang' ) );
			} );
		} );
	}

	/* ---------- Mobile menu ---------- */
	var toggle = document.getElementById( 'nav-toggle' );
	var nav = document.getElementById( 'primary-nav' );

	function closeMenu() {
		if ( ! toggle ) { return; }
		toggle.setAttribute( 'aria-expanded', 'false' );
		nav.classList.remove( 'open' );
	}

	if ( toggle && nav ) {
		toggle.addEventListener( 'click', function () {
			var open = toggle.getAttribute( 'aria-expanded' ) !== 'true';
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			nav.classList.toggle( 'open', open );
		} );
		nav.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) ) { closeMenu(); }
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) { closeMenu(); }
		} );
	}

	/* ---------- Smooth scroll (offset for sticky header) ---------- */
	document.addEventListener( 'click', function ( e ) {
		var a = e.target.closest( 'a[href*="#"]' );
		if ( ! a ) { return; }
		var url;
		try { url = new URL( a.href, location.href ); } catch ( err ) { return; }
		if ( url.pathname !== location.pathname || url.origin !== location.origin || ! url.hash || url.hash.length < 2 ) { return; }
		var target = document.getElementById( decodeURIComponent( url.hash.slice( 1 ) ) );
		if ( ! target ) { return; }
		e.preventDefault();
		target.scrollIntoView( { behavior: 'smooth', block: 'start' } );
		history.pushState( null, '', url.hash );
	} );

	/* ---------- Header shadow ---------- */
	var header = document.getElementById( 'site-header' );
	function onScroll() {
		if ( header ) { header.classList.toggle( 'scrolled', window.scrollY > 10 ); }
	}
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	onScroll();

	/* ---------- Scroll reveal ---------- */
	var items = document.querySelectorAll( '.reveal' );
	if ( 'IntersectionObserver' in window ) {
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( en ) {
				if ( en.isIntersecting ) {
					en.target.classList.add( 'in' );
					io.unobserve( en.target );
				}
			} );
		}, { threshold: 0.12 } );
		items.forEach( function ( el ) { io.observe( el ); } );
	} else {
		items.forEach( function ( el ) { el.classList.add( 'in' ); } );
	}
} )();
