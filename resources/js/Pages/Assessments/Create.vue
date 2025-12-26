<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { useForm, Link } from '@inertiajs/vue3'

const form = useForm({
  title: '',
  description: '',
  time_limit_minutes: null,
})

const submit = () => form.post('/assessments')
</script>

<template>
  <AuthenticatedLayout>
    <div class="max-w-2xl space-y-6">
      <div class="flex items-start justify-between gap-4">
        <div>
          <h1 class="text-2xl font-medium text-[#0B1C2D]">Create assessment</h1>
          <p class="text-sm text-gray-500">Draft first, publish later.</p>
        </div>

        <Link href="/assessments" class="text-sm text-gray-600 hover:underline">Back</Link>
      </div>

      <div class="rounded-2xl border bg-white p-6 space-y-5">
        <div>
          <label class="text-sm font-medium text-[#0B1C2D]">Title *</label>
          <input v-model="form.title" class="mt-1 w-full rounded-xl border p-2" placeholder="e.g. General Aptitude (20 min)" />
          <div v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</div>
        </div>

        <div>
          <label class="text-sm font-medium text-[#0B1C2D]">Description</label>
          <textarea v-model="form.description" rows="4" class="mt-1 w-full rounded-xl border p-2" placeholder="Optional context for internal use..." />
          <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
        </div>

        <div>
          <label class="text-sm font-medium text-[#0B1C2D]">Time limit (minutes)</label>
          <input v-model="form.time_limit_minutes" type="number" min="1" max="600" class="mt-1 w-full rounded-xl border p-2" placeholder="e.g. 20" />
          <div v-if="form.errors.time_limit_minutes" class="mt-1 text-sm text-red-600">{{ form.errors.time_limit_minutes }}</div>
        </div>

        <button
          class="w-full rounded-xl bg-[#FC4C00] px-4 py-2 text-sm text-white hover:opacity-90 disabled:opacity-50"
          :disabled="form.processing"
          @click="submit"
        >
          Create & continue
        </button>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
