<script setup>
definePageMeta({ middleware: 'auth' })

const { createPost } = usePosts()
const description = ref('')

const submit = async () => {
  if (!description.value.trim()) return
  await createPost({ description: description.value })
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
      <!-- Zone image placeholder -->
      <div class="w-full aspect-square rounded-3xl bg-gray-900 border-2 border-dashed border-gray-700 flex flex-col items-center justify-center mb-6 text-gray-600">
        <p class="text-5xl mb-2">📷</p>
        <p class="text-sm">Photo à venir</p>
      </div>

      <textarea
        v-model="description"
        placeholder="Quoi de neuf aujourd'hui ?"
        class="w-full bg-gray-900 border border-gray-800 text-white rounded-2xl p-4 resize-none text-sm leading-relaxed"
        rows="5"
      />

      <button
        @click="submit"
        class="mt-4 w-full py-4 rounded-full font-black text-sm tracking-wider uppercase"
        style="background-color: #7c3aed"
        :disabled="!description.trim()"
      >
        Publier
      </button>
    </div>
  </div>
</template>