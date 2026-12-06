<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { vReveal } from '@/Composables/reveal'

const page = usePage()
const user = computed(() => page.props.auth?.user ?? null)

const mobileOpen = ref(false)
const scrolled = ref(false)

const navLinks = [
    { label: 'Beranda', href: '#beranda' },
    { label: 'Fitur', href: '#fitur' },
    { label: 'Cara Kerja', href: '#cara-kerja' },
    { label: 'Statistik', href: '#statistik' },
]

const onScroll = () => {
    scrolled.value = window.scrollY > 12
}

onMounted(() => window.addEventListener('scroll', onScroll))
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll))

const logout = () => {
    mobileOpen.value = false
    router.post('/logout')
}
</script>

<template>
    <div class="min-h-screen bg-[#f5f5ef] font-sans text-[#19221d] antialiased">
        <!-- Navbar -->
        <header
            class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
            :class="scrolled ? 'bg-[#f5f5ef]/90 shadow-md shadow-[#19221d]/5 backdrop-blur' : 'bg-transparent'"
        >
            <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                <Link href="/" class="flex items-center gap-2 text-lg font-extrabold tracking-tight">
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#19221d] text-sm font-black text-[#d8f27a] shadow-lg shadow-[#19221d]/15"
                    >
                        Li
                    </span>
                    <span>laravel<span class="text-[#718d37]">-inertia</span></span>
                </Link>

                <div class="hidden items-center gap-8 md:flex">
                    <a
                        v-for="link in navLinks"
                        :key="link.href"
                        :href="link.href"
                        class="text-sm font-medium text-slate-600 transition hover:text-[#718d37]"
                    >
                        {{ link.label }}
                    </a>
                    <a
                        href="/posts"
                        class="text-sm font-medium text-slate-600 transition hover:text-[#718d37]"
                    >
                        Konten
                    </a>
                </div>

                <div class="hidden items-center gap-3 md:flex">
                    <template v-if="user">
                        <a
                            href="/posts"
                            class="rounded-xl bg-[#19221d] px-5 py-2.5 text-sm font-semibold text-[#d8f27a] shadow-lg shadow-[#19221d]/15 transition hover:-translate-y-0.5 hover:bg-[#2b382f]"
                        >
                            Posts
                        </a>
                        <button
                            type="button"
                            class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-white"
                            @click="logout"
                        >
                            Logout
                        </button>
                    </template>
                    <template v-else>
                        <Link
                            href="/login"
                            class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:text-[#718d37]"
                        >
                            Login
                        </Link>
                        <Link
                            href="/register"
                            class="rounded-xl bg-[#19221d] px-5 py-2.5 text-sm font-semibold text-[#d8f27a] shadow-lg shadow-[#19221d]/15 transition hover:-translate-y-0.5 hover:bg-[#2b382f]"
                        >
                            Register
                        </Link>
                    </template>
                </div>

                <button
                    type="button"
                    class="rounded-lg p-2 text-slate-700 transition hover:bg-white md:hidden"
                    aria-label="Buka menu"
                    @click="mobileOpen = !mobileOpen"
                >
                    <svg v-if="!mobileOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg v-else class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </nav>

            <!-- Mobile menu -->
            <div
                class="overflow-hidden bg-[#f5f5ef] shadow-lg transition-all duration-300 md:hidden"
                :class="mobileOpen ? 'max-h-96 border-t border-slate-200' : 'max-h-0'"
            >
                <div class="space-y-1 px-4 py-3">
                    <a
                        v-for="link in navLinks"
                        :key="link.href"
                        :href="link.href"
                        class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-white hover:text-[#718d37]"
                        @click="mobileOpen = false"
                    >
                        {{ link.label }}
                    </a>
                    <a
                        href="/posts"
                        class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-white hover:text-[#718d37]"
                    >
                        Konten
                    </a>
                    <div class="border-t border-slate-100 pt-3">
                        <template v-if="user">
                            <a
                                href="/posts"
                                class="block rounded-xl bg-[#19221d] px-4 py-2.5 text-center text-sm font-semibold text-[#d8f27a]"
                            >
                                Posts
                            </a>
                            <button
                                type="button"
                                class="mt-2 block w-full rounded-xl border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-600"
                                @click="logout"
                            >
                                Logout
                            </button>
                        </template>
                        <template v-else>
                            <Link
                                href="/login"
                                class="block rounded-xl border border-slate-200 px-4 py-2.5 text-center text-sm font-semibold text-slate-600"
                            >
                                Login
                            </Link>
                            <Link
                                href="/register"
                                class="mt-2 block rounded-xl bg-[#19221d] px-4 py-2.5 text-center text-sm font-semibold text-[#d8f27a]"
                            >
                                Register
                            </Link>
                        </template>
                    </div>
                </div>
            </div>
        </header>

        <main>
            <slot />
        </main>

        <!-- Footer -->
        <footer class="border-t border-slate-200 bg-[#eeefe7]">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="flex flex-col items-center justify-between gap-8 md:flex-row md:items-start">
                    <div class="max-w-sm text-center md:text-left">
                        <p class="text-lg font-extrabold tracking-tight">
                            laravel<span class="text-[#718d37]">-inertia</span>
                        </p>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">
                            Platform kelola konten berbasis Laravel 12, Inertia.js, dan Vue 3.
                            Cepat dibangun, nyaman dirawat.
                        </p>
                    </div>

                    <div class="flex flex-col items-center gap-3 text-sm text-slate-600 md:items-end">
                        <a href="mailto:halo@laravel-inertia.test" class="flex items-center gap-2 transition hover:text-[#718d37]">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                            halo@laravel-inertia.test
                        </a>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="flex items-center gap-2 transition hover:text-[#718d37]">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.87 9.87 0 004.74 1.21c5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.83 14.03c-.24.68-1.42 1.32-1.95 1.36-.5.05-.98.23-3.31-.69-2.79-1.1-4.55-3.97-4.69-4.16-.14-.19-1.12-1.5-1.12-2.86 0-1.36.71-2.02.96-2.3.25-.27.55-.34.73-.34h.52c.17 0 .4-.06.62.48.24.57.8 1.97.87 2.11.07.14.12.31.02.5-.09.19-.14.3-.28.47-.14.16-.29.37-.42.5-.14.14-.28.29-.12.57.16.28.72 1.18 1.54 1.92 1.06.94 1.95 1.24 2.23 1.37.28.14.44.12.6-.07.17-.19.69-.8.87-1.08.18-.28.37-.23.62-.14.25.09 1.63.77 1.9.91.28.14.47.21.54.33.07.12.07.68-.17 1.35z" />
                            </svg>
                            +62 812-3456-7890
                        </a>
                        <div class="flex items-center gap-4 pt-1">
                            <a href="https://github.com" target="_blank" rel="noopener" aria-label="GitHub" class="text-slate-400 transition hover:text-slate-700">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.58 2 12.25c0 4.53 2.87 8.37 6.84 9.73.5.1.68-.22.68-.49 0-.24-.01-.88-.01-1.72-2.78.62-3.37-1.37-3.37-1.37-.45-1.18-1.11-1.5-1.11-1.5-.91-.63.07-.62.07-.62 1 .07 1.53 1.06 1.53 1.06.9 1.57 2.35 1.12 2.92.85.09-.67.35-1.12.63-1.38-2.22-.26-4.55-1.14-4.55-5.06 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.3.1-2.71 0 0 .84-.28 2.75 1.05a9.35 9.35 0 015 0c1.91-1.33 2.75-1.05 2.75-1.05.55 1.41.2 2.45.1 2.71.64.72 1.03 1.63 1.03 2.75 0 3.93-2.34 4.8-4.57 5.05.36.32.68.94.68 1.9 0 1.37-.01 2.47-.01 2.81 0 .27.18.6.69.49A10.26 10.26 0 0022 12.25C22 6.58 17.52 2 12 2z"/></svg>
                            </a>
                            <a href="https://x.com" target="_blank" rel="noopener" aria-label="X (Twitter)" class="text-slate-400 transition hover:text-slate-700">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.9 2H22l-6.77 7.74L23.2 22h-6.23l-4.88-6.38L6.5 22H3.34l7.24-8.28L1.2 2h6.39l4.41 5.83L18.9 2zm-1.1 18.13h1.73L7.66 3.77H5.8l12 16.36z"/></svg>
                            </a>
                            <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram" class="text-slate-400 transition hover:text-slate-700">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="mt-10 border-t border-slate-200 pt-6 text-center text-xs text-slate-400">
                    &copy; {{ new Date().getFullYear() }} laravel-inertia. Dibuat dengan Laravel, Inertia.js, dan Vue 3.
                </div>
            </div>
        </footer>
    </div>
</template>

<style scoped>
html {
    scroll-behavior: smooth;
}
</style>
