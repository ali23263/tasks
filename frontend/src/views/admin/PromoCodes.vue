<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Promo Codes</h1>
      <button @click="showForm = !showForm" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        {{ showForm ? 'Cancel' : '+ Generate Code' }}
      </button>
    </div>

    <form v-if="showForm" @submit.prevent="createPromo" class="bg-white rounded-lg shadow p-6 mb-6 grid grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Code (leave empty to auto-generate)</label>
        <input v-model="form.code" type="text" class="w-full border rounded px-3 py-2" placeholder="AUTO">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Type</label>
        <select v-model="form.type" class="w-full border rounded px-3 py-2">
          <option value="percent">Percentage</option>
          <option value="fixed">Fixed Amount</option>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Value</label>
        <input v-model="form.value" type="number" step="0.01" class="w-full border rounded px-3 py-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Max Uses (empty = unlimited)</label>
        <input v-model="form.max_uses" type="number" class="w-full border rounded px-3 py-2">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Expires At</label>
        <input v-model="form.expires_at" type="datetime-local" class="w-full border rounded px-3 py-2">
      </div>
      <div class="flex items-end">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">Generate</button>
      </div>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-sm font-semibold">Code</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Type</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Value</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Used</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Max Uses</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Expires</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in promos" :key="p.id" class="border-t">
            <td class="px-4 py-3 font-mono font-bold">{{ p.code }}</td>
            <td class="px-4 py-3 capitalize">{{ p.type }}</td>
            <td class="px-4 py-3">{{ p.type === 'percent' ? p.value + '%' : '$' + p.value }}</td>
            <td class="px-4 py-3">{{ p.used_count }}</td>
            <td class="px-4 py-3">{{ p.max_uses ?? '∞' }}</td>
            <td class="px-4 py-3 text-sm">{{ p.expires_at ? new Date(p.expires_at).toLocaleDateString() : 'Never' }}</td>
            <td class="px-4 py-3">
              <button @click="deletePromo(p.id)" class="text-red-600 hover:underline text-sm">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import api from '../../api'

const promos = ref([])
const showForm = ref(false)
const form = reactive({ code: '', type: 'percent', value: '', max_uses: '', expires_at: '' })

async function load() {
  const res = await api.get('/promo-codes')
  promos.value = res.data
}

async function createPromo() {
  const data = { ...form }
  if (!data.code) delete data.code
  if (!data.max_uses) delete data.max_uses
  if (!data.expires_at) delete data.expires_at
  await api.post('/promo-codes', data)
  showForm.value = false
  Object.assign(form, { code: '', type: 'percent', value: '', max_uses: '', expires_at: '' })
  await load()
}

async function deletePromo(id) {
  if (confirm('Delete this promo code?')) {
    await api.delete(`/promo-codes/${id}`)
    await load()
  }
}

onMounted(load)
</script>
