<template>
  <div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
      <div>
        <h2 class="text-4xl font-bold text-white mb-2">🛍️ Products</h2>
        <p class="text-gray-400">Manage your product inventory</p>
      </div>
      <button 
        @click="openModal()" 
        class="bg-gradient-to-r from-blue-600 to-blue-700 hover:shadow-lg text-white px-6 py-3 rounded-lg font-semibold transition transform hover:scale-105 active:scale-95 flex items-center gap-2"
      >
        ➕ Add Product
      </button>
    </div>

    <!-- Search & Filter -->
    <div class="mb-6 flex gap-4">
      <div class="flex-1">
        <input 
          v-model="searchQuery" 
          type="text" 
          placeholder="🔍 Search products by name or SKU..." 
          class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 outline-none transition"
        />
      </div>
      <button 
        @click="searchQuery = ''"
        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 text-white rounded-lg font-medium transition"
      >
        🔄 Reset
      </button>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
    </div>

    <!-- Products Table -->
    <div v-else class="bg-gray-800 rounded-xl shadow-lg overflow-hidden border border-gray-700">
      <div v-if="filteredProducts.length === 0" class="p-12 text-center text-gray-400">
        <p class="text-lg">📭 No products found</p>
      </div>
      <div v-else class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-700 text-gray-300 text-sm font-semibold sticky top-0">
            <tr>
              <th class="px-6 py-4 text-left">Product Name</th>
              <th class="px-6 py-4 text-left">SKU</th>
              <th class="px-6 py-4 text-left">Category</th>
              <th class="px-6 py-4 text-center">Stock</th>
              <th class="px-6 py-4 text-right">Price</th>
              <th class="px-6 py-4 text-center">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-700">
            <tr v-for="product in filteredProducts" :key="product.id" class="hover:bg-gray-700 transition">
              <td class="px-6 py-4 text-white font-medium">{{ product.name }}</td>
              <td class="px-6 py-4 text-gray-400 font-mono text-sm">{{ product.sku }}</td>
              <td class="px-6 py-4 text-gray-300">{{ product.category?.name || '—' }}</td>
              <td class="px-6 py-4 text-center">
                <span 
                  :class="product.quantity < product.low_stock_threshold 
                    ? 'bg-red-900 text-red-200' 
                    : 'bg-green-900 text-green-200'"
                  class="px-3 py-1 rounded-full text-xs font-bold"
                >
                  {{ product.quantity }}
                </span>
              </td>
              <td class="px-6 py-4 text-right text-white font-semibold">${{ parseFloat(product.price).toFixed(2) }}</td>
              <td class="px-6 py-4 text-center flex gap-2 justify-center">
                <button 
                  @click="editProduct(product)" 
                  class="text-blue-400 hover:text-blue-300 font-medium transition"
                >
                  ✏️ Edit
                </button>
                <button 
                  @click="confirmDelete(product)" 
                  class="text-red-400 hover:text-red-300 font-medium transition"
                >
                  🗑️ Delete
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4">
      <div class="bg-gray-800 rounded-2xl p-8 max-w-md w-full border border-gray-700 shadow-2xl">
        <h3 class="text-2xl font-bold text-white mb-6">{{ editingId ? '✏️ Edit Product' : '➕ Add Product' }}</h3>
        
        <form @submit.prevent="saveProduct" class="space-y-5">
          <!-- Name -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Product Name *</label>
            <input 
              v-model="form.name" 
              type="text"
              placeholder="Enter product name" 
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-blue-500 outline-none transition" 
              required 
            />
          </div>

          <!-- SKU -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">SKU *</label>
            <input 
              v-model="form.sku" 
              type="text"
              placeholder="e.g., PRD-001" 
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-blue-500 outline-none transition" 
              required 
            />
          </div>

          <!-- Price -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Price ($) *</label>
            <input 
              v-model.number="form.price" 
              type="number" 
              step="0.01"
              placeholder="0.00" 
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-blue-500 outline-none transition" 
              required 
            />
          </div>

          <!-- Quantity -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Quantity *</label>
            <input 
              v-model.number="form.quantity" 
              type="number" 
              placeholder="0" 
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-blue-500 outline-none transition" 
              required 
            />
          </div>

          <!-- Buttons -->
          <div class="flex gap-3 pt-4">
            <button 
              type="submit"
              :disabled="loading"
              class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 hover:shadow-lg text-white py-2 rounded-lg font-semibold disabled:opacity-50 transition transform hover:scale-105 active:scale-95"
            >
              {{ loading ? '⏳ Saving...' : '💾 Save' }}
            </button>
            <button 
              type="button" 
              @click="closeModal" 
              class="flex-1 bg-gray-700 hover:bg-gray-600 text-white py-2 rounded-lg font-semibold transition"
            >
              ❌ Cancel
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteConfirm" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4">
      <div class="bg-gray-800 rounded-2xl p-8 max-w-sm w-full border border-gray-700 shadow-2xl">
        <h3 class="text-2xl font-bold text-white mb-4">🗑️ Delete Product?</h3>
        <p class="text-gray-300 mb-6">Are you sure you want to delete <strong>{{ productToDelete?.name }}</strong>? This action cannot be undone.</p>
        
        <div class="flex gap-3">
          <button 
            @click="deleteProduct(productToDelete.id)" 
            class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg font-semibold transition"
          >
            Yes, Delete
          </button>
          <button 
            @click="showDeleteConfirm = false" 
            class="flex-1 bg-gray-700 hover:bg-gray-600 text-white py-2 rounded-lg font-semibold transition"
          >
            Cancel
          </button>
        </div>
      </div>
    </div>

    <!-- Success Alert -->
    <div v-if="successMessage" class="fixed top-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg animate-pulse">
      ✅ {{ successMessage }}
    </div>
  </div>
