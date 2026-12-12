<?php
/**
 * Title: Cycle 4 – choisir un niveau (onglets)
 * Slug: lesrenardieres/niveaux
 * Categories: lesrenardieres
 * Description: Titre, boutons 5e / 4e / 3e et un panneau par niveau (photo, texte, 3 cartes). Le bouton cliqué affiche son panneau.
 */
?>
<!-- wp:group {"tagName":"section","align":"full","className":"niveaux","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull niveaux">

<!-- wp:heading {"className":"niveaux__title"} -->
<h2 class="wp-block-heading niveaux__title">Choisir un <span class="hero-orange">niveau</span></h2>
<!-- /wp:heading -->

<!-- wp:buttons {"className":"niveaux__boutons"} -->
<div class="wp-block-buttons niveaux__boutons">

<!-- wp:button {"className":"niveaux__btn"} -->
<div class="wp-block-button niveaux__btn"><a class="wp-block-button__link wp-element-button" href="#niveau-5e">5e</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"niveaux__btn"} -->
<div class="wp-block-button niveaux__btn"><a class="wp-block-button__link wp-element-button" href="#niveau-4e">4e</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"niveaux__btn"} -->
<div class="wp-block-button niveaux__btn"><a class="wp-block-button__link wp-element-button" href="#niveau-3e">3e</a></div>
<!-- /wp:button -->

</div>
<!-- /wp:buttons -->

<!-- wp:group {"anchor":"niveau-5e","className":"niveaux__panneau","layout":{"type":"default"}} -->
<div id="niveau-5e" class="wp-block-group niveaux__panneau">

<!-- wp:columns {"className":"niveaux__columns"} -->
<div class="wp-block-columns niveaux__columns">

<!-- wp:column {"className":"niveaux__media"} -->
<div class="wp-block-column niveaux__media">

<!-- wp:image {"sizeSlug":"large","className":"niveaux__visuel"} -->
<figure class="wp-block-image size-large niveaux__visuel"><img src="<?php echo esc_url( content_url( 'uploads/2026/12/recree01-scaled.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

<!-- wp:column {"className":"niveaux__contenu"} -->
<div class="wp-block-column niveaux__contenu">

<!-- wp:paragraph {"className":"niveaux__texte"} -->
<p class="niveaux__texte">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed non risus. Suspendisse lectus tortor, dignissim sit amet, adipiscing nec, ultricies sed, dolor. Cras elementum ultrices diam. Maecenas ligula massa, varius a, semper congue, euismod non, mi. Proin porttitor, orci nec nonummy molestie, enim est eleifend mi, non fermentum diam nisl sit amet erat.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- wp:group {"className":"niveaux__cartes","layout":{"type":"default"}} -->
<div class="wp-block-group niveaux__cartes">

<!-- wp:group {"className":"niveaux__carte","layout":{"type":"default"}} -->
<div class="wp-block-group niveaux__carte">

<!-- wp:heading {"level":4,"className":"niveaux__carte-titre"} -->
<h4 class="wp-block-heading niveaux__carte-titre">Début de la LV2</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"niveaux__carte-texte"} -->
<p class="niveaux__carte-texte">Les élèves commencent l’apprentissage d’une deuxième langue vivante afin de découvrir une nouvelle culture et développer leurs compétences linguistiques.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"niveaux__carte","layout":{"type":"default"}} -->
<div class="wp-block-group niveaux__carte">

<!-- wp:heading {"level":4,"className":"niveaux__carte-titre"} -->
<h4 class="wp-block-heading niveaux__carte-titre">Option latin (LCA)</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"niveaux__carte-texte"} -->
<p class="niveaux__carte-texte">Une option pour découvrir la langue et la civilisation latines, enrichir sa culture générale et mieux comprendre les origines de notre langue.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"niveaux__carte","layout":{"type":"default"}} -->
<div class="wp-block-group niveaux__carte">

<!-- wp:heading {"level":4,"className":"niveaux__carte-titre"} -->
<h4 class="wp-block-heading niveaux__carte-titre">Sorties pédagogiques</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"niveaux__carte-texte"} -->
<p class="niveaux__carte-texte">Des visites et activités en extérieur pour compléter les apprentissages, éveiller la curiosité et découvrir de nouveaux horizons.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"niveau-4e","className":"niveaux__panneau","layout":{"type":"default"}} -->
<div id="niveau-4e" class="wp-block-group niveaux__panneau">

<!-- wp:columns {"className":"niveaux__columns"} -->
<div class="wp-block-columns niveaux__columns">

<!-- wp:column {"className":"niveaux__media"} -->
<div class="wp-block-column niveaux__media">

<!-- wp:image {"sizeSlug":"large","className":"niveaux__visuel"} -->
<figure class="wp-block-image size-large niveaux__visuel"><img src="<?php echo esc_url( content_url( 'uploads/2026/12/salle_science_2-scaled.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

<!-- wp:column {"className":"niveaux__contenu"} -->
<div class="wp-block-column niveaux__contenu">

