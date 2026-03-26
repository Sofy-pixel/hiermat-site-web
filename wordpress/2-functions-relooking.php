<?php
/**
 * Hiermat — Relooking Meubles
 * Coller ce contenu à la fin de functions.php de votre thème (ou thème enfant).
 *
 * Contient :
 *  1. Custom Post Type "meubles"
 *  2. Fonction helper badge statut
 *  3. Enqueue CSS + JS du filtre
 */


/* ═══════════════════════════════════════════════════════════
   1. CUSTOM POST TYPE — MEUBLES
   ═══════════════════════════════════════════════════════════ */

function hiermat_register_cpt_meubles() {

    $labels = array(
        'name'               => 'Meubles',
        'singular_name'      => 'Meuble',
        'menu_name'          => 'Meubles',
        'add_new'            => 'Ajouter un meuble',
        'add_new_item'       => 'Ajouter un nouveau meuble',
        'edit_item'          => 'Modifier le meuble',
        'new_item'           => 'Nouveau meuble',
        'view_item'          => 'Voir le meuble',
        'search_items'       => 'Rechercher un meuble',
        'not_found'          => 'Aucun meuble trouvé',
        'not_found_in_trash' => 'Aucun meuble dans la corbeille',
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'meubles' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-archive',   // icône armoire
        'supports'           => array( 'title', 'thumbnail', 'excerpt' ),
        'show_in_rest'       => true,  // compatibilité Gutenberg
    );

    register_post_type( 'meuble', $args );
}
add_action( 'init', 'hiermat_register_cpt_meubles' );


/* ═══════════════════════════════════════════════════════════
   2. BADGE STATUT — fonction helper
   ═══════════════════════════════════════════════════════════
   Utilisation dans un template :
       echo hiermat_badge_statut( get_the_ID() );
   ═══════════════════════════════════════════════════════════ */

function hiermat_badge_statut( $post_id = null ) {

    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }

    // Lire le champ ACF (retourne la valeur ex: "disponible")
    $statut = get_field( 'statut_meuble', $post_id );

    if ( ! $statut ) {
        return '';
    }

    // Correspondance valeur ACF → étiquette affichée
    $labels = array(
        'disponible' => 'Disponible',
        'reserve'    => 'Réservé',
        'vendu'      => 'Vendu',
        'en_cours'   => 'En cours',
    );

    $label = isset( $labels[ $statut ] ) ? $labels[ $statut ] : ucfirst( $statut );

    // Retourne le HTML du badge (échappé)
    return sprintf(
        '<span class="hiermat-badge statut-%s">%s</span>',
        esc_attr( $statut ),
        esc_html( $label )
    );
}


/* ═══════════════════════════════════════════════════════════
   3. ENQUEUE CSS & JS de la page relooking
   ═══════════════════════════════════════════════════════════ */

function hiermat_enqueue_relooking_assets() {

    // Charger uniquement sur la page relooking (template ciblé)
    if ( ! is_page_template( 'page-relooking-meubles.php' ) ) {
        return;
    }

    // CSS badges + grille
    wp_enqueue_style(
        'hiermat-relooking',
        get_template_directory_uri() . '/4-relooking-style.css',
        array(),
        '1.0.0'
    );

    // JS filtre côté client (inline, pas de fichier séparé nécessaire)
    $js = "
    document.addEventListener('DOMContentLoaded', function() {
        var filterType   = document.getElementById('filter-type');
        var filterStatut = document.getElementById('filter-statut');
        var cards        = document.querySelectorAll('.meuble-card');
        var countEl      = document.getElementById('meuble-count');

        function applyFilters() {
            var type   = filterType   ? filterType.value   : '';
            var statut = filterStatut ? filterStatut.value : '';
            var visible = 0;

            cards.forEach(function(card) {
                var cardType   = card.getAttribute('data-type')   || '';
                var cardStatut = card.getAttribute('data-statut') || '';

                var matchType   = !type   || cardType   === type;
                var matchStatut = !statut || cardStatut === statut;

                if (matchType && matchStatut) {
                    card.style.display = '';
                    visible++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (countEl) {
                countEl.textContent = visible + (visible > 1 ? ' meubles' : ' meuble');
            }
        }

        if (filterType)   filterType.addEventListener('change', applyFilters);
        if (filterStatut) filterStatut.addEventListener('change', applyFilters);

        applyFilters();
    });
    ";

    wp_add_inline_script( 'hiermat-relooking-filter', $js );

    // Script vide pour accrocher le JS inline (évite de créer un fichier .js séparé)
    wp_register_script( 'hiermat-relooking-filter', '', array(), '1.0.0', true );
    wp_enqueue_script( 'hiermat-relooking-filter' );
}
add_action( 'wp_enqueue_scripts', 'hiermat_enqueue_relooking_assets' );
