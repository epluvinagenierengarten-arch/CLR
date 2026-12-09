<?php
/**
 * Title: Inscription – informations
 * Slug: lesrenardieres/inscription-informations
 * Categories: lesrenardieres
 * Description: Titre « Informations », encadré avec question et texte d'introduction, puis grande photo.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"inscription-infos","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull inscription-infos">

<!-- wp:heading {"className":"inscription-infos__title"} -->
<h2 class="wp-block-heading inscription-infos__title">Informations</h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"inscription-infos__cadre","layout":{"type":"default"}} -->
<div class="wp-block-group inscription-infos__cadre">

<!-- wp:heading {"level":3,"className":"inscription-infos__question"} -->
<h3 class="wp-block-heading inscription-infos__question">Vous souhaitez inscrire votre enfant au Collège des Renardières ?</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"inscription-infos__texte"} -->
<p class="inscription-infos__texte">Retrouvez sur cette page toutes les informations nécessaires pour préparer son inscription.<br>Découvrez les différentes étapes de la procédure, les documents à fournir ainsi que les modalités de pré-inscription. Notre équipe reste à votre disposition pour vous accompagner tout au long de cette démarche.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->

<!-- wp:image {"sizeSlug":"large","className":"inscription-infos__visuel"} -->
<figure class="wp-block-image size-large inscription-infos__visuel"><img src="<?php echo esc_url( content_url( 'uploads/2026/12/grandplan_frise-scaled.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

</section>
<!-- /wp:group -->
