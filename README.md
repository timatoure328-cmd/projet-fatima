# Gestion des étudiants UADB

Application PHP/MySQL adaptée au code fourni par le professeur. Cette procédure est destinée à **Windows** et ne nécessite pas phpMyAdmin.

## 1. Préparer Windows

Installez PHP et MySQL/MariaDB, ou utilisez une distribution comme XAMPP ou WampServer qui les fournit. Le site utilise le serveur PHP intégré ; Apache n’est pas nécessaire.

Démarrez MySQL :

- **XAMPP** : ouvrez XAMPP Control Panel et cliquez sur **Start** en face de MySQL.
- **WampServer** : démarrez WampServer et attendez que son icône indique que les services sont actifs.
- **MySQL installé séparément** : ouvrez `services.msc`, trouvez le service MySQL, puis cliquez sur **Démarrer**.

Ouvrez le dossier du projet dans VS Code, puis **Terminal > Nouveau terminal**. Les commandes suivantes sont écrites pour l’**Invite de commandes Windows (`cmd.exe`)**. Dans VS Code, choisissez `Command Prompt` dans le menu à côté du bouton `+` du terminal. Vérifiez que le terminal est dans le dossier qui contient `database.sql` :

```cmd
dir database.sql
php -v
php -m | findstr /I "PDO pdo_mysql"
mysql --version
```

La commande des extensions doit afficher `PDO` et `pdo_mysql`. Si `php` ou `mysql` n’est pas reconnu, ajoutez leurs dossiers `bin` au `PATH`, ou utilisez leurs chemins complets. Avec XAMPP, ils se trouvent généralement dans `C:\xampp\php` et `C:\xampp\mysql\bin`.

## 2. Première installation : créer la base

Dans le terminal, depuis le dossier du projet, importez le fichier SQL :

```cmd
mysql -u root -p < database.sql
```

Entrez le mot de passe MySQL quand il est demandé. Si le compte `root` n’a pas de mot de passe, utilisez plutôt :

```cmd
mysql -u root < database.sql
```

Si `mysql` n’est pas dans le `PATH`, utilisez son chemin complet. Exemple XAMPP :

```cmd
C:\xampp\mysql\bin\mysql.exe -u root -p < database.sql
```

Le script crée `gestion_etudiants`, les tables `etudiants`, `filieres`, `niveaux` et les niveaux `L1`, `L2`, `L3`. Pour une première installation, aucune migration n’est nécessaire.

Exécutez l’import une seule fois. Si vous avez déjà créé les tables, ne relancez pas le fichier : continuez directement à l’étape suivante.

## 3. Première installation : créer le compte de l’application

Ouvrez la console MySQL :

```cmd
mysql -u root -p
```

À l’invite `mysql>`, collez les commandes suivantes. Remplacez le texte du mot de passe par celui que vous choisissez, et utilisez le même dans les deux commandes :

```sql
CREATE USER IF NOT EXISTS 'gestion_app'@'127.0.0.1' IDENTIFIED BY 'remplacer-par-votre-mot-de-passe';
ALTER USER 'gestion_app'@'127.0.0.1' IDENTIFIED BY 'remplacer-par-votre-mot-de-passe';
GRANT SELECT, INSERT, UPDATE, DELETE ON gestion_etudiants.* TO 'gestion_app'@'127.0.0.1';
EXIT;
```

`EXIT;` quitte MySQL. Le compte `gestion_app` permet à l’application de consulter et modifier les données, sans lui donner les droits d’administration de MySQL.

## 4. Démarrer le projet

Dans le terminal `cmd.exe`, toujours à la racine du projet, définissez les paramètres de connexion puis démarrez PHP :

```cmd
set "DB_HOST=127.0.0.1"
set "DB_NAME=gestion_etudiants"
set "DB_USER=gestion_app"
set "DB_PASSWORD=remplacer-par-votre-mot-de-passe"
php -S 127.0.0.1:8000
```

Remplacez le mot de passe par celui choisi à l’étape précédente. Laissez le terminal ouvert : il exécute le serveur. Ouvrez ensuite cette adresse dans votre navigateur :

http://127.0.0.1:8000

Pour arrêter le site, cliquez dans le terminal du serveur et appuyez sur `Ctrl+C`.

## 5. Redémarrer lors des prochaines séances

MySQL, la base et le compte existent déjà : **ne réimportez pas** `database.sql` et ne recréez pas l’utilisateur. Ouvrez un nouveau terminal `cmd.exe` dans VS Code et exécutez :

```cmd
set "DB_HOST=127.0.0.1"
set "DB_NAME=gestion_etudiants"
set "DB_USER=gestion_app"
set "DB_PASSWORD=votre-mot-de-passe-mysql"
php -S 127.0.0.1:8000
```

Les commandes `set` doivent être répétées dans chaque nouveau terminal. Vérifiez également que MySQL est démarré dans XAMPP, WampServer ou les services Windows.

## Dépannage rapide

- **`Accès MySQL refusé`** : vérifiez le mot de passe et les variables `DB_USER`/`DB_PASSWORD`. Assurez-vous aussi que le compte a les droits sur `gestion_etudiants`.
- **`La base gestion_etudiants est introuvable`** : vérifiez que l’import SQL a réussi et que `DB_NAME` vaut `gestion_etudiants`.
- **`Table ... doesn't exist`** : le schéma n’a pas été importé ou la mauvaise base est sélectionnée. Sur une première installation, revenez à l’étape 2.
- **`mysql` ou `php` n’est pas reconnu** : utilisez les exécutables de XAMPP (`C:\xampp\mysql\bin\mysql.exe`, `C:\xampp\php\php.exe`) ou ajoutez leurs dossiers au `PATH`.
- **`Address already in use`** : le port 8000 est déjà occupé. Arrêtez l’autre serveur avec `Ctrl+C` ou démarrez celui-ci avec `php -S 127.0.0.1:8001`.

## Organisation du projet

L’application à exécuter se trouve à la racine du projet : pages séparées pour les listes, formulaires modaux, suppressions sécurisées, connexion PDO et gabarits partagés.

Le schéma suit les colonnes du professeur : `niveaux(id_niveau, libelle)`, `filieres(id_filiere, nom_filiere)` et `etudiants(id_etudiant, matricule, nom, prenom, date_naissance, email, id_filiere, id_niveau)`. Les clés étrangères empêchent de supprimer une filière ou un niveau encore affecté à un étudiant.