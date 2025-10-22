# API BankManager

Ceci est une API RESTful pour la gestion des comptes bancaires, construite avec Laravel. Elle adhère au niveau 3 du modèle de maturité de Richardson, incluant les liens HATEOAS, la pagination, le filtrage, le tri et une gestion centralisée des exceptions.

## Endpoints

Tous les endpoints de l'API sont préfixés par `/api/v1`.

### Comptes

#### Lister les Comptes

-   **URL :** `/api/v1/accounts`
-   **Méthode :** `GET`
-   **Description :** Récupère une liste paginée de comptes bancaires.
-   **Paramètres de Requête :**
    -   `page` (optionnel) : Le numéro de page à récupérer.
    -   `per_page` (optionnel) : Le nombre d'éléments par page (par défaut : 10).
    -   `filter_field` (optionnel) : Le champ sur lequel filtrer (ex: `type`, `devise`, `statut`).
    -   `filter_value` (optionnel) : La valeur à filtrer (ex: `epargne`, `FCFA`, `actif`). Supporte la correspondance partielle.
    -   `sort_by` (optionnel) : Le champ par lequel trier (ex: `dateCreation`, `solde`).
    -   `sort_order` (optionnel) : L'ordre de tri (`asc` pour ascendant ou `desc` pour descendant, par défaut : `asc`).
-   **Exemple de Requête :**
    ```
    GET /api/v1/accounts?page=1&per_page=5&filter_field=type&filter_value=epargne&sort_by=solde&sort_order=desc
    ```
-   **Exemple de Réponse de Succès (200 OK) :**
    ```json
    {
        "status": "success",
        "message": "Comptes récupérés avec succès.",
        "data": [
            {
                "id": "550e8400-e29b-41d4-a716-446655440000",
                "numeroCompte": "C00123456",
                "titulaire": "Amadou Diallo",
                "type": "epargne",
                "solde": 1250000,
                "devise": "FCFA",
                "dateCreation": "2023-03-15T00:00:00Z",
                "statut": "bloque",
                "motifBlocage": "Inactivité de 30+ jours",
                "metadata": {
                    "derniereModification": "2023-06-10T14:30:00Z",
                    "version": 1
                },
                "client": {
                    "id": null,
                    "email": "amadou.diallo@example.com",
                    "telephone": "+221771234567",
                    "adresse": "Dakar, Sénégal"
                },
                "links": [
                    {
                        "rel": "self",
                        "href": "http://localhost/api/v1/accounts/550e8400-e29b-41d4-a716-446655440000",
                        "method": "GET"
                    },
                    {
                        "rel": "update",
                        "href": "http://localhost/api/v1/accounts/550e8400-e29b-41d4-a716-446655440000",
                        "method": "PUT/PATCH"
                    },
                    {
                        "rel": "delete",
                        "href": "http://localhost/api/v1/accounts/550e8400-e29b-41d4-a716-446655440000",
                        "method": "DELETE"
                    }
                ]
            }
        ],
        "pagination": {
            "total": 1,
            "per_page": 5,
            "current_page": 1,
            "last_page": 1,
            "from": 1,
            "to": 1
        }
    }
    ```

#### Créer un Compte

-   **URL :** `/api/v1/accounts`
-   **Méthode :** `POST`
-   **Description :** Crée un nouveau compte bancaire.
-   **Corps de la Requête (JSON) :**
    ```json
    {
        "type": "cheque",
        "soldeInitial": 500000,
        "devise": "FCFA",
        "solde": 10000,
        "client": {
            "id": null,
            "titulaire": "Hawa BB Wane",
            "email": "hawa.wane@example.com",
            "telephone": "+221771234567",
            "adresse": "Dakar, Sénégal"
        }
    }
    ```
-   **Exemple de Réponse de Succès (201 Created) :**
    ```json
    {
        "status": "success",
        "message": "Compte créé avec succès.",
        "data": {
            "id": "a1b2c3d4-e5f6-7890-1234-567890abcdef",
            "numeroCompte": "ACCXYZ789",
            "titulaire": "Hawa BB Wane",
            "type": "cheque",
            "solde": 10000,
            "devise": "FCFA",
            "dateCreation": "2023-10-26T10:30:00Z",
            "statut": "actif",
            "motifBlocage": null,
            "metadata": {
                "derniereModification": "2023-10-26T10:30:00Z",
                "version": 1
            },
            "client": {
                "id": null,
                "email": "hawa.wane@example.com",
                "telephone": "+221771234567",
                "adresse": "Dakar, Sénégal"
            },
            "links": [
                {
                    "rel": "self",
                    "href": "http://localhost/api/v1/accounts/a1b2c3d4-e5f6-7890-1234-567890abcdef",
                    "method": "GET"
                },
                {
                    "rel": "update",
                    "href": "http://localhost/api/v1/accounts/a1b2c3d4-e5f6-7890-1234-567890abcdef",
                    "method": "PUT/PATCH"
                },
                {
                    "rel": "delete",
                    "href": "http://localhost/api/v1/accounts/a1b2c3d4-e5f6-7890-1234-567890abcdef",
                    "method": "DELETE"
                }
            ]
        }
    }
    ```

