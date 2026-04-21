<template>
  <div class="admin-dashboard min-h-screen overflow-x-hidden bg-[#f8f9fc]">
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
          <div class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-red-500 to-red-700 shadow-lg shadow-red-600/30 ring-1 ring-white/10">
            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <div class="text-sm font-black tracking-tight text-white">COMBATPRO</div>
            <div class="text-[8px] font-bold uppercase tracking-[0.3em] text-red-400">Admin Panel</div>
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
        <nav class="sidebar-nav flex-1 space-y-1 overflow-y-auto p-3">
          <!-- Dashboard -->
          <button
            @click="activeSection = 'dashboard'"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeSection === 'dashboard'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span class="truncate">Dashboard</span>
          </button>

          <!-- Members -->
          <button
            @click="activeSection = 'members'"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeSection === 'members'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
            </svg>
            <span class="truncate">Members</span>
          </button>

          <!-- Training Centers -->
          <button
            @click="activeSection = 'training-centers'"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeSection === 'training-centers'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span class="truncate">Training Centers</span>
          </button>

          <div class="border-t border-white/[0.06] my-4"></div>

        </nav>
      </div>
    </aside>

    <!-- ══════════════ MAIN CONTENT AREA ══════════════ -->
    <div class="flex-1 min-h-screen lg:ml-64">

      <!-- HEADER -->
      <header class="relative bg-white/80 backdrop-blur-xl border-b border-gray-200/60 sticky top-0 z-30">
        <div class="absolute inset-x-0 bottom-0 h-[2px] bg-gradient-to-r from-transparent via-red-500/40 to-transparent"></div>
        <div class="px-4 py-3 sm:px-6 sm:py-4 lg:px-8">
          <div class="flex items-center justify-between gap-3">

            <!-- LEFT: Page Title -->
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
                <h1 class="truncate text-lg font-black uppercase tracking-tight text-gray-900 sm:text-2xl">
                {{ activeSection === 'dashboard' ? 'Admin Dashboard' : activeSection === 'training-centers' ? 'Training Center Management' : 'Member Verification' }}
                </h1>
                <p class="hidden sm:block text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mt-0.5">CombatPro  -  Admin</p>
              </div>
            </div>

            <!-- RIGHT: DateTime & Logout -->
            <div class="flex items-center gap-2 sm:gap-4">
              <!-- DateTime Display -->
              <span class="hidden md:block text-sm text-gray-400 whitespace-nowrap">{{ currentDateTime }}</span>

              <button
                @click="logout"
                class="group relative inline-flex items-center gap-2 overflow-hidden rounded-xl border-2 border-gray-900 bg-white px-3 py-2 text-xs font-bold uppercase tracking-wider text-gray-900 shadow-sm transition-all duration-300 hover:bg-gray-900 hover:text-white hover:-translate-y-0.5 sm:px-5 sm:py-2.5 sm:text-sm"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="hidden sm:inline">Logout</span>
              </button>
            </div>
          </div>
        </div>
      </header>

      <!-- CONTENT -->
      <main class="space-y-6 p-4 sm:p-6 lg:p-8">

        <!-- ══════════════ DASHBOARD SECTION ══════════════ -->
        <div v-if="activeSection === 'dashboard'" class="space-y-6">

          <!-- Welcome Banner -->
          <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-8 shadow-sm transition-all duration-500 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1">
            <!-- Top glow line -->
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
            <div class="h-1.5 absolute top-0 left-0 right-0 bg-gradient-to-r from-red-600 via-red-500 to-red-600 rounded-t-2xl"></div>
            <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full bg-red-100/40 blur-3xl"></div>
            <div class="flex items-center gap-4 relative">
              <div class="grid h-14 w-14 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 shadow-sm">
                <svg class="h-7 w-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </div>
              <div>
                <h2 class="text-2xl md:text-3xl font-black uppercase tracking-tight text-gray-900">Welcome to CombatPro</h2>
                <p class="text-sm text-gray-500 mt-1">Manage training centers and member verifications with ease</p>
              </div>
            </div>
          </div>

          <!-- Stats -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Centers -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1 overflow-hidden">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="pointer-events-none absolute -top-10 -right-10 h-24 w-24 rounded-full bg-blue-500/5 blur-2xl transition-all duration-500 group-hover:bg-blue-500/10"></div>
              <div class="flex items-start justify-between relative">
                <div class="flex-1">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Total Centers</p>
                  <h3 class="text-3xl font-black text-gray-900 mt-2 font-mono">{{ pending.length + approved.length + rejected.length }}</h3>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                  <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Total Members -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1 overflow-hidden">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="pointer-events-none absolute -top-10 -right-10 h-24 w-24 rounded-full bg-red-500/5 blur-2xl transition-all duration-500 group-hover:bg-red-500/10"></div>
              <div class="flex items-start justify-between relative">
                <div class="flex-1">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Total Members</p>
                  <h3 class="text-3xl font-black text-gray-900 mt-2 font-mono">{{ memberPending.length + memberApproved.length + memberRejected.length }}</h3>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                  <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Pending Reviews -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1 overflow-hidden">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="pointer-events-none absolute -top-10 -right-10 h-24 w-24 rounded-full bg-amber-500/5 blur-2xl transition-all duration-500 group-hover:bg-amber-500/10"></div>
              <div class="flex items-start justify-between relative">
                <div class="flex-1">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Pending Reviews</p>
                  <h3 class="text-3xl font-black text-gray-900 mt-2 font-mono">{{ pending.length + memberPending.length }}</h3>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-amber-500 to-amber-500/0"></div>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-amber-50 ring-1 ring-amber-100">
                  <svg class="h-6 w-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Approved -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1 overflow-hidden">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="pointer-events-none absolute -top-10 -right-10 h-24 w-24 rounded-full bg-emerald-500/5 blur-2xl transition-all duration-500 group-hover:bg-emerald-500/10"></div>
              <div class="flex items-start justify-between relative">
                <div class="flex-1">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Approved</p>
                  <h3 class="text-3xl font-black text-gray-900 mt-2 font-mono">{{ approved.length + memberApproved.length }}</h3>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-500/0"></div>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-emerald-50 ring-1 ring-emerald-100">
                  <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
            </div>
          </div>

          <!-- Quick Actions + Recent Activity -->
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Activity -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="border-b border-gray-100 bg-gray-50 px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="grid h-8 w-8 place-items-center rounded-lg bg-red-50 ring-1 ring-red-100">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </div>
                  <h2 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">Recent Activity</h2>
                </div>
              </div>
              <div class="p-6 space-y-3">
                <div v-if="activities.length === 0" class="text-center py-16">
                  <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  <p class="text-lg font-bold text-gray-400">No Activities Yet</p>
                  <p class="text-sm text-gray-400 mt-1">Activity will appear here as actions are performed</p>
                </div>
                <div
                  v-for="activity in activities"
                  :key="activity.id"
                  class="flex items-center gap-3 p-4 rounded-xl border border-gray-100 bg-white transition-all duration-300 hover:border-red-200 hover:bg-red-50/30 hover:shadow-sm"
                >
                  <div class="h-2 w-2 rounded-full bg-red-500 animate-pulse flex-shrink-0"></div>
                  <div class="flex-1 min-w-0">
                    <p class="text-gray-900 font-semibold text-sm truncate">{{ activity.description }}</p>
                    <p class="text-gray-400 text-xs mt-0.5">{{ activity.time_ago }}</p>
                  </div>
                </div>
              </div>
            </div>

            <!-- Quick Actions -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="border-b border-gray-100 bg-gray-50 px-6 py-4">
                <div class="flex items-center gap-3">
                  <div class="grid h-8 w-8 place-items-center rounded-lg bg-red-50 ring-1 ring-red-100">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                  </div>
                  <h2 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">Quick Actions</h2>
                </div>
              </div>
              <div class="p-6 grid grid-cols-1 gap-3">
                <button
                  @click="activeSection = 'training-centers'"
                  class="group/btn relative w-full overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 py-4 font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]"
                >
                  <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
                  <span class="relative flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Manage Training Centers
                  </span>
                </button>
                <button
                  @click="activeSection = 'members'"
                  class="w-full rounded-xl border-2 border-gray-900 bg-white px-6 py-4 font-bold uppercase tracking-wider text-gray-900 transition-all duration-300 hover:bg-gray-900 hover:text-white hover:scale-[1.03] active:scale-[0.97]"
                >
                  <span class="flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                    </svg>
                    Manage Members
                  </span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- ══════════════ TRAINING CENTERS SECTION ══════════════ -->
        <div v-if="activeSection === 'training-centers'" class="space-y-6">

          <!-- Stats -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Pending Centers -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-amber-200 hover:shadow-xl hover:shadow-amber-100/50 hover:-translate-y-1 overflow-hidden">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-amber-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="flex items-start justify-between">
                <div>
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Pending Centers</p>
                  <p class="text-4xl font-black text-gray-900 mt-2 font-mono">{{ pending.length }}</p>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-amber-400 to-amber-400/0"></div>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-amber-50 ring-1 ring-amber-100">
                  <svg class="h-6 w-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Approved Centers -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-100/50 hover:-translate-y-1 overflow-hidden">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-emerald-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="flex items-start justify-between">
                <div>
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Approved Centers</p>
                  <p class="text-4xl font-black text-gray-900 mt-2 font-mono">{{ approved.length }}</p>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-500/0"></div>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-emerald-50 ring-1 ring-emerald-100">
                  <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Rejected Centers -->
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1 overflow-hidden">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="flex items-start justify-between">
                <div>
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Rejected Centers</p>
                  <p class="text-4xl font-black text-gray-900 mt-2 font-mono">{{ rejected.length }}</p>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                  <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
              </div>
            </div>
          </div>

          <!-- ═══ PENDING TRAINING CENTERS ═══ -->
          <section class="group relative rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
            <div class="bg-gray-50 border-b border-gray-100 px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="grid h-8 w-8 place-items-center rounded-lg bg-amber-50 ring-1 ring-amber-100">
                  <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <h2 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">Pending Registrations</h2>
                <span class="rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-amber-600">{{ pending.length }}</span>
              </div>
            </div>

            <div class="p-6">
              <!-- Controls -->
              <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div class="flex items-center gap-3">
                  <label class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">Show</label>
                  <select
                    v-model="pendingPerPage"
                    @change="pendingCurrentPage = 1"
                    class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                  >
                    <option :value="5">5</option>
                    <option :value="10">10</option>
                    <option :value="25">25</option>
                    <option :value="50">50</option>
                    <option :value="100">100</option>
                  </select>
                  <label class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">entries</label>
                </div>

                <div class="relative w-full md:w-72">
                  <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                  <input
                    v-model="pendingSearch"
                    type="text"
                    placeholder="Search pending..."
                    class="w-full rounded-xl border border-gray-200 bg-white pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                  />
                </div>
              </div>

              <div v-if="pending.length === 0" class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                </svg>
                <p class="text-lg font-bold text-gray-400">No Pending Registrations</p>
                <p class="text-sm text-gray-400 mt-1">All registrations have been reviewed</p>
              </div>

              <div v-else-if="filteredPending.length === 0" class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <p class="text-lg font-bold text-gray-400">No Results</p>
                <p class="text-sm text-gray-400 mt-1">No results found for "{{ pendingSearch }}"</p>
              </div>

              <div v-else class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <table class="w-full">
                  <thead>
                    <tr class="bg-gray-50">
                      <th @click="sortPending('center_name')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">
                        <div class="flex items-center gap-2">
                          <span>Gym Name</span>
                          <svg v-if="pendingSortKey === 'center_name'" class="w-3.5 h-3.5 text-red-500" :class="{ 'rotate-180': pendingSortOrder === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                          <svg v-else class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                        </div>
                      </th>
                      <th @click="sortPending('user.name')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">
                        <div class="flex items-center gap-2">
                          <span>Owner</span>
                          <svg v-if="pendingSortKey === 'user.name'" class="w-3.5 h-3.5 text-red-500" :class="{ 'rotate-180': pendingSortOrder === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                          <svg v-else class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                        </div>
                      </th>
                      <th @click="sortPending('verification_tier')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">
                        <div class="flex items-center gap-2">
                          <span>Tier</span>
                          <svg v-if="pendingSortKey === 'verification_tier'" class="w-3.5 h-3.5 text-red-500" :class="{ 'rotate-180': pendingSortOrder === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                          <svg v-else class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                        </div>
                      </th>
                      <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Actions</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr v-for="center in paginatedPending" :key="center.id" class="hover:bg-red-50/30 transition-colors duration-300">
                      <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                          <div class="grid h-10 w-10 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                            <span class="text-red-600 font-black text-sm">{{ center.center_name.charAt(0) }}</span>
                          </div>
                          <span class="text-gray-900 font-bold text-sm">{{ center.center_name }}</span>
                        </div>
                      </td>
                      <td class="px-6 py-4">
                        <p class="text-gray-900 font-semibold text-sm">{{ center.user.name }}</p>
                        <p class="text-gray-400 text-xs">{{ center.email }}</p>
                      </td>
                      <td class="px-6 py-4">
                        <span v-if="center.verification_tier === 'TIER_1'" class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.15em] text-blue-600">
                          <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                          Tier 1
                        </span>
                        <span v-else-if="center.verification_tier === 'TIER_2'" class="inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.15em] text-amber-600">
                          Tier 2
                        </span>
                      </td>
                      <td class="px-6 py-4">
                        <button
                          @click="viewDocuments(center)"
                          class="group/btn relative inline-flex items-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]"
                        >
                          <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
                          <svg class="w-4 h-4 relative" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                          </svg>
                          <span class="relative">Review</span>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div v-if="filteredPending.length > 0" class="flex flex-col md:flex-row justify-between items-center mt-6 gap-4">
                <p class="text-sm text-gray-500">
                  Showing <span class="font-bold text-gray-900">{{ pendingStartIndex + 1 }}</span> to <span class="font-bold text-gray-900">{{ Math.min(pendingEndIndex, filteredPending.length) }}</span> of <span class="font-bold text-gray-900">{{ filteredPending.length }}</span> entries
                  <span v-if="pendingSearch" class="text-red-600 font-semibold">(filtered from {{ pending.length }} total)</span>
                </p>
                <div class="flex items-center gap-1.5">
                  <button @click="pendingCurrentPage = 1" :disabled="pendingCurrentPage === 1" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" /></svg></button>
                  <button @click="pendingCurrentPage--" :disabled="pendingCurrentPage === 1" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg></button>
                  <template v-for="page in pendingVisiblePages" :key="'pending-' + page">
                    <button v-if="page === '...'" class="px-3 py-2 text-gray-400 text-sm">...</button>
                    <button v-else @click="pendingCurrentPage = page"
                      :class="[pendingCurrentPage === page ? 'bg-red-50 border-red-200 text-red-600 ring-1 ring-red-100 font-bold' : 'bg-white border-gray-200 text-gray-600 hover:border-red-200 hover:bg-red-50/50']"
                      class="px-3.5 py-2 rounded-lg border text-sm font-semibold shadow-sm transition-all duration-300">
                      {{ page }}
                    </button>
                  </template>
                  <button @click="pendingCurrentPage++" :disabled="pendingCurrentPage === pendingTotalPages" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg></button>
                  <button @click="pendingCurrentPage = pendingTotalPages" :disabled="pendingCurrentPage === pendingTotalPages" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" /></svg></button>
                </div>
              </div>
            </div>
          </section>

          <!-- ═══ APPROVED TRAINING CENTERS ═══ -->
          <section class="group relative rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
            <div class="bg-gray-50 border-b border-gray-100 px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="grid h-8 w-8 place-items-center rounded-lg bg-emerald-50 ring-1 ring-emerald-100">
                  <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <h2 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">Approved Training Centers</h2>
                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-emerald-600">{{ approved.length }}</span>
              </div>
            </div>

            <div class="p-6">
              <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div class="flex items-center gap-3">
                  <label class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">Show</label>
                  <select v-model="approvedPerPage" @change="approvedCurrentPage = 1" class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100">
                    <option :value="5">5</option><option :value="10">10</option><option :value="25">25</option><option :value="50">50</option><option :value="100">100</option>
                  </select>
                  <label class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">entries</label>
                </div>
                <div class="relative w-full md:w-72">
                  <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                  <input v-model="approvedSearch" type="text" placeholder="Search approved..." class="w-full rounded-xl border border-gray-200 bg-white pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100" />
                </div>
              </div>

              <div v-if="approved.length === 0" class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <p class="text-lg font-bold text-gray-400">No Approved Centers</p>
                <p class="text-sm text-gray-400 mt-1">Approved centers will appear here</p>
              </div>
              <div v-else-if="filteredApproved.length === 0" class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <p class="text-lg font-bold text-gray-400">No Results</p>
                <p class="text-sm text-gray-400 mt-1">No results found for "{{ approvedSearch }}"</p>
              </div>

              <div v-else class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <table class="w-full">
                  <thead>
                    <tr class="bg-gray-50">
                      <th @click="sortApproved('center_name')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">
                        <div class="flex items-center gap-2"><span>Gym Name</span>
                          <svg v-if="approvedSortKey === 'center_name'" class="w-3.5 h-3.5 text-red-500" :class="{ 'rotate-180': approvedSortOrder === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                          <svg v-else class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                        </div>
                      </th>
                      <th @click="sortApproved('user.name')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">
                        <div class="flex items-center gap-2"><span>Owner</span>
                          <svg v-if="approvedSortKey === 'user.name'" class="w-3.5 h-3.5 text-red-500" :class="{ 'rotate-180': approvedSortOrder === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                          <svg v-else class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                        </div>
                      </th>
                      <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Verified</th>
                      <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Details</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr v-for="center in paginatedApproved" :key="center.id" class="hover:bg-red-50/30 transition-colors duration-300">
                      <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                          <div class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 ring-1 ring-emerald-100">
                            <span class="text-emerald-600 font-black text-sm">{{ center.center_name.charAt(0) }}</span>
                          </div>
                          <span class="text-gray-900 font-bold text-sm">{{ center.center_name }}</span>
                        </div>
                      </td>
                      <td class="px-6 py-4">
                        <p class="text-gray-900 font-semibold text-sm">{{ center.user.name }}</p>
                        <p class="text-gray-400 text-xs">{{ center.email }}</p>
                      </td>
                      <td class="px-6 py-4">
                        <p class="text-sm font-mono font-bold text-gray-900">{{ formatDate(center.updated_at) }}</p>
                      </td>
                      <td class="px-6 py-4">
                        <button @click="viewDocuments(center)" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-bold text-gray-700 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-md hover:-translate-y-0.5">
                          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                          View
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div v-if="filteredApproved.length > 0" class="flex flex-col md:flex-row justify-between items-center mt-6 gap-4">
                <p class="text-sm text-gray-500">
                  Showing <span class="font-bold text-gray-900">{{ approvedStartIndex + 1 }}</span> to <span class="font-bold text-gray-900">{{ Math.min(approvedEndIndex, filteredApproved.length) }}</span> of <span class="font-bold text-gray-900">{{ filteredApproved.length }}</span> entries
                  <span v-if="approvedSearch" class="text-red-600 font-semibold">(filtered from {{ approved.length }} total)</span>
                </p>
                <div class="flex items-center gap-1.5">
                  <button @click="approvedCurrentPage = 1" :disabled="approvedCurrentPage === 1" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" /></svg></button>
                  <button @click="approvedCurrentPage--" :disabled="approvedCurrentPage === 1" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg></button>
                  <template v-for="page in approvedVisiblePages" :key="'approved-' + page">
                    <button v-if="page === '...'" class="px-3 py-2 text-gray-400 text-sm">...</button>
                    <button v-else @click="approvedCurrentPage = page" :class="[approvedCurrentPage === page ? 'bg-red-50 border-red-200 text-red-600 ring-1 ring-red-100 font-bold' : 'bg-white border-gray-200 text-gray-600 hover:border-red-200 hover:bg-red-50/50']" class="px-3.5 py-2 rounded-lg border text-sm font-semibold shadow-sm transition-all duration-300">{{ page }}</button>
                  </template>
                  <button @click="approvedCurrentPage++" :disabled="approvedCurrentPage === approvedTotalPages" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg></button>
                  <button @click="approvedCurrentPage = approvedTotalPages" :disabled="approvedCurrentPage === approvedTotalPages" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" /></svg></button>
                </div>
              </div>
            </div>
          </section>

          <!-- ═══ REJECTED TRAINING CENTERS ═══ -->
          <section class="group relative rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
            <div class="bg-gray-50 border-b border-gray-100 px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="grid h-8 w-8 place-items-center rounded-lg bg-red-50 ring-1 ring-red-100">
                  <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <h2 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">Rejected Registrations</h2>
                <span class="rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-red-600">{{ rejected.length }}</span>
              </div>
            </div>

            <div class="p-6">
              <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div class="flex items-center gap-3">
                  <label class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">Show</label>
                  <select v-model="rejectedPerPage" @change="rejectedCurrentPage = 1" class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100">
                    <option :value="5">5</option><option :value="10">10</option><option :value="25">25</option><option :value="50">50</option><option :value="100">100</option>
                  </select>
                  <label class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">entries</label>
                </div>
                <div class="relative w-full md:w-72">
                  <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                  <input v-model="rejectedSearch" type="text" placeholder="Search rejected..." class="w-full rounded-xl border border-gray-200 bg-white pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100" />
                </div>
              </div>

              <div v-if="rejected.length === 0" class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
                <p class="text-lg font-bold text-gray-400">No Rejected Registrations</p>
                <p class="text-sm text-gray-400 mt-1">Rejected registrations will appear here</p>
              </div>
              <div v-else-if="filteredRejected.length === 0" class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <p class="text-lg font-bold text-gray-400">No Results</p>
                <p class="text-sm text-gray-400 mt-1">No results found for "{{ rejectedSearch }}"</p>
              </div>

              <div v-else class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <table class="w-full">
                  <thead>
                    <tr class="bg-gray-50">
                      <th @click="sortRejected('center_name')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">
                        <div class="flex items-center gap-2"><span>Gym Name</span>
                          <svg v-if="rejectedSortKey === 'center_name'" class="w-3.5 h-3.5 text-red-500" :class="{ 'rotate-180': rejectedSortOrder === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                          <svg v-else class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                        </div>
                      </th>
                      <th @click="sortRejected('user.name')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">
                        <div class="flex items-center gap-2"><span>Owner</span>
                          <svg v-if="rejectedSortKey === 'user.name'" class="w-3.5 h-3.5 text-red-500" :class="{ 'rotate-180': rejectedSortOrder === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                          <svg v-else class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                        </div>
                      </th>
                      <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Rejected</th>
                      <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Details</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr v-for="center in paginatedRejected" :key="center.history_id || center.id" class="hover:bg-red-50/30 transition-colors duration-300">
                      <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                          <div class="grid h-10 w-10 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                            <span class="text-red-600 font-black text-sm">{{ center.center_name.charAt(0) }}</span>
                          </div>
                          <span class="text-gray-900 font-bold text-sm">{{ center.center_name }}</span>
                        </div>
                      </td>
                      <td class="px-6 py-4 text-gray-900 font-semibold text-sm">{{ center.user.name }}</td>
                      <td class="px-6 py-4">
                        <p class="text-sm font-mono font-bold text-gray-900">{{ formatDate(center.rejected_at || center.updated_at) }}</p>
                      </td>
                      <td class="px-6 py-4">
                        <button @click="viewDocuments(center)" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-bold text-gray-700 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-md hover:-translate-y-0.5">
                          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                          View
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div v-if="filteredRejected.length > 0" class="flex flex-col md:flex-row justify-between items-center mt-6 gap-4">
                <p class="text-sm text-gray-500">
                  Showing <span class="font-bold text-gray-900">{{ rejectedStartIndex + 1 }}</span> to <span class="font-bold text-gray-900">{{ Math.min(rejectedEndIndex, filteredRejected.length) }}</span> of <span class="font-bold text-gray-900">{{ filteredRejected.length }}</span> entries
                  <span v-if="rejectedSearch" class="text-red-600 font-semibold">(filtered from {{ rejected.length }} total)</span>
                </p>
                <div class="flex items-center gap-1.5">
                  <button @click="rejectedCurrentPage = 1" :disabled="rejectedCurrentPage === 1" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" /></svg></button>
                  <button @click="rejectedCurrentPage--" :disabled="rejectedCurrentPage === 1" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg></button>
                  <template v-for="page in rejectedVisiblePages" :key="'rejected-' + page">
                    <button v-if="page === '...'" class="px-3 py-2 text-gray-400 text-sm">...</button>
                    <button v-else @click="rejectedCurrentPage = page" :class="[rejectedCurrentPage === page ? 'bg-red-50 border-red-200 text-red-600 ring-1 ring-red-100 font-bold' : 'bg-white border-gray-200 text-gray-600 hover:border-red-200 hover:bg-red-50/50']" class="px-3.5 py-2 rounded-lg border text-sm font-semibold shadow-sm transition-all duration-300">{{ page }}</button>
                  </template>
                  <button @click="rejectedCurrentPage++" :disabled="rejectedCurrentPage === rejectedTotalPages" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg></button>
                  <button @click="rejectedCurrentPage = rejectedTotalPages" :disabled="rejectedCurrentPage === rejectedTotalPages" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" /></svg></button>
                </div>
              </div>
            </div>
          </section>
        </div>

        <!-- ══════════════ MEMBERS SECTION ══════════════ -->
        <div v-if="activeSection === 'members'" class="space-y-6">

          <!-- Member Stats -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="group relative rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-amber-200 hover:shadow-xl hover:shadow-amber-100/50 hover:-translate-y-1 overflow-hidden">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-amber-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="flex items-start justify-between">
                <div>
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Pending Members</p>
                  <p class="text-4xl font-black text-gray-900 mt-2 font-mono">{{ memberPending.length }}</p>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-amber-400 to-amber-400/0"></div>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-amber-50 ring-1 ring-amber-100">
                  <svg class="h-6 w-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
              </div>
            </div>

            <div class="group relative rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-emerald-200 hover:shadow-xl hover:shadow-emerald-100/50 hover:-translate-y-1 overflow-hidden">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-emerald-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="flex items-start justify-between">
                <div>
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Verified Members</p>
                  <p class="text-4xl font-black text-gray-900 mt-2 font-mono">{{ memberApproved.length }}</p>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-500/0"></div>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-emerald-50 ring-1 ring-emerald-100">
                  <svg class="h-6 w-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
              </div>
            </div>

            <div class="group relative rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1 overflow-hidden">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="flex items-start justify-between">
                <div>
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Rejected Members</p>
                  <p class="text-4xl font-black text-gray-900 mt-2 font-mono">{{ memberRejected.length }}</p>
                  <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
                </div>
                <div class="grid h-12 w-12 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                  <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
              </div>
            </div>
          </div>

          <!-- ═══ PENDING MEMBERS ═══ -->
          <section class="group relative rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
            <div class="bg-gray-50 border-b border-gray-100 px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="grid h-8 w-8 place-items-center rounded-lg bg-amber-50 ring-1 ring-amber-100">
                  <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h2 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">Pending Member Verifications</h2>
                <span class="rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-amber-600">{{ memberPending.length }}</span>
              </div>
            </div>

            <div class="p-6">
              <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div class="flex items-center gap-3">
                  <label class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">Show</label>
                  <select v-model="memberPendingPerPage" @change="memberPendingCurrentPage = 1" class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100">
                    <option :value="5">5</option><option :value="10">10</option><option :value="25">25</option><option :value="50">50</option>
                  </select>
                  <span class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">entries</span>
                </div>
                <div class="relative w-full md:w-72">
                  <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                  <input v-model="memberPendingSearch" type="text" placeholder="Search pending members..." class="w-full rounded-xl border border-gray-200 bg-white pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100" />
                </div>
              </div>

              <div v-if="memberPending.length === 0" class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                <p class="text-lg font-bold text-gray-400">No Pending Verifications</p>
                <p class="text-sm text-gray-400 mt-1">All member verifications have been processed</p>
              </div>
              <div v-else-if="filteredMemberPending.length === 0" class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <p class="text-lg font-bold text-gray-400">No Results</p>
                <p class="text-sm text-gray-400 mt-1">No results found for "{{ memberPendingSearch }}"</p>
              </div>

              <div v-else class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <table class="w-full">
                  <thead>
                    <tr class="bg-gray-50">
                      <th @click="sortMemberPending('first_name')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">
                        <div class="flex items-center gap-2"><span>Member Name</span>
                          <svg v-if="memberPendingSortKey === 'first_name'" class="w-3.5 h-3.5 text-red-500" :class="{ 'rotate-180': memberPendingSortOrder === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                        </div>
                      </th>
                      <th @click="sortMemberPending('email')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">
                        <div class="flex items-center gap-2"><span>Email</span>
                          <svg v-if="memberPendingSortKey === 'email'" class="w-3.5 h-3.5 text-red-500" :class="{ 'rotate-180': memberPendingSortOrder === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                        </div>
                      </th>
                      <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Status</th>
                      <th @click="sortMemberPending('created_at')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">
                        <div class="flex items-center gap-2"><span>Submitted</span>
                          <svg v-if="memberPendingSortKey === 'created_at'" class="w-3.5 h-3.5 text-red-500" :class="{ 'rotate-180': memberPendingSortOrder === 'desc' }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>
                        </div>
                      </th>
                      <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Actions</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr v-for="member in paginatedMemberPending" :key="member.id" class="hover:bg-red-50/30 transition-colors duration-300">
                      <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                          <div class="grid h-10 w-10 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                            <span class="text-red-600 font-black text-sm">{{ member.first_name.charAt(0) }}</span>
                          </div>
                          <span class="text-gray-900 font-bold text-sm">{{ memberFullName(member) }}</span>
                        </div>
                      </td>
                      <td class="px-6 py-4 text-gray-500 text-sm">{{ member.email }}</td>
                      <td class="px-6 py-4">
                        <span class="inline-flex items-center rounded-full border px-3 py-1 text-[10px] font-black uppercase tracking-[0.15em]"
                          :class="member.status === 'pending' ? 'bg-amber-50 text-amber-600 border-amber-200' : 'bg-gray-50 text-gray-500 border-gray-200'">
                          {{ member.status === 'pending' ? 'Pending' : 'Unverified' }}
                        </span>
                      </td>
                      <td class="px-6 py-4 text-sm font-mono font-bold text-gray-900">{{ formatDate(member.created_at) }}</td>
                      <td class="px-6 py-4">
                        <button @click="viewMemberDocuments(member, member.status === 'pending')" class="group/btn relative inline-flex items-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]">
                          <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
                          <span class="relative">{{ member.status === 'pending' ? 'Review' : 'View' }}</span>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div v-if="filteredMemberPending.length > 0" class="flex flex-col md:flex-row justify-between items-center mt-6 gap-4">
                <p class="text-sm text-gray-500">
                  Showing <span class="font-bold text-gray-900">{{ memberPendingStartIndex + 1 }}</span> to <span class="font-bold text-gray-900">{{ Math.min(memberPendingEndIndex, filteredMemberPending.length) }}</span> of <span class="font-bold text-gray-900">{{ filteredMemberPending.length }}</span> entries
                  <span v-if="memberPendingSearch" class="text-red-600 font-semibold">(filtered from {{ memberPending.length }} total)</span>
                </p>
                <div class="flex items-center gap-1.5">
                  <button @click="memberPendingCurrentPage = 1" :disabled="memberPendingCurrentPage === 1" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" /></svg></button>
                  <button @click="memberPendingCurrentPage--" :disabled="memberPendingCurrentPage === 1" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg></button>
                  <template v-for="page in memberPendingVisiblePages" :key="'memberPending-' + page">
                    <button v-if="page === '...'" class="px-3 py-2 text-gray-400 text-sm">...</button>
                    <button v-else @click="memberPendingCurrentPage = page" :class="[memberPendingCurrentPage === page ? 'bg-red-50 border-red-200 text-red-600 ring-1 ring-red-100 font-bold' : 'bg-white border-gray-200 text-gray-600 hover:border-red-200 hover:bg-red-50/50']" class="px-3.5 py-2 rounded-lg border text-sm font-semibold shadow-sm transition-all duration-300">{{ page }}</button>
                  </template>
                  <button @click="memberPendingCurrentPage++" :disabled="memberPendingCurrentPage === memberPendingTotalPages" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg></button>
                  <button @click="memberPendingCurrentPage = memberPendingTotalPages" :disabled="memberPendingCurrentPage === memberPendingTotalPages" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" /></svg></button>
                </div>
              </div>
            </div>
          </section>

          <!-- ═══ VERIFIED MEMBERS ═══ -->
          <section class="group relative rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
            <div class="bg-gray-50 border-b border-gray-100 px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="grid h-8 w-8 place-items-center rounded-lg bg-emerald-50 ring-1 ring-emerald-100">
                  <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h2 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">Verified Members</h2>
                <span class="rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-emerald-600">{{ memberApproved.length }}</span>
              </div>
            </div>

            <div class="p-6">
              <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div class="flex items-center gap-3">
                  <label class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">Show</label>
                  <select v-model="memberApprovedPerPage" @change="memberApprovedCurrentPage = 1" class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100">
                    <option :value="5">5</option><option :value="10">10</option><option :value="25">25</option><option :value="50">50</option>
                  </select>
                  <span class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">entries</span>
                </div>
                <div class="relative w-full md:w-72">
                  <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                  <input v-model="memberApprovedSearch" type="text" placeholder="Search verified members..." class="w-full rounded-xl border border-gray-200 bg-white pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100" />
                </div>
              </div>

              <div v-if="memberApproved.length === 0" class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <p class="text-lg font-bold text-gray-400">No Verified Members</p>
                <p class="text-sm text-gray-400 mt-1">Verified members will appear here</p>
              </div>
              <div v-else-if="filteredMemberApproved.length === 0" class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <p class="text-lg font-bold text-gray-400">No Results</p>
                <p class="text-sm text-gray-400 mt-1">No results found for "{{ memberApprovedSearch }}"</p>
              </div>

              <div v-else class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <table class="w-full">
                  <thead>
                    <tr class="bg-gray-50">
                      <th @click="sortMemberApproved('first_name')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">Member Name</th>
                      <th @click="sortMemberApproved('email')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">Email</th>
                      <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Status</th>
                      <th @click="sortMemberApproved('created_at')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">Verified</th>
                      <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Details</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr v-for="member in paginatedMemberApproved" :key="member.id" class="hover:bg-red-50/30 transition-colors duration-300">
                      <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                          <div class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 ring-1 ring-emerald-100">
                            <span class="text-emerald-600 font-black text-sm">{{ member.first_name.charAt(0) }}</span>
                          </div>
                          <span class="text-gray-900 font-bold text-sm">{{ memberFullName(member) }}</span>
                        </div>
                      </td>
                      <td class="px-6 py-4 text-gray-500 text-sm">{{ member.email }}</td>
                      <td class="px-6 py-4">
                        <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.15em] text-emerald-600">Verified</span>
                      </td>
                      <td class="px-6 py-4 text-sm font-mono font-bold text-gray-900">{{ formatDate(member.created_at) }}</td>
                      <td class="px-6 py-4">
                        <button @click="viewMemberDocuments(member, false)" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-bold text-gray-700 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-md hover:-translate-y-0.5">View</button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div v-if="filteredMemberApproved.length > 0" class="flex flex-col md:flex-row justify-between items-center mt-6 gap-4">
                <p class="text-sm text-gray-500">
                  Showing <span class="font-bold text-gray-900">{{ memberApprovedStartIndex + 1 }}</span> to <span class="font-bold text-gray-900">{{ Math.min(memberApprovedEndIndex, filteredMemberApproved.length) }}</span> of <span class="font-bold text-gray-900">{{ filteredMemberApproved.length }}</span> entries
                  <span v-if="memberApprovedSearch" class="text-red-600 font-semibold">(filtered from {{ memberApproved.length }} total)</span>
                </p>
                <div class="flex items-center gap-1.5">
                  <button @click="memberApprovedCurrentPage = 1" :disabled="memberApprovedCurrentPage === 1" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" /></svg></button>
                  <button @click="memberApprovedCurrentPage--" :disabled="memberApprovedCurrentPage === 1" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg></button>
                  <template v-for="page in memberApprovedVisiblePages" :key="'memberApproved-' + page">
                    <button v-if="page === '...'" class="px-3 py-2 text-gray-400 text-sm">...</button>
                    <button v-else @click="memberApprovedCurrentPage = page" :class="[memberApprovedCurrentPage === page ? 'bg-red-50 border-red-200 text-red-600 ring-1 ring-red-100 font-bold' : 'bg-white border-gray-200 text-gray-600 hover:border-red-200 hover:bg-red-50/50']" class="px-3.5 py-2 rounded-lg border text-sm font-semibold shadow-sm transition-all duration-300">{{ page }}</button>
                  </template>
                  <button @click="memberApprovedCurrentPage++" :disabled="memberApprovedCurrentPage === memberApprovedTotalPages" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg></button>
                  <button @click="memberApprovedCurrentPage = memberApprovedTotalPages" :disabled="memberApprovedCurrentPage === memberApprovedTotalPages" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" /></svg></button>
                </div>
              </div>
            </div>
          </section>

          <!-- ═══ REJECTED MEMBERS ═══ -->
          <section class="group relative rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
            <div class="bg-gray-50 border-b border-gray-100 px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="grid h-8 w-8 place-items-center rounded-lg bg-red-50 ring-1 ring-red-100">
                  <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h2 class="text-sm font-black uppercase tracking-[0.1em] text-gray-900">Rejected Members</h2>
                <span class="rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-red-600">{{ memberRejected.length }}</span>
              </div>
            </div>

            <div class="p-6">
              <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
                <div class="flex items-center gap-3">
                  <label class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">Show</label>
                  <select v-model="memberRejectedPerPage" @change="memberRejectedCurrentPage = 1" class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100">
                    <option :value="5">5</option><option :value="10">10</option><option :value="25">25</option><option :value="50">50</option>
                  </select>
                  <span class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">entries</span>
                </div>
                <div class="relative w-full md:w-72">
                  <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                  <input v-model="memberRejectedSearch" type="text" placeholder="Search rejected members..." class="w-full rounded-xl border border-gray-200 bg-white pl-10 pr-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100" />
                </div>
              </div>

              <div v-if="memberRejected.length === 0" class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <p class="text-lg font-bold text-gray-400">No Rejected Members</p>
                <p class="text-sm text-gray-400 mt-1">Rejected members will appear here</p>
              </div>
              <div v-else-if="filteredMemberRejected.length === 0" class="text-center py-16">
                <svg class="h-16 w-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                <p class="text-lg font-bold text-gray-400">No Results</p>
                <p class="text-sm text-gray-400 mt-1">No results found for "{{ memberRejectedSearch }}"</p>
              </div>

              <div v-else class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
                <table class="w-full">
                  <thead>
                    <tr class="bg-gray-50">
                      <th @click="sortMemberRejected('first_name')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">Member Name</th>
                      <th @click="sortMemberRejected('email')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">Email</th>
                      <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Status</th>
                      <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Reason</th>
                      <th @click="sortMemberRejected('created_at')" class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 cursor-pointer hover:text-gray-600 transition-colors">Rejected</th>
                      <th class="px-6 py-3.5 text-left text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Details</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr v-for="member in paginatedMemberRejected" :key="member.history_id || member.id" class="hover:bg-red-50/30 transition-colors duration-300">
                      <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                          <div class="grid h-10 w-10 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                            <span class="text-red-600 font-black text-sm">{{ member.first_name.charAt(0) }}</span>
                          </div>
                          <span class="text-gray-900 font-bold text-sm">{{ memberFullName(member) }}</span>
                        </div>
                      </td>
                      <td class="px-6 py-4 text-gray-500 text-sm">{{ member.email }}</td>
                      <td class="px-6 py-4">
                        <span :class="reviewStatusBadgeClass(member.status)" class="inline-flex items-center rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-[0.15em]">{{ formatReviewStatus(member.status) }}</span>
                      </td>
                      <td class="px-6 py-4 text-gray-400 italic text-sm max-w-[200px] truncate">{{ member.rejection_reason || 'N/A' }}</td>
                      <td class="px-6 py-4 text-sm font-mono font-bold text-gray-900">{{ formatDate(member.rejected_at || member.created_at) }}</td>
                      <td class="px-6 py-4">
                        <button @click="viewMemberDocuments(member, false)" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-bold text-gray-700 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-md hover:-translate-y-0.5">View</button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div v-if="filteredMemberRejected.length > 0" class="flex flex-col md:flex-row justify-between items-center mt-6 gap-4">
                <p class="text-sm text-gray-500">
                  Showing <span class="font-bold text-gray-900">{{ memberRejectedStartIndex + 1 }}</span> to <span class="font-bold text-gray-900">{{ Math.min(memberRejectedEndIndex, filteredMemberRejected.length) }}</span> of <span class="font-bold text-gray-900">{{ filteredMemberRejected.length }}</span> entries
                  <span v-if="memberRejectedSearch" class="text-red-600 font-semibold">(filtered from {{ memberRejected.length }} total)</span>
                </p>
                <div class="flex items-center gap-1.5">
                  <button @click="memberRejectedCurrentPage = 1" :disabled="memberRejectedCurrentPage === 1" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" /></svg></button>
                  <button @click="memberRejectedCurrentPage--" :disabled="memberRejectedCurrentPage === 1" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg></button>
                  <template v-for="page in memberRejectedVisiblePages" :key="'memberRejected-' + page">
                    <button v-if="page === '...'" class="px-3 py-2 text-gray-400 text-sm">...</button>
                    <button v-else @click="memberRejectedCurrentPage = page" :class="[memberRejectedCurrentPage === page ? 'bg-red-50 border-red-200 text-red-600 ring-1 ring-red-100 font-bold' : 'bg-white border-gray-200 text-gray-600 hover:border-red-200 hover:bg-red-50/50']" class="px-3.5 py-2 rounded-lg border text-sm font-semibold shadow-sm transition-all duration-300">{{ page }}</button>
                  </template>
                  <button @click="memberRejectedCurrentPage++" :disabled="memberRejectedCurrentPage === memberRejectedTotalPages" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg></button>
                  <button @click="memberRejectedCurrentPage = memberRejectedTotalPages" :disabled="memberRejectedCurrentPage === memberRejectedTotalPages" class="px-2.5 py-2 rounded-lg border border-gray-200 bg-white text-gray-500 shadow-sm hover:border-red-200 hover:shadow-md transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" /></svg></button>
                </div>
              </div>
            </div>
          </section>
        </div>

      </main>
    </div>
  </div>
