# Guide de Démonstration - Postman

## Configuration Initiale

### 1. Importer la Collection
- Ouvrir Postman
- Cliquer sur **Import**
- Sélectionner le fichier `postman_collection.json`
- La collection "Inventory API" apparaît

### 2. Créer un Environnement
- Cliquer sur **Environments**
- Cliquer sur **+**
- Nommer l'environnement: **Inventory Dev**
- Ajouter les variables:

| Variable | Initial Value | Current Value |
|----------|---------------|---------------|
| base_url | http://localhost:8000/api | http://localhost:8000/api |
| token | | (sera rempli après login) |

- Cliquer sur **Save**

### 3. Sélectionner l'Environnement
- En haut à droite, dans le dropdown, sélectionner **Inventory Dev**

## Scénario de Démonstration (10 minutes)

### Phase 1: Authentification (1 min)

#### 1.1 - Enregistrement d'un nouvel utilisateur
**Route:** `POST /auth/register`

```json
{
  "name": "Demo User",
  "email": "demo@inventory.com",
  "password": "demo123456",
  "password_confirmation": "demo123456"
}
```

✅ **Résultat attendu:** 
- Status: 201 Created
- Récupérer le `token` de la réponse
- Copier le token complet

#### 1.2 - Sauvegarder le Token
- Cliquer sur l'onglet **Tests**
- Ajouter ce script:
```javascript
pm.environment.set("token", pm.response.json().token);
```
- Cliquer sur **Send**
- Le token est maintenant sauvegardé dans l'environnement

#### 1.3 - Vérifier la Connexion
**Route:** `GET /auth/profile`

✅ **Résultat attendu:** 
- Status: 200 OK
- Affiche les informations de l'utilisateur connecté

### Phase 2: Gestion des Catégories (2 min)

#### 2.1 - Lister les Catégories
**Route:** `GET /categories`

✅ **Résultat attendu:**
- Status: 200 OK
- Voir les 5 catégories pré-créées:
  - Électronique
  - Vêtements
  - Livres
  - Aliments
  - Matériel de bureau

#### 2.2 - Créer une Nouvelle Catégorie
**Route:** `POST /categories`

```json
{
  "name": "Matériel Informatique",
  "description": "Équipements informatiques professionnels"
}
```

✅ **Résultat attendu:**
- Status: 201 Created
- Voir l'ID de la nouvelle catégorie

#### 2.3 - Afficher une Catégorie
**Route:** `GET /categories/1`

✅ **Résultat attendu:**
- Status: 200 OK
- Voir la catégorie avec ses produits associés

### Phase 3: Gestion des Produits (3 min)

#### 3.1 - Lister les Produits
**Route:** `GET /products`

✅ **Résultat attendu:**
- Status: 200 OK
- Voir les 8 produits pré-créés avec leurs détails:
  - Nom
  - Prix
  - Quantité
  - Niveau minimum de stock
  - Catégorie

#### 3.2 - Créer un Nouveau Produit
**Route:** `POST /products`

```json
{
  "name": "Écran 4K",
  "description": "Moniteur 4K haute résolution pour professionnels",
  "price": 599.99,
  "quantity": 15,
  "minimum_stock_level": 5,
  "category_id": 1
}
```

✅ **Résultat attendu:**
- Status: 201 Created
- Voir le produit créé avec son ID

#### 3.3 - Produits avec Stock Faible
**Route:** `GET /products/low-stock`

✅ **Résultat attendu:**
- Status: 200 OK
- Voir les produits où `quantity < minimum_stock_level`
- Exemple: "Clavier mécanique" (5 < 20)

#### 3.4 - Mettre à Jour un Produit
**Route:** `PUT /products/3`

```json
{
  "quantity": 35,
  "price": 139.99
}
```

✅ **Résultat attendu:**
- Status: 200 OK
- Voir les modifications appliquées

### Phase 4: Gestion des Fournisseurs (2 min)

#### 4.1 - Lister les Fournisseurs
**Route:** `GET /suppliers`

✅ **Résultat attendu:**
- Status: 200 OK
- Voir les 4 fournisseurs pré-créés

#### 4.2 - Créer un Fournisseur
**Route:** `POST /suppliers`

```json
{
  "name": "NextGen Electronics",
  "email": "sales@nextgen.com",
  "phone": "+33 5 67 89 01 23",
  "address": "789 Innovation Drive, Bordeaux, France"
}
```

✅ **Résultat attendu:**
- Status: 201 Created

