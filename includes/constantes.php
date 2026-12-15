<?php
/**
 * Valeurs nommées utilisées partout dans l'extension.
 *
 * @package Super_Infolettre
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SUPER_INFOLETTRE_VERSION', '1.0.0' );

// Base de données.
define( 'SUPER_INFOLETTRE_TABLE', 'super_infolettre_inscriptions' );
define( 'SUPER_INFOLETTRE_LONGUEUR_MAX', 100 );

// Noms des options.
define( 'SUPER_INFOLETTRE_OPTION_TITRE', 'super_infolettre_titre' );
define( 'SUPER_INFOLETTRE_OPTION_COULEUR_FOND', 'super_infolettre_couleur_fond' );
define( 'SUPER_INFOLETTRE_OPTION_COULEUR_TEXTE', 'super_infolettre_couleur_texte' );

// Traitement du formulaire.
define( 'SUPER_INFOLETTRE_ACTION', 'super_infolettre_inscrire' );
define( 'SUPER_INFOLETTRE_NONCE', 'super_infolettre_nonce' );
define( 'SUPER_INFOLETTRE_PARAMETRE_STATUT', 'infolettre' );

// Administration.
define( 'SUPER_INFOLETTRE_CAPACITE', 'manage_options' );
define( 'SUPER_INFOLETTRE_PAGE_REGLAGES', 'super-infolettre' );
define( 'SUPER_INFOLETTRE_PAGE_INSCRIPTIONS', 'super-infolettre-inscriptions' );
define( 'SUPER_INFOLETTRE_GROUPE_REGLAGES', 'super_infolettre_reglages' );

// Valeurs par défaut des options.
define( 'SUPER_INFOLETTRE_TITRE_DEFAUT', 'Abonnez-vous à notre infolettre' );
define( 'SUPER_INFOLETTRE_COULEUR_FOND_DEFAUT', '#1d2327' );
define( 'SUPER_INFOLETTRE_COULEUR_TEXTE_DEFAUT', '#ffffff' );
