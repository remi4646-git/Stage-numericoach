<?php
/**
 * Plugin Name: Ma Barre d'Annonce Simple
 * Description: Affiche une barre promotionnelle en haut du site.
 * Version: 1.0
 * Author: Remi
 */

// 1. Charger le CSS
add_action( 'wp_enqueue_scripts', 'mba_charger_styles' );
function mba_charger_styles() {
    wp_enqueue_style( 
        'mba-style', 
        plugins_url( '/style.css', __FILE__ ) 
    );
}

// 2. Injecter le HTML juste après l'ouverture de la balise <body>
add_action( 'wp_body_open', 'mba_afficher_barre' );
function mba_afficher_barre() {
    echo '<div class="ma-barre-annonce">
         Profitez de -20% sur toute la boutique avec le code <strong>HELLO20</strong> !
          </div>';
}