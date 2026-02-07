<template>
  <div>
    <h1 class="text-2xl font-bold mb-6">Admin Dashboard</h1>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
      <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Total Sales</p>
        <p class="text-3xl font-bold text-green-600">${{ stats.total_sales?.toFixed(2) || '0.00' }}</p>
      </div>
      <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Orders</p>
        <p class="text-3xl font-bold text-blue-600">{{ stats.total_orders || 0 }}</p>
      </div>
      <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Customers</p>
        <p class="text-3xl font-bold text-purple-600">{{ stats.total_customers || 0 }}</p>
      </div>
      <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-500">Products</p>
        <p class="text-3xl font-bold text-orange-600">{{ stats.total_products || 0 }}</p>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
      <div class="bg-white rounded-lg shadow p-6">
        <h2 class="font-semibold text-lg mb-4">Orders by Status</h2>
        <div v-for="s in stats.orders_by_status" :key="s.status" class="flex justify-between py-2 border-b last:border-0">
          <span class="capitalize">{{ s.status }}</span>
          <span class="font-bold">{{ s.count }}</span>
        </div>
      </div>
      <div class="bg-white rounded-lg shadow p-6">
        <h2 class="font-semibold text-lg mb-4">Recent Orders</h2>
        <div v-for="o in stats.recent_orders" :key="o.id" class="flex justify-between py-2 border-b last:border-0">
          <span>#{{ o.id }} - {{ o.user_name }}</span>
          <span class="font-bold">${{ o.total }}</span>
        </div>
      </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
      <router-link to="/admin/products" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
        <p class="text-3xl mb-2">📦</p><p class="font-semibold">Products</p>
      </router-link>
      <router-link to="/admin/categories" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
        <p class="text-3xl mb-2">📁</p><p class="font-semibold">Categories</p>
      </router-link>
      <router-link to="/admin/orders" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
        <p class="text-3xl mb-2">🛍️</p><p class="font-semibold">Orders</p>
      </router-link>
      <router-link to="/admin/users" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
        <p class="text-3xl mb-2">👥</p><p class="font-semibold">Users</p>
      </router-link>
      <router-link to="/admin/promo-codes" class="bg-white rounded-lg shadow p-6 text-center hover:shadow-lg transition">
        <p class="text-3xl mb-2">🎟️</p><p class="font-semibold">Promo Codes</p>
      </router-link>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../api'

const stats = ref({})

onMounted(async () => {
  const res = await api.get('/admin/stats')
  stats.value = res.data
})
</script>
