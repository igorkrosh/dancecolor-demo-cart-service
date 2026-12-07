<script setup lang="ts">
import { LogIn, ShoppingBag } from '@lucide/vue'
</script>

<template>
  <div class="mx-auto flex w-full max-w-sm flex-col gap-6 py-6 sm:py-12">
    <div class="space-y-2 text-center">
      <span class="bg-primary text-primary-foreground mx-auto flex size-10 items-center justify-center rounded-xl">
        <ShoppingBag class="size-5" />
      </span>
      <h1 class="text-2xl font-semibold tracking-tight">
        Вход в аккаунт
      </h1>
      <p class="text-muted-foreground text-sm">
        Зарегистрированный покупатель получает скидку 5% на товары.
      </p>
    </div>

    <Card>
      <CardHeader>
        <CardTitle>Данные покупателя</CardTitle>
        <CardDescription>
          Демо-доступ: customer@example.com / demo123.
        </CardDescription>
      </CardHeader>
      <CardContent>
        <form class="space-y-4" @submit.prevent>
          <div class="space-y-2">
            <Label for="email">Email</Label>
            <Input
              id="email"
              type="email"
              placeholder="customer@example.com"
              autocomplete="email"
            />
          </div>
          <div class="space-y-2">
            <Label for="password">Пароль</Label>
            <Input
              id="password"
              type="password"
              placeholder="••••••••"
              autocomplete="current-password"
            />
          </div>
          <Button type="submit" class="w-full">
            <LogIn />
            Войти
          </Button>
        </form>
      </CardContent>
      <CardFooter class="justify-center">
        <NuxtLink
          to="/"
          class="text-muted-foreground text-xs underline-offset-4 hover:underline"
        >
          Вернуться в корзину
        </NuxtLink>
      </CardFooter>
    </Card>
  </div>
</template>
