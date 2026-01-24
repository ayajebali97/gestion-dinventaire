# GUIDE COMPLET - API REST Gestion d'Inventaire

## 📋 Table des Matières

1. [Vue d'ensemble](#vue-densemble)
2. [Architecture](#architecture)
3. [Installation](#installation)
4. [Authentification](#authentification)
5. [Endpoints](#endpoints)
6. [Exemples d'Utilisation](#exemples-dutilisation)
7. [Gestion des Erreurs](#gestion-des-erreurs)
8. [Tests](#tests)

## Vue d'Ensemble

Cette API REST fournit une solution complète pour la gestion d'inventaire avec:

- ✅ **Authentification sécurisée** via tokens (Sanctum)
- ✅ **CRUD complet** pour produits, catégories, fournisseurs
- ✅ **Gestion des stocks** avec historique complet
- ✅ **Alertes automatiques** pour stock faible
- ✅ **Statistiques** et reporting
- ✅ **Validation stricte** des données
- ✅ **Documentation Postman** incluse

## Architecture

### Modèle de Données

```
┌──────────────┐
│  Categories  │ 1─────────────Many─────────────┐
└──────────────┘                                 │
                                              ┌─────────┐
                                              │ Products│
                                              └─────────┘
                                                 │  Many
                                    Many ────────┤
                                                 │
                           ┌───────────────────┐
                           │    Suppliers      │
                           └───────────────────┘
                                 │
                                Many
                                 │
                          ┌──────────────────┐
                          │ StockMovements   │
                          └──────────────────┘
```

### Modèles Eloquent

**Category**
- `id` (PK)
- `name` (unique)
- `description`
- Relations: `hasMany(Product)`

**Product**
- `id` (PK)
- `name`
- `description`
- `price` (decimal)
- `quantity` (integer)
- `minimum_stock_level` (integer)
- `category_id` (FK)
- Relations:
  - `belongsTo(Category)`
  - `belongsToMany(Supplier)`
  - `hasMany(StockMovement)`
- Méthodes:
  - `isLowStock()`: Vérifie si stock < minimum
  - `lowStockProducts()`: Récupère tous les produits en stock faible

**Supplier**
- `id` (PK)
- `name`
- `email` (unique)
- `phone`
- `address`
- Relations:
  - `belongsToMany(Product)`
  - `hasMany(StockMovement)`

**StockMovement**
- `id` (PK)
- `product_id` (FK)
- `supplier_id` (FK, nullable)
- `type` (enum: 'entry', 'exit')
- `quantity` (integer)
- `reason` (text)
- Relations:
  - `belongsTo(Product)`
  - `belongsTo(Supplier)`

## Installation

### Étape 1: Prérequis

```bash
# Vérifier PHP 8.1+
php --version

# Vérifier Composer
composer --version
```

### Étape 2: Configuration

```bash
# Entrer dans le répertoire
cd /c/Users/safaa/newlaravel/inventory-api

# Copier l'environnement
cp .env.example .env

# Installer les dépendances
composer install

# Générer la clé
php artisan key:generate
```

### Étape 3: Base de Données

```bash
# Créer la base SQLite
touch database/database.sqlite

# Exécuter les migrations
php artisan migrate

# Remplir avec des données
php artisan db:seed
```

### Étape 4: Lancer le Serveur

```bash
php artisan serve
```

L'API sera accessible à: `http://localhost:8000/api`

## Authentification

### 1. Enregistrement

**Endpoint:** `POST /auth/register`

```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Réponse (201):**
```json
{
  "success": true,
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2026-01-24T12:00:00Z"
  },
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "message": "Inscription réussie"
}
```

### 2. Connexion

**Endpoint:** `POST /auth/login`

```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Réponse (200):**
```json
{
  "success": true,
  "user": {...},
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "message": "Connexion réussie"
}
```

### 3. Utiliser le Token

Tous les endpoints protégés nécessitent le header:
```
Authorization: Bearer {token}
```

### Exemple avec cURL:
```bash
curl -H "Authorization: Bearer eyJ0eXAi..." http://localhost:8000/api/products
```

## Endpoints

### Catégories (CRUD complet)

| Méthode | Endpoint | Description | Auth |
|---------|----------|-------------|------|
| GET | `/categories` | Lister toutes | ✅ |
| POST | `/categories` | Créer | ✅ |
| GET | `/categories/{id}` | Afficher une | ✅ |
| PUT | `/categories/{id}` | Mettre à jour | ✅ |
| DELETE | `/categories/{id}` | Supprimer | ✅ |

### Produits (CRUD complet + actions)

| Méthode | Endpoint | Description | Auth |
|---------|----------|-------------|------|
| GET | `/products` | Lister tous | ✅ |
| POST | `/products` | Créer | ✅ |
| GET | `/products/{id}` | Afficher un | ✅ |
| PUT | `/products/{id}` | Mettre à jour | ✅ |
| DELETE | `/products/{id}` | Supprimer | ✅ |
| GET | `/products/low-stock` | Stock faible | ✅ |
| POST | `/products/{id}/attach-suppliers` | Associer fournisseurs | ✅ |

### Fournisseurs (CRUD complet)

| Méthode | Endpoint | Description | Auth |
|---------|----------|-------------|------|
| GET | `/suppliers` | Lister tous | ✅ |
| POST | `/suppliers` | Créer | ✅ |
| GET | `/suppliers/{id}` | Afficher un | ✅ |
| PUT | `/suppliers/{id}` | Mettre à jour | ✅ |
| DELETE | `/suppliers/{id}` | Supprimer | ✅ |

### Mouvements de Stock

| Méthode | Endpoint | Description | Auth |
|---------|----------|-------------|------|
| GET | `/stock-movements` | Lister tous | ✅ |
| POST | `/stock-movements` | Enregistrer | ✅ |
| GET | `/stock-movements/{id}` | Afficher un | ✅ |
| GET | `/stock-movements/product/{id}/history` | Historique produit | ✅ |
| GET | `/stock-movements/statistics` | Statistiques | ✅ |

## Exemples d'Utilisation

### Scénario Complet

#### 1. Authentification
```bash
# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@inventory.com","password":"password"}'

# Résultat: Récupérer le token
TOKEN="eyJ0eXAiOiJKV1Q..."
```

#### 2. Créer une Catégorie
```bash
curl -X POST http://localhost:8000/api/categories \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Électronique","description":"Produits électroniques"}'
```

#### 3. Créer un Produit
```bash
curl -X POST http://localhost:8000/api/products \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name":"Laptop Pro",
    "description":"Laptop haute performance",
    "price":1299.99,
    "quantity":50,
    "minimum_stock_level":10,
    "category_id":1
  }'
```

#### 4. Enregistrer une Entrée de Stock
```bash
curl -X POST http://localhost:8000/api/stock-movements \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "product_id":1,
    "supplier_id":1,
    "type":"entry",
    "quantity":50,
    "reason":"Achat fournisseur"
  }'
```

#### 5. Enregistrer une Sortie de Stock
```bash
curl -X POST http://localhost:8000/api/stock-movements \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "product_id":1,
    "type":"exit",
    "quantity":5,
    "reason":"Vente client"
  }'
```

#### 6. Consulter les Statistiques
```bash
curl -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/stock-movements/statistics
```

**Résultat:**
```json
{
  "success": true,
  "data": {
    "total_entries": 250,
    "total_exits": 55,
    "top_products": [
      {
        "product_id": 1,
        "total_quantity": 5,
        "product": {
          "id": 1,
          "name": "Laptop Pro",
          "price": "1299.99"
        }
      }
    ]
  }
}
```

## Gestion des Erreurs

### Codes de Réponse HTTP

| Code | Signification | Exemple |
|------|--------------|---------|
| 200 | OK | Récupération réussie |
| 201 | Created | Ressource créée |
| 400 | Bad Request | Données invalides |
| 401 | Unauthorized | Token manquant/invalide |
| 404 | Not Found | Ressource inexistante |
| 422 | Unprocessable Entity | Validation échouée |
| 500 | Server Error | Erreur serveur |

### Exemple d'Erreur de Validation
```bash
curl -X POST http://localhost:8000/api/products \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Produit"}'
```

**Réponse (422):**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "price": ["The price field is required."],
    "quantity": ["The quantity field is required."],
    "category_id": ["The category id field is required."]
  }
}
```

### Exemple d'Erreur d'Authentification
```bash
curl http://localhost:8000/api/products
```

**Réponse (401):**
```json
{
  "message": "Unauthenticated."
}
```

## Tests

### Avec Postman

1. **Importer la collection**
   - Cliquer Import
   - Sélectionner `postman_collection.json`

2. **Configurer l'environnement**
   - base_url: `http://localhost:8000/api`
   - token: (sera rempli après login)

3. **Exécuter les requêtes**
   - Suivre l'ordre: Auth → Categories → Products → Suppliers → Stock

### Avec cURL

Voir la section "Exemples d'Utilisation" pour des exemples complets.

### Tests Unitaires

```bash
# Exécuter les tests
php artisan test

# Exécuter un test spécifique
php artisan test --filter test_create_product
```

## Fichiers Importants

```
inventory-api/
├── README.md                    ← Démarrage rapide
├── API_DOCUMENTATION.md         ← Documentation détaillée
├── DEMO_GUIDE.md                ← Guide de démonstration
├── COMPLETE_GUIDE.md            ← Ce fichier
├── postman_collection.json      ← Collection Postman
├── setup.sh                      ← Script de configuration
├── .env                          ← Configuration
├── app/Http/Controllers/Api/    ← Contrôleurs
├── app/Models/                  ← Modèles Eloquent
├── database/migrations/         ← Migrations
├── database/seeders/            ← Seedeurs
└── routes/api.php               ← Routes API
```

## Commandes Utiles

```bash
# Démarrer le serveur
php artisan serve

# Réinitialiser la BD
php artisan migrate:fresh --seed

# Voir les routes
php artisan route:list --path=api

# Générer un modèle avec migration
php artisan make:model MyModel -m

# Générer un contrôleur API
php artisan make:controller Api/MyController --api

# Générer un seedeur
php artisan make:seeder MySeeder

# Exécuter un seedeur spécifique
php artisan db:seed --class=MySeeder

# Faire une migration
php artisan migrate

# Annuler une migration
php artisan migrate:rollback

# Voir les logs
tail -f storage/logs/laravel.log
```

## Performance et Optimisations

- ✅ Lazy loading avec `with()` pour les relations
- ✅ Validation stricte pour éviter les erreurs
- ✅ Index sur les foreign keys
- ✅ Timestamps pour l'audit
- ✅ Soft deletes optionnels

## Sécurité

- ✅ CORS configuré
- ✅ CSRF protection (sauf API)
- ✅ SQL Injection prévention (Eloquent)
- ✅ XSS prevention
- ✅ Rate limiting optionnel

## Déploiement

Pour déployer en production:

1. Configurer `.env` avec une vraie BD (MySQL/PostgreSQL)
2. Exécuter: `php artisan migrate --force`
3. Exécuter: `php artisan config:cache`
4. Exécuter: `php artisan route:cache`
5. Utiliser Nginx/Apache avec PHP-FPM
6. Configurer SSL/TLS

---

**Version:** 1.0.0  
**Date:** 2026-01-24  
**Auteur:** Projet IGL2
