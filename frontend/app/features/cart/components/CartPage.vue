<script setup lang="ts">
import { Percent, UserRound } from '@lucide/vue'
import { onMounted, watch } from 'vue'
import { useCart } from '../model/useCart'
import CartLines from './CartLines.vue'
import CartSummary from './CartSummary.vue'
import CatalogSection from './CatalogSection.vue'

const { registered = false } = defineProps<{
  registered?: boolean
}>()

const {
  positions,
  catalog,
  catalogLoading,
  catalogError,
  calculation,
  promoInput,
  promoMessage,
  deliveryType,
  loading,
  error,
  load,
  ensureCatalog,
  calculate,
  addProduct,
  incrementProduct,
  decrementProduct,
  removeProduct,
  setDelivery,
  applyPromo,
  clearPromo,
  setPromoInput,
} = useCart()

onMounted(() => {
  void load()
})

watch(() => registered, () => {
  if (positions.value > 0) {
    void calculate()
  }
})
</script>

<template>
  <div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div class="space-y-1">
        <div class="flex flex-wrap items-center gap-2">
          <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">
            Корзина
          </h1>
          <Badge v-if="loading" variant="secondary">
            Считаем…
          </Badge>
        </div>
        <p class="text-muted-foreground text-sm">
          Позиций: {{ positions }}. Скидки, доставка, подарок и платежи считаются по правилам магазина.
        </p>
      </div>
      <Badge variant="outline" class="w-fit">
        <UserRound />
        {{ registered ? 'Покупатель' : 'Гость' }}
      </Badge>
    </div>

    <Alert v-if="!registered">
      <Percent />
      <AlertTitle>Войдите, чтобы получить скидку 5%</AlertTitle>
      <AlertDescription>
        Скидка покупателя не складывается с акцией категории — сервис выберет выгоднее.
        <NuxtLink to="/login" class="text-foreground font-medium">
          Войти
        </NuxtLink>
      </AlertDescription>
    </Alert>

    <Alert v-if="catalogError" variant="destructive">
      <AlertTitle>Каталог не загрузился</AlertTitle>
      <AlertDescription>{{ catalogError }}</AlertDescription>
      <Button variant="outline" size="sm" class="mt-2" @click="ensureCatalog">
        Повторить
      </Button>
    </Alert>

    <Alert v-if="error" variant="destructive">
      <AlertTitle>Не удалось рассчитать корзину</AlertTitle>
      <AlertDescription>{{ error }}</AlertDescription>
      <Button variant="outline" size="sm" class="mt-2" @click="calculate">
        Повторить
      </Button>
    </Alert>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]">
      <div class="space-y-6">
        <CartLines
          :items="calculation?.items ?? []"
          :gift="calculation?.gift?.product ?? null"
          :loading="loading"
          @increment="incrementProduct"
          @decrement="decrementProduct"
          @remove="removeProduct"
        />
        <CatalogSection
          :products="catalog?.products ?? []"
          :loading="catalogLoading"
          @add="addProduct"
        />
      </div>

      <aside class="lg:sticky lg:top-20">
        <CartSummary
          :cart="calculation"
          :delivery-options="catalog?.deliveryOptions ?? []"
          :delivery-type="deliveryType"
          :promo-input="promoInput"
          :promo-message="promoMessage"
          :loading="loading"
          @update:delivery-type="setDelivery"
          @update:promo-input="setPromoInput"
          @apply-promo="applyPromo"
          @clear-promo="clearPromo"
        />
      </aside>
    </div>
  </div>
</template>
