<template>
  <div class="flex justify-center items-center min-h-screen bg-gray-100">
    <div class="bg-white p-8 rounded-xl shadow-lg w-96">
      <h2 class="text-2xl font-bold text-center mb-6">Iniciar Sesión</h2>

      <form @submit.prevent="login">
        <div class="mb-4">
          <label class="block text-sm font-medium mb-1">Usuario</label>
          <input
            v-model="form.usuario"
            type="text"
            class="w-full border rounded-lg px-3 py-2"
          />
        </div>

        <div class="mb-6">
          <label class="block text-sm font-medium mb-1">Contraseña</label>
          <input
            v-model="form.password"
            type="password"
            class="w-full border rounded-lg px-3 py-2"
          />
        </div>

        <button
          type="submit"
          class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700"
        >
          Ingresar
        </button>
      </form>
    </div>
  </div>
</template>

<script setup>
import { reactive } from "vue";
import { router } from "@inertiajs/vue3";

const form = reactive({
  usuario: "",
  password: ""
});

const login = () => {
  console.log("Intentando iniciar sesión con:", form);
  router.post("/login", form, {
    onSuccess: () => {
      console.log("✅ Login exitoso, redirigiendo...");
      router.visit("/dashboard"); // 🚀 Redirige a dashboard
      // router.visit(route('dashboard'));
    },
    onError: (errors) => {
      console.error("❌ Error de login:", errors);
      alert("Usuario o contraseña incorrectos");
    },
  });
};
</script>

