# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003335 
| **Nom et prénom** | RANDRIAMAHEFA Liantsoa Alicia
| **Date** | 21/12/2026
| **Durée réelle** | 4h sans pause pour la séance 1 | 
| **Dépôt public** | https://github.com/liantsoaalicia/m1-pret-materiel.git
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | Séance 1 terminée

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|18:30 | 1 | Remplissage des trous : ajout de la langue fr, des balises `<ul>` ajout de detail.html dans la balise de lien `<a>`, 2 nouvelles lignes d'équipements, ajout de la balise `<footer>` . Validateur html passé|Le service de validator.w3.org ne marchait pas au moment du test. Ne pas utiliser `<h1>`, `<h2>` et `<table>` dans `<ul>` . | J'ai utilisé https://validatehtml.com/ pour valider le html. Remplacement de `<ul>` par `<div>` et ajout de `<ul>` avant `<li>`|
|10:30 | 2 | Remplissage des trous : ajout des names manquants dans les `<input>`, type de bouton pour submit, type des inputs, et les équipements manquants. Test de la validation des champs | Aucune | |
|10:44 | 3 | Ajout d'un navbar avec toggle et ses éléments. Mise en conteneur du main et ajustement de l'espace verticale. Modification de `<table>` : ajout des class pour les rayures, hover et couleurs des états. Ajout de class sur les boutons, ajustement des inputs et labels au style de bootstrap ainsi que mise en coté du footer| Les éléments pour les liens n'étaient pas côte à côte  | Utilisation de `navbar-item` au lieu de `navbar-brand` |
|14:30 | 4 | Ouvrir les pages dans le navigateur, capture d'écran sur toutes les pages| En 360px la page de liste contenant le tableau n'était pas responsive | Ajout d'un `<div>` contenant la class `table-responsive` pour permettre la responsivité|
|15:00 | 5 | Ajout de navbar, main avec un container ainsi que d'un div avec la class card. Ajuster les liens des boutons | Aucune | |
|15:10 | 6 | Ajout d'un dropdown sur le navbar pour choisir le theme, ajout un js pour recevoir l'événement click sur le lien et mise en stockage du thème actuel | Choix du stockage du thème juste dans une variable | Mettre dans le localstorage la variable theme |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` sert à indiquer au navigateur d'utiliser la largeur réelle de l'écran, pour que la page s'affiche correctement sur mobile. 
On sépare `thead` et `tbody` pour différencier le titre des colonnes des données du tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` sert à référencier l'identifiant de l'input pour servir à Javascript et aussi ça relie l'input au label, tandis que `name` servira d'identifiant pour prendre la valeur de l'input. Donc ce sera `name` qui servira à PHP.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : La navigateur se replie en bas de 768 px, c'est `navbar-expand-md` qui permet de savoir cela car -md correspond à 768px.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 5 min, j'avais mis 2 classes séparées de container-fluid pour les 2 liens séparés qui avaient tous deux navbar-brand et ils n'étaient pas côte à côte. Ensuite j'avais mis le 2e lien dans le meme div et l'un se trouvait à l'extrémité de l'autre et l'autre également.  
- **Prompt envoyé** : Pourquoi mes 2 links dans un div `container-fluid` ayant comme class navbar-brand se trouvent aux 2 extrémités de l'écran ?
- **Réponse retenue** (résumé) : navbar-brand n'est pas un lien de menu. C'est la marque : le nom du site ou le logo, à gauche. Il n'y en a qu'un. Un navbar-brand est pour le titre de ton site, et tes 2 liens avec une autre classe.
- **Réponse rejetée ou modifiée**, avec la raison : 
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : Page Nav de la documentation, dans le navigateur les liens sont maintenant côte à côte.
- **Apprentissage** (une phrase, avec vos mots) : On n'utilise navbar-brand que pour désigner le logo du site web, pour les liens de navigations on utilise des balises `<ul>` et `<li>` avec les class `navbar-item`

### Échange n° 2

- **Partie / niveau** : 
- **Essai seul avant le prompt** : 
- **Prompt envoyé** : 
- **Réponse retenue** : 
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : 
- **Apprentissage** :  

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : J'ai d'abord mis un dropdown dans le navbar pour montrer les options de thème, j'ai rajouté un évènement click en javascript pour détecter le click sur un élément du dropdown, mettre light comme thème par défaut et mettre dans le localstorage. Une fois choisi, le `data-bs-theme` change pour la page toute entière.
- **Résultat** (captures dans `journal/seance-01/captures/`) : page de list en dark mode.png et page de list en light mode.png
- **Limites constatées** : J'ai utilisé l'attribut `data-bs-theme`, si on veut une couleur spécifique comme couleur de fond ça ne va pas marcher puisque ca ne prend en compte que dark et light.

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> `<nav>` : pour la navigation. `<main>` : contenu de la page. `<footer>` : pied de page. `<h1>` : pour les grands titres.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> L'id dans l'input sert à l'associer à son label correspondant c'est pourquoi `for` et `id` sont identiques.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> à 500px la regle col-md-6 ne s'applique pas car c'est au-dessous de 768px, par contre pour 900px de largeur elle s'applique tres bien.

**4. Différence entre `container` et `container-fluid`**

> `container-fluid` commence toujours le texte au bord gauche et pars jusqu'au bord droit. `container` centralise le bloc, ducoup y a un vide à gauche et à droite. 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> `col-md` équivalent à `margin`, `btn btn-primary` équivalent à mettre un border-radius au bouton et ensuite le mettre un color et centraliser le texte, `container py-4` pour ajuster le marge entre deux conteneurs équivaut à faire un margin en css, `card` en bootstrap avec ses éléments subtitle text ramène à modifier le style de texte en css. `table-hover` serait amené à faire une class en css et mettre un hover sur chaque ligne alors qu'en bootstrap on met juste cette propriété, `table-success` ou `table-warning` ou `table-danger` des propriétés des tables et en css faudrait encore colorer le texte un par un.

**6. Intérêt et coût d'un framework CSS**

> On perd énormément de temps avec un framework CSS car Bootstrap présente des propriétés facile qui demanderait énormément de temps à mettre en place en CSS comme les propriétés citées ci-dessus.

---

## 7. Bilan

- **Une notion maintenant claire** : les propriétés de boutons, de containers et sur les tables
- **Une notion encore floue** : Le partage des éléments vu qu'il n'y a pas que col-md en bootstrap.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 40%
- **Question à poser en début de séance 2** : -

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
