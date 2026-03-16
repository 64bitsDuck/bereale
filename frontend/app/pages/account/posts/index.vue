<script setup>
definePageMeta({ middleware: 'auth' })

const { posts, fetchUserPosts, deletePost } = usePosts()

onMounted(async () => {
  await fetchUserPosts()
})
</script>

<template>
  <div class="min-h-screen bg-black text-white pb-8">
    <div class="sticky top-0 z-10 bg-black pt-10 pb-3 px-4 border-b border-gray-900 flex items-center justify-between">
      <h1 class="text-lg font-black tracking-widest uppercase" style="color: #8b5cf6">Mes Posts</h1>
      <NuxtLink to="/account/posts/create" class="text-xs font-bold px-3 py-1.5 rounded-full" style="background-color: #7c3aed">
        + Nouveau
      </NuxtLink>
    </div>

    <div v-if="posts.length === 0" class="flex flex-col items-center justify-center mt-20 text-gray-600">
      <p class="text-4xl mb-4">📷</p>
      <p class="text-sm">Aucun post pour l'instant</p>
      <NuxtLink to="/account/posts/create" class="mt-4 text-xs font-bold px-4 py-2 rounded-full" style="background-color: #7c3aed; color: white">
        Créer mon premier post
      </NuxtLink>
    </div>

    <div class="mt-4 px-4 space-y-6">
      <div v-for="post in posts" :key="post.id">
        <CardPost :post="post" :showLink="false" />
        <div class="flex gap-3 mt-2 px-1">
          <NuxtLink :to="'/account/posts/' + post.id" class="text-xs font-semibold px-4 py-2 rounded-full" style="background-color: #7c3aed">
            Modifier
          </NuxtLink>
          <button @click="deletePost(post.id)" class="text-xs font-semibold px-4 py-2 rounded-full border border-red-900 text-red-500">
            Supprimer
          </button>
        </div>
      </div>
    </div>
  </div>
</template>