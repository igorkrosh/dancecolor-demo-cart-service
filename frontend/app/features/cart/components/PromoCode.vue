<script setup lang="ts">
import { TicketPercent } from '@lucide/vue'
</script>

<template>
  <div class="space-y-2">
    <Label for="promo-code">Промокод</Label>
    <div class="flex gap-2">
      <Input id="promo-code" placeholder="Например, SPORT10" autocomplete="off" />
      <Button variant="outline" class="shrink-0">
        Применить
      </Button>
    </div>
    <p class="text-muted-foreground flex items-start gap-1.5 text-xs">
      <TicketPercent class="mt-0.5 size-3.5 shrink-0" />
      Промокод не складывается со скидками на строки: сервис выберет выгоднее.
    </p>
  </div>
</template>
