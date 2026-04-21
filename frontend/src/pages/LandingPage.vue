<template>
  <div class="relative min-h-screen bg-white text-gray-900 overflow-x-hidden">
    <!-- BACKGROUND -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-b from-white via-gray-50/50 to-white"></div>
      <div class="absolute -top-60 left-1/3 h-[600px] w-[800px] rounded-full bg-red-500/[0.03] blur-[200px]"></div>
      <div class="absolute bottom-0 right-1/4 h-[500px] w-[600px] rounded-full bg-red-400/[0.02] blur-[180px]"></div>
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

          <!-- Desktop nav -->
          <nav class="hidden items-center gap-1 md:flex">
            <a
              v-for="link in navLinks"
              :key="link.href"
              :href="link.href"
              class="relative rounded-lg px-4 py-2 text-sm font-semibold text-gray-500 transition-all hover:text-red-600"
            >
              <span class="relative z-10">{{ link.label }}</span>
              <div class="absolute inset-0 rounded-lg bg-red-50 opacity-0 transition-opacity hover:opacity-100"></div>
            </a>
          </nav>

          <!-- Actions -->
          <div class="flex items-center gap-2 sm:gap-2.5">
            <!-- Sign In: icon-only on mobile, full on sm+ -->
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

      <!-- ══════════════ HERO ══════════════ -->
      <section class="relative flex min-h-[100svh] items-center overflow-hidden">
        <div class="absolute inset-0">
          <img
            :src="images.hero"
            alt="Combat sports training"
            class="h-full w-full object-cover object-center scale-105"
            loading="eager"
          />
          <div class="absolute inset-0 bg-gradient-to-r from-white via-white/[0.92] to-white/30 lg:via-white/[0.85] lg:to-white/20"></div>
          <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-white/60"></div>
          <div class="absolute inset-0 bg-gradient-to-br from-transparent via-transparent to-red-600/[0.05]"></div>
        </div>

        <div class="relative z-10 mx-auto w-full max-w-7xl px-4 py-20 sm:py-24 sm:px-6 lg:py-32">
          <div class="max-w-2xl animate-fade-in-up">
            <div class="inline-flex items-center gap-2.5 rounded-full border border-red-200 bg-white/80 px-4 sm:px-5 py-2 text-xs sm:text-sm font-semibold text-red-600 shadow-sm backdrop-blur-sm">
              <span class="relative flex h-2 w-2">
                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-500 opacity-75"></span>
                <span class="relative inline-flex h-2 w-2 rounded-full bg-red-500"></span>
              </span>
              Combat Sports Platform — Cavite
            </div>

            <h1 class="mt-6 sm:mt-8 text-4xl font-black leading-[0.92] tracking-tighter text-gray-900 sm:text-5xl lg:text-7xl xl:text-8xl">
              <span class="block">ELEVATE</span>
              <span class="block">YOUR <span class="text-red-600">COMBAT</span></span>
              <span class="block text-gray-400">TRAINING CENTER</span>
            </h1>

            <p class="mt-4 sm:mt-6 max-w-lg text-base sm:text-lg leading-relaxed text-gray-600 lg:text-xl">
              Track members, organize schedules, record attendance — one platform for every combat sports training center.
            </p>

            <div class="mt-8 sm:mt-10 flex flex-col gap-3 sm:flex-row">
              <button
                class="group relative inline-flex items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-7 sm:px-8 py-3.5 sm:py-4 text-sm sm:text-base font-bold uppercase tracking-wider text-white shadow-xl shadow-red-600/25 transition-all hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]"
                @click="openRegistrationModal"
              >
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
                <span class="relative">Get Started</span>
                <svg class="relative h-4 w-4 sm:h-5 sm:w-5 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5-5 5M6 12h12" />
                </svg>
              </button>

              <router-link
                to="/login"
                class="inline-flex items-center justify-center rounded-xl border-2 border-gray-900 bg-white/80 px-7 sm:px-8 py-3.5 sm:py-4 text-sm sm:text-base font-bold uppercase tracking-wider text-gray-900 backdrop-blur-sm transition-all hover:bg-gray-900 hover:text-white hover:scale-[1.03] active:scale-[0.97]"
              >
                Login
              </router-link>
            </div>

            <!-- stat mini cards -->
            <div class="mt-10 sm:mt-12 flex flex-wrap gap-2 sm:gap-3">
              <div
                v-for="mini in miniStats"
                :key="mini.label"
                class="rounded-xl border border-gray-200/80 bg-white/70 px-4 sm:px-5 py-2.5 sm:py-3 shadow-sm backdrop-blur-sm transition-all hover:border-red-200 hover:shadow-lg hover:-translate-y-0.5"
              >
                <div class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">{{ mini.label }}</div>
                <div class="mt-0.5 text-lg sm:text-xl font-black text-gray-900">{{ mini.value }}</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ══════════════ MARQUEE TICKER ══════════════ -->
      <div class="relative overflow-hidden border-y border-red-200 bg-gradient-to-r from-red-600 via-red-500 to-red-600 py-3 sm:py-4">
        <div class="marquee-track flex">
          <div class="marquee-content flex shrink-0 items-center gap-6 sm:gap-8 pr-6 sm:pr-8">
            <template v-for="(item, i) in marqueeItems" :key="'a-' + i">
              <span class="whitespace-nowrap text-xs sm:text-sm font-black uppercase tracking-[0.2em] text-white">{{ item }}</span>
              <span class="text-white/40">◆</span>
            </template>
          </div>
          <div class="marquee-content flex shrink-0 items-center gap-6 sm:gap-8 pr-6 sm:pr-8" aria-hidden="true">
            <template v-for="(item, i) in marqueeItems" :key="'b-' + i">
              <span class="whitespace-nowrap text-xs sm:text-sm font-black uppercase tracking-[0.2em] text-white">{{ item }}</span>
              <span class="text-white/40">◆</span>
            </template>
          </div>
        </div>
      </div>

      <!-- ══════════════ FEATURES ══════════════ -->
      <section id="features" class="py-16 sm:py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="reveal-on-scroll max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.3em] text-red-600">
              <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
              Platform Features
            </span>
            <h2 class="mt-5 sm:mt-6 text-3xl sm:text-4xl font-black uppercase tracking-tight text-gray-900 lg:text-6xl">
              Built for <span class="text-red-600">fighters</span>,<br/>designed for <span class="text-red-600">managers</span>.
            </h2>
            <p class="mt-3 sm:mt-4 text-base sm:text-lg text-gray-500 lg:text-xl">Everything your training center needs. Nothing it doesn't.</p>
          </div>

          <!-- Bento Grid -->
          <div class="reveal-on-scroll mt-10 sm:mt-14 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <!-- Featured card -->
            <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-gradient-to-br from-red-600 to-red-700 p-6 sm:p-8 text-white shadow-xl shadow-red-600/15 transition-all duration-500 hover:shadow-2xl hover:shadow-red-600/30 hover:-translate-y-1 lg:col-span-2 lg:row-span-2 lg:p-12">
              <div class="pointer-events-none absolute inset-0 opacity-[0.06]" style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 20px 20px;"></div>
              <div class="pointer-events-none absolute -right-20 -bottom-20 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>

              <div class="relative">
                <div class="grid h-12 w-12 sm:h-14 sm:w-14 place-items-center rounded-2xl bg-white/20 ring-1 ring-white/30 backdrop-blur-sm transition-transform duration-300 group-hover:scale-110">
                  <svg class="h-6 w-6 sm:h-7 sm:w-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 21v-1a7 7 0 00-7-7H8a7 7 0 00-7 7v1" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11a4 4 0 100-8 4 4 0 000 8z" />
                  </svg>
                </div>
                <h3 class="mt-5 sm:mt-6 text-xl sm:text-2xl font-black uppercase tracking-tight lg:text-3xl">Member Records</h3>
                <p class="mt-2 sm:mt-3 max-w-md text-sm sm:text-base leading-relaxed text-white/70 lg:text-lg">Profiles, status, and organized lists so you always know who's active, who's expired, and who's coming back.</p>

                <div class="mt-6 sm:mt-8 flex flex-wrap gap-3">
                  <div class="rounded-xl bg-white/10 px-3 sm:px-4 py-2 sm:py-3 ring-1 ring-white/10 backdrop-blur-sm">
                    <div class="text-xl sm:text-2xl font-black">{{ memberRecordsMini.active }}</div>
                    <div class="text-xs font-bold uppercase tracking-wider text-white/50">Active</div>
                  </div>
                  <div class="rounded-xl bg-white/10 px-3 sm:px-4 py-2 sm:py-3 ring-1 ring-white/10 backdrop-blur-sm">
                    <div class="text-xl sm:text-2xl font-black">{{ memberRecordsMini.newThisMonth }}</div>
                    <div class="text-xs font-bold uppercase tracking-wider text-white/50">New</div>
                  </div>
                  <div class="rounded-xl bg-white/10 px-3 sm:px-4 py-2 sm:py-3 ring-1 ring-white/10 backdrop-blur-sm">
                    <div class="text-xl sm:text-2xl font-black">{{ memberRecordsMini.retention }}%</div>
                    <div class="text-xs font-bold uppercase tracking-wider text-white/50">Retention</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Standard feature cards -->
            <div
              v-for="feature in featuresFiltered"
              :key="feature.title"
              class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1"
            >
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="relative">
                <div class="grid h-11 w-11 sm:h-12 sm:w-12 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 transition-all duration-300 group-hover:bg-red-100 group-hover:ring-red-200 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-red-200/50">
                  <svg class="h-4 w-4 sm:h-5 sm:w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="feature.iconPath" />
                    <path v-if="feature.iconPath2" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="feature.iconPath2" />
                  </svg>
                </div>
                <h3 class="mt-4 sm:mt-5 text-sm sm:text-base font-bold text-gray-900">{{ feature.title }}</h3>
                <p class="mt-2 text-xs sm:text-sm leading-relaxed text-gray-500">{{ feature.desc }}</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ══════════════ STATS ══════════════ -->
      <section ref="statsSection" class="relative overflow-hidden py-16 sm:py-20 lg:py-28">
        <div class="absolute inset-0">
          <img :src="images.stats" alt="" class="h-full w-full object-cover" loading="lazy" />
          <div class="absolute inset-0 bg-gradient-to-r from-red-700/95 via-red-600/90 to-red-700/95"></div>
          <div class="absolute inset-0 opacity-[0.04]" style="background-image: radial-gradient(circle, white 0.5px, transparent 0.5px); background-size: 24px 24px;"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <div class="text-center">
            <h2 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-white lg:text-5xl">Trusted by Training Centers</h2>
            <p class="mt-2 sm:mt-3 text-base sm:text-lg text-white/60">Numbers that speak for themselves.</p>
          </div>

          <div class="mt-10 sm:mt-14 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4 lg:gap-8">
            <div v-for="stat in stats" :key="stat.label" class="group text-center">
              <div class="text-4xl sm:text-5xl font-black tabular-nums text-white transition-transform duration-300 group-hover:scale-110 lg:text-6xl">
                {{ stat.current }}<span class="text-white/60 text-2xl sm:text-3xl lg:text-4xl">{{ stat.suffix }}</span>
              </div>
              <div class="mt-2 text-xs sm:text-sm font-bold uppercase tracking-[0.2em] text-white/50">{{ stat.label }}</div>
              <div class="mx-auto mt-3 h-0.5 w-8 sm:w-12 bg-white/20 rounded-full"></div>
            </div>
          </div>
        </div>
      </section>

      <!-- ══════════════ DISCIPLINES ══════════════ -->
      <section id="disciplines" class="py-16 sm:py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="reveal-on-scroll grid items-center gap-10 sm:gap-16 lg:grid-cols-2">
            <div>
              <span class="inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.3em] text-red-600">
                🥊 Disciplines
              </span>
              <h2 class="mt-5 sm:mt-6 text-3xl sm:text-4xl font-black uppercase tracking-tight text-gray-900 sm:text-5xl">Every Combat Sport. <span class="text-red-600">One Platform.</span></h2>
              <p class="mt-3 sm:mt-4 text-base sm:text-lg text-gray-500">Boxing gyms, MMA schools, martial arts academies—CombatPro adapts to your schedule and disciplines.</p>

              <div class="mt-6 sm:mt-8 space-y-3 sm:space-y-4">
                <div v-for="check in disciplineChecks" :key="check" class="flex items-center gap-3 text-gray-600">
                  <div class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-red-100 ring-1 ring-red-200">
                    <svg class="h-4 w-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                  </div>
                  <span class="text-sm font-medium">{{ check }}</span>
                </div>
              </div>
            </div>

            <!-- discipline cards -->
            <div class="grid grid-cols-3 gap-2 sm:gap-3">
              <div
                v-for="sport in disciplines"
                :key="sport.name"
                class="group perspective-card rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 text-center shadow-sm transition-all duration-500 hover:border-red-300 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-2 hover:rotate-1"
              >
                <div class="text-3xl sm:text-4xl transition-all duration-500 group-hover:scale-125 group-hover:drop-shadow-[0_4px_12px_rgba(220,38,38,0.25)]">{{ sport.emoji }}</div>
                <div class="mt-2 sm:mt-3 text-[9px] sm:text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 transition-colors group-hover:text-red-600">{{ sport.name }}</div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ══════════════ WORKFLOW ══════════════ -->
      <section id="workflow" class="relative overflow-hidden bg-gray-50 py-16 sm:py-24 lg:py-32">
        <div class="pointer-events-none absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-red-500/20 to-transparent"></div>

        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="reveal-on-scroll grid gap-10 sm:gap-16 lg:grid-cols-2 lg:items-center">
            <!-- left -->
            <div>
              <span class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.3em] text-gray-500 shadow-sm">
                ⚙️ How It Works
              </span>
              <h2 class="mt-5 sm:mt-6 text-3xl sm:text-4xl font-black uppercase tracking-tight text-gray-900 sm:text-5xl">Three Steps. <span class="text-red-600">Zero Hassle.</span></h2>
              <p class="mt-3 sm:mt-4 text-base sm:text-lg text-gray-500">No complicated onboarding—just what you need to run day-to-day.</p>

              <ol class="relative mt-10 sm:mt-12 space-y-6">
                <div class="absolute left-[22px] top-8 bottom-8 w-px bg-gradient-to-b from-red-300 via-gray-200 to-gray-200"></div>
                <li v-for="step in steps" :key="step.num" class="group relative flex gap-4 sm:gap-5">
                  <div
                    class="relative z-10 grid h-11 w-11 shrink-0 place-items-center rounded-xl font-mono text-sm font-black shadow-lg transition-all duration-300 group-hover:scale-110"
                    :class="step.style"
                  >
                    {{ step.num }}
                  </div>
                  <div class="flex-1 rounded-2xl border border-gray-200 bg-white p-4 sm:p-5 shadow-sm transition-all duration-300 group-hover:border-red-200 group-hover:shadow-lg group-hover:-translate-y-0.5">
                    <div class="font-bold text-gray-900 text-sm sm:text-base">{{ step.title }}</div>
                    <div class="mt-1 text-xs sm:text-sm text-gray-500">{{ step.desc }}</div>
                  </div>
                </li>
              </ol>
            </div>

            <!-- right — Training Analytics Dashboard -->
            <div class="reveal-on-scroll rounded-2xl border border-gray-200 bg-white p-5 sm:p-6 shadow-xl shadow-gray-200/50 lg:p-8">
              <div class="flex items-center justify-between">
                <div>
                  <div class="text-sm font-black uppercase tracking-wider text-gray-900">Training Analytics</div>
                  <div class="text-xs sm:text-sm text-gray-400">Weekly traffic overview</div>
                </div>
                <span class="flex items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-red-600">
                  <span class="h-1.5 w-1.5 rounded-full bg-red-500 animate-pulse"></span>
                  Live
                </span>
              </div>

              <div class="mt-6 sm:mt-8 space-y-2 sm:space-y-3">
                <div v-for="row in week" :key="row.day" class="group flex items-center gap-2 sm:gap-3">
                  <div class="w-8 sm:w-10 font-mono text-xs font-bold text-gray-400">{{ row.day }}</div>
                  <div class="relative h-3 sm:h-4 flex-1 overflow-hidden rounded-lg bg-gray-100">
                    <div
                      class="absolute left-0 top-0 h-full rounded-lg bg-gradient-to-r from-red-600 to-red-400 transition-all duration-1000 shadow-[2px_0_8px_rgba(220,38,38,0.3)]"
                      :style="{ width: row.value + '%' }"
                    ></div>
                  </div>
                  <div class="w-8 sm:w-10 text-right font-mono text-xs font-bold text-gray-500">{{ row.value }}%</div>
                </div>
              </div>

              <div class="mt-6 sm:mt-8 rounded-xl border border-red-100 bg-gradient-to-r from-red-50 to-white p-4 sm:p-5">
                <div class="flex items-start gap-3">
                  <div class="grid h-7 w-7 sm:h-8 sm:w-8 shrink-0 place-items-center rounded-lg bg-red-100">
                    <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                  </div>
                  <div>
                    <div class="text-sm font-bold text-red-700">Smart Insight</div>
                    <div class="mt-1 text-xs sm:text-sm leading-relaxed text-gray-600">Add another fundamentals class on your busiest days to reduce crowding and improve experience.</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ══════════════ FAQ ══════════════ -->
      <section id="faq" class="py-16 sm:py-24 lg:py-32">
        <div class="mx-auto max-w-7xl px-4 sm:px-6">
          <div class="reveal-on-scroll grid gap-10 sm:gap-16 lg:grid-cols-[1fr_1.5fr]">
            <!-- left -->
            <div class="lg:sticky lg:top-28 lg:self-start">
              <span class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.3em] text-gray-500 shadow-sm">
                ❓ FAQ
              </span>
              <h2 class="mt-5 sm:mt-6 text-3xl sm:text-4xl font-black uppercase tracking-tight text-gray-900 sm:text-5xl">Got <span class="text-red-600">Questions?</span></h2>
              <p class="mt-3 sm:mt-4 text-base sm:text-lg text-gray-500">Quick answers for gym owners, staff, and members.</p>

              <div class="mt-6 sm:mt-8 hidden lg:block">
                <p class="text-sm text-gray-400">Can't find what you need?</p>
                <router-link to="/contact" class="mt-2 inline-flex items-center gap-2 text-sm font-bold text-red-600 transition-colors hover:text-red-700">
                  Contact us
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                  </svg>
                </router-link>
              </div>
            </div>

            <!-- right — accordion -->
            <div class="space-y-3">
              <button
                v-for="(item, idx) in faqs"
                :key="item.q"
                class="w-full rounded-2xl border bg-white p-5 sm:p-6 text-left shadow-sm transition-all duration-300 hover:shadow-lg"
                :class="openFaq === idx ? 'border-red-200 shadow-lg shadow-red-100/30 ring-1 ring-red-100' : 'border-gray-200 hover:border-red-100'"
                @click="toggleFaq(idx)"
                :aria-expanded="openFaq === idx"
              >
                <div class="flex items-start justify-between gap-4">
                  <div class="flex-1">
                    <div class="font-bold text-gray-900 text-sm sm:text-base">{{ item.q }}</div>
                    <Transition
                      enter-active-class="transition duration-200 ease-out"
                      enter-from-class="opacity-0 -translate-y-1 max-h-0"
                      enter-to-class="opacity-100 translate-y-0 max-h-40"
                      leave-active-class="transition duration-150 ease-in"
                      leave-from-class="opacity-100 translate-y-0 max-h-40"
                      leave-to-class="opacity-0 -translate-y-1 max-h-0"
                    >
                      <div v-if="openFaq === idx" class="mt-2 sm:mt-3 text-xs sm:text-sm leading-relaxed text-gray-500">
                        {{ item.a }}
                      </div>
                    </Transition>
                  </div>
                  <div
                    class="grid h-7 w-7 sm:h-8 sm:w-8 shrink-0 place-items-center rounded-xl transition-all duration-200"
                    :class="openFaq === idx ? 'bg-red-100 rotate-0' : 'bg-gray-100'"
                  >
                    <svg
                      class="h-4 w-4 transition-all duration-300"
                      :class="openFaq === idx ? 'rotate-180 text-red-600' : 'text-gray-400'"
                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    >
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9l6 6 6-6" />
                    </svg>
                  </div>
                </div>
              </button>

              <!-- Mobile contact link -->
              <div class="lg:hidden pt-2 text-center">
                <p class="text-sm text-gray-400">Can't find what you need?</p>
                <router-link to="/contact" class="mt-1 inline-flex items-center gap-2 text-sm font-bold text-red-600 transition-colors hover:text-red-700">
                  Contact us
                  <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                  </svg>
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ══════════════ CTA ══════════════ -->
      <section class="relative overflow-hidden py-16 sm:py-24 lg:py-32">
        <div class="absolute inset-0">
          <img :src="images.cta" alt="" class="h-full w-full object-cover" loading="lazy" />
          <div class="absolute inset-0 bg-white/[0.88] backdrop-blur-sm"></div>
          <div class="absolute inset-0 bg-gradient-to-br from-red-50/50 via-transparent to-transparent"></div>
        </div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
          <div class="reveal-on-scroll relative overflow-hidden rounded-3xl border border-red-200 bg-white/80 p-6 sm:p-8 shadow-2xl shadow-red-200/30 backdrop-blur-xl sm:p-12 lg:p-16">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>
            <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full border border-red-100 opacity-40"></div>
            <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full border border-red-200 opacity-30"></div>

            <div class="relative text-center">
              <span class="inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-4 sm:px-5 py-2 text-[10px] font-black uppercase tracking-[0.3em] text-red-600">
                🔥 Join the Elite
              </span>
              <h3 class="mt-5 sm:mt-6 text-2xl sm:text-3xl font-black uppercase tracking-tight text-gray-900 lg:text-5xl">
                Ready to Modernize<br/><span class="text-red-600">Your Gym?</span>
              </h3>
              <p class="mx-auto mt-3 sm:mt-4 max-w-2xl text-base sm:text-lg text-gray-500">
                Start with CombatPro and keep your training center organized—members, schedules, and attendance in one place.
              </p>

              <div class="mt-8 sm:mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row">
                <button
                  class="group relative w-full sm:w-auto overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-8 sm:px-10 py-3.5 sm:py-4 text-sm sm:text-base font-bold uppercase tracking-wider text-white shadow-xl shadow-red-600/25 transition-all hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]"
                  @click="openRegistrationModal"
                >
                  <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
                  <span class="relative">Get Started</span>
                </button>
                <router-link
                  to="/contact"
                  class="w-full sm:w-auto rounded-xl border-2 border-gray-300 bg-white px-8 sm:px-10 py-3.5 sm:py-4 text-sm sm:text-base font-bold uppercase tracking-wider text-gray-700 transition-all hover:border-gray-900 hover:bg-gray-900 hover:text-white hover:scale-[1.03]"
                >
                  Contact Us
                </router-link>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ══════════════ FOOTER ══════════════ -->
      <footer class="border-t border-gray-200 bg-gray-50">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:py-20">
          <div class="grid gap-10 sm:gap-12 md:grid-cols-4">
            <!-- brand -->
            <div class="md:col-span-2">
              <div class="flex items-center gap-2.5">
                <div class="grid h-9 w-9 sm:h-10 sm:w-10 place-items-center rounded-xl bg-gradient-to-br from-red-600 to-red-700 shadow-lg shadow-red-600/20">
                  <svg class="h-4 w-4 sm:h-5 sm:w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 12h10M10 9l-3 3 3 3M14 9l3 3-3 3" />
                  </svg>
                </div>
                <div>
                  <div class="text-base sm:text-lg font-black uppercase tracking-tight text-gray-900">CombatPro</div>
                  <div class="text-[8px] sm:text-[9px] font-bold uppercase tracking-[0.3em] text-red-500">Combat Sports Platform</div>
                </div>
              </div>
              <p class="mt-4 max-w-sm text-sm leading-relaxed text-gray-400">
                A comprehensive management platform for combat sports training centers in Cavite. Streamline member management, track attendance, handle payments, and organize your operations—all in one place.
              </p>

              <!-- newsletter -->
              <div class="mt-5 sm:mt-6">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Stay updated</p>
                <div class="mt-2 flex gap-2">
                  <input
                    v-model="newsletterEmail"
                    type="email"
                    placeholder="your@email.com"
                    :disabled="newsletterLoading"
                    @keyup.enter="subscribeNewsletter"
                    class="flex-1 min-w-0 rounded-xl border border-gray-200 bg-white px-3 sm:px-4 py-2.5 sm:py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition focus:border-red-400 focus:ring-4 focus:ring-red-100 disabled:opacity-60"
                  />
                  <button
                    :disabled="newsletterLoading || !newsletterEmail.trim()"
                    @click="subscribeNewsletter"
                    class="flex-shrink-0 rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-4 sm:px-5 py-2.5 sm:py-3 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/20 transition-all hover:shadow-red-600/30 hover:scale-[1.02] disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:scale-100"
                  >
                    {{ newsletterLoading ? '...' : 'Subscribe' }}
                  </button>
                </div>
                <p
                  v-if="newsletterMessage"
                  class="mt-2 text-xs font-medium"
                  :class="newsletterError ? 'text-red-500' : 'text-green-600'"
                >
                  {{ newsletterMessage }}
                </p>
              </div>
            </div>

            <!-- Platform links -->
            <div>
              <div class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-900">Platform</div>
              <ul class="mt-4 sm:mt-5 space-y-2 sm:space-y-3 text-sm">
                <li><a href="#features" class="text-gray-400 transition-colors hover:text-red-600">Features</a></li>
                <li><a href="#workflow" class="text-gray-400 transition-colors hover:text-red-600">How It Works</a></li>
                <li><a href="#faq" class="text-gray-400 transition-colors hover:text-red-600">FAQ</a></li>
                <li><a href="#disciplines" class="text-gray-400 transition-colors hover:text-red-600">Disciplines</a></li>
              </ul>
            </div>

            <!-- Account links -->
            <div>
              <div class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-900">Account</div>
              <ul class="mt-4 sm:mt-5 space-y-2 sm:space-y-3 text-sm">
                <li><router-link to="/login" class="text-gray-400 transition-colors hover:text-red-600">Sign In</router-link></li>
                <li><router-link to="/register" class="text-gray-400 transition-colors hover:text-red-600">Register Training Center</router-link></li>
                <li><router-link to="/register/member" class="text-gray-400 transition-colors hover:text-red-600">Register as Member</router-link></li>
              </ul>
            </div>
          </div>

          <!-- bottom bar -->
          <div class="mt-10 sm:mt-14 flex flex-col items-center justify-between gap-4 border-t border-gray-200 pt-6 sm:pt-8 sm:flex-row">
            <div class="text-sm text-gray-400">© {{ year }} CombatPro. All rights reserved.</div>
            <div class="flex items-center gap-3">
              <span class="inline-flex items-center gap-1.5 rounded-full border border-green-200 bg-green-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-green-600">
                <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
                All Systems Operational
              </span>
            </div>
          </div>
        </div>
      </footer>
    </div>

    <!-- ══════════════ REGISTRATION MODAL ══════════════ -->
    <Teleport to="body">
      <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div v-if="showRegistrationModal" class="fixed inset-0 z-[60] grid place-items-end sm:place-items-center p-0 sm:p-4">
          <div class="absolute inset-0 bg-gray-900/30 backdrop-blur-md" @click="showRegistrationModal = false"></div>

          <Transition
            enter-active-class="transition duration-250 ease-out"
            enter-from-class="opacity-0 scale-95 translate-y-4"
            enter-to-class="opacity-100 scale-100 translate-y-0"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100 scale-100 translate-y-0"
            leave-to-class="opacity-0 scale-95 translate-y-4"
          >
            <div
              v-if="showRegistrationModal"
              class="relative w-full sm:max-w-lg overflow-hidden rounded-t-3xl sm:rounded-3xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/20"
            >
              <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>

              <div class="border-b border-gray-100 p-5 sm:p-6">
                <div class="flex items-start justify-between gap-4">
                  <div>
                    <div class="text-lg sm:text-xl font-black uppercase tracking-tight text-gray-900">Get Started</div>
                    <div class="mt-0.5 text-sm text-gray-400">Choose how you want to register</div>
                  </div>
                  <button
                    class="rounded-xl border border-gray-200 bg-gray-50 p-2 text-gray-400 transition-all hover:bg-red-50 hover:border-red-200 hover:text-red-500 hover:rotate-90 flex-shrink-0"
                    @click="showRegistrationModal = false"
                    aria-label="Close"
                  >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
              </div>

              <div class="space-y-3 p-4 sm:p-6">
                <router-link
                  to="/register"
                  class="group flex gap-4 rounded-2xl border border-gray-200 bg-gray-50/50 p-4 sm:p-5 transition-all duration-300 hover:border-red-200 hover:bg-red-50 hover:shadow-lg hover:shadow-red-100/50 hover:-translate-y-0.5"
                  @click="showRegistrationModal = false"
                >
                  <div class="grid h-12 w-12 sm:h-14 sm:w-14 shrink-0 place-items-center rounded-2xl bg-red-100 ring-1 ring-red-200 transition-all group-hover:bg-red-200 group-hover:ring-red-300 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-red-200/50">
                    <svg class="h-6 w-6 sm:h-7 sm:w-7 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M6 21V7a2 2 0 012-2h8a2 2 0 012 2v14" />
                    </svg>
                  </div>
                  <div class="min-w-0 flex-1">
                    <div class="font-bold text-gray-900 text-sm sm:text-base">Training Center</div>
                    <div class="mt-0.5 text-xs sm:text-sm text-gray-500">Register your gym or academy to manage operations.</div>
                  </div>
                  <svg class="ml-auto mt-2 h-5 w-5 text-gray-300 transition-all group-hover:text-red-500 group-hover:translate-x-1 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </router-link>

                <router-link
                  to="/register/member"
                  class="group flex gap-4 rounded-2xl border border-gray-200 bg-gray-50/50 p-4 sm:p-5 transition-all duration-300 hover:border-gray-300 hover:bg-gray-100 hover:shadow-lg hover:-translate-y-0.5"
                  @click="showRegistrationModal = false"
                >
                  <div class="grid h-12 w-12 sm:h-14 sm:w-14 shrink-0 place-items-center rounded-2xl bg-gray-100 ring-1 ring-gray-200 transition-all group-hover:bg-gray-200 group-hover:ring-gray-300 group-hover:scale-110">
                    <svg class="h-6 w-6 sm:h-7 sm:w-7 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 21v-1a7 7 0 00-7-7H8a7 7 0 00-7 7v1M12 11a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                  </div>
                  <div class="min-w-0 flex-1">
                    <div class="font-bold text-gray-900 text-sm sm:text-base">Member</div>
                    <div class="mt-0.5 text-xs sm:text-sm text-gray-500">Join as a member and connect with your gym.</div>
                  </div>
                  <svg class="ml-auto mt-2 h-5 w-5 text-gray-300 transition-all group-hover:text-gray-500 group-hover:translate-x-1 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </router-link>
              </div>

              <div class="border-t border-gray-100 bg-gray-50 p-4 sm:p-5 text-center text-sm text-gray-500">
                Already have an account?
                <router-link
                  to="/login"
                  class="font-bold text-red-600 transition-colors hover:text-red-700"
                  @click="showRegistrationModal = false"
                >
                  Sign in here
                </router-link>
              </div>
            </div>
          </Transition>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import axios from 'axios'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
  headers: { Accept: 'application/json' },
})

