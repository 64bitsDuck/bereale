<script setup>
import { ref } from 'vue'
import { Share } from '@capacitor/share'
import { useNotifications } from '~/composables/useNotifications'

const props = defineProps({
  post: { type: Object, required: true },
  showLink: { type: Boolean, default: true }
})

const { sendNotification } = useNotifications()
const isLiked = ref(false)

const toggleLike = () => {
  isLiked.value = !isLiked.value
  
  if (isLiked.value) {
    sendNotification(
      'Nouveau like 👍', 
      'Quelqu’un d’autre a aimé ce post !', 
      5000
    )
  }
}

const sharePost = async () => {
  try {
    await Share.share({
      title: `Post de ${props.post.user.firstname} ${props.post.user.lastname}`,
      text: props.post.description,
      url: `${window.location.origin}/posts/${props.post.id}`,
    })
  } catch {
    if (navigator.share) {
      await navigator.share({
        title: `Post de ${props.post.user.firstname} ${props.post.user.lastname}`,
        text: props.post.description,
        url: `${window.location.origin}/posts/${props.post.id}`,
      })
    }
  }
}
</script>

<template>
  <div class="rounded-3xl overflow-hidden bg-gray-950 border border-gray-800">
    <!-- Image -->
    <div class="relative bg-gray-900 aspect-square">
      <img v-if="post.image" :src="post.image" class="w-full h-full object-cover" />
      <div v-else class="w-full h-full flex items-center justify-center text-gray-700 text-sm">Pas d'image</div>
    </div>

    <!-- Infos -->
    <div class="p-4">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold text-white" style="background-color: #4c1d95">
            {{ post.user.firstname[0] }}{{ post.user.lastname[0] }}
          </div>
          <span class="font-semibold text-sm">{{ post.user.firstname }} {{ post.user.lastname }}</span>
        </div>
        <span class="text-gray-500 text-xs">{{ new Date(post.created_at).toLocaleDateString('fr-FR') }}</span>
      </div>

      <p class="text-gray-300 text-sm mt-3 leading-relaxed">{{ post.description }}</p>

      <div class="flex items-center justify-between mt-4">
        <NuxtLink v-if="showLink" :to="'/posts/' + post.id" class="text-xs font-semibold px-4 py-2 rounded-full" style="background-color: #7c3aed">
          Voir →
        </NuxtLink>
        <div v-else></div> <div class="flex items-center gap-4">
          <button @click="toggleLike" class="text-xs flex items-center gap-1 transition-colors" :class="isLiked ? 'text-red-500 font-bold' : 'text-gray-500'">
            {{ isLiked ? '❤️ Liké' : '🤍 Liker' }}
          </button>
          
          <button @click="sharePost" class="text-gray-500 text-xs flex items-center gap-1">
            ↗ Partager
          </button>
        </div>
      </div>
    </div>
  </div>
</template>