<script setup lang="ts">
import { Gift, Truck } from '@lucide/vue'
import type { CartCalculation, DeliveryOption, DeliveryType, PromoMessage } from '../model/types'
import { formatRoubles } from '~/shared/lib/money'
import DeliverySelect from './DeliverySelect.vue'
import PromoCode from './PromoCode.vue'

defineProps<{
  cart: CartCalculation | null
  deliveryOptions: DeliveryOption[]
  deliveryType: DeliveryType
  promoInput: string
  promoMessage: PromoMessage | null
  loading: boolean
}>()

const emit = defineEmits<{
  'update:deliveryType': [value: DeliveryType]
  'update:promoInput': [value: string]
  applyPromo: []
  clearPromo: []
}>()
</script>

<template>
  <Card>
    <CardHeader>
      <CardTitle>Итог</CardTitle>
      <CardDescription>
        {{ loading ? 'Считаем заказ…' : 'Расчёт по текущему составу корзины.' }}
      </CardDescription>
    </CardHeader>

    <CardContent v-if="cart === null">
      <p class="text-muted-foreground text-sm">
        {{ loading ? 'Считаем корзину…' : 'Добавьте товар — покажем скидки, доставку и платежи.' }}
      </p>
    </CardContent>

    <template v-else>
      <CardContent class="space-y-4">
        <PromoCode
          :model-value="promoInput"
          :message="promoMessage"
          :disabled="loading"
          @update:model-value="emit('update:promoInput', $event)"
          @apply="emit('applyPromo')"
          @clear="emit('clearPromo')"
        />
        <DeliverySelect
          :options="deliveryOptions"
          :model-value="deliveryType"
          @update:model-value="emit('update:deliveryType', $event)"
        />
        <Separator />

        <dl class="space-y-2 text-sm">
          <div class="flex items-center justify-between gap-2">
            <dt class="text-muted-foreground">Товары</dt>
            <dd class="tabular-nums">{{ formatRoubles(cart.subtotal) }}</dd>
          </div>
          <div class="flex items-center justify-between gap-2">
            <dt class="text-muted-foreground">Скидки</dt>
            <dd class="font-medium text-emerald-600 tabular-nums">
              −{{ formatRoubles(cart.discountTotal) }}
            </dd>
          </div>
          <div class="flex items-start justify-between gap-2">
            <dt class="text-muted-foreground flex items-center gap-1.5">
              <Truck class="size-3.5" />
              Доставка
            </dt>
            <dd class="text-right">
              <span class="font-medium">
                {{ cart.delivery.price > 0 ? formatRoubles(cart.delivery.price) : 'Бесплатно' }}
              </span>
              <span class="text-muted-foreground block text-xs">
                {{ cart.delivery.label }}<template v-if="cart.delivery.note"> · {{ cart.delivery.note }}</template>
              </span>
            </dd>
          </div>
        </dl>

        <div
          v-if="cart.gift"
          class="flex items-start gap-2 rounded-lg bg-emerald-50 p-2.5 text-emerald-700"
        >
          <Gift class="mt-0.5 size-4 shrink-0" />
          <p class="text-xs">
            Заказ от {{ formatRoubles(cart.gift.threshold) }} — подарок:
            <span class="font-medium">{{ cart.gift.product.name }}</span>
          </p>
        </div>

        <Separator />

        <div class="flex items-center justify-between gap-2">
          <span class="text-base font-semibold">Итого</span>
          <span class="text-lg font-semibold tabular-nums">
            {{ formatRoubles(cart.total) }}
          </span>
        </div>
      </CardContent>

      <CardFooter class="flex-col items-stretch gap-2">
        <p class="text-xs font-medium">
          {{ cart.payments.length === 2 ? 'Оплата двумя платежами' : 'Платежи' }}
        </p>
        <div
          v-for="payment in cart.payments"
          :key="payment.legalEntityId"
          class="bg-background flex items-center justify-between gap-2 rounded-lg border px-2.5 py-2 text-xs"
        >
          <span class="text-muted-foreground">{{ payment.legalEntityName }}</span>
          <span class="font-medium tabular-nums">{{ formatRoubles(payment.amount) }}</span>
        </div>
        <p class="text-muted-foreground text-xs">
          Сумма платежей равна итогу заказа.
        </p>
      </CardFooter>
    </template>
  </Card>
</template>
