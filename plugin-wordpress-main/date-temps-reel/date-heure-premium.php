<?php
/**
 * Plugin Name: Date et Heure Temps Réel
 * Description: Affiche la date complète et l'heure en direct en haut à gauche.
 * Version: 1.0
 * Author : Remi
 */

// Charger le JavaScript
add_action( 'wp_enqueue_scripts', 'dht_charger_scripts' );
function dht_charger_scripts() {
    wp_enqueue_script( 'dht-script', plugins_url( '/script.js', __FILE__ ), array(), '1.0', true );
}

// Injecter le HTML et le CSS
add_action( 'wp_footer', 'dht_afficher_widget' );
function dht_afficher_widget() {
    echo '<div id="dht-widget">Chargement...</div>';

    echo "
    <style>
        #dht-widget {
            position: fixed;
            top: 20px;
            left: 20px; /* Position à gauche */
            background: #2c3e50; /* Bleu nuit élégant */
            color: #ffffff;
            padding: 10px 15px;
            border-radius: 5px;
            font-family: 'Segoe UI', Roboto, sans-serif;
            font-size: 13px;
            z-index: 99999;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            border-bottom: 3px solid #3498db;
            pointer-events: none;
        }

        /* Ajustement si la barre d'admin WordPress est là */
        body.admin-bar #dht-widget {
            top: 50px;
        }
    </style>";
}