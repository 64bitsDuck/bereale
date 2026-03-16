<script setup>
const route = useRoute()
const { post, fetchPost } = usePosts()

onMounted(async () => {
  await fetchPost(route.params.id)
})
</script>

<template>
  <div class="min-h-screen bg-black text-white" v-if="post">
    <div class="sticky top-0 z-10 bg-black pt-10 pb-3 px-4 border-b border-gray-900 flex items-center gap-3">
      <NuxtLink to="/posts" class="text-gray-400 text-lg">←</NuxtLink>
      <h1 class="text-lg font-black tracking-widest uppercase" style="color: #8b5cf6">BeReale.</h1>
    </div>
    <PostDetail :post="post" mode="view" />
  </div>
  <div v-else class="min-h-screen bg-black flex items-center justify-center">
    <p class="text-gray-600 text-sm animate-pulse">Chargement...</p>
  </div>
</template>