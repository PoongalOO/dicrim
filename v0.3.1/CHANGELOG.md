# Journal des modifications

## 0.3.1

### Corrections
- La barre d'outils (gras, liens, listes…) s'affiche dans les formulaires des risques et des contenus. Les champs de texte long occupent toute la largeur du formulaire.

Après la mise à jour, videz le cache de SPIP pour que les formulaires corrigés soient pris en compte.

## 0.3.0

### À savoir avant de mettre à jour
- Les images passent du dossier du plugin à `IMG/dicrim/`. Voir « Mise à jour » dans le README.
- `inclure/head`, `inclure/header` et `inclure/footer` deviennent `inclure/dicrim-head`, `inclure/dicrim-header` et `inclure/dicrim-footer`. Si vous les aviez surchargés, renommez vos fichiers.
- Les rédacteurs peuvent maintenant créer des fiches et modifier les leurs avant publication.
- Supprimés car inutilisés par le plugin : la balise `#DICRIM_WIDGET` (utiliser `inclure/widget-dicrim`), le critère `{dicrim_ordre}`, le squelette `dicrim-pdf-simple` et les filtres `dicrim_contenus_ordonnes`, `dicrim_contenu_complet`, `dicrim_formater_risque`, `dicrim_afficher_images_*`, `dicrim_url_logo_*`, `dicrim_url_vignette_*` et `dicrim_propre_pdf`.

### Corrections
- L'en-tête et le pied de page du site ne sont plus remplacés par ceux du DICRIM.
- Les liens de la liste, du widget et des pages de contenu ne mènent plus à une erreur 404. Les anciennes adresses `?page=dicrim_risque` et `?page=dicrim_contenu` fonctionnent aussi.
- « Risque non trouvé » et « Contenu non trouvé » ne s'affichent plus sous les fiches valides.
- Les contenus par défaut sont créés à l'installation.
- Les boutons « Consulter le DICRIM » et PDF de la page de gestion fonctionnent.
- Les autorisations du plugin sont réellement appliquées.
- Le HTML saisi dans un risque n'est plus altéré à chaque enregistrement.
- Les images peuvent être envoyées sans JavaScript.
- Les pages publiques sont à jour dès l'enregistrement d'une fiche, sans vider le cache.
- L'ordre 0 est accepté.
- Le widget affiche le bon nombre de pages et tient compte de `{classe=compact}`.
- Les squelettes publics sont trouvés sous SPIP 3.2, et les textes s'affichent sous SPIP 5.

### Sécurité
- Le format des images est vérifié d'après leur contenu, et plus seulement leur extension.
- La page `?exec=dicrim_test` est supprimée.
- Les formulaires vérifient les droits à l'affichage et à l'enregistrement.

### Ajouts
- Navigation « page précédente » et « page suivante ».
- Changement de statut depuis la page d'édition.
- Version imprimable lorsque SpiPDF n'est pas actif.
