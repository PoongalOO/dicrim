<?php
if (!defined('_ECRIRE_INC_VERSION')) return;

/**
 * Code commun aux formulaires d'édition des risques et des contenus
 */

include_spip('base/abstract_sql');
include_spip('base/objets');
include_spip('inc/autoriser');
include_spip('inc/dicrim_images');

/**
 * L'auteur connecté peut-il créer ou modifier cette fiche ?
 */
function dicrim_edition_autorisee($objet, $id) {
	return intval($id) ? autoriser('modifier', $objet, intval($id)) : autoriser('creer', $objet);
}

/**
 * Valeurs initiales d'un formulaire d'édition
 *
 * @param array $defauts  Champs de saisie et leur valeur pour une nouvelle fiche
 * @return array|bool false si la fiche n'existe pas ou n'est pas modifiable
 */
function dicrim_edition_charger($objet, $id, $defauts, $retour) {
	if (!dicrim_edition_autorisee($objet, $id)) {
		return false;
	}
	$cle = id_table_objet($objet);
	$valeurs = $defauts;
	if (intval($id)) {
		$valeurs = sql_fetsel('*', table_objet_sql($objet), $cle . '=' . intval($id));
		if (!$valeurs) {
			return false;
		}
	}
	$valeurs[$cle] = intval($id) ? intval($id) : 'nouveau';
	$valeurs['redirect'] = $retour;

	return $valeurs;
}

/**
 * Vérifications communes : titre, ordre et images
 */
function dicrim_edition_verifier($champs_images) {
	$erreurs = array();

	if (trim((string) _request('titre')) === '') {
		$erreurs['titre'] = _T('info_obligatoire');
	}
	$ordre = trim((string) _request('ordre'));
	if ($ordre !== '' && !is_numeric($ordre)) {
		$erreurs['ordre'] = _T('dicrim:erreur_ordre_numerique');
	}
	foreach ($champs_images as $champ) {
		if ($erreur = dicrim_image_verifier($champ)) {
			$erreurs[$champ] = $erreur;
		}
	}

	return $erreurs;
}

/**
 * Lire l'ordre saisi. Zéro est une valeur valable.
 */
function dicrim_edition_ordre($defaut) {
	$ordre = trim((string) _request('ordre'));

	return $ordre === '' ? $defaut : intval($ordre);
}

/**
 * Enregistrer une fiche et ses images
 *
 * On passe par l'API d'édition de SPIP, qui gère les révisions, les pipelines
 * et l'invalidation du cache des pages publiques.
 *
 * @param string $genre  « risque » ou « contenu »
 */
function dicrim_edition_traiter($genre, $id, $champs, $champs_images, $retour) {
	$objet = 'dicrim_' . $genre;
	$cle = id_table_objet($objet);
	$id = intval($id);
	$nouveau = !$id;

	if (!dicrim_edition_autorisee($objet, $id)) {
		return array('message_erreur' => _T('dicrim:erreur_autorisation'));
	}

	include_spip('action/editer_objet');
	if ($nouveau) {
		include_spip('inc/session');
		$id = intval(objet_inserer($objet, null, array('id_auteur' => intval(session_get('id_auteur')))));
		if (!$id) {
			return array('message_erreur' => _T('dicrim:erreur_creation_' . $genre));
		}
	}

	// Une nouvelle image l'emporte sur la case « supprimer »
	$anciennes = sql_fetsel($champs_images, table_objet_sql($objet), $cle . '=' . $id);
	$echec_image = false;
	foreach ($champs_images as $champ) {
		if (dicrim_image_envoyee($champ)) {
			if ($nom = dicrim_image_ranger($champ, $genre . '_' . $id)) {
				$champs[$champ] = $nom;
			} else {
				$echec_image = true;
			}
		} elseif (_request('supprimer_' . $champ) === 'oui') {
			$champs[$champ] = '';
		}
	}

	if ($erreur = objet_modifier($objet, $id, $champs)) {
		spip_log("Enregistrement de $objet $id : $erreur", 'dicrim');
		return array('message_erreur' => _T('dicrim:erreur_modification_' . $genre));
	}

	foreach ($champs_images as $champ) {
		if (isset($champs[$champ]) && $anciennes[$champ] !== $champs[$champ]) {
			dicrim_image_supprimer($champ, $anciennes[$champ]);
		}
	}

	if ($echec_image) {
		return array('message_erreur' => _T('dicrim:erreur_envoi_image'), $cle => $id);
	}

	$retours = array(
		'message_ok' => _T('dicrim:' . $genre . ($nouveau ? '_cree' : '_modifie')),
		'editable' => true,
		$cle => $id
	);
	if ($retour) {
		$retours['redirect'] = $retour;
	}

	return $retours;
}
