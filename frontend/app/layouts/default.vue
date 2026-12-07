<script setup lang="ts">
import { Dumbbell, LogIn, LogOut, ShoppingCart } from '@lucide/vue'
import { onMounted } from 'vue'
import { useAuth } from '~/features/auth'

const { customer, loading, load, signOut } = useAuth()

onMounted(() => {
  void load()
})

async function handleLogout(): Promise<void> {
  try {
    await signOut()
  } catch {
    // Сессия остаётся; при следующем действии состояние перечитается.
  }
}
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

          <span
            v-if="customer"
            class="text-muted-foreground hidden max-w-36 truncate text-sm sm:inline"
          >
            {{ customer.name }}
          </span>

          <Button
            v-if="customer"
            variant="outline"
            size="sm"
            :disabled="loading"
            @click="handleLogout"
          >
            <LogOut />
            <span class="hidden sm:inline">Выйти</span>
          </Button>
          <Button v-else as-child variant="outline" size="sm">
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
