<?php
/**
 * Nettoie la base de données lorsque l'extension est désinstallée.
 *
 * @package Super_Infolettre
 */

// WordPress définit cette constante seulement lors d'une vraie désinstallation.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

require_once plugin_dir_path( __FILE__ ) . 'includes/constantes.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/donnees.php';

super_infolettre_supprimer_table();
super_infolettre_supprimer_options();
