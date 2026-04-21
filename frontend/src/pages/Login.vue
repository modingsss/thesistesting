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
            <!-- Sign In: icon-only on mobile, full on sm+ -->
            <router-link
              to="/login"
              class="inline-flex items-center justify-center gap-2 rounded-xl bg-red-50 p-2.5 sm:px-5 sm:py-2.5 text-sm font-bold text-red-600 ring-1 ring-red-100 transition-all duration-300 hover:bg-red-100"
            >
              <svg class="h-4 w-4 text-red-500 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
              </svg>
              <span class="hidden sm:inline">Sign In</span>
            </router-link>

            <!-- Get Started dropdown -->
            <div class="relative" ref="dropdownRef">
              <button
                @click="toggleDropdown"
                class="group relative inline-flex items-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-3 py-2.5 sm:px-5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]"
              >
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
                <span class="relative hidden sm:inline">Get Started</span>
                <svg
                  class="relative h-4 w-4 flex-shrink-0 transition-transform duration-200"
                  :class="{ 'rotate-180': showDropdown }"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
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
                      @click="showDropdown = false"
                      class="group flex gap-3 sm:gap-4 rounded-xl p-3 transition-all duration-300 hover:bg-red-50"
                    >
                      <div class="grid h-10 w-10 sm:h-11 sm:w-11 shrink-0 place-items-center rounded-xl bg-red-100 ring-1 ring-red-200 transition-all duration-300 group-hover:bg-red-200 group-hover:shadow-lg group-hover:shadow-red-200/50 group-hover:scale-110">
                        <svg class="h-4 w-4 sm:h-5 sm:w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M6 21V7a2 2 0 012-2h8a2 2 0 012 2v14" />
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

          <!-- LEFT: PLATFORM MESSAGE -->
          <div class="hidden lg:block sticky top-28 space-y-8 animate-fade-in-up">
            <div>
              <div class="inline-flex items-center gap-2.5 rounded-full border border-red-200 bg-red-50 px-5 py-2 text-[10px] font-black uppercase tracking-[0.3em] text-red-600 shadow-sm">
                <span class="relative flex h-2 w-2">
                  <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-500 opacity-75"></span>
                  <span class="relative inline-flex h-2 w-2 rounded-full bg-red-500"></span>
                </span>
                Welcome Back
              </div>

              <div class="mt-6 flex items-center gap-5">
                <div class="relative flex-shrink-0">
                  <div class="absolute inset-0 rounded-2xl bg-red-500/20 blur-xl"></div>
                  <div class="relative grid h-14 w-14 sm:h-16 sm:w-16 place-items-center rounded-2xl bg-gradient-to-br from-red-600 to-red-700 shadow-xl shadow-red-600/25 ring-1 ring-red-600/20">
                    <svg class="h-7 w-7 sm:h-8 sm:w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 12h10M10 9l-3 3 3 3M14 9l3 3-3 3" />
                    </svg>
                  </div>
                </div>
                <h1 class="text-4xl font-black uppercase leading-[0.95] tracking-tight text-gray-900 xl:text-5xl">
                  Sign in to<br/>
                  <span class="text-red-600">CombatPro</span>
                </h1>
              </div>
            </div>

            <p class="text-lg text-gray-500 leading-relaxed max-w-xl">
              Access your training center dashboard, manage athletes and coaches, and keep your records clean—fast.
            </p>

            <div class="grid gap-3 max-w-xl">
              <div class="group relative flex items-start gap-4 overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg hover:shadow-red-100/50 hover:-translate-y-0.5">
                <div class="pointer-events-none absolute top-0 left-5 right-5 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
                <div class="mt-0.5 grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                  <svg class="h-4 w-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <div>
                  <div class="font-bold text-gray-900">Secure access</div>
                  <div class="text-sm text-gray-500">Protect your gym's data with role-based access.</div>
                </div>
              </div>

              <div class="group relative flex items-start gap-4 overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg hover:shadow-red-100/50 hover:-translate-y-0.5">
                <div class="pointer-events-none absolute top-0 left-5 right-5 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
                <div class="mt-0.5 grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                  <svg class="h-4 w-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <div>
                  <div class="font-bold text-gray-900">Real-time tracking</div>
                  <div class="text-sm text-gray-500">Attendance and progress visibility at a glance.</div>
                </div>
              </div>

              <div class="group relative flex items-start gap-4 overflow-hidden rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-lg hover:shadow-red-100/50 hover:-translate-y-0.5">
                <div class="pointer-events-none absolute top-0 left-5 right-5 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
                <div class="mt-0.5 grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                  <svg class="h-4 w-4 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                  </svg>
                </div>
                <div>
                  <div class="font-bold text-gray-900">Manage athletes &amp; coaches</div>
                  <div class="text-sm text-gray-500">Keep staff and member records organized.</div>
                </div>
              </div>
            </div>

            <div class="pt-4">
              <div class="flex items-center gap-4 text-gray-300">
                <div class="h-px flex-1 bg-gradient-to-r from-gray-200 to-transparent"></div>
                <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Trusted by gyms nationwide</span>
                <div class="h-px flex-1 bg-gradient-to-l from-gray-200 to-transparent"></div>
              </div>
            </div>
          </div>

          <!-- RIGHT: LOGIN FORM -->
          <div class="w-full max-w-md mx-auto">

            <!-- Mobile heading -->
            <div class="lg:hidden text-center mb-8 sm:mb-10">
              <div class="grid h-14 w-14 sm:h-16 sm:w-16 mx-auto place-items-center rounded-2xl bg-gradient-to-br from-red-600 to-red-700 shadow-xl shadow-red-600/25 ring-1 ring-red-600/20 mb-4 sm:mb-5">
                <svg class="h-7 w-7 sm:h-8 sm:w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 12h10M10 9l-3 3 3 3M14 9l3 3-3 3" />
                </svg>
              </div>
              <h1 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-gray-900">Welcome Back</h1>
              <p class="mt-1.5 text-sm text-gray-500">Sign in to your account</p>
            </div>

            <!-- Login Card -->
            <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition-all duration-500 hover:shadow-xl hover:shadow-red-100/50 hover:border-red-200">
              <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

              <div class="p-5 sm:p-8 pt-7 sm:pt-10">
                <h2 class="hidden lg:block text-center text-xl sm:text-2xl font-black uppercase tracking-tight text-gray-900">Sign In</h2>
                <p class="hidden lg:block mt-1.5 text-center text-sm text-gray-500">Enter your credentials to continue</p>

                <form @submit.prevent="login" class="mt-6 sm:mt-8 space-y-4 sm:space-y-5">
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
                        type="email"
                        required
                        placeholder="your.email@example.com"
                        class="w-full rounded-xl border border-gray-200 bg-white pl-11 pr-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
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
                        placeholder="Enter your password"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
                  </div>

                  <!-- Remember + Forgot -->
                  <div class="flex items-center justify-between rounded-xl border border-gray-100 bg-gray-50/50 px-3 sm:px-4 py-3">
                    <div class="flex items-center gap-2.5">
                      <input
                        type="checkbox"
                        v-model="rememberMe"
                        id="remember"
                        class="h-4 w-4 rounded border-gray-300 bg-white text-red-600 focus:ring-2 focus:ring-red-200 focus:ring-offset-0 cursor-pointer flex-shrink-0"
                      />
                      <label for="remember" class="text-sm font-medium text-gray-500 cursor-pointer">Remember me</label>
                    </div>
                    <router-link
                      to="/forgot-password"
                      class="text-sm font-bold text-red-600 hover:text-red-700 transition-colors duration-300"
                    >
                      Forgot Password?
                    </router-link>
                  </div>

                  <!-- Submit -->
                  <button
                    type="submit"
                    :disabled="isLoading"
                    class="group/btn relative w-full mt-3 sm:mt-4 inline-flex items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 py-3.5 sm:py-4 text-sm sm:text-base font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 disabled:hover:shadow-lg focus:outline-none"
                  >
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
                    <span v-if="!isLoading" class="relative flex items-center gap-2">
                      <span>Sign In</span>
                      <svg class="w-4 h-4 sm:w-5 sm:h-5 transition-transform duration-300 group-hover/btn:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                      </svg>
                    </span>
                    <span v-else class="relative flex items-center gap-2">
                      <svg class="animate-spin h-4 w-4 sm:h-5 sm:w-5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      <span>Signing In...</span>
                    </span>
                  </button>
                </form>

                <!-- Divider -->
                <div class="relative my-6 sm:my-8">
                  <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-200"></div>
                  </div>
                  <div class="relative flex justify-center text-sm">
                    <span class="px-4 bg-white text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Don't have an account?</span>
                  </div>
                </div>

                <!-- Register Link -->
                <button
                  @click="showRegistrationModal = true"
                  class="block w-full text-center rounded-xl border-2 border-gray-900 bg-white px-6 py-3 sm:py-3.5 text-sm font-bold uppercase tracking-wider text-gray-900 transition-all duration-300 hover:bg-gray-900 hover:text-white hover:scale-[1.03] active:scale-[0.97]"
                >
                  Create Account
                </button>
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
        <div v-if="showRegistrationModal" class="fixed inset-0 z-50 grid place-items-end sm:place-items-center p-0 sm:p-4">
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
                    @click="showRegistrationModal = false"
                    class="rounded-xl border border-gray-200 bg-gray-50 p-2 text-gray-400 transition-all duration-300 hover:bg-red-50 hover:border-red-200 hover:text-red-500 hover:rotate-90 flex-shrink-0"
                    aria-label="Close"
                  >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                </div>
              </div>

              <div class="space-y-3 p-4 sm:p-6">
                <router-link
                  to="/register"
                  @click="showRegistrationModal = false"
                  class="group flex gap-4 rounded-2xl border border-gray-200 bg-gray-50/50 p-4 sm:p-5 transition-all duration-300 hover:border-red-200 hover:bg-red-50 hover:shadow-lg hover:shadow-red-100/50 hover:-translate-y-0.5"
                >
                  <div class="grid h-12 w-12 sm:h-14 sm:w-14 shrink-0 place-items-center rounded-2xl bg-red-100 ring-1 ring-red-200 transition-all duration-300 group-hover:bg-red-200 group-hover:ring-red-300 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-red-200/50">
                    <svg class="h-6 w-6 sm:h-7 sm:w-7 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M6 21V7a2 2 0 012-2h8a2 2 0 012 2v14" />
                    </svg>
                  </div>
                  <div class="min-w-0 flex-1">
                    <div class="font-bold text-gray-900 text-sm sm:text-base">Training Center</div>
                    <div class="mt-0.5 text-xs sm:text-sm text-gray-500">Register your gym or academy to manage operations.</div>
                  </div>
                  <svg class="ml-auto mt-2 h-5 w-5 text-gray-300 transition-all duration-300 group-hover:text-red-500 group-hover:translate-x-1 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </router-link>

                <router-link
                  to="/register/member"
                  @click="showRegistrationModal = false"
                  class="group flex gap-4 rounded-2xl border border-gray-200 bg-gray-50/50 p-4 sm:p-5 transition-all duration-300 hover:border-gray-300 hover:bg-gray-100 hover:shadow-lg hover:-translate-y-0.5"
                >
                  <div class="grid h-12 w-12 sm:h-14 sm:w-14 shrink-0 place-items-center rounded-2xl bg-gray-100 ring-1 ring-gray-200 transition-all duration-300 group-hover:bg-gray-200 group-hover:ring-gray-300 group-hover:scale-110">
                    <svg class="h-6 w-6 sm:h-7 sm:w-7 text-gray-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 21v-1a7 7 0 00-7-7H8a7 7 0 00-7 7v1M12 11a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                  </div>
                  <div class="min-w-0 flex-1">
                    <div class="font-bold text-gray-900 text-sm sm:text-base">Member</div>
                    <div class="mt-0.5 text-xs sm:text-sm text-gray-500">Join as a member and connect with your gym.</div>
                  </div>
                  <svg class="ml-auto mt-2 h-5 w-5 text-gray-300 transition-all duration-300 group-hover:text-gray-500 group-hover:translate-x-1 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </router-link>
              </div>

              <div class="border-t border-gray-100 bg-gray-50 p-4 sm:p-5 text-center text-sm text-gray-500">
                Already have an account?
                <button @click="showRegistrationModal = false" class="font-bold text-red-600 transition-colors duration-300 hover:text-red-700">
                  Sign in here
                </button>
              </div>
            </div>
          </Transition>
        </div>
      </Transition>
    </Teleport>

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
                      <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

                <form @submit.prevent="verifyOTP" class="space-y-4 sm:space-y-5">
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
                      class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 sm:py-4 text-center text-xl sm:text-2xl font-mono font-bold tracking-[0.4em] text-gray-900 placeholder-gray-300 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
                    />
                  </div>

                  <button
                    type="submit"
                    :disabled="isVerifying || otpCode.length !== 6"
                    class="group/btn relative w-full inline-flex items-center justify-center overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-8 py-3.5 sm:py-4 text-sm sm:text-base font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 focus:outline-none"
                  >
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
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

    <!-- ══════════════ EMAIL NOT VERIFIED MODAL ══════════════ -->
    <Teleport to="body">
      <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div v-if="showUnverifiedModal" class="fixed inset-0 z-[60] grid place-items-end sm:place-items-center p-0 sm:p-4">
          <div class="absolute inset-0 bg-gray-900/30 backdrop-blur-md" @click="showUnverifiedModal = false"></div>

          <Transition
            enter-active-class="transition duration-250 ease-out"
            enter-from-class="opacity-0 scale-95 translate-y-4"
            enter-to-class="opacity-100 scale-100 translate-y-0"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100 scale-100 translate-y-0"
            leave-to-class="opacity-0 scale-95 translate-y-4"
          >
            <div
              v-if="showUnverifiedModal"
              class="relative w-full sm:max-w-md overflow-hidden rounded-t-3xl sm:rounded-3xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/20"
            >
              <div class="h-1.5 bg-gradient-to-r from-amber-500 via-amber-400 to-amber-500"></div>

              <div class="p-6 sm:p-8">
                <div class="text-center mb-6 sm:mb-8">
                  <div class="relative mx-auto mb-4 sm:mb-5">
                    <div class="absolute inset-0 mx-auto h-14 w-14 sm:h-16 sm:w-16 rounded-2xl bg-amber-500/20 blur-xl"></div>
                    <div class="relative grid h-14 w-14 sm:h-16 sm:w-16 mx-auto place-items-center rounded-2xl bg-gradient-to-br from-amber-500 to-amber-600 shadow-xl shadow-amber-500/25 ring-1 ring-amber-600/20">
                      <svg class="w-7 h-7 sm:w-8 sm:h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                      </svg>
                    </div>
                  </div>
                  <h3 class="text-lg sm:text-xl font-black uppercase tracking-tight text-gray-900 mb-1.5">Email Not Verified</h3>
                  <p class="text-sm text-gray-500">Your email address has not been verified yet.</p>
                  <p class="text-sm text-gray-500 mt-1">Would you like us to send a new verification code?</p>
                </div>

                <div class="space-y-3">
                  <button
                    @click="sendVerificationCode"
                    :disabled="isSendingCode"
                    class="group/btn relative w-full inline-flex items-center justify-center overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 py-3.5 sm:py-4 text-sm sm:text-base font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 focus:outline-none"
                  >
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
                    <span v-if="!isSendingCode" class="relative flex items-center gap-2">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                      </svg>
                      <span>Send Verification Code</span>
                    </span>
                    <span v-else class="relative flex items-center gap-2">
                      <svg class="animate-spin h-4 w-4 sm:h-5 sm:w-5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      <span>Sending...</span>
                    </span>
                  </button>

                  <button
                    @click="showUnverifiedModal = false"
                    class="w-full rounded-xl border-2 border-gray-900 bg-white px-6 py-3 sm:py-3.5 text-sm font-bold uppercase tracking-wider text-gray-900 transition-all duration-300 hover:bg-gray-900 hover:text-white hover:scale-[1.03] active:scale-[0.97]"
                  >
                    Cancel
                  </button>
                </div>
              </div>
            </div>
          </Transition>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script>
