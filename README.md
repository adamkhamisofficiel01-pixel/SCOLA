# SCOLA – Gestion et suivi de la scolarité

Application **Laravel 12 + SQLite** réalisée d'après le cahier des charges SCOLA (v1.0, novembre 2026).

## Prérequis
- PHP ≥ 8.2 avec les extensions `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `ctype`, `fileinfo`, `xml`, `tokenizer`
- [Composer](https://getcomposer.org)

## Installation
```bash
composer install
php artisan migrate --seed      # crée la base SQLite (database/database.sqlite) + comptes
php artisan serve               # http://localhost:8000
```
(ou lancez simplement `install.sh` / `install.bat`). Le fichier `.env` fourni contient déjà une clé `APP_KEY` ;
si vous le supprimez : `cp .env.example .env && php artisan key:generate`.

## Comptes de démonstration
| Rôle | Identifiant | Mot de passe |
|---|---|---|
| Administrateur (directeur / scolarité) | `admin` | `Admin@12345` |
| Professeur | `k.alaoui`, `s.bennani` | `Prof@12345` |
| Étudiant | `etu1` … `etu6` | `Etudiant@123` |

> **Changez le mot de passe admin** dès la première connexion (menu « profil »).
> Pour une base vierge sans données de démo : retirez la ligne `$this->call(DemoSeeder::class);` de `database/seeders/DatabaseSeeder.php`.

## Fonctionnement
- **Connexion** : *nom d'utilisateur + mot de passe* (l'e-mail n'est pas demandé).
- **Création des comptes** : uniquement par l'administrateur (menu *Utilisateurs*). L'**e-mail est obligatoire** à la création.
  Le mot de passe provisoire est saisi ou généré automatiquement, puis affiché une seule fois à l'admin pour transmission.
  Les comptes peuvent être modifiés, **désactivés** (connexion bloquée) ou supprimés.
- **Mot de passe oublié** : page « Mot de passe oublié ? » → saisie de l'e-mail → l'utilisateur reçoit un lien (valable 60 min)
  pour choisir un nouveau mot de passe. L'admin peut aussi envoyer ce lien depuis la liste des utilisateurs (bouton « ✉ Mot de passe »).
- **Rôles & droits**
  - *Administrateur* : utilisateurs, classes, modules (coefficients), affectations professeur ↔ classe ↔ module, supervision des notes, tableau de bord global.
  - *Professeur* : saisie groupée / modification / suppression des notes **uniquement** pour ses classes et modules affectés ; statistiques de ses classes.
  - *Étudiant* : consulte **uniquement** ses notes, moyennes, rang, et imprime son relevé.
- **Calcul des moyennes** (`app/Services/Moyennes.php`) : moyenne module = Σ(note × coef. évaluation) / Σ coef. ;
  moyenne générale = Σ(moyenne module × coef. module) / Σ coef. des modules notés ; arrondi à 2 décimales ; admission ≥ 10/20.
  Ces règles sont à confirmer avec l'établissement (cahier des charges §10) : modifier ce seul fichier suffit.

## Envoi des e-mails
Par défaut `MAIL_MAILER=log` : les e-mails ne partent pas, ils sont écrits dans `storage/logs/laravel.log`
(pratique en test : copiez le lien de réinitialisation depuis le log). Pour un vrai envoi, configurez le SMTP dans `.env` :
```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=adresse@gmail.com
MAIL_PASSWORD=mot_de_passe_application
MAIL_FROM_ADDRESS="no-reply@votre-ecole.ma"
```
puis `php artisan config:clear`. Réglez aussi `APP_URL` sur l'adresse réelle du site (elle sert à construire le lien).

## Structure
```
app/Http/Controllers   Auth, PasswordReset, Dashboard, Profil + Admin/ Professeur/ Etudiant/
app/Http/Middleware    RoleMiddleware (authentification + compte actif + rôle)
app/Models             User, Classe, Module, Enseignement, Note
app/Services           Moyennes (règles de calcul)
database/migrations    users, classes, modules, enseignements, notes
database/seeders       admin + données de démonstration
resources/views        interface Blade (aucune compilation front nécessaire)
routes/web.php         routes protégées par rôle
```

## Modèle de données (MLD)
- `classes`(id, nom, niveau)
- `users`(id, nom, prenom, **username**, email, password, role, actif, matricule, #classe_id)
- `modules`(id, code, nom, coefficient)
- `enseignements`(id, #professeur_id, #classe_id, #module_id)
- `notes`(id, #etudiant_id, #module_id, #professeur_id, type_evaluation, valeur, coefficient, date_evaluation, commentaire)

## Évolutions prévues par le cahier des charges
Notifications de nouvelles notes, export de rapports, emploi du temps : non inclus dans cette version 1.0.
