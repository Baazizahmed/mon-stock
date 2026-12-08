# Mon Stock

Application de gestion de stock pour petite boutique — projet d'apprentissage React + Symfony + MySQL + Docker.

## Stack technique

| Composant | Technologie |
|---|---|
| Backend | Symfony 7.4 (PHP 8.2) |
| ORM | Doctrine ORM + Migrations |
| Frontend | React 19 + Vite |
| Base de données | MySQL 8.0 |
| Conteneurisation | Docker + Docker Compose |

## Prérequis

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) installé et lancé
- Git

## Installation

Cloner le dépôt :

```bash
git clone https://github.com/Baazizahmed/mon-stock.git
cd mon-stock
```

Lancer les conteneurs en arrière-plan :

```bash
docker compose up -d --build
```

Installer les dépendances backend (première fois uniquement) :

```bash
docker compose exec php composer install
```

Appliquer les migrations (création des tables) :

```bash
docker compose exec php php bin/console doctrine:migrations:migrate
```

## Configuration de la base de données

Le service MySQL est défini dans `docker-compose.yml` :

| Paramètre | Valeur |
|---|---|
| Hôte (depuis Docker) | `database` |
| Port | `3306` |
| Base | `mon_stock` |
| Utilisateur | `mon_stock_user` |

Le fichier `backend/.env` contient un `DATABASE_URL` avec un mot de passe factice. Pour le développement, crée `backend/.env.dev.local` (ignoré par Git) avec le vrai mot de passe :

```
DATABASE_URL="mysql://mon_stock_user:<mot_de_passe>@database:3306/mon_stock?serverVersion=8.0&charset=utf8mb4"
```

Le mot de passe doit correspondre à `MYSQL_PASSWORD` dans `docker-compose.yml`.

Tester la connexion :

```bash
docker compose exec php php bin/console dbal:run-sql "SELECT 1"
```

## Accès à l'application

| Service | URL |
|---|---|
| Frontend React | http://localhost:3000 |
| API Symfony | http://localhost:8000 |
| Route de test API | http://localhost:8000/api/test |
| MySQL | `localhost:3306` |

## Fonctionnalités du frontend

- Liste des produits dans un tableau (alerte visuelle en cas de stock faible)
- Formulaire d'ajout de produit avec listes déroulantes de catégories et de fournisseurs
- Suppression d'un produit avec un bouton 🗑️ par ligne et une confirmation avant l'envoi
- Mise à jour automatique de la liste après un ajout ou une suppression, sans recharger la page
- Interface stylée et responsive : tableau, formulaire en grille (CSS Grid) qui s'adapte à la largeur de l'écran

### Structure du frontend

```
frontend/src/
├── components/
│   └── ProductForm.jsx   # Formulaire d'ajout de produit
├── services/
│   └── api.js            # Appels à l'API Symfony (GET, POST, DELETE)
├── App.jsx               # Page principale : tableau des produits
├── App.css               # Styles du tableau et du formulaire
└── main.jsx
```

Fonctions de `services/api.js` : `fetchApiTest`, `fetchProducts`, `fetchCategories`, `fetchSuppliers`, `createProduct`, `deleteProduct`.

## API produits

| Méthode | Route | Description |
|---|---|---|
| GET | `/api/products` | Liste des produits |
| GET | `/api/products/{id}` | Détail d'un produit |
| POST | `/api/products` | Création d'un produit |
| PUT | `/api/products/{id}` | Modification d'un produit |
| DELETE | `/api/products/{id}` | Suppression d'un produit |
| GET | `/api/products/low-stock` | Produits dont `quantity <= minQuantity` |

Codes de réponse : `200` OK, `201` créé, `400` données invalides, `404` produit introuvable.

Champs d'un produit : `name`, `description`, `sku` (unique), `price`, `quantity`, `minQuantity`, `categoryId`, `supplierId`.

Exemples (PowerShell) :

```powershell
# Créer un produit
Invoke-RestMethod -Uri http://localhost:8000/api/products -Method POST -ContentType "application/json" -Body '{"name":"Webcam HD","sku":"WEB-001","price":"49.90","quantity":10,"minQuantity":3,"categoryId":1,"supplierId":1}'

# Modifier un produit
Invoke-RestMethod -Uri http://localhost:8000/api/products/15 -Method PUT -ContentType "application/json" -Body '{"quantity":0}'

# Supprimer un produit
Invoke-RestMethod -Uri http://localhost:8000/api/products/15 -Method DELETE
```

## API catégories et fournisseurs

Routes en lecture seule, utilisées pour remplir les listes déroulantes du formulaire produit.

| Méthode | Route | Description |
|---|---|---|
| GET | `/api/categories` | Liste des catégories (`id`, `name`) |
| GET | `/api/suppliers` | Liste des fournisseurs (`id`, `name`) |

Exemple de réponse de `/api/categories` :

```json
[
  { "id": 4, "name": "Informatique" },
  { "id": 5, "name": "Bureau" },
  { "id": 6, "name": "Mobilier" }
]
```

Seuls `id` et `name` sont renvoyés, pour éviter les références circulaires entre entités (catégorie ↔ produits, fournisseur ↔ produits).

## Structure du projet

```
mon-stock/
├── backend/          # API Symfony
├── frontend/         # Application React
├── documentation/    # Journal de développement
├── docker-compose.yml
└── README.md
```

## Commandes utiles

```bash
# Lancer les conteneurs
docker compose up -d --build

# Arrêter les conteneurs
docker compose down

# Voir les logs d'un service
docker compose logs database

# Exécuter une commande Symfony
docker compose exec php php bin/console <commande>

# Lister les routes de l'API
docker compose exec php php bin/console debug:router

# Installer un paquet Composer
docker compose exec php composer require <paquet>

# Installer un paquet npm côté frontend
docker compose exec frontend npm install <paquet>

# Ouvrir MySQL en ligne de commande
docker compose exec database mysql -u mon_stock_user -p
```

## Avancement

- [x] Docker : PHP, React et MySQL
- [x] API Symfony avec route de test
- [x] Connexion React ↔ API et configuration CORS
- [x] Configuration MySQL et installation de Doctrine
- [x] Entités : Category, Supplier, Product
- [x] API produits : CRUD (liste, détail, création, modification, suppression)
- [x] API : endpoint des produits en stock faible
- [x] API catégories et fournisseurs (lecture)
- [x] Affichage de la liste des produits dans React
- [x] Formulaire d'ajout de produit dans React
- [x] Suppression de produits dans React
- [x] Amélioration du style (tableau et formulaire responsive)
- [ ] Modification de produits dans React
- [ ] Mouvements de stock (entrées / sorties)
- [ ] Recherche et filtres
- [ ] Interfaces administrateur et utilisateur

## Workflow Git

Ce projet suit une convention de branches par sprint/ticket :

```
sprintX-ticketY-type/nom-du-ticket
```

Types utilisés : `add/`, `feat/`, `fix/`, `refactor/`

Voir [documentation/JOURNAL.md](https://github.com/Baazizahmed/mon-stock/blob/main/documentation/JOURNAL.md) pour l'historique complet du développement.

## Licence

Projet personnel d'apprentissage.
