<?php
if (!defined('_ECRIRE_INC_VERSION')) return;

/**
 * Action pour éditer un contenu DICRIM
 * Cette action est maintenant principalement gérée par le formulaire
 */

function action_editer_dicrim_contenu_dist($arg=null) {
	if (is_null($arg)){
		$securiser_action = charger_fonction('securiser_action', 'inc');
		$arg = $securiser_action();
	}

	$id_dicrim_contenu = intval($arg);

	if (!autoriser('modifier', 'dicrim_contenu', $id_dicrim_contenu)) {
		include_spip('inc/minipres');
		echo minipres();
		exit;
	}

	// Cette action est maintenant principalement gérée par le formulaire
	// On garde cette fonction pour la compatibilité
	return $id_dicrim_contenu;
}