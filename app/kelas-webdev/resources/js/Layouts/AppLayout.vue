<script setup>
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()

const success = computed(() => page.props.flash?.success)
const error = computed(() => page.props.flash?.error)
</script>

<template>
    <header>
        <nav>
            <Link href="/products" class="nav-link">Daftar Product</Link>
            <Link href="/products/create" class="btn btn-primary">Tambah Produk</Link>
            <Link href="/logout" method="post" class="btn btn-danger">Logout</Link>
        </nav>
    </header>

    <main>
        <div v-if="success" class="alert alert-success">
            {{ success }}
        </div>
        
        <div v-if="error" class="alert alert-danger">
            {{ error }}
        </div>

        <slot />
    </main>
</template>