<?php
/**
 * Template Name: Page Relooking Meubles
 *
 * Placer ce fichier dans le dossier de votre thème (ou thème enfant).
 * Dans WordPress admin : Pages > Ajouter > choisir ce modèle dans "Attributs de page".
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
      Filtrez par type ou par disponibilité.
    </p>
  </section>

  <!-- ── BARRE DE FILTRES ──────────────────────────────────── -->
  <section class="relooking-filters">
    <div class="filters-inner">

      <!-- Filtre type de meuble -->
      <div class="filter-group">
        <label class="filter-label" for="filter-type">Type</label>
        <select id="filter-type" class="filter-select">
          <option value="">Tous les meubles</option>
          <option value="chaise">Chaise</option>
          <option value="fauteuil">Fauteuil</option>
          <option value="table">Table</option>
          <option value="commode">Commode</option>
          <option value="armoire">Armoire</option>
          <option value="buffet">Buffet</option>
          <option value="autre">Autre</option>
        </select>
      </div>

      <!-- Filtre statut -->
      <div class="filter-group">
        <label class="filter-label" for="filter-statut">Statut</label>
        <select id="filter-statut" class="filter-select">
          <option value="">Tous les statuts</option>
          <option value="disponible">Disponible</option>
          <option value="reserve">Réservé</option>
          <option value="en_cours">En cours</option>
          <option value="vendu">Vendu</option>
        </select>
      </div>

      <!-- Compteur résultats -->
      <p class="filter-count">
        <span id="meuble-count">—</span>
      </p>

    </div>
  </section>

  <!-- ── GRILLE MEUBLES ────────────────────────────────────── -->
  <section class="relooking-grid-section">
    <div class="meubles-grid">

      <?php
      // Requête : tous les meubles publiés
      $args = array(
          'post_type'      => 'meuble',
          'posts_per_page' => -1,           // Tous les meubles
          'post_status'    => 'publish',
          'orderby'        => 'date',
          'order'          => 'DESC',
      );

      $meubles = new WP_Query( $args );

      if ( $meubles->have_posts() ) :

          while ( $meubles->have_posts() ) : $meubles->the_post();

              // Lire les champs ACF
              $type_meuble = get_field( 'type_meuble' );    // ex: "commode"
              $statut      = get_field( 'statut_meuble' );  // ex: "disponible"
              $prix        = get_field( 'prix_meuble' );    // ex: 380
              $travaux     = get_field( 'travaux_description' );

              // Étiquettes lisibles
              $type_labels = array(
                  'chaise'   => 'Chaise',
                  'fauteuil' => 'Fauteuil',
                  'table'    => 'Table',
                  'commode'  => 'Commode',
                  'armoire'  => 'Armoire',
                  'buffet'   => 'Buffet',
                  'autre'    => 'Autre',
              );
              $type_label = isset( $type_labels[ $type_meuble ] ) ? $type_labels[ $type_meuble ] : $type_meuble;
              ?>

              <article
                  class="meuble-card statut-<?php echo esc_attr( $statut ); ?>"
                  data-type="<?php echo esc_attr( $type_meuble ); ?>"
                  data-statut="<?php echo esc_attr( $statut ); ?>"
              >
                  <!-- Lien vers la fiche meuble -->
                  <a href="<?php the_permalink(); ?>" class="meuble-card-link" aria-label="<?php the_title_attribute(); ?>">

                      <!-- Image + badge superposé -->
                      <div class="meuble-img-wrap">
                          <?php if ( has_post_thumbnail() ) : ?>
                              <?php the_post_thumbnail( 'medium', array( 'class' => 'meuble-img', 'alt' => get_the_title() ) ); ?>
                          <?php else : ?>
                              <div class="meuble-img-placeholder">Hiermat</div>
                          <?php endif; ?>

                          <!-- Badge statut (généré par la fonction helper) -->
                          <?php echo hiermat_badge_statut( get_the_ID() ); ?>
                      </div>

                      <!-- Infos meuble -->
                      <div class="meuble-info">
                          <p class="meuble-type"><?php echo esc_html( $type_label ); ?></p>
                          <h2 class="meuble-title"><?php the_title(); ?></h2>

                          <?php if ( $travaux ) : ?>
                              <p class="meuble-travaux"><?php echo esc_html( wp_trim_words( $travaux, 12 ) ); ?></p>
                          <?php endif; ?>

                          <div class="meuble-footer">
                              <?php if ( $prix ) : ?>
                                  <span class="meuble-prix"><?php echo esc_html( number_format( $prix, 0, ',', ' ' ) ); ?> €</span>
                              <?php endif; ?>
                              <span class="meuble-voir">Voir la fiche →</span>
                          </div>
                      </div>

                  </a>
              </article>

              <?php
          endwhile;

          wp_reset_postdata();

      else : ?>

          <!-- État vide -->
          <div class="meubles-empty">
              <p class="empty-text">Aucun meuble trouvé.</p>
              <p class="empty-sub">Revenez bientôt, de nouvelles pièces arrivent régulièrement.</p>
          </div>

      <?php endif; ?>

    </div><!-- .meubles-grid -->
  </section>

</main>

<?php get_footer(); ?>
