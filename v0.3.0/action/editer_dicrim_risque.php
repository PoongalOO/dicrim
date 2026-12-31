<?php
if (!defined('_ECRIRE_INC_VERSION')) return;

/**
 * Action pour éditer un risque DICRIM
 * Cette action est maintenant principalement gérée par le formulaire
 */

function action_editer_dicrim_risque_dist($arg=null) {
	if (is_null($arg)){
		$securiser_action = charger_fonction('securiser_action', 'inc');
		$arg = $securiser_action();
	}

	$id_dicrim_risque = intval($arg);

	if (!autoriser('modifier', 'dicrim_risque', $id_dicrim_risque)) {
		include_spip('inc/minipres');
		echo minipres();
		exit;
	}

	// Cette action est maintenant principalement gérée par le formulaire
	// On garde cette fonction pour la compatibilité
	return $id_dicrim_risque;
}