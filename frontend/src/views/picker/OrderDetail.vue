<template>
  <div v-if="order" class="max-w-3xl mx-auto">
    <router-link to="/picker" class="text-indigo-600 hover:underline mb-4 inline-block">← Back to orders</router-link>

    <div class="bg-white rounded-lg shadow p-6">
      <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Order #{{ order.id }}</h1>
        <span class="text-sm px-3 py-1 rounded" :class="statusClass(order.status)">{{ order.status }}</span>
      </div>

      <div class="grid grid-cols-2 gap-4 mb-6">
        <div>
          <p class="text-sm text-gray-500">Customer</p>
          <p class="font-semibold">{{ order.user_name }}</p>
          <p class="text-sm">{{ order.user_email }}</p>
        </div>
        <div>
          <p class="text-sm text-gray-500">Delivery</p>
          <p>{{ order.address }}</p>
          <p>{{ order.phone }}</p>
        </div>
      </div>

      <h2 class="font-semibold text-lg mb-3">Items</h2>
      <div class="border rounded">
        <div v-for="item in order.items" :key="item.id" class="flex items-center justify-between p-3 border-b last:border-0">
          <div>
            <p class="font-semibold">{{ item.product_name }}</p>
            <p class="text-sm text-gray-500">${{ item.price }} × {{ item.quantity }}</p>
          </div>
          <p class="font-bold">${{ (item.price * item.quantity).toFixed(2) }}</p>
        </div>
      </div>

      <div class="mt-4 text-right">
        <p v-if="parseFloat(order.discount) > 0" class="text-green-600">Discount: -${{ order.discount }}</p>
        <p class="text-xl font-bold">Total: ${{ order.total }}</p>
      </div>

      <div class="mt-6 border-t pt-4">
        <h3 class="font-semibold mb-3">Update Status</h3>
        <div class="flex gap-2">
          <button v-for="s in ['pending', 'processing', 'completed', 'cancelled']" :key="s"
            @click="changeStatus(s)"
            :disabled="order.status === s"
            class="px-4 py-2 rounded text-sm capitalize disabled:opacity-50"
            :class="order.status === s ? 'bg-indigo-600 text-white' : 'bg-gray-200 hover:bg-gray-300'">
            {{ s }}
          </button>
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

const route = useRoute()
const order = ref(null)

function statusClass(status) {
  return {
    'pending': 'bg-yellow-100 text-yellow-800',
    'processing': 'bg-blue-100 text-blue-800',
    'completed': 'bg-green-100 text-green-800',
    'cancelled': 'bg-red-100 text-red-800'
  }[status] || 'bg-gray-100'
}

async function loadOrder() {
  const res = await api.get(`/orders/${route.params.id}`)
  order.value = res.data
}

async function changeStatus(status) {
  await api.put(`/orders/${route.params.id}/status`, { status })
  await loadOrder()
}

onMounted(loadOrder)
</script>
