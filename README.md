# Outbound Reporting MVC

Application de reporting d'appels construite en `PHP`, `HTML`, `CSS`, `JavaScript` et `MySQL`, avec une structure `MVC`.

## Prerequis

- WampServer avec Apache, PHP 8.1+ et MySQL
- Composer

## Installation

1. Cree la base avec le script [schema.sql](/C:/Users/Beni%20Ekwema/OneDrive/OUT-BOUND-REPPORT/database/schema.sql).
2. Ouvre un terminal dans le projet puis execute:

```bash
composer install
```

3. Verifie les fichiers de configuration:
   - [database.php](/C:/Users/Beni%20Ekwema/OneDrive/OUT-BOUND-REPPORT/app/Config/database.php)
   - [app.php](/C:/Users/Beni%20Ekwema/OneDrive/OUT-BOUND-REPPORT/app/Config/app.php)
   - [mail.php](/C:/Users/Beni%20Ekwema/OneDrive/OUT-BOUND-REPPORT/app/Config/mail.php)
4. Fais pointer Apache vers la racine du projet.
5. Connecte-toi avec:
   - `super@example.com`
   - `password`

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

SQL a executer dans phpMyAdmin pour accelerer la recherche des doublons:

```sql
CREATE INDEX IF NOT EXISTS `idx_work_items_customer_id` ON `work_items` (`customer_id`);
CREATE INDEX IF NOT EXISTS `idx_work_items_service_id` ON `work_items` (`service_id`);
```

## Gestion clients et historique

Les clients sont indexes par `Customer ID`. Les imports de base de travail et les rapports saisis alimentent la fiche client et son evolution dans le temps.

Routes ajoutees:

- `/customers`
- `/customers/show?customer_id=...`

SQL a executer dans phpMyAdmin:

```sql
CREATE TABLE IF NOT EXISTS `customers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` varchar(100) NOT NULL,
  `customer_key` varchar(150) DEFAULT NULL,
  `customer_name` varchar(150) DEFAULT NULL,
  `service_id` varchar(150) DEFAULT NULL,
  `gpon_plan` varchar(150) DEFAULT NULL,
  `ont_serial_number` varchar(150) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `email_address` varchar(190) DEFAULT NULL,
  `contact_number` varchar(80) DEFAULT NULL,
  `customer_address` varchar(255) DEFAULT NULL,
  `last_top_up_expiry` date DEFAULT NULL,
  `days_since_last_top_up` int(11) NOT NULL DEFAULT 0,
  `customer_status` varchar(80) DEFAULT NULL,
  `campaign` varchar(255) DEFAULT NULL,
  `latest_work_item_id` int(11) DEFAULT NULL,
  `source_file` varchar(255) DEFAULT NULL,
  `last_loaded_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_customers_customer_id` (`customer_id`),
  KEY `idx_customers_customer_name` (`customer_name`),
  KEY `idx_customers_campaign` (`campaign`),
  KEY `idx_customers_latest_work_item` (`latest_work_item_id`),
  CONSTRAINT `fk_customers_latest_work_item`
    FOREIGN KEY (`latest_work_item_id`) REFERENCES `work_items` (`id`)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `customer_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` varchar(100) NOT NULL,
  `work_item_id` int(11) DEFAULT NULL,
  `report_id` int(11) DEFAULT NULL,
  `source` varchar(50) NOT NULL,
  `payload_json` longtext DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_customer_history_customer_id` (`customer_id`),
  KEY `idx_customer_history_work_item` (`work_item_id`),
  KEY `idx_customer_history_report` (`report_id`),
  KEY `idx_customer_history_created_by` (`created_by`),
  KEY `idx_customer_history_created_at` (`created_at`),
  CONSTRAINT `fk_customer_history_work_item`
    FOREIGN KEY (`work_item_id`) REFERENCES `work_items` (`id`)
    ON DELETE SET NULL,
  CONSTRAINT `fk_customer_history_report`
    FOREIGN KEY (`report_id`) REFERENCES `reports` (`id`)
    ON DELETE SET NULL,
  CONSTRAINT `fk_customer_history_created_by`
    FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

Font Awesome est servi localement depuis:

- `public/vendor/fontawesome/css/all.min.css`
- `public/vendor/fontawesome/css/v4-shims.min.css`
- `public/vendor/fontawesome/webfonts/`

## Recommandations

- Deplacer les identifiants SMTP dans des variables d'environnement.
- Creer au moins une campagne dans `Campagnes` avant que les agents saisissent leurs rapports.
- Completer toute la liste de `reason_type` dans la table `lookups`.
- Ajouter pagination, recherche plein texte et journal d'audit.

## Maintenance

- Routes: [routes.php](/C:/Users/Beni%20Ekwema/OneDrive/OUT-BOUND-REPPORT/app/routes.php)
- Controllers: [Controllers](/C:/Users/Beni%20Ekwema/OneDrive/OUT-BOUND-REPPORT/app/Controllers)
- Models: [Models](/C:/Users/Beni%20Ekwema/OneDrive/OUT-BOUND-REPPORT/app/Models)
- Vues: [Views](/C:/Users/Beni%20Ekwema/OneDrive/OUT-BOUND-REPPORT/app/Views)
- Excel: [ExcelService.php](/C:/Users/Beni%20Ekwema/OneDrive/OUT-BOUND-REPPORT/app/Services/ExcelService.php)
- Mail: [MailService.php](/C:/Users/Beni%20Ekwema/OneDrive/OUT-BOUND-REPPORT/app/Services/MailService.php)






Le projet MVC a été créé dans OUT-BOUND-REPPORT avec une base fonctionnelle en PHP, HTML, JS et SQL. Tu as maintenant une structure propre avec front controller Apache dans public/index.php, routes dans app/routes.php, logique métier dans app/Controllers, modèles dans app/Models et vues dans app/Views.

Ce qui est déjà en place:

3 rôles: super_user, admin, agent
permissions réglables pour les utilisateurs simples par l’admin/super user
saisie et modification des rapports par l’agent
consultation des rapports avec filtres année/mois/jour/agent
graphiques et totaux sur le dashboard
import Excel avec contrôle des entêtes dans app/Services/ExcelService.php
export Excel des rapports filtrés
envoi d’email de bienvenue au premier login avec PHPMailer dans app/Services/MailService.php
paramétrage des call status, reason categories et reason types par le super utilisateur
schéma SQL de démarrage dans database/schema.sql
Pour le lancer sur WampServer:

Crée la base en exécutant schema.sql.
Lance composer install dans le dossier du projet.
Vérifie la connexion MySQL dans app/Config/database.php.
Vérifie l’URL de base dans app/Config/app.php.
Fais pointer Apache vers la racine du projet.
Connecte-toi avec super@example.com / password.
Pour intervenir plus tard:

ajoute ou modifie les écrans dans app/Views
ajoute la logique dans les contrôleurs de app/Controllers
modifie les requêtes dans app/Models
change les listes métiers dans la table lookups ou dans database/schema.sql
lis le guide d’installation dans README.md
Vérification faite: la syntaxe PHP de tous les fichiers passe. Je n’ai pas exécuté composer install, ni testé l’application dans le navigateur, ni branché une vraie base MySQL ici.

Recommandation importante: la clé SendGrid visible dans app/Config/mail.php doit être remplacée rapidement par une variable d’environnement, car elle est exposée en clair.

Si tu veux, je peux faire la suite maintenant:

brancher tout ça pour qu’il tourne directement avec ton Wamp
compléter 100% de toutes les listes de raisons/type/catégories si tu veux une base exactement identique à ton métier
ajouter suppression, pagination, recherche et statistiques plus avancées
