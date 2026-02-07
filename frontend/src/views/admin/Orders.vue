<template>
  <div>
    <h1 class="text-2xl font-bold mb-6">Orders Management</h1>
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-sm font-semibold">ID</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Customer</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Total</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Status</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Date</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="o in orders" :key="o.id" class="border-t">
            <td class="px-4 py-3">#{{ o.id }}</td>
            <td class="px-4 py-3">{{ o.user_name || o.user_email }}</td>
            <td class="px-4 py-3">${{ o.total }}</td>
            <td class="px-4 py-3">
              <select :value="o.status" @change="updateStatus(o.id, $event.target.value)" class="border rounded px-2 py-1 text-sm">
                <option value="pending">Pending</option>
                <option value="processing">Processing</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
              </select>
            </td>
            <td class="px-4 py-3 text-sm text-gray-500">{{ new Date(o.created_at).toLocaleDateString() }}</td>
            <td class="px-4 py-3">
              <button @click="viewOrder(o.id)" class="text-indigo-600 hover:underline text-sm">Details</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Order Details Modal -->
    <div v-if="selectedOrder" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" @click.self="selectedOrder = null">
      <div class="bg-white rounded-lg shadow-lg p-6 max-w-lg w-full">
        <h2 class="text-xl font-bold mb-4">Order #{{ selectedOrder.id }}</h2>
        <p><strong>Customer:</strong> {{ selectedOrder.user_name }}</p>
        <p><strong>Status:</strong> {{ selectedOrder.status }}</p>
        <p><strong>Address:</strong> {{ selectedOrder.address }}</p>
        <p><strong>Phone:</strong> {{ selectedOrder.phone }}</p>
        <h3 class="font-semibold mt-4 mb-2">Items:</h3>
        <div v-for="item in selectedOrder.items" :key="item.id" class="flex justify-between py-1 border-b">
          <span>{{ item.product_name }} × {{ item.quantity }}</span>
          <span>${{ (item.price * item.quantity).toFixed(2) }}</span>
        </div>
        <p class="font-bold mt-3 text-right">Total: ${{ selectedOrder.total }}</p>
        <button @click="selectedOrder = null" class="mt-4 w-full bg-gray-200 py-2 rounded hover:bg-gray-300">Close</button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '../../api'

const orders = ref([])
const selectedOrder = ref(null)

async function load() {
  const res = await api.get('/orders')
  orders.value = res.data
}

async function updateStatus(id, status) {
  await api.put(`/orders/${id}/status`, { status })
  await load()
}

async function viewOrder(id) {
  const res = await api.get(`/orders/${id}`)
  selectedOrder.value = res.data
}

onMounted(load)
</script>
