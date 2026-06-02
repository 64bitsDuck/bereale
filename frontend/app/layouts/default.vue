<script setup>
import { Icon } from '@iconify/vue'
import { onMounted } from 'vue'
import { useNotifications } from '~/composables/useNotifications'

const { requestPermission } = useNotifications()

onMounted(async () => {
  await requestPermission()
})
</script>

<template>
  <div class="pb-20">
    <slot />
    <!-- Bottom Nav -->
    <div class="fixed bottom-0 left-0 right-0 bg-black border-t border-gray-900 pb-6 pt-3 px-8 flex justify-around z-50">
        <NuxtLink to="/" class="flex flex-col items-center gap-1">
        <Icon icon="heroicons:home" class="text-white w-6 h-6" />
        <span class="text-xs text-gray-500">Accueil</span>
        </NuxtLink>
        <NuxtLink to="/posts" class="flex flex-col items-center gap-1">
        <Icon icon="heroicons:camera" class="text-white w-6 h-6" />
        <span class="text-xs text-gray-500">Feed</span>
        </NuxtLink>
        <NuxtLink to="/ads" class="flex flex-col items-center gap-1">
          <Icon icon="heroicons:map-pin" class="text-white w-6 h-6" />
          <span class="text-xs text-gray-500">Annonces</span>
        </NuxtLink>
        <NuxtLink to="/map" class="flex flex-col items-center gap-1">
          <Icon icon="heroicons:map" class="text-white w-6 h-6" />
          <span class="text-xs text-gray-500">Carte</span>
        </NuxtLink>
        <NuxtLink to="/account" class="flex flex-col items-center gap-1">
        <Icon icon="heroicons:user" class="text-white w-6 h-6" />
        <span class="text-xs text-gray-500">Compte</span>
        </NuxtLink>
    </div>
  </div>
</template>