<script setup>
import { router } from '@inertiajs/vue3'
import { computed, onBeforeUnmount, onMounted, ref } from 'vue'

/* -------------------- PROPS -------------------- */
const props = defineProps({
  assessment: Object,
  attempt: Object,
  questions: Array,
  answers: Object,
  server_now: String,
  expires_at: String,
})

/* -------------------- POLICY -------------------- */
const POLICY = {
  maxViolations: 3,
  fullscreenRequired: false,
  fullscreenExitAutoSubmit: true,

  soundEnabled: true,
  soundOnViolation: true,
  soundOnFinalMinute: true,
}

/* -------------------- AUDIO -------------------- */
let audioUnlocked = false
const unlockAudio = () => { audioUnlocked = true }

const beep = (frequency = 880, duration = 120) => {
  if (!POLICY.soundEnabled || !audioUnlocked) return
  try {
    const ctx = new (window.AudioContext || window.webkitAudioContext)()
    const osc = ctx.createOscillator()
    const gain = ctx.createGain()

    osc.frequency.value = frequency
    gain.gain.value = 0.03

    osc.connect(gain)
    gain.connect(ctx.destination)

    osc.start()
    setTimeout(() => {
      osc.stop()
      ctx.close()
    }, duration)
  } catch {}
}

/* -------------------- STATE -------------------- */
const idx = ref(0)
const local = ref({ ...props.answers })

const violations = ref(0)
const warning = ref(null)

const everFullscreen = ref(false)
const finalMinuteBeeped = ref(false)

/* -------------------- WARN -------------------- */
const warn = (message) => {
  warning.value = { message, ts: Date.now() }
  violations.value++

  if (POLICY.soundOnViolation) beep(660, 160)

  if (violations.value >= POLICY.maxViolations) {
    warning.value = { message: 'Too many violations. Submitting now.', ts: Date.now() }
    submit()
  }
}

/* -------------------- TIMER -------------------- */
const serverNowMs = new Date(props.server_now).getTime()
const skewMs = serverNowMs - Date.now()

const nowMs = ref(Date.now() + skewMs)
let tick = null

const expiresMs = computed(() =>
  props.expires_at ? new Date(props.expires_at).getTime() : null
)

const hasTimer = computed(() => !!expiresMs.value)
const secondsLeft = computed(() =>
  expiresMs.value ? Math.max(0, Math.floor((expiresMs.value - nowMs.value) / 1000)) : null
)

const fmtTime = (s) => {
  if (s == null) return '—'
  const m = Math.floor(s / 60)
  const r = s % 60
  return `${String(m).padStart(2, '0')}:${String(r).padStart(2, '0')}`
}

/* -------------------- QUESTION -------------------- */
const q = computed(() => props.questions[idx.value])

const answeredCount = computed(() =>
  props.questions.filter(q => local.value[q.id] !== undefined && local.value[q.id] !== '').length
)

const progressPct = computed(() =>
  props.questions.length ? Math.round((answeredCount.value / props.questions.length) * 100) : 0
)

/* -------------------- NETWORK -------------------- */
const postJson = async (url, payload) => {
  const res = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
    },
    body: JSON.stringify(payload),
  })

  if (res.status === 423) submit()
  return res.json().catch(() => ({}))
}

const saveAnswer = async (qid) => {
  await postJson(`/t/${props.assessment.id}/attempt/${props.attempt.id}/save`, {
    question_id: qid,
    answer: local.value[qid] ?? null,
  })
}

const submit = () => {
  router.post(`/t/${props.assessment.id}/attempt/${props.attempt.id}/submit`)
}

const sendEvent = async (type, meta = {}) => {
  await postJson(`/t/${props.assessment.id}/attempt/${props.attempt.id}/event`, {
    type,
    meta,
    occurred_at: new Date().toISOString(),
  })
}

/* -------------------- FULLSCREEN -------------------- */
const requestFullscreen = async () => {
  unlockAudio()
  try {
    const el = document.documentElement
    if (el.requestFullscreen) await el.requestFullscreen()
    else if (el.webkitRequestFullscreen) el.webkitRequestFullscreen()
    else return warn('Fullscreen not supported.')

    everFullscreen.value = true
    warning.value = null
    sendEvent('fullscreen_enter')
  } catch {
    warn('Fullscreen blocked. Click once and try again.')
    sendEvent('fullscreen_denied')
  }
}

const onFullscreenChange = () => {
  if (document.fullscreenElement) {
    everFullscreen.value = true
    return
  }
  if (!everFullscreen.value) return

  sendEvent('fullscreen_exit')
  if (POLICY.fullscreenExitAutoSubmit) submit()
  else warn('Fullscreen exited.')
}

/* -------------------- EVENTS -------------------- */
const onVisibility = () => {
  if (document.visibilityState === 'hidden') {
    sendEvent('visibility_hidden')
    warn('You left the test screen.')
  }
}

const onBlur = () => { sendEvent('blur'); warn('Focus lost.') }
const onCopy = () => { sendEvent('copy'); warn('Copying not allowed.') }
const onPaste = () => { sendEvent('paste'); warn('Pasting not allowed.') }

const onContextMenu = (e) => {
  e.preventDefault()
  sendEvent('contextmenu')
  warn('Right-click disabled.')
}

/* -------------------- NAV -------------------- */
const next = () => idx.value < props.questions.length - 1 && idx.value++
const prev = () => idx.value > 0 && idx.value--

