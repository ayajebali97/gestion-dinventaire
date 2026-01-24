#!/bin/bash

# Script de démarrage et configuration pour l'API d'Inventaire

echo "================================"
echo "Inventory API - Setup Script"
echo "================================"
echo ""

# Vérifier si Composer est installé
if ! command -v composer &> /dev/null; then
    echo "❌ Composer n'est pas installé. Veuillez installer Composer."
    exit 1
fi

# Vérifier si PHP est installé
if ! command -v php &> /dev/null; then
    echo "❌ PHP n'est pas installé. Veuillez installer PHP 8.1+"
    exit 1
fi

echo "✅ Prérequis détectés"
echo ""

# Installer les dépendances
echo "📦 Installation des dépendances..."
composer install
echo "✅ Dépendances installées"
echo ""

# Créer le fichier .env s'il n'existe pas
if [ ! -f .env ]; then
    echo "🔧 Création du fichier .env..."
    cp .env.example .env
    echo "✅ Fichier .env créé"
else
    echo "✅ Fichier .env existe déjà"
fi
echo ""

# Générer la clé d'application
echo "🔑 Génération de la clé d'application..."
php artisan key:generate
echo "✅ Clé générée"
echo ""

# Créer la base de données SQLite
if [ ! -f database/database.sqlite ]; then
    echo "📊 Création de la base de données SQLite..."
    touch database/database.sqlite
    echo "✅ Base de données créée"
else
    echo "✅ Base de données existe déjà"
fi
echo ""

# Exécuter les migrations et seedeurs
echo "🗄️ Exécution des migrations..."
php artisan migrate:fresh --seed
echo "✅ Migrations et seedeurs exécutés"
echo ""

echo "================================"
echo "✨ Configuration Terminée!"
echo "================================"
echo ""
echo "Pour lancer le serveur, exécutez:"
echo "  php artisan serve"
echo ""
echo "L'API sera accessible à:"
echo "  http://localhost:8000/api"
echo ""
echo "Utilisateur de test:"
echo "  Email: admin@inventory.com"
echo "  Mot de passe: password"
echo ""
