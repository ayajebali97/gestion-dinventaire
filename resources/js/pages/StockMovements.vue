<template>
  <div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
      <div>
        <h2 class="text-4xl font-bold text-white mb-2">📦 Stock Movements</h2>
        <p class="text-gray-400">Track inventory changes and transactions</p>
      </div>
    </div>

    <!-- Filters -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
      <input 
        v-model="searchQuery" 
        type="text" 
        placeholder="🔍 Search by product name..." 
        class="px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition"
      />
      
      <select 
        v-model="selectedMovementType" 
        class="px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-blue-500 outline-none transition"
      >
        <option value="">All Movement Types</option>
        <option value="in">📥 Stock In</option>
        <option value="out">📤 Stock Out</option>
        <option value="adjustment">⚙️ Adjustment</option>
      </select>

      <input 
        v-model="selectedDate" 
        type="date" 
        class="px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white focus:border-blue-500 outline-none transition"
      />
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
    </div>

    <!-- Statistics Cards -->
    <div v-else class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
      <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl p-6 text-white shadow-lg">
        <div class="text-3xl font-bold">{{ totalMovements }}</div>
        <div class="text-blue-200 text-sm mt-2">Total Movements</div>
      </div>
      <div class="bg-gradient-to-br from-green-600 to-green-700 rounded-xl p-6 text-white shadow-lg">
        <div class="text-3xl font-bold">{{ inMovements }}</div>
        <div class="text-green-200 text-sm mt-2">Stock In</div>
      </div>
      <div class="bg-gradient-to-br from-red-600 to-red-700 rounded-xl p-6 text-white shadow-lg">
        <div class="text-3xl font-bold">{{ outMovements }}</div>
        <div class="text-red-200 text-sm mt-2">Stock Out</div>
      </div>
      <div class="bg-gradient-to-br from-purple-600 to-purple-700 rounded-xl p-6 text-white shadow-lg">
        <div class="text-3xl font-bold">{{ adjustmentMovements }}</div>
        <div class="text-purple-200 text-sm mt-2">Adjustments</div>
      </div>
    </div>

    <!-- Stock Movements Table -->
    <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden border border-gray-700">
      <div v-if="filteredMovements.length === 0" class="p-12 text-center text-gray-400">
        <p class="text-lg">📭 No stock movements found</p>
      </div>
      <div v-else class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-700 text-gray-300 text-sm font-semibold sticky top-0">
            <tr>
              <th class="px-6 py-4 text-left">Product</th>
              <th class="px-6 py-4 text-left">Type</th>
              <th class="px-6 py-4 text-center">Quantity</th>
              <th class="px-6 py-4 text-left">Reference</th>
              <th class="px-6 py-4 text-left">Date</th>
              <th class="px-6 py-4 text-left">Notes</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-700">
            <tr v-for="movement in filteredMovements" :key="movement.id" class="hover:bg-gray-700 transition">
              <!-- Product -->
              <td class="px-6 py-4">
                <div class="font-semibold text-white">{{ movement.product?.name || 'N/A' }}</div>
                <div class="text-xs text-gray-400 mt-1">SKU: {{ movement.product?.sku || '—' }}</div>
              </td>

              <!-- Type Badge -->
              <td class="px-6 py-4">
                <span 
                  v-if="movement.type === 'in'"
                  class="inline-block px-3 py-1 rounded-full text-sm font-semibold bg-green-600 text-green-100"
                >
                  📥 Stock In
                </span>
                <span 
                  v-else-if="movement.type === 'out'"
                  class="inline-block px-3 py-1 rounded-full text-sm font-semibold bg-red-600 text-red-100"
                >
                  📤 Stock Out
                </span>
                <span 
                  v-else
                  class="inline-block px-3 py-1 rounded-full text-sm font-semibold bg-purple-600 text-purple-100"
                >
                  ⚙️ Adjustment
                </span>
              </td>

              <!-- Quantity -->
              <td class="px-6 py-4 text-center">
                <span 
                  :class="[
                    'inline-block px-3 py-1 rounded-lg font-semibold',
                    movement.type === 'in' ? 'bg-green-900 text-green-300' : 
                    movement.type === 'out' ? 'bg-red-900 text-red-300' : 
                    'bg-purple-900 text-purple-300'
                  ]"
                >
                  {{ movement.type === 'in' ? '+' : movement.type === 'out' ? '−' : '±' }}{{ movement.quantity }}
                </span>
              </td>

              <!-- Reference -->
              <td class="px-6 py-4 text-gray-300">{{ movement.reference || '—' }}</td>

              <!-- Date -->
              <td class="px-6 py-4 text-gray-300">
                <div class="text-sm">{{ formatDate(movement.created_at) }}</div>
                <div class="text-xs text-gray-400 mt-1">{{ formatTime(movement.created_at) }}</div>
              </td>

              <!-- Notes -->
              <td class="px-6 py-4 text-gray-300 max-w-xs truncate" :title="movement.notes || ''">
                {{ movement.notes || '—' }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'

export default {
  name: 'StockMovements',
  setup() {
    const loading = ref(true)
    const movements = ref([])
    const searchQuery = ref('')
    const selectedMovementType = ref('')
    const selectedDate = ref('')

    const headers = { Authorization: `Bearer ${localStorage.getItem('token')}` }

    const filteredMovements = computed(() => {
      let filtered = movements.value

      // Filter by search query
      if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase()
        filtered = filtered.filter(m => 
          m.product?.name?.toLowerCase().includes(query) || 
          m.reference?.toLowerCase().includes(query)
        )
      }

      // Filter by movement type
      if (selectedMovementType.value) {
        filtered = filtered.filter(m => m.type === selectedMovementType.value)
      }

      // Filter by date
      if (selectedDate.value) {
        filtered = filtered.filter(m => {
          const movementDate = m.created_at.split(' ')[0]
          return movementDate === selectedDate.value
        })
      }

      return filtered
    })

    const totalMovements = computed(() => movements.value.length)
    const inMovements = computed(() => movements.value.filter(m => m.type === 'in').length)
    const outMovements = computed(() => movements.value.filter(m => m.type === 'out').length)
    const adjustmentMovements = computed(() => movements.value.filter(m => m.type === 'adjustment').length)

    const fetchMovements = async () => {
      try {
        const response = await axios.get('/api/stock-movements', { headers })
        movements.value = response.data.data
      } catch (error) {
        console.error('Error fetching stock movements:', error)
      } finally {
        loading.value = false
      }
    }

    const formatDate = (dateString) => {
      return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      })
    }

    const formatTime = (dateString) => {
      return new Date(dateString).toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit'
      })
    }

    onMounted(() => {
      fetchMovements()
    })

    return {
      loading,
      movements,
      filteredMovements,
      searchQuery,
      selectedMovementType,
      selectedDate,
      totalMovements,
      inMovements,
      outMovements,
      adjustmentMovements,
      formatDate,
      formatTime
    }
  }
}
</script>
