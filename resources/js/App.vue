<template>
  <div class="h-screen overflow-hidden flex flex-col bg-gradient-to-br from-slate-50 via-emerald-50 to-slate-100">
    <!-- Decorative Islamic Pattern Background -->
    <div class="fixed inset-0 opacity-5 pointer-events-none overflow-hidden">
      <div class="absolute inset-0" :style="patternStyle"></div>
    </div>

    <!-- Header -->
    <header class="relative z-10 flex-shrink-0 pt-4 pb-3 px-4 border-b border-emerald-200/30 backdrop-blur-sm">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-3">
          <h1 class="text-3xl font-bold text-emerald-900 tracking-tight">Salah Times</h1>
          <p class="text-emerald-700 font-light tracking-widest text-xs">Islamic Prayer Schedule</p>
        </div>

        <!-- Location & Time Info Bar -->
        <div v-if="!loading" class="flex justify-between items-center gap-4 bg-white/60 backdrop-blur-md rounded-xl px-6 py-2 border border-emerald-100/50 shadow-lg">
          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-600 to-teal-600 flex items-center justify-center text-white shadow-md text-sm">
              📍
            </div>
            <div>
              <p class="text-xs text-emerald-700 font-medium">Location</p>
              <p class="text-sm font-semibold text-emerald-900">{{ locationName || 'Detecting...' }}</p>
            </div>
          </div>

          <div class="h-8 w-px bg-gradient-to-b from-transparent via-emerald-300 to-transparent"></div>

          <div class="flex items-center gap-2">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center text-white shadow-md text-sm">
              🕐
            </div>
            <div>
              <p class="text-xs text-emerald-700 font-medium">Current Time</p>
              <p class="text-sm font-semibold text-emerald-900">{{ currentTime }}</p>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="relative z-10 flex-1 min-h-0 max-w-7xl w-full mx-auto px-4 py-4 flex flex-col gap-4">
      <div class="flex-1 min-h-0 grid grid-cols-1 lg:grid-cols-3 gap-4">

        <!-- Prayer Times Section -->
        <div :class="['min-h-0 transition-all duration-500 ease-out', hasActiveAnnouncement ? 'lg:col-span-1' : 'lg:col-span-2']">
          <PrayerTimesCard
            :prayerTimes="prayerTimes"
            :loading="loading"
            :nextPrayer="nextPrayer"
            :timeUntilNextPrayer="timeUntilNextPrayer"
          />
        </div>

        <!-- Announcements & Quotes Section -->
        <div class="lg:col-span-1 flex flex-col gap-4 min-h-0 transition-all duration-500">
          <AnnouncementCard
            v-if="hasActiveAnnouncement"
            :announcement="activeAnnouncement"
          />

          <QuoteCard
            v-if="!hasActiveAnnouncement && currentQuote"
            :quote="currentQuote"
          />

          <!-- Prayer Details Panel -->
          <div v-if="!hasActiveAnnouncement" class="bg-white/70 backdrop-blur-md rounded-2xl p-4 border border-emerald-100/50 shadow-lg">
            <h3 class="text-base font-bold text-emerald-900 mb-3 flex items-center gap-2">
              <span class="text-xl">📖</span> Next Prayer
            </h3>
            <div v-if="nextPrayer" class="space-y-1">
              <p class="text-xl font-bold text-emerald-700">{{ nextPrayer }}</p>
              <div class="text-xs text-emerald-600 space-y-1">
                <p v-for="(time, prayer) in prayerTimes" :key="prayer"
                   :class="['transition-all duration-300', prayer.toLowerCase() === nextPrayer.toLowerCase() ? 'text-emerald-900 font-semibold text-sm' : '']">
                  <span class="capitalize">{{ prayer }}:</span> <span class="font-semibold">{{ time }}</span>
                </p>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Prayer Times Grid -->
      <div v-if="!loading && prayerTimes && Object.keys(prayerTimes).length > 0" class="flex-shrink-0">
        <div class="grid grid-cols-3 sm:grid-cols-6 gap-3">
          <div
            v-for="(time, prayer) in prayerTimes"
            :key="prayer"
            :class="['group relative overflow-hidden rounded-xl p-3 border-2 transition-all duration-300 cursor-pointer',
              prayer.toLowerCase() === nextPrayer.toLowerCase()
                ? 'bg-gradient-to-br from-emerald-600 to-teal-600 border-emerald-700 shadow-lg scale-105'
                : 'bg-white/60 backdrop-blur-md border-emerald-100/50 hover:border-emerald-300 hover:shadow-md'
            ]"
          >
            <div class="absolute inset-0 opacity-0 group-hover:opacity-10 bg-gradient-to-br from-emerald-600 to-teal-600 transition-opacity duration-300"></div>
            <p class="text-xs font-semibold mb-1 relative z-10"
               :class="prayer.toLowerCase() === nextPrayer.toLowerCase() ? 'text-white' : 'text-emerald-700'">
              {{ prayer }}
            </p>
            <p class="text-lg font-bold relative z-10"
               :class="prayer.toLowerCase() === nextPrayer.toLowerCase() ? 'text-white' : 'text-emerald-900'">
              {{ time }}
            </p>
            <div v-if="prayer.toLowerCase() === nextPrayer.toLowerCase()" class="absolute top-1 right-1 text-white text-xs font-semibold bg-white/20 px-1.5 py-0.5 rounded-full backdrop-blur">
              NEXT
            </div>
          </div>
        </div>
      </div>

    </main>

    <!-- Loading State -->
    <div v-if="loading" class="fixed inset-0 bg-white/50 backdrop-blur-sm z-50 flex items-center justify-center">
      <div class="bg-white rounded-2xl p-8 shadow-2xl text-center">
        <div class="w-16 h-16 rounded-full border-4 border-emerald-200 border-t-emerald-600 animate-spin mx-auto mb-4"></div>
        <p class="text-emerald-900 font-semibold">Loading prayer times...</p>
      </div>
    </div>

  </div>
