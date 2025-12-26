<script setup>
import { useForm } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({ defaults: Object })

const form = useForm({
  organization_name: '',
  role: '',
  company_size: '',
  industry: '',
  country: '',
  phone: '',
  hiring_volume: '',
})

const submit = () => form.post('/onboarding')
</script>

<template>
  <AuthenticatedLayout>
    <div class="max-w-2xl space-y-6">
      <div>
        <h1 class="text-2xl font-semibold">Set up your organization</h1>
        <p class="text-sm text-gray-500">
          This creates your workspace so you can invite candidates and run tests.
        </p>
      </div>

      <div class="rounded-2xl border bg-white p-6 shadow-sm space-y-5">
        <div>
          <label class="text-sm font-medium">Organization name *</label>
          <input
            v-model="form.organization_name"
            class="mt-1 w-full rounded-xl border p-2"
            placeholder="e.g. EldoHub, Acme Ltd"
          />
          <div v-if="form.errors.organization_name" class="mt-1 text-sm text-red-600">
            {{ form.errors.organization_name }}
          </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
          <div>
            <label class="text-sm font-medium">Your role *</label>
            <select v-model="form.role" class="mt-1 w-full rounded-xl border p-2">
              <option value="" disabled>Select…</option>
              <option>HR / Talent</option>
              <option>Recruiter</option>
              <option>Hiring Manager</option>
              <option>Founder / CEO</option>
              <option>CTO / Engineering Lead</option>
              <option>Other</option>
            </select>
            <div v-if="form.errors.role" class="mt-1 text-sm text-red-600">{{ form.errors.role }}</div>
          </div>

          <div>
            <label class="text-sm font-medium">Company size *</label>
            <select v-model="form.company_size" class="mt-1 w-full rounded-xl border p-2">
              <option value="" disabled>Select…</option>
              <option>1–10</option>
              <option>11–50</option>
              <option>51–200</option>
              <option>201–1000</option>
              <option>1000+</option>
            </select>
            <div v-if="form.errors.company_size" class="mt-1 text-sm text-red-600">{{ form.errors.company_size }}</div>
          </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
          <div>
            <label class="text-sm font-medium">Industry</label>
            <input v-model="form.industry" class="mt-1 w-full rounded-xl border p-2" placeholder="e.g. Fintech" />
          </div>
          <div>
            <label class="text-sm font-medium">Country</label>
            <input v-model="form.country" class="mt-1 w-full rounded-xl border p-2" placeholder="e.g. Kenya" />
          </div>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
          <div>
            <label class="text-sm font-medium">Phone</label>
            <input v-model="form.phone" class="mt-1 w-full rounded-xl border p-2" placeholder="+254…" />
          </div>
          <div>
            <label class="text-sm font-medium">Hiring volume</label>
            <select v-model="form.hiring_volume" class="mt-1 w-full rounded-xl border p-2">
              <option value="" disabled>Select…</option>
              <option>0–5 / month</option>
              <option>6–20 / month</option>
              <option>21–100 / month</option>
              <option>100+ / month</option>
            </select>
          </div>
        </div>

        <button
          class="w-full rounded-xl bg-gray-900 px-4 py-2 text-sm text-white hover:bg-gray-800 disabled:opacity-50"
          :disabled="form.processing"
          @click="submit"
        >
          Create workspace
        </button>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
