<script setup>
import { ref } from 'vue';
import { useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

// Formulario de Inertia
const form = useForm({
  name: '',
  description: '',
  level: 1,       // valor por defecto
  status: true    // true = Activo, false = Inactivo
});

// Errores y mensajes locales
const localErrors = ref({});
const successMessage = ref('');

// Selects
const levels = [1, 2, 3, 4, 5];
const statuses = [
  { label: 'Activo', value: true },
  { label: 'Inactivo', value: false }
];

// Validación frontend
const validateForm = () => {
  localErrors.value = {};
  form.clearErrors();
  let isValid = true;

  // Nombre
  if (!form.name || form.name.length < 3) {
    localErrors.value.name = 'El nombre es requerido y debe tener mínimo 3 caracteres.';
    isValid = false;
  } else if (form.name.length > 50) {
    localErrors.value.name = 'El nombre no puede exceder 50 caracteres.';
    isValid = false;
  }

  // Descripción
  if (!form.description || form.description.length < 5) {
    localErrors.value.description = 'La descripción es requerida y debe tener mínimo 5 caracteres.';
    isValid = false;
  } else if (form.description.length > 200) {
    localErrors.value.description = 'La descripción no puede exceder 200 caracteres.';
    isValid = false;
  }

  // Nivel
  if (!levels.includes(form.level)) {
    localErrors.value.level = 'El nivel seleccionado no es válido (Debe ser entre 1 y 5).';
    isValid = false;
  }

  // Estado
  if (![true, false].includes(form.status)) {
    localErrors.value.status = 'El estado seleccionado no es válido.';
    isValid = false;
  }

  return isValid;
};

// Enviar formulario
const submitForm = () => {
  if (!validateForm()) return;

  form.post(route('categories.store'), {
    onSuccess: () => {
      successMessage.value = 'Categoría creada exitosamente.';
      form.reset({ status: true, level: 1 });
    },
    onError: (errors) => {
      console.error('Error de API:', errors);
    }
  });
};

// Regresar a índice
const goBack = () => router.get(route('categories.index'));
</script>

<template>
<AppLayout>
  <div class="py-6 max-w-xl mx-auto bg-gray-800 rounded-lg shadow-lg p-5">
    <h1 class="text-xl font-bold text-indigo-400 mb-4 text-center">Crear Nueva Categoría</h1>

    <!-- Mensaje de éxito -->
    <div v-if="successMessage" class="mb-4 p-2 bg-green-600 text-white rounded text-sm text-center">
      {{ successMessage }}
    </div>

    <!-- Mensaje de error general (Nivel o Estado) -->
    <div v-if="localErrors.level || localErrors.status" class="mb-4 p-2 bg-red-600 text-white rounded text-sm text-center">
      {{ localErrors.level || localErrors.status }}
    </div>

    <form @submit.prevent="submitForm" class="space-y-3">

      <!-- Nombre -->
      <div>
        <label class="block text-white font-semibold mb-1 text-sm" for="name">Nombre</label>
        <input
          id="name"
          v-model="form.name"
          type="text"
          maxlength="50"
          placeholder="Nombre de la categoría"
          class="w-full px-2.5 py-1.5 text-sm rounded-lg border focus:outline-none focus:ring-2"
          :class="{
            'border-red-500 focus:ring-red-500': localErrors.name || form.errors.name,
            'border-gray-300 focus:ring-blue-500': !localErrors.name && !form.errors.name
          }"
        />
        <p v-if="localErrors.name || form.errors.name" class="text-xs text-red-500 mt-1">
          {{ localErrors.name || form.errors.name }}
        </p>
      </div>

      <!-- Descripción -->
      <div>
        <label class="block text-white font-semibold mb-1 text-sm" for="description">Descripción</label>
        <textarea
          id="description"
          v-model="form.description"
          maxlength="200"
          placeholder="Descripción de la categoría"
          rows="2"
          class="w-full px-2.5 py-1.5 text-sm rounded-lg border focus:outline-none focus:ring-2"
          :class="{
            'border-red-500 focus:ring-red-500': localErrors.description || form.errors.description,
            'border-gray-300 focus:ring-blue-500': !localErrors.description && !form.errors.description
          }"
        ></textarea>
        <p v-if="localErrors.description || form.errors.description" class="text-xs text-red-500 mt-1">
          {{ localErrors.description || form.errors.description }}
        </p>
      </div>

      <!-- Nivel -->
      <div>
        <label class="block text-white font-semibold mb-1 text-sm" for="level">Nivel</label>
        <select
          id="level"
          v-model.number="form.level"
          class="w-full px-2.5 py-1.5 text-sm rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
        >
          <option v-for="lvl in levels" :key="lvl" :value="lvl">{{ lvl }}</option>
        </select>
      </div>

      <!-- Estado -->
      <div>
        <label class="block text-white font-semibold mb-1 text-sm" for="status">Estado</label>
        <select
          id="status"
          v-model="form.status"
          class="w-full px-2.5 py-1.5 text-sm rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
        >
          <option v-for="option in statuses" :key="option.label" :value="option.value">
            {{ option.label }}
          </option>
        </select>
      </div>

      <!-- Botones -->
      <div class="pt-2 flex justify-center space-x-4">
        <button
          type="button"
          @click="goBack"
          class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-1.5 rounded-lg transition text-sm shadow-md hover:shadow-lg transform hover:scale-[1.02] active:scale-95 duration-150"
        >
          Regresar
        </button>
        <button
          type="submit"
          :disabled="form.processing"
          class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-1.5 rounded-lg transition text-sm shadow-md hover:shadow-lg transform hover:scale-[1.02] active:scale-95 duration-150"
        >
          {{ form.processing ? 'Creando...' : 'Crear Categoría' }}
        </button>
      </div>

    </form>
  </div>
</AppLayout>
</template>
