<template>
  <div>
    <div class="text-center py-16">
      <h1 class="text-4xl font-bold text-gray-900 mb-4">Welcome to Our Shop</h1>
      <p class="text-lg text-gray-600 mb-8">Find the best products at amazing prices</p>
      <router-link to="/catalog" class="bg-indigo-600 text-white px-8 py-3 rounded-lg text-lg hover:bg-indigo-700">Browse Catalog</router-link>
    </div>
    <div v-if="products.length" class="mt-12">
      <h2 class="text-2xl font-bold mb-6">Featured Products</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
        <div v-for="product in products.slice(0, 8)" :key="product.id" class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition">
          <div class="h-40 bg-gray-100 rounded flex items-center justify-center text-4xl mb-3">📦</div>
          <h3 class="font-semibold text-lg">{{ product.name }}</h3>
          <p class="text-gray-500 text-sm">{{ product.category_name }}</p>
          <div class="flex items-center justify-between mt-3">
            <span class="text-indigo-600 font-bold text-lg">${{ product.price }}</span>
            <router-link :to="`/product/${product.id}`" class="text-indigo-600 hover:underline text-sm">View →</router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../api'

const products = ref([])

onMounted(async () => {
  try {
    const res = await api.get('/products')
    products.value = res.data
  } catch (e) { console.error(e) }
})
</script>
