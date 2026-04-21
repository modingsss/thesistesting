<template>
  <div class="relative min-h-screen bg-white text-gray-900 flex flex-col">
    <!-- ═══════════════════════════════════════════════════════════ -->
    <!-- BACKGROUND — Premium white with subtle textures           -->
    <!-- ═══════════════════════════════════════════════════════════ -->
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-b from-white via-gray-50/50 to-white"></div>

      <!-- red ambient washes -->
      <div class="absolute -top-60 left-1/3 h-[600px] w-[800px] rounded-full bg-red-500/[0.03] blur-[200px]"></div>
      <div class="absolute bottom-0 right-1/4 h-[500px] w-[600px] rounded-full bg-red-400/[0.02] blur-[180px]"></div>

      <!-- fine dot grid -->
      <div
        class="absolute inset-0 opacity-[0.025]"
        style="
          background-image: radial-gradient(circle, #DC2626 0.5px, transparent 0.5px);
          background-size: 32px 32px;
        "
      ></div>

      <!-- subtle line grid -->
      <div
        class="absolute inset-0 opacity-[0.015]"
        style="
          background-image:
            linear-gradient(rgba(0,0,0,0.1) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0,0,0,0.1) 1px, transparent 1px);
          background-size: 80px 80px;
        "
      ></div>
    </div>

    <div class="relative z-10 flex-1 flex flex-col">
      <!-- ══════════════ HEADER ══════════════ -->
      <header class="sticky top-0 z-50 border-b border-gray-200/80 bg-white/70 backdrop-blur-2xl">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6">
          <!-- Brand -->
          <div class="group flex items-center gap-3">
            <div class="relative">
              <div class="absolute inset-0 rounded-xl bg-red-500/20 blur-xl opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>
              <div class="relative grid h-11 w-11 place-items-center rounded-xl bg-gradient-to-br from-red-600 to-red-700 shadow-lg shadow-red-600/25 ring-1 ring-red-600/20">
                <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
              </div>
            </div>
            <div class="leading-tight">
              <div class="text-lg font-black uppercase tracking-tight text-gray-900">Verification</div>
              <div class="text-[9px] font-bold uppercase tracking-[0.3em] text-red-500">CombatPro  -  Training Center Onboarding</div>
            </div>
          </div>

          <!-- Logout -->
          <button
            @click="logout"
            class="group relative inline-flex items-center gap-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]"
          >
            <!-- shimmer effect -->
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
            <svg class="relative h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            <span class="relative">Logout</span>
          </button>
        </div>
      </header>

      <!-- ══════════════ HERO — Welcome Section ══════════════ -->
      <section v-if="!selectedTier" class="border-b border-gray-100 bg-gray-50/50">
        <div class="max-w-7xl mx-auto px-4 py-12 sm:px-6 lg:py-16">
          <div class="flex flex-col sm:flex-row items-start gap-6">
            <!-- Icon -->
            <div class="relative">
              <div class="absolute inset-0 rounded-2xl bg-red-500/10 blur-xl"></div>
              <div class="relative grid h-16 w-16 place-items-center rounded-2xl bg-red-50 ring-1 ring-red-100 shadow-sm">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
              </div>
            </div>

            <div>
              <!-- Badge -->
              <span class="inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.3em] text-red-600 mb-4">
                <span class="relative flex h-2 w-2">
                  <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-500 opacity-75"></span>
                  <span class="relative inline-flex h-2 w-2 rounded-full bg-red-500"></span>
                </span>
                Verification Required
              </span>

              <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black uppercase tracking-tight text-gray-900 leading-[0.95]">
                Welcome,
                <span class="text-red-600">{{ trainingCenterName }}</span>
              </h2>
              <p class="text-gray-500 text-base sm:text-lg mt-3 max-w-2xl leading-relaxed">
                Choose your verification path to activate your training center. Submitting complete documents helps speed up review.
              </p>

              <!-- Accent bar -->
              <div class="mt-5 h-1 w-16 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
            </div>
          </div>
        </div>
      </section>

      <!-- ══════════════ STATUS BANNERS ══════════════ -->
      <section class="py-8 sm:py-10" v-if="showStatusBanner">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-6">

          <!-- Pending Status -->
          <div
            v-if="trainingCenterStatus === 'pending' && hasTierSelected"
            class="group relative overflow-hidden rounded-2xl border border-amber-200 bg-amber-50 p-6 shadow-sm transition-all duration-300 hover:shadow-lg"
          >
            <!-- Top glow line -->
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-amber-400 to-transparent opacity-60"></div>

            <div class="flex items-start gap-4">
              <div class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-amber-100 ring-1 ring-amber-200">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <div>
                <p class="text-amber-800 font-black uppercase tracking-tight text-lg">Account Pending Approval</p>
                <p class="text-gray-500 text-sm mt-1">Your documents are being reviewed by our team.</p>
                <div class="mt-3 inline-flex items-center gap-2 rounded-full border border-amber-200 bg-amber-100 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-amber-700">
                  <span class="h-2 w-2 rounded-full bg-amber-500 animate-pulse"></span>
                  {{ currentTier }}
                </div>
              </div>
            </div>
          </div>

          <!-- Rejected Status -->
          <div
            v-if="trainingCenterStatus === 'rejected'"
            class="group relative overflow-hidden rounded-2xl border border-red-200 bg-red-50 p-6 shadow-sm transition-all duration-300 hover:shadow-lg"
          >
            <!-- Top glow line -->
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-60"></div>

            <div class="flex items-start gap-4">
              <div class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-red-100 ring-1 ring-red-200">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>

              <div class="flex-1">
                <p class="text-red-700 font-black uppercase tracking-tight text-lg">Account Rejected</p>
                <p class="text-gray-500 text-sm mt-1">Your verification was rejected by admin.</p>
                <div class="mt-3 inline-flex items-center gap-2 rounded-full border border-red-200 bg-red-100 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-red-700">
                  {{ currentTier }}
                </div>

                <div class="mt-5 rounded-xl border border-red-200 bg-white p-4 shadow-sm">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-red-600 mb-2">Rejection Reason</p>
                  <p class="text-gray-700 text-sm italic leading-relaxed">"{{ rejectionReason }}"</p>
                </div>

                <p class="text-red-600 text-sm font-semibold mt-4">
                  Please choose a verification tier below to resubmit your documents.
                </p>
              </div>
            </div>
          </div>

          <!-- Approved Status -->
          <div
            v-if="trainingCenterStatus === 'approved'"
            class="group relative overflow-hidden rounded-2xl border border-green-200 bg-green-50 p-6 shadow-sm transition-all duration-300 hover:shadow-lg"
          >
            <!-- Top glow line -->
            <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-green-500 to-transparent opacity-60"></div>

            <div class="flex items-start gap-4">
              <div class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-green-100 ring-1 ring-green-200">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <div>
                <p class="text-green-700 font-black uppercase tracking-tight text-lg">✓ Account Approved!</p>
                <p class="text-gray-500 text-sm mt-1">Your training center is now active.</p>
                <div class="mt-3 inline-flex items-center gap-2 rounded-full border border-green-200 bg-green-100 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-green-700">
                  <span class="h-2 w-2 rounded-full bg-green-500 animate-pulse"></span>
                  {{ currentTier }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ══════════════ TIER SELECTION ══════════════ -->
      <section v-if="showTierSelection" class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
          <!-- Section heading -->
          <div class="text-center mb-12">
            <span class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-gray-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.3em] text-gray-500 shadow-sm">
              ⚙️ Verification Path
            </span>
            <h2 class="mt-5 text-3xl sm:text-4xl lg:text-5xl font-black uppercase tracking-tight text-gray-900">
              Choose Your <span class="text-red-600">Verification</span> Path
            </h2>
            <p class="text-gray-500 text-lg mt-3 max-w-xl mx-auto">Select the verification method that fits your training center.</p>
            <div class="mt-4 mx-auto h-1 w-16 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
          </div>

          <div class="grid md:grid-cols-2 gap-6 max-w-5xl mx-auto">
            <!-- TIER 1 — Verified Business -->
            <div
              @click="selectTier('TIER_1')"
              class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-8 cursor-pointer shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1"
            >
              <!-- Top glow line on hover -->
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

              <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                  <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-red-50 ring-1 ring-red-100 transition-all duration-300 group-hover:bg-red-100 group-hover:ring-red-200 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-red-200/50">
                    <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                  </div>
                  <div>
                    <h3 class="text-xl font-black uppercase tracking-tight text-gray-900">Tier 1</h3>
                    <span class="mt-1.5 inline-flex items-center rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-red-600">
                      ✓ Verified Business
                    </span>
                  </div>
                </div>

                <svg class="w-5 h-5 text-gray-300 transition-all duration-300 group-hover:text-red-500 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </div>

              <p class="text-gray-900 font-bold mt-6 mb-3">Official Business Documents</p>
              <ul class="text-gray-500 text-sm space-y-2.5">
                <li class="flex items-center gap-3">
                  <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                  <span>DTI Certificate</span>
                </li>
                <li class="flex items-center gap-3">
                  <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                  <span>Business Permit / Mayor's Permit</span>
                </li>
                <li class="flex items-center gap-3">
                  <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                  <span>Barangay Business Clearance</span>
                </li>
              </ul>

              <!-- Accent bar -->
              <div class="mt-6 h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
            </div>

            <!-- TIER 2 — Manual Review -->
            <div
              @click="selectTier('TIER_2')"
              class="group relative overflow-hidden rounded-2xl border border-gray-200 bg-white p-8 cursor-pointer shadow-sm transition-all duration-500 hover:border-red-200 hover:shadow-xl hover:shadow-red-100/50 hover:-translate-y-1"
            >
              <!-- Top glow line on hover -->
              <div class="pointer-events-none absolute top-0 left-6 right-6 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent opacity-0 transition-opacity duration-500 group-hover:opacity-100"></div>

              <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-4">
                  <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-red-50 ring-1 ring-red-100 transition-all duration-300 group-hover:bg-red-100 group-hover:ring-red-200 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-red-200/50">
                    <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                  </div>
                  <div>
                    <h3 class="text-xl font-black uppercase tracking-tight text-gray-900">Tier 2</h3>
                    <span class="mt-1.5 inline-flex items-center rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-amber-600">
                      ⚠ Manual Review
                    </span>
                  </div>
                </div>

                <svg class="w-5 h-5 text-gray-300 transition-all duration-300 group-hover:text-red-500 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
              </div>

              <p class="text-gray-900 font-bold mt-6 mb-1">Physical Proof</p>
              <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-3">All Required</p>
              <ul class="text-gray-500 text-sm space-y-2.5">
                <li class="flex items-center gap-3">
                  <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                  <span>Video Tour + 10 Photos</span>
                </li>
                <li class="flex items-center gap-3">
                  <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                  <span>Owner ID + Selfie</span>
                </li>
                <li class="flex items-center gap-3">
                  <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                  <span>Proof of Address</span>
                </li>
              </ul>

              <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-3 text-amber-700 text-xs font-semibold">
                <strong>⏱ Note:</strong> 1–3 business days review
              </div>

              <!-- Accent bar -->
              <div class="mt-5 h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
            </div>
          </div>
        </div>
      </section>

      <!-- ══════════════ UPLOAD FORMS ══════════════ -->
      <component
        :is="currentUploadComponent"
        v-if="selectedTier"
        @back="goBack"
        @submit-success="handleSubmitSuccess"
      />

      <!-- ══════════════ FOOTER ══════════════ -->
      <footer class="mt-auto border-t border-gray-200 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 py-8 sm:py-10">
          <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-center sm:text-left">
              <p class="text-sm font-bold text-gray-400">© 2025 CombatPro</p>
              <p class="text-xs text-gray-400 mt-0.5">Cavite, Philippines  -  All rights reserved</p>
            </div>
            <span class="inline-flex items-center gap-1.5 rounded-full border border-green-200 bg-green-50 px-3 py-1 text-[10px] font-bold uppercase tracking-wider text-green-600">
              <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span>
              All Systems Operational
            </span>
          </div>
        </div>
      </footer>
    </div>
  </div>
