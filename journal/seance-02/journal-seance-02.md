# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003335 |
| **Nom et prénom** | RANDRIAMAHEFA Liantsoa Alicia|
| **Date** | 23/12/2026 et 24/12/2026|
| **Durée réelle** | | 5h (full, si je n'ai pas fait de pause)
| **Dépôt public** | https://github.com/liantsoaalicia/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | | Seance 2 terminé
| **Système et version de PHP** | Windows, PHP 8.2.12 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 19:30 | 1 | Ajout du pilote de la base de donnée dans le chemin de connexion, arrangement du script de la base ce qui concerne les types, detection du comportement de `init.php` | Au départ, je pensais que les lignes dans la base de donnée restaient tel quel parce que reference est unique | J'ai bien remarqué la ligne dans schema.sql qui supprime les tables si elles existent |
|20:15 | 2 | Ajout de query devant la requete sql, et fetchAll pour prendre toutes les lignes concernées. Appel de la fonction `e` défini dans `db.php` pour afficher les valeurs en html. Ajout d'une condition dans la class de la colonne correspondante à l'état pour modifier les couleurs qui s'affichent selon l'état de l'équipement. Ajout d'une dernière condition en cas de liste vide. | Aucune | |
|16:15 | 3 | - Création d'une fonction insertPret dans db.php pour insérer un pret dans la bdd, recuperation des valeurs POST dans le formulaire et ajout de message en cas de succès et meme d'echec. - Ajout d'une fonction getAllAvailableEquipments. - Ajout de l'id lorsqu'on clique sur le bouton "Emprunter" dans detail.php. Ensuite, j'ai pris le $_GET id dans formulaire.php et mis une condition selected dans la liste deroulante si cet id est différent de 0. - Ajout des conditions pour valider les données à enregistrer telles que les noms obligatoires etc, ajout de message d'erreur. - Ajout de nouvelles variables pour garder les valeurs en cas d'erreur sur les validations. - Ajout d'une fonction validatePret pour la transaction et appel de cette fonction dans formulaire.php. - |- Je ne sais pas faire de regex concernant la syntaxe de l'email | -On utilise `FILTER_VALIDATE_EMAIL` de php. -  |
|18:30 | 4 | Dans list.php j'ai modifié href qui mène vers detail.php pour rajouter l'id. Ajout d'une fonction getEquipmentById pour prendre l'objet equipement. Ajout d'une condition si l'id n'existe pas et renvoi de 404 en cas d'inexistance avec un message d'erreur. Disable le bouton emprunter si l'etat n'est pas disponible | Je n'arrivais pas à disabled un bouton qui a une balise `a` avec juste `disabled`. | - Il fallait mettre `aria-disabled="true" tabindex="-1"`. |
|18:40 | 5 | Creation de header et footer.php, ajout de include des headers et footers dans toutes les pages, modification des liens actives et les titres de chaque page| Aucune | |
|21:20 | 6 | Ajout d'une fonction de recherche, d'un input de la recherche avec la methode get, test de la concatenation si la recherche abouti, test de la recherche | J'ai eu du mal a comprendre pourquoi `' OR '1'='1` marchait | J'ai mis la requete en echo c'est la que j'ai pu voir comment ca marchait dans telle recherche |
| 13:55 | 7 | Ajout d'une fonction enregistrerRetour en faisant l'update de la date effective et update de l'etat de l'equipement. Ajout d'un input pour mettre la date effective et d'une bouton enregistrer le retour. Ajout d'une liste deroulante pour l'etat, et modification de la fonction de recherche pour reconnaitre les conditions selon les valeurs transmises ou pas. (J'ai pas vu le 1 au choix ducoup j'en ai fait 2) | Aucune | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponses : 
-`php.init` lancé pour la première fois a créé les 4 nouvelles lignes d'équipements. Lorsqu'on l'execute pour une seconde fois ca drop les tables equipements et prets et recréé les lignes, ce qu'on peut voir dans `schema.sql`.
-`PDO::ERRMODE_EXCEPTION` sert à lever une exception PDO en cas d'erreur. Le fichier `.sqlite` n'est pas versionné parce qu'il ne contient pas de texte vu que c'est un fichier binaire. De plus il est ignoré par gitignore meme si Git n'arrivera pas à suivre ses modifications.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` et `<?php echo ... ?>` n'ont aucune différence parce que `<?= ... ?>` affiche directement la valeur comme ça `<?php echo ... ?>` grace à `echo`. 
On a mis `(int)` devant `$eq['id']` parce que la valeur renvoyé est un String et on doit le parser en int pour que ce soit un vrai chiffre comme id renvoyé à la page de détail.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Apres un enregistrement dans `formulaire.php` si on actualise ca ne change rien parce que la page a deja été redirigé vers `liste.php`. Oui le resultat serait la meme juste que au lieu de rediriger ce serait un message d'erreur qui s'afficherait. 

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : Entre mes pages, pour l'en-tete il y avait une quarantaine de ligne identiques incluant le header et la navigation. Concernant le footer, il y avait 25 lignes identiques incluant la declaration du footer, le script pour le thème noir et blanc et l'include de bootstrap.
Include : si la page qu'on demande n'existe pas, la page continue de s'afficher mais PHP affiche une erreur. Require : PHP s'arrete immediatement et rien ne s'affiche.
Pour le partage de variables entre fichiers, c'est fragile parce que j'ai declaré `$titre` et `$page` par exemple dans header et rien ne garantit que les pages declarent ces variables la ce qui peut etre dangereux. De plus, le nom des variables peuvent etre en double parce que rien ne garantit que ces pages la ont deja des variables portant ces noms.
 
**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : La requete preparee protege la base au moment de la recherche et l'echappement HTML protege la page contre les attaques html et javascript. Ils ne sont pas interchangeables, l'un protege ta base et l'autre protege l'affichage dans la page. 

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Affichage des messages d'erreurs sur les champs qu'il faut valider | OUI |
| E-mail invalide | Affichage d'un message : L'email n'est pas valide | OUI |
| Retour antérieur à la sortie | Affichage d'un message : Le retour prévu ne peut pas précéder la sortie | OUI |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Nouvelle ligne de prêt, update de l'état de l'equipement | OUI |
| Actualisation (F5) après enregistrement | Ca retire l'equipement qu'on vient d'enregistrer tout à l'heure de la liste déroulante | OUI |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Message d'erreur : L'equipement doit etre disponible | OUI |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";`
- **Recherche normale** (valeur saisie et résultat) : j'ai saisi `s`, voici le requete : `SELECT * FROM equipements WHERE designation LIKE '%s%' ORDER BY reference` ca a affiché `Raspberry Pi 4`
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : requete obtenue : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1`%' ORDER BY reference`, ca affiché toutes les equipements dans la base de donnée ce qui est normal parce que dans le LIKE ca ne trouve pas et ca prend ca soit 1=1 ce qui compare le chiffre 1 en string ce qui est toujours vrai, equivaut à SELECT * c'est pour ca que ca affiche toutes les equipements. 
- **Correction appliquée** (copiez la ligne de code) : 
    `$sql = "SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference ";`
- **Résultat après correction** : `?` remplace la valeur recherchee ducoup la requete ne contient plus le texte de l'utilisateur. 

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2, niveau 1
- **Essai seul avant le prompt** (durée, résultat) : J'avais mis un bloc de if et j'ai fermé l'accolade dans un bloc php puis j'ai ouvert un nouveau bloc php pour le `else` et ca ne retrouve pas le `if` correspondant à cela. 
- **Prompt envoyé** : C'est quoi la difference si je met un <?php if { ?> <?php } ?> puis je le ferme comme ca et apres en bas je fais un <?php else { ?> <?php } ?> ? Ca ne trouve pas le if en haut ou bien ? parce que ca dit unexpected token else
- **Réponse retenue** (résumé) : Oui, c'est exactement ça : ton `}` a déjà terminé le if en entier. Quand PHP arrive au else, il n'y a plus aucun if ouvert à rattacher — d'où l'erreur.
- **Réponse rejetée ou modifiée**, avec la raison : -
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : J'ai juste testé dans vs code et l'erreur a disparu
- **Apprentissage** (une phrase, avec vos mots) : Je savais que ça ne trouvait pas le if correspondant, mais j'ignorais qu'il y aurait une différence si je commence le `else` dans un nouveau bloc php.

### Échange n° 2

- **Partie / niveau** : Partie 3, niveau 2
- **Essai seul avant le prompt** : Pour la validation de l'email je ne savais pas comment ecrire un regex avec un `@` pour voir la syntaxe que ça doit etre
- **Prompt envoyé** : Donne moi un syntaxe de validation de l'email en php
- **Réponse retenue** : filter_var avec FILTER_VALIDATE_EMAIL est la façon standard de valider un e-mail en PHP. N'essaie pas d'écrire ta propre expression régulière, c'est un nid à erreurs.
- **Réponse rejetée ou modifiée** : -
- **Vérification effectuée** : J'ai effectué un test dans le navigateur et le validateur en PHP marche bien
- **Apprentissage** : POur la validation de l'email, PHP a un validateur qui est `FILTER_VALIDATE_EMAIL`.

### Échange n° 3

- **Partie / niveau** : Partie 4
- **Essai seul avant le prompt** : Je voulais faire un disabled sur le bouton "Emprunter" si l'equipement n'etait pas disponible. Mais le bouton est en effet un href qui a juste une class btn et le disabled ne marchait pas
- **Prompt envoyé** : est ce qu'on peut disabled un bouton href ou pas? meme s'il a une class btn
- **Réponse retenue** : L'attribut disabled ne fonctionne pas sur un `<a>` c'est réservé aux `<button>`, `<input>` et autres éléments de formulaire.
Bootstrap propose une classe pour ça : `<a href="#" class="btn btn-primary disabled" aria-disabled="true" tabindex="-1">Emprunter</a>` 
- **Réponse rejetée ou modifiée** : -
- **Vérification effectuée** : J'ai effectué un test dans le navigateur en changeant le code et en ajoutant des conditions si l'état n'est pas Disponible
- **Apprentissage** : Pour une balise `<a>` disabled ne marche pas mais il faut `aria-disabled="true" tabindex="-1"` avec la class `btn btn-primary disabled`

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Ajout d'un autre champ concernant l'état, modification de la fonction de recherche : declaration de 2 tables, l'un pour la condition et l'autre pour les valeurs qu'on va recevoir apres; 2 conditions `if` pour savoir si designation a ete renseigné ou pas, pareil pour etat. Ensuite si les conditions existent on concatene les requetes et a la fin on ajoute la condition qui ordonne par designation. 
- **Résultat** (captures dans `journal/seance-02/captures/`) : page de list-nouveau champ.png (le nouveau champ ajouté), page list avec recherche.png (j'ai effectué une recherche qui combine la designation et l'état)
- **Limites constatées** : -

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET: on peut voir les parametres dans l'url et directement modifier elle sert plutot à lire les valeurs, pour POST : on le voit pas, elle sert surtout à le requete d'insertion qui concerne la base de donnée. J'ai utilisé GET pour la recherche des equipements dans `list.php` et j'ai utilisé POST pour faire un nouveau pret.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée plutôt qu'une concaténation pour éviter les injections SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> `htmlspecialchars` affiche le texte saisi tel qu'elle dans la page mais elle n'execute pas le code HTML dedans.

**4. Pourquoi rediriger après un POST réussi ?**

> Si on reste sur la page de POST ca risquerais d'enregistrer une seconde fois et y aura des doublons dans la base.

**5. Différence entre `include` et `require`**

> Include : si la page qu'on demande n'existe pas, la page continue de s'afficher mais PHP affiche une erreur. Require : PHP s'arrete immediatement et rien ne s'affiche.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Dans `db.php` je trouve que les fonctions concernant les equipements et les prets sont tous mélangés dedans et ça embrouille un peu l'esprit.

---

## 9. Bilan

- **Une notion maintenant claire** : Les failles de la concatenation et vaut mieux utiliser une requete preparee, et aussi je sais separer les div avec row et col-md
- **Une notion encore floue** : Concernant les margins en bas et tout je ne me souviens pas encore du nom des class.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : -
- **Part du travail assistée par l'IA** (estimation en %) : 50%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Les fonctions qui se melangent tous dans db.php
  2. Concernant les listes deroulantes des états, vu qu'il n'y a pas de table état elles sont statiques dans le code ducoup s'il y a un nouvel état il faudra aussi changer ce fichier.
  3. 
- **Question à poser en début de séance 3** : -

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-02/` du dépôt public
- [x] Captures dans `journal/seance-02/captures/`
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
