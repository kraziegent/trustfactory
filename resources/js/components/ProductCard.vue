<script setup lang="ts">
import axios from 'axios'
import { Link, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'
import { Button } from '@/components/ui/button'
import { Tooltip, TooltipTrigger, TooltipContent } from '@/components/ui/tooltip'

const { product } = defineProps<{ product: any }>()

const page = usePage()
const authUser = computed(() => !!(page.props && page.props.auth && page.props.auth.user))

function addToCart() {
  axios.post('/cart/add', { product_id: product.id }).then(() => {
    window.location.reload()
  })
}
</script>

<template>
  <Link :href="`/products/${product.id}`" class="block">
    <div class="h-full flex flex-col bg-white dark:bg-[#161615] rounded-lg overflow-hidden border border-gray-100 dark:border-neutral-800 hover:shadow-lg transition-transform duration-150 hover:-translate-y-1">
      <div class="w-full h-48 bg-gray-100 dark:bg-neutral-900 flex items-center justify-center overflow-hidden">
        <img :src="(product.images && product.images.length) ? product.images[0] : (product.image || 'https://placehold.co/600x400/orange/white')" :alt="product.name" class="w-full h-full object-cover" />
      </div>

      <div class="flex-1 flex flex-col p-3">
        <Tooltip>
          <TooltipTrigger as-child>
            <h3 class="text-sm font-medium truncate">{{ product.name }}</h3>
          </TooltipTrigger>
          <TooltipContent class="max-w-xs">{{ product.name }}</TooltipContent>
        </Tooltip>
        <div class="mt-2 text-base font-semibold text-primary-600">${{ product.price }}</div>
        <div class="mt-3">
          <Button v-if="authUser" size="sm" class="px-3 py-1" @click.stop.prevent="addToCart">Add to cart</Button>
        </div>
      </div>
    </div>
  </Link>
</template>
