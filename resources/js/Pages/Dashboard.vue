<template>
  <div class="min-h-screen bg-gray-100 flex flex-col items-center justify-center">
    <div class="bg-white p-8 rounded-2xl shadow-md text-center">
      <h1 class="text-3xl font-bold mb-4 text-blue-600">
        Bienvenido al Dashboard 🎉
      </h1>
      <p class="text-gray-600 mb-6">{{ message }}</p>

      <form @submit.prevent="logout">
        <button
          type="submit"
          class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition"
        >
          Cerrar sesión
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { router } from "@inertiajs/vue3";
defineProps({
  message: String,
});

const logout = () => {
  router.post("/logout");
};
</script>
