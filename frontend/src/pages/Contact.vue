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
        <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 flex items-center justify-between gap-3">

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

          <!-- Back — icon-only on mobile, full on sm+ -->
          <router-link
            to="/"
            class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white p-2 sm:px-5 sm:py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition-all hover:border-red-200 hover:shadow-md hover:-translate-y-0.5 flex-shrink-0"
          >
            <svg class="h-4 w-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="hidden sm:inline">Back to Home</span>
          </router-link>
        </div>
      </header>

      <!-- ══════════════ HERO ══════════════ -->
      <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-red-50/40 via-transparent to-transparent"></div>
        <div class="pointer-events-none absolute -right-40 -top-20 h-80 w-80 rounded-full bg-red-500/[0.04] blur-[120px]"></div>

        <div class="relative mx-auto max-w-7xl px-4 pt-10 pb-8 sm:px-6 sm:pt-14 sm:pb-12 lg:pt-20 lg:pb-16">
          <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-4 sm:px-5 py-2 text-[10px] font-black uppercase tracking-[0.3em] text-red-600">
              <svg class="h-3 w-3 sm:h-3.5 sm:w-3.5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
              Get In Touch
            </span>

            <h1 class="mt-4 sm:mt-6 text-3xl sm:text-4xl font-black uppercase tracking-tight text-gray-900 lg:text-6xl">
              Contact <span class="text-red-600">CombatPro</span>
            </h1>

            <p class="mt-3 sm:mt-4 text-base sm:text-lg text-gray-500 lg:text-xl">
              Have questions about the platform? We help training centers in Cavite modernize operations with a clean, secure system.
            </p>
          </div>
        </div>
        <div class="h-px bg-gradient-to-r from-transparent via-red-200/60 to-transparent"></div>
      </section>

      <!-- ══════════════ MAIN ══════════════ -->
      <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14 lg:py-20">
        <div class="grid gap-6 sm:gap-8 lg:grid-cols-3">

          <!-- Left: Info Cards -->
          <div class="space-y-4 lg:col-span-1">

            <!-- Email -->
            <div class="group rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1">
              <div class="grid h-10 w-10 sm:h-12 sm:w-12 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 transition-all group-hover:bg-red-100 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-red-200/50">
                <svg class="h-5 w-5 sm:h-6 sm:w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
              </div>
              <h3 class="mt-4 sm:mt-5 text-sm sm:text-base font-bold text-gray-900">Email Us</h3>
              <p class="mt-1 text-xs sm:text-sm text-gray-500">Send inquiries anytime.</p>
              <a
                href="mailto:combatsports.platform@gmail.com"
                class="mt-2 sm:mt-3 inline-flex text-xs sm:text-sm font-bold text-red-600 transition-colors hover:text-red-700 break-all"
              >
                combatsports.platform@gmail.com →
              </a>
            </div>

            <!-- Location -->
            <div class="group rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 shadow-sm transition-all duration-300 hover:border-gray-300 hover:shadow-lg hover:-translate-y-1">
              <div class="grid h-10 w-10 sm:h-12 sm:w-12 place-items-center rounded-xl bg-gray-100 ring-1 ring-gray-200 transition-all group-hover:bg-gray-200 group-hover:scale-110">
                <svg class="h-5 w-5 sm:h-6 sm:w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </div>
              <h3 class="mt-4 sm:mt-5 text-sm sm:text-base font-bold text-gray-900">Location</h3>
              <p class="mt-1 text-xs sm:text-sm text-gray-500">
                Serving combat sports training centers in Cavite, Philippines.
              </p>
            </div>

            <!-- Research context -->
            <div class="group rounded-2xl border border-blue-200/60 bg-gradient-to-br from-blue-50/60 to-white p-4 sm:p-6 shadow-sm transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
              <div class="grid h-10 w-10 sm:h-12 sm:w-12 place-items-center rounded-xl bg-blue-50 ring-1 ring-blue-200 transition-all group-hover:bg-blue-100 group-hover:scale-110">
                <svg class="h-5 w-5 sm:h-6 sm:w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                </svg>
              </div>
              <h3 class="mt-4 sm:mt-5 text-sm sm:text-base font-bold text-gray-900">Research Project</h3>
              <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">
                This platform is developed as part of an academic research project focused on improving management systems for combat sports training centers.
                We welcome feedback and collaboration opportunities.
              </p>
            </div>
          </div>

          <!-- Right: Form + FAQ -->
          <div class="lg:col-span-2 space-y-6 sm:space-y-8">

            <!-- Form Card -->
            <div class="overflow-hidden rounded-2xl sm:rounded-3xl border border-gray-200 bg-white shadow-xl shadow-gray-200/50">
              <!-- top accent -->
              <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>

              <div class="p-4 sm:p-7 lg:p-8">
                <h2 class="text-xl sm:text-2xl font-black uppercase tracking-tight text-gray-900">Send Us a Message</h2>
                <p class="mt-1 sm:mt-1.5 text-xs sm:text-sm text-gray-500">We usually respond within 24–48 hours.</p>

                <form @submit.prevent="submitForm" class="mt-6 sm:mt-8 space-y-4 sm:space-y-5">

                  <!-- Name + Email -->
                  <div class="grid gap-3 sm:gap-4 sm:grid-cols-2">
                    <div>
                      <label class="mb-1.5 block text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                        Full Name <span class="text-red-500">*</span>
                      </label>
                      <input
                        v-model="formData.name"
                        type="text"
                        required
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100"
                        placeholder="Juan Dela Cruz"
                      />
                    </div>

                    <div>
                      <label class="mb-1.5 block text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                        Email Address <span class="text-red-500">*</span>
                      </label>
                      <input
                        v-model="formData.email"
                        type="email"
                        required
                        class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100"
                        placeholder="juan@example.com"
                      />
                    </div>
                  </div>

                  <!-- Phone -->
                  <div class="group/field">
                    <label class="mb-1.5 block text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                      Contact Number
                      <span class="text-[10px] font-normal normal-case tracking-normal text-gray-400">(Optional)</span>
                    </label>
                    <div class="relative">
                      <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400 transition-colors duration-300 group-focus-within/field:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                      </div>
                      <input
                        v-model="formData.phone"
                        @input="formatContactNumber"
                        @paste="handleContactPaste"
                        type="tel"
                        maxlength="13"
                        placeholder="+639123456789"
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100 font-mono font-bold"
                      />
                    </div>
                    <p v-if="phoneError" class="mt-1 text-xs text-red-500">{{ phoneError }}</p>
                  </div>

                  <!-- User type -->
                  <div>
                    <label class="mb-1.5 block text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                      I am a <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                      <select
                        v-model="formData.userType"
                        required
                        class="w-full appearance-none rounded-xl border border-gray-200 bg-white px-4 py-3 pr-10 text-sm text-gray-900 shadow-sm outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100 cursor-pointer"
                      >
                        <option value="" disabled class="text-gray-400">Select user type</option>
                        <option value="training_center_owner">Training Center Owner</option>
                        <option value="gym_member">Gym Member</option>
                        <option value="coach">Coach/Trainer</option>
                        <option value="researcher">Researcher/Academic</option>
                        <option value="other">Other</option>
                      </select>
                      <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 sm:h-5 sm:w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                      </svg>
                    </div>
                  </div>

                  <!-- Subject -->
                  <div>
                    <label class="mb-1.5 block text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                      Subject <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                      <select
                        v-model="formData.subject"
                        required
                        class="w-full appearance-none rounded-xl border border-gray-200 bg-white px-4 py-3 pr-10 text-sm text-gray-900 shadow-sm outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100 cursor-pointer"
                      >
                        <option value="" disabled class="text-gray-400">Select a subject</option>
                        <option value="general_inquiry">General Inquiry</option>
                        <option value="technical_support">Technical Support</option>
                        <option value="training_center_registration">Training Center Registration</option>
                        <option value="partnership">Partnership Opportunities</option>
                        <option value="feature_request">Feature Request</option>
                        <option value="research_collaboration">Research Collaboration</option>
                        <option value="other">Other</option>
                      </select>
                      <svg class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 sm:h-5 sm:w-5 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                      </svg>
                    </div>
                  </div>

                  <!-- Message -->
                  <div>
                    <label class="mb-1.5 block text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
                      Message <span class="text-red-500">*</span>
                    </label>
                    <textarea
                      v-model="formData.message"
                      required
                      rows="5"
                      class="w-full resize-none rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100"
                      placeholder="Tell us how we can help you..."
                    ></textarea>
                  </div>

                  <!-- Footer row -->
                  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between pt-3 border-t border-gray-100">
                    <div class="min-w-0">
                      <p class="text-xs sm:text-sm text-gray-400">
                        <span class="text-red-500">*</span> Required fields
                      </p>
                      <p v-if="errorMessage" class="mt-1 sm:mt-2 text-xs sm:text-sm font-semibold text-red-600">
                        {{ errorMessage }}
                      </p>
                    </div>

                    <button
                      type="submit"
                      :disabled="isSubmitting"
                      class="group relative inline-flex w-full sm:w-auto items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 sm:px-8 py-3 sm:py-3.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97] disabled:from-gray-200 disabled:to-gray-300 disabled:text-gray-500 disabled:cursor-not-allowed disabled:shadow-none disabled:hover:scale-100 flex-shrink-0"
                    >
                      <div v-if="!isSubmitting" class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
                      <span class="relative">{{ isSubmitting ? 'Sending...' : 'Send Message' }}</span>
                      <svg v-if="!isSubmitting" class="relative h-4 w-4 sm:h-5 sm:w-5 transition-transform group-hover:translate-x-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                      </svg>
                      <svg v-else class="h-4 w-4 sm:h-5 sm:w-5 animate-spin flex-shrink-0" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                      </svg>
                    </button>
                  </div>
                </form>
              </div>
            </div>

            <!-- FAQ -->
            <div class="rounded-2xl sm:rounded-3xl border border-gray-200 bg-white p-4 sm:p-7 shadow-sm lg:p-8">
              <div class="flex items-center gap-3">
                <div class="grid h-9 w-9 sm:h-10 sm:w-10 flex-shrink-0 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                  <svg class="h-4 w-4 sm:h-5 sm:w-5 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div class="min-w-0">
                  <h3 class="text-sm sm:text-base font-black uppercase tracking-wider text-gray-900">FAQ</h3>
                  <p class="text-xs sm:text-sm text-gray-500">Quick answers to common questions.</p>
                </div>
              </div>

              <div class="mt-4 sm:mt-6 space-y-3">
                <div class="group rounded-xl sm:rounded-2xl border border-gray-200 bg-gray-50/50 p-4 sm:p-5 transition-all duration-300 hover:border-red-200 hover:bg-red-50/30 hover:shadow-md">
                  <div class="font-bold text-gray-900 text-sm sm:text-base">Is this platform free to use?</div>
                  <div class="mt-1.5 sm:mt-2 text-xs sm:text-sm text-gray-500">
                    This is an academic research project. Contact us for access and usage terms.
                  </div>
                </div>

                <div class="group rounded-xl sm:rounded-2xl border border-gray-200 bg-gray-50/50 p-4 sm:p-5 transition-all duration-300 hover:border-red-200 hover:bg-red-50/30 hover:shadow-md">
                  <div class="font-bold text-gray-900 text-sm sm:text-base">What areas in Cavite do you serve?</div>
                  <div class="mt-1.5 sm:mt-2 text-xs sm:text-sm text-gray-500">
                    We serve all combat sports training centers across Cavite, including major cities and municipalities.
                  </div>
                </div>

                <div class="group rounded-xl sm:rounded-2xl border border-gray-200 bg-gray-50/50 p-4 sm:p-5 transition-all duration-300 hover:border-red-200 hover:bg-red-50/30 hover:shadow-md">
                  <div class="font-bold text-gray-900 text-sm sm:text-base">How do I register my training center?</div>
                  <div class="mt-1.5 sm:mt-2 text-xs sm:text-sm text-gray-500">
                    Use "Get Started" on the homepage and choose "Training Center" to begin.
                  </div>
                </div>

                <div class="group rounded-xl sm:rounded-2xl border border-gray-200 bg-gray-50/50 p-4 sm:p-5 transition-all duration-300 hover:border-red-200 hover:bg-red-50/30 hover:shadow-md">
                  <div class="font-bold text-gray-900 text-sm sm:text-base">Is my data secure?</div>
                  <div class="mt-1.5 sm:mt-2 text-xs sm:text-sm text-gray-500">
                    We implement secure authentication and role-based access to protect privacy and sensitive data.
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>
      </section>

      <!-- ══════════════ FOOTER ══════════════ -->
      <footer class="border-t border-gray-200 bg-gray-50">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-16 lg:py-20">
          <div class="grid gap-8 sm:gap-12 md:grid-cols-4">

            <!-- Brand -->
            <div class="md:col-span-2">
              <div class="flex items-center gap-2 sm:gap-2.5">
                <div class="grid h-9 w-9 sm:h-10 sm:w-10 flex-shrink-0 place-items-center rounded-xl bg-gradient-to-br from-red-600 to-red-700 shadow-lg shadow-red-600/20">
                  <svg class="h-4 w-4 sm:h-5 sm:w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 12h10M10 9l-3 3 3 3M14 9l3 3-3 3" />
                  </svg>
                </div>
                <div>
                  <div class="text-base sm:text-lg font-black uppercase tracking-tight text-gray-900">CombatPro</div>
                  <div class="text-[8px] sm:text-[9px] font-bold uppercase tracking-[0.3em] text-red-500">Combat Sports Platform</div>
                </div>
              </div>
              <p class="mt-3 sm:mt-4 max-w-md text-xs sm:text-sm text-gray-400">
                Management platform for combat sports training centers in Cavite.
              </p>
            </div>

            <div>
              <div class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-900">Platform</div>
              <ul class="mt-3 sm:mt-4 space-y-2 sm:space-y-3 text-xs sm:text-sm">
                <li><router-link to="/" class="text-gray-400 transition-colors hover:text-red-600">Home</router-link></li>
                <li><router-link to="/login" class="text-gray-400 transition-colors hover:text-red-600">Sign In</router-link></li>
              </ul>
            </div>

            <div>
              <div class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-900">Contact</div>
              <ul class="mt-3 sm:mt-4 space-y-2 sm:space-y-3 text-xs sm:text-sm">
                <li>
                  <a href="mailto:combatsports.platform@gmail.com" class="text-gray-400 transition-colors hover:text-red-600 break-all">
                    combatsports.platform@gmail.com
                  </a>
                </li>
                <li><span class="text-gray-400">Cavite, Philippines</span></li>
              </ul>
            </div>
          </div>

          <!-- Bottom bar -->
          <div class="mt-10 sm:mt-14 flex flex-col items-center justify-between gap-3 sm:gap-4 border-t border-gray-200 pt-6 sm:pt-8 sm:flex-row">
            <div class="text-xs sm:text-sm text-gray-400 text-center sm:text-left">
              © {{ new Date().getFullYear() }} CombatPro — Cavite, Philippines
            </div>
            <div class="flex items-center gap-3 flex-shrink-0">
              <span class="inline-flex items-center gap-1.5 rounded-full border border-green-200 bg-green-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-green-600">
                <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse flex-shrink-0"></span>
                All Systems Operational
              </span>
            </div>
          </div>
        </div>
      </footer>
    </div>

    <!-- ══════════════ SUCCESS MODAL ══════════════ -->
    <Teleport to="body">
      <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
      >
        <div v-if="showSuccessModal" class="fixed inset-0 z-50 grid place-items-end sm:place-items-center p-0 sm:p-4">
          <div class="absolute inset-0 bg-gray-900/30 backdrop-blur-md" @click="showSuccessModal = false"></div>

          <Transition
            enter-active-class="transition duration-250 ease-out"
            enter-from-class="opacity-0 scale-95 translate-y-4"
            enter-to-class="opacity-100 scale-100 translate-y-0"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100 scale-100 translate-y-0"
            leave-to-class="opacity-0 scale-95 translate-y-4"
          >
            <div
              v-if="showSuccessModal"
              class="relative w-full sm:max-w-md overflow-hidden rounded-t-3xl sm:rounded-3xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/20"
            >
              <!-- top accent -->
              <div class="h-1.5 bg-gradient-to-r from-green-500 via-green-400 to-green-500"></div>

              <div class="p-6 sm:p-8 text-center">
                <div class="relative mx-auto inline-block">
                  <div class="absolute inset-0 rounded-2xl bg-green-500/20 blur-2xl"></div>
                  <div class="relative mx-auto grid h-14 w-14 sm:h-16 sm:w-16 place-items-center rounded-2xl bg-green-50 ring-1 ring-green-200 shadow-lg shadow-green-100/50">
                    <svg class="h-7 w-7 sm:h-8 sm:w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                    </svg>
                  </div>
                </div>

                <h3 class="mt-4 sm:mt-5 text-xl sm:text-2xl font-black uppercase tracking-tight text-gray-900">
                  Message Sent!
                </h3>
                <p class="mt-2 text-sm sm:text-base text-gray-500">
                  Thank you for contacting us. We'll get back to you as soon as possible.
                </p>

                <button
                  @click="showSuccessModal = false"
                  class="group relative mt-6 sm:mt-8 inline-flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 py-3 sm:py-3.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.02] active:scale-[0.98]"
                >
                  <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
                  <span class="relative">Close</span>
                </button>
              </div>
            </div>
          </Transition>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import api from '../services/api'