const year = new Date().getFullYear()
const showDropdown = ref(false)
const showMobileMenu = ref(false)
const showRegistrationModal = ref(false)
const dropdownRef = ref(null)
const openFaq = ref(null)

const features = ref([
  {
    title: 'Member records',
    desc: "Profiles, status, and organized lists so you always know who's active.",
    iconPath: 'M20 21v-1a7 7 0 00-7-7H8a7 7 0 00-7 7v1',
    iconPath2: 'M12 11a4 4 0 100-8 4 4 0 000 8z',
    iconStyle: 'bg-red-50 ring-red-200',
    iconColor: 'text-red-600',
    hoverGradient: 'from-red-50/60 to-transparent',
  },
  {
    title: 'Class scheduling',
    desc: 'Set sessions per discipline, coach assignment, and clean time slots.',
    iconPath: 'M8 7V3m8 4V3M5 11h14M7 21h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v12a2 2 0 002 2z',
    iconStyle: 'bg-gray-100 ring-gray-200',
    iconColor: 'text-gray-600',
    hoverGradient: 'from-gray-50/60 to-transparent',
  },
  {
    title: 'Attendance tracking',
    desc: 'Quick logging for classes and sessions—no more paper lists.',
    iconPath: 'M5 13l4 4L19 7',
    iconStyle: 'bg-red-50 ring-red-200',
    iconColor: 'text-red-600',
    hoverGradient: 'from-red-50/60 to-transparent',
  },
  {
    title: 'Coach management',
    desc: "Know who's teaching what—clean assignment and visibility.",
    iconPath: 'M16 11c1.657 0 3-1.343 3-3S17.657 5 16 5s-3 1.343-3 3 1.343 3 3 3z',
    iconPath2: 'M2 21v-1a7 7 0 017-7h7a7 7 0 017 7v1',
    iconStyle: 'bg-amber-50 ring-amber-200',
    iconColor: 'text-amber-600',
    hoverGradient: 'from-amber-50/60 to-transparent',
  },
  {
    title: 'Role-based access',
    desc: 'Owner vs staff access—keep sensitive data protected.',
    iconPath: 'M12 11a4 4 0 100-8 4 4 0 000 8z',
    iconPath2: 'M4 21v-1a8 8 0 0116 0v1',
    iconStyle: 'bg-blue-50 ring-blue-200',
    iconColor: 'text-blue-500',
    hoverGradient: 'from-blue-50/60 to-transparent',
  },
  {
    title: 'Insights & reports',
    desc: 'Make better decisions using stored data and trends.',
    iconPath: 'M4 19V5m0 14h16M8 15v-3m4 3V9m4 6V7',
    iconStyle: 'bg-red-50 ring-red-200',
    iconColor: 'text-red-600',
    hoverGradient: 'from-red-50/60 to-transparent',
  },
])

