<?php
/**
 * Formulaire d'inscription affiché dans le pied de page.
 *
 * @package Super_Infolettre
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retourne une couleur valide, ou la couleur par défaut si elle ne l'est pas.
 *
 * @param string $couleur Couleur à vérifier.
 * @param string $defaut  Couleur de remplacement.
 * @return string
 */
function super_infolettre_couleur_valide( $couleur, $defaut ) {
	$couleur_nettoyee = sanitize_hex_color( $couleur );

	return $couleur_nettoyee ? $couleur_nettoyee : $defaut;
}

/**
 * Charge la feuille de style du formulaire et y ajoute les couleurs choisies.
 */
function super_infolettre_charger_styles() {
	wp_enqueue_style(
		'super-infolettre',
		SUPER_INFOLETTRE_URL . 'css/formulaire.css',
		array(),
		SUPER_INFOLETTRE_VERSION
	);

	$couleur_fond  = super_infolettre_couleur_valide(
		get_option( SUPER_INFOLETTRE_OPTION_COULEUR_FOND ),
		SUPER_INFOLETTRE_COULEUR_FOND_DEFAUT
	);
	$couleur_texte = super_infolettre_couleur_valide(
		get_option( SUPER_INFOLETTRE_OPTION_COULEUR_TEXTE ),
		SUPER_INFOLETTRE_COULEUR_TEXTE_DEFAUT
	);

	$styles = ".super-infolettre { background-color: $couleur_fond; color: $couleur_texte; }";
	wp_add_inline_style( 'super-infolettre', $styles );
}
add_action( 'wp_enqueue_scripts', 'super_infolettre_charger_styles' );

/**
 * Affiche le formulaire d'inscription.
 */
function super_infolettre_afficher_formulaire() {
	$titre = get_option( SUPER_INFOLETTRE_OPTION_TITRE, SUPER_INFOLETTRE_TITRE_DEFAUT );
	?>
	<section id="super-infolettre" class="super-infolettre" aria-labelledby="super-infolettre-titre">
		<h2 id="super-infolettre-titre" class="super-infolettre__titre"><?php echo esc_html( $titre ); ?></h2>

		<form class="super-infolettre__formulaire" method="post" action="">
			<p class="super-infolettre__champ">
				<label for="super-infolettre-nom">Nom</label>
				<input type="text" id="super-infolettre-nom" name="nom" maxlength="<?php echo esc_attr( SUPER_INFOLETTRE_LONGUEUR_MAX ); ?>" autocomplete="name" required>
			</p>

			<p class="super-infolettre__champ">
				<label for="super-infolettre-courriel">Courriel</label>
				<input type="email" id="super-infolettre-courriel" name="courriel" maxlength="<?php echo esc_attr( SUPER_INFOLETTRE_LONGUEUR_MAX ); ?>" autocomplete="email" required>
			</p>

			<button type="submit" class="super-infolettre__bouton">S'inscrire</button>
		</form>
	</section>
	<?php
}
add_action( 'wp_footer', 'super_infolettre_afficher_formulaire' );
