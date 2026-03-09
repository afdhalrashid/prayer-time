<template>
  <div class="h-full bg-white/70 backdrop-blur-md rounded-2xl p-4 border border-emerald-100/50 shadow-lg flex flex-col">
    <h2 class="text-base font-bold text-emerald-900 mb-3 flex items-center gap-2 flex-shrink-0">
      <span class="text-xl">🕌</span> Prayer Times
    </h2>
    <div v-if="loading" class="space-y-2 flex-1">
      <div v-for="i in 6" :key="i" class="h-10 bg-emerald-100 rounded-lg animate-pulse"></div>
    </div>
    <div v-else class="flex-1 flex flex-col justify-between gap-2">
      <div
        v-for="(time, prayer) in prayerTimes"
        :key="prayer"
        :class="['flex justify-between items-center px-4 py-2 rounded-xl transition-all duration-300',
          prayer.toLowerCase() === nextPrayer.toLowerCase()
            ? 'bg-gradient-to-r from-emerald-600 to-teal-600 text-white shadow-md'
            : 'bg-emerald-50/50 text-emerald-900 hover:bg-emerald-100/50'
        ]"
      >
        <span class="font-semibold capitalize">{{ prayer }}</span>
        <span class="font-bold">{{ time }}</span>
      </div>
    </div>
    <div v-if="timeUntilNextPrayer" class="mt-2 text-center text-xs text-emerald-600 flex-shrink-0">
      Next: <span class="font-semibold">{{ nextPrayer }}</span> in {{ timeUntilNextPrayer }}
    </div>
  </div>
</template>

<script>
export default {
  name: 'PrayerTimesCard',
  props: {
    prayerTimes: Object,
    loading: Boolean,
    nextPrayer: String,
    timeUntilNextPrayer: String,
  },
};
</script>
