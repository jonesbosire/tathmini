<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Link, useForm, router } from '@inertiajs/vue3'
// import { Link, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
  assessment: Object,
})

const showAdd = ref(false)

const form = useForm({
  type: 'mcq',
  prompt: '',
  required: true,

  // mcq
  options: [{ label: '' }, { label: '' }, { label: '' }, { label: '' }],

  // likert
  likert_min_label: 'Strongly disagree',
  likert_max_label: 'Strongly agree',
  likert_steps: 5,

  // numeric
  numeric_min: null,
  numeric_max: null,
})

const submit = () => {
  form
    .transform(() => {
      const payload = {
        type: form.type,
        prompt: form.prompt,
        required: form.required,
      }

      if (form.type === 'mcq') {
        payload.options = form.options
          .map(o => ({ label: (o.label ?? '').trim() }))
          .filter(o => o.label.length > 0)
      }

      if (form.type === 'likert') {
        payload.likert_min_label = form.likert_min_label
        payload.likert_max_label = form.likert_max_label
        payload.likert_steps = form.likert_steps
      }

      if (form.type === 'numeric') {
        payload.numeric_min = form.numeric_min
        payload.numeric_max = form.numeric_max
      }

      return payload
    })
    .post(`/assessments/${props.assessment.id}/questions`, {
      preserveScroll: true,
      onSuccess: () => {
        // reset fields without nuking the whole form object
        form.prompt = ''
        form.required = true
        form.options = [{ label: '' }, { label: '' }, { label: '' }, { label: '' }]
        form.likert_min_label = 'Strongly disagree'
        form.likert_max_label = 'Strongly agree'
        form.likert_steps = 5
        form.numeric_min = null
        form.numeric_max = null
        showAdd.value = false
      },
    })
}

const moveQuestion = (id, direction) => {
  router.post(`/assessments/${props.assessment.id}/questions/${id}/move`, { direction }, { preserveScroll: true })
}

const deleteQuestion = (id) => {
  if (!confirm('Delete this question?')) return
  router.delete(`/assessments/${props.assessment.id}/questions/${id}`, { preserveScroll: true })
}

const isPublished = computed(() => props.assessment.status === 'published')

const publish = () => {
  router.post(`/assessments/${props.assessment.id}/publish`, {}, { preserveScroll: true })
}

const unpublish = () => {
  router.post(`/assessments/${props.assessment.id}/unpublish`, {}, { preserveScroll: true })
}

const visibleOptions = () =>
  form.options.filter(o => (o.label ?? '').trim().length > 0)
</script>

