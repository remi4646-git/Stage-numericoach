<?php
/**
 * Plugin Name: Mon Mode Sombre
 * Description: Ajoute un bouton pour basculer en mode nuit.
 * Version: 1.0
 * Author : Remi 
 *  */

// 1. Charger les assets (CSS et JS)
add_action( 'wp_enqueue_scripts', 'mms_charger_assets' );
function mms_charger_assets() {
    wp_enqueue_style( 'mms-style', plugins_url( '/style.css', __FILE__ ) );
    wp_enqueue_script( 'mms-script', plugins_url( '/script.js', __FILE__ ), array(), '1.0', true );
}

// 2. Ajouter le bouton flottant
add_action( 'wp_footer', 'mms_ajouter_bouton' );
function mms_ajouter_bouton() {
    echo '<button id="dark-mode-toggle" class="mms-btn">🌙</button>';
}