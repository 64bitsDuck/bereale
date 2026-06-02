<script setup>
import { ref } from 'vue'
import { Share } from '@capacitor/share'
import { useNotifications } from '~/composables/useNotifications'

const props = defineProps({
  post: { type: Object, required: true },
  mode: { type: String, default: 'view' }
})

const emit = defineEmits(['save', 'cancel'])

const description = ref(props.post.description)

const { sendNotification } = useNotifications()
const newComment = ref('')
const simulatedComments = ref([])

const postComment = () => {
  if (!newComment.value.trim()) return

  // 1. On ajoute visuellement ton commentire à la liste locale
  simulatedComments.value.push({
    id: Date.now(),
    author: 'Moi',
    text: newComment.value.trim(),
    date: new Date().toLocaleDateString('fr-FR')
  })

  newComment.value = ''

  sendNotification(
    'Nouveau commentaire 💬',
    'Un autre utilisateur a réagi à cette publication !',
    6000
  )
}

const sharePost = async () => {
  try {
    await Share.share({
      title: `Post de ${props.post.user.firstname} ${props.post.user.lastname}`,
      text: props.post.description,
      url: window.location.href,
    })
  } catch {
    if (navigator.share) {
      await navigator.share({
        title: `Post de ${props.post.user.firstname} ${props.post.user.lastname}`,
        text: props.post.description,
        url: window.location.href,
      })
    }
  }
}
</script>

<template>
  <div>
    <!-- Image -->
    <div class="relative bg-gray-900 aspect-square">
      <img v-if="post.image" :src="post.image" class="w-full h-full object-cover" />
      <div v-else class="w-full h-full flex items-center justify-center text-gray-700 text-sm">Pas d'image</div>
    </div>

    <!-- Contenu -->
    <div class="p-4">
      <div class="flex items-center gap-3 mb-4">
        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold text-white" style="background-color: #4c1d95">
          {{ post.user.firstname[0] }}{{ post.user.lastname[0] }}
        </div>
        <div>
          <p class="font-bold text-sm">{{ post.user.firstname }} {{ post.user.lastname }}</p>
          <p class="text-gray-500 text-xs">{{ new Date(post.created_at).toLocaleDateString('fr-FR') }}</p>
        </div>
      </div>

      <!-- Mode view -->
      <div v-if="mode === 'view'">
        <p class="text-gray-200 leading-relaxed mb-6">{{ post.description }}</p>

        <div class="border-t border-gray-800 pt-6 mt-6 mb-6">
          <h3 class="font-bold text-sm mb-4">Commentaires ({{ simulatedComments.length }})</h3>

          <div class="space-y-4 mb-4">
            <div v-for="comment in simulatedComments" :key="comment.id" class="bg-gray-900 p-3 rounded-2xl border border-gray-800">
              <div class="flex justify-between items-center mb-1">
                <span class="font-bold text-xs" style="color: #a78bfa">{{ comment.author }}</span>
                <span class="text-xs text-gray-500">{{ comment.date }}</span>
              </div>
              <p class="text-sm text-gray-300">{{ comment.text }}</p>
            </div>
            <p v-if="simulatedComments.length === 0" class="text-xs text-gray-600 italic">Soyez le premier à commenter.</p>
          </div>

          <div class="flex gap-2">
            <input
              v-model="newComment"
              type="text"
              placeholder="Ajouter un commentaire..."
              class="flex-1 bg-gray-900 border border-gray-700 text-white rounded-full px-4 py-2 text-sm outline-none focus:border-purple-500"
              @keyup.enter="postComment"
            />
            <button 
              @click="postComment" 
              class="px-4 py-2 rounded-full font-bold text-sm text-white disabled:opacity-50" 
              style="background-color: #7c3aed"
              :disabled="!newComment.trim()"
            >
              Publier
            </button>
          </div>
        </div>

        <button @click="sharePost" class="w-full py-3 rounded-full font-bold text-sm" style="background-color: #7c3aed">
          ↗ Partager ce post
        </button>
      </div>

      <!-- Mode edit -->
      <div v-else>
        <textarea
          v-model="description"
          class="w-full bg-gray-900 border border-gray-700 text-white rounded-2xl p-4 resize-none text-sm leading-relaxed"
          rows="5"
          placeholder="Description..."
        />
        <div class="flex gap-3 mt-4">
          <button @click="emit('save', description)" class="flex-1 py-3 rounded-full font-bold text-sm" style="background-color: #7c3aed">
            Sauvegarder
          </button>
          <button @click="emit('cancel')" class="flex-1 py-3 rounded-full font-bold text-sm border border-gray-700 text-gray-400">
            Annuler
          </button>
        </div>
      </div>
    </div>
  </div>
</template>