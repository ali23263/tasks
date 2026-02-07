<template>
  <div v-if="product" class="max-w-4xl mx-auto">
    <router-link to="/catalog" class="text-indigo-600 hover:underline mb-4 inline-block">← Back to catalog</router-link>
    <div class="bg-white rounded-lg shadow p-8 flex gap-8">
      <div class="w-1/2 h-80 bg-gray-100 rounded flex items-center justify-center text-8xl">📦</div>
      <div class="w-1/2">
        <span class="text-sm text-indigo-600 bg-indigo-50 px-2 py-1 rounded">{{ product.category_name }}</span>
        <h1 class="text-3xl font-bold mt-2 mb-4">{{ product.name }}</h1>
        <p class="text-gray-600 mb-4">{{ product.description }}</p>
        <p class="text-3xl font-bold text-indigo-600 mb-4">${{ product.price }}</p>
        <p class="text-sm text-gray-500 mb-6">In stock: {{ product.stock }}</p>
        <div class="flex items-center gap-4">
          <div class="flex items-center border rounded">
            <button @click="qty = Math.max(1, qty - 1)" class="px-3 py-2 hover:bg-gray-100">-</button>
            <span class="px-4">{{ qty }}</span>
            <button @click="qty++" class="px-3 py-2 hover:bg-gray-100">+</button>
          </div>
          <button @click="addToCart" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 flex-1">Add to Cart</button>
        </div>
      </div>
    </div>
  </div>
  <div v-else class="text-center py-12 text-gray-500">Loading...</div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import api from '../../api'
import { useCartStore } from '../../stores/cart'

const route = useRoute()
const cart = useCartStore()
const product = ref(null)
const qty = ref(1)

function addToCart() {
  cart.addItem(product.value, qty.value)
  alert('Added to cart!')
}

onMounted(async () => {
  const res = await api.get(`/products/${route.params.id}`)
  product.value = res.data
})
</script>
