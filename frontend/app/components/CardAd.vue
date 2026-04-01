<script setup>
const props = defineProps({
  ad: { type: Object, required: true },
  showLink: { type: Boolean, default: true }
})
</script>

<template>
  <div class="rounded-3xl overflow-hidden bg-gray-950 border border-gray-800">
    <!-- Image -->
    <div class="relative bg-gray-900 aspect-video">
      <img v-if="ad.image" :src="ad.image" class="w-full h-full object-cover" />
      <div v-else class="w-full h-full flex items-center justify-center text-gray-700 text-sm">Pas d'image</div>
    </div>

    <!-- Infos -->
    <div class="p-4">
      <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-bold px-3 py-1 rounded-full" style="background-color: #4c1d95">
          {{ ad.city }}
        </span>
        <span v-if="ad.distance !== undefined" class="text-xs text-gray-400">
          📍 {{ Math.round(ad.distance) }} km
        </span>
      </div>

      <h2 class="font-black text-base mt-2">{{ ad.title }}</h2>
      <p class="text-gray-400 text-sm mt-1 leading-relaxed line-clamp-2">{{ ad.description }}</p>

      <div class="flex items-center justify-between mt-4">
        <div class="flex items-center gap-2">
          <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white" style="background-color: #4c1d95">
            {{ ad.user.firstname[0] }}{{ ad.user.lastname[0] }}
          </div>
          <span class="text-gray-500 text-xs">{{ ad.user.firstname }} {{ ad.user.lastname }}</span>
        </div>
        <NuxtLink v-if="showLink" :to="'/ads/' + ad.id" class="text-xs font-semibold px-4 py-2 rounded-full" style="background-color: #7c3aed">
          Voir →
        </NuxtLink>
      </div>
    </div>
  </div>
</template>