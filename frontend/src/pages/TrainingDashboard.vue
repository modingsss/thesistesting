<template>
  <div class="training-dashboard min-h-screen overflow-x-hidden bg-[#f8f9fc]">
    <!-- Ambient background glow -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
      <div class="absolute -top-40 right-1/4 h-[500px] w-[600px] rounded-full bg-red-500/[0.04] blur-[160px]"></div>
      <div class="absolute bottom-0 left-1/3 h-[400px] w-[500px] rounded-full bg-blue-400/[0.03] blur-[140px]"></div>
    </div>

    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="sidebarOpen"
        class="fixed inset-0 z-30 bg-gray-900/50 backdrop-blur-sm lg:hidden"
        @click="sidebarOpen = false"
      ></div>
    </Transition>

    <!-- SIDEBAR -->
    <aside
      :class="[
        'fixed inset-y-0 left-0 z-40 w-64 bg-gray-950 shadow-2xl shadow-black/30 transform transition-transform duration-300 ease-in-out',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
      ]"
    >
      <div class="flex flex-col h-full relative overflow-hidden">
        <!-- Subtle decorative glow -->
        <div class="pointer-events-none absolute -top-24 -left-24 h-48 w-48 rounded-full bg-red-600/10 blur-[80px]"></div>
        <div class="pointer-events-none absolute -bottom-20 -right-20 h-40 w-40 rounded-full bg-red-500/5 blur-[60px]"></div>
        
        <!-- Brand -->
        <div class="relative flex h-[72px] items-center gap-3 border-b border-white/[0.06] px-5">
          <div class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-red-500 to-red-700 shadow-lg shadow-red-600/30 ring-1 ring-white/10">
            <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <div class="text-sm font-black tracking-tight text-white">COMBATPRO</div>
            <div class="text-[8px] font-bold uppercase tracking-[0.3em] text-red-400">{{ currentPortalLabel }}</div>
          </div>
          <button
            @click="sidebarOpen = false"
            class="lg:hidden grid h-8 w-8 place-items-center rounded-lg text-gray-400 hover:text-white hover:bg-white/10 transition-all"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Nav -->
        <nav class="sidebar-nav flex flex-col flex-1 space-y-1 overflow-y-auto p-3">
          <button
            v-if="isOwner || isManager"
            @click="setActiveTab('calendar')"
            :style="{ order: 1 }"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'calendar'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="truncate">Calendar</span>
          </button>

          <button
            @click="setActiveTab('dashboard')"
            :style="{ order: 2 }"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'dashboard'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1v-3z" />
            </svg>
            <span class="truncate">Dashboard</span>
          </button>

          <button
            v-if="canAccessFinance"
            @click="isOwner ? setActiveTab('owner-finance') : goToFinance()"
            :style="{ order: 4 }"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'owner-finance'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-2m4-4h-4m4 0v4m0-4v-4" />
            </svg>
            <span class="truncate">Finance</span>
          </button>

          <button
            v-if="canAccessHR"
            @click="isOwner ? setActiveTab('owner-hr') : goToHR()"
            :style="{ order: 3 }"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'owner-hr'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <span class="truncate">Employee Management</span>
          </button>

          <button
            v-if="isOwner && canAccessFrontdesk"
            @click="setActiveTab('owner-frontdesk')"
            :style="{ order: 5 }"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'owner-frontdesk'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h8m-8 4h8m-8 4h4m6 4H6a2 2 0 01-2-2V5a2 2 0 012-2h8l6 6v10a2 2 0 01-2 2z" />
            </svg>
            <span class="truncate">Frontdesk</span>
          </button>

          <button
            @click="setActiveTab('members')"
            :style="{ order: 7 }"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'members'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span class="truncate">Members</span>
          </button>

          <button
            @click="setActiveTab('staff')"
            :style="{ order: 10 }"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'staff'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span class="truncate">Staff</span>
          </button>

          <button
            @click="setActiveTab('schedule')"
            :style="{ order: 11 }"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'schedule'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="truncate">Training Schedule</span>
          </button>

          <button
            v-if="isManager"
            @click="setActiveTab('my-payslips')"
            :style="{ order: 8 }"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'my-payslips'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span class="truncate">My Payslips</span>
          </button>

          <button
            v-if="canAccessLocationManagement"
            @click="setActiveTab('location')"
            :style="{ order: 6 }"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'location'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="truncate">Location</span>
          </button>

          <button
            v-if="isOwner"
            @click="setActiveTab('services')"
            :style="{ order: 9 }"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'services'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
            </svg>
            <span class="truncate">Services</span>
          </button>

          <div v-if="!isOwner" class="border-t border-white/[0.06] mt-3 pt-3" :style="{ order: 12 }">
            <p class="px-4 pb-1 text-[10px] font-semibold uppercase tracking-[0.12em] text-gray-500">Other Roles</p>
            <button
              v-for="dashboard in accessibleDashboards"
              :key="dashboard.path"
              @click="goToDashboard(dashboard)"
              :class="[
                'w-full flex items-center justify-between gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition-all',
                dashboard.accessible
                  ? 'text-gray-400 hover:bg-white/[0.06] hover:text-white'
                  : 'text-gray-600 hover:bg-white/[0.03]'
              ]"
            >
              <span class="truncate">{{ dashboard.name }}</span>
              <span v-if="!dashboard.accessible" class="text-[10px] uppercase tracking-[0.12em] text-amber-400">Locked</span>
            </button>
          </div>

        </nav>

        <!-- Sidebar Footer -->
        <div class="relative p-4 border-t border-white/[0.06]">
          <button
            @click="openSettingsTab"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'settings'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="truncate">Settings</span>
          </button>
        </div>

      </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 min-h-screen lg:ml-64">
      
      <!-- HEADER -->
      <header class="relative bg-white/80 backdrop-blur-xl border-b border-gray-200/60 sticky top-0 z-30">
        <div class="absolute inset-x-0 bottom-0 h-[2px] bg-gradient-to-r from-transparent via-red-500/40 to-transparent"></div>
        <div class="px-4 py-3 sm:px-6 sm:py-4 lg:px-8">
          <div class="flex items-center justify-between gap-3">
            
            <!-- LEFT: Page Title & Subtitle -->
            <div class="flex items-center gap-3 min-w-0">
              <button
                @click="sidebarOpen = true"
                class="lg:hidden grid h-9 w-9 flex-shrink-0 place-items-center rounded-xl border border-gray-200 bg-white shadow-sm text-gray-600 hover:text-red-600 hover:border-red-200 transition-all"
              >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
              </button>
              <div class="min-w-0">
                <h2 class="truncate text-lg sm:text-2xl font-black uppercase tracking-tight text-gray-900">{{ activeSectionTitle }}</h2>
                <p class="hidden sm:block text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mt-0.5">CombatPro  -  {{ currentUserRoleLabel }}</p>
              </div>
            </div>

            <!-- RIGHT: Notifications & User Info & Logout -->
            <div class="flex items-center gap-2 sm:gap-3">

              <button
                v-if="showBackButton"
                @click="goBackToEmployee"
                class="text-gray-500 hover:text-red-600 px-3 py-2 rounded-xl hover:bg-red-50 transition-all"
                title="Back to Employee Dashboard"
              >
                <span class="text-sm font-medium">Back</span>
              </button>

              <!-- DateTime Display -->
              <span class="hidden md:block text-sm text-gray-400 whitespace-nowrap">{{ currentDateTime }}</span>

              <!-- Notifications Button -->
              <div class="relative">
                <button 
                  @click="toggleNotificationDropdown"
                  class="relative inline-flex h-11 w-11 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-700 shadow-sm transition-all hover:bg-gray-50"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                  </svg>
                  <span
                    v-if="unreadCount > 0"
                    class="absolute -right-1 -top-1 inline-flex min-w-[1.2rem] items-center justify-center rounded-full bg-red-600 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white"
                  >
                    {{ unreadCount > 99 ? '99+' : unreadCount }}
                  </span>
                </button>

                <!-- Backdrop for closing dropdown -->
                <div 
                  v-if="showNotificationDropdown"
                  @click="showNotificationDropdown = false"
                  class="fixed inset-0 z-30"
                ></div>

                <!-- Notification Dropdown -->
                <div 
                  v-if="showNotificationDropdown"
                  @click.stop
                  class="absolute right-0 mt-2 w-[360px] max-w-[90vw] bg-white backdrop-blur rounded-2xl border border-gray-200 shadow-2xl z-50 max-h-96 overflow-y-auto"
                >
                  <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="font-semibold text-gray-900">Notifications</h3>
                    <button 
                      v-if="unreadCount > 0"
                      @click="markAllNotificationsAsRead"
                      class="text-xs text-red-500 hover:text-red-600"
                    >
                      Mark all as read
                    </button>
                  </div>

                  <div v-if="notificationsLoading" class="p-8 text-center">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-500"></div>
                  </div>

                  <div v-else-if="notifications.length === 0" class="p-8 text-center text-gray-400">
                    No notifications
                  </div>

                  <div v-else class="divide-y divide-gray-100">
                    <div
                      v-for="notification in notifications"
                      :key="notification.id"
                      @click="handleNotificationClick(notification)"
                      :class="[
                        'p-4 cursor-pointer hover:bg-red-50 transition-colors',
                        !notification.is_read ? 'bg-red-50/50' : ''
                      ]"
                    >
                      <div class="flex justify-between items-start mb-1">
                        <h4 class="font-medium text-gray-900 text-sm">{{ notification.title }}</h4>
                        <span v-if="!notification.is_read" class="h-2 w-2 bg-red-500 rounded-full"></span>
                      </div>
                      <p class="text-sm text-gray-500 mb-1">{{ notification.message }}</p>
                      <p class="text-xs text-gray-400">{{ formatNotificationDate(notification.created_at) }}</p>
                    </div>
                  </div>
                </div>
              </div>

              <!-- User Info -->
              <div class="flex items-center gap-2 sm:gap-3 px-2 sm:px-4 py-1.5 sm:py-2 bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-xl shadow-sm">
                <div class="hidden sm:block">
                  <div class="text-sm font-semibold text-gray-900 text-right">{{ userName }}</div>
                  <div class="text-xs text-gray-400 text-right">{{ currentUserRoleLabel }}</div>
                </div>
                <div class="h-8 w-8 sm:h-10 sm:w-10 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center ring-2 ring-red-100">
                  <span class="text-white font-bold text-xs sm:text-sm">{{ userInitial }}</span>
                </div>
              </div>

              <!-- Logout Button -->
              <button
                @click="logout"
                class="group/btn relative overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 p-2 sm:px-5 sm:py-2.5 text-xs sm:text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]"
              >
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
                <span class="relative flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                  </svg>
                  <span class="hidden sm:inline">Logout</span>
                </span>
              </button>

            </div>

          </div>
        </div>
      </header>

      <!-- MAIN CONTENT -->
      <main class="p-4 sm:p-6 lg:p-8 space-y-6">
        <div v-if="activeTab === 'dashboard'" class="space-y-6">

        <!-- STATS CARDS ROW -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          
          <!-- Total Members Card -->
          <div class="group relative rounded-2xl border border-gray-200/60 bg-white/70 backdrop-blur-sm p-6 shadow-sm transition-all duration-500 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-100/50 hover:-translate-y-1 overflow-hidden">
            <div class="pointer-events-none absolute -top-10 -right-10 h-24 w-24 rounded-full bg-blue-500/5 blur-2xl transition-all duration-500 group-hover:bg-blue-500/10"></div>
            <div class="flex items-start justify-between relative">
              <div class="flex-1">
                <p class="text-sm font-medium text-gray-400">Total Members</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ statsLoading ? '...' : stats.totalMembers }}</h3>
                <p :class="['text-sm font-medium mt-2', stats.totalMembersChange >= 0 ? 'text-emerald-600' : 'text-red-600']">
                  {{ statsLoading ? '...' : formatPercentage(stats.totalMembersChange) + ' from last month' }}
                </p>
              </div>
              <div class="grid h-12 w-12 place-items-center rounded-xl bg-blue-50 ring-1 ring-blue-100 flex items-center justify-center flex-shrink-0 ring-1 ring-blue-100">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Active Today Card -->
          <div class="group relative rounded-2xl border border-gray-200/60 bg-white/70 backdrop-blur-sm p-6 shadow-sm transition-all duration-500 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-100/50 hover:-translate-y-1 overflow-hidden">
            <div class="pointer-events-none absolute -top-10 -right-10 h-24 w-24 rounded-full bg-emerald-500/5 blur-2xl transition-all duration-500 group-hover:bg-emerald-500/10"></div>
            <div class="flex items-start justify-between relative">
              <div class="flex-1">
                <p class="text-sm font-medium text-gray-400">New Members Today</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ statsLoading ? '...' : stats.activeToday }}</h3>
                <p :class="['text-sm font-medium mt-2', stats.activeTodayChange >= 0 ? 'text-emerald-600' : 'text-red-600']">
                  {{ statsLoading ? '...' : formatPercentage(stats.activeTodayChange) + ' from yesterday' }}
                </p>
              </div>
              <div class="grid h-12 w-12 place-items-center rounded-xl bg-emerald-50 ring-1 ring-emerald-100 flex items-center justify-center flex-shrink-0 ring-1 ring-emerald-100">
                <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Sessions This Week Card -->
          <div class="group relative rounded-2xl border border-gray-200/60 bg-white/70 backdrop-blur-sm p-6 shadow-sm transition-all duration-500 hover:border-purple-200 hover:shadow-xl hover:shadow-purple-100/50 hover:-translate-y-1 overflow-hidden">
            <div class="pointer-events-none absolute -top-10 -right-10 h-24 w-24 rounded-full bg-purple-500/5 blur-2xl transition-all duration-500 group-hover:bg-purple-500/10"></div>
            <div class="flex items-start justify-between relative">
              <div class="flex-1">
                <p class="text-sm font-medium text-gray-400">Sessions This Week</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ statsLoading ? '...' : stats.classesThisWeek }}</h3>
                <p :class="['text-sm font-medium mt-2', stats.classesThisWeekChange >= 0 ? 'text-emerald-600' : 'text-red-600']">
                  {{ statsLoading ? '...' : formatPercentage(stats.classesThisWeekChange) + ' from last week' }}
                </p>
              </div>
              <div class="grid h-12 w-12 place-items-center rounded-xl bg-purple-50 ring-1 ring-purple-100 flex items-center justify-center flex-shrink-0 ring-1 ring-purple-100">
                <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Monthly Revenue Card -->
          <div class="group relative rounded-2xl border border-gray-200/60 bg-white/70 backdrop-blur-sm p-6 shadow-sm transition-all duration-500 hover:border-amber-200 hover:shadow-xl hover:shadow-amber-100/50 hover:-translate-y-1 overflow-hidden">
            <div class="pointer-events-none absolute -top-10 -right-10 h-24 w-24 rounded-full bg-amber-500/5 blur-2xl transition-all duration-500 group-hover:bg-amber-500/10"></div>
            <div class="flex items-start justify-between relative">
              <div class="flex-1">
                <p class="text-sm font-medium text-gray-400">Monthly Revenue</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-2">{{ statsLoading ? '...' : formatCurrency(stats.monthlyRevenue) }}</h3>
                <p :class="['text-sm font-medium mt-2', stats.monthlyRevenueChange >= 0 ? 'text-emerald-600' : 'text-red-600']">
                  {{ statsLoading ? '...' : formatPercentage(stats.monthlyRevenueChange) + ' from last month' }}
                </p>
              </div>
              <div class="grid h-12 w-12 place-items-center rounded-xl bg-amber-50 ring-1 ring-amber-100 flex items-center justify-center flex-shrink-0 ring-1 ring-amber-100">
                <svg class="w-7 h-7 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                </svg>
              </div>
            </div>
          </div>

        </div>

        <!-- Trainer Saved Classes -->
        <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
          <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-4">
            <div>
              <h3 class="text-lg font-semibold text-gray-900">Trainer Sessions</h3>
              <p class="text-sm text-gray-400">Sessions created by trainers and staff.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
              <select
                v-model="sessionListView"
                class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 bg-white hover:bg-red-50 transition-all"
              >
                <option value="day">By Day</option>
                <option value="week">By Week</option>
                <option value="month">By Month</option>
              </select>
              <div class="flex items-center gap-2">
                <button
                  @click="changeSessionListPeriod(-1)"
                  class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
                >
                  ◀
                </button>
                <div class="text-xs font-semibold text-gray-700 min-w-[160px] text-center">{{ sessionListLabel }}</div>
                <button
                  @click="changeSessionListPeriod(1)"
                  class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
                >
                  ▶
                </button>
              </div>
              <button
                @click="loadTrainerSessions"
                class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
              >
                Refresh
              </button>
            </div>
          </div>

          <div v-if="trainerSessionsLoading" class="text-center py-10 text-gray-400">
            Loading trainer sessions...
          </div>

          <div v-else-if="trainerSessionsList.length === 0" class="text-center py-10 text-gray-400">
            No trainer sessions found for this period.
          </div>

          <div v-else class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            <div
              v-for="session in trainerSessionsList"
              :key="session.id"
              class="border rounded-2xl p-4 transition-all"
              :class="String(session.status || '').toLowerCase() === 'cancelled'
                ? 'border-red-200 bg-red-50/40'
                : 'border-gray-200 bg-white hover:bg-red-50'"
            >
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <h4 class="text-base font-semibold text-gray-900">{{ session.class_name || 'Training Session' }}</h4>
                  <p class="text-xs text-gray-400">{{ formatDate(session.start_at) }} · {{ formatTime(session.start_at) }} - {{ formatTime(session.end_at) }}</p>
                </div>
                <span
                  class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] border"
                  :class="String(session.status || '').toLowerCase() === 'cancelled'
                    ? 'bg-red-50 text-red-700 border-red-200'
                    : String(session.status || '').toLowerCase() === 'completed'
                      ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                      : String(session.status || '').toLowerCase() === 'ongoing'
                        ? 'bg-blue-50 text-blue-700 border-blue-200'
                        : 'bg-amber-50 text-amber-700 border-amber-200'"
                >
                  {{ String(session.status || 'scheduled').replace(/_/g, ' ') }}
                </span>
              </div>
              <div class="mt-3 text-sm text-gray-500">Trainer: {{ getTrainerName(session) }}</div>
              <div class="text-sm text-gray-500">Max Capacity: {{ session.max_capacity ?? '—' }}</div>
            </div>
          </div>
        </div>

        

        <!-- CHARTS ROW -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          
          <!-- Weekly Attendance Chart -->
          <div class="lg:col-span-2 bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Weekly Attendance</h3>
            <div class="h-64 relative">
              <canvas ref="attendanceChart"></canvas>
            </div>
          </div>

          <!-- Members by Fee Tier -->
          <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Members by Tier</h3>
            <div class="h-64 relative">
              <canvas ref="disciplineChart"></canvas>
            </div>
          </div>

        </div>

        <!-- MONTHLY REVENUE TREND -->
        <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
          <h3 class="text-lg font-bold text-gray-900 mb-6">Monthly Revenue Trend</h3>
          <div class="h-64 relative">
            <canvas ref="revenueChart"></canvas>
          </div>
        </div>

        <!-- DSS INSIGHTS & RECOMMENDATIONS -->
        <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
          <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-red-500/15 rounded-xl flex items-center justify-center ring-1 ring-red-100 flex-shrink-0">
              <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-bold text-gray-900">DSS Insights &amp; Recommendations</h3>
              <p class="text-xs text-gray-400">Automated analysis of your center's performance data</p>
            </div>
          </div>

          <div v-if="statsLoading" class="flex items-center gap-2 text-gray-400 text-sm py-4">
            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
            </svg>
            Analyzing performance data...
          </div>

          <div v-else-if="dssInsights.length === 0" class="text-gray-400 text-sm py-4 text-center">
            No performance data available yet.
          </div>

          <div v-else class="space-y-3">
            <div
              v-for="insight in dssInsights"
              :key="insight.title"
              :class="[
                'flex gap-4 p-4 rounded-xl border transition-all',
                insight.type === 'danger'  ? 'bg-red-50 border-red-200' :
                insight.type === 'warning' ? 'bg-amber-50 border-amber-200' :
                insight.type === 'success' ? 'bg-emerald-50 border-emerald-200' :
                'bg-blue-50 border-blue-200'
              ]"
            >
              <div
                :class="[
                  'w-9 h-9 rounded-lg flex items-center justify-center flex-shrink-0 mt-0.5',
                  insight.type === 'danger'  ? 'bg-red-50 text-red-600' :
                  insight.type === 'warning' ? 'bg-amber-500/20 text-amber-600' :
                  insight.type === 'success' ? 'bg-emerald-50 text-emerald-600' :
                  'bg-blue-50 text-blue-600'
                ]"
              >
                <svg v-if="insight.type === 'danger'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <svg v-else-if="insight.type === 'warning'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <svg v-else-if="insight.type === 'success'" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1 flex-wrap">
                  <span
                    :class="[
                      'text-xs font-semibold px-2 py-0.5 rounded-full',
                      insight.type === 'danger'  ? 'bg-red-50 text-red-600' :
                      insight.type === 'warning' ? 'bg-amber-500/20 text-amber-600' :
                      insight.type === 'success' ? 'bg-emerald-50 text-emerald-600' :
                      'bg-blue-50 text-blue-600'
                    ]"
                  >{{ insight.category }}</span>
                  <span class="text-sm font-semibold text-gray-900">{{ insight.title }}</span>
                </div>
                <p class="text-sm text-gray-500 leading-relaxed">{{ insight.description }}</p>
                <p class="text-xs text-gray-400 mt-2 leading-relaxed">
                  <span class="font-medium text-gray-500">Suggested action:</span> {{ insight.action }}
                </p>
              </div>
            </div>
          </div>
        </div>

        </div>

        <div v-else-if="activeTab === 'owner-hr' && isOwner" class="space-y-6">
          <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="text-xl font-semibold text-gray-900">Employee Management Overview</h2>
                <p class="text-sm text-gray-400">Owner read-only view of HR records.</p>
              </div>
              <button
                @click="loadOwnerHrOverview"
                class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
              >
                Refresh
              </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
              <button @click="ownerHrView = 'employees'" :class="['rounded-xl border bg-white p-4 text-left transition-all', ownerHrView === 'employees' ? 'border-red-300 ring-1 ring-red-200 bg-red-50/60' : 'border-gray-200/60 hover:border-red-200 hover:bg-red-50/40']">
                <p class="text-xs text-gray-400">Employees</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ staffEmployees.length }}</p>
              </button>
              <button @click="ownerHrView = 'leave-requests'" :class="['rounded-xl border bg-white p-4 text-left transition-all', ownerHrView === 'leave-requests' ? 'border-red-300 ring-1 ring-red-200 bg-red-50/60' : 'border-gray-200/60 hover:border-red-200 hover:bg-red-50/40']">
                <p class="text-xs text-gray-400">Leave Requests</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ ownerLeaveRequests.length }}</p>
              </button>
              <button @click="ownerHrView = 'payroll'" :class="['rounded-xl border bg-white p-4 text-left transition-all', ownerHrView === 'payroll' ? 'border-red-300 ring-1 ring-red-200 bg-red-50/60' : 'border-gray-200/60 hover:border-red-200 hover:bg-red-50/40']">
                <p class="text-xs text-gray-400">Payroll Records</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ ownerPayrollRecords.length }}</p>
              </button>
            </div>

            <div v-if="ownerHrView === 'employees'" class="space-y-3">
              <div v-if="staffEmployees.length === 0" class="text-sm text-gray-400">No employee records available.</div>
              <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
                <article v-for="employee in staffEmployees" :key="`owner-hr-emp-${employee.id}`" class="rounded-xl border border-gray-200 bg-white p-4">
                  <p class="text-sm font-semibold text-gray-900">{{ getStaffName(employee) || 'Unknown' }}</p>
                  <p class="text-xs text-gray-500 mt-1">{{ employee.position || employee.department ? `${employee.position || '—'} | ${employee.department || '—'}` : 'Employee' }}</p>
                  <p class="text-xs text-gray-500 mt-2">{{ employee.email || '-' }}</p>
                  <p class="text-xs text-gray-500">{{ employee.phone || '-' }}</p>
                </article>
              </div>
            </div>

            <div v-else-if="ownerHrView === 'leave-requests'" class="space-y-3">
              <div v-if="ownerLeaveRequests.length === 0" class="text-sm text-gray-400">No leave requests available.</div>
              <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
                <article v-for="request in ownerLeaveRequests" :key="`owner-hr-leave-${request.id}`" class="rounded-xl border border-gray-200 bg-white p-4">
                  <p class="text-sm font-semibold text-gray-900">{{ request.employee?.name || request.user?.name || 'Employee' }}</p>
                  <p class="text-xs text-gray-500 mt-1">{{ request.leave_type || request.type || 'Leave' }}</p>
                  <span :class="['mt-2 inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em]', request.status === 'approved' ? 'bg-emerald-50 text-emerald-600' : request.status === 'rejected' ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600']">{{ request.status || 'pending' }}</span>
                </article>
              </div>
            </div>

            <div v-else class="space-y-3">
              <div v-if="ownerPayrollRecords.length === 0" class="text-sm text-gray-400">No payroll records available.</div>
              <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
                <article v-for="record in ownerPayrollRecords" :key="`owner-hr-payroll-${record.id}`" class="rounded-xl border border-gray-200 bg-white p-4">
                  <p class="text-sm font-semibold text-gray-900">{{ record.employee_name || record.employee?.name || 'Employee' }}</p>
                  <p class="text-xs text-gray-500 mt-1">{{ record.pay_period || '-' }}</p>
                  <p class="text-xs text-gray-700 mt-2 font-semibold">{{ formatCurrency(record.net_pay || 0) }}</p>
                </article>
              </div>
            </div>
          </div>
        </div>

        <div v-else-if="activeTab === 'owner-finance' && isOwner" class="space-y-6">
          <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="text-xl font-semibold text-gray-900">Finance Overview</h2>
              </div>
              <button
                @click="loadOwnerFinanceOverview"
                class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
              >
                Refresh
              </button>
            </div>

            <div class="mb-6 rounded-xl border border-gray-200/60 bg-white p-5">
              <div class="flex items-center justify-between mb-4">
                <div>
                  <h3 class="text-base font-semibold text-gray-900">Owner Payroll Release Queue</h3>
                  <p class="text-xs text-gray-400 mt-1">Finance-approved payroll rows waiting for your final release decision.</p>
                </div>
              </div>

              <div v-if="ownerPayrollQueueLoading" class="text-sm text-gray-400 py-6 text-center">Loading payroll queue...</div>

              <div v-else-if="ownerPendingPayrollRows.length === 0" class="text-sm text-gray-500 py-4">
                No payroll rows are waiting for owner release.
              </div>

              <div v-else class="overflow-x-auto">
                <table class="min-w-full text-sm">
                  <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                    <tr>
                      <th class="text-left py-3 px-2">Employee</th>
                      <th class="text-left py-3 px-2">Pay Period</th>
                      <th class="text-left py-3 px-2">Net Pay</th>
                      <th class="text-left py-3 px-2">Finance Approved</th>
                      <th class="text-right py-3 px-2">Owner Action</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr v-for="row in ownerPendingPayrollRows" :key="`owner-finance-payroll-${row.id}-${row.pay_period}`">
                      <td class="py-3 px-2 text-gray-900 font-medium">{{ ownerPayrollEmployeeName(row) }}</td>
                      <td class="py-3 px-2 text-gray-500">{{ row.pay_period || '-' }}</td>
                      <td class="py-3 px-2 text-gray-900 font-semibold">{{ formatCurrency(row.net_pay || 0) }}</td>
                      <td class="py-3 px-2 text-gray-500">{{ formatPayrollDateTime(row.finance_approved_at || row.updated_at) }}</td>
                      <td class="py-3 px-2 text-right">
                        <div class="flex items-center justify-end gap-2">
                          <button
                            @click="submitOwnerPayrollDecision(row, 'approve')"
                            :disabled="Boolean(ownerPayrollDecisionBusy)"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 transition-all disabled:opacity-40"
                          >Release</button>
                          <button
                            @click="submitOwnerPayrollDecision(row, 'reject')"
                            :disabled="Boolean(ownerPayrollDecisionBusy)"
                            class="px-3 py-1.5 rounded-xl text-xs font-semibold text-white bg-red-600 hover:bg-red-500 transition-all disabled:opacity-40"
                          >Reject</button>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
              <div class="rounded-xl border border-gray-200/60 bg-white p-4">
                <p class="text-xs text-gray-400">Collected Revenue</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ formatCurrency(ownerFinanceCollectedRevenue) }}</p>
                <p class="text-[11px] text-gray-500 mt-1">Based on confirmed payments</p>
              </div>
              <div class="rounded-xl border border-gray-200/60 bg-white p-4">
                <p class="text-xs text-gray-400">Collection Rate</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ ownerFinanceCollectionRate }}%</p>
                <p class="text-[11px] text-gray-500 mt-1">Paid vs all payment records</p>
              </div>
              <div class="rounded-xl border border-gray-200/60 bg-white p-4">
                <p class="text-xs text-gray-400">Month-End Forecast</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ formatCurrency(ownerFinanceForecastValue) }}</p>
                <p class="text-[11px] text-gray-500 mt-1">Forecast for {{ ownerFinanceForecastMonthLabel }}</p>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
              <button @click="ownerFinanceView = 'revenue'" :class="['rounded-xl border bg-white p-4 text-left transition-all', ownerFinanceView === 'revenue' ? 'border-red-300 ring-1 ring-red-200 bg-red-50/60' : 'border-gray-200/60 hover:border-red-200 hover:bg-red-50/40']">
                <p class="text-xs text-gray-400">Monthly Revenue</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ formatCurrency(stats.monthlyRevenue) }}</p>
              </button>
              <button @click="ownerFinanceView = 'payments-pending'" :class="['rounded-xl border bg-white p-4 text-left transition-all', ownerFinanceView === 'payments-pending' ? 'border-red-300 ring-1 ring-red-200 bg-red-50/60' : 'border-gray-200/60 hover:border-red-200 hover:bg-red-50/40']">
                <p class="text-xs text-gray-400">Remitted Payments</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ ownerCashRemittedPayments.length }}</p>
              </button>
              <button @click="ownerFinanceView = 'payments-all'" :class="['rounded-xl border bg-white p-4 text-left transition-all', ownerFinanceView === 'payments-all' ? 'border-red-300 ring-1 ring-red-200 bg-red-50/60' : 'border-gray-200/60 hover:border-red-200 hover:bg-red-50/40']">
                <p class="text-xs text-gray-400">Total Payment Records</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ membershipPayments.length }}</p>
              </button>
            </div>

            <div v-if="ownerFinanceView === 'revenue'" class="rounded-xl border border-gray-200/60 bg-white p-5 text-sm text-gray-600">
              Monthly revenue currently stands at <span class="font-bold text-gray-900">{{ formatCurrency(stats.monthlyRevenue) }}</span>.
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
              <div class="lg:col-span-2 rounded-xl border border-gray-200/60 bg-white p-5">
                <div class="flex items-center justify-between mb-4">
                  <h3 class="text-sm font-semibold text-gray-900">Revenue Trend and Forecast</h3>
                  <span class="text-[11px] text-gray-400">Last 6 months + next month</span>
                </div>
                <div class="h-64 relative">
                  <canvas ref="ownerFinanceRevenueChart"></canvas>
                </div>
              </div>

              <div class="rounded-xl border border-gray-200/60 bg-white p-5">
                <div class="flex items-center justify-between mb-4">
                  <h3 class="text-sm font-semibold text-gray-900">Revenue by Status</h3>
                  <span class="text-[11px] text-gray-400">Cash and online</span>
                </div>
                <div class="h-64 relative">
                  <canvas ref="ownerFinanceStatusChart"></canvas>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
              <div class="lg:col-span-2 rounded-xl border border-gray-200/60 bg-white p-5">
                <div class="flex items-center justify-between mb-4">
                  <h3 class="text-sm font-semibold text-gray-900">Top Membership Plans by Income</h3>
                  <span class="text-[11px] text-gray-400">Automatically computed from payment records</span>
                </div>
                <div class="h-64 relative">
                  <canvas ref="ownerFinancePlanChart"></canvas>
                </div>
              </div>

              <div class="rounded-xl border border-gray-200/60 bg-white p-5">
                <h3 class="text-sm font-semibold text-gray-900 mb-3">Top Plan</h3>
                <div v-if="ownerFinanceTopPlan" class="space-y-2">
                  <p class="text-base font-bold text-gray-900">{{ ownerFinanceTopPlan.label }}</p>
                  <p class="text-sm text-gray-600">Income: <span class="font-semibold text-gray-900">{{ formatCurrency(ownerFinanceTopPlan.amount) }}</span></p>
                  <p class="text-sm text-gray-600">Share: <span class="font-semibold text-gray-900">{{ ownerFinanceTopPlan.sharePct }}%</span></p>
                  <p class="text-sm text-gray-600">Transactions: <span class="font-semibold text-gray-900">{{ ownerFinanceTopPlan.count }}</span></p>
                </div>
                <p v-else class="text-sm text-gray-400">No paid plan data yet.</p>
              </div>
            </div>

            <div class="rounded-xl border border-gray-200/60 bg-white p-5 mb-6">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-900">Finance Insights</h3>
                <span class="text-[11px] text-gray-400">Forecast and performance guidance</span>
              </div>

              <div v-if="ownerFinanceDssInsights.length === 0" class="text-sm text-gray-400 py-2">No finance insights available yet.</div>

              <div v-else class="space-y-3">
                <article
                  v-for="insight in ownerFinanceDssInsights"
                  :key="`owner-finance-insight-${insight.title}`"
                  class="rounded-xl border p-4"
                  :class="insight.type === 'danger'
                    ? 'border-red-200 bg-red-50/50'
                    : insight.type === 'warning'
                      ? 'border-amber-200 bg-amber-50/50'
                      : insight.type === 'success'
                        ? 'border-emerald-200 bg-emerald-50/50'
                        : 'border-blue-200 bg-blue-50/50'"
                >
                  <p class="text-xs font-bold uppercase tracking-[0.12em]"
                    :class="insight.type === 'danger'
                      ? 'text-red-700'
                      : insight.type === 'warning'
                        ? 'text-amber-700'
                        : insight.type === 'success'
                          ? 'text-emerald-700'
                          : 'text-blue-700'"
                  >{{ insight.title }}</p>
                  <p class="text-sm text-gray-700 mt-1">{{ insight.description }}</p>
                  <p class="text-xs text-gray-500 mt-2"><span class="font-semibold text-gray-700">Action:</span> {{ insight.action }}</p>
                </article>
              </div>
            </div>

          </div>
        </div>

        <div v-else-if="activeTab === 'owner-frontdesk' && isOwner" class="space-y-6">
          <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="text-xl font-semibold text-gray-900">Frontdesk Overview</h2>
                <p class="text-sm text-gray-400">Owner read-only snapshot of membership applications.</p>
              </div>
              <button
                @click="loadOwnerFrontdeskOverview"
                class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
              >
                Refresh
              </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
              <button @click="ownerFrontdeskView = 'applications-all'" :class="['rounded-xl border bg-white p-4 text-left transition-all', ownerFrontdeskView === 'applications-all' ? 'border-red-300 ring-1 ring-red-200 bg-red-50/60' : 'border-gray-200/60 hover:border-red-200 hover:bg-red-50/40']">
                <p class="text-xs text-gray-400">Total Applications</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ membershipApplications.length }}</p>
              </button>
              <button @click="ownerFrontdeskView = 'applications-pending'" :class="['rounded-xl border bg-white p-4 text-left transition-all', ownerFrontdeskView === 'applications-pending' ? 'border-red-300 ring-1 ring-red-200 bg-red-50/60' : 'border-gray-200/60 hover:border-red-200 hover:bg-red-50/40']">
                <p class="text-xs text-gray-400">Pending</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ membershipApplications.filter((application) => ['pending_payment','pending_approval'].includes(application.status)).length }}</p>
              </button>
              <button @click="ownerFrontdeskView = 'applications-approved'" :class="['rounded-xl border bg-white p-4 text-left transition-all', ownerFrontdeskView === 'applications-approved' ? 'border-red-300 ring-1 ring-red-200 bg-red-50/60' : 'border-gray-200/60 hover:border-red-200 hover:bg-red-50/40']">
                <p class="text-xs text-gray-400">Approved</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">{{ membershipApplications.filter((application) => application.status === 'approved').length }}</p>
              </button>
            </div>

            <div class="space-y-3">
              <div v-if="membershipApplications.length === 0" class="text-sm text-gray-400">No membership applications available.</div>
              <div v-else class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
                <article
                  v-for="application in membershipApplications.filter((application) => ownerFrontdeskView === 'applications-pending' ? ['pending_payment','pending_approval'].includes(application.status) : ownerFrontdeskView === 'applications-approved' ? application.status === 'approved' : true)"
                  :key="`owner-frontdesk-${application.id}`"
                  class="rounded-xl border border-gray-200 bg-white p-4"
                >
                  <p class="text-sm font-semibold text-gray-900">{{ getMemberName(application.member) }}</p>
                  <p class="text-xs text-gray-500 mt-1">{{ formatDate(application.created_at) }}</p>
                  <p class="text-[11px] capitalize text-gray-500 mt-2">{{ application.status || 'pending' }}</p>
                </article>
              </div>
            </div>
          </div>
        </div>

        <div v-else-if="activeTab === 'schedule'" class="space-y-6">
          <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
              <div>
                <h2 class="text-xl font-semibold text-gray-900">Weekly Training Schedule</h2>
                <p class="text-sm text-gray-400">Saved classes from trainers.</p>
              </div>
              <div class="flex items-center gap-2">
                <button
                  @click="changeScheduleWeek(-1)"
                  class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
                >
                  ◀
                </button>
                <div class="text-sm font-semibold text-gray-700">{{ scheduleWeekLabel }}</div>
                <button
                  @click="changeScheduleWeek(1)"
                  class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
                >
                  ▶
                </button>
              </div>
            </div>

            <div v-if="trainerSessionsLoading" class="text-center py-10 text-gray-400">
              Loading schedule...
            </div>

            <div v-else class="border border-gray-200 rounded-2xl overflow-hidden">
              <div class="grid" :style="{ gridTemplateColumns: `minmax(80px, 120px) repeat(${scheduleDays.length}, minmax(140px, 1fr))` }">
                <div class="bg-white border-b border-r border-gray-200 p-3 text-xs font-semibold text-gray-400">Time</div>
                <div
                  v-for="day in scheduleDays"
                  :key="day.dateKey"
                  class="bg-white border-b border-r border-gray-200 p-3 text-xs font-semibold text-gray-700"
                >
                  {{ day.label }}
                </div>

                <template v-for="slot in scheduleTimeSlots" :key="`slot-${slot}`">
                  <div class="border-b border-r border-gray-200 p-3 text-xs font-semibold text-gray-400 bg-white">
                    {{ formatHour(slot) }}
                  </div>
                  <div
                    v-for="day in scheduleDays"
                    :key="`${day.dateKey}-${slot}`"
                    class="border-b border-r border-gray-200 p-2 min-h-[96px] bg-gray-50"
                  >
                    <div v-if="getSessionsForSlot(day.dateKey, slot).length === 0" class="text-xs text-gray-500">&nbsp;</div>
                    <div v-else class="space-y-2">
                      <div
                        v-for="session in getSessionsForSlot(day.dateKey, slot)"
                        :key="session.id"
                        :class="['rounded-xl border p-3 text-xs', getSessionCardClass(session)]"
                      >
                        <div class="text-sm font-semibold text-gray-900">{{ session.class_name || (session.type === 'class' ? 'Class' : 'Coaching') }}</div>
                        <div class="text-xs text-gray-500">{{ getTrainerName(session) }}</div>
                        <div class="mt-2 flex flex-col gap-1 text-xs text-gray-500">
                          <span>👥 {{ session.max_capacity ?? '—' }}</span>
                          <span>Remaining: {{ Math.max(0, Number(session.max_capacity || 0) - Number(session.booked_count || 0)) }}</span>
                          <span>⏱ {{ getSessionDuration(session) }}</span>
                        </div>
                      </div>
                    </div>
                  </div>
                </template>
              </div>
            </div>

            <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-4">
              <div class="flex items-center justify-between bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl px-4 py-3 shadow-sm">
                <span class="text-sm font-semibold text-gray-500">Total Classes This Week</span>
                <span class="text-sm font-bold text-gray-900">{{ totalClassesThisWeek }}</span>
              </div>
              <div class="flex items-center justify-between bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl px-4 py-3 shadow-sm">
                <span class="text-sm font-semibold text-gray-500">Total Student Slots</span>
                <span class="text-sm font-bold text-gray-900">{{ totalStudentSlotsThisWeek }}</span>
              </div>
              <div class="flex items-center justify-between bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl px-4 py-3 shadow-sm">
                <span class="text-sm font-semibold text-gray-500">Active Trainers</span>
                <span class="text-sm font-bold text-gray-900">{{ activeTrainersThisWeek }}</span>
              </div>
            </div>
          </div>
        </div>

        <div v-else-if="activeTab === 'members'" class="space-y-6">
          <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-4">
              <div>
                <h2 class="text-xl font-semibold text-gray-900">{{ (isOwner || isManager) ? 'Registered Members' : 'Membership Applications' }}</h2>
                <p class="text-sm text-gray-400">{{ (isOwner || isManager) ? 'Members currently registered to your training center.' : 'Review member registrations and approval status.' }}</p>
              </div>
              <button
                @click="(isOwner || isManager) ? loadRegisteredMembers() : loadMembershipApplications()"
                class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
              >
                Refresh
              </button>
            </div>

            <div v-if="membershipsLoading" class="text-center py-10 text-gray-400">
              Loading...
            </div>
            <div v-else-if="(isOwner || isManager) && registeredMembers.length === 0" class="text-center py-10 text-gray-400">
              No registered members yet.
            </div>
            <div v-else-if="!(isOwner || isManager) && membershipApplications.length === 0" class="text-center py-10 text-gray-400">
              No membership applications yet.
            </div>
            <div v-else-if="isOwner || isManager" class="overflow-x-auto">
              <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                  <tr>
                    <th class="text-left py-3 px-2">Member</th>
                    <th class="text-left py-3 px-2">Email</th>
                    <th class="text-left py-3 px-2">Home Address</th>
                    <th class="text-left py-3 px-2">Division</th>
                    <th class="text-left py-3 px-2">Membership Fee</th>
                    <th class="text-left py-3 px-2">Joined</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-for="registration in registeredMembers" :key="registration.id">
                    <td class="py-3 px-2 text-gray-900 font-medium">{{ getMemberName(registration.member) }}</td>
                    <td class="py-3 px-2 text-gray-500">{{ registration.member?.email || '—' }}</td>
                    <td class="py-3 px-2 text-gray-500">{{ registration.home_address || '—' }}</td>
                    <td class="py-3 px-2 text-gray-500">
                      <span class="font-semibold text-gray-700">{{ registration.weight_division_name || 'Unclassified' }}</span>
                      <span v-if="registration.weight_kg" class="text-xs text-gray-400">({{ Number(registration.weight_kg).toFixed(1) }} kg)</span>
                    </td>
                    <td class="py-3 px-2 text-gray-500">
                      {{ registration.membership_fee?.membership_type || '—' }}
                      <span v-if="registration.membership_fee" class="text-xs text-gray-400">
                        ({{ registration.membership_fee.duration_months }} month{{ registration.membership_fee.duration_months > 1 ? 's' : '' }} · {{ formatCurrency(registration.membership_fee.price) }})
                      </span>
                    </td>
                    <td class="py-3 px-2 text-gray-500">{{ formatDate(registration.approved_at || registration.created_at) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div v-else class="overflow-x-auto">
              <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                  <tr>
                    <th class="text-left py-3 px-2">Member</th>
                    <th class="text-left py-3 px-2">Home Address</th>
                    <th class="text-left py-3 px-2">Emergency Contact</th>
                    <th class="text-left py-3 px-2">Division</th>
                    <th class="text-left py-3 px-2">Membership Fee</th>
                    <th class="text-left py-3 px-2">Status</th>
                    <th class="text-right py-3 px-2">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-for="application in membershipApplications" :key="application.id">
                    <td class="py-3 px-2 text-gray-900 font-medium">{{ getMemberName(application.member) }}</td>
                    <td class="py-3 px-2 text-gray-500">{{ application.home_address || '—' }}</td>
                    <td class="py-3 px-2 text-gray-500">
                      <div>{{ getApplicationEmergencyContactName(application) }}</div>
                      <div class="text-xs text-gray-400">{{ getApplicationEmergencyContactNumber(application) }}</div>
                    </td>
                    <td class="py-3 px-2 text-gray-500">
                      <span class="font-semibold text-gray-700">{{ application.weight_division_name || 'Unclassified' }}</span>
                      <span v-if="application.weight_kg" class="text-xs text-gray-400">({{ Number(application.weight_kg).toFixed(1) }} kg)</span>
                    </td>
                    <td class="py-3 px-2 text-gray-500">
                      {{ application.membership_fee?.membership_type || '—' }}
                      <span v-if="application.membership_fee" class="text-xs text-gray-400">
                        ({{ application.membership_fee.duration_months }} month{{ application.membership_fee.duration_months > 1 ? 's' : '' }} · {{ formatCurrency(application.membership_fee.price) }})
                      </span>
                    </td>
                    <td class="py-3 px-2 text-gray-500">{{ formatMembershipStatus(application.status) }}</td>
                    <td class="py-3 px-2 text-right">
                      <div v-if="isFrontdesk && canApproveMembership(application)" class="flex items-center justify-end gap-2">
                        <button
                          class="px-3 py-1.5 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 transition-all"
                          @click="approveMembership(application)"
                        >
                          Approve
                        </button>
                        <button
                          class="px-3 py-1.5 rounded-xl text-xs font-semibold text-white bg-red-600 hover:bg-red-500 transition-all"
                          @click="rejectMembership(application)"
                        >
                          Reject
                        </button>
                      </div>
                      <span v-else class="text-gray-400">—</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div v-if="isFinance" class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-4">
              <div>
                <h2 class="text-xl font-semibold text-gray-900">Payments Queue</h2>
                <p class="text-sm text-gray-400">Receive frontdesk remittances.</p>
              </div>
              <button
                @click="loadMembershipPayments"
                class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
              >
                Refresh
              </button>
            </div>

            <div v-if="paymentsLoading" class="text-center py-10 text-gray-400">
              Loading payments...
            </div>
            <div v-else-if="membershipPayments.length === 0" class="text-center py-10 text-gray-400">
              No payment submissions yet.
            </div>
            <div v-else class="overflow-x-auto">
              <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                  <tr>
                    <th class="text-left py-3 px-2">Member</th>
                    <th class="text-left py-3 px-2">Amount</th>
                    <th class="text-left py-3 px-2">Status</th>
                    <th class="text-right py-3 px-2">Actions</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                  <tr v-for="payment in membershipPayments" :key="payment.id">
                    <td class="py-3 px-2 text-gray-900 font-medium">
                      {{ getMemberName(payment.application?.member) }}
                    </td>
                    <td class="py-3 px-2 text-gray-500">{{ formatCurrency(payment.amount) }}</td>
                    <td class="py-3 px-2 text-gray-500">{{ formatPaymentStatus(payment.status) }}</td>
                    <td class="py-3 px-2 text-right">
                      <div v-if="payment.status === 'remitted_to_finance'" class="flex items-center justify-end gap-2">
                        <button
                          class="px-3 py-1.5 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-500 transition-all"
                          @click="approvePayment(payment)"
                        >
                          Receive
                        </button>
                        <button
                          class="px-3 py-1.5 rounded-xl text-xs font-semibold text-white bg-red-600 hover:bg-red-500 transition-all"
                          @click="rejectPayment(payment)"
                        >
                          Reject
                        </button>
                      </div>
                      <span v-else class="text-gray-400">—</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div v-else-if="activeTab === 'calendar'" class="space-y-6">
          <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
              <div>
                <h2 class="text-xl font-semibold text-gray-900">Holiday Calendar</h2>
                <p class="text-sm text-gray-400">Philippine holidays with pay multipliers.</p>
              </div>
              <div class="flex items-center gap-2">
                <button
                  v-if="isOwner || isManager"
                  @click="openHolidayModal"
                  class="px-3 py-2 rounded-xl text-xs font-semibold text-emerald-200 border border-emerald-200 bg-emerald-500/10 hover:bg-emerald-500/15 transition-all"
                >
                  Add Holiday
                </button>
                <button
                  @click="changeCalendarMonth(-1)"
                  class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
                >
                  ◀
                </button>
                <div class="text-sm font-semibold text-gray-700 min-w-[180px] text-center">{{ calendarLabel }}</div>
                <button
                  @click="changeCalendarMonth(1)"
                  class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
                >
                  ▶
                </button>
              </div>
            </div>

            <div v-if="holidayLoading" class="text-center py-10 text-gray-400">
              Loading holidays...
            </div>

            <div v-else class="mt-6 grid grid-cols-1 lg:grid-cols-[2fr,1fr] gap-6">
              <div class="border border-gray-200 rounded-2xl p-4">
                <div class="grid grid-cols-7 gap-2 text-xs text-gray-400 mb-3">
                  <div class="text-center">Sun</div>
                  <div class="text-center">Mon</div>
                  <div class="text-center">Tue</div>
                  <div class="text-center">Wed</div>
                  <div class="text-center">Thu</div>
                  <div class="text-center">Fri</div>
                  <div class="text-center">Sat</div>
                </div>
                <div class="grid grid-cols-7 gap-2">
                  <div
                    v-for="cell in calendarCells"
                    :key="cell.key"
                    class="rounded-xl border border-gray-200 p-2 min-h-[72px]"
                    :class="[
                      cell.inMonth ? 'bg-white' : 'bg-white/0 text-gray-500',
                      cell.isToday ? 'ring-2 ring-red-500/70 bg-red-500/10' : ''
                    ]"
                  >
                    <div :class="['text-xs', cell.isToday ? 'text-red-600 font-semibold' : 'text-gray-400']">{{ cell.day }}</div>
                    <div v-if="cell.holiday" class="mt-1 text-[11px] font-semibold text-gray-900">
                      <span
                        class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold"
                        :class="cell.holiday.type === 'regular'
                          ? 'bg-emerald-500/15 text-emerald-600 ring-1 ring-emerald-100'
                          : 'bg-amber-500/15 text-amber-600 ring-1 ring-amber-100'"
                      >
                        {{ cell.holiday.type === 'regular' ? 'Regular' : 'Special' }}
                      </span>
                      <div class="text-gray-700 mt-1">{{ cell.holiday.name }}</div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="border border-gray-200 rounded-2xl p-4">
                <h3 class="text-sm font-semibold text-gray-900 mb-3">Holidays This Month</h3>
                <div v-if="monthHolidays.length === 0" class="text-sm text-gray-400">
                  No holidays this month.
                </div>
                <div v-else class="space-y-3">
                  <div
                    v-for="holiday in monthHolidays"
                    :key="holiday.id"
                    class="rounded-xl border border-gray-200 bg-white p-3"
                  >
                    <div class="flex items-center justify-between">
                      <div class="text-sm text-gray-900 font-semibold">{{ holiday.name }}</div>
                      <span
                        class="text-[10px] font-semibold px-2 py-0.5 rounded-full"
                        :class="holiday.type === 'regular'
                          ? 'bg-emerald-500/15 text-emerald-600 ring-1 ring-emerald-100'
                          : 'bg-amber-500/15 text-amber-600 ring-1 ring-amber-100'"
                      >
                        {{ holiday.type === 'regular' ? 'Regular' : 'Special' }}
                      </span>
                    </div>
                    <div class="text-xs text-gray-400 mt-1">{{ formatDate(holiday.date) }}</div>
                    <button
                      v-if="holiday.training_center_id"
                      @click="deleteHoliday(holiday)"
                      class="mt-2 text-xs text-red-600 hover:text-red-600 transition-colors"
                    >
                      Remove
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-else-if="activeTab === 'staff'" class="space-y-6">
          <div v-if="isOwner" class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
              <div>
                <h3 class="text-lg font-semibold text-gray-900">Role-Based Access Control</h3>
                <p class="text-sm text-gray-400">Enable to define role names and permission sets for your training center.</p>
              </div>
              <label class="flex items-center gap-3">
                <input
                  type="checkbox"
                  v-model="rbacEnabled"
                  @change="handleRbacToggle"
                  :disabled="rbacSaving"
                  class="h-4 w-4 text-red-600 border-gray-200 rounded focus:ring-red-500 bg-gray-50"
                />
                <span class="text-sm font-semibold text-gray-700">Enable RBAC</span>
              </label>
            </div>

            <div v-if="rbacSaving" class="text-xs text-gray-400">
              Saving RBAC settings...
            </div>

            <div v-if="!rbacSaving && !rbacEnabled" class="text-sm text-gray-400">
              Owner-only mode is active. Enable RBAC above to create and save custom roles.
            </div>

            <!-- Role Definition Form -->
            <div v-if="rbacEnabled && !rbacSaving" class="mt-6 border-t border-gray-200 pt-6">
              <h4 class="text-lg font-semibold text-gray-900 mb-4">Create Role</h4>
              
              <form @submit.prevent="saveRoleProfile" class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-gray-500 text-sm font-medium mb-2">Role Name *</label>
                    <input
                      v-model="createAccountForm.role_name"
                      type="text"
                      class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all"
                      placeholder="e.g., Senior Frontdesk"
                    />
                  </div>
                  <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Owner Role Setup</p>
                    <p class="mt-2 text-sm text-slate-700">Set a role name and choose module permissions. Roles will be available in the staff account creation section below.</p>
                  </div>
                </div>

                <!-- Roles Selection -->
                <div class="border border-slate-200 rounded-xl p-6 bg-white">
                  <div class="flex items-center justify-between mb-6">
                    <div>
                      <label class="block text-slate-800 text-sm font-semibold mb-1">Assign Module Permissions *</label>
                      <p class="text-xs text-gray-400">Select module permissions for this role</p>
                    </div>
                    <button
                      type="button"
                      @click="clearDepartmentPermissionSelections"
                      class="text-xs px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 transition-all"
                    >
                      Clear All
                    </button>
                  </div>

                  <div v-if="loadingDepartmentPermissions" class="py-8 text-center text-sm text-gray-400">
                    <div class="inline-block animate-spin h-6 w-6 border-2 border-red-500 border-t-transparent rounded-full"></div>
                    <p class="mt-2">Loading modules...</p>
                  </div>

                  <div v-else class="overflow-hidden rounded-xl border border-slate-200">
                    <table class="w-full text-sm">
                      <thead class="bg-slate-50 text-slate-700">
                        <tr>
                          <th class="text-left px-4 py-3 font-semibold">Module</th>
                          <th class="text-center px-4 py-3 font-semibold">View</th>
                          <th class="text-center px-4 py-3 font-semibold">Manage</th>
                          <th class="text-center px-4 py-3 font-semibold">Approve/Reject</th>
                        </tr>
                      </thead>
                      <tbody>
                        <template v-for="group in groupedDepartmentPermissionCards" :key="group.key">
                          <tr class="border-t border-slate-200 bg-slate-100/80">
                            <td colspan="4" class="px-4 py-2.5 text-xs font-bold uppercase tracking-[0.1em] text-slate-700">
                              {{ group.label }}
                            </td>
                          </tr>

                          <tr
                            v-for="module in group.modules"
                            :key="module.key"
                            class="border-t border-slate-200"
                            :class="isDepartmentActive(module.key) ? 'bg-red-50/40' : 'bg-white'"
                          >
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ module.name }}</td>
                            <td class="px-4 py-3 text-center">
                              <input
                                type="checkbox"
                                :checked="isDepartmentActionChecked(module.key, 'view')"
                                @change="toggleDepartmentAction(module.key, 'view', $event.target.checked)"
                                :disabled="isDepartmentPermissionRequired(module.key, 'view')"
                                class="h-5 w-5 text-blue-600 border-slate-300 rounded focus:ring-2 focus:ring-blue-500 bg-white"
                              />
                            </td>
                            <td class="px-4 py-3 text-center">
                              <input
                                type="checkbox"
                                :checked="isDepartmentActionChecked(module.key, 'manage')"
                                @change="toggleDepartmentAction(module.key, 'manage', $event.target.checked)"
                                :disabled="isDepartmentPermissionRequired(module.key, 'manage')"
                                class="h-5 w-5 text-amber-600 border-slate-300 rounded focus:ring-2 focus:ring-amber-500 bg-white"
                              />
                            </td>
                            <td class="px-4 py-3 text-center">
                              <input
                                type="checkbox"
                                :checked="isDepartmentActionChecked(module.key, 'approve_reject')"
                                @change="toggleDepartmentAction(module.key, 'approve_reject', $event.target.checked)"
                                :disabled="isDepartmentPermissionRequired(module.key, 'approve_reject')"
                                class="h-5 w-5 text-red-600 border-slate-300 rounded focus:ring-2 focus:ring-red-500 bg-white"
                              />
                            </td>
                          </tr>
                        </template>
                      </tbody>
                    </table>
                  </div>


                </div>

                <!-- Submit Button -->
                <div class="flex gap-3 justify-end pt-2">
                  <button 
                    type="button" 
                    @click="resetRoleDefinitionForm"
                    class="px-4 py-2 rounded-xl text-gray-500 bg-white/70 border border-gray-200/60 hover:bg-gray-50 transition-all font-medium text-sm"
                  >
                    Clear
                  </button>
                  <button 
                    type="submit" 
                    :disabled="savingRoleProfile || selectedDepartmentAccessCount === 0"
                    class="px-6 py-2 rounded-xl text-white bg-gradient-to-r from-red-600 to-red-700 hover:shadow-lg hover:shadow-red-600/40 transition-all font-medium text-sm disabled:opacity-60"
                  >
                    {{ savingRoleProfile ? 'Saving...' : (editingRoleProfileId ? 'Update Role' : 'Save Role') }}
                  </button>
                </div>
              </form>

              <div class="mt-6 rounded-xl border border-slate-200 bg-white p-4">
                <div class="flex items-center justify-between mb-3">
                  <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Roles</p>
                  <div class="flex items-center gap-3">
                    <label class="flex items-center gap-2 text-xs text-slate-600">
                      <input
                        v-model="includeArchivedRoleProfiles"
                        type="checkbox"
                        class="h-3.5 w-3.5 rounded border-slate-300 text-red-600 focus:ring-red-500"
                      >
                      Show archived
                    </label>
                    <button
                      type="button"
                      @click="loadSavedRoleProfiles"
                      class="text-xs px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50 transition-all"
                    >
                      Refresh
                    </button>
                  </div>
                </div>

                <div v-if="loadingRoleProfiles" class="py-4 text-sm text-gray-400">Loading roles...</div>
                <div v-else-if="savedRoleProfiles.length === 0" class="py-4 text-sm text-gray-400">No roles yet.</div>
                <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-3">
                  <div
                    v-for="roleProfile in savedRoleProfiles"
                    :key="roleProfile.id"
                    class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3"
                  >
                    <div class="flex items-start justify-between gap-3">
                      <p class="text-sm font-semibold text-slate-900">{{ roleProfile.role_name }}</p>
                      <span
                        class="text-[10px] px-2 py-1 rounded-full font-semibold uppercase tracking-[0.12em]"
                        :class="roleProfile.is_archived ? 'bg-slate-200 text-slate-600' : 'bg-emerald-100 text-emerald-700'"
                      >
                        {{ roleProfile.is_archived ? 'Archived' : 'Active' }}
                      </span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500">{{ roleProfile.permission_names?.length || 0 }} permissions</p>
                    <div class="mt-3 flex gap-2" v-if="isOwner && !roleProfile.is_archived">
                      <button
                        type="button"
                        @click="editSavedRoleProfile(roleProfile)"
                        class="text-xs px-3 py-1.5 rounded-lg border border-blue-300 text-blue-700 hover:bg-blue-50 transition-all"
                      >
                        Edit
                      </button>
                      <button
                        type="button"
                        :disabled="archivingRoleProfileId === roleProfile.id"
                        @click="archiveSavedRoleProfile(roleProfile)"
                        class="text-xs px-3 py-1.5 rounded-lg border border-amber-300 text-amber-700 hover:bg-amber-50 transition-all disabled:opacity-60"
                      >
                        {{ archivingRoleProfileId === roleProfile.id ? 'Archiving...' : 'Archive' }}
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div v-if="canCreateAccountsFromSavedRoles" class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-6">
              <div>
                <h2 class="text-xl font-semibold text-gray-900">Create Staff Account</h2>
                <p class="text-sm text-gray-500 mt-1">Create account details and assign one of the roles saved by the owner.</p>
              </div>
              <button
                @click="loadSavedRoleProfiles"
                class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-gray-50 transition-all"
              >
                Refresh Roles
              </button>
            </div>

            <form @submit.prevent="createAccountFromSavedRole" class="space-y-5">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-gray-500 text-sm font-medium mb-2">First Name *</label>
                  <input v-model="createFromRoleForm.first_name" type="text" required class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder-gray-400 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all" placeholder="Juan">
                </div>
                <div>
                  <label class="block text-gray-500 text-sm font-medium mb-2">Last Name *</label>
                  <input v-model="createFromRoleForm.last_name" type="text" required class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder-gray-400 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all" placeholder="Dela Cruz">
                </div>
              </div>

              <div>
                <label class="block text-gray-500 text-sm font-medium mb-2">Email *</label>
                <div class="relative">
                  <input
                    v-model="createFromRoleForm.email"
                    type="email"
                    required
                    @input="checkCreateFromRoleEmailDebounced"
                    class="w-full rounded-xl border bg-white px-4 py-3 pr-11 text-sm text-gray-900 shadow-sm placeholder-gray-400 outline-none transition-all focus:ring-4"
                    :class="createFromRoleEmailError
                      ? 'border-red-300 focus:border-red-400 focus:ring-red-100'
                      : 'border-gray-200 focus:border-red-400 focus:ring-red-100'"
                    placeholder="staff@example.com"
                  >
                  <div v-if="checkingCreateFromRoleEmail" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                    <div class="h-4 w-4 animate-spin rounded-full border-2 border-red-500 border-t-transparent"></div>
                  </div>
                  <div v-else-if="createFromRoleEmailAvailable && createFromRoleForm.email && !createFromRoleEmailError" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                    <svg class="h-4 w-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                  </div>
                </div>
                <p v-if="createFromRoleEmailError" class="mt-2 text-xs font-semibold text-red-600">{{ createFromRoleEmailError }}</p>
                <p v-if="createFromRoleEmailSuggestion" class="mt-1 text-xs text-amber-600">
                  Did you mean:
                  <button type="button" @click="applyCreateFromRoleEmailSuggestion" class="font-bold underline hover:text-amber-500">{{ createFromRoleEmailSuggestion }}</button>?
                </p>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-gray-500 text-sm font-medium mb-2">Gender *</label>
                  <div class="relative">
                    <select v-model="createFromRoleForm.sex" required class="w-full appearance-none rounded-xl border border-gray-200 bg-gradient-to-b from-white to-gray-50 px-4 py-3 pr-10 text-sm font-medium text-gray-900 shadow-sm outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100">
                      <option value="" class="text-slate-900">Select gender</option>
                      <option value="male" class="text-slate-900">Male</option>
                      <option value="female" class="text-slate-900">Female</option>
                    </select>
                    <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </div>
                </div>
                <div>
                  <label class="block text-gray-500 text-sm font-medium mb-2">Phone Number</label>
                  <input
                    v-model="createFromRoleForm.phone"
                    type="text"
                    @input="formatCreateFromRoleContactNumber"
                    @paste="handleCreateFromRoleContactPaste"
                    class="w-full rounded-xl border bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder-gray-400 outline-none transition-all focus:ring-4"
                    :class="createFromRoleContactValid || !createFromRoleForm.phone || createFromRoleForm.phone === '+63'
                      ? 'border-gray-200 focus:border-red-400 focus:ring-red-100'
                      : 'border-amber-300 focus:border-amber-400 focus:ring-amber-100'"
                    placeholder="+639XXXXXXXXX"
                  >
                  <p v-if="createFromRoleForm.phone && createFromRoleForm.phone !== '+63' && !createFromRoleContactValid" class="mt-2 text-xs font-semibold text-amber-600">Use PH mobile format: +639XXXXXXXXX</p>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-gray-500 text-sm font-medium mb-2">Monthly Salary (PHP)</label>
                  <input v-model.number="createFromRoleForm.salary" type="number" min="0" class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm placeholder-gray-400 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all" placeholder="0">
                </div>
                <div>
                  <label class="block text-gray-500 text-sm font-medium mb-2">Role *</label>
                  <div class="relative">
                    <select v-model="createFromRoleForm.role_profile_id" required class="w-full appearance-none rounded-xl border border-gray-200 bg-gradient-to-b from-white to-gray-50 px-4 py-3 pr-10 text-sm font-medium text-gray-900 shadow-sm outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100">
                      <option value="">Select a role</option>
                      <option v-for="roleProfile in selectableSavedRoleProfiles" :key="roleProfile.id" :value="roleProfile.id">
                        {{ roleProfile.role_name }} ({{ roleProfile.permission_names?.length || 0 }} permissions)
                      </option>
                    </select>
                    <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </div>
                </div>
              </div>

              <div class="flex gap-3 justify-end pt-2">
                <button
                  type="button"
                  @click="resetCreateFromRoleForm"
                  class="px-4 py-2 rounded-xl text-gray-500 bg-white/70 border border-gray-200/60 hover:bg-gray-50 transition-all font-medium text-sm"
                >
                  Clear
                </button>
                <button
                  type="submit"
                  :disabled="!canSubmitCreateFromRole"
                  class="px-6 py-2 rounded-xl text-white bg-gradient-to-r from-red-600 to-red-700 hover:shadow-lg hover:shadow-red-600/40 transition-all font-medium text-sm disabled:opacity-60"
                >
                  {{ creatingFromSavedRole ? 'Creating...' : 'Create Account' }}
                </button>
              </div>
            </form>
          </div>

          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-2xl font-bold text-gray-900">Staff Directory</h2>
              <p class="text-sm text-gray-400">Employees for this training center</p>
            </div>
            <div class="text-sm text-gray-400">
              {{ staffEmployees.length }} total staff
            </div>
          </div>

          <div v-if="staffLoading" class="text-center py-12">
            <div class="inline-block animate-spin rounded-full h-10 w-10 border-b-2 border-red-600"></div>
            <p class="text-gray-400 mt-3">Loading staff...</p>
          </div>

          <div v-else-if="staffEmployees.length === 0" class="text-center py-12">
            <p class="text-gray-400">No staff found for this training center.</p>
          </div>

          <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div v-for="employee in staffEmployees" :key="employee.id" class="border border-gray-200 bg-white rounded-2xl p-5 hover:bg-red-50 hover:shadow-xl transition-all">
              <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-red-600 to-red-800 rounded-full flex items-center justify-center text-white font-bold ring-2 ring-gray-200">
                  {{ getStaffInitials(employee) }}
                </div>
                <div>
                  <p class="font-semibold text-gray-900">{{ getStaffName(employee) }}</p>
                  <p class="text-xs text-gray-400">{{ formatRoleLabel(employee.role) }}</p>
                </div>
              </div>

              <div class="space-y-2 text-sm text-gray-500">
                <p><span class="font-medium text-gray-400">Email:</span> {{ employee.email || 'N/A' }}</p>
                <p><span class="font-medium text-gray-400">Phone:</span> {{ employee.phone || 'N/A' }}</p>
                <p><span class="font-medium text-gray-400">Position:</span> {{ employee.position || 'N/A' }}</p>
                <p><span class="font-medium text-gray-400">Department:</span> {{ employee.department || 'N/A' }}</p>
                <p><span class="font-medium text-gray-400">Salary:</span> {{ employee.salary ? `₱${Number(employee.salary).toLocaleString()}` : 'N/A' }}</p>
                <p><span class="font-medium text-gray-400">Hire Date:</span> {{ employee.hire_date || 'N/A' }}</p>
                <p>
                  <span class="font-medium text-gray-400">Status:</span>
                  <span :class="employee.status === 'active' ? 'text-emerald-600' : 'text-red-600'">
                    {{ employee.status || 'active' }}
                  </span>
                </p>
              </div>
            </div>
          </div>

        </div>

        <div v-else-if="activeTab === 'my-payslips' && isManager" class="space-y-6">
          <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
              <div>
                <h2 class="text-xl font-semibold text-gray-900">My Payslips</h2>
                <p class="text-sm text-gray-500 mt-1">Shows your released payroll records only.</p>
              </div>
              <div class="flex gap-2">
                <button
                  v-if="latestMyPayslipRecord"
                  @click="downloadMyPayslipCsv(latestMyPayslipRecord)"
                  class="px-3 py-2 rounded-xl text-xs font-semibold text-red-100 border border-red-200 bg-red-50 hover:bg-red-500/30"
                >
                  Download Payslip
                </button>
                <button
                  @click="loadMyReleasedPayslips"
                  class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-gray-50"
                >
                  Refresh
                </button>
              </div>
            </div>

            <div v-if="myPayslipLoading" class="text-center py-10">
              <div class="inline-block animate-spin rounded-full h-10 w-10 border-b-2 border-red-500"></div>
              <p class="text-gray-400 mt-3 text-sm">Loading payslip...</p>
            </div>
            <div v-else-if="myPayslipRecords.length === 0" class="text-center py-12 text-gray-400">No released payslip yet.</div>
            <div v-else class="space-y-4">
              <div class="rounded-xl border border-gray-200 bg-white p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                  <div><p class="text-gray-400">Pay Period</p><p class="font-semibold text-gray-900 mt-1">{{ selectedMyPayslipRecord?.pay_period || '—' }}</p></div>
                  <div><p class="text-gray-400">Released At</p><p class="font-semibold text-gray-900 mt-1">{{ formatPayrollDateTime(selectedMyPayslipRecord?.released_at || selectedMyPayslipRecord?.finance_approved_at) }}</p></div>
                  <div><p class="text-gray-400">Total Deductions</p><p class="font-semibold text-gray-900 mt-1">{{ formatCurrency(selectedMyPayslipRecord?.deductions || 0) }}</p></div>
                  <div><p class="text-gray-400">Net Pay</p><p class="font-bold text-emerald-600 mt-1">{{ formatCurrency(selectedMyPayslipRecord?.net_pay || 0) }}</p></div>
                </div>
              </div>

              <div v-if="historicalMyPayslipRecords.length > 0" class="rounded-xl border border-gray-200 bg-white p-4">
                <button @click="showMyPayslipHistory = !showMyPayslipHistory" class="w-full flex items-center justify-between">
                  <span class="text-sm font-semibold text-gray-900">{{ showMyPayslipHistory ? 'Hide' : 'View' }} Old Payslips ({{ historicalMyPayslipRecords.length }})</span>
                  <span class="text-xs text-gray-400">{{ showMyPayslipHistory ? 'Collapse' : 'Expand' }}</span>
                </button>
              </div>
              <div v-if="showMyPayslipHistory && historicalMyPayslipRecords.length > 0" class="space-y-3">
                <div v-for="payroll in historicalMyPayslipRecords" :key="payroll.id" class="rounded-xl border border-gray-200 bg-white p-4">
                  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                    <div>
                      <p class="text-sm font-semibold text-gray-900">{{ payroll.pay_period || '—' }}</p>
                      <p class="text-xs text-gray-400 mt-1">Released: {{ formatPayrollDateTime(payroll.released_at || payroll.finance_approved_at) }}</p>
                      <p class="text-xs text-gray-400">Net Pay: {{ formatCurrency(payroll.net_pay) }}</p>
                    </div>
                    <div class="flex gap-2">
                      <button @click="viewMyPayslip(payroll)" class="px-3 py-1.5 rounded-xl text-xs font-semibold border border-gray-200 text-gray-700 hover:bg-gray-50">View Payslip</button>
                      <button @click="downloadMyPayslipCsv(payroll)" class="px-3 py-1.5 rounded-xl text-xs font-semibold border border-red-200 bg-red-50 text-red-100 hover:bg-red-500/30">Download</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-else-if="activeTab === 'location'" class="space-y-6">
          <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <div class="flex items-start gap-4 mb-6">
              <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center flex-shrink-0 ring-1 ring-blue-400/30">
                <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </div>
              <div class="flex-1">
                <h3 class="text-xl font-semibold text-gray-900">Pin Your Location</h3>
                <p class="text-sm text-gray-500 mt-1">Set the exact location of your training center on the map. This is what members will see when browsing gyms.</p>
              </div>
            </div>

            <div class="space-y-4">
              <div v-if="isOwner" class="bg-red-50/50 border border-blue-200 rounded-xl p-4">
                <h4 class="text-sm font-semibold text-blue-600 mb-2">📍 How to use:</h4>
                <ul class="text-sm text-gray-500 space-y-1">
                  <li> -  Click anywhere within the <strong>blue highlighted area</strong> to set your location</li>
                  <li> -  The blue circle shows your registered barangay boundary</li>
                  <li> -  You can only pin your location within your registered barangay for accuracy</li>
                  <li> -  Drag the marker to fine-tune the exact position</li>
                  <li> -  Use the "My Location" button if you're currently at your training center</li>
                  <li> -  Click "Save Location" to update your coordinates</li>
                </ul>
              </div>

              <div class="relative z-0">
                <div id="owner-location-map" class="w-full h-[500px] rounded-xl border border-gray-200 overflow-hidden"></div>
              </div>

              <div v-if="isOwner" class="flex gap-3">
                <button
                  @click="useCurrentLocation"
                  class="px-4 py-2 rounded-xl text-white bg-blue-600 hover:bg-blue-500 transition-all text-sm font-semibold shadow-lg shadow-blue-600/25"
                >
                  <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  </svg>
                  My Location
                </button>
                <button
                  @click="saveLocation"
                  :disabled="locationSaving || !currentLocation.lat || !currentLocation.lng"
                  class="px-6 py-2 rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 transition-all text-sm font-semibold shadow-lg shadow-emerald-600/25 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  {{ locationSaving ? 'Saving...' : 'Save Location' }}
                </button>
              </div>
            </div>
          </div>
        </div>

        <div v-else-if="activeTab === 'services'" class="space-y-6">
          <div class="bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-6">
              <div>
                <h2 class="text-xl font-semibold text-gray-900">Services Offered</h2>
                <p class="text-sm text-gray-400">Choose combat sports from the list to show members what your gym offers.</p>
              </div>
              <button
                @click="loadServices"
                :disabled="servicesLoading"
                class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all disabled:opacity-60"
              >
                {{ servicesLoading ? 'Refreshing...' : 'Refresh' }}
              </button>
            </div>

            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
              <div class="space-y-3">
                <div>
                  <label class="mb-2 block text-xs font-semibold uppercase tracking-[0.16em] text-gray-400">Combat Sport</label>
                  <select
                    v-model="selectedCombatSport"
                    class="w-full bg-white border border-slate-300 rounded-xl px-4 py-3 text-slate-900 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all"
                  >
                    <option disabled value="">Select a combat sport</option>
                    <option v-for="sport in combatSports" :key="sport" :value="sport">{{ sport }}</option>
                  </select>
                </div>
                <div>
                  <div class="mb-2 flex items-center justify-between gap-3">
                    <label class="block text-xs font-semibold uppercase tracking-[0.16em] text-gray-400">Short Description</label>
                    <span class="text-[11px] text-gray-400">Optional, auto-filled from the selected sport</span>
                  </div>
                  <textarea
                    v-model="serviceDescription"
                    rows="3"
                    placeholder="Add a short summary members will see for this service"
                    class="w-full resize-none bg-white border border-slate-300 rounded-xl px-4 py-3 text-slate-900 placeholder-gray-400 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all"
                  ></textarea>
                </div>
                <div class="flex justify-end">
                  <button
                    @click="addService"
                    :disabled="servicesSaving || !selectedCombatSport"
                    class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-red-600 to-red-700 hover:from-red-500 hover:to-red-700 shadow-lg shadow-red-600/20 disabled:opacity-60"
                  >
                    {{ servicesSaving ? 'Adding...' : 'Add Service' }}
                  </button>
                </div>
              </div>
            </div>

            <div v-if="servicesLoading" class="text-center py-10 text-gray-400">
              Loading services...
            </div>
            <div v-else-if="services.length === 0" class="text-center py-10 text-gray-400">
              No services added yet.
            </div>
            <div v-else class="space-y-4">
              <div class="rounded-2xl border border-slate-200 bg-white px-4 py-3">
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-gray-400">Service Portfolio</p>
                <p class="mt-1 text-sm text-slate-700">
                  You currently offer
                  <span class="font-semibold text-slate-900">{{ services.length }}</span>
                  {{ services.length === 1 ? 'combat sport program' : 'combat sport programs' }}.
                </p>
              </div>

              <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                <article
                  v-for="(service, index) in services"
                  :key="service.id"
                  class="rounded-2xl border border-slate-200 bg-white hover:border-red-300 transition-colors p-4 sm:p-5"
                >
                  <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                      <div class="flex items-center gap-2 mb-2">
                        <span class="inline-flex items-center rounded-full border border-red-300 bg-red-50 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.12em] text-red-700">
                          Service {{ index + 1 }}
                        </span>
                        <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-2.5 py-1 text-[11px] font-medium text-red-700">
                          {{ service.title }}
                        </span>
                      </div>
                      <h3 class="text-base sm:text-lg font-semibold text-slate-900 leading-tight">{{ service.title }}</h3>
                    </div>
                    <button
                      @click="removeService(service)"
                      :disabled="servicesSaving"
                      class="shrink-0 px-3 py-1.5 rounded-xl text-xs font-semibold text-white bg-red-600 hover:bg-red-500 transition-all disabled:opacity-60"
                    >
                      Remove
                    </button>
                  </div>

                  <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-3">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-gray-400 mb-1">Short Description</p>
                    <p class="text-sm leading-relaxed text-slate-700">
                      {{ service.description || 'No description provided yet for this service.' }}
                    </p>
                  </div>
                </article>
              </div>
            </div>
          </div>
        </div>

        <!-- SETTINGS TAB -->
        <div v-else-if="activeTab === 'settings'" class="space-y-6">
          <div class="group relative rounded-2xl border border-gray-200/60 bg-white/70 backdrop-blur-sm p-6 shadow-sm transition-all duration-500">
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
            
            <div class="mb-6">
              <h2 class="text-xl font-black uppercase tracking-tight text-gray-900">Settings</h2>
              <p class="text-sm text-gray-400 mt-1">Manage your account preferences and security</p>
            </div>
            
            <SettingsPanel :user-role="settingsUserRole" @profile-updated="handleProfileUpdated" @photo-updated="handlePhotoUpdated" />
          </div>
        </div>

      </main>

    </div>

    <!-- HOLIDAY MODAL -->
    <div v-if="showHolidayModal" class="fixed inset-0 bg-gray-900/30 backdrop-blur-md flex items-center justify-center z-50 p-4">
      <div class="bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl max-w-lg w-full border border-gray-200/60">
        <div class="relative bg-white/80 px-8 py-6 rounded-t-2xl border-b border-gray-200/60">
          <h3 class="text-2xl font-bold text-gray-900 mb-1">Add Holiday</h3>
          <p class="text-gray-500 text-sm">Use this for proclamation-based holidays.</p>
        </div>

        <form @submit.prevent="createHoliday" class="p-8 space-y-6">
          <div>
            <label class="block text-gray-500 text-sm font-medium mb-2">Holiday Name *</label>
            <input v-model="holidayForm.name" type="text" required class="w-full bg-white/70 border border-gray-200/60 rounded-xl px-4 py-3 text-gray-900 placeholder-gray-400 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all" placeholder="e.g., Eid'l Fitr">
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-gray-500 text-sm font-medium mb-2">Date *</label>
              <input v-model="holidayForm.date" type="date" required class="w-full bg-white/70 border border-gray-200/60 rounded-xl px-4 py-3 text-gray-900 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all">
            </div>
            <div>
              <label class="block text-gray-500 text-sm font-medium mb-2">Type *</label>
              <select v-model="holidayForm.type" class="w-full bg-white/70 border border-gray-200/60 rounded-xl px-4 py-3 text-gray-900 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all">
                <option value="regular">Regular Holiday</option>
                <option value="special">Special Non-Working</option>
              </select>
            </div>
          </div>

          <div class="flex justify-end space-x-4 mt-6 pt-4 border-t border-gray-200">
            <button type="button" @click="closeHolidayModal" class="px-6 py-3 bg-white/70 border border-gray-200/60 text-gray-500 rounded-xl hover:bg-gray-50 transition-all font-medium">Cancel</button>
            <button type="submit" :disabled="holidaySaving" class="px-8 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl hover:shadow-lg hover:shadow-red-500/25 transition-all font-medium">
              {{ holidaySaving ? 'Saving...' : 'Save Holiday' }}
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>
</template>