import api from '../services/api';
import Swal from 'sweetalert2';
import { getDesignatedDashboardPath } from '../utils/roleRouting';

export default {
  data() {
    return {
      form: {
        email: '',
        password: '',
      },
      showPassword: false,
      rememberMe: false,
      isLoading: false,
      showDropdown: false,
      showMobileMenu: false,
      showRegistrationModal: false,
      showOTPModal: false,
      showUnverifiedModal: false,
      otpCode: '',
      resendCooldown: 0,
      resendTimer: null,
      isVerifying: false,
      isResending: false,
      isSendingCode: false,
    };
  },
  methods: {
    routeToDesignatedDashboard(user) {
      this.$router.push(getDesignatedDashboardPath(user));
    },

    toggleDropdown() {
      this.showDropdown = !this.showDropdown;
    },

    handleClickOutside(event) {
      const dropdownRef = this.$refs.dropdownRef;
      if (dropdownRef && !dropdownRef.contains(event.target)) {
        this.showDropdown = false;
      }
    },

    onlyNumbers(event) {
      const charCode = event.which ? event.which : event.keyCode;
      if (charCode < 48 || charCode > 57) {
        event.preventDefault();
        return false;
      }
      return true;
    },

    formatOTPCode() {
      this.otpCode = this.otpCode.replace(/\D/g, '');
      if (this.otpCode.length > 6) {
        this.otpCode = this.otpCode.substring(0, 6);
      }
    },

    handleOTPPaste(event) {
      event.preventDefault();
      let pastedText = (event.clipboardData || window.clipboardData).getData('text');
      pastedText = pastedText.replace(/\D/g, '');
      this.otpCode = pastedText.substring(0, 6);
    },

    async login() {
      if (!this.form.email || !this.form.password) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Missing Information</span>',
          html: '<span style="color: #6b7280;">Please enter your <strong>email</strong> and <strong>password</strong>.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      this.isLoading = true;

      try {
        const response = await api.post('/login', this.form);
        localStorage.setItem('token', response.data.token);

        await Swal.fire({
          title: '<span style="color: #059669;">Login Successful!</span>',
          html: '<span style="color: #6b7280;">Welcome back!</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          timer: 1500,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });

        try {
          const userResponse = await api.get('/user');
          const user = userResponse.data;
          this.routeToDesignatedDashboard(user);
        } catch (error) {
          console.error('Failed to fetch user info:', error);
          this.$router.push('/dashboard');
        }

      } catch (err) {
        console.error(err.response?.data);
        const errorMessage = err.response?.data?.message || 'Login failed. Please try again.';

        if (errorMessage.toLowerCase().includes('verify') ||
            errorMessage.toLowerCase().includes('verified') ||
            errorMessage.toLowerCase().includes('verification')) {
          this.showUnverifiedModal = true;
        } else {
          await Swal.fire({
            title: '<span style="color: #dc2626;">Login Failed</span>',
            text: errorMessage,
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
            background: '#ffffff',
            color: '#111827',
            confirmButtonColor: '#dc2626',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
          });
        }
      } finally {
        this.isLoading = false;
      }
    },

    async sendVerificationCode() {
      this.isSendingCode = true;

      try {
        await api.post('/resend-otp', { email: this.form.email });

        await Swal.fire({
          title: '<span style="color: #059669;">Code Sent!</span>',
          html: '<span style="color: #6b7280;">A verification code has been sent to your email.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });

        this.showUnverifiedModal = false;
        this.showOTPModal = true;
        this.startResendCooldown();

      } catch (err) {
        const errorMessage = err.response?.data?.message || 'Failed to send verification code. Please try again.';
        await Swal.fire({
          title: '<span style="color: #dc2626;">Failed to Send Code</span>',
          text: errorMessage,
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.isSendingCode = false;
      }
    },

    async verifyOTP() {
      if (!this.otpCode || this.otpCode.length !== 6) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Invalid OTP</span>',
          html: '<span style="color: #6b7280;">Please enter a valid <strong>6-digit</strong> OTP code.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      this.isVerifying = true;

      try {
        const response = await api.post('/verify-otp', {
          email: this.form.email,
          otp_code: this.otpCode,
        });

        localStorage.setItem('token', response.data.token);

        await Swal.fire({
          title: '<span style="color: #059669;">Email Verified!</span>',
          html: '<span style="color: #6b7280;">Your account has been successfully verified.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });

        this.showOTPModal = false;

        try {
          const userResponse = await api.get('/user');
          const user = userResponse.data;
          this.routeToDesignatedDashboard(user);
        } catch (error) {
          console.error('Failed to fetch user info:', error);
          this.$router.push('/dashboard');
        }

      } catch (err) {
        const errorMessage = err.response?.data?.message || 'Invalid OTP code. Please try again.';
        await Swal.fire({
          title: '<span style="color: #dc2626;">Verification Failed</span>',
          text: errorMessage,
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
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
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });

        this.startResendCooldown();

      } catch (err) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Resend Failed</span>',
          html: '<span style="color: #6b7280;">Failed to resend OTP. Please try again.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.isResending = false;
      }
    },

    startResendCooldown() {
      this.resendCooldown = 60;
      if (this.resendTimer) {
        clearInterval(this.resendTimer);
      }
      this.resendTimer = setInterval(() => {
        this.resendCooldown--;
        if (this.resendCooldown <= 0) {
          clearInterval(this.resendTimer);
        }
      }, 1000);
    },

    closeOTPModal() {
      this.showOTPModal = false;
      this.otpCode = '';
    },
  },

  mounted() {
    document.addEventListener('click', this.handleClickOutside);
  },

  beforeUnmount() {
    document.removeEventListener('click', this.handleClickOutside);
    if (this.resendTimer) {
      clearInterval(this.resendTimer);
    }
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
input:focus-visible, button:focus-visible { outline: none; }
input[type='checkbox'] { accent-color: #dc2626; }
</style>