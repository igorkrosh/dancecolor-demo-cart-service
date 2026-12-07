<script setup lang="ts">
import { Gift, Minus, Plus, Trash2 } from '@lucide/vue'
import type { CartLine, Product } from '../model/types'
import { formatRoubles } from '~/shared/lib/money'

defineProps<{
  items: CartLine[]
  gift: Product | null
  loading: boolean
}>()

defineEmits<{
  increment: [productId: string]
  decrement: [productId: string]
  remove: [productId: string]
}>()
</script>

<template>
  <Card>
    <CardHeader>
      <div class="flex items-center justify-between gap-2">
        <CardTitle>Товары</CardTitle>
        <Badge variant="secondary">
          {{ items.length }}
        </Badge>
      </div>
    </CardHeader>
    <CardContent>
      <p v-if="items.length === 0" class="text-muted-foreground py-4 text-sm">
        {{ loading ? 'Считаем корзину…' : 'Корзина пуста. Добавьте товар из каталога.' }}
      </p>

      <ul v-else class="divide-y">
        <li
          v-for="line in items"
          :key="line.product.id"
          class="flex gap-3 py-4 first:pt-0"
        >
          <div class="min-w-0 flex-1 space-y-1">
            <div class="flex flex-wrap items-center gap-2">
              <p class="text-sm font-medium">
                {{ line.product.name }}
              </p>
              <Badge v-if="line.product.category" variant="outline">
                {{ line.product.category }}
              </Badge>
            </div>
            <p class="text-muted-foreground text-xs">
              {{ line.product.description }}
            </p>
            <p v-if="line.discount" class="text-xs font-medium text-emerald-600">
              {{ line.discount.label }}: −{{ formatRoubles(line.discountAmount) }}
            </p>
          </div>

          <div class="flex shrink-0 flex-col items-end gap-2">
            <p class="text-sm font-medium tabular-nums">
              {{ formatRoubles(line.total) }}
            </p>
            <p
              v-if="line.discount"
              class="text-muted-foreground text-xs line-through tabular-nums"
            >
              {{ formatRoubles(line.base) }}
            </p>
            <div class="flex items-center gap-1">
              <Button
                variant="outline"
                size="icon-xs"
                aria-label="Уменьшить количество"
                @click="$emit('decrement', line.product.id)"
              >
                <Minus />
              </Button>
              <span class="w-6 text-center text-sm tabular-nums">{{ line.quantity }}</span>
              <Button
                variant="outline"
                size="icon-xs"
                aria-label="Увеличить количество"
                @click="$emit('increment', line.product.id)"
              >
                <Plus />
              </Button>
            </div>
          </div>

          <Button
            variant="ghost"
            size="icon-xs"
            class="text-muted-foreground self-start"
            aria-label="Удалить товар"
            @click="$emit('remove', line.product.id)"
          >
            <Trash2 />
          </Button>
        </li>

        <li v-if="gift" class="flex gap-3 pt-4">
          <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
            <Gift class="size-4" />
          </span>
          <div class="min-w-0 flex-1 space-y-1">
            <div class="flex flex-wrap items-center gap-2">
              <p class="text-sm font-medium">{{ gift.name }}</p>
              <Badge class="bg-emerald-600 text-white">Подарок</Badge>
            </div>
            <p class="text-muted-foreground text-xs">{{ gift.description }}</p>
          </div>
          <p class="text-sm font-medium text-emerald-600">0 ₽</p>
        </li>
      </ul>
    </CardContent>
  </Card>
</template>
