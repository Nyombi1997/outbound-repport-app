# Outbound Reporting MVC

Application de reporting d'appels construite en `PHP`, `HTML`, `CSS`, `JavaScript` et `MySQL`, avec une structure `MVC`.

## Installation locale

La cible est PHP 8.3, Apache et MariaDB 11.4. Activez `pdo_mysql` et les extensions requises par PhpSpreadsheet, dont `zip` et `gd`. Installez les dépendances via `composer install`, vérifiez-les avec `composer check-platform-reqs --no-dev`, puis exposez le dossier `public/` comme `DocumentRoot` Apache, avec `mod_rewrite` et `AllowOverride FileInfo` pour ce dossier. À la racine d’un domaine, `APP_BASE_PATH` reste vide. Les routes `/dashboard` et `/index.php?route=%2Fdashboard` sont prises en charge.

Déclarez les variables de [.env.example](.env.example) dans l’environnement du processus PHP. Docker Compose doit les transmettre au conteneur PHP via son mécanisme de configuration existant. PHP lit l’environnement du processus. Le fichier d’exemple indique les noms attendus.

| Variables | Utilisation |
| --- | --- |
| `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` | Connexion MariaDB. Le port vaut 3306 par défaut. |
| `APP_URL`, `APP_BASE_PATH` | Origine publique du site pour les liens des e-mails, et préfixe URL facultatif pour les installations en sous-dossier. |
| `SMTP_HOST`, `SMTP_PORT`, `SMTP_USER`, `SMTP_PASSWORD`, `SMTP_FROM_EMAIL`, `SMTP_FROM_NAME` | Envoi SMTP avec STARTTLS. Le port vaut 587 par défaut. Sans configuration SMTP complète et URL publique valide, les envois échouent comme les autres erreurs de livraison. |

Pour une **nouvelle base locale**, appliquez [le schéma vide](database/schema.sql), puis les migrations dans l’ordre ci-dessous. Provisionnez ensuite le compte initial dans la base locale avec un mot de passe choisi pour cet environnement et haché par `password_hash()`. Pour une base existante, appliquez uniquement les migrations.

1. [Importation et paramétrage](sql_changements_import_parametrage.sql) ajoute `work_items.imported_at`, le renseigne à partir de `created_at` si nécessaire et ajoute les valeurs de disponibilité manquantes.
2. [Customer Lifetime](database/migrations/20261207_customer_lifetime.sql) ajoute l’historique client si nécessaire, la date manuelle, l’appréciation et les index. Il complète les fiches absentes à partir des données existantes.

## Roles

- `super_user`: cree les admins et agents, gere les listes, importe Excel, consulte tous les rapports.
- `admin`: cree les agents, importe Excel, consulte tous les rapports.
- `agent`: saisit et modifie ses rapports, consulte ses graphiques.

## Fonctions livrees

- Architecture MVC
- Authentification par session
- Email de bienvenue au premier login
- Gestion des utilisateurs par roles
- Creation utilisateur avec generation de mot de passe et email contenant les identifiants
- Suppression logique des utilisateurs sans perte des rapports
- Saisie et modification de rapports
- Gestion des campagnes par `admin` et `super_user`
- Choix d'une campagne par l'agent au moment de saisir un rapport
- Filtres par annee, mois, jour et agent
- Filtres et statistiques par campagne
- Totaux et graphiques simples
- Import Excel avec controle des entetes
- Import d'une base de travail Excel, assignation a un agent et modele Excel telechargeable
- Suivi de progression des bases assignees aux agents dans le dashboard admin/super_user
- Export Excel des rapports filtres
- Parametrage des campagnes par admin/super utilisateur
- Parametrage des status/categorie/types par super utilisateur
- Parametrage de `Package`, `Area` et `Customer gender` par admin/super utilisateur

## Campagnes

Les campagnes sont stockees dans la table existante `lookups` avec le type `campaign`.
Je n'ai pas ajoute de nouvelle table SQL.

Pour creer, modifier ou supprimer une campagne, connecte-toi avec un compte `admin` ou `super_user`, puis ouvre `Campagnes`.
La suppression d'une campagne supprime aussi tous les rapports lies a cette campagne.
Exemples de noms possibles:

- `Welcome client`
- `Verification technique`

