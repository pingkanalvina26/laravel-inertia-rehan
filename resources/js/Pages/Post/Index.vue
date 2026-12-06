<script setup>
import Layout from '../../Layouts/App.vue'
import { Link, router } from '@inertiajs/vue3'

const props = defineProps({
    posts: {
        type: Array,
        default: () => [],
    },
})

function deletePost(id) {
    if (confirm('Yakin ingin menghapus data ini?')) {
        router.delete(`/posts/${id}`)
    }
}
</script>

<template>
    <Layout>
        <div class="mt-4">
            <div
                v-if="$page.props.flash?.message"
                class="alert alert-success"
                role="alert"
            >
                {{ $page.props.flash.message }}
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="mb-0">Data Posts</h2>

                <Link href="/posts/create" class="btn btn-primary">
                    Tambah Data
                </Link>
            </div>

            <div class="card border-0 rounded shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th width="70">No</th>
                                    <th>Title</th>
                                    <th>Content</th>
                                    <th width="190">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr v-if="props.posts.length === 0">
                                    <td colspan="4" class="text-center">
                                        Belum ada data.
                                    </td>
                                </tr>

                                <tr
                                    v-for="(post, index) in props.posts"
                                    :key="post.id"
                                >
                                    <td>{{ index + 1 }}</td>
                                    <td>{{ post.title }}</td>
                                    <td>{{ post.content }}</td>
                                    <td>
                                        <Link
                                            :href="`/posts/${post.id}/edit`"
                                            class="btn btn-warning btn-sm me-1"
                                        >
                                            Edit
                                        </Link>

                                        <button
                                            type="button"
                                            class="btn btn-danger btn-sm"
                                            @click="deletePost(post.id)"
                                        >
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </Layout>
</template>
