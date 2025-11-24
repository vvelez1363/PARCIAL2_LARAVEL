<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import { ref, watch, onMounted, computed } from 'vue';

const props = defineProps({
    phones: Object,
    search: String,
    newPhoneId: [Number, String, null],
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
const showViewModal = ref(false);
const showConfirmModal = ref(false);
const phoneToDelete = ref(null);
const phoneToView = ref(null);

const displayedPhones = ref([]);

const editForm = useForm({
    id_phone: null,
    phone_brand: '',
    phone_model: '',
    phone_price: 0,
    phone_display_size: 0,
    phone_is_smartphone: true,
    barcode: '',
    fk_category_phone: null
});

// === GESTIÓN DE DATOS Y MENSAJES ===
const dismissMessage = () => {
    showMessage.value = false;
    successMessage.value = null;
};

const handlePhonesAndFlash = () => {
    let phonesData = props.phones.data;

    if (props.newPhoneId && phonesData.length > 0) {
        const newIndex = phonesData.findIndex(phone => phone.id_phone == props.newPhoneId);
        if (newIndex !== -1) {
            const newPhone = phonesData.splice(newIndex, 1)[0];
            phonesData.unshift(newPhone);
        }
    }
    
    displayedPhones.value = phonesData;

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
    handlePhonesAndFlash();
});

watch(() => [props.phones.data, props.flash], () => {
    handlePhonesAndFlash();
}, { deep: true });

// === VER DETALLE ===
const openViewModal = (phone) => {
    phoneToView.value = phone;
    showViewModal.value = true;
};

// === EDICIÓN ===
const openEditModal = (phone) => {
    editForm.id_phone = phone.id_phone;
    editForm.phone_brand = phone.phone_brand;
    editForm.phone_model = phone.phone_model;
    editForm.phone_price = parseFloat(phone.phone_price);
    editForm.phone_display_size = parseFloat(phone.phone_display_size);
    editForm.phone_is_smartphone = phone.phone_is_smartphone;
    editForm.barcode = phone.barcode;
    editForm.fk_category_phone = phone.fk_category_phone;
    
    editForm.clearErrors();
    showEditModal.value = true;
};

const submitEditForm = () => {
    editForm.put(route('phones.update', editForm.id_phone), {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => {
            showEditModal.value = false;
        },
        onError: (errors) => {
            console.error('Error de validación:', errors);
        },
    });
};

const isEditFormDisabled = computed(() => editForm.processing);

// === ELIMINACIÓN ===
const openConfirmModal = (phoneId) => {
    phoneToDelete.value = phoneId;
    showConfirmModal.value = true;
};

const cancelDelete = () => {
    phoneToDelete.value = null;
    showConfirmModal.value = false;
};

const deletePhone = () => {
    const id = phoneToDelete.value;
    if (!id) return;

    router.delete(route('phones.destroy', id), {
        preserveScroll: true,
        preserveState: false,
        onSuccess: () => {
            showConfirmModal.value = false;
            phoneToDelete.value = null;
        },
        onError: (errors) => {
            console.error('Error al eliminar:', errors);
            showConfirmModal.value = false;
            phoneToDelete.value = null;
        }
    });
};
</script>

<template>
    <AppLayout title="Listado de Teléfonos">
        <div class="py-8 max-w-7xl mx-auto text-white">
            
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
                <form @submit.prevent="form.get(route('phones.index'))" class="flex gap-3">
                    <input v-model="form.search" type="text" class="border rounded px-3 py-2 w-80 text-gray-800" placeholder="Buscar teléfono por marca o modelo...">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Buscar</button>
                </form>

                <Link :href="route('phones.create')" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">Crear Nuevo Teléfono</Link>
            </div>
            
            <div class="p-4 bg-gray-800 rounded-lg shadow-xl overflow-x-auto">
                <table class="min-w-full text-left text-sm text-white">
                    <thead>
                        <tr class="border-b border-gray-600">
                            <th class="py-2 px-3">ID</th>
                            <th class="py-2 px-3">Marca</th>
                            <th class="py-2 px-3">Modelo</th>
                            <th class="py-2 px-3">Precio</th>
                            <th class="py-2 px-3">Pantalla</th>
                            <th class="py-2 px-3">Tipo</th>
                            <th class="py-2 px-3">Categoría</th>
                            <th class="py-2 px-3">Código de Barras</th>
                            <th class="py-2 px-3 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="displayedPhones.length === 0">
                            <td colspan="9" class="py-4 text-center text-gray-400">No se encontraron teléfonos</td>
                        </tr>
                        <tr v-for="phone in displayedPhones" :key="phone.id_phone" class="border-b border-gray-700 hover:bg-gray-700 transition">
                            <td class="py-2 px-3">{{ phone.id_phone }}</td>
                            <td class="py-2 px-3 font-semibold">{{ phone.phone_brand }}</td>
                            <td class="py-2 px-3">{{ phone.phone_model }}</td>
                            <td class="py-2 px-3 text-green-400 font-bold">${{ parseFloat(phone.phone_price).toFixed(2) }}</td>
                            <td class="py-2 px-3">{{ phone.phone_display_size }}"</td>
                            <td class="py-2 px-3">
                                <span :class="phone.phone_is_smartphone ? 'text-blue-400' : 'text-gray-400'">
                                    {{ phone.phone_is_smartphone ? 'Smartphone' : 'Básico' }}
                                </span>
                            </td>
                            <td class="py-2 px-3">{{ phone.category?.name || 'Sin categoría' }}</td>
                            <td class="py-2 px-3 text-xs text-gray-400">{{ phone.barcode }}</td>
                            <td class="py-2 px-3 flex space-x-3 justify-center">
                                <!-- Ver Detalle -->
                                <button @click="openViewModal(phone)" class="text-blue-400 hover:text-blue-300 transition" title="Ver Detalle">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                </button>

                                <!-- Editar -->
                                <button @click="openEditModal(phone)" class="text-yellow-400 hover:text-yellow-300 transition" title="Editar Teléfono">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </button>

                                <!-- Eliminar -->
                                <button @click="openConfirmModal(phone.id_phone)" class="text-red-400 hover:text-red-300 transition" title="Eliminar Teléfono">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Paginación -->
            <div class="mt-4 flex gap-2">
                <Link v-for="link in phones.links" :key="link.label" :href="link.url || ''" v-html="link.label" class="px-3 py-1 border rounded" :class="{ 'bg-gray-700 text-white': link.active, 'text-white border-gray-600': !link.active }" />
            </div>
        </div>

        <!-- MODAL DE VER DETALLE -->
        <div v-if="showViewModal && phoneToView" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="bg-gray-700 rounded-lg shadow-2xl w-full max-w-2xl p-6 transform transition-all duration-300">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-2xl font-bold text-blue-400">Detalle del Teléfono #{{ phoneToView.id_phone }}</h2>
                    <button @click="showViewModal = false" class="text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <div class="grid grid-cols-2 gap-4 text-white">
                    <div>
                        <p class="text-gray-400 text-sm">Marca</p>
                        <p class="font-semibold text-lg">{{ phoneToView.phone_brand }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Modelo</p>
                        <p class="font-semibold text-lg">{{ phoneToView.phone_model }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Precio</p>
                        <p class="font-semibold text-lg text-green-400">${{ parseFloat(phoneToView.phone_price).toFixed(2) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Tamaño de Pantalla</p>
                        <p class="font-semibold text-lg">{{ phoneToView.phone_display_size }}"</p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Tipo</p>
                        <p class="font-semibold text-lg" :class="phoneToView.phone_is_smartphone ? 'text-blue-400' : 'text-gray-400'">
                            {{ phoneToView.phone_is_smartphone ? 'Smartphone' : 'Teléfono Básico' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-400 text-sm">Código de Barras</p>
                        <p class="font-semibold">{{ phoneToView.barcode }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-gray-400 text-sm">Categoría</p>
                        <p class="font-semibold text-lg">{{ phoneToView.category?.name || 'Sin categoría' }}</p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button @click="showViewModal = false" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded transition">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>

        <!-- MODAL DE EDICIÓN -->
        <div v-if="showEditModal" class="fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 flex items-center justify-center p-4">
            <div class="bg-gray-700 rounded-lg shadow-2xl w-full max-w-2xl p-6 transform transition-all duration-300">
                
                <h2 class="text-2xl font-bold text-yellow-400 mb-4 text-center">Editar Teléfono #{{ editForm.id_phone }}</h2>

                <form @submit.prevent="submitEditForm" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <!-- Marca -->
                        <div>
                            <label class="block text-white font-semibold mb-1 text-sm">Marca</label>
                            <input
                                v-model="editForm.phone_brand"
                                type="text"
                                maxlength="100"
                                placeholder="Ej: Samsung"
                                class="w-full px-2.5 py-1.5 text-sm rounded-lg border focus:outline-none focus:ring-2 bg-white text-gray-900"
                                :class="{ 'border-red-500 focus:ring-red-500': editForm.errors.phone_brand, 'border-gray-300 focus:ring-blue-500': !editForm.errors.phone_brand }"
                            />
                            <p v-if="editForm.errors.phone_brand" class="text-xs text-red-400 mt-1">{{ editForm.errors.phone_brand }}</p>
                        </div>

                        <!-- Modelo -->
                        <div>
                            <label class="block text-white font-semibold mb-1 text-sm">Modelo</label>
                            <input
                                v-model="editForm.phone_model"
                                type="text"
                                maxlength="100"
                                placeholder="Ej: Galaxy S24"
                                class="w-full px-2.5 py-1.5 text-sm rounded-lg border focus:outline-none focus:ring-2 bg-white text-gray-900"
                                :class="{ 'border-red-500 focus:ring-red-500': editForm.errors.phone_model, 'border-gray-300 focus:ring-blue-500': !editForm.errors.phone_model }"
                            />
                            <p v-if="editForm.errors.phone_model" class="text-xs text-red-400 mt-1">{{ editForm.errors.phone_model }}</p>
                        </div>

                        <!-- Precio -->
                        <div>
                            <label class="block text-white font-semibold mb-1 text-sm">Precio</label>
                            <input
                                v-model.number="editForm.phone_price"
                                type="number"
                                step="0.01"
                                placeholder="0.00"
                                class="w-full px-2.5 py-1.5 text-sm rounded-lg border focus:outline-none focus:ring-2 bg-white text-gray-900"
                                :class="{ 'border-red-500 focus:ring-red-500': editForm.errors.phone_price, 'border-gray-300 focus:ring-blue-500': !editForm.errors.phone_price }"
                            />
                            <p v-if="editForm.errors.phone_price" class="text-xs text-red-400 mt-1">{{ editForm.errors.phone_price }}</p>
                        </div>

                        <!-- Tamaño de Pantalla -->
                        <div>
                            <label class="block text-white font-semibold mb-1 text-sm">Tamaño de Pantalla (pulgadas)</label>
                            <input
                                v-model.number="editForm.phone_display_size"
                                type="number"
                                step="0.1"
                                placeholder="6.5"
                                class="w-full px-2.5 py-1.5 text-sm rounded-lg border focus:outline-none focus:ring-2 bg-white text-gray-900"
                                :class="{ 'border-red-500 focus:ring-red-500': editForm.errors.phone_display_size, 'border-gray-300 focus:ring-blue-500': !editForm.errors.phone_display_size }"
                            />
                            <p v-if="editForm.errors.phone_display_size" class="text-xs text-red-400 mt-1">{{ editForm.errors.phone_display_size }}</p>
                        </div>

                        <!-- Código de Barras -->
                        <div>
                            <label class="block text-white font-semibold mb-1 text-sm">Código de Barras</label>
                            <input
                                v-model="editForm.barcode"
                                type="text"
                                maxlength="50"
                                placeholder="ABC123XYZ"
                                class="w-full px-2.5 py-1.5 text-sm rounded-lg border focus:outline-none focus:ring-2 bg-white text-gray-900"
                                :class="{ 'border-red-500 focus:ring-red-500': editForm.errors.barcode, 'border-gray-300 focus:ring-blue-500': !editForm.errors.barcode }"
                            />
                            <p v-if="editForm.errors.barcode" class="text-xs text-red-400 mt-1">{{ editForm.errors.barcode }}</p>
                        </div>

                        <!-- Tipo -->
                        <div>
                            <label class="block text-white font-semibold mb-1 text-sm">Tipo</label>
                            <select
                                v-model="editForm.phone_is_smartphone"
                                class="w-full px-2.5 py-1.5 text-sm rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white text-gray-900"
                            >
                                <option :value="true">Smartphone</option>
                                <option :value="false">Teléfono Básico</option>
                            </select>
                            <p v-if="editForm.errors.phone_is_smartphone" class="text-xs text-red-400 mt-1">{{ editForm.errors.phone_is_smartphone }}</p>
                        </div>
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
                    <svg class="mx-auto h-12 w-12 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <h3 class="mt-3 text-lg font-semibold text-white">Confirmar Eliminación</h3>
                    <p class="mt-2 text-sm text-gray-300">¿Está seguro de que desea eliminar el teléfono #{{ phoneToDelete }}? Esta acción es irreversible.</p>
                </div>
                <div class="mt-5 flex justify-center space-x-4">
                    <button @click="cancelDelete" type="button" class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-lg hover:bg-gray-700 transition duration-150 shadow-md">Cancelar</button>
                    <button @click="deletePhone" type="button" :disabled="router.processing" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition duration-150 shadow-md disabled:opacity-50">Eliminar</button>
                </div>
            </div>
        </div>

    </AppLayout>
</template>