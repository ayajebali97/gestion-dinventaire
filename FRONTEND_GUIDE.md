# 🎨 Frontend Installation & Setup Guide

## Quick Overview

This Laravel Inventory API project now includes a modern **Vue 3 + Tailwind CSS** frontend dashboard for managing inventory operations.

### Key Features
- ✅ Vue 3 with Composition API
- ✅ Tailwind CSS styling
- ✅ Vue Router for SPA navigation
- ✅ Axios for API calls
- ✅ Authentication with JWT tokens
- ✅ Responsive design

---

## 📋 Installation Steps

### 1. Install Node Dependencies

```bash
# Navigate to project root
cd /c/Users/safaa/newlaravel/inventory-api

# Install all npm packages
npm install
```

This installs:
- **Vue 3** - Progressive JavaScript framework
- **Vue Router** - Client-side routing
- **Tailwind CSS** - Utility-first CSS framework
- **Axios** - HTTP client for API requests
- **Vite** - Fast build tool

### 2. Start Frontend Development Server

```bash
# In one terminal, run Vite dev server
npm run dev
```

The frontend will be available at `http://localhost:5173`

### 3. Start Laravel Backend (in another terminal)

```bash
# In another terminal, run Laravel
php artisan serve
```

The backend API will be at `http://localhost:8000`

---

## 🚀 Frontend Architecture

### Directory Structure

```
resources/
├── css/
│   └── app.css              # Tailwind CSS configuration
├── js/
│   ├── app.js               # Vue app entry point
│   ├── bootstrap.js         # Axios & library setup
│   ├── router.js            # Vue Router configuration
│   ├── App.vue              # Root component
│   ├── pages/               # Page components
│   │   ├── Login.vue
│   │   ├── Dashboard.vue
│   │   ├── Products.vue
│   │   ├── Categories.vue
│   │   ├── Suppliers.vue
│   │   └── StockMovements.vue
│   └── components/          # Reusable components
└── views/
    └── welcome.blade.php    # Main blade template
```

### Build Configuration

- **tailwind.config.js** - Tailwind CSS configuration
- **postcss.config.js** - PostCSS for CSS processing
- **vite.config.js** - Vite bundler configuration
- **package.json** - Node dependencies and scripts

---

## 📱 Frontend Pages

### 1. **Login Page** (`/login`)
- Email/password authentication
- Token stored in localStorage
- Redirects to dashboard on success

### 2. **Dashboard** (`/dashboard`)
- Overview with statistics cards
- Total products, low stock items, categories, suppliers
- Low stock products table
- Real-time data from API

### 3. **Products** (`/products`)
- View all products in table
- Add/Edit/Delete products
- Modal form for product management
- Stock status highlighting

### 4. **Categories** (`/categories`)
- View categories as cards
- Manage category names and descriptions
- Product count per category
- CRUD operations

### 5. **Suppliers** (`/suppliers`)
- Supplier information table
- Contact details and addresses
- Complete supplier management
- Add/Edit/Delete suppliers

### 6. **Stock Movements** (`/stock-movements`)
- View all inventory movements
- Type badges (In/Out/Return/Adjustment)
- Formatted dates and reference numbers
- Read-only view

---

## 🔐 Authentication Flow

### Login Process
1. User enters email & password on Login page
2. Frontend sends POST request to `/api/auth/login`
3. Backend returns JWT token
4. Token stored in browser localStorage
5. Token included in Authorization header for all API requests
6. Router guards prevent access to protected routes without token

### Token Usage
```javascript
// All API requests include token automatically
const token = localStorage.getItem('token')
const headers = { Authorization: `Bearer ${token}` }
```

---

## 🎯 API Integration

### Axios Configuration
The frontend uses Axios configured in `resources/js/bootstrap.js`:

```javascript
import axios from 'axios'
window.axios = axios

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest'
```

### Example API Call
```javascript
const response = await axios.get('/api/products', {
  headers: { Authorization: `Bearer ${token}` }
})
```

### API Endpoints Used
- `POST /api/auth/login` - User authentication
- `GET /api/products` - List all products
- `GET /api/products/low-stock` - Low stock items
- `POST /api/products` - Create product
- `PUT /api/products/{id}` - Update product
- `DELETE /api/products/{id}` - Delete product
- `GET /api/categories` - List categories
- `GET /api/suppliers` - List suppliers
- `GET /api/stock-movements` - List movements

---

## 🛠️ Development Commands

### Start Development
```bash
npm run dev
```
Runs Vite dev server with hot module replacement

### Build for Production
```bash
npm run build
```
Creates optimized production build in `public` directory

### Environment Configuration
Create `.env` file if needed:
```env
VITE_API_BASE_URL=http://localhost:8000
```

---

## 🎨 Tailwind CSS Customization

### Configuration File: `tailwind.config.js`

```javascript
export default {
  content: ['./resources/**/*.{vue,js,jsx,html,blade.php}'],
  theme: {
    extend: {
      colors: {
        primary: '#3b82f6',      // Blue
        secondary: '#10b981',    // Green
      }
    },
  }
}
```

### Custom Colors (CSS Variables)
Edit `resources/css/app.css`:
```css
:root {
  --color-primary: #3b82f6;
  --color-secondary: #10b981;
  --color-danger: #ef4444;
  --color-warning: #f59e0b;
}
```

---

## 🔄 Vue 3 Composition API Pattern

### Example Component
```vue
<template>
  <div class="p-8">
    <h2 class="text-3xl font-bold">{{ title }}</h2>
    <button @click="handleClick">Click Me</button>
  </div>
</template>

<script>
import { ref } from 'vue'

export default {
  name: 'ComponentName',
  setup() {
    const title = ref('Hello World')
    
    const handleClick = () => {
      title.value = 'Updated!'
    }

    return { title, handleClick }
  }
}
</script>
```

---

## 🚨 Common Issues & Solutions

### Issue: Frontend can't connect to API
**Solution:** Ensure Laravel backend is running on `http://localhost:8000`

### Issue: CORS errors
**Solution:** Laravel already has CORS configured in `config/cors.php`

### Issue: Token not persisting
**Solution:** Check that token is saved to localStorage after login

### Issue: Styles not applying
**Solution:** Run `npm install` and `npm run dev` again

---

## 📦 Production Deployment

### Build Frontend
```bash
npm run build
```

### Deploy to Laravel
1. Run `npm run build` to generate production assets
2. Built files go to `public/build/` directory
3. Upload entire project to production server
4. The Blade template will automatically reference built files

---

## 📚 Resources

- [Vue 3 Documentation](https://vuejs.org/)
- [Tailwind CSS](https://tailwindcss.com/)
- [Vue Router](https://router.vuejs.org/)
- [Axios](https://axios-http.com/)

---

## ✨ Next Steps

1. ✅ Run `npm install`
2. ✅ Run `npm run dev` 
3. ✅ Open `http://localhost:5173`
4. ✅ Login with: `admin@inventory.com` / `password`
5. ✅ Explore the dashboard!

Happy coding! 🎉
