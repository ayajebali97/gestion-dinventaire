<template>
  <div class="p-8">
    <!-- Header -->
    <div class="mb-8">
      <h2 class="text-4xl font-bold text-white mb-2">❓ Help & Documentation</h2>
      <p class="text-gray-400">Learn how to use the Inventory Management System</p>
    </div>

    <!-- Search -->
    <div class="mb-8">
      <input 
        v-model="searchQuery" 
        type="text" 
        placeholder="🔍 Search documentation..." 
        class="w-full max-w-2xl px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition"
      />
    </div>

    <!-- Categories -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
      <div 
        v-for="category in categories" 
        :key="category.id"
        @click="selectedCategory = selectedCategory === category.id ? null : category.id"
        class="bg-gray-800 border border-gray-700 rounded-xl p-6 cursor-pointer hover:border-blue-500 transition"
      >
        <div class="text-3xl mb-3">{{ category.icon }}</div>
        <h3 class="text-xl font-bold text-white mb-2">{{ category.name }}</h3>
        <p class="text-gray-400 text-sm">{{ category.description }}</p>
      </div>
    </div>

    <!-- Documentation -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
      <!-- Sidebar -->
      <div class="lg:col-span-1">
        <div class="bg-gray-800 rounded-xl p-6 border border-gray-700 sticky top-20">
          <h3 class="text-lg font-bold text-white mb-4">📚 Quick Links</h3>
          <ul class="space-y-2">
            <li 
              v-for="link in quickLinks"
              :key="link.id"
              @click="scrollToSection(link.id)"
              class="text-gray-300 hover:text-blue-400 cursor-pointer transition text-sm"
            >
              • {{ link.name }}
            </li>
          </ul>
        </div>
      </div>

      <!-- Main Content -->
      <div class="lg:col-span-3 space-y-8">
        <!-- Getting Started -->
        <section class="bg-gray-800 rounded-xl p-8 border border-gray-700">
          <h3 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
            <span>🚀</span> Getting Started
          </h3>
          
          <div class="space-y-6 text-gray-300">
            <div>
              <h4 class="text-lg font-semibold text-white mb-3">1. Login to Your Account</h4>
              <p class="text-sm mb-2">
                Use the demo credentials to login:
              </p>
              <div class="bg-gray-700 p-3 rounded-lg text-sm font-mono mb-3">
                <div>Email: admin@inventory.com</div>
                <div>Password: password</div>
              </div>
              <p class="text-sm text-gray-400">You can change your password in the Profile section.</p>
            </div>

            <div>
              <h4 class="text-lg font-semibold text-white mb-3">2. Explore the Dashboard</h4>
              <p class="text-sm">
                The Dashboard gives you a quick overview of your inventory status, including total products, low stock items, categories, and suppliers.
              </p>
            </div>

            <div>
              <h4 class="text-lg font-semibold text-white mb-3">3. Start Managing Products</h4>
              <p class="text-sm">
                Navigate to the Products section to add, edit, or delete products from your inventory.
              </p>
            </div>
          </div>
        </section>

        <!-- Dashboard Guide -->
        <section class="bg-gray-800 rounded-xl p-8 border border-gray-700">
          <h3 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
            <span>📊</span> Dashboard Guide
          </h3>
          
          <div class="space-y-4 text-gray-300 text-sm">
            <div class="bg-gray-700 rounded-lg p-4">
              <p class="font-semibold text-white mb-2">📦 Total Products</p>
              <p>Shows the total number of products in your inventory system.</p>
            </div>

            <div class="bg-gray-700 rounded-lg p-4">
              <p class="font-semibold text-white mb-2">⚠️ Low Stock Items</p>
              <p>Displays products that have fallen below their minimum stock threshold and need restocking.</p>
            </div>

            <div class="bg-gray-700 rounded-lg p-4">
              <p class="font-semibold text-white mb-2">🏷️ Categories</p>
              <p>The total number of product categories you've created for organization.</p>
            </div>

            <div class="bg-gray-700 rounded-lg p-4">
              <p class="font-semibold text-white mb-2">🏢 Suppliers</p>
              <p>The count of active suppliers in your system.</p>
            </div>
          </div>
        </section>

        <!-- Products Guide -->
        <section class="bg-gray-800 rounded-xl p-8 border border-gray-700">
          <h3 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
            <span>🛍️</span> Managing Products
          </h3>
          
          <div class="space-y-4 text-gray-300 text-sm">
            <div>
              <h4 class="font-semibold text-white mb-2">Adding a Product</h4>
              <ol class="list-decimal list-inside space-y-1 text-sm">
                <li>Click the "Add Product" button</li>
                <li>Fill in the product details (Name, SKU, Price, Quantity)</li>
                <li>Select a category and supplier</li>
                <li>Click "Save" to add the product</li>
              </ol>
            </div>

            <div>
              <h4 class="font-semibold text-white mb-2">Searching Products</h4>
              <p>Use the search bar to find products by name or SKU. The search is real-time and filters as you type.</p>
            </div>

            <div>
              <h4 class="font-semibold text-white mb-2">Editing a Product</h4>
              <p>Click the "Edit" button on any product row to modify its details. Make your changes and click "Save".</p>
            </div>

            <div>
              <h4 class="font-semibold text-white mb-2">Deleting a Product</h4>
              <p>Click the "Delete" button and confirm the action. Be careful as this action cannot be undone.</p>
            </div>
          </div>
        </section>

        <!-- Categories Guide -->
        <section class="bg-gray-800 rounded-xl p-8 border border-gray-700">
          <h3 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
            <span>🏷️</span> Managing Categories
          </h3>
          
          <p class="text-gray-300 text-sm mb-4">
            Categories help you organize your products. You can create, edit, and delete categories to match your business needs.
          </p>

          <div class="space-y-3 text-gray-300 text-sm">
            <div class="bg-gray-700 rounded-lg p-3">
              <p class="font-semibold text-white mb-1">✅ Best Practices</p>
              <ul class="list-disc list-inside space-y-1">
                <li>Use clear, descriptive category names</li>
                <li>Group related products together</li>
                <li>Avoid creating too many similar categories</li>
              </ul>
            </div>
          </div>
        </section>

        <!-- Stock Movements Guide -->
        <section class="bg-gray-800 rounded-xl p-8 border border-gray-700">
          <h3 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
            <span>📦</span> Stock Movements
          </h3>
          
          <p class="text-gray-300 text-sm mb-4">
            Track all inventory changes and transactions in the Stock Movements section.
          </p>

          <div class="grid grid-cols-3 gap-4 text-sm">
            <div class="bg-green-900 rounded-lg p-3">
              <p class="font-semibold text-green-100 mb-1">📥 Stock In</p>
              <p class="text-green-200 text-xs">Items received or added to inventory</p>
            </div>

            <div class="bg-red-900 rounded-lg p-3">
              <p class="font-semibold text-red-100 mb-1">📤 Stock Out</p>
              <p class="text-red-200 text-xs">Items sold or removed from inventory</p>
            </div>

            <div class="bg-purple-900 rounded-lg p-3">
              <p class="font-semibold text-purple-100 mb-1">⚙️ Adjustment</p>
              <p class="text-purple-200 text-xs">Manual inventory adjustments</p>
            </div>
          </div>
        </section>

        <!-- Tips & Tricks -->
        <section class="bg-gray-800 rounded-xl p-8 border border-gray-700">
          <h3 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
            <span>💡</span> Tips & Tricks
          </h3>
          
          <div class="space-y-3 text-gray-300 text-sm">
            <div class="flex gap-3 items-start bg-gray-700 p-3 rounded-lg">
              <span class="text-xl">⚡</span>
              <div>
                <p class="font-semibold text-white">Use Keyboard Shortcuts</p>
                <p class="text-xs text-gray-400">Press Tab to navigate between fields quickly in forms.</p>
              </div>
            </div>

            <div class="flex gap-3 items-start bg-gray-700 p-3 rounded-lg">
              <span class="text-xl">🔍</span>
              <div>
                <p class="font-semibold text-white">Advanced Search</p>
                <p class="text-xs text-gray-400">Use SKU or product name to quickly find items.</p>
              </div>
            </div>

            <div class="flex gap-3 items-start bg-gray-700 p-3 rounded-lg">
              <span class="text-xl">📱</span>
              <div>
                <p class="font-semibold text-white">Mobile Friendly</p>
                <p class="text-xs text-gray-400">Access your inventory from any device.</p>
              </div>
            </div>

            <div class="flex gap-3 items-start bg-gray-700 p-3 rounded-lg">
              <span class="text-xl">🔒</span>
              <div>
                <p class="font-semibold text-white">Data Security</p>
                <p class="text-xs text-gray-400">Your data is encrypted and secure. Change your password regularly.</p>
              </div>
            </div>
          </div>
        </section>

        <!-- FAQ -->
        <section class="bg-gray-800 rounded-xl p-8 border border-gray-700">
          <h3 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
            <span>❓</span> Frequently Asked Questions
          </h3>
          
          <div class="space-y-3">
            <details class="group bg-gray-700 rounded-lg p-4 cursor-pointer">
              <summary class="font-semibold text-white flex items-center justify-between">
                How do I change my password?
                <span class="transition group-open:rotate-180">▼</span>
              </summary>
              <p class="text-gray-300 text-sm mt-3">
                Go to the Profile section from the sidebar menu and click on "Change Password" under Security settings.
              </p>
            </details>

            <details class="group bg-gray-700 rounded-lg p-4 cursor-pointer">
              <summary class="font-semibold text-white flex items-center justify-between">
                Can I export my inventory data?
                <span class="transition group-open:rotate-180">▼</span>
              </summary>
              <p class="text-gray-300 text-sm mt-3">
                Export functionality is coming soon! Check back later for CSV and Excel export options.
              </p>
            </details>

            <details class="group bg-gray-700 rounded-lg p-4 cursor-pointer">
              <summary class="font-semibold text-white flex items-center justify-between">
                What is the low stock threshold?
                <span class="transition group-open:rotate-180">▼</span>
              </summary>
              <p class="text-gray-300 text-sm mt-3">
                The low stock threshold is the minimum quantity you want to maintain for each product. You set this when adding or editing a product.
              </p>
            </details>

            <details class="group bg-gray-700 rounded-lg p-4 cursor-pointer">
              <summary class="font-semibold text-white flex items-center justify-between">
                How do I track stock movements?
                <span class="transition group-open:rotate-180">▼</span>
              </summary>
              <p class="text-gray-300 text-sm mt-3">
                All stock changes are automatically tracked and can be viewed in the Stock Movements section. You can filter by type, date, or product.
              </p>
            </details>
          </div>
        </section>

        <!-- Support -->
        <section class="bg-gray-800 rounded-xl p-8 border border-gray-700 mb-8">
          <h3 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
            <span>📞</span> Support
          </h3>
          
          <div class="bg-blue-900 rounded-lg p-6 border border-blue-600">
            <p class="text-blue-100 mb-4">
              Need help? We're here to support you!
            </p>
            <div class="space-y-3 text-sm text-blue-200">
              <div>
                <p class="font-semibold mb-1">📧 Email Support</p>
                <p>support@inventory.com</p>
              </div>
              <div>
                <p class="font-semibold mb-1">💬 Live Chat</p>
                <p>Available Monday to Friday, 9 AM - 5 PM</p>
              </div>
              <div>
                <p class="font-semibold mb-1">📚 Knowledge Base</p>
                <p>Visit our documentation website for more resources</p>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'

