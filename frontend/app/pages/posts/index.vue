<script setup>
import { onMounted } from 'vue'

const { posts, hasMore, fetchPosts } = usePosts()

onMounted(async () => {
  await fetchPosts(true)
})
</script>

<template>
  <div class="min-h-screen bg-black text-white pb-8">
    <div class="sticky top-0 z-10 bg-black pt-10 pb-3 px-4 border-b border-gray-900">
      <h1 class="text-center text-xl font-black tracking-widest uppercase" style="color: #8b5cf6">BeReale.</h1>
    </div>
    
    <div class="mt-4 px-4 space-y-6">
      <CardPost v-for="post in posts" :key="post.id" :post="post" :showLink="true" />
    </div>

    <div v-if="hasMore" class="mt-8 flex justify-center px-4">
      <button 
        @click="fetchPosts()" 
        class="w-full py-3 rounded-full text-sm font-bold border border-gray-800 text-gray-400 hover:text-white transition-colors"
      >
        Charger plus
      </button>
    </div>
  </div>
</template>