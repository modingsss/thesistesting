<template>
  <div class="relative min-h-screen bg-white text-gray-900 overflow-x-hidden">
    <!-- BACKGROUND -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-b from-white via-gray-50/50 to-white"></div>
      <div class="absolute -top-60 left-1/3 h-[600px] w-[800px] rounded-full bg-red-500/[0.03] blur-[200px]"></div>
      <div class="absolute bottom-0 right-1/4 h-[500px] w-[600px] rounded-full bg-red-400/[0.02] blur-[180px]"></div>
      <div class="absolute top-1/2 left-1/2 h-[400px] w-[400px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-red-300/[0.02] blur-[150px]"></div>
      <div
        class="absolute inset-0 opacity-[0.025]"
        style="background-image: radial-gradient(circle, #DC2626 0.5px, transparent 0.5px); background-size: 32px 32px;"
      ></div>
      <div
        class="absolute inset-0 opacity-[0.015]"
        style="background-image: linear-gradient(rgba(0,0,0,0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(0,0,0,0.1) 1px, transparent 1px); background-size: 80px 80px;"
      ></div>
    </div>

    <div class="relative z-10">
      <!-- ══════════════ HEADER ══════════════ -->
      <header class="sticky top-0 z-50 border-b border-gray-200/80 bg-white/70 backdrop-blur-2xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
          <!-- Brand -->
          <router-link to="/" class="group flex items-center gap-2 sm:gap-3">
            <div class="relative flex-shrink-0">
              <div class="absolute inset-0 rounded-xl bg-red-500/20 blur-xl opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="relative grid h-9 w-9 sm:h-11 sm:w-11 place-items-center rounded-xl bg-gradient-to-br from-red-600 to-red-700 shadow-lg shadow-red-600/25 ring-1 ring-red-600/20">
                <svg class="h-4 w-4 sm:h-5 sm:w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 12h10M10 9l-3 3 3 3M14 9l3 3-3 3" />
                </svg>
              </div>
            </div>
            <div class="leading-tight">
              <div class="text-base sm:text-lg font-black tracking-tight text-gray-900">COMBATPRO</div>
              <div class="text-[8px] sm:text-[9px] font-bold uppercase tracking-[0.3em] text-red-500">Combat Sports Platform</div>
            </div>
          </router-link>

          <!-- Actions -->
          <div class="flex items-center gap-2 sm:gap-2.5">
            <!-- Sign In: icon-only on mobile, full label on sm+ -->
            <router-link
              to="/login"
              class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white p-2.5 sm:px-5 sm:py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-md hover:-translate-y-0.5"
            >
              <svg class="h-4 w-4 text-gray-400 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
              </svg>
              <span class="hidden sm:inline">Sign In</span>
            </router-link>

            <!-- Get Started dropdown -->
            <div class="relative" ref="dropdownRef">
              <button
                type="button"
                @click="toggleDropdown"
                class="group relative inline-flex items-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-3 py-2.5 sm:px-5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]"
                :aria-expanded="showDropdown"
                aria-haspopup="menu"
              >
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
                <span class="relative hidden sm:inline">Get Started</span>
                <svg
                  class="relative h-4 w-4 flex-shrink-0 transition-transform duration-200"
                  :class="showDropdown ? 'rotate-180' : ''"
                  viewBox="0 0 24 24" fill="none" stroke="currentColor"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>

              <Transition
                enter-active-class="transition duration-150 ease-out"
                enter-from-class="opacity-0 translate-y-1"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition duration-120 ease-in"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 translate-y-1"
              >
                <div
                  v-if="showDropdown"
                  class="absolute right-0 mt-3 w-72 sm:w-80 overflow-hidden rounded-2xl border border-gray-200 bg-white/95 shadow-2xl shadow-gray-900/10 backdrop-blur-2xl"
                  role="menu"
                >
                  <div class="bg-gradient-to-r from-red-600 to-red-700 px-5 py-3">
                    <div class="text-[10px] font-black uppercase tracking-[0.3em] text-white/80">Register as</div>
                  </div>

                  <div class="p-2">
                    <router-link
                      to="/register"
                      role="menuitem"
                      @click="showDropdown = false"
                      class="group flex gap-3 sm:gap-4 rounded-xl p-3 transition-all duration-300 hover:bg-red-50"
                    >
                      <div class="grid h-10 w-10 sm:h-11 sm:w-11 shrink-0 place-items-center rounded-xl bg-red-100 ring-1 ring-red-200 transition-all duration-300 group-hover:bg-red-200 group-hover:shadow-lg group-hover:shadow-red-200/50 group-hover:scale-110">
                        <svg class="h-4 w-4 sm:h-5 sm:w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M6 21V7a2 2 0 012-2h8a2 2 0 012 2v14M9 9h.01M9 12h.01M9 15h.01M12 9h.01M12 12h.01M12 15h.01" />
                        </svg>
                      </div>
                      <div class="min-w-0 flex-1">
                        <div class="font-bold text-gray-900 text-sm">Training Center</div>
                        <div class="text-xs text-gray-500">Register your gym or academy</div>
                      </div>
                      <svg class="ml-auto mt-1 h-5 w-5 text-gray-300 transition-all duration-300 group-hover:text-red-500 group-hover:translate-x-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                    </router-link>

                    <router-link
                      to="/register/member"
                      role="menuitem"
                      @click="showDropdown = false"
                      class="group flex gap-3 sm:gap-4 rounded-xl p-3 transition-all duration-300 hover:bg-gray-50"
                    >
                      <div class="grid h-10 w-10 sm:h-11 sm:w-11 shrink-0 place-items-center rounded-xl bg-gray-100 ring-1 ring-gray-200 transition-all duration-300 group-hover:bg-gray-200 group-hover:scale-110">
                        <svg class="h-4 w-4 sm:h-5 sm:w-5 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 21v-1a7 7 0 00-7-7H8a7 7 0 00-7 7v1M12 11a4 4 0 100-8 4 4 0 000 8z" />
                        </svg>
                      </div>
                      <div class="min-w-0 flex-1">
                        <div class="font-bold text-gray-900 text-sm">Member</div>
                        <div class="text-xs text-gray-500">Join as a gym member</div>
                      </div>
                      <svg class="ml-auto mt-1 h-5 w-5 text-gray-300 transition-all duration-300 group-hover:text-gray-500 group-hover:translate-x-0.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                    </router-link>
                  </div>
                </div>
              </Transition>
            </div>
          </div>
        </div>

      </header>

      <!-- ══════════════ MAIN CONTENT ══════════════ -->
      <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:py-20">
        <div class="grid items-start gap-10 lg:gap-16 lg:grid-cols-2">

          <!-- ══════════════ LEFT: PLATFORM MESSAGE ══════════════ -->
          <div class="hidden lg:block sticky top-28 animate-fade-in-up">
            <div class="inline-flex items-center gap-2.5 rounded-full border border-red-200 bg-red-50 px-5 py-2 text-[10px] font-black uppercase tracking-[0.3em] text-red-600 shadow-sm">
              <span class="relative flex h-2 w-2">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-500 opacity-75"></span>
                <span class="relative inline-flex h-2 w-2 rounded-full bg-red-500"></span>
              </span>
              Training Center Registration
            </div>

            <h1 class="mt-8 text-5xl font-black uppercase leading-[0.92] tracking-tight text-gray-900 sm:text-6xl">
              <span class="block">Register Your</span>
              <span class="block text-red-600">Training Center</span>
            </h1>

            <p class="mt-6 max-w-xl text-lg leading-relaxed text-gray-500">
              Join a growing platform built specifically for combat sports training centers, boxing clubs, MMA academies, and martial arts schools.
            </p>

            <div class="mt-8 space-y-3.5">
              <div v-for="item in [
                'Centralized training center management',
                'Secure member & coach records',
                'Professional decision support tools',
                'Access your data anytime, anywhere'
              ]" :key="item" class="flex items-center gap-3 text-sm text-gray-600">
                <div class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-red-100 ring-1 ring-red-200">
                  <svg class="h-4 w-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <span class="font-medium">{{ item }}</span>
              </div>
            </div>

            <!-- stat cards -->
            <div class="mt-12 grid grid-cols-3 gap-3 sm:gap-4">
              <div class="group rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg hover:shadow-red-100/50 hover:-translate-y-0.5">
                <div class="grid h-10 w-10 sm:h-12 sm:w-12 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                  <svg class="h-4 w-4 sm:h-5 sm:w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                  </svg>
                </div>
                <div class="mt-3 text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Centers</div>
                <div class="mt-1 text-2xl sm:text-3xl font-black font-mono text-gray-900">100<span class="text-base sm:text-lg text-red-500">+</span></div>
                <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
              </div>

              <div class="group rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg hover:shadow-red-100/50 hover:-translate-y-0.5">
                <div class="grid h-10 w-10 sm:h-12 sm:w-12 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                  <svg class="h-4 w-4 sm:h-5 sm:w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                </div>
                <div class="mt-3 text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Athletes</div>
                <div class="mt-1 text-2xl sm:text-3xl font-black font-mono text-gray-900">5,000<span class="text-base sm:text-lg text-red-500">+</span></div>
                <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
              </div>

              <div class="group rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg hover:shadow-red-100/50 hover:-translate-y-0.5">
                <div class="grid h-10 w-10 sm:h-12 sm:w-12 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                  <svg class="h-4 w-4 sm:h-5 sm:w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                  </svg>
                </div>
                <div class="mt-3 text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Support</div>
                <div class="mt-1 text-2xl sm:text-3xl font-black font-mono text-gray-900">24/7</div>
                <div class="mt-3 h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
              </div>
            </div>
          </div>

          <!-- ══════════════ RIGHT: REGISTER FORM ══════════════ -->
          <div class="w-full max-w-lg mx-auto">
            <!-- Mobile-only heading -->
            <div class="lg:hidden text-center mb-8 sm:mb-10">
              <div class="grid h-14 w-14 sm:h-16 sm:w-16 mx-auto place-items-center rounded-2xl bg-gradient-to-br from-red-600 to-red-700 shadow-xl shadow-red-600/25 ring-1 ring-red-600/20 mb-4 sm:mb-5">
                <svg class="h-7 w-7 sm:h-8 sm:w-8 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 12h10M10 9l-3 3 3 3M14 9l3 3-3 3" />
                </svg>
              </div>
              <h1 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-gray-900">Create Account</h1>
              <p class="text-sm text-gray-500 mt-1.5">Register your training center</p>
            </div>

            <!-- Register Card -->
            <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition-all duration-500 hover:shadow-xl hover:shadow-red-100/50 hover:border-red-200">
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>

              <div class="p-5 sm:p-8">
                <!-- Desktop heading inside card -->
                <div class="hidden lg:block text-center mb-8 sm:mb-10">
                  <h2 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-gray-900">Create Your Account</h2>
                  <p class="text-sm text-gray-500 mt-1.5">Fill in your details to get started</p>
                </div>

                <form @submit.prevent="register" class="space-y-4 sm:space-y-5">

                  <!-- PERSONAL INFORMATION HEADER -->
                  <div class="pb-1 pt-2">
                    <div class="flex items-center gap-2.5 mb-2">
                      <div class="grid h-7 w-7 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                      </div>
                      <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-900">Personal Information</h3>
                    </div>
                    <div class="h-px bg-gradient-to-r from-red-100 via-gray-100 to-transparent"></div>
                  </div>

                  <!-- FIRST NAME -->
                  <div class="group/field">
                    <label class="block text-sm font-bold text-gray-900 mb-2">First Name</label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                      </div>
                      <input
                        v-model="form.first_name"
                        type="text"
                        required
                        placeholder="John"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
                  </div>

                  <!-- MIDDLE NAME -->
                  <div class="group/field">
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                      Middle Name <span class="text-gray-400 text-xs font-normal">(Optional)</span>
                    </label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                      </div>
                      <input
                        v-model="form.middle_name"
                        type="text"
                        placeholder="Michael"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
                  </div>

                  <!-- LAST NAME -->
                  <div class="group/field">
                    <label class="block text-sm font-bold text-gray-900 mb-2">Last Name</label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                      </div>
                      <input
                        v-model="form.last_name"
                        type="text"
                        required
                        placeholder="Doe"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
                  </div>

                  <!-- Training Center Name -->
                  <div class="group/field">
                    <label class="block text-sm font-bold text-gray-900 mb-2">Training Center Name</label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                      </div>
                      <input
                        v-model="form.center_name"
                        type="text"
                        required
                        placeholder="Elite Combat Training Center"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
                  </div>

                  <!-- ACCOUNT INFORMATION HEADER -->
                  <div class="pt-4 sm:pt-6">
                    <div class="flex items-center gap-2.5 mb-2">
                      <div class="grid h-7 w-7 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                      </div>
                      <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-900">Account Information</h3>
                    </div>
                    <div class="h-px bg-gradient-to-r from-red-100 via-gray-100 to-transparent"></div>
                  </div>

                  <!-- EMAIL -->
                  <div class="group/field">
                    <label class="block text-sm font-bold text-gray-900 mb-2">Email Address</label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                      </div>
                      <input
                        v-model="form.email"
                        @input="checkEmailDebounced"
                        type="email"
                        required
                        placeholder="your.email@gmail.com"
                        :class="[
                          'w-full pl-11 pr-11 py-3 rounded-xl border bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300',
                          emailError ? 'border-red-300 focus:border-red-400 focus:ring-4 focus:ring-red-100' : 'border-gray-200 focus:border-red-400 focus:ring-4 focus:ring-red-100'
                        ]"
                      />
                      <div v-if="checkingEmail" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                        <svg class="animate-spin h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24">
                          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                      </div>
                      <div v-else-if="emailAvailable && form.email && !emailError" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                        <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                      </div>
                      <div v-else-if="emailError && form.email" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                        <svg class="h-4 w-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                      </div>
                    </div>
                    <p v-if="emailError" class="mt-1.5 flex items-center gap-1.5 text-xs text-red-600 font-bold">
                      <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
                      {{ emailError }}
                    </p>
                    <p v-if="emailSuggestion" class="mt-1.5 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-700">
                      Did you mean: <button type="button" @click="applyEmailSuggestion" class="underline font-bold hover:text-amber-800 transition-colors">{{ emailSuggestion }}</button>?
                    </p>
                  </div>

                  <!-- Password -->
                  <div class="group/input">
                    <div class="flex items-center justify-between mb-2">
                      <label class="block text-sm font-bold text-gray-900">Password</label>
                      <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="flex items-center gap-1.5 rounded-lg border border-gray-200 bg-gray-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-gray-500 transition-all duration-300 hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                      >
                        <svg v-if="!showPassword" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg v-else class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                        <span>{{ showPassword ? 'Hide' : 'Show' }}</span>
                      </button>
                    </div>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 group-focus-within/input:text-red-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                      </div>
                      <input
                        v-model="form.password"
                        :type="showPassword ? 'text' : 'password'"
                        required
                        placeholder="Min. 8 chars, 1 capital letter"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
                  </div>

                  <!-- Confirm Password -->
                  <div class="group/input">
                    <label class="block text-sm font-bold text-gray-900 mb-2">Confirm Password</label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 group-focus-within/input:text-red-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                      </div>
                      <input
                        v-model="form.password_confirmation"
                        :type="showPassword ? 'text' : 'password'"
                        required
                        placeholder="Re-enter your password"
                        :class="[
                          'w-full pl-11 pr-11 py-3 rounded-xl border bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300',
                          form.password_confirmation && form.password !== form.password_confirmation ? 'border-red-300 ring-2 ring-red-100 focus:border-red-400 focus:ring-4 focus:ring-red-100' : 'border-gray-200 focus:border-red-400 focus:ring-4 focus:ring-red-100'
                        ]"
                      />
                      <div v-if="form.password_confirmation" class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <svg v-if="form.password === form.password_confirmation" class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <svg v-else class="h-4 w-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                      </div>
                    </div>
                    <p v-if="form.password_confirmation && form.password !== form.password_confirmation" class="mt-1.5 flex items-center gap-1.5 text-xs text-red-600 font-bold">
                      <svg class="h-3.5 w-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
                      Passwords do not match
                    </p>
                  </div>

                  <!-- BUSINESS LOCATION HEADER -->
                  <div class="pt-4 sm:pt-6">
                    <div class="flex items-center gap-2.5 mb-2">
                      <div class="grid h-7 w-7 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                      </div>
                      <h3 class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-900">Business Location (Cavite)</h3>
                    </div>
                    <div class="h-px bg-gradient-to-r from-red-100 via-gray-100 to-transparent"></div>
                  </div>

                  <!-- CITY DROPDOWN -->
                  <div class="group/field">
                    <label class="block text-sm font-bold text-gray-900 mb-2">City / Municipality</label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                      </div>
                      <select
                        v-model="form.city"
                        @change="onCityChange"
                        required
                        class="w-full pl-11 pr-10 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100 appearance-none cursor-pointer"
                      >
                        <option value="" disabled class="text-gray-400">Select City/Municipality</option>
                        <option
                          v-for="city in caviteCities"
                          :key="city.name"
                          :value="city.name"
                        >
                          {{ city.name }}
                        </option>
                      </select>
                      <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </div>
                    </div>
                  </div>

                  <!-- BARANGAY DROPDOWN -->
                  <div class="group/field">
                    <label class="block text-sm font-bold text-gray-900 mb-2">Barangay</label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                      </div>
                      <select
                        v-model="form.barangay"
                        required
                        :disabled="!form.city"
                        :class="[
                          'w-full pl-11 pr-10 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100 appearance-none',
                          !form.city ? 'cursor-not-allowed opacity-50' : 'cursor-pointer'
                        ]"
                      >
                        <option value="" disabled class="text-gray-400">
                          {{ form.city ? 'Select Barangay' : 'Select a city first' }}
                        </option>
                        <option
                          v-for="barangay in availableBarangays"
                          :key="barangay"
                          :value="barangay"
                        >
                          {{ barangay }}
                        </option>
                      </select>
                      <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                      </div>
                    </div>
                    <p v-if="form.city && availableBarangays.length > 0" class="mt-1.5 text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">
                      {{ availableBarangays.length }} barangays available
                    </p>
                  </div>

                  <!-- STREET ADDRESS -->
                  <div class="group/field">
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                      Street Address <span class="text-gray-400 text-xs font-normal">(Optional)</span>
                    </label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                      </div>
                      <input
                        v-model="form.street_address"
                        type="text"
                        placeholder="123 Main Street"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
                  </div>

                  <!-- FLOOR NO -->
                  <div class="group/field">
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                      Floor / Unit No. <span class="text-gray-400 text-xs font-normal">(Optional)</span>
                    </label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                      </div>
                      <input
                        v-model="form.floor_no"
                        type="text"
                        placeholder="2nd Floor, Unit 201"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
                  </div>

                  <!-- LANDMARK -->
                  <div class="group/field">
                    <label class="block text-sm font-bold text-gray-900 mb-2">
                      Landmark <span class="text-gray-400 text-xs font-normal">(Optional)</span>
                    </label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                      </div>
                      <input
                        v-model="form.landmark"
                        type="text"
                        placeholder="Near City Hall, Beside Mercury Drug"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
                  </div>

                  <!-- ZIP CODE -->
                  <div class="group/field">
                    <label class="block text-sm font-bold text-gray-900 mb-2">ZIP Code</label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                      </div>
                      <input
                        v-model="form.zip_code"
                        @input="formatZipCode"
                        @keypress="onlyNumbers"
                        @paste="handleZipPaste"
                        type="text"
                        inputmode="numeric"
                        required
                        maxlength="4"
                        placeholder="4100"
                        :class="[
                          'w-full pl-11 pr-24 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100 font-mono font-bold',
                          form.city ? 'bg-gray-50' : ''
                        ]"
                      />
                      <div v-if="form.city" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                        <span class="inline-flex items-center gap-1 rounded-full border border-red-200 bg-red-50 px-2.5 py-1 text-[9px] font-black uppercase tracking-[0.15em] text-red-600 whitespace-nowrap">Auto-filled</span>
                      </div>
                    </div>
                  </div>

                  <!-- Contact Number -->
                  <div class="group/field">
                    <label class="block text-sm font-bold text-gray-900 mb-2">Contact Number</label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                      </div>
                      <input
                        v-model="form.contact_number"
                        @input="formatContactNumber"
                        @paste="handleContactPaste"
                        type="tel"
                        required
                        maxlength="13"
                        placeholder="+639123456789"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100 font-mono font-bold"
                      />
                    </div>
                  </div>

                  <!-- Terms & Conditions -->
                  <div class="flex items-start gap-3 pt-3 sm:pt-4 rounded-xl border border-gray-100 bg-gray-50/50 p-3 sm:p-4">
                    <input
                      type="checkbox"
                      v-model="agree"
                      id="terms"
                      class="mt-0.5 h-4 w-4 rounded border-gray-300 text-red-600 focus:ring-2 focus:ring-red-200 focus:ring-offset-0 cursor-pointer flex-shrink-0"
                    />
                    <label for="terms" class="text-sm text-gray-500 cursor-pointer leading-snug">
                      I agree to the
                      <span @click.prevent="showTermsModal = true" class="font-bold text-red-600 hover:text-red-700 underline underline-offset-2 transition-colors cursor-pointer">Terms &amp; Conditions</span>
                      and
                      <span @click.prevent="showPrivacyModal = true" class="font-bold text-red-600 hover:text-red-700 underline underline-offset-2 transition-colors cursor-pointer">Privacy Policy</span>
                    </label>
                  </div>

                  <!-- Submit Button -->
                  <button
                    type="submit"
                    :disabled="isLoading || emailError || checkingEmail"
                    class="group relative w-full mt-3 sm:mt-4 inline-flex items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 sm:px-8 py-3.5 sm:py-4 text-sm sm:text-base font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 disabled:hover:shadow-lg"
                  >
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
                    <span v-if="!isLoading" class="relative flex items-center gap-2">
                      <span>Register Training Center</span>
                      <svg class="h-4 w-4 sm:h-5 sm:w-5 transition-transform duration-300 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                      </svg>
                    </span>
                    <span v-else class="relative flex items-center gap-2">
                      <svg class="animate-spin h-4 w-4 sm:h-5 sm:w-5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      <span>Registering...</span>
                    </span>
                  </button>
                </form>

                <!-- Divider -->
                <div class="relative my-6 sm:my-8">
                  <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200"></div>
                  </div>
                  <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Already have an account?</span>
                  </div>
                </div>

                <!-- Login Link -->
                <router-link
                  to="/login"
                  class="block w-full text-center rounded-xl border-2 border-gray-900 bg-white px-6 py-3 sm:py-3.5 text-sm font-bold uppercase tracking-wider text-gray-900 transition-all duration-300 hover:bg-gray-900 hover:text-white hover:scale-[1.03] active:scale-[0.97]"
                >
                  Login Here
                </router-link>
              </div>
            </div>

            <!-- Footer -->
            <div class="text-center mt-8 sm:mt-10 space-y-2">
              <p class="text-sm font-bold text-gray-400">© 2025 CombatPro. All rights reserved.</p>
              <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-300">Cavite, Philippines</p>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- ══════════════ OTP VERIFICATION MODAL ══════════════ -->
    <Teleport to="body">
      <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div v-if="showOTPModal" class="fixed inset-0 z-[60] grid place-items-end sm:place-items-center p-0 sm:p-4">
          <div class="absolute inset-0 bg-gray-900/30 backdrop-blur-md" @click="closeOTPModal"></div>

          <Transition
            enter-active-class="transition duration-250 ease-out"
            enter-from-class="opacity-0 scale-95 translate-y-4"
            enter-to-class="opacity-100 scale-100 translate-y-0"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100 scale-100 translate-y-0"
            leave-to-class="opacity-0 scale-95 translate-y-4"
          >
            <div
              v-if="showOTPModal"
              class="relative w-full sm:max-w-md overflow-hidden rounded-t-3xl sm:rounded-3xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/20"
            >
              <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>

              <div class="p-6 sm:p-8">
                <div class="text-center mb-6 sm:mb-8">
                  <div class="relative mx-auto mb-4 sm:mb-5">
                    <div class="absolute inset-0 mx-auto h-14 w-14 sm:h-16 sm:w-16 rounded-2xl bg-red-500/20 blur-xl"></div>
                    <div class="relative grid h-14 w-14 sm:h-16 sm:w-16 mx-auto place-items-center rounded-2xl bg-gradient-to-br from-red-600 to-red-700 shadow-xl shadow-red-600/25 ring-1 ring-red-600/20">
                      <svg class="h-7 w-7 sm:h-8 sm:w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                      </svg>
                    </div>
                  </div>
                  <h3 class="text-lg sm:text-xl font-black uppercase tracking-tight text-gray-900 mb-1.5">Verify Your Email</h3>
                  <p class="text-sm text-gray-500">Enter the 6-digit code sent to</p>
                  <p class="inline-flex items-center gap-1.5 mt-1 rounded-full border border-red-200 bg-red-50 px-3 sm:px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-red-600 break-all">
                    {{ form.email }}
                  </p>
                </div>

                <form @submit.prevent="verifyOTP" class="space-y-4 sm:space-y-6">
                  <div>
                    <label class="block text-sm font-bold text-gray-900 mb-2">OTP Code</label>
                    <input
                      v-model="otpCode"
                      @input="formatOTPCode"
                      @keypress="onlyNumbers"
                      @paste="handleOTPPaste"
                      type="text"
                      inputmode="numeric"
                      maxlength="6"
                      required
                      placeholder="000000"
                      class="w-full px-4 py-3 sm:py-4 rounded-xl border border-gray-200 bg-white text-center text-xl sm:text-2xl font-mono font-bold tracking-[0.4em] text-gray-900 placeholder-gray-300 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                    />
                  </div>

                  <button
                    type="submit"
                    :disabled="isVerifying || otpCode.length !== 6"
                    class="group relative w-full inline-flex items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-8 py-3.5 sm:py-4 text-sm sm:text-base font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100"
                  >
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
                    <span v-if="!isVerifying" class="relative">Verify Email</span>
                    <span v-else class="relative flex items-center gap-2">
                      <svg class="animate-spin h-4 w-4 sm:h-5 sm:w-5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      <span>Verifying...</span>
                    </span>
                  </button>
                </form>

                <div class="mt-5 sm:mt-6 text-center">
                  <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-2">Didn't receive the code?</p>
                  <button
                    @click="resendOTP"
                    :disabled="resendCooldown > 0 || isResending"
                    class="text-sm font-bold text-red-600 hover:text-red-700 disabled:text-gray-400 disabled:cursor-not-allowed transition-colors duration-300"
                  >
                    <span v-if="isResending" class="flex items-center justify-center gap-1.5">
                      <svg class="animate-spin h-3.5 w-3.5 text-red-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      Sending...
                    </span>
                    <span v-else-if="resendCooldown > 0">Resend in <span class="font-mono">{{ resendCooldown }}s</span></span>
                    <span v-else>Resend Code</span>
                  </button>
                </div>

                <div class="mt-5 sm:mt-6 pt-5 sm:pt-6 border-t border-gray-100 text-center">
                  <button
                    @click="closeOTPModal"
                    class="w-full sm:w-auto rounded-xl border border-gray-200 bg-gray-50 px-6 py-2.5 text-sm font-semibold text-gray-500 transition-all duration-300 hover:bg-red-50 hover:border-red-200 hover:text-red-500"
                  >
                    Cancel and go back
                  </button>
                </div>
              </div>
            </div>
          </Transition>
        </div>
      </Transition>
    </Teleport>

  </div>

  <!-- Terms & Conditions Modal -->
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="showTermsModal" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center bg-gray-900/30 backdrop-blur-md p-0 sm:p-4" @click.self="showTermsModal = false">
        <div class="relative w-full sm:max-w-2xl max-h-[90vh] sm:max-h-[85vh] bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl shadow-gray-900/20 overflow-hidden border border-gray-200 flex flex-col">
          <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600 flex-shrink-0"></div>
          <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 sm:px-8 py-4 sm:py-5 text-white flex items-center justify-between flex-shrink-0">
            <h2 class="text-lg sm:text-xl font-black uppercase tracking-tight">Terms & Conditions</h2>
            <button @click="showTermsModal = false" class="text-white/80 hover:text-white transition-colors flex-shrink-0 ml-3">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
          </div>
          <div class="p-6 sm:p-8 overflow-y-auto flex-1 text-sm text-gray-600 leading-relaxed space-y-4">
            <p class="text-xs text-gray-400 font-semibold">Effective Date: January 1, 2026</p>
            <h3 class="text-base font-bold text-gray-900">1. Acceptance of Terms</h3>
            <p>By registering a training center on the CombatPro platform, you agree to comply with and be bound by these Terms & Conditions. If you do not agree, please do not use this platform.</p>
            <h3 class="text-base font-bold text-gray-900">2. Training Center Registration</h3>
            <p>You must provide accurate and complete information when registering your training center, including your full name, center name, email address, contact number, and complete business address. You are responsible for maintaining the accuracy and confidentiality of your account credentials.</p>
            <h3 class="text-base font-bold text-gray-900">3. Platform Usage</h3>
            <p>As a registered training center, you may use the CombatPro platform to:</p>
            <ul class="list-disc pl-5 space-y-1">
              <li>Manage membership applications and member records</li>
              <li>Schedule and manage trainer sessions and classes</li>
              <li>Track employee attendance, leave requests, and payroll</li>
              <li>Process membership fee payments and generate financial reports</li>
              <li>Send announcements and notifications to members and staff</li>
            </ul>
            <h3 class="text-base font-bold text-gray-900">4. Data Responsibility</h3>
            <p>As a training center operator, you acknowledge that you are a data custodian for member information collected through the platform. You agree to handle member data responsibly and in accordance with applicable Philippine data privacy laws, including the Data Privacy Act of 2012 (RA 10173).</p>
            <h3 class="text-base font-bold text-gray-900">5. Member Safety Obligations</h3>
            <p>You are responsible for ensuring the safety of members participating in combat sports activities at your training center. This includes properly reviewing medical clearances and health questionnaire responses, maintaining safe training environments, and having emergency protocols in place.</p>
            <h3 class="text-base font-bold text-gray-900">6. Payment Processing</h3>
            <p>The platform facilitates membership fee collection through manual payment verification. You are responsible for timely review and approval or rejection of payment submissions. All financial records must be maintained accurately.</p>
            <h3 class="text-base font-bold text-gray-900">7. Prohibited Conduct</h3>
            <p>You may not use the platform to:</p>
            <ul class="list-disc pl-5 space-y-1">
              <li>Provide false or misleading information about your training center</li>
              <li>Misuse or sell member personal or medical data</li>
              <li>Share account credentials with unauthorized individuals</li>
              <li>Engage in fraudulent payment activities</li>
              <li>Violate any applicable local, national, or international laws</li>
            </ul>
            <h3 class="text-base font-bold text-gray-900">8. Account Suspension & Termination</h3>
            <p>CombatPro reserves the right to suspend or terminate any training center account that violates these terms, engages in fraudulent activity, or receives repeated verified complaints from members or staff.</p>
            <h3 class="text-base font-bold text-gray-900">9. Limitation of Liability</h3>
            <p>CombatPro provides the platform on an "as is" basis. We are not liable for any injuries, damages, or losses arising from combat sports training activities conducted at your training center.</p>
            <h3 class="text-base font-bold text-gray-900">10. Modifications</h3>
            <p>CombatPro reserves the right to update these terms at any time. Continued use of the platform after changes constitutes acceptance of the revised terms.</p>
            <h3 class="text-base font-bold text-gray-900">11. Governing Law</h3>
            <p>These terms are governed by the laws of the Republic of the Philippines.</p>
          </div>
          <div class="px-6 sm:px-8 py-4 border-t border-gray-200 bg-gray-50 flex justify-end flex-shrink-0">
            <button @click="showTermsModal = false" class="w-full sm:w-auto rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]">Close</button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>

  <!-- Privacy Policy Modal -->
  <Teleport to="body">
    <Transition name="fade">
      <div v-if="showPrivacyModal" class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center bg-gray-900/30 backdrop-blur-md p-0 sm:p-4" @click.self="showPrivacyModal = false">
        <div class="relative w-full sm:max-w-2xl max-h-[90vh] sm:max-h-[85vh] bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl shadow-gray-900/20 overflow-hidden border border-gray-200 flex flex-col">
          <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600 flex-shrink-0"></div>
          <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 sm:px-8 py-4 sm:py-5 text-white flex items-center justify-between flex-shrink-0">
            <h2 class="text-lg sm:text-xl font-black uppercase tracking-tight">Privacy Policy</h2>
            <button @click="showPrivacyModal = false" class="text-white/80 hover:text-white transition-colors flex-shrink-0 ml-3">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
          </div>
          <div class="p-6 sm:p-8 overflow-y-auto flex-1 text-sm text-gray-600 leading-relaxed space-y-4">
            <p class="text-xs text-gray-400 font-semibold">Effective Date: January 1, 2026</p>
            <h3 class="text-base font-bold text-gray-900">1. Information We Collect</h3>
            <p>When you register a training center, we collect the following information:</p>
            <ul class="list-disc pl-5 space-y-1">
              <li><strong>Personal Information:</strong> Full name (first, middle, last), email address, and contact number</li>
              <li><strong>Business Information:</strong> Training center name and complete business address (city, barangay, street, floor/unit, landmark, zip code)</li>
              <li><strong>Account Credentials:</strong> Password (stored in encrypted/hashed form)</li>
            </ul>
            <h3 class="text-base font-bold text-gray-900">2. How We Use Your Information</h3>
            <p>Your information is used to create and manage your training center account, verify your identity, enable member discovery of your training center, facilitate communication, send system notifications, and generate operational reports.</p>
            <h3 class="text-base font-bold text-gray-900">3. Data Storage & Security</h3>
            <p>Your data is stored securely on our servers. Passwords are hashed and never stored in plain text. We implement industry-standard security measures to protect against unauthorized access.</p>
            <h3 class="text-base font-bold text-gray-900">4. Data Sharing</h3>
            <p>We do not sell, trade, or share your personal information with third parties, except when required by law, to protect rights and safety, or when training center name and address are visible to searching members.</p>
            <h3 class="text-base font-bold text-gray-900">5. Member Data You Manage</h3>
            <p>As a training center operator, you will have access to member data including personal details, medical history, health questionnaires, attendance records, and payment information. You are required to handle this data in compliance with the Data Privacy Act of 2012 (RA 10173).</p>
            <h3 class="text-base font-bold text-gray-900">6. Cookies & Tracking</h3>
            <p>The platform uses session tokens and local storage for authentication purposes. We do not use third-party tracking cookies or advertising technologies.</p>
            <h3 class="text-base font-bold text-gray-900">7. Data Retention</h3>
            <p>Your account data is retained for as long as your account remains active. Upon account termination, your data may be retained for a reasonable period for legal compliance and dispute resolution purposes.</p>
            <h3 class="text-base font-bold text-gray-900">8. Your Rights</h3>
            <p>Under the Data Privacy Act of 2012, you have the right to access, correct, delete, and withdraw consent for your data, be informed of breaches, and lodge complaints with the National Privacy Commission.</p>
            <h3 class="text-base font-bold text-gray-900">9. Contact</h3>
            <p>For privacy-related inquiries or data requests, please contact us through the platform's support channels or email the system administrator.</p>
          </div>
          <div class="px-6 sm:px-8 py-4 border-t border-gray-200 bg-gray-50 flex justify-end flex-shrink-0">
            <button @click="showPrivacyModal = false" class="w-full sm:w-auto rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]">Close</button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script>