#### 4.3 - Associer des Fournisseurs à un Produit
**Route:** `POST /products/1/attach-suppliers`

```json
{
  "suppliers": [
    {
      "supplier_id": 1,
      "supply_price": 899.99
    },
    {
      "supplier_id": 2,
      "supply_price": 879.99
    }
  ]
}
```

✅ **Résultat attendu:**
- Status: 200 OK
- Voir les fournisseurs associés au produit

### Phase 5: Gestion des Stocks (1.5 min)

#### 5.1 - Lister les Mouvements
**Route:** `GET /stock-movements`

✅ **Résultat attendu:**
- Status: 200 OK
- Voir l'historique de tous les mouvements

#### 5.2 - Enregistrer une Entrée de Stock
**Route:** `POST /stock-movements`

```json
{
  "product_id": 1,
  "supplier_id": 1,
  "type": "entry",
  "quantity": 50,
  "reason": "Achat fournisseur TechSupplies"
}
```

✅ **Résultat attendu:**
- Status: 201 Created
- La quantité du produit est automatiquement mise à jour

#### 5.3 - Enregistrer une Sortie de Stock
**Route:** `POST /stock-movements`

```json
{
  "product_id": 1,
  "type": "exit",
  "quantity": 10,
  "reason": "Vente client"
}
```

✅ **Résultat attendu:**
- Status: 201 Created
- La quantité du produit diminue

#### 5.4 - Voir l'Historique d'un Produit
**Route:** `GET /stock-movements/product/1/history`

✅ **Résultat attendu:**
- Status: 200 OK
- Voir tous les mouvements du produit 1

### Phase 6: Statistiques (0.5 min)

#### 6.1 - Consulter les Statistiques
**Route:** `GET /stock-movements/statistics`

✅ **Résultat attendu:**
- Status: 200 OK
- Voir:
  - Total des entrées
  - Total des sorties
  - Top 10 produits les plus vendus

**Affichage:**
```json
{
  "success": true,
  "data": {
    "total_entries": 250,
    "total_exits": 60,
    "top_products": [
      {
        "product_id": 2,
        "total_quantity": 30,
        "product": {...}
      }
    ]
  }
}
```

## Points Clés à Montrer

✅ **Authentification par Token**
- Montrer comment le token est utilisé
- Montrer l'erreur si pas de token

✅ **Validation des Données**
- Essayer de créer un produit sans catégorie
- Essayer une sortie de stock > quantité disponible

✅ **Relations**
- Montrer les produits associés aux catégories
- Montrer les fournisseurs associés aux produits

✅ **Automatisation**
- Montrer comment la quantité change avec les mouvements

✅ **Reportage**
- Montrer les produits en stock faible
- Montrer les statistiques de ventes

## Erreurs Courants à Éviter

❌ **Oublier le Token**
- Chaque requête doit avoir `Authorization: Bearer {token}`

❌ **Mauvais IDs**
- Vérifier les IDs avant de faire les requêtes
- Les IDs peuvent varier selon votre base de données

❌ **Quantités Négatives**
- La sortie ne peut pas dépasser la quantité disponible

❌ **Doublons**
- Les noms de catégories et emails doivent être uniques

## Durée Recommandée par Section

- Authentification: 1 min
- Catégories: 1.5 min
- Produits: 2 min
- Fournisseurs: 1 min
- Stocks: 2 min
- Statistiques: 0.5 min
- Questions: 1 min
- **Total: 9 minutes**

## Script de Démonstration (Texte pour la présentation)

> "Bonjour, je vais vous présenter une API REST complète de gestion d'inventaire développée avec Laravel et Sanctum.
>
> Comme vous le voyez, l'API dispose de 5 ressources principales : les catégories, les produits, les fournisseurs, les mouvements de stock et l'authentification.
>
> Voici comment cela fonctionne : [montrer le login]
>
> Une fois authentifiés, nous pouvons accéder à toutes les fonctionnalités. Commençons par les produits. [montrer les produits]
>
> Comme vous le voyez, chaque produit a une quantité et un niveau minimum de stock. L'API peut automatiquement identifier les produits dont le stock est faible. [montrer low-stock]
>
> Ensuite, voici la partie la plus importante : la gestion des mouvements de stock. [montrer les mouvements]
>
> Quand on enregistre une entrée, la quantité augmente. Quand on enregistre une sortie, la quantité diminue. C'est automatique.
>
> Enfin, l'API fournit des statistiques pour identifier les produits les plus vendus. [montrer les statistiques]
>
> Merci de votre attention. Des questions ?"
