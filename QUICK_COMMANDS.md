# 🚀 Quick Commands Reference

## 📦 Installation & Setup

### First Time Setup
```bash
# 1. Install PHP dependencies
composer install

# 2. Install Node dependencies
npm install

# 3. Generate application key
php artisan key:generate

# 4. Run migrations
php artisan migrate

# 5. Seed database with demo data
php artisan db:seed
```

## 🎯 Running the Application

### Start Both Servers
```bash
# Terminal 1: Start Laravel backend
php artisan serve

# Terminal 2: Start Vue frontend
npm run dev
```

### Access the Application
```
Frontend: http://localhost:5173
Backend:  http://localhost:8000
Application: http://localhost:8000 (with frontend)
```

### Demo Credentials
```
Email:    admin@inventory.com
Password: password
```

## 🛠️ Development Commands

### Frontend Development
```bash
# Start development server with HMR
npm run dev

# Build for production
npm run build

# Preview production build
npm run preview

# Format code
npm run format

# Lint check
npm run lint
```

### Backend Development
```bash
# Start development server
php artisan serve

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Run tests
php artisan test

# Generate cache
php artisan config:cache
```

## 📊 Database Commands

### Database Management
```bash
# Migrate database
php artisan migrate

# Roll back migrations
php artisan migrate:rollback

# Refresh database (drop and recreate)
php artisan migrate:fresh

# Seed database
php artisan db:seed

# Fresh migrate and seed
php artisan migrate:fresh --seed

# Show migration status
php artisan migrate:status
```

### Database Backup
```bash
# Export database to SQL file
php artisan tinker
>>> Artisan::call('migrate')
>>> exit()

# Or use SQLite dump
.dump > backup.sql
```

## 🔑 Authentication

### Login
```
Email: admin@inventory.com
Password: password
```

### Change Password
1. Click Profile in sidebar
2. Click "Change Password"
3. Enter current password
4. Enter new password (min 8 characters)
5. Confirm new password
6. Click "Update Password"

### Reset Password (Development)
```bash
# Access Laravel Tinker
php artisan tinker

# Update user password
>>> User::first()->update(['password' => Hash::make('password')])
>>> exit()
```

## 🧪 Testing

### Run Tests
```bash
# All tests
php artisan test

# Specific test
php artisan test --filter=TestName

# Feature tests only
php artisan test tests/Feature

# Unit tests only
php artisan test tests/Unit
```

### Manual Testing
1. Open application in browser
2. Follow VERIFICATION_CHECKLIST.md
3. Test on mobile device
4. Check browser console for errors

## 📁 File Management

### Create Files
```bash
# Create Vue component
touch resources/js/pages/NewPage.vue

# Create migration
php artisan make:migration create_table_name

# Create model
php artisan make:model ModelName

# Create controller
php artisan make:controller ControllerName
```

### View Files
```bash
# List all files
ls -la

# Find a file
find . -name "filename.vue"

# Search in files
grep -r "search_term" resources/js/
```

## 🔍 Debugging

### View Logs
```bash
# Laravel log file
tail -f storage/logs/laravel.log

# Clear logs
rm storage/logs/laravel.log

# Check error log
cat storage/logs/laravel.log | tail -50
```

### Browser Console
```javascript
// Check localStorage
console.log(localStorage)

// Check API response
console.log(response)

// View token
console.log(localStorage.getItem('token'))

// Clear localStorage
localStorage.clear()
```

### Vue DevTools
- Install Vue DevTools browser extension
- Open browser DevTools (F12)
- Go to Vue tab
- Inspect components and state

## 🔧 Configuration

### Environment Variables
```bash
# Edit .env file
APP_NAME=Inventory
APP_ENV=development
APP_DEBUG=true
DB_CONNECTION=sqlite

# After editing, clear cache
php artisan config:cache
```

### Cache Management
```bash
# Clear all cache
php artisan cache:clear

# Clear config cache
php artisan config:clear

# Clear route cache
php artisan route:clear

# Clear view cache
php artisan view:clear
```

## 📦 Dependency Management

### Node Dependencies
```bash
# Install new package
npm install package-name

# Install dev dependency
npm install --save-dev package-name

# Update packages
npm update

# Audit vulnerabilities
npm audit

# Fix vulnerabilities
npm audit fix
```

### PHP Dependencies
```bash
# Install composer packages
composer require package/name

# Install dev dependency
composer require --dev package/name

# Update packages
composer update

# Optimize autoloader
composer dump-autoload -o
```

## 🌐 API Commands

### Test API Endpoints
```bash
# Using curl
curl -H "Authorization: Bearer TOKEN" http://localhost:8000/api/products

# Using postman
# Import postman_collection.json file

# Using API client
# Open Postman or Insomnia
# Import collection
# Set authorization header
```

### Available Endpoints
```
GET    /api/products
POST   /api/products
PUT    /api/products/{id}
DELETE /api/products/{id}

GET    /api/categories
POST   /api/categories
PUT    /api/categories/{id}
DELETE /api/categories/{id}

GET    /api/suppliers
POST   /api/suppliers
PUT    /api/suppliers/{id}
DELETE /api/suppliers/{id}

GET    /api/stock-movements

GET    /api/products/low-stock
GET    /api/auth/me
POST   /api/auth/login
POST   /api/auth/logout
```

