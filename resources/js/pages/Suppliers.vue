<template>
  <div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
      <div>
        <h2 class="text-4xl font-bold text-white mb-2">🏢 Suppliers</h2>
        <p class="text-gray-400">Manage your business partners</p>
      </div>
      <button 
        @click="openModal()" 
        class="bg-gradient-to-r from-purple-600 to-purple-700 hover:shadow-lg text-white px-6 py-3 rounded-lg font-semibold transition transform hover:scale-105 active:scale-95 flex items-center gap-2"
      >
        ➕ Add Supplier
      </button>
    </div>

    <!-- Search -->
    <div class="mb-6">
      <input 
        v-model="searchQuery" 
        type="text" 
        placeholder="🔍 Search suppliers by name or email..." 
        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-purple-500 focus:ring-2 focus:ring-purple-500 outline-none transition"
      />
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-500"></div>
    </div>

    <!-- Suppliers Table -->
    <div v-else class="bg-gray-800 rounded-xl shadow-lg overflow-hidden border border-gray-700">
      <div v-if="filteredSuppliers.length === 0" class="p-12 text-center text-gray-400">
        <p class="text-lg">📭 No suppliers found</p>
      </div>
      <div v-else class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-700 text-gray-300 text-sm font-semibold sticky top-0">
            <tr>
              <th class="px-6 py-4 text-left">Supplier Name</th>
              <th class="px-6 py-4 text-left">Email</th>
              <th class="px-6 py-4 text-left">Phone</th>
              <th class="px-6 py-4 text-left">Address</th>
              <th class="px-6 py-4 text-center">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-700">
            <tr v-for="supplier in filteredSuppliers" :key="supplier.id" class="hover:bg-gray-700 transition">
              <td class="px-6 py-4">
                <div class="font-semibold text-white">{{ supplier.name }}</div>
                <div class="text-xs text-gray-400 mt-1">🏷️ Supplier ID: {{ supplier.id }}</div>
              </td>
              <td class="px-6 py-4 text-gray-300">
                <a :href="`mailto:${supplier.email}`" class="text-purple-400 hover:text-purple-300 transition">
                  {{ supplier.email }}
                </a>
              </td>
              <td class="px-6 py-4 text-gray-300">{{ supplier.phone || '—' }}</td>
              <td class="px-6 py-4 text-gray-300 text-sm max-w-xs truncate" :title="supplier.address">{{ supplier.address || '—' }}</td>
              <td class="px-6 py-4 text-center flex gap-2 justify-center">
                <button 
                  @click="editSupplier(supplier)" 
                  class="text-purple-400 hover:text-purple-300 font-medium transition"
                >
                  ✏️ Edit
                </button>
                <button 
                  @click="confirmDelete(supplier)" 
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
        <h3 class="text-2xl font-bold text-white mb-6">{{ editingId ? '✏️ Edit Supplier' : '➕ Add Supplier' }}</h3>
        
        <form @submit.prevent="saveSupplier" class="space-y-5">
          <!-- Name -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Supplier Name *</label>
            <input 
              v-model="form.name" 
              type="text"
              placeholder="Enter supplier name" 
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-purple-500 outline-none transition" 
              required 
            />
          </div>

          <!-- Email -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Email *</label>
            <input 
              v-model="form.email" 
              type="email"
              placeholder="supplier@example.com" 
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-purple-500 outline-none transition" 
              required 
            />
          </div>

          <!-- Phone -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Phone</label>
            <input 
              v-model="form.phone" 
              type="tel"
              placeholder="Enter phone number" 
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-purple-500 outline-none transition" 
            />
          </div>

          <!-- Address -->
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Address</label>
            <textarea 
              v-model="form.address" 
              placeholder="Enter supplier address" 
              rows="3"
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-purple-500 outline-none transition resize-none"
            ></textarea>
          </div>

          <!-- Buttons -->
          <div class="flex gap-3 pt-4">
            <button 
              type="submit"
              :disabled="loading"
              class="flex-1 bg-gradient-to-r from-purple-600 to-purple-700 hover:shadow-lg text-white py-2 rounded-lg font-semibold disabled:opacity-50 transition transform hover:scale-105 active:scale-95"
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
        <h3 class="text-2xl font-bold text-white mb-4">🗑️ Delete Supplier?</h3>
        <p class="text-gray-300 mb-6">Are you sure you want to delete <strong>{{ supplierToDelete?.name }}</strong>? This action cannot be undone.</p>
        
        <div class="flex gap-3">
          <button 
            @click="deleteSupplier(supplierToDelete.id)" 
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
  name: 'Suppliers',
  setup() {
    const loading = ref(true)
    const suppliers = ref([])
    const searchQuery = ref('')
    const showModal = ref(false)
    const showDeleteConfirm = ref(false)
    const editingId = ref(null)
    const supplierToDelete = ref(null)
    const successMessage = ref('')
    const form = ref({
      name: '',
      email: '',
      phone: '',
      address: ''
    })

    const headers = { Authorization: `Bearer ${localStorage.getItem('token')}` }

    const filteredSuppliers = computed(() => {
      if (!searchQuery.value) return suppliers.value
      const query = searchQuery.value.toLowerCase()
      return suppliers.value.filter(s => 
        s.name.toLowerCase().includes(query) || 
        s.email.toLowerCase().includes(query)
      )
    })

    const fetchSuppliers = async () => {
      try {
        const response = await axios.get('/api/suppliers', { headers })
        suppliers.value = response.data.data
      } catch (error) {
        console.error('Error fetching suppliers:', error)
      } finally {
        loading.value = false
      }
    }

    const saveSupplier = async () => {
      loading.value = true
      try {
        if (editingId.value) {
          await axios.put(`/api/suppliers/${editingId.value}`, form.value, { headers })
          successMessage.value = 'Supplier updated successfully!'
        } else {
          await axios.post('/api/suppliers', form.value, { headers })
          successMessage.value = 'Supplier created successfully!'
        }
        closeModal()
        fetchSuppliers()
        setTimeout(() => successMessage.value = '', 3000)
      } catch (error) {
        console.error('Error saving supplier:', error)
      } finally {
        loading.value = false
      }
    }

    const editSupplier = (supplier) => {
      editingId.value = supplier.id
      form.value = { ...supplier }
      showModal.value = true
    }

    const confirmDelete = (supplier) => {
      supplierToDelete.value = supplier
      showDeleteConfirm.value = true
    }

    const deleteSupplier = async (id) => {
      try {
        await axios.delete(`/api/suppliers/${id}`, { headers })
        successMessage.value = 'Supplier deleted successfully!'
        fetchSuppliers()
        showDeleteConfirm.value = false
        setTimeout(() => successMessage.value = '', 3000)
      } catch (error) {
        console.error('Error deleting supplier:', error)
      }
    }

    const openModal = () => {
      editingId.value = null
      form.value = { name: '', email: '', phone: '', address: '' }
      showModal.value = true
    }

    const closeModal = () => {
      showModal.value = false
      editingId.value = null
      form.value = { name: '', email: '', phone: '', address: '' }
    }

    onMounted(() => {
      fetchSuppliers()
    })

    return {
      loading,
      suppliers,
      searchQuery,
      filteredSuppliers,
      showModal,
      showDeleteConfirm,
      editingId,
      supplierToDelete,
      successMessage,
      form,
      saveSupplier,
      editSupplier,
      confirmDelete,
      deleteSupplier,
      openModal,
      closeModal
    }
  }
}
</script>
