<template>
  <div>
    <h1 class="text-2xl font-bold mb-6">Orders to Pick</h1>
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-sm font-semibold">Order ID</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Customer</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Total</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Status</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Date</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="o in orders" :key="o.id" class="border-t">
            <td class="px-4 py-3 font-semibold">#{{ o.id }}</td>
            <td class="px-4 py-3">{{ o.user_name || o.user_email }}</td>
            <td class="px-4 py-3">${{ o.total }}</td>
            <td class="px-4 py-3">
              <span class="text-sm px-2 py-1 rounded" :class="statusClass(o.status)">{{ o.status }}</span>
            </td>
            <td class="px-4 py-3 text-sm text-gray-500">{{ new Date(o.created_at).toLocaleDateString() }}</td>
            <td class="px-4 py-3">
              <router-link :to="`/picker/order/${o.id}`" class="text-indigo-600 hover:underline text-sm">View Details</router-link>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../api'

const orders = ref([])

function statusClass(status) {
  return {
    'pending': 'bg-yellow-100 text-yellow-800',
    'processing': 'bg-blue-100 text-blue-800',
    'completed': 'bg-green-100 text-green-800',
    'cancelled': 'bg-red-100 text-red-800'
  }[status] || 'bg-gray-100'
}

onMounted(async () => {
  const res = await api.get('/orders')
  orders.value = res.data
})
</script>
