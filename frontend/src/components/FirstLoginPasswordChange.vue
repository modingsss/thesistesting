<template>
  <!-- Modal: CANNOT be dismissed by clicking outside or pressing Escape -->
  <div v-if="isOpen" class="fixed inset-0 z-[60] grid place-items-center p-4">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-gray-900/30 backdrop-blur-md" @click.self="preventDismiss"></div>

    <!-- Modal Container -->
    <div
      class="relative w-full max-w-md overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/20"
      @keydown.esc="preventDismiss"
    >
      <!-- Top accent stripe -->
      <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>

      <!-- Header -->
      <div class="px-8 pt-8 pb-2 text-center">
        <div class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-red-50 ring-1 ring-red-100 mb-5">
          <svg class="h-7 w-7 text-red-600" viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
        </div>
        <h2 class="text-2xl font-black uppercase tracking-tight text-gray-900">Change Your Password</h2>
        <p class="text-sm text-gray-500 mt-2 leading-relaxed">This is your first login. Please set a new password for your account.</p>
        <!-- Accent bar -->
        <div class="mt-4 mx-auto h-1 w-12 rounded-full bg-gradient-to-r from-red-500 to-red-500/0"></div>
      </div>

      <!-- Form -->
      <form @submit.prevent="changePassword" class="px-8 pb-8 pt-4 space-y-5">
        <!-- Current Password -->
        <div>
          <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2">Temporary Password *</label>
          <div class="relative">
            <input
              v-model="formData.current_password"
              :type="showCurrentPassword ? 'text' : 'password'"
              required
              class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
              placeholder="Enter the password you received"
            />
            <button
              type="button"
              @click="showCurrentPassword = !showCurrentPassword"
              class="absolute right-3 top-1/2 -translate-y-1/2 grid h-8 w-8 place-items-center rounded-lg text-gray-400 transition-all hover:bg-gray-100 hover:text-gray-600"
            >
              <svg v-if="!showCurrentPassword" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
              <svg v-else class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
              </svg>
            </button>
          </div>
        </div>

        <!-- New Password -->
        <div>
          <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2">New Password * <span class="text-gray-300 normal-case tracking-normal">(Min 8 chars, 1 uppercase)</span></label>
          <div class="relative">
            <input
              v-model="formData.new_password"
              :type="showNewPassword ? 'text' : 'password'"
              required
              minlength="8"
              class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
              placeholder="Enter your new password"
            />
            <button
              type="button"
              @click="showNewPassword = !showNewPassword"
              class="absolute right-3 top-1/2 -translate-y-1/2 grid h-8 w-8 place-items-center rounded-lg text-gray-400 transition-all hover:bg-gray-100 hover:text-gray-600"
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
        </div>

        <!-- Confirm Password -->
        <div>
          <label class="block text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-2">Confirm Password *</label>
          <div class="relative">
            <input
              v-model="formData.password_confirmation"
              :type="showConfirmPassword ? 'text' : 'password'"
              required
              minlength="8"
              class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none transition-all duration-300 focus:border-red-400 focus:ring-4 focus:ring-red-100"
              placeholder="Confirm your new password"
            />
            <button
              type="button"
              @click="showConfirmPassword = !showConfirmPassword"
              class="absolute right-3 top-1/2 -translate-y-1/2 grid h-8 w-8 place-items-center rounded-lg text-gray-400 transition-all hover:bg-gray-100 hover:text-gray-600"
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

        <!-- Submit Button -->
        <button
          type="submit"
          :disabled="isLoading"
          class="group relative w-full mt-2 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 py-3.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.02] active:scale-[0.98] disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:scale-100"
        >
          <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover:translate-x-[200%] transition-transform duration-700"></div>
          <span class="relative">{{ isLoading ? 'Setting Password...' : 'Set Password' }}</span>
        </button>
      </form>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2';

const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL || 'http://localhost:8000/api',
});

// Add auth token to all requests
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default {
  props: {
    open: {
      type: Boolean,
      default: false,
    },
  },
  data() {
    return {
      isOpen: this.open,
      isLoading: false,
      formData: {
        current_password: '',
        new_password: '',
        password_confirmation: '',
      },
      showCurrentPassword: false,
      showNewPassword: false,
      showConfirmPassword: false,
    };
  },
  watch: {
    open(newVal) {
      this.isOpen = newVal;
    },
  },
  methods: {
    async changePassword() {
      // Validate passwords match
      if (this.formData.new_password !== this.formData.password_confirmation) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Password Mismatch</span>',
          html: '<span style="color: #6b7280;">New password and confirmation password do not match.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      // Validate password format
      if (this.formData.new_password.length < 8) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Invalid Password</span>',
          html: '<span style="color: #6b7280;">Password must be at least <strong>8 characters</strong> long.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      if (!/[A-Z]/.test(this.formData.new_password)) {
        await Swal.fire({
          title: '<span style="color: #d97706;">Invalid Password</span>',
          html: '<span style="color: #6b7280;">Password must contain at least one <strong>uppercase letter</strong>.</span>',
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
        const response = await api.post('/change-password-first-login', {
          current_password: this.formData.current_password,
          new_password: this.formData.new_password,
          password_confirmation: this.formData.password_confirmation,
        });

        await Swal.fire({
          title: '<span style="color: #059669;">Password Changed!</span>',
          html: '<span style="color: #6b7280;">Your password has been updated successfully. You can now use your new password to log in.</span>',
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });

        this.$emit('password-changed');
        this.isOpen = false;
        this.resetForm();
      } catch (error) {
        let errorMessage = 'Failed to change password.';
        if (error.response?.data?.message) {
          errorMessage = error.response.data.message;
        } else if (error.response?.data?.errors) {
          const errorValues = Object.values(error.response.data.errors);
          errorMessage = errorValues.length ? errorValues[0][0] : errorMessage;
        }

        await Swal.fire({
          title: '<span style="color: #dc2626;">Password Change Failed</span>',
          text: errorMessage,
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.isLoading = false;
      }
    },

    resetForm() {
      this.formData = {
        current_password: '',
        new_password: '',
        password_confirmation: '',
      };
      this.showCurrentPassword = false;
      this.showNewPassword = false;
      this.showConfirmPassword = false;
    },

    preventDismiss(event) {
      // Prevent closing modal by clicking outside or Escape key
      // Modal can ONLY be closed by successfully changing password
      event.stopPropagation();
    },
  },
};
</script>

<style scoped>
/* Smooth transitions */
a,
button {
  transition: all 0.3s ease;
}

/* Modal entrance animation */
@keyframes modalIn {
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
  animation: modalIn 0.25s ease-out;
}
</style>
