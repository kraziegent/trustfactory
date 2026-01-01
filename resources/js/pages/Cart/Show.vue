<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import { Head } from '@inertiajs/vue3'
import axios from 'axios'
import type { BreadcrumbItem } from '@/types'
import Input from '@/components/ui/input/Input.vue'
import Label from '@/components/ui/label/Label.vue'
import Button from '@/components/ui/button/Button.vue'
import Card from '@/components/ui/card/Card.vue'
import { Trash2 } from 'lucide-vue-next'

const props = defineProps<{ cart: any }>()

const breadcrumbs: BreadcrumbItem[] = [
  { title: 'Cart', href: '/cart' },
]

import { ref, computed, watch } from 'vue'

const items = computed(() => props.cart?.items || [])

// local copy of items so we can mutate / animate without reloading
const localItems = ref<any[]>(items.value ? items.value.slice() : [])

const quantities = ref<Record<string, number>>({})

watch(
  items,
  (list) => {
    const arr = Array.isArray(list) ? list : []
    // sync localItems when server prop changes
    localItems.value = arr.slice()

    const map: Record<string, number> = {}
    arr.forEach((it: any) => {
      map[String(it.id)] = Number(it.quantity || 0)
    })
    quantities.value = map
  },
  { immediate: true }
)

function updateItem(itemId: number) {
  const qty = quantities.value[String(itemId)] ?? 0

  return axios.post('/cart/update', { item_id: itemId, quantity: qty }).then(() => {
    const idx = localItems.value.findIndex((i: any) => i.id === itemId)

    if (idx !== -1) {
      localItems.value[idx] = { ...localItems.value[idx], quantity: qty }
    }
  })
}

function deleteItem(itemId: number) {
  return axios.post('/cart/remove', { item_id: itemId }).then(() => {
    // remove locally so we can animate
    localItems.value = localItems.value.filter((i: any) => i.id !== itemId)
    delete quantities.value[String(itemId)]
  })
}

const updateTimers = ref<Record<string, number | null>>({})

function scheduleUpdate(itemId: number, delay = 600) {
  const key = String(itemId)
  const existing = updateTimers.value[key]
  if (existing) {
    window.clearTimeout(existing)
  }

  const timer = window.setTimeout(() => {
    updateItem(itemId)
    updateTimers.value[key] = null
  }, delay)

  updateTimers.value[key] = timer
}

const address_line1 = ref(props.cart?.address_line1 || '')
const address_line2 = ref(props.cart?.address_line2 || '')
const city = ref(props.cart?.city || '')
const state = ref(props.cart?.state || '')
const postal_code = ref(props.cart?.postal_code || '')
const country = ref(props.cart?.country || '')
const phone = ref(props.cart?.phone || '')

function checkout() {
  axios.post('/checkout', {
    address_line1: address_line1.value,
    address_line2: address_line2.value,
    city: city.value,
    state: state.value,
    postal_code: postal_code.value,
    country: country.value,
    phone: phone.value,
  }).then(() => (window.location.href = '/orders'))
}

const cartTotal = computed(() => {
  return localItems.value.reduce((sum: number, item: any) => {
    const qty = Number(quantities.value[String(item.id)] ?? item.quantity ?? 0)
    const price = Number(item.price_at_added || item.price || 0)
    return sum + qty * price
  }, 0)
})
</script>

<template>
  <Head title="Cart" />

  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
      <h1>Your Cart</h1>

      <div v-if="items.length">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <!-- Left: Address form -->
          <Card class="p-6">
            <h3 class="text-lg font-medium">Delivery Address</h3>

            <div class="space-y-3 mt-4">
              <div>
                <Label class="mb-2">Address line 1</Label>
                <Input v-model="address_line1" />
              </div>

              <div>
                <Label class="mb-2">Address line 2</Label>
                <Input v-model="address_line2" />
              </div>

              <div class="grid grid-cols-2 gap-3">
                <div>
                  <Label class="mb-2">City</Label>
                  <Input v-model="city" />
                </div>
                <div>
                  <Label class="mb-2">State</Label>
                  <Input v-model="state" />
                </div>
              </div>

              <div class="grid grid-cols-2 gap-3">
                <div>
                  <Label class="mb-2">Postal code</Label>
                  <Input v-model="postal_code" />
                </div>
                <div>
                  <Label class="mb-2">Country</Label>
                  <Input v-model="country" />
                </div>
              </div>

              <div>
                <Label class="mb-2">Phone</Label>
                <Input v-model="phone" />
              </div>

              <div class="mt-4"></div>
            </div>
          </Card>

          <!-- Right: Cart details -->
          <Card class="p-6">
            <h3 class="text-lg font-medium">Order Summary</h3>

            <div class="mt-4 space-y-4">
              <transition-group name="list" tag="div" class="space-y-4">
                <div v-for="item in localItems" :key="item.id" class="flex items-center gap-4">
                <img :src="item.product.image || '/images/placeholder.png'" alt="" class="w-16 h-16 object-cover rounded" />
                <div class="flex-1">
                  <div class="font-medium">{{ item.product.name }}</div>
                  <div class="text-sm text-muted-foreground">Unit: ${{ Number(item.price_at_added).toFixed(2) }}</div>
                </div>

                <div class="flex flex-col items-end gap-2">
                  <div class="flex items-center gap-2">
                    <Input v-model="quantities[String(item.id)]" @update:modelValue="() => scheduleUpdate(item.id)" type="number" min="0" class="w-20" />
                    <Button class="p-2" @click.prevent="deleteItem(item.id)">
                      <Trash2 class="w-4 h-4" />
                    </Button>
                  </div>
                  <div class="font-medium">${{ (Number(quantities[String(item.id)]) * Number(item.price_at_added)).toFixed(2) }}</div>
                </div>
                </div>
              </transition-group>

              <div class="border-t pt-4">
                <div class="flex justify-between items-center">
                  <div class="text-sm text-muted-foreground">Subtotal</div>
                  <div class="font-semibold">${{ cartTotal.toFixed(2) }}</div>
                </div>

                <div class="mt-4">
                  <Button class="w-full" @click.prevent="checkout">Checkout</Button>
                </div>
              </div>
            </div>
          </Card>
        </div>
      </div>
      <div v-else>
        <p>Your cart is empty.</p>
      </div>
    </div>
  </AppLayout>
</template>

<style scoped>
.cart-row{display:flex;gap:12px;align-items:center;padding:8px;border-bottom:1px solid #eee}
.btn{background:#2b6cb0;color:white;padding:8px 12px;border-radius:4px;border:none}
.list-enter-from, .list-leave-to { opacity: 0; transform: translateY(-6px) scale(0.98); }
.list-enter-active, .list-leave-active { transition: all 200ms ease; }
.list-item { transition: all 200ms ease; }
</style>
