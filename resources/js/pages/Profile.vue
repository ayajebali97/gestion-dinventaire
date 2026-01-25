<template>
  <div class="p-8">
    <!-- Header -->
    <div class="mb-8">
      <h2 class="text-4xl font-bold text-white mb-2">👤 Profile Settings</h2>
      <p class="text-gray-400">Manage your account and preferences</p>
    </div>

    <!-- Profile Card -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
      <!-- Sidebar -->
      <div class="lg:col-span-1">
        <div class="bg-gray-800 rounded-xl p-6 border border-gray-700 text-center">
          <div class="w-24 h-24 bg-gradient-to-br from-blue-600 to-purple-600 rounded-full mx-auto mb-4 flex items-center justify-center">
            <span class="text-5xl">👤</span>
          </div>
          <h3 class="text-xl font-bold text-white mb-2">{{ userEmail }}</h3>
          <p class="text-gray-400 text-sm mb-6">Administrator Account</p>
          
          <button 
            @click="copyEmail"
            class="w-full bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition mb-3"
          >
            {{ copyingEmail ? '✅ Copied!' : '📋 Copy Email' }}
          </button>

          <div class="border-t border-gray-700 pt-4 mt-4">
            <p class="text-xs text-gray-500 mb-3">Member Since</p>
            <p class="text-lg font-semibold text-gray-300">{{ memberSince }}</p>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="lg:col-span-2">
        <!-- Account Information -->
        <div class="bg-gray-800 rounded-xl p-6 border border-gray-700 mb-6">
          <h3 class="text-2xl font-bold text-white mb-6 flex items-center gap-2">
            <span>🔐</span> Account Information
          </h3>

          <div class="space-y-4">
            <div>
              <label class="block text-sm font-semibold text-gray-300 mb-2">Email Address</label>
              <input 
                type="email" 
                :value="userEmail"
                disabled
                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-gray-400 cursor-not-allowed" 
              />
              <p class="text-xs text-gray-400 mt-1">Your email cannot be changed</p>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-300 mb-2">Account Type</label>
              <input 
                type="text" 
                value="Administrator"
                disabled
                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-gray-400 cursor-not-allowed" 
              />
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-300 mb-2">Last Login</label>
              <input 
                type="text" 
                :value="lastLogin"
                disabled
                class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-gray-400 cursor-not-allowed" 
              />
            </div>
          </div>
        </div>

        <!-- Security Settings -->
        <div class="bg-gray-800 rounded-xl p-6 border border-gray-700 mb-6">
          <h3 class="text-2xl font-bold text-white mb-6 flex items-center gap-2">
            <span>🛡️</span> Security
          </h3>

          <div class="space-y-4">
            <div class="p-4 bg-gray-700 rounded-lg border border-gray-600">
              <div class="flex items-start justify-between">
                <div>
                  <p class="font-semibold text-white mb-1">🔑 Change Password</p>
                  <p class="text-gray-400 text-sm">Update your password regularly for better security</p>
                </div>
                <button 
                  @click="showPasswordModal = true"
                  class="text-blue-400 hover:text-blue-300 font-semibold transition whitespace-nowrap ml-4"
                >
                  Change
                </button>
              </div>
            </div>

            <div class="p-4 bg-gray-700 rounded-lg border border-gray-600">
              <div class="flex items-start justify-between">
                <div>
                  <p class="font-semibold text-white mb-1">⏰ Active Sessions</p>
                  <p class="text-gray-400 text-sm">1 device currently logged in</p>
                </div>
              </div>
            </div>

            <div class="p-4 bg-red-900 rounded-lg border border-red-600">
              <div class="flex items-start justify-between">
                <div>
                  <p class="font-semibold text-red-100 mb-1">🚪 Logout All Devices</p>
                  <p class="text-red-300 text-sm">Sign out from all devices</p>
                </div>
                <button 
                  @click="logoutAll"
                  class="text-red-300 hover:text-red-200 font-semibold transition whitespace-nowrap ml-4"
                >
                  Sign Out
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Preferences -->
        <div class="bg-gray-800 rounded-xl p-6 border border-gray-700 mb-6">
          <h3 class="text-2xl font-bold text-white mb-6 flex items-center gap-2">
            <span>⚙️</span> Preferences
          </h3>

          <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-gray-700 rounded-lg border border-gray-600">
              <label class="flex items-center gap-3 cursor-pointer">
                <input 
                  type="checkbox" 
                  v-model="notifications.lowStock"
                  class="w-4 h-4 rounded cursor-pointer"
                />
                <div>
                  <p class="font-semibold text-white">Low Stock Alerts</p>
                  <p class="text-gray-400 text-sm">Get notified when stock runs low</p>
                </div>
              </label>
            </div>

            <div class="flex items-center justify-between p-4 bg-gray-700 rounded-lg border border-gray-600">
              <label class="flex items-center gap-3 cursor-pointer">
                <input 
                  type="checkbox" 
                  v-model="notifications.dailySummary"
                  class="w-4 h-4 rounded cursor-pointer"
                />
                <div>
                  <p class="font-semibold text-white">Daily Summary</p>
                  <p class="text-gray-400 text-sm">Receive daily inventory summary</p>
                </div>
              </label>
            </div>

            <div class="flex items-center justify-between p-4 bg-gray-700 rounded-lg border border-gray-600">
              <label class="flex items-center gap-3 cursor-pointer">
                <input 
                  type="checkbox" 
                  v-model="notifications.exportReminders"
                  class="w-4 h-4 rounded cursor-pointer"
                />
                <div>
                  <p class="font-semibold text-white">Export Reminders</p>
                  <p class="text-gray-400 text-sm">Remind me to export data weekly</p>
                </div>
              </label>
            </div>

            <button 
              @click="savePreferences"
              class="w-full mt-6 bg-gradient-to-r from-blue-600 to-blue-700 hover:shadow-lg text-white px-6 py-3 rounded-lg font-semibold transition transform hover:scale-105 active:scale-95"
            >
              💾 Save Preferences
            </button>
          </div>
        </div>

        <!-- About Application -->
        <div class="bg-gray-800 rounded-xl p-6 border border-gray-700">
          <h3 class="text-2xl font-bold text-white mb-6 flex items-center gap-2">
            <span>ℹ️</span> About Application
          </h3>

          <div class="space-y-3 text-gray-300">
            <div class="flex justify-between">
              <span class="text-gray-400">Application Name</span>
              <span class="font-semibold">Inventory Management System</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-400">Version</span>
              <span class="font-semibold">v1.0.0</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-400">Built With</span>
              <span class="font-semibold">Vue 3 + Laravel</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-400">Last Updated</span>
              <span class="font-semibold">January 2025</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Password Change Modal -->
    <div v-if="showPasswordModal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 p-4">
      <div class="bg-gray-800 rounded-2xl p-8 max-w-md w-full border border-gray-700 shadow-2xl">
        <h3 class="text-2xl font-bold text-white mb-6">🔐 Change Password</h3>
        
        <form @submit.prevent="changePassword" class="space-y-5">
          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Current Password</label>
            <input 
              v-model="passwordForm.currentPassword" 
              type="password"
              placeholder="Enter current password" 
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-blue-500 outline-none transition" 
              required 
            />
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">New Password</label>
            <input 
              v-model="passwordForm.newPassword" 
              type="password"
              placeholder="Enter new password" 
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-blue-500 outline-none transition" 
              required 
            />
            <p class="text-xs text-gray-400 mt-2">Minimum 8 characters</p>
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-300 mb-2">Confirm New Password</label>
            <input 
              v-model="passwordForm.confirmPassword" 
              type="password"
              placeholder="Confirm new password" 
              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:border-blue-500 outline-none transition" 
              required 
            />
          </div>

          <div class="flex gap-3 pt-4">
            <button 
              type="submit"
              class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 hover:shadow-lg text-white py-2 rounded-lg font-semibold transition transform hover:scale-105 active:scale-95"
            >
              💾 Update Password
            </button>
            <button 
              type="button" 
              @click="showPasswordModal = false" 
              class="flex-1 bg-gray-700 hover:bg-gray-600 text-white py-2 rounded-lg font-semibold transition"
            >
              ❌ Cancel
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Success Alert -->
    <div v-if="successMessage" class="fixed top-4 right-4 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg animate-pulse">
      ✅ {{ successMessage }}
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'