</template>

<script>
/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
/*  SCRIPT — DO NOT TOUCH                           */
/* ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ */
import api, { storageUrl as buildStorageUrl } from '../services/api';
import Swal from 'sweetalert2';

const _storageBase = (import.meta.env.VITE_API_URL || 'http://localhost:8000/api')
  .replace(/\/api\/?$/, '') + '/storage/';

export default {
  data() {
    return {
      activeSection: 'dashboard',
      sidebarOpen: false,
      currentDateTime: '',
      pending: [],
      approved: [],
      rejected: [],
      memberPending: [],
      memberApproved: [],
      memberRejected: [],
      activities: [],
      activityRefreshInterval: null,
      storageBaseUrl: null,
      
      // DataTable state for Pending
      pendingSearch: '',
      pendingCurrentPage: 1,
      pendingPerPage: 10,
      pendingSortKey: 'center_name',
      pendingSortOrder: 'asc',
      
      // DataTable state for Approved
      approvedSearch: '',
      approvedCurrentPage: 1,
      approvedPerPage: 10,
      approvedSortKey: 'center_name',
      approvedSortOrder: 'asc',
      
      // DataTable state for Rejected
      rejectedSearch: '',
      rejectedCurrentPage: 1,
      rejectedPerPage: 10,
      rejectedSortKey: 'center_name',
      rejectedSortOrder: 'asc',
      
      // DataTable state for Member Pending
      memberPendingSearch: '',
      memberPendingCurrentPage: 1,
      memberPendingPerPage: 10,
      memberPendingSortKey: 'first_name',
      memberPendingSortOrder: 'asc',
      
      // DataTable state for Member Approved
      memberApprovedSearch: '',
      memberApprovedCurrentPage: 1,
      memberApprovedPerPage: 10,
      memberApprovedSortKey: 'first_name',
      memberApprovedSortOrder: 'asc',
      
      // DataTable state for Member Rejected
      memberRejectedSearch: '',
      memberRejectedCurrentPage: 1,
      memberRejectedPerPage: 10,
      memberRejectedSortKey: 'first_name',
      memberRejectedSortOrder: 'asc',
    };
  },
  computed: {
    filteredPending() {
      let data = [...this.pending];
      if (this.pendingSearch) {
        const search = this.pendingSearch.toLowerCase();
        data = data.filter(item => 
          item.center_name?.toLowerCase().includes(search) ||
          item.user?.name?.toLowerCase().includes(search) ||
          item.email?.toLowerCase().includes(search) ||
          item.verification_tier?.toLowerCase().includes(search)
        );
      }
      data.sort((a, b) => {
        let aVal = this.getNestedValue(a, this.pendingSortKey);
        let bVal = this.getNestedValue(b, this.pendingSortKey);
        if (typeof aVal === 'string') aVal = aVal.toLowerCase();
        if (typeof bVal === 'string') bVal = bVal.toLowerCase();
        if (aVal < bVal) return this.pendingSortOrder === 'asc' ? -1 : 1;
        if (aVal > bVal) return this.pendingSortOrder === 'asc' ? 1 : -1;
        return 0;
      });
      return data;
    },
    pendingTotalPages() { return Math.ceil(this.filteredPending.length / this.pendingPerPage) || 1; },
    pendingStartIndex() { return (this.pendingCurrentPage - 1) * this.pendingPerPage; },
    pendingEndIndex() { return this.pendingStartIndex + this.pendingPerPage; },
    paginatedPending() { return this.filteredPending.slice(this.pendingStartIndex, this.pendingEndIndex); },
    pendingVisiblePages() { return this.getVisiblePages(this.pendingCurrentPage, this.pendingTotalPages); },
    
    filteredApproved() {
      let data = [...this.approved];
      if (this.approvedSearch) {
        const search = this.approvedSearch.toLowerCase();
        data = data.filter(item => 
          item.center_name?.toLowerCase().includes(search) ||
          item.user?.name?.toLowerCase().includes(search) ||
          item.email?.toLowerCase().includes(search) ||
          item.badge_type?.toLowerCase().includes(search) ||
          item.verification_tier?.toLowerCase().includes(search)
        );
      }
      data.sort((a, b) => {
        let aVal = this.getNestedValue(a, this.approvedSortKey);
        let bVal = this.getNestedValue(b, this.approvedSortKey);
        if (typeof aVal === 'string') aVal = aVal.toLowerCase();
        if (typeof bVal === 'string') bVal = bVal.toLowerCase();
        if (aVal < bVal) return this.approvedSortOrder === 'asc' ? -1 : 1;
        if (aVal > bVal) return this.approvedSortOrder === 'asc' ? 1 : -1;
        return 0;
      });
      return data;
    },
    approvedTotalPages() { return Math.ceil(this.filteredApproved.length / this.approvedPerPage) || 1; },
    approvedStartIndex() { return (this.approvedCurrentPage - 1) * this.approvedPerPage; },
    approvedEndIndex() { return this.approvedStartIndex + this.approvedPerPage; },
    paginatedApproved() { return this.filteredApproved.slice(this.approvedStartIndex, this.approvedEndIndex); },
    approvedVisiblePages() { return this.getVisiblePages(this.approvedCurrentPage, this.approvedTotalPages); },
    
    filteredRejected() {
      let data = [...this.rejected];
      if (this.rejectedSearch) {
        const search = this.rejectedSearch.toLowerCase();
        data = data.filter(item => 
          item.center_name?.toLowerCase().includes(search) ||
          item.user?.name?.toLowerCase().includes(search) ||
          item.rejection_reason?.toLowerCase().includes(search)
        );
      }
      data.sort((a, b) => {
        let aVal = this.getNestedValue(a, this.rejectedSortKey);
        let bVal = this.getNestedValue(b, this.rejectedSortKey);
        if (typeof aVal === 'string') aVal = aVal.toLowerCase();
        if (typeof bVal === 'string') bVal = bVal.toLowerCase();
        if (aVal < bVal) return this.rejectedSortOrder === 'asc' ? -1 : 1;
        if (aVal > bVal) return this.rejectedSortOrder === 'asc' ? 1 : -1;
        return 0;
      });
      return data;
    },
    rejectedTotalPages() { return Math.ceil(this.filteredRejected.length / this.rejectedPerPage) || 1; },
    rejectedStartIndex() { return (this.rejectedCurrentPage - 1) * this.rejectedPerPage; },
    rejectedEndIndex() { return this.rejectedStartIndex + this.rejectedPerPage; },
    paginatedRejected() { return this.filteredRejected.slice(this.rejectedStartIndex, this.rejectedEndIndex); },
    rejectedVisiblePages() { return this.getVisiblePages(this.rejectedCurrentPage, this.rejectedTotalPages); },
    
    filteredMemberPending() {
      let data = [...this.memberPending];
      if (this.memberPendingSearch) {
        const search = this.memberPendingSearch.toLowerCase();
        data = data.filter(item => 
          item.first_name?.toLowerCase().includes(search) ||
          item.last_name?.toLowerCase().includes(search) ||
          item.email?.toLowerCase().includes(search)
        );
      }
      data.sort((a, b) => {
        let aVal = a[this.memberPendingSortKey];
        let bVal = b[this.memberPendingSortKey];
        if (typeof aVal === 'string') aVal = aVal.toLowerCase();
        if (typeof bVal === 'string') bVal = bVal.toLowerCase();
        if (aVal < bVal) return this.memberPendingSortOrder === 'asc' ? -1 : 1;
        if (aVal > bVal) return this.memberPendingSortOrder === 'asc' ? 1 : -1;
        return 0;
      });
      return data;
    },
    memberPendingTotalPages() { return Math.ceil(this.filteredMemberPending.length / this.memberPendingPerPage) || 1; },
    memberPendingStartIndex() { return (this.memberPendingCurrentPage - 1) * this.memberPendingPerPage; },
    memberPendingEndIndex() { return this.memberPendingStartIndex + this.memberPendingPerPage; },
    paginatedMemberPending() { return this.filteredMemberPending.slice(this.memberPendingStartIndex, this.memberPendingEndIndex); },
    memberPendingVisiblePages() { return this.getVisiblePages(this.memberPendingCurrentPage, this.memberPendingTotalPages); },
    
    filteredMemberApproved() {
      let data = [...this.memberApproved];
      if (this.memberApprovedSearch) {
        const search = this.memberApprovedSearch.toLowerCase();
        data = data.filter(item => 
          item.first_name?.toLowerCase().includes(search) ||
          item.last_name?.toLowerCase().includes(search) ||
          item.email?.toLowerCase().includes(search)
        );
      }
      data.sort((a, b) => {
        let aVal = a[this.memberApprovedSortKey];
        let bVal = b[this.memberApprovedSortKey];
        if (typeof aVal === 'string') aVal = aVal.toLowerCase();
        if (typeof bVal === 'string') bVal = bVal.toLowerCase();
        if (aVal < bVal) return this.memberApprovedSortOrder === 'asc' ? -1 : 1;
        if (aVal > bVal) return this.memberApprovedSortOrder === 'asc' ? 1 : -1;
        return 0;
      });
      return data;
    },
    memberApprovedTotalPages() { return Math.ceil(this.filteredMemberApproved.length / this.memberApprovedPerPage) || 1; },
    memberApprovedStartIndex() { return (this.memberApprovedCurrentPage - 1) * this.memberApprovedPerPage; },
    memberApprovedEndIndex() { return this.memberApprovedStartIndex + this.memberApprovedPerPage; },
    paginatedMemberApproved() { return this.filteredMemberApproved.slice(this.memberApprovedStartIndex, this.memberApprovedEndIndex); },
    memberApprovedVisiblePages() { return this.getVisiblePages(this.memberApprovedCurrentPage, this.memberApprovedTotalPages); },
    
    filteredMemberRejected() {
      let data = [...this.memberRejected];
      if (this.memberRejectedSearch) {
        const search = this.memberRejectedSearch.toLowerCase();
        data = data.filter(item => 
          item.first_name?.toLowerCase().includes(search) ||
          item.last_name?.toLowerCase().includes(search) ||
          item.email?.toLowerCase().includes(search)
        );
      }
      data.sort((a, b) => {
        let aVal = a[this.memberRejectedSortKey];
        let bVal = b[this.memberRejectedSortKey];
        if (typeof aVal === 'string') aVal = aVal.toLowerCase();
        if (typeof bVal === 'string') bVal = bVal.toLowerCase();
        if (aVal < bVal) return this.memberRejectedSortOrder === 'asc' ? -1 : 1;
        if (aVal > bVal) return this.memberRejectedSortOrder === 'asc' ? 1 : -1;
        return 0;
      });
      return data;
    },
    memberRejectedTotalPages() { return Math.ceil(this.filteredMemberRejected.length / this.memberRejectedPerPage) || 1; },
    memberRejectedStartIndex() { return (this.memberRejectedCurrentPage - 1) * this.memberRejectedPerPage; },
    memberRejectedEndIndex() { return this.memberRejectedStartIndex + this.memberRejectedPerPage; },
    paginatedMemberRejected() { return this.filteredMemberRejected.slice(this.memberRejectedStartIndex, this.memberRejectedEndIndex); },
    memberRejectedVisiblePages() { return this.getVisiblePages(this.memberRejectedCurrentPage, this.memberRejectedTotalPages); },
  },
  watch: {
    activeSection() {
      if (this.isMobileViewport()) {
        this.sidebarOpen = false;
      }
    },
    pendingSearch() { this.pendingCurrentPage = 1; },
    approvedSearch() { this.approvedCurrentPage = 1; },
    rejectedSearch() { this.rejectedCurrentPage = 1; },
    memberPendingSearch() { this.memberPendingCurrentPage = 1; },
    memberApprovedSearch() { this.memberApprovedCurrentPage = 1; },
    memberRejectedSearch() { this.memberRejectedCurrentPage = 1; },
  },
  async mounted() {
    this.updateDateTime();
    setInterval(() => this.updateDateTime(), 1000);
    await this.fetchAll();
    await this.fetchActivities();
    this.activityRefreshInterval = setInterval(() => {
      this.fetchActivities();
    }, 5000);
  },
  beforeUnmount() {
    if (this.activityRefreshInterval) {
      clearInterval(this.activityRefreshInterval);
    }
  },
  methods: {
    isMobileViewport() {
      return typeof window !== 'undefined' && window.innerWidth < 1024;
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
    getNestedValue(obj, key) {
      return key.split('.').reduce((o, k) => (o || {})[k], obj) || '';
    },
    getVisiblePages(currentPage, totalPages) {
      const pages = [];
      const maxVisible = 5;
      if (totalPages <= maxVisible) {
        for (let i = 1; i <= totalPages; i++) pages.push(i);
      } else {
        if (currentPage <= 3) {
          for (let i = 1; i <= 4; i++) pages.push(i);
          pages.push('...');
          pages.push(totalPages);
        } else if (currentPage >= totalPages - 2) {
          pages.push(1);
          pages.push('...');
          for (let i = totalPages - 3; i <= totalPages; i++) pages.push(i);
        } else {
          pages.push(1);
          pages.push('...');
          for (let i = currentPage - 1; i <= currentPage + 1; i++) pages.push(i);
          pages.push('...');
          pages.push(totalPages);
        }
      }
      return pages;
    },
    sortPending(key) {
      if (this.pendingSortKey === key) { this.pendingSortOrder = this.pendingSortOrder === 'asc' ? 'desc' : 'asc'; }
      else { this.pendingSortKey = key; this.pendingSortOrder = 'asc'; }
    },
    sortApproved(key) {
      if (this.approvedSortKey === key) { this.approvedSortOrder = this.approvedSortOrder === 'asc' ? 'desc' : 'asc'; }
      else { this.approvedSortKey = key; this.approvedSortOrder = 'asc'; }
    },
    sortRejected(key) {
      if (this.rejectedSortKey === key) { this.rejectedSortOrder = this.rejectedSortOrder === 'asc' ? 'desc' : 'asc'; }
      else { this.rejectedSortKey = key; this.rejectedSortOrder = 'asc'; }
    },
    sortMemberPending(key) {
      if (this.memberPendingSortKey === key) { this.memberPendingSortOrder = this.memberPendingSortOrder === 'asc' ? 'desc' : 'asc'; }
      else { this.memberPendingSortKey = key; this.memberPendingSortOrder = 'asc'; }
    },
    sortMemberApproved(key) {
      if (this.memberApprovedSortKey === key) { this.memberApprovedSortOrder = this.memberApprovedSortOrder === 'asc' ? 'desc' : 'asc'; }
      else { this.memberApprovedSortKey = key; this.memberApprovedSortOrder = 'asc'; }
    },
    sortMemberRejected(key) {
      if (this.memberRejectedSortKey === key) { this.memberRejectedSortOrder = this.memberRejectedSortOrder === 'asc' ? 'desc' : 'asc'; }
      else { this.memberRejectedSortKey = key; this.memberRejectedSortOrder = 'asc'; }
    },
    async fetchAll() {
      try {
        const [pending, approved, rejected, memberPending, memberApproved, memberRejected] = await Promise.all([
          api.get('/admin/pending-training-centers'),
          api.get('/admin/approved-training-centers'),
          api.get('/admin/rejected-training-centers'),
          api.get('/admin/pending-members'),
          api.get('/admin/approved-members'),
          api.get('/admin/rejected-members'),
        ]);
        this.pending = pending.data;
        this.approved = approved.data;
        this.rejected = rejected.data;
        this.memberPending = memberPending.data;
        this.memberApproved = memberApproved.data;
        this.memberRejected = memberRejected.data;
      } catch (error) {
        await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>', title: '<span style="color: #dc2626;">Error Loading Data</span>', html: '<span style="color: #6b7280;">Failed to fetch admin review data.</span>', background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626', customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' } });
      }
    },
    async fetchActivities() {
      try {
        const response = await api.get('/admin/activities/recent', { params: { limit: 10 } });
        this.activities = response.data;
      } catch (error) { console.error('Error fetching activities:', error); }
    },
    memberFullName(member) {
      return `${member.first_name || ''} ${member.middle_name || ''} ${member.last_name || ''}`.replace(/\s+/g, ' ').trim();
    },
    formatDate(value) {
      if (!value) return 'N/A';
      const date = new Date(value);
      if (Number.isNaN(date.getTime())) return 'N/A';
      return date.toLocaleDateString();
    },
    formatReviewStatus(status) {
      const normalized = String(status || '').toLowerCase();
      if (normalized === 'approved') return 'Approved';
      if (normalized === 'rejected') return 'Rejected';
      if (normalized === 'pending' || normalized === 'unverified') return 'Pending';
      return status || 'Unknown';
    },
    reviewStatusBadgeClass(status) {
      const normalized = String(status || '').toLowerCase();
      if (normalized === 'approved') return 'border border-emerald-200 bg-emerald-50 text-emerald-600';
      if (normalized === 'rejected') return 'border border-red-200 bg-red-50 text-red-600';
      return 'border border-amber-200 bg-amber-50 text-amber-600';
    },
    async viewMemberDocuments(member, allowActions = true) {
      let htmlContent = `<div style="text-align: left; color: #6b7280;"><p style="color: #2563eb; font-weight: 600; margin-bottom: 8px;">Member: <span style="color: #374151;">${this.memberFullName(member)}</span></p><p style="margin-bottom: 6px;">Email: <span style="color: #374151;">${member.email || 'N/A'}</span></p><p style="margin-bottom: 6px;">Contact: <span style="color: #374151;">${member.contact_number || 'N/A'}</span></p><p style="margin-bottom: 6px;">Date of Birth: <span style="color: #374151;">${this.formatDate(member.date_of_birth)}</span></p><p style="margin-bottom: 6px;">Status: <span style="color: ${member.status === 'approved' ? '#10b981' : member.status === 'rejected' ? '#ef4444' : '#fbbf24'}; font-weight: 600;">${member.status === 'approved' ? 'Verified Member' : member.status === 'rejected' ? 'Rejected Member' : 'Pending'}</span></p><hr style="border-color: #374151; margin: 16px 0;"/>`;
      if (member.valid_id_path) { htmlContent += `<p style="color: #374151; font-weight: 600; margin-bottom: 12px;">Document</p><p style="margin-left: 0; margin-bottom: 4px;"> -  Valid Government ID: ${this.renderDocument(member.valid_id_path)}</p>`; } else { htmlContent += `<p style="color: #dc2626; font-weight: 500;">No documents uploaded</p>`; }
      if (member.rejection_reason) { htmlContent += `<p style="color: #dc2626;margin-top:16px;">Rejection Reason: ${member.rejection_reason}</p>`; }
      htmlContent += `</div>`;
      const result = await Swal.fire({ title: `<span style="color: #2563eb;">Member Verification</span>`, html: htmlContent, width: 800, background: '#ffffff', color: '#111827', showCancelButton: allowActions, showDenyButton: allowActions, confirmButtonText: allowActions ? 'Approve' : 'Close', denyButtonText: 'Reject', cancelButtonText: 'Close', confirmButtonColor: '#dc2626', denyButtonColor: '#dc2626', cancelButtonColor: '#d1d5db', showCloseButton: true, customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', denyButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' } });
      if (allowActions && result.isConfirmed) { await this.approveMember(member.id); } else if (allowActions && result.isDenied) { await this.rejectMember(member.id); }
    },
    async approveMember(id) {
      const result = await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>', title: '<span style="color: #dc2626;">Approve Member?</span>', html: '<span style="color: #6b7280;">Are you sure you want to approve this member?</span>', showCancelButton: true, confirmButtonText: 'Yes, Approve', cancelButtonText: 'Cancel', confirmButtonColor: '#dc2626', cancelButtonColor: '#d1d5db', background: '#ffffff', color: '#111827', customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' }, reverseButtons: true });
      if (result.isConfirmed) {
        try { await api.post(`/admin/members/${id}/approve`); await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>', title: '<span style="color: #059669;">Approved!</span>', html: '<span style="color: #6b7280;">Member has been approved successfully.</span>', background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626', timer: 2000, timerProgressBar: true, showConfirmButton: false, customClass: { popup: 'rounded-2xl' } }); await this.fetchAll(); }
        catch (error) { await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>', title: '<span style="color: #dc2626;">Approval Failed</span>', html: '<span style="color: #6b7280;">Failed to approve member.</span>', background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626', customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' } }); }
      }
    },
    async rejectMember(id) {
      const { value: reason } = await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>', title: '<span style="color: #d97706;">Reject Member</span>', html: '<span style="color: #6b7280;">Please provide a reason for rejection:</span>', input: 'textarea', inputPlaceholder: 'Enter rejection reason...', inputAttributes: { 'aria-label': 'Enter rejection reason', style: 'background: #f9fafb; border: 2px solid #e5e7eb; color: #111827; border-radius: 12px; padding: 12px;' }, showCancelButton: true, confirmButtonText: 'Reject', cancelButtonText: 'Cancel', confirmButtonColor: '#dc2626', cancelButtonColor: '#d1d5db', background: '#ffffff', color: '#111827', customClass: { popup: 'rounded-2xl', input: 'rounded-xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' }, reverseButtons: true, inputValidator: (value) => { if (!value) return 'You need to provide a reason for rejection!'; } });
      if (reason) {
        try { await api.post(`/admin/members/${id}/reject`, { rejection_reason: reason }); await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>', title: '<span style="color: #059669;">Rejected!</span>', html: '<span style="color: #6b7280;">Member has been rejected.</span>', background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626', timer: 2000, timerProgressBar: true, showConfirmButton: false, customClass: { popup: 'rounded-2xl' } }); await this.fetchAll(); }
        catch (error) { await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>', title: '<span style="color: #dc2626;">Rejection Failed</span>', html: '<span style="color: #6b7280;">Failed to reject member.</span>', background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626', customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' } }); }
      }
    },
    async viewDocuments(center) {
      let htmlContent = `<div style="text-align: left; color: #6b7280;"><p style="color: #d97706; font-weight: 600; margin-bottom: 8px;">Training Center: <span style="color: #374151;">${center.center_name}</span></p><p style="color: #7c3aed; font-weight: 600; margin-bottom: 16px;">Verification Tier: <span style="color: #374151;">${this.getTierLabel(center.verification_tier)}</span></p><hr style="border-color: #374151; margin: 16px 0;"/>`;
      center.documents.forEach(doc => { htmlContent += `<p style="color: #374151; font-weight: 600; margin-top: 16px; margin-bottom: 8px;">${this.getDocumentTypeLabel(doc.type)}</p>`; htmlContent += this.renderDocument(doc.file_path, doc.type, doc.metadata); htmlContent += `<hr style="border-color: #374151; margin: 16px 0;"/>`; });
      if (center.rejection_reason) { htmlContent += `<p style="color: #dc2626;margin-top:16px;">Rejection Reason: ${center.rejection_reason}</p>`; }
      htmlContent += `</div>`;
      const isViewOnly = center.is_history || center.status === 'approved' || center.status === 'rejected';
      const result = await Swal.fire({ title: `<span style="color: #2563eb;">Documents Review</span>`, html: htmlContent, width: 800, background: '#ffffff', color: '#111827', showConfirmButton: !isViewOnly, showCancelButton: true, showDenyButton: !isViewOnly, confirmButtonText: 'Approve', denyButtonText: 'Reject', cancelButtonText: 'Close', confirmButtonColor: '#dc2626', denyButtonColor: '#dc2626', cancelButtonColor: '#d1d5db', showCloseButton: false, customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', denyButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' } });
      if (result.isConfirmed) { await this.approve(center.id); } else if (result.isDenied) { await this.reject(center.id); }
    },
    getTierLabel(tier) { if (tier === 'TIER_1') return 'Tier 1 - Official Documents'; if (tier === 'TIER_2') return 'Tier 2 - Physical Proof'; return 'Unknown'; },
    getDocumentTypeLabel(type) { const labels = { DTI: 'DTI Business Name Registration', BUSINESS_PERMIT: 'Business Permit / Mayor\'s Permit', BARANGAY_PERMIT: 'Barangay Business Clearance', SEC_REGISTRATION: 'SEC Registration (Corporation)', VIDEO_TOUR: 'Video Tour', PHOTO_GALLERY: 'Photo Gallery', OWNER_ID: 'Owner Government ID', OWNER_SELFIE: 'Owner Selfie with Signage', PROOF_OF_ADDRESS: 'Proof of Address', GOVERNMENT_ID: 'Government ID', SELFIE_WITH_ID: 'Selfie with ID', INCOME_PROOF: 'Income Proof', EMERGENCY_CONTACT_ID: 'Emergency Contact ID' }; return labels[type] || type; },
    renderDocument(path, type, metadata) {
      if (!path) return `<p style="color: #dc2626; font-style: italic; padding: 12px; background: rgba(239, 68, 68, 0.1); border-radius: 8px; border: 1px solid rgba(239, 68, 68, 0.3);">Not uploaded</p>`;
      const url = _storageBase + path;
      if (type === 'PHOTO_GALLERY' && metadata && metadata.photos) { let photoHtml = '<div style="display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin-top: 8px;">'; metadata.photos.forEach((photo, index) => { const photoUrl = _storageBase + photo.path; photoHtml += `<div style="text-align: center;"><img src="${photoUrl}" style="width: 100%; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #374151;"/><p style="font-size: 10px; color: #6b7280; margin-top: 4px;">Photo ${index + 1}</p></div>`; }); photoHtml += '</div>'; photoHtml += `<p style="color: #059669; font-size: 12px; margin-top: 8px;">✓ Total: ${metadata.total_count}/10 photos uploaded</p>`; return photoHtml; }
      if (type === 'VIDEO_TOUR') return `<a href="${url}" target="_blank" style="display: inline-flex; align-items: center; gap: 8px; color: #2563eb; background: rgba(59, 130, 246, 0.1); padding: 12px 16px; border-radius: 8px; border: 1px solid rgba(59, 130, 246, 0.3); text-decoration: none; font-weight: 500;"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>Watch Video Tour</a>`;
      if (path.match(/\.(jpg|jpeg|png)$/i)) return `<img src="${url}" style="max-width:100%; max-height: 300px; border-radius: 12px; border: 1px solid #374151; margin-top: 8px;"/>`;
      return `<a href="${url}" target="_blank" style="display: inline-flex; align-items: center; gap: 8px; color: #2563eb; background: rgba(59, 130, 246, 0.1); padding: 12px 16px; border-radius: 8px; border: 1px solid rgba(59, 130, 246, 0.3); text-decoration: none; font-weight: 500;"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>View PDF Document</a>`;
    },
    async approve(id) {
      const result = await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>', title: '<span style="color: #dc2626;">Approve Training Center?</span>', html: '<span style="color: #6b7280;">Are you sure you want to approve this training center?</span>', showCancelButton: true, confirmButtonText: 'Yes, Approve', cancelButtonText: 'Cancel', confirmButtonColor: '#dc2626', cancelButtonColor: '#d1d5db', background: '#ffffff', color: '#111827', customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' }, reverseButtons: true });
      if (result.isConfirmed) {
        try { await api.post(`/admin/approve/${id}`); await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>', title: '<span style="color: #059669;">Approved!</span>', html: '<span style="color: #6b7280;">Training center has been approved successfully.</span>', background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626', timer: 2000, timerProgressBar: true, showConfirmButton: false, customClass: { popup: 'rounded-2xl' } }); await this.fetchAll(); }
        catch (error) { await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>', title: '<span style="color: #dc2626;">Approval Failed</span>', html: '<span style="color: #6b7280;">Failed to approve training center.</span>', background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626', customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' } }); }
      }
    },
    async reject(id) {
      const { value: reason } = await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>', title: '<span style="color: #d97706;">Reject Training Center</span>', html: '<span style="color: #6b7280;">Please provide a reason for rejection:</span>', input: 'textarea', inputPlaceholder: 'Enter rejection reason...', inputAttributes: { 'aria-label': 'Enter rejection reason', style: 'background: #f9fafb; border: 2px solid #e5e7eb; color: #111827; border-radius: 12px; padding: 12px;' }, showCancelButton: true, confirmButtonText: 'Reject', cancelButtonText: 'Cancel', confirmButtonColor: '#dc2626', cancelButtonColor: '#d1d5db', background: '#ffffff', color: '#111827', customClass: { popup: 'rounded-2xl', input: 'rounded-xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' }, reverseButtons: true, inputValidator: (value) => { if (!value) return 'You need to provide a reason for rejection!'; } });
      if (reason) {
        try { await api.post(`/admin/reject/${id}`, { rejection_reason: reason }); await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>', title: '<span style="color: #059669;">Rejected!</span>', html: '<span style="color: #6b7280;">Training center has been rejected.</span>', background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626', timer: 2000, timerProgressBar: true, showConfirmButton: false, customClass: { popup: 'rounded-2xl' } }); await this.fetchAll(); }
        catch (error) { await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>', title: '<span style="color: #dc2626;">Rejection Failed</span>', html: '<span style="color: #6b7280;">Failed to reject training center.</span>', background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626', customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' } }); }
      }
    },
    async logout() {
      const result = await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>', title: '<span style="color: #dc2626;">Logout</span>', html: '<span style="color: #6b7280;">Are you sure you want to logout?</span>', showCancelButton: true, confirmButtonText: 'Yes, Logout', cancelButtonText: 'Cancel', confirmButtonColor: '#dc2626', cancelButtonColor: '#d1d5db', background: '#ffffff', color: '#111827', customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' }, reverseButtons: true });
      if (result.isConfirmed) { localStorage.removeItem('token'); await Swal.fire({ iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>', title: '<span style="color: #059669;">Logged Out Successfully</span>', html: '<span style="color: #6b7280;">You have been logged out. See you next time!</span>', background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626', timer: 1500, timerProgressBar: true, showConfirmButton: false, customClass: { popup: 'rounded-2xl' } }); this.$router.push('/login'); }
    },
  },
};
</script>

<style scoped>
/* ============================================
   CombatPro Premium White-Theme — Admin Panel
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

/* Pulse animation for activity dots */
@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}
.animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
</style>