</template>

<script>
import api from '../services/api';
import Swal from 'sweetalert2';
import Tier1Upload from '../components/Tier1Upload.vue';
import Tier2Upload from '../components/Tier2Upload.vue';

export default {
  components: {
    Tier1Upload,
    Tier2Upload,
  },
  data() {
    return {
      user: null,
      selectedTier: null,
    };
  },
  computed: {
    trainingCenterName() {
      return this.user?.training_center?.center_name || '';
    },
    trainingCenterStatus() {
      return this.user?.training_center?.status || 'draft';
    },
    rejectionReason() {
      return this.user?.training_center?.rejection_reason || 'No reason provided';
    },
    currentTier() {
      const tier = this.user?.training_center?.verification_tier;
      if (tier === 'TIER_1') return 'Tier 1 - Verified Business';
      if (tier === 'TIER_2') return 'Tier 2 - Physical Proof';
      return 'Not Selected';
    },
    hasTierSelected() {
      return this.user?.training_center?.verification_tier !== null;
    },
    showStatusBanner() {
      if (this.selectedTier) {
        return false;
      }
      if (this.trainingCenterStatus === 'pending' && this.hasTierSelected) {
        return true;
      }
      if (this.trainingCenterStatus === 'rejected') {
        return true;
      }
      if (this.trainingCenterStatus === 'approved') {
        return true;
      }
      return false;
    },
    showTierSelection() {
      if (this.selectedTier) {
        return false;
      }
      if (!this.hasTierSelected) {
        return true;
      }
      if (this.trainingCenterStatus === 'rejected') {
        return true;
      }
      return false;
    },
    currentUploadComponent() {
      if (this.selectedTier === 'TIER_1') return 'Tier1Upload';
      if (this.selectedTier === 'TIER_2') return 'Tier2Upload';
      return null;
    },
  },
  async mounted() {
    try {
      const res = await api.get('/user');
      this.user = res.data;
    } catch (error) {
      console.error(error);
      this.$router.push('/login');
    }
  },
  methods: {
    selectTier(tier) {
      this.selectedTier = tier;
    },
    goBack() {
      this.selectedTier = null;
    },
    async handleSubmitSuccess() {
      const res = await api.get('/user');
      this.user = res.data;
      this.selectedTier = null;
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
        this.$router.push('/');
      }
    },
  },
};
</script>

<style scoped>
/* ═══════════════════════════════════════════════════ */
/* CombatPro Premium White-Theme Design System        */
/* ═══════════════════════════════════════════════════ */

/* Smooth transitions */
a,
button {
  transition: all 0.3s ease;
}

/* Card hover micro-interaction */
.group:hover .group-hover\:opacity-100 {
  opacity: 1;
}

/* Custom scrollbar */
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

/* Modal backdrop animation */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.fixed.inset-0 {
  animation: fadeIn 0.25s ease-out;
}
</style>