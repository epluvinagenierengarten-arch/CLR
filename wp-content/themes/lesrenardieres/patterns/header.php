<?php
/**
 * Title: En-tête du site
 * Slug: lesrenardieres/header
 * Categories: header
 * Inserter: no
 */
?>
<!-- wp:group {"tagName":"header","align":"full","className":"site-header","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<header class="wp-block-group alignfull site-header">

  <!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"site-header__logo"} -->
  <figure class="wp-block-image size-full site-header__logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo.png' ) ); ?>" alt="Collège Les Renardières – Accueil"/></a></figure>
  <!-- /wp:image -->


  <!-- wp:group {"className":"site-header__actions","layout":{"type":"flex","flexWrap":"nowrap"}} -->
  <div class="wp-block-group site-header__actions">

    <!-- wp:paragraph {"className":"site-header__contact"} -->
    <p class="site-header__contact"><a href="/contact">Nous contacter</a></p>
    <!-- /wp:paragraph -->

    <!-- wp:buttons {"className":"site-header__buttons"} -->
    <div class="wp-block-buttons site-header__buttons">
      <!-- wp:button {"className":"site-header__ent"} -->
      <div class="wp-block-button site-header__ent"><a class="wp-block-button__link wp-element-button" href="#" target="_blank" rel="noreferrer noopener">Accéder à l’ENT</a></div>
      <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->

    <!-- wp:search {"label":"Rechercher","showLabel":false,"buttonText":"Rechercher","buttonPosition":"button-only","buttonUseIcon":true,"isSearchFieldHidden":true,"className":"site-header__search"} /-->

    <!-- wp:navigation {"overlayMenu":"always","className":"site-header__menu"} -->
      <!-- wp:navigation-link {"label":"L’établissement","url":"#","kind":"custom"} /-->
      <!-- wp:navigation-link {"label":"Le collège","url":"#","kind":"custom"} /-->
      <!-- wp:navigation-link {"label":"Contact","url":"#","kind":"custom"} /-->
    <!-- /wp:navigation -->

  </div>
  <!-- /wp:group -->

</header>
<!-- /wp:group -->
