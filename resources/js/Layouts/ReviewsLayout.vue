<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const { props } = usePage()
const userName = computed(() => props.auth.user?.name)
const isActive = (link) => route().current(link)
</script>

<template>
  <div class="min-h-screen bg-gray-100 flex">
    <aside class="w-64 bg-gray-50 border-r border-gray-200">
      <div class="p-6">
        <div class="flex items-center gap-2">
          <div class="font-semibold text-gray-900">
            <img src="/images/logo.png" alt="Логотип"></img>
          </div>
        </div>

        <div class="mt-6 font-medium text-gray-700">Название аккаунта</div>
        <div class="mt-1 font-medium text-gray-700">{{ userName }}</div>
      </div>

      <nav class="px-3 pb-6">
        <div class="mt-2">
          <div class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">
            ⚙️Отзывы
          </div>

          <div class="mt-2 space-y-1">
            <Link
              :href="route('reviews.list')"
              class="flex items-center gap-2 px-3 py-2 rounded-md text-sm"
              :class="isActive('reviews.list') ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900'"
            >
              Отзывы
            </Link>

            <Link
              :href="route('reviews.settings')"
              class="flex items-center gap-2 px-3 py-2 rounded-md text-sm"
              :class="isActive('reviews.settings') ? 'bg-gray-100 text-gray-900' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900'"
            >
              Настройка
            </Link>
          </div>
        </div>
      </nav>
    </aside>

    <div class="flex-1 min-w-0">
      <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-end px-6">
        <Link
          :href="route('logout')"
          method="post"
          as="button"
          class="text-sm text-gray-600 hover:text-gray-900"
        >
          <img src="/images/icon_exit.png" alt="exit"></img>
        </Link>
      </header>

      <main class="p-6 bg-white">
        <slot />
      </main>
    </div>
  </div>
</template>
