<?php
/**
 * Title: à la une accueil
 * Slug: lesrenardieres/alaune
 * Categories: lesrenardieres
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"actus","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull actus">

<!-- wp:paragraph {"className":"actus__eyebrow"} -->
<p class="actus__eyebrow">À la une</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"actus__title"} -->
<h2 class="wp-block-heading actus__title">Nos dernières <span class="hero-orange">actualités</span></h2>
<!-- /wp:heading -->

<!-- wp:columns {"className":"actus__columns"} -->
<div class="wp-block-columns actus__columns">

<!-- wp:column {"width":"60%"} -->
<div class="wp-block-column" style="flex-basis:60%">

<!-- wp:query {"queryId":1,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"actu-une"} -->
<div class="wp-block-query actu-une">

<!-- wp:post-template -->
<!-- wp:group {"className":"actu-une__card"} -->
<div class="wp-block-group actu-une__card">

<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"actu-une__img"} /-->

<!-- wp:group {"className":"actu-une__content"} -->
<div class="wp-block-group actu-une__content">

<!-- wp:group {"className":"actu-meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group actu-meta">
<!-- wp:post-terms {"term":"category","className":"actu-badge"} /-->
<!-- wp:post-date {"format":"j F Y"} /-->
</div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true} /-->
<!-- wp:post-excerpt {"excerptLength":15} /-->
<!-- wp:read-more {"content":"Lire l’article"} /-->

</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- /wp:post-template -->

</div>
<!-- /wp:query -->

</div>
<!-- /wp:column -->

<!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%">

<!-- wp:query {"queryId":2,"query":{"perPage":3,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"actu-liste"} -->
<div class="wp-block-query actu-liste">

<!-- wp:post-template -->
<!-- wp:group {"className":"actu-item"} -->
<div class="wp-block-group actu-item">

<!-- wp:group {"className":"actu-meta","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group actu-meta">
<!-- wp:post-terms {"term":"category"} /-->
<!-- wp:post-date {"format":"j F Y"} /-->
</div>
<!-- /wp:group -->

<!-- wp:post-title {"level":4,"isLink":true} /-->

</div>
<!-- /wp:group -->
<!-- /wp:post-template -->

</div>
<!-- /wp:query -->

<!-- wp:paragraph {"className":"actus__all"} -->
<p class="actus__all"><a href="/actualites">Toutes les actualités</a></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->