const disciplines = ref([
  { emoji: '🥊', name: 'Boxing' },
  { emoji: '🥋', name: 'Muay Thai' },
  { emoji: '🤼', name: 'BJJ' },
  { emoji: '⚔️', name: 'MMA' },
  { emoji: '🥷', name: 'Karate' },
  { emoji: '🤺', name: 'Taekwondo' },
])

const faqs = ref([
  { q: 'Is CombatPro only for one sport?', a: 'No—CombatPro is built for mixed schedules (boxing, Muay Thai, MMA, BJJ, etc.).' },
  { q: 'Can staff access be limited?', a: 'Yes. Use role-based access so only authorized users can see sensitive gym information.' },
  { q: 'Can members register too?', a: 'Yes. Members can register using the Member route and connect with a training center.' },
  { q: 'Is the landing page mobile-friendly?', a: 'Yes—navigation, sections, and CTAs are responsive and optimized for small screens.' },
])

const toggleFaq = (idx) => {
  openFaq.value = openFaq.value === idx ? null : idx
}

const toggleDropdown = () => {
  showDropdown.value = !showDropdown.value
}

const openRegistrationModal = () => {
  showRegistrationModal.value = true
  showDropdown.value = false
  showMobileMenu.value = false
}

const handleClickOutside = (event) => {
  if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
    showDropdown.value = false
  }
}

