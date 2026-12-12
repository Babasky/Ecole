# Application scolaire

Application de gestion d'école : élèves, enseignants, classes, matières, notes, frais scolaires et absences. Elle est écrite en PHP procédural (aucune classe), avec MySQL et Bootstrap 5. Il faut un compte pour y accéder.

## Lancer le projet après un clone

### 1. Ce qu'il faut sur la machine

- **PHP 7.4 ou plus récent**, avec l'extension `mysqli` activée
- **MySQL 5.7+ ou MariaDB 10.3+**
- **Git**, pour cloner le dépôt
- **Une connexion internet**, car Bootstrap est chargé depuis un CDN

Pour tout avoir d'un coup, le plus simple est d'installer un paquet qui regroupe PHP et MySQL :

| Système | Solution |
|---|---|
| Windows | [Laragon](https://laragon.org) ou [XAMPP](https://www.apachefriends.org) |
| macOS | `brew install php mariadb`, ou XAMPP |
| Linux (Debian, Ubuntu) | `sudo apt install php php-mysql mariadb-server git` |

Vérifiez que PHP est bien installé : `php -v`. Pour contrôler `mysqli` : `php -m | grep mysqli` (sous Windows : `php -m | findstr mysqli`).

### 2. Cloner le dépôt

```bash
git clone <adresse-du-depot> ecole
cd ecole
```

Remplacez `<adresse-du-depot>` par l'adresse de votre dépôt.

### 3. Démarrer MySQL

- Avec Laragon ou XAMPP : lancez MySQL depuis le panneau de contrôle.
- Sous Linux : `sudo systemctl start mariadb` (ou `mysql`).
- Sous macOS avec Homebrew : `brew services start mariadb`.

### 4. Créer la base de données

Depuis le dossier du projet :

```bash
mysql -u root -p < database/schema.sql
```

Le mot de passe demandé est celui de l'utilisateur `root` de MySQL. Avec XAMPP et Laragon il est vide : appuyez simplement sur Entrée, ou lancez la commande sans `-p`.

Sans ligne de commande, ouvrez phpMyAdmin (`http://localhost/phpmyadmin`), allez dans l'onglet **Importer** et choisissez le fichier `database/schema.sql`.

Si vous voulez des données pour essayer l'application (trois classes, trois matières, trois enseignants, trois élèves), importez aussi `database/donnees_test.sql` de la même façon. C'est facultatif.

### 5. Régler l'accès à la base

Ouvrez `config/config.php` et vérifiez ces quatre lignes :

```php
define('DB_HOTE', 'localhost');
define('DB_NOM', 'ecole');
define('DB_UTILISATEUR', 'root');
define('DB_MOT_DE_PASSE', '');
```

Avec XAMPP ou Laragon, il n'y a rien à changer. Sinon, mettez le mot de passe de votre utilisateur MySQL. Dans le même fichier, vous pouvez changer le nom de l'école (`NOM_ECOLE`) et la devise (`DEVISE`).

### 6. Démarrer l'application

**Option A : serveur intégré de PHP.** Aucun Apache à installer. Depuis la racine du projet :

```bash
php -S localhost:8000
```

Ouvrez ensuite `http://localhost:8000`. Pour arrêter le serveur, faites `Ctrl + C`.

**Option B : Apache (XAMPP, Laragon, WAMP).** Placez le dossier du projet dans `htdocs` (XAMPP) ou `www` (Laragon, WAMP), puis ouvrez `http://localhost/ecole/` (le dernier mot est le nom du dossier).

### 7. Créer le premier compte

Au premier lancement, aucun compte n'existe : l'application vous renvoie vers une page de création de l'administrateur. Renseignez un nom, une adresse e-mail et un mot de passe d'au moins 8 caractères. Cette page se ferme dès qu'un compte existe. Les comptes suivants se créent ensuite depuis le menu **Utilisateurs**.

## Si ça ne marche pas

| Message ou symptôme | Cause et solution |
|---|---|
| `Call to undefined function mysqli_connect()` | L'extension `mysqli` est désactivée. Dans `php.ini`, retirez le `;` devant `extension=mysqli`, puis relancez PHP. Sous Linux : `sudo apt install php-mysql`. |
| `Access denied for user 'root'` | Le mot de passe de `config/config.php` ne correspond pas. Sous Linux, MariaDB protège souvent `root` par le système : créez un utilisateur dédié (voir plus bas). |
| `Unknown database 'ecole'` | Le schéma n'a pas été importé. Reprenez l'étape 4. |
| `Connexion à la base impossible` | MySQL n'est pas démarré, ou `DB_HOTE` est faux. Reprenez l'étape 3. |
| La page s'affiche sans style ni icônes | Bootstrap vient d'un CDN : vérifiez votre connexion internet. |
| Les accents sont abîmés dans les données | Importez les fichiers SQL avec la ligne de commande ou phpMyAdmin tels quels : ils fixent déjà l'encodage en UTF-8. Si le problème persiste, supprimez la base (`DROP DATABASE ecole;`) et recommencez l'étape 4. |
| `Failed to listen on localhost:8000` | Le port est pris. Lancez par exemple `php -S localhost:8080`. |
| Les liens mènent à des pages introuvables en option B | Le dossier est placé hors de `htdocs` ou `www`, ou la racine du serveur est ailleurs. Le chemin de base est détecté automatiquement depuis la racine web. |

**Créer un utilisateur MySQL dédié** (utile sous Linux, ou pour ne pas utiliser `root`) :

```sql
CREATE USER 'ecole'@'localhost' IDENTIFIED BY 'un_mot_de_passe_solide';
GRANT ALL PRIVILEGES ON ecole.* TO 'ecole'@'localhost';
FLUSH PRIVILEGES;
```

Reportez ensuite `ecole` et ce mot de passe dans `DB_UTILISATEUR` et `DB_MOT_DE_PASSE`.

## Organisation des fichiers

```
ecole/
├── index.php, login.php, logout.php, register.php
├── config/config.php          réglages (base, nom de l'école, devise)
├── includes/
│   ├── init.php               à inclure en tête de chaque page
│   ├── db.php                 fonctions mysqli (db_select, db_ligne, db_exec...)
│   ├── auth.php               connexion, session, contrôle des droits
│   ├── fonctions.php          échappement, messages, CSRF, formats, listes
│   └── head.php, header.php, footer.php, scripts.php   gabarit HTML
├── modules/
│   ├── eleves/        index, form, fiche, supprimer
│   ├── enseignants/   index, form, supprimer
│   ├── classes/       index, form, supprimer
│   ├── matieres/      index, form, supprimer
│   ├── notes/         index, saisie, bulletin
│   ├── frais/         index, form, paiements, supprimer
│   ├── absences/      index, form, supprimer
│   └── utilisateurs/  index, form, supprimer   (administrateur seulement)
└── database/          schema.sql, donnees_test.sql
```

Chaque module suit le même modèle : `index.php` liste, `form.php` ajoute ou modifie, `supprimer.php` supprime.

## Ce que fait chaque partie

- **Élèves** : recherche par nom ou matricule, filtre par classe, fiche récapitulative (notes, frais, absences). Le matricule est généré automatiquement.
- **Notes** : saisie d'une classe entière pour une matière, un trimestre et un type d'évaluation. Le bulletin calcule les moyennes par matière et la moyenne générale pondérée par les coefficients, avec impression.
- **Frais** : un frais peut être créé pour un élève ou pour toute une classe. Les paiements se font en plusieurs versements, sans pouvoir dépasser le reste à payer.
- **Absences** : date, statut justifiée ou non, motif, filtres.
- **Comptes** : l'administrateur gère les comptes. Le rôle secrétaire accède à tout sauf aux comptes.

## Sécurité

Les requêtes SQL sont préparées, les mots de passe sont hachés avec `password_hash`, les formulaires portent un jeton CSRF, les suppressions passent par POST et toute sortie HTML est échappée. Les dossiers `config`, `includes` et `database` contiennent un `.htaccess` qui bloque l'accès direct sous Apache. Avec le serveur intégré de PHP ou un autre serveur, ce fichier est ignoré : n'exposez donc pas l'application telle quelle sur internet.

Il n'y a pas de limitation du nombre d'essais de connexion. Avant toute mise en ligne, passez en HTTPS, changez le mot de passe MySQL et ajoutez cette limitation.

`config/config.php` contient les identifiants de la base. Si vous publiez le dépôt, évitez d'y laisser un vrai mot de passe.

## Limites connues

Les frais sont en nombres entiers, sans centimes (adapté au FCFA). L'année scolaire n'est pas gérée : les notes sont rangées par trimestre uniquement, sans année.
