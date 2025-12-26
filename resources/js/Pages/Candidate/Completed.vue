<script setup>
defineProps({
  assessment: Object,
})
</script>

<template>
  <div class="min-h-screen bg-[#F8FAFC] flex items-center justify-center p-6">
    <div class="w-full max-w-xl rounded-2xl border bg-white p-8 text-center space-y-3">
      <div class="text-sm text-gray-500">Tathmini · Talent, Quantified.</div>
      <h1 class="text-2xl font-medium text-[#0B1C2D]">Submitted</h1>
      <p class="text-sm text-gray-600">
        Thanks. Your responses for <span class="text-[#0B1C2D]">{{ assessment.title }}</span> have been received.
      </p>
    </div>
  </div>
</template>
