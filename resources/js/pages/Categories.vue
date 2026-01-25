<template>
  <div class="p-8">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
      <div>
        <h2 class="text-4xl font-bold text-white mb-2">🏷️ Categories</h2>
        <p class="text-gray-400">Organize your products by category</p>
      </div>
      <button 
        @click="openModal()" 
        class="bg-gradient-to-r from-green-600 to-green-700 hover:shadow-lg text-white px-6 py-3 rounded-lg font-semibold transition transform hover:scale-105 active:scale-95 flex items-center gap-2"
      >
        ➕ Add Category
      </button>
    </div>

    <!-- Search -->
    <div class="mb-6">
      <input 
        v-model="searchQuery" 
        type="text" 
        placeholder="🔍 Search categories..." 
        class="w-full px-4 py-3 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-500 focus:border-green-500 focus:ring-2 focus:ring-green-500 outline-none transition"
      />
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-500"></div>
    </div>

    <!-- Categories Grid -->
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <div v-for="category in filteredCategories" :key="category.id" class="bg-gray-800 rounded-xl p-6 border border-gray-700 hover:border-green-500 hover:shadow-lg transition">
        <div class="flex justify-between items-start mb-4">
          <div>
            <h3 class="font-bold text-xl text-white">{{ category.name }}</h3>
            <p class="text-gray-400 text-sm mt-1">{{ category.description || 'No description' }}</p>
          </div>
          <span class="text-3xl">🏷️</span>
        </div>
        <div class="border-t border-gray-700 pt-4 mb-4">
          <p class="text-gray-400 text-sm">📦 <strong class="text-white">{{ category.products_count || 0 }}</strong> Products</p>
        </div>
        <div class="flex gap-2">
          <button 
            @click="editCategory(category)" 
            class="flex-1 text-green-400 hover:text-green-300 font-medium transition bg-gray-700 hover:bg-gray-600 py-2 rounded-lg"
          >
            ✏️ Edit
          </button>
          <button 
            @click="confirmDelete(category)" 
            class="flex-1 text-red-400 hover:text-red-300 font-medium transition bg-gray-700 hover:bg-gray-600 py-2 rounded-lg"
          >
            🗑️ Delete
          </button>
        </div>
      </div>

      <!-- Empty State -->
      <div v-if="filteredCategories.length === 0" class="col-span-full text-center py-12 text-gray-400">
        <p class="text-lg">📭 No categories found</p>
      </div>
    </div>

    <!-- Modal -->
    <div v-if="showModal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4">
      <div class="bg-gray-800 rounded-2xl p-8 max-w-md w-full border border-gray-700 shadow-2xl">
        <h3 class="text-2xl font-bold text-white mb-6">{{ editingId ? '✏️ Edit Category' : '➕ Add Category' }}</h3>
        
        <form @submit.prevent="saveCategory" class="space-y-5">
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Category Name *</label>
            <input 
              v-model="form.name" 
              type="text"
              placeholder="Enter category name" 
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-green-500 outline-none transition" 
              required 
            />
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Description</label>
            <textarea 
              v-model="form.description" 
              placeholder="Enter description" 
              rows="4"
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-green-500 outline-none transition resize-none"
            ></textarea>
          </div>

          <div class="flex gap-3 pt-4">
            <button 
              type="submit"
              :disabled="loading"
              class="flex-1 bg-gradient-to-r from-green-600 to-green-700 hover:shadow-lg text-white py-2 rounded-lg font-semibold disabled:opacity-50 transition transform hover:scale-105 active:scale-95"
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
        <h3 class="text-2xl font-bold text-white mb-4">🗑️ Delete Category?</h3>
        <p class="text-gray-300 mb-6">Are you sure you want to delete <strong>{{ categoryToDelete?.name }}</strong>? This action cannot be undone.</p>
        
        <div class="flex gap-3">
          <button 
            @click="deleteCategory(categoryToDelete.id)" 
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
  name: 'Categories',
  setup() {
    const loading = ref(true)
    const categories = ref([])
    const searchQuery = ref('')
    const showModal = ref(false)
    const showDeleteConfirm = ref(false)
    const editingId = ref(null)
    const categoryToDelete = ref(null)
    const successMessage = ref('')
    const form = ref({
      name: '',
      description: ''
    })

    const headers = { Authorization: `Bearer ${localStorage.getItem('token')}` }

    const filteredCategories = computed(() => {
      if (!searchQuery.value) return categories.value
      const query = searchQuery.value.toLowerCase()
      return categories.value.filter(c => c.name.toLowerCase().includes(query))
    })

    const fetchCategories = async () => {
      try {
        const response = await axios.get('/api/categories', { headers })
        categories.value = response.data.data
      } catch (error) {
        console.error('Error fetching categories:', error)
      } finally {
        loading.value = false
      }
    }

    const saveCategory = async () => {
      loading.value = true
      try {
        if (editingId.value) {
          await axios.put(`/api/categories/${editingId.value}`, form.value, { headers })
          successMessage.value = 'Category updated successfully!'
        } else {
          await axios.post('/api/categories', form.value, { headers })
          successMessage.value = 'Category created successfully!'
        }
        closeModal()
        fetchCategories()
        setTimeout(() => successMessage.value = '', 3000)
      } catch (error) {
        console.error('Error saving category:', error)
      } finally {
        loading.value = false
      }
    }

    const editCategory = (category) => {
      editingId.value = category.id
      form.value = { ...category }
      showModal.value = true
    }

    const confirmDelete = (category) => {
      categoryToDelete.value = category
      showDeleteConfirm.value = true
    }

    const deleteCategory = async (id) => {
      try {
        await axios.delete(`/api/categories/${id}`, { headers })
        successMessage.value = 'Category deleted successfully!'
        fetchCategories()
        showDeleteConfirm.value = false
        setTimeout(() => successMessage.value = '', 3000)
      } catch (error) {
        console.error('Error deleting category:', error)
      }
    }

    const openModal = () => {
      editingId.value = null
      form.value = { name: '', description: '' }
      showModal.value = true
    }

    const closeModal = () => {
      showModal.value = false
      editingId.value = null
      form.value = { name: '', description: '' }
    }

    onMounted(() => {
      fetchCategories()
    })

    return {
      loading,
      categories,
      searchQuery,
      filteredCategories,
      showModal,
      showDeleteConfirm,
      editingId,
      categoryToDelete,
      successMessage,
      form,
      saveCategory,
      editCategory,
      confirmDelete,
      deleteCategory,
      openModal,
      closeModal
    }
  }
}
</script>
