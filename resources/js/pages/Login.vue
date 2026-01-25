<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-600 via-blue-500 to-purple-600 flex items-center justify-center p-4">
    <div class="w-full max-w-md">
      <!-- Card -->
      <div class="bg-white rounded-2xl shadow-2xl p-8">
        <!-- Header -->
        <div class="text-center mb-8">
          <div class="text-5xl mb-4">📦</div>
          <h1 class="text-3xl font-bold text-gray-900 mb-2">Inventory Manager</h1>
          <p class="text-gray-600">Professional Inventory Management System</p>
        </div>

        <!-- Form -->
        <form @submit.prevent="handleLogin" class="space-y-5">
          <!-- Email Input -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">📧 Email</label>
            <input 
              v-model="email" 
              type="email" 
              class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
              placeholder="admin@inventory.com"
              required
            />
          </div>

          <!-- Password Input -->
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">🔐 Password</label>
            <input 
              v-model="password" 
              type="password" 
              class="w-full px-4 py-3 border-2 border-gray-200 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition"
              placeholder="Enter your password"
              required
            />
          </div>

          <!-- Remember Me -->
          <div class="flex items-center">
            <input type="checkbox" id="remember" class="w-4 h-4 text-blue-600 rounded cursor-pointer" />
            <label for="remember" class="ml-2 text-sm text-gray-600 cursor-pointer">Remember me</label>
          </div>

          <!-- Submit Button -->
          <button 
            type="submit"
            :disabled="loading"
            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg hover:shadow-lg disabled:opacity-50 disabled:cursor-not-allowed font-semibold transition transform hover:scale-105 active:scale-95"
          >
            <span v-if="loading">⏳ Logging in...</span>
            <span v-else>🔓 Login</span>
          </button>
        </form>

        <!-- Error Alert -->
        <div v-if="error" class="mt-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-lg">
          <p class="text-red-700 font-semibold">❌ Error</p>
          <p class="text-red-600 text-sm mt-1">{{ error }}</p>
        </div>

        <!-- Demo Credentials -->
        <div class="mt-8 p-4 bg-blue-50 rounded-lg border border-blue-200">
          <p class="text-xs font-semibold text-blue-900 mb-2">📋 Demo Credentials:</p>
          <p class="text-xs text-blue-700">Email: <code class="font-mono bg-white px-2 py-1 rounded">admin@inventory.com</code></p>
          <p class="text-xs text-blue-700">Password: <code class="font-mono bg-white px-2 py-1 rounded">password</code></p>
        </div>
      </div>

      <!-- Footer -->
      <p class="text-center text-white text-sm mt-8">
        Inventory Management System &copy; 2026
      </p>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

export default {
  name: 'Login',
  setup() {
    const router = useRouter()
    const email = ref('admin@inventory.com')
    const password = ref('password')
    const loading = ref(false)
    const error = ref('')

    const handleLogin = async () => {
      loading.value = true
      error.value = ''

      try {
        const response = await axios.post('/api/auth/login', {
          email: email.value,
          password: password.value
        })

        const { token } = response.data
        localStorage.setItem('token', token)
        localStorage.setItem('userEmail', email.value)
        
        router.push('/dashboard')
      } catch (err) {
        error.value = err.response?.data?.message || 'Invalid credentials. Please try again.'
      } finally {
        loading.value = false
      }
    }

    return {
      email,
      password,
      loading,
      error,
      handleLogin
    }
  }
}
</script>
