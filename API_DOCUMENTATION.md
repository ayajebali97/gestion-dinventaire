# API REST - Gestion d'Inventaire

Documentation complète de l'API REST pour la gestion d'inventaire.

## Configuration du Projet

### Structure de la Base de Données

#### Tables Principales

1. **Categories**
   - `id` (Primary Key)
   - `name` (string, unique)
   - `description` (text, nullable)
   - `timestamps`

2. **Products**
   - `id` (Primary Key)
   - `name` (string)
   - `description` (text, nullable)
   - `price` (decimal)
   - `quantity` (integer)
   - `minimum_stock_level` (integer)
   - `category_id` (Foreign Key → Categories)
   - `timestamps`

3. **Suppliers**
   - `id` (Primary Key)
   - `name` (string)
   - `email` (string, unique, nullable)
   - `phone` (string, nullable)
   - `address` (text, nullable)
   - `timestamps`

4. **StockMovements**
   - `id` (Primary Key)
   - `product_id` (Foreign Key → Products)
   - `supplier_id` (Foreign Key → Suppliers, nullable)
   - `type` (enum: 'entry', 'exit')
   - `quantity` (integer)
   - `reason` (text, nullable)
   - `timestamps`

5. **ProductSupplier (Pivot Table)**
   - `id` (Primary Key)
   - `product_id` (Foreign Key → Products)
   - `supplier_id` (Foreign Key → Suppliers)
   - `supply_price` (decimal, nullable)
   - `timestamps`

### Relations Eloquent

```
Category
  ├── hasMany(Product)

Product
  ├── belongsTo(Category)
  ├── belongsToMany(Supplier) via ProductSupplier
  └── hasMany(StockMovement)

Supplier
  ├── belongsToMany(Product) via ProductSupplier
  └── hasMany(StockMovement)

StockMovement
  ├── belongsTo(Product)
  └── belongsTo(Supplier)
```

## Authentification

L'API utilise **Laravel Sanctum** pour l'authentification par token.

### Endpoints d'Authentification

#### 1. Enregistrement d'un nouvel utilisateur
```
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}

Response:
{
  "success": true,
  "user": {...},
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "message": "Inscription réussie"
}
```

#### 2. Connexion
```
POST /api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}

Response:
{
  "success": true,
  "user": {...},
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "message": "Connexion réussie"
}
```

#### 3. Récupérer le profil
```
GET /api/auth/profile
Authorization: Bearer {token}

Response:
{
  "success": true,
  "user": {...},
  "message": "Profil récupéré"
}
```

#### 4. Déconnexion
```
POST /api/auth/logout
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Déconnexion réussie"
}
```

## Endpoints Catégories

**Tous les endpoints catégories nécessitent une authentification**

### 1. Lister les catégories
```
GET /api/categories
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Électronique",
      "description": "Produits électroniques et informatiques",
      "products": [...],
      "created_at": "2026-01-24T...",
      "updated_at": "2026-01-24T..."
    }
  ],
  "message": "Catégories récupérées avec succès"
}
```

### 2. Créer une catégorie
```
POST /api/categories
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Nouvelle Catégorie",
  "description": "Description optionnelle"
}

Response: (201 Created)
{
  "success": true,
  "data": {...},
  "message": "Catégorie créée avec succès"
}
```

### 3. Récupérer une catégorie
```
GET /api/categories/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {...},
  "message": "Catégorie récupérée avec succès"
}
```

### 4. Mettre à jour une catégorie
```
PUT /api/categories/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Nom mis à jour",
  "description": "Description mise à jour"
}

Response:
{
  "success": true,
  "data": {...},
  "message": "Catégorie mise à jour avec succès"
}
```

### 5. Supprimer une catégorie
```
DELETE /api/categories/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Catégorie supprimée avec succès"
}
```

## Endpoints Produits

### 1. Lister les produits
```
GET /api/products
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Laptop Pro",
      "description": "Laptop haute performance",
      "price": "1299.99",
      "quantity": 25,
      "minimum_stock_level": 10,
      "category_id": 1,
      "category": {...},
      "suppliers": [...],
      "stock_movements": [...],
      "created_at": "2026-01-24T...",
      "updated_at": "2026-01-24T..."
    }
  ],
  "message": "Produits récupérés avec succès"
}
```

### 2. Créer un produit
```
POST /api/products
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Nouveau Produit",
  "description": "Description du produit",
  "price": 99.99,
  "quantity": 50,
  "minimum_stock_level": 10,
  "category_id": 1
}

Response: (201 Created)
{
  "success": true,
  "data": {...},
  "message": "Produit créé avec succès"
}
```

### 3. Récupérer un produit
```
GET /api/products/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {...},
  "message": "Produit récupéré avec succès"
}
```

### 4. Mettre à jour un produit
```
PUT /api/products/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Nom mis à jour",
  "price": 79.99,
  "quantity": 45
}

Response:
{
  "success": true,
  "data": {...},
  "message": "Produit mis à jour avec succès"
}
```

### 5. Supprimer un produit
```
DELETE /api/products/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Produit supprimé avec succès"
}
```

### 6. Récupérer les produits avec stock faible
```
GET /api/products/low-stock
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": [
    {
      "id": 3,
      "name": "Clavier mécanique",
      "quantity": 5,
      "minimum_stock_level": 20,
      ...
    }
  ],
  "count": 1,
  "message": "Produits avec stock faible récupérés"
}
```

