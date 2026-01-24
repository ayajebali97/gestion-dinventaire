# Inventory API - Système de Gestion d'Inventaire

Une API REST complète et sécurisée pour gérer les stocks, produits et fournisseurs d'une entreprise.

## 🚀 Démarrage Rapide

### Prérequis
- PHP 8.1+
- Composer
- SQLite (inclus avec PHP)

### Installation

1. **Accéder au répertoire du projet**
   ```bash
   cd inventory-api
   ```

2. **Installer les dépendances**
   ```bash
   composer install
   ```

3. **Créer le fichier d'environnement**
   ```bash
   cp .env.example .env
   ```

4. **Générer la clé d'application**
   ```bash
   php artisan key:generate
   ```

5. **Créer et remplir la base de données**
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Lancer le serveur**
   ```bash
   php artisan serve
   ```

L'API sera accessible à: **http://localhost:8000/api**

## 📋 Architecture de la Base de Données

```
Categories (1) --→ (Many) Products
     ↓
     └─→ StockMovements

Suppliers (Many) ←--→ (Many) Products
     ↓
     └─→ StockMovements
```

### Tables Principales

| Table | Description |
|-------|-------------|
| `categories` | Catégories de produits |
| `products` | Produits du stock |
| `suppliers` | Fournisseurs |
| `stock_movements` | Historique des entrées/sorties |
| `product_supplier` | Relation many-to-many |

## 🔐 Authentification

L'API utilise **Laravel Sanctum** pour l'authentification par token.

### Utilisation du Token
1. S'enregistrer ou se connecter pour obtenir un token
2. Ajouter le token dans les headers de chaque requête:
   ```
   Authorization: Bearer {votre_token}
   ```

## 📡 Endpoints Principaux

### Authentification
- `POST /api/auth/register` - Enregistrer un nouvel utilisateur
- `POST /api/auth/login` - Se connecter
- `GET /api/auth/profile` - Récupérer le profil (authentifié)
- `POST /api/auth/logout` - Se déconnecter (authentifié)

### Catégories
- `GET /api/categories` - Lister toutes les catégories
- `POST /api/categories` - Créer une catégorie
- `GET /api/categories/{id}` - Afficher une catégorie
- `PUT /api/categories/{id}` - Mettre à jour une catégorie
- `DELETE /api/categories/{id}` - Supprimer une catégorie

### Produits
- `GET /api/products` - Lister tous les produits
- `POST /api/products` - Créer un produit
- `GET /api/products/{id}` - Afficher un produit
- `PUT /api/products/{id}` - Mettre à jour un produit
- `DELETE /api/products/{id}` - Supprimer un produit
- `GET /api/products/low-stock` - Lister les produits en stock faible
- `POST /api/products/{id}/attach-suppliers` - Associer des fournisseurs

### Fournisseurs
- `GET /api/suppliers` - Lister tous les fournisseurs
- `POST /api/suppliers` - Créer un fournisseur
- `GET /api/suppliers/{id}` - Afficher un fournisseur
- `PUT /api/suppliers/{id}` - Mettre à jour un fournisseur
- `DELETE /api/suppliers/{id}` - Supprimer un fournisseur

### Mouvements de Stock
- `GET /api/stock-movements` - Lister tous les mouvements
- `POST /api/stock-movements` - Enregistrer une entrée/sortie
- `GET /api/stock-movements/{id}` - Afficher un mouvement
- `GET /api/stock-movements/product/{id}/history` - Historique d'un produit
- `GET /api/stock-movements/statistics` - Statistiques de ventes

## 🧪 Tests avec Postman

### Importer la Collection
1. Ouvrir **Postman**
2. Cliquer sur **Import**
3. Sélectionner le fichier `postman_collection.json`
4. Configurer l'environnement:
   - `base_url`: `http://localhost:8000/api`
   - `token`: (sera rempli après la connexion)

### Flux de Test Recommandé
1. **Enregistrement/Connexion** → Copier le token
2. **Créer des catégories** → Copier les IDs
3. **Créer des produits** → Associer les catégories
4. **Créer des fournisseurs**
5. **Associer produits/fournisseurs**
6. **Enregistrer des mouvements de stock**
7. **Consulter les statistiques**

## 📊 Exemple d'Utilisation

### 1. S'enregistrer
```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### 2. Créer un produit
```bash
curl -X POST http://localhost:8000/api/products \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Laptop",
    "description": "High performance laptop",
    "price": 1299.99,
    "quantity": 50,
    "minimum_stock_level": 10,
    "category_id": 1
  }'
