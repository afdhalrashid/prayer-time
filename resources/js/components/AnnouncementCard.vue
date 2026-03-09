<template>
  <div class="bg-gradient-to-br from-amber-50 to-orange-50 backdrop-blur-md rounded-2xl p-6 border border-amber-200/50 shadow-lg">
    <div class="flex items-start gap-3">
      <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-500 to-orange-500 flex items-center justify-center text-white shadow-md flex-shrink-0">
        📢
      </div>
      <div>
        <h3 class="text-lg font-bold text-amber-900 mb-1">{{ announcement.title }}</h3>
        <p class="text-amber-800 text-sm leading-relaxed">{{ announcement.message }}</p>
        <span class="inline-block mt-2 text-xs font-semibold text-amber-600 bg-amber-100 px-2 py-1 rounded-full capitalize">
          {{ announcement.type }}
        </span>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'AnnouncementCard',
  props: {
    announcement: Object,
  },
};
</script>
