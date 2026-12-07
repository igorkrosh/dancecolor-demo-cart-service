<script setup lang="ts">
import { TicketPercent } from '@lucide/vue'
import type { PromoMessage } from '../model/types'

defineProps<{
  modelValue: string
  message: PromoMessage | null
  disabled: boolean
}>()

const emit = defineEmits<{
  'update:modelValue': [value: string]
  apply: []
  clear: []
}>()

function handleInput(value: string | number): void {
  emit('update:modelValue', String(value))
}
</script>

<template>
  <div class="space-y-2">
    <Label for="promo-code">Промокод</Label>
    <form class="flex gap-2" @submit.prevent="emit('apply')">
      <Input
        id="promo-code"
        :model-value="modelValue"
        placeholder="Например, SPORT10"
        autocomplete="off"
        @update:model-value="handleInput"
      />
      <Button type="submit" variant="outline" class="shrink-0" :disabled="disabled">
        Применить
      </Button>
    </form>
    <p
      v-if="message"
      :role="message.kind === 'error' ? 'alert' : 'status'"
      class="flex flex-wrap items-center gap-2 text-xs"
      :class="{
        'text-emerald-600': message.kind === 'success',
        'text-muted-foreground': message.kind === 'info',
        'text-destructive': message.kind === 'error',
      }"
    >
      <span>{{ message.text }}</span>
      <button
        v-if="message.kind !== 'error'"
        type="button"
        class="underline underline-offset-2"
        @click="emit('clear')"
      >
        Убрать
      </button>
    </p>
    <p class="text-muted-foreground flex items-start gap-1.5 text-xs">
      <TicketPercent class="mt-0.5 size-3.5 shrink-0" />
      Промокод не суммируется со скидками на товары — применим более выгодную.
    </p>
  </div>
</template>
