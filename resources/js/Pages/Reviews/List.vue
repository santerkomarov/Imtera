<script setup>
import ReviewsLayout from '@/Layouts/ReviewsLayout.vue'
import { computed, onMounted, ref } from 'vue'

const STORAGE_KEY = 'yandex:reviews'
const state = ref(null)
const sort = ref('newest')
const page = ref(1)
const isReviews = ref(true);
let totalPages = 0;
let baseUrl = '';
const isLoading = ref(false);
const meta = computed(() => state.value?.meta ?? null)
const rawReviews = computed(() => Array.isArray(state.value?.reviews) ? state.value.reviews : []);

const sortedReviews = computed(() => {
  const reviews = [...rawReviews.value];   
  if (sort.value === 'newest') {
    return reviews.sort((a, b) => {
      const dateA = new Date(a.updatedTime || 0);
      const dateB = new Date(b.updatedTime || 0);
      return dateB - dateA; 
    });
  } 
  if (sort.value === 'relevance') {
    return reviews.sort((a, b) => (a.position ?? 0) - (b.position ?? 0));
  }
  return reviews;
});

onMounted(() => {
  const raw = localStorage.getItem(STORAGE_KEY)
  if (raw) state.value = JSON.parse(raw)

  totalPages = state.value?.meta.totalPages
  baseUrl = state.value?.meta.baseUrl;
  isReviews.value = state.value?.reviews.length > 0;
})

function changePage(p) {  
  const newPage = Math.min(Math.max(1, p), totalPages)
  if (newPage !== page.value) {
    page.value = newPage
    // Загружаем новые данные при смене страницы
    fetchReviews() 
  }
}

async function fetchReviews() {
  isLoading.value = true
  try {
    // К URL добавляем параметр страницы
    const targetUrl = `${baseUrl}?page=${page.value}`  
    const response = await window.axios.get('/reviews/fetch', {
      params: {
        url: targetUrl,
        page: page.value,
      },
    })

    const reviews = response.data?.reviews ?? []
    response.data?.reviews.length == 0 ? isReviews.value = false : isReviews.value = true;

    saveToLocalStorage({
      data: response.data?.data ?? '',
      meta: response.data?.meta ?? null,
      reviews,
      savedAt: new Date().toISOString(),
    })
    
  } catch (error) {
    console.error("Ошибка при загрузке:", error)
  } finally {
    isLoading.value = false
  }
}

function saveToLocalStorage(payload) {
  state.value = payload
  localStorage.setItem(STORAGE_KEY, JSON.stringify(payload))
}
</script>

<template>
  <ReviewsLayout>
    <div class="max-w-6xl mx-auto p-6 bg-white">
      <div v-if="!isReviews" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="mt-2 text-sm text-gray-500">
          Отзывов нет
        </div>
      </div>

      <div v-if="isReviews" class="flex gap-6">
        <div class="flex-1">
          <div class="flex items-center justify-between">
            <div class="text-xl font-semibold text-gray-900">
              Отзывы
            </div>
            <div class="flex items-center gap-3">
              <select v-model="sort" class="h-9 rounded-md border border-gray-300 px-2 text-sm pr-7">
                <option value="newest">Сначала новые</option>
                <option value="relevance">По релевантности</option>
              </select>
            </div>
          </div>

          <div class="mt-4 space-y-4">
            <div
              v-for="review in sortedReviews"
              :key="review.updatedTime"
              class="rounded-lg shadow-sm border border-gray-200 p-3"
            >
              <div class="rounded-sm bg-gray-50 p-1">
                <div class="flex items-start justify-between gap-4">
                  <div class="text-sm text-gray-500">
                    {{ review.date }}
                  </div>
                  <div class="text-yellow-500 text-sm whitespace-nowrap">
                    <span v-for="i in 5" :key="i">
                      {{ i <= (review.rating ?? 0) ? '★' : '☆' }}                    
                    </span>
                  </div>
                </div>

                <div class="mt-2 text-sm font-semibold text-gray-900">
                  {{ review.author || '' }}
                </div>
                <div class="mt-2 text-sm text-gray-800 whitespace-pre-line">
                  {{ review.text || '' }}
                </div>

              </div>
            </div>
          </div>         
        </div>

        <!-- рейтинг + количество отзывов -->
        <div v-if="isReviews" class="w-72">
          <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
            <div class="text-4xl font-semibold text-gray-900">
              {{ meta?.rating ?? '—' }}
              <span v-for="i in 5" :key="i" class="inline-block ml-1">
                <img v-if="i <= (meta?.rating ?? 0)" src="/images/star.png" class="w-6 h-6 inline">
                <img v-else  src="/images/star_0.png"  class="w-6 h-6 inline">
              </span>
            </div>

            <hr class="my-4">

            <div class="mt-2 text-sm text-gray-600">
              Всего отзывов:
              <span class="font-semibold text-gray-900">{{ meta?.reviewsCount ?? '—' }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- пагинация -->
    <div v-if="state" class="mt-6 flex items-center gap-2">
      <button 
        class="px-3 py-1.5 rounded-md border text-sm" 
        :disabled="page===1  || isLoading" 
        @click="changePage(page-1)"
      >
        Назад
      </button>
      <div class="text-sm text-gray-600">
        {{ page }} / {{ totalPages }}
      </div>
      <button 
        class="px-3 py-1.5 rounded-md border text-sm" 
        :disabled="page===totalPages  || isLoading" 
        @click="changePage(page+1)"
      >
        Вперёд
      </button>
      <div v-if="isLoading"> ⏳ загрузка отзывов</div>
    </div>
  </ReviewsLayout>
</template>
