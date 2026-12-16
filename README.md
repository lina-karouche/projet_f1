# API Formule 1 - Infractions

Projet réalisé en binôme par **Lina Karouche** et **Marina Youssef**.

## Installation

1. Cloner le dépôt
2. Installer les dépendances :
   ```
   composer install
   ```
3. Créer une base MySQL et un utilisateur dédié, puis renseigner la connexion dans `.env` (ligne `DATABASE_URL`) :
   ```
   DATABASE_URL="mysql://utilisateur:motdepasse@127.0.0.1:3306/nom_de_la_base?serverVersion=8.0.45&charset=utf8mb4"
   ```
4. Créer les tables :
   ```
   php bin/console doctrine:migrations:migrate
   ```
5. Charger les données de test :
   ```
   php bin/console doctrine:fixtures:load
   ```
6. Générer les clés JWT (connexion) :
   ```
   php bin/console lexik:jwt:generate-keypair
   ```
7. Lancer le serveur :
   ```
   symfony server:start
   ```
   ou
   ```
   php -S 127.0.0.1:8000 -t public
   ```

## Authentification

Toutes les routes `/api/*` demandent d'être connecté (sauf `/api/login_check`).

Comptes de test (créés par les fixtures) :

- `admin@f1.com` / `admin123` (rôle ADMIN)
- `user@f1.com` / `user123` (utilisateur normal)

Se connecter avec `POST /api/login_check` (body : `email` et `password`), puis ajouter le token reçu dans le header `Authorization: Bearer LE_TOKEN` sur les autres requêtes.

## Écuries et pilotes

Entités `Ecurie`, `Pilote`, `Moteur`. Chaque écurie a un moteur et 3 pilotes (2 titulaires, 1 réserviste).

- `GET /api/pilotes/titulaires` : liste les pilotes titulaires avec leur écurie
- `PUT /api/ecuries/{ecurieId}/pilotes/{piloteId}` : modifie un pilote d'une écurie (prénom, nom, points, date de début, titulaire)

## Infractions

Entité `Infraction` : amende (euros) et/ou pénalité (points) donnée à un pilote ou une écurie.

- `POST /api/infractions` : crée une infraction, réservé au rôle ADMIN
- `GET /api/infractions` : liste les infractions, avec filtres optionnels `ecurieId`, `piloteId`, `date`

Si une pénalité fait passer les points d'un pilote sous 1, son statut passe automatiquement à `suspendu`.
