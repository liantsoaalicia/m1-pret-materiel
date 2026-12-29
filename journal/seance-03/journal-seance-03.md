# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003335 |
| **Nom et prénom** | RANDRIAMAHEFA Liantsoa Alicia |
| **Date** | 28/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/liantsoaalicia/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | Seance 03 terminé |
| **Système et version de PHP** | Windows, PHP 8.2.12 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☒ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

2 défauts : 
1. Les fonctions qui se melangent tous dans db.php
2. Concernant les listes deroulantes des états, vu qu'il n'y a pas de table état elles sont statiques dans le code ducoup s'il y a un nouvel état il faudra aussi changer ce fichier.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 18:30 | 1 | Ajout de index.php dans le dossier public et modification du fichier index. Remplissage des trous dans helpers.php et j'ai enlevéla fonction connecter() qui etait dans `db.php` et j'ai mis la variable pdo en static pour qu'elle ne soit declaré qu'une seule fois en memoire et une fois declare on la reutilise juste au lien de la redeclarer a chaque appel de connecter() | Je ne savais pas trop quoi ecrire dans `helpers.php` | J'ai du me documenter |
| 19:20 | 2 | Remplissage des trous dans routes, routers. Ajout des fonctions dans `actions.php` pour afficher un echo pour chaque url. Modifications complet de `index.php` pour appeler les composants dans src. | Je ne savais pas comment afficher le echo pour chaque url sauf si je fais des conditions un par un, et aussi le regex dans l'url là je ne sais vraiment pas | Echange avec IA |
|20:03 | 3 | Ajout des fonctions dans `helpers.php` (reconnaitre le chemin courant, rediriger vers la vue php, donner l'url, afficher l'erreur et la redirection). Modification des actions à faire lorsqu'on appelle chaque route. Suppression du dossier inc. | Plusieurs erreurs que j'ai du faire face dans la section `erreurs` | - |
| 20:50 | 4 | Test dans le navigateur et via curl pour les POST des routes données dans le consigne | J'ai eu un 400 Bad request pour le POST d'un pret deja retourné | Ajout d'une condition dans la fonction action de retour pour voir si la date effective existe deja dans la base et retourne 409 |
| 21:15 | 5 | Mise de la base dans le dossier public, test dans le navigateur ce qui a telechargé la base et d'autres test dans le navigateur pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` lorsque la base a ete remise dans le dossier data | Aucune | |
| 21:21 | 6 | Ajout d'une nouvelle fonction dans `route.php` pour reconnaitre un url qui n'a pas de `#^` ni de `$#`. La fonction permet egalement de lire `{id}` et le remplacer par le vrai regex qui permet de reconnaitre les nombres vu qu'on a remplacé les routes par `{id}` au lieu d'utiliser `(/d+)` | Aucune | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : `/equipements` et `/equipements/` sont traités de la meme facon apres `trim` parce que `trim` enleve le `/` à la fin de l'url. 
`public/` a été designé le dossier racine du serveur vu qu'on a run avec `-t public`

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` decompose un tableau en liste d'arguments. On distingue 404 et 405 parce que pour le cas de 404 la page n'existe vraiment pas et 405 le chemin existe mais la bonne methode n'est pas utilisee. On convertit les parametres en entier parce qu'elles seront utilisées prochainement dans la page.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : on a 4 fichiers pour le contenu, accessible via navigateur appart layout et le fichier qui affiche l'erreur. Les anciennes pages contenait l'appel de require à header et le footer, l'appel de la fonction connection à chaque page et les fonctions déclarés dans db. Le script javascript. Et aussi le fait de ne pas faire de conditions pour les couleurs des etats mais une fonction dans helpers le permet déjà.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : On ne met pas dans public ce que le navigateur peut telecharger, il faut mettre les fichiers de config, les mdp et les bdd dans des dossiers privés en dehors.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | HTTP/1.1 200 OK, page d'accueil| oui |
| `GET /equipements/` | HTTP/1.1 200 OK, liste de tous les equipements | Oui |
| `GET /equipements/3?q=x` | HTTP/1.1 200 OK, detail de l'equipement id = 3 | OUi |
| `GET /equipements/999` | HTTP/1.1 404 Not Found, page d'erreur vu que l'equipement n'existe pas | oui |
| `GET /equipements/abc` | HTTP/1.1 404 Not Found | oui |
| `POST /equipements` | HTTP/1.1 405 Method Not Allowed | oui |
| `GET /prets/3/retour` | HTTP/1.1 405 Method Not Allowed | oui |
| `POST /prets/3/retour` (prêt déjà rendu) | HTTP/1.1 400 Bad Request | Non ca doit etre 409 |
| `GET /index.php` | HTTP/1.1 404 Not Found | oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
code 200, le fichier pret.sqlite a été téléchargé
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : j'ai obtenu 404 not found pour les 3 fichiers
- **Explication du risque** : Si on met la base dans `public` elle sera exposé à n'importe qui et tout le monde pourrait y avoir accès.
- **Règle d'architecture retenue** : Ne jamais mettre les fichiers confidentiels dans `public`

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 2 niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Je ne sais pas dutout le regex ducoup j'ai demandé à l'IA comment je pouvais capter un chiffre
- **Prompt envoyé** : Comment reconnaitre un chiffre par regex dans l'url
- **Réponse retenue (résumé)** : Ce sont des expressions régulières. Décodage des symboles :
`^`	début de la chaîne
`$`	fin de la chaîne
`\d`	un chiffre
`+`	une fois ou plus
`( )`	capture — on garde ce morceau
Donc (\d+) veut dire : un ou plusieurs chiffres, et on les récupère.
- **Réponse rejetée ou modifiée, avec la raison** : -
- **Vérification effectuée (documentation, test, relecture du code)** : J'ai fait un test dans le navigateur et ca a marché
- **Apprentissage (une phrase, avec vos mots)** : `\d` décodage pour les chiffres

### Échange n° 2

- **Partie / niveau** : Partie 2 niveau 1
- **Essai seul avant le prompt (durée, résultat)** : Je ne savais pas comment je pouvais afficher les echo pour chaque url vu qu'il y avait beaucoup de conditions et j'ai donné la fonction repartir à Claude
- **Prompt envoyé** : *J'ai montré la fonction répartir* comment je peux afficher les echo pour chaque methode
- **Réponse retenue (résumé)** : `$action(...array_map('intval', $trouve));` Quand tu mets des parenthèses après une variable qui contient une chaîne, PHP cherche une fonction portant ce nom et l'appelle. C'est ce qu'on appelle une fonction variable.
- **Réponse rejetée ou modifiée, avec la raison** : -
- **Vérification effectuée (documentation, test, relecture du code)** : Ca a affiché les echo de chaque fonction selon l'url dans le navigateur
- **Apprentissage (une phrase, avec vos mots)** : Si on execute une variable avec des `()`, PHP recherche une fonction similaire et l'execute.


---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |

|`Fatal error: Uncaught Error: Call to undefined function searchEquipment() in D:\ITU\M1\m1-pret-materiel\seance-03\src\actions.php:15 Stack trace: #0 D:\ITU\M1\m1-pret-materiel\seance-03\src\router.php(18): action_liste() #1 D:\ITU\M1\m1-pret-materiel\seance-03\public\index.php(10): repartir('GET', '/equipements', Array) #2 {main} thrown in D:\ITU\M1\m1-pret-materiel\seance-03\src\actions.php on line 15` | J'ai oublié d'appeler le fichier db.php qui appelle la fonction searchEquipment() |Ajout de require à la ligne 3 de `actions.php` : `require __DIR__ . '/../inc/db.php';`|Ne pas oublier d'appeler le fichier qui declare la fonction|

    
| `<br /><b>Warning</b>:  Undefined variable $designation in <b>D:\ITU\M1\m1-pret-materiel\seance-03\templates\liste.php</b> on line <b>4</b><br />` | J'avais mis `$q` avant, je l'ai changé par `$designation` et j'ai oublié de le changer dans `actions.php`| Changement de `$q` par `$designation` : ` $designation    = $_GET['designation']    ?? ''; ` | Ne pas change le nom des variables  |

