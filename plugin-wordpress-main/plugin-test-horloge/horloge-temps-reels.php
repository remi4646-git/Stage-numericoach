<?php
/**
 * Plugin Name: Horloge Temps Réel
 * Description: Affiche l'heure en direct en haut à droite du site.
 * Version: 1.0
 * Author: Remi
 */

if ( ! defined( 'ABSPATH' ) ) exit; // Sécurité


 // Ajout du conteneur HTML dans le footer ou le header

add_action( 'wp_footer', 'htr_ajouter_balise_horloge' );
function htr_ajouter_balise_horloge() {
    echo '<div id="horloge-temps-reel"></div>';
}


 // Chargement du CSS et du JavaScript

add_action( 'wp_enqueue_scripts', 'htr_charger_assets' );
function htr_charger_assets() {
    // Injection du JS
    wp_enqueue_script( 
        'htr-script', 
        plugins_url( '/horloge.js', __FILE__ ), 
        array(), 
        '1.0', 
        true 
    );

    
    $custom_css = "
        #horloge-temps-reel {
            position: fixed;
            top: 20px;
            right: 20px;
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            padding: 10px 15px;
            border-radius: 5px;
            font-family: monospace;
            z-index: 9999;
            font-size: 16px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }";
    wp_add_inline_style( 'admin-bar', $custom_css ); // On attache au style existant
}