import api from '../services/api';
import Swal from 'sweetalert2';

export default {
  data() {
    return {
      agree: false,
      showTermsModal: false,
      showPrivacyModal: false,
      form: {
        first_name: '',
        middle_name: '',
        last_name: '',
        center_name: '',
        email: '',
        password: '',
        password_confirmation: '',
        city: '',
        barangay: '',
        street_address: '',
        floor_no: '',
        landmark: '',
        zip_code: '',
        contact_number: '+63',
      },
      showDropdown: false,
      showMobileMenu: false,
      showPassword: false,
      isLoading: false,
      checkingEmail: false,
      emailAvailable: false,
      emailError: '',
      emailSuggestion: '',
      emailDebounceTimer: null,
      showOTPModal: false,
      otpCode: '',
      resendCooldown: 0,
      resendTimer: null,
      isVerifying: false,
      isResending: false,
      contactValid: false,

      validEmailProviders: [
        'gmail.com',
        'yahoo.com', 'yahoo.com.ph', 'yahoo.co.uk', 'yahoo.co.in', 'yahoo.ca',
        'yahoo.com.au', 'yahoo.fr', 'yahoo.de', 'yahoo.es', 'yahoo.it',
        'ymail.com', 'rocketmail.com',
        'outlook.com', 'hotmail.com', 'live.com', 'msn.com',
        'outlook.ph', 'hotmail.co.uk', 'live.co.uk',
        'icloud.com', 'me.com', 'mac.com',
        'aol.com', 'aim.com',
        'protonmail.com', 'proton.me', 'pm.me',
        'zoho.com', 'zohomail.com',
        'mail.com', 'email.com', 'usa.com', 'myself.com',
        'gmx.com', 'gmx.net', 'gmx.de',
        'fastmail.com', 'fastmail.fm',
        'tutanota.com', 'tutanota.de', 'tuta.io',
        'yandex.com', 'yandex.ru',
        'inbox.com',
        'hushmail.com',
        'mailinator.com',
        'edu.ph', 'edu',
        'company.com', 'work.com',
      ],

      emailMisspellings: {
        'gmail.comm': 'gmail.com', 'gmail.con': 'gmail.com', 'gmail.co': 'gmail.com',
        'gmail.om': 'gmail.com', 'gmail.cm': 'gmail.com', 'gmail.coom': 'gmail.com',
        'gmail.vom': 'gmail.com', 'gmail.xom': 'gmail.com', 'gmail.cim': 'gmail.com',
        'gmail.coim': 'gmail.com', 'gmail.cpm': 'gmail.com', 'gmai.com': 'gmail.com',
        'gmial.com': 'gmail.com', 'gmal.com': 'gmail.com', 'gmall.com': 'gmail.com',
        'gmeil.com': 'gmail.com', 'gmaill.com': 'gmail.com', 'gamil.com': 'gmail.com',
        'gnail.com': 'gmail.com', 'gmsil.com': 'gmail.com', 'gmailcom': 'gmail.com',
        'g]mail.com': 'gmail.com', 'gemail.com': 'gmail.com', 'gimail.com': 'gmail.com',
        'ggmail.com': 'gmail.com', 'hmail.com': 'gmail.com', 'fmail.com': 'gmail.com',
        'yahoo.comm': 'yahoo.com', 'yahoo.con': 'yahoo.com', 'yahoo.co': 'yahoo.com',
        'yahoo.om': 'yahoo.com', 'yahoo.cm': 'yahoo.com', 'yahoo.coom': 'yahoo.com',
        'yaho.com': 'yahoo.com', 'yahooo.com': 'yahoo.com', 'yaoo.com': 'yahoo.com',
        'yhaoo.com': 'yahoo.com', 'yhoo.com': 'yahoo.com', 'yahocom': 'yahoo.com',
        'yahho.com': 'yahoo.com', 'yahhoo.com': 'yahoo.com', 'yayoo.com': 'yahoo.com',
        'outlook.comm': 'outlook.com', 'outlook.con': 'outlook.com', 'outlook.co': 'outlook.com',
        'outlook.om': 'outlook.com', 'outlook.cm': 'outlook.com', 'outloo.com': 'outlook.com',
        'outlok.com': 'outlook.com', 'outloook.com': 'outlook.com', 'outlookcom': 'outlook.com',
        'otlook.com': 'outlook.com', 'outlool.com': 'outlook.com',
        'hotmail.comm': 'hotmail.com', 'hotmail.con': 'hotmail.com', 'hotmail.co': 'hotmail.com',
        'hotmail.om': 'hotmail.com', 'hotmail.cm': 'hotmail.com', 'hotmai.com': 'hotmail.com',
        'hotmal.com': 'hotmail.com', 'hotmial.com': 'hotmail.com', 'hotmeil.com': 'hotmail.com',
        'hotmailcom': 'hotmail.com', 'hotmaill.com': 'hotmail.com', 'hotamil.com': 'hotmail.com',
        'htmail.com': 'hotmail.com', 'homail.com': 'hotmail.com',
        'icloud.comm': 'icloud.com', 'icloud.con': 'icloud.com', 'icloud.co': 'icloud.com',
        'icloud.om': 'icloud.com', 'iclod.com': 'icloud.com', 'icoud.com': 'icloud.com',
        'iclould.com': 'icloud.com',
        'live.comm': 'live.com', 'live.con': 'live.com', 'live.co': 'live.com',
        'live.om': 'live.com', 'liv.com': 'live.com',
        'protonmail.comm': 'protonmail.com', 'protonmail.con': 'protonmail.com',
        'protonmail.co': 'protonmail.com', 'protonmal.com': 'protonmail.com',
        'protonmial.com': 'protonmail.com',
        'aol.comm': 'aol.com', 'aol.con': 'aol.com', 'aol.co': 'aol.com', 'aol.om': 'aol.com',
        '.comm': '.com', '.con': '.com', '.cim': '.com', '.vom': '.com',
        '.xom': '.com', '.ocm': '.com', '.coom': '.com',
      },

      caviteCities: [
        {
          name: 'Alfonso', zipCode: '4123',
          barangays: ['Amuyong','Bilog','Buck Estate','Esperanza Ibaba','Esperanza Ilaya','Kaysuyo','Luksuhin','Mangas I','Mangas II','Marahan I','Marahan II','Matagbak I','Matagbak II','Pajo','Palumlum','Pinugay','Poblacion','Sikat','Sinaliw Malaki','Sinaliw Maliit','Taywanak Ibaba','Taywanak Ilaya','Upli']
        },
        {
          name: 'Amadeo', zipCode: '4119',
          barangays: ['Banaybanay','Barangay I (Poblacion)','Barangay II (Poblacion)','Barangay III (Poblacion)','Barangay IV (Poblacion)','Barangay V (Poblacion)','Barangay VI (Poblacion)','Barangay VII (Poblacion)','Barangay VIII (Poblacion)','Bucal','Buho','Dagatan','Halang','Laging Handa','Lalaan I','Lalaan II','Maymangga','Minantok Kanluran','Minantok Silangan','Pangil','Salaban','Talon','Ula']
        },
        {
          name: 'Bacoor City', zipCode: '4102',
          barangays: ['Alima','Aniban I','Aniban II','Aniban III','Aniban IV','Aniban V','Banalo','Bayanan','Camino Uno','Daang Bukid','Digman','Dulong Bayan','Habay I','Habay II','Kaingin','Ligas I','Ligas II','Ligas III','Mabolo I','Mabolo II','Mabolo III','Maliksi I','Maliksi II','Maliksi III','Mambog I','Mambog II','Mambog III','Mambog IV','Mambog V','Molino I','Molino II','Molino III','Molino IV','Molino V','Molino VI','Molino VII','Niog I','Niog II','Niog III','P.F. Espiritu I (Panapaan)','P.F. Espiritu II','P.F. Espiritu III','P.F. Espiritu IV','P.F. Espiritu V','P.F. Espiritu VI','P.F. Espiritu VII','P.F. Espiritu VIII','Poblacion (Real I)','Real II','Salinas I','Salinas II','Salinas III','Salinas IV','San Nicolas I','San Nicolas II','San Nicolas III','Sineguelasan','Tabing Dagat','Talaba I','Talaba II','Talaba III','Talaba IV','Talaba V','Talaba VI','Talaba VII','Zapote I','Zapote II','Zapote III','Zapote IV','Zapote V']
        },
        {
          name: 'Carmona', zipCode: '4116',
          barangays: ['Bancal','Cabilang Baybay','Lantic','Mabuhay','Maduya','Milagrosa','Poblacion','Tinigban']
        },
        {
          name: 'Cavite City', zipCode: '4100',
          barangays: ['Barangay 1 (San Roque)','Barangay 2 (Taguig)','Barangay 3','Barangay 4','Barangay 5','Barangay 6','Barangay 7 (San Antonio)','Barangay 8','Barangay 9','Barangay 10 (Sangley Point)','Barangay 10-A (Sangley Point)','Barangay 10-B (Sangley Point)','Barangay 11','Barangay 12','Barangay 13','Barangay 14','Barangay 15','Barangay 16','Barangay 17','Barangay 18','Barangay 19','Barangay 20','Barangay 21','Barangay 22 (Luzon)','Barangay 22-A','Barangay 23','Barangay 24','Barangay 25','Barangay 26','Barangay 27','Barangay 28','Barangay 29 (Caridad)','Barangay 29-A','Barangay 30','Barangay 31','Barangay 32','Barangay 33','Barangay 34','Barangay 35 (Cañacao)','Barangay 36 (Dalahican)','Barangay 37 (La Ligaya)','Barangay 38 (Poblacion)','Barangay 38-A','Barangay 39','Barangay 40','Barangay 41','Barangay 42','Barangay 43','Barangay 44','Barangay 45','Barangay 46','Barangay 47','Barangay 48 (Navy Karsada)','Barangay 49 (Capt. S. Reyes)','Barangay 50','Barangay 51','Barangay 52','Barangay 53','Barangay 54','Barangay 55','Barangay 56','Barangay 57','Barangay 58','Barangay 59 (Santa Cruz)','Barangay 60','Barangay 61 (Lawin)','Barangay 62-A','Barangay 62-B']
        },
        {
          name: 'Dasmariñas City', zipCode: '4114',
          barangays: ['Burol I','Burol II','Burol III','Burol Main','Datu Esmael','Emmanuel Bergado I','Emmanuel Bergado II','Fatima I','Fatima II','Fatima III','H-2','Langkaan I','Langkaan II','Luzviminda I','Luzviminda II','Paliparan I','Paliparan II','Paliparan III','Sabang','Salawag','Salitran I','Salitran II','Salitran III','Salitran IV','Sampaloc I','Sampaloc II','Sampaloc III','Sampaloc IV','Sampaloc V','San Agustin I','San Agustin II','San Agustin III','San Dionisio','San Esteban','San Francisco','San Jose','San Juan','San Lorenzo Ruiz I','San Lorenzo Ruiz II','San Luis I','San Luis II','San Manuel I','San Manuel II','San Miguel','San Miguel II','San Simon','Santa Cristina I','Santa Cristina II','Santa Cruz I','Santa Cruz II','Santa Fe','Santa Lucia','Santa Maria','Santo Cristo','Santo Niño I','Santo Niño II','Victoria Reyes','Zone I (Poblacion)','Zone I-A','Zone I-B','Zone II','Zone III','Zone IV']
        },
        {
          name: 'General Emilio Aguinaldo', zipCode: '4124',
          barangays: ['A. Bonifacio','Batas Dao','Castaños Cerca','Castaños Lejos','Kabulusan','Kaong','Marahan I','Marahan II','Poblacion I','Poblacion II','San Agustin','San Antonio','San Isidro','San Jose','San Juan I','San Juan II','Santa Cruz','Santa Lucia','Santa Rita','Tabora']
        },
        {
          name: 'General Mariano Alvarez', zipCode: '4117',
          barangays: ['Aldiano Olaes','Benjamin Tirona','Bernardo Pulido','Epifanio Malia','Francisco De Castro','Francisco Reyes','Gavino Maderazo','Gregoria De Jesus','Inocencio Salud','Jacinto Lumbreras','Kapitan Kua','Koronel Jose P. Elises','Macario Sakay','Marcelino Alvarez','Nicolasa Virata','Pantaleon Granados','Poblacion I-A','Poblacion I-B','Poblacion II-A','Poblacion II-B','Poblacion III-A','Poblacion III-B','Pobacion IV-A','Poblacion IV-B','Poblacion IV-C','Poblacion IV-D','Poblacion V-A','Poblacion V-B','Poblacion V-C','Poblacion V-D','San Gabriel','San Jose','Santa Lucia I','Santa Lucia II','Santiago Alvarez','Severino De Las Alas','Tiniente Tiago']
        },
        {
          name: 'General Trias City', zipCode: '4107',
          barangays: ['Alingaro','Arnaldo','Bacao I','Bacao II','Bagumbayan','Biclatan','Buenavista I','Buenavista II','Buenavista III','Corregidor','Dulong Bayan','Gov. Ferrer','Javalera','Manggahan','Navarro','Ninety Sixth','Panungyanan','Pasong Camachile I','Pasong Camachile II','Pasong Kawayan I','Pasong Kawayan II','Pinagtipunan','Poblacion I','Poblacion II','Poblacion III','San Francisco','San Gabriel','San Juan I','San Juan II','Santa Clara','Santiago','Tapia','Tejero','Vibora','Tinungan']
        },
        {
          name: 'Imus City', zipCode: '4103',
          barangays: ['Alapan I-A','Alapan I-B','Alapan I-C','Alapan II-A','Alapan II-B','Anabu I-A','Anabu I-B','Anabu I-C','Anabu I-D','Anabu I-E','Anabu I-F','Anabu I-G','Anabu II-A','Anabu II-B','Anabu II-C','Anabu II-D','Anabu II-E','Anabu II-F','Bagong Silang','Bayan Luma I','Bayan Luma II','Bayan Luma III','Bayan Luma IV','Bayan Luma V','Bayan Luma VI','Bayan Luma VII','Bayan Luma VIII','Bayan Luma IX','Bucandala I','Bucandala II','Bucandala III','Bucandala IV','Bucandala V','Buhay na Tubig','Carsadang Bago I','Carsadang Bago II','Magdalo','Maharlika','Malagasang I-A','Malagasang I-B','Malagasang I-C','Malagasang I-D','Malagasang I-E','Malagasang I-F','Malagasang I-G','Malagasang II-A','Malagasang II-B','Malagasang II-C','Malagasang II-D','Malagasang II-E','Malagasang II-F','Malagasang II-G','Mariano Espeleta I','Mariano Espeleta II','Mariano Espeleta III','Medicion I-A','Medicion I-B','Medicion I-C','Medicion I-D','Medicion II-A','Medicion II-B','Medicion II-C','Medicion II-D','Medicion II-E','Medicion II-F','Pag-Asa I','Pag-Asa II','Pag-Asa III','Palico I','Palico II','Palico III','Palico IV','Pasong Buaya I','Pasong Buaya II','Pinagbuklod','Poblacion I-A','Poblacion I-B','Poblacion I-C','Poblacion II-A','Poblacion II-B','Poblacion III-A','Poblacion III-B','Poblacion IV-A','Poblacion IV-B','Poblacion IV-C','Poblacion IV-D','Tanzang Luma I','Tanzang Luma II','Tanzang Luma III','Tanzang Luma IV','Tanzang Luma V','Tanzang Luma VI','Toclong I-A','Toclong I-B','Toclong I-C','Toclong II-A','Toclong II-B']
        },
        {
          name: 'Indang', zipCode: '4122',
          barangays: ['Agus-os','Alulod','Banaba Cerca','Banaba Lejos','Bancod','Buna Cerca','Buna Lejos I','Buna Lejos II','Calumpang Cerca','Calumpang Lejos I','Calumpang Lejos II','Carasuchi','Daine I','Daine II','Guyam Malaki','Guyam Munti','Harasan','Kayquit I','Kayquit II','Kayquit III','Kaytambog','Kaytapos','Limbon','Lumampong Balagbag','Lumampong Halayhay','Mahabangkahoy Cerca','Mahabangkahoy Lejos','Mataas na Lupa','Pulo','Poblacion I','Poblacion II','Poblacion III','Poblacion IV','Tambo Balagbag','Tambo Kulit','Tambo Malaki','Tambo Munti','Tapon','Talisay','Tanagan','Tangkay']
        },
        {
          name: 'Kawit', zipCode: '4104',
          barangays: ['Balsahan-Bisita','Batong Dalig','Binakayan','Congbalay-Legaspi','Gahak','Kaingen','Magdalo (Putol)','Marulas','Panamitan','Poblacion','Pulvorista','Samala-Marquez','San Sebastian','Santa Isabel','Tabon I','Tabon II','Tabon III','Toclong','Tramo-Bantayan','Wakas I','Wakas II']
        },
        {
          name: 'Magallanes', zipCode: '4113',
          barangays: ['Baliwag','Barangay 1 (Poblacion)','Barangay 2 (Poblacion)','Barangay 3 (Poblacion)','Barangay 4 (Poblacion)','Barangay 5 (Poblacion)','Bendita I','Bendita II','Caluangan','Kabulusan','Medina','Pacheco','Ramirez','San Agustin','Ticman']
        },
        {
          name: 'Maragondon', zipCode: '4112',
          barangays: ['Bucal','Caingin','Garita I','Garita II','Layong Mabilog','Mabato','Pantihan I','Pantihan II','Pantihan III','Pantihan IV','Patungan','Pinagsanhan I','Pinagsanhan II','Poblacion I-A','Poblacion I-B','Poblacion II-A','Poblacion II-B','San Miguel I','San Miguel II','Santa Mercedes I','Santa Mercedes II','Talipusngo','Tulay Kanluran','Tulay Silangan']
        },
        {
          name: 'Mendez', zipCode: '4121',
          barangays: ['Anuling Cerca I','Anuling Cerca II','Anuling Lejos I','Anuling Lejos II','Asis I','Asis II','Asis III','Banayad','Bukal','Galicia I','Galicia II','Galicia III','Panungyan I','Panungyan II','Palocpoc I','Palocpoc II','Poblacion I','Poblacion II','Poblacion III','Poblacion IV','Poblacion V','Poblacion VI']
        },
        {
          name: 'Naic', zipCode: '4110',
          barangays: ['Bagong Kalsada','Balsahan','Bancaan','Bucana Malaki','Bucana Sasahan','Calubcob','Capt. C. Nazareno','Gomez-Zamora','Halang','Humbac','Ibayo Estacion','Ibayo Silangan','Kanluran','Labac','Latoria','Mabolo','Makina','Malainen Bago','Malainen Luma','Molino','Munting Mapino','Muzon','Palangue I','Palangue II','Palangue III','Poblacion I','Poblacion II','Poblacion III','Poblacion IV','Sabang','San Roque','Santulan','Sapa','Timalan Balsahan','Timalan Concepcion']
        },
        {
          name: 'Noveleta', zipCode: '4105',
          barangays: ['Magdiwang','Poblacion','Salcedo I','Salcedo II','San Antonio I','San Antonio II','San Jose I','San Jose II','San Juan I','San Juan II','San Rafael I','San Rafael II','San Rafael III','San Rafael IV','Santa Rosa I','Santa Rosa II']
        },
        {
          name: 'Rosario', zipCode: '4106',
          barangays: ['Bagbag I','Bagbag II','Kanluran','Ligtong I','Ligtong II','Ligtong III','Ligtong IV','Muzon I','Muzon II','Poblacion','Sapa I','Sapa II','Sapa III','Sapa IV','Silangan I','Silangan II','Tejeros Convention','Wawa I','Wawa II','Wawa III']
        },
        {
          name: 'Silang', zipCode: '4118',
          barangays: ['Acacia','Adlas','Anahaw I','Anahaw II','Balite I','Balite II','Balubad','Banaba','Barangay I (Poblacion)','Barangay II (Poblacion)','Barangay III (Poblacion)','Barangay IV (Poblacion)','Barangay V (Poblacion)','Batas','Biga I','Biga II','Biluso','Bucal','Buho','Bulihan','Cabangaan','Carmen','Hoyo','Hukay','Iba','Inchican','Ipil I','Ipil II','Kalubkob','Kaong','Lalaan I','Lalaan II','Litlit','Lucsuhin','Lumil','Maguyam','Malabag','Mataas na Burol','Munting Ilog','Narra I','Narra II','Narra III','Paligawan','Pasong Langka','Pooc I','Pooc II','Pulong Bunga','Pulong Saging','Puting Kahoy','Sabutan','San Miguel I','San Miguel II','San Vicente I','San Vicente II','Santol','Tartaria','Tibig','Ulat','Yakal']
        },
        {
          name: 'Tagaytay City', zipCode: '4120',
          barangays: ['Asisan','Bagong Tubig','Calabuso','Dapdap East','Dapdap West','Francisco','Guinhawa North','Guinhawa South','Iruhin Central','Iruhin East','Iruhin South','Iruhin West','Kaybagal Central','Kaybagal North','Kaybagal South','Maitim 2nd Central','Maitim 2nd East','Maitim 2nd West','Mendez Crossing East','Mendez Crossing West','Neogan','Patutong Malaki North','Patutong Malaki South','Sambong','San Jose','Silang Crossing East','Silang Crossing West','Sungay East','Sungay West','Tolentino East','Tolentino West','Zambal']
        },
        {
          name: 'Tanza', zipCode: '4108',
          barangays: ['Amaya I','Amaya II','Amaya III','Amaya IV','Amaya V','Amaya VI','Amaya VII','Bagtas','Biga','Biwas','Bucal','Bunga','Calibuyo','Capipisa','Daang Amaya I','Daang Amaya II','Daang Amaya III','Halayhay','Julugan I','Julugan II','Julugan III','Julugan IV','Julugan V','Julugan VI','Julugan VII','Julugan VIII','Lambingan','Mulawin','Paradahan I','Paradahan II','Poblacion I','Poblacion II','Poblacion III','Poblacion IV','Punta I','Punta II','Sahud Ulan','Sanja Mayor','Santol','Tanauan','Tres Cruses']
        },
        {
          name: 'Ternate', zipCode: '4111',
          barangays: ['Bucana','Dunggoy','Hondagua','Poblacion I (Barangay I)','Poblacion II (Barangay II)','Poblacion III (Barangay III)','San Jose','San Juan I','San Juan II','Sapang I','Sapang II']
        },
        {
          name: 'Trece Martires City', zipCode: '4109',
          barangays: ['Aguado','Cabezas','Cabuco','Conchu','De Ocampo','Hugo Perez','Inocencio','Lallana','Lapidario','Luciano','Osorio','Perez','San Agustin']
        }
      ]
    };
  },

  computed: {
    availableBarangays() {
      if (!this.form.city) return [];
      const selectedCity = this.caviteCities.find(city => city.name === this.form.city);
      return selectedCity ? selectedCity.barangays : [];
    }
  },

  methods: {
    toggleDropdown() {
      this.showDropdown = !this.showDropdown;
    },
    handleClickOutside(event) {
      const dropdownRef = this.$refs.dropdownRef;
      if (dropdownRef && !dropdownRef.contains(event.target)) {
        this.showDropdown = false;
      }
    },
    isValidEmailFormat(email) {
      const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
      return emailRegex.test(email);
    },
    getEmailDomain(email) {
      const parts = email.split('@');
      return parts.length === 2 ? parts[1].toLowerCase() : null;
    },
    isValidProvider(domain) {
      return this.validEmailProviders.includes(domain.toLowerCase());
    },
    checkForMisspelling(domain) {
      const lowerDomain = domain.toLowerCase();
      if (this.emailMisspellings[lowerDomain]) return this.emailMisspellings[lowerDomain];
      for (const [misspelled, correct] of Object.entries(this.emailMisspellings)) {
        if (lowerDomain.endsWith(misspelled)) {
          const baseDomain = lowerDomain.slice(0, -misspelled.length);
          return baseDomain + correct;
        }
      }
      const commonProviders = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'icloud.com'];
      for (const provider of commonProviders) {
        if (this.levenshteinDistance(lowerDomain, provider) <= 2) return provider;
      }
      return null;
    },
    levenshteinDistance(str1, str2) {
      const m = str1.length;
      const n = str2.length;
      const dp = Array(m + 1).fill(null).map(() => Array(n + 1).fill(0));
      for (let i = 0; i <= m; i++) dp[i][0] = i;
      for (let j = 0; j <= n; j++) dp[0][j] = j;
      for (let i = 1; i <= m; i++) {
        for (let j = 1; j <= n; j++) {
          if (str1[i - 1] === str2[j - 1]) { dp[i][j] = dp[i - 1][j - 1]; }
          else { dp[i][j] = Math.min(dp[i - 1][j - 1] + 1, dp[i - 1][j] + 1, dp[i][j - 1] + 1); }
        }
      }
      return dp[m][n];
    },
    validateEmail(email) {
      this.emailError = '';
      this.emailSuggestion = '';
      this.emailAvailable = false;
      if (!email) return { valid: false, error: '' };
      if (!this.isValidEmailFormat(email)) return { valid: false, error: 'Please enter a valid email format (name@domain.com)' };
      const domain = this.getEmailDomain(email);
      if (!domain) return { valid: false, error: 'Invalid email domain' };
      const correction = this.checkForMisspelling(domain);
      if (correction && correction !== domain) {
        const username = email.split('@')[0];
        return { valid: false, error: `${domain} appears to be misspelled`, suggestion: `${username}@${correction}` };
      }
      if (!this.isValidProvider(domain)) {
        const tld = domain.split('.').pop();
        const validTLDs = ['com', 'net', 'org', 'edu', 'gov', 'co', 'io', 'ph', 'uk', 'au', 'ca', 'de', 'fr', 'jp', 'in'];
        if (!validTLDs.includes(tld.toLowerCase())) {
          return { valid: false, error: `${domain} is not a recognized email provider. Please use a valid email address.` };
        }
      }
      return { valid: true };
    },
    applyEmailSuggestion() {
      if (this.emailSuggestion) {
        this.form.email = this.emailSuggestion;
        this.emailSuggestion = '';
        this.checkEmailDebounced();
      }
    },
    checkEmailDebounced() {
      this.emailError = '';
      this.emailSuggestion = '';
      this.emailAvailable = false;
      clearTimeout(this.emailDebounceTimer);
      if (!this.form.email) return;
      const validation = this.validateEmail(this.form.email);
      if (!validation.valid) {
        this.emailError = validation.error;
        if (validation.suggestion) this.emailSuggestion = validation.suggestion;
        return;
      }
      this.emailDebounceTimer = setTimeout(() => { this.checkEmailAvailability(); }, 500);
    },
    async checkEmailAvailability() {
      if (!this.form.email) return;
      const validation = this.validateEmail(this.form.email);
      if (!validation.valid) return;
      this.checkingEmail = true;
      try {
        const response = await api.post('/check-email', { email: this.form.email });
        if (response.data.available) { this.emailAvailable = true; this.emailError = ''; }
        else { this.emailAvailable = false; this.emailError = 'This email is already registered'; }
      } catch (error) {
        console.error('Email check error:', error);
      } finally {
        this.checkingEmail = false;
      }
    },
    onCityChange() {
      this.form.barangay = '';
      const selectedCity = this.caviteCities.find(city => city.name === this.form.city);
      if (selectedCity) this.form.zip_code = selectedCity.zipCode;
    },
    onlyNumbers(event) {
      const charCode = event.which ? event.which : event.keyCode;
      if (charCode < 48 || charCode > 57) { event.preventDefault(); return false; }
      return true;
    },
    formatZipCode() {
      this.form.zip_code = this.form.zip_code.replace(/\D/g, '');
      if (this.form.zip_code.length > 4) this.form.zip_code = this.form.zip_code.substring(0, 4);
    },
    handleZipPaste(event) {
      event.preventDefault();
      let pastedText = (event.clipboardData || window.clipboardData).getData('text');
      pastedText = pastedText.replace(/\D/g, '');
      this.form.zip_code = pastedText.substring(0, 4);
    },
    formatOTPCode() {
      this.otpCode = this.otpCode.replace(/\D/g, '');
      if (this.otpCode.length > 6) this.otpCode = this.otpCode.substring(0, 6);
    },
    handleOTPPaste(event) {
      event.preventDefault();
      let pastedText = (event.clipboardData || window.clipboardData).getData('text');
      pastedText = pastedText.replace(/\D/g, '');
      this.otpCode = pastedText.substring(0, 6);
    },
    formatContactNumber(event) {
      let value = this.form.contact_number;
      if (!value.startsWith('+63')) {
        if (value.startsWith('+6')) { value = '+63'; }
        else if (value.startsWith('+')) { value = '+63'; }
        else if (value.startsWith('63')) { value = '+63' + value.substring(2); }
        else if (value.startsWith('0')) { value = '+63' + value.substring(1); }
        else if (!value.startsWith('+')) { value = '+63' + value.replace(/^\+?63?/, ''); }
      }
      const prefix = '+63';
      const rest = value.substring(3).replace(/\D/g, '');
      value = prefix + rest.substring(0, 10);
      this.form.contact_number = value;
      this.validateContactNumber();
    },
    handleContactPaste(event) {
      event.preventDefault();
      let pastedText = (event.clipboardData || window.clipboardData).getData('text');
      pastedText = pastedText.trim();
      if (pastedText.startsWith('+63')) { this.form.contact_number = pastedText.substring(0, 13); }
      else if (pastedText.startsWith('63')) { this.form.contact_number = '+' + pastedText.substring(0, 12); }
      else if (pastedText.startsWith('0')) { this.form.contact_number = '+63' + pastedText.substring(1, 11); }
      else if (pastedText.startsWith('9')) { this.form.contact_number = '+63' + pastedText.substring(0, 10); }
      else {
        const digits = pastedText.replace(/\D/g, '');
        if (digits.startsWith('63')) { this.form.contact_number = '+' + digits.substring(0, 12); }
        else if (digits.startsWith('0')) { this.form.contact_number = '+63' + digits.substring(1, 11); }
        else { this.form.contact_number = '+63' + digits.substring(0, 10); }
      }
      this.validateContactNumber();
    },
    validateContactNumber() {
      const phone = this.form.contact_number;
      this.contactValid = false;
      if (phone.length <= 3) return;
      if (!phone.startsWith('+63')) return;
      if (phone.length !== 13) return;
      const mobileNumber = phone.substring(3);
      if (!mobileNumber.startsWith('9')) return;
      if (!/^\d{10}$/.test(mobileNumber)) return;
      this.contactValid = true;
    },
    async register() {
      const requiredFields = ['first_name', 'last_name', 'center_name', 'email', 'password', 'password_confirmation', 'city', 'barangay', 'zip_code', 'contact_number'];
      for (const field of requiredFields) {
        if (!this.form[field] || (field === 'contact_number' && this.form[field] === '+63')) {
          await Swal.fire({
            title: '<span style="color: #d97706;">Missing Information</span>',
            html: `<span style="color: #6b7280;">${this.formatFieldName(field)} is required.</span>`,
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
            background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
          });
          return;
        }
      }
      const emailValidation = this.validateEmail(this.form.email);
      if (!emailValidation.valid) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Invalid Email</span>',
          text: emailValidation.error,
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }
      if (this.emailError) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Invalid Email</span>',
          text: this.emailError,
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }
      this.validateContactNumber();
      if (!this.contactValid) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Invalid Contact Number</span>',
          html: '<span style="color: #6b7280;">Please enter a valid mobile number.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }
      const passwordRegex = /^(?=.*[A-Z]).{8,}$/;
      if (!passwordRegex.test(this.form.password)) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Invalid Password</span>',
          html: '<span style="color: #6b7280;">Password must be at least <strong>8 characters</strong> long and contain at least one <strong>capital letter</strong>.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }
      if (this.form.password !== this.form.password_confirmation) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Password Mismatch</span>',
          html: '<span style="color: #6b7280;">Passwords do not match. Please try again.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }
      if (!/^\d{4}$/.test(this.form.zip_code)) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Invalid ZIP Code</span>',
          html: '<span style="color: #6b7280;">ZIP Code must be exactly <strong>4 digits</strong>.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }
      if (!this.agree) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Terms Required</span>',
          html: '<span style="color: #6b7280;">You must agree to the <strong>Terms & Conditions</strong>.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }
      this.isLoading = true;
      try {
        const response = await api.post('/register', this.form);
        await Swal.fire({
          title: '<span style="color: #059669;">Registration Successful!</span>',
          html: '<span style="color: #6b7280;">Please check your email for the verification code.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          timer: 1500, timerProgressBar: true, showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });
        this.showOTPModal = true;
        this.startResendCooldown();
      } catch (err) {
        console.error(err.response?.data);
        let errorMessage = 'Registration failed. Please try again.';
        if (err.response?.data?.errors) {
          errorMessage = Object.values(err.response.data.errors).flat().join('\n');
        } else if (err.response?.data?.message) {
          errorMessage = err.response.data.message;
        }
        await Swal.fire({
          title: '<span style="color: #dc2626;">Registration Failed</span>',
          text: errorMessage,
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.isLoading = false;
      }
    },
    async verifyOTP() {
      if (!this.otpCode || this.otpCode.length !== 6) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Invalid OTP</span>',
          html: '<span style="color: #6b7280;">Please enter a valid <strong>6-digit</strong> OTP code.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }
      this.isVerifying = true;
      try {
        const response = await api.post('/verify-otp', { email: this.form.email, otp_code: this.otpCode });
        localStorage.setItem('token', response.data.token);
        await Swal.fire({
          title: '<span style="color: #059669;">Email Verified!</span>',
          html: '<span style="color: #6b7280;">Your account has been successfully verified.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          timer: 1500, timerProgressBar: true, showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });
        this.showOTPModal = false;
        this.$router.push('/dashboard/requirements');
      } catch (err) {
        const errorMessage = err.response?.data?.message || 'Invalid OTP code. Please try again.';
        await Swal.fire({
          title: '<span style="color: #dc2626;">Verification Failed</span>',
          text: errorMessage,
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.isVerifying = false;
      }
    },
    async resendOTP() {
      this.isResending = true;
      try {
        await api.post('/resend-otp', { email: this.form.email });
        await Swal.fire({
          title: '<span style="color: #059669;">OTP Resent!</span>',
          html: '<span style="color: #6b7280;">A new OTP code has been sent to your email.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          timer: 1500, timerProgressBar: true, showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });
        this.startResendCooldown();
      } catch (err) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Resend Failed</span>',
          html: '<span style="color: #6b7280;">Failed to resend OTP. Please try again.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff', color: '#111827', confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.isResending = false;
      }
    },
    startResendCooldown() {
      this.resendCooldown = 60;
      if (this.resendTimer) clearInterval(this.resendTimer);
      this.resendTimer = setInterval(() => {
        this.resendCooldown--;
        if (this.resendCooldown <= 0) clearInterval(this.resendTimer);
      }, 1000);
    },
    closeOTPModal() {
      this.showOTPModal = false;
      this.otpCode = '';
    },
    formatFieldName(field) {
      return field.replace(/_/g, ' ').replace(/\b\w/g, (l) => l.toUpperCase());
    },
  },

  mounted() {
    document.addEventListener('click', this.handleClickOutside);
  },

  beforeUnmount() {
    document.removeEventListener('click', this.handleClickOutside);
    clearTimeout(this.emailDebounceTimer);
    clearInterval(this.resendTimer);
  },
};
</script>

<style scoped>
@keyframes fade-in-up {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up {
  animation: fade-in-up 1s cubic-bezier(0.16, 1, 0.3, 1) both;
}
a, button {
  transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
}
@keyframes spin { to { transform: rotate(360deg); } }
.animate-spin { animation: spin 1s linear infinite; }
@keyframes ping { 75%, 100% { transform: scale(2); opacity: 0; } }
.animate-ping { animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite; }
::-webkit-scrollbar { width: 8px; }
::-webkit-scrollbar-track { background: #fafafa; }
::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: #d1d5db; }
select option { padding: 8px 12px; }
input:focus-visible, select:focus-visible, button:focus-visible { outline: none; }
input[type='checkbox'] { accent-color: #dc2626; }
</style>