| `<br /><b>Warning</b>:  Undefined variable $emprunter in <b>D:\ITU\M1\m1-pret-materiel\seance-03\templates\formulaire.php</b> on line <b>6</b><br />` | Il manquait un `u` dans le emprunteur que je mettais en value dans `formulaire.php` | ` value="<?= e($emprunteur) ?>"` j'ai mis un value la | Faire attention a l'orthographe |

| `Warning: Undefined variable $equipment in D:\ITU\M1\m1-pret-materiel\seance-03\templates\detail.php on line 4 `| J'ai mis un `equipement` dans la variable dans `actions.php` c'est pour ca que la page ne la trouve pas | J'ai enleve `e` et c'est maintenant `equipment` | Faire attention a l'orthographe |

| `Fatal error: Uncaught ArgumentCountError: Too few arguments to function enregistrerRetour(), 3 passed in D:\ITU\M1\m1-pret-materiel\seance-03\src\actions.php on line 115 and exactly 4 expected in D:\ITU\M1\m1-pret-materiel\seance-03\inc\db.php:71 Stack trace: #0 D:\ITU\M1\m1-pret-materiel\seance-03\src\actions.php(115): enregistrerRetour(Object(PDO), 5, '2027-01-01') #1 D:\ITU\M1\m1-pret-materiel\seance-03\src\router.php(18): action_retour(5) #2 D:\ITU\M1\m1-pret-materiel\seance-03\public\index.php(10): repartir('POST', '/prets/5/retour', Array) #3 {main} thrown in D:\ITU\M1\m1-pret-materiel\seance-03\inc\db.php on line 71` | J'ai oublié de mettre l'equipement id comme argument dans la fonction  | J'ai ajouté un nouvel argument lorsque j'ai appelé la fonction dans actions.php | Bien observer |