Dans les rapports, la campagne choisie est enregistree dans la colonne existante `reports.extra_column_2`.
Dans l'interface et dans l'export Excel, cette colonne est affichee comme `Campagne`.

Si tu veux precharger des campagnes directement en SQL, ajoute seulement des lignes dans `lookups`, par exemple:




Le systeme utilise ensuite les tables et colonnes deja presentes dans ta structure:

- `lookups.type = 'campaign'` pour enregistrer les campagnes.
- `lookups.value` et `lookups.label` pour le nom de la campagne.
- `reports.extra_column_2` pour enregistrer la campagne choisie dans chaque rapport.
- `users.deleted_at` pour masquer un utilisateur supprime sans supprimer ses rapports.
- `work_items` pour stocker les lignes de la base de travail importee depuis Excel.
- `work_items.campaign` pour lier chaque ligne importee a la campagne du rapport a faire.
- `reports.work_item_id` pour lier un rapport d'appel a une ligne assignee.
- `lookups.type = 'channel'` pour les valeurs du select Channel.
- `lookups.type = 'package'` pour les valeurs du select Package.
- `lookups.type = 'area'` pour les valeurs du select Area.
- `lookups.type = 'customer_gender'` pour les valeurs du select Customer gender.

La colonne Excel `Customer Key` est volontairement ignoree; `Days Since Last Top Up` reste obligatoire et sert a remplir `Category` avec le suffixe `Days`.

Il n'y a pas de nouvelle table obligatoire pour ces listes: ajoute les valeurs depuis `Parametrage` avec un compte admin/super utilisateur, ou en SQL dans `lookups`, par exemple:

```sql
```

Action obligatoire pour utiliser les campagnes:


Tu peux aussi creer les campagnes directement dans l'application avec un compte `admin` ou `super_user`, depuis le menu `Campagnes`.

Si plus tard tu veux une structure SQL plus propre, tu peux ajouter une vraie table `campaigns` et une colonne `reports.campaign_id`, mais ce n'est pas necessaire pour que le systeme actuel fonctionne.

## Import Excel clients

Le fichier client Excel attendu peut contenir ces entetes:

```text
Customer ID | Customer Name | Service ID | GPONPlan | ONTSerial Number | Start Date | Email Address | contactnumber | Address | Last Top Up Expiry | Days Since Last Top Up | Status
```

L'import de la base de travail utilise la table existante `work_items`, conforme au SQL fourni. Les colonnes inconnues du fichier Excel sont ignorees. Une ligne est ignoree si elle ne contient ni `Customer ID`, ni `Service ID`. Si une ligne existe deja avec le meme `Customer ID` ou le meme `Service ID`, elle est mise a jour au lieu de creer un doublon.

La migration Customer Lifetime ajoute les index utilisés pour rechercher les lignes par identifiant client ou identifiant de service.

## Gestion clients et historique

Les clients sont indexes par `Customer ID`. Les imports de base de travail et les rapports saisis alimentent la fiche client et son evolution dans le temps.

Routes ajoutees:

- `/customers`
- `/customers/show?customer_id=...`

Les tables `customers` et `customer_history` sont créées au besoin par la [migration Customer Lifetime](database/migrations/20261207_customer_lifetime.sql).

Font Awesome est servi localement depuis:

- `public/vendor/fontawesome/css/all.min.css`
- `public/vendor/fontawesome/css/v4-shims.min.css`
- `public/vendor/fontawesome/webfonts/`

## Recommandations

- Creer au moins une campagne dans `Campagnes` avant que les agents saisissent leurs rapports.
- Completer toute la liste de `reason_type` dans la table `lookups`.
- Ajouter pagination, recherche plein texte et journal d'audit.

## Maintenance

- Routes: [routes.php](app/routes.php)
- Controllers: [Controllers](app/Controllers)
- Models: [Models](app/Models)
- Vues: [Views](app/Views)
- Excel: [ExcelService.php](app/Services/ExcelService.php)
- Mail: [MailService.php](app/Services/MailService.php)






## Suivi client et appréciation

La fiche client rassemble les rapports, les importations et les changements attestés par les données. Les filtres de la chronologie se combinent et conservent les indicateurs de synthèse sur toute la relation. La dernière interaction correspond à la date d’appel la plus récente. Le dernier rapport correspond à sa date d’enregistrement.