export default {
  name: 'Profile',
  setup() {
    const userEmail = ref(localStorage.getItem('email') || 'admin@inventory.com')
    const memberSince = ref('January 24, 2025')
    const lastLogin = ref('Today at 10:30 AM')
    const showPasswordModal = ref(false)
    const successMessage = ref('')
    const copyingEmail = ref(false)

    const passwordForm = ref({
      currentPassword: '',
      newPassword: '',
      confirmPassword: ''
    })

    const notifications = ref({
      lowStock: true,
      dailySummary: true,
      exportReminders: false
    })

    const copyEmail = async () => {
      try {
        await navigator.clipboard.writeText(userEmail.value)
        copyingEmail.value = true
        setTimeout(() => copyingEmail.value = false, 2000)
      } catch (error) {
        console.error('Failed to copy email:', error)
      }
    }

    const changePassword = () => {
      if (passwordForm.value.newPassword !== passwordForm.value.confirmPassword) {
        alert('Passwords do not match!')
        return
      }

      if (passwordForm.value.newPassword.length < 8) {
        alert('Password must be at least 8 characters!')
        return
      }

      successMessage.value = 'Password updated successfully!'
      showPasswordModal.value = false
      passwordForm.value = { currentPassword: '', newPassword: '', confirmPassword: '' }
      setTimeout(() => successMessage.value = '', 3000)
    }

    const savePreferences = () => {
      successMessage.value = 'Preferences saved successfully!'
      setTimeout(() => successMessage.value = '', 3000)
    }

    const logoutAll = () => {
      if (confirm('Are you sure you want to sign out from all devices?')) {
        localStorage.clear()
        window.location.href = '/login'
      }
    }

    return {
      userEmail,
      memberSince,
      lastLogin,
      showPasswordModal,
      successMessage,
      copyingEmail,
      passwordForm,
      notifications,
      copyEmail,
      changePassword,
      savePreferences,
      logoutAll
    }
  }
}
</script>
