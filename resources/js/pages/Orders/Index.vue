<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import type { BreadcrumbItem } from '@/types'
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card'
import { computed } from 'vue'

const props = defineProps<{ orders: any[] }>()

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Orders', href: '/orders' },
]

// Get up to 4 product images for stacking
function getOrderImages(order: any) {
  if (!order.items || !order.items.length) return []
  return order.items
    .slice(0, 4)
    .map((item: any) => item.product?.image || 'https://placehold.co/80x80')
}

function formatDate(dateString: string) {
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

function getStatusColor(status: string) {
  const colors: Record<string, string> = {
    pending: 'bg-yellow-100 text-yellow-800',
    processing: 'bg-blue-100 text-blue-800',
    shipped: 'bg-purple-100 text-purple-800',
    delivered: 'bg-green-100 text-green-800',
    cancelled: 'bg-red-100 text-red-800',
  }
  return colors[status] || 'bg-gray-100 text-gray-800'
}
</script>

<template>
  <Head title="Your Orders" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
      <h1 class="text-2xl font-bold">Your Orders</h1>

      <div v-if="props.orders && props.orders.length" class="space-y-4">
        <Link
          v-for="order in props.orders"
          :key="order.id"
          :href="`/orders/${order.id}`"
          class="block transition-transform hover:scale-[1.01]"
        >
          <Card class="cursor-pointer hover:shadow-lg transition-shadow">
            <CardContent class="p-6">
              <div class="flex items-center gap-6">
                <!-- Stacked Images -->
                <div class="relative h-20 w-20 flex-shrink-0">
                  <div
                    v-for="(img, idx) in getOrderImages(order)"
                    :key="idx"
                    class="absolute rounded-lg border-2 border-white shadow-md overflow-hidden bg-white"
                    :style="{
                      top: `${idx * 8}px`,
                      left: `${idx * 8}px`,
                      zIndex: getOrderImages(order).length - idx,
                      width: '64px',
                      height: '64px'
                    }"
                  >
                    <img :src="img" class="w-full h-full object-cover" :alt="`Product ${idx + 1}`" />
                  </div>
                </div>

                <!-- Order Details -->
                <div class="flex-1 min-w-0">
                  <div class="flex items-start justify-between gap-4">
                    <div>
                      <h3 class="font-semibold text-lg">Order #{{ order.id }}</h3>
                      <p class="text-sm text-muted-foreground mt-1">
                        {{ formatDate(order.created_at) }}
                      </p>
                    </div>
                    <div class="text-right">
                      <p class="font-bold text-xl">${{ Number(order.total).toFixed(2) }}</p>
                      <span
                        class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold"
                        :class="getStatusColor(order.status || 'pending')"
                      >
                        {{ (order.status || 'pending').charAt(0).toUpperCase() + (order.status || 'pending').slice(1) }}
                      </span>
                    </div>
                  </div>

                  <div class="mt-3 flex items-center gap-4 text-sm text-muted-foreground">
                    <span>{{ order.items?.length || 0 }} {{ order.items?.length === 1 ? 'item' : 'items' }}</span>
                    <span v-if="order.delivery_address" class="truncate">
                      📍 {{ order.delivery_address }}
                    </span>
                  </div>
                </div>
              </div>
            </CardContent>
          </Card>
        </Link>
      </div>

      <div v-else class="text-center py-12">
        <p class="text-muted-foreground text-lg">No orders yet.</p>
        <Link href="/products" class="mt-4 inline-block text-primary hover:underline">
          Start Shopping
        </Link>
      </div>
    </div>
  </AppLayout>
</template>
