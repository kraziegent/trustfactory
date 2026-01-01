<script setup lang="ts">

import AppContent from '@/components/AppContent.vue';
import AppShell from '@/components/AppShell.vue';
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import type { Product, BreadcrumbItemType } from '@/types';
import { ref } from 'vue'
import axios from 'axios'
import { dashboard, login, register } from '@/routes'
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { getInitials } from '@/composables/useInitials';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import UserMenuContent from '@/components/UserMenuContent.vue';
import { computed } from 'vue';
import { ShoppingCart } from 'lucide-vue-next';

const page = usePage();
const auth = computed(() => page.props.auth);

withDefaults(defineProps<{
    product: Product;
    canRegister: boolean;
    breadcrumbs?: BreadcrumbItemType[];
}>(), {
    breadcrumbs: () => [],
});

const searchTerm = ref('')
const results = ref<Array<{ id: number; name: string; image?: string }>>([])
const showResults = ref(false)
let debounceTimer: number | undefined

function onSearchInput() {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(async () => {
    if (!searchTerm.value || searchTerm.value.length < 2) {
      results.value = []
      return
    }
    try {
      const res = await axios.get('/api/products/search', { params: { term: searchTerm.value } })
      results.value = res.data || []
    } catch (e) {
      results.value = []
    }
  }, 250) as unknown as number
}

function onBlur() {
  // small delay to allow click selection to register
  setTimeout(() => { showResults.value = false }, 150)
}

function goToProduct(id: number) {
  window.location.href = `/products/${id}`
}
</script>

<template>
    <AppShell variant="sidebar">
        <AppSidebar />
        <AppContent variant="sidebar" class="overflow-x-hidden">
            <header class="m-4 w-full text-sm">
                <div class="flex flex-col sm:flex-row items-center gap-4">
                    <div class="w-full sm:flex-1 relative">
                        <input v-model="searchTerm" @focus="showResults = true" @blur="onBlur" @input="onSearchInput" placeholder="Search products..." class="w-full border rounded px-3 py-2" />

                        <ul v-if="showResults && results.length" class="absolute z-50 mt-1 w-full bg-white border rounded shadow max-h-60 overflow-auto">
                        <li v-for="r in results" :key="r.id" class="px-3 py-2 hover:bg-gray-50 cursor-pointer" @mousedown.prevent="goToProduct(r.id)">
                            <div class="flex items-center gap-3">
                            <img :src="r.image || 'https://placehold.co/80x60'" class="w-12 h-9 object-cover rounded" />
                            <div class="truncate">{{ r.name }}</div>
                            </div>
                        </li>
                        </ul>
                    </div>

                    <nav class="mt-2 sm:mt-0 sm:ml-4 flex items-center gap-3">
                        <!-- <div v-if="$page.props.auth.user">
                            <Link :href="dashboard()" class="inline-block px-4 py-1 text-sm">Dashboard</Link>
                            <Link :href="'/cart'" class="inline-block">
                                <Button variant="ghost" size="icon" class="h-9 w-9">
                                    <ShoppingCart class="h-4 w-4" />
                                </Button>
                            </Link>
                        </div> -->
                        <div v-if="$page.props.auth.user" class="flex gap-3 mr-6">
                            <DropdownMenu>
                                <DropdownMenuTrigger :as-child="true">
                                    <Button
                                        variant="ghost"
                                        size="icon"
                                        class="relative size-10 w-auto rounded-full p-1 focus-within:ring-2 focus-within:ring-primary"
                                    >
                                        <Avatar
                                            class="size-8 overflow-hidden rounded-full"
                                        >
                                            <AvatarImage
                                                v-if="auth.user.avatar"
                                                :src="auth.user.avatar"
                                                :alt="auth.user.name"
                                            />
                                            <AvatarFallback
                                                class="rounded-lg bg-neutral-200 font-semibold text-black dark:bg-neutral-700 dark:text-white"
                                            >
                                                {{ getInitials(auth.user?.name) }}
                                            </AvatarFallback>
                                        </Avatar>
                                    </Button>
                                </DropdownMenuTrigger>
                                <DropdownMenuContent align="end" class="w-56">
                                    <UserMenuContent :user="auth.user" />
                                </DropdownMenuContent>
                            </DropdownMenu>
                            <Link :href="'/cart'" class="inline-block relative">
                                <Button variant="ghost" size="icon" class="h-10 w-10">
                                    <ShoppingCart class="h-5 w-5" />
                                </Button>
                                <span
                                    v-if="$page.props.cartItemCount > 0"
                                    class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center"
                                >
                                    {{ $page.props.cartItemCount }}
                                </span>
                            </Link>
                        </div>
                        <template v-else>
                            <Link :href="login()" class="inline-block px-4 py-1 text-sm">Log in</Link>
                            <Link v-if="canRegister" :href="register()" class="inline-block px-4 py-1 text-sm">Register</Link>
                        </template>
                    </nav>
                </div>
            </header>
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />
            <slot />
        </AppContent>
    </AppShell>
</template>
