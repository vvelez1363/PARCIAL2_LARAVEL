<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import { ref, watch, onMounted, computed } from 'vue';

const props = defineProps({
    categories: Object,
    search: String,
    newCategoryId: [Number, String, null],
    flash: {
        type: Object,
        default: () => ({})
    }
});

// === ESTADO DEL COMPONENTE ===
const form = useForm({
    search: props.search || ''
});

const successMessage = ref(null);
const showMessage = ref(false);

const showEditModal = ref(false);
const showConfirmModal = ref(false);
const categoryToDelete = ref(null); 

const displayedCategories = ref([]);

const editForm = useForm({
    id: null,
    name: '',
    description: '',
    level: 1,
    status: 1 // Ahora usamos números (1 = activo, 0 = inactivo)
});

const levels = [1, 2, 3, 4, 5];

// === GESTIÓN DE DATOS Y MENSAJES ===
const dismissMessage = () => {
    showMessage.value = false;
    successMessage.value = null;
};

const handleCategoriesAndFlash = () => {
    let categoriesData = props.categories.data;

    if (props.newCategoryId && categoriesData.length > 0) {
        const newIndex = categoriesData.findIndex(cat => cat.id == props.newCategoryId);
        if (newIndex !== -1) {
            const newCategory = categoriesData.splice(newIndex, 1)[0];
            categoriesData.unshift(newCategory);
        }
    }
    
    displayedCategories.value = categoriesData;

    if (props.flash.success) {
        successMessage.value = props.flash.success;
        showMessage.value = true;
        setTimeout(() => {
            if (showMessage.value) dismissMessage();
        }, 5000); 
    }
    
    if (props.flash.error) {
        successMessage.value = props.flash.error;
        showMessage.value = true;
        setTimeout(() => {
            if (showMessage.value) dismissMessage();
        }, 5000); 
    }
}

onMounted(() => {
    handleCategoriesAndFlash();
});

watch(() => [props.categories.data, props.flash], () => {
    handleCategoriesAndFlash();
}, { deep: true });

// === EDICIÓN ===
const openEditModal = (category) => {
    editForm.id = category.id;
    editForm.name = category.name;
    editForm.description = category.description;
    editForm.level = category.level;
    editForm.status = category.status ? 1 : 0; // Convertir boolean a número
    
    editForm.clearErrors();
    showEditModal.value = true;
};

const submitEditForm = () => {
    editForm.transform((data) => ({
        ...data,
        status: Boolean(data.status) // Convertir número a boolean antes de enviar
    })).put(route('categories.update', editForm.id), {
        preserveScroll: true,
        preserveState: true, 
        onSuccess: () => {
            showEditModal.value = false;
        },
        onError: (errors) => {
            console.error('Error de validación de API:', errors);
        },
    });
};

const isEditFormDisabled = computed(() => editForm.processing);

// === ELIMINACIÓN ===
const openConfirmModal = (categoryId) => {
    categoryToDelete.value = categoryId;
    showConfirmModal.value = true;
};

const cancelDelete = () => {
    categoryToDelete.value = null;
    showConfirmModal.value = false;
};

const deleteCategory = () => {
    const id = categoryToDelete.value;
    if (!id) return;

    router.delete(route('categories.destroy', id), {
        preserveScroll: true,
        preserveState: false, 
        onSuccess: () => {
            showConfirmModal.value = false;
            categoryToDelete.value = null;
        },
        onError: (errors) => {
            console.error('Error al eliminar:', errors);
            showConfirmModal.value = false;
            categoryToDelete.value = null;
        }
    });
};
</script>

