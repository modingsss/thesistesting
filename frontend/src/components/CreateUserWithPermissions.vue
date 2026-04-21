<template>
  <!-- Full-screen modal backdrop -->
  <div class="fixed inset-0 z-[60] grid place-items-center p-4">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-gray-900/30 backdrop-blur-md" @click="$emit('close')"></div>

    <!-- Modal Container -->
    <div class="relative w-full max-w-5xl overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/20 max-h-[92vh] overflow-y-auto modal-scrollbar">

      <!-- ══════════════ HEADER ══════════════ -->
      <div class="sticky top-0 z-10 overflow-hidden">
        <!-- Top accent stripe -->
        <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>

        <div class="border-b border-gray-100 bg-white/95 backdrop-blur-xl px-8 py-5">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
              <div class="grid h-12 w-12 place-items-center rounded-xl bg-red-50 ring-1 ring-red-100">
                <svg class="w-6 h-6 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
              </div>
              <div>
                <h3 class="text-xl font-black uppercase tracking-tight text-gray-900">Create Staff Account</h3>
                <p class="text-sm text-gray-400 mt-0.5">Account credentials will be emailed directly to the staff member.</p>
              </div>
            </div>
            <button
              type="button"
              @click="$emit('close')"
              class="rounded-xl border border-gray-200 bg-gray-50 p-2.5 text-gray-400 transition-all duration-300 hover:bg-red-50 hover:border-red-200 hover:text-red-500 hover:rotate-90"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- ══════════════ FORM ══════════════ -->
      <form @submit.prevent="submitForm" class="p-8 space-y-8">

        <!-- Staff Information Section -->
        <div>
          <div class="flex items-center gap-3 mb-6">
            <div class="h-1 w-8 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
            <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-gray-400">Staff Information</h4>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- First Name -->
            <div>
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2">First Name <span class="text-red-500">*</span></label>
              <input
                v-model="form.first_name"
                type="text"
                required
                placeholder="Juan"
                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
              />
            </div>

            <!-- Last Name -->
            <div>
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2">Last Name <span class="text-red-500">*</span></label>
              <input
                v-model="form.last_name"
                type="text"
                required
                placeholder="Dela Cruz"
                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
              />
            </div>

            <!-- Email -->
            <div class="md:col-span-2">
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2">Email Address <span class="text-red-500">*</span></label>
              <input
                v-model="form.email"
                type="email"
                required
                placeholder="staff@example.com"
                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
              />
              <p class="text-xs text-gray-400 mt-1.5">A temporary password will be sent to this address.</p>
            </div>

            <!-- Gender -->
            <div>
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2">Gender <span class="text-red-500">*</span></label>
              <select
                v-model="form.sex"
                required
                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100 appearance-none bg-[url('data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2212%22%20height%3D%2212%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%239ca3af%22%20stroke-width%3D%222%22%3E%3Cpath%20d%3D%22M6%209l6%206%206-6%22%2F%3E%3C%2Fsvg%3E')] bg-[length:16px] bg-[right_12px_center] bg-no-repeat"
              >
                <option value="" class="text-gray-400">Select gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
              </select>
            </div>

            <!-- Role Name -->
            <div>
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2">Role Name <span class="text-red-500">*</span></label>
              <input
                v-model="form.role_name"
                type="text"
                required
                placeholder="trainer"
                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
              />
            </div>

            <div class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
              <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">RBAC Mode</p>
              <p class="mt-2 text-sm text-gray-700">Type any staff role name, then assign module permissions below.</p>
            </div>

            <!-- Salary -->
            <div>
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2">Monthly Salary (PHP)</label>
              <input
                v-model.number="form.salary"
                type="number"
                min="0"
                placeholder="0"
                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm font-mono font-bold text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
              />
            </div>

            <!-- Status -->
            <div>
              <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2">Status</label>
              <select
                v-model="form.status"
                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100 appearance-none bg-[url('data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2212%22%20height%3D%2212%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%239ca3af%22%20stroke-width%3D%222%22%3E%3Cpath%20d%3D%22M6%209l6%206%206-6%22%2F%3E%3C%2Fsvg%3E')] bg-[length:16px] bg-[right_12px_center] bg-no-repeat"
              >
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>
          </div>
        </div>

        <!-- ══════════════ DEPARTMENT PERMISSIONS ══════════════ -->
        <div>
          <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
              <div class="h-1 w-8 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
              <div>
                <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-gray-400">Module Permissions</h4>
                <p class="text-xs text-gray-400 mt-1">Use View, Manage, and Approve/Reject for each module.</p>
              </div>
            </div>
            <button
              type="button"
              @click="clearAllPermissions"
              class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold text-gray-500 shadow-sm transition-all duration-300 hover:border-red-200 hover:bg-red-50 hover:text-red-600 hover:-translate-y-0.5"
            >
              Clear All
            </button>
          </div>

          <!-- Loading -->
          <div v-if="loadingCards" class="py-16 text-center">
            <div class="mx-auto h-10 w-10 rounded-xl bg-gray-100 animate-pulse mb-3"></div>
            <p class="text-sm text-gray-400 font-medium">Loading permission cards...</p>
          </div>

          <!-- Permission Cards Grid -->
          <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div
              v-for="card in permissionCards"
              :key="card.key"
              class="group relative overflow-hidden rounded-2xl border bg-white p-5 shadow-sm transition-all duration-500"
              :class="isCardActive(card.key)
                ? 'border-red-200 bg-red-50/30 shadow-lg shadow-red-100/50'
                : 'border-gray-200 hover:border-red-100 hover:shadow-md'"
            >
              <!-- Active top glow -->
              <div
                class="pointer-events-none absolute top-0 left-4 right-4 h-px bg-gradient-to-r from-transparent via-red-500 to-transparent transition-opacity duration-500"
                :class="isCardActive(card.key) ? 'opacity-100' : 'opacity-0'"
              ></div>

              <div class="flex items-center justify-between mb-4">
                <p class="text-sm font-bold text-gray-900">{{ card.name }}</p>
                <span
                  v-if="isCardActive(card.key)"
                  class="inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.2em] text-red-600"
                >
                  <span class="h-1.5 w-1.5 rounded-full bg-red-500 animate-pulse"></span>
                  Active
                </span>
              </div>

              <div class="space-y-1">
                <label
                  v-for="perm in card.permissions"
                  :key="perm.key"
                  class="flex items-center gap-3 cursor-pointer rounded-xl px-3 py-2.5 transition-all duration-200 hover:bg-red-50/50"
                >
                  <input
                    type="checkbox"
                    :checked="isChecked(card.key, perm.key)"
                    @change="toggle(card.key, perm.key, $event.target.checked)"
                    class="h-4 w-4 rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500 focus:ring-2 focus:ring-offset-0 transition-all"
                  />
                  <span class="text-xs font-medium text-gray-600 leading-tight">{{ perm.label }}</span>
                </label>
              </div>
            </div>
          </div>

          <!-- Warning -->
          <div v-if="selectedCount === 0 && !loadingCards" class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3">
            <p class="text-xs font-semibold text-amber-700">⚠ Enable at least one View permission to create this account.</p>
          </div>
        </div>

        <!-- ══════════════ ERROR ══════════════ -->
        <div v-if="errorMessage" class="rounded-xl border border-red-200 bg-red-50 px-5 py-4">
          <p class="text-sm font-semibold text-red-700">{{ errorMessage }}</p>
        </div>

        <!-- ══════════════ ACTIONS ══════════════ -->
        <div class="flex gap-3 justify-end pt-6 border-t border-gray-100">
          <!-- Cancel (Secondary) -->
          <button
            type="button"
            @click="$emit('close')"
            class="rounded-xl border-2 border-gray-200 bg-white px-6 py-3 text-sm font-bold uppercase tracking-wider text-gray-700 transition-all duration-300 hover:border-gray-900 hover:bg-gray-900 hover:text-white hover:scale-[1.02] active:scale-[0.98]"
          >
            Cancel
          </button>

          <!-- Submit (Primary) -->
          <button
            type="submit"
            :disabled="isSubmitting || selectedCount === 0 || !form.first_name || !form.last_name || !form.email || !form.sex"
            class="group relative overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-8 py-3 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 disabled:shadow-none"
          >
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
            <span class="relative">{{ isSubmitting ? 'Creating Account...' : 'Create Account & Send Email' }}</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import api from '../services/api';

