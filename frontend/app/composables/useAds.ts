import { ref } from 'vue'

interface Ad {
  id: number
  title: string
  description: string
  image: string | null
  city: string
  lat: number
  lng: number
  distance?: number
  user_id: number
  created_at: string
  user: {
    id: number
    firstname: string
    lastname: string
  }
}

export const useAds = () => {
  const ads = ref<Ad[]>([])
  const ad = ref<Ad | null>(null)
  const { public: { APP_ENV, WEBAPI_URL, APPAPI_URL } } = useRuntimeConfig()
  const apiUrl = APP_ENV === 'mobile' ? APPAPI_URL : WEBAPI_URL

  // Get all ads sorted by distance
  const fetchAds = async (lat: number, lng: number) => {
    const response = await $fetch(`${apiUrl}/api/ads?lat=${lat}&lng=${lng}`) as any
    ads.value = response.data
  }

  // Get a single ad
  const fetchAd = async (id: string) => {
    ad.value = await $fetch(`${apiUrl}/api/ads/${id}`) as any
  }

  // Get authenticated user's ads
  const fetchUserAds = async () => {
    const response = await $fetch(`${apiUrl}/api/user/ads`, {
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    }) as any
    ads.value = response.data
  }

  // Create an ad
  const createAd = async (data: object) => {
    const newAd = await $fetch(`${apiUrl}/api/user/ads`, {
      method: 'POST',
      body: data,
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    }) as any
    ads.value.push(newAd)
    return newAd
  }

  // Update an ad
  const updateAd = async (id: string, data: object) => {
    const updatedAd = await $fetch(`${apiUrl}/api/user/ads/${id}`, {
      method: 'PUT',
      body: data,
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    }) as any
    const index = ads.value.findIndex(a => a.id === Number(id))
    if (index !== -1) ads.value[index] = updatedAd
    if (ad.value?.id === Number(id)) ad.value = updatedAd
    return updatedAd
  }

  // Delete an ad
  const deleteAd = async (id: string) => {
    await $fetch(`${apiUrl}/api/user/ads/${id}`, {
      method: 'DELETE',
      headers: { Authorization: `Bearer ${localStorage.getItem('token')}` }
    })
    ads.value = ads.value.filter(a => a.id !== Number(id))
    if (ad.value?.id === Number(id)) ad.value = null
  }

  return { ads, ad, fetchAds, fetchAd, fetchUserAds, createAd, updateAd, deleteAd }
}