<template>
    <AppLayout title="Listado de Categorías">
        <div class="py-8 max-w-6xl mx-auto text-white"> 
            
            <!-- MENSAJE DE ÉXITO/ERROR -->
            <div v-if="showMessage" 
                 :class="[
                     'mb-6 p-4 font-semibold rounded-lg shadow-xl text-center flex justify-between items-center transition duration-300 ease-in-out',
                     flash.error ? 'bg-red-600 text-white' : 'bg-green-600 text-white'
                 ]">
                <span>{{ successMessage }}</span>
                <button @click="dismissMessage" class="ml-4 p-1 rounded-full text-white hover:bg-opacity-80 transition" aria-label="Cerrar mensaje">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="mb-4 flex justify-between items-center">
                <form @submit.prevent="form.get(route('categories.index'))" class="flex gap-3">
                    <input v-model="form.search" type="text" class="border rounded px-3 py-2 w-80 text-gray-800" placeholder="Buscar categoría por nombre...">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Buscar</button>
                </form>

                <Link :href="route('categories.create')" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">Crear Nueva Categoría</Link>
            </div>
            
            <div class="p-4 bg-gray-800 rounded-lg shadow-xl overflow-x-auto"> 
                <table class="min-w-full text-left text-sm text-white"> 
                    <thead>
                        <tr class="border-b border-gray-600"> 
                            <th class="py-2 px-3">ID</th>
                            <th class="py-2 px-3">Nombre</th>
                            <th class="py-2 px-3">Estado</th>
                            <th class="py-2 px-3">Descripción</th>
                            <th class="py-2 px-3">Nivel</th>
                            <th class="py-2 px-3 text-center">Teléfonos</th>
                            <th class="py-2 px-3 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="cat in displayedCategories" :key="cat.id" class="border-b border-gray-700 hover:bg-gray-700 transition">
                            <td class="py-2 px-3">{{ cat.id }}</td>
                            <td class="py-2 px-3">{{ cat.name }}</td>
                            <td class="py-2 px-3">
                                <span :class="{'text-green-400': cat.status, 'text-red-400': !cat.status}">{{ cat.status ? 'Activo' : 'Inactivo' }}</span>
                            </td> 
                            <td class="py-2 px-3">{{ cat.description }}</td>
                            <td class="py-2 px-3">{{ cat.level }}</td>
                            <td class="py-2 px-3 text-center">
                                <span class="inline-flex items-center gap-1 bg-blue-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                    {{ cat.phones_count || 0 }}
                                </span>
                            </td>
                            <td class="py-2 px-3 flex space-x-3 justify-center">
                                <!-- Ver Detalle -->
                                <Link :href="route('categories.show', cat.id)" class="text-blue-400 hover:text-blue-300 transition" title="Ver Detalle">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </Link>

                                <!-- Editar -->
                                <button @click="openEditModal(cat)" class="text-yellow-400 hover:text-yellow-300 transition" title="Editar Categoría">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>

                                <!-- Eliminar -->
                                <button @click="openConfirmModal(cat.id)" class="text-red-400 hover:text-red-300 transition" title="Eliminar Categoría">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex gap-2">
                <Link v-for="link in categories.links" :key="link.label" :href="link.url || ''" v-html="link.label" class="px-3 py-1 border rounded" :class="{ 'bg-gray-700 text-white': link.active, 'text-white border-gray-600': !link.active }" />
            </div>
        </div>

        <!-- MODAL DE EDICIÓN -->
        <div v-if="showEditModal" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="bg-gray-700 rounded-lg shadow-2xl w-full max-w-md p-6 transform transition-all duration-300">
                
                <h2 class="text-2xl font-bold text-yellow-400 mb-4 text-center">Editar Categoría #{{ editForm.id }}</h2>

                <form @submit.prevent="submitEditForm" class="space-y-4">
                    <!-- Nombre -->
                    <div>
                        <label class="block text-white font-semibold mb-1 text-sm" :for="'edit-name-' + editForm.id">Nombre</label>
                        <input
                            :id="'edit-name-' + editForm.id"
                            v-model="editForm.name"
                            type="text"
                            maxlength="50"
                            placeholder="Nombre de la categoría"
                            class="w-full px-2.5 py-1.5 text-sm rounded-lg border focus:outline-none focus:ring-2 bg-white text-gray-900"
                            :class="{ 'border-red-500 focus:ring-red-500': editForm.errors.name, 'border-gray-300 focus:ring-blue-500': !editForm.errors.name }"
                        />
                        <p v-if="editForm.errors.name" class="text-xs text-red-400 mt-1">{{ editForm.errors.name }}</p>
                    </div>

                    <!-- Descripción -->
                    <div>
                        <label class="block text-white font-semibold mb-1 text-sm" :for="'edit-description-' + editForm.id">Descripción</label>
                        <textarea
                            :id="'edit-description-' + editForm.id"
                            v-model="editForm.description"
                            maxlength="200"
                            placeholder="Descripción de la categoría"
                            rows="2"
                            class="w-full px-2.5 py-1.5 text-sm rounded-lg border focus:outline-none focus:ring-2 bg-white text-gray-900"
                            :class="{ 'border-red-500 focus:ring-red-500': editForm.errors.description, 'border-gray-300 focus:ring-blue-500': !editForm.errors.description }"
                        ></textarea>
                        <p v-if="editForm.errors.description" class="text-xs text-red-400 mt-1">{{ editForm.errors.description }}</p>
                    </div>

                    <!-- Nivel -->
                    <div>
                        <label class="block text-white font-semibold mb-1 text-sm" :for="'edit-level-' + editForm.id">Nivel</label>
                        <select
                            :id="'edit-level-' + editForm.id"
                            v-model.number="editForm.level"
                            class="w-full px-2.5 py-1.5 text-sm rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                        >
                            <option v-for="lvl in levels" :key="lvl" :value="lvl">{{ lvl }}</option>
                        </select>
                        <p v-if="editForm.errors.level" class="text-xs text-red-400 mt-1">{{ editForm.errors.level }}</p>
                    </div>

                    <!-- Estado (CORREGIDO) -->
                    <div>
                        <label class="block text-white font-semibold mb-1 text-sm" :for="'edit-status-' + editForm.id">Estado</label>
                        <select
                            :id="'edit-status-' + editForm.id"
                            v-model.number="editForm.status"
                            class="w-full px-2.5 py-1.5 text-sm rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                        >
                            <option :value="1">Activo</option>
                            <option :value="0">Inactivo</option>
                        </select>
                        <p v-if="editForm.errors.status" class="text-xs text-red-400 mt-1">{{ editForm.errors.status }}</p>
                    </div>

                    <!-- Botones -->
                    <div class="pt-4 flex justify-end space-x-3">
                        <button type="button" @click="showEditModal = false" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold px-4 py-1.5 rounded-lg transition text-sm shadow-md">
                            Cancelar
                        </button>
                        <button type="submit" :disabled="isEditFormDisabled" class="bg-yellow-600 hover:bg-yellow-700 text-white font-semibold px-4 py-1.5 rounded-lg transition text-sm shadow-md disabled:opacity-50">
                            {{ editForm.processing ? 'Guardando...' : 'Guardar Cambios' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL DE CONFIRMACIÓN -->
        <div v-if="showConfirmModal" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-75 flex items-center justify-center p-4">
            <div class="bg-gray-800 rounded-lg shadow-2xl w-full max-w-sm p-6 transform transition-all duration-300 border border-red-500">
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-.192-3 1.732-3h13.856c1.54 0 2.502 1.667 1.732 3L13.732 20c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <h3 class="mt-3 text-lg font-semibold text-white">Confirmar Eliminación</h3>
                    <p class="mt-2 text-sm text-gray-300">¿Está seguro de que desea eliminar la categoría #{{ categoryToDelete }}? Esta acción es irreversible.</p>
                </div>
                <div class="mt-5 flex justify-center space-x-4">
                    <button @click="cancelDelete" type="button" class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition duration-150 shadow-md">Cancelar</button>
                    <button @click="deleteCategory" type="button" :disabled="router.processing" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition duration-150 shadow-md disabled:opacity-50">Eliminar</button>
                </div>
            </div>
        </div>

    </AppLayout>
</template>