<div align="center">

# 🔐 TP6 — Authentification & Sécurité

**Application fil rouge · Développement Web côté serveur**

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Security](https://img.shields.io/badge/Security-Bcrypt%20%7C%20RBAC-red?style=for-the-badge)

[Présentation](#-présentation) · [Installation](#-installation) · [Structure](#-structure-du-projet) · [Réponses aux questions](#-réponses-aux-questions-du-tp) · [Synthèse](#-activité-12--questions-de-synthèse)

</div>

---

## 📌 Présentation

Ce TP transforme l'authentification codée en dur du TP4 en un **système réel, sécurisé et basé sur une base de données**. Nous utilisons **PDO** (TP5) pour stocker les utilisateurs, **`password_hash`** pour protéger les mots de passe, et **les sessions PHP** pour maintenir l'état de connexion. Un système de **rôles (RBAC)** différencie les accès entre `admin` et `user`.

---

## 🚀 Installation

### 1. Base de données
```sql
USE gestion_etudiants;

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    actif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### 2. Configurer les identifiants
```bash
cp config.example.php config.local.php
# Éditer config.local.php avec vos identifiants MySQL
```

### 3. Générer les hashs initiaux
Ouvrir <http://localhost:8000/generer_hash.php> dans le navigateur.
Copier les hashs générés dans la base :
```sql
INSERT INTO utilisateurs (username, password_hash, role) VALUES 
('admin', 'COLLER_LE_HASH_ICI', 'admin');
```

### 4. Lancer le serveur
```bash
php -S localhost:8000
```
Aller sur <http://localhost:8000/connexion.php>.

---

## 📁 Structure du projet

```
TP6/
├── 📂 sql/utilisateurs.sql      # Table utilisateurs
├── 📂 css/style.css             # Styles
├── ⚙️  config.example.php        # Modèle config (commité)
├── 🔒 config.local.php           # Config réelle (gitignore)
├── 🔌 connexion_bdd.php          # Connexion PDO
├── 🛡️  auth.php                   # Fonctions d'auth (protegerPage, etc.)
├── 🔑 generer_hash.php           # Générateur de hash bcrypt
├── 🚪 connexion.php              # Formulaire de login
├── 🚪 inscription.php            # Création de compte (user)
├── 🚪 deconnexion.php            # Destruction de session
├── 📊 dashboard.php              # Tableau de bord protégé
├── 👑 admin.php                  # Page admin (RBAC)
├── 👥 utilisateurs.php           # Liste des utilisateurs (admin)
├── 👥 utilisateur-creer.php      # Créer un compte (admin)
├── 👥 utilisateur-modifier.php   # Modifier rôle/statut (admin)
├── 👥 utilisateur-supprimer.php  # Supprimer (admin)
├── 📋 etudiants.php              # TP5 protégé
├── ➕ ajouter.php                # TP5 protégé
├── ✏️  modifier.php               # TP5 protégé
└── 🗑️  supprimer.php              # TP5 protégé
```

---

## 📚 Réponses aux questions du TP

### 🧩 Activité 1 — Le problème du code en dur

> **Q1.** Où sont stockés les identifiants dans cette version ?

Dans le **code source PHP** (`$usernameCorrect = "admin"; $passwordCorrect = "123456";`).

> **Q2.** Que se passe-t-il si l'on souhaite ajouter un deuxième utilisateur ?

Il faut **modifier le code source** et réécrire la logique de vérification (`if` supplémentaires) pour gérer plusieurs comptes. Cela devient vite ingérable.

> **Q3.** Que se passe-t-il si l'on souhaite changer le mot de passe ?

Il faut **modifier le code source**, puis redéployer l'application. Impossible de laisser l'utilisateur le faire lui-même.

> **Q4.** Pourquoi le stockage du mot de passe en clair est-il dangereux ?

Si quelqu'un accède au fichier (fuite GitHub, serveur compromis, backup exposé), il obtient **tous les mots de passe en clair**. Comme les utilisateurs réutilisent souvent leurs mots de passe, cela compromet aussi leurs autres comptes (banque, email...).

> **Q5.** Quelle information manque pour savoir **qui** est connecté ?

Il manque un **identifiant unique** (un `id` ou un `username`) stocké en session pour lier la session à une ligne spécifique de la base de données.

---

### 🧩 Activité 2 — Créer la table utilisateurs

> **Q1.** Pourquoi `username` est-il déclaré `UNIQUE` ?

Pour empêcher deux utilisateurs d'avoir le même nom d'utilisateur. Sans cela, la requête de connexion (`WHERE username = ...`) renverrait plusieurs lignes, créant une **ambiguïté critique**.

> **Q2.** Pourquoi la colonne s'appelle-t-elle `password_hash` et non `password` ?

Pour des raisons de **transparence et de sécurité**. Le nom indique clairement qu'on stocke une **empreinte** (hash) et non le mot de passe en clair. Cela évite qu'un développeur débutant ne fasse `SELECT password` et s'attende à voir le texte brut.

> **Q3.** Pourquoi `VARCHAR(255)` est-il adapté pour stocker un hash ?

Les hashs générés par `password_hash()` font 60 caractères (bcrypt) ou jusqu'à 96 caractères (argon2). `VARCHAR(255)` offre une **marge de sécurité** pour les futurs algorithmes, tout en restant compact.

> **Q4.** Pourquoi `actif` est-il de type `TINYINT(1)` plutôt que `VARCHAR` ?

`TINYINT(1)` est le type **booléen standard** en MySQL (0 ou 1). C'est plus léger, plus rapide à indexer et plus logique qu'un `VARCHAR` qui stockerait "oui"/"non".

> **Q5.** Que se passe-t-il si l'on tente d'insérer deux fois le même `username` ?

MySQL **rejette l'insertion** avec une erreur de type `Duplicate entry 'admin' for key 'username'`. La contrainte `UNIQUE` est absolue.

---

### 🧩 Activité 3 — Générer un mot de passe haché

> **Q1.** Le hash contient-il le mot de passe en clair ?

**Non.** C'est une empreinte mathématique à sens unique. On ne peut pas "lire" le mot de passe en regardant le hash.

> **Q2.** Deux exécutions successives de `password_hash()` avec le même mot de passe donnent-elles le même résultat ? Pourquoi ?

**Non.** `password_hash()` génère un **"salt" (sel) aléatoire** à chaque appel. Il l'intègre directement dans le hash final. C'est fait exprès pour empêcher les attaques par **Rainbow Table** (tables de hashs précalculés).

> **Q3.** Peut-on retrouver le mot de passe à partir du hash ?

**Non**, pas par une opération inverse. On ne peut que faire une **attaque par force brute** (essayer tous les mots de passe possibles) ou un **dictionnaire**. C'est pourquoi il faut des mots de passe longs et complexes.

> **Q4.** Pourquoi `password_verify()` est-il indispensable pour vérifier ?

Parce que `password_verify()` sait **extraire le salt** du hash stocké en base. Il re-hache le mot de passe fourni par l'utilisateur avec ce même salt, et compare les deux empreintes de manière sécurisée (protection contre les **timing attacks**). Faire `if ($hash === password_hash($password))` ne fonctionnerait jamais à cause du salt aléatoire.

---

### 🧩 Activité 4 — Connexion à la base

> **Q1.** Pourquoi ne pas afficher `$e->getMessage()` à l'utilisateur ?

Parce que le message d'erreur PDO révèle des **informations techniques sensibles** (version du serveur, nom d'utilisateur BDD, nom de la base, parfois le chemin). Un attaquant s'en sert pour préparer une attaque ciblée. On log l'erreur côté serveur, on affiche un message générique.

> **Q2.** Quel est le rôle de `ERRMODE_EXCEPTION` ?

Il demande à PDO de **lancer une exception** (`PDOException`) à chaque erreur SQL, au lieu de retourner silencieusement `false`. Cela force le développeur à gérer l'erreur (via `try/catch`) et évite de continuer l'exécution avec des données corrompues.

> **Q3.** Pourquoi `FETCH_ASSOC` simplifie-t-il l'affichage des résultats ?

Il retourne les lignes sous forme de **tableau associatif** (`['username' => 'admin', 'role' => 'admin']`) au lieu d'un tableau indexé (`[0 => 'admin', 1 => 'admin']`). Le code devient beaucoup plus lisible (`$u['role']` vs `$u[1]`).

---

### 🧩 Activité 5 — Formulaire de connexion

> **Q1.** Pourquoi utilise-t-on `method="POST"` et non `GET` ?

Parce que `POST` met les données dans le **corps de la requête**. Avec `GET`, le mot de passe apparaîtrait en clair dans l'URL, l'historique du navigateur, les logs du serveur et les proxies. `POST` est la seule méthode acceptable pour un mot de passe.

> **Q2.** Pourquoi utilise-t-on une requête préparée pour récupérer l'utilisateur ?

Pour éviter qu'un utilisateur malveillant ne fasse une **injection SQL** dans le champ `username` (ex: `admin' OR '1'='1`). La requête préparée garantit que la valeur est traitée comme du texte brut.

> **Q3.** Pourquoi le message "Identifiants incorrects." ne précise-t-il pas si c'est le nom ou le mot de passe qui est faux ?

Pour empêcher l'**énumération d'utilisateurs**. Si le message dit "Mot de passe incorrect", l'attaquant sait que le nom d'utilisateur existe. Il peut alors se concentrer sur le brute-force du mot de passe.

> **Q4.** Pourquoi le message d'erreur reste-t-il identique pour un compte inexistant, un mauvais mot de passe et un compte désactivé ?

Pour la même raison : ne donner **aucun indice** à un attaquant sur l'état du compte. Un compte désactivé et un compte inexistant sont indiscernables de l'extérieur.

> **Q5.** Pourquoi la session n'est-elle ouverte qu'après vérification du mot de passe ?

Parce qu'une session est un **état de confiance**. On ne doit jamais accorder cette confiance avant d'avoir prouvé l'identité de l'utilisateur. Si on ouvrait la session avant, un utilisateur avec un mauvais mot de passe aurait un `$_SESSION['connecte'] = true` temporaire.

---

### 🧩 Activité 6 — Fonctions d'authentification réutilisables

> **Q1.** Pourquoi `protegerPage()` redirige-t-il au lieu d'afficher un message ?

Parce qu'afficher un message laisserait l'utilisateur bloqué sur une page vide. Le rediriger vers la page de connexion est la **bonne pratique UX**. De plus, cela évite que le navigateur ne garde en cache une page à moitié chargée.

> **Q2.** Pourquoi `exit` est-il indispensable après `header()` ?

Parce que `header()` ne **stoppe pas** l'exécution du script PHP. Sans `exit`, PHP continuerait de générer le HTML de la page protégée et l'enverrait au navigateur (même si l'en-tête de redirection a été envoyé).

> **Q3.** Quelle est la différence entre `protegerPage()` et `protegerAdmin()` ?

`protegerPage()` vérifie seulement si l'utilisateur est **connecté**. `protegerAdmin()` vérifie s'il est connecté **ET** s'il a le rôle `admin`.

> **Q4.** Quel est l'intérêt de centraliser ces fonctions dans `auth.php` ?

Le principe **DRY** (Don't Repeat Yourself). Si on doit changer la logique de redirection ou ajouter une vérification (ex: vérifier que le compte est toujours actif en base), on le fait à **un seul endroit** au lieu de modifier 15 fichiers.

---

### 🧩 Activité 7 — Page protégée : tableau de bord

> **Q1.** Que se passe-t-il si l'on retire l'appel à `protegerPage()` ?

La page s'affiche normalement pour **tout le monde**, même sans être connecté. C'est une faille de sécurité majeure (accès non autorisé).

> **Q2.** Pourquoi la protection doit-elle être sur chaque page et non seulement sur le formulaire de connexion ?

Parce qu'un utilisateur peut **saisir l'URL directement** (`http://localhost:8000/dashboard.php`). Protéger seulement le formulaire de login ne bloque pas l'accès direct aux pages internes.

> **Q3.** Pourquoi utilise-t-on `htmlspecialchars()` sur le nom d'utilisateur ?

Pour éviter une faille **XSS**. Si un utilisateur s'inscrit avec le pseudo `<script>alert('hack')</script>`, sans échappement le script s'exécuterait chez tous les admins qui consultent la liste des utilisateurs.

> **Q4.** Le fait de cacher le lien suffit-il à protéger la page ? Justifier.

**Non.** Cacher un lien n'est que de la **sécurité par obscurité**. Un attaquant peut deviner l'URL (`/admin.php`) ou la trouver dans le code source. La seule protection fiable est la vérification des droits **côté serveur** à chaque requête.

---

### 🧩 Activité 8 — Déconnexion

> **Q1.** Pourquoi redirige-t-on vers `connexion.php` après la déconnexion ?

Pour que l'utilisateur arrive sur une page utile (se reconnecter) plutôt que sur une page blanche ou une erreur 404.

> **Q2.** Après déconnexion, si l'on essaie d'accéder à `dashboard.php`, que se passe-t-il ?

L'appel à `protegerPage()` détecte que `$_SESSION['connecte']` n'existe plus et redirige immédiatement vers `connexion.php`.

> **Q3.** Pourquoi ne faut-il pas se contenter d'afficher un message « Vous êtes déconnecté » ?

Parce que la session serait **toujours active côté serveur**. L'utilisateur pourrait revenir en arrière avec le bouton "Précédent" et retrouver l'accès. Il faut détruire la session (`session_destroy()`) pour invalider le cookie de session.

---

### 🧩 Activité 9 — Page d'administration (RBAC)

> **Q1.** Pourquoi `protegerAdmin()` appelle-t-il implicitement `estConnecte()` ?

Parce qu'un administrateur est **forcément un utilisateur connecté**. La fonction `estAdmin()` vérifie d'abord `estConnecte()`, puis vérifie le rôle. C'est une relation logique d'inclusion.

> **Q2.** Quel est le risque si l'on se contente de masquer le lien sans protéger la page ?

Un utilisateur avec le rôle `user` pourrait taper `http://localhost:8000/admin.php` dans la barre d'adresse et accéder à l'espace administrateur. C'est une **élévation de privilèges**.

> **Q3.** Pourquoi parle-t-on ici de contrôle d'accès basé sur les rôles (RBAC) ?

Parce qu'on associe des **permissions** à un **rôle** (`admin` ou `user`), et on vérifie le rôle de l'utilisateur pour autoriser ou refuser l'accès. C'est le modèle de sécurité standard des applications web.

---

### 🧩 Activité 10 — Inscription d'un utilisateur

> **Q1.** Pourquoi vérifie-t-on d'abord l'unicité du `username` avant l'`INSERT` ?

Pour offrir un **message d'erreur clair** à l'utilisateur ("Ce nom est déjà pris") au lieu de laisser MySQL planter avec une erreur technique (`PDOException`).

> **Q2.** Que se passerait-il sans cette vérification, sachant que `username` est `UNIQUE` ?

L'`INSERT` lancerait une exception `PDOException` (Duplicate entry) et la page afficherait une erreur 500. Pas très propre.

> **Q3.** Pourquoi la contrainte `UNIQUE` en base reste-t-elle indispensable même avec la vérification en PHP ?

À cause des **race conditions** (conditions de course). Deux requêtes simultanées pourraient passer la vérification `SELECT COUNT(*)` en même temps et tenter l'`INSERT`. La contrainte `UNIQUE` en base est la **seule garantie absolue** d'unicité.

> **Q4.** Pourquoi ne stocke-t-on jamais la confirmation du mot de passe ?

Elle sert **uniquement** à la validation côté formulaire (pour éviter les fautes de frappe). Une fois validé, seul le hash du mot de passe principal est nécessaire.

> **Q5.** Pourquoi le rôle est-il forcé à 'user' et non choisi dans le formulaire ?

Pour empêcher l'**escalade de privilèges**. Si le formulaire permettait de choisir `admin`, n'importe qui pourrait s'inscrire en tant qu'administrateur. C'est à un admin existant de promouvoir un utilisateur (via l'espace d'administration).

---

### 🧩 Activité 12 — Questions de synthèse

> **Q1.** Pourquoi ne faut-il jamais stocker un mot de passe en clair ?

Si la base est compromise, tous les mots de passe sont immédiatement utilisables. De plus, les utilisateurs réutilisent souvent leurs mots de passe sur d'autres sites (email, banque), multipliant l'impact de la fuite.

> **Q2.** Quelle est la différence entre **hachage** et **chiffrement** ?

- **Chiffrement** : réversible avec la bonne clé (comme un cadenas à code). On peut retrouver le message original.
- **Hachage** : irréversible (comme mixer un fruit). On ne peut pas reconstituer le fruit à partir du smoothie.

> **Q3.** Pourquoi `password_hash()` et `password_verify()` sont-ils préférés à `md5()` ou `sha1()` ?

Parce que `md5` et `sha1` sont **trop rapides**. Un attaquant peut tester des milliards de combinaisons par seconde (GPU). `password_hash()` utilise des algorithmes **volontairement lents** (bcrypt, argon2) et ajoute un **salt aléatoire** automatiquement.

> **Q4.** Pourquoi le message d'erreur de connexion doit-il rester générique ?

Pour empêcher l'**énumération d'utilisateurs**. Un message qui différencie "utilisateur inconnu" de "mot de passe incorrect" permet à un attaquant de découvrir quels comptes existent.

> **Q5.** Pourquoi protéger chaque page individuellement et non seulement le lien d'accès ?

Parce qu'un utilisateur peut accéder à une page en tapant son URL directement. La protection côté serveur est la seule barrière fiable (le client peut être contourné).

> **Q6.** Quelle est la différence entre **authentification** et **autorisation** ?

- **Authentification** : "Qui es-tu ?" (connexion, mot de passe).
- **Autorisation** : "Qu'as-tu le droit de faire ?" (rôles, permissions).

> **Q7.** Pourquoi `htmlspecialchars()` est-il systématiquement utilisé à l'affichage ?

Pour se protéger des failles **XSS**. Si une donnée stockée en base contient du code HTML/JS malveillant, `htmlspecialchars` l'affiche comme du texte brut au lieu de l'exécuter.

> **Q8.** Pourquoi la sécurité d'une application ne repose-t-elle jamais uniquement sur le JavaScript côté navigateur ?

Parce que le JavaScript s'exécute sur la **machine de l'utilisateur**, qui a le contrôle total : il peut désactiver JS, modifier le code via les DevTools, ou envoyer des requêtes directes avec `curl`. La sécurité doit toujours être appliquée **côté serveur**.

---

## 🛡️ Bonnes pratiques appliquées

| Pratique | Où c'est visible |
|---|---|
| 🔑 Hachage sécurisé | `password_hash()` + `password_verify()` |
| 🎫 Session sécurisée | `session_regenerate_id(true)` après login |
| 🚪 Protection des pages | `protegerPage()` / `protegerAdmin()` |
| 🎭 RBAC | Rôle `admin` vs `user`, vérification en base |
| 🙈 Messages génériques | "Identifiants incorrects" pour tous les cas |
| 🧼 Échappement HTML | `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` |
| 🛡️ Requêtes préparées | `prepare()` + `execute()` partout |
| 🗑️ Suppression POST | `utilisateur-supprimer.php` rejette les GET |

---

<div align="center">

*TP réalisé dans le cadre du cours **Développement Web côté serveur** (L2)*

</div>