<script setup lang="ts">
import { LogIn, ShoppingBag } from '@lucide/vue'
import { onMounted, ref } from 'vue'
import { ApiRequestError } from '~/shared/api/client'
import { useAuth } from '../model/useAuth'

const { isRegistered, load, signIn } = useAuth()

const email = ref('')
const password = ref('')
const pending = ref(false)
const error = ref<string | null>(null)

onMounted(async () => {
  await load()
  if (isRegistered.value) {
    await navigateTo('/')
  }
})

async function submit(): Promise<void> {
  if (pending.value) {
    return
  }

  pending.value = true
  error.value = null
  try {
    await signIn(email.value.trim(), password.value)
    await navigateTo('/')
  } catch (cause) {
    error.value = cause instanceof ApiRequestError
      ? cause.message
      : 'Не удалось войти. Попробуйте ещё раз.'
  } finally {
    pending.value = false
  }
}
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
      <CardContent class="space-y-4">
        <Alert v-if="error" variant="destructive">
          <AlertTitle>Не удалось войти</AlertTitle>
          <AlertDescription>{{ error }}</AlertDescription>
        </Alert>

        <form class="space-y-4" @submit.prevent="submit">
          <div class="space-y-2">
            <Label for="email">Email</Label>
            <Input
              id="email"
              v-model="email"
              type="email"
              placeholder="customer@example.com"
              autocomplete="email"
              required
              :disabled="pending"
            />
          </div>
          <div class="space-y-2">
            <Label for="password">Пароль</Label>
            <Input
              id="password"
              v-model="password"
              type="password"
              placeholder="••••••••"
              autocomplete="current-password"
              required
              :disabled="pending"
            />
          </div>
          <Button type="submit" class="w-full" :disabled="pending">
            <LogIn />
            {{ pending ? 'Входим…' : 'Войти' }}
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
