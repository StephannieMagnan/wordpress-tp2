<?php
/**
 * Accès à la table des inscriptions et aux options de l'extension.
 *
 * @package Super_Infolettre
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retourne le nom de la table, avec le préfixe du site.
 *
 * @return string
 */
function super_infolettre_nom_table() {
	global $wpdb;

	return $wpdb->prefix . SUPER_INFOLETTRE_TABLE;
}

/**
 * Crée la table des inscriptions ou la met à jour.
 */
function super_infolettre_creer_table() {
	global $wpdb;

	$nom_table      = super_infolettre_nom_table();
	$longueur_max   = SUPER_INFOLETTRE_LONGUEUR_MAX;
	$jeu_caracteres = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE $nom_table (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		nom varchar($longueur_max) NOT NULL,
		courriel varchar($longueur_max) NOT NULL,
		date_inscription datetime NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY courriel (courriel)
	) $jeu_caracteres;";

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );
}

/**
 * Crée les options avec leurs valeurs par défaut.
 * add_option() ne remplace pas une option qui existe déjà.
 */
function super_infolettre_creer_options() {
	add_option( SUPER_INFOLETTRE_OPTION_TITRE, SUPER_INFOLETTRE_TITRE_DEFAUT );
	add_option( SUPER_INFOLETTRE_OPTION_COULEUR_FOND, SUPER_INFOLETTRE_COULEUR_FOND_DEFAUT );
	add_option( SUPER_INFOLETTRE_OPTION_COULEUR_TEXTE, SUPER_INFOLETTRE_COULEUR_TEXTE_DEFAUT );
}
