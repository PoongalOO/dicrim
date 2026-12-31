# Publier l'article sur SPIP-Contrib

L'article suit la [structure conseillée](https://contrib.spip.net/Ecrire-la-documentation-d-un-plugin-SPIP) et le [guide de rédaction](https://contrib.spip.net/Guide-de-redaction-spip-contrib) de SPIP-Contrib.

## Champs à remplir

**Titre**

```
DICRIM : publier le document d'information communal sur les risques majeurs
```

**Chapeau**

```
Ce plugin permet à une commune de rédiger son DICRIM dans SPIP, puis de le publier en ligne, page par page ou en entier, avec une version imprimable ou PDF.
```

**Texte** : le contenu de `article.txt`, à coller tel quel.

**Logo** : `v0.3.1/prive/themes/spip/images/dicrim-xx.svg`, ou `dicrim.png` si le SVG est refusé.

## Étapes

1. S'inscrire ou se connecter sur https://contrib.spip.net/, puis créer un article dans l'espace privé.
2. Remplir le titre, le chapeau et le texte, puis enregistrer.
3. Ajouter les cinq images du dossier `images/`. Dans le texte, remplacer chaque repère par le numéro donné par SPIP, par exemple `<imgCAPTURE1|center>` par `<img1234|center>` :

   | Repère | Fichier | Titre et texte alternatif |
   |---|---|---|
   | `CAPTURE1` | `capture-1-document.png` | Le document complet et son sommaire |
   | `CAPTURE2` | `capture-2-gestion.png` | La page de gestion du DICRIM |
   | `CAPTURE3` | `capture-3-fiche-risque.png` | La fiche d'un risque |
   | `CAPTURE4` | `capture-4-risque.png` | La page publique d'un risque |
   | `CAPTURE5` | `capture-5-encart.png` | L'encart à placer dans un squelette |

4. Ajouter le logo et les mots-clés proposés par le site (type « Plugins », versions de SPIP compatibles).
5. Prévisualiser, puis demander la publication. L'équipe de Contrib crée ensuite la rubrique du plugin.

## Après la publication

- Mettre le numéro de l'article dans `paquet.xml` : `documentation="https://contrib.spip.net/NUMERO"`.
- À chaque nouvelle version, adapter dans l'article le nom du dossier `v0.3.1` et le lien vers le journal des modifications.

Les captures montrent une commune fictive, avec SPIP 4.4.34.
