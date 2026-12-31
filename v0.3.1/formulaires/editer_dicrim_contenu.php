<?php
if (!defined('_ECRIRE_INC_VERSION')) return;

include_spip('inc/dicrim_edition');

/**
 * Identifier le formulaire en faisant abstraction des paramètres qui ne représentent pas l'objet édité
 */
function formulaires_editer_dicrim_contenu_identifier_dist($id_dicrim_contenu = 'nouveau', $retour = '') {
	return json_encode(array(intval($id_dicrim_contenu)));
}

function formulaires_editer_dicrim_contenu_charger_dist($id_dicrim_contenu = 'nouveau', $retour = '') {
	$defauts = array(
		'titre' => '',
		'type_contenu' => '',
		'contenu' => '',
		'logo_contenu' => '',
		'vignette_contenu' => '',
		'ordre' => 5
	);

	return dicrim_edition_charger('dicrim_contenu', $id_dicrim_contenu, $defauts, $retour);
}

function formulaires_editer_dicrim_contenu_verifier_dist($id_dicrim_contenu = 'nouveau', $retour = '') {
	return dicrim_edition_verifier(array('logo_contenu', 'vignette_contenu'));
}

function formulaires_editer_dicrim_contenu_traiter_dist($id_dicrim_contenu = 'nouveau', $retour = '') {
	$champs = array(
		'titre' => trim((string) _request('titre')),
		'type_contenu' => trim((string) _request('type_contenu')),
		'contenu' => (string) _request('contenu'),
		'ordre' => dicrim_edition_ordre(5)
	);

	return dicrim_edition_traiter('contenu', $id_dicrim_contenu, $champs, array('logo_contenu', 'vignette_contenu'), $retour);
}
