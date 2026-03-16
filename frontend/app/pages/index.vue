<script setup>
    const { user, logout } = useAuth()
    import { Icon } from '@iconify/vue'
</script>

<template>
  <div class="min-h-screen bg-black text-white pb-8">
    <!-- Header -->
    <div class="sticky top-0 z-10 bg-black pt-10 pb-3 px-4 border-b border-gray-900 flex items-center justify-between">
      <h1 class="text-xl font-black tracking-widest uppercase" style="color: #8b5cf6">BeReale.</h1>
      <button @click="logout()">
        <Icon icon="heroicons:arrow-right-start-on-rectangle" class="text-gray-500 w-6 h-6" />
      </button>

    </div>

    <div class="px-4 mt-8">
      <!-- Bienvenue -->
      <div v-if="user" class="rounded-3xl bg-gray-950 border border-gray-800 p-6 mb-6">
        <p class="text-gray-400 text-xs uppercase tracking-widest mb-1">Bienvenue</p>
        <p class="text-2xl font-black">{{ user.firstname }} 👋</p>
      </div>

      <!-- Navigation -->
      <div class="space-y-3">
        <NuxtLink to="/posts" class="flex items-center justify-between w-full rounded-2xl bg-gray-950 border border-gray-800 p-5">
          <div>
            <p class="font-bold text-sm">Feed public</p>
            <p class="text-gray-500 text-xs mt-0.5">Voir tous les posts</p>
          </div>
          <span class="text-gray-600">→</span>
        </NuxtLink>

        <NuxtLink to="/account" class="flex items-center justify-between w-full rounded-2xl bg-gray-950 border border-gray-800 p-5">
          <div>
            <p class="font-bold text-sm">Mon compte</p>
            <p class="text-gray-500 text-xs mt-0.5">Profil, posts, paramètres</p>
          </div>
          <span class="text-gray-600">→</span>
        </NuxtLink>
      </div>
    </div>
  </div>
</template>
