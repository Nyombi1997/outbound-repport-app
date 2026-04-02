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
- Saisie et modification de rapports
- Filtres par annee, mois, jour et agent
- Totaux et graphiques simples
- Import Excel avec controle des entetes
- Export Excel des rapports filtres
- Parametrage des status/categorie/types par super utilisateur

## Recommandations

- Deplacer les identifiants SMTP dans des variables d'environnement.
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
