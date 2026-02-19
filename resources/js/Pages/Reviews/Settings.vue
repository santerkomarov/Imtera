<script setup>
import { ref, onMounted } from 'vue'
import ReviewsLayout from '@/Layouts/ReviewsLayout.vue'
import { router } from '@inertiajs/vue3'

const STORAGE_KEY = 'yandex:reviews'
const url = ref('')
const saving = ref(false)
const error = ref('')
const state = ref(null)

onMounted(() => {
  try {
    const raw = localStorage.getItem(STORAGE_KEY)
    if (raw) state.value = JSON.parse(raw)
    if (state.value?.source?.url) url.value = state.value.source.url
  } catch {
    //
  }
  url.value = '';
})

function saveToStorage(payload) {
  state.value = payload
  localStorage.setItem(STORAGE_KEY, JSON.stringify(payload))
}

async function onSave() {
  error.value = ''
  saving.value = true

  clearSettings();

  try {
    const resp = await window.axios.get('/reviews/fetch', {
      params: {
        url: url.value,
        page: '1',
      },
    })

    const reviews = resp.data?.reviews ?? []
        
    saveToStorage({
      meta: resp.data?.meta ?? null,
      reviews,
      savedAt: new Date().toISOString(),
    })

    // Переходим на страницу отзывов
    router.visit(route('reviews.list'))
  } catch (e) {
    error.value = 'Ошибка запроса' + e
  } finally {
    saving.value = false
  }
}

const clearSettings = () => {
  window.localStorage.removeItem(STORAGE_KEY);
  state.value = null;     
};

</script>

<template>
  <ReviewsLayout>
    <div class="max-w-5xl mx-auto p-6">
      <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="text-lg font-semibold text-gray-900">Подключить Яндекс</div>

        <div class="mt-2 text-sm text-gray-500">
          Укажите ссылку на Яндекc. Ссылка должна быть с карточки компании на карте по шаблону:
          <div>
            <a class="text-blue-600" href="https://yandex.ru/maps/org/pyatyorochka/97179401004/?ll=49.672200%2C58.611208&z=17">
              <span class="font-black">https://yandex.ru/maps/org/pyatyorochka/97179401004/</span>?ll=49.672200%2C58.611208&z=17
            </a>
          </div>
          
        </div>

        <div class="mt-4">
          <input
            v-model.trim="url"
            type="text"
            class="w-full h-10 rounded-md border border-gray-300 px-3 text-sm disabled:bg-gray-100"
            placeholder="Вставьте ссылку на отзывы в Яндексе"
            :disabled="false"
          />
        </div>

        <div class="mt-4 flex items-center gap-3">
          <button
            type="button"
            class="inline-flex items-center justify-center h-9 px-4 rounded-md bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 disabled:opacity-60"
            :disabled="false"
            @click="onSave"
          >
            {{ saving ? 'Сохранение…⏳' : 'Сохранить' }}
          </button>

          <div v-if="error" class="text-sm text-red-600">
            {{ error }}
          </div>
        </div>
      </div>
    </div>
  </ReviewsLayout>
</template>
