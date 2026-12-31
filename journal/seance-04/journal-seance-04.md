# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003335 |
| **Nom et prénom** | RANDRIAMAHEFA Liantsoa Alicia  |
| **Date** | 29/12/2026 et 31/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/liantsoaalicia/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Windows, PHP 8.2.12 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☒ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☒ | ☐ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 22:36 | 1 | Remplissage des trous dans Database.php, ajout des fonctions dans le model Equipement | Aucune | |
| 10:21 | 2 | Remplissage des trous, deplacement de config, ecriture du script `essai.php` pour print les equipement present dans la base | Aucune | |
| 10:26 | 3 | Creation des class `Request`, `Router`, `Controller`, `AccueilController`, `EquipementController`, `PretController` et le model `Pret`. Ensuite j'ai modifie les cibles dans les routes et testé les routes | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` signifie que lorsqu'on appelle cette methode on est pas obligé de declarer un object mais la class l'appelle immediatement. La connexion est en static parce que ca appartient à la class pas à l'objet de connexion. `$this` se refere à l'instance de l'object mais `self` se refere à la classe elle meme.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle la fonction du chargeur lorsque il rencontre une class qu'il n'a jamais entendu, si le nom du fichier ne correspond pas au nom de la classe PHP leve une exception `class not found`

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : `erreur()` est publique parce que les methodes doivent pouvoir l'appeler a n'importe quel moment. La validation dans le modele permettra de le tester seul en creant un object Pret.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse :

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse :

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | | |
| `grep -rn "Database" app/Controllers app/Views` | | |
| `grep -rnE "echo|<html|<div" app/Models` | | |
| `grep -rnE "\$_GET|\$_POST" app/Models app/Views` | | |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | | |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** :
- **Même modification dans la séance 2 : fichiers concernés** :
- **Conclusion sur la séparation des responsabilités** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| `PHP Fatal error:  Uncaught Error: Class "Database" not found in D:\ITU\M1\m1-pret-materiel\seance-04\init.php:11
Stack trace:
#0 {main}
  thrown in D:\ITU\M1\m1-pret-materiel\seance-04\init.php on line 11
Fatal error: Uncaught Error: Class "Database" not found in D:\ITU\M1\m1-pret-materiel\seance-04\init.php:11
Stack trace:
#0 {main} thrown in D:\ITU\M1\m1-pret-materiel\seance-04\init.php on line 11` | Meme si ca appelle `autoload.php` il faut appeler use l'object Database | `use App\Core\Database` | l'autoload sert à savoir ou trouver la class mais pour l'utiliser il faut un `use` |

| ` Warning: require(/app/autoload.php): Failed to open stream: No such file or directory in D:\ITU\M1\m1-pret-materiel\seance-04\public\index.php on line 3 Fatal error: Uncaught Error: Failed opening required '/app/autoload.php' (include_path='C:\xampp\php\PEAR') in D:\ITU\M1\m1-pret-materiel\seance-04\public\index.php:3 Stack trace: #0 {main} thrown in D:\ITU\M1\m1-pret-materiel\seance-04\public\index.php on line 3 ` | la variable racine c'etait '' | Je devais changer en `__DIR__ . '/..';` | |

| | | | |

| | | | |

| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-04/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> 

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> 

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> 

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> 

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> 

**6. Deux limites de ce MVC fait maison**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1.
  2.
  3.
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☐ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-04/` du dépôt public
- [ ] Captures dans `journal/seance-04/captures/`
- [ ] Sources placées dans `seance-04/`, commits poussés
- [ ] Tag `seance-04` créé et poussé
