<template>
  <div class="p-8">
    <!-- Header -->
    <div class="mb-8">
      <h2 class="text-4xl font-bold text-white mb-2">📊 Dashboard</h2>
      <p class="text-gray-400">Welcome back! Here's your inventory overview.</p>
    </div>

    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
    </div>

    <div v-else>
      <!-- Stats Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Products Card -->
        <div class="bg-gradient-to-br from-blue-600 to-blue-800 rounded-xl p-6 text-white shadow-lg hover:shadow-2xl transition">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-blue-100 text-sm font-semibold mb-1">Total Products</p>
              <p class="text-4xl font-bold">{{ stats.totalProducts }}</p>
            </div>
            <div class="text-5xl opacity-20">🛍️</div>
          </div>
          <p class="text-blue-100 text-xs mt-4">Active in inventory</p>
        </div>

        <!-- Low Stock Card -->
        <div class="bg-gradient-to-br from-red-600 to-red-800 rounded-xl p-6 text-white shadow-lg hover:shadow-2xl transition">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-red-100 text-sm font-semibold mb-1">Low Stock Items</p>
              <p class="text-4xl font-bold">{{ stats.lowStockCount }}</p>
            </div>
            <div class="text-5xl opacity-20">⚠️</div>
          </div>
          <p class="text-red-100 text-xs mt-4">Require restocking</p>
        </div>

        <!-- Categories Card -->
        <div class="bg-gradient-to-br from-green-600 to-green-800 rounded-xl p-6 text-white shadow-lg hover:shadow-2xl transition">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-green-100 text-sm font-semibold mb-1">Categories</p>
              <p class="text-4xl font-bold">{{ stats.totalCategories }}</p>
            </div>
            <div class="text-5xl opacity-20">🏷️</div>
          </div>
          <p class="text-green-100 text-xs mt-4">Product categories</p>
        </div>

        <!-- Suppliers Card -->
        <div class="bg-gradient-to-br from-purple-600 to-purple-800 rounded-xl p-6 text-white shadow-lg hover:shadow-2xl transition">
          <div class="flex items-center justify-between">
            <div>
              <p class="text-purple-100 text-sm font-semibold mb-1">Suppliers</p>
              <p class="text-4xl font-bold">{{ stats.totalSuppliers }}</p>
            </div>
            <div class="text-5xl opacity-20">🏢</div>
          </div>
          <p class="text-purple-100 text-xs mt-4">Active suppliers</p>
        </div>
      </div>

      <!-- Low Stock Table -->
      <div v-if="lowStockProducts.length > 0" class="bg-gray-800 rounded-xl shadow-lg overflow-hidden border border-gray-700">
        <div class="p-6 border-b border-gray-700 flex items-center gap-3">
          <span class="text-2xl">⚠️</span>
          <h3 class="text-xl font-bold text-white">Low Stock Alert</h3>
          <span class="ml-auto bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full">{{ lowStockProducts.length }} Items</span>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-700 text-gray-300 text-sm font-semibold">
              <tr>
                <th class="px-6 py-4 text-left">Product Name</th>
                <th class="px-6 py-4 text-center">Current Stock</th>
                <th class="px-6 py-4 text-center">Threshold</th>
                <th class="px-6 py-4 text-center">Deficit</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
              <tr v-for="product in lowStockProducts" :key="product.id" class="hover:bg-gray-700 transition">
                <td class="px-6 py-4 text-gray-100 font-medium">{{ product.name }}</td>
                <td class="px-6 py-4 text-center">
                  <span class="text-red-400 font-bold">{{ product.quantity }}</span>
                </td>
                <td class="px-6 py-4 text-center text-gray-300">{{ product.low_stock_threshold }}</td>
                <td class="px-6 py-4 text-center">
                  <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-bold">
                    -{{ product.low_stock_threshold - product.quantity }}
                  </span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="bg-gray-800 rounded-xl p-12 text-center border-2 border-dashed border-gray-600">
        <p class="text-gray-400 text-lg">✅ All products have sufficient stock</p>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import axios from 'axios'

export default {
  name: 'Dashboard',
  setup() {
    const loading = ref(true)
    const stats = ref({
      totalProducts: 0,
      lowStockCount: 0,
      totalCategories: 0,
      totalSuppliers: 0
    })
    const lowStockProducts = ref([])

    const fetchData = async () => {
      try {
        const token = localStorage.getItem('token')
        const headers = { Authorization: `Bearer ${token}` }

        const [productsRes, lowStockRes] = await Promise.all([
          axios.get('/api/products', { headers }),
          axios.get('/api/products/low-stock', { headers })
        ])

        stats.value.totalProducts = productsRes.data.data.length
        stats.value.lowStockCount = lowStockRes.data.data.length
        lowStockProducts.value = lowStockRes.data.data

        const [categoriesRes, suppliersRes] = await Promise.all([
          axios.get('/api/categories', { headers }),
          axios.get('/api/suppliers', { headers })
        ])

        stats.value.totalCategories = categoriesRes.data.data.length
        stats.value.totalSuppliers = suppliersRes.data.data.length
      } catch (error) {
        console.error('Error fetching data:', error)
      } finally {
        loading.value = false
      }
    }

    onMounted(() => {
      fetchData()
    })

    return {
      loading,
      stats,
      lowStockProducts
    }
  }
}
</script>
