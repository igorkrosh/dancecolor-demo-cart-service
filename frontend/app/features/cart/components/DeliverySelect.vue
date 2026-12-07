<script setup lang="ts">
import type { DeliveryOption, DeliveryType } from '../model/types'
import { formatRoubles } from '~/shared/lib/money'

defineProps<{
  options: DeliveryOption[]
  modelValue: DeliveryType
}>()

const emit = defineEmits<{
  'update:modelValue': [value: DeliveryType]
}>()

function handleChange(value: unknown): void {
  if (value === 'standard' || value === 'express') {
    emit('update:modelValue', value)
  }
}
</script>

<template>
  <fieldset class="space-y-2">
    <legend class="text-sm font-medium">
      Доставка
    </legend>
    <RadioGroup
      :model-value="modelValue"
      class="gap-2"
      @update:model-value="handleChange"
    >
      <div
        v-for="option in options"
        :key="option.type"
        class="flex items-start gap-2 rounded-lg border p-2.5"
      >
        <RadioGroupItem
          :id="`delivery-${option.type}`"
          :value="option.type"
          class="mt-0.5"
        />
        <Label
          :for="`delivery-${option.type}`"
          class="flex-1 flex-col items-start gap-0.5"
        >
          <span class="flex w-full items-center justify-between gap-2">
            <span>{{ option.label }}</span>
            <span class="tabular-nums">
              {{ option.price > 0 ? formatRoubles(option.price) : 'Бесплатно' }}
            </span>
          </span>
          <span class="text-muted-foreground text-xs font-normal">
            {{ option.note }}
          </span>
        </Label>
      </div>
    </RadioGroup>
  </fieldset>
</template>
