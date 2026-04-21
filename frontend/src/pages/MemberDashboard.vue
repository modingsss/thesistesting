<template>
  <div class="member-dashboard min-h-screen overflow-x-hidden bg-[#f8f9fc]">
    <!-- Ambient background glow -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
      <div class="absolute -top-40 right-1/4 h-[500px] w-[600px] rounded-full bg-red-500/[0.04] blur-[160px]"></div>
      <div class="absolute bottom-0 left-1/3 h-[400px] w-[500px] rounded-full bg-blue-400/[0.03] blur-[140px]"></div>
    </div>

    <!-- ══════════════ MOBILE OVERLAY ══════════════ -->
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

    <!-- ══════════════ SIDEBAR ══════════════ -->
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
          <div class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-red-500 to-red-700 shadow-lg shadow-red-600/30 ring-1 ring-white/10 flex-shrink-0">
            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <div class="text-sm font-black tracking-tight text-white">COMBATPRO</div>
            <div class="text-[8px] font-bold uppercase tracking-[0.3em] text-red-400">Member Portal</div>
          </div>
          <!-- Close button for mobile -->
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
        <nav class="sidebar-nav flex-1 space-y-1 overflow-y-auto px-3 pt-2">
          <button
            @click="switchSection('attendance'); sidebarOpen = false"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeSection === 'attendance'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span class="truncate">Attendance</span>
          </button>

          <button
            @click="switchSection('dashboard'); sidebarOpen = false"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeSection === 'dashboard'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 6h18M3 14h18M3 18h18" />
            </svg>
            <span class="truncate">Dashboard</span>
          </button>

          <button
            @click="switchSection('activity'); sidebarOpen = false"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeSection === 'activity'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="truncate">Member Activity</span>
          </button>

          <button
            @click="switchSection('features'); sidebarOpen = false"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeSection === 'features'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
            <span class="truncate">My Training</span>
          </button>
        </nav>

        <!-- Sidebar Footer -->
        <div class="relative p-4 border-t border-white/[0.06]">
          <button
            @click="switchSection('settings'); sidebarOpen = false"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeSection === 'settings'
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

    <!-- ════���═════════ MAIN CONTENT AREA ══════════════ -->
    <div class="lg:ml-64 flex flex-col min-h-screen">

      <!-- HEADER -->
      <header class="relative bg-white/80 backdrop-blur-xl border-b border-gray-200/60 sticky top-0 z-30">
        <div class="absolute inset-x-0 bottom-0 h-[2px] bg-gradient-to-r from-transparent via-red-500/40 to-transparent"></div>
        <div class="px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
          <div class="flex items-center justify-between gap-3">
            <!-- Left: Hamburger + Title -->
            <div class="flex items-center gap-3 min-w-0">
              <!-- Hamburger (mobile only) -->
              <button
                @click="sidebarOpen = true"
                class="lg:hidden grid h-9 w-9 flex-shrink-0 place-items-center rounded-xl border border-gray-200 bg-white shadow-sm text-gray-600 hover:text-red-600 hover:border-red-200 transition-all"
              >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
              </button>
              <div class="min-w-0">
                <h2 class="text-lg sm:text-2xl font-black uppercase tracking-tight text-gray-900 truncate">{{ activeSectionTitle }}</h2>
                <p class="hidden sm:block text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mt-0.5">CombatPro — Member</p>
              </div>
            </div>

            <!-- Right: DateTime + User + Logout -->
            <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
              <!-- DateTime (hidden on small mobile) -->
              <span class="hidden md:block text-xs sm:text-sm text-gray-400 whitespace-nowrap">{{ currentDateTime }}</span>

              <div class="relative">
                <button
                  ref="notificationButton"
                  @click="toggleNotifications"
                  class="relative inline-flex h-9 w-9 sm:h-10 sm:w-10 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-700 shadow-sm transition-all hover:bg-gray-50"
                  aria-label="Open notifications"
                >
                  <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                  </svg>
                  <span
                    v-if="unreadNotificationsCount > 0"
                    class="absolute -right-1 -top-1 inline-flex min-w-[1.15rem] items-center justify-center rounded-full bg-red-600 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white"
                  >
                    {{ unreadNotificationsCount > 99 ? '99+' : unreadNotificationsCount }}
                  </span>
                </button>

                <div
                  v-if="showNotifications"
                  ref="notificationPanel"
                  class="absolute right-0 z-50 mt-2 w-[340px] max-w-[90vw] rounded-2xl border border-gray-200 bg-white p-3 shadow-xl"
                >
                  <div class="mb-2 flex items-center justify-between px-1">
                    <p class="text-sm font-bold text-gray-900">Notifications</p>
                    <button
                      @click="markAllNotificationsAsRead"
                      :disabled="notificationsBusy || unreadNotificationsCount === 0"
                      class="text-[11px] font-bold uppercase tracking-wider text-red-600 disabled:opacity-50"
                    >
                      Mark all read
                    </button>
                  </div>

                  <div v-if="notificationsLoading" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4 text-xs text-gray-500">
                    Loading notifications...
                  </div>

                  <div v-else-if="notifications.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4 text-xs text-gray-500">
                    No notifications yet.
                  </div>

                  <div v-else class="max-h-[340px] space-y-2 overflow-y-auto pr-1">
                    <button
                      v-for="notification in notifications"
                      :key="`member-header-notification-${notification.id}`"
                      @click="openNotification(notification)"
                      class="w-full rounded-xl border p-3 text-left transition-all hover:border-red-200 hover:bg-red-50/40"
                      :class="notification.is_read ? 'border-gray-200 bg-white' : 'border-red-200 bg-red-50/50'"
                    >
                      <div class="flex items-start gap-2">
                        <span v-if="!notification.is_read" class="mt-1 h-2 w-2 rounded-full bg-red-500"></span>
                        <div class="min-w-0 flex-1">
                          <p class="truncate text-sm font-semibold text-gray-900">{{ notification.title }}</p>
                          <p class="mt-1 line-clamp-2 text-xs text-gray-600">{{ notification.message }}</p>
                          <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.12em] text-gray-400">{{ formatDateTime(notification.created_at) }}</p>
                        </div>
                      </div>
                    </button>
                  </div>
                </div>
              </div>

              <!-- User Info -->
              <div class="flex items-center gap-2 sm:gap-3 px-2 sm:px-4 py-1.5 sm:py-2 bg-white/70 backdrop-blur-sm border border-gray-200/60 rounded-xl shadow-sm">
                <div class="hidden sm:block text-right">
                  <div class="text-sm font-semibold text-gray-900">{{ memberName }}</div>
                  <div class="text-xs text-gray-400">Member</div>
                </div>
                <div class="h-8 w-8 sm:h-10 sm:w-10 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center ring-2 ring-red-100 flex-shrink-0 overflow-hidden">
                  <img v-if="user && user.profile_photo" :src="resolvePhotoUrl(user.profile_photo)" class="h-full w-full object-cover" alt="Profile" />
                  <span v-else class="text-white font-bold text-xs sm:text-sm">{{ memberName ? memberName.charAt(0).toUpperCase() : '' }}</span>
                </div>
              </div>

              <!-- Logout Button -->
              <!-- Logout Button -->
<button
  @click="logout"
  class="group/btn relative overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 p-2 sm:px-5 sm:py-2.5 text-xs sm:text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]"
