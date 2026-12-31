<?php
if (!defined('_ECRIRE_INC_VERSION')) return;

/**
 * Gestion des logos et vignettes du DICRIM
 *
 * Les fichiers sont rangés dans IMG/dicrim/, hors du dossier du plugin,
 * pour survivre à ses mises à jour.
 */

// Poids maximal d'une image, en octets
if (!defined('_DICRIM_IMAGE_POIDS_MAX')) {
	define('_DICRIM_IMAGE_POIDS_MAX', 1048576);
}

/**
 * Sous-dossier de rangement de chaque champ image
 *
 * @return array champ => sous-dossier de IMG/dicrim/
 */
function dicrim_images_dossiers() {
	return array(
		'logo_risque' => 'logos_risques',
		'vignette_risque' => 'vignettes_risques',
		'logo_contenu' => 'logos_contenus',
		'vignette_contenu' => 'vignettes_contenus',
	);
}

/**
 * Chemin d'une image enregistrée, ou '' si le fichier est introuvable
 */
function dicrim_image_chemin($champ, $fichier) {
	$dossiers = dicrim_images_dossiers();
	if (!$fichier || !isset($dossiers[$champ])) {
		return '';
	}
	$relatif = 'dicrim/' . $dossiers[$champ] . '/' . basename($fichier);
	if (is_file(_DIR_IMG . $relatif)) {
		return _DIR_IMG . $relatif;
	}

	// Avant la 0.3.0, les images étaient dans le dossier du plugin
	return (string) find_in_path('img/' . $relatif);
}

/**
 * Dossier de rangement d'un champ, créé si nécessaire
 */
function dicrim_image_dossier($champ) {
	include_spip('inc/flock');
	$dossiers = dicrim_images_dossiers();
	$base = sous_repertoire(_DIR_IMG, 'dicrim');

	return $base ? sous_repertoire($base, $dossiers[$champ]) : '';
}

/**
 * Fichier envoyé pour un champ, ou null si aucun fichier n'a été choisi
 */
function dicrim_image_envoyee($champ) {
	if (
		!isset($_FILES[$champ]['error'])
		|| is_array($_FILES[$champ]['error'])
		|| $_FILES[$champ]['error'] === UPLOAD_ERR_NO_FILE
	) {
		return null;
	}

	return $_FILES[$champ];
}

/**
 * Extension d'après le contenu réel du fichier, ou '' si le format est refusé
 */
function dicrim_image_extension($fichier) {
	$extensions = array(IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif');
	$infos = @getimagesize($fichier);

	return ($infos && isset($extensions[$infos[2]])) ? $extensions[$infos[2]] : '';
}

/**
 * Vérifier l'image envoyée pour un champ
 *
 * @return string Message d'erreur, ou '' si tout va bien
 */
function dicrim_image_verifier($champ) {
	$envoi = dicrim_image_envoyee($champ);
	if (!$envoi) {
		return '';
	}
	$genre = (strpos($champ, 'logo') === 0) ? 'logo' : 'vignette';

	if (
		in_array($envoi['error'], array(UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE))
		|| $envoi['size'] > _DICRIM_IMAGE_POIDS_MAX
	) {
		return _T('dicrim:erreur_taille_' . $genre);
	}
	if ($envoi['error'] !== UPLOAD_ERR_OK) {
		return _T('dicrim:erreur_envoi_image');
	}
	if (!dicrim_image_extension($envoi['tmp_name'])) {
		return _T('dicrim:erreur_format_' . $genre);
	}

	return '';
}

/**
 * Ranger l'image envoyée pour un champ
 *
 * @param string $champ  Champ image
 * @param string $prefixe  Début du nom de fichier, par exemple « risque_12 »
 * @return string Nom du fichier rangé, ou '' en cas d'échec
 */
function dicrim_image_ranger($champ, $prefixe) {
	$envoi = dicrim_image_envoyee($champ);
	$extension = $envoi ? dicrim_image_extension($envoi['tmp_name']) : '';
	$dossier = $extension ? dicrim_image_dossier($champ) : '';
	if (!$dossier) {
		return '';
	}
	$nom = $prefixe . '.' . $extension;
	if (!move_uploaded_file($envoi['tmp_name'], $dossier . $nom)) {
		spip_log("Impossible de ranger l'image $dossier$nom", 'dicrim');
		return '';
	}
	@chmod($dossier . $nom, _SPIP_CHMOD & 0666);

	return $nom;
}

/**
 * Supprimer une image de IMG/dicrim/
 */
function dicrim_image_supprimer($champ, $fichier) {
	$dossiers = dicrim_images_dossiers();
	if ($fichier && isset($dossiers[$champ])) {
		$chemin = _DIR_IMG . 'dicrim/' . $dossiers[$champ] . '/' . basename($fichier);
		if (is_file($chemin)) {
			@unlink($chemin);
		}
	}
}
