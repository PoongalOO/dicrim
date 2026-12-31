# Plugin DICRIM pour SPIP

## Description

Le plugin **DICRIM** permet de créer et gérer un Document d'Information Communal sur les RIsques Majeurs directement dans SPIP. Il permet d'informer les habitants d'une commune des risques majeurs naturels et technologiques auxquels ils sont exposés.

## Fonctionnalités

### Objets gérés

1. **Contenus DICRIM** - Pages fixes du document
   - Sommaire
   - Édito du Maire
   - Qu'est-ce qu'un DICRIM ?
   - Qu'est-ce qu'un risque majeur ?

2. **Risques** - Gestion détaillée des risques
   - Identification du risque
   - Conséquences du risque
   - Mesures prises
   - Alerte
   - Consignes de sécurité

### Fonctionnalités principales

- **Interface de gestion unifiée** : tous les contenus dans une seule interface
- **Ordre personnalisable** : définition de l'ordre d'affichage des contenus
- **Navigation page à page** : liens « page précédente » et « page suivante » entre les fiches
- **Génération PDF** : téléchargement du DICRIM complet en PDF avec le plugin SpiPDF, ou version imprimable sans lui
- **Affichage public** : consultation en ligne du document

### Types de risques supportés

- Risques naturels (inondations, séismes, etc.)
- Risques technologiques (industries, transport de matières dangereuses)
- Risques de transport
- Risques sanitaires

## Installation

1. Télécharger le plugin dans le dossier `plugins/dicrim/`
2. Activer le plugin dans l'interface d'administration SPIP
3. Les tables seront créées automatiquement avec des contenus par défaut

### Mise à jour depuis la 0.1.0 ou la 0.2.0

Jusqu'à la 0.2.0, les logos et vignettes étaient enregistrés dans le dossier du plugin (`img/dicrim/`). La 0.3.0 les range dans `IMG/dicrim/` et copie automatiquement les anciens fichiers.

**Sauvegardez le dossier `img/dicrim/` du plugin avant de remplacer les fichiers.** Pour que la copie automatique fonctionne, ce dossier doit encore exister lors de la mise à jour, soit dans le nouveau dossier du plugin, soit dans l'ancien resté à côté. Sinon, recopiez son contenu dans `IMG/dicrim/`.

**Après avoir remplacé les fichiers, rechargez PHP ou attendez quelques secondes avant d'ouvrir la page des plugins.** Sinon, l'opcache de PHP peut encore exécuter l'ancien code : SPIP considère alors la mise à jour comme faite, mais les images ne sont pas copiées. Si l'hébergeur a désactivé `opcache.validate_timestamps`, attendre ne suffit pas : il faut recharger PHP.

**Après toute mise à jour, videz le cache de SPIP** (« Maintenance > Vider le cache »). Sinon, SPIP peut continuer à utiliser les anciens formulaires et squelettes du plugin.

Les autres changements à connaître sont dans `CHANGELOG.md`.

### PDF

