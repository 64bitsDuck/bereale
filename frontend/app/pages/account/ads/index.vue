<script setup>
import { onMounted } from 'vue'

definePageMeta({ middleware: 'auth' })

const { ads, fetchUserAds, deleteAd } = useAds()

onMounted(async () => {
  await fetchUserAds()
})
</script>

<template>
  <div class="min-h-screen bg-black text-white pb-8">
    <div class="sticky top-0 z-10 bg-black pt-10 pb-3 px-4 border-b border-gray-900 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <NuxtLink to="/account" class="text-gray-400 text-lg">←</NuxtLink>
        <h1 class="text-lg font-black tracking-widest uppercase" style="color: #8b5cf6">Mes Annonces</h1>
      </div>
      <NuxtLink to="/account/ads/create" class="text-xs font-bold px-4 py-2 rounded-full" style="background-color: #7c3aed">
        + Créer
      </NuxtLink>
    </div>

    <div class="mt-4 px-4 space-y-4">
      <div v-for="item in ads" :key="item.id" class="p-4 bg-gray-950 border border-gray-800 rounded-2xl flex items-center justify-between">
        <div>
          <h2 class="font-bold text-sm">{{ item.title }}</h2>
          <p class="text-xs text-gray-500 mt-1">{{ item.city }}</p>
        </div>
        <button @click="deleteAd(item.id.toString())" class="text-xs text-red-500 font-semibold px-3 py-1 rounded-full border border-red-900/50 bg-red-950/20">
          Supprimer
        </button>
      </div>
      <p v-if="ads.length === 0" class="text-sm text-gray-600 italic text-center mt-8">Vous n'avez publié aucune annonce.</p>
    </div>
  </div>
</template>