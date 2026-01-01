<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, router } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card'
import { Button } from '@/components/ui/button'
import { Package, MapPin, Calendar, CreditCard, ShoppingCart } from 'lucide-vue-next'
import axios from 'axios'

const props = defineProps<{ order: any }>()

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Orders', href: '/orders' },
  { title: `Order #${props.order?.id}`, href: `/orders/${props.order?.id}` },
]

function formatDate(dateString: string) {
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

function getStatusColor(status: string) {
  const colors: Record<string, string> = {
    pending: 'bg-yellow-100 text-yellow-800 border-yellow-200',
    processing: 'bg-blue-100 text-blue-800 border-blue-200',
    shipped: 'bg-purple-100 text-purple-800 border-purple-200',
    delivered: 'bg-green-100 text-green-800 border-green-200',
    cancelled: 'bg-red-100 text-red-800 border-red-200',
  }
  return colors[status] || 'bg-gray-100 text-gray-800 border-gray-200'
}

async function buyAgain(productId: number) {
  try {
    await axios.post('/cart/add', { product_id: productId, quantity: 1 })
    router.visit('/cart')
  } catch (error) {
    console.error('Failed to add item to cart:', error)
  }
}
</script>

<template>
  <Head :title="`Order #${props.order.id}`" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4 md:p-6">
      <!-- Order Header -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <h1 class="text-3xl font-bold">Order #{{ props.order.id }}</h1>
          <p class="text-muted-foreground mt-1 flex items-center gap-2">
            <Calendar class="h-4 w-4" />
            {{ formatDate(props.order.created_at) }}
          </p>
        </div>
        <span
          class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold border-2 w-fit"
          :class="getStatusColor(props.order.status || 'pending')"
        >
          <Package class="h-4 w-4" />
          {{ (props.order.status || 'pending').charAt(0).toUpperCase() + (props.order.status || 'pending').slice(1) }}
        </span>
      </div>

      <!-- Order Summary Card -->
      <Card>
        <CardHeader>
          <CardTitle class="flex items-center gap-2">
            <CreditCard class="h-5 w-5" />
            Order Summary
          </CardTitle>
        </CardHeader>
        <CardContent>
          <div class="grid md:grid-cols-2 gap-6">
            <!-- Delivery Address -->
            <div>
              <h3 class="font-semibold text-sm text-muted-foreground mb-3 flex items-center gap-2">
                <MapPin class="h-4 w-4" />
                Delivery Address
              </h3>
              <div v-if="props.order.address_line1" class="space-y-1 text-sm">
                <p class="font-medium">{{ props.order.address_line1 }}</p>
                <p v-if="props.order.address_line2">{{ props.order.address_line2 }}</p>
                <p>{{ props.order.city }}, {{ props.order.state }} {{ props.order.postal_code }}</p>
                <p>{{ props.order.country }}</p>
                <p v-if="props.order.phone" class="mt-2 text-muted-foreground">
                  📞 {{ props.order.phone }}
                </p>
              </div>
              <p v-else class="text-sm text-muted-foreground">No address provided</p>
            </div>

            <!-- Order Totals -->
            <div class="bg-muted/50 rounded-lg p-4">
              <div class="space-y-2">
                <div class="flex justify-between text-sm">
                  <span class="text-muted-foreground">Items ({{ props.order.items?.length || 0 }})</span>
                  <span class="font-medium">${{ Number(props.order.total).toFixed(2) }}</span>
                </div>
                <div class="border-t pt-2">
                  <div class="flex justify-between text-lg font-bold">
                    <span>Total</span>
                    <span>${{ Number(props.order.total).toFixed(2) }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </CardContent>
      </Card>

      <!-- Order Items -->
      <div>
        <h2 class="text-xl font-semibold mb-4">Order Items</h2>
        <div class="space-y-4">
          <Card v-for="item in props.order.items" :key="item.id">
            <CardContent class="p-4">
              <div class="flex items-center gap-4">
                <!-- Product Image -->
                <div class="w-20 h-20 flex-shrink-0 rounded-lg overflow-hidden bg-muted">
                  <img
                    :src="item.product?.image || 'https://placehold.co/80x80'"
                    :alt="item.product?.name"
                    class="w-full h-full object-cover"
                  />
                </div>

                <!-- Product Details -->
                <div class="flex-1 min-w-0">
                  <h3 class="font-semibold text-lg truncate">{{ item.product?.name }}</h3>
                  <p class="text-sm text-muted-foreground mt-1">
                    Quantity: {{ item.quantity }}
                  </p>
                  <p class="text-sm text-muted-foreground">
                    Price: ${{ Number(item.price).toFixed(2) }} each
                  </p>
                </div>

                <!-- Price & Action -->
                <div class="flex flex-col items-end gap-3">
                  <p class="text-xl font-bold">
                    ${{ (Number(item.price) * item.quantity).toFixed(2) }}
                  </p>
                  <Button
                    @click="buyAgain(item.product.id)"
                    variant="outline"
                    size="sm"
                    class="flex items-center gap-2"
                  >
                    <ShoppingCart class="h-4 w-4" />
                    Buy Again
                  </Button>
                </div>
              </div>
            </CardContent>
          </Card>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
