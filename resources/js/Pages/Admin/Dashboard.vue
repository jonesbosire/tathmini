<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({
  stats: Object,
})
</script>

<template>
  <AuthenticatedLayout>
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-medium text-[#0B1C2D]">Admin</h1>
        <p class="text-sm text-gray-500">System overview and controls.</p>
      </div>

      <div class="grid gap-4 md:grid-cols-3">
        <div class="rounded-2xl border bg-[#F8FAFC] p-5">
          <div class="text-sm text-gray-500">Organizations</div>
          <div class="mt-2 text-2xl font-medium text-[#0B1C2D]">{{ stats.organizations }}</div>
        </div>

        <div class="rounded-2xl border bg-[#F8FAFC] p-5">
          <div class="text-sm text-gray-500">Users</div>
          <div class="mt-2 text-2xl font-medium text-[#0B1C2D]">{{ stats.users }}</div>
        </div>

        <div class="rounded-2xl border bg-[#F8FAFC] p-5">
          <div class="text-sm text-gray-500">Assessments</div>
          <div class="mt-2 text-2xl font-medium text-[#0B1C2D]">—</div>
        </div>
      </div>

      <div class="rounded-2xl border bg-white p-6">
        <div class="text-sm text-gray-500">Next</div>
        <div class="mt-2 text-sm">
          We’ll wire real counts + org/user management next.
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
