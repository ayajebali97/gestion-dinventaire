# Ì∑™ TESTS RAPIDES DE L'API

## ‚úÖ √âtat Actuel
- ‚úÖ Serveur lanc√©: http://localhost:8000
- ‚úÖ Base de donn√©es: Rafra√Æchie et remplie
- ‚úÖ Migrations: Termin√©es
- ‚úÖ Seedeurs: Ex√©cut√©s

---

## Ì∫Ä TESTS √Ä FAIRE

### 1. Ì≥ù Tester LOGIN (obtenir un token)
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@inventory.com","password":"password"}'
```

**R√©ponse attendue:**
```json
{
  "success": true,
  "message": "Login successful",
  "token": "...",
  "user": { "id": 1, "email": "admin@inventory.com" }
}
```

---

### 2. Ì≥¶ Lister les CAT√âGORIES
```bash
curl http://localhost:8000/api/categories \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN_ICI"
```

**R√©sultat:** 5 cat√©gories

---

### 3. ÌªçÔ∏è Lister les PRODUITS
```bash
curl http://localhost:8000/api/products \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN_ICI"
```

**R√©sultat:** 8 produits

---

### 4. Ìø≠ Lister les FOURNISSEURS
```bash
curl http://localhost:8000/api/suppliers \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN_ICI"
```

**R√©sultat:** 4 fournisseurs

---

### 5. ‚ö†Ô∏è Voir les produits EN RUPTURE
```bash
curl http://localhost:8000/api/products/low-stock \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN_ICI"
```

---

### 6. Ì≥ä Voir STATISTIQUES
```bash
curl http://localhost:8000/api/stock-movements/statistics \
  -H "Accept: application/json" \
  -H "Authorization: Bearer TOKEN_ICI"
```

---

## Ì≤° Pour Faciliter

**Cr√©e une variable TOKEN:**
```bash
TOKEN=$(curl -s -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@inventory.com","password":"password"}' | grep -o '"token":"[^"]*' | cut -d'"' -f4)

echo "Token: $TOKEN"
```

Puis teste avec ce token:
```bash
curl http://localhost:8000/api/categories \
  -H "Accept: application/json" \
  -H "Authorization: Bearer $TOKEN"
```

---

## ‚ú® R√âSUM√â

| Endpoint | M√©thode | Test |
|----------|---------|------|
| `/api/auth/login` | POST | ‚úÖ Sans token |
| `/api/categories` | GET | ‚úÖ Avec token |
| `/api/products` | GET | ‚úÖ Avec token |
| `/api/suppliers` | GET | ‚úÖ Avec token |
| `/api/products/low-stock` | GET | ‚úÖ Avec token |
| `/api/stock-movements/statistics` | GET | ‚úÖ Avec token |

