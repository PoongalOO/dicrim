<?php
if (!defined('_ECRIRE_INC_VERSION')) return;

/**
 * Filtres et fonctions des squelettes DICRIM
 */

include_spip('inc/filtres');
include_spip('inc/dicrim_images');

/**
 * Libellé d'un type de risque
 */
function filtre_dicrim_libelle_type_risque($type) {
	$libelles = array(
		'naturel' => _T('dicrim:risque_naturel'),
		'technologique' => _T('dicrim:risque_technologique'),
		'transport' => _T('dicrim:risque_transport'),
		'sanitaire' => _T('dicrim:risque_sanitaire')
	);

	return isset($libelles[$type]) ? $libelles[$type] : $type;
}

/**
 * Libellé d'un type de contenu
 */
function filtre_dicrim_libelle_type_contenu($type) {
	$libelles = array(
		'sommaire' => _T('dicrim:sommaire'),
		'edito_maire' => _T('dicrim:edito_maire'),
		'quest_ce_dicrim' => _T('dicrim:quest_ce_dicrim'),
		'quest_ce_risque_majeur' => _T('dicrim:quest_ce_risque_majeur')
	);

	return isset($libelles[$type]) ? $libelles[$type] : ucfirst((string) $type);
}

/**
 * URL publique d'un risque
 */
function generer_url_dicrim_risque($id_risque, $args = '', $ancre = '') {
	return dicrim_url_fiche('risque', $id_risque, $args, $ancre);
}

/**
 * URL publique d'un contenu
 */
function generer_url_dicrim_contenu($id_contenu, $args = '', $ancre = '') {
	return dicrim_url_fiche('contenu', $id_contenu, $args, $ancre);
}

function dicrim_url_fiche($type, $id, $args = '', $ancre = '') {
	$url = generer_url_public('dicrim-' . $type, 'id_dicrim_' . $type . '=' . intval($id) . ($args ? '&' . $args : ''), true);

	return $ancre ? $url . '#' . $ancre : $url;
}

/**
 * Le PDF peut-il être généré ? Il faut le plugin SpiPDF.
 */
function dicrim_pdf_disponible() {
	return (bool) test_plugin_actif('spipdf');
}

/**
 * URL du PDF, ou de la version imprimable si SpiPDF n'est pas actif
 */
function dicrim_url_pdf() {
	return dicrim_pdf_disponible()
		? generer_url_public('spipdf', 'spipdf=dicrim-pdf&nom_fichier=dicrim', true)
		: generer_url_public('dicrim-pdf', '', true);
}

/**
 * Libellé du lien vers le PDF ou la version imprimable
 */
function dicrim_libelle_pdf() {
	return dicrim_pdf_disponible() ? _T('dicrim:telecharger_pdf') : _T('dicrim:version_imprimable');
}

/**
 * Pages publiées du DICRIM dans l'ordre de lecture :
 * les contenus fixes, puis les risques.
 *
 * @return array Liste de tableaux (type, id, titre)
 */
function dicrim_pages_ordonnees() {
	include_spip('base/abstract_sql');
	$pages = array();
	foreach (array('contenu', 'risque') as $type) {
		$cle = 'id_dicrim_' . $type;
		$lignes = sql_allfetsel(
			$cle . ', titre',
			'spip_dicrim_' . $type . 's',
			'statut=' . sql_quote('publie'),
			'',
			'ordre, ' . $cle
		);
		foreach ($lignes as $ligne) {
			$pages[] = array('type' => $type, 'id' => intval($ligne[$cle]), 'titre' => $ligne['titre']);
		}
	}

	return $pages;
}

/**
 * Page voisine dans l'ordre de lecture
 *
 * @param string $type  « risque » ou « contenu »
 * @param int $id
 * @param int $sens  -1 pour la page précédente, 1 pour la suivante
 * @return array Tableau (url, titre), vide s'il n'y a pas de page voisine
 */
function dicrim_page_voisine($type, $id, $sens) {
	include_spip('inc/texte');
	$pages = dicrim_pages_ordonnees();
	foreach ($pages as $rang => $page) {
		if ($page['type'] === $type && $page['id'] === intval($id)) {
			$cible = $rang + intval($sens);
			if (!isset($pages[$cible])) {
				return array();
			}

			return array(
				'url' => dicrim_url_fiche($pages[$cible]['type'], $pages[$cible]['id']),
				'titre' => typo($pages[$cible]['titre'])
			);
		}
	}

	return array();
}

/**
 * Balise <img> d'un logo ou d'une vignette, ou '' s'il n'y en a pas
 *
 * @param int $id
 * @param string $type  « risque » ou « contenu »
 * @param string $genre  « logo » ou « vignette »
 */
function dicrim_balise_image($id, $type, $genre, $classe, $style) {
	$type = ($type === 'risque') ? 'risque' : 'contenu';
	$champ = $genre . '_' . $type;
	$fiche = sql_fetsel(array('titre', $champ), 'spip_dicrim_' . $type . 's', 'id_dicrim_' . $type . '=' . intval($id));
	$chemin = $fiche ? dicrim_image_chemin($champ, $fiche[$champ]) : '';
	if (!$chemin) {
		return '';
	}

	// La date du fichier évite de garder l'ancienne image dans le cache du navigateur
	return '<img src="' . attribut_html($chemin . '?' . filemtime($chemin)) . '"'
		. ' class="' . $classe . '" alt="' . attribut_html($fiche['titre']) . '" style="' . $style . '" />';
}

/**
 * Afficher le logo d'un risque ou d'un contenu
 */
function filtre_dicrim_afficher_logo($id, $type = 'risque') {
	return dicrim_balise_image(
		$id,
		$type,
		'logo',
		'logo-dicrim-' . $type . '-custom',
		'max-width: 200px; height: auto; border-radius: 8px; display: block; margin: 15px auto;'
	);
}

/**
 * Afficher la vignette d'un risque ou d'un contenu
 */
function filtre_dicrim_afficher_vignette($id, $type = 'risque') {
	return dicrim_balise_image(
		$id,
		$type,
		'vignette',
		'vignette-dicrim-' . $type,
		'max-width: 250px; height: auto; border-radius: 8px;'
	);
}
