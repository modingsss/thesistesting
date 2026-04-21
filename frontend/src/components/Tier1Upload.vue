<template>
  <section class="py-12 lg:py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6">
      <!-- ══════════════ BACK BUTTON ══════════════ -->
      <button
        @click="$emit('back')"
        class="mb-8 inline-flex items-center gap-2.5 rounded-xl border border-gray-200 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition-all duration-300 hover:border-red-200 hover:shadow-md hover:-translate-y-0.5 hover:text-red-600"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        <span>Back to Tier Selection</span>
      </button>

      <!-- ══════════════ HEADER CARD ══════════════ -->
      <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 sm:p-8 shadow-sm mb-8 transition-all duration-300 hover:shadow-lg">
        <!-- Top accent stripe -->
        <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>

        <div class="flex items-start gap-4">
          <div class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
          </div>
          <div>
            <h2 class="text-2xl font-black uppercase tracking-tight text-gray-900">
              Tier 1 — <span class="text-red-600">Official Business Documents</span>
            </h2>
            <p class="text-gray-500 text-sm mt-2 leading-relaxed">Upload your official business documents for instant verification.</p>
          </div>
        </div>

        <div class="mt-5 rounded-xl border border-red-100 bg-red-50/50 p-4 text-sm text-gray-600">
          <strong class="text-red-600">Required:</strong> DTI, Business Permit, and Barangay Permit are mandatory.
          <strong class="text-amber-600 ml-1">SEC Registration</strong> is optional (only for corporations/partnerships).
        </div>
      </div>

      <!-- ══════════════ PROGRESS BAR ══════════════ -->
      <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm mb-8">
        <div class="flex items-center justify-between mb-3">
          <span class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Upload Progress</span>
          <span class="font-mono font-bold text-sm text-gray-900">
            {{ requiredCount }}/3
            <span class="text-gray-400 font-normal">Required</span>
            <span v-if="documents.SEC_REGISTRATION" class="ml-2 text-green-600 text-xs font-bold">+ Optional</span>
          </span>
        </div>
        <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
          <div
            class="bg-gradient-to-r from-red-600 to-red-500 h-2.5 rounded-full transition-all duration-700 ease-out shadow-[2px_0_8px_rgba(220,38,38,0.3)]"
            :style="{ width: `${(requiredCount / 3) * 100}%` }"
          ></div>
        </div>
      </div>

      <!-- ══════════════ UPLOAD GRID ══════════════ -->
      <div class="grid md:grid-cols-2 gap-6 mb-10">

        <!-- DTI Certificate -->
        <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-0.5">
          <!-- Top glow line on hover -->
          <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

          <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
              <div class="grid h-11 w-11 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 transition-all duration-300 group-hover:bg-red-100 group-hover:ring-red-200 group-hover:scale-110">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
              <div>
                <h3 class="text-gray-900 font-bold text-sm">DTI Certificate</h3>
                <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">Business Name Registration</p>
              </div>
            </div>
            <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-red-600">
              Required
            </span>
          </div>

          <div v-if="documents.DTI" class="upload-box upload-box--done">
            <div class="flex items-center justify-center gap-2 text-red-600 mb-3">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="text-sm font-bold">✓ Uploaded</span>
            </div>
            <div class="flex items-center justify-center gap-2">
              <button @click="openPreview('DTI', 'DTI Certificate')" class="file-action-btn file-action-btn--view">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                View
              </button>
              <label class="file-action-btn file-action-btn--replace cursor-pointer">
                <input type="file" hidden @change="handleFile($event, 'DTI')" accept="image/*,application/pdf" />
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                Replace
              </label>
            </div>
          </div>
          <label v-else class="upload-box">
            <input type="file" hidden @change="handleFile($event, 'DTI')" accept="image/*,application/pdf" />
            <div class="text-center">
              <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
              </svg>
              <p class="text-gray-400 text-sm font-semibold">Click to upload</p>
              <p class="text-gray-400 text-xs mt-1">JPG, PNG, or PDF</p>
            </div>
          </label>
        </div>

        <!-- Business Permit / Mayor's Permit -->
        <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-0.5">
          <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

          <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
              <div class="grid h-11 w-11 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 transition-all duration-300 group-hover:bg-red-100 group-hover:ring-red-200 group-hover:scale-110">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
              <div>
                <h3 class="text-gray-900 font-bold text-sm">Business Permit</h3>
                <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">Mayor's Permit</p>
              </div>
            </div>
            <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-red-600">
              Required
            </span>
          </div>

          <div v-if="documents.BUSINESS_PERMIT" class="upload-box upload-box--done">
            <div class="flex items-center justify-center gap-2 text-red-600 mb-3">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="text-sm font-bold">✓ Uploaded</span>
            </div>
            <div class="flex items-center justify-center gap-2">
              <button @click="openPreview('BUSINESS_PERMIT', 'Business Permit')" class="file-action-btn file-action-btn--view">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                View
              </button>
              <label class="file-action-btn file-action-btn--replace cursor-pointer">
                <input type="file" hidden @change="handleFile($event, 'BUSINESS_PERMIT')" accept="image/*,application/pdf" />
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                Replace
              </label>
            </div>
          </div>
          <label v-else class="upload-box">
            <input type="file" hidden @change="handleFile($event, 'BUSINESS_PERMIT')" accept="image/*,application/pdf" />
            <div class="text-center">
              <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
              </svg>
              <p class="text-gray-400 text-sm font-semibold">Click to upload</p>
              <p class="text-gray-400 text-xs mt-1">JPG, PNG, or PDF</p>
            </div>
          </label>
        </div>

        <!-- Barangay Business Clearance -->
        <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-0.5">
          <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

          <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
              <div class="grid h-11 w-11 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 transition-all duration-300 group-hover:bg-red-100 group-hover:ring-red-200 group-hover:scale-110">
                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
              </div>
              <div>
                <h3 class="text-gray-900 font-bold text-sm">Barangay Permit</h3>
                <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">Business Clearance</p>
              </div>
            </div>
            <span class="inline-flex items-center rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-red-600">
              Required
            </span>
          </div>

          <div v-if="documents.BARANGAY_PERMIT" class="upload-box upload-box--done">
            <div class="flex items-center justify-center gap-2 text-red-600 mb-3">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="text-sm font-bold">✓ Uploaded</span>
            </div>
            <div class="flex items-center justify-center gap-2">
              <button @click="openPreview('BARANGAY_PERMIT', 'Barangay Permit')" class="file-action-btn file-action-btn--view">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                View
              </button>
              <label class="file-action-btn file-action-btn--replace cursor-pointer">
                <input type="file" hidden @change="handleFile($event, 'BARANGAY_PERMIT')" accept="image/*,application/pdf" />
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                Replace
              </label>
            </div>
          </div>
          <label v-else class="upload-box">
            <input type="file" hidden @change="handleFile($event, 'BARANGAY_PERMIT')" accept="image/*,application/pdf" />
            <div class="text-center">
              <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
              </svg>
              <p class="text-gray-400 text-sm font-semibold">Click to upload</p>
              <p class="text-gray-400 text-xs mt-1">JPG, PNG, or PDF</p>
            </div>
          </label>
        </div>

        <!-- SEC Registration (OPTIONAL) -->
        <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-0.5">
          <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

          <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-3">
              <div class="grid h-11 w-11 place-items-center rounded-xl bg-gray-50 ring-1 ring-gray-200 transition-all duration-300 group-hover:bg-red-50 group-hover:ring-red-100 group-hover:scale-110">
                <svg class="w-5 h-5 text-gray-500 group-hover:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
              </div>
              <div>
                <h3 class="text-gray-900 font-bold text-sm">SEC Registration</h3>
                <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">For Corporations Only</p>
              </div>
            </div>
            <span class="inline-flex items-center rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-gray-500">
              Optional
            </span>
          </div>

          <div v-if="documents.SEC_REGISTRATION" class="upload-box upload-box--done">
            <div class="flex items-center justify-center gap-2 text-red-600 mb-3">
              <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              <span class="text-sm font-bold">✓ Uploaded</span>
            </div>
            <div class="flex items-center justify-center gap-2">
              <button @click="openPreview('SEC_REGISTRATION', 'SEC Registration')" class="file-action-btn file-action-btn--view">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                View
              </button>
              <label class="file-action-btn file-action-btn--replace cursor-pointer">
                <input type="file" hidden @change="handleFile($event, 'SEC_REGISTRATION')" accept="image/*,application/pdf" />
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                Replace
              </label>
            </div>
          </div>
          <label v-else class="upload-box">
            <input type="file" hidden @change="handleFile($event, 'SEC_REGISTRATION')" accept="image/*,application/pdf" />
            <div class="text-center">
              <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
              </svg>
              <p class="text-gray-400 text-sm font-semibold">Click to upload</p>
              <p class="text-gray-400 text-xs mt-1">JPG, PNG, or PDF (Optional)</p>
            </div>
          </label>
        </div>
      </div>

      <!-- ══════════════ SUBMIT BUTTON ══════════════ -->
      <div class="text-center">
        <button
          @click="submitDocuments"
          :disabled="!canSubmit"
          class="group relative inline-flex items-center justify-center gap-2.5 overflow-hidden rounded-xl px-10 py-4 text-base font-bold uppercase tracking-wider transition-all duration-300 mx-auto"
          :class="canSubmit
            ? 'bg-gradient-to-r from-red-600 to-red-700 text-white shadow-lg shadow-red-600/25 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]'
            : 'bg-gray-100 text-gray-400 cursor-not-allowed border border-gray-200'"
        >
          <!-- shimmer -->
          <div v-if="canSubmit" class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
          <svg class="relative w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span class="relative">Submit for Review</span>
        </button>
        <p v-if="!canSubmit" class="text-gray-400 text-sm mt-4 font-medium">Please upload all 3 required documents to continue</p>
      </div>
    </div>
  </section>

  <!-- ══════════════ DOCUMENT PREVIEW MODAL ══════════════ -->
  <Teleport to="body">
    <div v-if="preview.show" class="fixed inset-0 z-[9999] flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/70 backdrop-blur-sm" @click="closePreview"></div>
      <div class="relative z-10 w-full max-w-3xl bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">
          <div class="flex items-center gap-3">
            <div class="grid h-9 w-9 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
              <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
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
          <img v-if="preview.isImage" :src="preview.url" class="mx-auto max-w-full rounded-xl shadow-sm" alt="Uploaded document" />
          <iframe v-else-if="preview.isPdf" :src="preview.url" class="w-full rounded-xl" style="height:70vh;" title="PDF Document" />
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
  emits: ['back', 'submit-success'],
  data() {
    return {
      documents: {
        DTI: false,
        BUSINESS_PERMIT: false,
        BARANGAY_PERMIT: false,
        SEC_REGISTRATION: false,
      },
      filePaths: {
        DTI: null,
        BUSINESS_PERMIT: null,
        BARANGAY_PERMIT: null,
        SEC_REGISTRATION: null,
      },
      preview: { show: false, url: '', label: '', isImage: false, isPdf: false, isVideo: false },
    };
  },
  computed: {
    requiredCount() {
      let count = 0;
      if (this.documents.DTI) count++;
      if (this.documents.BUSINESS_PERMIT) count++;
      if (this.documents.BARANGAY_PERMIT) count++;
      return count;
    },
    canSubmit() {
      // Must have all 3 required documents (SEC is optional)
      return this.documents.DTI && this.documents.BUSINESS_PERMIT && this.documents.BARANGAY_PERMIT;
    },
  },
  async mounted() {
    try {
      const res = await api.get('/documents');
      const docs = res.data.documents || [];
      docs.forEach(doc => {
        if (this.documents.hasOwnProperty(doc.type)) {
          this.documents[doc.type] = true;
          this.filePaths[doc.type] = doc.file_path;
        }
      });
    } catch (e) {
      // silently ignore — fresh upload if no docs yet
    }
  },
  methods: {
    getFileUrl(path) {
      if (!path) return '';
      const base = import.meta.env.VITE_API_BASE_URL || 'http://localhost:8000/api';
      return base.replace('/api', '') + '/storage/' + path;
    },
    openPreview(type, label) {
      const path = this.filePaths[type];
      if (!path) return;
      const url = this.getFileUrl(path);
      const ext = path.split('.').pop().toLowerCase();
      this.preview = {
        show: true, url, label,
        isImage: ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext),
        isPdf: ext === 'pdf',
        isVideo: ['mp4', 'mov', 'avi', 'webm'].includes(ext),
      };
    },
    closePreview() {
      this.preview.show = false;
    },
    async handleFile(e, type) {
      const file = e.target.files[0];
      if (!file) return;

      try {
        const fd = new FormData();
        fd.append('file', file);
        fd.append('type', type);

        await api.post('/documents/upload', fd);
        this.documents[type] = true;
        const uploadRes = await api.get('/documents');
        const uploaded = (uploadRes.data.documents || []).find(d => d.type === type);
        if (uploaded) this.filePaths[type] = uploaded.file_path;

        const labels = {
          DTI: 'DTI Certificate',
          BUSINESS_PERMIT: 'Business Permit',
          BARANGAY_PERMIT: 'Barangay Permit',
          SEC_REGISTRATION: 'SEC Registration',
        };

        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">File Uploaded</span>',
          html: `<span style="color: #6b7280;">${labels[type]} uploaded successfully.</span>`,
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
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Upload Failed</span>',
          text: error.response?.data?.message || 'Failed to upload document.',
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
    async submitDocuments() {
      const result = await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
          title: '<span style="color: #dc2626;">Submit for Review?</span>',
          html: '<span style="color: #6b7280;">Are you sure you want to submit your Tier 1 documents?</span>',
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
        try {
          await api.post('/documents/submit');
          
          await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Submitted Successfully!</span>',
          html: '<span style="color: #6b7280;">Your Tier 1 documents are now under review.</span>',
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

          this.$emit('submit-success');
        } catch (error) {
          await Swal.fire({
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
            title: '<span style="color: #dc2626;">Submission Failed</span>',
            text: error.response?.data?.message || 'Failed to submit documents.',
            background: '#ffffff',
            color: '#111827',
            confirmButtonColor: '#dc2626',
            customClass: {
              popup: 'rounded-2xl',
              confirmButton: 'rounded-xl px-6 py-2.5 font-semibold',
            },
          });
        }
      }
    },
  },
};
</script>

<style scoped>
/* ═══════════════════════════════════════════════════ */
/* CombatPro Upload Box — Premium White Theme         */
/* ═══════════════════════════════════════════════════ */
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

/* Smooth transitions */
a,
button {
  transition: all 0.3s ease;
}
</style>