const handleKeydown = (event) => {
  if (event.key === 'Escape') {
    showDropdown.value = false
    showMobileMenu.value = false
    showRegistrationModal.value = false
  }
}

const images = {
  hero: 'https://images.unsplash.com/photo-1549719386-74dfcbf7dbed?auto=format&fit=crop&w=1920&q=80',
  stats: 'https://images.unsplash.com/photo-1517438322307-e67111335449?auto=format&fit=crop&w=1920&q=80',
  cta: 'https://images.unsplash.com/photo-1552072092-7f9b8d63efcb?auto=format&fit=crop&w=1920&q=80',
}

const navLinks = ref([
  { href: '#features', label: 'Features' },
  { href: '#disciplines', label: 'Disciplines' },
  { href: '#workflow', label: 'Workflow' },
  { href: '#faq', label: 'FAQ' },
])

const miniStats = ref([
  { label: 'Setup', value: 'Instant' },
  { label: 'Access', value: 'Anywhere' },
  { label: 'Data', value: 'Secure' },
])

const featuresFiltered = ref(features.value.slice(1))

const disciplineChecks = ref([
  'Multi-discipline scheduling support',
  'Per-discipline coach assignment',
  'Attendance tracked per class type',
])

const steps = ref([
  { num: '01', title: 'Register your training center', desc: 'Set your gym profile, disciplines, and operating details.', style: 'bg-gradient-to-br from-red-600 to-red-700 text-white shadow-red-600/30' },
  { num: '02', title: 'Add coaches and schedules', desc: 'Assign classes and keep weekly sessions consistent.', style: 'bg-gray-900 text-white shadow-gray-900/20' },
  { num: '03', title: 'Track members and attendance', desc: 'Keep clean records and use insights to improve operations.', style: 'bg-red-50 text-red-700 ring-1 ring-red-200 shadow-red-100/50' },
])

