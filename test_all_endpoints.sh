#!/bin/bash

# Script de test complet pour tous les 26 endpoints de l'API Inventory
# Couleurs pour l'affichage
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

BASE_URL="http://localhost:8000/api"
PASSED=0
FAILED=0

echo -e "${BLUE}========================================${NC}"
echo -e "${BLUE}   TEST COMPLET - 26 ENDPOINTS API${NC}"
echo -e "${BLUE}========================================${NC}\n"

# 1. LOGIN pour obtenir le token
echo -e "${YELLOW}[1] Authentication - Login${NC}"
LOGIN_RESPONSE=$(curl -s -X POST $BASE_URL/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@inventory.com","password":"password"}')

TOKEN=$(echo $LOGIN_RESPONSE | grep -o '"token":"[^"]*' | cut -d'"' -f4)

if [ ! -z "$TOKEN" ]; then
  echo -e "${GREEN}✓ Login successful${NC}"
  echo "Token: $TOKEN"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Login failed${NC}"
  FAILED=$((FAILED+1))
  exit 1
fi

echo ""

# 2. GET /auth/profile
echo -e "${YELLOW}[2] GET /auth/profile${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/auth/profile \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Profile retrieved${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Profile retrieval failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# ===== CATEGORIES =====
echo -e "${BLUE}--- CATEGORIES (3 endpoints) ---${NC}\n"

# 3. GET /categories
echo -e "${YELLOW}[3] GET /categories${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/categories \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Categories listed${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Categories listing failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 4. GET /categories/{id}
echo -e "${YELLOW}[4] GET /categories/1${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/categories/1 \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Category retrieved${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Category retrieval failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 5. POST /categories
echo -e "${YELLOW}[5] POST /categories (Create)${NC}"
CREATE_CAT=$(curl -s -X POST $BASE_URL/categories \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test Category","description":"Test Description"}')
if echo $CREATE_CAT | grep -q '"success":true'; then
  CAT_ID=$(echo $CREATE_CAT | grep -o '"id":[0-9]*' | head -1 | cut -d':' -f2)
  echo -e "${GREEN}✓ Category created (ID: $CAT_ID)${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Category creation failed${NC}"
  FAILED=$((FAILED+1))
  CAT_ID=1
fi

echo ""

# ===== PRODUCTS =====
echo -e "${BLUE}--- PRODUCTS (5 endpoints) ---${NC}\n"

# 6. GET /products
echo -e "${YELLOW}[6] GET /products${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/products \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Products listed${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Products listing failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 7. GET /products/{id}
echo -e "${YELLOW}[7] GET /products/1${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/products/1 \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Product retrieved${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Product retrieval failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 8. POST /products (Create)
echo -e "${YELLOW}[8] POST /products (Create)${NC}"
CREATE_PROD=$(curl -s -X POST $BASE_URL/products \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d "{\"name\":\"Test Product\",\"description\":\"Test\",\"price\":99.99,\"quantity\":10,\"minimum_stock_level\":5,\"category_id\":$CAT_ID}")
if echo $CREATE_PROD | grep -q '"success":true'; then
  PROD_ID=$(echo $CREATE_PROD | grep -o '"id":[0-9]*' | head -1 | cut -d':' -f2)
  echo -e "${GREEN}✓ Product created (ID: $PROD_ID)${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Product creation failed${NC}"
  FAILED=$((FAILED+1))
  PROD_ID=1
fi

echo ""

# 9. PUT /products/{id} (Update)
echo -e "${YELLOW}[9] PUT /products/1 (Update)${NC}"
UPDATE_PROD=$(curl -s -X PUT $BASE_URL/products/1 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Updated Product","description":"Updated","price":149.99,"quantity":20,"minimum_stock_level":8,"category_id":1}')
if echo $UPDATE_PROD | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Product updated${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Product update failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 10. DELETE /products/{id}
echo -e "${YELLOW}[10] DELETE /products (Archive)${NC}"
DELETE_PROD=$(curl -s -X DELETE $BASE_URL/products/$PROD_ID \
  -H "Authorization: Bearer $TOKEN")
if echo $DELETE_PROD | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Product deleted/archived${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Product deletion failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# ===== SUPPLIERS =====
echo -e "${BLUE}--- SUPPLIERS (5 endpoints) ---${NC}\n"

# 11. GET /suppliers
echo -e "${YELLOW}[11] GET /suppliers${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/suppliers \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Suppliers listed${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Suppliers listing failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 12. GET /suppliers/{id}
echo -e "${YELLOW}[12] GET /suppliers/1${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/suppliers/1 \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Supplier retrieved${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Supplier retrieval failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 13. POST /suppliers (Create)
echo -e "${YELLOW}[13] POST /suppliers (Create)${NC}"
CREATE_SUP=$(curl -s -X POST $BASE_URL/suppliers \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test Supplier","contact_person":"John Doe","email":"supplier@test.com","phone":"1234567890","address":"123 Main St"}')
if echo $CREATE_SUP | grep -q '"success":true'; then
  SUP_ID=$(echo $CREATE_SUP | grep -o '"id":[0-9]*' | head -1 | cut -d':' -f2)
  echo -e "${GREEN}✓ Supplier created (ID: $SUP_ID)${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Supplier creation failed${NC}"
  FAILED=$((FAILED+1))
  SUP_ID=1
fi

echo ""

# 14. PUT /suppliers/{id} (Update)
echo -e "${YELLOW}[14] PUT /suppliers/1 (Update)${NC}"
UPDATE_SUP=$(curl -s -X PUT $BASE_URL/suppliers/1 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"name":"Updated Supplier","contact_person":"Jane Doe","email":"jane@supplier.com","phone":"9876543210","address":"456 Oak St"}')
if echo $UPDATE_SUP | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Supplier updated${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Supplier update failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 15. DELETE /suppliers/{id}
echo -e "${YELLOW}[15] DELETE /suppliers (Archive)${NC}"
DELETE_SUP=$(curl -s -X DELETE $BASE_URL/suppliers/$SUP_ID \
  -H "Authorization: Bearer $TOKEN")
if echo $DELETE_SUP | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Supplier deleted/archived${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Supplier deletion failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# ===== STOCK MOVEMENTS =====
echo -e "${BLUE}--- STOCK MOVEMENTS (5 endpoints) ---${NC}\n"

# 16. GET /stock-movements
echo -e "${YELLOW}[16] GET /stock-movements${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/stock-movements \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Stock movements listed${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Stock movements listing failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 17. GET /stock-movements/{id}
echo -e "${YELLOW}[17] GET /stock-movements/1${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/stock-movements/1 \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Stock movement retrieved${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Stock movement retrieval failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 18. POST /stock-movements/add (Add stock)
echo -e "${YELLOW}[18] POST /stock-movements/add (Add stock)${NC}"
ADD_STOCK=$(curl -s -X POST $BASE_URL/stock-movements/add \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"product_id":1,"quantity":50,"notes":"Test addition"}')
if echo $ADD_STOCK | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Stock added${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Stock addition failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 19. POST /stock-movements/remove (Remove stock)
echo -e "${YELLOW}[19] POST /stock-movements/remove (Remove stock)${NC}"
REMOVE_STOCK=$(curl -s -X POST $BASE_URL/stock-movements/remove \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"product_id":1,"quantity":10,"notes":"Test removal"}')
if echo $REMOVE_STOCK | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Stock removed${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Stock removal failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 20. GET /stock-movements/product/{id} (Get movements for product)
echo -e "${YELLOW}[20] GET /stock-movements/product/1${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/stock-movements/product/1 \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Product stock movements retrieved${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Product stock movements retrieval failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# ===== REPORTS & ANALYTICS =====
echo -e "${BLUE}--- REPORTS & ANALYTICS (4 endpoints) ---${NC}\n"

# 21. GET /reports/low-stock
echo -e "${YELLOW}[21] GET /reports/low-stock${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/reports/low-stock \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Low stock report retrieved${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Low stock report failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 22. GET /reports/stock-by-category
echo -e "${YELLOW}[22] GET /reports/stock-by-category${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/reports/stock-by-category \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Stock by category report retrieved${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Stock by category report failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 23. GET /reports/inventory-value
echo -e "${YELLOW}[23] GET /reports/inventory-value${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/reports/inventory-value \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Inventory value report retrieved${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Inventory value report failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 24. GET /reports/movement-summary
echo -e "${YELLOW}[24] GET /reports/movement-summary${NC}"
RESPONSE=$(curl -s -X GET $BASE_URL/reports/movement-summary \
  -H "Authorization: Bearer $TOKEN")
if echo $RESPONSE | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Movement summary report retrieved${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Movement summary report failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# ===== USER MANAGEMENT =====
echo -e "${BLUE}--- USER MANAGEMENT (2 endpoints) ---${NC}\n"

# 25. POST /auth/logout
echo -e "${YELLOW}[25] POST /auth/logout${NC}"
LOGOUT=$(curl -s -X POST $BASE_URL/auth/logout \
  -H "Authorization: Bearer $TOKEN")
if echo $LOGOUT | grep -q '"success":true'; then
  echo -e "${GREEN}✓ Logout successful${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ Logout failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# 26. POST /auth/register (Register new user)
echo -e "${YELLOW}[26] POST /auth/register (Register)${NC}"
REGISTER=$(curl -s -X POST $BASE_URL/auth/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"testuser@inventory.com","password":"password","password_confirmation":"password"}')
if echo $REGISTER | grep -q '"success":true'; then
  echo -e "${GREEN}✓ User registered${NC}"
  PASSED=$((PASSED+1))
else
  echo -e "${RED}✗ User registration failed${NC}"
  FAILED=$((FAILED+1))
fi

echo ""

# ===== SUMMARY =====
echo -e "${BLUE}========================================${NC}"
echo -e "${BLUE}   RÉSUMÉ DES TESTS${NC}"
echo -e "${BLUE}========================================${NC}"
echo -e "Total Endpoints: 26"
echo -e "${GREEN}✓ Passed: $PASSED${NC}"
echo -e "${RED}✗ Failed: $FAILED${NC}"
SUCCESS_RATE=$((PASSED * 100 / 26))
echo -e "Success Rate: ${SUCCESS_RATE}%"
echo -e "${BLUE}========================================${NC}\n"

if [ $FAILED -eq 0 ]; then
  echo -e "${GREEN}🎉 ALL TESTS PASSED! API IS FULLY FUNCTIONAL 🎉${NC}\n"
  exit 0
else
  echo -e "${RED}⚠️  Some tests failed. Please review the output above.${NC}\n"
  exit 1
fi