const formData = ref({
  name: '',
  email: '',
  phone: '+63',
  userType: '',
  subject: '',
  message: '',
})

const isSubmitting = ref(false)
const showSuccessModal = ref(false)
const phoneError = ref('')
const errorMessage = ref('')

const formatContactNumber = () => {
  let value = formData.value.phone

  if (!value.startsWith('+63')) {
    if (value.startsWith('+6')) {
      value = '+63'
    } else if (value.startsWith('+')) {
      value = '+63'
    } else if (value.startsWith('63')) {
      value = '+63' + value.substring(2)
    } else if (value.startsWith('0')) {
      value = '+63' + value.substring(1)
    } else if (!value.startsWith('+')) {
      value = '+63' + value.replace(/^\+?63?/, '')
    }
  }

  const prefix = '+63'
  const rest = value.substring(3).replace(/\D/g, '')
  value = prefix + rest.substring(0, 10)

  formData.value.phone = value
  validateContactNumber()
}

const handleContactPaste = (event) => {
  event.preventDefault()
  let pastedText = (event.clipboardData || window.clipboardData).getData('text').trim()

  if (pastedText.startsWith('+63')) {
    formData.value.phone = pastedText.substring(0, 13)
  } else if (pastedText.startsWith('63')) {
    formData.value.phone = '+' + pastedText.substring(0, 12)
  } else if (pastedText.startsWith('0')) {
    formData.value.phone = '+63' + pastedText.substring(1, 11)
  } else if (pastedText.startsWith('9')) {
    formData.value.phone = '+63' + pastedText.substring(0, 10)
  } else {
    const digits = pastedText.replace(/\D/g, '')
    if (digits.startsWith('63')) {
      formData.value.phone = '+' + digits.substring(0, 12)
    } else if (digits.startsWith('0')) {
      formData.value.phone = '+63' + digits.substring(1, 11)
    } else {
      formData.value.phone = '+63' + digits.substring(0, 10)
    }
  }

  validateContactNumber()
}

