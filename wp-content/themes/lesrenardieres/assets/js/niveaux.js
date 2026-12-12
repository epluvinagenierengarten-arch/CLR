/**
 * Section « Choisir un niveau » (patterns/niveaux.php).
 * Les boutons 5e / 4e / 3e affichent le panneau correspondant et masquent les autres.
 * Sans JavaScript, tous les panneaux restent visibles et les boutons servent d'ancres.
 * Aucun style ici : le bouton actif reçoit la classe « is-active » (et aria-current).
 */
document.querySelectorAll( '.niveaux' ).forEach( function ( section ) {
	var liens = Array.prototype.slice.call( section.querySelectorAll( '.niveaux__boutons a[href^="#"]' ) );
	var panneaux = liens
		.map( function ( lien ) { return section.querySelector( lien.getAttribute( 'href' ) ); } )
		.filter( Boolean );

	if ( ! panneaux.length ) {
		return;
	}

	function afficher( index ) {
		liens.forEach( function ( lien, i ) {
			var actif = i === index;
			lien.closest( '.wp-block-button' ).classList.toggle( 'is-active', actif );
			if ( actif ) {
				lien.setAttribute( 'aria-current', 'true' );
			} else {
				lien.removeAttribute( 'aria-current' );
			}
		} );
		panneaux.forEach( function ( panneau, i ) {
			var masque = i !== index;
			panneau.hidden = masque;
			// Au cas où le CSS du thème donnerait un « display » au panneau (qui annulerait « hidden »).
			panneau.style.display = masque ? 'none' : '';
		} );
	}

	liens.forEach( function ( lien, i ) {
		lien.setAttribute( 'aria-controls', lien.getAttribute( 'href' ).slice( 1 ) );
		lien.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			afficher( i );
		} );
	} );

	afficher( 0 );
} );