<script>
import api, { storageUrl } from '../services/api';
import { Chart, registerables } from 'chart.js';
Chart.register(...registerables);
import Swal from 'sweetalert2';
import { createBuildingMapIcon } from '../utils/mapIcons';
import { getDesignatedDashboardPath, getRolePortalDashboards, normalizeRole } from '../utils/roleRouting';
import SettingsPanel from '../components/SettingsPanel.vue';

export default {
  components: {
    SettingsPanel,
  },
  data() {
    return {
      user: null,
      sidebarOpen: false,
      
      currentDateTime: '',

      // Notifications
      notifications: [],
      notificationsLoading: false,
      showNotificationDropdown: false,
      unreadCount: 0,
      
      // Dashboard Stats
      stats: {
        totalMembers: 0,
        totalMembersChange: 0,
        activeToday: 0,
        activeTodayChange: 0,
        classesThisWeek: 0,
        classesThisWeekChange: 0,
        monthlyRevenue: 0,
        monthlyRevenueChange: 0,
      },
      statsLoading: false,

      // Chart data (populated from /dashboard/statistics)
      weeklyAttendance: [],
      revenueMonthly: [],
      membersByFee: [],
      chartAttendance: null,
      chartDiscipline: null,
      chartRevenue: null,
      chartRenderFrameId: null,
      ownerFinanceChartRevenue: null,
      ownerFinanceChartPlan: null,
      ownerFinanceChartStatus: null,
      ownerFinanceChartRenderFrameId: null,
      
      showHolidayModal: false,
      holidaySaving: false,
      rbacEnabled: false,
      rbacSaving: false,
      savingRoleProfile: false,
      creatingStaffAccount: false,
      creatingFromSavedRole: false,
      availableRoleNames: [],
      departmentPermissionCards: [],
      loadingDepartmentPermissions: false,
      loadingRoleProfiles: false,
      savedRoleProfiles: [],
      includeArchivedRoleProfiles: false,
      editingRoleProfileId: null,
      archivingRoleProfileId: null,
      roleTemplateDescriptions: {
        manager: 'Full control on most modules, limited settings access.',
        staff: 'View + manage assigned modules, no delete/approve.',
        viewer: 'Read-only access to all assigned modules.',
      },
      createAccountForm: {
        first_name: '',
        last_name: '',
        email: '',
        sex: '',
        password: '',
        role_name: '',
        salary: '',
        roles: [],
        department_permissions: {},
      },
      createFromRoleForm: {
        first_name: '',
        last_name: '',
        email: '',
        sex: '',
        phone: '+63',
        salary: '',
        role_profile_id: '',
      },
      checkingCreateFromRoleEmail: false,
      createFromRoleEmailAvailable: false,
      createFromRoleEmailError: '',
      createFromRoleEmailSuggestion: '',
      createFromRoleEmailDebounceTimer: null,
      createFromRoleContactValid: false,
      validEmailProviders: [
        'gmail.com',
        'yahoo.com', 'yahoo.com.ph', 'yahoo.co.uk', 'yahoo.co.in', 'yahoo.ca', 'yahoo.com.au', 'yahoo.fr', 'yahoo.de', 'yahoo.es', 'yahoo.it', 'ymail.com', 'rocketmail.com',
        'outlook.com', 'hotmail.com', 'live.com', 'msn.com', 'outlook.ph', 'hotmail.co.uk', 'live.co.uk',
        'icloud.com', 'me.com', 'mac.com',
        'aol.com', 'aim.com',
        'protonmail.com', 'proton.me', 'pm.me',
        'zoho.com', 'zohomail.com',
        'mail.com', 'email.com', 'usa.com', 'myself.com',
        'gmx.com', 'gmx.net', 'gmx.de',
        'fastmail.com', 'fastmail.fm',
        'tutanota.com', 'tutanota.de', 'tuta.io',
        'yandex.com', 'yandex.ru',
        'inbox.com', 'hushmail.com', 'mailinator.com',
        'edu.ph', 'edu', 'company.com', 'work.com',
      ],
      emailMisspellings: {
        'gmail.comm': 'gmail.com', 'gmail.con': 'gmail.com', 'gmail.co': 'gmail.com', 'gmail.om': 'gmail.com', 'gmail.cm': 'gmail.com',
        'gmai.com': 'gmail.com', 'gmial.com': 'gmail.com', 'gmal.com': 'gmail.com', 'gamil.com': 'gmail.com', 'gnail.com': 'gmail.com',
        'yahoo.comm': 'yahoo.com', 'yahoo.con': 'yahoo.com', 'yahoo.co': 'yahoo.com', 'yaho.com': 'yahoo.com', 'yhaoo.com': 'yahoo.com',
        'outlook.comm': 'outlook.com', 'outlook.con': 'outlook.com', 'outloo.com': 'outlook.com', 'outlok.com': 'outlook.com',
        'hotmail.comm': 'hotmail.com', 'hotmail.con': 'hotmail.com', 'hotmai.com': 'hotmail.com', 'hotmial.com': 'hotmail.com',
        'icloud.comm': 'icloud.com', 'icloud.con': 'icloud.com', 'iclod.com': 'icloud.com',
        'protonmail.comm': 'protonmail.com', 'protonmail.con': 'protonmail.com',
        '.comm': '.com', '.con': '.com', '.cim': '.com', '.vom': '.com', '.xom': '.com', '.ocm': '.com', '.coom': '.com',
      },
      activeTab: 'dashboard',
      ownerHrView: 'employees',
      ownerFinanceView: 'payments-all',
      ownerFrontdeskView: 'applications-all',
      ownerPayrollQueue: [],
      ownerPayrollQueueLoading: false,
      ownerPayrollDecisionBusy: false,
      staffLoading: false,
      staffEmployees: [],
      ownerLeaveRequests: [],
      ownerPayrollRecords: [],
      trainerSessions: [],
      trainerSessionsLoading: false,
      sessionListView: 'week',
      sessionListDate: new Date(),
      scheduleWeekStart: new Date(),
      membershipsLoading: false,
      membershipApplications: [],
      registeredMembers: [],
      paymentsLoading: false,
      membershipPayments: [],
      myPayslipRecords: [],
      myPayslipLoading: false,
      selectedMyPayslipId: null,
      showMyPayslipHistory: false,
      services: [],
      servicesLoading: false,
      servicesSaving: false,
      selectedCombatSport: '',
      serviceDescription: '',
      combatSports: [
        'Aikido',
        'Boxing',
        'Brazilian Jiu-Jitsu',
        'Judo',
        'Karate',
        'Kendo',
        'Kickboxing',
        'Kung Fu',
        'MMA',
        'Muay Thai',
        'Taekwondo',
        'Wrestling',
      ],
      holidays: [],
      holidayLoading: false,
      calendarMonth: new Date(),
      isUnmounted: false,
      holidayForm: {
        name: '',
        date: '',
        type: 'regular',
      },

      // Absence Management
      absenceExplanations: [],
      absenceLoading: false,
      showAbsenceReviewModal: false,
      selectedAbsence: null,
      reviewForm: {
        notes: '',
      },
      reviewSubmitting: false,
      absenceFilter: 'no_explanation', // no_explanation, pending, approved, rejected, all
      absenceMonth: new Date().getMonth(), // 0-11
      absenceYear: new Date().getFullYear(),
      absenceSpecificDate: null, // For specific date filtering
      showDateFilter: false,
      
      // Location pinning
      locationMap: null,
      locationMarker: null,
      locationBoundary: null,
      barangayCenter: null,
      allowedRadius: 1500, // 1.5km radius to cover barangay area
      currentLocation: {
        lat: null,
        lng: null,
      },
      locationSaving: false,
      leafletPromise: null,
    };
  },
  computed: {
    canSubmitCreateFromRole() {
      const firstName = String(this.createFromRoleForm?.first_name || '').trim();
      const lastName = String(this.createFromRoleForm?.last_name || '').trim();
      const email = String(this.createFromRoleForm?.email || '').trim();
      const sex = String(this.createFromRoleForm?.sex || '').trim();
      const roleProfileId = String(this.createFromRoleForm?.role_profile_id || '').trim();
      const phone = String(this.createFromRoleForm?.phone || '');
      const phoneIsValidOrEmpty = !phone || phone === '+63' || this.createFromRoleContactValid;

      return !this.creatingFromSavedRole
        && this.selectableSavedRoleProfiles.length > 0
        && firstName.length > 0
        && lastName.length > 0
        && email.length > 0
        && sex.length > 0
        && roleProfileId.length > 0
        && !this.checkingCreateFromRoleEmail
        && !this.createFromRoleEmailError
        && this.createFromRoleEmailAvailable
        && phoneIsValidOrEmpty;
    },

    activeSectionTitle() {
      const titles = {
        calendar: 'Calendar',
        dashboard: 'Dashboard',
        'owner-hr': 'Employee Management Overview',
        'owner-finance': 'Finance Overview',
        'owner-frontdesk': 'Frontdesk Overview',
        members: 'Members',
        staff: 'Staff',
        schedule: 'Training Schedule',
        'my-payslips': 'My Payslips',
        location: 'Location',
        services: 'Services',
        settings: 'Settings',
      };
      return titles[this.activeTab] || 'Dashboard';
    },
    dssInsights() {
      const insights = [];
      const {
        monthlyRevenue, monthlyRevenueChange,
        totalMembers, totalMembersChange,
        classesThisWeek, classesThisWeekChange,
        activeToday,
      } = this.stats;

      // Revenue insights
      if (monthlyRevenue === 0) {
        insights.push({
          type: 'danger', category: 'Revenue',
          title: 'No Revenue This Month',
          description: 'No membership payments have been recorded yet this month.',
          action: 'Ensure membership fees are configured and payment collection is active. Consider launching an early-bird promotion to encourage sign-ups.',
        });
      } else if (monthlyRevenueChange <= -30) {
        insights.push({
          type: 'danger', category: 'Revenue',
          title: `Revenue Down ${Math.abs(monthlyRevenueChange)}% vs Last Month`,
          description: 'Significant revenue decline detected compared to the previous month.',
          action: 'Launch a re-enrollment campaign, offer discounted multi-month packages, or introduce premium services (personal training, nutrition coaching) to recover income.',
        });
      } else if (monthlyRevenueChange < 0) {
        insights.push({
          type: 'warning', category: 'Revenue',
          title: `Revenue Down ${Math.abs(monthlyRevenueChange)}% vs Last Month`,
          description: 'Revenue has declined slightly from last month.',
          action: 'Consider a limited-time membership discount, referral incentives, or promoting underutilised time slots to boost bookings.',
        });
      } else if (monthlyRevenueChange >= 20) {
        insights.push({
          type: 'success', category: 'Revenue',
          title: `Revenue Up ${monthlyRevenueChange}% — Great Month!`,
          description: 'Revenue is growing strongly compared to last month.',
          action: 'Sustain the momentum with consistent session quality and member satisfaction initiatives. Consider reinvesting in equipment or marketing.',
        });
      }

      // 6-month revenue trend
      if (this.revenueMonthly.length >= 3) {
        const last3 = this.revenueMonthly.slice(-3);
        if (
          last3[0].amount > last3[1].amount &&
          last3[1].amount > last3[2].amount &&
          last3[2].amount < last3[0].amount * 0.7
        ) {
          insights.push({
            type: 'danger', category: 'Revenue Trend',
            title: 'Consistent 3-Month Revenue Decline',
            description: 'Revenue has fallen each of the past three months.',
            action: 'Conduct a member satisfaction survey, review your pricing tiers, and consider introducing new disciplines or seasonal challenges to re-engage the community.',
          });
        }
      }

      // Member insights
      if (totalMembers === 0) {
        insights.push({
          type: 'info', category: 'Members',
          title: 'No Active Members Yet',
          description: 'No approved memberships are on record for your center.',
          action: 'Promote your training center through local events, social media, and invite people to free trial classes to attract your first members.',
        });
      } else if (totalMembersChange <= -15) {
        insights.push({
          type: 'danger', category: 'Members',
          title: `Member Base Shrinking (${Math.abs(totalMembersChange)}% Drop)`,
          description: 'A notable decline in active membership has been detected.',
          action: 'Reach out to lapsed members with re-enrollment offers. Improve retention by adding member perks, loyalty rewards, or milestone recognition.',
        });
      } else if (totalMembersChange < 0) {
        insights.push({
          type: 'warning', category: 'Members',
          title: 'Member Count Declined',
          description: 'Fewer active members compared to last month.',
          action: 'Start a referral programme where existing members earn rewards for bringing in new sign-ups.',
        });
      }

      // Acquisition
      if (totalMembers > 0 && activeToday === 0) {
        insights.push({
          type: 'info', category: 'Acquisition',
          title: 'No New Members Today',
          description: 'No new member sign-ups have been recorded today.',
          action: 'Boost visibility with a social media post, share a member success story, or run a one-day promotion.',
        });
      }

      // Sessions insights
      const ownerScheduledSessions = Number(this.currentWeekTrainerSessions.length || 0);
      const weeklySessions = ownerScheduledSessions > 0 ? ownerScheduledSessions : Number(classesThisWeek || 0);

      if (weeklySessions === 0) {
        insights.push({
          type: 'danger', category: 'Sessions',
          title: 'No Trainer Sessions Scheduled This Week',
          description: 'No trainer classes are scheduled this week.',
          action: 'Coordinate with trainers to publish class schedules for this week.',
        });
      } else if (classesThisWeekChange <= -40) {
        insights.push({
          type: 'warning', category: 'Sessions',
          title: `Session Count Down ${Math.abs(classesThisWeekChange)}% This Week`,
          description: 'Significantly fewer trainer sessions than last week.',
          action: 'Check trainer availability and ensure consistent class schedules. Members value predictable training routines.',
        });
      }

      if (weeklySessions > 0 && totalMembers > 10 && weeklySessions < 3) {
        insights.push({
          type: 'info', category: 'Sessions',
          title: 'Low Session Frequency for Member Base',
          description: `Only ${weeklySessions} session(s) scheduled for ${totalMembers} active members this week.`,
          action: 'Adding diverse class times (early morning, evenings, weekends) significantly improves member retention and satisfaction.',
        });
      }

      // Attendance insights
      const totalAttendance = this.weeklyAttendance.reduce((sum, d) => sum + d.count, 0);
      if (totalMembers > 5 && totalAttendance === 0) {
        insights.push({
          type: 'warning', category: 'Attendance',
          title: 'No Member Check-ins This Week',
          description: 'No trainer attendance has been logged in the past 7 days.',
          action: 'Ensure trainers are using the attendance tracking feature. Trainer presence is key to member trust and quality assurance.',
        });
      }

      // All-clear
      if (insights.length === 0 && totalMembers > 0) {
        insights.push({
          type: 'success', category: 'Overview',
          title: 'All Metrics Looking Good!',
          description: 'Your training center is performing well across all tracked metrics.',
          action: 'Keep up the great work. Consider introducing seasonal challenges or special events to further grow your community.',
        });
      }

      return insights;
    },
    resolvedTrainingCenter() {
      return this.user?.training_center
        || this.user?.belongs_to_training_center
        || this.user?.trainingCenter
        || this.user?.belongsToTrainingCenter
        || null;
    },
    trainingCenterName() {
      return this.resolvedTrainingCenter?.center_name || 'Cavite Training Centers';
    },
    isOwner() {
      return String(this.user?.role || '').toLowerCase() === 'owner';
    },
    showBackButton() {
      if (!this.user) return false;
      return getDesignatedDashboardPath(this.user) !== this.$route.path;
    },
    isManager() {
      const userRole = String(this.user?.role || '').toLowerCase();
      const assignedRoles = this.user?.assigned_roles || [];
      const hasManagerPermissions = this.userPermissionNames.some((name) =>
        name.startsWith('dashboard_reports_')
        || name.startsWith('staff_accounts_')
        || name.startsWith('location_management_')
      );
      return userRole === 'manager' || assignedRoles.includes('manager') || hasManagerPermissions;
    },
    isFrontdesk() {
      const userRole = String(this.user?.role || '').toLowerCase();
      const assignedRoles = this.user?.assigned_roles || [];
      const hasFrontdeskPermissions = this.userPermissionNames.some((name) => name.startsWith('frontdesk_'));
      return userRole === 'frontdesk' || assignedRoles.includes('frontdesk') || hasFrontdeskPermissions;
    },
    isFinance() {
      const userRole = String(this.user?.role || '').toLowerCase();
      const assignedRoles = this.user?.assigned_roles || [];
      const hasFinancePermissions = this.userPermissionNames.some((name) => name.startsWith('finance_'));
      return userRole === 'finance' || assignedRoles.includes('finance') || hasFinancePermissions;
    },
    // 🔥 NEW: Check if user has Employee Management Manager role
    isHRManager() {
      const userRole = String(this.user?.role || '').toLowerCase();
      const assignedRoles = this.user?.assigned_roles || [];
      const hasHrManagerPermissions = this.userPermissionNames.some((name) => name.startsWith('staff_accounts_'));
      return userRole === 'hr_manager' || userRole === 'hr' || userRole === 'hr_staff' || assignedRoles.includes('hr_manager') || assignedRoles.includes('hr') || assignedRoles.includes('hr_staff') || hasHrManagerPermissions;
    },
    // 🔥 NEW: Check if user can access Employee Management (has hr_manager or manager role)
    canAccessHR() {
      const userRole = String(this.user?.role || '').toLowerCase();
      const assignedRoles = this.user?.assigned_roles || [];
      const hasHrPermissions = this.userPermissionNames.some((name) =>
        name.startsWith('employees_')
        || name.startsWith('attendance_')
        || name.startsWith('leave_management_')
        || name.startsWith('payroll_')
        || name.startsWith('training_sessions_')
      );
      return userRole === 'owner'
        || userRole === 'hr_manager'
        || userRole === 'hr'
        || userRole === 'hr_staff'
        || userRole === 'manager'
        || assignedRoles.includes('hr_manager')
        || assignedRoles.includes('hr')
        || assignedRoles.includes('hr_staff')
        || assignedRoles.includes('manager')
        || hasHrPermissions;
    },
    // 🔥 NEW: Check if user can access Finance (has finance role)
    canAccessFinance() {
      const userRole = String(this.user?.role || '').toLowerCase();
      const assignedRoles = this.user?.assigned_roles || [];
      const hasFinancePermissions = this.userPermissionNames.some((name) => name.startsWith('finance_'));
      return userRole === 'owner'
        || userRole === 'manager'
        || userRole === 'finance'
        || assignedRoles.includes('finance')
        || assignedRoles.includes('manager')
        || hasFinancePermissions;
    },
    // 🔥 NEW: Check if user can access Frontdesk department (has frontdesk role)
    canAccessFrontdesk() {
      const userRole = String(this.user?.role || '').toLowerCase();
      const assignedRoles = this.user?.assigned_roles || [];
      return userRole === 'owner'
        || userRole === 'manager'
        || userRole === 'frontdesk'
        || assignedRoles.includes('frontdesk')
        || assignedRoles.includes('manager');
    },
    canAccessTrainingCenter() {
      const userRole = String(this.user?.role || '').toLowerCase();
      const assignedRoles = this.user?.assigned_roles || [];
      const hasTrainingCenterPermissions = this.userPermissionNames.some((name) =>
        name.startsWith('dashboard_reports_')
        || name.startsWith('location_management_')
        || name.startsWith('staff_accounts_')
      );

      return userRole === 'owner'
        || userRole === 'manager'
        || assignedRoles.includes('manager')
        || hasTrainingCenterPermissions;
    },
    canAccessLocationManagement() {
      const userRole = String(this.user?.role || '').toLowerCase();
      const assignedRoles = this.user?.assigned_roles || [];
      const hasLocationPermissions = this.userPermissionNames.some((name) => name.startsWith('location_management_'));

      return userRole === 'owner'
        || userRole === 'manager'
        || assignedRoles.includes('manager')
        || hasLocationPermissions;
    },
    canCreateAccountsFromSavedRoles() {
      const userRole = String(this.user?.role || '').toLowerCase();
      return this.isOwner
        || this.isManager
        || this.isHRManager
        || userRole === 'hr'
        || userRole === 'hr_staff'
        || this.userPermissionNames.some((name) => name.startsWith('staff_accounts_'));
    },
    userPermissionNames() {
      if (Array.isArray(this.user?.permission_names)) {
        return this.user.permission_names.map((name) => String(name || '').toLowerCase());
      }

      if (Array.isArray(this.user?.permissions)) {
        return this.user.permissions
          .map((permission) => {
            if (typeof permission === 'string') return permission;
            return permission?.name || '';
          })
          .map((name) => String(name || '').toLowerCase())
          .filter(Boolean);
      }

      return [];
    },
    accessibleDashboards() {
      return getRolePortalDashboards(this.user)
        .slice()
        .sort((a, b) => String(a?.name || '').localeCompare(String(b?.name || '')));
    },
    groupedDepartmentPermissionCards() {
      const fallbackLabels = {
        training_center: 'Training Center',
        human_resources: 'Employee Management',
        finance_department: 'Finance Department',
      };

      const orderedKeys = ['training_center', 'human_resources', 'finance_department'];
      const buckets = new Map();

      (this.departmentPermissionCards || []).forEach((module) => {
        const key = module.location_key || 'training_center';
        const label = fallbackLabels[key] || module.location_label || 'Training Center';

        if (!buckets.has(key)) {
          buckets.set(key, { key, label, modules: [] });
        }

        buckets.get(key).modules.push(module);
      });

      return Array.from(buckets.values())
        .sort((a, b) => {
          const ai = orderedKeys.indexOf(a.key);
          const bi = orderedKeys.indexOf(b.key);
          if (ai === -1 && bi === -1) return a.label.localeCompare(b.label);
          if (ai === -1) return 1;
          if (bi === -1) return -1;
          return ai - bi;
        })
        .filter((group) => group.modules.length > 0);
    },
    roleOptionGroups() {
      const available = this.getAllowedRoleNames();
      const groupedRoles = [
        { key: 'human_resources', label: 'Employee Management', roles: ['hr_manager', 'hr_staff'] },
        { key: 'operations', label: 'Operations', roles: ['manager', 'employee'] },
        { key: 'finance', label: 'Finance', roles: ['finance'] },
        { key: 'frontdesk', label: 'Frontdesk', roles: ['frontdesk'] },
      ];

      return groupedRoles
        .map((group) => ({
          key: group.key,
          label: group.label,
          options: group.roles
            .filter((role) => available.includes(role))
            .map((role) => ({
              value: role,
              label: this.getRoleInputLabel(role),
            })),
        }))
        .filter((group) => group.options.length > 0);
    },
    selectedDepartmentAccessCount() {
      return Object.values(this.createAccountForm.department_permissions || {})
        .filter((actions) => Boolean(actions?.view || actions?.manage || actions?.approve_reject))
        .length;
    },
    selectableSavedRoleProfiles() {
      return (this.savedRoleProfiles || []).filter((roleProfile) => !roleProfile.is_archived);
    },
    userName() {
      const composedName = [
        this.user?.first_name,
        this.user?.middle_name,
        this.user?.last_name,
      ].filter(Boolean).join(' ').trim();

      return this.user?.name
        || this.user?.full_name
        || composedName
        || this.user?.email
        || 'User';
    },
    currentUserRoleLabel() {
      const normalizedPrimaryRole = normalizeRole(this.user);
      if (normalizedPrimaryRole) {
        return this.formatRoleLabel(normalizedPrimaryRole);
      }

      const assignedRoles = Array.isArray(this.user?.assigned_roles)
        ? this.user.assigned_roles
        : [];
      const fallbackRole = assignedRoles.find((role) => Boolean(role));

      return fallbackRole ? this.formatRoleLabel(fallbackRole) : 'User';
    },
    currentPortalLabel() {
      return `${this.currentUserRoleLabel} Portal`;
    },
    settingsUserRole() {
      return normalizeRole(this.user) || String(this.user?.role || '').toLowerCase() || 'employee';
    },
    userInitial() {
      return this.userName?.charAt(0)?.toUpperCase() || 'U';
    },
    trainerSavedClasses() {
      const weekStart = this.getWeekStart(this.scheduleWeekStart);
      const weekEnd = new Date(weekStart);
      weekEnd.setDate(weekStart.getDate() + 6);
      weekEnd.setHours(23, 59, 59, 999);
      return (this.trainerSessions || []).filter((session) => {
        if (!session?.start_at) return false;
        const date = new Date(session.start_at);
        if (Number.isNaN(date.getTime())) return false;
        return date >= weekStart && date <= weekEnd;
      });
    },
    currentWeekTrainerSessions() {
      const weekStart = this.getWeekStart(new Date());
      const weekEnd = new Date(weekStart);
      weekEnd.setDate(weekStart.getDate() + 6);
      weekEnd.setHours(23, 59, 59, 999);

      return (this.trainerSessions || []).filter((session) => {
        if (!session?.start_at) return false;
        const date = new Date(session.start_at);
        if (Number.isNaN(date.getTime())) return false;
        return date >= weekStart && date <= weekEnd;
      });
    },
    trainerSessionsList() {
      if (!this.sessionListDate) return [];
      const base = new Date(this.sessionListDate);
      if (Number.isNaN(base.getTime())) return [];

      if (this.sessionListView === 'day') {
        const dayKey = this.toDateKey(base);
        return (this.trainerSessions || []).filter((session) => this.toDateKey(session.start_at) === dayKey);
      }

      if (this.sessionListView === 'month') {
        const year = base.getFullYear();
        const month = base.getMonth();
        return (this.trainerSessions || []).filter((session) => {
          if (!session?.start_at) return false;
          const date = new Date(session.start_at);
          if (Number.isNaN(date.getTime())) return false;
          return date.getFullYear() === year && date.getMonth() === month;
        });
      }

      const weekStart = this.getWeekStart(base);
      const weekEnd = new Date(weekStart);
      weekEnd.setDate(weekStart.getDate() + 6);
      weekEnd.setHours(23, 59, 59, 999);
      return (this.trainerSessions || []).filter((session) => {
        if (!session?.start_at) return false;
        const date = new Date(session.start_at);
        if (Number.isNaN(date.getTime())) return false;
        return date >= weekStart && date <= weekEnd;
      });
    },
    sessionListLabel() {
      if (!this.sessionListDate) return '—';
      const base = new Date(this.sessionListDate);
      if (Number.isNaN(base.getTime())) return '—';

      if (this.sessionListView === 'day') {
        return this.formatDate(base);
      }

      if (this.sessionListView === 'month') {
        return base.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
      }

      const start = this.getWeekStart(base);
      const end = new Date(start);
      end.setDate(start.getDate() + 6);
      return `${this.formatDate(start)} - ${this.formatDate(end)}`;
    },
    scheduleWeekLabel() {
      const start = this.getWeekStart(this.scheduleWeekStart);
      const end = new Date(start);
      end.setDate(start.getDate() + 6);
      return `${this.formatDate(start)} - ${this.formatDate(end)}`;
    },
    scheduleDays() {
      const start = this.getWeekStart(this.scheduleWeekStart);
      const days = [];
      for (let i = 0; i < 7; i += 1) {
        const date = new Date(start);
        date.setDate(start.getDate() + i);
        days.push({
          dateKey: this.toDateKey(date),
          label: date.toLocaleDateString('en-US', { weekday: 'long' }),
        });
      }
      return days;
    },
    scheduleTimeSlots() {
      const baseSlots = [];
      for (let hour = 6; hour <= 20; hour += 2) baseSlots.push(hour);
      const weekStart = this.getWeekStart(this.scheduleWeekStart);
      const weekEnd = new Date(weekStart);
      weekEnd.setDate(weekStart.getDate() + 6);
      const weekKeys = new Set(this.scheduleDays.map((d) => d.dateKey));
      const sessionHours = (this.trainerSavedClasses || [])
        .filter((session) => weekKeys.has(this.toDateKey(session.start_at)))
        .map((session) => this.getSessionStartHour(session))
        .filter((hour) => hour !== null);
      const slots = Array.from(new Set([...baseSlots, ...sessionHours]));
      slots.sort((a, b) => a - b);
      return slots;
    },
    totalClassesThisWeek() {
      const weekKeys = new Set(this.scheduleDays.map((d) => d.dateKey));
      return (this.trainerSavedClasses || []).filter((session) => weekKeys.has(this.toDateKey(session.start_at))).length;
    },
    totalStudentSlotsThisWeek() {
      const weekKeys = new Set(this.scheduleDays.map((d) => d.dateKey));
      return (this.trainerSavedClasses || [])
        .filter((session) => weekKeys.has(this.toDateKey(session.start_at)))
        .reduce((sum, session) => sum + (Number(session.max_capacity) || 0), 0);
    },
    activeTrainersThisWeek() {
      const weekKeys = new Set(this.scheduleDays.map((d) => d.dateKey));
      const keys = new Set();
      (this.trainerSavedClasses || [])
        .filter((session) => weekKeys.has(this.toDateKey(session.start_at)))
        .forEach((session) => {
          const key = this.getTrainerKey(session);
          if (key) keys.add(key);
        });
      return keys.size;
    },
    calendarLabel() {
      return this.calendarMonth.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    },
    holidayMap() {
      const map = {};
      (this.holidays || []).forEach((holiday) => {
        if (holiday?.date) {
          map[holiday.date] = holiday;
        }
      });
      return map;
    },
    calendarCells() {
      const base = new Date(this.calendarMonth.getFullYear(), this.calendarMonth.getMonth(), 1);
      const year = base.getFullYear();
      const month = base.getMonth();
      const startDay = base.getDay();
      const totalDays = new Date(year, month + 1, 0).getDate();
      const cells = [];

      for (let i = 0; i < startDay; i += 1) {
        const date = new Date(year, month, i - startDay + 1);
        const dateKey = this.formatDateKey(date);
        cells.push({
          key: `prev-${dateKey}`,
          day: date.getDate(),
          inMonth: false,
          isToday: dateKey === this.formatDateKey(new Date()),
          holiday: this.holidayMap[dateKey] || null,
        });
      }

      for (let day = 1; day <= totalDays; day += 1) {
        const date = new Date(year, month, day);
        const dateKey = this.formatDateKey(date);
        cells.push({
          key: dateKey,
          day,
          inMonth: true,
          isToday: dateKey === this.formatDateKey(new Date()),
          holiday: this.holidayMap[dateKey] || null,
        });
      }

      while (cells.length % 7 !== 0) {
        const date = new Date(year, month, totalDays + (cells.length - startDay - totalDays) + 1);
        const dateKey = this.formatDateKey(date);
        cells.push({
          key: `next-${dateKey}`,
          day: date.getDate(),
          inMonth: false,
          isToday: dateKey === this.formatDateKey(new Date()),
          holiday: this.holidayMap[dateKey] || null,
        });
      }

      return cells;
    },
    monthHolidays() {
      const year = this.calendarMonth.getFullYear();
      const month = this.calendarMonth.getMonth();
      return (this.holidays || []).filter((holiday) => {
        if (!holiday?.date) return false;
        const date = new Date(`${holiday.date}T00:00:00`);
        return date.getFullYear() === year && date.getMonth() === month;
      });
    },
    selectedMyPayslipRecord() {
      if (!this.myPayslipRecords.length) return null;
      if (this.selectedMyPayslipId) {
        const matched = this.myPayslipRecords.find((item) => item.id === this.selectedMyPayslipId);
        if (matched) return matched;
      }
      return this.myPayslipRecords[0];
    },
    latestMyPayslipRecord() {
      return this.selectedMyPayslipRecord;
    },
    historicalMyPayslipRecords() {
      if (this.myPayslipRecords.length <= 1) return [];
      const currentId = this.selectedMyPayslipRecord?.id;
      return this.myPayslipRecords.filter((item) => item.id !== currentId);
    },
    ownerPendingPayrollRows() {
      return (this.ownerPayrollQueue || []).filter((row) => String(row?.status || '').toLowerCase() === 'finance_approved');
    },
    ownerCashRemittedPayments() {
      return (this.membershipPayments || []).filter((payment) => {
        const channel = String(payment?.channel || '').toLowerCase();
        const status = String(payment?.status || '').toLowerCase();
        const hasFrontdeskRemitRecord = Boolean(payment?.frontdesk_remitted_at || payment?.frontdesk_remitted_by);

        if (channel !== 'cash') return false;
        if (hasFrontdeskRemitRecord) return true;

        return status === 'remitted_to_finance' || status === 'received_by_finance';
      });
    },
    ownerFinanceFilteredPayments() {
      if (this.ownerFinanceView === 'payments-pending') {
        return this.ownerCashRemittedPayments;
      }

      return this.membershipPayments || [];
    },
    ownerFinancePaidPayments() {
      const paidStatuses = new Set([
        'received_by_frontdesk',
        'remitted_to_finance',
        'received_by_finance',
        'paid',
        'approved',
        'completed',
        'succeeded',
      ]);

      return (this.membershipPayments || []).filter((payment) => paidStatuses.has(String(payment?.status || '').toLowerCase()));
    },
    ownerFinancePendingPayments() {
      const pendingStatuses = new Set([
        'awaiting_frontdesk_payment',
        'pending',
        'pending_payment',
        'processing',
      ]);

      return (this.membershipPayments || []).filter((payment) => pendingStatuses.has(String(payment?.status || '').toLowerCase()));
    },
    ownerFinanceRejectedPayments() {
      const rejectedStatuses = new Set(['rejected', 'failed', 'cancelled']);
      return (this.membershipPayments || []).filter((payment) => rejectedStatuses.has(String(payment?.status || '').toLowerCase()));
    },
    ownerFinanceCollectedRevenue() {
      return this.ownerFinancePaidPayments.reduce((sum, payment) => sum + this.ownerFinancePaymentAmount(payment), 0);
    },
    ownerFinancePendingExposure() {
      return this.ownerFinancePendingPayments.reduce((sum, payment) => sum + this.ownerFinancePaymentAmount(payment), 0);
    },
    ownerFinanceCollectionRate() {
      const total = Number((this.membershipPayments || []).length || 0);
      if (!total) return 0;
      return Math.round((this.ownerFinancePaidPayments.length / total) * 100);
    },
    ownerFinanceRevenueByPlan() {
      const bucket = {};

      this.ownerFinancePaidPayments.forEach((payment) => {
        const label = this.ownerFinanceResolvePlanLabel(payment);
        if (!bucket[label]) {
          bucket[label] = { label, amount: 0, count: 0 };
        }
        bucket[label].amount += this.ownerFinancePaymentAmount(payment);
        bucket[label].count += 1;
      });

      const total = this.ownerFinanceCollectedRevenue;
      return Object.values(bucket)
        .sort((a, b) => b.amount - a.amount)
        .map((row) => ({
          ...row,
          sharePct: total > 0 ? Math.round((row.amount / total) * 100) : 0,
        }));
    },
    ownerFinanceTopPlan() {
      return this.ownerFinanceRevenueByPlan[0] || null;
    },
    ownerFinanceTrendWithForecast() {
      const now = new Date();
      const monthly = [];
      const monthIndexByKey = {};

      for (let i = 5; i >= 0; i -= 1) {
        const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
        const key = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
        monthIndexByKey[key] = monthly.length;
        monthly.push({
          key,
          label: d.toLocaleDateString('en-US', { month: 'short', year: 'numeric' }),
          amount: 0,
        });
      }

      this.ownerFinancePaidPayments.forEach((payment) => {
        const date = this.ownerFinancePaymentDate(payment);
        if (!date) return;

        const key = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;
        const index = monthIndexByKey[key];
        if (index === undefined) return;
        monthly[index].amount += this.ownerFinancePaymentAmount(payment);
      });

      const recent = monthly.slice(-3).map((item) => item.amount);
      const avgRecent = recent.length ? recent.reduce((sum, value) => sum + value, 0) / recent.length : 0;
      const lastMonth = monthly[monthly.length - 1]?.amount || 0;
      const forecast = Math.max(0, Math.round((avgRecent * 0.6) + (lastMonth * 0.4)));

      const forecastMonth = new Date(now.getFullYear(), now.getMonth() + 1, 1);
      monthly.push({
        key: `${forecastMonth.getFullYear()}-${String(forecastMonth.getMonth() + 1).padStart(2, '0')}`,
        label: forecastMonth.toLocaleDateString('en-US', { month: 'short', year: 'numeric' }),
        amount: forecast,
        isForecast: true,
      });

      return monthly;
    },
    ownerFinanceForecastValue() {
      const trend = this.ownerFinanceTrendWithForecast;
      return trend[trend.length - 1]?.amount || 0;
    },
    ownerFinanceForecastMonthLabel() {
      const trend = this.ownerFinanceTrendWithForecast;
      return trend[trend.length - 1]?.label || 'next month';
    },
    ownerFinanceGrowthRate() {
      const trend = this.ownerFinanceTrendWithForecast.filter((item) => !item.isForecast);
      if (trend.length < 2) return 0;

      const previous = Number(trend[trend.length - 2]?.amount || 0);
      const current = Number(trend[trend.length - 1]?.amount || 0);
      if (previous <= 0) return current > 0 ? 100 : 0;
      return Math.round(((current - previous) / previous) * 100);
    },
    ownerFinanceDssInsights() {
      const insights = [];
      const topPlan = this.ownerFinanceTopPlan;
      const growth = this.ownerFinanceGrowthRate;
      const pendingExposure = this.ownerFinancePendingExposure;
      const forecast = this.ownerFinanceForecastValue;

      if (!this.membershipPayments.length) {
        return [{
          type: 'warning',
          title: 'No Finance Data Yet',
          description: 'No payment records were found for forecasting analysis.',
          action: 'Start collecting payment records and revisit this dashboard after new transactions.',
        }];
      }

      if (topPlan) {
        insights.push({
          type: topPlan.sharePct >= 60 ? 'warning' : 'success',
          title: `Top Plan: ${topPlan.label} (${topPlan.sharePct}% share)`,
          description: `${topPlan.label} currently generates the highest income at ${this.formatCurrency(topPlan.amount)}.`,
          action: topPlan.sharePct >= 60
            ? 'Revenue is concentrated in one plan. Consider upselling secondary plans to reduce concentration risk.'
            : 'Maintain this plan positioning and replicate its value proposition across other offerings.',
        });
      }

      insights.push({
        type: growth < 0 ? 'danger' : growth >= 15 ? 'success' : 'info',
        title: `Revenue Momentum: ${growth >= 0 ? '+' : ''}${growth}%`,
        description: 'This compares the latest month against the previous month using confirmed payments.',
        action: growth < 0
          ? 'Run retention and renewal campaigns this week to protect next month collections.'
          : 'Keep acquisition channels active and monitor if this growth remains stable next cycle.',
      });

      if (pendingExposure > 0) {
        insights.push({
          type: this.ownerFinanceCollectionRate < 65 ? 'warning' : 'info',
          title: `Pending Collection Exposure: ${this.formatCurrency(pendingExposure)}`,
          description: `${this.ownerFinancePendingPayments.length} payment record(s) are still pending confirmation.`,
          action: 'Coordinate with frontdesk and finance to close pending records quickly and improve cashflow accuracy.',
        });
      }

      insights.push({
        type: 'info',
        title: `Forecasted ${this.ownerFinanceForecastMonthLabel}: ${this.formatCurrency(forecast)}`,
        description: 'Forecast uses a weighted blend of recent 3-month average and the latest actual month.',
        action: 'Use this forecast to set hiring, inventory, and marketing budgets for the upcoming month.',
      });

      return insights.slice(0, 4);
    },
  },
  watch: {
    activeTab(newTab) {
      if (this.isMobileViewport()) {
        this.sidebarOpen = false;
      }

      if (newTab === 'location') {
        this.$nextTick(() => {
          this.initLocationMap();
        });
      }

      if (newTab === 'dashboard') {
        this.scheduleChartRender();
      }

      if (newTab === 'owner-finance' && this.isOwner) {
        this.scheduleOwnerFinanceChartRender();
      }

      if (newTab !== 'dashboard') {
        this.cancelScheduledChartRender();
      }

      if (newTab !== 'owner-finance') {
        this.cancelOwnerFinanceChartRender();
        this.destroyOwnerFinanceCharts();
      }
    },
    membershipPayments: {
      deep: true,
      handler() {
        if (this.activeTab === 'owner-finance' && this.isOwner) {
          this.scheduleOwnerFinanceChartRender();
        }
      },
    },
    includeArchivedRoleProfiles() {
      if (this.activeTab === 'staff' && this.canCreateAccountsFromSavedRoles) {
        this.loadSavedRoleProfiles();
      }
    },
    selectedCombatSport(newSport) {
      // Auto-populate description based on selected sport
      if (newSport) {
        this.serviceDescription = this.getDescriptionForSport(newSport);
      } else {
        this.serviceDescription = '';
      }
    },
  },
  async mounted() {
    this.isUnmounted = false;
    this.updateDateTime();
    setInterval(() => this.updateDateTime(), 1000);
    try {
      const res = await api.get('/user');
      this.user = res.data;
      const rbacMode = this.resolvedTrainingCenter?.rbac_mode || 'owner_only';
      this.rbacMode = rbacMode;
      this.rbacEnabled = rbacMode !== 'owner_only';
      if (rbacMode !== 'owner_only') {
        this.lastDelegatedMode = rbacMode;
      }
      if (this.canAccessTrainingCenter) {
        this.activeTab = 'dashboard';
      }
      if (this.isFrontdesk || this.isFinance) {
        this.activeTab = 'members';
      }

      // Role-gated loading to avoid 403 flood when users switch departments dynamically.
      if (this.canAccessHR) {
        this.fetchStaff();
      }
      if (this.isOwner) {
        await this.loadDepartmentPermissionMatrix();
        await this.loadSavedRoleProfiles();
      } else if (this.canCreateAccountsFromSavedRoles) {
        await this.loadSavedRoleProfiles();
      }
      this.loadTrainerSessions();
      this.fetchHolidays(this.calendarMonth.getFullYear());
      this.loadNotifications();
      this.loadUnreadCount();
      this.loadDashboardStats();
      if (this.isOwner || this.isManager) {
        this.loadAbsenceExplanations();
      }
      if (this.activeTab === 'members') {
        if (this.isOwner || this.isManager) {
          this.loadRegisteredMembers();
        } else {
          this.loadMembershipApplications();
        }
        if (this.canAccessFinance) {
          this.loadMembershipPayments();
        }
      }
    } catch (error) {
      console.error(error);
      this.$router.push('/login');
    }
  },
  beforeUnmount() {
    this.isUnmounted = true;
    this.cancelScheduledChartRender();
    this.cancelOwnerFinanceChartRender();
    this.destroyCharts();
    this.destroyOwnerFinanceCharts();
  },
  methods: {
        isMobileViewport() {
          return typeof window !== 'undefined' && window.innerWidth < 1024;
        },
        ownerFinancePaymentAmount(payment) {
          const amount = Number(payment?.amount || payment?.application?.membership_fee?.price || 0);
          return Number.isFinite(amount) ? amount : 0;
        },
        ownerFinanceResolvePlanLabel(payment) {
          return payment?.application?.membership_fee?.membership_type
            || payment?.application?.membership_fee?.name
            || payment?.application?.membership_type
            || 'Uncategorized Plan';
        },
        ownerFinancePaymentDate(payment) {
          const candidates = [
            payment?.received_at,
            payment?.updated_at,
            payment?.created_at,
            payment?.application?.submitted_at,
            payment?.application?.created_at,
          ];

          for (const value of candidates) {
            if (!value) continue;
            const date = new Date(value);
            if (!Number.isNaN(date.getTime())) return date;
          }

          return null;
        },
        cancelOwnerFinanceChartRender() {
          if (this.ownerFinanceChartRenderFrameId !== null) {
            cancelAnimationFrame(this.ownerFinanceChartRenderFrameId);
            this.ownerFinanceChartRenderFrameId = null;
          }
        },
        scheduleOwnerFinanceChartRender() {
          if (this.isUnmounted || this.activeTab !== 'owner-finance') return;
          this.cancelOwnerFinanceChartRender();
          this.$nextTick(() => {
            this.ownerFinanceChartRenderFrameId = requestAnimationFrame(() => {
              this.ownerFinanceChartRenderFrameId = null;
              this.renderOwnerFinanceCharts();
            });
          });
        },
        destroyOwnerFinanceCharts() {
          const charts = [this.ownerFinanceChartRevenue, this.ownerFinanceChartPlan, this.ownerFinanceChartStatus];
          charts.forEach((chart) => {
            if (!chart) return;
            try {
              chart.stop();
              chart.destroy();
            } catch (e) {
              // Ignore stale chart teardown errors on quick tab switches.
            }
          });

          this.ownerFinanceChartRevenue = null;
          this.ownerFinanceChartPlan = null;
          this.ownerFinanceChartStatus = null;
        },
        renderOwnerFinanceCharts() {
          if (this.isUnmounted || this.activeTab !== 'owner-finance') return;

          const revenueCanvas = this.$refs.ownerFinanceRevenueChart;
          const planCanvas = this.$refs.ownerFinancePlanChart;
          const statusCanvas = this.$refs.ownerFinanceStatusChart;
          if (!revenueCanvas || !planCanvas || !statusCanvas) return;

          this.destroyOwnerFinanceCharts();

          const trend = this.ownerFinanceTrendWithForecast;
          const revenueActual = trend.map((item) => (item.isForecast ? null : item.amount));
          const revenueForecast = trend.map((item) => (item.isForecast ? item.amount : null));
          const trendLabels = trend.map((item) => item.label);

          const revenueCtx = revenueCanvas.getContext('2d');
          if (revenueCtx) {
            this.ownerFinanceChartRevenue = new Chart(revenueCtx, {
              type: 'line',
              data: {
                labels: trendLabels,
                datasets: [
                  {
                    label: 'Actual Revenue',
                    data: revenueActual,
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239,68,68,0.08)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                  },
                  {
                    label: 'Forecast',
                    data: revenueForecast,
                    borderColor: '#f59e0b',
                    backgroundColor: 'rgba(245,158,11,0.12)',
                    borderDash: [6, 6],
                    fill: false,
                    tension: 0.35,
                    pointRadius: 5,
                  },
                ],
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                scales: {
                  y: {
                    beginAtZero: true,
                    ticks: {
                      callback: (value) => `₱${Number(value).toLocaleString('en-PH', { maximumFractionDigits: 0 })}`,
                    },
                  },
                },
              },
            });
          }

          const topPlans = this.ownerFinanceRevenueByPlan.slice(0, 6);
          const planCtx = planCanvas.getContext('2d');
          if (planCtx) {
            this.ownerFinanceChartPlan = new Chart(planCtx, {
              type: 'bar',
              data: {
                labels: topPlans.length ? topPlans.map((row) => row.label) : ['No data'],
                datasets: [{
                  label: 'Income',
                  data: topPlans.length ? topPlans.map((row) => row.amount) : [0],
                  backgroundColor: ['#ef4444', '#f97316', '#eab308', '#22c55e', '#3b82f6', '#8b5cf6'],
                  borderRadius: 8,
                }],
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                plugins: {
                  legend: { display: false },
                },
                scales: {
                  x: {
                    ticks: { maxRotation: 0, autoSkip: true },
                  },
                  y: {
                    beginAtZero: true,
                    ticks: {
                      callback: (value) => `₱${Number(value).toLocaleString('en-PH', { maximumFractionDigits: 0 })}`,
                    },
                  },
                },
              },
            });
          }

          const statusCtx = statusCanvas.getContext('2d');
          if (statusCtx) {
            this.ownerFinanceChartStatus = new Chart(statusCtx, {
              type: 'doughnut',
              data: {
                labels: ['Collected', 'Pending', 'Rejected'],
                datasets: [{
                  data: [
                    this.ownerFinancePaidPayments.length,
                    this.ownerFinancePendingPayments.length,
                    this.ownerFinanceRejectedPayments.length,
                  ],
                  backgroundColor: ['#22c55e', '#f59e0b', '#ef4444'],
                  borderWidth: 0,
                }],
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                plugins: {
                  legend: {
                    position: 'bottom',
                  },
                },
              },
            });
          }
        },
        cancelScheduledChartRender() {
          if (this.chartRenderFrameId !== null) {
            cancelAnimationFrame(this.chartRenderFrameId);
            this.chartRenderFrameId = null;
          }
        },
        scheduleChartRender() {
          if (this.isUnmounted || this.activeTab !== 'dashboard') return;
          this.cancelScheduledChartRender();
          this.$nextTick(() => {
            this.chartRenderFrameId = requestAnimationFrame(() => {
              this.chartRenderFrameId = null;
              this.renderCharts();
            });
          });
        },
        updateDateTime() {
          const now = new Date();
          this.currentDateTime = now.toLocaleString('en-US', {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
          });
        },
        destroyCharts() {
          const charts = [this.chartAttendance, this.chartDiscipline, this.chartRevenue];
          charts.forEach((chart) => {
            if (!chart) return;
            try {
              chart.stop();
              chart.destroy();
            } catch (e) {
              // Ignore stale chart teardown errors during fast tab switches.
            }
          });
          this.chartAttendance = null;
          this.chartDiscipline = null;
          this.chartRevenue = null;
        },

        renderCharts() {
          if (this.isUnmounted || this.activeTab !== 'dashboard') return;

          const attendanceCanvas = this.$refs.attendanceChart;
          const disciplineCanvas = this.$refs.disciplineChart;
          const revenueCanvas = this.$refs.revenueChart;
          if (!attendanceCanvas || !disciplineCanvas || !revenueCanvas) return;

          this.destroyCharts();

          // Bar chart — Weekly Attendance
          const attendanceCtx = attendanceCanvas?.getContext?.('2d');
          if (attendanceCtx) {
            const labels = this.weeklyAttendance.map(d => d.day);
            const counts = this.weeklyAttendance.map(d => d.count);
            this.chartAttendance = new Chart(attendanceCtx, {
              type: 'bar',
              data: {
                labels,
                datasets: [{
                  label: 'Member Check-ins',
                  data: counts,
                  backgroundColor: 'rgba(239,68,68,0.5)',
                  borderColor: 'rgba(239,68,68,0.9)',
                  borderWidth: 2,
                  borderRadius: 6,
                }],
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                plugins: { legend: { display: false } },
                scales: {
                  x: {
                    grid: { color: 'rgba(255,255,255,0.06)' },
                    ticks: { color: '#94a3b8', font: { size: 12 } },
                  },
                  y: {
                    grid: { color: 'rgba(255,255,255,0.06)' },
                    ticks: { color: '#94a3b8', stepSize: 1 },
                    beginAtZero: true,
                  },
                },
              },
            });
          }

          // Doughnut chart — Members by Fee Tier
          const disciplineCtx = disciplineCanvas?.getContext?.('2d');
          if (disciplineCtx) {
            const hasFeeData = this.membersByFee.length > 0 && this.membersByFee.some(d => d.count > 0);
            this.chartDiscipline = new Chart(disciplineCtx, {
              type: 'doughnut',
              data: {
                labels: hasFeeData ? this.membersByFee.map(d => d.label) : ['No tier data'],
                datasets: [{
                  data: hasFeeData ? this.membersByFee.map(d => d.count) : [1],
                  backgroundColor: hasFeeData
                    ? ['#ef4444','#f97316','#eab308','#22c55e','#3b82f6','#8b5cf6','#ec4899']
                    : ['rgba(255,255,255,0.08)'],
                  borderColor: 'rgba(15,23,42,0.8)',
                  borderWidth: 2,
                }],
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                plugins: {
                  legend: {
                    position: 'right',
                    labels: { color: '#94a3b8', boxWidth: 12, font: { size: 11 } },
                  },
                },
              },
            });
          }

          // Line chart — Monthly Revenue Trend
          const revenueCtx = revenueCanvas?.getContext?.('2d');
          if (revenueCtx) {
            const labels = this.revenueMonthly.map(d => d.month);
            const amounts = this.revenueMonthly.map(d => d.amount);
            this.chartRevenue = new Chart(revenueCtx, {
              type: 'line',
              data: {
                labels,
                datasets: [{
                  label: 'Revenue (₱)',
                  data: amounts,
                  borderColor: '#ef4444',
                  backgroundColor: 'rgba(239,68,68,0.08)',
                  fill: true,
                  tension: 0.4,
                  pointBackgroundColor: '#ef4444',
                  pointBorderColor: '#fff',
                  pointRadius: 5,
                  pointHoverRadius: 7,
                }],
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false,
                plugins: { legend: { display: false } },
                scales: {
                  x: {
                    grid: { color: 'rgba(255,255,255,0.06)' },
                    ticks: { color: '#94a3b8', font: { size: 12 } },
                  },
                  y: {
                    grid: { color: 'rgba(255,255,255,0.06)' },
                    ticks: {
                      color: '#94a3b8',
                      callback: (v) => '₱' + Number(v).toLocaleString('en-PH', { maximumFractionDigits: 0 }),
                    },
                    beginAtZero: true,
                  },
                },
              },
            });
          }
        },

        // Notification methods
        async loadNotifications() {
          this.notificationsLoading = true;
          try {
            const res = await api.get('/notifications', { params: { limit: 10 } });
            this.notifications = res.data || [];
          } catch (error) {
            console.error('Failed to load notifications:', error);
            this.notifications = [];
          } finally {
            this.notificationsLoading = false;
          }
        },
        
        async loadUnreadCount() {
          try {
            const res = await api.get('/notifications/unread-count');
            this.unreadCount = res.data?.count || 0;
          } catch (error) {
            console.error('Failed to load unread count:', error);
          }
        },
        
        async toggleNotificationDropdown() {
          this.showNotificationDropdown = !this.showNotificationDropdown;
          
          // Refresh notifications when opening dropdown
          if (this.showNotificationDropdown) {
            await this.loadNotifications();
            await this.loadUnreadCount();
          }
        },
        
        async handleNotificationClick(notification) {
          try {
            if (!notification.is_read) {
              await api.post(`/notifications/${notification.id}/mark-read`);
              notification.is_read = true;
              this.unreadCount = Math.max(0, this.unreadCount - 1);
            }
            
            // Handle different notification types
            if (notification.type === 'announcement' && notification.data?.announcement_id) {
              // You can add navigation or modal display logic here
              this.showNotificationDropdown = false;
            } else if (notification.type === 'absence_marked') {
              // Employee was marked absent - redirect to show pending absences
              this.showNotificationDropdown = false;
              // Employee dashboards will show the modal automatically
            } else if (notification.type === 'absence_explanation' && (this.isOwner || this.isManager)) {
              // New absence explanation submitted - load and show staff tab
              this.showNotificationDropdown = false;
              this.activeTab = 'staff';
              await this.loadAbsenceExplanations();
            } else if (notification.type === 'absence_review') {
              // Absence explanation was reviewed
              this.showNotificationDropdown = false;
              await Swal.fire({
                iconHtml: notification.data?.status === 'approved' ? '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>' : '<svg class="w-12 h-12" fill="none" stroke="#3b82f6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
                title: '<span style="color: ' + (notification.data?.status === 'approved' ? '#059669' : '#3b82f6') + ';">' + 'Absence Explanation ' + (notification.data?.status === 'approved' ? 'Approved' : 'Reviewed') + '</span>',
                text: notification.data?.message || 'Your absence explanation has been reviewed.',
                confirmButtonColor: '#dc2626',
                background: '#ffffff',
                color: '#111827',
                customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
              });
            }
          } catch (error) {
            console.error('Failed to handle notification click:', error);
          }
        },
        
        async markAllNotificationsAsRead() {
          try {
            await api.post('/notifications/mark-all-read');
            this.notifications.forEach(n => { n.is_read = true; });
            this.unreadCount = 0;
          } catch (error) {
            console.error('Failed to mark all as read:', error);
          }
        },
        
        formatNotificationDate(dateString) {
          const date = new Date(dateString);
          const now = new Date();
          const diffMs = now - date;
          const diffMins = Math.floor(diffMs / 60000);
          
          if (diffMins < 1) return 'Just now';
          if (diffMins < 60) return `${diffMins}m ago`;
          
          const diffHours = Math.floor(diffMins / 60);
          if (diffHours < 24) return `${diffHours}h ago`;
          
          const diffDays = Math.floor(diffHours / 24);
          if (diffDays < 7) return `${diffDays}d ago`;
          
          return date.toLocaleDateString();
        },

        // Dashboard Stats
        async loadDashboardStats() {
          this.statsLoading = true;
          try {
            const res = await api.get('/dashboard/statistics');
            this.stats = {
              totalMembers: res.data?.totalMembers || 0,
              totalMembersChange: res.data?.totalMembersChange || 0,
              activeToday: res.data?.activeToday || 0,
              activeTodayChange: res.data?.activeTodayChange || 0,
              classesThisWeek: res.data?.classesThisWeek || 0,
              classesThisWeekChange: res.data?.classesThisWeekChange || 0,
              monthlyRevenue: res.data?.monthlyRevenue || 0,
              monthlyRevenueChange: res.data?.monthlyRevenueChange || 0,
            };
            this.weeklyAttendance = Array.isArray(res.data?.weeklyAttendance) ? res.data.weeklyAttendance : [];
            this.revenueMonthly = Array.isArray(res.data?.revenueMonthly) ? res.data.revenueMonthly : [];
            this.membersByFee = Array.isArray(res.data?.membersByFee) ? res.data.membersByFee : [];
            this.scheduleChartRender();
          } catch (error) {
            console.error('Failed to load dashboard stats:', error);
          } finally {
            this.statsLoading = false;
          }
        },

        formatCurrency(amount) {
          if (!amount) return '₱0';
          return '₱' + amount.toLocaleString('en-PH', { minimumFractionDigits: 0, maximumFractionDigits: 0 });
        },

        formatPayrollDateTime(value) {
          if (!value) return '—';
          const date = new Date(value);
          if (Number.isNaN(date.getTime())) return '—';
          return date.toLocaleString('en-PH', {
            year: 'numeric',
            month: 'short',
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
          });
        },

        sortMyPayslipRecords(records) {
          return [...records].sort((a, b) => {
            const aDate = new Date(a?.released_at || a?.finance_approved_at || a?.updated_at || 0).getTime();
            const bDate = new Date(b?.released_at || b?.finance_approved_at || b?.updated_at || 0).getTime();
            return bDate - aDate;
          });
        },

        async loadMyReleasedPayslips() {
          this.myPayslipLoading = true;
          try {
            const res = await api.get('/hr/payroll/my-released');
            const payload = Array.isArray(res.data)
              ? res.data
              : Array.isArray(res.data?.data)
                ? res.data.data
                : [];
            this.myPayslipRecords = this.sortMyPayslipRecords(payload);
            this.selectedMyPayslipId = this.myPayslipRecords[0]?.id || null;
          } catch (error) {
            this.myPayslipRecords = [];
            this.selectedMyPayslipId = null;
          } finally {
            this.myPayslipLoading = false;
          }
        },

        viewMyPayslip(payroll) {
          if (!payroll?.id) return;
          this.selectedMyPayslipId = payroll.id;
        },

        downloadMyPayslipCsv(payroll) {
          if (!payroll) return;
          const headers = ['Employee Name', 'Employee Email', 'Pay Period', 'Basic Salary', 'Deductions', 'Net Pay', 'Status', 'Released At'];
          const escapeCsv = (value) => {
            const text = String(value ?? '');
            if (text.includes('"') || text.includes(',') || text.includes('\n')) {
              return `"${text.replace(/"/g, '""')}"`;
            }
            return text;
          };

          const employee = payroll?.employee || {};
          const employeeName = employee.name || [employee.first_name, employee.last_name].filter(Boolean).join(' ') || this.userName;
          const employeeEmail = employee.email || this.user?.email || '';
          const row = [
            employeeName,
            employeeEmail,
            payroll.pay_period || '',
            Number(payroll.basic_salary || 0).toFixed(2),
            Number(payroll.deductions || 0).toFixed(2),
            Number(payroll.net_pay || 0).toFixed(2),
            'Released',
            payroll.released_at || payroll.finance_approved_at || '',
          ].map(escapeCsv).join(',');

          const csv = [headers.join(','), row].join('\n');
          const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
          const url = URL.createObjectURL(blob);
          const link = document.createElement('a');
          const period = (payroll.pay_period || 'payslip').replace(/\s+/g, '-');
          link.href = url;
          link.setAttribute('download', `my-payslip-${period}.csv`);
          document.body.appendChild(link);
          link.click();
          document.body.removeChild(link);
          URL.revokeObjectURL(url);
        },

        formatPercentage(value) {
          if (!value) return '0%';
          const sign = value > 0 ? '+' : '';
          return `${sign}${value}%`;
        },

        getSessionsForSlot(dateKey, hour) {
          return (this.trainerSavedClasses || []).filter((session) => {
            const sessionKey = this.toDateKey(session.start_at);
            const sessionHour = this.getSessionStartHour(session);
            return sessionKey === dateKey && sessionHour === hour;
          });
        },
        getSessionStartHour(session) {
          if (!session?.start_at) return null;
          const minutes = this.parseTimeToMinutes(session.start_at);
          if (minutes === null) return null;
          return Math.floor(minutes / 60);
        },
        formatHour(hour) {
          const hh = String(hour).padStart(2, '0');
          return `${hh}:00`;
        },
        getSessionCardClass(session) {
          const level = String(session?.class_level || '').toLowerCase();
          if (level.includes('beginner')) return 'border-yellow-300 bg-yellow-50';
          if (level.includes('intermediate')) return 'border-purple-300 bg-purple-50';
          if (level.includes('advanced')) return 'border-blue-300 bg-blue-50';
          if (level.includes('kids')) return 'border-yellow-200 bg-yellow-50';
          return 'border-red-200 bg-red-50';
        },
        getTrainerKey(session) {
          if (!session) return '';
          if (session.trainer_id) return `id:${session.trainer_id}`;
          if (session.trainer?.id) return `id:${session.trainer.id}`;
          if (session.trainer?.email) return `email:${session.trainer.email}`;
          if (session.trainer?.name) return `name:${session.trainer.name}`;
          const first = session.trainer?.first_name || '';
          const last = session.trainer?.last_name || '';
          const full = `${first} ${last}`.trim();
          return full ? `name:${full}` : '';
        },
        sessionCategoryKey(session) {
          const type = String(session?.type || '').toLowerCase();
          const label = String(session?.class_name || '').toLowerCase();

          if (label.includes('sparring')) return 'sparring';
          if (type === 'coaching') return 'one_on_one';
          return 'class';
        },
        sessionCategoryLabel(session) {
          const key = this.sessionCategoryKey(session);
          if (key === 'sparring') return 'Sparring';
          if (key === 'one_on_one') return '1-on-1';
          return 'Class';
        },
        sessionCategoryBadgeClass(session) {
          const key = this.sessionCategoryKey(session);
          if (key === 'sparring') return 'bg-red-500/15 text-red-600 ring-1 ring-red-100';
          if (key === 'one_on_one') return 'bg-blue-500/15 text-blue-600 ring-1 ring-blue-100';
          return 'bg-emerald-500/15 text-emerald-600 ring-1 ring-emerald-100';
        },
    openSettingsTab() {
      this.showNotificationDropdown = false;
      this.setActiveTab('settings');
      this.$nextTick(() => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      });
    },
    setActiveTab(tab) {
      if (tab === 'settings') {
        this.showNotificationDropdown = false;
        this.activeTab = 'settings';
        return;
      }

      if (tab === 'location' && !this.canAccessLocationManagement) {
        return;
      }

      if (this.activeTab === 'dashboard' && tab !== 'dashboard') {
        this.destroyCharts();
      }

      if (this.activeTab === 'owner-finance' && tab !== 'owner-finance') {
        this.destroyOwnerFinanceCharts();
      }

      this.activeTab = tab;
      if (tab === 'dashboard') {
        this.scheduleChartRender();
      }
      if (tab === 'staff') {
        // Always fetch fresh staff data when switching to staff tab
        this.fetchStaff();
        if (this.isOwner && this.rbacEnabled) {
          this.loadDepartmentPermissionMatrix();
          this.loadSavedRoleProfiles();
        } else if (this.canCreateAccountsFromSavedRoles) {
          this.loadSavedRoleProfiles();
        }
      }
      if (tab === 'calendar') {
        this.fetchHolidays(this.calendarMonth.getFullYear());
      }
      if (tab === 'members') {
        if (this.isOwner || this.isManager) {
          this.loadRegisteredMembers();
        } else {
          this.loadMembershipApplications();
        }
        if (this.isFinance) {
          this.loadMembershipPayments();
        }
      }
      if (tab === 'owner-hr' && this.isOwner) {
        this.ownerHrView = this.ownerHrView || 'employees';
        this.loadOwnerHrOverview();
      }
      if (tab === 'owner-finance' && this.isOwner) {
        this.ownerFinanceView = this.ownerFinanceView || 'payments-all';
        this.loadOwnerFinanceOverview();
        this.scheduleOwnerFinanceChartRender();
      }
      if (tab === 'owner-frontdesk' && this.isOwner) {
        this.ownerFrontdeskView = this.ownerFrontdeskView || 'applications-all';
        this.loadOwnerFrontdeskOverview();
      }
      if (tab === 'services' && this.isOwner) {
        this.loadServices();
      }
      if (tab === 'my-payslips' && this.isManager) {
        this.loadMyReleasedPayslips();
      }
    },
    async loadServices() {
      this.servicesLoading = true;
      try {
        const response = await api.get('/training-center/offers');
        const rows = Array.isArray(response.data) ? response.data : [];
        this.services = rows.slice().sort((a, b) => String(a?.title || '').localeCompare(String(b?.title || '')));
      } catch (error) {
        console.error('Failed to load services:', error);
        this.services = [];
      } finally {
        this.servicesLoading = false;
      }
    },
    async addService() {
      if (!this.selectedCombatSport) return;

      const exists = (this.services || []).some(
        (service) => String(service?.title || '').toLowerCase() === this.selectedCombatSport.toLowerCase()
      );

      if (exists) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#3b82f6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
          title: '<span style="color: #3b82f6;">Already Added</span>',
          html: '<span style="color: #6b7280;">This combat sport is already in your services list.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      this.servicesSaving = true;
      try {
        // Auto-generate description if empty
        const description = this.serviceDescription || this.getDescriptionForSport(this.selectedCombatSport);
        
        await api.post('/training-center/offers', {
          title: this.selectedCombatSport,
          description: description,
          price: 0,
          is_active: true,
        });
        this.selectedCombatSport = '';
        this.serviceDescription = '';
        await this.loadServices();
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Add Service Failed</span>',
          text: error.response?.data?.message || 'Unable to add this service right now.',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.servicesSaving = false;
      }
    },
    async removeService(service) {
      if (!service?.id) return;

      const result = await Swal.fire({
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
        title: '<span style="color: #d97706;">Remove Service?</span>',
        text: `Remove ${service.title} from your offered services?`,
        showCancelButton: true,
        confirmButtonText: 'Remove',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
        reverseButtons: true,
        background: '#ffffff',
        color: '#111827',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' },
      });

      if (!result.isConfirmed) return;

      this.servicesSaving = true;
      try {
        await api.delete(`/training-center/offers/${service.id}`);
        await this.loadServices();
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Remove Service Failed</span>',
          text: error.response?.data?.message || 'Unable to remove this service right now.',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.servicesSaving = false;
      }
    },
    formatDateKey(date) {
      const year = date.getFullYear();
      const month = String(date.getMonth() + 1).padStart(2, '0');
      const day = String(date.getDate()).padStart(2, '0');
      return `${year}-${month}-${day}`;
    },
    async fetchHolidays(year = new Date().getFullYear()) {
      this.holidayLoading = true;
      try {
        const response = await api.get('/holidays', { params: { year } });
        this.holidays = response.data?.data || [];
      } catch (error) {
        console.error('Failed to load holidays:', error);
        this.holidays = [];
      } finally {
        this.holidayLoading = false;
      }
    },
    changeCalendarMonth(offset) {
      const next = new Date(this.calendarMonth);
      next.setMonth(next.getMonth() + offset);
      this.calendarMonth = next;
      this.fetchHolidays(next.getFullYear());
    },
    openHolidayModal() {
      this.holidayForm = {
        name: '',
        date: this.formatDateKey(new Date()),
        type: 'regular',
      };
      this.showHolidayModal = true;
    },
    closeHolidayModal() {
      this.showHolidayModal = false;
    },
    async createHoliday() {
      if (!this.holidayForm.name || !this.holidayForm.date) return;
      this.holidaySaving = true;
      try {
        await api.post('/holidays', this.holidayForm);
        await this.fetchHolidays(new Date(`${this.holidayForm.date}T00:00:00`).getFullYear());
        this.showHolidayModal = false;
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Holiday Added</span>',
          html: '<span style="color: #6b7280;">The holiday was saved successfully.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Failed to Save Holiday</span>',
          text: error.response?.data?.error || 'Unable to save holiday.',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.holidaySaving = false;
      }
    },
    async deleteHoliday(holiday) {
      if (!holiday?.id) return;
      const result = await Swal.fire({
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
        title: '<span style="color: #d97706;">Remove Holiday</span>',
        html: '<span style="color: #6b7280;">This will delete the custom holiday.</span>',
        showCancelButton: true,
        confirmButtonText: 'Remove',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
        reverseButtons: true,
        background: '#ffffff',
        color: '#111827',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' },
      });

      if (!result.isConfirmed) return;

      try {
        await api.delete(`/holidays/${holiday.id}`);
        await this.fetchHolidays(this.calendarMonth.getFullYear());
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Failed to Remove Holiday</span>',
          text: error.response?.data?.error || 'Unable to remove holiday.',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      }
    },
    async fetchStaff() {
      if (!this.canAccessHR) {
        this.staffEmployees = [];
        return;
      }
      this.staffLoading = true;
      try {
        const res = await api.get('/hr/employees');
        const data = res.data;
        this.staffEmployees = Array.isArray(data) ? data : (data.employees || []);
      } catch (error) {
        console.error('Failed to load staff:', error);
        this.staffEmployees = [];
      } finally {
        this.staffLoading = false;
      }
    },
    async syncStaffToEmployees() {
      const result = await Swal.fire({
        title: '<span style="color: #3b82f6;">Sync Staff Accounts</span>',
        html: `
          <div style="color: #6b7280; text-align: left; margin-top: 1rem;">
            <p style="margin-bottom: 1rem;">This will automatically create employee records for all existing:</p>
            <ul style="list-style: disc; margin-left: 1.5rem; margin-bottom: 1rem;">
              <li>Finance staff</li>
              <li>Employee Management staff</li>
              <li>Managers</li>
              <li>Frontdesk staff</li>
            </ul>
            <p style="color: #d97706;">This allows them to use attendance features and appear in the employee directory.</p>
          </div>
        `,
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        background: '#ffffff',
        showCancelButton: true,
        confirmButtonText: 'Sync Now',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
      });

      if (!result.isConfirmed) return;

      try {
        const response = await api.post('/staff/sync-employees');
        
        await Swal.fire({
          title: '<span style="color: #059669;">Sync Completed!</span>',
          html: `
            <div style="color: #6b7280; margin-top: 1rem;">
              <p style="margin-bottom: 0.5rem;"><strong style="color: #059669;">${response.data.synced}</strong> staff accounts synced</p>
              <p style="margin-bottom: 0.5rem;">⏭️ <strong style="color: #d97706;">${response.data.skipped}</strong> already had employee records</p>
              <p style="color: #6b7280; font-size: 0.875rem; margin-top: 1rem;">${response.data.message}</p>
            </div>
          `,
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          background: '#ffffff',
          confirmButtonText: 'Great!',
          confirmButtonColor: '#dc2626',
        });

        // Refresh staff list if on staff tab
        if (this.activeTab === 'staff') {
          await this.fetchStaff();
        }
      } catch (error) {
        const serverMessage = error.response?.data?.message || 'Failed to sync staff accounts.';
        await Swal.fire({
          title: '<span style="color: #dc2626;">Sync Failed</span>',
          html: `<span style="color: #6b7280;">${serverMessage}</span>`,
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff',
          confirmButtonText: 'OK',
          confirmButtonColor: '#dc2626',
        });
      }
    },
    async loadTrainerSessions() {
      this.trainerSessionsLoading = true;
      try {
        const response = await api.get('/trainer-sessions');
        this.trainerSessions = Array.isArray(response.data) ? response.data : [];
      } catch (error) {
        console.error('Failed to load trainer sessions:', error);
        this.trainerSessions = [];
      } finally {
        this.trainerSessionsLoading = false;
      }
    },
    async loadMembershipApplications() {
      if (!(this.isOwner || this.isManager || this.isFrontdesk || this.isFinance || this.canAccessHR)) {
        this.membershipApplications = [];
        return;
      }
      this.membershipsLoading = true;
      try {
        const response = await api.get('/memberships');
        this.membershipApplications = Array.isArray(response.data) ? response.data : [];
      } catch (error) {
        console.error('Failed to load memberships:', error);
        this.membershipApplications = [];
      } finally {
        this.membershipsLoading = false;
      }
    },
    async loadRegisteredMembers() {
      this.membershipsLoading = true;
      try {
        const response = await api.get('/memberships/registered');
        this.registeredMembers = Array.isArray(response.data) ? response.data : [];
      } catch (error) {
        console.error('Failed to load registered members:', error);
        this.registeredMembers = [];
      } finally {
        this.membershipsLoading = false;
      }
    },
    async loadMembershipPayments() {
      if (!this.canAccessFinance) {
        this.membershipPayments = [];
        return;
      }
      this.paymentsLoading = true;
      try {
        const response = await api.get('/finance/payments');
        this.membershipPayments = Array.isArray(response.data) ? response.data : [];
      } catch (error) {
        console.error('Failed to load payments:', error);
        this.membershipPayments = [];
      } finally {
        this.paymentsLoading = false;
        if (this.activeTab === 'owner-finance' && this.isOwner) {
          this.scheduleOwnerFinanceChartRender();
        }
      }
    },
    
    // Absence Management Methods
    async loadAbsenceExplanations() {
      if (!this.isOwner && !this.isManager) return;
      this.absenceLoading = true;
      try {
        // Build query params for date filtering
        const params = {};
        
        // If specific date is selected, use it as both start and end date
        if (this.showDateFilter && this.absenceSpecificDate) {
          params.start_date = this.absenceSpecificDate;
          params.end_date = this.absenceSpecificDate;
        }
        
        const response = await api.get('/absence-explanations/all-absences', { params });
        this.absenceExplanations = Array.isArray(response.data) ? response.data : [];
      } catch (error) {
        console.error('Failed to load absence explanations:', error);
        this.absenceExplanations = [];
      } finally {
        this.absenceLoading = false;
      }
    },
    
    openAbsenceReview(absence) {
      this.selectedAbsence = absence;
      this.reviewForm.notes = '';
      this.showAbsenceReviewModal = true;
    },
    
    closeAbsenceReview() {
      this.showAbsenceReviewModal = false;
      this.selectedAbsence = null;
      this.reviewForm.notes = '';
    },
    
    async reviewAbsence(status) {
      if (!this.selectedAbsence) return;
      
      this.reviewSubmitting = true;
      try {
        await api.post(`/absence-explanations/${this.selectedAbsence.id}/review`, {
          status: status,
          review_notes: this.reviewForm.notes || null,
        });
        
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">' + (status === 'approved' ? 'Approved' : 'Rejected') + '</span>',
          html: `<span style="color: #6b7280;">Absence explanation ${status}.</span>`,
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });
        
        this.closeAbsenceReview();
        await this.loadAbsenceExplanations();
      } catch (error) {
        const message = error.response?.data?.message || error.response?.data?.error || 'Failed to review absence.';
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Review Failed</span>',
          text: message,
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.reviewSubmitting = false;
      }
    },
    
    formatAbsenceDate(dateString) {
      if (!dateString) return '—';
      const date = new Date(dateString);
      return date.toLocaleDateString('en-US', {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
      });
    },
    
    getAbsenceAttachmentUrl(path) {
      if (!path) return null;
      return storageUrl(path);
    },
    
    getPendingAbsences() {
      return this.absenceExplanations.filter((a) => a.status === 'pending');
    },
    
    getNoExplanationAbsences() {
      return this.absenceExplanations.filter((a) => a.status === 'no_explanation');
    },
    
    getReviewedAbsences() {
      return this.absenceExplanations.filter((a) => a.status !== 'pending' && a.status !== 'no_explanation');
    },
    
    getFilteredAbsences() {
      let filtered = this.absenceExplanations;
      
      // Filter by status
      if (this.absenceFilter === 'no_explanation') {
        filtered = filtered.filter(a => a.status === 'no_explanation');
      } else if (this.absenceFilter === 'pending') {
        filtered = filtered.filter(a => a.status === 'pending');
      } else if (this.absenceFilter === 'approved') {
        filtered = filtered.filter(a => a.status === 'approved');
      } else if (this.absenceFilter === 'rejected') {
        filtered = filtered.filter(a => a.status === 'rejected');
      }
      // 'all' shows everything, no status filter
      
      // Only apply date filtering on frontend if NOT using specific date mode
      // (because backend already filtered when specific date is selected)
      if (!this.showDateFilter) {
        // Filter by month/year (default view)
        filtered = filtered.filter(a => {
          const absenceDate = new Date(a.absence_date);
          return absenceDate.getMonth() === parseInt(this.absenceMonth) && 
                 absenceDate.getFullYear() === parseInt(this.absenceYear);
        });
      }
      // When showDateFilter is true, backend already filtered by specific date
      
      return filtered;
    },
    
    getMonthName(monthIndex) {
      const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                      'July', 'August', 'September', 'October', 'November', 'December'];
      return months[monthIndex] || 'Unknown';
    },
    
    getMemberName(member) {
      if (!member) return '—';
      const first = member.first_name || '';
      const last = member.last_name || '';
      const full = `${first} ${last}`.trim();
      return full || member.name || member.email || '—';
    },
    getApplicationEmergencyContactName(application) {
      if (application?.emergency_contact_name) return application.emergency_contact_name;
      const legacy = String(application?.emergency_contact_relationship || '');
      if (!legacy) return '—';
      const [name] = legacy.split('|');
      return (name || '').trim() || '—';
    },
    getApplicationEmergencyContactNumber(application) {
      if (application?.emergency_contact_number) return application.emergency_contact_number;
      const legacy = String(application?.emergency_contact_relationship || '');
      if (!legacy) return '—';
      const parts = legacy.split('|');
      return (parts[1] || '').trim() || '—';
    },
    formatMembershipStatus(status) {
      const labels = {
        pending_payment: 'Pending Payment',
        pending_approval: 'Pending Approval',
        approved: 'Approved',
        rejected: 'Rejected',
        draft: 'Draft',
      };
      return labels[status] || status || '—';
    },
    formatPaymentStatus(status) {
      const labels = {
        awaiting_frontdesk_payment: 'Awaiting Frontdesk Payment',
        received_by_frontdesk: 'Received by Frontdesk',
        remitted_to_finance: 'Remitted to Finance',
        received_by_finance: 'Received by Finance',
        rejected: 'Rejected',
      };
      return labels[status] || status || '—';
    },
    formatCurrency(amount, currency = 'PHP') {
      if (amount === null || amount === undefined || Number.isNaN(Number(amount))) return '—';
      return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: currency || 'PHP',
      }).format(Number(amount));
    },
    canApproveMembership(application) {
      return application?.status === 'pending_approval';
    },
    async approveMembership(application) {
      if (!application?.id) return;
      const result = await Swal.fire({
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        title: '<span style="color: #dc2626;">Approve Membership?</span>',
        html: '<span style="color: #6b7280;">This will approve the member registration.</span>',
        showCancelButton: true,
        confirmButtonText: 'Approve',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
        reverseButtons: true,
        background: '#ffffff',
        color: '#111827',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' },
      });

      if (!result.isConfirmed) return;

      try {
        await api.post(`/frontdesk/memberships/${application.id}/approve`);
        await this.loadMembershipApplications();
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Membership Approved</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Approval Failed</span>',
          text: error.response?.data?.message || 'Unable to approve membership.',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      }
    },
    async rejectMembership(application) {
      if (!application?.id) return;
      const result = await Swal.fire({
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
        title: '<span style="color: #d97706;">Reject Membership</span>',
        input: 'text',
        inputLabel: 'Reason for rejection',
        inputPlaceholder: 'Enter rejection reason',
        showCancelButton: true,
        confirmButtonText: 'Reject',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
        reverseButtons: true,
        background: '#ffffff',
        color: '#111827',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        inputValidator: (value) => {
          const reason = String(value || '').trim();
          if (!reason) return 'Rejection reason is required.';
          if (reason.length < 10) return 'Please provide a valid reason (at least 10 characters).';
          return undefined;
        },
      });

      if (!result.isConfirmed) return;

      try {
        await api.post(`/frontdesk/memberships/${application.id}/reject`, {
          rejection_reason: result.value,
        });
        await this.loadMembershipApplications();
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Membership Rejected</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Rejection Failed</span>',
          text: error.response?.data?.message || 'Unable to reject membership.',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      }
    },
    async approvePayment(payment) {
      if (!payment?.id) return;
      const result = await Swal.fire({
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        title: '<span style="color: #dc2626;">Receive Remittance?</span>',
        html: '<span style="color: #6b7280;">Confirm Finance has received this remittance.</span>',
        showCancelButton: true,
        confirmButtonText: 'Receive',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
        reverseButtons: true,
        background: '#ffffff',
        color: '#111827',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' },
      });

      if (!result.isConfirmed) return;

      try {
        await api.post(`/finance/payments/${payment.id}/receive`);
        await this.loadMembershipPayments();
        await this.loadMembershipApplications();
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Remittance Received</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Approval Failed</span>',
          text: error.response?.data?.message || 'Unable to receive remittance.',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      }
    },
    async rejectPayment(payment) {
      if (!payment?.id) return;
      const result = await Swal.fire({
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
        title: '<span style="color: #d97706;">Reject Remittance</span>',
        input: 'text',
        inputLabel: 'Reason for rejection',
        inputPlaceholder: 'Enter rejection reason',
        showCancelButton: true,
        confirmButtonText: 'Reject',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
        reverseButtons: true,
        background: '#ffffff',
        color: '#111827',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        inputValidator: (value) => (!value ? 'Rejection reason is required.' : undefined),
      });

      if (!result.isConfirmed) return;

      try {
        await api.post(`/finance/payments/${payment.id}/reject`, {
          rejection_reason: result.value,
        });
        await this.loadMembershipPayments();
        await this.loadMembershipApplications();
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Remittance Rejected</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Rejection Failed</span>',
          text: error.response?.data?.message || 'Unable to reject remittance.',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      }
    },
    changeScheduleWeek(offset) {
      const base = this.getWeekStart(this.scheduleWeekStart);
      const next = new Date(base);
      next.setDate(base.getDate() + offset * 7);
      this.scheduleWeekStart = next;
    },
    changeSessionListPeriod(offset) {
      const base = new Date(this.sessionListDate);
      if (Number.isNaN(base.getTime())) return;
      if (this.sessionListView === 'day') {
        base.setDate(base.getDate() + offset);
      } else if (this.sessionListView === 'month') {
        base.setMonth(base.getMonth() + offset);
      } else {
        base.setDate(base.getDate() + offset * 7);
      }
      this.sessionListDate = base;
    },
    getWeekStart(date) {
      const d = new Date(date);
      const day = d.getDay();
      const diff = (day === 0 ? -6 : 1) - day;
      d.setDate(d.getDate() + diff);
      d.setHours(0, 0, 0, 0);
      return d;
    },
    toDateKey(value) {
      if (!value) return '';
      if (value instanceof Date) return this.formatDateKey(value);
      const raw = String(value);
      if (raw.includes('T')) return raw.split('T')[0];
      if (raw.includes(' ')) {
        const first = raw.split(' ')[0];
        if (/^\d{4}-\d{2}-\d{2}$/.test(first)) return first;
      }
      const date = new Date(raw);
      if (Number.isNaN(date.getTime())) return '';
      return this.formatDateKey(date);
    },
    formatDateKey(date) {
      const year = date.getFullYear();
      const month = String(date.getMonth() + 1).padStart(2, '0');
      const day = String(date.getDate()).padStart(2, '0');
      return `${year}-${month}-${day}`;
    },
    getSessionDuration(session) {
      if (!session?.start_at || !session?.end_at) return '—';
      const start = this.parseTimeToMinutes(session.start_at);
      const end = this.parseTimeToMinutes(session.end_at);
      if (start === null || end === null) return '—';
      const minutes = Math.max(0, end - start);
      const hours = Math.floor(minutes / 60);
      const mins = minutes % 60;
      if (hours === 0) return `${mins} mins`;
      if (mins === 0) return `${hours} hr`;
      return `${hours} hr ${mins} mins`;
    },
    parseTimeToMinutes(value) {
      const raw = String(value);
      const hasDate = /\d{4}-\d{2}-\d{2}/.test(raw);
      const hasTimezone = /Z$|[+-]\d{2}:\d{2}$/.test(raw);

      if (hasDate && hasTimezone) {
        const date = new Date(raw);
        if (!Number.isNaN(date.getTime())) {
          return date.getHours() * 60 + date.getMinutes();
        }
      }

      const timePart = raw.includes('T') ? raw.split('T')[1] : raw.split(' ')[1];
      const match = (timePart || raw).match(/(\d{1,2}:\d{2})/);
      if (!match) return null;
      const [h, m] = match[1].split(':').map((n) => parseInt(n, 10));
      if (Number.isNaN(h) || Number.isNaN(m)) return null;
      return h * 60 + m;
    },
    getTrainerName(session) {
      const trainer = session?.trainer;
      if (!trainer) return '—';
      return `${trainer.first_name ?? ''} ${trainer.last_name ?? ''}`.trim() || trainer.name || trainer.email || '—';
    },
    formatDate(value) {
      if (!value) return '—';
      const raw = String(value);
      const datePart = raw.includes('T') ? raw.split('T')[0] : raw.split(' ')[0];
      if (!datePart) return '—';
      const date = new Date(`${datePart}T00:00:00`);
      if (Number.isNaN(date.getTime())) return datePart;
      return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
    },
    formatTime(value) {
      if (!value) return '—';
      const raw = String(value);
      const hasDate = /\d{4}-\d{2}-\d{2}/.test(raw);
      const hasTimezone = /Z$|[+-]\d{2}:\d{2}$/.test(raw);

      if (hasDate && hasTimezone) {
        const date = new Date(raw);
        if (!Number.isNaN(date.getTime())) {
          return date.toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
          });
        }
      }

      const timePart = raw.includes('T') ? raw.split('T')[1] : raw.split(' ')[1];
      const match = (timePart || raw).match(/(\d{1,2}:\d{2})/);
      if (!match) return '—';

      const [h, m] = match[1].split(':').map((n) => parseInt(n, 10));
      if (Number.isNaN(h) || Number.isNaN(m)) return '—';

      const date = new Date();
      date.setHours(h, m, 0, 0);
      return date.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
      });
    },
    getStaffName(employee) {
      if (!employee) return 'Unknown';
      if (employee.name) return employee.name;
      const first = employee.first_name || '';
      const last = employee.last_name || '';
      const full = `${first} ${last}`.trim();
      return full || employee.email || 'Unknown';
    },
    getStaffInitials(employee) {
      const name = this.getStaffName(employee);
      const parts = name.split(' ').filter(Boolean);
      if (parts.length === 0) return 'U';
      if (parts.length === 1) return parts[0].charAt(0).toUpperCase();
      return (parts[0].charAt(0) + parts[1].charAt(0)).toUpperCase();
    },
    formatRoleLabel(role) {
      const value = String(role || 'employee').toLowerCase();
      if (value === 'hr_manager') return 'Employee Management Manager';
      if (value === 'hr' || value === 'hr_staff') return 'Employee Management Staff';
      return value.charAt(0).toUpperCase() + value.slice(1);
    },
    async handleRbacToggle() {
      this.rbacSaving = true;
      try {
        await api.post('/training-center/rbac-mode', {
          rbac_mode: this.rbacEnabled ? 'enabled' : 'disabled',
        });
        if (this.rbacEnabled) {
          await this.loadDepartmentPermissionMatrix();
          await this.loadSavedRoleProfiles();
        }
      } catch (error) {
        this.rbacEnabled = !this.rbacEnabled;
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">RBAC Update Failed</span>',
          text: error.response?.data?.message || 'Unable to update RBAC settings. Please try again.',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.rbacSaving = false;
      }
    },

    async loadSavedRoleProfiles() {
      if (!this.canCreateAccountsFromSavedRoles) {
        this.savedRoleProfiles = [];
        return;
      }

      this.loadingRoleProfiles = true;
      try {
        const response = await api.get('/rbac/saved-roles', {
          params: {
            include_archived: this.includeArchivedRoleProfiles ? 1 : 0,
          },
        });
        this.savedRoleProfiles = Array.isArray(response.data?.roles)
          ? response.data.roles
          : [];
      } catch (error) {
        this.savedRoleProfiles = [];
        console.error('Failed to load saved role profiles:', error);
      } finally {
        this.loadingRoleProfiles = false;
      }
    },

    editSavedRoleProfile(roleProfile) {
      if (!roleProfile) return;

      const selectedPermissionIds = Array.isArray(roleProfile.permission_ids)
        ? roleProfile.permission_ids.map((id) => Number(id))
        : [];

      this.editingRoleProfileId = roleProfile.id;
      this.createAccountForm.role_name = roleProfile.role_name || '';

      const next = {};
      (this.departmentPermissionCards || []).forEach((card) => {
        const permState = {};
        (card.permissions || []).forEach((permission) => {
          permState[permission.key] = selectedPermissionIds.includes(Number(permission.id));
        });
        next[card.key] = permState;
      });

      this.createAccountForm.department_permissions = next;
      this.enforceRequiredModulePermissions();
    },

    async archiveSavedRoleProfile(roleProfile) {
      if (!roleProfile?.id) return;

      const result = await Swal.fire({
        icon: 'warning',
        title: 'Archive this role?',
        text: `The role "${roleProfile.role_name}" will no longer appear when creating new accounts.`,
        showCancelButton: true,
        confirmButtonText: 'Archive',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#d97706',
      });

      if (!result.isConfirmed) {
        return;
      }

      this.archivingRoleProfileId = roleProfile.id;
      try {
        await api.post(`/rbac/saved-roles/${roleProfile.id}/archive`);

        if (String(this.createFromRoleForm.role_profile_id) === String(roleProfile.id)) {
          this.createFromRoleForm.role_profile_id = '';
        }

        await this.loadSavedRoleProfiles();

        await Swal.fire({
          icon: 'success',
          title: 'Role archived',
          text: 'The saved role has been archived successfully.',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Archive failed',
          text: error.response?.data?.message || 'Unable to archive role profile right now.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.archivingRoleProfileId = null;
      }
    },

    resetRoleDefinitionForm() {
      this.editingRoleProfileId = null;
      this.createAccountForm.role_name = '';
      this.clearDepartmentPermissionSelections();
    },

    async saveRoleProfile() {
      const roleName = String(this.createAccountForm.role_name || '').trim();
      if (!roleName) {
        await Swal.fire({
          icon: 'warning',
          title: 'Role name required',
          text: 'Please enter a role name before saving.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      const selectedPermissionIds = this.getSelectedDepartmentPermissionIds();
      if (selectedPermissionIds.length === 0) {
        await Swal.fire({
          icon: 'warning',
          title: 'No permissions selected',
          text: 'Enable at least one module permission before saving this role.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      this.savingRoleProfile = true;
      try {
        await api.post('/rbac/saved-roles', {
          role_name: roleName,
          permissions: selectedPermissionIds,
        });

        await Swal.fire({
          icon: 'success',
          title: this.editingRoleProfileId ? 'Role updated' : 'Role saved',
          text: this.editingRoleProfileId
            ? 'The role permissions were updated successfully.'
            : 'The role and permissions were saved successfully.',
          confirmButtonColor: '#dc2626',
        });

        this.resetRoleDefinitionForm();
        await this.loadSavedRoleProfiles();
      } catch (error) {
        const errorMessage = error.response?.data?.message
          || (error.response?.data?.errors
            ? Object.values(error.response.data.errors)?.[0]?.[0]
            : 'Failed to save role profile.');

        await Swal.fire({
          icon: 'error',
          title: 'Save failed',
          text: errorMessage,
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.savingRoleProfile = false;
      }
    },

    isValidEmailFormat(email) {
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      return emailPattern.test(String(email || '').trim());
    },

    getEmailDomain(email) {
      const emailParts = String(email || '').split('@');
      return emailParts.length > 1 ? String(emailParts[1]).toLowerCase().trim() : '';
    },

    isValidProvider(domain) {
      return this.validEmailProviders.includes(String(domain || '').toLowerCase());
    },

    levenshteinDistance(str1, str2) {
      const m = str1.length;
      const n = str2.length;

      if (m === 0) return n;
      if (n === 0) return m;

      const dp = Array(m + 1).fill(null).map(() => Array(n + 1).fill(null));

      for (let i = 0; i <= m; i += 1) dp[i][0] = i;
      for (let j = 0; j <= n; j += 1) dp[0][j] = j;

      for (let i = 1; i <= m; i += 1) {
        for (let j = 1; j <= n; j += 1) {
          if (str1[i - 1] === str2[j - 1]) {
            dp[i][j] = dp[i - 1][j - 1];
          } else {
            dp[i][j] = Math.min(dp[i - 1][j - 1] + 1, dp[i - 1][j] + 1, dp[i][j - 1] + 1);
          }
        }
      }

      return dp[m][n];
    },

    checkForMisspelling(domain) {
      const lowerDomain = String(domain || '').toLowerCase();
      if (this.emailMisspellings[lowerDomain]) {
        return this.emailMisspellings[lowerDomain];
      }

      for (const [misspelled, correct] of Object.entries(this.emailMisspellings)) {
        if (lowerDomain.endsWith(misspelled)) {
          const baseDomain = lowerDomain.slice(0, -misspelled.length);
          return baseDomain + correct;
        }
      }

      const commonProviders = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'icloud.com'];
      for (const provider of commonProviders) {
        if (this.levenshteinDistance(lowerDomain, provider) <= 2) {
          return provider;
        }
      }

      return null;
    },

    validateCreateFromRoleEmail(email) {
      this.createFromRoleEmailError = '';
      this.createFromRoleEmailSuggestion = '';
      this.createFromRoleEmailAvailable = false;

      if (!email) return { valid: false, error: '' };
      if (!this.isValidEmailFormat(email)) {
        return { valid: false, error: 'Please enter a valid email format (name@domain.com)' };
      }

      const domain = this.getEmailDomain(email);
      if (!domain) {
        return { valid: false, error: 'Invalid email domain' };
      }

      const correction = this.checkForMisspelling(domain);
      if (correction && correction !== domain) {
        const username = String(email).split('@')[0];
        return {
          valid: false,
          error: `${domain} appears to be misspelled`,
          suggestion: `${username}@${correction}`,
        };
      }

      if (!this.isValidProvider(domain)) {
        const tld = String(domain).split('.').pop();
        const validTLDs = ['com', 'net', 'org', 'edu', 'gov', 'co', 'io', 'ph', 'uk', 'au', 'ca', 'de', 'fr', 'jp', 'in'];
        if (!validTLDs.includes(String(tld || '').toLowerCase())) {
          return {
            valid: false,
            error: `${domain} is not a recognized email provider. Please use a valid email address.`,
          };
        }
      }

      return { valid: true };
    },

    applyCreateFromRoleEmailSuggestion() {
      if (!this.createFromRoleEmailSuggestion) return;
      this.createFromRoleForm.email = this.createFromRoleEmailSuggestion;
      this.createFromRoleEmailSuggestion = '';
      this.checkCreateFromRoleEmailDebounced();
    },

    checkCreateFromRoleEmailDebounced() {
      this.createFromRoleEmailError = '';
      this.createFromRoleEmailSuggestion = '';
      this.createFromRoleEmailAvailable = false;
      clearTimeout(this.createFromRoleEmailDebounceTimer);

      if (!this.createFromRoleForm.email) return;

      const validation = this.validateCreateFromRoleEmail(this.createFromRoleForm.email);
      if (!validation.valid) {
        this.createFromRoleEmailError = validation.error;
        if (validation.suggestion) {
          this.createFromRoleEmailSuggestion = validation.suggestion;
        }
        return;
      }

      this.createFromRoleEmailDebounceTimer = setTimeout(() => {
        this.checkCreateFromRoleEmailAvailability();
      }, 500);
    },

    async checkCreateFromRoleEmailAvailability() {
      if (!this.createFromRoleForm.email) return;
      const validation = this.validateCreateFromRoleEmail(this.createFromRoleForm.email);
      if (!validation.valid) return;

      this.checkingCreateFromRoleEmail = true;
      try {
        const response = await api.post('/check-email', { email: this.createFromRoleForm.email });
        if (response.data?.available) {
          this.createFromRoleEmailAvailable = true;
          this.createFromRoleEmailError = '';
        } else {
          this.createFromRoleEmailAvailable = false;
          this.createFromRoleEmailError = 'This email is already registered';
        }
      } catch (error) {
        this.createFromRoleEmailAvailable = false;
      } finally {
        this.checkingCreateFromRoleEmail = false;
      }
    },

    formatCreateFromRoleContactNumber() {
      let value = String(this.createFromRoleForm.phone || '');

      if (!value.startsWith('+63')) {
        if (value.startsWith('+6')) {
          value = '+63';
        } else if (value.startsWith('+')) {
          value = '+63';
        } else if (value.startsWith('63')) {
          value = '+63' + value.substring(2);
        } else if (value.startsWith('0')) {
          value = '+63' + value.substring(1);
        } else if (!value.startsWith('+')) {
          value = '+63' + value.replace(/^\+?63?/, '');
        }
      }

      const prefix = '+63';
      const rest = value.substring(3).replace(/\D/g, '');
      value = prefix + rest.substring(0, 10);

      this.createFromRoleForm.phone = value;
      this.validateCreateFromRoleContactNumber();
    },

    handleCreateFromRoleContactPaste(event) {
      event.preventDefault();
      let pastedText = (event.clipboardData || window.clipboardData).getData('text').trim();

      if (pastedText.startsWith('+63')) {
        this.createFromRoleForm.phone = pastedText.substring(0, 13);
      } else if (pastedText.startsWith('63')) {
        this.createFromRoleForm.phone = `+${pastedText.substring(0, 12)}`;
      } else if (pastedText.startsWith('0')) {
        this.createFromRoleForm.phone = `+63${pastedText.substring(1, 11)}`;
      } else if (pastedText.startsWith('9')) {
        this.createFromRoleForm.phone = `+63${pastedText.substring(0, 10)}`;
      } else {
        const digits = pastedText.replace(/\D/g, '');
        if (digits.startsWith('63')) {
          this.createFromRoleForm.phone = `+${digits.substring(0, 12)}`;
        } else if (digits.startsWith('0')) {
          this.createFromRoleForm.phone = `+63${digits.substring(1, 11)}`;
        } else {
          this.createFromRoleForm.phone = `+63${digits.substring(0, 10)}`;
        }
      }

      this.validateCreateFromRoleContactNumber();
    },

    validateCreateFromRoleContactNumber() {
      const phone = String(this.createFromRoleForm.phone || '');
      this.createFromRoleContactValid = false;

      if (!phone || phone === '+63') return;
      if (!phone.startsWith('+63')) return;
      if (phone.length !== 13) return;

      const mobileNumber = phone.substring(3);
      if (!mobileNumber.startsWith('9')) return;
      if (!/^\d{10}$/.test(mobileNumber)) return;

      this.createFromRoleContactValid = true;
    },

    resetCreateFromRoleForm() {
      this.createFromRoleForm = {
        first_name: '',
        last_name: '',
        email: '',
        sex: '',
        phone: '+63',
        salary: '',
        role_profile_id: '',
      };
      this.createFromRoleEmailError = '';
      this.createFromRoleEmailSuggestion = '';
      this.createFromRoleEmailAvailable = false;
      this.checkingCreateFromRoleEmail = false;
      this.createFromRoleContactValid = false;
      clearTimeout(this.createFromRoleEmailDebounceTimer);
    },

    async createAccountFromSavedRole() {
      if (!this.createFromRoleForm.role_profile_id) {
        await Swal.fire({
          icon: 'warning',
          title: 'Saved role required',
          text: 'Please select a saved role before creating an account.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      const emailValidation = this.validateCreateFromRoleEmail(this.createFromRoleForm.email);
      if (!emailValidation.valid) {
        await Swal.fire({
          icon: 'warning',
          title: 'Invalid email',
          text: emailValidation.error || 'Please enter a valid email address.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      await this.checkCreateFromRoleEmailAvailability();
      if (this.createFromRoleEmailError) {
        await Swal.fire({
          icon: 'warning',
          title: 'Invalid email',
          text: this.createFromRoleEmailError,
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      this.validateCreateFromRoleContactNumber();
      if (this.createFromRoleForm.phone && this.createFromRoleForm.phone !== '+63' && !this.createFromRoleContactValid) {
        await Swal.fire({
          icon: 'warning',
          title: 'Invalid contact number',
          text: 'Please enter a valid PH mobile number (+639XXXXXXXXX).',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      const confirm = await Swal.fire({
        icon: 'question',
        title: 'Create account from saved role?',
        text: 'This will create the staff account and send generated credentials by email.',
        showCancelButton: true,
        confirmButtonText: 'Create Account',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
      });

      if (!confirm.isConfirmed) return;

      const salaryValue = Number(this.createFromRoleForm.salary);
      if (this.createFromRoleForm.salary === '' || this.createFromRoleForm.salary === null || !Number.isFinite(salaryValue) || salaryValue < 0) {
        await Swal.fire({
          icon: 'warning',
          title: 'Salary required',
          text: 'Please enter a valid monthly salary amount before creating this account.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      this.creatingFromSavedRole = true;
      try {
        await api.post('/rbac/create-account', {
          first_name: this.createFromRoleForm.first_name,
          last_name: this.createFromRoleForm.last_name,
          email: this.createFromRoleForm.email,
          sex: this.createFromRoleForm.sex,
          phone: this.createFromRoleContactValid ? this.createFromRoleForm.phone : null,
          salary: salaryValue,
          role_profile_id: Number(this.createFromRoleForm.role_profile_id),
        });

        await Swal.fire({
          icon: 'success',
          title: 'Account Created',
          text: 'Staff account has been created from saved role. A welcome email was sent with login credentials.',
          confirmButtonColor: '#dc2626',
        });

        this.resetCreateFromRoleForm();
        await this.fetchStaff();
      } catch (error) {
        const message = error.response?.data?.message
          || (error.response?.data?.errors
            ? Object.values(error.response.data.errors)?.[0]?.[0]
            : 'Failed to create account from saved role.');

        await Swal.fire({
          icon: 'error',
          title: 'Creation failed',
          text: message,
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.creatingFromSavedRole = false;
      }
    },

    async loadDepartmentPermissionMatrix() {
      this.loadingDepartmentPermissions = true;
      try {
        const response = await api.get('/users/department-permission-matrix');
        const hiddenModuleKeys = new Set(['attendance', 'calendar_holidays']);
        const allCards = Array.isArray(response.data?.departments)
          ? response.data.departments
          : [];
        this.departmentPermissionCards = allCards.filter((card) => !hiddenModuleKeys.has(card.key));

        const existing = this.createAccountForm.department_permissions || {};
        const next = {};
        this.departmentPermissionCards.forEach((card) => {
          const current = existing[card.key] || {};
          const permState = {};
          (card.permissions || []).forEach((perm) => {
            permState[perm.key] = Boolean(current[perm.key]);
          });
          next[card.key] = permState;
        });
        this.createAccountForm.department_permissions = next;
      } catch (error) {
        console.error('Failed to load department permission matrix:', error);
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Permission Matrix Unavailable</span>',
          text: error.response?.data?.message || 'Unable to load department permission cards right now.',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.loadingDepartmentPermissions = false;
      }
    },

    clearDepartmentPermissionSelections() {
      const next = {};
      this.departmentPermissionCards.forEach((card) => {
        const permState = {};
        (card.permissions || []).forEach((perm) => { permState[perm.key] = false; });
        next[card.key] = permState;
      });
      this.createAccountForm.department_permissions = next;
      this.enforceRequiredModulePermissions();
    },

    selectAllDepartmentPermissions() {
      const next = {};
      this.departmentPermissionCards.forEach((card) => {
        const permState = {};
        (card.permissions || []).forEach((perm) => { permState[perm.key] = true; });
        next[card.key] = permState;
      });
      this.createAccountForm.department_permissions = next;
    },

    normalizeRoleInput(roleName) {
      const normalized = String(roleName || '').trim().toLowerCase().replace(/[\s-]+/g, '_');
      if (normalized === 'front_desk') return 'frontdesk';
      if (normalized === 'human_resources_manager' || normalized === 'human_resource_manager') return 'hr_manager';
      if (normalized === 'human_resources_staff' || normalized === 'human_resource_staff') return 'hr_staff';
      if (normalized === 'hr') return 'hr_staff';
      return normalized;
    },

    getRoleInputLabel(roleName) {
      const role = this.normalizeRoleInput(roleName);
      if (role === 'hr_manager') return 'Employee Management Manager';
      if (role === 'hr_staff') return 'Employee Management Staff';
      if (role === 'frontdesk') return 'Frontdesk';
      if (role === 'finance') return 'Finance';
      if (role === 'manager') return 'Training Center';
      if (role === 'employee') return 'Employee';
      return role;
    },

    setCreateRole(roleName) {
      this.createAccountForm.role_name = this.normalizeRoleInput(roleName);
    },

    async loadAvailableRoleNames() {
      const fallback = ['hr_manager', 'hr_staff', 'manager', 'frontdesk', 'finance', 'employee'];

      try {
        const response = await api.get('/roles-permissions/all-roles');
        const roles = Array.isArray(response.data?.roles) ? response.data.roles : [];
        const blocked = new Set(['admin', 'owner', 'member', 'member_applicant', 'platform_admin', 'super_admin']);
        const names = roles
          .map((role) => this.normalizeRoleInput(role?.name || role))
          .filter((name) => Boolean(name) && !blocked.has(name));

        this.availableRoleNames = Array.from(new Set(names));
      } catch (error) {
        this.availableRoleNames = fallback;
      }

      if (!Array.isArray(this.availableRoleNames) || this.availableRoleNames.length === 0) {
        this.availableRoleNames = fallback;
      }
    },

    getAllowedRoleNames() {
      if (Array.isArray(this.availableRoleNames) && this.availableRoleNames.length > 0) {
        return this.availableRoleNames;
      }

      return ['hr_manager', 'hr_staff', 'manager', 'frontdesk', 'finance', 'employee'];
    },

    getRequiredModulePermissions() {
      return {};
    },

    isDepartmentPermissionRequired(departmentKey, actionKey) {
      const required = this.getRequiredModulePermissions();
      return Boolean(required?.[departmentKey]?.includes(actionKey));
    },

    enforceRequiredModulePermissions() {
      const required = this.getRequiredModulePermissions();
      const current = { ...(this.createAccountForm.department_permissions || {}) };

      Object.entries(required).forEach(([moduleKey, actions]) => {
        const moduleState = { ...(current[moduleKey] || {}) };
        actions.forEach((action) => {
          moduleState[action] = true;
        });
        current[moduleKey] = moduleState;
      });

      this.createAccountForm.department_permissions = current;
    },

    isDepartmentActionChecked(departmentKey, action) {
      return Boolean(this.createAccountForm.department_permissions?.[departmentKey]?.[action]);
    },

    isDepartmentFullAccess(departmentKey) {
      return Boolean(this.createAccountForm.department_permissions?.[departmentKey]?.approve_reject);
    },

    toggleDepartmentFullAccess(departmentKey, checked) {
      this.toggleDepartmentAction(departmentKey, 'approve_reject', checked);
    },

    toggleDepartmentAction(departmentKey, action, checked) {
      // Get the card for this department to initialize all permission keys
      const card = (this.departmentPermissionCards || []).find((c) => c.key === departmentKey);
      const allActionKeys = card ? card.permissions.map((p) => p.key) : [];

      const current = this.createAccountForm.department_permissions?.[departmentKey] || {};
      
      // Initialize all action keys to false if not present
      const initialized = {};
      allActionKeys.forEach((key) => {
        initialized[key] = current[key] ?? false;
      });

      const updated = {
        ...initialized,
        [action]: Boolean(checked),
      };

      if (action === 'manage' && checked) {
        updated.view = true;
      }

      if (action === 'approve_reject' && checked) {
        updated.view = true;
        updated.manage = true;
      }

      if (action === 'view' && !checked) {
        updated.manage = false;
        updated.approve_reject = false;
      }

      if (action === 'manage' && !checked) {
        updated.approve_reject = false;
      }

      this.createAccountForm.department_permissions = {
        ...(this.createAccountForm.department_permissions || {}),
        [departmentKey]: updated,
      };

      this.enforceRequiredModulePermissions();
    },

    getSelectedDepartmentAccessRoles() {
      const hasModuleSelection = Object.values(this.createAccountForm.department_permissions || {})
        .some((actions) => Boolean(actions?.view || actions?.manage || actions?.approve_reject));

      if (!hasModuleSelection) {
        return [];
      }

      const role = this.normalizeRoleInput(this.createAccountForm.role_name);
      if (!role) return [];
      return [role];
    },

    getSelectedDepartmentPermissionIds() {
      const ids = [];
      const matrixByKey = Object.fromEntries(
        (this.departmentPermissionCards || []).map((card) => [card.key, card])
      );

      Object.entries(this.createAccountForm.department_permissions || {}).forEach(([departmentKey, actions]) => {
        const card = matrixByKey[departmentKey];
        if (!card || !Array.isArray(card.permissions)) return;

        card.permissions.forEach((perm) => {
          if (actions?.[perm.key] && perm.id) {
            ids.push(perm.id);
          }
        });
      });

      return Array.from(new Set(ids));
    },

    hasDepartmentActionPermission(departmentKey, action) {
      const department = String(departmentKey || '').toLowerCase();
      const normalizedAction = String(action || '').toLowerCase();
      const aliases = {
        view: ['view', 'access'],
        manage: ['manage'],
        approve_reject: ['approve_reject', 'full_access'],
      };

      const actionKeys = aliases[normalizedAction] || [normalizedAction];
      return actionKeys.some((key) => this.userPermissionNames.includes(`${department}_${key}`));
    },

    isDepartmentActive(departmentKey) {
      const selected = this.createAccountForm.department_permissions?.[departmentKey] || {};
      return Boolean(selected.view || selected.manage || selected.approve_reject);
    },

    getDepartmentActionHint(actionKey) {
      const hints = {
        view: 'Read-only access to this module',
        manage: 'Create, update, and operational actions',
        approve_reject: 'Approve and reject sensitive actions',
      };

      return hints[actionKey] || 'Module permission';
    },

    getDepartmentDescription(departmentKey) {
      const descriptions = {
        human_resources: 'Handle daily Employee Management operations - view employee records, attendance tracking, and payroll (read-only)',
        hr_management: 'Supervise Employee Management operations - create Employee Management staff, manage payroll, approve leave requests, and handle overtime',
        training: 'Schedule and manage training sessions and participant activities',
        management: 'Oversee operations, staff, and attendance at facility level',
        finance: 'Handle financial reports, transactions, and payroll management',
        front_desk: 'Process member applications and manage announcements',
        operations: 'Manage facility operations and maintenance',
      };
      return descriptions[departmentKey] || 'Department access';
    },

    getDepartmentDashboard(departmentKey) {
      const dashboards = {
        human_resources: 'Employee Management',
        hr_management: 'Employee Management Manager Dashboard',
        training: 'Employee Dashboard',
        management: 'Training Dashboard',
        finance: 'Finance',
        front_desk: 'Frontdesk Dashboard',
        operations: 'Employee Dashboard',
      };
      return dashboards[departmentKey] || 'Dashboard';
    },

    resetCreateAccountForm() {
      this.createAccountForm = {
        first_name: '',
        last_name: '',
        email: '',
        sex: '',
        role_name: '',
        salary: '',
        roles: [],
        department_permissions: {},
      };

      this.departmentPermissionCards.forEach((card) => {
        const permState = {};
        (card.permissions || []).forEach((perm) => { permState[perm.key] = false; });
        this.createAccountForm.department_permissions[card.key] = permState;
      });

      this.enforceRequiredModulePermissions();
    },

    handleHrRoleSelection(chosenRole) {
      const roles = Array.isArray(this.createAccountForm.roles)
        ? [...this.createAccountForm.roles]
        : [];

      if (chosenRole === 'hr_manager' && roles.includes('hr_manager')) {
        this.createAccountForm.roles = roles;
        return;
      }

      if (chosenRole === 'hr_staff' && roles.includes('hr_staff')) {
        this.createAccountForm.roles = roles;
      }
    },

    async createAccountWithRoles() {
      if (!this.createAccountForm.first_name || !this.createAccountForm.last_name || !this.createAccountForm.email || !this.createAccountForm.sex) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Missing Information</span>',
          html: '<span style="color: #6b7280;">Please fill in all required fields, including gender.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      const salaryValue = Number(this.createAccountForm.salary);
      if (this.createAccountForm.salary === '' || this.createAccountForm.salary === null || !Number.isFinite(salaryValue) || salaryValue < 0) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Salary Required</span>',
          html: '<span style="color: #6b7280;">Please provide a valid monthly salary amount before creating this account.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      const typedRole = this.normalizeRoleInput(this.createAccountForm.role_name);
      if (!typedRole) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Role Required</span>',
          html: '<span style="color: #6b7280;">Please type a role before creating the account.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      const reservedRoleNames = new Set(['admin', 'owner', 'member', 'member_applicant', 'platform_admin', 'super_admin']);
      const hasInvalidFormat = !/^[a-z0-9_]{2,50}$/.test(typedRole);
      if (reservedRoleNames.has(typedRole) || hasInvalidFormat) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Invalid Role</span>',
          html: '<span style="color: #6b7280;">Use 2-50 characters: lowercase letters, numbers, or underscore. Reserved roles are not allowed.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      this.enforceRequiredModulePermissions();
      const selectedAccessRoles = [typedRole];
      if (selectedAccessRoles.length === 0) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">No Module Permission Selected</span>',
          html: '<span style="color: #6b7280;">Enable at least View in one module before creating this account.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      // Validate role-based creation hierarchy
      const normalizedRoles = selectedAccessRoles.map((r) => String(r || '').toLowerCase());
      const isCreatingDirectHrStaff = normalizedRoles.includes('hr_staff') && !normalizedRoles.includes('hr_manager');
      if (this.isOwner && isCreatingDirectHrStaff) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Cannot Create Employee Management Staff Account</span>',
          html: '<span style="color: #6b7280;">Owners cannot create Employee Management Staff accounts directly. Create a Employee Management Manager first, then a Employee Management Manager can create Employee Management Staff.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      const creatorRole = String(this.user?.role || '').toLowerCase();
      if (creatorRole === 'hr_manager') {
        const allowedRoles = ['hr_staff'];
        const invalidRoles = normalizedRoles.filter((r) => !allowedRoles.includes(r));
        if (invalidRoles.length > 0) {
          await Swal.fire({
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
            title: '<span style="color: #dc2626;">Invalid Role Selection</span>',
            html: '<span style="color: #6b7280;">Employee Management Managers can only create Employee Management Staff accounts. Other roles cannot be assigned.</span>',
            confirmButtonColor: '#dc2626',
            background: '#ffffff',
            color: '#111827',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
          });
          return;
        }
      }

      const primaryRole = selectedAccessRoles[0] || 'employee';
      const rolesToSend = Array.from(new Set([...selectedAccessRoles, primaryRole]));
      const selectedPermissionIds = this.getSelectedDepartmentPermissionIds();

      this.creatingStaffAccount = true;
      try {
        const response = await api.post('/staff/create-with-roles', {
          first_name: this.createAccountForm.first_name,
          last_name: this.createAccountForm.last_name,
          email: this.createAccountForm.email,
          sex: this.createAccountForm.sex,
          position: null,
          department: null,
          salary: salaryValue,
          roles: rolesToSend,
          permissions: selectedPermissionIds,
        });

        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Account Created!</span>',
          html: `
            <div class="text-left">
              <p class="mb-2">Staff account created for <strong>${response.data.user.first_name} ${response.data.user.last_name}</strong>.</p>
              <p class="text-sm text-gray-600">A welcome email with their temporary password and login instructions has been sent to <strong>${this.createAccountForm.email}</strong>.</p>
              <p class="mt-2 text-xs text-gray-500">They will be prompted to change their password on first login.</p>
            </div>
          `,
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });

        this.resetCreateAccountForm();
        await this.fetchStaff();
      } catch (error) {
        let errorMessage = 'Failed to create staff account.';
        if (error.response?.data?.message) {
          errorMessage = error.response.data.message;
          if (errorMessage === 'Failed to create staff account.' && error.response?.data?.error) {
            errorMessage = `${errorMessage} (${error.response.data.error})`;
          }
        } else if (error.response?.data?.errors) {
          const errorValues = Object.values(error.response.data.errors);
          errorMessage = errorValues.length ? errorValues[0][0] : errorMessage;
        } else if (error.response?.data?.error) {
          errorMessage = error.response.data.error;
        }

        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Account Creation Failed</span>',
          text: errorMessage,
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.creatingStaffAccount = false;
      }
    },

    async loadOwnerHrOverview() {
      if (!this.isOwner) return;

      await Promise.all([
        this.fetchStaff(),
        api.get('/hr/leave-requests')
          .then((response) => {
            this.ownerLeaveRequests = Array.isArray(response.data) ? response.data : (response.data?.data || []);
          })
          .catch(() => {
            this.ownerLeaveRequests = [];
          }),
        api.get('/hr/payroll')
          .then((response) => {
            this.ownerPayrollRecords = Array.isArray(response.data) ? response.data : (response.data?.data || []);
          })
          .catch(() => {
            this.ownerPayrollRecords = [];
          }),
      ]);
    },
    async loadOwnerFinanceOverview() {
      if (!this.isOwner) return;
      await Promise.all([
        this.loadMembershipPayments(),
        this.loadOwnerPayrollQueue(),
      ]);
      this.scheduleOwnerFinanceChartRender();
    },
    ownerPayrollEmployeeName(row) {
      return row?.employee?.name
        || row?.employee_name
        || row?.employee?.full_name
        || row?.employee?.first_name
        || '-';
    },
    async loadOwnerPayrollQueue() {
      if (!this.isOwner) return;
      this.ownerPayrollQueueLoading = true;
      try {
        const response = await api.get('/hr/payroll/approval-queue');
        this.ownerPayrollQueue = Array.isArray(response.data) ? response.data : (response.data?.data || []);
      } catch (error) {
        this.ownerPayrollQueue = [];
      } finally {
        this.ownerPayrollQueueLoading = false;
      }
    },
    async submitOwnerPayrollDecision(row, decision) {
      if (!row) return;

      const isApprove = decision === 'approve';
      const confirm = await Swal.fire({
        icon: isApprove ? 'question' : 'warning',
        title: isApprove ? 'Release payroll now?' : 'Reject payroll row?',
        text: isApprove
          ? `This will release payroll for ${this.ownerPayrollEmployeeName(row)} (${row.pay_period || '-'}) and make it visible in employee payslips.`
          : `This will reject payroll for ${this.ownerPayrollEmployeeName(row)} (${row.pay_period || '-'}).`,
        showCancelButton: true,
        confirmButtonText: isApprove ? 'Release' : 'Reject',
        confirmButtonColor: isApprove ? '#059669' : '#dc2626',
        cancelButtonText: 'Cancel',
      });

      if (!confirm.isConfirmed) return;

      this.ownerPayrollDecisionBusy = true;
      try {
        const response = await api.post('/hr/payroll/owner-review', {
          employee_id: row.employee_id,
          pay_period: row.pay_period,
          decision,
        });

        await Swal.fire({
          icon: 'success',
          title: isApprove ? 'Payroll released' : 'Payroll rejected',
          text: response.data?.message || (isApprove ? 'Payroll released successfully.' : 'Payroll rejected successfully.'),
          confirmButtonColor: '#dc2626',
        });

        await this.loadOwnerPayrollQueue();
        await this.loadOwnerHrOverview();
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: isApprove ? 'Release failed' : 'Reject failed',
          text: error.response?.data?.error || error.response?.data?.message || 'Unable to process owner payroll decision.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.ownerPayrollDecisionBusy = false;
      }
    },
    async loadOwnerFrontdeskOverview() {
      if (!this.isOwner) return;
      await this.loadMembershipApplications();
    },
    goToHR() {
      this.$router.push({ path: '/role-dashboard', query: { from: 'dashboard', tab: 'employee-management' } });
    },
    goToFinance() {
      if (this.isOwner) {
        this.setActiveTab('owner-finance');
        return;
      }
      this.$router.push({ path: '/role-dashboard', query: { from: 'dashboard', tab: 'finance' } });
    },
    async goToDashboard(dashboard) {
      const target = typeof dashboard === 'string' ? { path: dashboard, accessible: true } : dashboard;
      if (!target?.path) return;

      if (!target.accessible) {
        await Swal.fire({
          icon: 'warning',
          title: 'Access denied',
          text: 'You are not assigned to this role dashboard.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      this.$router.push(target.path);
    },
    
    // Location pinning methods
    async loadLeaflet() {
      if (this.leafletPromise) return this.leafletPromise;

      this.leafletPromise = new Promise((resolve, reject) => {
        if (window.L) {
          // Reconfigure icons even if L exists
          delete window.L.Icon.Default.prototype._getIconUrl;
          window.L.Icon.Default.mergeOptions({
            iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
            iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
          });
          resolve(window.L);
          return;
        }

        // Load CSS first
        const cssId = 'leaflet-css';
        let cssLoaded = false;
        
        if (!document.getElementById(cssId)) {
          const link = document.createElement('link');
          link.id = cssId;
          link.rel = 'stylesheet';
          link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
          link.onload = () => { cssLoaded = true; };
          document.head.appendChild(link);
        } else {
          cssLoaded = true;
        }

        // Wait a bit for CSS to load, then load JS
        const loadScript = () => {
          const script = document.createElement('script');
          script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
          script.async = true;
          script.onload = () => {
            // Fix default marker icon paths for Webpack/Vite bundler
            const L = window.L;
            delete L.Icon.Default.prototype._getIconUrl;
            L.Icon.Default.mergeOptions({
              iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
              iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
              shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
            });
            resolve(L);
          };
          script.onerror = () => reject(new Error('Failed to load map library'));
          document.body.appendChild(script);
        };

        if (cssLoaded) {
          loadScript();
        } else {
          setTimeout(loadScript, 100);
        }
      });

      return this.leafletPromise;
    },

    async initLocationMap() {
      // Load Leaflet library first
      try {
        await this.loadLeaflet();
      } catch (error) {
        console.error('Failed to load map library:', error);
        Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Map Error</span>',
          html: '<span style="color: #6b7280;">Failed to load map library. Please refresh the page.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      const L = window.L;
      const trainingCenterIcon = createBuildingMapIcon(L);
      const canEditLocation = this.isOwner;

      // Destroy existing map if any
      if (this.locationMap) {
        this.locationMap.remove();
        this.locationMap = null;
        this.locationMarker = null;
        this.locationBoundary = null;
      }

      const mapElement = document.getElementById('owner-location-map');
      if (!mapElement) return;

      // Get training center info
      const trainingCenter = this.resolvedTrainingCenter;
      if (!trainingCenter) {
        Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">No Training Center</span>',
          html: '<span style="color: #6b7280;">Training center information not found.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      // Geocode the registered barangay to get the center point
      const barangay = trainingCenter.barangay || '';
      const city = trainingCenter.city || '';
      
      if (!barangay || !city) {
        Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Incomplete Address</span>',
          html: '<span style="color: #6b7280;">Please ensure your training center has a registered barangay and city.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      // Show loading
      Swal.fire({
        title: '<span style="color: #3b82f6;">Loading Map... 🗺️</span>',
        html: '<span style="color: #6b7280;">Geocoding your registered area</span>',
        background: '#ffffff',
        color: '#111827',
        customClass: { popup: 'rounded-2xl' },
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        },
      });

      try {
        // Geocode the barangay center
        this.barangayCenter = await this.geocodeAddress(`${barangay}, ${city}, Philippines`);
        
        if (!this.barangayCenter) {
          Swal.fire({
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
            title: '<span style="color: #dc2626;">Geocoding Failed</span>',
            text: `Unable to find coordinates for ${barangay}, ${city}. Please ensure your registered address is correct.`,
            confirmButtonColor: '#dc2626',
            background: '#ffffff',
            color: '#111827',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
          });
          return;
        }

        Swal.close();
      } catch (error) {
        Swal.close();
        Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Error</span>',
          html: '<span style="color: #6b7280;">Failed to geocode your registered area. Please try again.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        console.error(error);
        return;
      }

      // Get current coordinates from training center or use barangay center
      let initialLat = this.barangayCenter.lat;
      let initialLng = this.barangayCenter.lng;
      
      // Store current location
      if (trainingCenter?.lat && trainingCenter?.lng) {
        const dbLat = parseFloat(trainingCenter.lat);
        const dbLng = parseFloat(trainingCenter.lng);
        
        // Validate that stored coordinates are within allowed boundary
        const distance = this.calculateDistance(
          this.barangayCenter.lat,
          this.barangayCenter.lng,
          dbLat,
          dbLng
        );
        
        if (distance <= this.allowedRadius) {
          this.currentLocation.lat = dbLat;
          this.currentLocation.lng = dbLng;
          initialLat = dbLat;
          initialLng = dbLng;
        }
      }

      // Initialize map centered on barangay or current location
      this.locationMap = L.map('owner-location-map').setView([initialLat, initialLng], 15);

      // Add OSM tile layer
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
      }).addTo(this.locationMap);

      // Draw boundary circle around barangay center
      this.locationBoundary = L.circle([this.barangayCenter.lat, this.barangayCenter.lng], {
        color: '#3b82f6',
        fillColor: '#3b82f6',
        fillOpacity: 0.1,
        radius: this.allowedRadius,
        weight: 2,
      }).addTo(this.locationMap);

      // Add center marker for barangay
      L.marker([this.barangayCenter.lat, this.barangayCenter.lng], {
        icon: L.divIcon({
          className: 'barangay-center-marker',
          html: '<div style="background: #3b82f6; color: white; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; white-space: nowrap;">📍 ' + barangay + '</div>',
          iconSize: [120, 30],
          iconAnchor: [60, 15],
        }),
      }).addTo(this.locationMap);

      // Add marker if current location exists
      if (this.currentLocation.lat && this.currentLocation.lng) {
        this.locationMarker = L.marker([this.currentLocation.lat, this.currentLocation.lng], {
          draggable: canEditLocation,
          icon: trainingCenterIcon,
        }).addTo(this.locationMap);

        if (canEditLocation) {
          this.locationMarker.on('dragend', (e) => {
          const latLng = e.target.getLatLng();
          
          // Validate within boundary
          const distance = this.calculateDistance(
            this.barangayCenter.lat,
            this.barangayCenter.lng,
            latLng.lat,
            latLng.lng
          );
          
          if (distance > this.allowedRadius) {
            Swal.fire({
              iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
              title: '<span style="color: #d97706;">Outside Allowed Area</span>',
              text: `You can only pin your location within ${barangay}. The marker has been moved back.`,
              confirmButtonColor: '#dc2626',
              background: '#ffffff',
              color: '#111827',
              customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
            });
            
            // Move marker back to previous position
            this.locationMarker.setLatLng([this.currentLocation.lat, this.currentLocation.lng]);
          } else {
            this.currentLocation.lat = latLng.lat;
            this.currentLocation.lng = latLng.lng;
          }
          });
        }
      }

      // Add click event to place marker (with boundary validation)
      if (!canEditLocation) return;

      this.locationMap.on('click', (e) => {
        // Validate within boundary
        const distance = this.calculateDistance(
          this.barangayCenter.lat,
          this.barangayCenter.lng,
          e.latlng.lat,
          e.latlng.lng
        );
        
        if (distance > this.allowedRadius) {
          Swal.fire({
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
            title: '<span style="color: #d97706;">Outside Allowed Area</span>',
            text: `You can only pin your location within your registered barangay: ${barangay}. Please click within the blue highlighted area.`,
            confirmButtonColor: '#dc2626',
            background: '#ffffff',
            color: '#111827',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
          });
          return;
        }

        this.currentLocation.lat = e.latlng.lat;
        this.currentLocation.lng = e.latlng.lng;

        // Remove existing marker if any
        if (this.locationMarker) {
          this.locationMap.removeLayer(this.locationMarker);
        }

        // Add new marker
        this.locationMarker = L.marker([e.latlng.lat, e.latlng.lng], {
          draggable: true,
          icon: trainingCenterIcon,
        }).addTo(this.locationMap);

        this.locationMarker.on('dragend', (dragEvent) => {
          const latLng = dragEvent.target.getLatLng();
          
          // Validate within boundary
          const dragDistance = this.calculateDistance(
            this.barangayCenter.lat,
            this.barangayCenter.lng,
            latLng.lat,
            latLng.lng
          );
          
          if (dragDistance > this.allowedRadius) {
            Swal.fire({
              iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
              title: '<span style="color: #d97706;">Outside Allowed Area</span>',
              text: `You can only pin your location within ${barangay}. The marker has been moved back.`,
              confirmButtonColor: '#dc2626',
              background: '#ffffff',
              color: '#111827',
              customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
            });
            
            // Move marker back to current location
            this.locationMarker.setLatLng([this.currentLocation.lat, this.currentLocation.lng]);
          } else {
            this.currentLocation.lat = latLng.lat;
            this.currentLocation.lng = latLng.lng;
          }
        });
      });
    },

    getDescriptionForSport(sport) {
      const descriptions = {
        'Aikido': 'Learn the Japanese martial art of Aikido, focusing on harmony and efficient use of energy.',
        'Boxing': 'Professional and recreational boxing training with expert coaches. Develop technique, speed, and endurance.',
        'Brazilian Jiu-Jitsu': 'Master the art of Brazilian Jiu-Jitsu with ground fighting techniques and submissions.',
        'Judo': 'Traditional Japanese martial art emphasizing throws and grappling techniques.',
        'Karate': 'Learn Karate, a striking martial art focusing on punches, kicks, and discipline.',
        'Kendo': 'Japanese martial art of sword fighting using bamboo swords and protective gear.',
        'Kickboxing': 'Dynamic combat sport combining boxing with kicks from various martial arts.',
        'Kung Fu': 'Traditional Chinese martial art with diverse styles and techniques.',
        'Muay Thai': 'Thai striking art using fists, elbows, knees, and shins. Known as "the art of eight limbs."',
        'MMA': 'Mixed Martial Arts combining techniques from boxing, wrestling, judo, and various martial arts.',
        'Taekwondo': 'Korean martial art known for high and fast kicks and dynamic techniques.',
        'Wrestling': 'Combat sport focusing on grappling and takedown techniques.',
        'Wushu': 'Chinese martial arts with both traditional and modern competitive forms.',
      };
      
      return descriptions[sport] || `Training and classes in ${sport}`;
    },

    getCityProvince(city) {
      // Comprehensive mapping of all Cavite cities and municipalities
      const cityProvinceMap = {
        // All Cavite Cities
        'bacoor': 'Cavite',
        'cavite city': 'Cavite',
        'dasmariñas': 'Cavite',
        'dasmarinas': 'Cavite', // Alternative spelling
        'imus': 'Cavite',
        'kawit': 'Cavite',
        'maragondon': 'Cavite',
        'rosario': 'Cavite',
        'tagaytay': 'Cavite',
        'trece martires': 'Cavite',
        
        // All Cavite Municipalities
        'aguinaldo': 'Cavite',
        'amadeo': 'Cavite',
        'general trias': 'Cavite',
        'indang': 'Cavite',
        'magallanes': 'Cavite',
        'naic': 'Cavite',
        'noveleta': 'Cavite',
        'silang': 'Cavite',
        'teresa': 'Cavite',
        'sungay': 'Cavite',
      };
      
      const lowerCity = (city || '').toLowerCase().trim();
      return cityProvinceMap[lowerCity] || 'Cavite'; // Default to Cavite if city not found
    },

    async geocodeAddress(address) {
      try {
        await this.sleep(450);
        
        // Try with the full address first (barangay, city, province)
        let url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=ph&q=${encodeURIComponent(address)}`;
        let res = await fetch(url, {
          headers: {
            Accept: 'application/json',
            'Accept-Language': 'en',
          },
        });
        
        if (!res.ok) return null;
        
        let data = await res.json();
        
        // If exact address doesn't work, try with just city + province
        if (!Array.isArray(data) || data.length === 0) {
          const trainingCenter = this.resolvedTrainingCenter;
          if (trainingCenter && trainingCenter.city) {
            const province = this.getCityProvince(trainingCenter.city);
            const fallbackAddress = `${trainingCenter.city}, ${province}, Philippines`;
            
            console.warn(`Exact address not found. Falling back to: ${fallbackAddress}`);
            
            url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=ph&q=${encodeURIComponent(fallbackAddress)}`;
            res = await fetch(url, {
              headers: {
                Accept: 'application/json',
                'Accept-Language': 'en',
              },
            });
            
            if (!res.ok) return null;
            data = await res.json();
          }
        }
        
        // If city search doesn't work, try with just the province
        if ((!Array.isArray(data) || data.length === 0)) {
          console.warn(`City not found. Falling back to province level.`);
          
          url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=ph&q=${encodeURIComponent('Cavite, Philippines')}`;
          res = await fetch(url, {
            headers: {
              Accept: 'application/json',
              'Accept-Language': 'en',
            },
          });
          
          if (!res.ok) return null;
          data = await res.json();
        }
        
        if (!Array.isArray(data) || data.length === 0) return null;
        
        const lat = Number(data[0].lat);
        const lng = Number(data[0].lon);
        
        if (Number.isNaN(lat) || Number.isNaN(lng)) return null;
        
        return { lat, lng };
      } catch (error) {
        console.error('Geocoding error:', error);
        return null;
      }
    },

    sleep(ms) {
      return new Promise((resolve) => setTimeout(resolve, ms));
    },

    calculateDistance(lat1, lng1, lat2, lng2) {
      // Haversine formula to calculate distance in meters
      const R = 6371e3; // Earth's radius in meters
      const φ1 = lat1 * Math.PI / 180;
      const φ2 = lat2 * Math.PI / 180;
      const Δφ = (lat2 - lat1) * Math.PI / 180;
      const Δλ = (lng2 - lng1) * Math.PI / 180;

      const a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
                Math.cos(φ1) * Math.cos(φ2) *
                Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
      const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

      return R * c; // Distance in meters
    },

    useCurrentLocation() {
      if (!this.isOwner) {
        return;
      }

      if (!navigator.geolocation) {
        Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Geolocation Not Supported</span>',
          html: '<span style="color: #6b7280;">Your browser does not support geolocation.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      if (!this.barangayCenter) {
        Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Map Not Ready</span>',
          html: '<span style="color: #6b7280;">Please wait for the map to finish loading.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      navigator.geolocation.getCurrentPosition(
        (position) => {
          const L = window.L;
          const trainingCenterIcon = createBuildingMapIcon(L);
          const lat = position.coords.latitude;
          const lng = position.coords.longitude;

          // Validate that current location is within allowed boundary
          const distance = this.calculateDistance(
            this.barangayCenter.lat,
            this.barangayCenter.lng,
            lat,
            lng
          );

          if (distance > this.allowedRadius) {
            const trainingCenter = this.resolvedTrainingCenter;
            const barangay = trainingCenter?.barangay || 'your registered barangay';
            
            Swal.fire({
              iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
              title: '<span style="color: #d97706;">Location Outside Allowed Area</span>',
              text: `Your current location is outside ${barangay}. You can only pin locations within your registered barangay area (shown in blue).`,
              confirmButtonColor: '#dc2626',
              background: '#ffffff',
              color: '#111827',
              customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
            });
            return;
          }

          this.currentLocation.lat = lat;
          this.currentLocation.lng = lng;

          if (this.locationMap) {
            this.locationMap.setView([lat, lng], 17);

            // Remove existing marker if any
            if (this.locationMarker) {
              this.locationMap.removeLayer(this.locationMarker);
            }

            // Add new marker
            this.locationMarker = L.marker([lat, lng], {
              draggable: true,
              icon: trainingCenterIcon,
            }).addTo(this.locationMap);

            this.locationMarker.on('dragend', (e) => {
              const latLng = e.target.getLatLng();
              
              // Validate within boundary
              const dragDistance = this.calculateDistance(
                this.barangayCenter.lat,
                this.barangayCenter.lng,
                latLng.lat,
                latLng.lng
              );
              
              if (dragDistance > this.allowedRadius) {
                const trainingCenter = this.resolvedTrainingCenter;
                const barangay = trainingCenter?.barangay || 'your registered barangay';
                
                Swal.fire({
                  iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
                  title: '<span style="color: #d97706;">Outside Allowed Area</span>',
                  text: `You can only pin your location within ${barangay}. The marker has been moved back.`,
                  confirmButtonColor: '#dc2626',
                  background: '#ffffff',
                  color: '#111827',
                  customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
                });
                
                // Move marker back to current location
                this.locationMarker.setLatLng([this.currentLocation.lat, this.currentLocation.lng]);
              } else {
                this.currentLocation.lat = latLng.lat;
                this.currentLocation.lng = latLng.lng;
              }
            });
          }
        },
        (error) => {
          Swal.fire({
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
            title: '<span style="color: #dc2626;">Location Error</span>',
            html: '<span style="color: #6b7280;">Unable to get your current location. Please check your browser permissions.</span>',
            confirmButtonColor: '#dc2626',
            background: '#ffffff',
            color: '#111827',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
          });
          console.error(error);
        }
      );
    },

    async saveLocation() {
      if (!this.isOwner) {
        return;
      }

      if (!this.currentLocation.lat || !this.currentLocation.lng) {
        Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">No Location Set</span>',
          html: '<span style="color: #6b7280;">Please click on the map to set your location first.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      this.locationSaving = true;
      try {
        await api.post('/training-center/update-location', {
          lat: this.currentLocation.lat,
          lng: this.currentLocation.lng,
        });

        Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Location Saved</span>',
          html: '<span style="color: #6b7280;">Your training center location has been updated successfully.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });

        // Update user data
        if (this.user?.training_center) {
          this.user.training_center.lat = this.currentLocation.lat;
          this.user.training_center.lng = this.currentLocation.lng;
        } else if (this.user?.belongs_to_training_center) {
          this.user.belongs_to_training_center.lat = this.currentLocation.lat;
          this.user.belongs_to_training_center.lng = this.currentLocation.lng;
        }
      } catch (error) {
        console.error('Failed to save location:', error);
        Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Save Failed</span>',
          text: error.response?.data?.message || 'Failed to save location. Please try again.',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.locationSaving = false;
      }
    },

    handleProfileUpdated(data) {
      if (!data) return;
      this.user = { ...this.user, ...data };
    },

    handlePhotoUpdated(photo) {
      if (this.user) this.user = { ...this.user, profile_photo: photo };
    },

    async logout() {
      const result = await Swal.fire({
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>',
        title: '<span style="color: #dc2626;">Logout</span>',
        html: '<span style="color: #6b7280;">Are you sure you want to logout?</span>',
        showCancelButton: true,
        confirmButtonText: 'Yes, Logout',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
        reverseButtons: true,
        background: '#ffffff',
        color: '#111827',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' },
      });

      if (result.isConfirmed) {
        localStorage.removeItem('token');
        
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Logged Out Successfully</span>',
          html: '<span style="color: #6b7280;">You have been logged out. See you next time!</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          timer: 1500,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });

        this.$router.push('/');
      }
    },
    goBackToEmployee() {
      const role = normalizeRole(this.user);
      const destination = role === 'employee'
        ? '/employee'
        : getDesignatedDashboardPath(this.user);
      this.$router.push(destination);
    },
  },
};
</script>

<style scoped>
/* ============================================
   CombatPro SaaS Creative Design System
   Dark Sidebar + Frosted Glass Content
   ============================================ */

/* Dark sidebar scrollbar */
.sidebar-nav::-webkit-scrollbar { width: 3px; }
.sidebar-nav::-webkit-scrollbar-track { background: transparent; }
.sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 2px; }
.sidebar-nav::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.15); }

/* Content area scrollbar */
nav::-webkit-scrollbar { width: 4px; }
nav::-webkit-scrollbar-track { background: transparent; }
nav::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 2px; }
nav::-webkit-scrollbar-thumb:hover { background: #d1d5db; }

/* Smooth transitions */
a, button { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }

/* Card hover micro-interaction */
.group:hover .group-hover\:opacity-100 { opacity: 1; }

/* Count-up animation */
@keyframes countUp {
  from { opacity: 0; transform: translateY(8px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Stat card number pulse on load */
@keyframes numberReveal {
  0% { opacity: 0; transform: scale(0.95) translateY(4px); }
  60% { opacity: 1; transform: scale(1.02) translateY(-1px); }
  100% { opacity: 1; transform: scale(1) translateY(0); }
}

.group h3 { animation: numberReveal 0.6s cubic-bezier(0.16, 1, 0.3, 1) both; }
.group:nth-child(1) h3 { animation-delay: 0.05s; }
.group:nth-child(2) h3 { animation-delay: 0.1s; }
.group:nth-child(3) h3 { animation-delay: 0.15s; }
.group:nth-child(4) h3 { animation-delay: 0.2s; }

/* Modal backdrop animation */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.fixed.inset-0 { animation: fadeIn 0.25s ease-out; }

/* Fade transition */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, max-height 0.3s ease;
}
.fade-enter-from, .fade-leave-to {
  opacity: 0; max-height: 0;
}
.fade-enter-to, .fade-leave-from {
  opacity: 1; max-height: 500px;
}

/* Loading spinner */
@keyframes spin { to { transform: rotate(360deg); } }
.animate-spin { animation: spin 1s linear infinite; }

/* Header gradient line shimmer */
header .absolute.inset-x-0 {
  background-size: 200% 100%;
  animation: shimmer 6s ease-in-out infinite;
}
@keyframes shimmer {
  0%, 100% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
}
</style>

