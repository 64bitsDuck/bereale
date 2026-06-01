<script setup lang="ts">
import { GoogleMap } from '@capacitor/google-maps'
import { Geolocation } from '@capacitor/geolocation'
import { ref, onMounted, onUnmounted, nextTick } from 'vue'

const { public: { GOOGLE_MAPS_API_KEY, APP_ENV } } = useRuntimeConfig()
const { ads, fetchAds } = useAds()

const mapRef = ref<HTMLElement | null>(null)
let map: GoogleMap | null = null
const loading = ref(true)
const error = ref('')
const selectedAd = ref<any>(null)
const routeInfo = ref<any>(null)
const userPosition = ref<{ lat: number; lng: number } | null>(null)
let currentPolylineIds: string[] = []

const initMap = async () => {
  try {
    // Get user position
    let lat, lng
    if (APP_ENV === 'mobile') {
      await Geolocation.requestPermissions()
      const position = await Geolocation.getCurrentPosition({
        timeout: 90000,
        enableHighAccuracy: true,
      })
      lat = position.coords.latitude
      lng = position.coords.longitude
    } else {
      const position = await new Promise<GeolocationPosition>((resolve, reject) => {
  navigator.geolocation.getCurrentPosition(resolve, reject)
      })
      lat = position.coords.latitude
      lng = position.coords.longitude
    }

    userPosition.value = { lat, lng }

    // Fetch nearby ads
    await fetchAds(lat, lng)
    console.log('Ads fetched:', JSON.stringify(ads.value))

    // Create map
    if (!mapRef.value) {
      throw new Error('Map element not found')
    }
    map = await GoogleMap.create({
      id: 'beRealeMap',
      element: mapRef.value!,
      apiKey: GOOGLE_MAPS_API_KEY,
      config: {
        center: { lat, lng },
        zoom: 12,
      },
    })

    // Add user marker
    await map.addMarker({
      coordinate: { lat, lng },
      title: 'Vous êtes ici',
      tintColor: { r: 124, g: 58, b: 237, a: 1 },
    })

    // Add ads markers
    const adsList = Array.isArray(ads.value) ? ads.value : []
    for (const ad of adsList) {
      await map.addMarker({
        coordinate: { lat: ad.lat, lng: ad.lng },
        title: ad.title,
        snippet: `${ad.city} — ${Math.round(ad.distance ?? 0)} km`,
      })
    }

    // Listen for marker clicks
    await map.setOnMarkerClickListener(async (marker) => {
      const clicked = ads.value.find(
        a => a.lat === marker.latitude && a.lng === marker.longitude
      )
      if (clicked) {
        selectedAd.value = clicked
        await getRoute(lat, lng, clicked.lat, clicked.lng)
      }
    })

  } catch (e) {
    error.value = 'Impossible d\'initialiser la carte'
    console.error(e)
  } finally {
    loading.value = false
  }
}

const getRoute = async (lat1: number, lng1: number, lat2: number, lng2: number) => {
  try {
    const response: any = await $fetch(
      `https://maps.googleapis.com/maps/api/directions/json?origin=${lat1},${lng1}&destination=${lat2},${lng2}&key=${GOOGLE_MAPS_API_KEY}&language=fr`
    )
    if (response.routes?.length > 0) {
      const route = response.routes[0];
      const leg = route.legs[0];
      
      routeInfo.value = {
        distance: leg.distance.text,
        duration: leg.duration.text,
      }

      if (currentPolylineIds.length > 0 && map) {
        await map.removePolylines(currentPolylineIds);
        currentPolylineIds = [];
      }

      if (route.overview_polyline?.points && map) {
        const path = decodePolyline(route.overview_polyline.points);
        currentPolylineIds = await map.addPolylines([{
          path: path,
          strokeColor: '#8b5cf6',
          strokeWeight: 5,
        }]);
      }
    }
  } catch (e) {
    console.error('Route error', e)
  }
}

