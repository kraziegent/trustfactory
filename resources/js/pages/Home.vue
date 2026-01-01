<script setup lang="ts">
import { dashboard, login, register } from '@/routes';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import { Input } from '@/components/ui/input';
import { Button } from '@/components/ui/button';
import ProductCard from '@/components/ProductCard.vue';
import { ShoppingCart } from 'lucide-vue-next';
import { TooltipProvider } from '@/components/ui/tooltip';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import UserMenuContent from '@/components/UserMenuContent.vue';
import { computed } from 'vue';
import { getInitials } from '@/composables/useInitials';

const page = usePage();
const auth = computed(() => page.props.auth);

const props = withDefaults(
    defineProps<{
        canRegister: boolean;
        products: any;
        categories: any[];
        brands: any[];
        filters: Record<string, any>;
    }>(),
    {
        canRegister: true,
        products: null,
        categories: [],
        brands: [],
        filters: {},
    },
);

const search = ref(props.filters.search || '');
const selectedCategory = ref(props.filters.category || '');
const selectedBrand = ref(props.filters.brand || '');

function applyFilters() {
    router.get(window.location.pathname, {
        search: search.value || undefined,
        category: selectedCategory.value || undefined,
        brand: selectedBrand.value || undefined,
    }, { preserveState: true, replace: true });
}

let debounceTimer: number | undefined;

watch(search, () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => applyFilters(), 350) as unknown as number;
});
</script>

<template>
    <Head title="Home">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <TooltipProvider :delay-duration="0">
        <div class="min-h-screen w-full bg-background p-4 text-foreground">
            <header class="mb-4 w-full text-sm">
                <div class="flex flex-col sm:flex-row items-center gap-4">
                    <div class="w-full sm:flex-1">
                        <Input v-model="search" placeholder="Search products..." class="w-full" />
                    </div>

                    <nav class="mt-2 sm:mt-0 sm:ml-4 flex items-center gap-3">
                        <!-- <Link
                            v-if="$page.props.auth.user"
                            :href="dashboard()"
                            class="inline-block rounded-sm border border-transparent px-4 py-1 text-sm"
                        >
                            Dashboard
                        </Link> -->
                        <div v-if="$page.props.auth.user">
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
                            <Link :href="'/cart'" class="inline-block">
                                <Button variant="ghost" size="icon" class="h-9 w-9">
                                    <ShoppingCart class="h-4 w-4" />
                                </Button>
                            </Link>
                        </div>
                        <template v-else>
                            <Link :href="login()" class="inline-block px-4 py-1 text-sm">Log in</Link>
                            <Link v-if="canRegister" :href="register()" class="inline-block px-4 py-1 text-sm">Register</Link>
                        </template>
                    </nav>
                </div>
            </header>

            <div class="flex w-full gap-6">
                <aside class="hidden lg:block w-64 bg-card p-4 rounded-lg">
                    <h3 class="font-medium mb-2">Categories</h3>
                    <ul class="mb-4 space-y-2">
                        <li>
                            <Button variant="ghost" size="sm" class="w-full text-left" @click="() => { selectedCategory = ''; applyFilters(); }">All</Button>
                        </li>
                        <li v-for="cat in props.categories" :key="cat.id">
                            <Button variant="ghost" size="sm" class="w-full text-left" @click="() => { selectedCategory = cat.id; applyFilters(); }">{{ cat.name }}</Button>
                        </li>
                    </ul>

                    <h3 class="font-medium mb-2">Brands</h3>
                    <ul class="space-y-2">
                        <li>
                            <Button variant="ghost" size="sm" class="w-full text-left" @click="() => { selectedBrand = ''; applyFilters(); }">All</Button>
                        </li>
                        <li v-for="b in props.brands" :key="b.id">
                            <Button variant="ghost" size="sm" class="w-full text-left" @click="() => { selectedBrand = b.id; applyFilters(); }">{{ b.name }}</Button>
                        </li>
                    </ul>
                </aside>

                <section class="flex-1">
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
                </section>
            </div>
        </div>
    </TooltipProvider>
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
