<script setup>
const { public: { APP_ENV, WEBAPI_URL, APPAPI_URL } } = useRuntimeConfig()
const apiUrl = APP_ENV === 'mobile' ? APPAPI_URL : WEBAPI_URL

const { user, token, fetchUser } = useAuth()

const form = reactive({
  firstname: '',
  lastname: '',
  email: ''
})

onMounted(() => {
  if (user.value) {
    form.firstname = user.value.firstname
    form.lastname = user.value.lastname
    form.email = user.value.email
  }
})

const updateProfile = async () => {
  await fetch(`${apiUrl}/api/user`, {
    method: 'PUT',
    headers: {
      'Content-Type': 'application/json',
      Authorization: `Bearer ${token.value}`
    },
    body: JSON.stringify(form)
  })
  await fetchUser()
  alert('Profil mis à jour')
}

const passwordForm = reactive({
  current_password: '',
  password: '',
  password_confirmation: ''
})

const updatePassword = async () => {
  if (!token.value) {
    alert('Session expirée, veuillez vous reconnecter.')
    return
  }

  try {
    const res = await fetch(`${apiUrl}/api/user/password`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${token.value}`
      },
      body: JSON.stringify(passwordForm)
    })

    if (res.ok) {
      alert('Mot de passe modifié')
      passwordForm.current_password = ''
      passwordForm.password = ''
      passwordForm.password_confirmation = ''
    } else {
      const errorData = await res.json()
      alert(errorData.message || 'Erreur lors de la modification')
    }
  } catch (err) {
    console.error('Password update network error:', err)
  }
}

const uploadAvatar = async (event) => {
  const file = event.target.files[0]
  const formData = new FormData()
  formData.append('avatar', file)
  await fetch(`${apiUrl}/api/user/avatar`, {
    method: 'POST',
    headers: { Authorization: `Bearer ${token.value}` },
    body: formData
  })
  await fetchUser()
}

import { Camera, CameraResultType, CameraSource } from '@capacitor/camera'

const takePicture = async () => {
  const photo = await Camera.getPhoto({
    quality: 80,
    allowEditing: false,
    resultType: CameraResultType.DataUrl,
    source: CameraSource.Camera
  })
  const blob = await (await fetch(photo.dataUrl)).blob()
  const formData = new FormData()
  formData.append('avatar', blob, 'avatar.jpg')
  await fetch(`${apiUrl}/api/user/avatar`, {
    method: 'POST',
    headers: { Authorization: `Bearer ${token.value}` },
    body: formData
  })
  await fetchUser()
}
</script>

<template>
  <div class="min-h-screen bg-black text-white pb-8">
    <!-- Header -->
    <div class="sticky top-0 z-10 bg-black pt-10 pb-3 px-4 border-b border-gray-900 flex items-center gap-3">
      <NuxtLink to="/" class="text-gray-400 text-lg">←</NuxtLink>
      <h1 class="text-lg font-black tracking-widest uppercase" style="color: #8b5cf6">Mon Compte</h1>
    </div>

    <div class="px-4 mt-6 space-y-4">

      <!-- Avatar -->
      <div class="rounded-3xl bg-gray-950 border border-gray-800 p-6 flex flex-col items-center">
        <div class="w-20 h-20 rounded-full overflow-hidden mb-4" style="background-color: #4c1d95">
          <img 
            v-if="user?.avatar" 
            :src="user.avatar.startsWith('http') ? user.avatar : `${apiUrl}/storage/${user.avatar.replace(/^\/?storage\//, '')}`" 
            class="w-full h-full object-cover" 
          />
          <div v-else class="w-full h-full flex items-center justify-center text-2xl font-black">
            {{ user?.firstname?.[0] }}{{ user?.lastname?.[0] }}
          </div>
        </div>
        <div v-if="APP_ENV !== 'mobile'">
          <input type="file" @change="uploadAvatar" class="text-xs text-gray-500" />
        </div>
        <div v-else>
          <button @click="takePicture" class="text-xs font-bold px-4 py-2 rounded-full" style="background-color: #7c3aed">
            📷 Changer la photo
          </button>
        </div>
      </div>

      <!-- Mes posts -->
      <NuxtLink to="/account/posts" class="flex items-center justify-between w-full rounded-2xl bg-gray-950 border border-gray-800 p-5">
        <div>
          <p class="font-bold text-sm">Mes Posts</p>
          <p class="text-gray-500 text-xs mt-0.5">Gérer mes publications</p>
        </div>
        <span class="text-gray-600">→</span>
      </NuxtLink>

      <NuxtLink to="/account/ads" class="flex items-center justify-between w-full rounded-2xl bg-gray-950 border border-gray-800 p-5">
        <div>
          <p class="font-bold text-sm">Mes Annonces</p>
          <p class="text-gray-500 text-xs mt-0.5">Gérer mes offres et ma géolocalisation</p>
        </div>
        <span class="text-gray-600">→</span>
      </NuxtLink>

      <div class="rounded-3xl bg-gray-950 border border-gray-800 p-6">
        <h2 class="font-black text-sm uppercase tracking-widest mb-4" style="color: #8b5cf6">Profil</h2>
        <div class="space-y-3">
          <input v-model="form.firstname" type="text" placeholder="Prénom"
            class="w-full bg-gray-900 border border-gray-800 text-white rounded-2xl px-4 py-3 text-sm outline-none" />
          <input v-model="form.lastname" type="text" placeholder="Nom"
            class="w-full bg-gray-900 border border-gray-800 text-white rounded-2xl px-4 py-3 text-sm outline-none" />
          <input v-model="form.email" type="email" placeholder="Email"
            class="w-full bg-gray-900 border border-gray-800 text-white rounded-2xl px-4 py-3 text-sm outline-none" />
          <button @click="updateProfile" class="w-full py-3 rounded-full font-bold text-sm" style="background-color: #7c3aed">
            Mettre à jour
          </button>
        </div>
      </div>

      <!-- Mot de passe -->
      <div class="rounded-3xl bg-gray-950 border border-gray-800 p-6">
        <h2 class="font-black text-sm uppercase tracking-widest mb-4" style="color: #8b5cf6">Mot de passe</h2>
        <div class="space-y-3">
          <input v-model="passwordForm.current_password" type="password" placeholder="Mot de passe actuel"
            class="w-full bg-gray-900 border border-gray-800 text-white rounded-2xl px-4 py-3 text-sm outline-none" />
          <input v-model="passwordForm.password" type="password" placeholder="Nouveau mot de passe"
            class="w-full bg-gray-900 border border-gray-800 text-white rounded-2xl px-4 py-3 text-sm outline-none" />
          <input v-model="passwordForm.password_confirmation" type="password" placeholder="Confirmer"
            class="w-full bg-gray-900 border border-gray-800 text-white rounded-2xl px-4 py-3 text-sm outline-none" />
          <button @click="updatePassword" class="w-full py-3 rounded-full font-bold text-sm" style="background-color: #7c3aed">
            Modifier le mot de passe
          </button>
        </div>
      </div>

    </div>
  </div>
</template>
