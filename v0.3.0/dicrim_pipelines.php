<?php
if (!defined('_ECRIRE_INC_VERSION')) return;

/**
 * Pipelines du plugin DICRIM
 */

/**
 * Rappeler l'objet du document au bas de la page de gestion
 */
function dicrim_affiche_milieu($flux) {
	if (isset($flux['args']['exec']) && $flux['args']['exec'] === 'dicrim_gestion') {
		$flux['data'] .= '<div class="dicrim-info"><p>' . _T('dicrim:dicrim_description') . '</p></div>';
	}

	return $flux;
}
