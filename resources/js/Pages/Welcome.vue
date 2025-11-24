<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});

function handleImageError() {
    document.getElementById('screenshot-container')?.classList.add('!hidden');
    document.getElementById('docs-card')?.classList.add('!row-span-1');
    document.getElementById('docs-card-content')?.classList.add('!flex-row');
    document.getElementById('background')?.classList.add('!hidden');
}
</script>

<template>
    <Head title="MobileStore - Bienvenido" />
    <div class="bg-gray-50 text-black/50 dark:bg-black dark:text-white/50">
        <img id="background" class="absolute -left-20 top-0 max-w-[877px] opacity-20" src="https://laravel.com/assets/img/welcome/background.svg" />
        <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-[#6366f1] selection:text-white">
            <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                <header class="grid grid-cols-2 items-center gap-2 py-10 lg:grid-cols-3">
                    <div class="flex lg:justify-center lg:col-start-2">
                        <div class="flex items-center gap-3">
                            <svg class="h-12 w-auto text-indigo-500 lg:h-16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="7" y="2" width="10" height="20" rx="2" stroke="currentColor" stroke-width="2"/>
                                <line x1="9" y1="5" x2="15" y2="5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <circle cx="12" cy="19" r="0.75" fill="currentColor"/>
                            </svg>
                            <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">MobileStore</span>
                        </div>
                    </div>
                    <nav v-if="canLogin" class="-mx-3 flex flex-1 justify-end">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#6366f1] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
                        >
                            Dashboard
                        </Link>

                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#6366f1] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
                            >
                                Iniciar Sesión
                            </Link>

                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#6366f1] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
                            >
                                Registrarse
                            </Link>
                        </template>
                    </nav>
                </header>

                <main class="mt-6">
                    <div class="grid gap-6 lg:grid-cols-2 lg:gap-8">
                        <a
                            href="#catalogo"
                            id="docs-card"
                            class="flex flex-col items-start gap-6 overflow-hidden rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#6366f1] md:row-span-3 lg:p-10 lg:pb-10 dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#6366f1]"
                        >
                            <div id="screenshot-container" class="relative flex w-full flex-1 items-stretch">
                                <div class="aspect-video h-full w-full flex-1 rounded-[10px] bg-gradient-to-br from-indigo-500 to-purple-600 p-8 flex items-center justify-center">
                                    <svg class="w-32 h-32 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="6" y="1" width="12" height="22" rx="2" stroke="currentColor" stroke-width="1.5"/>
                                        <line x1="8" y1="4" x2="16" y2="4" stroke="currentColor" stroke-width="1" stroke-linecap="round"/>
                                        <circle cx="12" cy="20" r="1" fill="currentColor"/>
                                        <rect x="8" y="6" width="8" height="11" rx="0.5" stroke="currentColor" stroke-width="0.5"/>
                                    </svg>
                                </div>
                                <div class="absolute -bottom-16 -left-16 h-40 w-[calc(100%+8rem)] bg-gradient-to-b from-transparent via-white to-white dark:via-zinc-900 dark:to-zinc-900"></div>
                            </div>

                            <div class="relative flex items-center gap-6 lg:items-end">
                                <div id="docs-card-content" class="flex items-start gap-6 lg:flex-col">
                                    <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-indigo-500/10 sm:size-16">
                                        <svg class="size-5 sm:size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M8 2H16C17.1046 2 18 2.89543 18 4V20C18 21.1046 17.1046 22 16 22H8C6.89543 22 6 21.1046 6 20V4C6 2.89543 6.89543 2 8 2Z" stroke="#6366f1" stroke-width="2"/>
                                            <path d="M10 5H14" stroke="#6366f1" stroke-width="1.5" stroke-linecap="round"/>
                                            <circle cx="12" cy="19" r="1" fill="#6366f1"/>
                                        </svg>
                                    </div>

                                    <div class="pt-3 sm:pt-5 lg:pt-0">
                                        <h2 class="text-xl font-semibold text-black dark:text-white">Catálogo de Celulares</h2>

                                        <p class="mt-4 text-sm/relaxed">
                                            Explora nuestra amplia colección de smartphones de las mejores marcas. Desde dispositivos de gama alta hasta opciones económicas, encuentra el celular perfecto que se adapte a tus necesidades y presupuesto.
                                        </p>
                                    </div>
                                </div>

                                <svg class="size-6 shrink-0 stroke-[#6366f1]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"/></svg>
                            </div>
                        </a>

                        <a
                            href="#comparador"
                            class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#6366f1] lg:pb-10 dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#6366f1]"
                        >
                            <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-indigo-500/10 sm:size-16">
                                <svg class="size-5 sm:size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="3" y="4" width="7" height="16" rx="1.5" stroke="#6366f1" stroke-width="1.5"/>
                                    <rect x="14" y="4" width="7" height="16" rx="1.5" stroke="#6366f1" stroke-width="1.5"/>
                                    <line x1="5" y1="7" x2="8" y2="7" stroke="#6366f1" stroke-linecap="round"/>
                                    <line x1="16" y1="7" x2="19" y2="7" stroke="#6366f1" stroke-linecap="round"/>
                                    <circle cx="6.5" cy="17.5" r="0.5" fill="#6366f1"/>
                                    <circle cx="17.5" cy="17.5" r="0.5" fill="#6366f1"/>
                                </svg>
                            </div>

                            <div class="pt-3 sm:pt-5">
                                <h2 class="text-xl font-semibold text-black dark:text-white">Comparador de Móviles</h2>

                                <p class="mt-4 text-sm/relaxed">
                                    Utiliza nuestro comparador avanzado para ver las especificaciones técnicas lado a lado. Compara procesadores, cámaras, baterías y más para tomar la mejor decisión de compra.
                                </p>
                            </div>

                            <svg class="size-6 shrink-0 self-center stroke-[#6366f1]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"/></svg>
                        </a>

                        <a
                            href="#ofertas"
                            class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#6366f1] lg:pb-10 dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:text-white/70 dark:hover:ring-zinc-700 dark:focus-visible:ring-[#6366f1]"
                        >
                            <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-indigo-500/10 sm:size-16">
                                <svg class="size-5 sm:size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke="#6366f1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>

                            <div class="pt-3 sm:pt-5">
                                <h2 class="text-xl font-semibold text-black dark:text-white">Ofertas Destacadas</h2>

                                <p class="mt-4 text-sm/relaxed">
                                    Descubre las mejores ofertas y promociones en smartphones. Actualizado diariamente con descuentos exclusivos, lanzamientos y paquetes especiales que no puedes perderte.
                                </p>
                            </div>

                            <svg class="size-6 shrink-0 self-center stroke-[#6366f1]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"/></svg>
                        </a>

                        <div class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] lg:pb-10 dark:bg-zinc-900 dark:ring-zinc-800">
                            <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-indigo-500/10 sm:size-16">
                                <svg class="size-5 sm:size-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="12" cy="12" r="9" stroke="#6366f1" stroke-width="1.5"/>
                                    <path d="M12 8V12L15 15" stroke="#6366f1" stroke-width="1.5" stroke-linecap="round"/>
                                </svg>
                            </div>

                            <div class="pt-3 sm:pt-5">
                                <h2 class="text-xl font-semibold text-black dark:text-white">Servicio Técnico</h2>

                                <p class="mt-4 text-sm/relaxed">
                                    Contamos con servicio técnico especializado para todas las marcas. Reparaciones, mantenimiento, cambio de pantallas y más. Garantía en todos nuestros servicios con técnicos certificados.
                                </p>
                            </div>
                        </div>
                    </div>
                </main>

                <footer class="py-16 text-center text-sm text-black dark:text-white/70">
                    MobileStore v1.0 - Laravel v{{ laravelVersion }} (PHP v{{ phpVersion }})
                </footer>
            </div>
        </div>
    </div>
</template>