<!-- wp:paragraph {"className":"niveaux__texte"} -->
<p class="niveaux__texte">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed non risus. Suspendisse lectus tortor, dignissim sit amet, adipiscing nec, ultricies sed, dolor. Cras elementum ultrices diam. Maecenas ligula massa, varius a, semper congue, euismod non, mi. Proin porttitor, orci nec nonummy molestie, enim est eleifend mi, non fermentum diam nisl sit amet erat.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- wp:group {"className":"niveaux__cartes","layout":{"type":"default"}} -->
<div class="wp-block-group niveaux__cartes">

<!-- wp:group {"className":"niveaux__carte","layout":{"type":"default"}} -->
<div class="wp-block-group niveaux__carte">

<!-- wp:heading {"level":4,"className":"niveaux__carte-titre"} -->
<h4 class="wp-block-heading niveaux__carte-titre">Début de la LV2</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"niveaux__carte-texte"} -->
<p class="niveaux__carte-texte">Les élèves commencent l’apprentissage d’une deuxième langue vivante afin de découvrir une nouvelle culture et développer leurs compétences linguistiques.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"niveaux__carte","layout":{"type":"default"}} -->
<div class="wp-block-group niveaux__carte">

<!-- wp:heading {"level":4,"className":"niveaux__carte-titre"} -->
<h4 class="wp-block-heading niveaux__carte-titre">Option latin (LCA)</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"niveaux__carte-texte"} -->
<p class="niveaux__carte-texte">Une option pour découvrir la langue et la civilisation latines, enrichir sa culture générale et mieux comprendre les origines de notre langue.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"niveaux__carte","layout":{"type":"default"}} -->
<div class="wp-block-group niveaux__carte">

<!-- wp:heading {"level":4,"className":"niveaux__carte-titre"} -->
<h4 class="wp-block-heading niveaux__carte-titre">Sorties pédagogiques</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"niveaux__carte-texte"} -->
<p class="niveaux__carte-texte">Des visites et activités en extérieur pour compléter les apprentissages, éveiller la curiosité et découvrir de nouveaux horizons.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"niveau-3e","className":"niveaux__panneau","layout":{"type":"default"}} -->
<div id="niveau-3e" class="wp-block-group niveaux__panneau">

<!-- wp:columns {"className":"niveaux__columns"} -->
<div class="wp-block-columns niveaux__columns">

<!-- wp:column {"className":"niveaux__media"} -->
<div class="wp-block-column niveaux__media">

<!-- wp:image {"sizeSlug":"large","className":"niveaux__visuel"} -->
<figure class="wp-block-image size-large niveaux__visuel"><img src="<?php echo esc_url( content_url( 'uploads/2026/12/salle_techno_02-scaled.jpg' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->

</div>
<!-- /wp:column -->

<!-- wp:column {"className":"niveaux__contenu"} -->
<div class="wp-block-column niveaux__contenu">

<!-- wp:paragraph {"className":"niveaux__texte"} -->
<p class="niveaux__texte">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed non risus. Suspendisse lectus tortor, dignissim sit amet, adipiscing nec, ultricies sed, dolor. Cras elementum ultrices diam. Maecenas ligula massa, varius a, semper congue, euismod non, mi. Proin porttitor, orci nec nonummy molestie, enim est eleifend mi, non fermentum diam nisl sit amet erat.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:column -->

</div>
<!-- /wp:columns -->

<!-- wp:group {"className":"niveaux__cartes","layout":{"type":"default"}} -->
<div class="wp-block-group niveaux__cartes">

<!-- wp:group {"className":"niveaux__carte","layout":{"type":"default"}} -->
<div class="wp-block-group niveaux__carte">

<!-- wp:heading {"level":4,"className":"niveaux__carte-titre"} -->
<h4 class="wp-block-heading niveaux__carte-titre">Début de la LV2</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"niveaux__carte-texte"} -->
<p class="niveaux__carte-texte">Les élèves commencent l’apprentissage d’une deuxième langue vivante afin de découvrir une nouvelle culture et développer leurs compétences linguistiques.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"niveaux__carte","layout":{"type":"default"}} -->
<div class="wp-block-group niveaux__carte">

<!-- wp:heading {"level":4,"className":"niveaux__carte-titre"} -->
<h4 class="wp-block-heading niveaux__carte-titre">Option latin (LCA)</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"niveaux__carte-texte"} -->
<p class="niveaux__carte-texte">Une option pour découvrir la langue et la civilisation latines, enrichir sa culture générale et mieux comprendre les origines de notre langue.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
<!-- wp:group {"className":"niveaux__carte","layout":{"type":"default"}} -->
<div class="wp-block-group niveaux__carte">

<!-- wp:heading {"level":4,"className":"niveaux__carte-titre"} -->
<h4 class="wp-block-heading niveaux__carte-titre">Sorties pédagogiques</h4>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"niveaux__carte-texte"} -->
<p class="niveaux__carte-texte">Des visites et activités en extérieur pour compléter les apprentissages, éveiller la curiosité et découvrir de nouveaux horizons.</p>
<!-- /wp:paragraph -->

</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->

</div>
<!-- /wp:group -->

</section>
<!-- /wp:group -->
