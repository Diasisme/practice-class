<script setup>
defineProps({
    product: { type: Object, required: true },
})

defineEmits(['delete'])
</script>

<template>
    <div class="card">
        <h3>{{ product.product_name }}</h3>
        <p class="price">Rp.{{ Number(product.price).toLocaleString('id-ID') }}</p>
        <span v.if ="!product.is_active" class="badge">Nonaktif</span>
        <button @click="$emit('delete', product.id)">Hapus</button>
    </div>
</template>