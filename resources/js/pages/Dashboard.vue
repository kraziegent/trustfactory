<script setup lang="ts">

import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem, Product, Paginator } from '@/types';
import { Head } from '@inertiajs/vue3';
import ProductCard from '@/components/ProductCard.vue';
import { router } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const props = defineProps<{
        products: Paginator<Product>;
}>();
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div class="product-grid">
                <template v-if="props.products && props.products.data && props.products.data.length">
                    <ProductCard v-for="product in props.products.data" :key="product.id" :product="product" />
                </template>
                <div v-else class="col-span-full text-center text-sm text-muted">No products found.</div>
            </div>

            <div class="mt-6 flex justify-center">
                <nav class="flex items-center gap-2">
                    <template v-if="props.products && props.products.links">
                        <button
                            v-for="link in props.products.links"
                            :key="link.label"
                            v-html="link.label"
                            :disabled="!link.url"
                            @click.prevent="() => { if (link.url) router.get(link.url, {}, { preserveState: true }); }"
                            class="px-3 py-1 border rounded text-sm"
                        ></button>
                    </template>
                </nav>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.product-grid{display:grid;gap:16px;grid-template-columns:repeat(1,1fr)}
@media (min-width:640px){
    .product-grid{grid-template-columns:repeat(2,1fr)}
}
@media (min-width:768px){
    .product-grid{grid-template-columns:repeat(3,1fr)}
}
@media (min-width:1024px){
    .product-grid{grid-template-columns:repeat(4,1fr)}
}
.min-h-screen{min-height:100vh}
</style>
