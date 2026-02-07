<template>
  <div>
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold">Products</h1>
      <button @click="showForm = !showForm" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
        {{ showForm ? 'Cancel' : '+ Add Product' }}
      </button>
    </div>

    <form v-if="showForm" @submit.prevent="saveProduct" class="bg-white rounded-lg shadow p-6 mb-6 grid grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Name</label>
        <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Category</label>
        <select v-model="form.category_id" class="w-full border rounded px-3 py-2">
          <option value="">None</option>
          <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Price</label>
        <input v-model="form.price" type="number" step="0.01" class="w-full border rounded px-3 py-2" required>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Stock</label>
        <input v-model="form.stock" type="number" class="w-full border rounded px-3 py-2" required>
      </div>
      <div class="col-span-2">
        <label class="block text-sm font-medium text-gray-700">Description</label>
        <textarea v-model="form.description" class="w-full border rounded px-3 py-2" rows="3"></textarea>
      </div>
      <div class="col-span-2">
        <label class="block text-sm font-medium text-gray-700">Image URL</label>
        <input v-model="form.image" type="text" class="w-full border rounded px-3 py-2">
      </div>
      <div class="col-span-2">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
          {{ editing ? 'Update' : 'Create' }}
        </button>
      </div>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left text-sm font-semibold">ID</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Name</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Category</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Price</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Stock</th>
            <th class="px-4 py-3 text-left text-sm font-semibold">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in products" :key="p.id" class="border-t">
            <td class="px-4 py-3">{{ p.id }}</td>
            <td class="px-4 py-3">{{ p.name }}</td>
            <td class="px-4 py-3">{{ p.category_name || '-' }}</td>
            <td class="px-4 py-3">${{ p.price }}</td>
            <td class="px-4 py-3">{{ p.stock }}</td>
            <td class="px-4 py-3 flex gap-2">
              <button @click="editProduct(p)" class="text-indigo-600 hover:underline text-sm">Edit</button>
              <button @click="deleteProduct(p.id)" class="text-red-600 hover:underline text-sm">Delete</button>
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

const products = ref([])
const categories = ref([])
const showForm = ref(false)
const editing = ref(null)
const form = reactive({ name: '', category_id: '', price: '', stock: '', description: '', image: '' })

async function load() {
  const [p, c] = await Promise.all([api.get('/products'), api.get('/categories')])
  products.value = p.data
  categories.value = c.data
}

function editProduct(p) {
  editing.value = p.id
  Object.assign(form, { name: p.name, category_id: p.category_id || '', price: p.price, stock: p.stock, description: p.description || '', image: p.image || '' })
  showForm.value = true
}

async function saveProduct() {
  const data = { ...form, active: true }
  if (editing.value) {
    await api.put(`/products/${editing.value}`, data)
  } else {
    await api.post('/products', data)
  }
  showForm.value = false
  editing.value = null
  Object.assign(form, { name: '', category_id: '', price: '', stock: '', description: '', image: '' })
  await load()
}

async function deleteProduct(id) {
  if (confirm('Delete this product?')) {
    await api.delete(`/products/${id}`)
    await load()
  }
}

onMounted(load)
</script>
