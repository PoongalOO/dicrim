<?php
if (!defined('_ECRIRE_INC_VERSION')) return;

include_spip('inc/dicrim_edition');

/**
 * Identifier le formulaire en faisant abstraction des paramètres qui ne représentent pas l'objet édité
 */
function formulaires_editer_dicrim_risque_identifier_dist($id_dicrim_risque = 'nouveau', $retour = '') {
	return json_encode(array(intval($id_dicrim_risque)));
}

function formulaires_editer_dicrim_risque_charger_dist($id_dicrim_risque = 'nouveau', $retour = '') {
	$defauts = array(
		'titre' => '',
		'descriptif' => '',
		'type_risque' => '',
		'identification' => '',
		'consequences' => '',
		'mesures_prises' => '',
		'alerte' => '',
		'consignes_securite' => '',
		'logo_risque' => '',
		'vignette_risque' => '',
		'ordre' => 10
	);

	return dicrim_edition_charger('dicrim_risque', $id_dicrim_risque, $defauts, $retour);
}

function formulaires_editer_dicrim_risque_verifier_dist($id_dicrim_risque = 'nouveau', $retour = '') {
	return dicrim_edition_verifier(array('logo_risque', 'vignette_risque'));
}

function formulaires_editer_dicrim_risque_traiter_dist($id_dicrim_risque = 'nouveau', $retour = '') {
	$champs = array(
		'titre' => trim((string) _request('titre')),
		'descriptif' => trim((string) _request('descriptif')),
		'type_risque' => trim((string) _request('type_risque')),
		'identification' => (string) _request('identification'),
		'consequences' => (string) _request('consequences'),
		'mesures_prises' => (string) _request('mesures_prises'),
		'alerte' => (string) _request('alerte'),
		'consignes_securite' => (string) _request('consignes_securite'),
		'ordre' => dicrim_edition_ordre(10)
	);

	return dicrim_edition_traiter('risque', $id_dicrim_risque, $champs, array('logo_risque', 'vignette_risque'), $retour);
}