export default {
  name: 'CreateUserWithPermissions',
  emits: ['close', 'success'],
  data() {
    return {
      form: { first_name: '', last_name: '', email: '', sex: '', role_name: '', salary: '', status: 'active', permissions: {} },
      permissionCards: [],
      loadingCards: false,
      isSubmitting: false,
      errorMessage: '',
    };
  },
  computed: {
    selectedCount() {
      let count = 0;
      Object.values(this.form.permissions).forEach((actions) => {
        Object.values(actions).forEach((checked) => { if (checked) count++; });
      });
      return count;
    },
  },
  async created() { await this.loadPermissionCards(); },
  methods: {
    async loadPermissionCards() {
      this.loadingCards = true;
      try {
        const response = await api.get('/users/department-permission-matrix');
        const hiddenModuleKeys = new Set(['attendance', 'calendar_holidays']);
        const allCards = Array.isArray(response.data?.departments) ? response.data.departments : [];
        this.permissionCards = allCards.filter((card) => !hiddenModuleKeys.has(card.key));
        const init = {};
        this.permissionCards.forEach((card) => {
          const s = {};
          (card.permissions || []).forEach((p) => { s[p.key] = false; });
          init[card.key] = s;
        });
        this.form.permissions = init;
      } catch (err) {
        this.errorMessage = 'Unable to load department permissions. Please try again.';
      } finally {
        this.loadingCards = false;
      }
    },
    isChecked(cardKey, permKey) { return Boolean(this.form.permissions?.[cardKey]?.[permKey]); },
    isCardActive(cardKey) {
      const actions = this.form.permissions?.[cardKey] || {};
      return Boolean(actions.view || actions.manage || actions.approve_reject);
    },
    toggle(cardKey, permKey, checked) {
      const current = { ...(this.form.permissions?.[cardKey] || {}) };
      current[permKey] = Boolean(checked);

      if (permKey === 'manage' && checked) {
        current.view = true;
      }

      if (permKey === 'approve_reject' && checked) {
        current.view = true;
        current.manage = true;
      }

      if (permKey === 'view' && !checked) {
        current.manage = false;
        current.approve_reject = false;
      }

      if (permKey === 'manage' && !checked) {
        current.approve_reject = false;
      }

      this.form.permissions = { ...this.form.permissions, [cardKey]: current };
    },
    clearAllPermissions() {
      const cleared = {};
      this.permissionCards.forEach((card) => {
        const s = {};
        (card.permissions || []).forEach((p) => { s[p.key] = false; });
        cleared[card.key] = s;
      });
      this.form.permissions = cleared;
    },
    normalizeRoleName(roleName) {
      return String(roleName || '').trim().toLowerCase().replace(/[^a-z0-9]+/g, '_').replace(/^_+|_+$/g, '');
    },
    getSelectedPermissionIds() {
      const ids = [];
      const cardMap = Object.fromEntries(this.permissionCards.map((c) => [c.key, c]));
      Object.entries(this.form.permissions).forEach(([cardKey, actions]) => {
        const card = cardMap[cardKey];
        if (!card) return;
        (card.permissions || []).forEach((perm) => { if (actions?.[perm.key] && perm.id) ids.push(perm.id); });
      });
      return [...new Set(ids)];
    },
    async submitForm() {
      this.errorMessage = '';
      if (!this.form.first_name || !this.form.last_name || !this.form.email || !this.form.sex) {
        this.errorMessage = 'First name, last name, email, and gender are required.';
        return;
      }
      const salaryValue = Number(this.form.salary);
      if (this.form.salary === '' || this.form.salary === null || !Number.isFinite(salaryValue) || salaryValue < 0) {
        this.errorMessage = 'Please enter a valid monthly salary amount.';
        return;
      }
      if (!this.form.role_name) {
        this.errorMessage = 'Please type a role name.';
        return;
      }

      const typedRole = this.normalizeRoleName(this.form.role_name);
      const reserved = new Set(['admin', 'owner', 'member', 'member_applicant', 'platform_admin', 'super_admin']);
      if (!/^[a-z0-9_]{2,50}$/.test(typedRole) || reserved.has(typedRole)) {
        this.errorMessage = 'Role must be 2-50 chars (lowercase letters, numbers, underscore) and not reserved.';
        return;
      }
      if (this.selectedCount === 0) {
        this.errorMessage = 'Please enable at least one View permission.';
        return;
      }

      const hasModuleSelection = Object.values(this.form.permissions)
        .some((a) => Boolean(a?.view || a?.manage || a?.approve_reject));

      if (!hasModuleSelection) {
        this.errorMessage = 'Please enable at least one View permission.';
        return;
      }

      this.isSubmitting = true;
      try {
        const response = await api.post('/staff/create-with-roles', {
          first_name: this.form.first_name,
          last_name: this.form.last_name,
          email: this.form.email,
          sex: this.form.sex,
          department: null,
          position: null,
          salary: salaryValue,
          status: this.form.status,
          roles: [typedRole],
          permissions: this.getSelectedPermissionIds(),
        });
        this.$emit('success', response.data);
      } catch (error) {
        if (error.response?.data?.errors) {
          const first = Object.values(error.response.data.errors)[0];
          this.errorMessage = Array.isArray(first) ? first[0] : String(first);
        } else {
          this.errorMessage = error.response?.data?.message || 'Failed to create staff account.';
        }
      } finally {
        this.isSubmitting = false;
      }
    },
  },
};
</script>

