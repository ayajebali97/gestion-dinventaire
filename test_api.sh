#!/bin/bash

echo "��� TEST DE L'API INVENTORY"
echo "=========================="
echo ""

# Couleurs
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

BASE_URL="http://localhost:8000/api"

echo -e "${YELLOW}1️⃣  TEST: GET /categories${NC}"
curl -s "$BASE_URL/categories" -H "Accept: application/json" 2>/dev/null | php -r "
\$json = json_decode(file_get_contents('php://stdin'));
echo json_encode(\$json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
" || echo "Erreur de connexion"

echo -e "\n${YELLOW}2️⃣  TEST: GET /products${NC}"
curl -s "$BASE_URL/products" -H "Accept: application/json" 2>/dev/null | php -r "
\$json = json_decode(file_get_contents('php://stdin'));
echo json_encode(\$json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
" || echo "Erreur de connexion"

echo -e "\n${YELLOW}3️⃣  TEST: GET /suppliers${NC}"
curl -s "$BASE_URL/suppliers" -H "Accept: application/json" 2>/dev/null | php -r "
\$json = json_decode(file_get_contents('php://stdin'));
echo json_encode(\$json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
" || echo "Erreur de connexion"

echo -e "\n${YELLOW}4️⃣  TEST: POST /auth/login${NC}"
curl -s "$BASE_URL/auth/login" -X POST \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@inventory.com","password":"password"}' 2>/dev/null | php -r "
\$json = json_decode(file_get_contents('php://stdin'));
echo json_encode(\$json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
" || echo "Erreur de connexion"

echo -e "\n${YELLOW}5️⃣  TEST: GET /products/low-stock${NC}"
curl -s "$BASE_URL/products/low-stock" -H "Accept: application/json" 2>/dev/null | php -r "
\$json = json_decode(file_get_contents('php://stdin'));
echo json_encode(\$json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
" || echo "Erreur de connexion"

echo -e "\n${GREEN}✅ Tests terminés!${NC}"