>
  <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
  <span class="relative flex items-center justify-center gap-2">
    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
      <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-4 sm:space-y-6">

        <!-- ═══════════ DASHBOARD SECTION ═══════════ -->
        <template v-if="activeSection === 'dashboard'">
          <section class="grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-6">
            <!-- Available Training Centers -->
            <div class="xl:col-span-2 group relative rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                  <h3 class="text-lg sm:text-xl font-black uppercase tracking-tight text-gray-900">Available Training Centers</h3>
                  <p class="text-sm text-gray-500 mt-1">Search by combat sport service and filter by membership price range.</p>
                </div>
                <button
                  @click="fetchTrainingCenters"
                  class="self-start rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-gray-700 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-md hover:-translate-y-0.5 whitespace-nowrap"
                >
                  Refresh
                </button>
              </div>

              <div class="mt-4 sm:mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Combat Sport</label>
                  <input
                    v-model.trim="serviceSearchQuery"
                    type="text"
                    placeholder="e.g. Muay Thai, Boxing, Jiu-Jitsu"
                    class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                  />
                </div>
                <div>
                  <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Price Range</label>
                  <select
                    v-model="selectedPriceRange"
                    class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                  >
                    <option value="all">All price ranges</option>
                    <option value="under_1000">Under PHP 1,000</option>
                    <option value="1000_1999">PHP 1,000 - 1,999</option>
                    <option value="2000_2999">PHP 2,000 - 2,999</option>
                    <option value="3000_4999">PHP 3,000 - 4,999</option>
                    <option value="5000_plus">PHP 5,000 and above</option>
                  </select>
                </div>
              </div>

              <div v-if="centersLoading" class="text-center py-12 sm:py-16">
                <div class="inline-block animate-spin rounded-full h-10 w-10 border-b-2 border-red-600 mx-auto"></div>
                <p class="text-gray-400 mt-3 text-sm">Loading training centers...</p>
              </div>
              <div v-else-if="availableTrainingCenters.length === 0" class="text-center py-12 sm:py-16">
                <svg class="h-12 sm:h-16 w-12 sm:w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <p class="text-base sm:text-lg font-bold text-gray-400">No Matching Centers</p>
                <p class="text-sm text-gray-400 mt-1">Try a different sport keyword or price range.</p>
              </div>
              <div v-else class="mt-4 sm:mt-5 grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
                <div
                  v-for="center in availableTrainingCenters"
                  :key="center.id"
                  class="group/card relative rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1 cursor-pointer overflow-hidden"
                  @click="openCenterDetails(center)"
                >
                  <div class="pointer-events-none absolute top-0 left-4 right-4 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover/card:opacity-100"></div>
                  <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                      <h4 class="text-gray-900 text-sm sm:text-base font-bold truncate">{{ center.center_name }}</h4>
                      <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ center.full_address || buildAddress(center) }}</p>
                    </div>
                    <span class="rounded-full border border-red-200 bg-red-50 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.15em] text-red-600 whitespace-nowrap flex-shrink-0">
                      {{ getCenterPriceLabel(center) }}
                    </span>
                  </div>

                  <div class="mt-3 flex flex-wrap gap-2">
                    <span
                      v-for="offer in (center.offers || []).slice(0, 3)"
                      :key="`offer-${center.id}-${offer.id || offer.title}`"
                      class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-1 text-[10px] font-bold text-gray-500"
                    >
                      {{ offer.title }}
                    </span>
                    <span v-if="(center.offers || []).length > 3" class="inline-flex items-center rounded-full border border-gray-200 bg-white px-2.5 py-1 text-[10px] font-bold text-gray-400">
                      +{{ center.offers.length - 3 }} more
                    </span>
                  </div>

                  <div class="mt-3 sm:mt-4 flex items-center justify-between text-xs">
                    <span class="text-gray-400 font-semibold">Distance from you</span>
                    <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black text-red-600">
                      {{ formatDistance(centerDistances[center.id]) }}
                    </span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Location Hub Sidebar -->
            <aside class="group relative rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm h-fit xl:sticky xl:top-24 transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <span class="inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.3em] text-red-600">
                <span class="h-2 w-2 animate-pulse rounded-full bg-red-500"></span>
                Location Hub
              </span>
              <h3 class="text-gray-900 text-lg font-black uppercase tracking-tight mt-3">Your Location</h3>
              <p class="text-sm text-gray-500">Compare nearby centers on the map.</p>

              <div v-if="locationError" class="mt-3 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                {{ locationError }}
              </div>

              <div v-if="userLocation" class="mt-4 relative z-0 rounded-2xl border border-gray-200 overflow-hidden bg-gray-50">
                <div ref="locationMap" class="w-full h-48 sm:h-56"></div>
              </div>
              <div v-else class="mt-4 text-center py-6 sm:py-8">
                <svg class="h-10 sm:h-12 w-10 sm:w-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <p class="text-sm text-gray-400">Enable your location to view nearby centers on the map.</p>
              </div>
            </aside>
          </section>

          <!-- DSS Recommendations Section -->
          <section class="group relative rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
              <div class="min-w-0">
                <h3 class="text-lg sm:text-xl font-black uppercase tracking-tight text-gray-900">Your Best Training Center Matches</h3>
                <p class="text-sm text-gray-500 mt-1">Set your preferences and get personalized center picks that are easier to compare and choose from.</p>
              </div>
              <span class="self-start inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.3em] text-red-600 whitespace-nowrap">
                Personalized Picks
              </span>
            </div>

            <div class="mt-4 sm:mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
              <div>
                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Preferred Sport</label>
                <select
                  v-model="memberPreferences.preferredService"
                  class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                >
                  <option value="">Any combat sport</option>
                  <option v-for="service in combatSportOptions" :key="`pref-service-${service}`" :value="service">{{ service }}</option>
                </select>
              </div>

              <div>
                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Max Budget (PHP)</label>
                <input
                  v-model="memberPreferences.maxBudget"
                  type="number"
                  min="0"
                  step="100"
                  placeholder="Optional"
                  class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                />
              </div>

              <div class="sm:col-span-2 lg:col-span-1">
                <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Prioritize</label>
                <select
                  v-model="memberPreferences.prioritizeBy"
                  class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                >
                  <option value="balanced">Balanced</option>
                  <option value="nearest">Nearest Center</option>
                  <option value="highest_rated">Highest Rated</option>
                  <option value="lowest_price">Lowest Price</option>
                </select>
              </div>
            </div>

            <!-- DSS Highlight Cards -->
            <div class="mt-4 sm:mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
              <div class="group/stat rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg hover:shadow-red-100/50 hover:-translate-y-0.5">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Nearest Match</p>
                <p class="mt-2 text-sm font-bold text-gray-900">{{ dssHighlights.nearest?.center_name || 'No result yet' }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ dssHighlights.nearest ? formatDistance(centerDistances[dssHighlights.nearest.id]) : 'Enable location for distance-based suggestions.' }}</p>
                <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
              </div>
              <div class="group/stat rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg hover:shadow-red-100/50 hover:-translate-y-0.5">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Highest Rated</p>
                <p class="mt-2 text-sm font-bold text-gray-900">{{ dssHighlights.highestRated?.center_name || 'No rating data yet' }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ dssHighlights.highestRated ? `${formatCenterRating(getCenterRating(dssHighlights.highestRated))} rating` : 'Ratings will appear when available.' }}</p>
                <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-amber-500 to-amber-500/0"></div>
              </div>
              <div class="group/stat rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg hover:shadow-red-100/50 hover:-translate-y-0.5">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Lowest Price</p>
                <p class="mt-2 text-sm font-bold text-gray-900">{{ dssHighlights.lowestPrice?.center_name || 'No price data yet' }}</p>
                <p class="text-xs text-gray-500 mt-1">{{ dssHighlights.lowestPrice ? getCenterPriceLabel(dssHighlights.lowestPrice) : 'Membership fees required.' }}</p>
                <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-500/0"></div>
              </div>
            </div>

            <!-- Recommendations List -->
            <div v-if="dssRecommendations.length === 0" class="mt-4 sm:mt-6 text-center py-12 sm:py-16">
              <svg class="h-12 sm:h-16 w-12 sm:w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
              </svg>
              <p class="text-base sm:text-lg font-bold text-gray-400">No Personalized Matches</p>
              <p class="text-sm text-gray-400 mt-1">Try adjusting your preferences or refreshing the training centers list.</p>
            </div>
            <div v-else class="mt-4 sm:mt-6 grid grid-cols-1 xl:grid-cols-2 gap-4">
              <article
                v-for="recommendation in dssRecommendations"
                :key="`dss-rec-${recommendation.center.id}`"
                class="group/rec relative rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1 overflow-hidden"
              >
                <div class="pointer-events-none absolute top-0 left-4 right-4 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover/rec:opacity-100"></div>
                <div class="flex items-start justify-between gap-3">
                  <div class="min-w-0 flex-1">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Recommendation #{{ recommendation.rank }}</p>
                    <h4 class="text-sm sm:text-base font-bold text-gray-900 mt-1 truncate">{{ recommendation.center.center_name }}</h4>
                    <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ recommendation.center.full_address || buildAddress(recommendation.center) }}</p>
                  </div>
                  <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.15em] text-red-600 whitespace-nowrap flex-shrink-0">
                    Match {{ recommendation.matchPercent }}%
                  </span>
                </div>

                <div class="mt-3 flex flex-wrap gap-2">
                  <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-1 text-[10px] font-bold text-gray-500">
                    {{ getCenterPriceLabel(recommendation.center) }}
                  </span>
                  <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-1 text-[10px] font-bold text-gray-500">
                    {{ formatCenterRating(getCenterRating(recommendation.center)) }} rating
                  </span>
                  <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-2.5 py-1 text-[10px] font-bold text-gray-500">
                    {{ formatDistance(centerDistances[recommendation.center.id]) }} away
                  </span>
                </div>

                <ul class="mt-3 space-y-1.5 text-xs text-gray-500">
                  <li v-for="reason in recommendation.reasons" :key="`reason-${recommendation.center.id}-${reason}`"> - {{ reason }}</li>
                </ul>

                <div class="mt-4 text-right">
                  <button
                    class="group/btn relative inline-flex items-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-4 sm:px-5 py-2 sm:py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]"
                    @click="openCenterDetails(recommendation.center)"
                  >
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
                    <span class="relative">View Details</span>
                  </button>
                </div>
              </article>
            </div>
          </section>
        </template>

        <!-- ═══════════ MEMBER ACTIVITY SECTION ═══════════ -->
        <template v-else-if="activeSection === 'activity'">
          <section class="space-y-4 sm:space-y-6">
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                  <h3 class="text-lg sm:text-xl font-black uppercase tracking-tight text-gray-900">Member Activity</h3>
                  <p class="text-sm text-gray-500 mt-1">Track your center applications and stay updated with announcements.</p>
                </div>
                <button
                  @click="refreshMemberActivity"
                  :disabled="activityLoading"
                  class="self-start sm:self-auto rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-gray-700 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-md hover:-translate-y-0.5 disabled:opacity-60 whitespace-nowrap"
                >
                  {{ activityLoading ? 'Refreshing...' : 'Refresh Activity' }}
                </button>
              </div>

              <!-- Activity Stats -->
              <div class="mt-4 sm:mt-6 grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg hover:-translate-y-0.5">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Applications</p>
                  <p class="mt-2 text-2xl sm:text-3xl font-black text-gray-900 font-mono">{{ memberApplications.length }}</p>
                  <p class="text-xs text-gray-500 mt-1">Total center applications</p>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-amber-200 hover:shadow-lg hover:-translate-y-0.5">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Pending</p>
                  <p class="mt-2 text-2xl sm:text-3xl font-black text-gray-900 font-mono">{{ pendingApplicationsCount }}</p>
                  <p class="text-xs text-gray-500 mt-1">Waiting for frontdesk review</p>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-amber-500 to-amber-500/0"></div>
                </div>
              </div>

              <!-- Applications & Announcements -->
              <div class="mt-4 sm:mt-6 grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-6">
                <!-- Applications -->
                <div class="xl:col-span-2 rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
                  <h4 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">My Membership Applications</h4>
                  <div v-if="memberApplications.length === 0" class="mt-4 text-center py-10 sm:py-12">
                    <svg class="h-10 sm:h-12 w-10 sm:w-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p class="text-sm text-gray-400">No applications yet. Open a training center and submit your membership form.</p>
                  </div>
                  <div v-else class="mt-4 space-y-3">
                    <div
                      v-for="application in memberApplications"
                      :key="`member-application-${application.id}`"
                      class="rounded-xl border border-gray-100 bg-white p-3 sm:p-4 transition-all duration-300 hover:bg-red-50/30 hover:border-red-200"
                    >
                      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                        <div class="min-w-0">
                          <p class="text-sm font-bold text-gray-900 truncate">{{ getApplicationCenterName(application) }}</p>
                          <p class="text-xs text-gray-500">Submitted {{ formatDateTime(application.created_at) }}</p>
                        </div>
                        <span
                          class="self-start sm:self-auto inline-flex items-center rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-[0.15em] border whitespace-nowrap"
                          :class="applicationStatusClass(application.status)"
                        >
                          {{ formatApplicationStatus(application.status) }}
                        </span>
                      </div>
                      <p v-if="application.rejection_reason" class="mt-2 text-xs text-red-600">{{ application.rejection_reason }}</p>
                    </div>
                  </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-4 sm:space-y-6">
                  <!-- Announcements -->
                  <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
                    <h4 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">Recent Announcements</h4>
                    <div v-if="announcementsLoading" class="mt-4 text-center py-6">
                      <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-red-600"></div>
                    </div>
                    <div v-else-if="recentAnnouncements.length === 0" class="mt-4 text-sm text-gray-400 text-center py-6">
                      No announcements yet for your training center.
                    </div>
                    <div v-else class="mt-4 space-y-3 max-h-64 sm:max-h-72 overflow-y-auto pr-1">
                      <div
                        v-for="announcement in recentAnnouncements"
                        :key="`member-announcement-${announcement.id}`"
                        class="rounded-xl border border-gray-100 bg-white p-3 transition-all duration-300 hover:border-red-200 hover:bg-red-50/30"
                      >
                        <p class="text-sm font-bold text-gray-900">{{ announcement.title }}</p>
                        <p class="text-xs text-gray-500 mt-1 line-clamp-3">{{ announcement.content }}</p>
                        <p class="text-[10px] text-gray-400 mt-2 font-mono">{{ formatDateTime(announcement.created_at) }}</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </template>

        <!-- ═══════════ MY TRAINING SECTION ═══════════ -->
        <template v-else-if="activeSection === 'features'">
          <section class="space-y-4 sm:space-y-6">
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                  <h3 class="text-lg sm:text-xl font-black uppercase tracking-tight text-gray-900">My Training</h3>
                  <p class="text-sm text-gray-500 mt-1">Book sessions and manage your participation across approved training centers.</p>
                </div>
                <button
                  @click="refreshDashboardFeatures"
                  :disabled="dashboardFeaturesLoading"
                  class="self-start sm:self-auto rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-gray-700 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-md hover:-translate-y-0.5 disabled:opacity-60 whitespace-nowrap"
                >
                  {{ dashboardFeaturesLoading ? 'Refreshing...' : 'Refresh Training' }}
                </button>
              </div>

              <!-- Training Stats -->
              <div class="mt-4 sm:mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
                <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-emerald-200 hover:shadow-lg hover:-translate-y-0.5">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Approved Memberships</p>
                  <p class="mt-2 text-2xl sm:text-3xl font-black text-gray-900 font-mono">{{ approvedMembershipsCount }}</p>
                  <p class="text-xs text-gray-500 mt-1">Centers where your membership is currently active</p>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-500/0"></div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg hover:-translate-y-0.5">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Upcoming Classes</p>
                  <p class="mt-2 text-2xl sm:text-3xl font-black text-gray-900 font-mono">{{ upcomingSessionsCount }}</p>
                  <p class="text-xs text-gray-500 mt-1">Bookable sessions from your approved centers</p>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
                </div>
                <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-blue-200 hover:shadow-lg hover:-translate-y-0.5">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">My Bookings</p>
                  <p class="mt-2 text-2xl sm:text-3xl font-black text-gray-900 font-mono">{{ activeBookingsCount }}</p>
                  <p class="text-xs text-gray-500 mt-1">Booked classes</p>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-blue-500 to-blue-500/0"></div>
                </div>
              </div>

              <!-- Membership Renewal Assistant -->
              <div class="mt-4 sm:mt-6 rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                  <h4 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">Membership Renewal Assistant</h4>
                  <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.12em] text-red-600">
                    DSS
                  </span>
                </div>

                <div v-if="membershipDssItems.length === 0" class="mt-4 rounded-xl border border-gray-200 bg-gray-50 p-4 text-sm text-gray-500">
                  No renewal action needed right now. We will notify you when your membership nears expiry.
                </div>

                <div v-else class="mt-4 space-y-3">
                  <article
                    v-for="item in membershipDssItems"
                    :key="`member-dss-${item.applicationId}`"
                    class="rounded-xl border bg-white p-3 sm:p-4"
                    :class="{
                      'border-red-200 bg-red-50/30': item.urgency === 'critical',
                      'border-amber-200 bg-amber-50/30': item.urgency === 'high',
                      'border-blue-200 bg-blue-50/30': item.urgency === 'medium',
                      'border-gray-200': item.urgency === 'normal',
                    }"
                  >
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                      <div class="min-w-0">
                        <p class="text-xs font-black uppercase tracking-[0.1em] text-gray-900 truncate">{{ item.centerName }}</p>
                        <p class="text-sm font-semibold text-gray-700 mt-1">{{ item.title }}</p>
                      </div>
                      <span class="self-start sm:self-auto inline-flex items-center rounded-full border px-3 py-1 text-[10px] font-black uppercase tracking-[0.1em] whitespace-nowrap"
                        :class="{
                          'border-red-200 bg-red-50 text-red-700': item.urgency === 'critical',
                          'border-amber-200 bg-amber-50 text-amber-700': item.urgency === 'high',
                          'border-blue-200 bg-blue-50 text-blue-700': item.urgency === 'medium',
                          'border-emerald-200 bg-emerald-50 text-emerald-700': item.urgency === 'normal',
                        }"
                      >{{ item.badge }}</span>
                    </div>
                    <p class="mt-2 text-xs text-gray-600">{{ item.description }}</p>
                  </article>
                </div>
              </div>

              <!-- Request a Trainer Session -->
              <div class="mt-4 sm:mt-6 rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                  <h4 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">Request a Trainer Session</h4>
                  <span class="text-[10px] font-black uppercase tracking-[0.12em] text-gray-400">Class or Sparring</span>
                </div>

                <form class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3" @submit.prevent="submitTrainerSessionRequest">
                  <div>
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Trainer</label>
                    <!-- Trainer card selector -->
                    <div v-if="trainerRequestTrainers.length === 0" class="mt-1 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-500">
                      No trainers available for your gym.
                    </div>
                    <div v-else class="mt-1 space-y-3 max-h-56 overflow-y-auto pr-1">
                      <div
                        v-for="group in groupedTrainerRequestTrainers"
                        :key="`trainer-group-${group.centerId}`"
                        class="space-y-2"
                      >
                        <p class="text-[10px] font-black uppercase tracking-[0.16em] text-gray-500">{{ group.centerName }}</p>

                        <button
                          v-for="trainer in group.trainers"
                          :key="`trainer-card-${trainer.id}`"
                          type="button"
                          @click="trainerRequestForm.trainer_id = trainer.id"
                          :class="[
                            'flex items-center gap-3 w-full rounded-xl border px-3 py-2.5 text-left transition-all',
                            trainerRequestForm.trainer_id === trainer.id
                              ? 'border-red-400 bg-red-50 ring-2 ring-red-100'
                              : 'border-gray-200 bg-white hover:border-red-200 hover:bg-red-50/40'
                          ]"
                        >
                          <!-- Avatar -->
                          <div class="h-9 w-9 flex-shrink-0 rounded-full bg-gradient-to-br from-red-600 to-red-700 flex items-center justify-center overflow-hidden ring-2 ring-red-100">
                            <img v-if="trainer.profile_photo_url" :src="trainer.profile_photo_url" class="h-full w-full object-cover" alt="Trainer" />
                            <span v-else class="text-xs font-bold text-white">{{ formatTrainerInitials(trainer) }}</span>
                          </div>
                          <!-- Info -->
                          <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-gray-900 truncate">{{ formatTrainerName(trainer) }}</p>
                            <p v-if="trainer.specialization" class="text-xs text-red-600 font-semibold truncate">{{ trainer.specialization }}</p>
                            <p v-else class="text-xs text-gray-400 truncate">No specialization listed</p>
                          </div>
                          <!-- Selected indicator -->
                          <svg v-if="trainerRequestForm.trainer_id === trainer.id" class="h-4 w-4 flex-shrink-0 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>

                  <div>
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Request Type</label>
                    <select
                      v-model="trainerRequestForm.request_type"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"
                    >
                      <option value="class">Class</option>
                      <option value="sparring">Sparring</option>
                    </select>
                  </div>

                  <div v-if="trainerRequestForm.request_type === 'sparring'">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Sparring With</label>
                    <select
                      v-model="trainerRequestForm.sparring_with"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"
                    >
                      <option value="trainer">Trainer</option>
                      <option value="member">Another member</option>
                    </select>
                  </div>

                  <div>
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Preferred Date</label>
                    <input
                      v-model="trainerRequestForm.preferred_date"
                      type="date"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"
                    />
                  </div>

                  <div class="grid grid-cols-2 gap-2">
                    <div>
                      <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Start</label>
                      <input
                        v-model="trainerRequestForm.preferred_start_time"
                        type="time"
                        class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3 py-3 text-sm text-gray-900 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
                    <div>
                      <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">End</label>
                      <input
                        v-model="trainerRequestForm.preferred_end_time"
                        type="time"
                        class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3 py-3 text-sm text-gray-900 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
                  </div>

                  <div class="sm:col-span-2">
                    <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Goals / Notes</label>
                    <textarea
                      v-model="trainerRequestForm.goals"
                      rows="2"
                      placeholder="What do you want to focus on?"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"
                    ></textarea>
                  </div>

                  <div class="sm:col-span-2 flex justify-end">
                    <button
                      type="submit"
                      :disabled="trainerRequestSubmitting || !trainerRequestForm.trainer_id"
                      class="rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 disabled:opacity-60 w-full sm:w-auto"
                    >
                      {{ trainerRequestSubmitting ? 'Submitting...' : 'Submit Request' }}
                    </button>
                  </div>
                </form>

                <div class="mt-5 border-t border-gray-200 pt-4">
                  <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-black uppercase tracking-[0.12em] text-gray-500">My Session Requests</p>
                    <button @click="fetchTrainerSessionRequests" class="text-[10px] font-bold uppercase tracking-[0.12em] text-red-600 hover:text-red-700">Refresh</button>
                  </div>

                  <div v-if="trainerRequestsLoading" class="mt-3 text-sm text-gray-500">Loading requests...</div>
                  <div v-else-if="trainerSessionRequests.length === 0" class="mt-3 rounded-xl border border-gray-200 bg-gray-50 p-3 text-sm text-gray-500">
                    No trainer requests yet.
                  </div>
                  <div v-else class="mt-3 space-y-2">
                    <article
                      v-for="item in trainerSessionRequests.slice(0, 6)"
                      :key="`member-trainer-request-${item.id}`"
                      class="rounded-xl border border-gray-200 bg-white p-3"
                    >
                      <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 flex-1">
                          <p class="text-sm font-bold text-gray-900">{{ formatTrainerRequestType(item) }} with {{ formatTrainerName(item.trainer) }}</p>
                          <p class="text-xs text-gray-500">
                            {{ item.preferred_date ? formatDateOnly(item.preferred_date) : formatDateTime(item.created_at) }}
                            <span v-if="item.preferred_start_time"> | {{ item.preferred_start_time }} - {{ item.preferred_end_time || '--:--' }}</span>
                          </p>
                          <p v-if="(item.scheduledSession || item.scheduled_session) && String(item.status || '').toLowerCase() === 'approved'" class="text-xs text-emerald-700 mt-1">
                            Scheduled: {{ formatDateOnly((item.scheduledSession || item.scheduled_session).start_at) }} | {{ formatTimeOnly((item.scheduledSession || item.scheduled_session).start_at) }} - {{ formatTimeOnly((item.scheduledSession || item.scheduled_session).end_at) }}
                          </p>
                          <p v-if="(item.scheduledSession || item.scheduled_session) && String(item.status || '').toLowerCase() === 'approved'" class="text-xs text-emerald-700">
                            Session: {{ (item.scheduledSession || item.scheduled_session).class_name || formatTrainerRequestType(item) }}
                          </p>
                          <p v-if="item.goals" class="text-xs text-gray-600 mt-1">{{ item.goals }}</p>
                          <p v-if="item.decision_note" class="text-xs mt-1" :class="item.status === 'rejected' ? 'text-red-600' : 'text-emerald-700'">
                            <span v-if="item.status === 'rejected'" class="font-semibold">Rejection reason:</span>
                            <span v-else class="font-semibold">Trainer note:</span>
                            {{ item.decision_note }}
                          </p>
                        </div>
                        <span class="self-start sm:self-auto inline-flex items-center rounded-full border px-3 py-1 text-[10px] font-black uppercase tracking-[0.1em] whitespace-nowrap" :class="trainerRequestStatusClass(item.status)">
                          {{ item.status }}
                        </span>
                      </div>
                    </article>
                  </div>
                </div>
              </div>

              <!-- Sessions & Bookings -->
              <div class="mt-4 sm:mt-6 grid grid-cols-1 xl:grid-cols-3 gap-4 sm:gap-6">
                <!-- Upcoming Classes -->
                <div class="xl:col-span-2 rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
                  <h4 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">Upcoming Classes</h4>
                  <div v-if="sessionsLoading" class="mt-4 text-center py-8">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                    <p class="text-sm text-gray-400 mt-3">Loading sessions...</p>
                  </div>
                  <div v-else-if="trainerSessions.length === 0" class="mt-4 text-center py-10 sm:py-12">
                    <svg class="h-10 sm:h-12 w-10 sm:w-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <p class="text-sm text-gray-400">No upcoming sessions available for your registered training centers yet.</p>
                  </div>
                  <div v-else class="mt-4 space-y-3">
                    <div
                      v-for="session in trainerSessions.slice(0, 5)"
                      :key="`member-session-${session.id}`"
                      class="rounded-xl border border-gray-100 bg-white p-3 sm:p-4 transition-all duration-300 hover:border-red-200 hover:bg-red-50/30"
                    >
                      <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div class="min-w-0 flex-1">
                          <p class="text-sm font-bold text-gray-900">{{ session.class_name || (session.type === 'class' ? 'Class Session' : 'Coaching Session') }}</p>
                          <p class="text-xs text-gray-500">Training Center: {{ resolveSessionCenterName(session) }}</p>
                          <p class="text-xs text-gray-400 mt-1 font-mono">{{ formatDateTime(session.start_at) }} to {{ formatTimeOnly(session.end_at) }}</p>
                          <div class="flex items-center gap-2 mt-1">
                            <div class="h-5 w-5 flex-shrink-0 rounded-full bg-gradient-to-br from-red-600 to-red-700 flex items-center justify-center overflow-hidden ring-1 ring-red-100">
                              <img v-if="session.trainer_photo_url" :src="session.trainer_photo_url" class="h-full w-full object-cover" alt="Trainer" />
                              <span v-else class="text-[8px] font-bold text-white leading-none">{{ (session.trainer_name || 'T').charAt(0).toUpperCase() }}</span>
                            </div>
                            <div>
                              <span class="text-xs text-gray-500">{{ session.trainer_name || 'Trainer' }}</span>
                              <span v-if="session.trainer_specialization" class="ml-1 text-xs text-red-600 font-semibold">· {{ session.trainer_specialization }}</span>
                            </div>
                          </div>
                        </div>
                        <div class="flex sm:flex-col items-center sm:items-end gap-3 sm:gap-0 flex-shrink-0">
                          <div class="sm:text-right">
                            <p class="text-[10px] font-black uppercase tracking-[0.15em] text-gray-400">Slots left</p>
                            <p class="text-lg font-black font-mono" :class="session.slots_left > 0 ? 'text-emerald-600' : 'text-red-600'">{{ session.slots_left }}</p>
                          </div>
                          <button
                            class="group/btn relative mt-0 sm:mt-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:scale-[1.03] active:scale-[0.97] disabled:opacity-60"
                            :disabled="session.is_full || bookingSessionIds.includes(session.id) || session.can_book === false"
                            @click="bookSession(session)"
                          >
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
                            <span class="relative">{{ bookingSessionIds.includes(session.id) ? 'Booking...' : (session.is_full ? 'Full' : (session.can_book === false ? 'Started' : 'Book Session')) }}</span>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Recent Bookings -->
                <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
                  <h4 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">My Recent Bookings</h4>
                  <div v-if="bookingsLoading" class="mt-4 text-center py-6">
                    <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-red-600"></div>
                  </div>
                  <div v-else-if="memberBookings.length === 0" class="mt-4 text-center py-8 text-sm text-gray-400">You have no bookings yet.</div>
                  <div v-else class="mt-4 space-y-3 max-h-72 sm:max-h-80 overflow-y-auto pr-1">
                    <div
                      v-for="booking in memberBookings.slice(0, 8)"
                      :key="`member-booking-${booking.id}`"
                      class="rounded-xl border border-gray-100 bg-white p-3 transition-all duration-300 hover:border-red-200 hover:bg-red-50/30"
                    >
                      <p class="text-sm font-bold text-gray-900">{{ booking.session?.class_name || 'Session Booking' }}</p>
                      <p class="text-xs text-gray-500">Training Center: {{ resolveBookingCenterName(booking) }}</p>
                      <p class="text-xs text-gray-400 mt-1 font-mono">{{ formatDateTime(booking.session?.start_at) }}</p>
                      <div class="mt-2 flex items-center justify-between text-[10px]">
                        <span class="inline-flex items-center rounded-full border px-2.5 py-1 font-black uppercase tracking-[0.1em]" :class="bookingStatusClass(booking.status)">{{ booking.status || 'booked' }}</span>
                        <span class="text-gray-500 font-mono font-bold">{{ formatCurrency(booking.amount_paid || 0) }}</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </template>

        <!-- ═══════════ ATTENDANCE SECTION ═══════════ -->
        <template v-else-if="activeSection === 'attendance'">
          <section class="space-y-4 sm:space-y-6">
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                  <h3 class="text-lg sm:text-xl font-black uppercase tracking-tight text-gray-900">Attendance</h3>
                  <p class="text-sm text-gray-500 mt-1">Check in and check out for your booked classes and approved session requests.</p>
                </div>
                <button
                  @click="fetchMemberAttendance"
                  :disabled="attendanceLoading"
                  class="self-start sm:self-auto rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-gray-700 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-md hover:-translate-y-0.5 disabled:opacity-60 whitespace-nowrap"
                >
                  {{ attendanceLoading ? 'Refreshing...' : 'Refresh Attendance' }}
                </button>
              </div>

              <div v-if="attendanceLoading" class="mt-4 text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                <p class="text-sm text-gray-400 mt-3">Loading attendance records...</p>
              </div>

              <div v-else-if="memberAttendance.length === 0" class="mt-4 text-center py-10 sm:py-12">
                <svg class="h-10 sm:h-12 w-10 sm:w-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <p class="text-base sm:text-lg font-bold text-gray-400">No attendance items yet</p>
                <p class="text-sm text-gray-400 mt-1">Book a class or wait for trainer-approved requests to appear here.</p>
              </div>

              <div v-else class="mt-4 space-y-3">
                <article
                  v-for="item in memberAttendance"
                  :key="`member-attendance-${item.id}`"
                  class="rounded-xl border border-gray-200 bg-white p-4 transition-all duration-300 hover:border-red-200 hover:bg-red-50/20"
                >
                  <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0 flex-1">
                      <p class="text-sm font-bold text-gray-900 truncate">{{ item.session?.class_name || 'Session' }}</p>
                      <p class="text-xs text-gray-500">{{ getCenterNameById(item.session?.training_center_id) }} | {{ item.session?.trainer_name || 'Trainer' }}</p>
                      <p class="text-xs text-gray-400 mt-1 font-mono">{{ formatDateTime(item.session?.start_at) }} to {{ formatTimeOnly(item.session?.end_at) }}</p>
                      <div class="mt-2 grid grid-cols-1 sm:grid-cols-3 gap-2 text-[11px]">
                        <p class="text-gray-500">Check-in: <span class="font-semibold text-gray-700">{{ formatDateTime(item.check_in_at) }}</span></p>
                        <p class="text-gray-500">Check-out: <span class="font-semibold text-gray-700">{{ formatDateTime(item.check_out_at) }}</span></p>
                        <p class="text-gray-500">Status: <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 font-black uppercase tracking-[0.1em]" :class="bookingStatusClass(item.status)">{{ item.status || 'booked' }}</span></p>
                      </div>
                    </div>

                    <div class="flex w-full sm:w-auto items-center gap-2">
                      <button
                        @click="checkInMemberAttendance(item)"
                        :disabled="attendanceActionLoadingIds.includes(item.id) || !canMemberCheckIn(item)"
                        class="flex-1 sm:flex-none rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white shadow disabled:opacity-50"
                      >
                        {{ attendanceActionLoadingIds.includes(item.id) ? 'Processing...' : 'Check In' }}
                      </button>
                      <button
                        @click="checkOutMemberAttendance(item)"
                        :disabled="attendanceActionLoadingIds.includes(item.id) || !canMemberCheckOut(item)"
                        class="flex-1 sm:flex-none rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white shadow disabled:opacity-50"
                      >
                        {{ attendanceActionLoadingIds.includes(item.id) ? 'Processing...' : 'Check Out' }}
                      </button>
                    </div>
                  </div>
                </article>
              </div>
            </div>
          </section>
        </template>

        <!-- SETTINGS SECTION -->
        <template v-else-if="activeSection === 'settings'">
          <section class="min-h-[60vh]">
            <div class="group relative rounded-2xl border border-gray-200/60 bg-white/70 backdrop-blur-sm p-4 sm:p-6 shadow-sm transition-all duration-500">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

              <div class="mb-4 sm:mb-6">
                <h2 class="text-lg sm:text-xl font-black uppercase tracking-tight text-gray-900">Settings</h2>
                <p class="text-sm text-gray-400 mt-1">Manage your account preferences and security</p>
              </div>

              <SettingsPanel user-role="member" @profile-updated="handleProfileUpdated" @photo-updated="handlePhotoUpdated" />
            </div>
          </section>
        </template>

        <!-- ═══════════ DRAWER / SLIDE-OVER PANEL ═══════════ -->
        <Teleport to="body">
          <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
          >
            <div v-if="drawerOpen" class="fixed inset-0 z-50">
              <div class="absolute inset-0 bg-gray-900/30 backdrop-blur-md" @click="closeDrawer"></div>

              <Transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="translate-x-full"
                enter-to-class="translate-x-0"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="translate-x-0"
                leave-to-class="translate-x-full"
              >
                <div
                  v-if="drawerOpen"
                  class="relative ml-auto h-full w-full sm:max-w-xl border-l border-gray-200 bg-white shadow-2xl shadow-gray-900/20 overflow-y-auto"
                >
                  <!-- Top stripe -->
                  <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>

                  <!-- Drawer header -->
                  <div class="sticky top-0 z-10 bg-white/90 backdrop-blur-xl border-b border-gray-200/60 px-4 sm:px-6 py-4 sm:py-5 flex items-start justify-between gap-3">
                    <div class="min-w-0 flex-1">
                      <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-red-600">
                        Training Center
                      </span>
                      <h3 class="text-gray-900 text-lg sm:text-xl font-black uppercase tracking-tight mt-2 truncate">{{ selectedCenter?.center_name || 'Center Details' }}</h3>
                      <p class="text-gray-400 text-xs mt-1 line-clamp-2">{{ selectedCenter?.full_address || buildAddress(selectedCenter) }}</p>
                    </div>
                    <button
                      class="flex-shrink-0 rounded-xl border border-gray-200 bg-gray-50 p-2 text-gray-500 transition-all duration-300 hover:bg-red-50 hover:border-red-200 hover:text-red-500 hover:rotate-90"
                      @click="closeDrawer"
                      aria-label="Close"
                    >
                      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                      </svg>
                    </button>
                  </div>

                  <!-- Drawer content -->
                  <div class="px-4 sm:px-6 py-4 sm:py-6 space-y-4 sm:space-y-6">
                    <div v-if="centerDetailsLoading" class="text-center py-16">
                      <div class="inline-block animate-spin rounded-full h-10 w-10 border-b-2 border-red-600"></div>
                      <p class="text-gray-400 mt-3 text-sm">Loading details...</p>
                    </div>

                    <!-- GYM DETAILS VIEW -->
                    <div v-else-if="!showRegistrationForm" class="space-y-4 sm:space-y-6">
                      <!-- Location & Address -->
                      <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg">
                        <div class="flex items-center gap-3 mb-4">
                          <div class="grid h-9 w-9 sm:h-10 sm:w-10 place-items-center rounded-xl bg-blue-50 ring-1 ring-blue-100 flex-shrink-0">
                            <svg class="h-4 w-4 sm:h-5 sm:w-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                          </div>
                          <h4 class="text-gray-900 font-bold text-sm sm:text-base">Location</h4>
                        </div>
                        <div class="text-sm text-gray-500 space-y-2">
                          <p class="text-gray-900 font-semibold">{{ selectedCenter?.full_address || buildAddress(selectedCenter) }}</p>
                          <p><span class="text-gray-400">City:</span> {{ selectedCenter?.city || '—' }}</p>
                          <p><span class="text-gray-400">Barangay:</span> {{ selectedCenter?.barangay || '—' }}</p>
                          <p v-if="selectedCenter?.landmark"><span class="text-gray-400">Landmark:</span> {{ selectedCenter.landmark }}</p>
                          <p v-if="centerDistances[selectedCenter?.id]"><span class="text-gray-400">Distance from you:</span> <span class="text-red-600 font-bold font-mono">{{ formatDistance(centerDistances[selectedCenter.id]) }}</span></p>
                        </div>
                      </div>

                      <!-- Contact -->
                      <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg">
                        <div class="flex items-center gap-3 mb-4">
                          <div class="grid h-9 w-9 sm:h-10 sm:w-10 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 flex-shrink-0">
                            <svg class="h-4 w-4 sm:h-5 sm:w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                          </div>
                          <h4 class="text-gray-900 font-bold text-sm sm:text-base">Contact Information</h4>
                        </div>
                        <div class="text-sm text-gray-500 space-y-2">
                          <p><span class="text-gray-400">Owner:</span> {{ selectedCenter?.owner?.name || '—' }}</p>
                          <p><span class="text-gray-400">Email:</span> {{ selectedCenter?.owner?.email || selectedCenter?.email || '—' }}</p>
                          <p><span class="text-gray-400">Phone:</span> {{ selectedCenter?.contact_number || selectedCenter?.owner?.phone || '—' }}</p>
                        </div>
                      </div>

                      <!-- Programs Offered -->
                      <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg">
                        <div class="flex items-center gap-3 mb-4">
                          <div class="grid h-9 w-9 sm:h-10 sm:w-10 place-items-center rounded-xl bg-amber-50 ring-1 ring-amber-100 flex-shrink-0">
                            <svg class="h-4 w-4 sm:h-5 sm:w-5 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                          </div>
                          <h4 class="text-gray-900 font-bold text-sm sm:text-base">Programs Offered</h4>
                        </div>
                        <div v-if="offers.length === 0" class="text-gray-400 text-sm">No programs listed yet.</div>
                        <div v-else class="space-y-3">
                          <div
                            v-for="offer in offers"
                            :key="offer.id"
                            class="rounded-xl border border-gray-100 bg-white px-4 py-3 transition-all duration-300 hover:border-red-200 hover:bg-red-50/30"
                          >
                            <p class="text-gray-900 font-bold text-sm">{{ offer.title }}</p>
                            <p v-if="offer.description" class="text-xs text-gray-400 mt-1">{{ offer.description }}</p>
                          </div>
                        </div>
                      </div>

                      <!-- Reviews & Ratings -->
                      <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
                        <div class="flex items-center gap-3 mb-4">
                          <div class="grid h-9 w-9 sm:h-10 sm:w-10 place-items-center rounded-xl bg-yellow-50 ring-1 ring-yellow-100 flex-shrink-0">
                            <svg class="h-4 w-4 sm:h-5 sm:w-5 text-yellow-500" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                            </svg>
                          </div>
                          <h4 class="text-gray-900 font-bold text-sm sm:text-base">Reviews & Ratings</h4>
                        </div>
                        <div class="mb-4 rounded-xl border border-yellow-100 bg-yellow-50/60 px-4 py-3">
                          <p class="text-sm font-semibold text-gray-800">
                            {{ formatCenterRating(selectedCenterReviewSummary.average_rating) }}
                            <span class="text-gray-500 font-normal">from {{ selectedCenterReviewSummary.count || 0 }} review(s)</span>
                          </p>
                        </div>

                        <div v-if="selectedCenterReviews.length === 0" class="text-center py-6">
                          <svg class="w-12 sm:w-16 h-12 sm:h-16 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                          </svg>
                          <p class="text-base sm:text-lg font-bold text-gray-400">No Reviews Yet</p>
                          <p class="text-sm text-gray-400 mt-1">Be the first to leave a review when your membership is active.</p>
                        </div>

                        <div v-else class="space-y-3 mb-4 max-h-64 overflow-y-auto pr-1">
                          <div v-for="review in selectedCenterReviews" :key="review.id" class="rounded-xl border border-gray-100 bg-white p-3">
                            <div class="flex items-center justify-between gap-3">
                              <p class="text-sm font-bold text-gray-900">{{ review.reviewer_name }}</p>
                              <p class="text-xs text-yellow-600 font-bold">{{ review.rating }}/5</p>
                            </div>
                            <p class="mt-1 break-words text-sm text-gray-600">{{ review.review }}</p>
                            <p class="mt-2 text-[11px] uppercase tracking-[0.12em] text-gray-400">{{ formatDateTime(review.submitted_at) }}</p>
                          </div>
                        </div>

                        <div v-if="canLeaveCenterReview" class="rounded-xl border border-emerald-200 bg-emerald-50/40 p-4 space-y-3">
                          <p class="text-sm font-bold text-emerald-800">Leave a Review</p>
                          <div>
                            <label class="text-xs font-black uppercase tracking-[0.12em] text-gray-500">Rating</label>
                            <div class="mt-2 flex items-center gap-1.5" @mouseleave="reviewHoverRating = 0">
                              <button
                                v-for="star in 5"
                                :key="`review-star-${star}`"
                                type="button"
                                class="rounded-md p-1 transition-transform hover:scale-110 focus:outline-none focus:ring-2 focus:ring-red-300"
                                @mouseenter="reviewHoverRating = star"
                                @click="reviewForm.rating = star"
                              >
                                <svg
                                  class="h-6 w-6"
                                  :class="star <= (reviewHoverRating || reviewForm.rating) ? 'text-yellow-500' : 'text-gray-300'"
                                  viewBox="0 0 20 20"
                                  fill="currentColor"
                                >
                                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.969a1 1 0 00.95.69h4.173c.969 0 1.371 1.24.588 1.81l-3.376 2.453a1 1 0 00-.364 1.118l1.287 3.968c.3.922-.755 1.688-1.538 1.118l-3.376-2.453a1 1 0 00-1.176 0l-3.376 2.453c-.783.57-1.838-.196-1.538-1.118l1.287-3.968a1 1 0 00-.364-1.118L2.05 9.396c-.783-.57-.38-1.81.588-1.81h4.173a1 1 0 00.95-.69l1.288-3.969z" />
                                </svg>
                              </button>
                              <span class="ml-2 text-xs font-semibold text-gray-600">{{ reviewForm.rating ? `${reviewForm.rating}/5` : 'No rating selected' }}</span>
                            </div>
                          </div>
                          <div>
                            <label class="text-xs font-black uppercase tracking-[0.12em] text-gray-500">Review</label>
                            <textarea v-model="reviewForm.review" rows="3" placeholder="Share your training experience in this center..." class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm text-gray-900 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"></textarea>
                          </div>
                          <button @click="submitCenterReview" :disabled="reviewSubmitting" class="rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 disabled:opacity-40">
                            {{ reviewSubmitting ? 'Submitting...' : 'Submit Review' }}
                          </button>
                        </div>

                        <p v-else class="text-xs text-gray-500 border-t border-gray-100 pt-3">
                          Only members with an active approved membership can leave a review. Expired memberships can still view public reviews.
                        </p>
                      </div>

                      <!-- Application Status -->
                      <div v-if="selectedApplication" class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
                        <div class="flex items-center gap-3 mb-4">
                          <div class="grid h-9 w-9 sm:h-10 sm:w-10 place-items-center rounded-xl bg-blue-50 ring-1 ring-blue-100 flex-shrink-0">
                            <svg class="h-4 w-4 sm:h-5 sm:w-5 text-blue-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                          </div>
                          <h4 class="text-gray-900 font-bold text-sm sm:text-base">Your Application Status</h4>
                        </div>
                        <div class="text-sm text-gray-500 space-y-2">
                          <p>
                            <span class="text-gray-400">Status:</span>
                            <span :class="applicationStatusClass(resolveApplicationStatus(selectedApplication))">
                              {{ formatApplicationStatus(resolveApplicationStatus(selectedApplication)) }}
                            </span>
                          </p>
                          <p v-if="selectedApplication.rejection_reason" class="text-xs text-red-600">
                            {{ selectedApplication.rejection_reason }}
                          </p>
                          <p
                            v-if="selectedApplication.membership_expires_at"
                            class="mt-2 text-xs text-gray-500"
                          >
                            Expires {{ formatDateTime(selectedApplication.membership_expires_at) }}
                            <span class="font-semibold" :class="selectedApplication.membership_is_expired ? 'text-red-600' : 'text-blue-600'">
                              ({{ formatMembershipDaysLeft(selectedApplication.membership_days_left, selectedApplication.membership_is_expired) }})
                            </span>
                          </p>
                          <p
                            v-if="selectedApplication.membership_dss_suggestions && selectedApplication.membership_dss_suggestions.length"
                            class="mt-1 text-xs text-gray-600"
                          >
                            {{ selectedApplication.membership_dss_suggestions[0] }}
                          </p>
                        </div>
                        <div v-if="canManagePendingPayment(selectedApplication)" class="mt-4 flex flex-col gap-3 border-t border-gray-200 pt-4 sm:flex-row">
                          <button
                            class="flex-1 rounded-xl bg-gradient-to-r from-red-600 to-red-700 py-3 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.02] active:scale-[0.98]"
                            @click="resumePendingPayment(selectedApplication)"
                          >
                            Continue Payment
                          </button>
                          <button
                            class="flex-1 rounded-xl border-2 border-gray-300 bg-white py-3 text-sm font-bold uppercase tracking-wider text-gray-900 transition-all duration-300 hover:bg-gray-100"
                            @click="cancelSelectedPendingPayment(selectedApplication)"
                          >
                            Cancel Application
                          </button>
                        </div>
                        <!-- Removed instructional note banner for a cleaner flow -->
                      </div>

                      <!-- Action Buttons -->
                      <div class="flex flex-col sm:flex-row gap-3">
                        <button
                          v-if="!selectedApplication || selectedApplication.status === 'rejected'"
                          class="group/btn relative flex-1 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 py-3 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]"
                          @click="showRegistrationForm = true"
                        >
                          <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
                          <span class="relative">Apply for Membership</span>
                        </button>
                        <button
                          class="flex-1 rounded-xl border-2 border-gray-900 bg-white py-3 text-sm font-bold uppercase tracking-wider text-gray-900 transition-all duration-300 hover:bg-gray-900 hover:text-white"
                          @click="closeDrawer"
                        >
                          Close
                        </button>
                      </div>
                    </div>

                    <!-- REGISTRATION FORM VIEW -->
                    <div v-else class="space-y-4 sm:space-y-6">
                      <!-- Back Button -->
                      <button
                        class="inline-flex items-center gap-2 text-gray-500 hover:text-red-600 text-sm font-semibold transition-all duration-300"
                        @click="showRegistrationForm = false"
                      >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to Gym Details
                      </button>

                      <!-- Registration Form -->
                      <div class="rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm">
                        <div class="flex items-center gap-3 mb-4">
                          <div class="grid h-9 w-9 sm:h-10 sm:w-10 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 flex-shrink-0">
                            <svg class="h-4 w-4 sm:h-5 sm:w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                          </div>
                          <div>
                            <h4 class="text-gray-900 font-bold text-sm sm:text-base">Personal Information</h4>
                            <p class="text-xs text-gray-400">Fill in your details to complete registration</p>
                          </div>
                        </div>

                        <div class="mt-4 sm:mt-5 space-y-4">
                          <div>
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Home Address</label>
                            <input
                              v-model="applicationForm.home_address"
                              type="text"
                              class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                            />
                          </div>
                          <div>
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Emergency Contact Name</label>
                            <input
                              v-model="applicationForm.emergency_contact_name"
                              type="text"
                              class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                            />
                          </div>
                          <div>
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Emergency Contact Number</label>
                            <input
                              v-model="applicationForm.emergency_contact_number"
                              @input="formatApplicationEmergencyContactNumber"
                              @paste="handleApplicationEmergencyContactPaste"
                              type="tel"
                              maxlength="13"
                              placeholder="+639123456789"
                              class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                            />
                          </div>

                          <div>
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Membership Plan</label>
                            <select
                              v-model="applicationForm.membership_fee_id"
                              class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                            >
                              <option :value="null">Select membership plan</option>
                              <option
                                v-for="fee in (selectedCenter?.membership_fees || [])"
                                :key="fee.id"
                                :value="fee.id"
                              >
                                {{ fee.membership_type }} - {{ fee.duration_months }} month{{ fee.duration_months > 1 ? 's' : '' }} - {{ formatCurrency(fee.price) }}
                              </option>
                            </select>
                            <p v-if="!(selectedCenter?.membership_fees || []).length" class="mt-1 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-700">
                              This training center has no active membership plan yet. Please contact frontdesk.
                            </p>
                          </div>

                          <div>
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Current Weight (kg)</label>
                            <input
                              v-model="applicationForm.weight_kg"
                              type="number"
                              min="30"
                              max="250"
                              step="0.1"
                              placeholder="e.g. 63.5"
                              class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                            />
                            <p v-if="applicationWeightDivision.divisionName" class="mt-2 text-xs font-semibold text-emerald-700">
                              Detected Division ({{ applicationWeightDivision.sportLabel }}): {{ applicationWeightDivision.divisionName }}
                            </p>
                            <p v-else class="mt-2 text-xs text-gray-500">Enter your weight to auto-detect your division.</p>
                          </div>

                          <!-- Health Questionnaire -->
                          <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4 sm:p-5">
                            <h5 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                              <svg class="h-4 w-4 text-red-600 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                              </svg>
                              Health Questionnaire
                            </h5>
                            <div class="mt-4 space-y-5">
                              <div v-for="(options, sectionKey) in questionnaireOptions" :key="sectionKey">
                                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">{{ formatSectionTitle(sectionKey) }}</p>
                                <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2">
                                  <label
                                    v-for="option in options"
                                    :key="option.key"
                                    class="flex items-center gap-2 text-sm text-gray-600 rounded-lg px-3 py-2 hover:bg-white transition-colors cursor-pointer"
                                  >
                                    <input
                                      type="checkbox"
                                      v-model="applicationForm.questionnaire[sectionKey][option.key]"
                                      class="h-4 w-4 text-red-600 border-gray-300 rounded focus:ring-red-500 flex-shrink-0"
                                    />
                                    <span>{{ option.label }}</span>
                                  </label>
                                </div>
                                <div v-if="sectionKey === 'medical_history'" class="mt-2">
                                  <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Medication details (if any)</label>
                                  <input
                                    v-model="applicationForm.questionnaire.medical_history.under_medication_details"
                                    type="text"
                                    class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                                  />
                                </div>
                              </div>
                            </div>
                          </div>

                          <div>
                            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Medical Clearance (optional)</label>
                            <input
                              type="file"
                              accept=".jpg,.jpeg,.png,.pdf"
                              @change="handleMedicalClearance"
                              class="mt-1 w-full text-xs text-gray-500 file:mr-3 file:rounded-xl file:border file:border-gray-200 file:bg-white file:px-4 file:py-2.5 file:text-xs file:font-bold file:text-gray-700 hover:file:bg-red-50 hover:file:border-red-200 transition-all"
                            />
                          </div>

                          <!-- Waiver & Consent -->
                          <div class="rounded-2xl border border-gray-200 bg-gray-50 p-4 sm:p-5">
                            <h5 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                              <svg class="h-4 w-4 text-amber-600 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                              </svg>
                              Waiver & Consent
                            </h5>
                            <div class="mt-3 space-y-2">
                              <div v-for="waiver in waiverOptions" :key="waiver.key" class="flex items-start gap-2 text-sm text-gray-600 rounded-lg px-3 py-2 hover:bg-white transition-colors">
                                <input type="checkbox" v-model="applicationForm.waivers[waiver.key]" :id="'waiver-' + waiver.key" class="h-4 w-4 mt-0.5 text-red-600 border-gray-300 rounded focus:ring-red-500 cursor-pointer flex-shrink-0" />
                                <label :for="'waiver-' + waiver.key" class="cursor-pointer flex-1">
                                  {{ waiver.label }}
                                  <button type="button" @click.prevent="activeWaiverDetail = waiver; showWaiverDetailModal = true" class="ml-1 text-xs text-red-500 hover:text-red-700 underline underline-offset-2 font-semibold">Read details</button>
                                </label>
                              </div>
                            </div>

                            <!-- T&C and Privacy -->
                            <div class="mt-4 pt-3 border-t border-gray-200">
                              <p class="text-xs text-gray-500 leading-relaxed">
                                By submitting this application, you also agree to the CombatPro
                                <span @click="showMemberTermsModal = true" class="font-bold text-red-600 hover:text-red-700 underline underline-offset-2 cursor-pointer transition-colors">Terms &amp; Conditions</span> and
                                <span @click="showMemberPrivacyModal = true" class="font-bold text-red-600 hover:text-red-700 underline underline-offset-2 cursor-pointer transition-colors">Privacy Policy</span>.
                              </p>
                            </div>
                          </div>

                          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                              <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Digital Signature</label>
                              <input
                                v-model="applicationForm.signature_name"
                                type="text"
                                class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                              />
                            </div>
                            <div>
                              <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Date Signed</label>
                              <input
                                v-model="applicationForm.signed_at"
                                type="date"
                                class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                              />
                            </div>
                          </div>

                          <button
                            class="group/btn relative w-full overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 py-3 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97] disabled:opacity-60"
                            :disabled="applicationSubmitting"
                            @click="submitApplication"
                          >
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
                            <span class="relative">{{ applicationSubmitting ? 'Submitting...' : 'Submit Application' }}</span>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </Transition>
            </div>
          </Transition>
        </Teleport>

        <!-- Footer -->
        <footer class="border-t border-gray-200 pt-4 sm:pt-6 text-center">
          <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">© 2026 CombatPro — Combat Sports Management Platform</p>
        </footer>
      </main>
    </div>
  </div>

  <!-- Waiver Detail Modal -->
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="showWaiverDetailModal && activeWaiverDetail" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center bg-gray-900/30 backdrop-blur-md p-0 sm:p-4" @click.self="showWaiverDetailModal = false">
        <div class="relative w-full sm:max-w-lg bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl shadow-gray-900/20 overflow-hidden border border-gray-200 max-h-[90vh] flex flex-col">
          <div class="h-1.5 bg-gradient-to-r from-amber-500 via-amber-400 to-amber-500 flex-shrink-0"></div>
          <div class="bg-gradient-to-r from-amber-600 to-amber-700 px-6 sm:px-8 py-4 sm:py-5 text-white flex items-center justify-between flex-shrink-0">
            <h2 class="text-base sm:text-lg font-black uppercase tracking-tight">{{ activeWaiverDetail.label }}</h2>
            <button @click="showWaiverDetailModal = false" class="text-white/80 hover:text-white transition-colors flex-shrink-0 ml-3">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
          </div>
          <div class="p-6 sm:p-8 text-sm text-gray-600 leading-relaxed overflow-y-auto flex-1">
            <p>{{ activeWaiverDetail.description }}</p>
          </div>
          <div class="px-6 sm:px-8 py-4 border-t border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-end gap-3 flex-shrink-0">
            <button @click="applicationForm.waivers[activeWaiverDetail.key] = true; showWaiverDetailModal = false" class="rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]">I Agree</button>
            <button @click="showWaiverDetailModal = false" class="rounded-xl border-2 border-gray-300 bg-white px-6 py-2.5 text-sm font-bold uppercase tracking-wider text-gray-700 transition-all duration-300 hover:bg-gray-100">Close</button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>

  <!-- Member Terms & Conditions Modal -->
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="showMemberTermsModal" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center bg-gray-900/30 backdrop-blur-md p-0 sm:p-4" @click.self="showMemberTermsModal = false">
        <div class="relative w-full sm:max-w-2xl bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl shadow-gray-900/20 overflow-hidden border border-gray-200 max-h-[90vh] flex flex-col">
          <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600 flex-shrink-0"></div>
          <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 sm:px-8 py-4 sm:py-5 text-white flex items-center justify-between flex-shrink-0">
            <h2 class="text-lg sm:text-xl font-black uppercase tracking-tight">Terms & Conditions</h2>
            <button @click="showMemberTermsModal = false" class="text-white/80 hover:text-white transition-colors flex-shrink-0 ml-3">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
          </div>
          <div class="p-6 sm:p-8 overflow-y-auto flex-1 text-sm text-gray-600 leading-relaxed space-y-4">
            <p class="text-xs text-gray-400 font-semibold">Effective Date: January 1, 2026</p>

            <h3 class="text-base font-bold text-gray-900">1. Membership Application</h3>
            <p>By submitting a membership application through the CombatPro platform, you agree to provide truthful and accurate information including your personal details, home address, emergency contact information, medical history, and health status. Providing false information may result in rejection of your application or termination of your membership.</p>

            <h3 class="text-base font-bold text-gray-900">2. Health & Medical Disclosure</h3>
            <p>You are required to honestly complete the health questionnaire and disclose any medical conditions, physical limitations, or combat-related risk factors. This information is critical for your safety during training. You understand that:</p>
            <ul class="list-disc pl-5 space-y-1">
              <li>The training center will use this information to assess your fitness for participation</li>
              <li>You may be required to provide medical clearance documentation from a physician</li>
              <li>Failure to disclose relevant medical conditions may endanger your safety and void liability protections</li>
              <li>The training center reserves the right to restrict your participation based on health concerns</li>
            </ul>

            <h3 class="text-base font-bold text-gray-900">3. Assumption of Risk</h3>
            <p>Combat sports training inherently involves risks of physical injury including but not limited to bruises, sprains, fractures, concussions, and other bodily harm. By applying for membership, you voluntarily assume all risks associated with training activities, sparring sessions, and related programs.</p>

            <h3 class="text-base font-bold text-gray-900">4. Waiver & Release of Liability</h3>
            <p>By acknowledging the waivers in your application, you release the training center, its owners, trainers, staff, and CombatPro from liability for injuries sustained during training, except in cases of gross negligence or willful misconduct.</p>

            <h3 class="text-base font-bold text-gray-900">5. Payment & Membership Fees</h3>
            <p>Membership fees are determined by the training center. For cash payments, go directly to the training center and pay the frontdesk. For online payments, PayMongo confirmation is detected automatically. Membership becomes active only after payment review and application approval are completed.</p>

            <h3 class="text-base font-bold text-gray-900">6. Emergency Medical Consent</h3>
            <p>By consenting to emergency medical treatment, you authorize the training center to seek medical assistance on your behalf in case of emergency, including contacting emergency services and your designated emergency contact.</p>

            <h3 class="text-base font-bold text-gray-900">7. Digital Signature</h3>
            <p>Your digital signature on the application constitutes a legally binding acknowledgment of all waivers and agreements contained in your membership application, equivalent to a handwritten signature.</p>

            <h3 class="text-base font-bold text-gray-900">8. Membership Termination</h3>
            <p>The training center reserves the right to revoke or suspend your membership for violation of facility rules, unsafe behavior, non-payment, or any conduct deemed harmful to the training environment.</p>

            <h3 class="text-base font-bold text-gray-900">9. Governing Law</h3>
            <p>These terms are governed by the laws of the Republic of the Philippines.</p>
          </div>
          <div class="px-6 sm:px-8 py-4 border-t border-gray-200 bg-gray-50 flex justify-end flex-shrink-0">
            <button @click="showMemberTermsModal = false" class="w-full sm:w-auto rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]">Close</button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>

  <!-- Member Privacy Policy Modal -->
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="showMemberPrivacyModal" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center bg-gray-900/30 backdrop-blur-md p-0 sm:p-4" @click.self="showMemberPrivacyModal = false">
        <div class="relative w-full sm:max-w-2xl bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl shadow-gray-900/20 overflow-hidden border border-gray-200 max-h-[90vh] flex flex-col">
          <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600 flex-shrink-0"></div>
          <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 sm:px-8 py-4 sm:py-5 text-white flex items-center justify-between flex-shrink-0">
            <h2 class="text-lg sm:text-xl font-black uppercase tracking-tight">Privacy Policy</h2>
            <button @click="showMemberPrivacyModal = false" class="text-white/80 hover:text-white transition-colors flex-shrink-0 ml-3">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
          </div>
          <div class="p-6 sm:p-8 overflow-y-auto flex-1 text-sm text-gray-600 leading-relaxed space-y-4">
            <p class="text-xs text-gray-400 font-semibold">Effective Date: January 1, 2026</p>

            <h3 class="text-base font-bold text-gray-900">1. Information Collected During Application</h3>
            <p>When you apply for membership at a training center, the following additional information is collected:</p>
            <ul class="list-disc pl-5 space-y-1">
              <li><strong>Home Address:</strong> For membership records and emergency purposes</li>
              <li><strong>Emergency Contact:</strong> Name and phone number of your designated emergency contact</li>
              <li><strong>Medical & Health Data:</strong> Medical history, physical limitations, combat risk factors, physician clearance status, and any medical clearance documents you upload</li>
              <li><strong>Waiver Acknowledgments:</strong> Records of which waivers and consents you have agreed to</li>
              <li><strong>Digital Signature:</strong> Your name and date signed as electronic consent</li>
              <li><strong>Payment Records:</strong> Receipt, reference, and payment review status</li>
            </ul>

            <h3 class="text-base font-bold text-gray-900">2. Sensitive Health Information</h3>
            <p>Your medical history and health questionnaire responses are classified as sensitive personal information under the Data Privacy Act of 2012 (RA 10173). This information is:</p>
            <ul class="list-disc pl-5 space-y-1">
              <li>Collected solely to ensure your safety during combat sports training</li>
              <li>Shared only with the specific training center you are applying to</li>
              <li>Accessible only to authorized training center staff (owners, managers, designated HR personnel)</li>
              <li>Never sold, shared with third parties, or used for marketing purposes</li>
              <li>Stored securely with appropriate access controls</li>
            </ul>

            <h3 class="text-base font-bold text-gray-900">3. How Training Centers Use Your Data</h3>
            <p>The training center you apply to will use your information to:</p>
            <ul class="list-disc pl-5 space-y-1">
              <li>Evaluate your membership application and fitness for participation</li>
              <li>Maintain your membership records and attendance tracking</li>
              <li>Contact you or your emergency contact in case of emergency</li>
              <li>Process and verify your membership fee payments</li>
              <li>Send you announcements, notifications, and schedule updates</li>
            </ul>

            <h3 class="text-base font-bold text-gray-900">4. Photo & Video Consent</h3>
            <p>If you consent to photo/video use, your images may be used in the training center's promotional materials and social media. This consent is optional and can be withdrawn at any time by contacting the training center.</p>

            <h3 class="text-base font-bold text-gray-900">5. Medical Document Storage</h3>
            <p>Medical clearance files you upload are stored in protected server directories. These documents are accessible only to the training center you applied to and system administrators for technical purposes. They are not publicly accessible.</p>

            <h3 class="text-base font-bold text-gray-900">6. Data Retention</h3>
            <p>Your membership application data, including medical information, is retained for the duration of your active membership and for a reasonable period after membership ends for legal compliance and safety record-keeping purposes.</p>

            <h3 class="text-base font-bold text-gray-900">7. Your Rights</h3>
            <p>Under the Data Privacy Act of 2012, you have the right to:</p>
            <ul class="list-disc pl-5 space-y-1">
              <li>Access and review all personal and medical data held about you</li>
              <li>Request correction of inaccurate information</li>
              <li>Withdraw consent for optional data processing (e.g., photo/video consent)</li>
              <li>Request deletion of your data, subject to legal retention requirements</li>
              <li>Be informed of any data breaches affecting your information</li>
              <li>Lodge a complaint with the National Privacy Commission</li>
            </ul>

            <h3 class="text-base font-bold text-gray-900">8. Contact</h3>
            <p>For privacy concerns regarding your membership data, contact the training center directly or reach out through the CombatPro platform's support channels.</p>
          </div>
          <div class="px-6 sm:px-8 py-4 border-t border-gray-200 bg-gray-50 flex justify-end flex-shrink-0">
            <button @click="showMemberPrivacyModal = false" class="w-full sm:w-auto rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]">Close</button>
          </div>
        </div>
      </div>
    </Transition>

    <!-- Payment Modal -->
    <Transition name="fade">
      <div v-if="showPaymentModal" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center bg-gray-900/30 backdrop-blur-md p-0 sm:p-4" @click.self="cancelPendingApplicationPayment()">
        <div class="bg-white w-full sm:rounded-3xl sm:w-full sm:max-w-2xl flex flex-col max-h-screen sm:max-h-none overflow-y-auto">
          <div class="px-6 sm:px-8 py-6 border-b border-gray-200 flex items-center justify-between flex-shrink-0">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Choose Payment Method</h2>
            <button @click="cancelPendingApplicationPayment()" class="text-gray-400 hover:text-gray-600 transition-colors flex-shrink-0">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <div class="px-6 sm:px-8 py-6 space-y-6 flex-grow">
            <!-- Application Summary -->
            <div v-if="pendingApplication" class="bg-gray-50 rounded-2xl p-4 border border-gray-200">
              <h3 class="font-semibold text-gray-900 mb-3">Application Summary</h3>
              <div class="space-y-2 text-sm">
                <p class="text-gray-600"><span class="font-medium text-gray-900">Training Center:</span> {{ pendingApplication.training_center?.center_name }}</p>
                <p class="text-gray-600"><span class="font-medium text-gray-900">Membership Type:</span> {{ pendingApplication.membership_fee?.membership_type }}</p>
                <p class="text-gray-600"><span class="font-medium text-gray-900">Duration:</span> {{ pendingApplication.membership_fee?.duration_months }} month(s)</p>
                <p class="text-gray-900 font-semibold"><span class="font-medium">Amount Due:</span> {{ formatCurrency(pendingApplication.payment?.amount) }}</p>
              </div>
            </div>

            <!-- Payment Method Selection -->
            <div class="space-y-4">
              <label class="flex items-start p-4 border-2 rounded-2xl cursor-pointer transition-all" :class="paymentMethodSelected === 'cash' ? 'border-amber-600 bg-amber-50' : 'border-gray-200 hover:border-gray-300'">
                <input type="radio" v-model="paymentMethodSelected" value="cash" class="mt-1 w-5 h-5 accent-amber-600 cursor-pointer flex-shrink-0" />
                <div class="ml-3 flex-grow">
                  <p class="font-semibold text-gray-900">Cash Payment</p>
                  <p class="text-sm text-gray-600 mt-1">Visit the training center and pay cash to the frontdesk. Your application will be pending until they confirm receipt.</p>
                </div>
              </label>

              <label class="flex items-start p-4 border-2 rounded-2xl cursor-pointer transition-all" :class="paymentMethodSelected === 'online' ? 'border-blue-600 bg-blue-50' : 'border-gray-200 hover:border-gray-300'">
                <input type="radio" v-model="paymentMethodSelected" value="online" class="mt-1 w-5 h-5 accent-blue-600 cursor-pointer flex-shrink-0" />
                <div class="ml-3 flex-grow">
                  <p class="font-semibold text-gray-900">Online Payment</p>
                  <p class="text-sm text-gray-600 mt-1">Pay directly through PayMongo with GCash, Card, or PayMaya. Instant confirmation of payment.</p>
                </div>
              </label>
            </div>

            <!-- Online Payment Instructions -->
            <div v-if="paymentMethodSelected === 'online'" class="rounded-xl bg-blue-50 border border-blue-200 p-4 space-y-3">
              <div class="flex gap-3">
                <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0zM8 8a1 1 0 000 2h6a1 1 0 100-2H8z" clip-rule="evenodd" />
                </svg>
                <div class="text-sm text-blue-900">
                  <p class="font-semibold">PayMongo Checkout</p>
                  <p class="text-blue-800 mt-1">You'll be redirected to a secure PayMongo checkout page. Choose your preferred payment method and complete the payment.</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Buttons -->
          <div class="px-6 sm:px-8 py-4 border-t border-gray-200 bg-gray-50 flex gap-3 flex-shrink-0">
            <button @click="cancelPendingApplicationPayment()" :disabled="paymentSubmitting" class="flex-1 rounded-xl border-2 border-gray-300 px-4 py-2.5 text-sm font-bold uppercase tracking-wider text-gray-900 hover:bg-gray-100 transition-all disabled:opacity-40">
              Cancel
            </button>
            <button @click="submitPayment" :disabled="!paymentMethodSelected || paymentSubmitting" class="flex-1 rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-4 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.02] disabled:opacity-40 active:scale-[0.98]">
              <span class="relative">{{ paymentSubmitting ? 'Processing...' : 'Choose Payment Method' }}</span>
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script>
import api, { storageUrl } from '../services/api';
import Swal from 'sweetalert2';
import { createBuildingMapIcon, createPersonMapIcon } from '../utils/mapIcons';
import { inferSportFromCenter, resolveWeightDivision, combatSportLabel } from '../utils/weightDivision';
import SettingsPanel from '../components/SettingsPanel.vue';

