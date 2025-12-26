<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
  assessment: Object,
  attempts: Array,
})
</script>

<template>
  <AuthenticatedLayout>
    <div class="space-y-6">
      <div class="flex items-start justify-between gap-4">
        <div>
          <h1 class="text-2xl font-medium text-[#0B1C2D]">Results</h1>
          <p class="text-sm text-gray-500">{{ assessment.title }}</p>
        </div>
        <Link :href="`/assessments/${assessment.id}/builder`" class="text-sm text-gray-600 hover:underline">Back</Link>
      </div>

      <div v-if="attempts.length === 0" class="rounded-2xl border bg-[#F8FAFC] p-8 text-center">
        <div class="text-lg font-medium text-[#0B1C2D]">No attempts yet</div>
        <p class="mt-2 text-sm text-gray-500">Share the public link to start collecting responses.</p>
      </div>

      <div class="grid grid-cols-12 gap-2 px-4 py-3 text-xs text-gray-500 border-b">
        <div class="col-span-3">Candidate</div>
        <div class="col-span-3">Email</div>
        <div class="col-span-2">Status</div>
        <div class="col-span-2">Risk</div>
        <div class="col-span-2">Submitted</div>
      </div>


        <div
            v-for="a in attempts"
            :key="a.id"
            class="grid grid-cols-12 gap-2 px-4 py-3 border-b last:border-b-0 items-center"
            >
            <div class="col-span-3">
                <Link
                :href="`/assessments/${assessment.id}/results/${a.id}`"
                class="text-sm text-[#0B1C2D] hover:underline"
                >
                {{ a.candidate_name ?? `Attempt #${a.id}` }}
                </Link>
            </div>

            <div class="col-span-3 text-sm text-gray-600">
                {{ a.candidate_email ?? '—' }}
            </div>

            <div class="col-span-2 text-sm text-gray-600">
                {{ a.status }}
            </div>

            <!-- ✅ RISK COLUMN -->
            <div class="col-span-2 text-sm">
                <span
                :class="{
                    'text-green-600': a.risk_level === 'low',
                    'text-yellow-600': a.risk_level === 'medium',
                    'text-red-600': a.risk_level === 'high',
                }"
                >
                {{ a.risk_level }} ({{ a.risk_score }})
                </span>
            </div>

            <div class="col-span-2 text-sm text-gray-600">
                {{ a.submitted_at ? new Date(a.submitted_at).toLocaleString() : '—' }}
            </div>
        </div>

      </div>
  </AuthenticatedLayout>
</template>
