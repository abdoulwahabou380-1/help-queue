# Help Queue

Application Laravel de gestion des demandes d'aide.

## Installation

    git clone https://github.com/abdoulwahabou380-1/help-queue.git help-queue
    cd help-queue
    composer install
    npm install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate --seed
    composer run dev

Si Laravel demande de creer la base SQLite, repondez oui.

## Fonctionnalites

- Creation et suppression des tickets
- Gestion des statuts
- Position dans la file
- Relations entre tickets et sujets
- Pages des sujets
- File en JSON
