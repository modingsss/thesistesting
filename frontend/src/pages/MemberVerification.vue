<template>
  <div class="relative min-h-screen bg-white flex flex-col text-gray-900">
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

    <div class="relative z-10 flex-1 flex flex-col">

      <!-- ══════════════ HEADER ══════════════ -->
      <header class="sticky top-0 z-50 border-b border-gray-200/80 bg-white/70 backdrop-blur-2xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">

          <!-- Brand -->
          <div class="group flex items-center gap-2 sm:gap-3 min-w-0">
            <div class="relative flex-shrink-0">
              <div class="absolute inset-0 rounded-xl bg-red-500/20 blur-xl opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="relative grid h-9 w-9 sm:h-11 sm:w-11 place-items-center rounded-xl bg-gradient-to-br from-red-600 to-red-700 shadow-lg shadow-red-600/25 ring-1 ring-red-600/20">
                <svg class="h-4 w-4 sm:h-5 sm:w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
              </div>
            </div>
            <div class="leading-tight min-w-0">
              <div class="text-sm sm:text-lg font-black uppercase tracking-tight text-gray-900 truncate">Member Verification</div>
              <div class="hidden sm:block text-[9px] font-bold uppercase tracking-[0.3em] text-red-500">CombatPro — Identity Verification</div>
            </div>
          </div>

          <!-- Logout Button — icon-only on mobile, full on sm+ -->
          <button
            @click="logout"
            class="group/btn relative overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 p-2 sm:px-5 sm:py-2.5 text-xs sm:text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97] flex-shrink-0"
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
      </header>

      <!-- ══════════════ HERO — Welcome Section ══════════════ -->
      <section class="border-b border-gray-100 bg-gray-50/50">
        <div class="max-w-7xl mx-auto px-4 py-8 sm:py-12 sm:px-6 lg:py-16">
          <div class="flex flex-col sm:flex-row items-start gap-4 sm:gap-6">

            <!-- Icon -->
            <div class="relative flex-shrink-0">
              <div class="absolute inset-0 rounded-2xl bg-red-500/10 blur-xl"></div>
              <div class="relative grid h-12 w-12 sm:h-16 sm:w-16 place-items-center rounded-2xl bg-red-50 ring-1 ring-red-100 shadow-sm">
                <svg class="w-6 h-6 sm:w-8 sm:h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
              </div>
            </div>

            <div class="min-w-0 flex-1">
              <!-- Badge -->
              <span class="inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-3 sm:px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.3em] text-red-600 mb-3 sm:mb-4">
                <span class="relative flex h-2 w-2 flex-shrink-0">
                  <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-500 opacity-75"></span>
                  <span class="relative inline-flex h-2 w-2 rounded-full bg-red-500"></span>
                </span>
                Identity Verification
              </span>

              <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black uppercase tracking-tight text-gray-900 leading-[0.95]">
                Welcome, <span class="text-red-600">{{ memberName }}</span>
              </h1>
              <p class="text-gray-500 text-sm sm:text-lg mt-2 sm:mt-3 max-w-2xl leading-relaxed">
                Complete your identity verification to activate your member account.
              </p>

              <!-- Accent bar -->
              <div class="mt-4 sm:mt-5 h-1 w-12 sm:w-16 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
            </div>
          </div>
        </div>
      </section>

      <!-- ══════════════ STATUS BANNERS ══════════════ -->
      <section class="py-6 sm:py-8 sm:py-10" v-if="member">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-4 sm:space-y-6">

          <!-- Pending Status -->
          <div
            v-if="member.status === 'pending'"
            class="group relative overflow-hidden rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:p-6 shadow-sm transition-all duration-300 hover:shadow-lg"
          >
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-amber-400 to-transparent opacity-60"></div>
            <div class="flex items-start gap-3 sm:gap-4">
              <div class="grid h-10 w-10 sm:h-12 sm:w-12 shrink-0 place-items-center rounded-xl bg-amber-100 ring-1 ring-amber-200">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <div class="min-w-0 flex-1">
                <p class="text-amber-800 font-black uppercase tracking-tight text-base sm:text-lg">Account Pending Approval</p>
                <p class="text-gray-500 text-xs sm:text-sm mt-1">Your documents are being reviewed by our admin team.</p>
                <div class="mt-3 inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-100 px-3 sm:px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-amber-700">
                  <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse flex-shrink-0"></span>
                  Under Review
                </div>
              </div>
            </div>
          </div>

          <!-- Rejected Status -->
          <div
            v-if="member.status === 'rejected'"
            class="group relative overflow-hidden rounded-2xl border border-red-200 bg-red-50 p-4 sm:p-6 shadow-sm transition-all duration-300 hover:shadow-lg"
          >
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-60"></div>
            <div class="flex items-start gap-3 sm:gap-4">
              <div class="grid h-10 w-10 sm:h-12 sm:w-12 shrink-0 place-items-center rounded-xl bg-red-100 ring-1 ring-red-200">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <div class="min-w-0 flex-1">
                <p class="text-red-700 font-black uppercase tracking-tight text-base sm:text-lg">Account Rejected</p>
                <p class="text-gray-500 text-xs sm:text-sm mt-1">Your verification was rejected by admin.</p>

                <div class="mt-4 rounded-xl border border-red-200 bg-white p-3 sm:p-4 shadow-sm">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-red-600 mb-2">Rejection Reason</p>
                  <p class="text-gray-700 text-xs sm:text-sm italic leading-relaxed">"{{ member.rejection_reason }}"</p>
                </div>

                <p class="text-red-600 text-xs sm:text-sm font-semibold mt-3 sm:mt-4">Please upload your documents again below to resubmit.</p>
              </div>
            </div>
          </div>

          <!-- Approved Status -->
          <div
            v-if="member.status === 'approved'"
            class="group relative overflow-hidden rounded-2xl border border-green-200 bg-green-50 p-4 sm:p-6 shadow-sm transition-all duration-300 hover:shadow-lg"
          >
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-green-500 to-transparent opacity-60"></div>
            <div class="flex items-start gap-3 sm:gap-4">
              <div class="grid h-10 w-10 sm:h-12 sm:w-12 shrink-0 place-items-center rounded-xl bg-green-100 ring-1 ring-green-200">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <div class="min-w-0 flex-1">
                <p class="text-green-700 font-black uppercase tracking-tight text-base sm:text-lg">✓ Account Approved!</p>
                <p class="text-gray-500 text-xs sm:text-sm mt-1">Your member account is now active.</p>
                <div class="mt-3 inline-flex items-center gap-2 rounded-full border border-green-200 bg-green-100 px-3 sm:px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-green-700">
                  <span class="h-2 w-2 rounded-full bg-green-500 animate-pulse flex-shrink-0"></span>
                  Active
                </div>
              </div>
            </div>
          </div>

        </div>
      </section>

      <!-- ══════════════ UPLOAD SECTION ══════════════ -->
      <section v-if="member && (member.status === 'unverified' || member.status === 'rejected')" class="py-8 sm:py-12 lg:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">

          <!-- Header Card -->
          <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 lg:p-8 shadow-sm mb-4 sm:mb-8 transition-all duration-300 hover:shadow-lg">
            <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>

            <div class="flex items-start gap-3 sm:gap-4">
              <div class="grid h-10 w-10 sm:h-12 sm:w-12 shrink-0 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                <svg class="w-5 h-5 sm:w-6 sm:h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
              </div>
              <div class="min-w-0 flex-1">
                <h2 class="text-lg sm:text-2xl font-black uppercase tracking-tight text-gray-900">
                  Identity <span class="text-red-600">Verification</span>
                </h2>
                <p class="text-gray-500 text-xs sm:text-sm mt-1 sm:mt-2 leading-relaxed">
                  {{ member.status === 'rejected'
                    ? 'Your previously uploaded ID is still on file. You can submit it again or replace it below.'
                    : 'Upload your valid government ID for verification.' }}
                </p>
              </div>
            </div>
          </div>

          <!-- Upload Card -->
          <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-4 sm:p-6 lg:p-8 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

            <div class="space-y-5 sm:space-y-6">

              <!-- Valid ID Upload -->
              <div>
                <!-- Label row -->
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-4">
                  <div class="flex items-center gap-3">
                    <div class="grid h-10 w-10 sm:h-11 sm:w-11 shrink-0 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 transition-all duration-300 group-hover:bg-red-100 group-hover:ring-red-200 group-hover:scale-110">
                      <svg class="w-4 h-4 sm:w-5 sm:h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                      </svg>
                    </div>
                    <div class="min-w-0">
                      <h3 class="text-gray-900 font-bold text-sm">Valid Government ID</h3>
                      <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">Driver's License, Passport, National ID, etc.</p>
                    </div>
                  </div>
                  <span class="self-start sm:self-auto inline-flex items-center rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-red-600 flex-shrink-0">
                    Required
                  </span>
                </div>

                <!-- Upload Box -->
                <div v-if="hasValidId" class="upload-box upload-box--done">
                  <div class="flex items-center justify-center gap-2 text-red-600 mb-3">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-base sm:text-lg font-bold">✓ Valid ID Uploaded</span>
                  </div>
                  <div class="flex items-center justify-center gap-2">
                    <button @click="openIdPreview" class="file-action-btn file-action-btn--view">
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                      View
                    </button>
                    <label class="file-action-btn file-action-btn--replace cursor-pointer">
                      <input type="file" hidden @change="handleIdUpload" accept="image/*,application/pdf" />
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                      Replace
                    </label>
                  </div>
                </div>
                <label v-else class="upload-box">
                  <input
                    type="file"
                    hidden
                    @change="handleIdUpload"
                    accept="image/*,application/pdf"
                  />
                  <div class="text-center">
                    <svg class="w-10 h-10 sm:w-12 sm:h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                    </svg>
                    <p class="text-gray-500 text-sm font-semibold">Click to upload your ID</p>
                    <p class="text-gray-400 text-xs mt-1">JPG, PNG, or PDF (Max 5MB)</p>
                  </div>
                </label>
              </div>

              <!-- Submit Button -->
              <div class="text-center pt-2 sm:pt-4">
                <button
                  @click="submitVerification"
                  :disabled="!canSubmit || isSubmitting"
                  class="group/btn relative inline-flex w-full sm:w-auto items-center justify-center gap-2 sm:gap-2.5 overflow-hidden rounded-xl px-6 sm:px-10 py-3.5 sm:py-4 text-sm sm:text-base font-bold uppercase tracking-wider transition-all duration-300"
                  :class="canSubmit
                    ? 'bg-gradient-to-r from-red-600 to-red-700 text-white shadow-lg shadow-red-600/25 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]'
                    : 'bg-gray-100 text-gray-400 cursor-not-allowed border border-gray-200'"
                >
                  <div
                    v-if="canSubmit && !isSubmitting"
                    class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"
                  ></div>
                  <svg v-if="!isSubmitting" class="relative w-4 h-4 sm:w-5 sm:h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                  <svg v-else class="relative w-4 h-4 sm:w-5 sm:h-5 animate-spin text-white flex-shrink-0" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <span class="relative">{{ isSubmitting ? 'Submitting...' : 'Submit for Verification' }}</span>
                </button>

                <p v-if="!canSubmit" class="text-gray-400 text-xs sm:text-sm mt-3 sm:mt-4 font-medium">
                  Please upload your ID before submitting
                </p>
              </div>

            </div>
          </div>
        </div>
      </section>

      <!-- Spacer -->
      <div class="flex-1"></div>

      <!-- ══════════════ FOOTER ══════════════ -->
      <footer class="mt-auto border-t border-gray-200 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 lg:py-10">
          <div class="flex flex-col sm:flex-row items-center justify-between gap-3 sm:gap-4">
            <div class="text-center sm:text-left">
              <p class="text-xs sm:text-sm font-bold text-gray-400">© 2025 Combat Sports Management Platform</p>
              <p class="text-[10px] sm:text-xs text-gray-400 mt-0.5">Cavite, Philippines — All rights reserved</p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-green-200 bg-green-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-green-600 flex-shrink-0">
              <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
              All Systems Operational
            </span>
          </div>
        </div>
      </footer>

    </div>
  </div>

  <!-- ══════════════ DOCUMENT PREVIEW MODAL ══════════════ -->
  <Teleport to="body">
    <div v-if="preview.show" class="fixed inset-0 z-[9999] flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="closePreview"></div>
      <div class="relative z-10 w-full max-w-3xl bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
          <div class="flex items-center gap-3">
            <div class="grid h-9 w-9 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
              <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0" /></svg>
            </div>
            <div>
              <p class="font-black text-sm uppercase tracking-tight text-gray-900">{{ preview.label }}</p>
              <p class="text-[10px] text-gray-400 uppercase tracking-wider font-bold">Submitted Document</p>
            </div>
          </div>
          <button @click="closePreview" class="grid h-9 w-9 place-items-center rounded-xl bg-gray-100 text-gray-500 hover:bg-red-50 hover:text-red-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
          </button>
        </div>
        <div class="p-4 max-h-[75vh] overflow-auto bg-gray-50">
          <img v-if="preview.isImage" :src="preview.url" class="mx-auto max-w-full rounded-xl shadow-sm" alt="Valid ID" />
          <iframe v-else-if="preview.isPdf" :src="preview.url" class="w-full rounded-xl" style="height:70vh;" title="Valid ID" />
          <div v-else class="flex flex-col items-center justify-center py-16 text-gray-400">
            <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            <p class="font-semibold">Preview unavailable</p>
          </div>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script>
