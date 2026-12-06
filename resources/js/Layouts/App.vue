<script setup>
import { onMounted } from "vue";
import { router } from "@inertiajs/vue3";

// Halaman ini murni Bootstrap; dimuat on-demand agar tidak menimpa dunia Tailwind.
onMounted(() => import("bootstrap"));

function logout() {
    router.post("/logout");
}
</script>

<template>
    <div>
        <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
            <div class="container">
                <a class="navbar-brand" href="/"
                    >LARAVEL + VUE + INERTIA.JS</a
                >

                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse"
                    aria-controls="navbarCollapse"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <ul class="navbar-nav me-auto mb-2 mb-md-0">
                        <li class="nav-item">
                            <a class="nav-link" href="/posts/">POSTS</a>
                        </li>

                        <li class="nav-item">
                            <a
                                class="nav-link"
                                href="https://santrikoding.com/ebook"
                                target="_blank"
                                >EBOOK</a
                            >
                        </li>
                        <li class="nav-item">
                            <a
                                class="nav-link"
                                href="https://santrikoding.com/tutorial-set"
                                target="_blank"
                                >TUTORIAL SET</a
                            >
                        </li>
                    </ul>

                    <form class="d-flex">
                        <input
                            class="form-control me-2"
                            type="search"
                            placeholder="Search"
                            aria-label="Search"
                        />

                        <button class="btn btn-success" type="submit">
                            Search
                        </button>
                    </form>

                    <button
                        type="button"
                        class="btn btn-outline-light ms-md-2"
                        @click="logout"
                    >
                        Logout
                    </button>
                </div>
            </div>
        </nav>

        <main class="container mt-5">
            <slot />
        </main>
    </div>
</template>

<style scoped>
.mt-5 {
    margin-top: 100px !important;
}
</style>
