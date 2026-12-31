<?php
if (!defined('_ECRIRE_INC_VERSION')) return;

/**
 * Autorisations du plugin DICRIM
 *
 * SPIP retire les « _ » du type avant de chercher la fonction :
 * autoriser('modifier', 'dicrim_risque') appelle autoriser_dicrimrisque_modifier().
 *
 * - administrateurs complets : tous les droits ;
 * - rédacteurs et administrateurs restreints : créer, puis modifier leurs propres
 *   fiches tant qu'elles ne sont pas publiées. La publication reste réservée
 *   aux administrateurs complets.
 */

function dicrim_autoriser() {}

function dicrim_est_admin($qui) {
	return $qui['statut'] === '0minirezo' && empty($qui['restreint']);
}

function dicrim_est_redacteur($qui) {
	return in_array($qui['statut'], array('0minirezo', '1comite'));
}

/**
 * Droit de modifier une fiche (risque ou contenu)
 */
function dicrim_peut_modifier($table, $cle, $id, $qui) {
	if (dicrim_est_admin($qui)) {
		return true;
	}
	if (!dicrim_est_redacteur($qui) || !intval($id) || !intval($qui['id_auteur'])) {
		return false;
	}
	$fiche = sql_fetsel('id_auteur, statut', $table, $cle . '=' . intval($id));

	return $fiche
		&& intval($fiche['id_auteur']) === intval($qui['id_auteur'])
		&& in_array($fiche['statut'], array('prepa', 'prop'));
}

/**
 * Droit de changer le statut : seul un administrateur complet peut publier
 */
function dicrim_peut_instituer($table, $cle, $id, $qui, $opt) {
	if (dicrim_est_admin($qui)) {
		return true;
	}
	$statut = isset($opt['statut']) ? $opt['statut'] : '';

	return in_array($statut, array('prepa', 'prop')) && dicrim_peut_modifier($table, $cle, $id, $qui);
}

// Risques
function autoriser_dicrimrisque_voir_dist($faire, $type, $id, $qui, $opt) {
	return dicrim_est_redacteur($qui);
}

function autoriser_dicrimrisque_creer_dist($faire, $type, $id, $qui, $opt) {
	return dicrim_est_redacteur($qui);
}

function autoriser_dicrimrisque_modifier_dist($faire, $type, $id, $qui, $opt) {
	return dicrim_peut_modifier('spip_dicrim_risques', 'id_dicrim_risque', $id, $qui);
}

function autoriser_dicrimrisque_instituer_dist($faire, $type, $id, $qui, $opt) {
	return dicrim_peut_instituer('spip_dicrim_risques', 'id_dicrim_risque', $id, $qui, $opt);
}

function autoriser_dicrimrisque_supprimer_dist($faire, $type, $id, $qui, $opt) {
	return dicrim_est_admin($qui);
}

// Contenus
function autoriser_dicrimcontenu_voir_dist($faire, $type, $id, $qui, $opt) {
	return dicrim_est_redacteur($qui);
}

function autoriser_dicrimcontenu_creer_dist($faire, $type, $id, $qui, $opt) {
	return dicrim_est_redacteur($qui);
}

function autoriser_dicrimcontenu_modifier_dist($faire, $type, $id, $qui, $opt) {
	return dicrim_peut_modifier('spip_dicrim_contenus', 'id_dicrim_contenu', $id, $qui);
}

function autoriser_dicrimcontenu_instituer_dist($faire, $type, $id, $qui, $opt) {
	return dicrim_peut_instituer('spip_dicrim_contenus', 'id_dicrim_contenu', $id, $qui, $opt);
}

function autoriser_dicrimcontenu_supprimer_dist($faire, $type, $id, $qui, $opt) {
	return dicrim_est_admin($qui);
}

// Page de gestion et entrée de menu
function autoriser_dicrimgestion_voir_dist($faire, $type, $id, $qui, $opt) {
	return dicrim_est_redacteur($qui);
}

function autoriser_dicrimgestion_menu_dist($faire, $type, $id, $qui, $opt) {
	return dicrim_est_redacteur($qui);
}
