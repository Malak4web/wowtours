<script setup>
import { computed } from 'vue';

const props = defineProps({
  name: { type: String, required: true },
  size: { type: Number, default: 24 },
  open: { type: Boolean, default: false },
  animate: { type: String, default: '' }, // 'float' | 'breathe' | 'pin' | 'sway' | 'rays'
});

const animClass = computed(() => {
  if (props.animate) return `icon-anim icon-anim--${props.animate}`;
  if (props.name === 'sun-rays') return 'icon-anim icon-anim--rays';
  return '';
});
</script>

<template>
  <svg
    v-if="name === 'sun-rays'"
    width="120"
    height="64"
    viewBox="0 0 120 64"
    fill="none"
    aria-hidden="true"
    :class="animClass"
  >
    <path
      d="M60 56V14M60 56 30 22M60 56 90 22M60 56 14 40M60 56l46-16"
      stroke="currentColor"
      stroke-width="3.5"
      stroke-linecap="round"
      opacity="0.28"
    />
  </svg>

  <svg
    v-else
    :width="size"
    :height="size"
    viewBox="0 0 24 24"
    fill="none"
    stroke="currentColor"
    stroke-width="1.75"
    stroke-linecap="round"
    stroke-linejoin="round"
    aria-hidden="true"
    :class="animClass"
    :style="
      name === 'chevron'
        ? {
            transform: open ? 'rotate(180deg)' : 'rotate(0deg)',
            transition: 'transform 200ms ease',
            flexShrink: 0,
          }
        : undefined
    "
  >
    <template v-if="name === 'pickup'">
      <path d="M4 16V9a2 2 0 0 1 2-2h11l3 4v5" />
      <circle cx="7.5" cy="17.5" r="2" />
      <circle cx="17.5" cy="17.5" r="2" />
      <path d="M9.5 17.5h6M4 13h16" />
    </template>

    <template v-else-if="name === 'all-inclusive'">
      <circle cx="12" cy="12" r="9" />
      <path d="m8.5 12.2 2.4 2.4 4.8-5.2" />
    </template>

    <template v-else-if="name === 'no-shopping'">
      <path d="M6 8h12l-1 11H7L6 8Z" />
      <path d="M9 8V6a3 3 0 0 1 6 0v2" />
      <path d="M4 4 20 20" />
    </template>

    <template v-else-if="name === 'small-groups'">
      <circle cx="9" cy="8.5" r="3" />
      <path d="M3.5 19a5.5 5.5 0 0 1 11 0" />
      <circle cx="16.5" cy="9.5" r="2.2" />
      <path d="M15.5 19a4.5 4.5 0 0 1 5-4.4" />
    </template>

    <template v-else-if="name === 'guide'">
      <path d="M4 6.5A2.5 2.5 0 0 1 6.5 4h11A2.5 2.5 0 0 1 20 6.5v7A2.5 2.5 0 0 1 17.5 16H10l-4.5 4v-4H6.5A2.5 2.5 0 0 1 4 13.5v-7Z" />
      <path d="M8.5 9h7M8.5 12h4.5" />
    </template>

    <template v-else-if="name === 'whatsapp'">
      <path d="M20 11.5a8.5 8.5 0 0 1-12.5 7.5L4 20l1.1-3.3A8.5 8.5 0 1 1 20 11.5Z" />
      <path d="M9.2 8.8c.3-.5.6-.5.9-.5h.7c.2 0 .5.1.6.5l.6 1.5c.1.3 0 .6-.2.8l-.5.6c.4.8 1.2 1.6 2 2l.6-.5c.2-.2.5-.3.8-.2l1.5.6c.4.1.5.4.5.6v.7c0 .3 0 .6-.5.9-.6.4-1.7.6-3.2-.1-1.5-.7-3.1-2.3-3.8-3.8-.7-1.5-.5-2.6-.1-3.2Z" />
    </template>

    <template v-else-if="name === 'on-time'">
      <circle cx="12" cy="12" r="9" />
      <path d="M12 7v5l3.5 2" />
    </template>

    <template v-else-if="name === 'destination'">
      <path d="M12 21s6.5-5.6 6.5-11a6.5 6.5 0 1 0-13 0c0 5.4 6.5 11 6.5 11Z" />
      <circle cx="12" cy="10" r="2.2" />
    </template>

    <template v-else-if="name === 'mail'">
      <rect x="3" y="5" width="18" height="14" rx="2" />
      <path d="m4 7 8 6 8-6" />
    </template>

    <template v-else-if="name === 'chevron'">
      <path d="m6 9 6 6 6-6" />
    </template>

    <template v-else-if="name === 'menu'">
      <path d="M4 7h16M4 12h16M4 17h16" />
    </template>

    <template v-else-if="name === 'close'">
      <path d="M6 6 18 18M18 6 6 18" />
    </template>

    <template v-else-if="name === 'compass'">
      <circle cx="12" cy="12" r="9" />
      <polygon points="15.5 8.5 13.5 13.5 8.5 15.5 10.5 10.5 15.5 8.5" />
    </template>

    <template v-else-if="name === 'sparkle'">
      <path d="m12 3 1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3Z" />
    </template>

    <template v-else-if="name === 'heart'">
      <path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.5-7 10-7 10Z" />
    </template>

    <template v-else-if="name === 'book'">
      <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v16H6.5A2.5 2.5 0 0 0 4 21.5v-16Z" />
      <path d="M8 7h8M8 11h6" />
    </template>
  </svg>
</template>
