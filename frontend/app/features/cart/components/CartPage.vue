<script setup lang="ts">
import { Percent, UserRound } from '@lucide/vue'
import { demoCart, demoCatalog } from '../model/demo'
import CartLines from './CartLines.vue'
import CatalogSection from './CatalogSection.vue'
import CartSummary from './CartSummary.vue'
</script>

<template>
  <div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div class="space-y-1">
        <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">
          Корзина
        </h1>
        <p class="text-muted-foreground text-sm">
          3 товара. Скидки, доставка, подарок и платежи считаются по правилам магазина.
        </p>
      </div>
      <Badge variant="outline" class="w-fit">
        <UserRound />
        Гость
      </Badge>
    </div>

    <Alert>
      <Percent />
      <AlertTitle>Войдите, чтобы получить скидку 5%</AlertTitle>
      <AlertDescription>
        Скидка покупателя не складывается с акцией категории — сервис выберет выгоднее.
        <NuxtLink to="/login" class="text-foreground font-medium">
          Войти
        </NuxtLink>
      </AlertDescription>
    </Alert>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]">
      <div class="space-y-6">
        <CartLines :items="demoCart.items" :gift="demoCart.gift" />
        <CatalogSection :products="demoCatalog" />
      </div>

      <aside class="lg:sticky lg:top-20">
        <CartSummary :cart="demoCart" />
      </aside>
    </div>
  </div>
</template>
