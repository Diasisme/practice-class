<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    product: {  type: Object, required: true },
})

const form = useForm({
    product_name: props.product.product_name,
    product_description: props.product.product_description,
    price: props.product.price,
    quantity: props.product.quantity,
    is_active: props.product.is_active,
})

function submit() {
    form.put(`/products/${props.product.id}`)
}
</script>


<template>
    <h1>Ubah Produk</h1>
    <form @submit.prevent="submit">
        <div>
            <label>Nama Produk</label>
            <input v-model="form.product_name" type="text">
            <small v-if="form.errors.product_name">{{ form.errors.product_name }}
            </small>
        </div>

        <div>
            <label>Deskripsi Produk</label>
            <textarea v-model="form.product_description"></textarea>
        </div>

        <div>
            <label>Harga</label>
            <input v-model="form.price" type="number">
            <small v-if="form.errors.price">{{ form.errors.price }}</small>
        </div>

        <div>
            <label>Stok</label>
            <input v-model="form.quantity" type="number">
            <small v-if="form.errors.quantity">{{ form.errors.quantity }}</small>
        </div>

        <label>
            <input v-model="form.is_active" type="checkbox">
            Aktif
        </label>
        
        <button type="submit" :disabled="form.processing">Update</button>
    </form>
</template>