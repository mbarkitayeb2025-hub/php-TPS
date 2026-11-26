<div align="center">

# 🎓 TP5 — Gestion des étudiants

**Application fil rouge · Développement Web côté serveur**

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![PDO](https://img.shields.io/badge/PDO-Enabled-success?style=for-the-badge)
![License](https://img.shields.io/badge/License-MIT-yellow?style=for-the-badge)

[Présentation](#-présentation) · [Installation](#-installation) · [Structure](#-structure-du-projet) · [Réponses](#-réponses-aux-questions-du-tp) · [Bonnes pratiques](#-bonnes-pratiques)

</div>

---

## 📌 Présentation

Application web de **gestion des étudiants** construite en PHP avec **MySQL** et **PDO**.
Ce TP clôture la progression du fil rouge (langage PHP → tableaux → formulaires → sessions → base de données) et introduit l'accès aux bases de données relationnelles de manière **sécurisée**.

| Fonctionnalité | Fichier |
|---|---|
| 🔌 Connexion sécurisée à la base | `connexion.php` |
| 🧰 Helpers (échappement, validation, requêtes) | `fonctions.php` |
| 🏠 Page d'accueil | `index.php` |
| 📋 Liste des étudiants | `liste.php` |
| ➕ Ajout d'un étudiant | `ajouter.php` |
| 🔍 Recherche par nom | `rechercher.php` |
| ✏️ Modification | `modifier.php` |
| 🗑️ Suppression (POST) | `supprimer.php` |

---

## 🚀 Installation

### 1 · Créer la base de données

```bash
mysql -u root -p < sql/gestion_etudiants.sql
```

> 💡 Ou copiez le contenu de `sql/gestion_etudiants.sql` dans **phpMyAdmin** / **MySQL Workbench**.

### 2 · Configurer les identifiants

```bash
cp config.example.php config.local.php
```

Éditez `config.local.php` avec vos identifiants MySQL réels.

> 🔒 **Ce fichier est gitignore** — ne le commitez jamais. Le fichier `config.example.php` (commité) sert de modèle.

### 3 · Lancer le serveur

```bash
php -S localhost:8000
```

| URL | Attendu |
|---|---|
| <http://localhost:8000/test-connexion.php> | *« Connexion à la base réussie. »* |
| <http://localhost:8000/> | Page d'accueil de l'application |

### ✅ Prérequis

```bash
php --version            # PHP 8.1+
php -m | grep -Ei 'pdo|mysql'   # pdo + pdo_mysql présents
```

Si `pdo_mysql` manque sur Ubuntu :

```bash
sudo apt install php-mysql
```

---

## 📁 Structure du projet

```
tp05-php/
├── 📂 sql/
│   └── gestion_etudiants.sql    # schéma + données de test
├── 📂 css/
│   └── style.css                # mise en forme
├── ⚙️  config.example.php        # modèle de config (commité)
├── 🔒 config.local.php           # config réelle (gitignore)
├── 🔌 connexion.php              # crée $pdo (objet PDO)
├── 🧰 fonctions.php              # e(), redirect(), validation, requêtes
├── 🏠 index.php                  # page d'accueil
├── 📋 liste.php                  # liste des étudiants
├── ➕ ajouter.php                # formulaire d'ajout (INSERT préparé)
├── 🔍 rechercher.php             # recherche par nom (LIKE préparé)
├── ✏️  modifier.php               # édition (UPDATE préparé)
├── 🗑️  supprimer.php              # suppression (DELETE préparé, POST only)
└── ✅ test-connexion.php         # vérifie la connexion
```

---

## 📚 Réponses aux questions du TP

> Chaque activité du PDF est reprise ci-dessous avec ses questions et leurs réponses.

### 🧩 Activité 1 — Comprendre une base de données relationnelle

> **Q1.** Que représente une ligne de cette table ?

Une ligne représente **un enregistrement unique**, c'est-à-dire un étudiant précis avec toutes ses informations (nom, prénom, âge, formation, moyenne). En anglais : *row* ou *record*.

> **Q2.** Que représente une colonne ?

Une colonne représente **un attribut** (un champ) que partagent tous les enregistrements : ici `nom`, `prenom`, `age`, `formation`, `moyenne`. Chaque colonne a un **type** (`INT`, `VARCHAR`, `DECIMAL`…) qui définit les valeurs autorisées.

> **Q3.** Pourquoi chaque étudiant possède-t-il un identifiant ?

Parce que plusieurs étudiants peuvent avoir le même nom, le même prénom, le même âge… L'`id` est une **clé primaire** : une valeur **unique et stable** qui identifie chaque ligne sans ambiguïté. C'est indispensable pour cibler *une* ligne précise dans `UPDATE`/`DELETE`, et pour les relations entre tables (clé étrangère).

> **Q4.** Pourquoi une base de données peut-elle être plus pratique pour rechercher et modifier des données ?

- **Recherche rapide** — les SGBD utilisent des **index** : chercher parmi 1 million d'étudiants se fait en millisecondes, contrairement à un fichier JSON qu'il faut parcourir ligne par ligne.
- **Requêtes puissantes** — `WHERE`, `ORDER BY`, `JOIN`, agrégations (`AVG`, `COUNT`) : on exprime le *quoi*, pas le *comment*.
- **Intégrité** — contraintes (`NOT NULL`, `UNIQUE`, clés étrangères) rejettent les données invalides.
- **Concurrence** — plusieurs utilisateurs peuvent lire/écrire simultanément sans corruption (transactions ACID).
- **Cohérence** — un seul endroit à mettre à jour, pas de duplication.

---

### 🧩 Activité 2 — Créer la base et la table avec SQL

> **Q1.** Pourquoi `id` est-il une clé primaire ?

Parce qu'il **identifie chaque ligne de manière unique**. Une clé primaire garantit qu'aucune valeur ne se répète et qu'aucune valeur n'est `NULL`. C'est indispensable pour cibler une ligne précise dans `WHERE id = ...`.

> **Q2.** Pourquoi `nom` est-il déclaré `NOT NULL` ?

Pour **imposer qu'une valeur soit toujours présente**. Un étudiant sans nom n'a pas de sens métier — `NOT NULL` rejette l'insertion d'une valeur absente.

> **Q3.** Que signifie `AUTO_INCREMENT` ?

Que MySQL **génère automatiquement** la valeur suivante à chaque insertion. La première ligne reçoit `1`, la suivante `2`, etc. Ça évite les collisions et les oublis.

> **Q4.** Pourquoi la moyenne n'est-elle pas stockée dans une colonne de type texte ?

Parce que `DECIMAL(4,2)` permet :
- de **comparer** et **trier** numériquement (`WHERE moyenne >= 10`, `ORDER BY moyenne DESC`) ;
- des **calculs** (`AVG(moyenne)`) ;
- une **validation** au niveau du SGBD (une chaîne `"abc"` est rejetée).

En `VARCHAR`, `"10" < "9"` serait *vrai* (comparaison alphabétique) — catastrophe pour des notes.

> **Q5.** Que se passe-t-il si l'on tente d'insérer `NULL` dans une colonne obligatoire ?

MySQL **rejette l'insertion** avec une erreur (`Column 'nom' cannot be null`). La ligne n'est pas créée.

---

### 🧩 Activité 3 — Insérer des étudiants avec `INSERT`

> **Q1.** Quel est le rôle de `INSERT INTO` ?

Ajouter **une ou plusieurs nouvelles lignes** dans une table. On liste les colonnes cibles et les valeurs correspondantes via `VALUES`.

> **Q2.** Quel est le rôle de `SELECT` ?

**Lire** des données depuis une table. C'est la seule instruction qui ne modifie rien (lecture seule). On peut projeter des colonnes précises, filtrer (`WHERE`), trier (`ORDER BY`), agréger, etc.

> **Q3.** À quoi sert la clause `WHERE` ?

À **filtrer** les lignes : seules celles qui satisfont la condition sont renvoyées (ou modifiées/supprimées dans `UPDATE`/`DELETE`). Sans `WHERE`, **toutes les lignes** sont concernées — dangereux pour `UPDATE`/`DELETE`.

> **Q4.** À quoi sert `ORDER BY` ?

À **trier** le résultat selon une ou plusieurs colonnes, en ordre croissant (`ASC`, par défaut) ou décroissant (`DESC`). Ex. `ORDER BY moyenne DESC` classe du meilleur au moins bon.

> **Q5.** Quelle différence existe entre `SELECT *` et la sélection de colonnes précises ?

- `SELECT *` renvoie **toutes les colonnes** — pratique en exploration, mais inefficace en production (réseau, mémoire) et fragile (l'ordre des colonnes change si le schéma évolue).
- `SELECT id, nom, prenom` renvoie **uniquement l'utile** — plus léger, plus lisible, plus sûr. C'est ce qu'on utilise dans le code.

---

### 🧩 Activité 4 — Modifier et supprimer avec SQL

> **Q1.** Quel est le rôle de `UPDATE` ?

Modifier les valeurs d'une ou plusieurs **lignes existantes**. Syntaxe : `UPDATE table SET col = val WHERE condition`. **Sans `WHERE`, toutes les lignes sont modifiées.**

> **Q2.** Quel est le rôle de `DELETE` ?

Supprimer une ou plusieurs lignes. Syntaxe : `DELETE FROM table WHERE condition`. **Sans `WHERE`, toutes les lignes sont supprimées** — la table peut devenir vide.

> **Q3.** Pourquoi faut-il vérifier attentivement la clause `WHERE` ?

Parce qu'une erreur de `WHERE` (`id = 2` au lieu de `id = 22`, ou oubli complet) peut modifier ou supprimer **toutes les données** en une requête — **irréversible** sans sauvegarde. Bonne pratique : faire d'abord un `SELECT` avec le même `WHERE` pour vérifier les lignes concernées.

> **Q4.** Pourquoi vaut-il mieux utiliser un identifiant plutôt qu'un nom pour modifier un étudiant ?

Parce qu'un nom **n'est pas unique** : plusieurs « Dupont » peuvent exister. `WHERE nom = 'Dupont'` modifierait *tous* les Dupont. L'`id` est unique et stable → il cible **une seule ligne**, précisément celle voulue.

---

### 🧩 Activité 5 — Créer la connexion PDO

> **Q1.** Quel est le rôle de `new PDO(...)` ?

Instancier la classe `PDO` — cela **ouvre une connexion** à la base et retourne un **objet** `$pdo` qu'on utilise ensuite pour toutes les requêtes. En cas d'échec, une `PDOException` est levée.

> **Q2.** À quoi sert `require_once` ?

Inclure un fichier PHP en s'assurant qu'il n'est **chargé qu'une seule fois**, même si plusieurs `require_once` l'appellent. Évite les erreurs *« Cannot redeclare class/function »*.

> **Q3.** Pourquoi utilise-t-on `__DIR__` pour construire le chemin du fichier ?

`__DIR__` renvoie le **chemin absolu du dossier du fichier courant**. Construire `__DIR__ . '/connexion.php'` garantit que le fichier est trouvé **quel que soit le répertoire de travail** du processus PHP. Un chemin relatif comme `'connexion.php'` dépendrait du CWD, ce qui casse facilement.

> **Q4.** Pourquoi ne doit-on pas afficher les détails techniques d'une erreur de connexion aux utilisateurs ?

Parce que le message révèle des **informations sensibles** (version MySQL, utilisateur, nom de la base, chemin serveur). Un attaquant peut s'en servir pour cibler son attaque. On log l'erreur côté serveur (`error_log`) et on affiche un message **générique**.

> **Q5.** Pourquoi les identifiants de connexion doivent-ils rester confidentiels ?

Parce que quiconque les possède peut **se connecter directement à la base** : lire, modifier, supprimer ou exfiltrer toutes les données. Ne jamais les écrire en dur ni les pousser sur GitHub (l'historique git est difficile à purger). C'est pourquoi `config.local.php` est **gitignore**.

---

### 🧩 Activité 6 — Lire les étudiants depuis PHP

> **Q1.** Quel est le rôle de `$pdo->query()` ?

Exécuter une requête SQL **sans paramètre** et retourner un objet `PDOStatement` qu'on peut parcourir. Réservé aux requêtes **statiques** — dès qu'il y a une entrée utilisateur, on utilise `prepare()`.

> **Q2.** Que retourne `fetchAll()` ?

Un **tableau** contenant **toutes les lignes** du résultat, chaque ligne étant elle-même un tableau. Avec `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`, chaque ligne est un **tableau associatif** (`['id' => 1, 'nom' => 'Dupont', ...]`).

> **Q3.** Pourquoi utilise-t-on `foreach` ?

Pour **parcourir chaque ligne** du tableau et générer une ligne HTML `<tr>` par étudiant. C'est la façon idiomatique en PHP de transformer un tableau de données en sortie HTML.

> **Q4.** Pourquoi utilise-t-on `htmlspecialchars()` lors de l'affichage des chaînes ?

Pour **empêcher les injections XSS**. Si un étudiant s'appelle `<script>alert(1)</script>`, sans échappement le navigateur exécuterait le script. `htmlspecialchars()` convertit `<`, `>`, `&`, `"`, `'` en entités HTML inoffensives → la chaîne s'affiche **en texte** au lieu d'être interprétée comme du HTML.

> **Q5.** Quelle différence existe entre les données stockées dans la base et le HTML généré ?

- La **base** stocke des **données brutes** — texte, nombres, sans sémantique HTML.
- Le **HTML généré** est une **représentation** de ces données, où certains caractères ont un sens spécial (`<`, `>`, `"`…).

D'où la règle d'or : **échapper à la sortie**, pas à l'entrée. On stocke les données telles quelles, et on les échappe au moment où on les injecte dans du HTML (avec `htmlspecialchars`), du SQL (via requête préparée), du JSON (`json_encode`), etc.

---

### 🧩 Activité 7 — Ajouter un étudiant avec un formulaire

> **Q1.** Pourquoi la validation HTML ne suffit-elle pas ?

Parce que la validation HTML (`required`, `min`, `max`, `type="number"`) s'exécute **dans le navigateur** — donc sous le contrôle de l'utilisateur. Il peut désactiver JavaScript, modifier les attributs via les DevTools, ou envoyer une requête avec `curl`. Aucune de ces validations n'est fiable.

> **Q2.** Pourquoi faut-il vérifier les données côté serveur ?

Parce que **le serveur est la seule autorité de confiance**. Toute donnée reçue (POST, GET, cookies, headers) doit être considérée comme **potentiellement malveillante**. La validation serveur protège contre les données corrompues, les injections SQL et les attaques automatisées.

> **Q3.** Pourquoi `id` n'apparaît-il pas dans le formulaire ?

Parce que `id` est une **clé primaire auto-générée** (`AUTO_INCREMENT`) : c'est le SGBD qui l'attribue à l'insertion. L'utilisateur ne doit pas choisir son identifiant — ça casserait l'unicité et permettrait des manipulations malveillantes.

> **Q4.** Comment vérifier que l'étudiant a réellement été ajouté à la base ?

- Rediriger vers `liste.php` après insertion → l'étudiant apparaît dans la liste.
- `$pdo->lastInsertId()` renvoie l'`id` attribué → si non nul, l'insertion a réussi.
- `$stmt->rowCount()` vaut `1` après l'`INSERT`.
- En dernier recours : `SELECT * FROM etudiants ORDER BY id DESC LIMIT 1;`.

---

### 🧩 Activité 8 — Utiliser une requête préparée

> **Q1.** Quel est le rôle de `prepare()` ?

Envoyer au serveur MySQL le **squelette** de la requête, avec des marqueurs (`:nom`, `?`) à la place des valeurs. MySQL **analyse et compile** la structure une seule fois — les valeurs seront injectées ensuite séparément. C'est la clé de la protection contre l'injection SQL.

> **Q2.** Quel est le rôle de `execute()` ?

Fournir les **valeurs réelles** qui remplacent les marqueurs, et **exécuter** la requête. On lui passe un tableau associatif (`['nom' => $nom, ...]`) pour les paramètres nommés, ou un tableau indexé pour les `?`.

> **Q3.** À quoi correspondent `:nom`, `:prenom` et les autres paramètres nommés ?

Ce sont des **paramètres nommés** (placeholders). Ils marquent les positions où `execute()` injectera les valeurs. Ils rendent la requête plus lisible que les `?` quand il y a beaucoup de valeurs.

> **Q4.** Pourquoi ne faut-il pas construire la requête SQL en concaténant directement les données du formulaire ?

Parce que cela ouvre la porte à l'**injection SQL**. Si l'utilisateur saisit `x', ''); DROP TABLE etudiants; --` comme nom, la requête concaténée devient :

```sql
INSERT INTO etudiants (nom, ...) VALUES ('x', ''); DROP TABLE etudiants; --', ...)
```

→ la table est supprimée. Avec `prepare()` + `execute()`, la valeur est envoyée **séparément** : MySQL la traite comme du **texte brut**, jamais comme du code SQL.

> **Q5.** Une requête préparée remplace-t-elle la validation des données ? Justifiez.

**Non.** Les deux sont **complémentaires** :

- la requête préparée protège contre l'**injection SQL** (sécurité) ;
- la validation protège contre les **données invalides** (métier) : âge négatif, moyenne > 20, nom vide…

Une requête préparée acceptera sans broncher `age = -5` si la validation serveur ne l'a pas bloqué avant. Il faut les deux.

---

### 🧩 Activité 9 — Rechercher un étudiant avec GET

> **Q1.** Pourquoi `GET` est-il adapté à une recherche ?

Parce que la recherche est une **opération de lecture, idempotente et partageable** :

- les paramètres apparaissent dans l'URL → on peut **copier le lien**, le mettre en favori ;
- actualiser (F5) **ne redemande pas** de renvoyer le formulaire ;
- le résultat est cachable ;
- sémantiquement correct : on *consulte* une ressource.

`POST` serait inadapté : URL non partageable, F5 gênant, et on mentirait sur la sémantique.

> **Q2.** Quel est le rôle de `LIKE` ?

Faire une **recherche par motif** au lieu d'une égalité stricte. `WHERE nom = 'Dupont'` exige la correspondance exacte ; `WHERE nom LIKE '%dup%'` cherche « tout nom **contenant** `dup` ».

> **Q3.** À quoi servent les caractères `%` dans cette requête ?

`%` est un **joker** qui remplace « zéro ou plusieurs caractères ». `'%' . $nomRecherche . '%'` signifie « n'importe quoi + le terme + n'importe quoi ». Exemples :

- `LIKE 'Dup%'` → commence par « Dup » (Dupont, Dupuis) ;
- `LIKE '%ont'` → finit par « ont » (Dupont, Simon) ;
- `LIKE '%up%'` → contient « up ».

> **Q4.** Pourquoi utiliser une requête préparée même pour une recherche ?

Parce que la valeur de recherche vient de **l'utilisateur** (`$_GET['nom']`). Sans préparation, un terme comme `%' OR 1=1 --` révélerait **tous les étudiants**. La recherche est l'un des points d'entrée les plus exploités par les scanners automatiques.

---

### 🧩 Activité 10 — Modifier un étudiant

> **Q1.** Pourquoi l'identifiant doit-il être vérifié ?

Parce qu'il vient de l'URL (`?id=...`) — donc **entièrement contrôlé par l'utilisateur**. Sans vérification (`filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)`), on pourrait recevoir `id=abc` (erreur SQL), `id=9999999999999999999` (dépassement), ou `id=1 OR 1=1` (injection). La vérification garantit un **entier positif valide**.

> **Q2.** Pourquoi faut-il vérifier que l'étudiant existe ?

- **UX** — afficher *« Étudiant introuvable »* plutôt qu'un formulaire vide et un `UPDATE` qui ne fait rien.
- **Sécurité** — ne pas opérer sur des lignes fantômes, éviter qu'un identifiant arbitraire révèle un comportement anormal.

> **Q3.** Pourquoi l'identifiant ne doit-il pas être modifiable comme les autres champs ?

Parce que c'est la **clé primaire** — l'identité même de la ligne. Si l'utilisateur pouvait la changer :

- il pourrait **créer des collisions** avec un autre id ;
- ou **cibler une autre ligne** dans le `UPDATE` (attaque : *« je modifie mon profil et ça modifie celui de l'admin »*).

L'id est passé en `<input type="hidden">` **uniquement** pour cibler la bonne ligne, jamais éditable.

> **Q4.** Pourquoi faut-il utiliser une requête préparée pour `UPDATE` ?

Pour la même raison que pour `INSERT` : les valeurs viennent du formulaire. Une concaténation permettrait une injection SQL — par exemple dans le champ `nom` :

```sql
', moyenne = 20 WHERE id = 1; --
```

→ cela modifierait la moyenne de l'étudiant 1 en contournant la validation. La requête préparée bloque ce type d'attaque.

---

### 🧩 Activité 11 — Supprimer un étudiant

> **Q1.** Pourquoi la suppression est-elle une opération à protéger ?

Parce qu'elle est **irréversible** (sauf sauvegarde). Contrairement à une modification qu'on peut corriger, une suppression détruit des données. Elle doit donc être :

- **confirmée** par l'utilisateur (dialogue *« Êtes-vous sûr ? »*) ;
- **authentifiée** (seul un utilisateur autorisé peut supprimer) ;
- **protégée contre le CSRF** (token en TP6) ;
- **déclenchée par POST**, jamais par un simple lien.

> **Q2.** Pourquoi ne faut-il pas supprimer une ligne uniquement à partir du nom ?

Parce que le nom **n'est pas unique** — plusieurs « Martin » ou « Dupont » peuvent exister. `DELETE FROM etudiants WHERE nom = 'Martin'` supprimerait *tous* les Martin. On cible **toujours** par la clé primaire (`id`).

> **Q3.** Pourquoi privilégier `POST` pour déclencher la suppression ?

Parce qu'un `GET` peut être déclenché **sans intention de l'utilisateur** :

- par le préchargement du navigateur (Chrome prefetch les liens) ;
- par un crawler (Googlebot suit tous les liens) ;
- par un attaquant via `<img src="http://site/supprimer.php?id=1">` — le navigateur charge l'image, la suppression a lieu.

`POST` ne peut être envoyé que par une **soumission de formulaire explicite** — donc une action consciente. C'est la sémantique HTTP : `GET` = lecture, `POST` = modification.

> **Q4.** Comment vérifier qu'une ligne a été supprimée ?

- `$stmt->rowCount()` après `execute()` renvoie le **nombre de lignes affectées** : `0` = aucune ligne avec cet id, `1` = suppression réussie.
- Ou faire un `SELECT * FROM etudiants WHERE id = :id` après → doit renvoyer vide.
- Ou recharger la liste et vérifier visuellement.

---

## 🛡️ Bonnes pratiques appliquées

| Pratique | Où c'est visible |
|---|---|
| 🔐 Identifiants hors du code source | `config.example.php` + `config.local.php` (gitignore) |
| 🛡️ Requêtes préparées partout | `prepare()` + `execute([...])` dans tous les fichiers |
| 🧼 Échappement HTML | `e()` = `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` |
| ✅ Validation serveur | `validerEtudiant()` dans `fonctions.php` |
| 🙈 Erreurs masquées à l'utilisateur | `connexion.php` → message générique + `error_log` |
| 🗑️ Suppression en POST | `supprimer.php` rejette les GET (405) |
| 🔁 Redirections après action | `redirect('liste.php')` (pattern **POST-Redirect-GET**) |

---

## 🔮 Prochaines étapes (TP6)

Le TP6 ajoutera la couche **sécurité** :

- 🎫 Tokens **CSRF** sur les formulaires
- 🔑 `password_hash` / `password_verify` pour un système de login
- 🔄 Régénération de session (`session_regenerate_id`)
- 🛡️ En-têtes HTTP de sécurité (CSP, `X-Content-Type-Options`…)
- ⏱️ Limitation de tentatives (rate limiting)

Le code de TP5 est déjà structuré pour les accueillir (helpers centralisés, requêtes préparées, échappement systématique).

---

<div align="center">

*TP réalisé dans le cadre du cours **Développement Web côté serveur** (L2)*

</div>