const marqueeItems = ref([
  'BOXING', 'MUAY THAI', 'BRAZILIAN JIU-JITSU', 'MMA',
  'KARATE', 'TAEKWONDO', 'KICKBOXING', 'WRESTLING', 'JUDO', 'KRAV MAGA',
])

const stats = ref([
  { label: 'Active Members', target: 0, current: 0, suffix: '+' },
  { label: 'Training Centers', target: 0, current: 0, suffix: '+' },
  { label: 'Weekly Classes', target: 0, current: 0, suffix: '+' },
  { label: 'Retention Rate', target: 0, current: 0, suffix: '%' },
])

const memberRecordsMini = ref({ active: 0, newThisMonth: 0, retention: 0 })

const week = ref([
  { day: 'Mon', value: 0 },
  { day: 'Tue', value: 0 },
  { day: 'Wed', value: 0 },
  { day: 'Thu', value: 0 },
  { day: 'Fri', value: 0 },
  { day: 'Sat', value: 0 },
  { day: 'Sun', value: 0 },
])

const newsletterEmail = ref('')
const newsletterLoading = ref(false)
const newsletterMessage = ref('')
const newsletterError = ref(false)

const subscribeNewsletter = async () => {
  if (!newsletterEmail.value.trim()) return
  newsletterLoading.value = true
  newsletterMessage.value = ''
  try {
    const res = await api.post('/public/subscribe', { email: newsletterEmail.value.trim() })
    newsletterMessage.value = res.data.message
    newsletterError.value = false
    newsletterEmail.value = ''
  } catch (err) {
    newsletterError.value = true
    newsletterMessage.value = err.response?.data?.message || 'Failed to subscribe. Please try again.'
  } finally {
    newsletterLoading.value = false
  }
}