import api from '../services/api';
import Swal from 'sweetalert2';

export default {
  data() {
    return {
      member: null,
      hasValidId: false,
      isSubmitting: false,
      preview: { show: false, url: '', label: '', isImage: false, isPdf: false },
    };
  },
  computed: {
    memberName() {
      if (!this.member) return '';
      const firstName = this.member.first_name || '';
      const lastName = this.member.last_name || '';
      return `${firstName} ${lastName}`.trim();
    },
    canSubmit() {
      return this.hasValidId;
    },
  },
  async mounted() {
    try {
      const res = await api.get('/user');
      this.member = res.data;
      this.hasValidId = !!this.member.valid_id_path;

      if (this.member.status === 'approved') {
        return this.$router.push('/member/dashboard');
      }
    } catch (error) {
      console.error(error);
      this.$router.push('/login');
    }
  },
  methods: {
    getFileUrl(path) {
      if (!path) return '';
      const base = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api';
      return base.replace('/api', '') + '/storage/' + path;
    },
    openIdPreview() {
      const path = this.member?.valid_id_path;
      if (!path) return;
      const url = this.getFileUrl(path);
      const ext = path.split('.').pop().toLowerCase();
      this.preview = {
        show: true,
        url,
        label: 'Valid Government ID',
        isImage: ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext),
        isPdf: ext === 'pdf',
      };
    },
    closePreview() {
      this.preview.show = false;
    },
    async handleIdUpload(e) {
      const file = e.target.files[0];
      if (!file) return;

      try {
        const fd = new FormData();
        fd.append('valid_id', file);

        await api.post('/member/upload-id', fd);

        const res = await api.get('/user');
        this.member = res.data;
        this.hasValidId = !!this.member.valid_id_path;

        await Swal.fire({
          title: '<span style="color: #059669;">ID Uploaded Successfully</span>',
          html: '<span style="color: #6b7280;">Your valid ID has been uploaded.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });
      } catch (error) {
        await Swal.fire({
          title: '<span style="color: #dc2626;">Upload Failed</span>',
          text: error.response?.data?.message || 'Failed to upload ID.',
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

    async submitVerification() {
      const result = await Swal.fire({
        title: '<span style="color: #dc2626;">Submit for Verification?</span>',
        html: '<span style="color: #6b7280;">Are you sure you want to submit your ID for verification?</span>',
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        showCancelButton: true,
        confirmButtonText: 'Yes, Submit',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
        background: '#ffffff',
        color: '#111827',
        customClass: {
          popup: 'rounded-2xl',
          confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          cancelButton: 'rounded-xl px-6 py-2.5 font-semibold',
        },
        reverseButtons: true,
      });

      if (result.isConfirmed) {
        this.isSubmitting = true;
        try {
          await api.post('/member/submit-verification', {});

          await Swal.fire({
            title: '<span style="color: #059669;">Submitted Successfully!</span>',
            html: '<span style="color: #6b7280;">Your ID is now under review by admin.</span>',
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
            background: '#ffffff',
            color: '#111827',
            confirmButtonColor: '#dc2626',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false,
            customClass: { popup: 'rounded-2xl' },
          });

          const res = await api.get('/user');
          this.member = res.data;
          this.hasValidId = !!this.member.valid_id_path;

          if (this.member.status === 'approved') {
            this.$router.push('/member/dashboard');
          }
        } catch (error) {
          await Swal.fire({
            title: '<span style="color: #dc2626;">Submission Failed</span>',
            text: error.response?.data?.message || 'Failed to submit verification.',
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
          this.isSubmitting = false;
        }
      }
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
        customClass: {
          popup: 'rounded-2xl',
          confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
          cancelButton: 'rounded-xl px-6 py-2.5 font-semibold',
        },
        reverseButtons: true,
      });

      if (result.isConfirmed) {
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
          customClass: { popup: 'rounded-2xl' },
        });
        this.$router.push('/');
      }
    },
  },
};
</script>

<style scoped>
.upload-box {
  border: 2px dashed #e5e7eb;
  border-radius: 16px;
  min-height: 140px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.3s ease;
  padding: 20px;
  background: #fafafa;
  width: 100%;
}

@media (min-width: 640px) {
  .upload-box {
    min-height: 160px;
    padding: 24px;
  }
}

.upload-box:hover:not(.upload-box--done) {
  border-color: #fca5a5;
  background: #fef2f2;
  box-shadow: 0 4px 16px rgba(220, 38, 38, 0.08);
  transform: translateY(-2px);
}

.upload-box--done {
  border: 2px solid #fca5a5;
  border-radius: 16px;
  min-height: 140px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding: 20px;
  background: #fef2f2;
}

.file-action-btn {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 6px 14px;
  border-radius: 10px;
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  transition: all 0.2s;
}
.file-action-btn--view {
  background: #fff;
  color: #dc2626;
  border: 1px solid #fca5a5;
}
.file-action-btn--view:hover {
  background: #fef2f2;
  border-color: #f87171;
  transform: translateY(-1px);
}
.file-action-btn--replace {
  background: #f9fafb;
  color: #6b7280;
  border: 1px solid #e5e7eb;
}
.file-action-btn--replace:hover {
  background: #f3f4f6;
  border-color: #d1d5db;
  color: #374151;
  transform: translateY(-1px);
}

a,
button {
  transition: all 0.3s ease;
}

::-webkit-scrollbar {
  width: 6px;
}
::-webkit-scrollbar-track {
  background: #fafafa;
}
::-webkit-scrollbar-thumb {
  background: #e5e7eb;
  border-radius: 3px;
}
::-webkit-scrollbar-thumb:hover {
  background: #d1d5db;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}
.animate-spin {
  animation: spin 1s linear infinite;
}
</style>