/* Holy Moda — scripts du thème */
( function () {
	'use strict';

	/* Menu mobile ------------------------------------------------------- */
	var toggle = document.querySelector( '.hm-menu-toggle' );
	var nav = document.getElementById( 'hm-nav' );
	var overlay = document.querySelector( '.hm-nav-overlay' );
	var closeBtn = document.querySelector( '.hm-nav__close' );

	// Sur mobile, le panneau et le voile sont placés directement dans <body> :
	// l'en-tête (effet verre, position sticky) ne peut plus les enfermer.
	var navHome = nav ? document.createComment( 'hm-nav' ) : null;
	var mqMobile = window.matchMedia( '(max-width: 900px)' );
	function placeNav() {
		if ( ! nav ) {
			return;
		}
		if ( mqMobile.matches ) {
			if ( nav.parentNode !== document.body ) {
				nav.parentNode.insertBefore( navHome, nav );
				document.body.appendChild( nav );
				if ( overlay ) {
					document.body.appendChild( overlay );
				}
			}
		} else if ( navHome.parentNode && nav.parentNode === document.body ) {
			navHome.parentNode.insertBefore( nav, navHome );
			navHome.parentNode.removeChild( navHome );
		}
	}
	placeNav();
	if ( mqMobile.addEventListener ) {
		mqMobile.addEventListener( 'change', placeNav );
	} else if ( mqMobile.addListener ) {
		mqMobile.addListener( placeNav );
	}

	function setMenu( open ) {
		if ( ! nav || ! toggle ) {
			return;
		}
		placeNav();
		nav.classList.toggle( 'is-open', open );
		document.documentElement.classList.toggle( 'hm-menu-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		if ( overlay ) {
			overlay.hidden = ! open;
		}
		document.documentElement.style.overflow = open ? 'hidden' : '';
		if ( open ) {
			var first = nav.querySelector( 'a' );
			if ( first ) {
				first.focus();
			}
		} else {
			toggle.focus();
		}
	}
	if ( toggle ) {
		toggle.addEventListener( 'click', function () {
			setMenu( true );
		} );
	}
	if ( closeBtn ) {
		closeBtn.addEventListener( 'click', function () {
			setMenu( false );
		} );
	}
	if ( overlay ) {
		overlay.addEventListener( 'click', function () {
			setMenu( false );
		} );
	}
	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' === e.key && nav && nav.classList.contains( 'is-open' ) ) {
			setMenu( false );
		}
	} );

	/* Filtres repliés par défaut sur mobile ----------------------------- */
	var filters = document.querySelector( '.hm-filters-toggle' );
	if ( filters && window.matchMedia( '(max-width: 900px)' ).matches ) {
		filters.removeAttribute( 'open' );
	}

	/* Variations : listes déroulantes → pastilles cliquables ------------ */
	function buildPills( select ) {
		if ( select.dataset.hmPills ) {
			return;
		}
		select.dataset.hmPills = '1';
		var cell = select.closest( 'td' ) || select.parentNode;
		cell.classList.add( 'hm-has-pills' );
		var wrap = document.createElement( 'div' );
		wrap.className = 'hm-pills';
		wrap.setAttribute( 'role', 'group' );
		var label = document.querySelector( 'label[for="' + select.id + '"]' );
		if ( label ) {
			wrap.setAttribute( 'aria-label', label.textContent.trim() );
		}
		select.parentNode.insertBefore( wrap, select );

		function render() {
			wrap.innerHTML = '';
			Array.prototype.forEach.call( select.options, function ( opt ) {
				if ( ! opt.value ) {
					return;
				}
				var b = document.createElement( 'button' );
				b.type = 'button';
				b.className = 'hm-pill';
				b.textContent = opt.textContent;
				b.disabled = opt.disabled;
				b.setAttribute( 'aria-pressed', select.value === opt.value ? 'true' : 'false' );
				b.addEventListener( 'click', function () {
					select.value = select.value === opt.value ? '' : opt.value;
					if ( window.jQuery ) {
						window.jQuery( select ).trigger( 'change' );
					} else {
						select.dispatchEvent( new Event( 'change', { bubbles: true } ) );
					}
					render();
				} );
				wrap.appendChild( b );
			} );
		}
		render();
		select.addEventListener( 'change', render );
		if ( window.jQuery ) {
			window.jQuery( select ).closest( 'form' ).on( 'woocommerce_update_variation_values reset_data', function () {
				setTimeout( render, 0 );
			} );
		}
	}
	document.querySelectorAll( '.variations_form .variations select' ).forEach( function ( s ) {
		if ( s.options.length <= 9 ) {
			buildPills( s );
		}
	} );
}() );

