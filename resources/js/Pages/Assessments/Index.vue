<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
  assessments: Array,
})
</script>

<template>
  <AuthenticatedLayout>
    <div class="space-y-6">
      <div class="flex items-start justify-between gap-4">
        <div>
          <h1 class="text-2xl font-medium text-[#0B1C2D]">Assessments</h1>
          <p class="text-sm text-gray-500">Create and manage aptitude tests.</p>
        </div>

        <Link
          href="/assessments/create"
          class="rounded-xl bg-[#FC4C00] px-4 py-2 text-sm text-white hover:opacity-90"
        >
          Create assessment
        </Link>
      </div>

      <div v-if="assessments.length === 0" class="rounded-2xl border bg-[#F8FAFC] p-8 text-center">
        <div class="text-lg font-medium text-[#0B1C2D]">No assessments yet</div>
        <p class="mt-2 text-sm text-gray-500 max-w-md mx-auto">
          Start by creating an assessment. You can add questions and publish when ready.
        </p>
      </div>

      <div v-else class="rounded-2xl border bg-white overflow-hidden">
        <div class="grid grid-cols-12 gap-2 px-4 py-3 text-xs text-gray-500 border-b">
          <div class="col-span-6">Title</div>
          <div class="col-span-2">Status</div>
          <div class="col-span-2">Time</div>
          <div class="col-span-2">Created</div>
        </div>

        <div v-for="a in assessments" :key="a.id" class="grid grid-cols-12 gap-2 px-4 py-3 border-b last:border-b-0 items-center">
          <div class="col-span-6">
            <Link :href="`/assessments/${a.id}/builder`" class="text-sm text-[#0B1C2D] hover:underline">
              {{ a.title }}
            </Link>
          </div>
          <div class="col-span-2 text-sm text-gray-600">{{ a.status }}</div>
          <div class="col-span-2 text-sm text-gray-600">{{ a.time_limit_minutes ? `${a.time_limit_minutes} min` : '—' }}</div>
          <div class="col-span-2 text-sm text-gray-600">{{ new Date(a.created_at).toLocaleDateString() }}</div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