</template>

<script>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'

export default {
  name: 'Products',
  setup() {
    const loading = ref(true)
    const products = ref([])
    const searchQuery = ref('')
    const showModal = ref(false)
    const showDeleteConfirm = ref(false)
    const editingId = ref(null)
    const productToDelete = ref(null)
    const successMessage = ref('')
    const form = ref({
      name: '',
      sku: '',
      price: 0,
      quantity: 0,
      category_id: 1
    })

    const headers = { Authorization: `Bearer ${localStorage.getItem('token')}` }

    const filteredProducts = computed(() => {
      if (!searchQuery.value) return products.value
      const query = searchQuery.value.toLowerCase()
      return products.value.filter(p => 
        p.name.toLowerCase().includes(query) || 
        p.sku.toLowerCase().includes(query)
      )
    })

    const fetchProducts = async () => {
      try {
        const response = await axios.get('/api/products', { headers })
        products.value = response.data.data
      } catch (error) {
        console.error('Error fetching products:', error)
      } finally {
        loading.value = false
      }
    }

    const saveProduct = async () => {
      loading.value = true
      try {
        if (editingId.value) {
          await axios.put(`/api/products/${editingId.value}`, form.value, { headers })
          successMessage.value = 'Product updated successfully!'
        } else {
          await axios.post('/api/products', form.value, { headers })
          successMessage.value = 'Product created successfully!'
        }
        closeModal()
        fetchProducts()
        setTimeout(() => successMessage.value = '', 3000)
      } catch (error) {
        console.error('Error saving product:', error)
      } finally {
        loading.value = false
      }
    }

    const editProduct = (product) => {
      editingId.value = product.id
      form.value = { ...product }
      showModal.value = true
    }

    const confirmDelete = (product) => {
      productToDelete.value = product
      showDeleteConfirm.value = true
    }

    const deleteProduct = async (id) => {
      try {
        await axios.delete(`/api/products/${id}`, { headers })
        successMessage.value = 'Product deleted successfully!'
        fetchProducts()
        showDeleteConfirm.value = false
        setTimeout(() => successMessage.value = '', 3000)
      } catch (error) {
        console.error('Error deleting product:', error)
      }
    }

    const openModal = () => {
      editingId.value = null
      form.value = { name: '', sku: '', price: 0, quantity: 0, category_id: 1 }
      showModal.value = true
    }

    const closeModal = () => {
      showModal.value = false
      editingId.value = null
      form.value = { name: '', sku: '', price: 0, quantity: 0, category_id: 1 }
    }

    onMounted(() => {
      fetchProducts()
    })

    return {
      loading,
      products,
      searchQuery,
      filteredProducts,
      showModal,
      showDeleteConfirm,
      editingId,
      productToDelete,
      successMessage,
      form,
      saveProduct,
      editProduct,
      confirmDelete,
      deleteProduct,
      openModal,
      closeModal
    }
  }
}
</script>
