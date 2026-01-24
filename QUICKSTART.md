# 🚀 DÉMARRAGE ULTRA-RAPIDE (5 minutes)

## Pour les Impatients

```bash
# 1. Aller dans le dossier
cd /c/Users/safaa/newlaravel/inventory-api

# 2. Installer
composer install

# 3. Configurer
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed

# 4. Lancer
php artisan serve

# 5. Accéder
# http://localhost:8000/api
```

## Utilisateur de Test

```
Email: admin@inventory.com
Mot de passe: password
```

## Tester Tout de Suite (avec cURL)

```bash
# 1. Login et récupérer le token
TOKEN=$(curl -s http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@inventory.com","password":"password"}' \
  | grep -o '"token":"[^"]*' | cut -d'"' -f4)

echo "Token: $TOKEN"

# 2. Voir les produits
curl -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/products

# 3. Voir les alertes stock
curl -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/products/low-stock

# 4. Voir les statistiques
curl -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/stock-movements/statistics
```

## Tester avec Postman (2 minutes)

1. Ouvrir Postman
2. Cliquer **Import** → Sélectionner `postman_collection.json`
3. Créer environnement `Inventory Dev`:
   - `base_url`: `http://localhost:8000/api`
   - `token`: (sera auto-rempli)
4. Cliquer sur **Auth → Login**
5. Le token se remplit automatiquement
6. Tester les autres endpoints!

## Documentation

- **Besoin de démarrer?** → [README.md](README.md)
- **Besoin de l'API?** → [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
- **Pour la démo?** → [DEMO_GUIDE.md](DEMO_GUIDE.md)
- **Pour en savoir plus?** → [COMPLETE_GUIDE.md](COMPLETE_GUIDE.md)
- **Vue complète?** → [PROJECT_SUMMARY.md](PROJECT_SUMMARY.md)

## Que faire maintenant?

### Option 1: Démonstration
```bash
# Démarrer le serveur
php artisan serve

# Ouvrir Postman
# Importer postman_collection.json
# Suivre le DEMO_GUIDE.md
```

### Option 2: Exploration
```bash
# Voir les routes
php artisan route:list --path=api

# Accéder à la base de données
sqlite3 database/database.sqlite

# Voir les logs
tail -f storage/logs/laravel.log
```

### Option 3: Développement
```bash
# Créer un nouveau contrôleur
php artisan make:controller Api/NewController --api

# Générer une migration
php artisan make:migration create_table

# Créer un seedeur
php artisan make:seeder NewSeeder
```

## Problèmes Courants

### Port 8000 occupé?
```bash
php artisan serve --port=8001
```

### Base de données ne se crée pas?
```bash
touch database/database.sqlite
php artisan migrate
```

### Token invalide?
```bash
# Vérifier le header Authorization: Bearer {token}
# Vérifier que le token n'a pas d'espaces extras
```

## Fichiers Importants

```
/c/Users/safaa/newlaravel/inventory-api/
├── README.md                    ← Lire en premier!
├── postman_collection.json      ← Importer dans Postman
├── DEMO_GUIDE.md                ← Guide démonstration
├── database/database.sqlite     ← La base de données
├── .env                         ← Configuration
└── routes/api.php               ← Les routes API
```

## Les 26 Routes API en Résumé

```
Auth        : 4 routes (login, register, profile, logout)
Categories  : 5 routes (CRUD)
Products    : 7 routes (CRUD + low-stock + attach-suppliers)
Suppliers   : 5 routes (CRUD)
Stocks      : 5 routes (CRUD + history + statistics)
```

## Vérifier que Tout Fonctionne

```bash
# 1. Serveur lancé?
curl http://localhost:8000/api 2>/dev/null || echo "Serveur non lancé"

# 2. BD ok?
sqlite3 database/database.sqlite "SELECT COUNT(*) FROM categories;" 2>/dev/null

# 3. Routes disponibles?
php artisan route:list --path=api | grep -c "GET\|POST"

# 4. Authentification ok?
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@inventory.com","password":"password"}' \
  2>/dev/null | grep -c "success"
```

## Cheat Sheet Commandes

| Commande | Effet |
|----------|-------|
| `php artisan serve` | Lancer le serveur |
| `php artisan migrate` | Exécuter migrations |
| `php artisan db:seed` | Remplir la base |
| `php artisan migrate:fresh --seed` | Réinitialiser tout |
| `php artisan route:list` | Voir les routes |
| `php artisan tinker` | Mode REPL |
| `php artisan make:model X -m` | Créer model + migration |

## Résumé 30 Secondes

```
1. cd /c/Users/safaa/newlaravel/inventory-api
2. composer install
3. php artisan migrate:fresh --seed
4. php artisan serve
5. http://localhost:8000/api ← Voilà!
```

---

**Besoin d'aide?**
- Documentation: Lire [README.md](README.md)
- API: Consulter [API_DOCUMENTATION.md](API_DOCUMENTATION.md)
- Démo: Suivre [DEMO_GUIDE.md](DEMO_GUIDE.md)

**Démarrage:** 5 minutes ✅  
**Présentation:** 10 minutes ✅  
**Complet et Fonctionnel:** 100% ✅
