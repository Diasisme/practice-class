<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'

defineOptions({
    layout: AppLayout,
})


const props = defineProps({
    products: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
})

const search = ref(props.filters.search ?? '')
let timer = null


function deleteProduct(id) {
    if (confirm('Hapus produk ini?')) {
        router.delete(`/products/${id}`)
    }
}

watch(search, (value) => {
    clearTimeout(timer)
    timer = setTimeout(() => {
        router.get('/products', { search: value }, { 
            preserveState: true, 
            replace: true,
            only: ['products', 'filters'],
        })
    }, 300)
})
</script>

<template>
    <Head title="Daftar Produk"/>

    <h1>Daftar Produk</h1>
    
    <input v-model="search" type="text" placeholder="Cari produk...">

    <table border="1">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="product in products.data" :key="product.id">
                <td>{{ product.product_name }}</td>
                <td>Rp.{{ Number(product.price).toLocaleString('id-ID') }}</td>
                <td>{{ product.quantity }}</td>
                <td>{{ product.is_active ? 'Aktif' : 'Non Aktif' }}</td>
                <td>
                    <Link :href="`/products/${product.id}/edit`" class="btn btn-warning">Edit</Link>
                    <button @click="deleteProduct(product.id)" class="btn btn-danger">Hapus</button>
                </td>
            </tr>
        </tbody>
    </table>

    <nav>
        <template v-for="link in products.links" :key="link.label">
            <Link v-if="link.url" :href="link.url" v-html="link.label"
                :class="{ active: link.active }" preserve-scroll/>
            <span v-else v-html="link.label"/>
        </template>
    </nav>

</template>