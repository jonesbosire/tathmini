<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({
  organization: Object,
  user: Object,
})
</script>

<template>
  <AuthenticatedLayout>
    <div class="space-y-8">
      <!-- Header -->
      <div>
        <h1 class="text-2xl font-medium text-[#0B1C2D]">
          {{ organization.name }}
        </h1>
        <p class="text-sm text-gray-500">
          You’re logged in as {{ user.role }}
        </p>
      </div>

      <!-- Empty state -->
      <div class="rounded-2xl border bg-[#F8FAFC] p-8 text-center">
        <h2 class="text-lg font-medium text-[#0B1C2D]">
          No assessments yet
        </h2>
        <p class="mt-2 text-sm text-gray-500 max-w-md mx-auto">
          Create your first aptitude test to start evaluating candidates with
          objective, data-driven insights.
        </p>

        <div class="mt-6">
          <button
            class="rounded-xl bg-[#FC4C00] px-5 py-2 text-sm text-white hover:opacity-90"
          >
            Create assessment
          </button>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
