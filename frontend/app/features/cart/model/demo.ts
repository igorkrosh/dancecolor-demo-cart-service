import type { CartDemo, DemoProduct, DeliveryOption } from './types'

// shortcut: демо-данные для вёрстки, заменить ответом API каталога и расчёта.

export const demoCatalog: DemoProduct[] = [
  {
    id: 'p1',
    name: 'Протеин Whey 900 г',
    description: 'Сывороточный протеин, вкус ваниль',
    price: 3200,
    category: 'Питание',
    legalEntityId: 'sport',
  },
  {
    id: 'p2',
    name: 'Гейнер Mass 1 кг',
    description: 'Углеводно-белковая смесь, вкус шоколад',
    price: 2800,
    category: 'Питание',
    legalEntityId: 'sport',
  },
  {
    id: 'p3',
    name: 'Креатин моногидрат 300 г',
    description: 'Порошок без вкуса, 60 порций',
    price: 1200,
    category: 'Питание',
    legalEntityId: 'sport',
  },
  {
    id: 'p4',
    name: 'Шейкер 700 мл',
    description: 'Пластик без BPA, мерная шкала',
    price: 700,
    category: 'Аксессуары',
    legalEntityId: 'merch',
  },
  {
    id: 'p5',
    name: 'Футболка Dancecolor',
    description: 'Хлопок 100%, свободный крой',
    price: 2500,
    category: 'Мерч',
    legalEntityId: 'merch',
  },
  {
    id: 'p6',
    name: 'Худи Dancecolor',
    description: 'Плотный футер, унисекс',
    price: 5200,
    category: 'Мерч',
    legalEntityId: 'merch',
  },
]

const product = (id: string): DemoProduct => demoCatalog.find(item => item.id === id)!

export const demoDeliveryOptions: DeliveryOption[] = [
  {
    type: 'standard',
    label: 'Стандартная',
    price: 0,
    note: 'Бесплатно от 5 000 ₽',
  },
  {
    type: 'express',
    label: 'Экспресс',
    price: 590,
    note: 'Доставим в день заказа, платно всегда',
  },
]

const items = [
  {
    product: product('p1'),
    quantity: 2,
    discountLabel: 'Акция «Питание» · 10%',
    discountAmount: 640,
    total: 5760,
  },
  {
    product: product('p3'),
    quantity: 1,
    discountLabel: 'Акция «Питание» · 10%',
    discountAmount: 120,
    total: 1080,
  },
  {
    product: product('p4'),
    quantity: 1,
    discountLabel: null,
    discountAmount: 0,
    total: 700,
  },
]

export const demoCart: CartDemo = {
  items,
  gift: {
    id: 'p7',
    name: 'Бутылка для воды 1 л',
    description: 'Подарок за заказ от 7 000 ₽',
    price: 0,
    category: 'Подарки',
    legalEntityId: 'merch',
  },
  giftThreshold: 7000,
  subtotal: 8300,
  discountTotal: 760,
  delivery: demoDeliveryOptions[0]!,
  total: 7540,
  payments: [
    {
      legalEntityId: 'sport',
      legalEntityName: 'ООО «СпортПит»',
      amount: 6840,
    },
    {
      legalEntityId: 'merch',
      legalEntityName: 'ООО «Мерч»',
      amount: 700,
    },
  ],
}
