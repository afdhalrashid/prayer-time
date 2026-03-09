<template>
  <div class="bg-gradient-to-br from-emerald-50 to-teal-50 backdrop-blur-md rounded-2xl p-6 border border-emerald-100/50 shadow-lg">
    <div class="flex items-start gap-3">
      <span class="text-3xl flex-shrink-0">✨</span>
      <div>
        <p class="text-emerald-800 italic leading-relaxed mb-3">"{{ quote.text }}"</p>
        <div class="flex items-center justify-between">
          <span class="text-sm font-semibold text-emerald-700">— {{ quote.author }}</span>
          <span class="text-xs text-emerald-500 bg-emerald-100 px-2 py-1 rounded-full">{{ quote.category }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'QuoteCard',
  props: {
    quote: Object,
  },
};
</script>
