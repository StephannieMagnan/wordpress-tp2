<?php
/**
 * Panneau d'administration de l'extension.
 *
 * @package Super_Infolettre
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Ajoute le menu de l'extension dans l'administration.
 */
function super_infolettre_ajouter_menu() {
	add_menu_page(
		'Super Infolettre',
		'Super Infolettre',
		SUPER_INFOLETTRE_CAPACITE,
		SUPER_INFOLETTRE_PAGE_REGLAGES,
		'super_infolettre_afficher_reglages',
		'dashicons-email-alt'
	);

	// Renomme le premier sous-menu, qui reprend sinon le nom du menu.
	add_submenu_page(
		SUPER_INFOLETTRE_PAGE_REGLAGES,
		'Réglages de Super Infolettre',
		'Réglages',
		SUPER_INFOLETTRE_CAPACITE,
		SUPER_INFOLETTRE_PAGE_REGLAGES,
		'super_infolettre_afficher_reglages'
	);

	add_submenu_page(
		SUPER_INFOLETTRE_PAGE_REGLAGES,
		'Inscriptions à l\'infolettre',
		'Inscriptions',
		SUPER_INFOLETTRE_CAPACITE,
		SUPER_INFOLETTRE_PAGE_INSCRIPTIONS,
		'super_infolettre_afficher_inscriptions'
	);
}
add_action( 'admin_menu', 'super_infolettre_ajouter_menu' );

/**
 * Nettoie la couleur de fond avant de l'enregistrer.
 *
 * @param string $couleur Couleur soumise.
 * @return string
 */
function super_infolettre_nettoyer_couleur_fond( $couleur ) {
	return super_infolettre_couleur_valide( $couleur, SUPER_INFOLETTRE_COULEUR_FOND_DEFAUT );
}

/**
 * Nettoie la couleur du texte avant de l'enregistrer.
 *
 * @param string $couleur Couleur soumise.
 * @return string
 */
function super_infolettre_nettoyer_couleur_texte( $couleur ) {
	return super_infolettre_couleur_valide( $couleur, SUPER_INFOLETTRE_COULEUR_TEXTE_DEFAUT );
}

/**
 * Déclare les options modifiables auprès des réglages.
 */
function super_infolettre_enregistrer_reglages() {
	register_setting(
		SUPER_INFOLETTRE_GROUPE_REGLAGES,
		SUPER_INFOLETTRE_OPTION_TITRE,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'sanitize_text_field',
			'default'           => SUPER_INFOLETTRE_TITRE_DEFAUT,
		)
	);

	register_setting(
		SUPER_INFOLETTRE_GROUPE_REGLAGES,
		SUPER_INFOLETTRE_OPTION_COULEUR_FOND,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'super_infolettre_nettoyer_couleur_fond',
			'default'           => SUPER_INFOLETTRE_COULEUR_FOND_DEFAUT,
		)
	);

	register_setting(
		SUPER_INFOLETTRE_GROUPE_REGLAGES,
		SUPER_INFOLETTRE_OPTION_COULEUR_TEXTE,
		array(
			'type'              => 'string',
			'sanitize_callback' => 'super_infolettre_nettoyer_couleur_texte',
			'default'           => SUPER_INFOLETTRE_COULEUR_TEXTE_DEFAUT,
		)
	);
}
add_action( 'admin_init', 'super_infolettre_enregistrer_reglages' );

/**
 * Affiche la page des réglages.
 */
function super_infolettre_afficher_reglages() {
	if ( ! current_user_can( SUPER_INFOLETTRE_CAPACITE ) ) {
		return;
	}

	$titre         = get_option( SUPER_INFOLETTRE_OPTION_TITRE );
	$couleur_fond  = get_option( SUPER_INFOLETTRE_OPTION_COULEUR_FOND );
	$couleur_texte = get_option( SUPER_INFOLETTRE_OPTION_COULEUR_TEXTE );
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

		<?php settings_errors(); ?>

		<form method="post" action="options.php">
			<?php settings_fields( SUPER_INFOLETTRE_GROUPE_REGLAGES ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row">
						<label for="super-infolettre-titre">Titre du formulaire</label>
					</th>
					<td>
						<input type="text" id="super-infolettre-titre" class="regular-text"
							name="<?php echo esc_attr( SUPER_INFOLETTRE_OPTION_TITRE ); ?>"
							value="<?php echo esc_attr( $titre ); ?>">
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="super-infolettre-couleur-fond">Couleur de fond</label>
					</th>
					<td>
						<input type="color" id="super-infolettre-couleur-fond"
							name="<?php echo esc_attr( SUPER_INFOLETTRE_OPTION_COULEUR_FOND ); ?>"
							value="<?php echo esc_attr( $couleur_fond ); ?>">
					</td>
				</tr>
				<tr>
					<th scope="row">
						<label for="super-infolettre-couleur-texte">Couleur du texte</label>
					</th>
					<td>
						<input type="color" id="super-infolettre-couleur-texte"
							name="<?php echo esc_attr( SUPER_INFOLETTRE_OPTION_COULEUR_TEXTE ); ?>"
							value="<?php echo esc_attr( $couleur_texte ); ?>">
					</td>
				</tr>
			</table>

			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/**
 * Affiche la liste des personnes inscrites.
 */
function super_infolettre_afficher_inscriptions() {
	if ( ! current_user_can( SUPER_INFOLETTRE_CAPACITE ) ) {
		return;
	}

	$inscriptions = super_infolettre_obtenir_inscriptions();
	$format_date  = get_option( 'date_format' ) . ' ' . get_option( 'time_format' );
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

		<?php if ( empty( $inscriptions ) ) : ?>
			<p>Aucune inscription pour le moment.</p>
		<?php else : ?>
			<table class="widefat striped">
				<thead>
					<tr>
						<th scope="col">Nom</th>
						<th scope="col">Courriel</th>
						<th scope="col">Date d'inscription</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $inscriptions as $inscription ) : ?>
						<tr>
							<td><?php echo esc_html( $inscription->nom ); ?></td>
							<td><?php echo esc_html( $inscription->courriel ); ?></td>
							<td><?php echo esc_html( mysql2date( $format_date, $inscription->date_inscription ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>
	<?php
}
