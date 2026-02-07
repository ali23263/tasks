<template>
  <div>
    <h1 class="text-2xl font-bold mb-6">Categories</h1>
    <form @submit.prevent="saveCategory" class="bg-white rounded-lg shadow p-4 mb-6 flex gap-4">
      <input v-model="name" type="text" placeholder="Category name" class="border rounded px-3 py-2 flex-1" required>
      <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
        {{ editing ? 'Update' : 'Add' }}
      </button>
      <button v-if="editing" type="button" @click="cancelEdit" class="bg-gray-200 px-4 py-2 rounded">Cancel</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-4 py-3 text-left">ID</th>
            <th class="px-4 py-3 text-left">Name</th>
            <th class="px-4 py-3 text-left">Slug</th>
            <th class="px-4 py-3 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="c in categories" :key="c.id" class="border-t">
            <td class="px-4 py-3">{{ c.id }}</td>
            <td class="px-4 py-3">{{ c.name }}</td>
            <td class="px-4 py-3 text-gray-500">{{ c.slug }}</td>
            <td class="px-4 py-3 flex gap-2">
              <button @click="editCategory(c)" class="text-indigo-600 hover:underline text-sm">Edit</button>
              <button @click="deleteCategory(c.id)" class="text-red-600 hover:underline text-sm">Delete</button>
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

const categories = ref([])
const name = ref('')
const editing = ref(null)

async function load() {
  const res = await api.get('/categories')
  categories.value = res.data
}

function editCategory(c) {
  editing.value = c.id
  name.value = c.name
}

function cancelEdit() {
  editing.value = null
  name.value = ''
}

async function saveCategory() {
  if (editing.value) {
    await api.put(`/categories/${editing.value}`, { name: name.value })
  } else {
    await api.post('/categories', { name: name.value })
  }
  name.value = ''
  editing.value = null
  await load()
}

async function deleteCategory(id) {
  if (confirm('Delete this category?')) {
    await api.delete(`/categories/${id}`)
    await load()
  }
}

onMounted(load)
</script>