## 🚀 Deployment

### Prepare for Production
```bash
# Build frontend
npm run build

# Optimize Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set production environment
APP_ENV=production
APP_DEBUG=false
```

### Deploy to Server
```bash
# Pull latest code
git pull origin main

# Install dependencies
composer install --no-dev
npm ci

# Build frontend
npm run build

# Run migrations
php artisan migrate --force

# Clear caches
php artisan cache:clear
```

### Docker Deployment
```bash
# Build Docker image
docker build -t inventory-app .

# Run container
docker run -p 8000:8000 inventory-app

# Or use docker-compose
docker-compose up -d
```

## 🎨 Styling Commands

### Tailwind CSS
```bash
# Watch for changes (development)
npm run dev

# Build for production
npm run build

# Purge unused CSS (in build)
# Automatic with Vite

# Reset Tailwind cache
rm -rf node_modules/.cache
```

## 📱 Mobile Testing

### Test on Mobile
```bash
# Get your machine IP
ipconfig (Windows)
ifconfig (Mac/Linux)

# Access from mobile
http://YOUR_IP:5173

# Or use ngrok for tunneling
ngrok http 5173
```

## 🐛 Troubleshooting Commands

### Fix Common Issues
```bash
# Clear everything and start fresh
rm -rf node_modules
npm install
php artisan migrate:fresh --seed
npm run dev
php artisan serve

# Fix permission issues
chmod -R 775 storage bootstrap/cache

# Fix composer issues
composer install --no-cache
composer dump-autoload

# Fix npm issues
npm cache clean --force
npm install
```

### Check System
```bash
# Check PHP version
php -v

# Check Node version
node -v
npm -v

# Check installed extensions
php -m

# Check Laravel installation
php artisan --version

# List installed packages
composer list
npm list
```

## 📊 Monitoring

### Check Performance
```bash
# Monitor Laravel logs in real-time
tail -f storage/logs/laravel.log

# Check running processes
ps aux | grep php
ps aux | grep node

# Monitor memory usage
free -h (Linux)
vm_stat (Mac)
```

## 🔐 Security

### Update Dependencies
```bash
# Check for vulnerabilities
npm audit
composer audit

# Fix vulnerabilities
npm audit fix
composer update

# Update Laravel
composer update laravel/framework
```

### Backup Data
```bash
# Backup database
php artisan tinker
>>> Database::backupToFile()

# Or use SQLite CLI
.backup backup.db
```

## 📝 Common Tasks

### Add New Page
1. Create Vue file: `resources/js/pages/PageName.vue`
2. Add route in `resources/js/router.js`
3. Add navigation link in `App.vue`
4. Import in router: `import PageName from './pages/PageName.vue'`

### Add New API Endpoint
1. Create controller: `php artisan make:controller APIController`
2. Add route in `routes/api.php`
3. Test with API client

### Make Database Change
1. Create migration: `php artisan make:migration table_name`
2. Edit migration file
3. Run: `php artisan migrate`

### Style a Component
1. Use Tailwind classes in Vue template
2. Add custom CSS in `resources/css/app.css` if needed
3. Changes apply immediately with HMR

## 🆘 Emergency Commands

### If Application Won't Start
```bash
# Kill existing processes
pkill -f "php artisan serve"
pkill -f "vite"

# Clear cache
php artisan cache:clear
php artisan config:clear

# Rebuild frontend
npm install
npm run dev

# Restart backend
php artisan serve
```

### If Database is Corrupted
```bash
# Refresh database (WARNING: Loses all data)
php artisan migrate:fresh --seed

# Or backup and restore
# Follow backup procedure above
```

### If Permissions are Wrong
```bash
# Fix Laravel permissions
chmod -R 755 storage
chmod -R 755 bootstrap/cache
chmod 644 storage/logs/laravel.log
```

## 📚 Help Resources

### View Help
```bash
# Laravel help
php artisan help migrate
php artisan help tinker

# Npm help
npm help install
npm help run
```

### View Documentation
- Check **DOCUMENTATION_INDEX.md** for all docs
- Check **QUICK_START.md** for setup
- Check **FRONTEND_FEATURES.md** for features
- Check **API_DOCUMENTATION.md** for API

---

## 🎯 Quick Reference Card

```
# Setup
composer install && npm install && php artisan key:generate

# Run
php artisan serve           # Terminal 1
npm run dev                 # Terminal 2

# Access
http://localhost:8000       # Application
http://localhost:5173       # Frontend (dev)

# Credentials
Email: admin@inventory.com
Password: password

# Development
php artisan tinker          # Laravel console
npm run dev                 # Vue dev server
npm run build               # Production build

# Database
php artisan migrate         # Run migrations
php artisan db:seed        # Seed data
php artisan migrate:fresh   # Reset database

# Testing
php artisan test            # Run tests
npm run build              # Build frontend

# Deployment
npm run build               # Build
php artisan config:cache   # Optimize
git push heroku main        # Deploy
```

---

**Last Updated:** January 24, 2025  
**Tested On:** PHP 8.0+, Node.js 16+  
**Status:** ✅ Complete and Working

**For detailed guides, see DOCUMENTATION_INDEX.md**
