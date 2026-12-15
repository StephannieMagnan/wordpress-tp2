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
