<script setup lang="ts">

import { Head, Link, router } from '@inertiajs/vue3'
import axios from 'axios'
import { ref, computed } from 'vue'
import { TooltipProvider } from '@/components/ui/tooltip'
import { Button } from '@/components/ui/button'
import type { Product, BreadcrumbItem } from '@/types'
import AppLayout from '@/layouts/AppLayout.vue'

const props = defineProps<{
    product: Product;
    canRegister: boolean;
}>()
const qty = ref(1)
const activeIndex = ref(0)

const images = computed(() => (props.product.images && props.product.images.length) ? props.product.images : (props.product.image ? [props.product.image] : ['/images/placeholder.png']))

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Products', href: '/products' },
  { title: props.product.name, href: `/products/${props.product.id}` },
]

function addToCart() {
  axios.post('/cart/add', { product_id: props.product.id, quantity: qty.value }).then(() => (window.location.href = '/cart'))
}

function prevImage() {
  activeIndex.value = (activeIndex.value - 1 + images.value.length) % images.value.length
}

function nextImage() {
  activeIndex.value = (activeIndex.value + 1) % images.value.length
}
</script>

<template>
  <Head title="Product">
    <link rel="preconnect" href="https://rsms.me/" />
    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
  </Head>

  <TooltipProvider :delay-duration="0">
    <AppLayout :breadcrumbs="breadcrumbs">
      <div class="min-h-screen w-full bg-background p-4 text-foreground">

      <div class="max-w-5xl mx-auto">
        <div class="flex flex-col lg:flex-row gap-6">
          <div class="lg:w-1/2">
            <div class="relative bg-neutral-100 rounded-lg overflow-hidden">
              <img :src="images[activeIndex]" class="w-full h-80 object-cover" />
              <button @click="prevImage" class="absolute left-2 top-1/2 -translate-y-1/2 bg-white/80 rounded-full p-2">‹</button>
              <button @click="nextImage" class="absolute right-2 top-1/2 -translate-y-1/2 bg-white/80 rounded-full p-2">›</button>
            </div>
            <div class="mt-3 flex gap-2">
              <button v-for="(img, idx) in images" :key="idx" @click="activeIndex = idx" class="w-20 h-14 overflow-hidden rounded border" :class="{'ring-2 ring-primary-600': activeIndex===idx}">
                <img :src="img" class="w-full h-full object-cover" />
              </button>
            </div>
          </div>

          <div class="lg:w-1/2">
            <h1 class="text-2xl font-semibold">{{ props.product.name }}</h1>
            <p class="mt-2">{{ props.product.description }}</p>
            <div class="mt-4 text-xl font-bold">${{ props.product.price }}</div>
            <div class="mt-2 text-sm text-muted">Stock: {{ props.product.stock_quantity }}</div>

            <div class="mt-4">
              <form @submit.prevent="addToCart" class="flex items-center gap-2">
                <input type="number" v-model.number="qty" min="1" class="w-20 border rounded px-2 py-1" />
                <Button type="submit">Add to cart</Button>
              </form>
            </div>

            <div class="mt-6">
              <h3 class="font-medium">Details</h3>
              <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div v-if="props.product.details && props.product.details.sizes">
                  <h4 class="font-semibold">Sizes</h4>
                  <div class="flex gap-2 mt-2">
                    <span v-for="s in props.product.details.sizes" :key="s" class="px-2 py-1 border rounded">{{ s }}</span>
                  </div>
                </div>
                <div v-if="props.product.details && props.product.details.colors">
                  <h4 class="font-semibold">Colors</h4>
                  <div class="flex gap-2 mt-2">
                    <span v-for="c in props.product.details.colors" :key="c" class="px-2 py-1 border rounded">{{ c }}</span>
                  </div>
                </div>
                <div v-if="props.product.details && props.product.details.material">
                  <h4 class="font-semibold">Material</h4>
                  <div class="mt-2">{{ props.product.details.material }}</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      </div>
    </AppLayout>
  </TooltipProvider>
</template>
