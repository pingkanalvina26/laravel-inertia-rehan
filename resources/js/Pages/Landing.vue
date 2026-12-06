<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import LandingLayout from '@/Layouts/LandingLayout.vue'
import { vReveal } from '@/Composables/reveal'

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({ posts: 0, users: 0, posts_this_week: 0 }),
    },
})

const page = usePage()
const user = computed(() => page.props.auth?.user ?? null)

const statRefs = {
    posts: ref(null),
    users: ref(null),
    week: ref(null),
}

const displayStats = ref({ posts: 0, users: 0, week: 0 })
let observer = null

onMounted(() => {
    const targets = Object.entries(statRefs).map(([key, el]) => [key, el.value])
    observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return
                const key = entry.target.dataset.stat
                countUp(key, Number(props.stats[key === 'week' ? 'posts_this_week' : key]) || 0)
                observer.unobserve(entry.target)
            })
        },
        { threshold: 0.4 }
    )
    targets.forEach(([, el]) => el && observer.observe(el))
})

onBeforeUnmount(() => observer?.disconnect())

const countUp = (key, target) => {
    const duration = 1200
    const start = performance.now()
    const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1)
        const eased = 1 - Math.pow(1 - progress, 3)
        displayStats.value[key] = Math.round(target * eased)
        if (progress < 1) requestAnimationFrame(tick)
    }
    requestAnimationFrame(tick)
}

const features = [
    {
        title: 'CRUD Konten Instan',
        desc: 'Buat, sunting, dan hapus konten lewat antarmuka yang responsif. Semua tersimpan rapi di database MySQL.',
        icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V6a2.25 2.25 0 00-2.25-2.25H6A2.25 2.25 0 003.75 6v10.5A2.25 2.25 0 006 18.75h2.25" />',
    },
    {
        title: 'Autentikasi Aman',
        desc: 'Login, register, dan reset password sudah ditangani Laravel Breeze. Hak akses halaman terjaga oleh middleware.',
        icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />',
    },
    {
        title: 'Reaktif Tanpa Refresh',
        desc: 'Inertia.js + Vue 3 membuat navigasi terasa seperti SPA, tapi tetap memakai kekuatan Laravel di backend.',
        icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />',
    },
    {
        title: 'Responsif di Semua Perangkat',
        desc: 'Dibangun dengan Tailwind CSS, tampilan menyesuaikan mulus dari ponsel hingga layar lebar.',
        icon: '<path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h2.25A2.25 2.25 0 0015 18v-2.25m-1.5-13.5h.008v.008h-.008V4.5zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />',
    },
]

const steps = [
    {
        no: '01',
        title: 'Buat Akun',
        desc: 'Daftar lewat halaman register, lalu langsung masuk ke halaman Posts untuk mengelola konten.',
    },
    {
        no: '02',
        title: 'Kelola Konten',
        desc: 'Tambah, sunting, dan hapus konten lewat form yang simpel. Data tersimpan real-time ke database.',
    },
    {
        no: '03',
        title: 'Pantau Berkembang',
        desc: 'Statistik konten di beranda terisi otomatis dari data asli — lihat platformmu tumbuh setiap minggu.',
    },
]
</script>

