<script setup lang="ts">
import { Plus } from '@lucide/vue'
import type { DemoProduct } from '../model/types'
import { formatRoubles } from '~/shared/lib/money'

defineProps<{
  products: DemoProduct[]
}>()
</script>

<template>
  <Card>
    <CardHeader>
      <CardTitle>Каталог</CardTitle>
      <CardDescription>Добавьте товары — корзина слева обновится.</CardDescription>
    </CardHeader>
    <CardContent>
      <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
        <Card
          v-for="product in products"
          :key="product.id"
          size="sm"
          class="justify-between"
        >
          <CardHeader class="gap-1.5">
            <Badge variant="secondary" class="w-fit">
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
              <Button size="sm">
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
