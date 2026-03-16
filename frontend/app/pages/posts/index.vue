<script setup>
const { posts, fetchPosts } = usePosts()

onMounted(async () => {
  await fetchPosts()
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
  </div>
</template>