<?php
/**
 * Template Name: Page Relooking Meubles
 *
 * Placer ce fichier dans le dossier de votre thème enfant Blocksy.
 * Dans WordPress admin : Pages > Relooking Meubles > Attributs > choisir ce modèle.
 *
 * Requiert :
 *  - CPT UI : post type "meuble" (slug : meuble)
 *  - CPT UI : taxonomie "categorie-meuble" (4 termes)
 *  - CPT UI : taxonomie "disponibilite" (dont le terme "a-personnaliser")
 *
 * @package Hiermat
 */

get_header();
?>

<main class="relooking-page">

  <!-- ── EN-TÊTE PAGE ──────────────────────────────────────── -->
  <section class="relooking-hero">
    <p class="relooking-label">Hiermat — Atelier</p>
    <h1 class="relooking-title">Relooking Meubles</h1>
    <p class="relooking-sub">
      Chaque pièce est sélectionnée, restaurée et patinée à la main dans notre atelier.
    </p>
  </section>


  <!-- ── BLOC FRAÎCHEMENT CHINÉES ──────────────────────────── -->
  <?php
  $a_personnaliser = new WP_Query( array(
      'post_type'      => 'meuble',
      'posts_per_page' => -1,
      'post_status'    => 'publish',
      'orderby'        => 'date',
      'order'          => 'DESC',
      'tax_query'      => array(
          array(
              'taxonomy' => 'disponibilite',
              'field'    => 'slug',
              'terms'    => 'a-personnaliser',
          ),
      ),
  ) );

  if ( $a_personnaliser->have_posts() ) :
  ?>

  <section class="relooking-chine">
    <div class="chine-header">
      <p class="chine-label">Fraîchement chinées</p>
      <h2 class="chine-title">À personnaliser</h2>
      <p class="chine-sub">
        Ces pièces viennent d'arriver à l'atelier — elles attendent leur transformation.
      </p>
    </div>

    <div class="chine-grid">

      <?php while ( $a_personnaliser->have_posts() ) : $a_personnaliser->the_post();

          // Catégorie du meuble
          $cats      = wp_get_post_terms( get_the_ID(), 'categorie-meuble' );
          $cat_label = ( ! empty( $cats ) && ! is_wp_error( $cats ) ) ? $cats[0]->name : '';
      ?>

        <article class="chine-card">
          <a href="<?php the_permalink(); ?>" class="chine-card-link" aria-label="<?php the_title_attribute(); ?>">

            <div class="chine-img-wrap">
              <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'medium_large', array( 'class' => 'chine-img', 'alt' => get_the_title() ) ); ?>
              <?php else : ?>
                <div class="chine-img-placeholder">Hiermat</div>
              <?php endif; ?>
              <span class="hiermat-badge statut-a-personnaliser">À personnaliser</span>
            </div>

            <div class="chine-info">
              <?php if ( $cat_label ) : ?>
                <p class="chine-cat"><?php echo esc_html( $cat_label ); ?></p>
              <?php endif; ?>
              <h3 class="chine-name"><?php the_title(); ?></h3>
              <?php if ( has_excerpt() ) : ?>
                <p class="chine-excerpt"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 12 ) ); ?></p>
              <?php endif; ?>
              <span class="chine-voir">Voir la fiche →</span>
            </div>

          </a>
        </article>

      <?php endwhile; wp_reset_postdata(); ?>

    </div><!-- .chine-grid -->
  </section>

  <?php endif; ?>


  <!-- ── GRILLE 4 CATÉGORIES ───────────────────────────────── -->
  <?php
  $categories = get_terms( array(
      'taxonomy'   => 'categorie-meuble',
      'hide_empty' => false,
      'orderby'    => 'name',
      'order'      => 'ASC',
  ) );

  if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) :
  ?>

  <section class="relooking-categories">
    <div class="categories-header">
      <p class="categories-label">Explorer par type</p>
      <h2 class="categories-title">Nos catégories</h2>
    </div>

    <div class="categories-grid">

      <?php foreach ( $categories as $cat ) :

          // Image représentative = première fiche publiée de la catégorie
          $cat_query = new WP_Query( array(
              'post_type'      => 'meuble',
              'posts_per_page' => 1,
              'post_status'    => 'publish',
              'orderby'        => 'rand',
              'tax_query'      => array(
                  array(
                      'taxonomy' => 'categorie-meuble',
                      'field'    => 'term_id',
                      'terms'    => $cat->term_id,
                  ),
              ),
          ) );
      ?>

        <a href="<?php echo esc_url( get_term_link( $cat ) ); ?>" class="cat-card">

          <div class="cat-img-wrap">
            <?php if ( $cat_query->have_posts() ) :
                $cat_query->the_post();
                if ( has_post_thumbnail() ) :
                    the_post_thumbnail( 'medium_large', array( 'class' => 'cat-img', 'alt' => esc_attr( $cat->name ) ) );
                else : ?>
                    <div class="cat-img-placeholder">Hiermat</div>
                <?php endif;
                wp_reset_postdata();
            else : ?>
                <div class="cat-img-placeholder">Hiermat</div>
            <?php endif; ?>
            <div class="cat-overlay"></div>
          </div>

          <div class="cat-info">
            <h3 class="cat-name"><?php echo esc_html( $cat->name ); ?></h3>
            <span class="cat-count">
              <?php echo absint( $cat->count ); ?> meuble<?php echo $cat->count > 1 ? 's' : ''; ?>
            </span>
          </div>

        </a>

      <?php endforeach; ?>

    </div><!-- .categories-grid -->
  </section>

  <?php endif; ?>

</main>

<?php get_footer(); ?>