</template>

<script>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import PrayerTimesCard from './components/PrayerTimesCard.vue';
import AnnouncementCard from './components/AnnouncementCard.vue';
import QuoteCard from './components/QuoteCard.vue';

export default {
  name: 'App',
  components: {
    PrayerTimesCard,
    AnnouncementCard,
    QuoteCard,
  },
  setup() {
    const patternStyle = {
      backgroundImage: `url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 15c8.284 0 15 6.716 15 15s-6.716 15-15 15-15-6.716-15-15 6.716-15 15-15' fill='none' stroke='%23134e4a' stroke-width='0.5'/%3E%3Ccircle cx='30' cy='30' r='20' fill='none' stroke='%23134e4a' stroke-width='0.5'/%3E%3C/svg%3E")`,
    };

    const loading = ref(true);
    const locationName = ref('');
    const currentTime = ref('');
    const prayerTimes = ref({});
    const nextPrayer = ref('');
    const timeUntilNextPrayer = ref('');
    const quotes = ref([]);
    const currentQuoteIndex = ref(0);
    const announcements = ref([]);

    const currentQuote = computed(() => quotes.value[currentQuoteIndex.value]);
    const activeAnnouncement = computed(() => announcements.value.find(a => a.active));
    const hasActiveAnnouncement = computed(() => !!activeAnnouncement.value);

    // Update current time
    const updateTime = () => {
      const now = new Date();
      currentTime.value = now.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: true,
      });
    };

    // Fetch location
    const fetchLocation = async (latitude, longitude) => {
      try {
        const response = await fetch('/api/location', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content,
          },
          body: JSON.stringify({ latitude, longitude }),
        });
        const data = await response.json();
        locationName.value = `${data.location}, ${data.country}`;
      } catch (error) {
        console.error('Error fetching location:', error);
        locationName.value = 'Location Unavailable';
      }
    };

    // Fetch prayer times
    const fetchPrayerTimes = async (latitude, longitude) => {
      try {
        const response = await fetch('/api/prayer-times', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': document.querySelector('meta[name="csrf-token"]')?.content,
          },
          body: JSON.stringify({ latitude, longitude }),
        });
        const data = await response.json();
        const timings = data.data.timings;
        
        prayerTimes.value = {
          Fajr: timings.Fajr.split(' ')[0],
          Sunrise: timings.Sunrise.split(' ')[0],
          Dhuhr: timings.Dhuhr.split(' ')[0],
          Asr: timings.Asr.split(' ')[0],
          Maghrib: timings.Maghrib.split(' ')[0],
          Isha: timings.Isha.split(' ')[0],
        };

        calculateNextPrayer();
      } catch (error) {
        console.error('Error fetching prayer times:', error);
      }
    };

    // Calculate next prayer
    const calculateNextPrayer = () => {
      const now = new Date();
      const currentTimeInMinutes = now.getHours() * 60 + now.getMinutes();

      const prayerOrder = ['Fajr', 'Sunrise', 'Dhuhr', 'Asr', 'Maghrib', 'Isha'];
      let next = 'Fajr';

      for (const prayer of prayerOrder) {
        const [hours, minutes] = prayerTimes.value[prayer].split(':').map(Number);
        const prayerTimeInMinutes = hours * 60 + minutes;

        if (prayerTimeInMinutes > currentTimeInMinutes) {
          next = prayer;
          break;
        }
      }

      nextPrayer.value = next;
    };

    // Fetch quotes
    const fetchQuotes = async () => {
      try {
        const response = await fetch('/api/quotes');
        const data = await response.json();
        quotes.value = data.quotes;
        currentQuoteIndex.value = Math.floor(Math.random() * quotes.value.length);
      } catch (error) {
        console.error('Error fetching quotes:', error);
      }
    };

    // Fetch announcements
    const fetchAnnouncements = async () => {
      try {
        const response = await fetch('/api/announcements');
        const data = await response.json();
        announcements.value = data.announcements;
      } catch (error) {
        console.error('Error fetching announcements:', error);
      }
    };

    // Rotate quotes every 8 seconds
    const rotateQuote = () => {
      if (quotes.value.length > 0 && !hasActiveAnnouncement.value) {
        currentQuoteIndex.value = (currentQuoteIndex.value + 1) % quotes.value.length;
      }
    };

    // Get user location
    const getUserLocation = () => {
      if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
          (position) => {
            const { latitude, longitude } = position.coords;
            fetchLocation(latitude, longitude);
            fetchPrayerTimes(latitude, longitude);
            loading.value = false;
          },
          (error) => {
            console.error('Error getting location:', error);
            // Default to Mecca coordinates
            fetchLocation(21.4225, 39.8262);
            fetchPrayerTimes(21.4225, 39.8262);
            loading.value = false;
          }
        );
      }
    };

    // Lifecycle hooks
    onMounted(() => {
      updateTime();
      const timeInterval = setInterval(updateTime, 1000);
      const quoteInterval = setInterval(rotateQuote, 8000);

      getUserLocation();
      fetchQuotes();
      fetchAnnouncements();

      const prayerInterval = setInterval(() => {
        if (Object.keys(prayerTimes.value).length > 0) {
          calculateNextPrayer();
        }
      }, 60000); // Update every minute

      onUnmounted(() => {
        clearInterval(timeInterval);
        clearInterval(quoteInterval);
        clearInterval(prayerInterval);
      });
    });

    return {
      patternStyle,
      loading,
      locationName,
      currentTime,
      prayerTimes,
      nextPrayer,
      timeUntilNextPrayer,
      currentQuote,
      activeAnnouncement,
      hasActiveAnnouncement,
    };
  },
};
</script>

<style scoped>
/* Custom animations */
@keyframes shimmer {
  0% {
    background-position: -1000px 0;
  }
  100% {
    background-position: 1000px 0;
  }
}

.animate-shimmer {
  animation: shimmer 2s infinite;
  background: linear-gradient(
    to right,
    rgba(255, 255, 255, 0) 0%,
    rgba(255, 255, 255, 0.2) 20%,
    rgba(255, 255, 255, 0) 40%
  );
  background-size: 1000px 100%;
}
</style>
