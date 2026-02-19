<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Head title="Яндекс Карты Интегрция" />
    <div
        class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white"
    >
        <div>
            <div class="pb-6 max-w-xl mx-auto">
                <b>Тестовое задание: Интеграция с Яндекс Картами</b> <br>
                Инструмент для отображения отзывов о компании непосредственно с её карточки в Яндекс Картах.
            </div>
            <div class="pb-2 border-2 border-gray-300 p-4 rounded-lg">
                <div class="pb-2">
                <Link
                        :href="route('login')"
                        class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500"
                        >Войти</Link
                    >
                </div>
                <div>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500"
                        >Зарегистрироваться</Link
                    >
                </div>
            </div>
            
        </div>
    

        
    </div>
</template>

<style>
</style>
