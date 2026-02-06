<?php
/**
 * Plugin Name: Ma Météo Géo-Localisée
 * Description: Affiche la température locale et une icône dynamique selon la position du visiteur.
 * Version: 1.1
 * Author: Remi
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Chargement des fichiers CSS et JS
add_action( 'wp_enqueue_scripts', 'mmg_charger_assets' );
function mmg_charger_assets() {
    wp_enqueue_style( 'mmg-style', plugins_url( '/style.css', __FILE__ ) );
    wp_enqueue_script( 'mmg-script', plugins_url( '/script.js', __FILE__ ), array(), '1.1', true );
}

// Injection du HTML dans le footer
add_action( 'wp_footer', 'mmg_afficher_widget' );
function mmg_afficher_widget() {
    ?>
    <div id="meteo-box">
        <div id="meteo-loader" class="loader"></div>
        <div id="meteo-info" class="hidden">
            <div id="meteo-icone">🌡️</div>
            <p id="meteo-temp">--°C</p>
            <p id="meteo-desc">Détection...</p>
        </div>
        <button id="meteo-refresh">Actualiser</button>
    </div>
    <?php
}