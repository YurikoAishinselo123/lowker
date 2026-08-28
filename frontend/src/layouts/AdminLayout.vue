<script setup lang="ts">
import { ref } from 'vue';
import Navbar from '../components/common/Navbar.vue';
import Sidebar from '../components/common/Sidebar.vue';
import ToastContainer from '../components/common/ToastContainer.vue';

const mobileSidebarOpen = ref(false);
</script>

<template>
  <div class="min-h-screen bg-slate-50 flex flex-col">
    <Navbar :is-admin-section="true" @toggle-sidebar="mobileSidebarOpen = true" />

    <div class="flex-1 flex">
      <Sidebar
        :is-admin-section="true"
        :mobile-open="mobileSidebarOpen"
        @close-mobile="mobileSidebarOpen = false"
      />

      <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto overflow-x-hidden">
        <RouterView />
      </main>
    </div>

    <ToastContainer />
  </div>
</template>
