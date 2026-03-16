<script setup>
definePageMeta({ middleware: 'auth' })

const route = useRoute()
const { post, fetchUserPost, updatePost } = usePosts()
const mode = ref('view')

onMounted(async () => {
  await fetchUserPost(route.params.id)
})

const handleSave = async (description) => {
  await updatePost(route.params.id, { description })
  mode.value = 'view'
}
</script>

<template>
  <div class="min-h-screen bg-black text-white" v-if="post">
    <div class="sticky top-0 z-10 bg-black pt-10 pb-3 px-4 border-b border-gray-900 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <NuxtLink to="/account/posts" class="text-gray-400 text-lg">←</NuxtLink>
        <h1 class="text-lg font-black tracking-widest uppercase" style="color: #8b5cf6">Détail</h1>
      </div>
      <button v-if="mode === 'view'" @click="mode = 'edit'" class="text-xs font-bold px-3 py-1.5 rounded-full" style="background-color: #7c3aed">
        ✏️ Modifier
      </button>
    </div>
    <PostDetail :post="post" :mode="mode" @save="handleSave" @cancel="mode = 'view'" />
  </div>
  <div v-else class="min-h-screen bg-black flex items-center justify-center">
    <p class="text-gray-600 text-sm animate-pulse">Chargement...</p>
  </div>
</template>