- `customers.manual_start_date` prévaut sur la date importée `customers.start_date`. Une importation sans date valide conserve la date importée précédemment. Les corrections sont enregistrées dans `customer_history` avec la date précédente, la nouvelle date et l’auteur.
- `POST /customers/start-date` nécessite une session, un jeton CSRF et la permission `edit_customer_start_date` pour un administrateur ou un super utilisateur. La règle existante de permissions autorise ces rôles par défaut. Le super utilisateur peut retirer ce droit depuis le formulaire de l’administrateur, via `user_permissions`.
- Un agent consulte ses propres rapports et les importations dont l’affectation enregistrée lui correspond. Pour les anciennes importations sans agent historisé, seule la ligne de travail actuellement accessible sert de source.
- `reports.satisfaction_level` accepte les niveaux 1 à 5. Les rapports antérieurs et les rapports Excel du format existant conservent la valeur NULL (« Non renseigné »). Les commentaires libres restent disponibles dans les détails.
- Une échéance connue est affichée dans la fiche. Les variations entre échéances enregistrées apparaissent dans la chronologie. Les dossiers et réclamations reprennent les références ou motifs structurés disponibles.
- Les formulaires GET transmettent `route` lorsque l’application utilise `index.php?route=…`. La pagination des rapports, des clients et de la base de travail conserve les critères. L’export des rapports applique les mêmes critères et le même périmètre agent à l’ensemble des résultats.

### Mise à jour sur la VM Ubuntu

1. Après validation locale, publiez le commit relu sur GitHub. Excluez les exports clients, les dumps et les configurations réelles du commit. Les anciens fichiers sensibles conservés localement sont sous `.local-data/`, qui est ignoré. Si une ancienne révision contenant un secret a été partagée, révoquez ce secret et traitez l’historique Git séparément.
2. Sur la VM, connectez-vous en SSH et ouvrez le répertoire du projet Compose existant. Relevez le commit actuellement déployé et les noms de service avec `git rev-parse HEAD` et `docker compose config --services`. Sauvegardez la base avant de déployer. Stockez le dump hors du dépôt, avec des droits d’accès restreints.
3. Placez-vous sur le commit validé en utilisant le flux Git habituel, par exemple `git fetch origin` suivi de `git merge --ff-only origin/<branche-validée>` si la branche distante pointe sur ce commit. Si les sources sont montées directement dans le conteneur, préparez la révision dans un répertoire séparé ou suspendez le trafic PHP pendant la migration.
4. Vérifiez que le service PHP reçoit les variables ci-dessus avec les valeurs de l’environnement existant. Configurez le site à la racine de son domaine avec `public/` comme répertoire servi. Appliquez les deux migrations à la base existante.
5. Remettez le service PHP/Apache en ligne. Pour un service construit localement, utilisez `docker compose up -d --no-deps --build <service-php-apache>`. Pour un montage de sources, publiez le commit dans le montage existant et recréez le service PHP si son environnement a changé avec `docker compose up -d --no-deps <service-php-apache>`.
6. Sur la VM, vérifiez les versions effectives, l’accès à la racine du domaine, les assets, la connexion, le tableau de bord filtré et une fiche client avec historique. Les tests locaux couvrent le code et les migrations. Cette vérification sur la VM valide le déploiement.

Commandes MariaDB à adapter aux noms de service, de base et aux chemins existants. Le fichier client MariaDB est un fichier protégé déjà accessible dans le conteneur. `--defaults-extra-file` doit être la première option de chaque commande MariaDB.

```bash
umask 077
docker compose exec -T <service-mariadb> mariadb-dump --defaults-extra-file=<fichier-client-existant> --single-transaction <base> > <chemin-hors-du-depot>/outbound-avant-migration.sql
docker compose exec -T <service-mariadb> mariadb --defaults-extra-file=<fichier-client-existant> <base> < sql_changements_import_parametrage.sql
docker compose exec -T <service-mariadb> mariadb --defaults-extra-file=<fichier-client-existant> <base> < database/migrations/20261207_customer_lifetime.sql
```

Les migrations peuvent aussi être appliquées dans phpMyAdmin, dans le même ordre. Les volumes, les réseaux et les ports existants sont conservés.
