<?php
/**
 * Thème Les Renardières
 */

// Charge la police des titres (Cormorant Garamond) et style.css sur le site.
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'lesrenardieres-fonts',
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&display=swap',
		array(),
		null
	);
	wp_enqueue_style(
		'lesrenardieres-style',
		get_stylesheet_uri(),
		array( 'lesrenardieres-fonts' ),
		wp_get_theme()->get( 'Version' )
	);
	// Onglets 5e / 4e / 3e de la section « Choisir un niveau » (patterns/niveaux.php).
	wp_enqueue_script(
		'lesrenardieres-niveaux',
		get_theme_file_uri( 'assets/js/niveaux.js' ),
		array(),
		wp_get_theme()->get( 'Version' ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);
} );

// Applique aussi la police et style.css dans l'éditeur de site.
add_action( 'after_setup_theme', function () {
	add_editor_style( array(
		'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&display=swap',
		'style.css',
	) );
} );

// ---------- Type de contenu « Événements » ----------
add_action( 'init', function () {
	register_post_type( 'evenement', [
		'labels' => [
			'name'          => 'Événements',
			'singular_name' => 'Événement',
			'add_new_item'  => 'Ajouter un événement',
			'edit_item'     => 'Modifier l’événement',
		],
		'public'       => true,
		'has_archive'  => 'agenda',
		'rewrite'      => [ 'slug' => 'evenement' ],
		'menu_icon'    => 'dashicons-calendar-alt',
		'show_in_rest' => true,
		'supports'     => [ 'title', 'editor', 'thumbnail' ],
	] );
} );

// ---------- Formulaire date / heure / lieu ----------
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'rdv_infos', 'Informations de l’événement', function ( $post ) {
		wp_nonce_field( 'rdv_save', 'rdv_nonce' );
		$date  = get_post_meta( $post->ID, '_rdv_date', true );
		$heure = get_post_meta( $post->ID, '_rdv_heure', true );
		$lieu  = get_post_meta( $post->ID, '_rdv_lieu', true );
		?>
		<p><label>Date<br><input type="date" name="rdv_date" value="<?php echo esc_attr( $date ); ?>" required></label></p>
		<p><label>Heure<br><input type="time" name="rdv_heure" value="<?php echo esc_attr( $heure ); ?>"></label></p>
		<p><label>Lieu<br><input type="text" name="rdv_lieu" value="<?php echo esc_attr( $lieu ); ?>" class="widefat"></label></p>
		<?php
	}, 'evenement', 'normal', 'high' );
} );

add_action( 'save_post_evenement', function ( $post_id ) {
	if ( ! isset( $_POST['rdv_nonce'] ) || ! wp_verify_nonce( $_POST['rdv_nonce'], 'rdv_save' ) ) return;
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
	if ( ! current_user_can( 'edit_post', $post_id ) ) return;

	update_post_meta( $post_id, '_rdv_date',  sanitize_text_field( $_POST['rdv_date']  ?? '' ) );
	update_post_meta( $post_id, '_rdv_heure', sanitize_text_field( $_POST['rdv_heure'] ?? '' ) );
	update_post_meta( $post_id, '_rdv_lieu',  sanitize_text_field( $_POST['rdv_lieu']  ?? '' ) );
} );

// ---------- Source de données pour les blocs (jour, mois, horaire + lieu) ----------
add_action( 'init', function () {
	register_block_bindings_source( 'renardieres/evenement', [
		'label'              => 'Événement',
		'uses_context'       => [ 'postId' ],
		'get_value_callback' => function ( $args, $block ) {
			$id = $block->context['postId'] ?? get_the_ID();
			if ( ! $id ) return null;

			$date  = get_post_meta( $id, '_rdv_date', true );
			$heure = get_post_meta( $id, '_rdv_heure', true );
			$lieu  = get_post_meta( $id, '_rdv_lieu', true );
			$ts    = $date ? strtotime( $date ) : false;

			switch ( $args['champ'] ?? '' ) {
				case 'jour':
					return $ts ? wp_date( 'd', $ts ) : null;
				case 'mois':
					return $ts ? wp_date( 'M', $ts ) : null;
				case 'infos':
					$h = $heure ? str_replace( ':', ' H ', $heure ) : '';
					$h = preg_replace( '/ H 00$/', ' H', $h );
					return trim( $h . ( $h && $lieu ? ' - ' : '' ) . $lieu );
			}
			return null;
		},
	] );
} );

// ---------- Tri par date et masquage des événements passés ----------
add_filter( 'query_loop_block_query_vars', function ( $vars, $block ) {
	$class = $block->parsed_block['attrs']['className'] ?? '';
	if ( str_contains( $class, 'rdv-query' ) ) {
		$vars['meta_key']   = '_rdv_date';
		$vars['orderby']    = 'meta_value';
		$vars['order']      = 'ASC';
		$vars['meta_query'] = [ [
			'key'     => '_rdv_date',
			'value'   => wp_date( 'Y-m-d' ),
			'compare' => '>=',
			'type'    => 'DATE',
		] ];
	}
	return $vars;
}, 10, 2 );