export default {
  components: {
    SettingsPanel,
  },
  data() {
    return {
      sidebarOpen: false,
      member: null,
      user: null,
      currentDateTime: '',
      activeSection: 'dashboard',
      trainingCenters: [],
      serviceSearchQuery: '',
      selectedPriceRange: 'all',
      combatSportOptions: [
        'Boxing',
        'Brazilian Jiu-Jitsu',
        'Judo',
        'Karate',
        'Kickboxing',
        'MMA',
        'Muay Thai',
        'Taekwondo',
        'Wrestling',
      ],
      memberPreferences: {
        preferredService: '',
        maxBudget: null,
        prioritizeBy: 'balanced',
      },
      preferencesHydrated: false,
      suppressPreferenceAutoSave: false,
      preferenceSaveTimeoutId: null,
      centersLoading: false,
      userLocation: null,
      locationLoading: false,
      locationError: '',
      centerCoords: {},
      centerDistances: {},
      distanceLoading: false,
      leafletPromise: null,
      mapInstance: null,
      mapLayerGroup: null,
      drawerOpen: false,
      centerDetailsLoading: false,
      selectedCenter: null,
      showRegistrationForm: false,
      offers: [],
      memberApplications: [],
      notifications: [],
      notificationsLoading: false,
      notificationsBusy: false,
      showNotifications: false,
      recentAnnouncements: [],
      announcementsLoading: false,
      activityLoading: false,
      trainerSessions: [],
      sessionsLoading: false,
      trainerSessionRequests: [],
      trainerRequestsLoading: false,
      trainerRequestSubmitting: false,
      trainerRequestTrainers: [],
      trainerRequestForm: {
        trainer_id: '',
        request_type: 'class',
        sparring_with: 'trainer',
        preferred_date: '',
        preferred_start_time: '',
        preferred_end_time: '',
        goals: '',
      },
      memberBookings: [],
      bookingsLoading: false,
      bookingSessionIds: [],
      memberAttendance: [],
      attendanceLoading: false,
      attendanceActionLoadingIds: [],
      dashboardFeaturesLoading: false,
      applicationSubmitting: false,
      reviewSubmitting: false,
      reviewHoverRating: 0,
      medicalClearanceFile: null,
      showWaiverDetailModal: false,
      activeWaiverDetail: null,
      showMemberTermsModal: false,
      showMemberPrivacyModal: false,
      showPaymentModal: false,
      paymentMethodSelected: null,
      paymentProofFile: null,
      paymentSubmitting: false,
      pendingApplication: null,
      paymongoCheckoutWindowHandle: null,
      paymongoCheckoutInterval: null,
      questionnaireOptions: {
        medical_history: [
          { key: 'heart_condition', label: 'Heart condition' },
          { key: 'high_blood_pressure', label: 'High blood pressure' },
          { key: 'asthma', label: 'Asthma or breathing problems' },
          { key: 'diabetes', label: 'Diabetes' },
          { key: 'epilepsy', label: 'Epilepsy or seizures' },
          { key: 'bone_joint_injury', label: 'Bone or joint injuries' },
          { key: 'fractures', label: 'Previous fractures' },
          { key: 'recent_surgery', label: 'Surgery in past 12 months' },
          { key: 'under_medication', label: 'Currently under medication' },
        ],
        physical_limitations: [
          { key: 'back_problems', label: 'Back problems' },
          { key: 'knee_problems', label: 'Knee problems' },
          { key: 'shoulder_injury', label: 'Shoulder injuries' },
          { key: 'neck_injury', label: 'Neck injuries' },
          { key: 'chronic_pain', label: 'Chronic pain' },
        ],
        combat_risk: [
          { key: 'concussion_history', label: 'History of concussions' },
          { key: 'head_injury', label: 'Head injuries' },
          { key: 'fainting', label: 'Fainting during exercise' },
          { key: 'chest_pain', label: 'Chest pain during activity' },
          { key: 'dizziness', label: 'Dizziness or loss of balance' },
        ],
        physician_clearance: [
          { key: 'restricted', label: 'Doctor advised against intense activity' },
        ],
      },
      waiverOptions: [
        { key: 'assumption_of_risk', label: 'Assumption of risk agreement', description: 'I understand that combat sports training (including but not limited to Boxing, Muay Thai, Brazilian Jiu-Jitsu, MMA, Karate, Taekwondo, Wrestling, and related disciplines) involves inherent risks of physical injury, including but not limited to bruises, sprains, fractures, concussions, and other bodily harm. I voluntarily assume all risks associated with my participation in training activities, sparring sessions, and any related programs offered by the training center. I acknowledge that I have been informed of these risks and choose to participate at my own discretion.' },
        { key: 'liability_waiver', label: 'Liability waiver', description: 'I hereby release, waive, and discharge the training center, its owners, managers, trainers, staff, and the CombatPro platform from any and all liability, claims, demands, or causes of action arising out of or related to any injury, illness, or damage sustained during my participation in training activities. This waiver applies to injuries caused by negligence (excluding gross negligence or willful misconduct), equipment use, interaction with other participants, or any training-related activity conducted at or organized by the training center.' },
        { key: 'emergency_consent', label: 'Consent to emergency medical treatment', description: 'In the event of a medical emergency during training, I authorize the training center staff to seek and provide emergency medical treatment on my behalf, including calling emergency services, administering first aid, and transporting me to the nearest medical facility. I understand that the training center will use the emergency contact information I have provided to notify my designated emergency contact. I agree to bear all costs associated with emergency medical treatment.' },
        { key: 'photo_video_consent', label: 'Consent for photo/video use (optional)', description: 'I grant the training center permission to photograph and/or record video of my participation in training sessions, events, and activities. I consent to the use of these images and videos for the training center\'s promotional materials, social media accounts, website, and marketing purposes. I understand that this consent is optional and that declining will not affect my membership or ability to participate in training. I may withdraw this consent at any time by notifying the training center in writing.' },
      ],
      applicationForm: {
        membership_fee_id: null,
        home_address: '',
        weight_kg: '',
        emergency_contact_name: '',
        emergency_contact_number: '',
        questionnaire: {
          medical_history: {
            heart_condition: false,
            high_blood_pressure: false,
            asthma: false,
            diabetes: false,
            epilepsy: false,
            bone_joint_injury: false,
            fractures: false,
            recent_surgery: false,
            under_medication: false,
            under_medication_details: '',
          },
          physical_limitations: {
            back_problems: false,
            knee_problems: false,
            shoulder_injury: false,
            neck_injury: false,
            chronic_pain: false,
          },
          combat_risk: {
            concussion_history: false,
            head_injury: false,
            fainting: false,
            chest_pain: false,
            dizziness: false,
          },
          physician_clearance: {
            restricted: false,
          },
        },
        waivers: {
          assumption_of_risk: false,
          liability_waiver: false,
          emergency_consent: false,
          photo_video_consent: false,
        },
        signature_name: '',
        signed_at: '',
      },
      reviewForm: {
        rating: 0,
        review: '',
      },
    };
  },
  watch: {
    trainingCenters() {
      if (this.userLocation) {
        this.updateDistances();
      }
    },
    userLocation() {
      if (this.userLocation) {
        this.updateDistances();
      }
    },
    serviceSearchQuery() {
      if (this.userLocation) {
        this.updateDistances();
      }
    },
    selectedPriceRange() {
      if (this.userLocation) {
        this.updateDistances();
      }
    },
    memberPreferences: {
      deep: true,
      handler() {
        this.schedulePreferenceSave();
      },
    },
  },
  computed: {
    activeSectionTitle() {
      if (this.activeSection === 'activity') return 'Member Activity';
      if (this.activeSection === 'features') return 'My Training';
      if (this.activeSection === 'attendance') return 'Attendance';
      if (this.activeSection === 'settings') return 'Settings';
      return 'Member Dashboard';
    },
    memberName() {
      if (!this.member) return '';
      const firstName = this.member.first_name || '';
      const lastName = this.member.last_name || '';
      return `${firstName} ${lastName}`.trim();
    },
    selectedApplication() {
      if (!this.selectedCenter || this.memberApplications.length === 0) return null;
      const candidates = this.memberApplications.filter(
        (application) => application.training_center_id === this.selectedCenter.id
      );
      if (candidates.length === 0) return null;
      return candidates.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))[0];
    },
    selectedCenterReviews() {
      if (!Array.isArray(this.selectedCenter?.reviews)) return [];
      return this.selectedCenter.reviews;
    },
    selectedCenterReviewSummary() {
      return this.selectedCenter?.review_summary || { count: 0, average_rating: 0 };
    },
    canLeaveCenterReview() {
      return Boolean(this.selectedCenter?.can_leave_review);
    },
    applicationWeightDivision() {
      const detectedSport = inferSportFromCenter(this.selectedCenter || null);
      const resolved = resolveWeightDivision(this.applicationForm.weight_kg, detectedSport);

      return {
        ...resolved,
        sportLabel: combatSportLabel(resolved.sport),
      };
    },
    pendingApplicationsCount() {
      return this.memberApplications.filter((application) => application.status === 'pending_approval').length;
    },
    unreadNotificationsCount() {
      return this.notifications.filter((notification) => !notification.is_read).length;
    },
    approvedMembershipsCount() {
      return this.memberApplications.filter((application) => this.resolveApplicationStatus(application) === 'approved').length;
    },
    membershipDssItems() {
      const items = this.memberApplications
        .filter((application) => application.status === 'approved')
        .map((application) => {
          const centerName = this.getApplicationCenterName(application);
          const isExpired = Boolean(application.membership_is_expired);
          const daysLeftValue = Number(application.membership_days_left);
          const hasNumericDaysLeft = Number.isFinite(daysLeftValue);
          const suggestions = Array.isArray(application.membership_dss_suggestions)
            ? application.membership_dss_suggestions
            : [];

          if (isExpired) {
            return {
              applicationId: application.id,
              centerName,
              urgency: 'critical',
              badge: 'Expired',
              title: 'Membership expired',
              description: suggestions[0] || 'Renew now to regain access to classes and bookings.',
            };
          }

          if (hasNumericDaysLeft && daysLeftValue <= 3) {
            return {
              applicationId: application.id,
              centerName,
              urgency: 'critical',
              badge: `${Math.max(daysLeftValue, 0)} day${Math.abs(daysLeftValue) === 1 ? '' : 's'} left`,
              title: 'Renew immediately',
              description: suggestions[0] || 'Your membership is about to expire. Submit your renewal and choose your payment method now.',
            };
          }

          if (hasNumericDaysLeft && daysLeftValue <= 7) {
            return {
              applicationId: application.id,
              centerName,
              urgency: 'high',
              badge: `${daysLeftValue} days left`,
              title: 'Renew this week',
              description: suggestions[0] || 'Plan your renewal this week to avoid booking interruptions.',
            };
          }

          if (hasNumericDaysLeft && daysLeftValue <= 14) {
            return {
              applicationId: application.id,
              centerName,
              urgency: 'medium',
              badge: `${daysLeftValue} days left`,
              title: 'Membership nearing expiry',
              description: suggestions[0] || 'Review your renewal options and prepare your payment early.',
            };
          }

          return {
            applicationId: application.id,
            centerName,
            urgency: 'normal',
            badge: 'Active',
            title: 'Membership active',
            description: suggestions[0] || 'No immediate action needed. Keep monitoring your expiry date.',
          };
        })
        .sort((a, b) => {
          const priority = { critical: 0, high: 1, medium: 2, normal: 3 };
          return priority[a.urgency] - priority[b.urgency];
        });

      return items.slice(0, 4);
    },
    upcomingSessionsCount() {
      return this.trainerSessions.length;
    },
    activeBookingsCount() {
      return this.memberBookings.filter((booking) => ['booked', 'attended'].includes(booking.status)).length;
    },
    groupedTrainerRequestTrainers() {
      const groups = this.trainerRequestTrainers.reduce((accumulator, trainer) => {
        const centerId = Number(trainer?.training_center_id || 0) || 0;
        const centerName = this.resolveTrainerCenterName(trainer);
        const key = `${centerId}|${centerName}`;

        if (!accumulator[key]) {
          accumulator[key] = {
            centerId: key,
            centerName,
            trainers: [],
          };
        }

        accumulator[key].trainers.push(trainer);
        return accumulator;
      }, {});

      return Object.values(groups)
        .map((group) => ({
          ...group,
          trainers: group.trainers.slice().sort((left, right) => this.formatTrainerName(left).localeCompare(this.formatTrainerName(right))),
        }))
        .sort((left, right) => left.centerName.localeCompare(right.centerName));
    },
    availableTrainingCenters() {
      const keyword = String(this.serviceSearchQuery || '').trim().toLowerCase();

      return this.trainingCenters
        .filter((center) => {
          const offers = Array.isArray(center.offers) ? center.offers : [];
          const membershipFees = Array.isArray(center.membership_fees) ? center.membership_fees : [];
          const hasLocation = Number.isFinite(Number(center?.lat)) && Number.isFinite(Number(center?.lng));
          const hasTrainers = Boolean(center?.visibility_requirements?.trainers_available);
          const hasOffers = offers.length > 0;
          const hasMembershipFees = membershipFees.length > 0;
          if (!hasLocation || !hasTrainers || !hasOffers || !hasMembershipFees) return false;

          const matchesService = !keyword || offers.some((offer) => {
            const title = String(offer?.title || '').toLowerCase();
            const description = String(offer?.description || '').toLowerCase();
            return title.includes(keyword) || description.includes(keyword);
          });

          if (!matchesService) return false;

          return this.matchesPriceRange(membershipFees, this.selectedPriceRange);
        })
        .sort((a, b) => {
          const aMin = this.getMembershipMinPrice(a.membership_fees);
          const bMin = this.getMembershipMinPrice(b.membership_fees);
          return aMin - bMin;
        });
    },
    recommendationCenters() {
      const preferred = String(this.memberPreferences.preferredService || '').trim();
      if (!preferred) return this.availableTrainingCenters;
      return this.availableTrainingCenters.filter((center) => this.hasPreferredService(center));
    },
    dssHighlights() {
      const nearest = this.recommendationCenters
        .filter((center) => Number.isFinite(this.centerDistances?.[center.id]))
        .sort((a, b) => this.centerDistances[a.id] - this.centerDistances[b.id])[0] || null;

      const highestRated = this.recommendationCenters
        .filter((center) => Number.isFinite(this.getCenterRating(center)))
        .sort((a, b) => this.getCenterRating(b) - this.getCenterRating(a))[0] || null;

      const lowestPrice = this.recommendationCenters
        .filter((center) => Number.isFinite(this.getMembershipMinPrice(center.membership_fees)))
        .sort((a, b) => this.getMembershipMinPrice(a.membership_fees) - this.getMembershipMinPrice(b.membership_fees))[0] || null;

      return {
        nearest,
        highestRated,
        lowestPrice,
      };
    },
    dssRecommendations() {
      const centers = this.recommendationCenters;
      if (!centers.length) return [];

      const minDistance = Math.min(...centers
        .map((center) => this.centerDistances?.[center.id])
        .filter((value) => Number.isFinite(value)));
      const maxDistance = Math.max(...centers
        .map((center) => this.centerDistances?.[center.id])
        .filter((value) => Number.isFinite(value)));

      const minPrice = Math.min(...centers
        .map((center) => this.getMembershipMinPrice(center.membership_fees))
        .filter((value) => Number.isFinite(value)));
      const maxPrice = Math.max(...centers
        .map((center) => this.getMembershipMinPrice(center.membership_fees))
        .filter((value) => Number.isFinite(value)));

      const scored = centers.map((center) => {
        const score = this.computeDssScore(center, {
          minDistance,
          maxDistance,
          minPrice,
          maxPrice,
        });

        const reasons = this.buildDssReasons(center);

        return {
          center,
          score,
          reasons,
        };
      });

      return scored
        .sort((a, b) => b.score - a.score)
        .slice(0, 6)
        .map((item, index) => ({
          ...item,
          rank: index + 1,
          matchPercent: Math.max(0, Math.min(100, Math.round(item.score))),
        }));
    },
  },
  async mounted() {
    this.updateDateTime();
    setInterval(() => this.updateDateTime(), 1000);
    try {
      const res = await api.get('/user');
      this.member = res.data;
          this.user = res.data;
        this.prefillEmergencyContactFromMember();
      this.applySavedPreferences(this.member?.member_preferences || null);
      this.applicationForm.signature_name = this.memberName;
      this.applicationForm.signed_at = new Date().toISOString().slice(0, 10);
      await this.fetchMemberPreferences();
      await this.fetchMemberships();
      await this.fetchTrainingCenters();
      await this.fetchTrainerSessions();
      await this.fetchTrainerSessionRequests();
      await this.fetchTrainerRequestTrainers();
      await this.fetchMemberBookings();
      await this.fetchMemberAttendance();
      await this.fetchNotifications();
      await this.fetchRecentAnnouncements();
      await this.handlePayMongoResumeFromRedirect();
      this.requestLocation();
      this.preferencesHydrated = true;
      document.addEventListener('click', this.handleDocumentClick);
    } catch (error) {
      this.$router.push('/login');
    }
  },
  beforeUnmount() {
    if (this.preferenceSaveTimeoutId) {
      clearTimeout(this.preferenceSaveTimeoutId);
      this.preferenceSaveTimeoutId = null;
    }
    if (this.paymongoCheckoutInterval) {
      clearInterval(this.paymongoCheckoutInterval);
      this.paymongoCheckoutInterval = null;
    }
    if (this.paymongoCheckoutWindowHandle) {
      this.paymongoCheckoutWindowHandle.close();
      this.paymongoCheckoutWindowHandle = null;
    }
    document.removeEventListener('click', this.handleDocumentClick);
    this.destroyMap();
  },
  methods: {
    normalizePhilippineMobile(value) {
      const input = String(value || '').trim();
      if (!input) return '+63';

      let normalized = input;

      if (!normalized.startsWith('+63')) {
        if (normalized.startsWith('+6')) normalized = '+63';
        else if (normalized.startsWith('+')) normalized = '+63';
        else if (normalized.startsWith('63')) normalized = '+63' + normalized.substring(2);
        else if (normalized.startsWith('0')) normalized = '+63' + normalized.substring(1);
        else if (normalized.startsWith('9')) normalized = '+63' + normalized;
        else normalized = '+63' + normalized.replace(/\D/g, '');
      }

      const rest = normalized.substring(3).replace(/\D/g, '');
      return '+63' + rest.substring(0, 10);
    },
    isValidPhilippineMobile(value) {
      return /^\+639\d{9}$/.test(String(value || '').trim());
    },
    prefillEmergencyContactFromMember() {
      if (!this.member) return;

      this.applicationForm.emergency_contact_name = this.member.emergency_contact_name || '';
      this.applicationForm.emergency_contact_number = this.normalizePhilippineMobile(this.member.emergency_contact_number);
    },
    formatApplicationEmergencyContactNumber() {
      this.applicationForm.emergency_contact_number = this.normalizePhilippineMobile(
        this.applicationForm.emergency_contact_number
      );
    },
    handleApplicationEmergencyContactPaste(event) {
      event.preventDefault();
      const pastedText = (event.clipboardData || window.clipboardData || {}).getData?.('text') || '';
      this.applicationForm.emergency_contact_number = this.normalizePhilippineMobile(pastedText);
    },
    handleProfileUpdated(data) {
      if (!data) return;
      this.user = { ...this.user, ...data };
    },

    handlePhotoUpdated(photo) {
      if (!this.user) return;
      const value = photo ? String(photo) : null;
      const normalized = !value
        ? null
        : (value.startsWith('http')
          ? value
          : storageUrl(value.replace(/^\/?storage\//, '').replace(/^\/+/, '')));
      this.user = { ...this.user, profile_photo: normalized };
    },
    resolvePhotoUrl(photo) {
      if (!photo) return null;
      const value = String(photo);
      if (value.startsWith('http')) return value;
      return storageUrl(value.replace(/^\/?storage\//, '').replace(/^\/+/, ''));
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
    switchSection(section) {
      this.activeSection = section;
      this.showNotifications = false;
      if (section === 'attendance') {
        this.fetchMemberAttendance();
      }
    },
    requestLocation() {
      this.locationError = '';
      if (!navigator.geolocation) {
        this.locationError = 'Geolocation is not supported by this browser.';
        return;
      }
      this.locationLoading = true;
      navigator.geolocation.getCurrentPosition(
        (position) => {
          this.userLocation = {
            lat: position.coords.latitude,
            lng: position.coords.longitude,
          };
          this.locationLoading = false;
        },
        (error) => {
          this.locationLoading = false;
          if (error.code === error.PERMISSION_DENIED) {
            this.locationError = 'Location permission denied.';
          } else if (error.code === error.POSITION_UNAVAILABLE) {
            this.locationError = 'Location information is unavailable.';
          } else {
            this.locationError = 'Unable to retrieve your location.';
          }
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
      );
    },
    async fetchTrainingCenters() {
      this.centersLoading = true;
      try {
        const res = await api.get('/member/training-centers');
        this.trainingCenters = Array.isArray(res.data) ? res.data : [];
      } catch (error) {
        this.trainingCenters = [];
      } finally {
        this.centersLoading = false;
      }
    },
    sanitizePreferences(input) {
      const source = input && typeof input === 'object' ? input : {};
      const allowedPriorities = ['balanced', 'nearest', 'highest_rated', 'lowest_price'];

      const preferredService = String(source.preferredService || '').trim();
      const rawBudget = source.maxBudget;
      const maxBudget = Number.isFinite(Number(rawBudget)) && Number(rawBudget) >= 0
        ? Number(rawBudget)
        : null;
      const prioritizeBy = allowedPriorities.includes(source.prioritizeBy)
        ? source.prioritizeBy
        : 'balanced';

      return {
        preferredService,
        maxBudget,
        prioritizeBy,
      };
    },
    applySavedPreferences(preferences) {
      const normalized = this.sanitizePreferences(preferences);
      this.suppressPreferenceAutoSave = true;
      this.memberPreferences = normalized;
      this.$nextTick(() => {
        this.suppressPreferenceAutoSave = false;
      });
    },
    async fetchMemberPreferences() {
      try {
        const res = await api.get('/member/preferences');
        this.applySavedPreferences(res?.data?.member_preferences || null);
      } catch (error) {
        // Use defaults if the preferences endpoint is unavailable.
      }
    },
    schedulePreferenceSave() {
      if (!this.preferencesHydrated || this.suppressPreferenceAutoSave) return;

      if (this.preferenceSaveTimeoutId) {
        clearTimeout(this.preferenceSaveTimeoutId);
      }

      this.preferenceSaveTimeoutId = setTimeout(() => {
        this.preferenceSaveTimeoutId = null;
        this.saveMemberPreferences();
      }, 500);
    },
    async saveMemberPreferences() {
      const payload = this.sanitizePreferences(this.memberPreferences);

      try {
        const res = await api.put('/member/preferences', payload);
        const savedPreferences = this.sanitizePreferences(res?.data?.member_preferences || payload);
        if (this.member) {
          this.member = {
            ...this.member,
            member_preferences: savedPreferences,
          };
        }
      } catch (error) {
        // Keep UI responsive even when saving preferences fails.
      }
    },
    async fetchMemberships() {
      try {
        const res = await api.get('/member/memberships');
        this.memberApplications = Array.isArray(res.data) ? res.data : [];
      } catch (error) {
        this.memberApplications = [];
      }
    },
    async fetchTrainerSessions() {
      this.sessionsLoading = true;
      try {
        const res = await api.get('/member/trainer-sessions');
        this.trainerSessions = Array.isArray(res.data) ? res.data : [];
      } catch (error) {
        this.trainerSessions = [];
      } finally {
        this.sessionsLoading = false;
      }
    },
    async fetchTrainerRequestTrainers() {
      try {
        const res = await api.get('/member/trainer-request-options/trainers');
        this.trainerRequestTrainers = Array.isArray(res.data) ? res.data : [];
      } catch (error) {
        this.trainerRequestTrainers = [];
      }
    },
    async fetchTrainerSessionRequests() {
      this.trainerRequestsLoading = true;
      try {
        const res = await api.get('/member/trainer-requests');
        this.trainerSessionRequests = Array.isArray(res.data) ? res.data : [];
      } catch (error) {
        this.trainerSessionRequests = [];
      } finally {
        this.trainerRequestsLoading = false;
      }
    },
    async submitTrainerSessionRequest() {
      if (!this.trainerRequestForm.trainer_id) return;

      this.trainerRequestSubmitting = true;
      try {
        const payload = {
          trainer_id: this.trainerRequestForm.trainer_id,
          request_type: this.trainerRequestForm.request_type,
          sparring_with: this.trainerRequestForm.request_type === 'sparring'
            ? this.trainerRequestForm.sparring_with
            : null,
          preferred_date: this.trainerRequestForm.preferred_date || null,
          preferred_start_time: this.trainerRequestForm.preferred_start_time || null,
          preferred_end_time: this.trainerRequestForm.preferred_end_time || null,
          goals: this.trainerRequestForm.goals || null,
        };

        await api.post('/member/trainer-requests', payload);

        await Swal.fire({
          title: '<span style="color: #059669;">Request sent</span>',
          html: '<span style="color: #6b7280;">Trainer request submitted. Please wait for approval.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          timer: 1800,
          timerProgressBar: true,
          showConfirmButton: false,
        });

        this.trainerRequestForm = {
          trainer_id: this.trainerRequestForm.trainer_id,
          request_type: 'class',
          sparring_with: 'trainer',
          preferred_date: '',
          preferred_start_time: '',
          preferred_end_time: '',
          goals: '',
        };

        await this.fetchTrainerSessionRequests();
      } catch (error) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Request failed</span>',
          text: error?.response?.data?.message || 'Unable to submit trainer request right now.',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          },
        });
      } finally {
        this.trainerRequestSubmitting = false;
      }
    },
    async fetchMemberBookings() {
      this.bookingsLoading = true;
      try {
        const res = await api.get('/member/trainer-session-bookings');
        this.memberBookings = Array.isArray(res.data) ? res.data : [];
      } catch (error) {
        this.memberBookings = [];
      } finally {
        this.bookingsLoading = false;
      }
    },
    async fetchMemberAttendance() {
      this.attendanceLoading = true;
      try {
        const res = await api.get('/member/attendance');
        this.memberAttendance = Array.isArray(res.data) ? res.data : [];
      } catch (error) {
        this.memberAttendance = [];
      } finally {
        this.attendanceLoading = false;
      }
    },
    canMemberCheckIn(item) {
      return Boolean(item && !item.check_in_at && !item.check_out_at && !['cancelled', 'no_show'].includes(String(item.status || '').toLowerCase()));
    },
    canMemberCheckOut(item) {
      return Boolean(item && item.check_in_at && !item.check_out_at && !['cancelled', 'no_show'].includes(String(item.status || '').toLowerCase()));
    },
    async checkInMemberAttendance(item) {
      if (!item || !this.canMemberCheckIn(item)) return;
      this.attendanceActionLoadingIds = [...this.attendanceActionLoadingIds, item.id];
      try {
        await api.post(`/member/attendance/${item.id}/check-in`);
        await Promise.all([this.fetchMemberAttendance(), this.fetchMemberBookings()]);
        await Swal.fire({
          title: '<span style="color: #059669;">Checked in</span>',
          text: 'Attendance check-in recorded for this session.',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Check-in failed</span>',
          text: error?.response?.data?.message || 'Unable to check in right now.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.attendanceActionLoadingIds = this.attendanceActionLoadingIds.filter((id) => id !== item.id);
      }
    },
    async checkOutMemberAttendance(item) {
      if (!item || !this.canMemberCheckOut(item)) return;
      this.attendanceActionLoadingIds = [...this.attendanceActionLoadingIds, item.id];
      try {
        await api.post(`/member/attendance/${item.id}/check-out`);
        await Promise.all([this.fetchMemberAttendance(), this.fetchMemberBookings()]);
        await Swal.fire({
          title: '<span style="color: #059669;">Checked out</span>',
          text: 'Attendance check-out recorded for this session.',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Check-out failed</span>',
          text: error?.response?.data?.message || 'Unable to check out right now.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.attendanceActionLoadingIds = this.attendanceActionLoadingIds.filter((id) => id !== item.id);
      }
    },
    async refreshDashboardFeatures() {
      this.dashboardFeaturesLoading = true;
      try {
        await Promise.all([
          this.fetchMemberships(),
          this.fetchTrainingCenters(),
          this.fetchTrainerSessions(),
          this.fetchTrainerSessionRequests(),
          this.fetchTrainerRequestTrainers(),
          this.fetchMemberBookings(),
          this.fetchMemberAttendance(),
        ]);
      } finally {
        this.dashboardFeaturesLoading = false;
      }
    },
    async bookSession(session) {
      if (!session || this.bookingSessionIds.includes(session.id)) return;

      this.bookingSessionIds = [...this.bookingSessionIds, session.id];
      try {
        await api.post(`/member/trainer-sessions/${session.id}/book`);
        await Swal.fire({
          title: '<span style="color: #059669;">Session booked</span>',
          html: '<span style="color: #6b7280;">Your trainer session booking is confirmed.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: {
            popup: 'rounded-2xl',
          },
        });
        await Promise.all([this.fetchTrainerSessions(), this.fetchMemberBookings()]);
      } catch (error) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Booking failed</span>',
          text: error?.response?.data?.message || 'Unable to book this session right now.',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          },
        });
      } finally {
        this.bookingSessionIds = this.bookingSessionIds.filter((id) => id !== session.id);
      }
    },
    async fetchNotifications() {
      this.notificationsLoading = true;
      try {
        const res = await api.get('/notifications', { params: { limit: 8 } });
        this.notifications = Array.isArray(res.data) ? res.data : [];
      } catch (error) {
        this.notifications = [];
      } finally {
        this.notificationsLoading = false;
      }
    },
    async fetchRecentAnnouncements() {
      this.announcementsLoading = true;
      try {
        const res = await api.get('/announcements/recent', { params: { limit: 6 } });
        this.recentAnnouncements = Array.isArray(res.data) ? res.data : [];
      } catch (error) {
        this.recentAnnouncements = [];
      } finally {
        this.announcementsLoading = false;
      }
    },
    async refreshMemberActivity() {
      this.activityLoading = true;
      try {
        await Promise.all([
          this.fetchMemberships(),
          this.fetchNotifications(),
          this.fetchRecentAnnouncements(),
        ]);
      } finally {
        this.activityLoading = false;
      }
    },
    async markNotificationAsRead(notification) {
      if (!notification || notification.is_read) return;
      try {
        await api.post(`/notifications/${notification.id}/mark-read`);
        notification.is_read = true;
      } catch (error) {
        // ignore to avoid blocking the UI
      }
    },
    async markAllNotificationsAsRead() {
      if (this.unreadNotificationsCount === 0) return;
      this.notificationsBusy = true;
      try {
        await api.post('/notifications/mark-all-read');
        this.notifications = this.notifications.map((notification) => ({
          ...notification,
          is_read: true,
        }));
      } catch (error) {
        // ignore to avoid blocking the UI
      } finally {
        this.notificationsBusy = false;
      }
    },
    toggleNotifications() {
      this.showNotifications = !this.showNotifications;
    },
    handleDocumentClick(event) {
      if (!this.showNotifications) return;

      const panel = this.$refs.notificationPanel;
      const button = this.$refs.notificationButton;
      const target = event.target;

      const clickedInsidePanel = panel && panel.contains(target);
      const clickedButton = button && button.contains(target);

      if (!clickedInsidePanel && !clickedButton) {
        this.showNotifications = false;
      }
    },
    async openNotification(notification) {
      if (!notification) return;

      if (!notification.is_read) {
        await this.markNotificationAsRead(notification);
      }

      await Swal.fire({
        title: notification.title || 'Notification',
        text: notification.message || 'No details available.',
        footer: `<span style="font-size:11px;color:#6b7280;text-transform:uppercase;letter-spacing:0.08em;">${this.formatDateTime(notification.created_at)}</span>`,
        confirmButtonColor: '#dc2626',
      });
    },
    async openCenterDetails(center) {
      this.drawerOpen = true;
      this.selectedCenter = center;
      this.showRegistrationForm = false;
      this.centerDetailsLoading = true;
      this.offers = [];
      this.medicalClearanceFile = null;
      this.resetApplicationForm();

      await this.fetchCenterDetails(center.id);
      await this.fetchMemberships();
      this.centerDetailsLoading = false;
    },
    closeDrawer() {
      this.closeMapPopup();
      this.drawerOpen = false;
      this.selectedCenter = null;
      this.showRegistrationForm = false;
      this.offers = [];
      this.medicalClearanceFile = null;
      this.resetApplicationForm();
    },
    async fetchCenterDetails(centerId) {
      try {
        const res = await api.get(`/member/training-centers/${centerId}`);
        this.selectedCenter = res.data;
        const memberReview = res.data?.member_review || null;
        this.reviewForm.rating = 0;
        this.reviewHoverRating = 0;
        this.reviewForm.review = String(memberReview?.review || '');
        this.offers = Array.isArray(res.data?.offers) ? res.data.offers : [];
        const membershipFees = Array.isArray(res.data?.membership_fees) ? res.data.membership_fees : [];
        this.selectedCenter.membership_fees = membershipFees;
        if (membershipFees.length > 0 && !this.applicationForm.membership_fee_id) {
          this.applicationForm.membership_fee_id = membershipFees[0].id;
        }
      } catch (error) {
        this.offers = [];
        this.reviewForm.rating = 0;
        this.reviewHoverRating = 0;
        this.reviewForm.review = '';
      }
    },
    async submitCenterReview() {
      if (!this.selectedCenter?.id) return;

      const rating = Number(this.reviewForm.rating);
      const review = String(this.reviewForm.review || '').trim();

      if (!Number.isFinite(rating) || rating < 1 || rating > 5) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Invalid rating</span>',
          text: 'Please choose a rating from 1 to 5 stars.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      if (review.length < 5) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Review too short</span>',
          text: 'Please provide at least 5 characters for your review.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      this.reviewSubmitting = true;
      try {
        await api.post(`/member/training-centers/${this.selectedCenter.id}/reviews`, {
          rating,
          review,
        });

        await Swal.fire({
          title: '<span style="color: #059669;">Review submitted</span>',
          confirmButtonColor: '#dc2626',
        });

        await this.fetchCenterDetails(this.selectedCenter.id);
        this.reviewHoverRating = 0;
      } catch (error) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Unable to submit review</span>',
          text: error?.response?.data?.message || 'Please try again later.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.reviewSubmitting = false;
      }
    },
    handleMedicalClearance(event) {
      const file = event.target.files && event.target.files[0];
      this.medicalClearanceFile = file || null;
    },
    resetApplicationForm() {
      this.applicationForm = {
        membership_fee_id: null,
        home_address: '',
        weight_kg: '',
        emergency_contact_name: this.member?.emergency_contact_name || '',
        emergency_contact_number: this.normalizePhilippineMobile(this.member?.emergency_contact_number),
        questionnaire: {
          medical_history: {
            heart_condition: false,
            high_blood_pressure: false,
            asthma: false,
            diabetes: false,
            epilepsy: false,
            bone_joint_injury: false,
            fractures: false,
            recent_surgery: false,
            under_medication: false,
            under_medication_details: '',
          },
          physical_limitations: {
            back_problems: false,
            knee_problems: false,
            shoulder_injury: false,
            neck_injury: false,
            chronic_pain: false,
          },
          combat_risk: {
            concussion_history: false,
            head_injury: false,
            fainting: false,
            chest_pain: false,
            dizziness: false,
          },
          physician_clearance: {
            restricted: false,
          },
        },
        waivers: {
          assumption_of_risk: false,
          liability_waiver: false,
          emergency_consent: false,
          photo_video_consent: false,
        },
        signature_name: this.memberName,
        signed_at: new Date().toISOString().slice(0, 10),
      };
    },
    async submitApplication() {
      if (!this.selectedCenter) return;

      if (!this.applicationForm.membership_fee_id) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Membership plan required</span>',
          html: '<span style="color: #6b7280;">Please select a membership plan before submitting.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          },
        });
        return;
      }

      if (!this.applicationForm.waivers.assumption_of_risk
        || !this.applicationForm.waivers.liability_waiver
        || !this.applicationForm.waivers.emergency_consent) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Waiver required</span>',
          html: '<span style="color: #6b7280;">Please accept the required waivers before submitting.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          },
        });
        return;
      }

      if (!String(this.applicationForm.emergency_contact_name || '').trim()) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Emergency contact required</span>',
          html: '<span style="color: #6b7280;">Please provide your emergency contact name.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          },
        });
        return;
      }

      this.applicationForm.emergency_contact_number = this.normalizePhilippineMobile(
        this.applicationForm.emergency_contact_number
      );

      if (!this.isValidPhilippineMobile(this.applicationForm.emergency_contact_number)) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Invalid emergency number</span>',
          html: '<span style="color: #6b7280;">Emergency contact number must be in +639XXXXXXXXX format.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          },
        });
        return;
      }

      this.applicationSubmitting = true;
      try {
        const weightKg = Number(this.applicationForm.weight_kg);
        if (!Number.isFinite(weightKg) || weightKg < 30 || weightKg > 250) {
          await Swal.fire({
            title: '<span style="color: #d97706;">Invalid weight</span>',
            html: '<span style="color: #6b7280;">Please enter your weight in kilograms (30-250).</span>',
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
            background: '#ffffff',
            color: '#111827',
            confirmButtonColor: '#dc2626',
            customClass: {
              popup: 'rounded-2xl',
              confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
            },
          });
          this.applicationSubmitting = false;
          return;
        }

        const detectedSport = inferSportFromCenter(this.selectedCenter || null);

        const formData = new FormData();
        formData.append('training_center_id', this.selectedCenter.id);
        formData.append('membership_fee_id', this.applicationForm.membership_fee_id);
        formData.append('home_address', this.applicationForm.home_address || '');
        formData.append('weight_kg', String(Math.round(weightKg * 100) / 100));
        formData.append('combat_sport', detectedSport);
        formData.append('emergency_contact_name', this.applicationForm.emergency_contact_name || '');
        formData.append('emergency_contact_number', this.applicationForm.emergency_contact_number || '');
        formData.append('questionnaire', JSON.stringify(this.applicationForm.questionnaire));
        formData.append('waivers', JSON.stringify(this.applicationForm.waivers));
        formData.append('signature_name', this.applicationForm.signature_name || this.memberName);
        formData.append('signed_at', this.applicationForm.signed_at || new Date().toISOString().slice(0, 10));

        if (this.medicalClearanceFile) {
          formData.append('medical_clearance', this.medicalClearanceFile);
        }

        const response = await api.post('/member/memberships', formData, {
          headers: { 'Content-Type': 'multipart/form-data' },
        });

        this.pendingApplication = response.data;
        this.paymentMethodSelected = null;
        this.paymentProofFile = null;
        this.showPaymentModal = true;

        await this.fetchMemberships();
      } catch (error) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Submission failed</span>',
          text: error?.response?.data?.message || 'Please review your form and try again.',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          },
        });
      } finally {
        this.applicationSubmitting = false;
      }
    },
    formatCurrency(amount, currency = 'PHP') {
      if (amount === null || amount === undefined || Number.isNaN(Number(amount))) return '—';
      return new Intl.NumberFormat('en-PH', {
        style: 'currency',
        currency: currency || 'PHP',
      }).format(Number(amount));
    },
    async cancelPendingApplicationPayment() {
      if (this.paymentSubmitting) return;

      if (!this.pendingApplication?.id) {
        this.showPaymentModal = false;
        this.paymentMethodSelected = null;
        this.paymentProofFile = null;
        return;
      }

      try {
        await api.delete(`/member/memberships/${this.pendingApplication.id}/cancel-payment`);
      } catch (error) {
        const message = error?.response?.data?.message || 'Unable to cancel the pending application right now.';
        await Swal.fire({
          title: '<span style="color: #dc2626;">Cancel failed</span>',
          text: message,
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          },
        });
        return;
      }

      this.showPaymentModal = false;
      this.paymentMethodSelected = null;
      this.paymentProofFile = null;
      this.pendingApplication = null;
      await this.fetchMemberships();
    },
    async submitPayment() {
      if (!this.paymentMethodSelected) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Payment method required</span>',
          text: 'Please select a payment method (Cash or Online).',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          },
        });
        return;
      }

      // Handle Cash payment
      if (this.paymentMethodSelected === 'cash') {
        await this.submitCashPayment();
        return;
      }

      // Handle Online payment (PayMongo)
      if (this.paymentMethodSelected === 'online') {
        await this.submitPayMongoPayment();
        return;
      }
    },

    async submitCashPayment() {
      this.paymentSubmitting = true;
      try {
        const formData = new FormData();
        formData.append('channel', 'cash');

        await api.post(`/member/memberships/${this.pendingApplication.id}/submit-payment`, formData, {
          headers: { 'Content-Type': 'multipart/form-data' },
        });

        this.showPaymentModal = false;
        await Swal.fire({
          title: '<span style="color: #d97706;">Cash payment selected</span>',
          html: '<span style="color: #6b7280;">Please pay at the training center.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: {
            popup: 'rounded-2xl',
          },
        });

        this.paymentMethodSelected = null;
        this.paymentProofFile = null;
        this.pendingApplication = null;
        
        await this.fetchMemberships();
      } catch (error) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Payment submission failed</span>',
          text: error?.response?.data?.message || 'Please try again later.',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          },
        });
      } finally {
        this.paymentSubmitting = false;
      }
    },

    async submitPayMongoPayment() {
      this.paymentSubmitting = true;
      try {
        const currentUrl = window.location.href.split('?')[0];
        const successUrl = currentUrl;
        const cancelUrl = currentUrl;

        // Step 2: Create PayMongo checkout
        const checkoutResponse = await api.post(
          `/member/memberships/${this.pendingApplication.id}/create-paymongo-checkout`,
          {
            success_url: successUrl,
            cancel_url: cancelUrl,
          }
        );

        const checkoutUrl = checkoutResponse.data.data.checkout_url;

        // Save state so we can continue checking status after redirect back.
        sessionStorage.setItem('paymongo_pending_application_id', String(this.pendingApplication.id));
        sessionStorage.setItem('paymongo_redirect_in_progress', '1');

        await Swal.fire({
          title: '<span style="color: #2563eb;">Redirecting to PayMongo</span>',
          html: '<span style="color: #6b7280;">You will continue payment on the secure PayMongo checkout page.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#2563eb" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#2563eb',
          timer: 1200,
          timerProgressBar: true,
          showConfirmButton: false,
          allowOutsideClick: false,
          allowEscapeKey: false,
          customClass: {
            popup: 'rounded-2xl',
          },
        });

        window.location.assign(checkoutUrl);

      } catch (error) {
        this.paymentSubmitting = false;
        await Swal.fire({
          title: '<span style="color: #dc2626;">Failed to create checkout</span>',
          text: error?.response?.data?.message || 'Please try again later.',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: {
            popup: 'rounded-2xl',
            confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          },
        });
      }
    },
    async handlePayMongoResumeFromRedirect() {
      const inProgress = sessionStorage.getItem('paymongo_redirect_in_progress') === '1';
      const pendingIdRaw = sessionStorage.getItem('paymongo_pending_application_id');

      if (!inProgress || !pendingIdRaw) return;

      sessionStorage.removeItem('paymongo_redirect_in_progress');
      sessionStorage.removeItem('paymongo_pending_application_id');

      const pendingApplicationId = Number(pendingIdRaw);
      if (!Number.isFinite(pendingApplicationId) || pendingApplicationId <= 0) return;

      this.paymentSubmitting = true;

      try {
        const response = await api.post(`/member/memberships/${pendingApplicationId}/confirm-paymongo-payment`);

        if (response.status === 202 || !response?.data?.application) {
          await Swal.fire({
            title: '<span style="color: #d97706;">Payment not completed yet</span>',
            html: '<span style="color: #6b7280;">Your PayMongo checkout was not completed. You can resume payment from your pending application.</span>',
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
            background: '#ffffff',
            color: '#111827',
            confirmButtonColor: '#dc2626',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
          });

          await this.fetchMemberships();
          return;
        }

        this.showPaymentModal = false;
        this.paymentMethodSelected = null;
        this.paymentProofFile = null;
        this.pendingApplication = null;

        await Swal.fire({
          title: '<span style="color: #059669;">Payment succeeded</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          timer: 3000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });

        await this.fetchMemberships();
      } catch (error) {
        // 202 means PayMongo hasn't marked it paid yet — not a real error
        if (error?.response?.status === 202) {
          await this.fetchMemberships();
        } else {
          await Swal.fire({
            title: '<span style="color: #dc2626;">Could not confirm payment</span>',
            text: error?.response?.data?.message || 'Please refresh the page in a moment. If the issue persists, contact support.',
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
            background: '#ffffff',
            color: '#111827',
            confirmButtonColor: '#dc2626',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
          });
          await this.fetchMemberships();
        }
      } finally {
        this.paymentSubmitting = false;
      }
    },
    formatApplicationStatus(status) {
      const labels = {
        pending_payment: 'Pending Payment',
        pending_approval: 'Pending Approval',
        approved: 'Approved',
        expired: 'Expired',
        rejected: 'Rejected',
        draft: 'Draft',
      };
      return labels[status] || status;
    },
    applicationStatusClass(status) {
      const classes = {
        pending_payment: 'border-amber-200 bg-amber-50 text-amber-700',
        pending_approval: 'border-amber-200 bg-amber-50 text-amber-700',
        approved: 'border-emerald-200 bg-emerald-50 text-emerald-700',
        expired: 'border-red-200 bg-red-50 text-red-700',
        rejected: 'border-red-200 bg-red-50 text-red-700',
      };
      return classes[status] || 'border-gray-200 bg-gray-50 text-gray-600';
    },
    resolveApplicationStatus(application) {
      if (!application) return 'draft';
      if (application.membership_effective_status) {
        return String(application.membership_effective_status).toLowerCase();
      }
      return String(application.status || 'draft').toLowerCase();
    },
    canManagePendingPayment(application) {
      if (!application || this.resolveApplicationStatus(application) !== 'pending_payment') return false;
      const payment = application.payment || {};
      // Hide if payment has moved beyond pending (post-webhook statuses)
      const alreadyProcessed = ['awaiting_frontdesk_payment', 'received_by_frontdesk', 'remitted_to_finance', 'received_by_finance', 'approved'].includes(payment.status);
      if (alreadyProcessed) return false;
      const paymentProcessed = Boolean(payment.frontdesk_received_at || payment.finance_received_at);
      return !paymentProcessed;
    },
    formatDateOnly(value) {
      if (!value) return '—';

      const dateKey = this.resolveDateKey(value);
      const parts = dateKey.match(/^(\d{4})-(\d{2})-(\d{2})$/);
      if (!parts) return '—';

      const date = new Date(Number(parts[1]), Number(parts[2]) - 1, Number(parts[3]));
      if (Number.isNaN(date.getTime())) return '—';

      return new Intl.DateTimeFormat('en-PH', {
        year: 'numeric',
        month: 'short',
        day: '2-digit',
      }).format(date);
    },
    resumePendingPayment(application) {
      if (!application) return;
      this.pendingApplication = application;
      this.paymentMethodSelected = null;
      this.paymentProofFile = null;
      this.showPaymentModal = true;
    },
    async cancelSelectedPendingPayment(application) {
      if (!application) return;
      this.pendingApplication = application;
      await this.cancelPendingApplicationPayment();
    },
    formatMembershipDaysLeft(daysLeft, isExpired) {
      if (isExpired) return 'Expired';

      const normalized = Number(daysLeft);
      if (!Number.isFinite(normalized)) return 'No expiry data';
      if (normalized === 0) return 'Expires today';
      if (normalized === 1) return '1 day left';
      if (normalized > 1) return `${normalized} days left`;
      return 'Expired';
    },
    bookingStatusClass(status) {
      const classes = {
        booked: 'border-blue-200 bg-blue-50 text-blue-700',
        attended: 'border-emerald-200 bg-emerald-50 text-emerald-700',
        cancelled: 'border-gray-200 bg-gray-50 text-gray-600',
      };
      return classes[status] || 'border-gray-200 bg-gray-50 text-gray-600';
    },
    getApplicationCenterName(application) {
      return application?.training_center?.center_name
        || application?.trainingCenter?.center_name
        || `Training Center #${application?.training_center_id || '—'}`;
    },
    getCenterNameById(centerId) {
      if (!centerId) return 'Training Center';
      const center = this.trainingCenters.find((item) => Number(item.id) === Number(centerId));
      if (center?.center_name) return center.center_name;

      const application = this.memberApplications.find((item) => Number(item.training_center_id) === Number(centerId));
      if (application?.training_center?.center_name) return application.training_center.center_name;
      if (application?.trainingCenter?.center_name) return application.trainingCenter.center_name;
      return `Training Center #${centerId}`;
    },
    resolveTrainerCenterName(trainer) {
      const explicitName = trainer?.training_center?.center_name || trainer?.trainingCenter?.center_name || trainer?.training_center_name;
      if (explicitName) return explicitName;
      return this.getCenterNameById(trainer?.training_center_id);
    },
    resolveSessionCenterName(session) {
      const explicitName = session?.training_center?.center_name || session?.trainingCenter?.center_name || session?.training_center_name;
      if (explicitName) return explicitName;
      return this.getCenterNameById(session?.training_center_id);
    },
    resolveBookingCenterName(booking) {
      const session = booking?.session || {};
      return this.resolveSessionCenterName(session);
    },
    formatDateTime(value) {
      if (!value) return '—';
      const date = new Date(value);
      if (Number.isNaN(date.getTime())) return '—';
      return new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        year: 'numeric',
        month: 'short',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
      }).format(date);
    },
    formatTimeOnly(value) {
      const hhmm = this.extractTimeHHmm(value);
      if (!hhmm) return '—';

      const [hour, minute] = hhmm.split(':');
      const date = new Date(2000, 0, 1, Number(hour), Number(minute));
      if (Number.isNaN(date.getTime())) return '—';

      return new Intl.DateTimeFormat('en-PH', {
        hour: '2-digit',
        minute: '2-digit',
      }).format(date);
    },
    resolveDateKey(value) {
      if (!value) return '';

      const raw = String(value).trim();
      if (!raw) return '';

      const dateOnly = raw.match(/^(\d{4})-(\d{2})-(\d{2})$/);
      if (dateOnly) {
        return `${dateOnly[1]}-${dateOnly[2]}-${dateOnly[3]}`;
      }

      const hasTimezone = /[zZ]$|[+-]\d{2}:\d{2}$/.test(raw);
      if (!hasTimezone) {
        const naiveDate = raw.match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (naiveDate) {
          return `${naiveDate[1]}-${naiveDate[2]}-${naiveDate[3]}`;
        }
      }

      const date = new Date(value);
      if (Number.isNaN(date.getTime())) return '';

      const parts = new Intl.DateTimeFormat('en-CA', {
        timeZone: 'Asia/Manila',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
      }).formatToParts(date);

      const year = parts.find((part) => part.type === 'year')?.value;
      const month = parts.find((part) => part.type === 'month')?.value;
      const day = parts.find((part) => part.type === 'day')?.value;

      if (!year || !month || !day) return '';
      return `${year}-${month}-${day}`;
    },
    extractTimeHHmm(value) {
      if (!value) return '';

      const raw = String(value).trim();
      if (!raw) return '';

      const plainTime = raw.match(/^(\d{1,2}):(\d{2})(?::\d{2})?$/);
      if (plainTime) {
        const hours = Number(plainTime[1]);
        const minutes = Number(plainTime[2]);
        if (!Number.isInteger(hours) || !Number.isInteger(minutes) || hours < 0 || hours > 23 || minutes < 0 || minutes > 59) {
          return '';
        }
        return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
      }

      const hasTimezone = /[zZ]$|[+-]\d{2}:\d{2}$/.test(raw);
      if (!hasTimezone) {
        const naiveDateTime = raw.match(/^\d{4}-\d{2}-\d{2}[ T](\d{1,2}):(\d{2})(?::\d{2})?/);
        if (naiveDateTime) {
          const hours = Number(naiveDateTime[1]);
          const minutes = Number(naiveDateTime[2]);
          if (!Number.isInteger(hours) || !Number.isInteger(minutes) || hours < 0 || hours > 23 || minutes < 0 || minutes > 59) {
            return '';
          }
          return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
        }
      }

      const date = new Date(value);
      if (Number.isNaN(date.getTime())) return '';

      const parts = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Asia/Manila',
        hour12: false,
        hour: '2-digit',
        minute: '2-digit',
      }).formatToParts(date);

      const hours = parts.find((part) => part.type === 'hour')?.value;
      const minutes = parts.find((part) => part.type === 'minute')?.value;

      if (!hours || !minutes) return '';
      return `${hours}:${minutes}`;
    },
    formatPaymentStatus(status) {
      const labels = {
        pending: 'Pending Review',
        approved: 'Approved',
        rejected: 'Rejected',
      };
      return labels[status] || status;
    },
    formatTrainerName(trainer) {
      if (!trainer) return 'Trainer';
      const first = trainer.first_name || '';
      const last = trainer.last_name || '';
      return `${first} ${last}`.trim() || trainer.name || trainer.email || 'Trainer';
    },
    formatTrainerInitials(trainer) {
      if (!trainer) return 'T';
      const first = (trainer.first_name || '').charAt(0).toUpperCase();
      const last = (trainer.last_name || '').charAt(0).toUpperCase();
      return (first + last) || 'T';
    },
    formatTrainerRequestType(item) {
      if (!item) return 'Session Request';
      if (item.request_type === 'class') return 'Class Request';
      if (item.request_type === 'sparring') {
        if (item.sparring_with === 'member') return 'Sparring Request (Member)';
        return 'Sparring Request (Trainer)';
      }
      return 'Session Request';
    },
    trainerRequestStatusClass(status) {
      const normalized = String(status || '').toLowerCase();
      if (normalized === 'approved') return 'border-emerald-200 bg-emerald-50 text-emerald-700';
      if (normalized === 'rejected') return 'border-red-200 bg-red-50 text-red-700';
      return 'border-amber-200 bg-amber-50 text-amber-700';
    },
    formatSectionTitle(sectionKey) {
      return sectionKey.replace(/_/g, ' ');
    },
    getMembershipMinPrice(membershipFees) {
      const fees = Array.isArray(membershipFees) ? membershipFees : [];
      const numeric = fees
        .map((fee) => Number(fee?.price))
        .filter((value) => Number.isFinite(value));

      if (numeric.length === 0) return Number.POSITIVE_INFINITY;
      return Math.min(...numeric);
    },
    getMembershipMaxPrice(membershipFees) {
      const fees = Array.isArray(membershipFees) ? membershipFees : [];
      const numeric = fees
        .map((fee) => Number(fee?.price))
        .filter((value) => Number.isFinite(value));

      if (numeric.length === 0) return 0;
      return Math.max(...numeric);
    },
    matchesPriceRange(membershipFees, selectedRange) {
      if (!selectedRange || selectedRange === 'all') return true;

      const minPrice = this.getMembershipMinPrice(membershipFees);
      if (!Number.isFinite(minPrice)) return false;

      if (selectedRange === 'under_1000') return minPrice < 1000;
      if (selectedRange === '1000_1999') return minPrice >= 1000 && minPrice <= 1999;
      if (selectedRange === '2000_2999') return minPrice >= 2000 && minPrice <= 2999;
      if (selectedRange === '3000_4999') return minPrice >= 3000 && minPrice <= 4999;
      if (selectedRange === '5000_plus') return minPrice >= 5000;

      return true;
    },
    getCenterPriceLabel(center) {
      const minPrice = this.getMembershipMinPrice(center?.membership_fees);
      const maxPrice = this.getMembershipMaxPrice(center?.membership_fees);

      if (!Number.isFinite(minPrice)) return 'No fees listed';
      if (minPrice === maxPrice) return `Starts at ${this.formatCurrency(minPrice)}`;
      return `${this.formatCurrency(minPrice)} - ${this.formatCurrency(maxPrice)}`;
    },
    getCenterRating(center) {
      const candidates = [
        center?.average_rating,
        center?.avg_rating,
        center?.rating,
        center?.ratings_average,
      ];

      for (const value of candidates) {
        const numeric = Number(value);
        if (Number.isFinite(numeric) && numeric > 0) return numeric;
      }

      return null;
    },
    formatCenterRating(value) {
      if (!Number.isFinite(Number(value))) return 'No rating';
      return `${Number(value).toFixed(1)} / 5`;
    },
    hasPreferredService(center) {
      const preferred = String(this.memberPreferences.preferredService || '').trim().toLowerCase();
      if (!preferred) return true;

      return (center?.offers || []).some((offer) => {
        const title = String(offer?.title || '').toLowerCase();
        const description = String(offer?.description || '').toLowerCase();
        return title.includes(preferred) || description.includes(preferred);
      });
    },
    normalizeLinear(value, min, max, invert = false) {
      if (!Number.isFinite(value)) return 0;
      if (!Number.isFinite(min) || !Number.isFinite(max) || min === max) return 50;
      const ratio = (value - min) / (max - min);
      const normalized = Math.max(0, Math.min(1, ratio));
      const score = invert ? (1 - normalized) * 100 : normalized * 100;
      return score;
    },
    computeDssScore(center, ranges) {
      const distance = this.centerDistances?.[center.id];
      const rating = this.getCenterRating(center);
      const minPrice = this.getMembershipMinPrice(center?.membership_fees);

      const distanceScore = this.normalizeLinear(distance, ranges.minDistance, ranges.maxDistance, true);
      const ratingScore = Number.isFinite(rating) ? this.normalizeLinear(rating, 0, 5) : 35;
      const priceScore = this.normalizeLinear(minPrice, ranges.minPrice, ranges.maxPrice, true);
      const serviceScore = this.hasPreferredService(center) ? 100 : 30;

      let weighted;
      if (this.memberPreferences.prioritizeBy === 'nearest') {
        weighted = distanceScore * 0.5 + priceScore * 0.2 + ratingScore * 0.15 + serviceScore * 0.15;
      } else if (this.memberPreferences.prioritizeBy === 'highest_rated') {
        weighted = ratingScore * 0.5 + distanceScore * 0.2 + priceScore * 0.15 + serviceScore * 0.15;
      } else if (this.memberPreferences.prioritizeBy === 'lowest_price') {
        weighted = priceScore * 0.5 + distanceScore * 0.2 + ratingScore * 0.15 + serviceScore * 0.15;
      } else {
        weighted = distanceScore * 0.3 + ratingScore * 0.3 + priceScore * 0.2 + serviceScore * 0.2;
      }

      if (Number.isFinite(Number(this.memberPreferences.maxBudget)) && Number(this.memberPreferences.maxBudget) > 0) {
        if (Number.isFinite(minPrice) && minPrice <= Number(this.memberPreferences.maxBudget)) {
          weighted += 8;
        } else {
          weighted -= 12;
        }
      }

      return weighted;
    },
    buildDssReasons(center) {
      const reasons = [];
      const distance = this.centerDistances?.[center.id];
      const rating = this.getCenterRating(center);
      const minPrice = this.getMembershipMinPrice(center?.membership_fees);
      const preferred = this.memberPreferences.preferredService;
      const offerCount = Array.isArray(center?.offers) ? center.offers.length : 0;

      if (Number.isFinite(distance)) {
        reasons.push(`About ${this.formatDistance(distance)} from your current location.`);
      }
      if (Number.isFinite(rating)) {
        reasons.push(`Rated ${this.formatCenterRating(rating)} based on available review data.`);
      }
      if (Number.isFinite(minPrice)) {
        reasons.push(`Membership starts at ${this.formatCurrency(minPrice)}.`);
      }
      if (preferred && this.hasPreferredService(center)) {
        reasons.push(`Matches your preferred combat sport: ${preferred}.`);
      }
      if (offerCount >= 4) {
        reasons.push('Offers multiple combat sport programs for more training options.');
      } else if (offerCount > 0) {
        reasons.push(`Offers ${offerCount} combat sport program${offerCount > 1 ? 's' : ''}.`);
      }

      if (Number.isFinite(Number(this.memberPreferences.maxBudget)) && Number(this.memberPreferences.maxBudget) > 0) {
        if (Number.isFinite(minPrice) && minPrice <= Number(this.memberPreferences.maxBudget)) {
          reasons.push(`Within your budget cap of ${this.formatCurrency(this.memberPreferences.maxBudget)}.`);
        }
      }

      return reasons.slice(0, 4);
    },
    async updateDistances() {
      if (!this.userLocation) return;
      this.distanceLoading = true;
      const distances = {};
      const markers = [];

      if (this.availableTrainingCenters.length > 0) {
        for (const center of this.availableTrainingCenters) {
          const coords = await this.resolveCenterCoords(center);
          if (!coords || Number.isNaN(coords.lat) || Number.isNaN(coords.lng)) continue;
          distances[center.id] = this.computeDistanceKm(
            this.userLocation.lat,
            this.userLocation.lng,
            coords.lat,
            coords.lng
          );
          markers.push({
            id: center.id,
            name: center.center_name,
            lat: coords.lat,
            lng: coords.lng,
          });
        }
      }

      this.centerDistances = distances;
      this.distanceLoading = false;
      await this.$nextTick();
      await this.updateMapMarkers(markers);
    },
    async loadLeaflet() {
      if (this.leafletPromise) return this.leafletPromise;

      this.leafletPromise = new Promise((resolve, reject) => {
        if (window.L) {
          delete window.L.Icon.Default.prototype._getIconUrl;
          window.L.Icon.Default.mergeOptions({
            iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
            iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
          });
          resolve(window.L);
          return;
        }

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

        const loadScript = () => {
          const script = document.createElement('script');
          script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
          script.async = true;
          script.onload = () => {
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
    async ensureMap() {
      if (!this.userLocation) return null;
      await this.loadLeaflet();
      if (this.mapInstance && this.$refs.locationMap) {
        this.mapInstance.invalidateSize();
        return this.mapInstance;
      }
      if (!this.$refs.locationMap) return null;

      const L = window.L;
      this.mapInstance = L.map(this.$refs.locationMap, {
        zoomControl: true,
        closePopupOnClick: true,
        zoomAnimation: false,
        fadeAnimation: false,
        markerZoomAnimation: false,
      });

      this.mapInstance.on('zoomstart', () => {
        this.closeMapPopup();
      });

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors',
      }).addTo(this.mapInstance);

      this.mapLayerGroup = L.layerGroup().addTo(this.mapInstance);
      this.mapInstance.setView([this.userLocation.lat, this.userLocation.lng], 13);
      return this.mapInstance;
    },
    async updateMapMarkers(markers) {
      const map = await this.ensureMap();
      if (!map || !this.mapLayerGroup) return;

      this.closeMapPopup();
      this.mapLayerGroup.clearLayers();

      const L = window.L;
      const bounds = [];
      const memberIcon = createPersonMapIcon(L);
      const trainingCenterIcon = createBuildingMapIcon(L);

      const userMarker = L.marker([this.userLocation.lat, this.userLocation.lng], {
        icon: memberIcon,
      });
      userMarker.bindPopup('You are here', {
        autoClose: true,
        closeOnClick: true,
      });
      userMarker.addTo(this.mapLayerGroup);
      bounds.push([this.userLocation.lat, this.userLocation.lng]);

      markers.forEach((marker) => {
        const point = L.marker([marker.lat, marker.lng], {
          icon: trainingCenterIcon,
        });
        point.bindPopup(marker.name || 'Training Center', {
          autoClose: true,
          closeOnClick: true,
        });
        point.addTo(this.mapLayerGroup);
        bounds.push([marker.lat, marker.lng]);
      });

      if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [24, 24] });
      }
    },
    closeMapPopup() {
      if (!this.mapInstance) return;
      try {
        this.mapInstance.closePopup();
        const popup = this.mapInstance._popup;
        if (popup && popup._map) {
          popup.remove();
        }
      } catch (error) {
        // Ignore Leaflet popup cleanup errors during map transitions.
      }
    },
    destroyMap() {
      this.closeMapPopup();
      if (this.mapLayerGroup) {
        try {
          this.mapLayerGroup.clearLayers();
        } catch (error) {
          // Ignore cleanup failures if the map is already gone.
        }
      }
      if (this.mapInstance) {
        try {
          this.mapInstance.off();
          this.mapInstance.remove();
        } catch (error) {
          // Ignore cleanup failures if Leaflet already disposed the map.
        }
      }
      this.mapLayerGroup = null;
      this.mapInstance = null;
    },
    async resolveCenterCoords(center) {
      if (!center) return null;
      if (center.lat !== undefined && center.lng !== undefined && center.lat !== null && center.lng !== null) {
        const lat = Number(center.lat);
        const lng = Number(center.lng);
        if (Number.isNaN(lat) || Number.isNaN(lng)) return null;
        return { lat, lng };
      }
      if (this.centerCoords[center.id]) return this.centerCoords[center.id];

      const cacheKey = `center-geo-${center.id}`;
      const cached = localStorage.getItem(cacheKey);
      if (cached) {
        try {
          const parsed = JSON.parse(cached);
          if (parsed && !Number.isNaN(parsed.lat) && !Number.isNaN(parsed.lng)) {
            this.centerCoords = { ...this.centerCoords, [center.id]: parsed };
            return parsed;
          }
        } catch (error) {
          // ignore invalid cache
        }
      }

      const address = center.full_address || this.buildAddress(center);
      const name = center.center_name || '';
      const city = center.city || '';
      const barangay = center.barangay || '';
      const zip = center.zip_code || '';
      if (!address && !name && !city) return null;

      try {
        const queries = [
          [name, address, city, zip, 'Philippines'].filter(Boolean).join(', '),
          [address, city, zip, 'Philippines'].filter(Boolean).join(', '),
          [name, barangay, city, 'Philippines'].filter(Boolean).join(', '),
          [barangay, city, 'Philippines'].filter(Boolean).join(', '),
          [name, city, 'Philippines'].filter(Boolean).join(', '),
        ].filter(Boolean);

        for (const query of queries) {
          const coords = await this.geocodeQuery(query);
          if (coords) {
            this.centerCoords = { ...this.centerCoords, [center.id]: coords };
            localStorage.setItem(cacheKey, JSON.stringify(coords));
            return coords;
          }
        }
      } catch (error) {
        return null;
      }
    },
    async geocodeQuery(query) {
      await this.sleep(450);
      const url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=ph&q=${encodeURIComponent(query)}`;
      const res = await fetch(url, {
        headers: {
          Accept: 'application/json',
          'Accept-Language': 'en',
        },
      });
      if (!res.ok) return null;
      const data = await res.json();
      if (!Array.isArray(data) || data.length === 0) return null;
      const lat = Number(data[0].lat);
      const lng = Number(data[0].lon);
      if (Number.isNaN(lat) || Number.isNaN(lng)) return null;
      return { lat, lng };
    },
    sleep(ms) {
      return new Promise((resolve) => setTimeout(resolve, ms));
    },
    computeDistanceKm(lat1, lng1, lat2, lng2) {
      const toRad = (value) => (value * Math.PI) / 180;
      const r = 6371;
      const dLat = toRad(lat2 - lat1);
      const dLng = toRad(lng2 - lng1);
      const a = Math.sin(dLat / 2) ** 2
        + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
      const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
      return r * c;
    },
    formatDistance(value) {
      if (value === null || value === undefined || Number.isNaN(value)) return '—';
      return `${value.toFixed(1)} km`;
    },
    buildAddress(center) {
      if (!center) return '—';
      const parts = [center.floor_no, center.barangay, center.city, center.landmark ? `(${center.landmark})` : null, center.zip_code];
      return parts.filter(Boolean).join(', ');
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
        background: '#ffffff',
        color: '#111827',
        reverseButtons: true,
        customClass: {
          popup: 'rounded-2xl',
          confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          cancelButton: 'rounded-xl px-6 py-2.5 font-semibold',
        },
      });

      if (result.isConfirmed) {
        try {
          await api.post('/logout');
        } catch (error) {
          // ignore
        }
        localStorage.removeItem('token');
        localStorage.removeItem('member_token');

        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Logged Out Successfully</span>',
          html: '<span style="color: #6b7280;">You have been logged out. See you next time!</span>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          timer: 1500,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: {
            popup: 'rounded-2xl',
          },
        });

        this.$router.push('/login');
      }
    },
  },
};
</script>

<style scoped>
/* ============================================
   CombatPro Premium White-Theme — Member Portal
   ============================================ */

/* Sidebar scrollbar */
.sidebar-nav::-webkit-scrollbar { width: 4px; }
.sidebar-nav::-webkit-scrollbar-track { background: transparent; }
.sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 2px; }
.sidebar-nav::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.15); }

/* Smooth transitions */
a, button { transition: all 0.3s ease; }

/* Card hover glow interaction */
.group:hover .group-hover\:opacity-100 { opacity: 1; }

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

/* Pulse animation */
@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}
.animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }

/* Drawer scrollbar */
.overflow-y-auto::-webkit-scrollbar { width: 4px; }
.overflow-y-auto::-webkit-scrollbar-track { background: transparent; }
.overflow-y-auto::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 2px; }
.overflow-y-auto::-webkit-scrollbar-thumb:hover { background: #d1d5db; }
</style>