const validateContactNumber = () => {
  const phone = formData.value.phone
  phoneError.value = ''

  if (!phone || phone === '+63') return

  if (phone.length > 3 && phone.length < 13) {
    const mobileNumber = phone.substring(3)
    if (mobileNumber.length >= 1 && !mobileNumber.startsWith('9')) {
      phoneError.value = 'Number must start with 9'
    }
    return
  }

  if (phone.length === 13) {
    const mobileNumber = phone.substring(3)
    if (!mobileNumber.startsWith('9')) {
      phoneError.value = 'Number must start with 9'
    } else if (!/^\d{10}$/.test(mobileNumber)) {
      phoneError.value = 'Invalid contact number'
    }
  }
}

const submitForm = async () => {
  errorMessage.value = ''

  const phone = formData.value.phone
  if (phone && phone !== '+63') {
    if (phone.length !== 13 || !/^\+639\d{9}$/.test(phone)) {
      phoneError.value = 'Please enter a valid 10-digit number starting with 9'
      return
    }
  }

  isSubmitting.value = true

  try {
    await api.post('/contact', {
      name: formData.value.name,
      email: formData.value.email,
      phone: phone === '+63' ? '' : phone,
      user_type: formData.value.userType,
      subject: formData.value.subject,
      message: formData.value.message,
    })

    formData.value = {
      name: '',
      email: '',
      phone: '+63',
      userType: '',
      subject: '',
      message: '',
    }
    phoneError.value = ''
    showSuccessModal.value = true
  } catch (err) {
    if (err.response?.status === 422) {
      const errors = err.response.data.errors
      const firstError = Object.values(errors)[0]
      errorMessage.value = Array.isArray(firstError) ? firstError[0] : firstError
    } else {
      errorMessage.value = err.response?.data?.message || 'Failed to send message. Please try again.'
    }
  } finally {
    isSubmitting.value = false
  }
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