<style scoped>
/* ═══════════════════════════════════════════════════ */
/* CombatPro Modal — Premium White Theme              */
/* ═══════════════════════════════════════════════════ */

/* Smooth transitions */
a,
button {
  transition: all 0.3s ease;
}

/* Modal scrollbar */
.modal-scrollbar::-webkit-scrollbar {
  width: 6px;
}
.modal-scrollbar::-webkit-scrollbar-track {
  background: transparent;
}
.modal-scrollbar::-webkit-scrollbar-thumb {
  background: #e5e7eb;
  border-radius: 3px;
}
.modal-scrollbar::-webkit-scrollbar-thumb:hover {
  background: #d1d5db;
}

/* Custom checkbox styling */
input[type="checkbox"] {
  cursor: pointer;
}

input[type="checkbox"]:checked {
  background-color: #dc2626;
  border-color: #dc2626;
}

/* Modal entrance animation */
@keyframes modalSlideIn {
  from {
    opacity: 0;
    transform: scale(0.95) translateY(16px);
  }
  to {
    opacity: 1;
    transform: scale(1) translateY(0);
  }
}

.fixed.inset-0 > .relative {
  animation: modalSlideIn 0.25s ease-out;
}

/* Select dropdown fix for white theme */
select option {
  background: white;
  color: #111827;
}
</style>