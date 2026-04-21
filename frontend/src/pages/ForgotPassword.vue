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

    <div class="relative z-10 flex min-h-screen flex-col">

      <!-- ══════════════ HEADER ══════════════ -->
      <header class="sticky top-0 z-50 border-b border-gray-200/80 bg-white/70 backdrop-blur-2xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">

          <!-- Brand -->
          <router-link to="/" class="group flex items-center gap-2 sm:gap-3 min-w-0">
            <div class="relative flex-shrink-0">
              <div class="absolute inset-0 rounded-xl bg-red-500/20 blur-xl opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="relative grid h-9 w-9 sm:h-11 sm:w-11 place-items-center rounded-xl bg-gradient-to-br from-red-600 to-red-700 shadow-lg shadow-red-600/25 ring-1 ring-red-600/20">
                <svg class="h-4 w-4 sm:h-5 sm:w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 12h10M10 9l-3 3 3 3M14 9l3 3-3 3" />
                </svg>
              </div>
            </div>
            <div class="leading-tight min-w-0">
              <div class="text-sm sm:text-lg font-black tracking-tight text-gray-900 truncate">COMBATPRO</div>
              <div class="hidden sm:block text-[9px] font-bold uppercase tracking-[0.3em] text-red-500">Combat Sports Platform</div>
            </div>
          </router-link>

          <!-- Back to Login — icon + text on sm+, icon-only on mobile -->
          <router-link
            to="/login"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white p-2 sm:px-5 sm:py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition-all hover:border-red-200 hover:shadow-md hover:-translate-y-0.5 flex-shrink-0"
          >
            <svg class="h-4 w-4 text-gray-400 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="hidden sm:inline">Back to Sign In</span>
          </router-link>
        </div>
      </header>

      <!-- ══════════════ MAIN ══════════════ -->
      <main class="flex flex-1 items-center justify-center px-4 py-10 sm:py-14 sm:px-6">
        <div class="w-full max-w-md">

          <!-- Page heading -->
          <div class="text-center">
            <div class="relative mx-auto inline-block">
              <div class="absolute inset-0 rounded-2xl bg-red-500/15 blur-2xl"></div>
              <div class="relative mx-auto grid h-16 w-16 sm:h-[4.5rem] sm:w-[4.5rem] place-items-center rounded-2xl bg-gradient-to-br from-red-50 to-white ring-1 ring-red-200 shadow-lg shadow-red-100/50">
                <svg class="h-8 w-8 sm:h-9 sm:w-9 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
              </div>
            </div>

            <h1 class="mt-5 sm:mt-6 text-2xl sm:text-3xl font-black uppercase tracking-tight text-gray-900 sm:text-4xl">
              Forgot Password
            </h1>
            <p class="mt-2 text-sm sm:text-base text-gray-500">Recover access with a secure email code.</p>

            <!-- Step indicator -->
            <div class="mt-6 sm:mt-8 flex items-center justify-center gap-2 sm:gap-3">
              <span :class="stepPillClass(1)">1</span>
              <div
                class="h-px w-8 sm:w-10 bg-gradient-to-r"
                :class="currentStep >= 2 ? 'from-red-300 to-red-200' : 'from-gray-200 to-gray-200'"
              ></div>
              <span :class="stepPillClass(2)">2</span>
              <div
                class="h-px w-8 sm:w-10 bg-gradient-to-r"
                :class="currentStep >= 3 ? 'from-red-300 to-red-200' : 'from-gray-200 to-gray-200'"
              ></div>
              <span :class="stepPillClass(3)">3</span>
            </div>
            <div class="mt-2 sm:mt-2.5 text-[10px] font-black uppercase tracking-[0.3em] text-gray-400">
              <span v-if="currentStep === 1">Enter email</span>
              <span v-else-if="currentStep === 2">Verify code</span>
              <span v-else>Set new password</span>
            </div>
          </div>

          <!-- ── Card ── -->
          <div class="mt-6 sm:mt-8 overflow-hidden rounded-2xl sm:rounded-3xl border border-gray-200 bg-white shadow-xl shadow-gray-200/50">
            <!-- top accent -->
            <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>

            <!-- Card header -->
            <div class="border-b border-gray-100 px-4 sm:px-6 py-4 sm:py-5">
              <div class="flex items-start justify-between gap-3 sm:gap-4">
                <div class="min-w-0 flex-1">
                  <div class="font-bold text-gray-900 text-sm sm:text-base">
                    <span v-if="currentStep === 1">Request a reset code</span>
                    <span v-else-if="currentStep === 2">Enter verification code</span>
                    <span v-else>Choose a new password</span>
                  </div>
                  <div class="mt-1 text-xs sm:text-sm text-gray-500">
                    <span v-if="currentStep === 1">We'll email you a 6-digit code.</span>
                    <span v-else-if="currentStep === 2">
                      We sent a code to <span class="font-bold text-gray-900 break-all">{{ email }}</span>.
                    </span>
                    <span v-else>Use at least 8 characters.</span>
                  </div>
                </div>

                <button
                  v-if="currentStep !== 1"
                  type="button"
                  class="flex-shrink-0 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 sm:px-3.5 sm:py-2 text-xs font-bold text-gray-600 shadow-sm transition-all hover:border-red-200 hover:bg-red-50 hover:text-red-600 hover:-translate-y-0.5"
                  @click="goBackOneStep"
                >
                  ← Back
                </button>
              </div>
            </div>

            <!-- Card body -->
            <div class="p-4 sm:p-6">
              <Transition
                mode="out-in"
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0 translate-y-1"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 translate-y-1"
              >
                <!-- ── Step 1 ── -->
                <form v-if="currentStep === 1" key="step1" @submit.prevent="sendResetCode" class="space-y-4 sm:space-y-5">
                  <div class="space-y-1.5">
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                      Email address
                    </label>
                    <div class="relative">
                      <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                        <svg class="h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                      </div>
                      <input
                        v-model="email"
                        type="email"
                        required
                        autocomplete="email"
                        placeholder="you@example.com"
                        class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-11 pr-4 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      />
                    </div>
                    <p class="text-xs text-gray-400">Use the email associated with your account.</p>
                  </div>

                  <button
                    type="submit"
                    :disabled="isSending"
                    class="group relative inline-flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-3 sm:py-3.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.02] active:scale-[0.98] disabled:from-gray-200 disabled:to-gray-300 disabled:text-gray-500 disabled:cursor-not-allowed disabled:shadow-none disabled:hover:scale-100"
                  >
                    <div v-if="!isSending" class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
                    <svg v-if="!isSending" class="relative h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <svg v-else class="h-4 w-4 animate-spin flex-shrink-0" viewBox="0 0 24 24" fill="none">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span class="relative">{{ isSending ? 'Sending…' : 'Send reset code' }}</span>
                  </button>

                  <!-- Tip -->
                  <div class="rounded-xl sm:rounded-2xl border border-gray-200 bg-gradient-to-r from-gray-50 to-white p-3 sm:p-4">
                    <div class="flex items-start gap-3">
                      <div class="grid h-7 w-7 sm:h-8 sm:w-8 shrink-0 place-items-center rounded-lg bg-gray-100">
                        <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 text-gray-500" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                      </div>
                      <div>
                        <div class="text-xs sm:text-sm font-bold text-gray-700">Tip</div>
                        <div class="mt-0.5 text-xs sm:text-sm text-gray-500">
                          Check your spam folder if you don't see the email within a minute.
                        </div>
                      </div>
                    </div>
                  </div>
                </form>

                <!-- ── Step 2 ── -->
                <form v-else-if="currentStep === 2" key="step2" @submit.prevent="verifyResetCode" class="space-y-4 sm:space-y-5">
                  <!-- Success notice -->
                  <div class="flex items-start gap-3 rounded-xl sm:rounded-2xl border border-green-200 bg-green-50 p-3 sm:p-4">
                    <div class="grid h-7 w-7 sm:h-8 sm:w-8 shrink-0 place-items-center rounded-xl bg-green-100">
                      <svg class="h-3.5 w-3.5 sm:h-4 sm:w-4 text-green-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                      </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                      <div class="text-xs sm:text-sm font-bold text-green-800">Code sent</div>
                      <div class="mt-0.5 text-xs sm:text-sm text-green-700">
                        Enter the 6-digit code we emailed to
                        <span class="font-bold break-all">{{ email }}</span>.
                      </div>
                    </div>
                  </div>

                  <div class="space-y-1.5">
                    <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                      Verification code
                    </label>
                    <input
                      v-model="resetCode"
                      @input="formatResetCode"
                      @keypress="onlyNumbers"
                      @paste="handleCodePaste"
                      type="text"
                      inputmode="numeric"
                      maxlength="6"
                      required
                      placeholder="000000"
                      class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 sm:py-4 text-center text-2xl sm:text-3xl font-black tracking-[0.4em] text-gray-900 placeholder-gray-200 shadow-sm outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100"
                    />
                    <p class="text-center text-xs text-gray-400">Numbers only — 6 digits.</p>
                  </div>

                  <button
                    type="submit"
                    :disabled="isVerifying || resetCode.length !== 6"
                    class="group relative inline-flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-3 sm:py-3.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.02] active:scale-[0.98] disabled:from-gray-200 disabled:to-gray-300 disabled:text-gray-500 disabled:cursor-not-allowed disabled:shadow-none disabled:hover:scale-100"
                  >
                    <div v-if="!isVerifying && resetCode.length === 6" class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
                    <svg v-if="isVerifying" class="h-4 w-4 animate-spin flex-shrink-0" viewBox="0 0 24 24" fill="none">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span class="relative">{{ isVerifying ? 'Verifying…' : 'Verify code' }}</span>
                  </button>

                  <div class="text-center space-y-2 sm:space-y-2.5">
                    <p class="text-xs text-gray-400">Didn't receive it?</p>
                    <button
                      type="button"
                      @click="resendResetCode"
                      :disabled="resendCooldown > 0 || isResending"
                      class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 sm:px-5 py-2 sm:py-2.5 text-xs sm:text-sm font-bold text-gray-700 shadow-sm transition-all hover:border-red-200 hover:bg-red-50 hover:text-red-600 hover:-translate-y-0.5 disabled:cursor-not-allowed disabled:text-gray-300 disabled:border-gray-100 disabled:shadow-none disabled:hover:translate-y-0 disabled:hover:bg-white"
                    >
                      <span v-if="isResending">Sending…</span>
                      <span v-else-if="resendCooldown > 0">Resend in {{ resendCooldown }}s</span>
                      <span v-else>Resend code</span>
                    </button>
                  </div>
                </form>

                <!-- ── Step 3 ── -->
                <form v-else key="step3" @submit.prevent="resetPassword" class="space-y-4 sm:space-y-5">
                  <div class="grid gap-3 sm:gap-4">

                    <!-- New password -->
                    <div class="space-y-1.5">
                      <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                        New password
                      </label>
                      <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                          <svg class="h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                          </svg>
                        </div>
                        <input
                          v-model="newPassword"
                          :type="showNewPassword ? 'text' : 'password'"
                          required
                          minlength="8"
                          autocomplete="new-password"
                          placeholder="Enter new password"
                          class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-11 pr-12 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100"
                        />
                        <button
                          type="button"
                          @click="showNewPassword = !showNewPassword"
                          class="absolute inset-y-0 right-0 inline-flex items-center pr-4 text-gray-400 transition-colors hover:text-red-600"
                          :aria-label="showNewPassword ? 'Hide password' : 'Show password'"
                        >
                          <svg v-if="!showNewPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                          </svg>
                          <svg v-else class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                          </svg>
                        </button>
                      </div>
                      <p class="text-xs text-gray-400">Minimum 8 characters.</p>
                    </div>

                    <!-- Confirm password -->
                    <div class="space-y-1.5">
                      <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                        Confirm password
                      </label>
                      <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                          <svg class="h-4 w-4 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                          </svg>
                        </div>
                        <input
                          v-model="confirmPassword"
                          :type="showConfirmPassword ? 'text' : 'password'"
                          required
                          minlength="8"
                          autocomplete="new-password"
                          placeholder="Confirm new password"
                          class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-11 pr-12 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100"
                        />
                        <button
                          type="button"
                          @click="showConfirmPassword = !showConfirmPassword"
                          class="absolute inset-y-0 right-0 inline-flex items-center pr-4 text-gray-400 transition-colors hover:text-red-600"
                          :aria-label="showConfirmPassword ? 'Hide password' : 'Show password'"
                        >
                          <svg v-if="!showConfirmPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                          </svg>
                          <svg v-else class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>

                  <!-- Match indicator -->
                  <div
                    v-if="newPassword && confirmPassword"
                    class="rounded-xl sm:rounded-2xl border p-3 sm:p-4 transition-all duration-300"
                    :class="newPassword === confirmPassword ? 'border-green-200 bg-green-50' : 'border-red-200 bg-red-50'"
                  >
                    <div class="flex items-center gap-2 sm:gap-2.5 text-xs sm:text-sm">
                      <div
                        class="grid h-6 w-6 sm:h-7 sm:w-7 shrink-0 place-items-center rounded-lg"
                        :class="newPassword === confirmPassword ? 'bg-green-100' : 'bg-red-100'"
                      >
                        <svg
                          v-if="newPassword === confirmPassword"
                          class="h-3.5 w-3.5 sm:h-4 sm:w-4 text-green-600"
                          viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        >
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                        </svg>
                        <svg
                          v-else
                          class="h-3.5 w-3.5 sm:h-4 sm:w-4 text-red-500"
                          viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        >
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                      </div>
                      <span
                        class="font-bold"
                        :class="newPassword === confirmPassword ? 'text-green-700' : 'text-red-600'"
                      >
                        {{ newPassword === confirmPassword ? 'Passwords match' : 'Passwords do not match' }}
                      </span>
                    </div>
                  </div>

                  <button
                    type="submit"
                    :disabled="isResetting || newPassword !== confirmPassword"
                    class="group relative inline-flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-3 sm:py-3.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.02] active:scale-[0.98] disabled:from-gray-200 disabled:to-gray-300 disabled:text-gray-500 disabled:cursor-not-allowed disabled:shadow-none disabled:hover:scale-100"
                  >
                    <div v-if="!isResetting && newPassword === confirmPassword" class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
                    <svg v-if="isResetting" class="h-4 w-4 animate-spin flex-shrink-0" viewBox="0 0 24 24" fill="none">
                      <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <svg v-else class="relative h-4 w-4 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="relative">{{ isResetting ? 'Resetting…' : 'Reset password' }}</span>
                  </button>
                </form>
              </Transition>
            </div>

            <!-- Card footer -->
            <div class="border-t border-gray-100 bg-gray-50 px-4 sm:px-6 py-3 sm:py-4 text-center text-[10px] sm:text-xs text-gray-400">
              © 2025 CombatPro — Cavite, Philippines
            </div>
          </div>

          <!-- Bottom helper -->
          <div class="mt-6 sm:mt-8 text-center text-xs sm:text-sm text-gray-400">
            Remembered your password?
            <router-link to="/login" class="font-bold text-red-600 transition-colors hover:text-red-700">
              Sign in
            </router-link>
          </div>

        </div>
      </main>
    </div>
  </div>
