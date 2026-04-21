<template>
  <section class="py-12 lg:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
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
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
            </svg>
          </div>
          <div>
            <h2 class="text-2xl font-black uppercase tracking-tight text-gray-900">
              Tier 2 — <span class="text-red-600">Physical Proof of Existence</span>
            </h2>
            <p class="text-gray-500 text-sm mt-2 leading-relaxed">Complete all 4 requirements below to verify your training center. This will require manual admin review.</p>
          </div>
        </div>
      </div>

      <!-- ══════════════ PROGRESS BAR ══════════════ -->
      <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm mb-8">
        <div class="flex items-center justify-between mb-3">
          <span class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Completion Progress</span>
          <span class="font-mono font-bold text-sm text-gray-900">
            {{ completedSteps }}/4
            <span class="text-gray-400 font-normal">Requirements Complete</span>
          </span>
        </div>
        <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
          <div
            class="bg-gradient-to-r from-red-600 to-red-500 h-2.5 rounded-full transition-all duration-700 ease-out shadow-[2px_0_8px_rgba(220,38,38,0.3)]"
            :style="{ width: `${(completedSteps / 4) * 100}%` }"
          ></div>
        </div>
      </div>

      <!-- ══════════════ REQUIREMENT 1: Video Tour ══════════════ -->
      <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 mb-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
        <!-- Top glow line on hover -->
        <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

        <div class="flex items-center justify-between mb-5">
          <div class="flex items-center gap-3">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 transition-all duration-300 group-hover:bg-red-100 group-hover:ring-red-200 group-hover:scale-110">
              <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
              </svg>
            </div>
            <div>
              <h3 class="text-gray-900 font-bold">1. Video Tour (45 sec - 2 min)</h3>
              <p class="text-gray-400 text-xs mt-0.5">Voice-over required: "This is [Training Center Name] located at [Address], Cavite..."</p>
            </div>
          </div>
          <div v-if="documents.VIDEO_TOUR" class="grid h-8 w-8 place-items-center rounded-full bg-green-100 ring-1 ring-green-200">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
          </div>
        </div>

        <label class="upload-box" :class="{ 'upload-box--done': documents.VIDEO_TOUR }">
        <div v-if="documents.VIDEO_TOUR" class="upload-box upload-box--done">
          <div class="flex items-center justify-center gap-2 text-red-600 mb-3">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <span class="text-lg font-bold">✓ Video Uploaded</span>
          </div>
          <div class="flex items-center justify-center gap-2">
            <button @click="openPreview('VIDEO_TOUR', 'Video Tour')" class="file-action-btn file-action-btn--view">
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
              View
            </button>
            <label class="file-action-btn file-action-btn--replace cursor-pointer">
              <input type="file" hidden @change="handleFile($event, 'VIDEO_TOUR')" accept="video/*" />
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
              Replace
            </label>
          </div>
        </div>
        <label v-else class="upload-box">
          <input type="file" hidden @change="handleFile($event, 'VIDEO_TOUR')" accept="video/*" />
          <div class="text-center">
            <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
            </svg>
            <p class="text-gray-400 text-sm font-semibold">Click to upload video</p>
            <p class="text-gray-400 text-xs mt-1">MP4, MOV, or AVI (Max 100MB)</p>
          </div>
        </label>
        </label>

        <div class="mt-5 rounded-xl border border-red-100 bg-red-50/50 p-4 text-sm text-gray-600">
          <strong class="text-red-600">Requirements:</strong> Must show exterior signage + interior training area + students training. Include voice-over stating training center name and address.
        </div>
      </div>

      <!-- ══════════════ REQUIREMENT 2: Photo Gallery ══════════════ -->
      <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 mb-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
        <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

        <div class="flex items-center justify-between mb-5">
          <div class="flex items-center gap-3">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 transition-all duration-300 group-hover:bg-red-100 group-hover:ring-red-200 group-hover:scale-110">
              <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
            <div>
              <h3 class="text-gray-900 font-bold">2. Photo Gallery (Exactly 10 Photos)</h3>
              <p class="text-gray-400 text-xs mt-0.5">High-quality photos with timestamp</p>
            </div>
          </div>
          <div class="flex items-center gap-2">
            <span class="font-mono font-bold text-sm text-gray-900">{{ photoCount }}<span class="text-gray-400">/10</span></span>
            <div v-if="photoCount === 10" class="grid h-8 w-8 place-items-center rounded-full bg-green-100 ring-1 ring-green-200">
              <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
              </svg>
            </div>
          </div>
        </div>

        <div v-if="photoCount < 10" class="mb-5">
          <label class="upload-box cursor-pointer">
            <input type="file" hidden @change="handlePhotoUpload" accept="image/*" />
            <div class="text-center">
              <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
              <p class="text-gray-400 text-sm font-semibold">Click to add photo</p>
              <p class="text-gray-400 text-xs mt-1">{{ 10 - photoCount }} more needed</p>
            </div>
          </label>
        </div>

        <!-- Photo Grid -->
        <div v-if="uploadedPhotos.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3 mt-4">
          <div v-for="(photo, index) in uploadedPhotos" :key="index" class="group/photo relative rounded-xl overflow-hidden border border-gray-200 shadow-sm transition-all duration-300 hover:shadow-md hover:border-red-200 hover:-translate-y-0.5">
            <img :src="getPhotoUrl(photo.path)" class="w-full h-24 object-cover" />
            <button
              @click="deletePhoto(photo.path)"
              class="absolute top-1.5 right-1.5 grid h-6 w-6 place-items-center rounded-lg bg-red-600 text-white opacity-0 group-hover/photo:opacity-100 transition-all duration-200 hover:bg-red-700 hover:scale-110"
            >
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
            <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black/50 to-transparent px-2 py-1">
              <div class="text-[10px] font-bold text-white/80 text-center">Photo {{ index + 1 }}</div>
            </div>
          </div>
        </div>

        <div class="mt-5 rounded-xl border border-red-100 bg-red-50/50 p-4 text-sm text-gray-600">
          <strong class="text-red-600">Required Photos:</strong> Exterior with signage + street view + interior training area + equipment + ongoing class with students + coach with students
        </div>
      </div>

      <!-- ══════════════ REQUIREMENT 3: Owner ID & Selfie ══════════════ -->
      <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 mb-6 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
        <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

        <div class="flex items-center justify-between mb-5">
          <div class="flex items-center gap-3">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 transition-all duration-300 group-hover:bg-red-100 group-hover:ring-red-200 group-hover:scale-110">
              <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
              </svg>
            </div>
            <div>
              <h3 class="text-gray-900 font-bold">3. Owner Identification</h3>
              <p class="text-gray-400 text-xs mt-0.5">Government ID + Selfie holding ID beside training center signage</p>
            </div>
          </div>
          <div v-if="documents.OWNER_ID && documents.OWNER_SELFIE" class="grid h-8 w-8 place-items-center rounded-full bg-green-100 ring-1 ring-green-200">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
          </div>
        </div>

        <div class="grid md:grid-cols-2 gap-5">
          <!-- Government ID -->
          <div>
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-3">Government ID</p>
            <label class="upload-box" :class="{ 'upload-box--done': documents.OWNER_ID }">
              <div v-if="documents.OWNER_ID" class="upload-box upload-box--done">
                <svg class="w-9 h-9 text-red-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span class="text-sm text-red-600 font-bold mb-3">✓ ID Uploaded</span>
                <div class="flex items-center justify-center gap-2">
                  <button @click="openPreview('OWNER_ID', 'Owner Government ID')" class="file-action-btn file-action-btn--view">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    View
                  </button>
                  <label class="file-action-btn file-action-btn--replace cursor-pointer">
                    <input type="file" hidden @change="handleFile($event, 'OWNER_ID')" accept="image/*" />
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                    Replace
                  </label>
                </div>
              </div>
              <label v-else class="upload-box">
                <input type="file" hidden @change="handleFile($event, 'OWNER_ID')" accept="image/*" />
                <div class="text-center">
                  <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                  <p class="text-gray-400 text-sm font-semibold">Upload ID</p>
                </div>
              </label>
            </label>
          </div>

          <!-- Selfie with ID -->
          <div>
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-3">Selfie with ID & Signature</p>
            <label class="upload-box" :class="{ 'upload-box--done': documents.OWNER_SELFIE }">
              <div v-if="documents.OWNER_SELFIE" class="upload-box upload-box--done">
                <svg class="w-9 h-9 text-red-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span class="text-sm text-red-600 font-bold mb-3">✓ Selfie Uploaded</span>
                <div class="flex items-center justify-center gap-2">
                  <button @click="openPreview('OWNER_SELFIE', 'Owner Selfie')" class="file-action-btn file-action-btn--view">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    View
                  </button>
                  <label class="file-action-btn file-action-btn--replace cursor-pointer">
                    <input type="file" hidden @change="handleFile($event, 'OWNER_SELFIE')" accept="image/*" />
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                    Replace
                  </label>
                </div>
              </div>
              <label v-else class="upload-box">
                <input type="file" hidden @change="handleFile($event, 'OWNER_SELFIE')" accept="image/*" />
                <div class="text-center">
                  <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                  <p class="text-gray-400 text-sm font-semibold">Upload Selfie</p>
                </div>
              </label>
            </label>
          </div>
        </div>
      </div>

      <!-- ══════════════ REQUIREMENT 4: Proof of Address ══════════════ -->
      <div class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-6 mb-10 shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50">
        <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

        <div class="flex items-center justify-between mb-5">
          <div class="flex items-center gap-3">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100 transition-all duration-300 group-hover:bg-red-100 group-hover:ring-red-200 group-hover:scale-110">
              <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </div>
            <div>
              <h3 class="text-gray-900 font-bold">4. Proof of Address</h3>
              <p class="text-gray-400 text-xs mt-0.5">Barangay Certificate / Utility Bill / Lease Contract</p>
            </div>
          </div>
          <div v-if="documents.PROOF_OF_ADDRESS" class="grid h-8 w-8 place-items-center rounded-full bg-green-100 ring-1 ring-green-200">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
            </svg>
          </div>
        </div>

        <div v-if="documents.PROOF_OF_ADDRESS" class="upload-box upload-box--done">
            <div class="flex items-center justify-center gap-2 text-red-600 mb-3">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
              <span class="text-lg font-bold">✓ Proof of Address Uploaded</span>
            </div>
            <div class="flex items-center justify-center gap-2">
              <button @click="openPreview('PROOF_OF_ADDRESS', 'Proof of Address')" class="file-action-btn file-action-btn--view">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                View
              </button>
              <label class="file-action-btn file-action-btn--replace cursor-pointer">
                <input type="file" hidden @change="handleFile($event, 'PROOF_OF_ADDRESS')" accept="image/*,application/pdf" />
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                Replace
              </label>
            </div>
        </div>
        <label v-else class="upload-box">
            <input type="file" hidden @change="handleFile($event, 'PROOF_OF_ADDRESS')" accept="image/*,application/pdf" />
            <div class="text-center">
              <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
              </svg>
              <p class="text-gray-400 text-sm font-semibold">Click to upload</p>
              <p class="text-gray-400 text-xs mt-1">JPG, PNG, or PDF</p>
            </div>
        </label>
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
          <span class="relative">Submit for Manual Review</span>
        </button>

        <p v-if="!canSubmit" class="text-gray-400 text-sm mt-4 font-medium">
          Complete all 4 requirements to submit
          <span class="font-mono font-bold text-gray-500">({{ completedSteps }}/4 done)</span>
        </p>
        <p v-else class="mt-4">
          <span class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-amber-600">
            <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse"></span>
            1–3 business days manual review
          </span>
        </p>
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
          <video v-else-if="preview.isVideo" :src="preview.url" controls class="w-full rounded-xl" />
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
        VIDEO_TOUR: false,
        PHOTO_GALLERY: false,
        OWNER_ID: false,
        OWNER_SELFIE: false,
        PROOF_OF_ADDRESS: false,
      },
      uploadedPhotos: [],
      filePaths: { VIDEO_TOUR: null, OWNER_ID: null, OWNER_SELFIE: null, PROOF_OF_ADDRESS: null },
      preview: { show: false, url: '', label: '', isImage: false, isPdf: false, isVideo: false },
    };
  },
  computed: {
    photoCount() {
      return this.uploadedPhotos.length;
    },
    completedSteps() {
      let count = 0;
      if (this.documents.VIDEO_TOUR) count++;
      if (this.photoCount === 10) count++;
      if (this.documents.OWNER_ID && this.documents.OWNER_SELFIE) count++;
      if (this.documents.PROOF_OF_ADDRESS) count++;
      return count;
    },
    canSubmit() {
      return this.completedSteps === 4;
    },
  },
  async mounted() {
    try {
      const res = await api.get('/documents');
      const docs = res.data.documents || [];
      docs.forEach(doc => {
        if (this.documents.hasOwnProperty(doc.type)) {
          this.documents[doc.type] = true;
          if (this.filePaths.hasOwnProperty(doc.type)) {
            this.filePaths[doc.type] = doc.file_path;
          }
        }
        if (doc.type === 'PHOTO_GALLERY' && doc.metadata?.photos) {
          this.uploadedPhotos = doc.metadata.photos;
          if (this.uploadedPhotos.length === 10) {
            this.documents.PHOTO_GALLERY = true;
          }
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
    getPhotoUrl(path) {
      return this.getFileUrl(path);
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
        if (this.filePaths.hasOwnProperty(type)) {
          const uploadRes = await api.get('/documents');
          const uploaded = (uploadRes.data.documents || []).find(d => d.type === type);
          if (uploaded) this.filePaths[type] = uploaded.file_path;
        }

        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Uploaded Successfully</span>',
          html: `<span style="color: #6b7280;">${this.getDocumentLabel(type)} has been uploaded.</span>`,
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
          text: error.response?.data?.message || 'Failed to upload file.',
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
    async handlePhotoUpload(e) {
      const file = e.target.files[0];
      if (!file) return;

      if (this.photoCount >= 10) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Maximum Reached</span>',
          html: '<span style="color: #6b7280;">You can only upload exactly 10 photos.</span>',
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

      try {
        const fd = new FormData();
        fd.append('file', file);
        fd.append('type', 'PHOTO_GALLERY');

        const res = await api.post('/documents/upload', fd);
        
        this.uploadedPhotos.push({
          path: res.data.path,
          timestamp: new Date().toISOString(),
        });

        if (this.photoCount === 10) {
          this.documents.PHOTO_GALLERY = true;
        }

        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Photo Added</span>',
          html: `<span style="color: #6b7280;">Photo ${this.photoCount}/10 uploaded successfully.</span>`,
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
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Upload Failed</span>',
          text: error.response?.data?.message || 'Failed to upload photo.',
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
    async deletePhoto(photoPath) {
      const result = await Swal.fire({
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
        title: '<span style="color: #d97706;">Delete Photo?</span>',
        html: '<span style="color: #6b7280;">Are you sure you want to remove this photo?</span>',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete',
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
          await api.post('/documents/delete-photo', { photo_path: photoPath });
          
          this.uploadedPhotos = this.uploadedPhotos.filter(p => p.path !== photoPath);
          
          if (this.photoCount < 10) {
            this.documents.PHOTO_GALLERY = false;
          }

          await Swal.fire({
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
            title: '<span style="color: #059669;">Photo Deleted</span>',
            html: '<span style="color: #6b7280;">Photo removed successfully.</span>',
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
        } catch (error) {
          await Swal.fire({
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
            title: '<span style="color: #dc2626;">Deletion Failed</span>',
            html: '<span style="color: #6b7280;">Failed to delete photo.</span>',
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
    getDocumentLabel(type) {
      const labels = {
        VIDEO_TOUR: 'Video Tour',
        OWNER_ID: 'Owner Government ID',
        OWNER_SELFIE: 'Owner Selfie',
        PROOF_OF_ADDRESS: 'Proof of Address',
      };
      return labels[type] || type;
    },
    async submitDocuments() {
      const result = await Swal.fire({
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        title: '<span style="color: #dc2626;">Submit for Manual Review?</span>',
        html: `
          <p style="color: #6b7280;">Your Tier 2 submission will be manually reviewed by our admin team.</p>
          <p style="color: #d97706; margin-top: 12px;">This may take 1-3 business days.</p>
        `,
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
            html: '<span style="color: #6b7280;">Your Tier 2 documents are now under manual review.</span>',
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
