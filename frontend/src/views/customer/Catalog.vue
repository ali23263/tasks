<template>
  <div>
    <h1 class="text-2xl font-bold mb-6">Catalog</h1>
    <div class="flex gap-6">
      <!-- Filters -->
      <div class="w-64 flex-shrink-0">
        <div class="bg-white rounded-lg shadow p-4">
          <h3 class="font-semibold mb-3">Categories</h3>
          <button @click="filter.category_id = ''" class="block w-full text-left px-2 py-1 rounded" :class="{'bg-indigo-100 text-indigo-700': !filter.category_id}">All</button>
          <button v-for="cat in categories" :key="cat.id" @click="filter.category_id = cat.id" class="block w-full text-left px-2 py-1 rounded" :class="{'bg-indigo-100 text-indigo-700': filter.category_id === cat.id}">{{ cat.name }}</button>
          <h3 class="font-semibold mb-3 mt-4">Price Range</h3>
          <div class="flex gap-2">
            <input v-model="filter.min_price" type="number" placeholder="Min" class="w-full border rounded px-2 py-1 text-sm">
            <input v-model="filter.max_price" type="number" placeholder="Max" class="w-full border rounded px-2 py-1 text-sm">
          </div>
          <h3 class="font-semibold mb-3 mt-4">Search</h3>
          <input v-model="filter.search" type="text" placeholder="Search..." class="w-full border rounded px-2 py-1 text-sm">
          <button @click="loadProducts" class="mt-3 w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">Apply Filters</button>
        </div>
      </div>
      <!-- Products Grid -->
      <div class="flex-1">
        <div v-if="products.length === 0" class="text-center py-12 text-gray-500">No products found</div>
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div v-for="product in products" :key="product.id" class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition">
            <div class="h-40 bg-gray-100 rounded flex items-center justify-center text-4xl mb-3">📦</div>
            <h3 class="font-semibold">{{ product.name }}</h3>
            <p class="text-gray-500 text-sm">{{ product.category_name }}</p>
            <p class="text-xs text-gray-400 mt-1">In stock: {{ product.stock }}</p>
            <div class="flex items-center justify-between mt-3">
              <span class="text-indigo-600 font-bold">${{ product.price }}</span>
              <div class="flex gap-2">
                <button @click="addToCart(product)" class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">Add</button>
                <router-link :to="`/product/${product.id}`" class="border border-indigo-600 text-indigo-600 px-3 py-1 rounded text-sm hover:bg-indigo-50">View</router-link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api'
import { useCartStore } from '../../stores/cart'

const cart = useCartStore()
const products = ref([])
const categories = ref([])
const filter = reactive({ category_id: '', min_price: '', max_price: '', search: '' })

async function loadProducts() {
  const params = {}
  if (filter.category_id) params.category_id = filter.category_id
  if (filter.min_price) params.min_price = filter.min_price
  if (filter.max_price) params.max_price = filter.max_price
  if (filter.search) params.search = filter.search

  const res = await api.get('/products', { params })
  products.value = res.data
}

function addToCart(product) {
  cart.addItem(product)
  alert('Added to cart!')
}

onMounted(async () => {
  const [prodRes, catRes] = await Promise.all([api.get('/products'), api.get('/categories')])
  products.value = prodRes.data
  categories.value = catRes.data
})
</script>