export default {
  name: 'Help',
  setup() {
    const searchQuery = ref('')
    const selectedCategory = ref(null)

    const categories = [
      {
        id: 1,
        name: 'Getting Started',
        icon: '🚀',
        description: 'Learn the basics of the system'
      },
      {
        id: 2,
        name: 'Products',
        icon: '🛍️',
        description: 'Manage your product inventory'
      },
      {
        id: 3,
        name: 'Categories',
        icon: '🏷️',
        description: 'Organize products by category'
      },
      {
        id: 4,
        name: 'Suppliers',
        icon: '🏢',
        description: 'Manage supplier information'
      },
      {
        id: 5,
        name: 'Stock Movements',
        icon: '📦',
        description: 'Track inventory changes'
      },
      {
        id: 6,
        name: 'FAQs',
        icon: '❓',
        description: 'Common questions and answers'
      }
    ]

    const quickLinks = [
      { id: 'getting-started', name: 'Getting Started' },
      { id: 'dashboard', name: 'Dashboard Guide' },
      { id: 'products', name: 'Managing Products' },
      { id: 'categories', name: 'Managing Categories' },
      { id: 'stock', name: 'Stock Movements' },
      { id: 'tips', name: 'Tips & Tricks' },
      { id: 'faq', name: 'FAQs' },
      { id: 'support', name: 'Support' }
    ]

    const scrollToSection = (id) => {
      // Placeholder for scroll functionality
      console.log('Scrolling to:', id)
    }

    return {
      searchQuery,
      selectedCategory,
      categories,
      quickLinks,
      scrollToSection
    }
  }
}
</script>
