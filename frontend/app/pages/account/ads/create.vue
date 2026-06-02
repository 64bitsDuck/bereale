<script setup>
import { ref } from 'vue'
import { Geolocation } from '@capacitor/geolocation'

definePageMeta({ middleware: 'auth' })

const { createAd } = useAds()
const { public: { APP_ENV } } = useRuntimeConfig()

const title = ref('')
const description = ref('')
const city = ref('')
const loading = ref(false)

const submit = async () => {
  if (!title.value.trim() || !city.value.trim()) return
  loading.value = true

  try {
    let lat = 0
    let lng = 0

    if (APP_ENV === 'mobile') {
      await Geolocation.requestPermissions()
      const position = await Geolocation.getCurrentPosition({ enableHighAccuracy: true })
      lat = position.coords.latitude
      lng = position.coords.longitude
    } else {
      const position = await new Promise((resolve, reject) => {
        navigator.geolocation.getCurrentPosition(resolve, reject)
      })
      lat = position.coords.latitude
      lng = position.coords.longitude
    }

    await createAd({
      title: title.value,
      description: description.value,
      city: city.value,
      lat: lat,
      lng: lng
    })

    navigateTo('/account/ads')
  } catch (error) {
    console.error('Failed to capture coordinates:', error)
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="min-h-screen bg-black text-white">
    <div class="sticky top-0 z-10 bg-black pt-10 pb-3 px-4 border-b border-gray-900 flex items-center gap-3">
      <NuxtLink to="/account/ads" class="text-gray-400 text-lg">←</NuxtLink>
      <h1 class="text-lg font-black tracking-widest uppercase" style="color: #8b5cf6">Nouvelle Annonce</h1>
    </div>

    <div class="p-4 mt-4 space-y-4">
      <div>
        <label class="block text-xs font-bold uppercase text-gray-500 mb-2">Titre</label>
        <input v-model="title" type="text" class="w-full bg-gray-900 border border-gray-800 text-white rounded-xl px-4 py-3 text-sm outline-none focus:border-purple-600" placeholder="Ex: Studio centre-ville" />
      </div>

      <div>
        <label class="block text-xs font-bold uppercase text-gray-500 mb-2">Ville</label>
        <input v-model="city" type="text" class="w-full bg-gray-900 border border-gray-800 text-white rounded-xl px-4 py-3 text-sm outline-none focus:border-purple-600" placeholder="Ex: Nice" />
      </div>

      <div>
        <label class="block text-xs font-bold uppercase text-gray-500 mb-2">Description</label>
        <textarea v-model="description" rows="4" class="w-full bg-gray-900 border border-gray-800 text-white rounded-xl p-4 text-sm resize-none outline-none focus:border-purple-600" placeholder="Détails de l'annonce..."></textarea>
      </div>

      <button 
        @click="submit" 
        :disabled="loading || !title.trim() || !city.trim()"
        class="w-full py-4 rounded-full font-black text-sm tracking-wider uppercase disabled:opacity-50 mt-4" 
        style="background-color: #7c3aed"
      >
        {{ loading ? 'Géolocalisation...' : 'Publier' }}
      </button>
    </div>
  </div>
</template>