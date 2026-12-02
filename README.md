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

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) installé et **lancé**
- Git

## Installation

Cloner le dépôt :

```bash
git clone [https://github.com/Baazizahmed/mon-stock.git](https://github.com/Baazizahmed/mon-stock.git)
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

## Configuration de la base de données

Le service MySQL est défini dans `docker-compose.yml` :

| Paramètre | Valeur |
|---|---|
| Hôte (depuis Docker) | `database` |
| Port | `3306` |
| Base | `mon_stock` |
| Utilisateur | `mon_stock_user` |

Le fichier `backend/.env` contient un `DATABASE_URL` avec un mot de passe factice.
Pour le développement, crée `backend/.env.dev.local` (ignoré par Git) avec le vrai mot de passe :

```env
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
| MySQL | localhost:3306 |

## Structure du projet

```text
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
- [ ] Entités : Category, Supplier, Product
- [ ] CRUD des produits
- [ ] Mouvements de stock (entrées / sorties)
- [ ] Alerte de stock faible
- [ ] Recherche et filtres
- [ ] Interfaces administrateur et utilisateur

## Workflow Git

Ce projet suit une convention de branches par sprint/ticket :

```text
sprintX-ticketY-type/nom-du-ticket
```

Types utilisés : `add/`, `feat/`, `fix/`, `refactor/`

Voir [`documentation/JOURNAL.md`](documentation/JOURNAL.md) pour l'historique complet du développement.

## Licence

Projet personnel d'apprentissage.