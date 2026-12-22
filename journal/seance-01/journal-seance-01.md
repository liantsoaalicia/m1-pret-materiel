# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003335 
| **Nom et prénom** | RANDRIAMAHEFA Liantsoa Alicia
| **Date** | 21/12/2026
| **Durée réelle** | | 
| **Dépôt public** | https://github.com/liantsoaalicia/m1-pret-materiel.git
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 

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
| | 5 | | | |
| | 6 | | | |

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

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** :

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

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
