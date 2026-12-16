# API Formule 1 - Infractions

Projet réalisé en binôme par **Lina Karouche** et **Marina**.

API Symfony 7.4 pour gérer les écuries, pilotes, moteurs et infractions (amendes/pénalités) d'une saison de Formule 1.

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
6. Lancer le serveur :
   ```
   symfony server:start
   ```
   ou
   ```
   php -S 127.0.0.1:8000 -t public
   ```

## Partie Lina

Entités `Ecurie`, `Pilote`, `Moteur` + fixtures (5 écuries, 3 pilotes chacune dont 2 titulaires max).

### GET /api/pilotes/titulaires

Liste tous les pilotes titulaires de la saison avec leur écurie associée.

Réponse `200` :
```json
[
  {
    "id": 1,
    "prenom": "Charles",
    "nom": "Leclerc",
    "points": 12,
    "dateDebutF1": "2019-01-01",
    "statut": "actif",
    "ecurie": { "id": 1, "nom": "Ferrari" }
  }
]
```

### PUT /api/ecuries/{ecurieId}/pilotes/{piloteId}

Modifie un ou plusieurs champs d'un pilote appartenant à l'écurie donnée.

Corps de la requête (tous les champs sont optionnels) :
```json
{
  "prenom": "Oliver",
  "nom": "Bearman",
  "points": 10,
  "dateDebutF1": "2024-01-01",
  "titulaire": true
}
```

Codes retournés :
- `200` : pilote modifié
- `400` : `ecurieId`/`piloteId` non numériques, champ invalide (longueur), ou tentative de dépasser 2 titulaires dans l'écurie
- `404` : écurie ou pilote introuvable (ou pilote n'appartenant pas à cette écurie)

## Partie Marina

_À compléter : authentification JWT, rôle ADMIN, infractions, service de suspension._
