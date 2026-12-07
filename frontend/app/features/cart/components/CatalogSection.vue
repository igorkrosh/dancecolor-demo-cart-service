<script setup lang="ts">
import { Plus } from '@lucide/vue'
import type { Product } from '../model/types'
import { formatRoubles } from '~/shared/lib/money'

defineProps<{
  products: Product[]
  loading: boolean
}>()

const emit = defineEmits<{
  add: [productId: string]
}>()
</script>

<template>
  <Card>
    <CardHeader>
      <CardTitle>Каталог</CardTitle>
      <CardDescription>Добавьте товары — корзина обновится автоматически.</CardDescription>
    </CardHeader>
    <CardContent>
      <p v-if="loading && products.length === 0" class="text-muted-foreground text-sm">
        Загружаем каталог…
      </p>
      <p v-else-if="products.length === 0" class="text-muted-foreground text-sm">
        Каталог пуст.
      </p>

      <div v-else class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        <Card
          v-for="product in products"
          :key="product.id"
          size="sm"
          class="justify-between"
        >
          <CardHeader class="gap-1.5">
            <Badge v-if="product.category" variant="secondary" class="w-fit">
              {{ product.category }}
            </Badge>
            <CardTitle class="text-sm leading-snug">
              {{ product.name }}
            </CardTitle>
            <CardDescription>{{ product.description }}</CardDescription>
          </CardHeader>
          <CardContent>
            <div class="flex items-end justify-between gap-2">
              <p class="text-sm font-semibold">
                {{ formatRoubles(product.price) }}
              </p>
              <Button size="sm" @click="emit('add', product.id)">
                <Plus />
                В корзину
              </Button>
            </div>
          </CardContent>
        </Card>
      </div>
    </CardContent>
  </Card>
</template>
