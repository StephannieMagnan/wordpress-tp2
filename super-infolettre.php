<?php
/**
 * Plugin Name: Super Infolettre
 * Description: Gère les inscriptions à une infolettre grâce à un formulaire affiché.
 * Author:      Stéphannie Magnan
 *
 * @package Super_Infolettre
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SUPER_INFOLETTRE_CHEMIN', plugin_dir_path( __FILE__ ) );
define( 'SUPER_INFOLETTRE_URL', plugin_dir_url( __FILE__ ) );

require_once SUPER_INFOLETTRE_CHEMIN . 'includes/constantes.php';
require_once SUPER_INFOLETTRE_CHEMIN . 'includes/donnees.php';
require_once SUPER_INFOLETTRE_CHEMIN . 'includes/formulaire.php';
require_once SUPER_INFOLETTRE_CHEMIN . 'includes/administration.php';

/**
 * Prépare la base de données lorsque l'extension est activée.
 */
function super_infolettre_activer() {
	super_infolettre_creer_table();
	super_infolettre_creer_options();
}
register_activation_hook( __FILE__, 'super_infolettre_activer' );
