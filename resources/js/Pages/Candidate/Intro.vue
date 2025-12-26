<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  assessment: Object,
})

const form = useForm({
  name: '',
  email: '',
})

const start = () => {
  form.post(`/t/${props.assessment.id}/start`)
}
</script>

<template>
  <div class="min-h-screen bg-[#F8FAFC] flex items-center justify-center p-6">
    <div class="w-full max-w-xl rounded-2xl border bg-white p-8 space-y-6">
      <div>
        <div class="text-sm text-gray-500">Tathmini · Talent, Quantified.</div>
        <h1 class="mt-2 text-2xl font-medium text-[#0B1C2D]">{{ assessment.title }}</h1>
        <p v-if="assessment.description" class="mt-2 text-sm text-gray-600">{{ assessment.description }}</p>
        <p class="mt-2 text-sm text-gray-500">
          Time limit: {{ assessment.time_limit_minutes ? `${assessment.time_limit_minutes} minutes` : 'No limit' }}
        </p>
      </div>

      <div class="grid gap-4">
        <div>
          <label class="text-sm font-medium text-[#0B1C2D]">Name</label>
          <input v-model="form.name" class="mt-1 w-full rounded-xl border p-2" placeholder="Optional" />
        </div>

        <div>
          <label class="text-sm font-medium text-[#0B1C2D]">Email</label>
          <input v-model="form.email" class="mt-1 w-full rounded-xl border p-2" placeholder="Optional" />
          <div v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</div>
        </div>
      </div>

      <div class="rounded-2xl border bg-[#F8FAFC] p-4 space-y-2">
        <div class="text-sm font-medium text-[#0B1C2D]">Rules</div>
        <ul class="text-sm text-gray-600 list-disc pl-5 space-y-1">
            <li>The timer starts immediately and cannot be paused.</li>
            <li>Do not switch tabs, minimize, or leave the test screen.</li>
            <li>Copy/paste is not allowed.</li>
            <li>Exiting fullscreen may automatically submit your attempt.</li>
        </ul>
        </div>


      <button
        class="w-full rounded-xl bg-[#FC4C00] px-4 py-2 text-sm text-white hover:opacity-90 disabled:opacity-50"
        :disabled="form.processing"
        @click="start"
      >
        Start assessment
      </button>
    </div>
  </div>
</template>