#### Récupérer un Compte

-   **URL :** `/api/v1/accounts/{account}`
-   **Méthode :** `GET`
-   **Description :** Récupère un seul compte bancaire par son ID.
-   **Exemple de Requête :**
    ```
    GET /api/v1/accounts/a1b2c3d4-e5f6-7890-1234-567890abcdef
    ```
-   **Exemple de Réponse de Succès (200 OK) :** (Identique aux données de réponse de succès de "Créer un Compte", mais pour l'ID de compte spécifié)

#### Mettre à Jour un Compte

-   **URL :** `/api/v1/accounts/{account}`
-   **Méthode :** `PUT` ou `PATCH`
-   **Description :** Met à jour un compte bancaire existant. Tous les champs sont optionnels pour les mises à jour.
-   **Corps de la Requête (JSON) :**
    ```json
    {
        "solde": 2000000,
        "statut": "bloque",
        "motifBlocage": "Inactivité prolongée",
        "client": {
            "email": "nouveau.email@example.com"
        }
    }
    ```
-   **Exemple de Réponse de Succès (200 OK) :** (Identique aux données de réponse de succès de "Créer un Compte", mais avec les champs mis à jour)

#### Supprimer un Compte

-   **URL :** `/api/v1/accounts/{account}`
-   **Méthode :** `DELETE`
-   **Description :** Supprime un compte bancaire par son ID.
-   **Exemple de Requête :**
    ```
    DELETE /api/v1/accounts/a1b2c3d4-e5f6-7890-1234-567890abcdef
    ```
-   **Exemple de Réponse de Succès (204 No Content) :**
    ```json
    {
        "status": "success",
        "message": "Compte supprimé avec succès.",
        "data": null
    }
    ```

## Gestion des Erreurs

Toutes les erreurs retournent une structure JSON standardisée :

```json
{
    "status": "error",
    "message": "Message d'erreur décrivant le problème.",
    "errors": {
        "nom_du_champ": [
            "Message d'erreur de validation pour nom_du_champ."
        ]
    }
}
```

-   **422 Contenu Non Traitable (Erreurs de Validation) :** Retourné lorsque les données de la requête échouent à la validation. Le champ `errors` contiendra les détails de chaque échec de validation, avec des messages en français.
-   **404 Non Trouvé :** Retourné lorsqu'une ressource demandée n'existe pas.
-   **500 Erreur Interne du Serveur :** Retourné pour les erreurs serveur inattendues.

## Versioning

L'API utilise le versioning par URI avec un préfixe `v1` (par exemple, `/api/v1/accounts`).

## Limitation de Débit (Rate Limiting)

L'API est limitée à 60 requêtes par minute par adresse IP.

## Configuration CORS

CORS est configuré pour autoriser les requêtes de n'importe quelle origine (`*`) pour tous les chemins d'API.

## Modèle de Maturité de Richardson Niveau 3

Cette API atteint le niveau 3 du modèle de maturité de Richardson en :
-   Utilisant des URIs pour identifier les ressources (Niveau 1).
-   Utilisant les verbes HTTP (GET, POST, PUT/PATCH, DELETE) pour manipuler les ressources (Niveau 2).
-   Incluant des liens HATEOAS (Hypermedia as the Engine of Application State) dans les réponses JSON, permettant aux clients de découvrir les actions disponibles et de naviguer dans l'API sans connaissance préalable des structures d'URI (Niveau 3).

## Diagramme UML

(Un diagramme UML serait généralement fourni ici, illustrant le modèle `Account` et ses relations, le cas échéant, avec d'autres modèles. Pour cette tâche, une description textuelle des champs du modèle `Account` est fournie dans l'étape "Définir les champs du modèle Account".)

## Sécurité

(L'authentification n'est pas implémentée selon les exigences initiales. Pour une API de production, des mécanismes d'authentification et d'autorisation comme Laravel Sanctum ou OAuth2 seraient intégrés ici.)

## Mise en Cache

(Des en-têtes de mise en cache peuvent être ajoutés aux réponses pour rendre l'API cachable. Cela impliquerait généralement la définition des en-têtes `Cache-Control` et `ETag` dans un middleware ou directement dans les réponses.)
