<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    categories: Array
});

const form = useForm({
    phone_brand: '',
    phone_model: '',
    phone_price: 0,
    phone_display_size: 5.0,
    phone_is_smartphone: true,
    barcode: '',
    fk_category_phone: null
});

const submit = () => {
    form.post(route('phones.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <AppLayout title="Crear Teléfono">
        <div class="py-8 max-w-4xl mx-auto px-4">
            <div class="mb-6">
                <Link :href="route('phones.index')" class="inline-flex items-center gap-2 bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Volver al Listado
                </Link>
            </div>

            <div class="bg-gray-800 rounded-xl shadow-2xl p-8 border border-gray-700">
                <h1 class="text-3xl font-bold text-white mb-6 flex items-center gap-3">
                    <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Crear Nuevo Teléfono
                </h1>

                <form @submit.prevent="submit" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Marca -->
                        <div>
                            <label class="block text-white font-semibold mb-2">Marca *</label>
                            <input 
                                v-model="form.phone_brand" 
                                type="text" 
                                required
                                minlength="2"
                                maxlength="100"
                                placeholder="Ej: Samsung, Apple, Xiaomi"
                                class="w-full px-4 py-2 rounded-lg border bg-white text-gray-900 focus:ring-2 focus:ring-green-500"
                                :class="{ 'border-red-500': form.errors.phone_brand }"
                            />
                            <p v-if="form.errors.phone_brand" class="text-xs text-red-400 mt-1">{{ form.errors.phone_brand }}</p>
                        </div>

                        <!-- Modelo -->
                        <div>
                            <label class="block text-white font-semibold mb-2">Modelo *</label>
                            <input 
                                v-model="form.phone_model" 
                                type="text" 
                                required
                                minlength="2"
                                maxlength="100"
                                placeholder="Ej: Galaxy S23, iPhone 15"
                                class="w-full px-4 py-2 rounded-lg border bg-white text-gray-900 focus:ring-2 focus:ring-green-500"
                                :class="{ 'border-red-500': form.errors.phone_model }"
                            />
                            <p v-if="form.errors.phone_model" class="text-xs text-red-400 mt-1">{{ form.errors.phone_model }}</p>
                        </div>

                        <!-- Precio -->
                        <div>
                            <label class="block text-white font-semibold mb-2">Precio (COP) *</label>
                            <input 
                                v-model.number="form.phone_price" 
                                type="number" 
                                step="0.01"
                                min="0"
                                max="999999.99"
                                required
                                placeholder="Ej: 1500000"
                                class="w-full px-4 py-2 rounded-lg border bg-white text-gray-900 focus:ring-2 focus:ring-green-500"
                                :class="{ 'border-red-500': form.errors.phone_price }"
                            />
                            <p v-if="form.errors.phone_price" class="text-xs text-red-400 mt-1">{{ form.errors.phone_price }}</p>
                        </div>

                        <!-- Tamaño de Pantalla -->
                        <div>
                            <label class="block text-white font-semibold mb-2">Tamaño de Pantalla (pulgadas) *</label>
                            <input 
                                v-model.number="form.phone_display_size" 
                                type="number" 
                                step="0.1"
                                min="3"
                                max="10"
                                required
                                placeholder="Ej: 6.5"
                                class="w-full px-4 py-2 rounded-lg border bg-white text-gray-900 focus:ring-2 focus:ring-green-500"
                                :class="{ 'border-red-500': form.errors.phone_display_size }"
                            />
                            <p v-if="form.errors.phone_display_size" class="text-xs text-red-400 mt-1">{{ form.errors.phone_display_size }}</p>
                        </div>

                        <!-- Código de Barras -->
                        <div>
                            <label class="block text-white font-semibold mb-2">Código de Barras *</label>
                            <input 
                                v-model="form.barcode" 
                                type="text" 
                                required
                                maxlength="50"
                                placeholder="Ej: AB12345CD"
                                class="w-full px-4 py-2 rounded-lg border bg-white text-gray-900 focus:ring-2 focus:ring-green-500"
                                :class="{ 'border-red-500': form.errors.barcode }"
                            />
                            <p v-if="form.errors.barcode" class="text-xs text-red-400 mt-1">{{ form.errors.barcode }}</p>
                        </div>

                        <!-- Categoría -->
                        <div>
                            <label class="block text-white font-semibold mb-2">Categoría *</label>
                            <select 
                                v-model.number="form.fk_category_phone" 
                                required
                                class="w-full px-4 py-2 rounded-lg border bg-white text-gray-900 focus:ring-2 focus:ring-green-500"
                                :class="{ 'border-red-500': form.errors.fk_category_phone }"
                            >
                                <option :value="null" disabled>Seleccione una categoría</option>
                                <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                    {{ cat.name }}
                                </option>
                            </select>
                            <p v-if="form.errors.fk_category_phone" class="text-xs text-red-400 mt-1">{{ form.errors.fk_category_phone }}</p>
                        </div>
                    </div>

                    <!-- Es Smartphone -->
                    <div class="bg-gray-700 p-4 rounded-lg">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input 
                                v-model="form.phone_is_smartphone" 
                                type="checkbox" 
                                class="w-5 h-5 text-green-600 rounded focus:ring-2 focus:ring-green-500"
                            />
                            <span class="text-white font-semibold">¿Es un Smartphone?</span>
                        </label>
                        <p class="text-gray-400 text-sm mt-1 ml-8">Marque si el dispositivo tiene funciones inteligentes (apps, internet, etc.)</p>
                    </div>

                    <!-- Botones -->
                    <div class="flex justify-end gap-4 pt-4">
                        <Link 
                            :href="route('phones.index')" 
                            class="bg-gray-600 hover:bg-gray-700 text-white font-semibold px-6 py-3 rounded-lg transition shadow-lg"
                        >
                            Cancelar
                        </Link>
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-lg transition shadow-lg disabled:opacity-50 flex items-center gap-2"
                        >
                            <svg v-if="!form.processing" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>{{ form.processing ? 'Guardando...' : 'Crear Teléfono' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>