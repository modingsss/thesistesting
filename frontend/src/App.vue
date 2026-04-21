<template>
  <FirstLoginPasswordChange 
    :open="showPasswordChangeModal"
    @password-changed="handlePasswordChanged"
  />
  <router-view />
</template>

<script>
import FirstLoginPasswordChange from './components/FirstLoginPasswordChange.vue';
import api from './services/api';

export default {
  name: 'App',
  components: {
    FirstLoginPasswordChange,
  },
  data() {
    return {
      showPasswordChangeModal: false,
      user: null,
    };
  },
  mounted() {
    // Check for password change requirement when route changes
    this.$watch(() => this.$route.path, () => {
      this.checkPasswordChangeRequirement();
    });
    
    // Initial check on mount
    this.checkPasswordChangeRequirement();
  },
  methods: {
    async checkPasswordChangeRequirement() {
      // Don't run checks on public/auth pages.
      const excludedRoutes = ['/', '/login', '/register', '/register/member', '/forgot-password', '/contact', '/member/verification'];
      const isExcludedRoute = excludedRoutes.some((route) => {
        if (route === '/') return this.$route.path === '/';
        return this.$route.path.startsWith(route);
      });
      
      if (isExcludedRoute) {
        return; // Don't show on login/auth pages
      }

      // No authenticated session -> do not call /user and avoid 401 noise on public navigation.
      const token = localStorage.getItem('token') || localStorage.getItem('member_token');
      if (!token) {
        return;
      }
      
      // Check if modal is already showing
      if (this.showPasswordChangeModal) {
        return;
      }
      
      try {
        // Fetch user data from API to check actual password_changed_at status
        const response = await api.get('/user');
        this.user = response.data;
        
        // Show modal ONLY for owner-created staff accounts on true first-login.
        const isOwnerCreatedStaff =
          !this.user.is_admin
          && this.user.role !== 'owner'
          && this.user.role !== 'member'
          && this.user.created_by_user_id !== null;
        
        if (isOwnerCreatedStaff && this.user.password_changed_at === null) {
          this.showPasswordChangeModal = true;
        }
      } catch (error) {
        // Token might be invalid or user not authenticated - that's okay
        // Modal will show next time token is valid
        console.debug('Could not fetch user data:', error.message);
      }
    },
    handlePasswordChanged() {
      this.showPasswordChangeModal = false;
    },
  },
};
</script>