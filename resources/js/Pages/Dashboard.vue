<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { ref } from 'vue';

// Datos de ejemplo para el dashboard de celulares
const stats = ref([
    { label: 'Celulares en Stock', value: '247', icon: 'phone', color: 'indigo' },
    { label: 'Ventas Hoy', value: '18', icon: 'cart', color: 'green' },
    { label: 'Reparaciones Pendientes', value: '12', icon: 'wrench', color: 'yellow' },
    { label: 'Clientes Activos', value: '1,234', icon: 'users', color: 'blue' },
]);

const recentDevices = ref([
    { brand: 'Samsung', model: 'Galaxy S24', price: '$899', stock: 15, image: '📱' },
    { brand: 'Apple', model: 'iPhone 15 Pro', price: '$1,199', stock: 8, image: '📱' },
    { brand: 'Xiaomi', model: 'Redmi Note 13', price: '$299', stock: 32, image: '📱' },
    { brand: 'Google', model: 'Pixel 8', price: '$699', stock: 12, image: '📱' },
]);
</script>

<template>
    <AppLayout title="Dashboard - MobileStore">
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight flex items-center gap-2">
                    <svg class="w-6 h-6 text-indigo-500" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="7" y="2" width="10" height="20" rx="2" stroke="currentColor" stroke-width="2"/>
                        <line x1="9" y1="5" x2="15" y2="5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <circle cx="12" cy="19" r="0.75" fill="currentColor"/>
                    </svg>
                    Dashboard - Gestión de Celulares
                </h2>
                <span class="text-sm text-gray-600 dark:text-gray-400">
                    {{ new Date().toLocaleDateString('es-ES', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
                </span>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Tarjetas de Estadísticas -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div v-for="stat in stats" :key="stat.label" 
                         class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg p-6 transform transition hover:scale-105">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ stat.label }}</p>
                                <p class="text-3xl font-bold mt-2" 
                                   :class="`text-${stat.color}-600 dark:text-${stat.color}-400`">
                                    {{ stat.value }}
                                </p>
                            </div>
                            <div class="p-3 rounded-full" 
                                 :class="`bg-${stat.color}-100 dark:bg-${stat.color}-900/20`">
                                <svg v-if="stat.icon === 'phone'" class="w-8 h-8" :class="`text-${stat.color}-600`" viewBox="0 0 24 24" fill="none">
                                    <rect x="7" y="2" width="10" height="20" rx="2" stroke="currentColor" stroke-width="2"/>
                                    <line x1="9" y1="5" x2="15" y2="5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                    <circle cx="12" cy="19" r="0.75" fill="currentColor"/>
                                </svg>
                                <svg v-else-if="stat.icon === 'cart'" class="w-8 h-8" :class="`text-${stat.color}-600`" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <svg v-else-if="stat.icon === 'wrench'" class="w-8 h-8" :class="`text-${stat.color}-600`" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="12" cy="12" r="3" stroke-width="2"/>
                                </svg>
                                <svg v-else-if="stat.icon === 'users'" class="w-8 h-8" :class="`text-${stat.color}-600`" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Dispositivos Recientes -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Dispositivos Recientes en Inventario
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                            Dispositivo
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                            Marca
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                            Precio
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                            Stock
                                        </th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                            Acciones
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    <tr v-for="device in recentDevices" :key="device.model" class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <span class="text-2xl mr-3">{{ device.image }}</span>
                                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ device.model }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ device.brand }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900 dark:text-white">
                                            {{ device.price }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full"
                                                  :class="device.stock > 20 ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400' : 
                                                          device.stock > 10 ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400' : 
                                                          'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400'">
                                                {{ device.stock }} unidades
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <button class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 mr-3">
                                                Ver
                                            </button>
                                            <button class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-300">
                                                Editar
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Acceso Rápido -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                    <a href="#" class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg p-6 text-white hover:shadow-2xl transform hover:scale-105 transition">
                        <h4 class="text-lg font-semibold mb-2">Agregar Nuevo Celular</h4>
                        <p class="text-sm opacity-90">Registra un nuevo dispositivo en el inventario</p>
                    </a>
                    <a href="#" class="bg-gradient-to-br from-green-500 to-teal-600 rounded-lg p-6 text-white hover:shadow-2xl transform hover:scale-105 transition">
                        <h4 class="text-lg font-semibold mb-2">Procesar Venta</h4>
                        <p class="text-sm opacity-90">Registra una nueva venta de celular</p>
                    </a>
                    <a href="#" class="bg-gradient-to-br from-yellow-500 to-orange-600 rounded-lg p-6 text-white hover:shadow-2xl transform hover:scale-105 transition">
                        <h4 class="text-lg font-semibold mb-2">Nueva Reparación</h4>
                        <p class="text-sm opacity-90">Registra un servicio técnico</p>
                    </a>
                </div>
            </div>
        </div>
    </AppLayout>
</template>