### 7. Associer des fournisseurs à un produit
```
POST /api/products/{id}/attach-suppliers
Authorization: Bearer {token}
Content-Type: application/json

{
  "suppliers": [
    {
      "supplier_id": 1,
      "supply_price": 899.99
    },
    {
      "supplier_id": 2,
      "supply_price": 899.50
    }
  ]
}

Response:
{
  "success": true,
  "data": {...},
  "message": "Fournisseurs associés avec succès"
}
```

## Endpoints Fournisseurs

### 1. Lister les fournisseurs
```
GET /api/suppliers
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "TechSupplies Inc",
      "email": "contact@techsupplies.com",
      "phone": "+33 1 23 45 67 89",
      "address": "123 Tech Street, Paris, France",
      "products": [...],
      "stock_movements": [...],
      "created_at": "2026-01-24T...",
      "updated_at": "2026-01-24T..."
    }
  ],
  "message": "Fournisseurs récupérés avec succès"
}
```

### 2. Créer un fournisseur
```
POST /api/suppliers
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "New Supplier",
  "email": "contact@newsupplier.com",
  "phone": "+33 1 98 76 54 32",
  "address": "123 Supply Street"
}

Response: (201 Created)
{
  "success": true,
  "data": {...},
  "message": "Fournisseur créé avec succès"
}
```

### 3. Récupérer un fournisseur
```
GET /api/suppliers/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {...},
  "message": "Fournisseur récupéré avec succès"
}
```

### 4. Mettre à jour un fournisseur
```
PUT /api/suppliers/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Nom mis à jour",
  "phone": "+33 1 11 11 11 11"
}

Response:
{
  "success": true,
  "data": {...},
  "message": "Fournisseur mis à jour avec succès"
}
```

### 5. Supprimer un fournisseur
```
DELETE /api/suppliers/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "message": "Fournisseur supprimé avec succès"
}
```

## Endpoints Mouvements de Stock

### 1. Lister les mouvements
```
GET /api/stock-movements
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": [
    {
      "id": 1,
      "product_id": 1,
      "supplier_id": null,
      "type": "entry",
      "quantity": 10,
      "reason": "Achat initial",
      "product": {...},
      "supplier": null,
      "created_at": "2026-01-24T...",
      "updated_at": "2026-01-24T..."
    }
  ],
  "message": "Mouvements de stock récupérés avec succès"
}
```

### 2. Enregistrer un mouvement de stock
```
POST /api/stock-movements
Authorization: Bearer {token}
Content-Type: application/json

{
  "product_id": 1,
  "supplier_id": 1,
  "type": "entry",
  "quantity": 50,
  "reason": "Achat du fournisseur TechSupplies"
}

Response: (201 Created)
{
  "success": true,
  "data": {...},
  "product_updated": {
    "id": 1,
    "quantity": 75,
    ...
  },
  "message": "Mouvement de stock enregistré avec succès"
}
```

**Notes:**
- `type` peut être `"entry"` (entrée) ou `"exit"` (sortie)
- Pour une sortie, vérifier que `quantity` ≤ `product.quantity`
- La quantité du produit est automatiquement mise à jour

### 3. Récupérer un mouvement
```
GET /api/stock-movements/{id}
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {...},
  "message": "Mouvement récupéré avec succès"
}
```

### 4. Récupérer l'historique d'un produit
```
GET /api/stock-movements/product/{product_id}/history
Authorization: Bearer {token}

Response:
{
  "success": true,
  "product": {...},
  "movements": [
    {
      "id": 1,
      "type": "entry",
      "quantity": 50,
      "reason": "Achat",
      "created_at": "2026-01-24T..."
    }
  ],
  "message": "Historique du produit récupéré"
}
```

### 5. Récupérer les statistiques
```
GET /api/stock-movements/statistics
Authorization: Bearer {token}

Response:
{
  "success": true,
  "data": {
    "total_entries": 150,
    "total_exits": 45,
    "top_products": [
      {
        "product_id": 2,
        "total_quantity": 30,
        "product": {
          "id": 2,
          "name": "Souris sans fil",
          ...
        }
      }
    ]
  },
  "message": "Statistiques récupérées avec succès"
}
```

## Codes d'Erreur HTTP

| Code | Description |
|------|-------------|
| 200 | Succès |
| 201 | Ressource créée |
| 401 | Non authentifié |
| 422 | Validation échouée |
| 404 | Ressource non trouvée |
| 500 | Erreur serveur |

## Utilisation avec Postman

1. **Créer un nouvel environnement** avec variables:
   - `base_url`: `http://localhost:8000/api`
   - `token`: (laissé vide au départ)

2. **Enregistrer un utilisateur**
   - POST `/auth/register`
   - Récupérer le token de la réponse

3. **Utiliser le token pour les autres requêtes**
   - Ajouter dans Headers: `Authorization: Bearer {token}`

## Lancer le serveur

```bash
php artisan serve
```

L'API sera accessible à: `http://localhost:8000/api`

## Commandes Utiles

```bash
# Réinitialiser la base de données
php artisan migrate:fresh --seed

# Voir les routes
php artisan route:list --path=api

# Générer une clé d'authentification
php artisan sanctum:create-token --name MyToken
```

## Fonctionnalités Principales

✅ Authentification par token (Sanctum)
✅ CRUD complet pour Catégories, Produits et Fournisseurs
✅ Gestion des mouvements de stock (entrée/sortie)
✅ Mise à jour automatique de la quantité
✅ Détection des produits en stock faible
✅ Historique des mouvements
✅ Statistiques de ventes
✅ Relations many-to-many (Produits ↔ Fournisseurs)
✅ Validation des données
✅ Gestion des erreurs structurée
