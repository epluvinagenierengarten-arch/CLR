( function ( wp ) {
	var el = wp.element.createElement;
	var registerBlockType = wp.blocks.registerBlockType;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var TextControl = wp.components.TextControl;
	var TextareaControl = wp.components.TextareaControl;
	var RangeControl = wp.components.RangeControl;
	var ToggleControl = wp.components.ToggleControl;
	var Placeholder = wp.components.Placeholder;

	var EMBED_QUERY =
		'scaleControl=false&miniMap=false&scrollWheelZoom=false&zoomControl=true' +
		'&editMode=disabled&moreControl=true&searchControl=null&tilelayersControl=null' +
		'&embedControl=null&datalayersControl=true&onLoadPanel=none&captionBar=false';

	// Accepte une URL ou le code <iframe> complet collé depuis uMap.
	function cleanUrl( value ) {
		var match = /src=["']([^"']+)["']/i.exec( value );
		return ( match ? match[ 1 ] : value ).trim();
	}

	function embedUrl( url ) {
		if ( ! /^https:\/\//i.test( url ) ) {
			return '';
		}
		return url.indexOf( '?' ) === -1 ? url + '?' + EMBED_QUERY : url;
	}

	registerBlockType( 'renardieres/carte', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			var src = embedUrl( a.umapUrl );
			if ( ! src && a.address ) {
				src = 'https://www.google.com/maps?q=' + encodeURIComponent( a.address ) + '&output=embed';
			}

			var inspector = el(
				InspectorControls,
				null,
				el(
					PanelBody,
					{ title: 'Carte uMap', initialOpen: true },
					el( TextareaControl, {
						label: 'Lien uMap (facultatif)',
						help: 'Vide : la carte se base sur l\'adresse. Sinon, dans uMap : Partager → « Intégrer la carte dans un iframe », puis coller ici le lien ou le code.',
						value: a.umapUrl,
						onChange: function ( v ) {
							set( { umapUrl: cleanUrl( v ) } );
						},
					} ),
					el( TextControl, {
						label: 'Adresse affichée sous la carte',
						value: a.address,
						onChange: function ( v ) {
							set( { address: v } );
						},
					} ),
					el( TextControl, {
						label: 'Titre accessible de la carte',
						value: a.mapTitle,
						onChange: function ( v ) {
							set( { mapTitle: v } );
						},
					} ),
					el( RangeControl, {
						label: 'Hauteur (px)',
						value: a.height,
						min: 200,
						max: 800,
						onChange: function ( v ) {
							set( { height: v } );
						},
					} ),
					el( ToggleControl, {
						label: "Afficher l'adresse",
						checked: a.showAddress,
						onChange: function ( v ) {
							set( { showAddress: v } );
						},
					} ),
					el( ToggleControl, {
						label: 'Afficher le lien « Ouvrir la carte en grand »',
						checked: a.showLink,
						onChange: function ( v ) {
							set( { showLink: v } );
						},
					} )
				)
			);

			var content = src
				? el(
						'figure',
						{ className: 'rc-carte' },
						el( 'iframe', {
							src: src,
							title: a.mapTitle,
							style: { height: a.height + 'px', pointerEvents: 'none' },
							className: 'rc-carte__iframe',
						} ),
						a.showAddress && a.address
							? el( 'figcaption', { className: 'rc-carte__adresse' }, a.address )
							: null
				  )
				: el( Placeholder, {
						icon: 'location-alt',
						label: 'Carte des Renardières',
						instructions:
							'Renseigne une adresse ou un lien uMap dans le panneau de droite.',
				  } );

			return el( 'div', useBlockProps(), inspector, content );
		},
		save: function () {
			return null; // rendu côté serveur (render.php)
		},
	} );
} )( window.wp );
