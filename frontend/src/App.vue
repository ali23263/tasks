<template>
  <div class="min-h-screen bg-gray-50">
    <nav class="bg-white shadow">
      <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
        <router-link to="/" class="text-xl font-bold text-indigo-600">🛒 Shop</router-link>
        <div class="flex items-center gap-4">
          <router-link to="/catalog" class="text-gray-700 hover:text-indigo-600">Catalog</router-link>
          <router-link to="/cart" class="text-gray-700 hover:text-indigo-600 relative">
            Cart
            <span v-if="cartCount > 0" class="absolute -top-2 -right-4 bg-indigo-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">{{ cartCount }}</span>
          </router-link>
          <template v-if="auth.user">
            <router-link v-if="auth.user.role === 'admin'" to="/admin" class="text-gray-700 hover:text-indigo-600">Admin</router-link>
            <router-link v-if="auth.user.role === 'picker'" to="/picker" class="text-gray-700 hover:text-indigo-600">Picker</router-link>
            <router-link to="/profile" class="text-gray-700 hover:text-indigo-600">{{ auth.user.name }}</router-link>
            <button @click="logout" class="text-red-500 hover:text-red-700">Logout</button>
          </template>
          <template v-else>
            <router-link to="/login" class="text-gray-700 hover:text-indigo-600">Login</router-link>
            <router-link to="/register" class="bg-indigo-600 text-white px-4 py-1 rounded hover:bg-indigo-700">Register</router-link>
          </template>
        </div>
      </div>
    </nav>
    <main class="max-w-7xl mx-auto px-4 py-6">
      <router-view />
    </main>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from './stores/auth'
import { useCartStore } from './stores/cart'

const router = useRouter()
const auth = useAuthStore()
const cart = useCartStore()

const cartCount = computed(() => cart.items.reduce((sum, i) => sum + i.quantity, 0))

auth.init()
cart.loadFromStorage()

function logout() {
  auth.logout()
  cart.clear()
  router.push('/')
}
</script>
