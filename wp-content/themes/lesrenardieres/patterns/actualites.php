<?php
/**
 * Title: Actualité - Prochains rendez-vous
 * Slug: lesrenardieres/actualites
 * Categories: lesrenardieres
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"rdv","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull rdv">

<!-- wp:columns {"className":"rdv__columns"} -->
<div class="wp-block-columns rdv__columns">

<!-- wp:column {"width":"35%","className":"rdv__intro"} -->
<div class="wp-block-column rdv__intro" style="flex-basis:35%">

<!-- wp:paragraph {"className":"rdv__eyebrow"} -->
<p class="rdv__eyebrow">À la une</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"rdv__title"} -->
<h2 class="wp-block-heading rdv__title">Les prochains <span class="hero-orange">Rendez-vous</span></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"rdv__all"} -->
<p class="rdv__all"><a href="/agenda">Voir tout l’agenda</a></p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

<!-- wp:column {"width":"65%","className":"rdv__liste"} -->
<div class="wp-block-column rdv__liste" style="flex-basis:65%">

<!-- wp:query {"queryId":3,"query":{"perPage":3,"pages":0,"offset":0,"postType":"evenement","order":"asc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"rdv-query"} -->
<div class="wp-block-query rdv-query">

<!-- wp:post-template -->
<!-- wp:group {"className":"rdv__item"} -->
<div class="wp-block-group rdv__item">

<!-- wp:group {"className":"rdv__date"} -->
<div class="wp-block-group rdv__date">
<!-- wp:paragraph {"className":"rdv__jour","metadata":{"bindings":{"content":{"source":"renardieres/evenement","args":{"champ":"jour"}}}}} -->
<p class="rdv__jour">04</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"rdv__mois","metadata":{"bindings":{"content":{"source":"renardieres/evenement","args":{"champ":"mois"}}}}} -->
<p class="rdv__mois">Sep</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:group {"className":"rdv__infos"} -->
<div class="wp-block-group rdv__infos">
<!-- wp:post-title {"level":3,"isLink":true,"className":"rdv__nom"} /-->
<!-- wp:paragraph {"className":"rdv__meta","metadata":{"bindings":{"content":{"source":"renardieres/evenement","args":{"champ":"infos"}}}}} -->
<p class="rdv__meta">17 H - Lieu</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>Aucun événement à venir.</p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results -->

</div>
<!-- /wp:query -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

</section>
<!-- /wp:group -->