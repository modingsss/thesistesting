<template>
  <div class="space-y-6">
    <!-- Settings Navigation -->
    <div class="flex flex-wrap gap-2 border-b border-gray-200 pb-4">
      <button
        v-for="tab in availableTabs"
        :key="tab.id"
        @click="activeSettingsTab = tab.id"
        :class="[
          'px-4 py-2 rounded-lg text-sm font-semibold transition-all',
          activeSettingsTab === tab.id
            ? 'bg-red-600 text-white shadow-lg shadow-red-600/25'
            : 'bg-gray-100 text-gray-600 hover:bg-gray-200'
        ]"
      >
        {{ tab.label }}
      </button>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="flex items-center justify-center py-16">
      <div class="h-8 w-8 animate-spin rounded-full border-4 border-red-600 border-t-transparent"></div>
    </div>

    <!-- Profile Settings -->
    <div v-else-if="activeSettingsTab === 'profile'" class="space-y-6">
      <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Profile Information</h3>
        
        <!-- Profile Photo -->
        <div v-if="userRole !== 'owner'" class="flex items-center gap-6 mb-6 pb-6 border-b border-gray-100">
          <div class="relative">
            <div class="h-20 w-20 rounded-full bg-gradient-to-br from-red-600 to-red-700 flex items-center justify-center overflow-hidden ring-4 ring-red-100">
              <img v-if="profilePhotoUrl" :src="profilePhotoUrl" class="h-full w-full object-cover" />
              <span v-else class="text-2xl font-bold text-white">{{ userInitials }}</span>
            </div>
            <button 
              @click="$refs.photoInput.click()"
              class="absolute -bottom-1 -right-1 h-8 w-8 rounded-full bg-white border-2 border-gray-200 flex items-center justify-center text-gray-500 hover:bg-gray-50 transition-all"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </button>
            <input ref="photoInput" type="file" accept="image/*" @change="uploadPhoto" class="hidden" />
          </div>
          <div>
            <p class="text-sm font-semibold text-gray-900">Profile Photo</p>
            <p class="text-xs text-gray-500 mt-1">JPG, PNG or GIF. Max 2MB.</p>
            <button v-if="profilePhotoUrl" @click="removePhoto" class="text-xs text-red-600 hover:text-red-700 mt-2 font-medium">
              Remove Photo
            </button>
          </div>
        </div>

        <!-- Combat Sports Specialization (staff/trainers with training management access only) -->
        <div v-if="showSpecialization" class="mb-6 pb-6 border-b border-gray-100">
          <h4 class="text-sm font-bold text-gray-900 mb-3">Combat Sports Specialization</h4>
          <p class="text-xs text-gray-500 mb-3">Your specialization will be visible to members when they request training sessions.</p>
          <div class="flex flex-col sm:flex-row gap-3">
            <select
              v-model="specialization"
              class="flex-1 rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-900 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition-all"
            >
              <option value="">No specialization set</option>
              <option value="Boxing">Boxing</option>
              <option value="Muay Thai">Muay Thai</option>
              <option value="Brazilian Jiu-Jitsu (BJJ)">Brazilian Jiu-Jitsu (BJJ)</option>
              <option value="Mixed Martial Arts (MMA)">Mixed Martial Arts (MMA)</option>
              <option value="Kickboxing">Kickboxing</option>
              <option value="Wrestling">Wrestling</option>
              <option value="Judo">Judo</option>
              <option value="Karate">Karate</option>
              <option value="Taekwondo">Taekwondo</option>
              <option value="Wushu / Kung Fu">Wushu / Kung Fu</option>
              <option value="Jiu-Jitsu">Jiu-Jitsu</option>
              <option value="Arnis / Eskrima / Kali">Arnis / Eskrima / Kali</option>
              <option value="Sambo">Sambo</option>
              <option value="Capoeira">Capoeira</option>
              <option value="Silat">Silat</option>
            </select>
            <button
              type="button"
              @click="saveSpecialization"
              :disabled="savingSpecialization"
              class="px-5 py-3 bg-red-600 text-white rounded-xl font-semibold text-sm hover:bg-red-700 transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-red-600/25 whitespace-nowrap"
            >
              {{ savingSpecialization ? 'Saving...' : 'Save Specialization' }}
            </button>
          </div>
          <p v-if="specializationSaved" class="mt-2 text-xs font-semibold text-green-600">Specialization saved successfully!</p>
        </div>

        <!-- Profile Form -->
        <form @submit.prevent="saveProfile" class="space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1.5">First Name</label>
              <input v-model="profileForm.first_name" type="text" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition-all" />
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1.5">Last Name</label>
              <input v-model="profileForm.last_name" type="text" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition-all" />
            </div>
            <!-- Email with live validation -->
            <div class="group/field">
              <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                  <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                  </svg>
                </div>
                <input
                  v-model="profileForm.email"
                  @input="checkEmailDebounced"
                  type="email"
                  placeholder="your.email@gmail.com"
                  :class="[
                    'w-full pl-11 pr-11 py-3 rounded-xl border bg-white text-sm text-gray-900 placeholder-gray-400 outline-none transition-all duration-300',
                    emailError ? 'border-red-300 focus:border-red-400 focus:ring-2 focus:ring-red-100' : 'border-gray-200 focus:border-red-500 focus:ring-2 focus:ring-red-500/20'
                  ]"
                />
                <div v-if="checkingEmail" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                  <svg class="animate-spin h-4 w-4 text-red-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                </div>
                <div v-else-if="emailAvailable && profileForm.email && !emailError" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                  <svg class="h-4 w-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                </div>
                <div v-else-if="emailError && profileForm.email" class="absolute inset-y-0 right-0 pr-4 flex items-center">
                  <svg class="h-4 w-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                  </svg>
                </div>
              </div>
              <p v-if="emailError" class="mt-2 text-xs font-semibold text-red-600">{{ emailError }}</p>
              <p v-if="emailSuggestion" class="mt-1.5 text-xs text-amber-600">
                Did you mean: <button type="button" @click="applyEmailSuggestion" class="underline hover:text-amber-500 font-bold">{{ emailSuggestion }}</button>?
              </p>
            </div>
            <!-- Phone with formatting -->
            <div class="group/field">
              <label class="block text-sm font-semibold text-gray-700 mb-1.5">Phone Number</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                  <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                  </svg>
                </div>
                <input
                  v-model="profileForm.contact_number"
                  @input="formatContactNumber"
                  @paste="handleContactPaste"
                  type="tel"
                  maxlength="13"
                  placeholder="+639123456789"
                  class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-200 bg-white text-sm text-gray-900 placeholder-gray-400 outline-none transition-all duration-300 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 font-mono font-bold"
                />
              </div>
              <p v-if="profileForm.contact_number && profileForm.contact_number !== '+63' && !contactValid" class="mt-2 text-xs font-semibold text-red-600">Enter a valid PH mobile number (+639XXXXXXXXX)</p>
              <p v-else-if="contactValid" class="mt-2 text-xs font-semibold text-green-600">Valid mobile number</p>
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1.5">Date of Birth</label>
              <input v-model="profileForm.date_of_birth" type="date" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition-all" />
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1.5">Gender</label>
              <select v-model="profileForm.sex" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition-all">
                <option value="">Prefer not to say</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
              </select>
            </div>
            <div class="md:col-span-2">
              <label class="block text-sm font-semibold text-gray-700 mb-1.5">Address</label>
              <textarea v-model="profileForm.address" rows="2" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition-all resize-none" placeholder="Enter your address"></textarea>
            </div>
          </div>
          <div class="flex justify-end pt-4">
            <button type="submit" :disabled="savingProfile || !!emailError || checkingEmail" class="px-6 py-2.5 bg-red-600 text-white rounded-xl font-semibold text-sm hover:bg-red-700 transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-red-600/25">
              {{ savingProfile ? 'Saving...' : 'Save Changes' }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Security Settings -->
    <div v-else-if="activeSettingsTab === 'security'" class="space-y-6">
      <!-- Change Password -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Change Password</h3>
        <form @submit.prevent="changePassword" class="space-y-4 max-w-md">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Current Password</label>
            <input v-model="passwordForm.current_password" type="password" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition-all" />
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">New Password</label>
            <input v-model="passwordForm.password" type="password" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition-all" />
            <p class="text-xs text-gray-500 mt-1">Minimum 8 characters with uppercase, lowercase, and numbers</p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Confirm New Password</label>
            <input v-model="passwordForm.password_confirmation" type="password" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm focus:border-red-500 focus:ring-2 focus:ring-red-500/20 transition-all" />
          </div>
          <button type="submit" :disabled="savingPassword" class="px-6 py-2.5 bg-red-600 text-white rounded-xl font-semibold text-sm hover:bg-red-700 transition-all disabled:opacity-50">
            {{ savingPassword ? 'Updating...' : 'Update Password' }}
          </button>
        </form>
      </div>

      <!-- Active Sessions -->
      <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between mb-6">
          <div>
            <h3 class="text-lg font-bold text-gray-900">Active Sessions</h3>
            <p class="text-sm text-gray-500 mt-1">Manage your active login sessions</p>
          </div>
          <button @click="revokeAllSessions" class="text-sm font-semibold text-red-600 hover:text-red-700">
            Logout All Others
          </button>
        </div>
        
        <div v-if="loadingSessions" class="flex items-center justify-center py-8">
          <div class="h-6 w-6 animate-spin rounded-full border-2 border-red-600 border-t-transparent"></div>
        </div>
        
        <div v-else class="space-y-3">
          <div 
            v-for="session in activeSessions" 
            :key="session.id"
            class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100"
          >
            <div class="flex items-center gap-4">
              <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
              </div>
              <div>
                <p class="text-sm font-semibold text-gray-900">
                  {{ session.browser }} on {{ session.platform }}
                  <span v-if="session.is_current" class="ml-2 text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full">Current</span>
                </p>
                <p class="text-xs text-gray-500">{{ session.ip_address }}  -  {{ formatDate(session.last_activity_at) }}</p>
              </div>
            </div>
            <button 
              v-if="!session.is_current"
              @click="revokeSession(session.id)"
              class="text-sm font-semibold text-red-600 hover:text-red-700"
            >
              Revoke
            </button>
          </div>
          <p v-if="activeSessions.length === 0" class="text-center text-gray-500 py-8">No active sessions found</p>
        </div>
      </div>
    </div>

    <!-- Notifications Settings -->
    <div v-else-if="activeSettingsTab === 'notifications'" class="space-y-6">
      <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Notification Preferences</h3>
        
        <div class="space-y-4">
          <!-- Email Notifications -->
          <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100">
            <div>
              <p class="text-sm font-semibold text-gray-900">Email Notifications</p>
              <p class="text-xs text-gray-500 mt-0.5">Receive notifications via email</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
              <input type="checkbox" v-model="notificationForm.email_notifications" class="sr-only peer">
              <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
            </label>
          </div>

          <!-- Push Notifications -->
          <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100">
            <div>
              <p class="text-sm font-semibold text-gray-900">Push Notifications</p>
              <p class="text-xs text-gray-500 mt-0.5">Receive browser push notifications</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
              <input type="checkbox" v-model="notificationForm.push_notifications" class="sr-only peer">
              <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
            </label>
          </div>

          <!-- Announcements -->
          <div class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100">
            <div>
              <p class="text-sm font-semibold text-gray-900">Announcements</p>
              <p class="text-xs text-gray-500 mt-0.5">Get notified about new announcements</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
              <input type="checkbox" v-model="notificationForm.announcement_notifications" class="sr-only peer">
              <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
            </label>
          </div>

          <!-- Leave Requests (for HR/Employee) -->
          <div v-if="showLeaveNotifications" class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100">
            <div>
              <p class="text-sm font-semibold text-gray-900">Leave Requests</p>
              <p class="text-xs text-gray-500 mt-0.5">Get notified about leave request updates</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
              <input type="checkbox" v-model="notificationForm.leave_notifications" class="sr-only peer">
              <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
            </label>
          </div>

          <!-- Payroll (for Finance/Employee) -->
          <div v-if="showPayrollNotifications" class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100">
            <div>
              <p class="text-sm font-semibold text-gray-900">Payroll Updates</p>
              <p class="text-xs text-gray-500 mt-0.5">Get notified when payslips are available</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
              <input type="checkbox" v-model="notificationForm.payroll_notifications" class="sr-only peer">
              <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
            </label>
          </div>

          <!-- Session Reminders (for members) -->
          <div v-if="showSessionReminders" class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100">
            <div>
              <p class="text-sm font-semibold text-gray-900">Session Reminders</p>
              <p class="text-xs text-gray-500 mt-0.5">Get reminded before your training sessions</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
              <input type="checkbox" v-model="notificationForm.session_reminders" class="sr-only peer">
              <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
            </label>
          </div>

          <!-- Newsletter (for members) -->
          <div v-if="showNewsletterOption" class="flex items-center justify-between p-4 rounded-xl bg-gray-50 border border-gray-100">
            <div>
              <p class="text-sm font-semibold text-gray-900">Newsletter</p>
              <p class="text-xs text-gray-500 mt-0.5">Receive updates and promotions</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
              <input type="checkbox" v-model="notificationForm.newsletter_subscription" class="sr-only peer">
              <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-red-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-600"></div>
            </label>
          </div>
        </div>

        <div class="flex justify-end pt-6 mt-6 border-t border-gray-100">
          <button @click="saveNotifications" :disabled="savingNotifications" class="px-6 py-2.5 bg-red-600 text-white rounded-xl font-semibold text-sm hover:bg-red-700 transition-all disabled:opacity-50">
            {{ savingNotifications ? 'Saving...' : 'Save Preferences' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Danger Zone -->
    <div v-else-if="activeSettingsTab === 'danger'" class="space-y-6">
      <div class="rounded-2xl border-2 border-red-200 bg-red-50 p-6">
        <h3 class="text-lg font-bold text-red-700 mb-2">Danger Zone</h3>
        <p class="text-sm text-red-600 mb-6">These actions are irreversible. Please proceed with caution.</p>
        
        <div class="space-y-4">
          <div class="flex items-center justify-between p-4 rounded-xl bg-white border border-red-200">
            <div>
              <p class="text-sm font-semibold text-gray-900">Delete Account</p>
              <p class="text-xs text-gray-500 mt-0.5">Permanently delete your account and all associated data</p>
            </div>
            <button 
              @click="showDeleteAccountModal = true"
              class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-semibold hover:bg-red-700 transition-all"
            >
              Delete Account
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Account Modal -->
    <div v-if="showDeleteAccountModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showDeleteAccountModal = false"></div>
      <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md p-6">
        <h3 class="text-xl font-bold text-red-600 mb-4">Delete Account</h3>
        <p class="text-sm text-gray-600 mb-6">This action cannot be undone. All your data will be permanently deleted.</p>
        
        <form @submit.prevent="deleteAccount">
          <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Enter your password</label>
            <input v-model="deleteForm.password" type="password" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm" />
          </div>
          <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Type "DELETE" to confirm</label>
            <input v-model="deleteForm.confirmation" type="text" class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm" placeholder="DELETE" />
          </div>
          <div class="flex gap-3">
            <button type="button" @click="showDeleteAccountModal = false" class="flex-1 px-4 py-2.5 border border-gray-200 rounded-xl text-sm font-semibold text-gray-700 hover:bg-gray-50">
              Cancel
            </button>
            <button type="submit" :disabled="deleteForm.confirmation !== 'DELETE' || deletingAccount" class="flex-1 px-4 py-2.5 bg-red-600 text-white rounded-xl text-sm font-semibold hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed">
              {{ deletingAccount ? 'Deleting...' : 'Delete Forever' }}
            </button>
          </div>
        </form>
      </div>
    </div>

  </div>
</template>

<script>
import api, { storageUrl } from '../services/api';
import Swal from 'sweetalert2';

export default {
  name: 'SettingsPanel',
  props: {
    userRole: {
      type: String,
      default: 'employee'
    },
    showSpecialization: {
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      activeSettingsTab: 'profile',
      settings: {},
      activeSessions: [],
      
      // Forms
      profileForm: {
        first_name: '',
        last_name: '',
        email: '',
        contact_number: '',
        address: '',
        date_of_birth: '',
        sex: '',
      },
      passwordForm: {
        current_password: '',
        password: '',
        password_confirmation: '',
      },
      notificationForm: {
        email_notifications: true,
        push_notifications: true,
        announcement_notifications: true,
        leave_notifications: true,
        payroll_notifications: true,
        session_reminders: true,
        newsletter_subscription: true,
      },

      deleteForm: {
        password: '',
        confirmation: '',
      },
      
      // Email live-validation state
      checkingEmail: false,
      emailAvailable: false,
      emailError: '',
      emailSuggestion: '',
      emailDebounceTimer: null,
      originalEmail: '',

      // Phone validation state
      contactValid: false,

      // Valid email providers
      validEmailProviders: [
        'gmail.com',
        'yahoo.com', 'yahoo.com.ph', 'yahoo.co.uk', 'yahoo.co.in', 'yahoo.ca',
        'yahoo.com.au', 'yahoo.fr', 'yahoo.de', 'yahoo.es', 'yahoo.it',
        'ymail.com', 'rocketmail.com',
        'outlook.com', 'hotmail.com', 'live.com', 'msn.com',
        'outlook.ph', 'hotmail.co.uk', 'live.co.uk',
        'icloud.com', 'me.com', 'mac.com',
        'aol.com', 'aim.com',
        'protonmail.com', 'proton.me', 'pm.me',
        'zoho.com', 'zohomail.com',
        'mail.com', 'email.com', 'usa.com', 'myself.com',
        'gmx.com', 'gmx.net', 'gmx.de',
        'fastmail.com', 'fastmail.fm',
        'tutanota.com', 'tutanota.de', 'tuta.io',
        'yandex.com', 'yandex.ru',
        'inbox.com',
        'hushmail.com',
        'mailinator.com',
        'edu.ph', 'edu',
        'company.com', 'work.com',
      ],

      // Common email misspellings
      emailMisspellings: {
        'gmail.comm': 'gmail.com', 'gmail.con': 'gmail.com', 'gmail.co': 'gmail.com', 'gmail.om': 'gmail.com', 'gmail.cm': 'gmail.com',
        'gmail.coom': 'gmail.com', 'gmail.vom': 'gmail.com', 'gmail.xom': 'gmail.com', 'gmail.cim': 'gmail.com', 'gmail.coim': 'gmail.com',
        'gmail.cpm': 'gmail.com', 'gmai.com': 'gmail.com', 'gmial.com': 'gmail.com', 'gmal.com': 'gmail.com', 'gmall.com': 'gmail.com',
        'gmeil.com': 'gmail.com', 'gmaill.com': 'gmail.com', 'gamil.com': 'gmail.com', 'gnail.com': 'gmail.com', 'gmsil.com': 'gmail.com',
        'gmailcom': 'gmail.com', 'gemail.com': 'gmail.com', 'gimail.com': 'gmail.com', 'ggmail.com': 'gmail.com', 'hmail.com': 'gmail.com', 'fmail.com': 'gmail.com',
        'yahoo.comm': 'yahoo.com', 'yahoo.con': 'yahoo.com', 'yahoo.co': 'yahoo.com', 'yahoo.om': 'yahoo.com', 'yahoo.cm': 'yahoo.com',
        'yahoo.coom': 'yahoo.com', 'yaho.com': 'yahoo.com', 'yahooo.com': 'yahoo.com', 'yaoo.com': 'yahoo.com', 'yhaoo.com': 'yahoo.com',
        'yhoo.com': 'yahoo.com', 'yahocom': 'yahoo.com', 'yahho.com': 'yahoo.com', 'yahhoo.com': 'yahoo.com', 'yayoo.com': 'yahoo.com',
        'outlook.comm': 'outlook.com', 'outlook.con': 'outlook.com', 'outlook.co': 'outlook.com', 'outlook.om': 'outlook.com', 'outlook.cm': 'outlook.com',
        'outloo.com': 'outlook.com', 'outlok.com': 'outlook.com', 'outloook.com': 'outlook.com', 'outlookcom': 'outlook.com', 'otlook.com': 'outlook.com', 'outlool.com': 'outlook.com',
        'hotmail.comm': 'hotmail.com', 'hotmail.con': 'hotmail.com', 'hotmail.co': 'hotmail.com', 'hotmail.om': 'hotmail.com', 'hotmail.cm': 'hotmail.com',
        'hotmai.com': 'hotmail.com', 'hotmal.com': 'hotmail.com', 'hotmial.com': 'hotmail.com', 'hotmeil.com': 'hotmail.com', 'hotmailcom': 'hotmail.com',
        'hotmaill.com': 'hotmail.com', 'hotamil.com': 'hotmail.com', 'htmail.com': 'hotmail.com', 'homail.com': 'hotmail.com',
        'icloud.comm': 'icloud.com', 'icloud.con': 'icloud.com', 'icloud.co': 'icloud.com', 'icloud.om': 'icloud.com',
        'iclod.com': 'icloud.com', 'icoud.com': 'icloud.com', 'iclould.com': 'icloud.com',
        'live.comm': 'live.com', 'live.con': 'live.com', 'live.co': 'live.com',
      },

      // Loading states
      loading: true,
      loadingSessions: false,
      savingProfile: false,
      savingPassword: false,
      savingNotifications: false,
      savingSpecialization: false,
      specializationSaved: false,

      // Specialization
      specialization: '',

      deletingAccount: false,
      
      // Modals
      showDeleteAccountModal: false,
    };
  },
  computed: {
    availableTabs() {
      return [
        { id: 'danger', label: 'Danger Zone' },
        { id: 'notifications', label: 'Notifications' },
        { id: 'profile', label: 'Profile' },
        { id: 'security', label: 'Security' },
      ];
    },
    profilePhotoUrl() {
      return this.normalizePhotoUrl(this.settings.profile_photo);
    },
    userInitials() {
      const firstName = this.profileForm.first_name || '';
      const lastName = this.profileForm.last_name || '';
      return (firstName.charAt(0) + lastName.charAt(0)).toUpperCase() || '?';
    },
    showLeaveNotifications() {
      return ['owner', 'hr_manager', 'hr_staff', 'hr', 'employee', 'manager'].includes(this.userRole);
    },
    showPayrollNotifications() {
      return ['owner', 'finance', 'hr_manager', 'hr', 'employee', 'manager'].includes(this.userRole);
    },
    showSessionReminders() {
      return this.userRole === 'member';
    },
    showNewsletterOption() {
      return this.userRole === 'member';
    },
  },
  mounted() {
    this.loadSettings();
  },
  methods: {
    normalizePhotoUrl(photo) {
      if (!photo) return null;
      const value = String(photo);
      if (value.startsWith('http')) {
        return value;
      }
      if (value.startsWith('storage/')) {
        return storageUrl(value.replace(/^storage\//, ''));
      }
      if (value.startsWith('/storage/')) {
        return storageUrl(value.replace(/^\/storage\//, ''));
      }
      return storageUrl(value.replace(/^\/+/, ''));
    },
    // ── Email validation methods (same as Register.vue) ──────────────────
    isValidEmailFormat(email) {
      return /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(email);
    },
    getEmailDomain(email) {
      const parts = email.split('@');
      return parts.length === 2 ? parts[1].toLowerCase() : null;
    },
    isValidProvider(domain) {
      return this.validEmailProviders.includes(domain.toLowerCase());
    },
    levenshteinDistance(str1, str2) {
      const m = str1.length, n = str2.length;
      const dp = Array(m + 1).fill(null).map(() => Array(n + 1).fill(0));
      for (let i = 0; i <= m; i++) dp[i][0] = i;
      for (let j = 0; j <= n; j++) dp[0][j] = j;
      for (let i = 1; i <= m; i++) {
        for (let j = 1; j <= n; j++) {
          if (str1[i - 1] === str2[j - 1]) { dp[i][j] = dp[i - 1][j - 1]; }
          else { dp[i][j] = Math.min(dp[i - 1][j - 1] + 1, dp[i - 1][j] + 1, dp[i][j - 1] + 1); }
        }
      }
      return dp[m][n];
    },
    checkForMisspelling(domain) {
      const d = domain.toLowerCase();
      if (this.emailMisspellings[d]) return this.emailMisspellings[d];
      for (const [mis, cor] of Object.entries(this.emailMisspellings)) {
        if (d.endsWith(mis)) return d.slice(0, -mis.length) + cor;
      }
      for (const p of ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'icloud.com']) {
        if (this.levenshteinDistance(d, p) <= 2) return p;
      }
      return null;
    },
    validateEmail(email) {
      this.emailError = '';
      this.emailSuggestion = '';
      this.emailAvailable = false;
      if (!email) return { valid: false, error: '' };
      if (!this.isValidEmailFormat(email)) return { valid: false, error: 'Please enter a valid email format (name@domain.com)' };
      const domain = this.getEmailDomain(email);
      if (!domain) return { valid: false, error: 'Invalid email domain' };
      const correction = this.checkForMisspelling(domain);
      if (correction && correction !== domain) {
        const username = email.split('@')[0];
        return { valid: false, error: `${domain} appears to be misspelled`, suggestion: `${username}@${correction}` };
      }
      if (!this.isValidProvider(domain)) {
        const tld = domain.split('.').pop();
        const validTLDs = ['com','net','org','edu','gov','co','io','ph','uk','au','ca','de','fr','jp','in'];
        if (!validTLDs.includes(tld.toLowerCase())) {
          return { valid: false, error: `${domain} is not a recognized email provider.` };
        }
      }
      return { valid: true };
    },
    checkEmailDebounced() {
      this.emailError = '';
      this.emailSuggestion = '';
      this.emailAvailable = false;
      clearTimeout(this.emailDebounceTimer);
      if (!this.profileForm.email) return;
      // If user typed back their original email, mark as available and skip server check
      if (this.profileForm.email === this.originalEmail) {
        this.emailAvailable = true;
        return;
      }
      const validation = this.validateEmail(this.profileForm.email);
      if (!validation.valid) {
        this.emailError = validation.error;
        if (validation.suggestion) this.emailSuggestion = validation.suggestion;
        return;
      }
      this.emailDebounceTimer = setTimeout(() => { this.checkEmailAvailability(); }, 500);
    },
    async checkEmailAvailability() {
      if (!this.profileForm.email) return;
      if (this.profileForm.email === this.originalEmail) { this.emailAvailable = true; return; }
      const validation = this.validateEmail(this.profileForm.email);
      if (!validation.valid) return;
      this.checkingEmail = true;
      try {
        const response = await api.post('/check-email', { email: this.profileForm.email });
        if (response.data.available) {
          this.emailAvailable = true;
          this.emailError = '';
        } else {
          this.emailAvailable = false;
          this.emailError = 'This email is already registered';
        }
      } catch (error) {
        console.error('Email check error:', error);
      } finally {
        this.checkingEmail = false;
      }
    },
    applyEmailSuggestion() {
      if (this.emailSuggestion) {
        this.profileForm.email = this.emailSuggestion;
        this.emailSuggestion = '';
        this.checkEmailDebounced();
      }
    },
    // ── Phone validation methods (same as Register.vue) ──────────────────
    formatContactNumber() {
      let value = this.profileForm.contact_number;
      if (!value.startsWith('+63')) {
        if (value.startsWith('+6')) { value = '+63'; }
        else if (value.startsWith('+')) { value = '+63'; }
        else if (value.startsWith('63')) { value = '+63' + value.substring(2); }
        else if (value.startsWith('0')) { value = '+63' + value.substring(1); }
        else { value = '+63' + value.replace(/^\+?63?/, ''); }
      }
      const rest = value.substring(3).replace(/\D/g, '');
      this.profileForm.contact_number = '+63' + rest.substring(0, 10);
      this.validateContactNumber();
    },
    handleContactPaste(event) {
      event.preventDefault();
      let p = (event.clipboardData || window.clipboardData).getData('text').trim();
      if (p.startsWith('+63')) { this.profileForm.contact_number = p.substring(0, 13); }
      else if (p.startsWith('63')) { this.profileForm.contact_number = '+' + p.substring(0, 12); }
      else if (p.startsWith('0')) { this.profileForm.contact_number = '+63' + p.substring(1, 11); }
      else if (p.startsWith('9')) { this.profileForm.contact_number = '+63' + p.substring(0, 10); }
      else {
        const d = p.replace(/\D/g, '');
        if (d.startsWith('63')) { this.profileForm.contact_number = '+' + d.substring(0, 12); }
        else if (d.startsWith('0')) { this.profileForm.contact_number = '+63' + d.substring(1, 11); }
        else { this.profileForm.contact_number = '+63' + d.substring(0, 10); }
      }
      this.validateContactNumber();
    },
    validateContactNumber() {
      this.contactValid = false;
      const phone = this.profileForm.contact_number;
      if (!phone || phone.length <= 3 || !phone.startsWith('+63') || phone.length !== 13) return;
      const mobile = phone.substring(3);
      if (!mobile.startsWith('9') || !/^\d{10}$/.test(mobile)) return;
      this.contactValid = true;
    },
    // ─────────────────────────────────────────────────────────────────────
    async loadSettings() {
      try {
        this.loading = true;
        const res = await api.get('/settings');
        
        const data = res.data;
        this.settings = data.settings || {};
        
        // Populate forms
        this.profileForm = {
          first_name: data.user?.first_name || '',
          last_name: data.user?.last_name || '',
          email: data.user?.email || '',
          contact_number: data.user?.contact_number || this.settings.phone || '+63',
        };
        // Store the original email so we can skip availability check if unchanged
        this.originalEmail = this.profileForm.email;
        // Initialize phone validation state
        this.validateContactNumber();
        this.profileForm = {
          ...this.profileForm,
          address: this.settings.address || '',
          date_of_birth: data.user?.date_of_birth ? data.user.date_of_birth.split('T')[0] : '',
          sex: data.user?.sex || '',
        };
        
        this.notificationForm = {
          email_notifications: this.settings.email_notifications ?? true,
          push_notifications: this.settings.push_notifications ?? true,
          announcement_notifications: this.settings.announcement_notifications ?? true,
          leave_notifications: this.settings.leave_notifications ?? true,
          payroll_notifications: this.settings.payroll_notifications ?? true,
          session_reminders: this.settings.session_reminders ?? true,
          newsletter_subscription: this.settings.newsletter_subscription ?? true,
        };

        this.specialization = this.settings.specialization || '';
        

        
        // Load sessions after main settings
        this.loadSessions();
      } catch (error) {
        console.error('Failed to load settings:', error);
        this.showError('Failed to load settings');
      } finally {
        this.loading = false;
      }
    },
    
    async loadSessions() {
      try {
        this.loadingSessions = true;
        const res = await api.get('/settings/sessions');
        this.activeSessions = res.data.sessions || [];
      } catch (error) {
        console.error('Failed to load sessions:', error);
      } finally {
        this.loadingSessions = false;
      }
    },
    
    async saveProfile() {
      // Block save if email is being checked or has an error
      if (this.checkingEmail || this.emailError) return;
      try {
        this.savingProfile = true;
        const res = await api.put('/settings/profile', this.profileForm);
        // Emit to parent so header updates reactively without page reload
        this.$emit('profile-updated', {
          first_name: this.profileForm.first_name,
          last_name: this.profileForm.last_name,
          email: this.profileForm.email,
          contact_number: this.profileForm.contact_number,
          ...(res.data?.user || {}),
        });
        // Update originalEmail so future debounce checks won't flag their own email
        this.originalEmail = this.profileForm.email;
        this.showSuccess('Profile updated successfully');
      } catch (error) {
        this.showError(error.response?.data?.message || 'Failed to update profile');
      } finally {
        this.savingProfile = false;
      }
    },
    
    async uploadPhoto(event) {
      const file = event.target.files[0];
      if (!file) return;
      
      if (file.size > 2 * 1024 * 1024) {
        this.showError('File size must be less than 2MB');
        return;
      }
      
      const formData = new FormData();
      formData.append('photo', file);
      
      try {
        const res = await api.post('/settings/profile/photo', formData, {
          headers: { 'Content-Type': 'multipart/form-data' }
        });
        const photoValue = res.data.profile_photo_url || this.normalizePhotoUrl(res.data.profile_photo);
        this.settings.profile_photo = photoValue;
        this.$emit('photo-updated', photoValue);
        this.showSuccess('Profile photo updated');
      } catch (error) {
        this.showError(error.response?.data?.message || 'Failed to upload photo');
      }
    },
    
    async removePhoto() {
      try {
        await api.delete('/settings/profile/photo');
        this.settings.profile_photo = null;
        this.$emit('photo-updated', null);
        this.showSuccess('Profile photo removed');
      } catch (error) {
        this.showError('Failed to remove photo');
      }
    },

    async saveSpecialization() {
      try {
        this.savingSpecialization = true;
        this.specializationSaved = false;
        await api.put('/settings/specialization', { specialization: this.specialization });
        this.settings.specialization = this.specialization;
        this.specializationSaved = true;
        setTimeout(() => { this.specializationSaved = false; }, 3000);
      } catch (error) {
        this.showError('Failed to save specialization');
      } finally {
        this.savingSpecialization = false;
      }
    },
    
    async changePassword() {
      if (this.passwordForm.password !== this.passwordForm.password_confirmation) {
        this.showError('Passwords do not match');
        return;
      }
      
      try {
        this.savingPassword = true;
        await api.put('/settings/password', this.passwordForm);
        
        this.passwordForm = { current_password: '', password: '', password_confirmation: '' };
        this.showSuccess('Password changed successfully');
      } catch (error) {
        this.showError(error.response?.data?.errors?.current_password?.[0] || error.response?.data?.message || 'Failed to change password');
      } finally {
        this.savingPassword = false;
      }
    },
    
    async saveNotifications() {
      try {
        this.savingNotifications = true;
        await api.put('/settings/notifications', this.notificationForm);
        this.showSuccess('Notification preferences updated');
      } catch (error) {
        this.showError('Failed to save notification preferences');
      } finally {
        this.savingNotifications = false;
      }
    },
    

    
    async revokeSession(sessionId) {
      try {
        await api.delete(`/settings/sessions/${sessionId}`);
        this.activeSessions = this.activeSessions.filter(s => s.id !== sessionId);
        this.showSuccess('Session revoked');
      } catch (error) {
        this.showError('Failed to revoke session');
      }
    },
    
    async revokeAllSessions() {
      const result = await Swal.fire({
        title: '<span style="color: #d97706;">Logout All Sessions?</span>',
        html: '<span style="color: #6b7280;">This will log you out from all other devices</span>',
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
        showCancelButton: true,
        confirmButtonText: 'Yes, Logout All',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
        reverseButtons: true,
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' },
      });
      
      if (result.isConfirmed) {
        try {
          await api.delete('/settings/sessions');
          this.activeSessions = this.activeSessions.filter(s => s.is_current);
          this.showSuccess('All other sessions revoked');
        } catch (error) {
          this.showError('Failed to revoke sessions');
        }
      }
    },
    
    async deleteAccount() {
      try {
        this.deletingAccount = true;
        await api.delete('/settings/account', { data: this.deleteForm });
        localStorage.removeItem('token');
        this.$router.push('/login');
      } catch (error) {
        this.showError(error.response?.data?.message || 'Failed to delete account');
      } finally {
        this.deletingAccount = false;
      }
    },
    
    formatDate(date) {
      if (!date) return 'Never';
      return new Date(date).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      });
    },
    
    showSuccess(message) {
      Swal.fire({
        title: '<span style="color: #059669;">Success</span>',
        html: `<span style="color: #6b7280;">${message}</span>`,
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
        timer: 2000,
        timerProgressBar: true,
        showConfirmButton: false,
        customClass: { popup: 'rounded-2xl' },
      });
    },
    
    showError(message) {
      Swal.fire({
        title: '<span style="color: #dc2626;">Error</span>',
        html: `<span style="color: #6b7280;">${message}</span>`,
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
        confirmButtonColor: '#dc2626',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
      });
    },
    
    showInfo(message) {
      Swal.fire({
        title: '<span style="color: #3b82f6;">Coming Soon</span>',
        html: `<span style="color: #6b7280;">${message}</span>`,
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#3b82f6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        confirmButtonColor: '#dc2626',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
      });
    },
  },
};
</script>
