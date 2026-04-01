<script setup>
import { Geolocation } from '@capacitor/geolocation'

const { ads, fetchAds } = useAds()
const loading = ref(true)
const error = ref('')

const { public: { APP_ENV } } = useRuntimeConfig()

const getPosition = async () => {

  console.log(APP_ENV);
  
  if (APP_ENV === 'mobile') {
    // Mobile : Capacitor Geolocation
    const permission = await Geolocation.requestPermissions()
    if (permission.location !== 'granted') {
      error.value = 'Permission de géolocalisation refusée'
      loading.value = false
      return
    }
    const position = await Geolocation.getCurrentPosition()
    return {
      lat: position.coords.latitude,
      lng: position.coords.longitude
    }
  } else {
    // Web : navigator.geolocation
    return new Promise((resolve, reject) => {
      navigator.geolocation.getCurrentPosition(
        pos => resolve({ lat: pos.coords.latitude, lng: pos.coords.longitude }),
        err => reject(err)
      )
    })
  }
}

onMounted(async () => {
  try {
    const position = await getPosition()

    console.log('Position récupérée :', position)

    await fetchAds(position.lat, position.lng)
  } catch (e) {
    error.value = 'Impossible de récupérer votre position'
  } finally {
    loading.value = false
  }
})
</script>

<template>
  <div class="min-h-screen bg-black text-white pb-8">
    <!-- Header -->
    <div class="sticky top-0 z-10 bg-black pt-10 pb-3 px-4 border-b border-gray-900">
      <h1 class="text-center text-xl font-black tracking-widest uppercase" style="color: #8b5cf6">Annonces</h1>
    </div>

    <!-- Loading -->
    <div v-if="loading" class="flex flex-col items-center justify-center mt-20 text-gray-600">
      <p class="text-sm animate-pulse">Récupération de votre position...</p>
    </div>

    <!-- Erreur -->
    <div v-else-if="error" class="flex flex-col items-center justify-center mt-20 px-6 text-center">
      <p class="text-4xl mb-4">📍</p>
      <p class="text-red-400 text-sm">{{ error }}</p>
    </div>

    <!-- Liste -->
    <div v-else class="mt-4 px-4 space-y-6">
      <div v-if="ads.length === 0" class="flex flex-col items-center justify-center mt-20 text-gray-600">
        <p class="text-4xl mb-4">🔍</p>
        <p class="text-sm">Aucune annonce trouvée</p>
      </div>
      <CardAd v-for="ad in ads" :key="ad.id" :ad="ad" :showLink="true" />
    </div>
  </div>
</template>