Le téléchargement en PDF nécessite le plugin [SpiPDF](https://contrib.spip.net/3719). S'il n'est pas actif, le lien ouvre une version imprimable (`?page=dicrim-pdf`).

### Droits

- **Administrateurs** : tous les droits, dont la publication.
- **Rédacteurs et administrateurs restreints** : créer des fiches, puis modifier et proposer les leurs tant qu'elles ne sont pas publiées.

## Utilisation

### Interface d'administration

Le plugin ajoute un menu **DICRIM** dans l'espace privé qui permet de :
- Gérer les contenus fixes du document
- Créer et modifier les risques
- Consulter le document complet
- Générer le PDF

### Structure du document

Le DICRIM est organisé selon l'ordre défini pour chaque contenu :

1. **Sommaire** (ordre 1)
2. **Édito du Maire** (ordre 2)
3. **Qu'est-ce qu'un DICRIM ?** (ordre 3)
4. **Qu'est-ce qu'un risque majeur ?** (ordre 4)
5. **Risques** (selon leur ordre) :
   - Identification du risque
   - Conséquences du risque
   - Mesures prises
   - Alerte
   - Consignes de sécurité

### Création de contenus

#### Contenus fixes
- Utiliser le formulaire de création de contenu
- Sélectionner le type approprié
- Définir l'ordre d'affichage
- Rédiger le contenu

#### Risques
- Créer un nouveau risque
- Remplir tous les champs détaillés
- Définir l'ordre d'apparition dans le document
- Publier le risque, depuis sa page ou depuis la puce de statut de la liste

### Consultation publique

Le document peut être consulté :
- En ligne, sur une seule page
- En téléchargement PDF complet
- Page à page, avec les liens précédent et suivant
- Avec une interface responsive

## Structure technique

### Tables créées

- `spip_dicrim_contenus` : contenus fixes du DICRIM
- `spip_dicrim_risques` : risques détaillés

### Fichiers principaux

- `paquet.xml` : déclaration du plugin
- `base/dicrim_declarer.php` : déclaration des tables et objets
- `inc/dicrim_autoriser.php` : gestion des autorisations
- `inc/dicrim_edition.php` : code commun aux formulaires d'édition
- `inc/dicrim_images.php` : logos et vignettes
- `lang/dicrim_fr.php` : chaînes de langue françaises
- `formulaires/` : formulaires d'édition
- `prive/` : interface d'administration

## Comment utiliser les squelettes publics

vous pouvez utiliser le contenu DICRIM de plusieurs façons :

### Affichage complet du DICRIM :
URLs disponibles :
- ?page=dicrim - Document complet
- ?page=dicrim-liste - Liste des contenus
- ?page=dicrim-risque&id_dicrim_risque=1 - Risque spécifique
- ?page=dicrim-contenu&id_dicrim_contenu=1 - Contenu spécifique
- ?page=dicrim-pdf - Version imprimable

### Liste de tous les contenus :
<!-- URL: ?page=dicrim-liste -->
<!-- Affiche une grille avec tous les contenus et risques -->

### Widget DICRIM dans vos squelettes :
```
<!-- Dans n'importe quel squelette -->
<INCLURE{fond=inclure/widget-dicrim}>

<!-- Ou en version compacte -->
<INCLURE{fond=inclure/widget-dicrim}{classe=compact}>
```
### Boucles dans vos propres squelettes :
```
<!-- Lister tous les risques -->
<BOUCLE_risques(DICRIM_RISQUES){statut=publie}{par ordre}>
    <h3>[(#TITRE)]</h3>
    <div>#DESCRIPTIF</div>
    <p>Type: [(#TYPE_RISQUE|dicrim_libelle_type_risque)]</p>
</BOUCLE_risques>

<!-- Lister tous les contenus -->
<BOUCLE_contenus(DICRIM_CONTENUS){statut=publie}{par ordre}>
    <h3>[(#TITRE)]</h3>
    <div>[(#CONTENU|propre)]</div>
</BOUCLE_contenus>
```

### URLs générées automatiquement :
- Page DICRIM complète : `?page=dicrim`
- Risque spécifique : `?page=dicrim-risque&id_dicrim_risque=X`
- Contenu spécifique : `?page=dicrim-contenu&id_dicrim_contenu=X`
- Liste des contenus : `?page=dicrim-liste`

### Exemples d'utilisation avancée :

#### Dans un squelette d'article pour afficher les risques liés :
```html
<B_risques_locaux>
<div class="risques-locaux">
	<h3>Risques majeurs dans cette zone</h3>
	<BOUCLE_risques_locaux(DICRIM_RISQUES){statut=publie}{0,3}>
	<div class="risque-apercu">
		<h4><a href="[(#URL_PAGE{dicrim-risque}|parametre_url{id_dicrim_risque,#ID_DICRIM_RISQUE})]">[(#TITRE)]</a></h4>
		<p>[(#DESCRIPTIF|textebrut|couper{100})]</p>
		<span class="badge-[(#TYPE_RISQUE)]">[(#TYPE_RISQUE|dicrim_libelle_type_risque)]</span>
	</div>
	</BOUCLE_risques_locaux>
</div>
</B_risques_locaux>
```

#### Widget DICRIM compact pour la sidebar :
```html
<INCLURE{fond=inclure/widget-dicrim}{classe=compact}>
```

Tous les squelettes sont responsives et incluent des styles CSS intégrés. Ils s'adapteront automatiquement au design de votre site SPIP !



## Compatibilité

- SPIP 3.2 à 5
- Testé avec SPIP 3.2.19, 4.1.20, 4.4.34 et une version de développement de SPIP 5, avec SQLite et MariaDB 11.8
- SPIP 3.2 et 4.1 ne s'installent pas sur une base MariaDB créée en `utf8mb4` avec les réglages par défaut : utiliser une base en `utf8`
- Sous SPIP 5, la page « non trouvé » s'affiche bien mais répond avec un code HTTP 200 au lieu de 404
- Compatible avec les plugins standards SPIP

## Licence

GPL v3

## Auteur

Plugin développé pour la création de Documents d'Information Communal sur les RIsques Majeurs.