| |  |  | |

| |  |  | |



---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Ajout d'une nouvelle fonction dans `route.php` pour permettre d'identifier l'url sans regex de nombre.
- **Résultat** (captures dans `journal/seance-03/captures/`) : J'ai testé `/equipements/1` apres la modification de la route et on peut apercevoir qu'il construit automatiquement le motif c-a-d que `/equipements/{id}` est trasnformé en `#^/equipements/(\d+)$#`. 
- **Limites constatées** :Les parametres en chiffre seul fonctionnement vu qu'on a mis `(\d+)` dans la fonction ducoup si je met du texte ca ne marchera pas.  

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Le point d'entrée unique c'est le point de depart ou toutes les requetes passent. Dans la seance 2, toutes les fichiers etaient exposés juste comme ca.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> C'est parce qu'on a compilé avec la commande `-t public`, ainsi public devient le point d'entree du serveur

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Ca contient l'url courant du navigateur. On utilise `parse_url` pour isoler.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 : la page n'estpas trouvée. 405 : la methode utilisée n'est pas autorisée par exemple ca doit etre POST mais c'est GET qu'on a utilisé. 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> `ob_start()` met l'affichage temporairement en pause. `ob_get_clean()` prend le contenu et remet l'affichage. 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> les fonctions sont toujours melangés dans db.php 

---

## 9. Bilan

- **Une notion maintenant claire** : la facon de passer par index.php et de faire es actions pour chaque route.
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : 40
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Toujours les fonctions melangees dans db.php
  2. Dans actions, on met en meme temps la redirection et les codes metiers. Ce qui peut etre devrait etre séparés dans plusieurs fichiers
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [x] Tag `seance-03` créé et poussé