const statsSection = ref(null)
const countersAnimated = ref(false)
let scrollObserver = null
let statsObserver = null

const animateCounters = () => {
  if (countersAnimated.value) return
  countersAnimated.value = true

  stats.value.forEach((stat) => {
    const duration = 2200
    const frameDuration = 1000 / 60
    const totalFrames = Math.round(duration / frameDuration)
    let frame = 0

    const timer = setInterval(() => {
      frame++
      const progress = frame / totalFrames
      const eased = 1 - Math.pow(1 - progress, 3)
      stat.current = Math.round(eased * stat.target)

      if (frame >= totalFrames) {
        stat.current = stat.target
        clearInterval(timer)
      }
    }, frameDuration)
  })
}

const fetchPublicStats = async () => {
  try {
    const { data } = await api.get('/public/stats')

    stats.value[0].target = data.activeMembers ?? 0
    stats.value[1].target = data.trainingCenters ?? 0
    stats.value[2].target = data.weeklyClasses ?? 0
    stats.value[3].target = data.retentionRate ?? 0

    memberRecordsMini.value = {
      active: data.activeMembers ?? 0,
      newThisMonth: data.newMembersThisMonth ?? 0,
      retention: data.retentionRate ?? 0,
    }

    if (data.weeklyTraffic && data.weeklyTraffic.length === 7) {
      week.value = data.weeklyTraffic.map((row) => ({
        day: row.day,
        value: row.value,
      }))
    }

    if (countersAnimated.value) {
      countersAnimated.value = false
      animateCounters()
    }
  } catch {
    // Silently fall back to zeros
  }
}