<template>
  <AuthenticatedLayout>
    <div class="space-y-6">
      <div class="flex items-start justify-between gap-4">
        <div>
          <h1 class="text-2xl font-medium text-[#0B1C2D]">{{ assessment.title }}</h1>
          <p class="text-sm text-gray-500">
            Status: {{ assessment.status }} · Questions: {{ assessment.questions.length }}
          </p>
        </div>

        <button
        v-if="assessment.status === 'draft'"
        class="rounded-xl bg-[#0B1C2D] px-4 py-2 text-sm text-white hover:opacity-90"
        @click="publish"
        >
        Publish
        </button>

       <button
        v-else
        class="rounded-xl border px-4 py-2 text-sm text-[#0B1C2D] hover:bg-gray-50"
        @click="unpublish"
        >
        Unpublish
        </button>

        <Link
        :href="`/assessments/${assessment.id}/results`"
        class="rounded-xl border px-4 py-2 text-sm text-[#0B1C2D] hover:bg-gray-50"
        >
        Results
        </Link>


        <div class="flex items-center gap-3">
          <button
            class="rounded-xl px-4 py-2 text-sm text-white"
            :class="isPublished ? 'bg-gray-300 cursor-not-allowed' : 'bg-[#FC4C00] hover:opacity-90'"
            :disabled="isPublished"
            @click="showAdd = !showAdd"
            >
            Add question
            </button>

          <Link href="/assessments" class="text-sm text-gray-600 hover:underline">Back</Link>
        </div>
      </div>

      <!-- Add question panel -->
      <div v-if="showAdd" class="rounded-2xl border bg-white p-6 space-y-5">
        <div class="flex items-center justify-between">
          <div class="text-sm text-gray-500">New question</div>
          <button class="text-sm text-gray-600 hover:underline" @click="showAdd = false">Close</button>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
          <div class="md:col-span-1">
            <label class="text-sm font-medium text-[#0B1C2D]">Type</label>
            <select v-model="form.type" class="mt-1 w-full rounded-xl border p-2">
              <option value="mcq">Multiple choice</option>
              <option value="likert">Likert scale</option>
              <option value="numeric">Numeric</option>
            </select>
          </div>

          <div class="md:col-span-2">
            <label class="text-sm font-medium text-[#0B1C2D]">Required</label>
            <div class="mt-2 flex items-center gap-2">
              <input id="required" type="checkbox" v-model="form.required" />
              <label for="required" class="text-sm text-gray-600">Candidate must answer</label>
            </div>
          </div>
        </div>

        <div>
          <label class="text-sm font-medium text-[#0B1C2D]">Prompt</label>
          <textarea v-model="form.prompt" rows="4" class="mt-1 w-full rounded-xl border p-2" placeholder="Write the question prompt..." />
          <div v-if="form.errors.prompt" class="mt-1 text-sm text-red-600">{{ form.errors.prompt }}</div>
        </div>

        <div v-if="Object.keys(form.errors).length" class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
        <div class="font-medium">Fix the following:</div>
        <ul class="mt-2 list-disc pl-5">
            <li v-for="(msg, key) in form.errors" :key="key">{{ msg }}</li>
        </ul>
        </div>


        <!-- MCQ options -->
        <div v-if="form.type === 'mcq'" class="space-y-3">
          <div class="text-sm font-medium text-[#0B1C2D]">Options (min 2)</div>
          <div class="grid gap-3">
            <input
              v-for="(opt, idx) in form.options"
              :key="idx"
              v-model="opt.label"
              class="w-full rounded-xl border p-2"
              :placeholder="`Option ${idx + 1}`"
            />
          </div>
          <div v-if="form.errors.options" class="text-sm text-red-600">{{ form.errors.options }}</div>
          <div v-if="form.errors['options.0.label']" class="text-sm text-red-600">
        {{ form.errors['options.0.label'] }}
        </div>

        </div>

        <!-- Likert -->
        <div v-if="form.type === 'likert'" class="grid md:grid-cols-3 gap-4">
          <div>
            <label class="text-sm font-medium text-[#0B1C2D]">Min label</label>
            <input v-model="form.likert_min_label" class="mt-1 w-full rounded-xl border p-2" />
          </div>
          <div>
            <label class="text-sm font-medium text-[#0B1C2D]">Max label</label>
            <input v-model="form.likert_max_label" class="mt-1 w-full rounded-xl border p-2" />
          </div>
          <div>
            <label class="text-sm font-medium text-[#0B1C2D]">Steps</label>
            <input v-model="form.likert_steps" type="number" min="3" max="10" class="mt-1 w-full rounded-xl border p-2" />
          </div>
        </div>

        <!-- Numeric -->
        <div v-if="form.type === 'numeric'" class="grid md:grid-cols-2 gap-4">
          <div>
            <label class="text-sm font-medium text-[#0B1C2D]">Min</label>
            <input v-model="form.numeric_min" type="number" class="mt-1 w-full rounded-xl border p-2" placeholder="Optional" />
          </div>
          <div>
            <label class="text-sm font-medium text-[#0B1C2D]">Max</label>
            <input v-model="form.numeric_max" type="number" class="mt-1 w-full rounded-xl border p-2" placeholder="Optional" />
          </div>
        </div>

        <button
          class="w-full rounded-xl bg-[#FC4C00] px-4 py-2 text-sm text-white hover:opacity-90 disabled:opacity-50"
          :disabled="form.processing"
          @click="submit"
        >
          Save question
        </button>
      </div>

      <!-- Questions list -->
      <div v-if="assessment.questions.length === 0" class="rounded-2xl border bg-[#F8FAFC] p-8 text-center">
        <div class="text-lg font-medium text-[#0B1C2D]">No questions yet</div>
        <p class="mt-2 text-sm text-gray-500 max-w-md mx-auto">
          Add MCQ, Likert, or Numeric questions to build your assessment.
        </p>
      </div>

      <div v-else class="space-y-3">
        <div
          v-for="q in assessment.questions"
          :key="q.id"
          class="rounded-2xl border bg-white p-5"
        >
          <div class="flex items-start justify-between gap-4">
            <div>
                <div class="text-sm text-gray-500">
                {{ q.type.toUpperCase() }} · {{ q.required ? 'Required' : 'Optional' }}
                </div>
                <div class="mt-2 text-sm text-[#0B1C2D] whitespace-pre-line">{{ q.prompt }}</div>
            </div>

            <div v-if="!isPublished" class="flex items-center gap-2">
            <div class="flex items-center gap-2">
                <button
                class="rounded-lg border px-3 py-1 text-sm text-gray-700 hover:bg-gray-50"
                @click="moveQuestion(q.id, 'up')"
                title="Move up"
                >
                ↑
                </button>
                <button
                class="rounded-lg border px-3 py-1 text-sm text-gray-700 hover:bg-gray-50"
                @click="moveQuestion(q.id, 'down')"
                title="Move down"
                >
                ↓
                </button>
                <button
                class="rounded-lg border px-3 py-1 text-sm text-red-700 hover:bg-red-50"
                @click="deleteQuestion(q.id)"
                title="Delete"
                >
                Delete
                </button>
            </div>
            </div>
            </div>

          <div v-if="q.type === 'mcq'" class="mt-4 grid gap-2">
            <div v-for="o in q.options" :key="o.id" class="text-sm text-gray-600">
              • {{ o.label }}
            </div>
          </div>

          <div v-else-if="q.type === 'likert'" class="mt-4 text-sm text-gray-600">
            Scale: {{ q.meta?.min_label ?? 'Min' }} → {{ q.meta?.max_label ?? 'Max' }}
            ({{ q.meta?.steps ?? 5 }} steps)
          </div>

          <div v-else-if="q.type === 'numeric'" class="mt-4 text-sm text-gray-600">
            Range:
            {{ (q.meta?.min ?? '—') }} to {{ (q.meta?.max ?? '—') }}
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
