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
 * Indique si un courriel est déjà inscrit.
 *
 * @param string $courriel Courriel à chercher.
 * @return bool
 */
function super_infolettre_courriel_existe( $courriel ) {
	global $wpdb;

	$nom_table = super_infolettre_nom_table();
	$nombre    = $wpdb->get_var(
		$wpdb->prepare( "SELECT COUNT(*) FROM $nom_table WHERE courriel = %s", $courriel )
	);

	return (int) $nombre > 0;
}

/**
 * Enregistre une nouvelle inscription.
 *
 * @param string $nom      Nom de la personne.
 * @param string $courriel Courriel de la personne.
 * @return bool Vrai si l'enregistrement a réussi.
 */
function super_infolettre_inserer_inscription( $nom, $courriel ) {
	global $wpdb;

	$resultat = $wpdb->insert(
		super_infolettre_nom_table(),
		array(
			'nom'              => $nom,
			'courriel'         => $courriel,
			'date_inscription' => current_time( 'mysql' ),
		),
		array( '%s', '%s', '%s' )
	);

	return false !== $resultat;
}

/**
 * Retourne toutes les inscriptions, de la plus récente à la plus ancienne.
 *
 * @return array Liste d'objets (nom, courriel, date_inscription).
 */
function super_infolettre_obtenir_inscriptions() {
	global $wpdb;

	$nom_table = super_infolettre_nom_table();

	return $wpdb->get_results(
		"SELECT nom, courriel, date_inscription FROM $nom_table ORDER BY date_inscription DESC"
	);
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

/**
 * Supprime la table des inscriptions.
 */
function super_infolettre_supprimer_table() {
	global $wpdb;

	$nom_table = super_infolettre_nom_table();
	$wpdb->query( "DROP TABLE IF EXISTS $nom_table" );
}

/**
 * Supprime les options de l'extension.
 */
function super_infolettre_supprimer_options() {
	delete_option( SUPER_INFOLETTRE_OPTION_TITRE );
	delete_option( SUPER_INFOLETTRE_OPTION_COULEUR_FOND );
	delete_option( SUPER_INFOLETTRE_OPTION_COULEUR_TEXTE );
}
