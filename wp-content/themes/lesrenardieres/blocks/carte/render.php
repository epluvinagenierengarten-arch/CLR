<?php
/**
 * Rendu côté serveur du bloc « Carte des Renardières ».
 *
 * @var array $attributes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$url     = isset( $attributes['umapUrl'] ) ? trim( $attributes['umapUrl'] ) : '';
$address = isset( $attributes['address'] ) ? trim( $attributes['address'] ) : '';

if ( '' !== $url && 0 === strpos( $url, 'https://' ) ) {
	// Mode uMap.
	$embed_query = 'scaleControl=false&miniMap=false&scrollWheelZoom=false&zoomControl=true'
		. '&editMode=disabled&moreControl=true&searchControl=null&tilelayersControl=null'
		. '&embedControl=null&datalayersControl=true&onLoadPanel=none&captionBar=false';
	$src       = ( false === strpos( $url, '?' ) ) ? $url . '?' . $embed_query : $url;
	$full_link = strtok( $url, '?' );
} elseif ( '' !== $address ) {
	// Mode adresse : aucun lien uMap, la carte se base sur l'adresse.
	$src       = 'https://www.google.com/maps?q=' . rawurlencode( $address ) . '&output=embed';
	$full_link = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $address );
} else {
	return;
}

$title   = ! empty( $attributes['mapTitle'] ) ? $attributes['mapTitle'] : 'Carte';
$height  = isset( $attributes['height'] ) ? absint( $attributes['height'] ) : 400;

$wrapper = get_block_wrapper_attributes( array( 'class' => 'rc-carte' ) );
?>
<figure <?php echo $wrapper; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<iframe
		class="rc-carte__iframe"
		src="<?php echo esc_url( $src ); ?>"
		title="<?php echo esc_attr( $title ); ?>"
		style="height:<?php echo (int) $height; ?>px"
		loading="lazy"
		allowfullscreen
		referrerpolicy="strict-origin-when-cross-origin"></iframe>
	<?php if ( ! empty( $attributes['showAddress'] ) && '' !== $address ) : ?>
		<figcaption class="rc-carte__adresse"><?php echo esc_html( $address ); ?></figcaption>
	<?php endif; ?>
	<?php if ( ! empty( $attributes['showLink'] ) ) : ?>
		<p class="rc-carte__lien">
			<a href="<?php echo esc_url( $full_link ); ?>" target="_blank" rel="noopener noreferrer">Ouvrir la carte en grand</a>
		</p>
	<?php endif; ?>
</figure>
