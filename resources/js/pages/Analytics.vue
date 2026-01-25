<template>
  <div class="p-8">
    <!-- Header -->
    <div class="mb-8">
      <h2 class="text-4xl font-bold text-white mb-2">📈 Analytics & Reports</h2>
      <p class="text-gray-400">View detailed inventory analytics and reports</p>
    </div>

    <!-- Date Range Filter -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
      <div>
        <label class="block text-sm font-semibold text-gray-300 mb-2">Start Date</label>
        <input 
          v-model="filters.startDate" 
          type="date" 
          class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-blue-500 outline-none transition"
        />
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-300 mb-2">End Date</label>
        <input 
          v-model="filters.endDate" 
          type="date" 
          class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-blue-500 outline-none transition"
        />
      </div>
      <div class="flex items-end gap-3">
        <button 
          @click="applyFilters"
          class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:shadow-lg text-white px-6 py-2 rounded-lg font-semibold transition transform hover:scale-105 active:scale-95"
        >
          🔍 Apply Filters
        </button>
      </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
      <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl p-6 text-white shadow-lg">
        <div class="text-3xl font-bold">{{ analytics.totalValue }}</div>
        <div class="text-blue-200 text-sm mt-2">Total Inventory Value</div>
      </div>
      <div class="bg-gradient-to-br from-green-600 to-green-700 rounded-xl p-6 text-white shadow-lg">
        <div class="text-3xl font-bold">{{ analytics.totalQuantity }}</div>
        <div class="text-green-200 text-sm mt-2">Total Items in Stock</div>
      </div>
      <div class="bg-gradient-to-br from-red-600 to-red-700 rounded-xl p-6 text-white shadow-lg">
        <div class="text-3xl font-bold">{{ analytics.lowStockItems }}</div>
        <div class="text-red-200 text-sm mt-2">Low Stock Warnings</div>
      </div>
      <div class="bg-gradient-to-br from-purple-600 to-purple-700 rounded-xl p-6 text-white shadow-lg">
        <div class="text-3xl font-bold">{{ analytics.topCategory }}</div>
        <div class="text-purple-200 text-sm mt-2">Most Stocked Category</div>
      </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
      <!-- Product Distribution -->
      <div class="bg-gray-800 rounded-xl p-6 border border-gray-700">
        <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
          <span>📊</span> Products by Category
        </h3>
        <div class="space-y-3">
          <div v-for="(count, category) in categoryDistribution" :key="category" class="flex items-center gap-4">
            <div class="w-32 text-gray-300 text-sm truncate">{{ category }}</div>
            <div class="flex-1 bg-gray-700 rounded-full h-8 overflow-hidden">
              <div 
                :style="{ width: (count.percent) + '%' }"
                class="h-full bg-gradient-to-r from-blue-600 to-blue-400 flex items-center justify-end pr-2"
              >
                <span class="text-xs font-semibold text-white">{{ count.count }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Stock Status -->
      <div class="bg-gray-800 rounded-xl p-6 border border-gray-700">
        <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
          <span>📦</span> Stock Status Overview
        </h3>
        <div class="space-y-4">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <div class="w-4 h-4 rounded-full bg-green-500"></div>
              <span class="text-gray-300">In Stock</span>
            </div>
            <span class="font-bold text-green-400">{{ stockStatus.inStock }}</span>
          </div>
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <div class="w-4 h-4 rounded-full bg-yellow-500"></div>
              <span class="text-gray-300">Low Stock</span>
            </div>
            <span class="font-bold text-yellow-400">{{ stockStatus.lowStock }}</span>
          </div>
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
              <div class="w-4 h-4 rounded-full bg-red-500"></div>
              <span class="text-gray-300">Out of Stock</span>
            </div>
            <span class="font-bold text-red-400">{{ stockStatus.outOfStock }}</span>
          </div>
        </div>

        <div class="mt-6 p-4 bg-gray-700 rounded-lg">
          <div class="text-sm text-gray-300 mb-3">Overall Stock Health</div>
          <div class="w-full bg-gray-600 rounded-full h-3 overflow-hidden">
            <div class="h-full w-3/4 bg-gradient-to-r from-green-600 to-blue-600"></div>
          </div>
          <div class="text-xs text-gray-400 mt-2">75% of products have adequate stock</div>
        </div>
      </div>
    </div>

    <!-- Top Products -->
    <div class="bg-gray-800 rounded-xl p-6 border border-gray-700 mb-8">
      <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
        <span>🏆</span> Top 10 Products by Value
      </h3>
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-700 text-gray-300 text-sm font-semibold">
            <tr>
              <th class="px-6 py-3 text-left">Product Name</th>
              <th class="px-6 py-3 text-center">Quantity</th>
              <th class="px-6 py-3 text-right">Unit Price</th>
              <th class="px-6 py-3 text-right">Total Value</th>
              <th class="px-6 py-3 text-center">% of Total</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-700">
            <tr v-for="(product, index) in topProducts" :key="index" class="hover:bg-gray-700 transition">
              <td class="px-6 py-3 text-gray-100 font-medium">{{ product.name }}</td>
              <td class="px-6 py-3 text-center text-gray-300">{{ product.quantity }}</td>
              <td class="px-6 py-3 text-right text-gray-300">${{ product.price.toFixed(2) }}</td>
              <td class="px-6 py-3 text-right font-bold text-green-400">${{ product.total.toFixed(2) }}</td>
              <td class="px-6 py-3 text-center">
                <span class="px-2 py-1 bg-blue-900 text-blue-100 rounded text-xs font-semibold">
                  {{ product.percentage }}%
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Export Options -->
    <div class="bg-gray-800 rounded-xl p-6 border border-gray-700">
      <h3 class="text-xl font-bold text-white mb-6 flex items-center gap-2">
        <span>📥</span> Export Reports
      </h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <button class="p-4 bg-gray-700 hover:bg-gray-600 rounded-lg transition text-left">
          <div class="text-2xl mb-2">📊</div>
          <div class="font-semibold text-white mb-1">Export to PDF</div>
          <div class="text-xs text-gray-400">Generate PDF report</div>
        </button>
        <button class="p-4 bg-gray-700 hover:bg-gray-600 rounded-lg transition text-left">
          <div class="text-2xl mb-2">📈</div>
          <div class="font-semibold text-white mb-1">Export to Excel</div>
          <div class="text-xs text-gray-400">Download Excel spreadsheet</div>
        </button>
        <button class="p-4 bg-gray-700 hover:bg-gray-600 rounded-lg transition text-left">
          <div class="text-2xl mb-2">📋</div>
          <div class="font-semibold text-white mb-1">Export to CSV</div>
          <div class="text-xs text-gray-400">Download CSV file</div>
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed } from 'vue'

