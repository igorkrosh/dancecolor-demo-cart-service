<script setup lang="ts">
import { Dumbbell, LogIn, ShoppingCart } from '@lucide/vue'
</script>

<template>
  <div class="bg-muted/30 flex min-h-svh flex-col">
    <header class="bg-background/90 sticky top-0 z-20 border-b backdrop-blur">
      <div class="mx-auto flex h-14 w-full max-w-6xl items-center justify-between gap-4 px-4">
        <NuxtLink to="/" class="flex items-center gap-2 font-semibold">
          <span class="bg-primary text-primary-foreground flex size-8 items-center justify-center rounded-lg">
            <Dumbbell class="size-4" />
          </span>
          <span>Dancecolor</span>
        </NuxtLink>

        <nav class="flex items-center gap-1 sm:gap-2" aria-label="Основная навигация">
          <Button as-child variant="ghost" size="sm">
            <NuxtLink to="/">
              <ShoppingCart />
              <span class="hidden sm:inline">Корзина</span>
            </NuxtLink>
          </Button>
          <Button as-child variant="outline" size="sm">
            <NuxtLink to="/login">
              <LogIn />
              Войти
            </NuxtLink>
          </Button>
        </nav>
      </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:py-8">
      <slot />
    </main>

    <footer class="text-muted-foreground border-t">
      <div class="mx-auto flex w-full max-w-6xl flex-col gap-1 px-4 py-4 text-xs sm:flex-row sm:items-center sm:justify-between">
        <span>Демо-магазин спортивного питания и мерча</span>
        <span>Цены в рублях, время — Москва</span>
      </div>
    </footer>
  </div>
</template>
