<script setup>
const route = useRoute()
const { ad, fetchAd } = useAds()

onMounted(async () => {
  await fetchAd(route.params.id)
})
</script>

<template>
  <div class="min-h-screen bg-black text-white" v-if="ad">
    <!-- Header -->
    <div class="sticky top-0 z-10 bg-black pt-10 pb-3 px-4 border-b border-gray-900 flex items-center gap-3">
      <NuxtLink to="/ads" class="text-gray-400 text-lg">←</NuxtLink>
      <h1 class="text-lg font-black tracking-widest uppercase" style="color: #8b5cf6">Annonce</h1>
    </div>

    <!-- Image -->
    <div class="relative bg-gray-900 aspect-video">
      <img v-if="ad.image" :src="ad.image" class="w-full h-full object-cover" />
      <div v-else class="w-full h-full flex items-center justify-center text-gray-700 text-sm">Pas d'image</div>
    </div>

    <!-- Contenu -->
    <div class="p-4">
      <div class="flex items-center justify-between mb-3">
        <span class="text-xs font-bold px-3 py-1 rounded-full" style="background-color: #4c1d95">
          {{ ad.city }}
        </span>
        <span v-if="ad.distance !== undefined" class="text-xs text-gray-400">
          📍 {{ Math.round(ad.distance) }} km
        </span>
      </div>

      <h1 class="font-black text-xl mt-2">{{ ad.title }}</h1>
      <p class="text-gray-300 mt-3 leading-relaxed">{{ ad.description }}</p>

      <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-900">
        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold text-white" style="background-color: #4c1d95">
          {{ ad.user.firstname[0] }}{{ ad.user.lastname[0] }}
        </div>
        <div>
          <p class="font-bold text-sm">{{ ad.user.firstname }} {{ ad.user.lastname }}</p>
          <p class="text-gray-500 text-xs">{{ new Date(ad.created_at).toLocaleDateString('fr-FR') }}</p>
        </div>
      </div>
    </div>
  </div>

  <div v-else class="min-h-screen bg-black flex items-center justify-center">
    <p class="text-gray-600 text-sm animate-pulse">Chargement...</p>
  </div>
</template>