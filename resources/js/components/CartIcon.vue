<template>
  <div v-if="user">
    <a href="/cart" class="cart-icon">Cart</a>
  </div>
</template>

<script setup>
import { usePage } from '@inertiajs/inertia-vue3'
const page = usePage()
const user = page.props.value.auth?.user
</script>

<style scoped>
.cart-icon{display:inline-block;padding:6px 10px;background:#f3f4f6;border-radius:6px}
</style>