```

### 3. Enregistrer une entrée de stock
```bash
curl -X POST http://localhost:8000/api/stock-movements \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "product_id": 1,
    "supplier_id": 1,
    "type": "entry",
    "quantity": 100,
    "reason": "Achat fournisseur"
  }'
```

## 🎯 Fonctionnalités Clés

✅ **Authentification Sécurisée** - Token-based avec Sanctum
✅ **CRUD Complet** - Catégories, Produits, Fournisseurs
✅ **Gestion des Stocks** - Entrées et sorties automatiques
✅ **Alertes de Stock** - Détection automatique du stock faible
✅ **Historique** - Traçabilité complète des mouvements
✅ **Statistiques** - Produits les plus vendus, totaux
✅ **Validation** - Validation stricte des données
✅ **Gestion d'Erreurs** - Réponses structurées
✅ **Relations** - Many-to-many (Produits ↔ Fournisseurs)

## 📚 Documentation Complète

Voir le fichier [API_DOCUMENTATION.md](API_DOCUMENTATION.md) pour la documentation détaillée de tous les endpoints.

## 🛠️ Commandes Utiles

```bash
# Lancer le serveur
php artisan serve

# Réinitialiser la base de données
php artisan migrate:fresh --seed

# Voir toutes les routes API
php artisan route:list --path=api

# Exécuter les tests
php artisan test

# Générer de nouvelles migrations
php artisan make:migration create_your_table

# Générer un nouveau contrôleur
php artisan make:controller Api/YourController --api

# Exécuter seul un seedeur
php artisan db:seed --class=CategorySeeder
```

## 🔧 Configuration

### Variables d'Environnement (.env)
```dotenv
APP_NAME=InventoryAPI
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
LOG_CHANNEL=stack
QUEUE_CONNECTION=sync
```

## 📱 Structure du Projet

```
inventory-api/
├── app/
│   ├── Http/
│   │   └── Controllers/Api/
│   │       ├── AuthController.php
│   │       ├── CategoryController.php
│   │       ├── ProductController.php
│   │       ├── SupplierController.php
│   │       └── StockMovementController.php
│   └── Models/
│       ├── User.php
│       ├── Category.php
│       ├── Product.php
│       ├── Supplier.php
│       └── StockMovement.php
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── CategorySeeder.php
│       ├── ProductSeeder.php
│       ├── SupplierSeeder.php
│       └── DatabaseSeeder.php
├── routes/
│   └── api.php
├── .env
├── API_DOCUMENTATION.md
└── postman_collection.json
```

## 📝 Livrables du Projet

1. ✅ **Architecture de Base de Données**
   - Modèles Eloquent avec relations
   - Migrations structurées
   - Seedeurs avec données de test

2. ✅ **Contrôleurs API**
   - CRUD complet (Categories, Products, Suppliers)
   - Gestion des stocks
   - Système d'alertes

3. ✅ **Sécurité**
   - Authentification Sanctum
   - Middleware de protection
   - Validation des données

4. ✅ **Documentation**
   - Endpoints RESTful
   - Exemples de requêtes
   - Collection Postman

5. ✅ **Statistiques et Reporting**
   - Produits les plus vendus
   - Historique des mouvements
   - Totaux d'entrées/sorties

## 🎓 Pour la Démonstration (10 minutes)

1. **Connexion** (30s)
   - Montrer le login et obtenir un token

2. **CRUD Complet** (3min)
   - Créer une catégorie
   - Créer un produit
   - Modifier un produit
   - Lister les produits

3. **Gestion des Stocks** (3min)
   - Enregistrer une entrée
   - Enregistrer une sortie
   - Voir l'historique

4. **Alertes et Statistiques** (2.5min)
   - Afficher les produits en stock faible
   - Consulter les statistiques de ventes

5. **Questions** (1min)

## ⚠️ Dépannage

### La base de données ne se crée pas
```bash
touch database/database.sqlite
php artisan migrate
```

### Erreur de token invalide
- Assurez-vous que le token est inclus dans le header `Authorization: Bearer {token}`
- Vérifiez que le token n'a pas expiré

### Port 8000 déjà en utilisation
```bash
php artisan serve --port=8001
```

## 📧 Support

Pour toute question ou problème, consultez la documentation complète dans `API_DOCUMENTATION.md`.

## 📄 Licence

Ce projet est créé à titre d'exemple pédagogique.

---

**Développé pour le cours IGL2 - 2025/2026**

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[WebReinvent](https://webreinvent.com/)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Jump24](https://jump24.co.uk)**
- **[Redberry](https://redberry.international/laravel/)**
- **[Active Logic](https://activelogic.com)**
- **[byte5](https://byte5.de)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
