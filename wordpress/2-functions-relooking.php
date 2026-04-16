<?php
/**
 * Hiermat — Relooking Meubles
 * Coller ce contenu à la fin de functions.php de votre thème enfant Blocksy.
 *
 * Contient :
 *  1. Fonction helper badge statut (lit la taxonomie "disponibilite")
 *  2. Enqueue CSS de la page relooking
 *
 * NOTE : Le Custom Post Type "meuble" et les taxonomies sont gérés par CPT UI.
 *        Ne pas les déclarer ici.
 */


/* ═══════════════════════════════════════════════════════════
   1. BADGE STATUT — fonction helper
   ═══════════════════════════════════════════════════════════
   Lit le premier terme de la taxonomie "disponibilite"
   et retourne un <span> HTML avec la bonne classe CSS.

   Utilisation dans un template :
       echo hiermat_badge_statut( get_the_ID() );
   ═══════════════════════════════════════════════════════════ */

function hiermat_badge_statut( $post_id = null ) {

    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }

    // Lire le terme de la taxonomie "disponibilite"
    $terms = wp_get_post_terms( $post_id, 'disponibilite' );

    if ( empty( $terms ) || is_wp_error( $terms ) ) {
        return '';
    }

    $term  = $terms[0];
    $slug  = $term->slug;   // ex: "a-personnaliser", "disponible", "reserve", "deja-vendu"
    $label = $term->name;   // ex: "A personnaliser", "Disponible", "Réservé", "Déjà vendu"

    return sprintf(
        '<span class="hiermat-badge statut-%s">%s</span>',
        esc_attr( $slug ),
        esc_html( $label )
    );
}


/* ═══════════════════════════════════════════════════════════
   2. ENQUEUE CSS de la page relooking
   ═══════════════════════════════════════════════════════════
   Chargé uniquement sur la page utilisant ce template.
   get_stylesheet_directory_uri() pointe vers le thème enfant.
   ═══════════════════════════════════════════════════════════ */

function hiermat_enqueue_relooking_assets() {

    if ( ! is_page_template( '3-page-relooking-meubles.php' ) ) {
        return;
    }

    wp_enqueue_style(
        'hiermat-relooking',
        get_stylesheet_directory_uri() . '/4-relooking-style.css',
        array(),
        '1.0.0'
    );
}
add_action( 'wp_enqueue_scripts', 'hiermat_enqueue_relooking_assets' );