onMounted(() => {
  fetchPublicStats()

  document.addEventListener('click', handleClickOutside)
  document.addEventListener('keydown', handleKeydown)

  scrollObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed')
          scrollObserver.unobserve(entry.target)
        }
      })
    },
    { threshold: 0.08, rootMargin: '0px 0px -40px 0px' }
  )

  document.querySelectorAll('.reveal-on-scroll').forEach((el) => {
    scrollObserver.observe(el)
  })

  if (statsSection.value) {
    statsObserver = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            animateCounters()
            statsObserver.unobserve(entry.target)
          }
        })
      },
      { threshold: 0.3 }
    )
    statsObserver.observe(statsSection.value)
  }
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
  document.removeEventListener('keydown', handleKeydown)

  if (scrollObserver) scrollObserver.disconnect()
  if (statsObserver) statsObserver.disconnect()
})
</script>

<style scoped>
@keyframes fade-in-up {
  from { opacity: 0; transform: translateY(40px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up {
  animation: fade-in-up 1s cubic-bezier(0.16, 1, 0.3, 1) both;
}
.reveal-on-scroll {
  opacity: 0;
  transform: translateY(40px);
  transition: opacity 0.9s cubic-bezier(0.16, 1, 0.3, 1), transform 0.9s cubic-bezier(0.16, 1, 0.3, 1);
}
.reveal-on-scroll.revealed {
  opacity: 1;
  transform: translateY(0);
}
.marquee-track {
  animation: marquee 35s linear infinite;
}
.marquee-track:hover {
  animation-play-state: paused;
}
@keyframes marquee {
  from { transform: translateX(0); }
  to { transform: translateX(-50%); }
}
a, button {
  transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
}
::-webkit-scrollbar { width: 8px; }
::-webkit-scrollbar-track { background: #fafafa; }
::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: #d1d5db; }
</style>