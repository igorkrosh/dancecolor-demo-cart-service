<script setup lang="ts">
import { Calculator, Gift, Truck } from '@lucide/vue'
import type { CartDemo } from '../model/types'
import { demoDeliveryOptions } from '../model/demo'
import { formatRoubles } from '~/shared/lib/money'
import DeliverySelect from './DeliverySelect.vue'
import PromoCode from './PromoCode.vue'

defineProps<{
  cart: CartDemo
}>()
</script>

<template>
  <Card>
    <CardHeader>
      <CardTitle>Итог</CardTitle>
      <CardDescription>Расчёт по текущему составу корзины.</CardDescription>
    </CardHeader>

    <CardContent class="space-y-4">
      <PromoCode />
      <DeliverySelect :options="demoDeliveryOptions" />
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
              {{ cart.delivery.note }}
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
          Заказ от {{ formatRoubles(cart.giftThreshold) }} — подарок:
          <span class="font-medium">{{ cart.gift.name }}</span>
        </p>
      </div>

      <Separator />

      <div class="flex items-center justify-between gap-2">
        <span class="text-base font-semibold">Итого</span>
        <span class="text-lg font-semibold tabular-nums">
          {{ formatRoubles(cart.total) }}
        </span>
      </div>

      <Button class="w-full">
        <Calculator />
        Рассчитать
      </Button>
    </CardContent>

    <CardFooter class="flex-col items-stretch gap-2">
      <p class="text-xs font-medium">Оплата двумя платежами</p>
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
  </Card>
</template>
