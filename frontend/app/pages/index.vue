<script setup lang="ts">
import { onMounted } from 'vue'
import { CartPage } from '~/features/cart'
import { useAuth } from '~/features/auth'

const { isRegistered, load } = useAuth()

onMounted(() => {
  void load()
})

useHead({ title: 'Корзина — Dancecolor' })
</script>

<template>
  <CartPage :registered="isRegistered" />
</template>
