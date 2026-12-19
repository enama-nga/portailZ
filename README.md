
Portail Z — INS Cameroun | NIS Cameroon

Plateforme sécurisée d'ingestion, de validation et de diffusion de données statistiques entre l'Institut National de la Statistique (INS Cameroun) et ses structures partenaires.
Secure platform for ingesting, validating, and disseminating statistical datasets between the National Institute of Statistics (NIS Cameroon) and its partner organizations.

📋 Fonctionnalités principales | Key Features

• Gestion des dépôts de données (Data Ingestion) : Téléversement de fichiers statistiques (CSV, Excel, JSON), prévisualisation des premières lignes et suivi des métadonnées.
• Workflow de validation & publication : Circuit complet (En attente → Validé / Rejeté avec motif → Publié sur le catalogue public).
• Gestion des rôles & partenaires : Contrôle d'accès par rôle (Admin, Manager, Utilisateur) et cloisonnement par structure partenaire.
• Notifications en temps réel (Base de données) : Alerte automatique des administrateurs lors de chaque nouveau dépôt de données.
• Journal d'audit & Traçabilité : Historique complet des créations, modifications, suppressions et téléchargements avec inspection des valeurs avant/après.
• Internationalisation (FR / EN) : Interface bilingue Français et Anglais avec sauvegarde automatique de la préférence linguistique par utilisateur.

🛠️ Prérequis | Prerequisites

Assurez-vous d'avoir installé sur votre machine :
• PHP >= 8.2 (avec les extensions pdo_mysql, mbstring, fileinfo, zip, gd)
• Composer >= 2.x
• Node.js >= 20.x & NPM
• MySQL >= 8.0 ou MariaDB >= 10.6

🚀 Installation et Démarrage | Installation & Setup


1. Cloner le dépôt GitHub | Clone the repository

bash
git clone https://github.com/enama-nga/portailZ.git
cd portailZ/portailZ
Utilisez le code avec précaution.

2. Configurer le fichier d'environnement | Configure .env

Copiez le fichier .env fourni à la racine du dossier Laravel (portailZ/portailZ), ou créez-le à partir de .env.example :
bash
cp .env.example .env
Utilisez le code avec précaution.
Renseignez vos paramètres de base de données dans le fichier .env :
env
APP_NAME="Portail Z - INS Cameroun"
APP_LOCALE=fr
APP_FALLBACK_LOCALE=en

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portail_z
DB_USERNAME=root
DB_PASSWORD=
Utilisez le code avec précaution.

3. Installer les dépendances PHP et Node.js | Install dependencies

bash
composer install
npm install
Utilisez le code avec précaution.

4. Générer la clé, lier le stockage et compiler les assets | Key, Storage & Build

bash
php artisan key:generate
php artisan storage:link
npm run build
Utilisez le code avec précaution.
Note : La commande php artisan storage:link est indispensable pour permettre le téléchargement des fichiers déposés dans storage/app/public.

5. Exécuter les migrations et les seeders | Run migrations & seeders

bash
php artisan migrate:fresh --seed
Utilisez le code avec précaution.
Cette commande crée toutes les tables et initialise automatiquement :
• Les rôles (RoleSeeder)
• Les structures partenaires (PartenaireSeeder)
• Le compte administrateur initial (DatabaseSeeder)

6. Lancer l'application | Start the application

En développement (Laravel + Vite simultanément) :
bash
composer run dev
Utilisez le code avec précaution.
(Ou dans deux terminaux séparés : php artisan serve et npm run dev)

7. Accéder à l'application | Open in browser

Ouvrez votre navigateur à l'adresse :
👉 http://127.0.0.1:8000

🧰 Stack Technique | Tech Stack

• Backend : Laravel 12, PHP 8.2+
• Frontend : Blade, Tailwind CSS v4, Preline UI, Alpine.js, Livewire 3
• Tableaux de données : Yajra Laravel DataTables
• Base de données : MySQL / MariaDB
