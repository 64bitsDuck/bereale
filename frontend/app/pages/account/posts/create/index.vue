<script setup>
import { ref } from 'vue'
import { Camera, CameraResultType, CameraSource } from '@capacitor/camera'

definePageMeta({ middleware: 'auth' })

const { createPost } = usePosts()
const description = ref('')
const photoUrl = ref(null)

const takePicture = async () => {
  try {
    const image = await Camera.getPhoto({
      quality: 80,
      allowEditing: false,
      resultType: CameraResultType.DataUrl,
      source: CameraSource.Prompt
    })
    
    photoUrl.value = image.dataUrl
  } catch (error) {
    console.error("Erreur lors de la prise de photo :", error)
  }
}

const submit = async () => {
  if (!description.value.trim() && !photoUrl.value) return
  
  await createPost({ 
    description: description.value,
    image: photoUrl.value
  })
  
  navigateTo('/account/posts')
}
</script>

<template>
  <div class="min-h-screen bg-black text-white">
    <!-- Header -->
    <div class="sticky top-0 z-10 bg-black pt-10 pb-3 px-4 border-b border-gray-900 flex items-center gap-3">
      <NuxtLink to="/account/posts" class="text-gray-400 text-lg">←</NuxtLink>
      <h1 class="text-lg font-black tracking-widest uppercase" style="color: #8b5cf6">Nouveau Post</h1>
    </div>

    <div class="p-4 mt-4">
      <div 
        @click="takePicture"
        class="w-full aspect-square rounded-3xl overflow-hidden bg-gray-900 border-2 border-dashed border-gray-700 flex flex-col items-center justify-center mb-6 text-gray-600 cursor-pointer"
      >
        <img v-if="photoUrl" :src="photoUrl" class="w-full h-full object-cover" />
        
        <div v-else class="flex flex-col items-center">
          <p class="text-5xl mb-2">📷</p>
          <p class="text-sm font-bold text-gray-400">Ajouter une photo</p>
        </div>
      </div>

      <textarea
        v-model="description"
        placeholder="Quoi de neuf aujourd'hui ?"
        class="w-full bg-gray-900 border border-gray-800 text-white rounded-2xl p-4 resize-none text-sm leading-relaxed"
        rows="5"
      />

      <button
        @click="submit"
        class="mt-4 w-full py-4 rounded-full font-black text-sm tracking-wider uppercase disabled:opacity-50"
        style="background-color: #7c3aed"
        :disabled="!description.trim() && !photoUrl"
      >
        Publier
      </button>
    </div>
  </div>
</template>