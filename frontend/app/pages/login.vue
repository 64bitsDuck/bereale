<script setup lang="ts">
const { login } = useAuth()
const email = ref('')
const password = ref('')
const message = ref('')

definePageMeta({
  layout: false,
})

const handleLogin = async () => {
  const success = await login(email.value, password.value)
  if (success) {
    message.value = 'Connexion réussie !'
    navigateTo('/')
  } else {
    message.value = 'Email ou mot de passe incorrect'
  }
}
</script>

<template>
  <div class="min-h-screen text-white flex flex-col justify-end relative overflow-hidden">

    <!-- Image de fond -->
    <div class="absolute inset-0 z-0">
      <img src="/login-bg.jpg" class="w-full h-full object-cover" />
      <!-- Overlay sombre dégradé -->
      <div class="absolute inset-0" style="background: linear-gradient(to bottom, rgba(0,0,0,0.2) 0%, rgba(0,0,0,0.85) 60%, rgba(0,0,0,1) 100%)"></div>
    </div>

    <!-- Contenu -->
    <div class="relative z-10 px-6 pb-12">
      <div class="mb-8 text-center">
        <h1 class="text-4xl font-black tracking-widest uppercase" style="color: #8b5cf6">BeReale.</h1>
        <p class="text-gray-400 text-sm mt-2">La vraie vie, enfin.</p>
      </div>

      <div class="space-y-4">
        <input
          v-model="email"
          type="email"
          placeholder="Email"
          autocomplete="email"
          class="w-full bg-black bg-opacity-60 border border-gray-700 text-white rounded-2xl px-4 py-4 text-sm outline-none focus:border-purple-700 backdrop-blur-sm"
        />
        <input
          v-model="password"
          type="password"
          placeholder="Mot de passe"
          autocomplete="current-password"
          class="w-full bg-black bg-opacity-60 border border-gray-700 text-white rounded-2xl px-4 py-4 text-sm outline-none focus:border-purple-700 backdrop-blur-sm"
        />

        <p v-if="message" class="text-red-400 text-xs text-center">{{ message }}</p>

        <button
          @click="handleLogin"
          class="w-full py-4 rounded-full font-black text-sm tracking-wider uppercase mt-2"
          style="background-color: #7c3aed"
        >
          Se connecter
        </button>
      </div>
    </div>
  </div>
</template>
