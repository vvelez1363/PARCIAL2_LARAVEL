<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    category: Object,
    phones: Array
});

// Calcular estadísticas
const totalPhones = computed(() => props.phones?.length || 0);
const activePhones = computed(() => props.phones?.filter(p => p.status).length || 0);
const inactivePhones = computed(() => props.phones?.filter(p => !p.status).length || 0);

// Formatear fecha
const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES', { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
};

// Formatear precio
const formatPrice = (price) => {
    if (!price) return 'N/A';
    return new Intl.NumberFormat('es-CO', {
        style: 'currency',
        currency: 'COP',
        minimumFractionDigits: 0
    }).format(price);
};
</script>

<template>
    <AppLayout title="Detalle de Categoría">
        <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Botón de Regreso -->
            <div class="mb-6">
                <Link :href="route('categories.index')" class="inline-flex items-center gap-2 bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200 shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Volver al Listado
                </Link>
            </div>

            <!-- Información Principal de la Categoría -->
            <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl shadow-2xl overflow-hidden mb-8 border border-gray-700">
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-4">
                    <h1 class="text-3xl font-bold text-white flex items-center gap-3">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                        </svg>
                        {{ category.name }}
                    </h1>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Información Básica -->
                    <div class="space-y-4">
                        <div class="bg-gray-700 p-4 rounded-lg">
                            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">ID de Categoría</h3>
                            <p class="text-2xl font-bold text-white">#{{ category.id }}</p>
                        </div>

                        <div class="bg-gray-700 p-4 rounded-lg">
                            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">Estado</h3>
                            <span 
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold"
                                :class="category.status ? 'bg-green-500 text-white' : 'bg-red-500 text-white'"
                            >
                                <span class="w-2 h-2 rounded-full" :class="category.status ? 'bg-white' : 'bg-white'"></span>
                                {{ category.status ? 'Activo' : 'Inactivo' }}
                            </span>
                        </div>

                        <div class="bg-gray-700 p-4 rounded-lg">
                            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">Nivel</h3>
                            <div class="flex items-center gap-2">
                                <span class="text-2xl font-bold text-blue-400">{{ category.level }}</span>
                                <div class="flex gap-1">
                                    <span 
                                        v-for="n in 5" 
                                        :key="n"
                                        class="w-3 h-3 rounded-full"
                                        :class="n <= category.level ? 'bg-blue-400' : 'bg-gray-600'"
                                    ></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Descripción y Fechas -->
                    <div class="space-y-4">
                        <div class="bg-gray-700 p-4 rounded-lg h-full">
                            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">Descripción</h3>
                            <p class="text-white text-base leading-relaxed">
                                {{ category.description || 'Sin descripción disponible' }}
                            </p>
                        </div>

                        <div class="bg-gray-700 p-4 rounded-lg">
                            <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">Información Temporal</h3>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Creado:</span>
                                    <span class="text-white font-medium">{{ formatDate(category.created_at) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400">Actualizado:</span>
                                    <span class="text-white font-medium">{{ formatDate(category.updated_at) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estadísticas de Teléfonos -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl p-6 shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-sm font-medium">Total Teléfonos</p>
                            <p class="text-4xl font-bold text-white mt-2">{{ totalPhones }}</p>
                        </div>
                        <svg class="w-12 h-12 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-green-600 to-green-700 rounded-xl p-6 shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-green-100 text-sm font-medium">Activos</p>
                            <p class="text-4xl font-bold text-white mt-2">{{ activePhones }}</p>
                        </div>
                        <svg class="w-12 h-12 text-green-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-red-600 to-red-700 rounded-xl p-6 shadow-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-red-100 text-sm font-medium">Inactivos</p>
                            <p class="text-4xl font-bold text-white mt-2">{{ inactivePhones }}</p>
                        </div>
                        <svg class="w-12 h-12 text-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Listado de Teléfonos Relacionados -->
            <div class="bg-gray-800 rounded-xl shadow-2xl overflow-hidden border border-gray-700">
                <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4">
                    <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        Teléfonos Asociados
                    </h2>
                </div>

                <div v-if="totalPhones === 0" class="p-12 text-center">
                    <svg class="mx-auto h-16 w-16 text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-400 mb-2">No hay teléfonos asociados</h3>
                    <p class="text-gray-500">Esta categoría aún no tiene teléfonos registrados.</p>
                </div>

                <div v-else class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-700">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Modelo</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Marca</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Precio</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Stock</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Estado</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-300 uppercase tracking-wider">Fecha Creación</th>
                            </tr>
                        </thead>
                        <tbody class="bg-gray-800 divide-y divide-gray-700">
                            <tr v-for="phone in phones" :key="phone.id_phone" class="hover:bg-gray-700 transition duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-300">#{{ phone.id_phone }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <span class="text-sm font-semibold text-white">{{ phone.phone_model }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-300">{{ phone.phone_brand }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-bold text-green-400">{{ formatPrice(phone.phone_price) }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span 
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold"
                                        :class="phone.stock > 10 ? 'bg-green-900 text-green-300' : phone.stock > 0 ? 'bg-yellow-900 text-yellow-300' : 'bg-red-900 text-red-300'"
                                    >
                                        {{ phone.stock }} unidades
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span 
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold"
                                        :class="phone.status ? 'bg-green-900 text-green-300' : 'bg-red-900 text-red-300'"
                                    >
                                        <span class="w-1.5 h-1.5 rounded-full" :class="phone.status ? 'bg-green-400' : 'bg-red-400'"></span>
                                        {{ phone.status ? 'Activo' : 'Inactivo' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-400">
                                    {{ formatDate(phone.created_at) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>