// ---------- Bloc « Carte des Renardières » (blocks/carte) ----------
add_action( 'init', function () {
	register_block_type( get_theme_file_path( 'blocks/carte' ) );
} );

// ---------- Catégorie « Les Renardières » dans l'outil d'insertion de blocs ----------
add_action( 'init', function () {
	register_block_pattern_category( 'lesrenardieres', [
		'label'       => 'Les Renardières',
		'description' => 'Sections prêtes à l’emploi du site du collège.',
	] );
} );

// ---------- Formulaire de contact (shortcode [renardieres_formulaire]) ----------
// Le formulaire est généré à chaque affichage pour que le jeton de sécurité (nonce) reste valide.
const RENARDIERES_CONTACT_EMAIL = '0922020w@ac-versailles.fr';

add_shortcode( 'renardieres_formulaire', function () {
	$statut = isset( $_GET['contact'] ) ? sanitize_key( $_GET['contact'] ) : '';
	ob_start();
	?>
	<?php if ( 'ok' === $statut ) : ?>
		<p class="formulaire__notice formulaire__notice--ok" role="status">Merci, votre message a bien été envoyé.</p>
	<?php elseif ( 'erreur' === $statut ) : ?>
		<p class="formulaire__notice formulaire__notice--erreur" role="alert">Le message n’a pas pu être envoyé. Vérifiez les champs et réessayez.</p>
	<?php endif; ?>
	<form class="formulaire__form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="renardieres_contact">
		<input type="hidden" name="redirect" value="<?php echo esc_url( get_permalink() ); ?>">
		<?php wp_nonce_field( 'renardieres_contact', 'renardieres_contact_nonce' ); ?>

		<p class="formulaire__champ">
			<label class="screen-reader-text" for="rc-nom">Votre nom</label>
			<input id="rc-nom" type="text" name="nom" placeholder="Votre nom" autocomplete="name" required>
		</p>
		<p class="formulaire__champ">
			<label class="screen-reader-text" for="rc-email">Votre adresse email</label>
			<input id="rc-email" type="email" name="email" placeholder="Votre adresse email" autocomplete="email" required>
		</p>
		<p class="formulaire__champ">
			<label class="screen-reader-text" for="rc-message">Votre message</label>
			<textarea id="rc-message" name="message" rows="6" placeholder="Votre message" required></textarea>
		</p>

		<!-- Champ piège anti-spam : invisible pour les humains, rempli par les robots -->
		<p class="formulaire__piege" aria-hidden="true" style="position:absolute;left:-9999px">
			<label for="rc-site">Ne pas remplir</label>
			<input id="rc-site" type="text" name="site" tabindex="-1" autocomplete="off">
		</p>

		<p class="formulaire__envoyer">
			<button type="submit" class="wp-element-button">Envoyer</button>
		</p>
	</form>
	<?php
	return ob_get_clean();
} );

// Traitement de l'envoi (visiteurs connectés ou non)
function renardieres_traiter_contact() {
	$retour = wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['redirect'] ?? '' ) ), home_url( '/' ) );

	$nonce_ok = isset( $_POST['renardieres_contact_nonce'] )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['renardieres_contact_nonce'] ) ), 'renardieres_contact' );

	$nom     = sanitize_text_field( wp_unslash( $_POST['nom'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );
	$piege   = trim( wp_unslash( $_POST['site'] ?? '' ) );

	// Robot détecté : on fait comme si tout allait bien, sans envoyer.
	if ( '' !== $piege ) {
		wp_safe_redirect( add_query_arg( 'contact', 'ok', $retour ) . '#formulaire' );
		exit;
	}

	$envoye = false;
	if ( $nonce_ok && '' !== $nom && is_email( $email ) && '' !== $message ) {
		$sujet   = sprintf( '[Site du collège] Message de %s', $nom );
		$corps   = "Nom : {$nom}\nEmail : {$email}\n\nMessage :\n{$message}\n";
		$headers = array( sprintf( 'Reply-To: %s <%s>', str_replace( array( "\r", "\n", '<', '>' ), '', $nom ), $email ) );
		$envoye  = wp_mail( RENARDIERES_CONTACT_EMAIL, $sujet, $corps, $headers );
	}

	wp_safe_redirect( add_query_arg( 'contact', $envoye ? 'ok' : 'erreur', $retour ) . '#formulaire' );
	exit;
}
add_action( 'admin_post_nopriv_renardieres_contact', 'renardieres_traiter_contact' );
add_action( 'admin_post_renardieres_contact', 'renardieres_traiter_contact' );
