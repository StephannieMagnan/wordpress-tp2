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
 * Retourne les messages affichés après une soumission, selon le statut.
 *
 * @return array
 */
function super_infolettre_messages() {
	return array(
		'succes'            => 'Merci! Votre inscription est enregistrée.',
		'nom-invalide'      => 'Veuillez entrer un nom valide.',
		'courriel-invalide' => 'Veuillez entrer un courriel valide.',
		'deja-inscrit'      => 'Ce courriel est déjà inscrit.',
		'erreur'            => 'Une erreur est survenue. Veuillez réessayer.',
	);
}

/**
 * Affiche le formulaire d'inscription.
 */
function super_infolettre_afficher_formulaire() {
	$titre    = get_option( SUPER_INFOLETTRE_OPTION_TITRE, SUPER_INFOLETTRE_TITRE_DEFAUT );
	$messages = super_infolettre_messages();
	$statut   = isset( $_GET[ SUPER_INFOLETTRE_PARAMETRE_STATUT ] )
		? sanitize_key( wp_unslash( $_GET[ SUPER_INFOLETTRE_PARAMETRE_STATUT ] ) )
		: '';
	?>
	<section id="super-infolettre" class="super-infolettre" aria-labelledby="super-infolettre-titre">
		<h2 id="super-infolettre-titre" class="super-infolettre__titre"><?php echo esc_html( $titre ); ?></h2>

		<?php if ( isset( $messages[ $statut ] ) ) : ?>
			<p class="super-infolettre__message" role="status"><?php echo esc_html( $messages[ $statut ] ); ?></p>
		<?php endif; ?>

		<form class="super-infolettre__formulaire" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="<?php echo esc_attr( SUPER_INFOLETTRE_ACTION ); ?>">
			<?php wp_nonce_field( SUPER_INFOLETTRE_ACTION, SUPER_INFOLETTRE_NONCE ); ?>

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

/**
 * Valide le nom et le courriel reçus.
 *
 * @param string $nom      Nom nettoyé.
 * @param string $courriel Courriel nettoyé.
 * @return string Statut d'erreur, ou une chaîne vide si tout est valide.
 */
function super_infolettre_valider( $nom, $courriel ) {
	if ( '' === $nom || mb_strlen( $nom ) > SUPER_INFOLETTRE_LONGUEUR_MAX ) {
		return 'nom-invalide';
	}

	if ( ! is_email( $courriel ) || strlen( $courriel ) > SUPER_INFOLETTRE_LONGUEUR_MAX ) {
		return 'courriel-invalide';
	}

	if ( super_infolettre_courriel_existe( $courriel ) ) {
		return 'deja-inscrit';
	}

	return '';
}

/**
 * Retourne à la page d'origine en indiquant le résultat de l'inscription.
 *
 * @param string $statut Clé du message à afficher.
 */
function super_infolettre_rediriger( $statut ) {
	$page_origine = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$url          = add_query_arg( SUPER_INFOLETTRE_PARAMETRE_STATUT, $statut, $page_origine );

	wp_safe_redirect( $url . '#super-infolettre' );
	exit;
}

/**
 * Traite la soumission du formulaire.
 */
function super_infolettre_traiter_inscription() {
	check_admin_referer( SUPER_INFOLETTRE_ACTION, SUPER_INFOLETTRE_NONCE );

	$nom      = isset( $_POST['nom'] ) ? sanitize_text_field( wp_unslash( $_POST['nom'] ) ) : '';
	$courriel = isset( $_POST['courriel'] ) ? sanitize_email( wp_unslash( $_POST['courriel'] ) ) : '';

	$erreur = super_infolettre_valider( $nom, $courriel );
	if ( '' !== $erreur ) {
		super_infolettre_rediriger( $erreur );
	}

	$inscription_reussie = super_infolettre_inserer_inscription( $nom, $courriel );
	super_infolettre_rediriger( $inscription_reussie ? 'succes' : 'erreur' );
}
add_action( 'admin_post_nopriv_' . SUPER_INFOLETTRE_ACTION, 'super_infolettre_traiter_inscription' );
add_action( 'admin_post_' . SUPER_INFOLETTRE_ACTION, 'super_infolettre_traiter_inscription' );