export default {
  name: 'Analytics',
  setup() {
    const filters = ref({
      startDate: '',
      endDate: ''
    })

    const analytics = ref({
      totalValue: '$124,560.00',
      totalQuantity: '2,847',
      lowStockItems: '12',
      topCategory: 'Electronics'
    })

    const categoryDistribution = ref({
      'Electronics': { count: 156, percent: 45 },
      'Furniture': { count: 98, percent: 28 },
      'Clothing': { count: 67, percent: 19 },
      'Books': { count: 23, percent: 8 }
    })

    const stockStatus = ref({
      inStock: '298',
      lowStock: '45',
      outOfStock: '8'
    })

    const topProducts = [
      { name: 'Laptop Pro 15', quantity: 45, price: 999.99, total: 44999.55, percentage: 18 },
      { name: 'Wireless Headphones', quantity: 234, price: 129.99, total: 30437.66, percentage: 12 },
      { name: 'USB-C Cable', quantity: 1200, price: 9.99, total: 11988, percentage: 5 },
      { name: 'Monitor 27"', quantity: 67, price: 349.99, total: 23449.33, percentage: 9 },
      { name: 'Mechanical Keyboard', quantity: 156, price: 159.99, total: 24958.44, percentage: 10 },
      { name: 'External SSD 1TB', quantity: 89, price: 129.99, total: 11569.11, percentage: 5 },
      { name: 'Webcam 4K', quality: 123, price: 89.99, total: 11058.77, percentage: 4 },
      { name: 'Mouse Pad XL', quantity: 445, price: 24.99, total: 11130.55, percentage: 4 },
      { name: 'Phone Stand', quantity: 678, price: 19.99, total: 13553.22, percentage: 5 },
      { name: 'Cable Organizer', quantity: 890, price: 14.99, total: 13341.10, percentage: 5 }
    ]

    const applyFilters = () => {
      console.log('Applying filters:', filters.value)
    }

    return {
      filters,
      analytics,
      categoryDistribution,
      stockStatus,
      topProducts,
      applyFilters
    }
  }
}
</script>
