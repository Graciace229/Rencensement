# Recensement

Ce projet est une application PHP permettant de gérer le recensement d'une population. Il utilise une base de données SQLite (`recensement.db`) pour stocker les informations et propose plusieurs étapes d'inscription via des fichiers PHP (`index.php`, `etape2.php`, `etape3.php`).

## Fonctionnalités
- Formulaire d'inscription et de recensement
- Gestion des étapes du processus de recensement
- Stockage des données dans une base SQLite
- Envoi d'e-mails via PHPMailer

## Structure du projet
- `index.php` : Page d'accueil et première étape du recensement
- `etape2.php` : Deuxième étape du recensement
- `etape3.php` : Troisième étape du recensement
- `recensement.db` : Base de données SQLite
- `vendor/` : Dépendances gérées par Composer (dont PHPMailer)

## Installation
1. Cloner le projet dans le dossier `htdocs` de XAMPP :
   ```
   git clone https://github.com/Graciace229/Rencensement.git
   ```
2. Installer les dépendances avec Composer :
   ```
   composer install
   ```
3. Démarrer le serveur Apache via XAMPP et accéder à l'application via `http://localhost/recensement`

## Configuration
- Vérifiez que le fichier `recensement.db` existe à la racine du projet.
- Configurez les paramètres d'envoi d'e-mails dans les fichiers utilisant PHPMailer si nécessaire.

## Dépendances
- [PHPMailer](https://github.com/PHPMailer/PHPMailer)
- [Composer](https://getcomposer.org/)

## Auteur
- Déo Graciace OGA

## Licence
Ce projet est sous licence MIT.