const decodePolyline = (encoded: string) => {
  const poly = [];
  let index = 0, len = encoded.length;
  let lat = 0, lng = 0;

  while (index < len) {
    let b, shift = 0, result = 0;
    do {
      b = encoded.charCodeAt(index++) - 63;
      result |= (b & 0x1f) << shift;
      shift += 5;
    } while (b >= 0x20);
    let dlat = ((result & 1) != 0 ? ~(result >> 1) : (result >> 1));
    lat += dlat;

    shift = 0;
    result = 0;
    do {
      b = encoded.charCodeAt(index++) - 63;
      result |= (b & 0x1f) << shift;
      shift += 5;
    } while (b >= 0x20);
    let dlng = ((result & 1) != 0 ? ~(result >> 1) : (result >> 1));
    lng += dlng;

    poly.push({ lat: lat / 1e5, lng: lng / 1e5 });
  }
  return poly;
}

const closePopup = async () => {
  selectedAd.value = null;
  routeInfo.value = null;
  if (currentPolylineIds.length > 0 && map) {
    await map.removePolylines(currentPolylineIds);
    currentPolylineIds = [];
  }
}

onMounted(async () => {
  await nextTick()
  await new Promise(resolve => setTimeout(resolve, 500))
  await initMap()
})

onUnmounted(async () => {
  if (map) await map.destroy()
})
</script>

<template>
  <div class="min-h-screen text-white">
    <!-- Header -->
    <div class="sticky top-0 z-10 bg-black pt-10 pb-3 px-4 border-b border-gray-900">
      <h1 class="text-center text-xl font-black tracking-widest uppercase" style="color: #8b5cf6">Carte</h1>
    </div>

    <!-- Loading overlay par dessus la carte -->
    <div v-if="loading" class="absolute inset-0 z-30 bg-black flex flex-col items-center justify-center">
      <p class="text-sm animate-pulse text-gray-400">Chargement de la carte...</p>
    </div>

    <div v-if="error" class="flex flex-col items-center justify-center mt-20 px-6 text-center bg-black">
      <p class="text-4xl mb-4">🗺️</p>
      <p class="text-red-400 text-sm">{{ error }}</p>
    </div>

    <!-- La carte est toujours dans le DOM -->
    <div class="relative">
      <capacitor-google-map
        ref="mapRef"
        id="beRealeMap"
        style="display: block; width: 100%; height: 80vh; background: transparent;"
      />

      <!-- Popup annonce sélectionnée -->
      <div v-if="selectedAd" class="absolute bottom-4 left-4 right-4 rounded-3xl bg-gray-950 border border-gray-800 p-4 z-20">
        <div class="flex items-center justify-between mb-2">
          <span class="text-xs font-bold px-3 py-1 rounded-full" style="background-color: #4c1d95">
            {{ selectedAd.city }}
          </span>
          <button @click="closePopup" class="text-gray-500 text-xs">✕</button>
        </div>
        <h2 class="font-black text-base">{{ selectedAd.title }}</h2>
        <p class="text-gray-400 text-sm mt-1 line-clamp-2">{{ selectedAd.description }}</p>

        <div v-if="routeInfo" class="flex gap-4 mt-3 pt-3 border-t border-gray-800">
          <div class="flex flex-col items-center">
            <span class="text-xs text-gray-500">Distance</span>
            <span class="font-bold text-sm" style="color: #8b5cf6">{{ routeInfo.distance }}</span>
          </div>
          <div class="flex flex-col items-center">
            <span class="text-xs text-gray-500">Durée</span>
            <span class="font-bold text-sm" style="color: #8b5cf6">{{ routeInfo.duration }}</span>
          </div>
        </div>

        <NuxtLink :to="'/ads/' + selectedAd.id" class="mt-3 w-full py-2 rounded-full font-bold text-sm text-center block" style="background-color: #7c3aed">
          Voir l'annonce →
        </NuxtLink>
      </div>
    </div>
  </div>
</template>