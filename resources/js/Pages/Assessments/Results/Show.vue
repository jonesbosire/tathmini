<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Link } from '@inertiajs/vue3'

const props = defineProps({
  assessment: Object,
  attempt: Object,
  questions: Array,
  answers: Object,
})
</script>

<template>
  <AuthenticatedLayout>
    <div class="space-y-6">
      <div class="flex items-start justify-between gap-4">
        <div>
          <h1 class="text-2xl font-medium text-[#0B1C2D]">Attempt</h1>
          <p class="text-sm text-gray-500">
            {{ attempt.candidate_name ?? `Attempt #${attempt.id}` }} · {{ attempt.candidate_email ?? '—' }}
          </p>
        </div>

        <Link :href="`/assessments/${assessment.id}/results`" class="text-sm text-gray-600 hover:underline">Back</Link>
      </div>

      <div class="rounded-2xl border bg-white p-6 space-y-2">
        <div class="text-sm text-gray-500">Status</div>
        <div class="text-sm text-[#0B1C2D]">{{ attempt.status }}</div>
        <div class="text-sm text-gray-500 mt-3">Submitted</div>
        <div class="text-sm text-[#0B1C2D]">{{ attempt.submitted_at ?? '—' }}</div>
        <div class="text-sm text-gray-500 mt-3">Duration</div>
        <div class="text-sm text-[#0B1C2D]">
        {{
            attempt.started_at && attempt.submitted_at
            ? Math.round((new Date(attempt.submitted_at) - new Date(attempt.started_at)) / 1000) + ' seconds'
            : '—'
        }}
        </div>

      </div>

      <div class="space-y-3">
        <div v-for="(q, idx) in questions" :key="q.id" class="rounded-2xl border bg-white p-6 space-y-3">
          <div class="text-sm text-gray-500">Q{{ idx + 1 }} · {{ q.type.toUpperCase() }}</div>
          <div class="text-sm text-[#0B1C2D] whitespace-pre-line">{{ q.prompt }}</div>

          <div class="rounded-xl bg-[#F8FAFC] p-4 text-sm text-gray-700">
            <div class="text-xs text-gray-500 mb-1">Answer</div>
            <div>{{ answers?.[q.id] ?? '—' }}</div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
