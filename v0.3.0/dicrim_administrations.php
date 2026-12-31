<?php
if (!defined('_ECRIRE_INC_VERSION')) return;

include_spip('inc/meta');

/**
 * Installation/désinstallation du plugin DICRIM
 */

function dicrim_upgrade($nom_meta_base_version, $version_cible) {
	$maj = array();
	
	// Première installation : SPIP n'exécute que cette étape
	$maj['create'] = array(
		array('maj_tables', array('spip_dicrim_risques', 'spip_dicrim_contenus')),
		array('dicrim_installer_contenus_defaut')
	);

	$maj['1.0.0'] = array(
		array('maj_tables', array('spip_dicrim_risques', 'spip_dicrim_contenus'))
	);

	// 1.1.0 : les images passent du dossier du plugin à IMG/dicrim/
	$maj['1.1.0'] = array(
		array('dicrim_migrer_images')
	);

	include_spip('base/upgrade');
	maj_plugin($nom_meta_base_version, $version_cible, $maj);
}

function dicrim_vider_tables($nom_meta_base_version) {
	sql_drop_table('spip_dicrim_risques');
	sql_drop_table('spip_dicrim_contenus');

	// Suppression des logos et vignettes
	include_spip('inc/dicrim_images');
	$base = _DIR_IMG . 'dicrim/';
	foreach (dicrim_images_dossiers() as $dossier) {
		foreach ((array) glob($base . $dossier . '/*') as $fichier) {
			if (is_file($fichier)) {
				@unlink($fichier);
			}
		}
		@unlink($base . $dossier . '/.ok');
		@rmdir($base . $dossier);
	}
	@unlink($base . '.ok');
	@rmdir($base);

	effacer_meta($nom_meta_base_version);
}

/**
 * Copier dans IMG/dicrim/ les images des versions antérieures à la 0.3.0
 *
 * On cherche dans le dossier du plugin, puis dans les dossiers voisins : selon
 * la méthode de mise à jour, l'ancienne version peut être restée à côté.
 * Les fichiers d'origine sont conservés.
 */
function dicrim_migrer_images() {
	include_spip('inc/dicrim_images');

	$voisins = (array) glob(dirname(_DIR_PLUGIN_DICRIM) . '/*/img/dicrim', GLOB_ONLYDIR);
	usort($voisins, function ($a, $b) {
		return filemtime($b) - filemtime($a);
	});
	$sources = array_merge(array(_DIR_PLUGIN_DICRIM . 'img/dicrim'), $voisins);

	foreach (dicrim_images_dossiers() as $champ => $sous_dossier) {
		$table = (strpos($champ, 'risque') !== false) ? 'spip_dicrim_risques' : 'spip_dicrim_contenus';
		foreach (sql_allfetsel($champ, $table, $champ . "!=''") as $ligne) {
			$nom = basename($ligne[$champ]);
			$dossier = dicrim_image_dossier($champ);
			if (!$dossier || is_file($dossier . $nom)) {
				continue;
			}
			$copie = false;
			foreach ($sources as $source) {
				$origine = $source . '/' . $sous_dossier . '/' . $nom;
				if (is_file($origine) && ($copie = @copy($origine, $dossier . $nom))) {
					break;
				}
			}
			if (!$copie) {
				spip_log("Migration : image $sous_dossier/$nom introuvable", 'dicrim');
			}
		}
	}
}

/**
 * Installer les contenus par défaut du DICRIM
 */
function dicrim_installer_contenus_defaut() {
	// Vérifier si des contenus existent déjà
	$nb_contenus = sql_countsel('spip_dicrim_contenus');
	if ($nb_contenus > 0) {
		return; // Ne pas réinstaller si des contenus existent
	}
	
	$contenus_defaut = array(
		array(
			'titre' => 'Sommaire',
			'type_contenu' => 'sommaire',
			'ordre' => 1,
			'contenu' => 'Ce document présente les risques majeurs auxquels notre commune peut être exposée.',
			'statut' => 'publie',
			'date' => date('Y-m-d H:i:s'),
			'id_auteur' => 1
		),
		array(
			'titre' => 'Édito du Maire',
			'type_contenu' => 'edito_maire',
			'ordre' => 2,
			'contenu' => 'Chers concitoyens, ce document d\'information vous présente les risques majeurs de notre commune.',
			'statut' => 'publie',
			'date' => date('Y-m-d H:i:s'),
			'id_auteur' => 1
		),
		array(
			'titre' => 'Qu\'est-ce qu\'un DICRIM ?',
			'type_contenu' => 'quest_ce_dicrim',
			'ordre' => 3,
			'contenu' => 'Le DICRIM est un document d\'information communal sur les risques majeurs.',
			'statut' => 'publie',
			'date' => date('Y-m-d H:i:s'),
			'id_auteur' => 1
		),
		array(
			'titre' => 'Qu\'est-ce qu\'un risque majeur ?',
			'type_contenu' => 'quest_ce_risque_majeur',
			'ordre' => 4,
			'contenu' => 'Un risque majeur est caractérisé par sa faible fréquence et sa forte gravité.',
			'statut' => 'publie',
			'date' => date('Y-m-d H:i:s'),
			'id_auteur' => 1
		)
	);
	
	foreach ($contenus_defaut as $contenu) {
		sql_insertq('spip_dicrim_contenus', $contenu);
	}
}