</template>

<script>
import api from '../services/api'
import Swal from 'sweetalert2'

export default {
  data() {
    return {
      currentStep: 1,
      email: '',
      resetCode: '',
      newPassword: '',
      confirmPassword: '',
      showNewPassword: false,
      showConfirmPassword: false,
      isSending: false,
      isVerifying: false,
      isResetting: false,
      isResending: false,
      resendCooldown: 0,
      resendTimer: null,
    }
  },

  methods: {
    stepPillClass(step) {
      const active = this.currentStep >= step
      return [
        'grid h-9 w-9 sm:h-10 sm:w-10 place-items-center rounded-xl text-xs font-black transition-all duration-300',
        active
          ? 'bg-gradient-to-br from-red-600 to-red-700 text-white shadow-lg shadow-red-600/25 scale-110'
          : 'border border-gray-200 bg-white text-gray-400 shadow-sm',
      ].join(' ')
    },

    goBackOneStep() {
      if (this.currentStep === 2) {
        this.currentStep = 1
        this.resetCode = ''
        return
      }
      if (this.currentStep === 3) {
        this.currentStep = 2
        this.newPassword = ''
        this.confirmPassword = ''
        return
      }
    },

    onlyNumbers(event) {
      const charCode = event.which ? event.which : event.keyCode
      if (charCode < 48 || charCode > 57) {
        event.preventDefault()
        return false
      }
      return true
    },

    formatResetCode() {
      this.resetCode = this.resetCode.replace(/\D/g, '')
      if (this.resetCode.length > 6) this.resetCode = this.resetCode.substring(0, 6)
    },

    handleCodePaste(event) {
      event.preventDefault()
      let pastedText = (event.clipboardData || window.clipboardData).getData('text')
      pastedText = pastedText.replace(/\D/g, '')
      this.resetCode = pastedText.substring(0, 6)
    },

    swalBase() {
      return {
        background: '#ffffff',
        color: '#111827',
        confirmButtonColor: '#dc2626',
        customClass: {
          popup: 'rounded-2xl',
          confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
        },
      }
    },

    async sendResetCode() {
      if (!this.email) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Email required</span>',
          html: '<span style="color: #6b7280;">Please enter your email address.</span>',
          ...this.swalBase(),
        })
        return
      }
      this.isSending = true
      try {
        await api.post('/forgot-password', { email: this.email })
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Code sent</span>',
          html: '<span style="color: #6b7280;">A password reset code has been sent to your email.</span>',
          timer: 1800,
          timerProgressBar: true,
          showConfirmButton: false,
          ...this.swalBase(),
        })
        this.currentStep = 2
        this.startResendCooldown()
      } catch (err) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Request failed</span>',
          text: err.response?.data?.message || 'Failed to send reset code. Please try again.',
          ...this.swalBase(),
        })
      } finally {
        this.isSending = false
      }
    },

    async verifyResetCode() {
      if (!this.resetCode || this.resetCode.length !== 6) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Invalid code</span>',
          html: '<span style="color: #6b7280;">Please enter a valid <strong>6-digit</strong> verification code.</span>',
          ...this.swalBase(),
        })
        return
      }
      this.isVerifying = true
      try {
        await api.post('/verify-reset-code', { email: this.email, reset_code: this.resetCode })
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Verified</span>',
          html: '<span style="color: #6b7280;"> Now create your new password.</span>',
          timer: 1400,
          timerProgressBar: true,
          showConfirmButton: false,
          ...this.swalBase(),
        })
        this.currentStep = 3
      } catch (err) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Verification failed</span>',
          text: err.response?.data?.message || 'Invalid verification code. Please try again.',
          ...this.swalBase(),
        })
      } finally {
        this.isVerifying = false
      }
    },

    async resetPassword() {
      if (!this.newPassword || !this.confirmPassword) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Missing information</span>',
          html: '<span style="color: #6b7280;">Please fill in all password fields.</span>',
          ...this.swalBase(),
        })
        return
      }
      if (this.newPassword.length < 8) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Password too short</span>',
          html: '<span style="color: #6b7280;">Password must be at least <strong>8 characters</strong> long.</span>',
          ...this.swalBase(),
        })
        return
      }
      if (this.newPassword !== this.confirmPassword) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Passwords do not match</span>',
          html: '<span style="color: #6b7280;">Please make sure both passwords match.</span>',
          ...this.swalBase(),
        })
        return
      }
      this.isResetting = true
      try {
        await api.post('/reset-password', {
          email: this.email,
          reset_code: this.resetCode,
          password: this.newPassword,
          password_confirmation: this.confirmPassword,
        })
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Password updated</span>',
          html: '<span style="color: #6b7280;">You can now sign in with your new password.</span>',
          timer: 2200,
          timerProgressBar: true,
          ...this.swalBase(),
        })
        this.$router.push('/login')
      } catch (err) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Reset failed</span>',
          text: err.response?.data?.message || 'Failed to reset password. Please try again.',
          ...this.swalBase(),
        })
      } finally {
        this.isResetting = false
      }
    },

    async resendResetCode() {
      this.isResending = true
      try {
        await api.post('/forgot-password', { email: this.email })
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Code resent</span>',
          html: '<span style="color: #6b7280;">A new verification code has been sent to your email.</span>',
          timer: 1600,
          timerProgressBar: true,
          showConfirmButton: false,
          ...this.swalBase(),
        })
        this.resetCode = ''
        this.startResendCooldown()
      } catch (err) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Resend failed</span>',
          html: '<span style="color: #6b7280;">Failed to resend verification code. Please try again.</span>',
          ...this.swalBase(),
        })
      } finally {
        this.isResending = false
      }
    },

    startResendCooldown() {
      this.resendCooldown = 60
      if (this.resendTimer) clearInterval(this.resendTimer)
      this.resendTimer = setInterval(() => {
        this.resendCooldown--
        if (this.resendCooldown <= 0) clearInterval(this.resendTimer)
      }, 1000)
    },
  },

  beforeUnmount() {
    if (this.resendTimer) clearInterval(this.resendTimer)
  },
}
</script>

<style scoped>
@keyframes spin {
  to { transform: rotate(360deg); }
}
.animate-spin {
  animation: spin 1s linear infinite;
}
a, button {
  transition: all 0.3s ease;
}
::-webkit-scrollbar { width: 8px; }
::-webkit-scrollbar-track { background: #fafafa; }
::-webkit-scrollbar-thumb { background: #e5e7eb; border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: #d1d5db; }
</style>