<template>
    <LandingLayout>
        <!-- Hero -->
        <section id="beranda" class="relative overflow-hidden bg-[#f5f5ef] pt-32 pb-20 sm:pt-40 sm:pb-28">
            <div class="pointer-events-none absolute right-[-8rem] top-24 h-80 w-80 rounded-full bg-[#d8f27a]/35 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-0 left-0 h-px w-full bg-gradient-to-r from-transparent via-[#d9ddd1] to-transparent"></div>

            <div class="relative mx-auto grid max-w-7xl items-center gap-16 px-4 sm:px-6 lg:grid-cols-[0.9fr_1.1fr] lg:px-8">
                <div v-reveal>
                    <span class="inline-flex items-center gap-2 rounded-full border border-[#dce4ca] bg-white/70 px-4 py-1.5 text-xs font-semibold text-[#526b2a]">
                        <span class="h-2 w-2 rounded-full bg-[#93b84d]"></span>
                        Laravel 12 <span class="text-[#b8c0ad]">/</span> Inertia.js <span class="text-[#b8c0ad]">/</span> Vue 3
                    </span>
                    <h1 class="mt-7 max-w-xl text-5xl font-semibold leading-[1.05] tracking-[-0.055em] text-[#19221d] sm:text-6xl lg:text-7xl">
                        Ruang kerja
                        <span class="font-serif font-medium italic text-[#718d37]">konten</span>
                        yang terasa lebih rapi.
                    </h1>
                    <p class="mt-6 max-w-lg text-base leading-7 text-[#69736c] sm:text-lg">
                        Tulis, kelola, dan kembangkan ide dalam satu tempat. Alur sederhana dengan
                        fondasi Laravel yang bisa diandalkan.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a
                            v-if="user"
                            href="/posts"
                            class="group inline-flex items-center gap-3 rounded-full bg-[#19221d] px-6 py-3.5 text-sm font-semibold text-[#d8f27a] transition hover:bg-[#2b382f]"
                        >
                            Masuk Aplikasi
                            <span class="transition group-hover:translate-x-1">→</span>
                        </a>
                        <Link
                            v-else
                            href="/register"
                            class="group inline-flex items-center gap-3 rounded-full bg-[#19221d] px-6 py-3.5 text-sm font-semibold text-[#d8f27a] transition hover:bg-[#2b382f]"
                        >
                            Mulai Menulis
                            <span class="transition group-hover:translate-x-1">→</span>
                        </Link>
                        <a
                            href="/posts"
                            class="rounded-full border border-[#d9ddd1] bg-white/70 px-6 py-3.5 text-sm font-semibold text-[#38443b] transition hover:border-[#9bb566] hover:bg-white"
                        >
                            Lihat Konten
                        </a>
                    </div>
                    <p class="mt-6 text-sm text-[#858d84]">
                        Sudah punya akun?
                        <Link href="/login" class="font-semibold text-[#526b2a] hover:text-[#19221d]">Login di sini</Link>
                    </p>
                </div>

                <div v-reveal="150" class="relative mx-auto w-full max-w-2xl">
                    <div class="absolute -inset-5 -z-10 rounded-[2.5rem] bg-[#d8f27a]/25 blur-2xl"></div>
                    <div class="overflow-hidden rounded-[1.75rem] border border-[#344239] bg-[#19221d] p-4 text-white shadow-2xl shadow-[#19221d]/20 sm:p-6">
                        <div class="flex items-center justify-between border-b border-white/10 pb-4">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#d8f27a] text-sm font-black text-[#19221d]">L.</span>
                                <div>
                                    <p class="text-sm font-semibold">Ruang kerja</p>
                                    <p class="text-xs text-white/45">Selamat datang kembali</p>
                                </div>
                            </div>
                            <span class="rounded-full border border-white/10 px-3 py-1 text-[11px] text-white/60">Overview</span>
                        </div>

                        <div class="mt-5 grid gap-4 sm:grid-cols-[1.2fr_0.8fr]">
                            <div class="rounded-2xl bg-[#253129] p-5">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <p class="text-xs text-white/50">Aktivitas minggu ini</p>
                                        <p class="mt-2 text-3xl font-semibold tracking-tight">{{ stats.posts_this_week }}<span class="ml-2 text-sm font-normal text-white/45">konten baru</span></p>
                                    </div>
                                    <span class="rounded-full bg-[#d8f27a]/15 px-2.5 py-1 text-[10px] font-semibold text-[#d8f27a]">+ aktif</span>
                                </div>
                                <div class="mt-5 flex h-24 items-end gap-2">
                                    <div v-for="(height, i) in [36, 52, 42, 68, 48, 82, 61]" :key="i" class="flex-1 rounded-t-md bg-[#d8f27a]" :style="{ height: `${height}%`, opacity: 0.35 + i * 0.09 }"></div>
                                </div>
                                <div class="mt-2 flex justify-between text-[10px] text-white/35">
                                    <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                                </div>
                            </div>

                            <div class="grid grid-rows-2 gap-4">
                                <div class="rounded-2xl bg-[#d8f27a] p-5 text-[#19221d]">
                                    <p class="text-xs font-medium text-[#19221d]/60">Total konten</p>
                                    <p class="mt-3 text-4xl font-semibold tracking-tight">{{ stats.posts }}</p>
                                    <p class="mt-1 text-xs text-[#19221d]/60">tersimpan di workspace</p>
                                </div>
                                <div class="rounded-2xl border border-white/10 bg-white/[0.04] p-5">
                                    <p class="text-xs text-white/50">Komunitas</p>
                                    <p class="mt-3 text-4xl font-semibold tracking-tight">{{ stats.users }}</p>
                                    <p class="mt-1 text-xs text-white/40">pengguna terdaftar</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 rounded-2xl border border-white/10 bg-white/[0.04] p-5">
                            <div class="mb-4 flex items-center justify-between">
                                <p class="text-sm font-medium">Yang sedang kamu kerjakan</p>
                                <span class="text-xs text-[#d8f27a]">Lihat semua ↗</span>
                            </div>
                            <div v-for="(item, i) in ['Cerita baru dimulai dari sini', 'Catatan untuk ide berikutnya']" :key="item" class="flex items-center gap-3 border-t border-white/[0.08] py-3 first:border-t-0">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg text-xs font-semibold" :class="i === 0 ? 'bg-[#d8f27a]/15 text-[#d8f27a]' : 'bg-white/10 text-white/60'">0{{ i + 1 }}</span>
                                <span class="flex-1 text-xs text-white/75">{{ item }}</span>
                                <span class="text-[10px] text-white/35">Draft</span>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-5 -left-3 hidden items-center gap-3 rounded-2xl border border-[#e5e8dc] bg-white px-4 py-3 shadow-xl shadow-[#19221d]/10 sm:flex">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#eef4df] text-lg text-[#718d37]">✦</span>
                        <div>
                            <p class="text-xs font-semibold text-[#19221d]">Alur kerja lebih tenang</p>
                            <p class="mt-0.5 text-[10px] text-[#858d84]">Semua ide, satu tempat.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Fitur -->
        <section id="fitur" class="py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center" v-reveal>
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#718d37]">Dirancang untuk fokus</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Semua yang kamu butuhkan untuk mulai</h2>
                    <p class="mt-4 text-slate-600">
                        Bukan sekadar demo — fondasi lengkap pengelolaan konten yang siap dikembangkan.
                    </p>
                </div>

                <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="(feature, i) in features"
                        :key="feature.title"
                        v-reveal="i * 100"
                        class="group rounded-2xl border border-[#e5e8dc] bg-white/80 p-7 shadow-sm transition duration-300 hover:-translate-y-1.5 hover:border-[#c5d49f] hover:bg-white hover:shadow-xl hover:shadow-[#19221d]/5"
                    >
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#19221d] text-[#d8f27a] shadow-lg shadow-[#19221d]/10 transition group-hover:scale-110">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" v-html="feature.icon"></svg>
                        </div>
                        <h3 class="mt-5 text-lg font-bold">{{ feature.title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ feature.desc }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cara Kerja -->
        <section id="cara-kerja" class="bg-[#eeefe7] py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center" v-reveal>
                    <p class="text-sm font-bold uppercase tracking-[0.2em] text-[#718d37]">Alur yang sederhana</p>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Tiga langkah, langsung jalan</h2>
                    <p class="mt-4 text-slate-600">Tidak ada konfigurasi rumit. Dari nol sampai konten tayang, kurang dari lima menit.</p>
                </div>

                <div class="relative mt-16 grid gap-10 md:grid-cols-3">
                    <div class="absolute top-8 left-[16%] hidden h-px w-[68%] bg-[#cbd3bd] md:block"></div>
                    <div v-for="(step, i) in steps" :key="step.no" v-reveal="i * 120" class="relative text-center">
                        <div class="relative z-10 mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#19221d] text-xl font-black text-[#d8f27a] shadow-lg shadow-[#19221d]/10 ring-4 ring-[#eeefe7]">
                            {{ step.no }}
                        </div>
                        <h3 class="mt-6 text-lg font-bold">{{ step.title }}</h3>
                        <p class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-slate-500">{{ step.desc }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistik -->
        <section id="statistik" class="py-20 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="relative overflow-hidden rounded-[2rem] bg-[#19221d] px-6 py-16 shadow-2xl shadow-[#19221d]/15 sm:px-12">
                    <div class="pointer-events-none absolute inset-0">
                        <div class="absolute -top-24 -right-24 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
                        <div class="absolute -bottom-32 -left-16 h-72 w-72 rounded-full bg-[#d8f27a]/15 blur-3xl"></div>
                    </div>

                    <div class="relative text-center" v-reveal>
                        <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">Angka yang benar-benar terjadi</h2>
                        <p class="mx-auto mt-3 max-w-xl text-white/60">
                            Statistik ini diambil langsung dari database — bukan angka hiasan.
                        </p>
                    </div>

                    <div class="relative mt-12 grid gap-8 text-center sm:grid-cols-3">
                        <div v-reveal="100">
                            <div :ref="(el) => (statRefs.posts.value = el)" data-stat="posts" class="text-5xl font-black text-white tabular-nums">
                                {{ displayStats.posts }}<span class="text-[#d8f27a]">+</span>
                            </div>
                            <p class="mt-2 text-sm font-medium uppercase tracking-wider text-white/50">Konten Terbit</p>
                        </div>
                        <div v-reveal="200">
                            <div :ref="(el) => (statRefs.users.value = el)" data-stat="users" class="text-5xl font-black text-white tabular-nums">
                                {{ displayStats.users }}<span class="text-[#d8f27a]">+</span>
                            </div>
                            <p class="mt-2 text-sm font-medium uppercase tracking-wider text-white/50">Pengguna Aktif</p>
                        </div>
                        <div v-reveal="300">
                            <div :ref="(el) => (statRefs.week.value = el)" data-stat="week" class="text-5xl font-black text-white tabular-nums">
                                {{ displayStats.week }}
                            </div>
                            <p class="mt-2 text-sm font-medium uppercase tracking-wider text-white/50">Konten Baru Minggu Ini</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="pb-24">
            <div class="mx-auto max-w-4xl px-4 text-center sm:px-6" v-reveal>
                <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">
                    Siap membangun
                    <span class="font-serif font-medium italic text-[#718d37]">konten pertamamu?</span>
                </h2>
                <p class="mx-auto mt-4 max-w-xl text-slate-600">
                    Buat akun sekarang dan rasakan nyamannya mengelola konten dengan Laravel + Inertia + Vue.
                </p>
                <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                    <a
                        v-if="user"
                        href="/posts"
                        class="rounded-full bg-[#19221d] px-8 py-4 text-sm font-semibold text-[#d8f27a] transition hover:-translate-y-0.5 hover:bg-[#2b382f]"
                    >
                        Lanjut ke Kelola Konten
                    </a>
                    <Link
                        v-else
                        href="/register"
                        class="rounded-full bg-[#19221d] px-8 py-4 text-sm font-semibold text-[#d8f27a] transition hover:-translate-y-0.5 hover:bg-[#2b382f]"
                    >
                        Daftar Gratis Sekarang
                    </Link>
                    <Link
                        v-if="!user"
                        href="/login"
                        class="rounded-full border border-[#d9ddd1] bg-white px-8 py-4 text-sm font-semibold text-slate-700 transition hover:border-[#9bb566] hover:bg-[#f9fbf4]"
                    >
                        Saya Sudah Punya Akun
                    </Link>
                </div>
            </div>
        </section>
    </LandingLayout>
</template>