/* -------------------- LIFECYCLE -------------------- */
onMounted(() => {
  window.addEventListener('click', unlockAudio, { once: true })

  tick = setInterval(() => {
    nowMs.value = Date.now() + skewMs

    if (hasTimer.value && secondsLeft.value === 0) submit()

    if (
      POLICY.soundOnFinalMinute &&
      hasTimer.value &&
      secondsLeft.value <= 60 &&
      !finalMinuteBeeped.value
    ) {
      finalMinuteBeeped.value = true
      beep(880, 200)
      setTimeout(() => beep(880, 200), 250)
    }
  }, 500)

  document.addEventListener('visibilitychange', onVisibility)
  window.addEventListener('blur', onBlur)
  document.addEventListener('copy', onCopy)
  document.addEventListener('paste', onPaste)
  document.addEventListener('contextmenu', onContextMenu)
  document.addEventListener('fullscreenchange', onFullscreenChange)
})

onBeforeUnmount(() => {
  clearInterval(tick)
  document.removeEventListener('visibilitychange', onVisibility)
  window.removeEventListener('blur', onBlur)
  document.removeEventListener('copy', onCopy)
  document.removeEventListener('paste', onPaste)
  document.removeEventListener('contextmenu', onContextMenu)
  document.removeEventListener('fullscreenchange', onFullscreenChange)
})
</script>

<template>
  <div class="min-h-screen bg-[#F8FAFC] p-4">
    <div class="mx-auto w-full max-w-3xl space-y-4">
      <!-- Top bar -->
      <div class="rounded-2xl border bg-white p-4 space-y-3">
        <div class="flex items-center justify-between gap-4">
          <div>
            <div class="text-xs text-gray-500">Tathmini · Talent, Quantified.</div>
            <div class="mt-1 text-sm font-medium text-[#0B1C2D]">{{ assessment.title }}</div>
          </div>

          <div class="text-right">
            <div class="text-xs text-gray-500">Time left</div>
            <div class="text-sm font-medium text-[#0B1C2D]">
              {{ hasTimer ? fmtTime(secondsLeft) : 'No limit' }}
            </div>
          </div>
        </div>

        <div class="space-y-1">
          <div class="flex items-center justify-between text-xs text-gray-500">
            <span>Progress</span>
            <span>{{ answeredCount }} / {{ questions.length }}</span>
          </div>
          <div class="h-2 w-full rounded-full bg-[#F8FAFC] border overflow-hidden">
            <div class="h-2 bg-[#FC4C00]" :style="{ width: progressPct + '%' }"></div>
          </div>
        </div>

        <div class="flex items-center justify-between gap-3">
          <button class="rounded-xl border px-3 py-2 text-sm text-[#0B1C2D] hover:bg-gray-50" @click="requestFullscreen">
            Go fullscreen
          </button>
          <button class="rounded-xl bg-[#FC4C00] px-4 py-2 text-sm text-white hover:opacity-90" @click="submit">
            Submit
          </button>
        </div>
      </div>

      <div v-if="warning" class="rounded-2xl border border-orange-200 bg-orange-50 p-4">
        <div class="text-sm font-medium text-[#0B1C2D]">Warning</div>
        <div class="mt-1 text-sm text-gray-700">{{ warning.message }}</div>
        <div class="mt-2 text-xs text-gray-500">
            Violations: {{ violations }} / {{ POLICY.maxViolations }}
        </div>
        </div>


      <!-- Question card -->
      <div v-if="q" class="rounded-2xl border bg-white p-6 space-y-4">
        <div class="text-sm text-gray-500">
          Question {{ idx + 1 }} of {{ questions.length }} · {{ q.type.toUpperCase() }}
        </div>

        <div class="text-sm text-[#0B1C2D] whitespace-pre-line">{{ q.prompt }}</div>

        <!-- MCQ -->
        <div v-if="q.type === 'mcq'" class="space-y-2">
          <label v-for="o in q.options" :key="o.id" class="flex items-center gap-2 text-sm text-gray-700">
            <input
              type="radio"
              :name="`q_${q.id}`"
              :value="o.label"
              v-model="local[q.id]"
              @change="saveAnswer(q.id)"
            />
            <span>{{ o.label }}</span>
          </label>
        </div>

        <!-- Likert -->
        <div v-else-if="q.type === 'likert'" class="space-y-2">
          <div class="flex justify-between text-xs text-gray-500">
            <span>{{ q.meta?.min_label ?? 'Min' }}</span>
            <span>{{ q.meta?.max_label ?? 'Max' }}</span>
          </div>

          <div class="flex flex-wrap items-center gap-3">
            <label v-for="n in (q.meta?.steps ?? 5)" :key="n" class="flex items-center gap-1 text-sm text-gray-700">
              <input type="radio" :name="`q_${q.id}`" :value="n" v-model="local[q.id]" @change="saveAnswer(q.id)" />
              <span>{{ n }}</span>
            </label>
          </div>
        </div>

        <!-- Numeric -->
        <div v-else-if="q.type === 'numeric'" class="space-y-2">
          <input
            type="number"
            class="w-full rounded-xl border p-2"
            v-model="local[q.id]"
            @change="saveAnswer(q.id)"
            placeholder="Enter a number"
          />
          <div class="text-xs text-gray-500">
            Range: {{ q.meta?.min ?? '—' }} to {{ q.meta?.max ?? '—' }}
          </div>
        </div>

        <!-- Nav -->
        <div class="flex items-center justify-between pt-2">
          <button
            class="rounded-xl border px-4 py-2 text-sm text-[#0B1C2D] hover:bg-gray-50 disabled:opacity-50"
            :disabled="idx === 0"
            @click="prev"
          >
            Previous
          </button>

          <button
            class="rounded-xl border px-4 py-2 text-sm text-[#0B1C2D] hover:bg-gray-50 disabled:opacity-50"
            :disabled="idx === questions.length - 1"
            @click="next"
          >
            Next
          </button>
        </div>
      </div>
    </div>
  </div>
</template>
