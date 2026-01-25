<template>
  <div id="app" class="min-h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900">
    <!-- Top Navigation -->
    <nav class="bg-gray-800 border-b border-gray-700 sticky top-0 z-40 shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex items-center gap-3">
            <div class="text-2xl">📦</div>
            <div>
              <h1 class="text-xl font-bold text-white">Inventory Manager</h1>
              <p class="text-xs text-gray-400">Professional Inventory Management</p>
            </div>
          </div>
          <div class="flex items-center gap-6">
            <span v-if="isLoggedIn" class="text-sm text-gray-300">👤 {{ userEmail }}</span>
            <button 
              v-if="isLoggedIn" 
              @click="handleLogout" 
              class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition"
            >
              Logout
            </button>
          </div>
        </div>
      </div>
    </nav>

    <div class="flex h-[calc(100vh-64px)]">
      <!-- Sidebar -->
      <aside class="w-64 bg-gray-800 border-r border-gray-700 overflow-y-auto flex flex-col" v-if="isLoggedIn">
        <div class="p-6 space-y-8 flex-1">
          <nav class="space-y-1">
            <router-link 
              to="/dashboard" 
              :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition font-medium',
                $route.path === '/dashboard' 
                  ? 'bg-blue-600 text-white' 
                  : 'text-gray-300 hover:bg-gray-700'
              ]"
            >
              📊 Dashboard
            </router-link>
            <router-link 
              to="/products" 
              :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition font-medium',
                $route.path === '/products' 
                  ? 'bg-blue-600 text-white' 
                  : 'text-gray-300 hover:bg-gray-700'
              ]"
            >
              🛍️ Products
            </router-link>
            <router-link 
              to="/categories" 
              :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition font-medium',
                $route.path === '/categories' 
                  ? 'bg-blue-600 text-white' 
                  : 'text-gray-300 hover:bg-gray-700'
              ]"
            >
              🏷️ Categories
            </router-link>
            <router-link 
              to="/suppliers" 
              :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition font-medium',
                $route.path === '/suppliers' 
                  ? 'bg-blue-600 text-white' 
                  : 'text-gray-300 hover:bg-gray-700'
              ]"
            >
              🏢 Suppliers
            </router-link>
            <router-link 
              to="/stock-movements" 
              :class="[
                'flex items-center gap-3 px-4 py-3 rounded-lg transition font-medium',
                $route.path === '/stock-movements' 
                  ? 'bg-blue-600 text-white' 
                  : 'text-gray-300 hover:bg-gray-700'
              ]"
            >
              📈 Stock Movements
            </router-link>
          </nav>
        </div>

        <!-- Profile & Help Section -->
        <div class="border-t border-gray-700 p-6 space-y-3">
          <router-link 
            to="/help"
            :class="[
              'block w-full text-center px-4 py-3 rounded-lg transition font-medium text-sm',
              $route.path === '/help'
                ? 'bg-blue-600 text-white'
                : 'bg-gray-700 text-gray-300 hover:bg-gray-600'
            ]"
          >
            ❓ Help
          </router-link>
          <router-link 
            to="/profile"
            :class="[
              'block w-full text-center px-4 py-3 rounded-lg transition font-medium text-sm',
              $route.path === '/profile'
                ? 'bg-purple-600 text-white'
                : 'bg-gray-700 text-gray-300 hover:bg-gray-600'
            ]"
          >
            👤 Profile
          </router-link>
        </div>
      </aside>

      <!-- Main Content -->
      <main class="flex-1 overflow-auto bg-gray-900">
        <router-view />
      </main>
    </div>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'

export default {
  name: 'App',
  setup() {
    const router = useRouter()
    const token = ref(localStorage.getItem('token'))
    const userEmail = ref(localStorage.getItem('userEmail'))

    const isLoggedIn = computed(() => !!token.value)

    const handleLogout = () => {
      localStorage.removeItem('token')
      localStorage.removeItem('userEmail')
      router.push('/login')
    }

    onMounted(() => {
      if (!isLoggedIn.value && router.currentRoute.value.path !== '/login') {
        router.push('/login')
      }
    })

    return {
      isLoggedIn,
      userEmail,
      handleLogout
    }
  }
}
</script>

<style scoped>
.text-primary {
  color: var(--color-primary);
}
</style>