/* ==========================================================================
   v1.1 — effets
   ========================================================================== */
( function () {
	'use strict';
	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var header = document.querySelector( '.hm-header' );
	var indicator = document.querySelector( '.hm-indicator' );
	var label = indicator ? indicator.querySelector( '.hm-indicator__label' ) : null;
	var fill = indicator ? indicator.querySelector( '.hm-indicator__fill' ) : null;
	var dot = indicator ? indicator.querySelector( '.hm-indicator__dot' ) : null;
	var labelled = Array.prototype.slice.call( document.querySelectorAll( '[data-hm-label]' ) );
	var totop = document.querySelector( '.hm-totop' );
	var ring = totop ? totop.querySelector( '.hm-totop__ring circle' ) : null;
	var ticking = false;

	function onScroll() {
		var y = window.pageYOffset;
		var docH = document.documentElement.scrollHeight - window.innerHeight;
		if ( header ) {
			header.classList.toggle( 'is-scrolled', y > 24 );
		}
		if ( totop ) {
			totop.classList.toggle( 'is-on', y > 600 );
			if ( ring && docH > 0 ) {
				ring.style.strokeDashoffset = String( 100 - Math.min( 100, ( y / docH ) * 100 ) );
			}
		}
		if ( indicator && labelled.length ) {
			var mid = window.innerHeight * 0.35;
			var current = null;
			labelled.forEach( function ( el ) {
				var r = el.getBoundingClientRect();
				if ( r.top <= mid && r.bottom > mid ) {
					current = { el: el, r: r };
				}
			} );
			var show = !! current && current.el.getAttribute( 'data-hm-label' ) !== 'Accueil';
			indicator.classList.toggle( 'is-on', show );
			if ( show ) {
				var p = Math.max( 0, Math.min( 1, ( mid - current.r.top ) / current.r.height ) );
				var txt = current.el.getAttribute( 'data-hm-label' );
				if ( label.textContent !== txt ) {
					label.textContent = txt;
				}
				fill.style.width = ( p * 100 ) + '%';
				dot.style.left = ( p * 100 ) + '%';
			}
		}
		ticking = false;
	}
	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( onScroll );
		}
	}, { passive: true } );
	onScroll();

	if ( totop ) {
		totop.addEventListener( 'click', function () {
			window.scrollTo( { top: 0, behavior: reduce ? 'auto' : 'smooth' } );
		} );
	}

	/* Apparitions au défilement, en cascade */
	var reveals = document.querySelectorAll( '.hm-reveal' );
	reveals.forEach( function ( sec ) {
		sec.querySelectorAll( '.hm-stagger > *, .hm-stagger-products ul.products > li' ).forEach( function ( el, i ) {
			el.style.setProperty( '--n', i );
		} );
	} );
	if ( 'IntersectionObserver' in window && ! reduce ) {
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( e ) {
				if ( e.isIntersecting ) {
					e.target.classList.add( 'is-in' );
					io.unobserve( e.target );
				}
			} );
		}, { rootMargin: '0px 0px -12% 0px', threshold: 0.05 } );
		reveals.forEach( function ( el ) {
			io.observe( el );
		} );
	} else {
		reveals.forEach( function ( el ) {
			el.classList.add( 'is-in' );
		} );
	}

	/* Carrousel 3D */
	document.querySelectorAll( '.hm-carousel' ).forEach( function ( wrap ) {
		var list = wrap.querySelector( 'ul.products' );
		if ( ! list ) {
			return;
		}
		var items = Array.prototype.slice.call( list.children );
		function coverflow() {
			var box = list.getBoundingClientRect();
			var center = box.left + box.width / 2;
			items.forEach( function ( li ) {
				var r = li.getBoundingClientRect();
				var d = ( r.left + r.width / 2 - center ) / box.width;
				var a = Math.min( 1, Math.abs( d ) * 1.6 );
				li.style.setProperty( '--hm-s', ( 1 - a * 0.12 ).toFixed( 3 ) );
				li.style.setProperty( '--hm-o', ( 1 - a * 0.45 ).toFixed( 3 ) );
				li.style.setProperty( '--hm-r', reduce ? '0deg' : ( Math.max( -1, Math.min( 1, d * 2 ) ) * -10 ).toFixed( 1 ) + 'deg' );
			} );
		}
		list.addEventListener( 'scroll', function () {
			window.requestAnimationFrame( coverflow );
		}, { passive: true } );
		window.addEventListener( 'resize', coverflow );
		coverflow();
		var section = wrap.closest( 'section' );
		if ( section ) {
			section.querySelectorAll( '.hm-carousel__nav [data-dir]' ).forEach( function ( btn ) {
				btn.addEventListener( 'click', function () {
					var step = items[ 0 ] ? items[ 0 ].getBoundingClientRect().width + 22 : 300;
					list.scrollBy( { left: step * parseInt( btn.getAttribute( 'data-dir' ), 10 ), behavior: reduce ? 'auto' : 'smooth' } );
				} );
			} );
		}
	} );

	/* Diaporama de la bannière */
	var hero = document.querySelector( '.hm-hero2' );
	if ( hero ) {
		var slides = Array.prototype.slice.call( hero.querySelectorAll( '.hm-slide' ) );
		var dots = Array.prototype.slice.call( hero.querySelectorAll( '.hm-hero2__dot' ) );
		var cur = hero.querySelector( '.hm-hero2__current' );
		var pauseBtn = hero.querySelector( '.hm-hero2__pause' );
		var trail = hero.querySelector( '.hm-hero2__trail' );
		var runner = hero.querySelector( '.hm-hero2__runner' );
		var dur = ( parseInt( hero.getAttribute( 'data-duration' ), 10 ) || 7 ) * 1000;
		var index = 0;
		var timer = null;
		var remaining = dur;
		var started = 0;
		var paused = reduce;
		hero.style.setProperty( '--hm-d', ( dur / 1000 ) + 's' );

		function restartBar() {
			hero.classList.remove( 'is-running' );
			if ( trail ) {
				void trail.offsetWidth; // relance l'animation
			}
			hero.classList.add( 'is-running' );
		}
		function go( n ) {
			if ( slides.length < 2 ) {
				return;
			}
			index = ( n + slides.length ) % slides.length;
			slides.forEach( function ( s, i ) {
				s.classList.toggle( 'is-active', i === index );
				if ( i === index ) {
					s.removeAttribute( 'aria-hidden' );
				} else {
					s.setAttribute( 'aria-hidden', 'true' );
				}
			} );
			dots.forEach( function ( d, i ) {
				d.classList.toggle( 'is-active', i === index );
			} );
			if ( cur ) {
				cur.textContent = ( index < 9 ? '0' : '' ) + ( index + 1 );
				cur.style.animation = 'none';
				void cur.offsetWidth;
				cur.style.animation = '';
			}
			remaining = dur;
			schedule();
		}
		function schedule() {
			clearTimeout( timer );
			if ( paused || slides.length < 2 ) {
				return;
			}
			if ( remaining === dur ) {
				restartBar();
			}
			started = Date.now();
			timer = setTimeout( function () {
				go( index + 1 );
			}, remaining );
		}
		function setPaused( p ) {
			paused = p;
			hero.classList.toggle( 'is-paused', p );
			if ( pauseBtn ) {
				pauseBtn.setAttribute( 'aria-pressed', p ? 'true' : 'false' );
			}
			if ( p ) {
				clearTimeout( timer );
				remaining = Math.max( 0, remaining - ( Date.now() - started ) );
			} else {
				schedule();
			}
		}
		dots.forEach( function ( d ) {
			d.addEventListener( 'click', function () {
				go( parseInt( d.getAttribute( 'data-go' ), 10 ) );
			} );
		} );
		if ( pauseBtn ) {
			pauseBtn.addEventListener( 'click', function () {
				setPaused( ! paused );
			} );
		}
		hero.addEventListener( 'focusin', function ( e ) {
			if ( ! paused && e.target.closest( '.hm-slide' ) ) {
				setPaused( true );
			}
		} );
		document.addEventListener( 'visibilitychange', function () {
			if ( document.hidden && ! paused ) {
				clearTimeout( timer );
			} else if ( ! document.hidden && ! paused ) {
				schedule();
			}
		} );
		if ( reduce ) {
			hero.classList.add( 'is-paused' );
			if ( pauseBtn ) {
				pauseBtn.setAttribute( 'aria-pressed', 'true' );
			}
		}
		schedule();
		void runner;
	}
}() );

/* Bouton recherche */
( function () {
	'use strict';
	var btn = document.querySelector( '.hm-search-toggle' );
	var bar = document.getElementById( 'hm-searchbar' );
	if ( ! btn || ! bar ) {
		return;
	}
	var input = bar.querySelector( 'input[type="search"]' );
	function set( open ) {
		bar.hidden = ! open;
		btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		if ( open && input ) {
			input.focus();
		}
	}
	btn.addEventListener( 'click', function () {
		set( bar.hidden );
	} );
	bar.querySelector( '.hm-searchbar__close' ).addEventListener( 'click', function () {
		set( false );
		btn.focus();
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' === e.key && ! bar.hidden ) {
			set( false );
			btn.focus();
		}
	} );
}() );
