<template>
  <div class="min-h-screen overflow-x-hidden bg-[#f8f9fc]">
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
      <div class="absolute -top-40 right-1/4 h-[500px] w-[600px] rounded-full bg-red-500/[0.04] blur-[160px]"></div>
      <div class="absolute bottom-0 left-1/3 h-[400px] w-[500px] rounded-full bg-blue-400/[0.03] blur-[140px]"></div>
    </div>

    <Transition
      enter-active-class="transition duration-200 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition duration-150 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="sidebarOpen"
        class="fixed inset-0 z-30 bg-gray-900/50 backdrop-blur-sm lg:hidden"
        @click="sidebarOpen = false"
      ></div>
    </Transition>

    <aside
      :class="[
        'fixed inset-y-0 left-0 z-40 w-64 bg-gray-950 shadow-2xl shadow-black/30 transform transition-transform duration-300 ease-in-out',
        sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
      ]"
    >
      <div class="flex h-full flex-col relative overflow-hidden">
        <div class="pointer-events-none absolute -top-24 -left-24 h-48 w-48 rounded-full bg-red-600/10 blur-[80px]"></div>
        <div class="pointer-events-none absolute -bottom-20 -right-20 h-40 w-40 rounded-full bg-red-500/5 blur-[60px]"></div>

        <div class="relative flex h-[72px] items-center gap-3 border-b border-white/[0.06] px-5">
          <div class="grid h-10 w-10 place-items-center rounded-xl bg-gradient-to-br from-red-500 to-red-700 shadow-lg shadow-red-600/30 ring-1 ring-white/10">
            <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1v-3z" />
            </svg>
          </div>
          <div class="flex-1 min-w-0">
            <div class="text-sm font-black tracking-tight text-white">COMBATPRO</div>
            <div class="text-[8px] font-bold uppercase tracking-[0.3em] text-red-400">{{ sidebarPortalLabel }}</div>
          </div>
          <button
            @click="sidebarOpen = false"
            class="lg:hidden grid h-8 w-8 place-items-center rounded-lg text-gray-400 hover:text-white hover:bg-white/10 transition-all"
          >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <nav class="sidebar-nav flex flex-col flex-1 space-y-1 overflow-y-auto p-3">
          <div v-for="tab in navTabs" :key="tab.key" class="space-y-1 flex flex-col">
            <button
              @click="onSidebarTabClick(tab)"
              :class="[
                'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
                isSidebarTabActive(tab)
                  ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <svg class="h-5 w-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="tab.icon" />
              </svg>
              <span class="truncate flex-1 text-left">{{ tab.label }}</span>
              <svg
                v-if="tab.key === 'employee-management' || tab.key === 'finance' || tab.key === 'frontdesk'"
                class="h-4 w-4 transition-transform"
                :class="[
                  tab.key === 'employee-management' && employeeManagementSidebarExpanded ? 'rotate-90' : '',
                  tab.key === 'finance' && financeSidebarExpanded ? 'rotate-90' : '',
                  tab.key === 'frontdesk' && frontdeskSidebarExpanded ? 'rotate-90' : ''
                ]"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </button>

            <button
              v-if="tab.key === 'employee-management' && employeeManagementSidebarExpanded && hasStaffPeopleAccess"
              @click="openEmployeeManagementSubtab('people')"
              :style="{ order: 5 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'people'
                  ? 'bg-red-500/10 text-red-300 font-bold ring-1 ring-red-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Staff Members</span>
            </button>

            <button
              v-if="tab.key === 'employee-management' && employeeManagementSidebarExpanded && hasStaffAccountsAccess"
              @click="openEmployeeManagementSubtab('staff-accounts')"
              :style="{ order: 4 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'staff-accounts'
                  ? 'bg-red-500/10 text-red-300 font-bold ring-1 ring-red-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Staff Accounts</span>
            </button>

            <button
              v-if="tab.key === 'employee-management' && employeeManagementSidebarExpanded && hasLeaveManagementAccess"
              @click="openEmployeeManagementSubtab('leave-requests')"
              :style="{ order: 2 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'employee-management' && employeeManagementSubtab === 'leave-requests'
                  ? 'bg-red-500/10 text-red-300 font-bold ring-1 ring-red-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Leave Requests</span>
            </button>

            <button
              v-if="tab.key === 'employee-management' && employeeManagementSidebarExpanded && hasLeaveManagementAccess"
              @click="openEmployeeManagementSubtab('leave-conversions')"
              :style="{ order: 1 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'employee-management' && employeeManagementSubtab === 'leave-conversions'
                  ? 'bg-amber-500/10 text-amber-300 font-bold ring-1 ring-amber-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Leave Conversions</span>
            </button>

            <button
              v-if="tab.key === 'employee-management' && employeeManagementSidebarExpanded && hasPayrollAccess"
              @click="openEmployeeManagementSubtab('payroll')"
              :style="{ order: 3 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'payroll'
                  ? 'bg-red-500/10 text-red-300 font-bold ring-1 ring-red-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Payroll</span>
            </button>

            <button
              v-if="tab.key === 'finance' && financeSidebarExpanded && hasFinanceAccountingAccess"
              @click="openFinanceSubtab('financial-accounting')"
              :style="{ order: 1 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'finance' && financeSubtab === 'financial-accounting'
                  ? 'bg-red-500/10 text-red-300 font-bold ring-1 ring-red-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Financial Accounting</span>
            </button>

            <button
              v-if="tab.key === 'finance' && financeSidebarExpanded && hasFinanceReceivablesAccess"
              @click="openFinanceSubtab('receivables-management')"
              :style="{ order: 4 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'finance' && financeSubtab === 'receivables-management'
                  ? 'bg-red-500/10 text-red-300 font-bold ring-1 ring-red-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Receivables Management</span>
            </button>

            <button
              v-if="tab.key === 'finance' && financeSidebarExpanded && hasFinancePayablesAccess"
              @click="openFinanceSubtab('payables-disbursements')"
              :style="{ order: 2 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'finance' && financeSubtab === 'payables-disbursements'
                  ? 'bg-red-500/10 text-red-300 font-bold ring-1 ring-red-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Payables and Disbursements</span>
            </button>

            <button
              v-if="tab.key === 'finance' && financeSidebarExpanded && hasFinancePayrollAuthorizationAccess"
              @click="openFinanceSubtab('payroll-authorization')"
              :style="{ order: 3 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'finance' && financeSubtab === 'payroll-authorization'
                  ? 'bg-red-500/10 text-red-300 font-bold ring-1 ring-red-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Payroll Authorization</span>
            </button>

            <button
              v-if="tab.key === 'frontdesk' && frontdeskSidebarExpanded && hasFrontdeskMembershipsAccess"
              @click="openFrontdeskSubtab('memberships-desk')"
              :style="{ order: 3 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'frontdesk' && frontdeskSubtab === 'memberships-desk'
                  ? 'bg-red-500/10 text-red-300 font-bold ring-1 ring-red-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Membership Desk</span>
            </button>

            <button
              v-if="tab.key === 'frontdesk' && frontdeskSidebarExpanded && hasFrontdeskMembershipsAccess"
              @click="openFrontdeskSubtab('fd-membership-fees')"
              :style="{ order: 4 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'frontdesk' && frontdeskSubtab === 'fd-membership-fees'
                  ? 'bg-red-500/10 text-red-300 font-bold ring-1 ring-red-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Membership Fees</span>
            </button>

            <button
              v-if="tab.key === 'frontdesk' && frontdeskSidebarExpanded && hasFrontdeskAnnouncementsAccess"
              @click="openFrontdeskSubtab('announcements-desk')"
              :style="{ order: 1 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'frontdesk' && frontdeskSubtab === 'announcements-desk'
                  ? 'bg-red-500/10 text-red-300 font-bold ring-1 ring-red-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Announcements Desk</span>
            </button>

            <button
              v-if="tab.key === 'frontdesk' && frontdeskSidebarExpanded && hasFrontdeskMembershipsAccess"
              @click="openFrontdeskSubtab('fd-member-responses')"
              :style="{ order: 2 }"
              :class="[
                'w-full ml-3 mr-1 flex items-center gap-2 rounded-lg px-3 py-2 text-xs transition-all duration-300',
                activeTab === 'frontdesk' && frontdeskSubtab === 'fd-member-responses'
                  ? 'bg-red-500/10 text-red-300 font-bold ring-1 ring-red-500/20'
                  : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
              ]"
            >
              <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
              <span class="truncate">Member Responses</span>
            </button>

          </div>

        </nav>

        <div class="relative p-4 border-t border-white/[0.06] space-y-2">
          <button
            @click="setActiveTab('settings')"
            :class="[
              'w-full flex items-center gap-3 rounded-xl px-4 py-3 text-sm transition-all duration-300',
              activeTab === 'settings'
                ? 'bg-red-500/15 text-red-400 font-bold ring-1 ring-red-500/20 shadow-sm shadow-red-500/10'
                : 'text-gray-400 font-semibold hover:bg-white/[0.06] hover:text-white'
            ]"
          >
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="truncate">Settings</span>
          </button>
        </div>
      </div>
    </aside>

    <div class="flex-1 min-h-screen lg:ml-64">
      <header class="relative bg-white/80 backdrop-blur-xl border-b border-gray-200/60 sticky top-0 z-30">
        <div class="absolute inset-x-0 bottom-0 h-[2px] bg-gradient-to-r from-transparent via-red-500/40 to-transparent"></div>
        <div class="px-4 py-3 sm:px-6 sm:py-4 lg:px-8 flex items-center justify-between gap-3">
          <div class="flex items-center gap-3 min-w-0">
            <button
              @click="sidebarOpen = true"
              class="lg:hidden grid h-9 w-9 flex-shrink-0 place-items-center rounded-xl border border-gray-200 bg-white shadow-sm text-gray-600 hover:text-red-600 hover:border-red-200 transition-all"
            >
              <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              </svg>
            </button>
            <div class="min-w-0">
              <h1 class="truncate text-lg sm:text-2xl font-black uppercase tracking-tight text-gray-900">{{ activeTitle }}</h1>
              <p class="hidden sm:block text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mt-0.5">COMBATPRO  -  {{ currentUserRoleLabel }}</p>
            </div>
          </div>
          <div class="flex items-center gap-2 sm:gap-3">
            <span class="hidden md:block text-sm text-gray-400 whitespace-nowrap">{{ currentDateTime }}</span>

            <div class="relative">
              <button
                ref="notificationButton"
                @click="toggleNotifications"
                class="relative inline-flex h-11 w-11 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-700 shadow-sm transition-all hover:bg-gray-50"
                aria-label="Open notifications"
              >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span
                  v-if="unreadCount > 0"
                  class="absolute -right-1 -top-1 inline-flex min-w-[1.2rem] items-center justify-center rounded-full bg-red-600 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white"
                >
                  {{ unreadCount > 99 ? '99+' : unreadCount }}
                </span>
              </button>

              <div
                v-if="showNotifications"
                ref="notificationPanel"
                class="absolute right-0 mt-2 w-[360px] max-w-[90vw] rounded-2xl border border-gray-200 bg-white p-3 shadow-xl"
              >
                <div class="mb-2 flex items-center justify-between px-1">
                  <p class="text-sm font-bold text-gray-900">Notifications</p>
                  <button
                    @click="markAllRead"
                    :disabled="notificationsBusy || unreadCount === 0"
                    class="text-[11px] font-bold uppercase tracking-wider text-red-600 disabled:opacity-50"
                  >
                    Mark all read
                  </button>
                </div>

                <div v-if="notifications.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4 text-xs text-gray-500">
                  No notifications yet.
                </div>

                <div v-else class="max-h-[360px] space-y-2 overflow-y-auto pr-1">
                  <button
                    v-for="notification in notifications"
                    :key="notification.id"
                    @click="openNotification(notification)"
                    class="w-full rounded-xl border p-3 text-left transition-all hover:border-red-200 hover:bg-red-50/40"
                    :class="notification.is_read ? 'border-gray-200 bg-white' : 'border-red-200 bg-red-50/50'"
                  >
                    <div class="flex items-start gap-2">
                      <span v-if="!notification.is_read" class="mt-1 h-2 w-2 rounded-full bg-red-500"></span>
                      <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-gray-900">{{ notification.title }}</p>
                        <p class="mt-1 line-clamp-2 text-xs text-gray-600">{{ notification.message }}</p>
                        <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.12em] text-gray-400">{{ formatDate(notification.created_at) }}</p>
                      </div>
                    </div>
                  </button>
                </div>
              </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 rounded-xl border border-gray-200 bg-white/80 px-2 sm:px-4 py-1.5 sm:py-2 shadow-sm">
              <div class="hidden sm:block text-right">
                <p class="text-sm font-semibold text-gray-900">{{ profileDisplayName }}</p>
                <p class="text-xs text-gray-400">{{ currentUserRoleLabel }}</p>
              </div>
              <div class="grid h-8 w-8 sm:h-10 sm:w-10 place-items-center rounded-full bg-gradient-to-br from-red-600 to-red-700 ring-2 ring-red-100 overflow-hidden">
                <img v-if="user && user.profile_photo" :src="resolvePhotoUrl(user.profile_photo)" class="h-full w-full object-cover" alt="Profile" />
                <span v-else class="text-xs sm:text-sm font-bold text-white">{{ profileInitial }}</span>
              </div>
            </div>

            <button
              @click="logout"
              class="group/btn relative overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 p-2 sm:px-5 sm:py-2.5 text-xs sm:text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all duration-300 hover:shadow-2xl hover:shadow-red-600/40 hover:scale-[1.03] active:scale-[0.97]"
            >
              <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent translate-x-[-200%] group-hover/btn:translate-x-[200%] transition-transform duration-700"></div>
              <span class="relative flex items-center gap-2">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span class="hidden sm:inline">Logout</span>
              </span>
            </button>
          </div>
        </div>
      </header>

      <main class="relative p-4 sm:p-6 lg:p-8">
        <div v-if="loading" class="rounded-2xl border border-gray-200/60 bg-white/70 p-12 text-center">
          <div class="mx-auto h-10 w-10 animate-spin rounded-full border-b-2 border-red-600"></div>
          <p class="mt-4 text-sm text-gray-500">Loading dashboard...</p>
        </div>

        <div v-else class="space-y-6">
          <div v-if="activeTab === 'dashboard'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="mb-4 flex items-center justify-between gap-3">
                <div>
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Role Focus</p>
                  <h2 class="mt-2 text-xl font-bold text-gray-900">What you should focus on</h2>
                </div>
                <span class="rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[10px] font-black uppercase tracking-[0.16em] text-red-600">{{ roleKeyLabel }}</span>
              </div>

              <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <article
                  v-for="focus in focusAreas"
                  :key="focus.title"
                  class="rounded-xl border border-gray-200 bg-white p-4"
                >
                  <h3 class="text-base font-bold text-gray-900">{{ focus.title }}</h3>
                  <p class="mt-2 text-sm text-gray-500 leading-relaxed">{{ focus.description }}</p>
                </article>
              </div>
            </section>

            <section v-if="isOwner" class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Owner Governance</p>
                  <h2 class="mt-2 text-xl font-bold text-gray-900">Owner Payroll Final Approval</h2>
                </div>
                <button @click="loadFinanceData" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 hover:bg-gray-50">Refresh Queue</button>
              </div>

              <div v-if="financeLoading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                <p class="text-sm text-gray-500 mt-2">Loading owner approval queue...</p>
              </div>

              <div v-else-if="financePendingOwnerRows.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                No finance-approved payroll rows are waiting for owner action.
              </div>

              <div v-else class="overflow-x-auto">
                <table class="min-w-full text-sm">
                  <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                    <tr>
                      <th class="text-left py-3 px-4">Employee</th>
                      <th class="text-left py-3 px-4">Pay Period</th>
                      <th class="text-left py-3 px-4">Net Pay</th>
                      <th class="text-left py-3 px-4">Finance Approved</th>
                      <th class="text-left py-3 px-4">Action</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100 bg-white">
                    <tr v-for="row in financePendingOwnerRows" :key="`${row.id}-${row.pay_period}`">
                      <td class="py-3 px-4 font-semibold text-gray-900">{{ payrollQueueEmployeeName(row) }}</td>
                      <td class="py-3 px-4 text-gray-500">{{ row.pay_period || '-' }}</td>
                      <td class="py-3 px-4 font-semibold text-gray-900">{{ formatCurrency(row.net_pay || 0) }}</td>
                      <td class="py-3 px-4 text-gray-500">{{ formatDateTime(row.finance_approved_at || row.updated_at) }}</td>
                      <td class="py-3 px-4">
                        <div class="flex items-center gap-2">
                          <button
                            @click="submitOwnerPayrollReview(row, 'approve')"
                            :disabled="Boolean(financeApprovalBusy)"
                            class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 transition-all disabled:opacity-40"
                          >Approve</button>
                          <button
                            @click="submitOwnerPayrollReview(row, 'reject')"
                            :disabled="Boolean(financeApprovalBusy)"
                            class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-red-700 transition-all disabled:opacity-40"
                          >Reject</button>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>
          </div>

          <div v-else-if="activeTab === 'calendar'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Calendar</h2>
                  <p class="text-sm text-gray-500">Holiday and schedule awareness for your role.</p>
                </div>
                <div class="flex items-center gap-2">
                  <button
                    @click="changeCalendarMonth(-1)"
                    class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
                  >
                    <
                  </button>
                  <div class="text-sm font-semibold text-gray-700 min-w-[180px] text-center">{{ calendarLabel }}</div>
                  <button
                    @click="changeCalendarMonth(1)"
                    class="px-3 py-2 rounded-xl text-xs font-semibold text-gray-700 border border-gray-200 hover:bg-red-50 transition-all"
                  >
                    >
                  </button>
                </div>
              </div>

              <div v-if="holidaysLoading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                <p class="text-sm text-gray-500 mt-2">Loading holidays...</p>
              </div>

              <div v-else class="mt-6 grid grid-cols-1 lg:grid-cols-[2fr,1fr] gap-6">
                <div class="border border-gray-200 rounded-2xl p-4 bg-white">
                  <div class="grid grid-cols-7 gap-2 text-xs text-gray-400 mb-3">
                    <div class="text-center">Sun</div>
                    <div class="text-center">Mon</div>
                    <div class="text-center">Tue</div>
                    <div class="text-center">Wed</div>
                    <div class="text-center">Thu</div>
                    <div class="text-center">Fri</div>
                    <div class="text-center">Sat</div>
                  </div>
                  <div class="grid grid-cols-7 gap-2">
                    <div
                      v-for="cell in calendarCells"
                      :key="cell.key"
                      class="rounded-xl border border-gray-200 p-2 min-h-[72px]"
                      :class="[
                        cell.inMonth ? 'bg-white' : 'bg-white/0 text-gray-500',
                        cell.isToday ? 'ring-2 ring-red-500/70 bg-red-500/10' : ''
                      ]"
                    >
                      <div :class="['text-xs', cell.isToday ? 'text-red-600 font-semibold' : 'text-gray-400']">{{ cell.day }}</div>
                      <div v-if="cell.holiday" class="mt-1 text-[11px] font-semibold text-gray-900">
                        <span
                          class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold"
                          :class="cell.holiday.type === 'regular'
                            ? 'bg-emerald-500/15 text-emerald-600 ring-1 ring-emerald-100'
                            : 'bg-amber-500/15 text-amber-600 ring-1 ring-amber-100'"
                        >
                          {{ cell.holiday.type === 'regular' ? 'Regular' : 'Special' }}
                        </span>
                        <div class="text-gray-700 mt-1">{{ cell.holiday.name }}</div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="border border-gray-200 rounded-2xl p-4 bg-white">
                  <h3 class="text-sm font-semibold text-gray-900 mb-3">Holidays This Month</h3>
                  <div v-if="monthHolidays.length === 0" class="text-sm text-gray-400">
                    No holidays this month.
                  </div>
                  <div v-else class="space-y-3">
                    <div
                      v-for="holiday in monthHolidays"
                      :key="holiday.id"
                      class="rounded-xl border border-gray-200 bg-white p-3"
                    >
                      <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-900 font-semibold">{{ holiday.name }}</div>
                        <span
                          class="text-[10px] font-semibold px-2 py-0.5 rounded-full"
                          :class="holiday.type === 'regular'
                            ? 'bg-emerald-500/15 text-emerald-600 ring-1 ring-emerald-100'
                            : 'bg-amber-500/15 text-amber-600 ring-1 ring-amber-100'"
                        >
                          {{ holiday.type === 'regular' ? 'Regular' : 'Special' }}
                        </span>
                      </div>
                      <div class="text-xs text-gray-500 mt-1">{{ formatDateOnly(holiday.date) }}</div>
                    </div>
                  </div>
                </div>
              </div>
            </section>
          </div>

          <div v-else-if="activeTab === 'attendance'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="flex items-center justify-between mb-6">
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Attendance</h2>
                  <p class="text-sm text-gray-500">Track check-in and check-out times.</p>
                </div>
                <button @click="fetchAttendanceData" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 hover:bg-gray-50">Refresh</button>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="rounded-xl border border-gray-200 bg-white p-4 text-center">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Check In</p>
                  <p class="mt-2 text-2xl font-mono font-bold text-gray-900">{{ todayAttendance?.check_in ? formatTime(todayAttendance.check_in) : '--:--' }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-4 text-center">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Check Out</p>
                  <p class="mt-2 text-2xl font-mono font-bold text-gray-900">{{ todayAttendance?.check_out ? formatTime(todayAttendance.check_out) : '--:--' }}</p>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-4 text-center">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Hours Worked</p>
                  <p class="mt-2 text-2xl font-mono font-bold text-gray-900">{{ todayAttendance?.hours_worked ? Number(todayAttendance.hours_worked).toFixed(2) : '0.00' }}</p>
                </div>
              </div>

              <div v-if="!isOwner" class="flex gap-3 mb-6">
                <button
                  @click="checkIn"
                  :disabled="attendanceActionLoading || !!todayAttendance?.check_in"
                  class="rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-700 px-5 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-lg shadow-emerald-600/25 disabled:opacity-50"
                >
                  {{ attendanceActionLoading ? 'Processing...' : 'Check In' }}
                </button>
                <button
                  @click="checkOut"
                  :disabled="attendanceActionLoading || !todayAttendance?.check_in || !!todayAttendance?.check_out"
                  class="rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-3 text-xs font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 disabled:opacity-50"
                >
                  {{ attendanceActionLoading ? 'Processing...' : 'Check Out' }}
                </button>
              </div>

              <div v-if="attendanceLoading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                <p class="text-sm text-gray-500 mt-2">Loading attendance records...</p>
              </div>

              <div v-else-if="attendanceRecords.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                No attendance records found yet.
              </div>

              <div v-else class="overflow-x-auto">
                <table class="min-w-full text-sm">
                  <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                    <tr>
                      <th class="text-left py-3 px-4">Date</th>
                      <th class="text-left py-3 px-4">Check In</th>
                      <th class="text-left py-3 px-4">Check Out</th>
                      <th class="text-left py-3 px-4">Hours</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100 bg-white">
                    <tr v-for="record in attendanceRecords" :key="record.id">
                      <td class="py-3 px-4 text-gray-900 font-semibold">{{ formatDateOnly(record.date) }}</td>
                      <td class="py-3 px-4 text-gray-600 font-mono">{{ formatTime(record.check_in) }}</td>
                      <td class="py-3 px-4 text-gray-600 font-mono">{{ formatTime(record.check_out) }}</td>
                      <td class="py-3 px-4 text-gray-700 font-semibold">{{ record.hours_worked ? Number(record.hours_worked).toFixed(2) : '0.00' }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>
          </div>

          <div v-else-if="activeTab === 'my-payslips'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-6">
                <div>
                  <h2 class="text-xl font-bold text-gray-900">My Payslips</h2>
                  <p class="text-sm text-gray-500">Released payroll records for this account.</p>
                </div>
                <button @click="loadMyReleasedPayslips" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 hover:bg-gray-50">Refresh</button>
              </div>

              <div v-if="myPayslipLoading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                <p class="text-sm text-gray-500 mt-2">Loading payslips...</p>
              </div>

              <div v-else-if="myPayslipRecords.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                No released payslips available.
              </div>

              <div v-else class="space-y-3">
                <article
                  v-for="payroll in myPayslipRecords"
                  :key="payroll.id"
                  class="rounded-xl border border-gray-200 bg-white p-4"
                >
                  <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                    <div>
                      <p class="font-bold text-gray-900">{{ payroll.pay_period || 'Pay Period' }}</p>
                      <p class="text-sm text-gray-500 mt-1">Released: {{ formatDateTime(payroll.released_at || payroll.finance_approved_at) }}</p>
                      <p v-if="(payroll.basic_salary ?? 0) > 0" class="text-sm text-gray-500">Basic: {{ formatCurrency(payroll.basic_salary || 0) }}</p>
                      <p v-if="(payroll.overtime_pay ?? 0) > 0" class="text-sm text-gray-500">Overtime: {{ formatCurrency(payroll.overtime_pay) }}</p>
                      <p class="text-sm font-bold text-gray-900">Net Pay: {{ formatCurrency(getPayslipNetPay(payroll)) }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                      <button
                        @click="openMyPayslipView(payroll)"
                        class="rounded-xl border border-red-200 bg-red-50 px-4 py-2 text-xs font-bold uppercase tracking-wider text-red-600 hover:bg-red-100"
                      >
                        View Payslip
                      </button>
                    </div>
                  </div>
                </article>
              </div>
            </section>

            <div
              v-if="selectedMyPayslip"
              class="fixed inset-0 z-50 flex items-start justify-center bg-black/50 px-4 py-6 sm:py-10"
            >
              <div class="relative max-h-[95vh] w-full max-w-4xl overflow-y-auto rounded-2xl border border-gray-200 bg-white shadow-2xl">
                <div class="sticky top-0 z-10 flex items-center justify-between border-b border-gray-200 bg-white px-5 py-4">
                  <div>
                    <p class="text-xs font-black uppercase tracking-[0.2em] text-gray-400">Payslip Details</p>
                    <h3 class="text-lg font-bold text-gray-900">{{ selectedMyPayslip.pay_period || 'Payroll Period' }}</h3>
                  </div>
                  <div class="flex items-center gap-2">
                    <button
                      @click="printMyPayslip()"
                      class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-bold uppercase tracking-wider text-emerald-700 hover:bg-emerald-100"
                    >
                      Print
                    </button>
                    <button
                      @click="closeMyPayslipView"
                      class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-bold uppercase tracking-wider text-gray-600 hover:bg-gray-50"
                    >
                      Close
                    </button>
                  </div>
                </div>

                <div id="my-payslip-print-area" class="px-5 py-5 sm:px-7 sm:py-6">
                  <div class="rounded-2xl border border-gray-300 p-5 sm:p-6">
                    <div class="flex flex-col gap-4 border-b border-gray-200 pb-4 sm:flex-row sm:items-start sm:justify-between">
                      <div>
                        <p class="text-xs font-black uppercase tracking-[0.22em] text-red-600">{{ trainingCenterName }}</p>
                        <h4 class="mt-1 text-xl font-black text-gray-900">Payslip</h4>
                      </div>
                      <div class="text-left sm:text-right">
                        <p class="text-xs font-bold uppercase tracking-[0.12em] text-gray-500">Release Date</p>
                        <p class="text-sm font-semibold text-gray-900">{{ formatDateOnly(selectedMyPayslip.released_at || selectedMyPayslip.finance_approved_at || selectedMyPayslip.updated_at) }}</p>
                      </div>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                      <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Employee Information</p>
                        <p class="mt-2 text-sm font-bold text-gray-900">{{ getPayslipEmployeeName(selectedMyPayslip) }}</p>
                        <p class="text-xs text-gray-600">{{ getPayslipEmployeeEmail(selectedMyPayslip) || 'No email on record' }}</p>
                      </div>
                      <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Payroll Information</p>
                        <p class="mt-2 text-sm font-semibold text-gray-900">Pay Period: {{ selectedMyPayslip.pay_period || 'N/A' }}</p>
                      </div>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 lg:grid-cols-2">
                      <div class="rounded-xl border border-gray-200 bg-white p-4">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Earnings</p>
                        <div class="mt-3 space-y-2 text-sm">
                          <div class="flex items-center justify-between">
                            <span class="text-gray-600">Basic Salary</span>
                            <span class="font-mono font-semibold text-gray-900">{{ formatCurrency(selectedMyPayslip.basic_salary || 0) }}</span>
                          </div>
                          <div class="flex items-center justify-between">
                            <span class="text-gray-600">Overtime Pay</span>
                            <span class="font-mono font-semibold text-gray-900">{{ formatCurrency(selectedMyPayslip.overtime_pay || 0) }}</span>
                          </div>
                          <div class="flex items-center justify-between">
                            <span class="text-gray-600">Leave Conversion</span>
                            <span class="font-mono font-semibold text-gray-900">{{ formatCurrency(selectedMyPayslip.leave_conversion_pay || 0) }}</span>
                          </div>
                          <div class="flex items-center justify-between border-t border-gray-200 pt-2">
                            <span class="font-bold text-gray-900">Gross Pay</span>
                            <span class="font-mono font-bold text-gray-900">{{ formatCurrency(selectedMyPayslip.gross_pay || 0) }}</span>
                          </div>
                        </div>
                      </div>

                      <div class="rounded-xl border border-gray-200 bg-white p-4">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Deductions</p>
                        <div class="mt-3 space-y-2 text-sm">
                          <div class="flex items-center justify-between">
                            <span class="text-gray-600">SSS</span>
                            <span class="font-mono font-semibold text-gray-900">{{ formatCurrency(selectedMyPayslip.sss || 0) }}</span>
                          </div>
                          <div class="flex items-center justify-between">
                            <span class="text-gray-600">PhilHealth</span>
                            <span class="font-mono font-semibold text-gray-900">{{ formatCurrency(selectedMyPayslip.philhealth || 0) }}</span>
                          </div>
                          <div class="flex items-center justify-between">
                            <span class="text-gray-600">Pag-IBIG</span>
                            <span class="font-mono font-semibold text-gray-900">{{ formatCurrency(selectedMyPayslip.pagibig || 0) }}</span>
                          </div>
                          <div class="flex items-center justify-between">
                            <span class="text-gray-600">Withholding Tax</span>
                            <span class="font-mono font-semibold text-gray-900">{{ formatCurrency(selectedMyPayslip.withholding_tax || 0) }}</span>
                          </div>
                          <div class="flex items-center justify-between">
                            <span class="text-gray-600">Late / Undertime</span>
                            <span class="font-mono font-semibold text-gray-900">{{ formatCurrency(selectedMyPayslip.late_undertime_deduction || 0) }}</span>
                          </div>
                          <div class="flex items-center justify-between border-t border-gray-200 pt-2">
                            <span class="font-bold text-gray-900">Total Deductions</span>
                            <span class="font-mono font-bold text-red-600">{{ formatCurrency(getPayslipTotalDeductions(selectedMyPayslip)) }}</span>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                      <div class="flex items-center justify-between">
                        <p class="text-sm font-bold uppercase tracking-[0.12em] text-emerald-800">Net Pay</p>
                        <p class="text-lg font-black text-emerald-800">{{ formatCurrency(getPayslipNetPay(selectedMyPayslip)) }}</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div v-else-if="activeTab === 'people'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="flex items-center justify-between mb-6">
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Staff Members</h2>
                  <p class="text-sm text-gray-500">Staff members at your training center.</p>
                </div>
                <button @click="loadEmployees" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 hover:bg-gray-50">Refresh</button>
              </div>

              <div v-if="employeesLoading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                <p class="text-sm text-gray-500 mt-2">Loading employees...</p>
              </div>

              <div v-else-if="employees.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                No employees found.
              </div>

              <div v-else class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-gray-200 bg-white px-4 py-3">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Training Center Staff</p>
                  <p class="text-xs font-semibold text-gray-600">{{ filteredEmployees.length }} of {{ employees.length }} member<span v-if="employees.length !== 1">s</span></p>
                </div>

                <div class="grid grid-cols-1 gap-3 rounded-xl border border-gray-200 bg-white p-4 lg:grid-cols-[1fr,180px,180px]">
                  <div>
                    <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Search Staff</label>
                    <input
                      v-model="employeeSearchQuery"
                      type="text"
                      placeholder="Search by name, role, email, phone"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"
                    />
                  </div>
                  <div>
                    <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Status</label>
                    <select
                      v-model="employeeStatusFilter"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"
                    >
                      <option value="all">All status</option>
                      <option value="active">Active</option>
                      <option value="inactive">Inactive</option>
                    </select>
                  </div>
                  <div>
                    <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Role</label>
                    <select
                      v-model="employeeRoleFilter"
                      class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"
                    >
                      <option value="all">All roles</option>
                      <option v-for="role in employeeRoleOptions" :key="role" :value="role">{{ role }}</option>
                    </select>
                  </div>
                </div>

                <div v-if="filteredEmployees.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                  No staff members match your filters.
                </div>

                <div v-else class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                  <article
                    v-for="emp in filteredEmployees"
                    :key="emp.id"
                    class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md"
                  >
                    <div class="flex items-start justify-between gap-3">
                      <div class="flex min-w-0 items-center gap-3">
                        <div class="grid h-11 w-11 flex-shrink-0 place-items-center rounded-xl bg-red-50 text-sm font-black uppercase text-red-600 ring-1 ring-red-100">
                          {{ employeeInitials(emp) }}
                        </div>
                        <div class="min-w-0">
                          <p class="truncate text-sm font-bold text-gray-900">{{ employeeDisplayName(emp) }}</p>
                          <p class="truncate text-xs text-gray-500">{{ employeeRole(emp) }}</p>
                        </div>
                      </div>
                      <span
                        class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em]"
                        :class="employeeStatusClass(emp)"
                      >{{ employeeStatusLabel(emp) }}</span>
                    </div>

                    <dl class="mt-4 space-y-2 text-xs">
                      <div class="flex items-start justify-between gap-3">
                        <dt class="font-bold uppercase tracking-[0.12em] text-gray-400">Email</dt>
                        <dd class="text-right text-gray-700 break-all">{{ employeeField(emp, ['email', 'work_email', 'personal_email'], '-') }}</dd>
                      </div>
                      <div class="flex items-start justify-between gap-3">
                        <dt class="font-bold uppercase tracking-[0.12em] text-gray-400">Phone</dt>
                        <dd class="text-right text-gray-700">{{ employeeField(emp, ['phone', 'mobile', 'contact_number', 'phone_number'], '-') }}</dd>
                      </div>
                      <div class="flex items-start justify-between gap-3">
                        <dt class="font-bold uppercase tracking-[0.12em] text-gray-400">Sex</dt>
                        <dd class="text-right text-gray-700">{{ employeeField(emp, ['sex', 'gender'], '-') }}</dd>
                      </div>
                      <div class="flex items-start justify-between gap-3">
                        <dt class="font-bold uppercase tracking-[0.12em] text-gray-400">Joined</dt>
                        <dd class="text-right text-gray-700">{{ employeeJoinedDate(emp) }}</dd>
                      </div>
                    </dl>
                  </article>
                </div>
              </div>
            </section>
          </div>

          <div v-else-if="activeTab === 'leaves'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="flex items-center justify-between mb-6">
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Leaves</h2>
                  <p class="text-sm text-gray-500">Submit your leave requests and track approvals.</p>
                </div>
                <button @click="loadLeaveRequests(); loadLeaveBalances(); loadMyConversions();" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 hover:bg-gray-50">Refresh</button>
              </div>

              <!-- Leave Balance Cards -->
              <div v-if="leaveBalancesLoading" class="mb-6">
                <div class="text-center py-8">
                  <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                  <p class="text-sm text-gray-500 mt-2">Loading leave balances...</p>
                </div>
              </div>
              <div v-else-if="leaveBalances.length > 0" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 mb-6">
                <div v-for="balance in leaveBalances" :key="balance.leave_type" class="rounded-xl border border-gray-200 bg-white p-4 hover:shadow-md transition-shadow">
                  <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400">{{ balance.label || balance.leave_type }}</p>
                  <div class="mt-3">
                    <div class="flex items-end justify-between mb-2">
                      <p class="text-2xl font-bold text-gray-900">{{ balance.remaining_days ?? '0' }}</p>
                      <p class="text-xs text-gray-500">of {{ balance.entitled_days ?? '0' }}</p>
                    </div>
                    <div class="w-full h-2 rounded-full bg-gray-100 overflow-hidden">
                      <div :style="`width: ${Math.max(0, Math.min(100, (balance.remaining_days ?? 0) / (balance.entitled_days ?? 1) * 100))}%`" :class="['h-full transition-all', (balance.remaining_days ?? 0) <= 0 ? 'bg-red-500' : 'bg-emerald-500']"></div>
                    </div>
                    <p class="text-[10px] text-gray-500 mt-2">Remaining days</p>
                  </div>
                  <button
                    v-if="convertibleLeaveTypes.includes(balance.leave_type) && (balance.remaining_days ?? 0) > 0"
                    @click="openConversionModal(balance)"
                    class="mt-3 w-full rounded-lg border border-amber-200 bg-amber-50 py-1.5 text-[10px] font-black uppercase tracking-[0.14em] text-amber-700 transition-colors hover:bg-amber-100"
                  >Convert to Cash</button>
                </div>
              </div>

              <div class="grid grid-cols-1 gap-6 xl:grid-cols-2 mb-6">
                <article class="rounded-xl border border-gray-200 bg-white p-5">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Request Leave</p>
                  <div class="mt-4 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                      <div>
                        <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Type</label>
                        <select v-model="leaveRequestForm.leave_type" class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100">
                          <option value="">Select leave type</option>
                          <option v-for="type in leaveTypeOptions" :key="type.value" :value="type.value">{{ type.label }}</option>
                        </select>
                        <p v-if="selectedLeaveBalance" :class="['text-xs mt-1.5 font-medium', selectedLeaveBalance.remaining_days <= 0 ? 'text-red-600' : 'text-emerald-600']">
                          {{ selectedLeaveBalance.remaining_days > 0
                            ? `${selectedLeaveBalance.remaining_days} of ${selectedLeaveBalance.entitled_days} days remaining (Paid)`
                            : `No days available (Used: ${selectedLeaveBalance.used_days} of ${selectedLeaveBalance.entitled_days})` }}
                        </p>
                      </div>
                      <div>
                        <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Attachment</label>
                        <input type="file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" @change="onLeaveAttachmentChange" class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700 file:mr-3 file:rounded-lg file:border-0 file:bg-red-50 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-red-600 hover:file:bg-red-100" />
                      </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                      <div>
                        <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Start Date</label>
                        <input v-model="leaveRequestForm.start_date" :min="todayDateISO" type="date" class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100" />
                      </div>
                      <div>
                        <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">End Date</label>
                        <input v-model="leaveRequestForm.end_date" :min="leaveRequestMinEndDate" type="date" class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100" />
                      </div>
                    </div>

                    <div>
                      <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Reason</label>
                      <textarea v-model="leaveRequestForm.reason" rows="3" placeholder="Reason for leave request" class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"></textarea>
                    </div>

                    <div class="flex items-center justify-between gap-3 pt-1">
                      <p class="text-xs text-gray-500">Days requested: <span class="font-mono font-bold text-gray-700">{{ calculateLeaveDays(leaveRequestForm.start_date, leaveRequestForm.end_date) }}</span></p>
                      <button
                        @click="submitLeaveRequest"
                        :disabled="leaveSubmitting"
                        class="rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-2.5 text-xs font-black uppercase tracking-[0.14em] text-white shadow-lg shadow-red-600/25 hover:shadow-xl disabled:opacity-50"
                      >
                        {{ leaveSubmitting ? 'Submitting...' : 'Submit Request' }}
                      </button>
                    </div>
                  </div>
                </article>
              </div>

              <div v-if="leaveLoading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                <p class="text-sm text-gray-500 mt-2">Loading leave requests...</p>
              </div>

              <div v-else-if="leaveRequests.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                No leave requests found.
              </div>

              <div v-else class="overflow-x-auto">
                <table class="w-full">
                  <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                    <tr>
                      <th class="text-left py-3 px-4">Employee</th>
                      <th class="text-left py-3 px-4">Type</th>
                      <th class="text-left py-3 px-4">Duration</th>
                      <th class="text-left py-3 px-4">Remaining</th>
                      <th class="text-left py-3 px-4">Paid</th>
                      <th class="text-left py-3 px-4">Attachment</th>
                      <th class="text-left py-3 px-4">Status</th>
                      <th class="text-left py-3 px-4">By</th>
                      <th class="text-left py-3 px-4">Reviewed</th>
                      <th class="text-left py-3 px-4">Action</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr v-for="(request, index) in leaveRequests" :key="request.id || index" class="hover:bg-red-50/30 transition-colors">
                      <td class="px-4 py-3 text-sm text-gray-900 font-semibold">{{ request.employee?.name || user?.name || 'Unknown' }}</td>
                      <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ request.leave_type_label || request.leave_type || request.type }}</td>
                      <td class="px-4 py-3 text-sm text-gray-500">{{ formatLeaveDate(request.start_date) }} -> {{ formatLeaveDate(request.end_date) }} <span class="font-mono font-bold">({{ request.days_requested || calculateLeaveDays(request.start_date, request.end_date) }}d)</span></td>
                      <td class="px-4 py-3 text-sm"><span v-if="request.remaining_days != null" :class="['font-mono font-bold', request.remaining_days <= 0 ? 'text-red-500' : 'text-emerald-600']">{{ request.remaining_days }}d / {{ request.entitled_days ?? '?' }}</span><span v-else class="text-gray-400">-</span></td>
                      <td class="px-4 py-3 text-sm">
                        <span v-if="request.is_paid === true" class="rounded-full px-2.5 py-0.5 text-[10px] font-black uppercase ring-1 bg-emerald-50 text-emerald-700 ring-emerald-200">Paid</span>
                        <span v-else-if="request.is_paid === false" class="rounded-full px-2.5 py-0.5 text-[10px] font-black uppercase ring-1 bg-orange-50 text-orange-700 ring-orange-200">Unpaid</span>
                        <span v-else class="text-gray-400">-</span>
                      </td>
                      <td class="px-4 py-3 text-sm"><a v-if="request.attachment_path" :href="getLeaveAttachmentUrl(request.attachment_path)" target="_blank" rel="noopener noreferrer" class="text-red-600 hover:text-red-700 font-bold text-xs">View</a><span v-else class="text-gray-400">-</span></td>
                      <td class="px-4 py-3">
                        <span :class="['rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-[0.15em] ring-1', request.status === 'approved' ? 'bg-emerald-50 text-emerald-600 ring-emerald-200' : request.status === 'rejected' ? 'bg-red-50 text-red-600 ring-red-200' : request.status === 'cancelled' ? 'bg-gray-50 text-gray-500 ring-gray-200' : 'bg-amber-50 text-amber-600 ring-amber-200']">{{ formatLeaveStatus(request.status) }}</span>
                        <p v-if="request.decision_note" class="mt-1 text-xs text-gray-500">{{ request.decision_note }}</p>
                      </td>
                      <td class="px-4 py-3 text-sm text-gray-500">{{ request.approved_by_name || request.approved_by?.name || '-' }}</td>
                      <td class="px-4 py-3 text-sm text-gray-500">{{ request.approved_at ? formatLeaveDate(request.approved_at) : '-' }}</td>
                      <td class="px-4 py-3">
                        <button v-if="request.status === 'pending'" @click="cancelLeaveRequest(request.id)" class="text-red-600 hover:text-red-700 text-xs font-bold uppercase tracking-wider transition-colors">Cancel</button>
                        <span v-else class="text-gray-300">-</span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <!-- Leave Conversion History -->
              <div class="mt-8">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 mb-4">Cash Conversion History</p>
                <div v-if="myConversionsLoading" class="text-center py-6">
                  <div class="inline-block animate-spin rounded-full h-6 w-6 border-b-2 border-amber-500"></div>
                </div>
                <div v-else-if="myConversions.length === 0" class="rounded-xl border border-dashed border-gray-200 bg-gray-50 p-4 text-sm text-gray-400">
                  No conversion requests yet.
                </div>
                <div v-else class="overflow-x-auto">
                  <table class="w-full">
                    <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                      <tr>
                        <th class="text-left py-3 px-4">Leave Type</th>
                        <th class="text-left py-3 px-4">Days</th>
                        <th class="text-left py-3 px-4">Daily Rate</th>
                        <th class="text-left py-3 px-4">Cash Amount</th>
                        <th class="text-left py-3 px-4">Status</th>
                        <th class="text-left py-3 px-4">Note</th>
                        <th class="text-left py-3 px-4">Date</th>
                        <th class="text-left py-3 px-4">Action</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                      <tr v-for="conv in myConversions" :key="conv.id" class="hover:bg-amber-50/20 transition-colors">
                        <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ conv.leave_type_label || conv.leave_type }}</td>
                        <td class="px-4 py-3 text-sm font-mono font-bold text-gray-700">{{ conv.days_requested }}d</td>
                        <td class="px-4 py-3 text-sm text-gray-500">₱{{ Number(conv.daily_rate).toLocaleString('en-PH', { minimumFractionDigits: 2 }) }}</td>
                        <td class="px-4 py-3 text-sm font-bold text-amber-700">₱{{ Number(conv.total_amount).toLocaleString('en-PH', { minimumFractionDigits: 2 }) }}</td>
                        <td class="px-4 py-3">
                          <span :class="['rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-[0.12em] ring-1', conv.status === 'approved' ? 'bg-emerald-50 text-emerald-600 ring-emerald-200' : conv.status === 'rejected' ? 'bg-red-50 text-red-600 ring-red-200' : conv.status === 'cancelled' ? 'bg-gray-50 text-gray-500 ring-gray-200' : 'bg-amber-50 text-amber-600 ring-amber-200']">{{ conv.status }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ conv.decision_note || '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ conv.created_at ? new Date(conv.created_at).toLocaleDateString('en-PH') : '-' }}</td>
                        <td class="px-4 py-3">
                          <button v-if="conv.status === 'pending'" @click="cancelLeaveConversion(conv.id)" class="text-red-600 hover:text-red-700 text-xs font-bold uppercase tracking-wider transition-colors">Cancel</button>
                          <span v-else class="text-gray-300">-</span>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>
          </div>

          <div v-else-if="activeTab === 'employee-management'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="flex items-center justify-between mb-6">
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Employee Management</h2>
                  <p class="text-sm text-gray-500">{{ isOwner ? 'Select a metric card to drill into employee and leave request details.' : 'Review and approve employee leave requests.' }}</p>
                </div>
                <button
                  @click="employeeManagementSubtab === 'leave-conversions' ? loadHrConversions() : (isOwner ? Promise.all([loadEmployees(), loadManagedLeaveRequests()]) : loadManagedLeaveRequests())"
                  class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 hover:bg-gray-50"
                >Refresh</button>
              </div>

              <div v-if="isOwner" class="space-y-6">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                  <button
                    @click="ownerEmployeeManagementView = 'employees'"
                    :class="[
                      'rounded-2xl border p-5 text-left transition-all',
                      ownerEmployeeManagementView === 'employees'
                        ? 'border-red-300 bg-red-50/70 ring-1 ring-red-200'
                        : 'border-gray-200 bg-white hover:border-red-200 hover:bg-red-50/40'
                    ]"
                  >
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Employee Records</p>
                    <p class="mt-2 text-3xl font-black text-gray-900">{{ employees.length }}</p>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-[0.14em] text-gray-500">Total Employees</p>
                  </button>

                  <button
                    @click="ownerEmployeeManagementView = 'leave-requests'"
                    :class="[
                      'rounded-2xl border p-5 text-left transition-all',
                      ownerEmployeeManagementView === 'leave-requests'
                        ? 'border-red-300 bg-red-50/70 ring-1 ring-red-200'
                        : 'border-gray-200 bg-white hover:border-red-200 hover:bg-red-50/40'
                    ]"
                  >
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Leave Workflow</p>
                    <p class="mt-2 text-3xl font-black text-gray-900">{{ managedLeaveRequests.length }}</p>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-[0.14em] text-gray-500">Leave Requests</p>
                  </button>
                </div>

                <div v-if="ownerEmployeeManagementView === 'employees'">
                  <div v-if="employeesLoading" class="text-center py-8">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                    <p class="text-sm text-gray-500 mt-2">Loading employees...</p>
                  </div>

                  <div v-else-if="employees.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                    No employees found.
                  </div>

                  <div v-else class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <article
                      v-for="employee in employees"
                      :key="employee.id || employee.hr_employee_id || employee.email || employeeDisplayName(employee)"
                      class="rounded-xl border border-gray-200 bg-white p-4"
                    >
                      <p class="text-sm font-bold text-gray-900">{{ employeeDisplayName(employee) }}</p>
                      <p class="mt-1 text-xs text-gray-500">{{ employeeRole(employee) }}</p>
                      <div class="mt-3 space-y-1.5 text-xs text-gray-600">
                        <p><span class="font-semibold text-gray-700">Email:</span> {{ employeeField(employee, ['email', 'work_email', 'personal_email'], '-') }}</p>
                        <p><span class="font-semibold text-gray-700">Phone:</span> {{ employeeField(employee, ['phone', 'mobile', 'contact_number', 'phone_number'], '-') }}</p>
                        <p><span class="font-semibold text-gray-700">Status:</span> {{ employeeStatusLabel(employee) }}</p>
                      </div>
                    </article>
                  </div>
                </div>

                <div v-else>
                  <div v-if="managedLeaveLoading" class="text-center py-8">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                    <p class="text-sm text-gray-500 mt-2">Loading leave requests...</p>
                  </div>

                  <div v-else-if="managedLeaveRequests.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                    No leave requests found.
                  </div>

                  <div v-else class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-3">
                    <article
                      v-for="(request, index) in managedLeaveRequests"
                      :key="request.id || index"
                      class="rounded-xl border border-gray-200 bg-white p-4"
                    >
                      <div class="flex items-start justify-between gap-3">
                        <div>
                          <p class="text-sm font-bold text-gray-900">{{ request.employee?.name || 'Unknown Employee' }}</p>
                          <p class="mt-1 text-xs text-gray-500">{{ request.employee?.position || '-' }} | {{ request.employee?.department || '-' }}</p>
                        </div>
                        <span :class="['rounded-full px-2.5 py-1 text-[10px] font-black uppercase tracking-[0.12em] ring-1', request.status === 'approved' ? 'bg-emerald-50 text-emerald-600 ring-emerald-200' : request.status === 'rejected' ? 'bg-red-50 text-red-600 ring-red-200' : request.status === 'cancelled' ? 'bg-gray-50 text-gray-500 ring-gray-200' : 'bg-amber-50 text-amber-600 ring-amber-200']">{{ formatLeaveStatus(request.status) }}</span>
                      </div>

                      <div class="mt-3 space-y-1.5 text-xs text-gray-600">
                        <p><span class="font-semibold text-gray-700">Type:</span> {{ request.leave_type_label || request.leave_type || '-' }}</p>
                        <p><span class="font-semibold text-gray-700">Dates:</span> {{ formatLeaveDate(request.start_date) }} -> {{ formatLeaveDate(request.end_date) }}</p>
                        <p><span class="font-semibold text-gray-700">Days:</span> {{ request.days_requested || calculateLeaveDays(request.start_date, request.end_date) }}</p>
                        <p v-if="request.decision_note"><span class="font-semibold text-gray-700">Decision Note:</span> {{ request.decision_note }}</p>
                      </div>

                      <button
                        v-if="canApproveLeave"
                        @click="openLeaveReview(request)"
                        class="mt-3 rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-red-600 hover:bg-red-100"
                      >Review</button>
                    </article>
                  </div>
                </div>
              </div>

              <div v-else-if="employeeManagementSubtab === 'leave-requests'">
                <div v-if="managedLeaveLoading" class="text-center py-8">
                  <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                  <p class="text-sm text-gray-500 mt-2">Loading leave requests...</p>
                </div>

                <div v-else-if="managedLeaveRequests.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                  No leave requests found.
                </div>

                <div v-else class="overflow-x-auto">
                  <table class="w-full">
                    <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                      <tr>
                        <th class="text-left py-3 px-4">Employee</th>
                        <th class="text-left py-3 px-4">Position</th>
                        <th class="text-left py-3 px-4">Dept</th>
                        <th class="text-left py-3 px-4">Type</th>
                        <th class="text-left py-3 px-4">Duration</th>
                        <th class="text-left py-3 px-4">Remaining</th>
                        <th class="text-left py-3 px-4">Paid</th>
                        <th class="text-left py-3 px-4">Attachment</th>
                        <th class="text-left py-3 px-4">Status</th>
                        <th class="text-left py-3 px-4">By</th>
                        <th class="text-left py-3 px-4">Reviewed</th>
                        <th class="text-left py-3 px-4">Action</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                      <tr v-for="(request, index) in managedLeaveRequests" :key="request.id || index" class="hover:bg-red-50/30 transition-colors">
                        <td class="px-4 py-3 text-sm text-gray-900 font-semibold">{{ request.employee?.name || 'Unknown' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ request.employee?.position || '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ request.employee?.department || '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ request.leave_type_label || request.leave_type }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ formatLeaveDate(request.start_date) }} -> {{ formatLeaveDate(request.end_date) }} <span class="font-mono font-bold">({{ request.days_requested || calculateLeaveDays(request.start_date, request.end_date) }}d)</span></td>
                        <td class="px-4 py-3 text-sm"><span v-if="request.remaining_days != null" :class="['font-mono font-bold', request.remaining_days <= 0 ? 'text-red-500' : 'text-emerald-600']">{{ request.remaining_days }}d / {{ request.entitled_days ?? '?' }}</span><span v-else class="text-gray-400">-</span></td>
                        <td class="px-4 py-3 text-sm">
                          <span v-if="request.is_paid === true" class="rounded-full px-2.5 py-0.5 text-[10px] font-black uppercase ring-1 bg-emerald-50 text-emerald-700 ring-emerald-200">Paid</span>
                          <span v-else-if="request.is_paid === false" class="rounded-full px-2.5 py-0.5 text-[10px] font-black uppercase ring-1 bg-orange-50 text-orange-700 ring-orange-200">Unpaid</span>
                          <span v-else class="text-gray-400">-</span>
                        </td>
                        <td class="px-4 py-3 text-sm"><a v-if="request.attachment_path" :href="getLeaveAttachmentUrl(request.attachment_path)" target="_blank" rel="noopener noreferrer" class="text-red-600 hover:text-red-700 font-bold text-xs">View</a><span v-else class="text-gray-400">-</span></td>
                        <td class="px-4 py-3">
                          <span :class="['rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-[0.15em] ring-1', request.status === 'approved' ? 'bg-emerald-50 text-emerald-600 ring-emerald-200' : request.status === 'rejected' ? 'bg-red-50 text-red-600 ring-red-200' : request.status === 'cancelled' ? 'bg-gray-50 text-gray-500 ring-gray-200' : 'bg-amber-50 text-amber-600 ring-amber-200']">{{ formatLeaveStatus(request.status) }}</span>
                          <p v-if="request.decision_note" class="mt-1 text-xs text-gray-500">{{ request.decision_note }}</p>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ request.approved_by_name || request.approved_by?.name || '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ request.approved_at ? formatLeaveDate(request.approved_at) : '-' }}</td>
                        <td class="px-4 py-3"><button v-if="canApproveLeave" @click="openLeaveReview(request)" class="text-red-600 hover:text-red-700 text-xs font-bold uppercase tracking-wider transition-colors">Review</button><span v-else class="text-gray-300">-</span></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- Leave Conversions subtab -->
              <div v-else-if="employeeManagementSubtab === 'leave-conversions'">
                <div v-if="hrConversionsLoading" class="text-center py-8">
                  <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-amber-500"></div>
                  <p class="text-sm text-gray-500 mt-2">Loading conversion requests...</p>
                </div>
                <div v-else-if="hrConversions.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                  No conversion requests found.
                </div>
                <div v-else class="overflow-x-auto">
                  <table class="w-full">
                    <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                      <tr>
                        <th class="text-left py-3 px-4">Employee</th>
                        <th class="text-left py-3 px-4">Position</th>
                        <th class="text-left py-3 px-4">Leave Type</th>
                        <th class="text-left py-3 px-4">Days</th>
                        <th class="text-left py-3 px-4">Daily Rate</th>
                        <th class="text-left py-3 px-4">Cash Amount</th>
                        <th class="text-left py-3 px-4">Status</th>
                        <th class="text-left py-3 px-4">Reason</th>
                        <th class="text-left py-3 px-4">Note</th>
                        <th class="text-left py-3 px-4">Submitted</th>
                        <th class="text-left py-3 px-4">Action</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                      <tr v-for="conv in hrConversions" :key="conv.id" class="hover:bg-amber-50/20 transition-colors">
                        <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ conv.employee?.name || 'Unknown' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ conv.employee?.position || '-' }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ conv.leave_type_label || conv.leave_type }}</td>
                        <td class="px-4 py-3 text-sm font-mono font-bold text-gray-700">{{ conv.days_requested }}d</td>
                        <td class="px-4 py-3 text-sm text-gray-500">₱{{ Number(conv.daily_rate ?? 0).toLocaleString('en-PH', { minimumFractionDigits: 2 }) }}</td>
                        <td class="px-4 py-3 text-sm font-bold text-amber-700">₱{{ Number(conv.total_amount ?? 0).toLocaleString('en-PH', { minimumFractionDigits: 2 }) }}</td>
                        <td class="px-4 py-3">
                          <span :class="['rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-[0.12em] ring-1', conv.status === 'approved' ? 'bg-emerald-50 text-emerald-600 ring-emerald-200' : conv.status === 'rejected' ? 'bg-red-50 text-red-600 ring-red-200' : conv.status === 'cancelled' ? 'bg-gray-50 text-gray-500 ring-gray-200' : 'bg-amber-50 text-amber-600 ring-amber-200']">{{ conv.status }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500 max-w-[160px] truncate">{{ conv.reason || '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ conv.decision_note || '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ conv.created_at ? new Date(conv.created_at).toLocaleDateString('en-PH') : '-' }}</td>
                        <td class="px-4 py-3">
                          <div v-if="conv.status === 'pending' && canApproveLeave" class="flex items-center gap-2">
                            <button @click="approveLeaveConversion(conv)" :disabled="conversionActionLoading" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 transition-all disabled:opacity-40">Approve</button>
                            <button @click="openConversionReject(conv)" :disabled="conversionActionLoading" class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-bold text-red-600 hover:bg-red-100 transition-all disabled:opacity-40">Reject</button>
                          </div>
                          <span v-else class="text-gray-300">-</span>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </section>
          </div>

          <div v-else-if="activeTab === 'payroll'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Payroll</h2>
                  <p v-if="canManagePayroll" class="text-sm text-gray-500">Automatically computed for the latest cutoff.</p>
                  <p v-else class="text-sm text-gray-500">Payroll records for your training center.</p>
                  <p v-if="canManagePayroll && payrollPeriodLabel" class="text-xs text-gray-400 mt-0.5">Coverage: <span class="font-semibold text-gray-600">{{ payrollPeriodLabel }}</span></p>
                  <p v-if="canManagePayroll && payrollAttendanceLabel" class="text-xs text-gray-400">Attendance (Cutoff): <span class="font-semibold text-gray-600">{{ payrollAttendanceLabel }}</span></p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                  <div v-if="canManagePayroll" class="flex flex-col">
                    <label class="text-[10px] font-bold uppercase tracking-[0.15em] text-gray-400 mb-1">Payroll Period</label>
                    <select v-model="selectedPayrollPeriod" @change="computePayroll" :disabled="payrollLoading || payrollPeriodsLoading" class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-900 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all disabled:opacity-60">
                      <option value="">Latest cutoff</option>
                      <option v-for="period in payrollPeriods" :key="period" :value="period">{{ period }}</option>
                    </select>
                  </div>
                  <button @click="canManagePayroll ? computePayroll() : loadPayrollRecords()" :disabled="payrollLoading" class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-gray-700 hover:border-red-200 hover:bg-red-50 hover:text-red-600 transition-all disabled:opacity-50">Refresh</button>
                </div>
              </div>

              <div v-if="payrollLoading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                <p class="text-sm text-gray-500 mt-2">{{ canManagePayroll ? 'Calculating payroll...' : 'Loading payroll records...' }}</p>
              </div>

              <div v-else-if="(canManagePayroll ? payrollResults : payrollRecords).length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                No payroll records found.
              </div>

              <div v-else class="overflow-x-auto">
                <table class="min-w-full text-sm">
                  <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                    <tr>
                      <th class="text-left py-3 px-4">Employee</th>
                      <th class="text-left py-3 px-4">Position</th>
                      <th class="text-left py-3 px-4">Dept</th>
                      <th class="text-left py-3 px-4">Salary</th>
                      <th class="text-left py-3 px-4">Days Present</th>
                      <th class="text-left py-3 px-4">Status</th>
                      <th class="text-left py-3 px-4">Action</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100 bg-white">
                    <tr v-for="row in (canManagePayroll ? payrollResults : payrollRecords)" :key="row.employee_id || row.id">
                      <td class="px-4 py-3 text-sm text-gray-900 font-semibold">{{ row.employee_name || row.employee?.name || '-' }}</td>
                      <td class="px-4 py-3 text-sm text-gray-500">{{ row.position || row.employee?.position || '-' }}</td>
                      <td class="px-4 py-3 text-sm text-gray-500">{{ row.department || row.employee?.department || '-' }}</td>
                      <td class="px-4 py-3 text-sm font-mono font-bold text-gray-900">{{ formatCurrency(row.rates?.monthly ?? row.salary ?? row.basic_salary ?? 0) }}</td>
                      <td class="px-4 py-3 text-sm font-mono font-bold text-gray-700">{{ row.days?.present_days ?? '-' }}</td>
                      <td class="py-3 px-4">
                        <span
                          class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em]"
                          :class="payrollWorkflowStatusClass(row.status === 'approved' ? 'released' : row.status)"
                        >{{ payrollWorkflowStatusLabel(row.status === 'approved' ? 'released' : row.status) }}</span>
                      </td>
                      <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                          <button @click="viewPayrollPreview(row)" class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-xs font-bold text-gray-700 hover:border-red-200 hover:bg-red-50 hover:text-red-600 transition-all">Details</button>
                          <button v-if="canApprovePayroll" @click="approvePayroll(row)" :disabled="payrollApproving || row.status !== 'pending' || !row.hr_employee_id" class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-red-700 transition-all disabled:opacity-40">Approve</button>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>
          </div>

          <div v-else-if="activeTab === 'finance'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Finance</h2>
                  <p class="text-sm text-gray-500">Structured finance operations with staged payroll control and owner sign-off.</p>
                </div>
                <button @click="loadFinanceData" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 hover:bg-gray-50">Refresh</button>
              </div>

              <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Collected Revenue</p>
                  <p class="mt-2 text-2xl font-black text-gray-900">{{ formatCurrency(financeCollectedAmount) }}</p>
                  <p class="mt-1 text-xs text-gray-500">Settled payments recorded by accounting.</p>
                </article>
                <article class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Pending Collections</p>
                  <p class="mt-2 text-2xl font-black text-gray-900">{{ formatCurrency(financePendingCollectionAmount) }}</p>
                  <p class="mt-1 text-xs text-gray-500">Amounts still waiting for confirmation.</p>
                </article>
                <article class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Payroll Liability</p>
                  <p class="mt-2 text-2xl font-black text-gray-900">{{ formatCurrency(financePayrollLiabilityAmount) }}</p>
                  <p class="mt-1 text-xs text-gray-500">HR-approved and owner-pending payroll obligations.</p>
                </article>
                <article class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Pending Payroll Cases</p>
                  <p class="mt-2 text-2xl font-black text-gray-900">{{ financePendingReviewRows.length + financePendingOwnerRows.length }}</p>
                  <p class="mt-1 text-xs text-gray-500">Rows still in the finance-to-owner approval chain.</p>
                </article>
              </div>

              <div v-if="financeLoading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                <p class="text-sm text-gray-500 mt-2">Loading finance data...</p>
              </div>

              <template v-else>
                <div class="mb-6 flex flex-wrap gap-3">
                  <button
                    v-if="hasFinanceAccountingAccess"
                    @click="openFinanceSubtab('financial-accounting')"
                    :class="[
                      'rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] transition-all',
                      financeSubtab === 'financial-accounting'
                        ? 'bg-red-600 text-white shadow-sm'
                        : 'border border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-red-600'
                    ]"
                  >Financial Accounting</button>
                  <button
                    v-if="hasFinanceReceivablesAccess"
                    @click="openFinanceSubtab('receivables-management')"
                    :class="[
                      'rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] transition-all',
                      financeSubtab === 'receivables-management'
                        ? 'bg-red-600 text-white shadow-sm'
                        : 'border border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-red-600'
                    ]"
                  >Receivables Management</button>
                  <button
                    v-if="hasFinancePayablesAccess"
                    @click="openFinanceSubtab('payables-disbursements')"
                    :class="[
                      'rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] transition-all',
                      financeSubtab === 'payables-disbursements'
                        ? 'bg-red-600 text-white shadow-sm'
                        : 'border border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-red-600'
                    ]"
                  >Payables and Disbursements</button>
                  <button
                    v-if="hasFinancePayrollAuthorizationAccess"
                    @click="openFinanceSubtab('payroll-authorization')"
                    :class="[
                      'rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] transition-all',
                      financeSubtab === 'payroll-authorization'
                        ? 'bg-red-600 text-white shadow-sm'
                        : 'border border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-red-600'
                    ]"
                  >Payroll Authorization</button>
                </div>

                <div v-if="financePayments.length === 0 && frontdeskMemberships.length === 0 && financeMembershipFees.length === 0 && financePayrollQueue.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                  No finance records found.
                </div>

                <template v-else>
                  <div v-if="financeSubtab === 'financial-accounting' && hasFinanceAccountingAccess" class="space-y-6">
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                      <div class="mb-4 flex items-center justify-between">
                        <div>
                          <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Financial Accounting</p>
                          <h3 class="mt-1 text-lg font-bold text-gray-900">Payment Records Ledger</h3>
                        </div>
                        <span class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.15em] text-gray-500">{{ financePayments.length }} Records</span>
                      </div>

                      <div v-if="financePayments.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                        No payment records available.
                      </div>

                      <div v-else class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                          <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                            <tr>
                              <th class="text-left py-3 px-4">Member</th>
                              <th class="text-left py-3 px-4">Reference</th>
                              <th class="text-left py-3 px-4">Amount</th>
                              <th class="text-left py-3 px-4">Date</th>
                              <th class="text-left py-3 px-4">Status</th>
                              <th class="text-left py-3 px-4">Action</th>
                            </tr>
                          </thead>
                          <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-for="payment in financePayments" :key="payment.id">
                              <td class="py-3 px-4 font-semibold text-gray-900">{{ payment.application?.member?.name || payment.member?.name || payment.user?.name || '-' }}</td>
                              <td class="py-3 px-4 text-gray-500">{{ getPaymentReference(payment) }}</td>
                              <td class="py-3 px-4 text-gray-700 font-semibold">{{ formatCurrency(payment.amount || 0) }}</td>
                              <td class="py-3 px-4 text-gray-500">{{ formatDateOnly(payment.created_at) }}</td>
                              <td class="py-3 px-4">
                                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em]" :class="financePaymentStatusClass(payment.status)">{{ financePaymentStatusLabel(payment.status) }}</span>
                              </td>
                              <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                  <button
                                    @click="openFinancePaymentDetails(payment)"
                                    :disabled="Boolean(financePaymentBusy)"
                                    class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-bold text-gray-700 hover:border-red-200 hover:text-red-600 transition-all disabled:opacity-40"
                                  >View</button>
                                </div>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>

                  <div v-else-if="financeSubtab === 'receivables-management' && hasFinanceReceivablesAccess" class="space-y-6">
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                      <div class="mb-4 flex items-center justify-between">
                        <div>
                          <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Receivables Management</p>
                          <h3 class="mt-1 text-lg font-bold text-gray-900">Membership Collections Pipeline</h3>
                        </div>
                        <span class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.15em] text-gray-500">{{ frontdeskMemberships.length }} Applications</span>
                      </div>

                      <div v-if="frontdeskMemberships.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                        No membership receivables found.
                      </div>

                      <div v-else class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                          <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                            <tr>
                              <th class="text-left py-3 px-4">Member</th>
                              <th class="text-left py-3 px-4">Plan</th>
                              <th class="text-left py-3 px-4">Applied</th>
                              <th class="text-left py-3 px-4">Status</th>
                            </tr>
                          </thead>
                          <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-for="membership in frontdeskMemberships" :key="membership.id">
                              <td class="py-3 px-4 font-semibold text-gray-900">{{ membership.user?.name || membership.member?.name || '-' }}</td>
                              <td class="py-3 px-4 text-gray-600 capitalize">{{ membership.membership_fee?.membership_type || membership.membershipFee?.membership_type || membership.membership_type || membership.type || '-' }}</td>
                              <td class="py-3 px-4 text-gray-500">{{ formatDateOnly(membership.created_at) }}</td>
                              <td class="py-3 px-4">
                                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em]" :class="membershipStatusClass(membership.status)">{{ membershipStatusLabel(membership.status) }}</span>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>

                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                      <div class="mb-4 flex items-center justify-between">
                        <div>
                          <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Receivable Schedule</p>
                          <h3 class="mt-1 text-lg font-bold text-gray-900">Membership Fee Matrix</h3>
                        </div>
                        <span class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.15em] text-gray-500">{{ financeMembershipFees.length }} Fee Types</span>
                      </div>

                      <div v-if="financeMembershipFees.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                        No membership fee schedules found.
                      </div>

                      <div v-else class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                        <article v-for="fee in financeMembershipFees" :key="fee.id" class="rounded-xl border border-gray-200 bg-gray-50/70 p-4">
                          <p class="text-sm font-bold text-gray-900">{{ fee.name || fee.membership_type || fee.title || 'Membership Fee' }}</p>
                          <p class="mt-2 text-2xl font-black text-gray-900">{{ formatCurrency(fee.amount || fee.price || 0) }}</p>
                          <p class="mt-1 text-xs uppercase tracking-[0.14em] text-gray-500">{{ fee.frequency || fee.billing_cycle || 'Standard rate' }}</p>
                        </article>
                      </div>
                    </div>
                  </div>

                  <div v-else-if="financeSubtab === 'payables-disbursements' && hasFinancePayablesAccess" class="space-y-6">
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                      <div class="mb-4 flex items-center justify-between">
                        <div>
                          <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Payables and Disbursements</p>
                          <h3 class="mt-1 text-lg font-bold text-gray-900">Released Payroll Disbursements</h3>
                        </div>
                        <span class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.15em] text-gray-500">{{ financeReleasedRows.length }} Released</span>
                      </div>

                      <div v-if="financeReleasedRows.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                        No released payroll disbursements yet.
                      </div>

                      <div v-else class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                          <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                            <tr>
                              <th class="text-left py-3 px-4">Employee</th>
                              <th class="text-left py-3 px-4">Pay Period</th>
                              <th class="text-left py-3 px-4">Net Pay</th>
                              <th class="text-left py-3 px-4">Released</th>
                              <th class="text-left py-3 px-4">Status</th>
                            </tr>
                          </thead>
                          <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-for="row in financeReleasedRows" :key="`${row.id}-${row.pay_period}`">
                              <td class="py-3 px-4 font-semibold text-gray-900">{{ payrollQueueEmployeeName(row) }}</td>
                              <td class="py-3 px-4 text-gray-500">{{ row.pay_period || '-' }}</td>
                              <td class="py-3 px-4 font-semibold text-gray-900">{{ formatCurrency(row.net_pay || 0) }}</td>
                              <td class="py-3 px-4 text-gray-500">{{ formatDateTime(row.released_at || row.updated_at) }}</td>
                              <td class="py-3 px-4">
                                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em]" :class="payrollWorkflowStatusClass(row.status)">{{ payrollWorkflowStatusLabel(row.status) }}</span>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>

                  <div v-else-if="financeSubtab === 'payroll-authorization' && hasFinancePayrollAuthorizationAccess" class="space-y-6">
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                      <div class="mb-4 flex items-center justify-between">
                        <div>
                          <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Payroll Authorization</p>
                          <h3 class="mt-1 text-lg font-bold text-gray-900">Finance Review Queue</h3>
                        </div>
                        <span class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.15em] text-gray-500">{{ financePendingReviewRows.length }} Pending Finance Review</span>
                      </div>

                      <div v-if="financePendingReviewRows.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                        No HR-approved payroll rows are waiting for finance review.
                      </div>

                      <div v-else class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                          <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                            <tr>
                              <th class="text-left py-3 px-4">Employee</th>
                              <th class="text-left py-3 px-4">Pay Period</th>
                              <th class="text-left py-3 px-4">Net Pay</th>
                              <th class="text-left py-3 px-4">Approved By HR</th>
                              <th class="text-left py-3 px-4">Action</th>
                            </tr>
                          </thead>
                          <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-for="row in financePendingReviewRows" :key="`${row.id}-${row.pay_period}`">
                              <td class="py-3 px-4 font-semibold text-gray-900">{{ payrollQueueEmployeeName(row) }}</td>
                              <td class="py-3 px-4 text-gray-500">{{ row.pay_period || '-' }}</td>
                              <td class="py-3 px-4 font-semibold text-gray-900">{{ formatCurrency(row.net_pay || 0) }}</td>
                              <td class="py-3 px-4 text-gray-500">{{ formatDateTime(row.updated_at) }}</td>
                              <td class="py-3 px-4">
                                <div class="flex items-center gap-2">
                                  <button
                                    v-if="canFinancePayrollReview"
                                    @click="submitFinancePayrollReview(row, 'approve')"
                                    :disabled="Boolean(financeApprovalBusy)"
                                    class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 transition-all disabled:opacity-40"
                                  >Approve</button>
                                  <button
                                    v-if="canFinancePayrollReview"
                                    @click="submitFinancePayrollReview(row, 'reject')"
                                    :disabled="Boolean(financeApprovalBusy)"
                                    class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-red-700 transition-all disabled:opacity-40"
                                  >Reject</button>
                                  <span v-if="!canFinancePayrollReview" class="text-xs font-semibold uppercase tracking-[0.12em] text-gray-400">View only</span>
                                </div>
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>

                    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                      <div class="mb-4 flex items-center justify-between">
                        <div>
                          <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Exception Log</p>
                          <h3 class="mt-1 text-lg font-bold text-gray-900">Rejected Payroll Cases</h3>
                        </div>
                        <span class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.15em] text-gray-500">{{ financeRejectedRows.length }} Rejected</span>
                      </div>

                      <div v-if="financeRejectedRows.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                        No rejected payroll cases found.
                      </div>

                      <div v-else class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                          <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                            <tr>
                              <th class="text-left py-3 px-4">Employee</th>
                              <th class="text-left py-3 px-4">Pay Period</th>
                              <th class="text-left py-3 px-4">Net Pay</th>
                              <th class="text-left py-3 px-4">Status</th>
                              <th class="text-left py-3 px-4">Updated</th>
                            </tr>
                          </thead>
                          <tbody class="divide-y divide-gray-100 bg-white">
                            <tr v-for="row in financeRejectedRows" :key="`${row.id}-${row.pay_period}`">
                              <td class="py-3 px-4 font-semibold text-gray-900">{{ payrollQueueEmployeeName(row) }}</td>
                              <td class="py-3 px-4 text-gray-500">{{ row.pay_period || '-' }}</td>
                              <td class="py-3 px-4 font-semibold text-gray-900">{{ formatCurrency(row.net_pay || 0) }}</td>
                              <td class="py-3 px-4">
                                <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em]" :class="payrollWorkflowStatusClass(row.status)">{{ payrollWorkflowStatusLabel(row.status) }}</span>
                              </td>
                              <td class="py-3 px-4 text-gray-500">{{ formatDateTime(row.updated_at) }}</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>

                  <div v-else class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                    This finance submodule is not available for the current account.
                  </div>
                </template>
              </template>
            </section>
          </div>

          <div v-else-if="activeTab === 'frontdesk'" class="space-y-6">
            <!-- Subtab Switcher -->
            <div class="flex flex-wrap gap-3">
              <button
                v-if="hasFrontdeskMembershipsAccess"
                @click="openFrontdeskSubtab('memberships-desk')"
                :class="['rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] transition-all', frontdeskSubtab === 'memberships-desk' ? 'bg-red-600 text-white shadow-sm' : 'border border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-red-600']"
              >Applications</button>
              <button
                v-if="hasFrontdeskMembershipsAccess"
                @click="openFrontdeskSubtab('fd-membership-fees')"
                :class="['rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] transition-all', frontdeskSubtab === 'fd-membership-fees' ? 'bg-red-600 text-white shadow-sm' : 'border border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-red-600']"
              >Membership Fees</button>
              <button
                v-if="hasFrontdeskAnnouncementsAccess"
                @click="openFrontdeskSubtab('announcements-desk')"
                :class="['rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] transition-all', frontdeskSubtab === 'announcements-desk' ? 'bg-red-600 text-white shadow-sm' : 'border border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-red-600']"
              >Announcements</button>
              <button
                v-if="hasFrontdeskMembershipsAccess"
                @click="openFrontdeskSubtab('fd-member-responses')"
                :class="['rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] transition-all', frontdeskSubtab === 'fd-member-responses' ? 'bg-red-600 text-white shadow-sm' : 'border border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-red-600']"
              >Member Responses</button>
            </div>

            <!-- Applications -->
            <div v-if="frontdeskSubtab === 'memberships-desk' && hasFrontdeskMembershipsAccess" class="group relative rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-6">
                <div>
                  <h2 class="text-xl font-black uppercase tracking-tight text-gray-900">Membership Applications</h2>
                  <p class="text-sm text-gray-400 mt-1">Review and approve member registrations</p>
                </div>
                <button @click="loadFrontdeskData" class="rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:border-red-200 hover:shadow-md transition-all">Refresh</button>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Total</p>
                  <p class="text-2xl font-black text-gray-900 mt-1">{{ fdApplicationSummary.total }}</p>
                </div>
                <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-blue-600">Pending</p>
                  <p class="text-2xl font-black text-blue-700 mt-1">{{ fdApplicationSummary.pendingApproval }}</p>
                </div>
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-600">Approved</p>
                  <p class="text-2xl font-black text-emerald-700 mt-1">{{ fdApplicationSummary.approved }}</p>
                </div>
                <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-red-600">Rejected</p>
                  <p class="text-2xl font-black text-red-700 mt-1">{{ fdApplicationSummary.rejected }}</p>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-[1fr,220px] gap-3 mb-6">
                <input v-model="fdApplicationSearch" type="text" placeholder="Search by member name or email" class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all" />
                <select v-model="fdApplicationStatusFilter" class="rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all">
                  <option value="all">All Statuses</option>
                  <option value="pending_payment">Pending Payment</option>
                  <option value="approved">Approved</option>
                  <option value="pending_approval">Pending Approval</option>
                  <option value="rejected">Rejected</option>
                </select>
              </div>

              <div v-if="frontdeskLoading" class="text-center py-16">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-red-500 border-t-transparent"></div>
                <p class="text-gray-400 mt-4 font-medium">Loading applications...</p>
              </div>
              <div v-else-if="fdFilteredApplications.length === 0" class="text-center py-16">
                <p class="text-lg font-bold text-gray-400">No Applications Found</p>
                <p class="text-sm text-gray-400 mt-1">Try adjusting your filters</p>
              </div>
              <div v-else class="space-y-4">
                <div v-for="app in fdFilteredApplications" :key="app.id" class="group/card relative rounded-2xl border border-gray-200 bg-white p-6 transition-all hover:border-red-200 hover:shadow-xl hover:-translate-y-0.5">
                  <div class="flex justify-between items-start mb-4">
                    <div>
                      <h3 class="text-lg font-bold text-gray-900">{{ fdGetMemberName(app) }}</h3>
                      <p class="text-gray-500 text-sm">{{ app.member?.email || 'No email' }}</p>
                    </div>
                    <span :class="['rounded-full px-3 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] border', app.status === 'pending_payment' ? 'bg-amber-50 text-amber-600 border-amber-200' : app.status === 'pending_approval' ? 'bg-blue-50 text-blue-600 border-blue-200' : app.status === 'approved' ? 'bg-emerald-50 text-emerald-600 border-emerald-200' : 'bg-red-50 text-red-600 border-red-200']">{{ fdFormatStatus(app.status) }}</span>
                  </div>

                  <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                    <div>
                      <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-1">Home Address</p>
                      <p class="text-gray-900 font-medium">{{ app.home_address || 'N/A' }}</p>
                    </div>
                    <div>
                      <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-1">Subscription Availed</p>
                      <p class="text-gray-900 font-medium">{{ fdGetSubscriptionAvailed(app) }}</p>
                    </div>
                    <div>
                      <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-1">Amount to Pay</p>
                      <p class="text-gray-900 font-semibold">{{ formatCurrency(fdGetApplicationAmount(app)) }}</p>
                    </div>
                    <div>
                      <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-1">Emergency Contact</p>
                      <p class="text-gray-900 font-medium">{{ fdGetEmergencyContactName(app) }}</p>
                      <p class="text-xs text-gray-500">{{ fdGetEmergencyContactNumber(app) }}</p>
                    </div>
                    <div>
                      <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-1">Medical Clearance</p>
                      <a v-if="app.medical_clearance_path" :href="storageUrl(app.medical_clearance_path)" target="_blank" class="text-red-600 hover:text-red-700 underline text-sm font-medium">View Attachment</a>
                      <span v-else class="text-gray-900 font-medium">None</span>
                    </div>
                    <div>
                      <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-1">Date Submitted</p>
                      <p class="text-gray-900 font-medium">{{ formatDate(app.submitted_at || app.created_at) }}</p>
                    </div>
                    <div>
                      <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-1">Payment Channel</p>
                      <p class="text-gray-900 font-medium">{{ fdFormatPaymentChannel(app.payment?.channel) }}</p>
                    </div>
                    <div>
                      <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-1">Receipt / Reference</p>
                      <p class="text-gray-900 font-medium">{{ getPaymentReference(app.payment) }}</p>
                    </div>
                  </div>

                  <div v-if="fdCanReceivePayment(app) || fdCanRemitPayment(app)" class="flex flex-wrap gap-3 pt-4 border-t border-gray-200">
                    <button v-if="fdCanReceivePayment(app)" @click="submitFrontdeskPaymentReceive(app)" :disabled="Boolean(frontdeskPaymentBusy)" class="rounded-xl bg-amber-600 px-4 py-2.5 text-sm font-bold uppercase tracking-wider text-white hover:bg-amber-700 transition-all disabled:opacity-40">Generate Receipt</button>
                    <button v-if="fdCanRemitPayment(app)" @click="submitFrontdeskPaymentRemit(app)" :disabled="Boolean(frontdeskPaymentBusy)" class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-bold uppercase tracking-wider text-white hover:bg-blue-700 transition-all disabled:opacity-40">Remit to Finance</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Membership Fees -->
            <div v-else-if="frontdeskSubtab === 'fd-membership-fees' && hasFrontdeskMembershipsAccess" class="group relative rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-black uppercase tracking-tight text-gray-900">Membership Fees</h2>
                  <p class="text-sm text-gray-400 mt-1">Configure membership pricing tiers</p>
                </div>
                <button @click="showFdCreateFeeModal = true" class="group/btn relative overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg transition-all hover:scale-[1.03]">
                  <span class="relative flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Fee
                  </span>
                </button>
              </div>

              <div v-if="fdFeesLoading" class="text-center py-16">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-red-500 border-t-transparent"></div>
                <p class="text-gray-400 mt-4 font-medium">Loading fees...</p>
              </div>
              <div v-else-if="frontdeskMembershipFees.length === 0" class="text-center py-16">
                <p class="text-lg font-bold text-gray-400">No Membership Fees</p>
                <p class="text-sm text-gray-400 mt-1">Create your first membership fee to get started</p>
              </div>
              <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div v-for="fee in frontdeskMembershipFees" :key="fee.id" class="group/card relative rounded-2xl border border-gray-200 bg-white p-6 transition-all hover:border-red-200 hover:shadow-xl hover:-translate-y-0.5">
                  <div class="flex justify-between items-start mb-4">
                    <div>
                      <h3 class="text-lg font-bold text-gray-900">{{ fee.membership_type }}</h3>
                      <p class="text-gray-500 text-sm">{{ fee.duration_months }} month{{ fee.duration_months > 1 ? 's' : '' }}</p>
                    </div>
                    <p class="text-2xl font-black text-red-600">₱{{ fee.price }}</p>
                  </div>
                  <p class="text-gray-500 text-sm mb-4">{{ fee.description || 'No description' }}</p>
                  <div class="flex gap-3 pt-4 border-t border-gray-200">
                    <button @click="fdEditFee(fee)" class="flex-1 rounded-xl border border-gray-200 bg-white px-4 py-2 font-semibold text-gray-700 hover:bg-gray-50 transition-all">Edit</button>
                    <button @click="fdDeleteFee(fee)" class="px-4 py-2 rounded-xl border-2 border-red-600 bg-white font-semibold text-red-600 hover:bg-red-600 hover:text-white transition-all">Delete</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Announcements -->
            <div v-else-if="frontdeskSubtab === 'announcements-desk' && hasFrontdeskAnnouncementsAccess" class="group relative rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="flex justify-between items-center mb-6">
                <div>
                  <h2 class="text-xl font-black uppercase tracking-tight text-gray-900">Announcements</h2>
                  <p class="text-sm text-gray-400 mt-1">Broadcast important messages to members</p>
                </div>
                <button @click="showFdAnnouncementModal = true" class="group/btn relative overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg transition-all hover:scale-[1.03]">
                  <span class="relative flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Announcement
                  </span>
                </button>
              </div>

              <div v-if="frontdeskLoading" class="text-center py-16">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-red-500 border-t-transparent"></div>
                <p class="text-gray-400 mt-4 font-medium">Loading announcements...</p>
              </div>
              <div v-else-if="frontdeskAnnouncements.length === 0" class="text-center py-16">
                <p class="text-lg font-bold text-gray-400">No Announcements Yet</p>
                <p class="text-sm text-gray-400 mt-1">Create your first announcement to engage with members</p>
              </div>
              <div v-else class="space-y-4">
                <div v-for="announcement in frontdeskAnnouncements" :key="announcement.id" class="group/card relative rounded-2xl border border-gray-200 bg-white p-6 transition-all hover:border-red-200 hover:shadow-xl hover:-translate-y-0.5">
                  <div class="flex justify-between items-start mb-4">
                    <div class="flex-1">
                      <h3 class="text-lg font-bold text-gray-900 mb-1">{{ announcement.title }}</h3>
                      <p class="text-gray-400 text-xs">{{ formatDate(announcement.created_at) }}</p>
                    </div>
                    <button @click="fdDeleteAnnouncement(announcement)" class="text-red-600 hover:text-red-700 transition-colors">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                  </div>
                  <p class="text-gray-600 whitespace-pre-wrap leading-relaxed">{{ announcement.content || announcement.body || announcement.message }}</p>
                </div>
              </div>
            </div>

            <!-- Member Responses -->
            <div v-else-if="frontdeskSubtab === 'fd-member-responses' && hasFrontdeskMembershipsAccess" class="group relative rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="mb-6">
                <h2 class="text-xl font-black uppercase tracking-tight text-gray-900">Member Questionnaire Responses</h2>
                <p class="text-sm text-gray-400 mt-1">View member questionnaire submissions</p>
              </div>
              <div v-if="fdResponsesLoading" class="text-center py-16">
                <div class="inline-block animate-spin rounded-full h-12 w-12 border-4 border-red-500 border-t-transparent"></div>
                <p class="text-gray-400 mt-4 font-medium">Loading responses...</p>
              </div>
              <div v-else-if="frontdeskMemberResponses.length === 0" class="text-center py-16">
                <p class="text-lg font-bold text-gray-400">No Responses Yet</p>
                <p class="text-sm text-gray-400 mt-1">Member questionnaire responses will appear here</p>
              </div>
              <div v-else class="space-y-4">
                <div v-for="response in frontdeskMemberResponses" :key="response.id" class="group/card relative rounded-2xl border border-gray-200 bg-white p-6 transition-all hover:border-red-200 hover:shadow-xl hover:-translate-y-0.5">
                  <h3 class="text-lg font-bold text-gray-900 mb-4">{{ response.member?.name || response.member?.first_name && (response.member.first_name + ' ' + (response.member.last_name || '')).trim() || 'Unknown Member' }}</h3>
                  <div class="space-y-3">
                    <div v-for="(answer, index) in fdParseResponses(response.responses)" :key="index" class="border-l-2 border-red-500 pl-4">
                      <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-1">{{ answer.question }}</p>
                      <p class="text-gray-900 font-medium">{{ answer.answer }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div v-else class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
              This frontdesk submodule is not available for the current account.
            </div>
          </div>

          <!-- Frontdesk Modals -->
          <div v-if="showFdCreateFeeModal" class="fixed inset-0 bg-gray-900/30 backdrop-blur-md flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full max-h-[90vh] overflow-y-auto border border-gray-200 shadow-2xl">
              <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>
              <div class="p-6 border-b border-gray-200">
                <h3 class="text-xl font-black uppercase tracking-tight text-gray-900">{{ fdEditingFee ? 'Edit' : 'Create' }} Membership Fee</h3>
                <p class="text-sm text-gray-400 mt-1">Configure membership pricing and details</p>
              </div>
              <form @submit.prevent="fdSaveFee" class="p-6 space-y-4">
                <div>
                  <label class="block text-sm font-bold text-gray-900 mb-2">Membership Type</label>
                  <select v-model="fdFeeTypeSelection" @change="fdOnFeeTypeChange" required class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all">
                    <option value="" disabled>Select a type...</option>
                    <option value="Basic">Basic</option>
                    <option value="Premium">Premium</option>
                    <option value="VIP">VIP</option>
                    <option value="Student">Student</option>
                    <option value="Senior">Senior</option>
                    <option value="custom">Other / Promo (specify below)</option>
                  </select>
                  <input v-if="fdFeeTypeSelection === 'custom'" v-model="fdFeeForm.membership_type" type="text" required placeholder="e.g., Summer Promo..." class="mt-2 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all" />
                </div>
                <div>
                  <label class="block text-sm font-bold text-gray-900 mb-2">Duration (months)</label>
                  <select v-model="fdFeeDurationSelection" @change="fdOnFeeDurationChange" required class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all">
                    <option value="" disabled>Select a duration...</option>
                    <option value="1">1 month</option>
                    <option value="2">2 months</option>
                    <option value="3">3 months</option>
                    <option value="6">6 months</option>
                    <option value="12">12 months</option>
                    <option value="custom">Custom (enter below)</option>
                  </select>
                  <input v-if="fdFeeDurationSelection === 'custom'" v-model.number="fdFeeForm.duration_months" type="number" required min="1" placeholder="Enter number of months" class="mt-2 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all" />
                </div>
                <div>
                  <label class="block text-sm font-bold text-gray-900 mb-2">Price (₱)</label>
                  <input v-model.number="fdFeeForm.price" type="number" required min="0" step="0.01" class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all" />
                </div>
                <div>
                  <label class="block text-sm font-bold text-gray-900 mb-2">Description (optional)</label>
                  <textarea v-model="fdFeeForm.description" rows="3" placeholder="Benefits and features..." class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all resize-none"></textarea>
                </div>
                <div class="flex gap-3 pt-4">
                  <button type="button" @click="fdCloseFeeModal" class="flex-1 rounded-xl border-2 border-gray-900 bg-white px-4 py-2.5 font-bold uppercase tracking-wider text-gray-900 transition-all hover:bg-gray-900 hover:text-white">Cancel</button>
                  <button type="submit" class="group/btn relative flex-1 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-4 py-2.5 font-bold uppercase tracking-wider text-white shadow-lg transition-all hover:scale-[1.02]"><span class="relative">{{ fdEditingFee ? 'Update' : 'Create' }}</span></button>
                </div>
              </form>
            </div>
          </div>

          <div v-if="showFdAnnouncementModal" class="fixed inset-0 bg-gray-900/30 backdrop-blur-md flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto border border-gray-200 shadow-2xl">
              <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>
              <div class="p-6 border-b border-gray-200">
                <h3 class="text-xl font-black uppercase tracking-tight text-gray-900">Create Announcement</h3>
                <p class="text-sm text-gray-400 mt-1">Broadcast a message to all members</p>
              </div>
              <form @submit.prevent="fdSaveAnnouncement" class="p-6 space-y-4">
                <div>
                  <label class="block text-sm font-bold text-gray-900 mb-2">Title</label>
                  <input v-model="fdAnnouncementForm.title" type="text" required placeholder="Announcement title..." class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all" />
                </div>
                <div>
                  <label class="block text-sm font-bold text-gray-900 mb-2">Content</label>
                  <textarea v-model="fdAnnouncementForm.content" rows="6" required placeholder="Write your announcement here..." class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 placeholder-gray-400 shadow-sm outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100 transition-all resize-none"></textarea>
                </div>
                <div class="flex gap-3 pt-4">
                  <button type="button" @click="showFdAnnouncementModal = false" class="flex-1 rounded-xl border-2 border-gray-900 bg-white px-4 py-2.5 font-bold uppercase tracking-wider text-gray-900 transition-all hover:bg-gray-900 hover:text-white">Cancel</button>
                  <button type="submit" class="group/btn relative flex-1 overflow-hidden rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-4 py-2.5 font-bold uppercase tracking-wider text-white shadow-lg transition-all hover:scale-[1.02]"><span class="relative">Publish</span></button>
                </div>
              </form>
            </div>
          </div>

          <div v-else-if="activeTab === 'reports'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="mb-6 flex items-center justify-between">
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Dashboard Reports</h2>
                  <p class="text-sm text-gray-500">Chart-driven analytics and DSS insights from your center performance data.</p>
                </div>
                <button @click="refreshOwnerReportsPanel" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 hover:bg-gray-50">Refresh</button>
              </div>

              <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-2xl border border-gray-200/60 bg-white p-5 shadow-sm">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Total Members</p>
                  <p class="mt-2 text-3xl font-black text-gray-900">{{ reportStats.totalMembers }}</p>
                </article>
                <article class="rounded-2xl border border-gray-200/60 bg-white p-5 shadow-sm">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Active Today</p>
                  <p class="mt-2 text-3xl font-black text-gray-900">{{ reportStats.activeToday }}</p>
                </article>
                <article class="rounded-2xl border border-gray-200/60 bg-white p-5 shadow-sm">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Sessions This Week</p>
                  <p class="mt-2 text-3xl font-black text-gray-900">{{ reportStats.classesThisWeek }}</p>
                </article>
                <article class="rounded-2xl border border-gray-200/60 bg-white p-5 shadow-sm">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Monthly Revenue</p>
                  <p class="mt-2 text-3xl font-black text-gray-900">{{ formatCurrency(reportStats.monthlyRevenue) }}</p>
                </article>
              </div>

              <div v-if="canViewReportsSessions" class="mt-6 rounded-2xl border border-gray-200/60 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                  <div>
                    <h3 class="text-lg font-bold text-gray-900">Trainer Sessions This Week</h3>
                    <p class="text-sm text-gray-500">Scheduled trainer classes and sessions for this week.</p>
                  </div>
                  <button @click="refreshOwnerReportsPanel" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 hover:bg-gray-50">Refresh Sessions</button>
                </div>

                <div v-if="trainingSessionsLoading || reportStatsLoading" class="text-center py-6">
                  <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                  <p class="text-sm text-gray-500 mt-2">Loading trainer sessions...</p>
                </div>
                <div v-else-if="reportSessionsThisWeek.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4 text-sm text-gray-500">
                  No trainer sessions scheduled this week.
                </div>
                <div v-else class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                  <div
                    v-for="session in reportSessionsThisWeek"
                    :key="`report-week-session-${session.id}`"
                    class="rounded-2xl border p-4 transition-all"
                    :class="String(session.status || '').toLowerCase() === 'cancelled' ? 'border-red-200 bg-red-50/40' : 'border-gray-200 bg-white hover:bg-red-50'"
                  >
                    <div class="flex items-start justify-between gap-3">
                      <div class="min-w-0">
                        <h4 class="text-base font-semibold text-gray-900">{{ session.class_name || 'Training Session' }}</h4>
                        <p class="text-xs text-gray-400 mt-1">{{ formatDateOnly(session.start_at) }} · {{ formatTime(session.start_at) }} - {{ formatTime(session.end_at) }}</p>
                      </div>
                      <span
                        class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] border"
                        :class="String(session.status || '').toLowerCase() === 'cancelled'
                          ? 'bg-red-50 text-red-700 border-red-200'
                          : String(session.status || '').toLowerCase() === 'completed'
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                            : String(session.status || '').toLowerCase() === 'ongoing'
                              ? 'bg-blue-50 text-blue-700 border-blue-200'
                              : 'bg-amber-50 text-amber-700 border-amber-200'"
                      >
                        {{ String(session.status || 'scheduled').replace(/_/g, ' ') }}
                      </span>
                    </div>
                    <div class="mt-3 text-sm text-gray-500">Trainer: {{ session.trainer_name || '—' }}</div>
                    <div class="text-sm text-gray-500">Max Capacity: {{ session.max_capacity ?? '—' }}</div>
                  </div>
                </div>
              </div>

              <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 rounded-2xl border border-gray-200/60 bg-white p-6 shadow-sm">
                  <h3 class="text-lg font-bold text-gray-900 mb-6">Weekly Attendance</h3>
                  <div class="h-64 relative">
                    <canvas ref="reportAttendanceChart"></canvas>
                  </div>
                </div>

                <div class="rounded-2xl border border-gray-200/60 bg-white p-6 shadow-sm">
                  <h3 class="text-lg font-bold text-gray-900 mb-6">Members by Tier</h3>
                  <div class="h-64 relative">
                    <canvas ref="reportDisciplineChart"></canvas>
                  </div>
                </div>
              </div>

              <div class="mt-6 rounded-2xl border border-gray-200/60 bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-6">Monthly Revenue Trend</h3>
                <div class="h-64 relative">
                  <canvas ref="reportRevenueChart"></canvas>
                </div>
              </div>

              <div class="mt-6 rounded-2xl border border-gray-200/60 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-3 mb-6">
                  <div class="w-10 h-10 bg-red-500/15 rounded-xl flex items-center justify-center ring-1 ring-red-100 flex-shrink-0">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                    </svg>
                  </div>
                  <div>
                    <h3 class="text-lg font-bold text-gray-900">DSS Insights &amp; Recommendations</h3>
                    <p class="text-xs text-gray-400">Automated analysis of your center performance data</p>
                  </div>
                </div>

                <div v-if="reportStatsLoading" class="flex items-center gap-2 text-gray-400 text-sm py-4">
                  <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                  </svg>
                  Analyzing performance data...
                </div>

                <div v-else-if="dssInsights.length === 0" class="text-gray-400 text-sm py-4 text-center">
                  No performance data available yet.
                </div>

                <div v-else class="space-y-3">
                  <div
                    v-for="insight in dssInsights"
                    :key="insight.title"
                    :class="[
                      'flex gap-4 p-4 rounded-xl border transition-all',
                      insight.type === 'danger' ? 'bg-red-50 border-red-200' :
                      insight.type === 'warning' ? 'bg-amber-50 border-amber-200' :
                      insight.type === 'success' ? 'bg-emerald-50 border-emerald-200' :
                      'bg-blue-50 border-blue-200'
                    ]"
                  >
                    <div class="shrink-0 mt-1">
                      <span
                        :class="[
                          'inline-flex items-center justify-center w-8 h-8 rounded-lg',
                          insight.type === 'danger' ? 'bg-red-100 text-red-600' :
                          insight.type === 'warning' ? 'bg-amber-100 text-amber-600' :
                          insight.type === 'success' ? 'bg-emerald-100 text-emerald-600' :
                          'bg-blue-100 text-blue-600'
                        ]"
                      >
                        !
                      </span>
                    </div>
                    <div class="space-y-1 min-w-0">
                      <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[10px] font-black uppercase tracking-[0.15em] text-gray-500">{{ insight.category }}</span>
                        <span class="text-sm font-semibold text-gray-900">{{ insight.title }}</span>
                      </div>
                      <p class="text-sm text-gray-600">{{ insight.description }}</p>
                      <p class="text-sm text-gray-700"><span class="font-semibold">Suggested action:</span> {{ insight.action }}</p>
                    </div>
                  </div>
                </div>
              </div>
            </section>
          </div>

          <div v-else-if="activeTab === 'staff-accounts'" class="space-y-6">
            <section class="rounded-3xl border border-gray-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
              <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                  <p class="text-[10px] font-black uppercase tracking-[0.22em] text-gray-400">RBAC Workspace</p>
                  <h2 class="mt-1 text-2xl font-black tracking-tight text-gray-900">Staff Accounts</h2>
                  <p class="mt-1 text-sm text-gray-500">Create staff accounts with SaaS-style role presets and module-level permissions.</p>
                </div>
                <button @click="loadStaffPermissionCards" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 transition-all hover:border-red-200 hover:bg-red-50 hover:text-red-600">Refresh Permissions</button>
              </div>

              <div class="grid grid-cols-1 gap-6 xl:grid-cols-[1.25fr,0.75fr]">
                <div class="rounded-2xl border border-gray-200 bg-gradient-to-br from-white to-gray-50 p-5">
                  <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Create Account</p>
                  <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
                    <input v-model="staffCreateForm.first_name" type="text" placeholder="First name" class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100" />
                    <input v-model="staffCreateForm.last_name" type="text" placeholder="Last name" class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100" />

                    <div class="md:col-span-2">
                      <div class="relative">
                        <input
                          v-model="staffCreateForm.email"
                          type="email"
                          placeholder="Email"
                          @input="checkStaffEmailDebounced"
                          class="w-full rounded-xl border bg-white px-4 py-3 pr-11 text-sm text-gray-900 outline-none transition-all focus:ring-4"
                          :class="staffEmailError
                            ? 'border-red-300 focus:border-red-400 focus:ring-red-100'
                            : 'border-gray-200 focus:border-red-400 focus:ring-red-100'"
                        />
                        <div v-if="checkingStaffEmail" class="absolute inset-y-0 right-0 flex items-center pr-4">
                          <div class="h-4 w-4 animate-spin rounded-full border-2 border-red-500 border-t-transparent"></div>
                        </div>
                        <div v-else-if="staffEmailAvailable && staffCreateForm.email && !staffEmailError" class="absolute inset-y-0 right-0 flex items-center pr-4">
                          <svg class="h-4 w-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                          </svg>
                        </div>
                      </div>
                      <p v-if="staffEmailError" class="mt-2 text-xs font-semibold text-red-600">{{ staffEmailError }}</p>
                      <p v-if="staffEmailSuggestion" class="mt-1 text-xs text-amber-600">
                        Did you mean:
                        <button type="button" @click="applyStaffEmailSuggestion" class="font-bold underline hover:text-amber-500">{{ staffEmailSuggestion }}</button>?
                      </p>
                    </div>

                    <div class="relative">
                      <select v-model="staffCreateForm.sex" class="w-full appearance-none rounded-xl border border-gray-200 bg-gradient-to-b from-white to-gray-50 px-4 py-3 pr-10 text-sm font-medium text-gray-900 outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100">
                        <option value="">Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                      </select>
                      <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                      </svg>
                    </div>

                    <div>
                      <input
                        v-model="staffCreateForm.phone"
                        type="text"
                        placeholder="Phone (+63...)"
                        @input="formatStaffContactNumber"
                        @paste="handleStaffContactPaste"
                        class="w-full rounded-xl border bg-white px-4 py-3 text-sm text-gray-900 outline-none transition-all focus:ring-4"
                        :class="staffContactValid || !staffCreateForm.phone || staffCreateForm.phone === '+63'
                          ? 'border-gray-200 focus:border-red-400 focus:ring-red-100'
                          : 'border-amber-300 focus:border-amber-400 focus:ring-amber-100'"
                      />
                      <p v-if="staffCreateForm.phone && staffCreateForm.phone !== '+63' && !staffContactValid" class="mt-2 text-xs font-semibold text-amber-600">Use PH mobile format: +639XXXXXXXXX</p>
                    </div>

                    <input v-model="staffCreateForm.role_name" type="text" placeholder="Role name (e.g. trainer, receptionist, cashier)" class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100 md:col-span-2" />

                    <div class="relative">
                      <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm text-gray-400">₱</span>
                      <input v-model="staffCreateForm.salary" type="number" min="0" step="0.01" placeholder="Monthly salary (required)" class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-8 pr-4 text-sm text-gray-900 outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100" />
                    </div>

                    <div>
                      <label class="mb-1 block text-xs font-semibold text-gray-500">Hire Date</label>
                      <input v-model="staffCreateForm.hire_date" type="date" class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition-all focus:border-red-400 focus:ring-4 focus:ring-red-100" />
                    </div>
                  </div>

                  <div class="mt-5 flex items-center justify-between rounded-xl border border-gray-200 bg-white px-4 py-3">
                    <p class="text-xs font-semibold text-gray-500">{{ staffSelectedPermissionCount }} permissions selected</p>
                    <button @click="createStaffAccount" :disabled="creatingStaffFromRole || staffSelectedPermissionCount === 0 || Boolean(staffEmailError) || checkingStaffEmail" class="rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-2.5 text-xs font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 transition-all hover:shadow-red-600/35 disabled:opacity-60">{{ creatingStaffFromRole ? 'Creating...' : 'Create Staff Account' }}</button>
                  </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5">
                  <div class="flex items-center justify-between gap-3">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Module Permissions</p>
                    <span class="text-[10px] font-bold uppercase tracking-[0.14em] text-gray-500">{{ staffSelectedPermissionCount }} selected</span>
                  </div>
                  <input
                    v-model="modulePermissionSearch"
                    type="text"
                    placeholder="Search modules..."
                    class="mt-3 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-700 outline-none transition-all focus:border-red-300 focus:bg-white focus:ring-4 focus:ring-red-100"
                  />
                  <div v-if="loadingSavedRoleProfiles" class="mt-4 text-sm text-gray-500">Loading permissions...</div>
                  <div v-else-if="staffPermissionModules.length === 0" class="mt-4 rounded-xl border border-dashed border-gray-300 bg-gray-50 p-4 text-sm text-gray-500">No permission modules found.</div>
                  <div v-else class="mt-4 space-y-3 max-h-[470px] overflow-y-auto pr-1">
                    <article v-for="module in staffPermissionModules" :key="`module-${module.key}`" class="rounded-xl border border-gray-200 bg-gray-50/80 p-3 transition-all hover:border-red-200 hover:bg-white">
                      <p class="text-sm font-semibold text-gray-900">{{ module.name }}</p>
                      <div class="mt-2 space-y-2">
                        <label
                          v-for="perm in module.permissions"
                          :key="`perm-${module.key}-${perm.key}`"
                          class="flex items-center justify-between gap-2 rounded-lg border border-transparent bg-white px-2.5 py-2 text-xs text-gray-700 transition-all hover:border-red-200"
                        >
                          <span>{{ perm.label }}</span>
                          <input
                            type="checkbox"
                            class="h-4 w-4 rounded border-gray-300 text-red-600"
                            :checked="isStaffPermissionChecked(module.key, perm.key)"
                            @change="toggleStaffPermission(module.key, perm.key, $event.target.checked)"
                          />
                        </label>
                      </div>
                    </article>
                  </div>
                </div>
              </div>
            </section>
          </div>

          <div v-else-if="activeTab === 'training-management'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-4 shadow-sm">
              <div class="flex flex-wrap gap-3">
                <button
                  @click="trainingManagementSubtab = 'session-schedule'"
                  :class="[
                    'rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] transition-all',
                    trainingManagementSubtab === 'session-schedule'
                      ? 'bg-red-600 text-white shadow-sm'
                      : 'border border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-red-600'
                  ]"
                >Class Scheduling</button>
                <button
                  @click="trainingManagementSubtab = 'session-attendance'"
                  :class="[
                    'rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] transition-all',
                    trainingManagementSubtab === 'session-attendance'
                      ? 'bg-red-600 text-white shadow-sm'
                      : 'border border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-red-600'
                  ]"
                >Session Attendance</button>
                <button
                  @click="trainingManagementSubtab = 'session-requests'"
                  :class="[
                    'rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.18em] transition-all',
                    trainingManagementSubtab === 'session-requests'
                      ? 'bg-red-600 text-white shadow-sm'
                      : 'border border-gray-200 bg-white text-gray-600 hover:border-red-200 hover:text-red-600'
                  ]"
                >Member Requests</button>
              </div>
            </section>

            <section v-if="trainingManagementSubtab === 'session-schedule'" class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="mb-6 flex items-center justify-between">
                <div>
                  <h2 class="text-xl font-bold text-gray-900">Training Management</h2>
                  <p class="text-sm text-gray-500">Schedule classes and manage training sessions under your training center scope.</p>
                </div>
                <div class="flex items-center gap-2">
                  <button
                    v-if="canManageTrainingSessions"
                    @click="openCreateClassModal"
                    class="rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/20 hover:shadow-xl"
                  >Create Class</button>
                  <button @click="loadTrainingSessions" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 hover:bg-gray-50">Refresh</button>
                </div>
              </div>

              <div v-if="trainingSessionsLoading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                <p class="text-sm text-gray-500 mt-2">Loading sessions...</p>
              </div>

              <div v-else-if="trainingSessions.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                No training sessions found.
              </div>

              <div v-else class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                <article v-for="session in trainingSessions" :key="session.id" class="rounded-xl border border-gray-200 bg-white p-4">
                  <div class="mb-2 flex items-start justify-between gap-2">
                    <p class="font-bold text-gray-900">{{ classNames[session.id] || session.class_name || session.title || session.name || 'Training Session' }}</p>
                    <div class="flex flex-col items-end gap-1.5">
                      <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] border" :class="session.type === 'class' ? 'bg-red-50 text-red-600 border-red-200' : 'bg-blue-50 text-blue-600 border-blue-200'">
                        {{ session.type === 'class' ? 'Class' : 'Coaching' }}
                      </span>
                      <span v-if="isSessionEnded(session) && Number(session.booked_count || 0) === 0" class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] border bg-gray-100 text-gray-500 border-gray-300">
                        Ended · No Bookings
                      </span>
                      <span v-else-if="isSessionEnded(session)" class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] border bg-gray-100 text-gray-500 border-gray-300">
                        Ended
                      </span>
                    </div>
                  </div>
                  <p class="text-sm text-gray-500">{{ formatDateOnly(session.start_at || session.session_date || session.date || session.start_date) }}</p>
                  <p class="mt-1 text-xs text-gray-500">{{ formatTime(session.start_time || session.start_at) }} - {{ formatTime(session.end_time || session.end_at) }}</p>
                  <div class="mt-2 grid grid-cols-2 gap-2 text-[11px]">
                    <p class="rounded-lg border border-gray-200 bg-gray-50 px-2 py-1 text-gray-600">
                      <span class="font-semibold text-gray-700">Capacity:</span>
                      {{ Number(session.max_capacity || 0) > 0 ? Number(session.max_capacity || 0) : '-' }}
                    </p>
                    <p class="rounded-lg border border-gray-200 bg-gray-50 px-2 py-1" :class="Math.max(0, Number(session.max_capacity || 0) - Number(session.booked_count || 0)) > 0 ? 'text-emerald-700' : 'text-red-600'">
                      <span class="font-semibold">Remaining:</span>
                      {{ Number(session.max_capacity || 0) > 0 ? Math.max(0, Number(session.max_capacity || 0) - Number(session.booked_count || 0)) : '-' }}
                    </p>
                  </div>

                  <!-- Booked Members -->
                  <div class="mt-3">
                    <p class="text-[10px] font-black uppercase tracking-[0.15em] text-gray-400 mb-1.5">
                      Booked Members
                      <span class="ml-1 rounded-full bg-red-100 px-1.5 py-0.5 text-[9px] font-bold text-red-600">{{ (session.active_paid_bookings || []).length }}</span>
                    </p>
                    <div v-if="(session.active_paid_bookings || []).length === 0" class="rounded-lg border border-dashed border-gray-200 bg-gray-50 px-3 py-2 text-[11px] text-gray-400">
                      No members booked yet.
                    </div>
                    <ul v-else class="space-y-2">
                      <li
                        v-for="booking in session.active_paid_bookings"
                        :key="booking.id"
                        class="flex items-center gap-3 rounded-lg border border-gray-100 bg-gray-50 px-3 py-2"
                      >
                        <!-- Profile picture -->
                        <div class="h-9 w-9 flex-shrink-0 rounded-full bg-gray-200 overflow-hidden ring-2 ring-white">
                          <img
                            v-if="booking.member?.profile_photo_url"
                            :src="resolvePhotoUrl(booking.member.profile_photo_url)"
                            class="h-full w-full object-cover"
                            alt="Member"
                          />
                          <div v-else class="h-full w-full flex items-center justify-center text-[11px] font-bold text-gray-500 uppercase">
                            {{ (booking.member?.full_name || booking.member?.name || '?').charAt(0) }}
                          </div>
                        </div>
                        <!-- Info -->
                        <div class="min-w-0 flex-1">
                          <p class="text-[12px] font-bold text-gray-800 truncate">{{ booking.member?.full_name || booking.member?.name || 'Unknown Member' }}</p>
                          <div class="flex flex-wrap items-center gap-1.5 mt-0.5">
                            <span class="text-[10px] text-gray-500">{{ booking.member?.weight_division_name || 'Unclassified' }}</span>
                            <span v-if="booking.member?.weight_kg" class="text-[10px] text-gray-400">· {{ Number(booking.member.weight_kg).toFixed(1) }} kg</span>
                          </div>
                        </div>
                        <span class="flex-shrink-0 rounded-full bg-emerald-100 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide text-emerald-700">{{ booking.status }}</span>
                      </li>
                    </ul>
                  </div>

                  <div class="mt-3 space-y-3">
                    <div>
                      <label class="text-[10px] font-black uppercase tracking-[0.15em] text-gray-400">Class Name</label>
                      <input
                        v-model="classNames[session.id]"
                        type="text"
                        placeholder="Enter class name"
                        class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"
                        :disabled="!canManageTrainingSessions || (!!session.class_name && !!session.class_level)"
                      />
                    </div>
                    <div>
                      <label class="text-[10px] font-black uppercase tracking-[0.15em] text-gray-400">Level</label>
                      <select
                        v-model="classLevels[session.id]"
                        class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"
                        :disabled="!canManageTrainingSessions || (!!session.class_name && !!session.class_level)"
                      >
                        <option value="" disabled>Select level</option>
                        <option value="beginner">Beginner</option>
                        <option value="intermediate">Intermediate</option>
                        <option value="advanced">Advanced</option>
                      </select>
                    </div>
                    <button
                      v-if="canManageTrainingSessions && (!session.class_name || !session.class_level)"
                      @click="saveClassDetails(session)"
                      :disabled="savingClass[session.id] || !classNames[session.id] || !classLevels[session.id]"
                      class="w-full rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-4 py-2 text-[11px] font-bold uppercase tracking-[0.14em] text-white shadow-lg shadow-red-600/20 disabled:opacity-50"
                    >{{ savingClass[session.id] ? 'Saving...' : 'Save Class Details' }}</button>
                    <button
                      v-if="canManageTrainingSessions && String(session.status || '').toLowerCase() === 'scheduled' && !isSessionEnded(session)"
                      @click="cancelTrainingSession(session)"
                      :disabled="sessionCancelBusy[session.id]"
                      class="w-full rounded-xl border border-red-200 bg-red-50 px-4 py-2 text-[11px] font-bold uppercase tracking-[0.14em] text-red-700 hover:bg-red-100 disabled:opacity-50"
                    >{{ sessionCancelBusy[session.id] ? 'Cancelling...' : 'Cancel Class' }}</button>
                    <p v-if="String(session.status || '').toLowerCase() === 'cancelled'" class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-[11px] font-semibold uppercase tracking-[0.12em] text-red-700">
                      Class Cancelled
                    </p>
                  </div>
                </article>
              </div>
            </section>

            <section v-if="trainingManagementSubtab === 'session-attendance'" class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="mb-4 flex items-center justify-between">
                <div>
                  <h3 class="text-lg font-bold text-gray-900">Sessions Attendance</h3>
                  <p class="text-sm text-gray-500">Check in and check out per class or coaching session.</p>
                </div>
                <button @click="loadTrainingSessions" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 hover:bg-gray-50">Refresh</button>
              </div>

              <div class="mb-5 flex flex-wrap gap-2">
                <button @click="sessionView = 'all'" :class="['rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] border transition-all', sessionView === 'all' ? 'bg-red-50 text-red-600 border-red-200' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50']">All</button>
                <button @click="sessionView = 'today'" :class="['rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] border transition-all', sessionView === 'today' ? 'bg-red-50 text-red-600 border-red-200' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50']">Today</button>
                <button @click="sessionView = 'week'" :class="['rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] border transition-all', sessionView === 'week' ? 'bg-red-50 text-red-600 border-red-200' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50']">This Week</button>
                <button @click="sessionView = 'calendar'" :class="['rounded-xl px-4 py-2 text-xs font-bold uppercase tracking-[0.14em] border transition-all', sessionView === 'calendar' ? 'bg-red-50 text-red-600 border-red-200' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-50']">Calendar View</button>
              </div>

              <div v-if="sessionView === 'calendar'" class="rounded-2xl border border-gray-200 bg-white p-5">
                <div class="mb-4 flex items-center justify-between">
                  <button @click="changeTrainingCalendarMonth(-1)" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">&lt;</button>
                  <h4 class="text-sm font-bold text-gray-900">{{ trainingCalendarLabel }}</h4>
                  <button @click="changeTrainingCalendarMonth(1)" class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-50">&gt;</button>
                </div>

                <div class="mb-2 grid grid-cols-7 gap-2 text-center text-xs font-semibold text-gray-400">
                  <div>Sun</div><div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
                </div>

                <div class="grid grid-cols-7 gap-2">
                  <div v-for="(day, idx) in trainingCalendarDays" :key="day.date ? day.date.toISOString() : `empty-${idx}`" class="min-h-[68px]">
                    <button
                      v-if="day.date"
                      @click="selectTrainingCalendarDate(day.date)"
                      class="h-full w-full rounded-xl border p-2 text-left transition-all"
                      :class="isSameDay(day.date, selectedTrainingCalendarDate) ? 'bg-red-50 border-red-200 text-red-700' : 'bg-gray-50/50 border-gray-200 text-gray-700 hover:bg-gray-100'"
                    >
                      <div class="text-xs font-semibold">{{ day.date.getDate() }}</div>
                      <div v-if="day.sessionsCount > 0" class="mt-2 inline-flex rounded-full border border-red-200 bg-red-50 px-2 py-0.5 text-[10px] font-semibold text-red-600">{{ day.sessionsCount }}</div>
                    </button>
                    <div v-else class="h-full rounded-xl border border-dashed border-gray-100"></div>
                  </div>
                </div>

                <div class="mt-5">
                  <p class="text-xs font-bold uppercase tracking-[0.12em] text-gray-500">Sessions on {{ selectedTrainingCalendarDate ? formatDateOnly(selectedTrainingCalendarDate) : '-' }}</p>
                  <div v-if="trainingCalendarSelectedSessions.length === 0" class="mt-2 text-sm text-gray-400">No sessions scheduled for this day.</div>
                  <div v-else class="mt-2 space-y-2">
                    <article v-for="session in trainingCalendarSelectedSessions" :key="`calendar-session-${session.id}`" class="rounded-xl border border-gray-200 bg-gray-50 p-3">
                      <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-bold text-gray-900">{{ session.class_name || session.title || 'Session' }}</p>
                        <p class="text-xs text-gray-500">{{ formatTime(session.start_time || session.start_at) }} - {{ formatTime(session.end_time || session.end_at) }}</p>
                      </div>
                    </article>
                  </div>
                </div>
              </div>

              <div v-else class="overflow-x-auto rounded-2xl border border-gray-200 bg-white">
                <table class="w-full text-sm">
                  <thead class="bg-gray-50 text-[10px] font-black uppercase tracking-[0.2em] text-gray-400 border-b border-gray-100">
                    <tr>
                      <th class="px-4 py-3 text-left">Type</th>
                      <th class="px-4 py-3 text-left">Date</th>
                      <th class="px-4 py-3 text-left">Time</th>
                      <th class="px-4 py-3 text-left">Check In</th>
                      <th class="px-4 py-3 text-left">Check Out</th>
                      <th class="px-4 py-3 text-left">Minutes</th>
                      <th class="px-4 py-3 text-left">Status</th>
                      <th class="px-4 py-3 text-left">Action</th>
                    </tr>
                  </thead>
                  <tbody class="divide-y divide-gray-100">
                    <tr v-for="session in sortedFilteredSessions" :key="`attendance-${session.id}`" class="hover:bg-red-50/30 transition-colors">
                      <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] border" :class="session.type === 'class' ? 'bg-red-50 text-red-600 border-red-200' : 'bg-blue-50 text-blue-600 border-blue-200'">{{ session.type === 'class' ? 'Class' : 'Coach' }}</span></td>
                      <td class="px-4 py-3 text-gray-600">{{ formatDateOnly(session.start_at || session.session_date || session.date) }}</td>
                      <td class="px-4 py-3 text-gray-600">{{ formatTime(session.start_time || session.start_at) }} - {{ formatTime(session.end_time || session.end_at) }}</td>
                      <td class="px-4 py-3 text-gray-600">{{ getSessionAttendance(session)?.check_in ? formatTime(getSessionAttendance(session).check_in) : '-' }}</td>
                      <td class="px-4 py-3 text-gray-600">{{ getSessionAttendance(session)?.check_out ? formatTime(getSessionAttendance(session).check_out) : '-' }}</td>
                      <td class="px-4 py-3 text-gray-700 font-semibold">{{ getSessionMinutes(session) }}</td>
                      <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.12em] border" :class="getSessionDisplayStatus(session) === 'present' ? 'bg-emerald-50 text-emerald-600 border-emerald-200' : getSessionDisplayStatus(session) === 'pending' ? 'bg-blue-50 text-blue-600 border-blue-200' : getSessionDisplayStatus(session) === 'absent' ? 'bg-red-50 text-red-600 border-red-200' : getSessionDisplayStatus(session) === 'ended' ? 'bg-gray-100 text-gray-500 border-gray-300' : 'bg-gray-100 text-gray-500 border-gray-200'">{{ getSessionDisplayStatus(session) }}</span></td>
                      <td class="px-4 py-3">
                        <div v-if="isSessionEnded(session) && !getSessionAttendance(session)?.check_in" class="text-[11px] text-gray-400 italic">
                          Session ended
                        </div>
                        <div v-else-if="!isSessionToday(session)" class="text-[11px] text-gray-400 italic">
                          Check in/out is only available for today's sessions
                        </div>
                        <div v-else class="space-y-2">
                          <input v-model="sessionCheckInAt[session.id]" type="time" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-xs text-gray-900 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100" :disabled="!canManageTrainingSessions || !isSessionToday(session) || !!getSessionAttendance(session)?.check_in || isSessionAbsent(session) || session.status === 'cancelled'" />
                          <button @click="checkInSession(session)" :disabled="!canManageTrainingSessions || !isSessionToday(session) || sessionActionLoading || !!getSessionAttendance(session)?.check_in || !isSessionPending(session) || session.status === 'cancelled'" class="w-full rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-white disabled:opacity-50">Check In</button>
                          <input v-model="sessionCheckOutAt[session.id]" type="time" class="w-full rounded-xl border border-gray-200 bg-white px-3 py-1.5 text-xs text-gray-900 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100" :disabled="!canManageTrainingSessions || !isSessionToday(session) || !getSessionAttendance(session)?.check_in || !!getSessionAttendance(session)?.check_out || isSessionAbsent(session) || session.status === 'cancelled'" />
                          <button @click="checkOutSession(session)" :disabled="!canManageTrainingSessions || !isSessionToday(session) || sessionActionLoading || !getSessionAttendance(session)?.check_in || !!getSessionAttendance(session)?.check_out || isSessionAbsent(session) || session.status === 'completed' || session.status === 'cancelled'" class="w-full rounded-xl border border-gray-300 bg-white px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-gray-700 disabled:opacity-50">Check Out</button>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </section>

            <section v-if="trainingManagementSubtab === 'session-requests'" class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="mb-4 flex items-center justify-between">
                <div>
                  <h3 class="text-lg font-bold text-gray-900">Member Class & Sparring Requests</h3>
                  <p class="text-sm text-gray-500">Review requests sent by members for trainer-led classes or sparring sessions.</p>
                </div>
                <button @click="loadTrainerSessionRequests" class="rounded-xl border border-gray-200 bg-white px-4 py-2 text-xs font-bold uppercase tracking-wider text-gray-700 hover:bg-gray-50">Refresh</button>
              </div>

              <div v-if="trainerSessionRequestsLoading" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
                <p class="text-sm text-gray-500 mt-2">Loading requests...</p>
              </div>

              <div v-else-if="trainerSessionRequests.length === 0" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                No member requests found.
              </div>

              <div v-else class="space-y-3">
                <article v-for="item in trainerSessionRequests" :key="`trainer-request-${item.id}`" class="rounded-xl border border-gray-200 bg-white p-4">
                  <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                    <div>
                      <p class="text-sm font-bold text-gray-900">{{ trainerRequestTypeLabel(item) }}</p>
                      <p class="text-xs text-gray-500 mt-1">Member: {{ item.member?.name || `${item.member?.first_name || ''} ${item.member?.last_name || ''}`.trim() || item.member?.email || '-' }}</p>
                      <p class="text-xs text-gray-500">Division: <span class="font-semibold text-gray-700">{{ item.member_weight_division_name || 'Unclassified' }}</span><span v-if="item.member_weight_kg"> ({{ Number(item.member_weight_kg).toFixed(1) }} kg)</span></p>
                      <p class="text-xs text-gray-500">Trainer: {{ item.trainer?.name || `${item.trainer?.first_name || ''} ${item.trainer?.last_name || ''}`.trim() || item.trainer?.email || '-' }}</p>
                      <p v-if="String(item.request_type || '').toLowerCase() === 'sparring' && String(item.sparring_with || '').toLowerCase() === 'member'" class="text-xs text-gray-500">
                        Assigned Sparring Member:
                        <span class="font-semibold text-gray-700">
                          {{ item.sparringPartnerMember?.name || `${item.sparringPartnerMember?.first_name || ''} ${item.sparringPartnerMember?.last_name || ''}`.trim() || item.sparringPartnerMember?.email || 'To be assigned by trainer' }}
                        </span>
                      </p>
                      <p class="text-xs text-gray-500">Preferred: {{ formatDateOnly(item.preferred_date || item.created_at) }} <span v-if="item.preferred_start_time">| {{ item.preferred_start_time }} - {{ item.preferred_end_time || '--:--' }}</span></p>
                      <p v-if="(item.scheduledSession || item.scheduled_session) && String(item.status || '').toLowerCase() === 'approved'" class="text-xs text-emerald-700">
                        Scheduled: {{ formatDateOnly((item.scheduledSession || item.scheduled_session).start_at) }} | {{ formatTime((item.scheduledSession || item.scheduled_session).start_at) }} - {{ formatTime((item.scheduledSession || item.scheduled_session).end_at) }}
                      </p>
                      <p v-if="(item.scheduledSession || item.scheduled_session) && String(item.status || '').toLowerCase() === 'approved'" class="text-xs text-emerald-700">
                        Session: {{ (item.scheduledSession || item.scheduled_session).class_name || trainerRequestTypeLabel(item) }}
                      </p>
                      <p v-if="item.goals" class="text-xs text-gray-700 mt-2">{{ item.goals }}</p>
                      <p v-if="item.decision_note" class="text-xs mt-1" :class="String(item.status || '').toLowerCase() === 'rejected' ? 'text-red-600' : 'text-emerald-700'">{{ item.decision_note }}</p>
                    </div>
                    <div class="flex flex-col gap-2 items-start md:items-end">
                      <span class="rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-[0.12em] border" :class="trainerRequestStatusClass(item.status)">
                        {{ item.status || 'pending' }}
                      </span>
                      <button
                        v-if="canManageTrainingSessionRequests && String(item.status || '').toLowerCase() === 'pending'"
                        @click="toggleTrainerRequestDetails(item)"
                        :disabled="trainerSessionRequestBusy === item.id"
                        class="rounded-lg border border-gray-200 bg-white px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-gray-700 hover:bg-gray-50 disabled:opacity-50"
                      >
                        {{ trainerRequestDetailsExpanded[item.id] ? 'Hide Details' : 'Review Details' }}
                      </button>
                      <div v-if="canManageTrainingSessionRequests && String(item.status || '').toLowerCase() === 'pending' && trainerRequestDetailsExpanded[item.id]" class="w-full min-w-[280px] space-y-2 rounded-lg border border-emerald-200 bg-emerald-50/40 p-3">
                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-3">
                          <div class="rounded-md border border-gray-200 bg-white px-2 py-1.5">
                            <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-gray-500">Requested Date</p>
                            <p class="mt-1 text-xs font-semibold text-gray-700">{{ item.preferred_date ? formatDateOnly(item.preferred_date) : 'Not provided' }}</p>
                          </div>
                          <div class="rounded-md border border-gray-200 bg-white px-2 py-1.5">
                            <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-gray-500">Requested Start</p>
                            <p class="mt-1 text-xs font-semibold text-gray-700">{{ item.preferred_start_time || 'Not provided' }}</p>
                          </div>
                          <div class="rounded-md border border-gray-200 bg-white px-2 py-1.5">
                            <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-gray-500">Requested End</p>
                            <p class="mt-1 text-xs font-semibold text-gray-700">{{ item.preferred_end_time || 'Not provided' }}</p>
                          </div>
                        </div>

                        <div v-if="requiresTrainerRequestPartner(item)" class="space-y-2">
                          <div class="flex items-center justify-between">
                            <label class="text-[10px] font-bold uppercase tracking-[0.12em] text-gray-600">Assign Sparring Member</label>
                            <span v-if="trainerSessionRequestMemberOptionsLoading[item.id]" class="text-[10px] text-gray-500">Loading...</span>
                          </div>
                          <input
                            v-model="trainerSessionRequestMemberSearch[item.id]"
                            type="text"
                            placeholder="Search name or email"
                            class="w-full rounded-md border border-gray-300 px-2 py-1.5 text-xs text-gray-700 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"
                          />
                          <select
                            v-model.number="trainerSessionRequestApprovalForms[item.id].partnerMemberId"
                            size="6"
                            class="w-full rounded-md border border-gray-300 px-2 py-1.5 text-xs text-gray-700 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500"
                          >
                            <option v-for="member in filteredTrainerRequestMemberOptions(item.id)" :key="`trainer-request-member-${item.id}-${member.id}`" :value="member.id">
                              {{ member.name }} ({{ member.email }}) - {{ member.weight_division_name || 'Unclassified' }}{{ member.weight_kg ? ` (${Number(member.weight_kg).toFixed(1)} kg)` : '' }}
                            </option>
                          </select>
                          <p v-if="!trainerSessionRequestMemberOptionsLoading[item.id] && filteredTrainerRequestMemberOptions(item.id).length === 0" class="text-[11px] text-gray-500">
                            No matching members found.
                          </p>
                        </div>

                        <div class="flex gap-2">
                          <button
                            @click="approveTrainerSessionRequest(item)"
                            :disabled="trainerSessionRequestBusy === item.id"
                            class="rounded-lg bg-emerald-600 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-white hover:bg-emerald-700 disabled:opacity-50"
                          >Approve</button>
                          <button
                            @click="rejectTrainerSessionRequest(item)"
                            :disabled="trainerSessionRequestBusy === item.id"
                            class="rounded-lg bg-red-600 px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-white hover:bg-red-700 disabled:opacity-50"
                          >Reject</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </article>
              </div>
            </section>
          </div>

          <div v-else-if="activeTab === 'location'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="flex items-start gap-4 mb-6">
                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center flex-shrink-0 ring-1 ring-blue-400/30">
                  <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </div>
                <div class="flex-1">
                  <h3 class="text-xl font-semibold text-gray-900">
                    {{ canEditLocation ? 'Pin Your Location' : 'Training Center Location' }}
                  </h3>
                  <p class="text-sm text-gray-500 mt-1">
                    {{ canEditLocation
                      ? 'Set the exact location of your training center on the map. This is what members will see when browsing gyms.'
                      : 'View the saved training center location on the map.' }}
                  </p>
                </div>
              </div>

              <div v-if="!resolvedTrainingCenter" class="rounded-xl border border-dashed border-gray-300 bg-gray-50 p-5 text-sm text-gray-500">
                No training center data found for this account.
              </div>

              <div v-else class="space-y-4">
                <div v-if="canEditLocation" class="bg-red-50/50 border border-blue-200 rounded-xl p-4">
                  <h4 class="text-sm font-semibold text-blue-600 mb-2">How to use:</h4>
                  <ul class="text-sm text-gray-500 space-y-1">
                    <li> -  Click anywhere within the <strong>blue highlighted area</strong> to set your location</li>
                    <li> -  The blue circle shows your registered barangay boundary</li>
                    <li> -  You can only pin your location within your registered barangay for accuracy</li>
                    <li> -  Drag the marker to fine-tune the exact position</li>
                    <li> -  Use the "My Location" button if you're currently at your training center</li>
                    <li> -  Click "Save Location" to update your coordinates</li>
                  </ul>
                </div>

                <div class="relative z-0">
                  <div id="dynamic-location-map" class="w-full h-[500px] rounded-xl border border-gray-200 overflow-hidden"></div>
                </div>

                <div v-if="canEditLocation" class="flex gap-3">
                  <button
                    @click="useCurrentLocation"
                    class="px-4 py-2 rounded-xl text-white bg-blue-600 hover:bg-blue-500 transition-all text-sm font-semibold shadow-lg shadow-blue-600/25"
                  >
                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    </svg>
                    My Location
                  </button>
                  <button
                    @click="saveLocation"
                    :disabled="locationSaving || !currentLocation.lat || !currentLocation.lng"
                    class="px-6 py-2 rounded-xl text-white bg-emerald-600 hover:bg-emerald-500 transition-all text-sm font-semibold shadow-lg shadow-emerald-600/25 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    {{ locationSaving ? 'Saving...' : 'Save Location' }}
                  </button>
                </div>
              </div>
            </section>
          </div>

          <div v-else-if="activeTab === 'settings'" class="space-y-6">
            <section class="rounded-2xl border border-gray-200/60 bg-white/70 p-6 shadow-sm">
              <div class="mb-5">
                <h2 class="text-xl font-bold text-gray-900">Settings</h2>
                <p class="text-sm text-gray-500">Manage your account preferences and profile details.</p>
              </div>

              <SettingsPanel
                :user-role="effectiveRoleKey"
                :show-specialization="hasTrainingSessionsAccess || ['trainer', 'coach'].includes(effectiveRoleKey)"
                @profile-updated="handleProfileUpdated"
                @photo-updated="handlePhotoUpdated"
              />
            </section>
          </div>
        </div>
      </main>
    </div>

    <div v-if="showCreateClassModal" class="fixed inset-0 z-[60] grid place-items-center p-4 bg-gray-900/30 backdrop-blur-md">
      <div class="absolute inset-0" @click="closeCreateClassModal"></div>
      <div class="relative w-full max-w-xl overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/20">
        <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>
        <div class="border-b border-gray-200 p-6">
          <h3 class="text-xl font-black uppercase tracking-tight text-gray-900">Create Class</h3>
          <p class="mt-1 text-sm text-gray-400">Create your own class schedule.</p>
        </div>
        <form @submit.prevent="createClass" class="space-y-4 p-6">
          <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
            <div>
              <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Type</label>
              <select v-model="classForm.type" required class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100">
                <option value="class">Class</option>
                <option value="coaching">Coaching</option>
              </select>
            </div>
            <div>
              <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Date</label>
              <input v-model="classForm.date" type="date" required class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100" />
            </div>
          </div>

          <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
            <div>
              <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Start Time</label>
              <input v-model="classForm.start_time" type="time" required class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100" />
            </div>
            <div>
              <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">End Time</label>
              <input v-model="classForm.end_time" type="time" required class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100" />
            </div>
          </div>

          <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
            <div>
              <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Class Name</label>
              <input v-model="classForm.class_name" type="text" placeholder="e.g. Boxing Basics" class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100" />
            </div>
            <div>
              <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Level</label>
              <select v-model="classForm.class_level" class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100">
                <option value="">Select level</option>
                <option value="beginner">Beginner</option>
                <option value="intermediate">Intermediate</option>
                <option value="advanced">Advanced</option>
              </select>
            </div>
          </div>

          <div>
            <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Max Capacity</label>
            <input v-model.number="classForm.max_capacity" type="number" min="1" required class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100" />
          </div>

          <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input v-model="classForm.is_recurring" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-red-600" />
            Repeat weekly
          </label>

          <div v-if="classForm.is_recurring" class="space-y-3 rounded-xl border border-gray-200 bg-gray-50/60 p-4">
            <div>
              <p class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Repeat On</p>
              <div class="mt-2 flex flex-wrap gap-2">
                <label v-for="day in weekdayOptions" :key="day.value" class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-700">
                  <input v-model="classForm.recurrence_days" type="checkbox" :value="day.value" class="h-3.5 w-3.5 rounded border-gray-300 text-red-600" />
                  {{ day.label }}
                </label>
              </div>
            </div>
            <div>
              <label class="text-[10px] font-black uppercase tracking-[0.18em] text-gray-400">Repeat Until</label>
              <input v-model="classForm.recurrence_until" type="date" class="mt-1 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100" />
            </div>
          </div>

          <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
            <button type="button" @click="closeCreateClassModal" class="rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-xs font-bold uppercase tracking-[0.14em] text-gray-700">Cancel</button>
            <button type="submit" :disabled="classCreating" class="rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-5 py-2.5 text-xs font-bold uppercase tracking-[0.14em] text-white disabled:opacity-50">{{ classCreating ? 'Saving...' : 'Create Class' }}</button>
          </div>
        </form>
      </div>
    </div>

    <div v-if="showLeaveReviewModal && selectedLeave" class="fixed inset-0 z-[60] flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-gray-900/30 backdrop-blur-md" @click="closeLeaveReview"></div>
      <div class="relative w-full max-w-2xl rounded-3xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/20 overflow-hidden">
        <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>
        <div class="px-8 py-5 border-b border-gray-100"><h3 class="text-xl font-black uppercase tracking-tight text-gray-900">Review Leave Request</h3><p class="text-xs text-gray-400 mt-0.5">Approve or reject the request below</p></div>
        <div class="p-8 space-y-5 max-h-[75vh] overflow-y-auto">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="rounded-2xl border border-gray-200/60 bg-gray-50/50 p-4"><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Employee</p><p class="text-gray-900 font-bold mt-1">{{ selectedLeave.employee?.name || 'Unknown' }}</p><p class="text-gray-400 text-xs mt-0.5">{{ selectedLeave.employee?.position || '-' }}  -  {{ selectedLeave.employee?.department || '-' }}</p></div>
            <div class="rounded-2xl border border-gray-200/60 bg-gray-50/50 p-4"><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Leave Type</p><p class="text-gray-900 font-bold mt-1">{{ selectedLeave.leave_type_label || selectedLeave.leave_type }}</p><p class="text-gray-400 text-xs mt-0.5">{{ formatLeaveDate(selectedLeave.start_date) }} -> {{ formatLeaveDate(selectedLeave.end_date) }}</p><p class="text-gray-500 text-xs mt-0.5 font-mono font-bold">{{ selectedLeave.days_requested || calculateLeaveDays(selectedLeave.start_date, selectedLeave.end_date) }} day(s)</p></div>
          </div>

          <div v-if="selectedLeaveEmployeeBalance && selectedLeaveEmployeeBalance.entitled_days != null" class="rounded-2xl border border-blue-200 bg-blue-50 p-5">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-500 mb-3">Employee Leave Balance ({{ new Date().getFullYear() }})</p>
            <div class="flex items-center gap-6 flex-wrap">
              <div><p class="text-xs text-blue-600">Entitled</p><p class="text-lg font-mono font-black text-blue-800">{{ selectedLeaveEmployeeBalance.entitled_days }}d</p></div>
              <div><p class="text-xs text-blue-600">Used</p><p class="text-lg font-mono font-black text-blue-800">{{ selectedLeaveEmployeeBalance.used_days }}d</p></div>
              <div><p class="text-xs text-blue-600">Remaining</p><p :class="['text-lg font-mono font-black', selectedLeaveEmployeeBalance.remaining_days <= 0 ? 'text-red-600' : 'text-emerald-600']">{{ selectedLeaveEmployeeBalance.remaining_days }}d</p></div>
            </div>
          </div>

          <div v-if="selectedLeave.status === 'pending'" class="rounded-2xl border border-gray-200/60 bg-gray-50/50 p-5">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-3">Payment Type</p>
            <div class="flex gap-3">
              <button type="button" @click="leaveIsPaid = true" :class="['flex-1 py-3 rounded-xl border-2 text-sm font-bold uppercase tracking-wider transition-all', leaveIsPaid === true ? 'border-emerald-400 bg-emerald-50 text-emerald-700 ring-2 ring-emerald-200' : 'border-gray-200 bg-white text-gray-500 hover:border-gray-300']">Paid Leave</button>
              <button type="button" @click="leaveIsPaid = false" :class="['flex-1 py-3 rounded-xl border-2 text-sm font-bold uppercase tracking-wider transition-all', leaveIsPaid === false ? 'border-orange-400 bg-orange-50 text-orange-700 ring-2 ring-orange-200' : 'border-gray-200 bg-white text-gray-500 hover:border-gray-300']">Unpaid Leave</button>
            </div>
          </div>

          <div class="rounded-2xl border border-gray-200/60 bg-gray-50/50 p-4"><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Reason</p><p class="text-gray-600 mt-2 text-sm">{{ selectedLeave.reason || '-' }}</p></div>
          <div v-if="selectedLeave.status === 'pending'" class="rounded-2xl border border-gray-200/60 bg-gray-50/50 p-4">
            <label class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Decision Note (Required for Reject)</label>
            <textarea
              v-model="leaveReviewNote"
              rows="3"
              placeholder="Provide reason for rejection if rejecting this leave request"
              class="mt-2 w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"
            ></textarea>
          </div>
          <div v-else-if="selectedLeave.decision_note" class="rounded-2xl border border-gray-200/60 bg-gray-50/50 p-4">
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Decision Note</p>
            <p class="text-gray-600 mt-2 text-sm">{{ selectedLeave.decision_note }}</p>
          </div>
          <div v-if="selectedLeave.attachment_path" class="rounded-2xl border border-gray-200/60 bg-gray-50/50 p-4"><p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">Attachment</p><a :href="getLeaveAttachmentUrl(selectedLeave.attachment_path)" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-red-600 hover:text-red-700 text-sm font-bold mt-2">View Attachment</a></div>

          <div class="flex justify-end gap-3 pt-5 border-t border-gray-100">
            <button type="button" @click="closeLeaveReview" class="rounded-xl border-2 border-gray-900 bg-white px-6 py-3 text-sm font-bold uppercase tracking-wider text-gray-900 hover:bg-gray-900 hover:text-white transition-all">Close</button>
            <button type="button" :disabled="leaveReviewLoading || selectedLeave.status !== 'pending'" @click="reviewLeaveRequest('rejected')" class="rounded-xl border-2 border-red-300 bg-red-50 px-6 py-3 text-sm font-bold uppercase tracking-wider text-red-600 hover:bg-red-100 transition-all disabled:opacity-40">Reject</button>
            <button type="button" :disabled="leaveReviewLoading || selectedLeave.status !== 'pending'" @click="reviewLeaveRequest('approved')" class="rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-700 px-8 py-3 text-sm font-bold uppercase tracking-wider text-white hover:opacity-95 transition-all disabled:opacity-40">Approve</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Leave Conversion Modal -->
    <div v-if="showConversionModal" class="fixed inset-0 z-[60] flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-gray-900/30 backdrop-blur-md" @click="showConversionModal = false"></div>
      <div class="relative w-full max-w-lg rounded-3xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/20 overflow-hidden">
        <div class="h-1.5 bg-gradient-to-r from-amber-500 via-amber-400 to-amber-500"></div>
        <div class="px-8 py-5 border-b border-gray-100">
          <h3 class="text-xl font-black uppercase tracking-tight text-gray-900">Convert Leave to Cash</h3>
          <p class="text-xs text-gray-400 mt-0.5">Formula: Monthly Salary ÷ 26 × Days</p>
        </div>
        <div class="p-8 space-y-5">
          <div>
            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Leave Type</label>
            <select v-model="conversionForm.leave_type" class="mt-1.5 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-amber-400 focus:ring-4 focus:ring-amber-100">
              <option value="">Select leave type</option>
              <option v-for="b in leaveBalances.filter(b => convertibleLeaveTypes.includes(b.leave_type) && (b.remaining_days ?? 0) > 0)" :key="b.leave_type" :value="b.leave_type">
                {{ b.label || b.leave_type }} — {{ b.remaining_days }}d remaining
              </option>
            </select>
          </div>
          <div>
            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Days to Convert</label>
            <input
              v-model.number="conversionForm.days_requested"
              type="number"
              min="0.5"
              step="0.5"
              :max="leaveBalances.find(b => b.leave_type === conversionForm.leave_type)?.remaining_days ?? 0"
              placeholder="e.g. 5"
              class="mt-1.5 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-amber-400 focus:ring-4 focus:ring-amber-100"
            />
            <p v-if="conversionForm.leave_type" class="mt-1 text-xs text-gray-400">
              Max: {{ leaveBalances.find(b => b.leave_type === conversionForm.leave_type)?.remaining_days ?? 0 }} days
            </p>
          </div>
          <!-- Cash preview -->
          <div v-if="conversionForm.days_requested > 0 && conversionCashPreview !== null" class="rounded-xl border border-amber-200 bg-amber-50 p-4">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-amber-600">Estimated Cash Value</p>
            <p class="text-3xl font-black text-amber-800 mt-2">₱{{ conversionCashPreview.toLocaleString('en-PH', { minimumFractionDigits: 2 }) }}</p>
            <p class="text-xs text-amber-600 mt-1">Final amount confirmed upon approval</p>
          </div>
          <div v-else-if="conversionForm.days_requested > 0" class="rounded-xl border border-gray-200 bg-gray-50 p-4">
            <p class="text-xs text-gray-500">Salary not set — cash value will be calculated upon approval.</p>
          </div>
          <div>
            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Reason (optional)</label>
            <textarea v-model="conversionForm.reason" rows="3" placeholder="Reason for monetisation request" class="mt-1.5 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-amber-400 focus:ring-4 focus:ring-amber-100"></textarea>
          </div>
          <div class="flex justify-end gap-3 pt-3 border-t border-gray-100">
            <button type="button" @click="showConversionModal = false" class="rounded-xl border-2 border-gray-200 bg-white px-5 py-2.5 text-sm font-bold uppercase tracking-wider text-gray-600 hover:bg-gray-50 transition-all">Cancel</button>
            <button type="button" @click="submitLeaveConversion" :disabled="conversionSubmitting || !conversionForm.leave_type || !conversionForm.days_requested" class="rounded-xl bg-gradient-to-r from-amber-500 to-amber-600 px-6 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-amber-500/25 hover:opacity-95 disabled:opacity-50 transition-all">
              {{ conversionSubmitting ? 'Submitting...' : 'Submit Request' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Conversion Reject Modal (HR side) -->
    <div v-if="showConversionRejectModal && selectedConversion" class="fixed inset-0 z-[60] flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-gray-900/30 backdrop-blur-md" @click="showConversionRejectModal = false"></div>
      <div class="relative w-full max-w-md rounded-3xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/20 overflow-hidden">
        <div class="h-1.5 bg-gradient-to-r from-red-500 via-red-400 to-red-500"></div>
        <div class="px-8 py-5 border-b border-gray-100">
          <h3 class="text-xl font-black uppercase tracking-tight text-gray-900">Reject Conversion</h3>
          <p class="text-xs text-gray-400 mt-0.5">{{ selectedConversion.employee?.name }} — {{ selectedConversion.leave_type_label || selectedConversion.leave_type }}</p>
        </div>
        <div class="p-8 space-y-5">
          <div>
            <label class="text-[10px] font-black uppercase tracking-[0.2em] text-gray-400">Reason for Rejection (optional)</label>
            <textarea v-model="conversionRejectNote" rows="4" placeholder="Provide reason for rejecting this request" class="mt-1.5 w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none focus:border-red-400 focus:ring-4 focus:ring-red-100"></textarea>
          </div>
          <div class="flex justify-end gap-3 pt-3 border-t border-gray-100">
            <button type="button" @click="showConversionRejectModal = false" class="rounded-xl border-2 border-gray-200 bg-white px-5 py-2.5 text-sm font-bold uppercase tracking-wider text-gray-600 hover:bg-gray-50 transition-all">Cancel</button>
            <button type="button" @click="rejectLeaveConversionConfirm" :disabled="conversionActionLoading" class="rounded-xl bg-gradient-to-r from-red-600 to-red-700 px-6 py-2.5 text-sm font-bold uppercase tracking-wider text-white shadow-lg shadow-red-600/25 hover:opacity-95 disabled:opacity-50 transition-all">
              {{ conversionActionLoading ? 'Rejecting...' : 'Reject Request' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-if="showPayrollDetailsModal && selectedPayrollPreview" class="fixed inset-0 z-[60] flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-gray-900/30 backdrop-blur-md" @click="closePayrollPreview"></div>
      <div class="relative w-full max-w-4xl rounded-3xl border border-gray-200 bg-white shadow-2xl shadow-gray-900/20 overflow-hidden">
        <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-red-600"></div>
        <div class="border-b border-gray-100 px-8 py-5 flex items-start justify-between gap-4">
          <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-1">Payroll Details</p>
            <h3 class="text-xl font-black text-gray-900">{{ selectedPayrollPreview.employee_name || selectedPayrollPreview.employee?.name || 'Employee' }}</h3>
            <p class="text-sm text-gray-500 mt-0.5">{{ selectedPayrollPreview.position || selectedPayrollPreview.employee?.position || '-' }}  -  {{ selectedPayrollPreview.department || selectedPayrollPreview.employee?.department || '-' }}</p>
            <p class="text-sm text-gray-400">Pay Period: {{ selectedPayrollPreview.pay_period || payrollPeriodLabel || '-' }}</p>
          </div>
          <button @click="closePayrollPreview" class="rounded-xl border border-gray-200 bg-gray-50 p-2 text-gray-400 hover:bg-red-50 hover:border-red-200 hover:text-red-500 transition-all"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></button>
        </div>
        <div class="p-8 space-y-6 max-h-[75vh] overflow-y-auto">
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="rounded-2xl border border-gray-200/60 bg-white p-5">
              <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4">Rates</p>
              <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Monthly</span><span class="font-mono font-bold text-gray-900">{{ formatCurrency(selectedPayrollPreview.rates?.monthly ?? selectedPayrollPreview.salary ?? selectedPayrollPreview.basic_salary) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Daily</span><span class="font-mono font-bold text-gray-900">{{ formatCurrency(selectedPayrollPreview.rates?.daily) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Hourly</span><span class="font-mono font-bold text-gray-900">{{ formatCurrency(selectedPayrollPreview.rates?.hourly) }}</span></div>
              </div>
            </div>
            <div class="rounded-2xl border border-gray-200/60 bg-white p-5">
              <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4">Attendance</p>
              <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Present Days</span><span class="font-mono font-bold text-gray-900">{{ selectedPayrollPreview.days?.present_days ?? '-' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Absent Days</span><span class="font-mono font-bold text-gray-900">{{ selectedPayrollPreview.days?.absent_days ?? '-' }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Late Minutes</span><span class="font-mono font-bold text-gray-900">{{ selectedPayrollPreview.late_minutes ?? 0 }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">OT Minutes</span><span class="font-mono font-bold text-gray-900">{{ selectedPayrollPreview.overtime?.approved_minutes ?? 0 }}</span></div>
              </div>
            </div>
          </div>
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <div class="rounded-2xl border border-gray-200/60 bg-white p-5">
              <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4">Earnings</p>
              <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Basic</span><span class="font-mono font-bold text-gray-900">{{ formatCurrency(selectedPayrollPreview.earnings?.basic ?? selectedPayrollPreview.basic_salary ?? 0) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Overtime</span><span class="font-mono font-bold text-gray-900">{{ formatCurrency(selectedPayrollPreview.earnings?.overtime ?? selectedPayrollPreview.overtime_pay ?? 0) }}</span></div>
                <div v-if="(selectedPayrollPreview.earnings?.leave_conversion ?? selectedPayrollPreview.leave_conversion_pay ?? 0) > 0" class="flex justify-between"><span class="text-gray-500">Leave Conversion</span><span class="font-mono font-bold text-amber-700">{{ formatCurrency(selectedPayrollPreview.earnings?.leave_conversion ?? selectedPayrollPreview.leave_conversion_pay ?? 0) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Gross</span><span class="font-mono font-bold text-gray-900">{{ formatCurrency(selectedPayrollPreview.earnings?.gross ?? selectedPayrollPreview.gross_pay ?? 0) }}</span></div>
                <div class="pt-3 border-t border-gray-100 flex justify-between font-bold text-base"><span class="text-gray-900">Net Pay</span><span class="font-mono text-emerald-600">{{ formatCurrency(selectedPayrollPreview.earnings?.net ?? selectedPayrollPreview.net_pay ?? 0) }}</span></div>
              </div>
            </div>
            <div class="rounded-2xl border border-gray-200/60 bg-white p-5">
              <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4">Deductions</p>
              <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Late / Undertime</span><span class="font-mono font-bold text-gray-900">{{ formatCurrency(selectedPayrollPreview.deductions?.late_undertime ?? selectedPayrollPreview.late_undertime_deduction ?? 0) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">SSS</span><span class="font-mono font-bold text-gray-900">{{ formatCurrency(selectedPayrollPreview.deductions?.sss ?? selectedPayrollPreview.sss ?? 0) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">PhilHealth</span><span class="font-mono font-bold text-gray-900">{{ formatCurrency(selectedPayrollPreview.deductions?.philhealth ?? selectedPayrollPreview.philhealth ?? 0) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Pag-IBIG</span><span class="font-mono font-bold text-gray-900">{{ formatCurrency(selectedPayrollPreview.deductions?.pagibig ?? selectedPayrollPreview.pagibig ?? 0) }}</span></div>
                <div class="flex justify-between"><span class="text-gray-500">Withholding Tax</span><span class="font-mono font-bold text-gray-900">{{ formatCurrency(selectedPayrollPreview.deductions?.withholding_tax ?? selectedPayrollPreview.withholding_tax ?? 0) }}</span></div>
                <div class="pt-3 border-t border-gray-100 flex justify-between font-bold"><span class="text-gray-900">Total Deductions</span><span class="font-mono text-red-600">{{ formatCurrency(selectedPayrollPreview.deductions?.total ?? selectedPayrollPreview.deductions ?? 0) }}</span></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Swal from 'sweetalert2';
import api, { storageUrl } from '../services/api';
import { Chart, registerables } from 'chart.js';
import { createBuildingMapIcon } from '../utils/mapIcons';

import SettingsPanel from '../components/SettingsPanel.vue';

Chart.register(...registerables);

export default {
  name: 'DynamicRoleDashboard',
  components: {
    SettingsPanel,
  },
  data() {
    return {
      loading: true,
      notificationsBusy: false,
      attendanceLoading: false,
      attendanceActionLoading: false,
      myPayslipLoading: false,
      selectedMyPayslip: null,
      holidaysLoading: false,
      showNotifications: false,
      sidebarOpen: false,
      activeTab: 'dashboard',
      user: null,
      dashboard: null,
      reportStatsLoading: false,
      reportStats: {
        totalMembers: 0,
        totalMembersChange: 0,
        activeToday: 0,
        activeTodayChange: 0,
        classesThisWeek: 0,
        classesThisWeekChange: 0,
        monthlyRevenue: 0,
        monthlyRevenueChange: 0,
      },
      reportWeeklyAttendance: [],
      reportRevenueMonthly: [],
      reportMembersByFee: [],
      reportSessionsThisWeek: [],
      reportChartAttendance: null,
      reportChartDiscipline: null,
      reportChartRevenue: null,
      todayAttendance: null,
      attendanceRecords: [],
      myPayslipRecords: [],
      holidays: [],
      calendarMonth: new Date(),
      employeesLoading: false,
      employees: [],
      employeeSearchQuery: '',
      employeeStatusFilter: 'all',
      employeeRoleFilter: 'all',
      leaveLoading: false,
      managedLeaveLoading: false,
      leaveSubmitting: false,
      leaveReviewLoading: false,
      leaveRequests: [],
      managedLeaveRequests: [],
      leaveBalances: [],
      leaveBalancesLoading: false,
      leaveLoading: false,
      // Leave conversion (monetisation)
      convertibleLeaveTypes: ['vacation_leave', 'sick_leave', 'service_incentive_leave'],
      showConversionModal: false,
      conversionForm: { leave_type: '', days_requested: '', reason: '' },
      conversionSubmitting: false,
      myConversions: [],
      myConversionsLoading: false,
      // HR-side conversion management
      hrConversions: [],
      hrConversionsLoading: false,
      showConversionRejectModal: false,
      selectedConversion: null,
      conversionRejectNote: '',
      conversionActionLoading: false,
      employeeManagementSubtab: 'leave-requests',
      ownerEmployeeManagementView: 'employees',
      employeeManagementSidebarExpanded: false,
      leaveRequestForm: {
        leave_type: '',
        start_date: '',
        end_date: '',
        reason: '',
        attachment: null,
      },
      leaveTypeOptions: [
        { value: 'vacation_leave', label: 'Vacation Leave (VL)' },
        { value: 'sick_leave', label: 'Sick Leave (SL)' },
        { value: 'service_incentive_leave', label: 'Service Incentive Leave (SIL)' },
        { value: 'maternity_leave', label: 'Maternity Leave' },
        { value: 'paternity_leave', label: 'Paternity Leave' },
        { value: 'solo_parent_leave', label: 'Solo Parent Leave' },
        { value: 'special_leave_women', label: 'Special Leave for Women' },
        { value: 'vawc_leave', label: 'VAWC Leave' },
        { value: 'bereavement_leave', label: 'Bereavement Leave' },
        { value: 'emergency_leave', label: 'Emergency Leave' },
      ],
      showLeaveReviewModal: false,
      selectedLeave: null,
      leaveReviewNote: '',
      leaveIsPaid: null,
      selectedLeaveEmployeeBalance: null,
      payrollLoading: false,
      payrollApproving: false,
      payrollRecords: [],
      payrollResults: [],
      payrollPeriodLabel: '',
      payrollAttendanceLabel: '',
      payrollPeriods: [],
      payrollPeriodsLoading: false,
      selectedPayrollPeriod: '',
      selectedPayrollPreview: null,
      showPayrollDetailsModal: false,
      financeLoading: false,
      financeSidebarExpanded: false,
      financeSubtab: 'financial-accounting',
      ownerFinanceView: 'financial-accounting',
      financeApprovalBusy: false,
      financePaymentBusy: false,
      financePayments: [],
      financeMembershipFees: [],
      financePayrollQueue: [],
      frontdeskLoading: false,
      frontdeskSidebarExpanded: false,
      frontdeskSubtab: 'memberships-desk',
      ownerFrontdeskView: 'memberships-desk',
      frontdeskPaymentBusy: false,
      frontdeskMemberships: [],
      frontdeskAnnouncements: [],
      frontdeskMembershipFees: [],
      frontdeskMemberResponses: [],
      fdFeesLoading: false,
      fdResponsesLoading: false,
      fdApplicationSearch: '',
      fdApplicationStatusFilter: 'all',
      showFdCreateFeeModal: false,
      fdEditingFee: null,
      fdFeeTypeSelection: '',
      fdFeeDurationSelection: '',
      fdFeeForm: { membership_type: '', duration_months: 1, price: 0, description: '' },
      showFdAnnouncementModal: false,
      fdAnnouncementForm: { title: '', content: '' },
      trainingManagementSubtab: 'session-schedule',
      sessionView: 'all',
      sessionActionLoading: false,
      trainingCalendarMonth: new Date(),
      selectedTrainingCalendarDate: new Date(),
      showCreateClassModal: false,
      classCreating: false,
      classForm: {
        type: 'class',
        date: '',
        start_time: '',
        end_time: '',
        max_capacity: 1,
        class_name: '',
        class_level: '',
        is_recurring: false,
        recurrence_days: [],
        recurrence_until: '',
      },
      weekdayOptions: [
        { value: 0, label: 'Sun' },
        { value: 1, label: 'Mon' },
        { value: 2, label: 'Tue' },
        { value: 3, label: 'Wed' },
        { value: 4, label: 'Thu' },
        { value: 5, label: 'Fri' },
        { value: 6, label: 'Sat' },
      ],
      sessionCheckInAt: {},
      sessionCheckOutAt: {},
      classNames: {},
      classLevels: {},
      savingClass: {},
      sessionCancelBusy: {},
      trainingSessionsLoading: false,
      trainingSessions: [],
      trainerSessionRequestsLoading: false,
      trainerSessionRequests: [],
      trainerSessionRequestBusy: null,
      trainerRequestDetailsExpanded: {},
      trainerSessionRequestApprovalForms: {},
      trainerSessionRequestMemberOptions: {},
      trainerSessionRequestMemberOptionsLoading: {},
      trainerSessionRequestMemberSearch: {},
      loadingSavedRoleProfiles: false,
      savedRoleProfiles: [],
      creatingStaffFromRole: false,
      staffCreateForm: {
        first_name: '',
        last_name: '',
        email: '',
        sex: '',
        phone: '+63',
        role_name: '',
        salary: '',
        hire_date: '',
        permissions: {},
      },
      checkingStaffEmail: false,
      staffEmailAvailable: false,
      staffEmailError: '',
      staffEmailSuggestion: '',
      staffEmailDebounceTimer: null,
      staffContactValid: false,
      modulePermissionSearch: '',
      validEmailProviders: [
        'gmail.com',
        'yahoo.com', 'yahoo.com.ph', 'yahoo.co.uk', 'yahoo.co.in', 'yahoo.ca', 'yahoo.com.au', 'yahoo.fr', 'yahoo.de', 'yahoo.es', 'yahoo.it', 'ymail.com', 'rocketmail.com',
        'outlook.com', 'hotmail.com', 'live.com', 'msn.com', 'outlook.ph', 'hotmail.co.uk', 'live.co.uk',
        'icloud.com', 'me.com', 'mac.com',
        'aol.com', 'aim.com',
        'protonmail.com', 'proton.me', 'pm.me',
        'zoho.com', 'zohomail.com',
        'mail.com', 'email.com', 'usa.com', 'myself.com',
        'gmx.com', 'gmx.net', 'gmx.de',
        'fastmail.com', 'fastmail.fm',
        'tutanota.com', 'tutanota.de', 'tuta.io',
        'yandex.com', 'yandex.ru',
        'inbox.com', 'hushmail.com', 'mailinator.com',
        'edu.ph', 'edu', 'company.com', 'work.com',
      ],
      emailMisspellings: {
        'gmail.comm': 'gmail.com', 'gmail.con': 'gmail.com', 'gmail.co': 'gmail.com', 'gmail.om': 'gmail.com', 'gmail.cm': 'gmail.com',
        'gmai.com': 'gmail.com', 'gmial.com': 'gmail.com', 'gmal.com': 'gmail.com', 'gamil.com': 'gmail.com', 'gnail.com': 'gmail.com',
        'yahoo.comm': 'yahoo.com', 'yahoo.con': 'yahoo.com', 'yahoo.co': 'yahoo.com', 'yaho.com': 'yahoo.com', 'yhaoo.com': 'yahoo.com',
        'outlook.comm': 'outlook.com', 'outlook.con': 'outlook.com', 'outloo.com': 'outlook.com', 'outlok.com': 'outlook.com',
        'hotmail.comm': 'hotmail.com', 'hotmail.con': 'hotmail.com', 'hotmai.com': 'hotmail.com', 'hotmial.com': 'hotmail.com',
        'icloud.comm': 'icloud.com', 'icloud.con': 'icloud.com', 'iclod.com': 'icloud.com',
        'protonmail.comm': 'protonmail.com', 'protonmail.con': 'protonmail.com',
        '.comm': '.com', '.con': '.com', '.cim': '.com', '.vom': '.com', '.xom': '.com', '.ocm': '.com', '.coom': '.com',
      },
      locationSaving: false,
      locationMap: null,
      locationMarker: null,
      locationBoundary: null,
      barangayCenter: null,
      allowedRadius: 1500,
      currentDateTime: '',
      clockTimer: null,
      currentLocation: {
        lat: null,
        lng: null,
      },
      leafletPromise: null,
    };
  },
  computed: {
    assignedRoleNames() {
      const fromAssigned = Array.isArray(this.user?.assigned_roles)
        ? this.user.assigned_roles
        : [];
      const fromRoles = Array.isArray(this.user?.roles)
        ? this.user.roles.map((role) => role?.name)
        : [];

      return Array.from(new Set([...fromAssigned, ...fromRoles]
        .map((role) => String(role || '').trim().toLowerCase())
        .filter((role) => role && !['admin', 'owner', 'member'].includes(role))));
    },
    derivedPermissionRoleKey() {
      const scores = {};
      (this.effectivePermissionNames || []).forEach((permissionName) => {
        const match = String(permissionName || '').toLowerCase().match(/^(.*)_(view|manage|approve_reject|full_access)$/);
        if (!match) return;
        const moduleKey = match[1];
        scores[moduleKey] = (scores[moduleKey] || 0) + 1;
      });

      const sorted = Object.entries(scores).sort((a, b) => b[1] - a[1]);
      return sorted.length > 0 ? String(sorted[0][0]) : '';
    },
    effectiveRoleKey() {
      if (this.isOwner) return 'owner';

      const explicitKey = String(
        this.dashboard?.role_profile?.role_key
        || this.user?.custom_role_profile?.role_key
        || '',
      ).trim().toLowerCase();
      if (explicitKey) return explicitKey;

      if (this.assignedRoleNames.length > 0) {
        return this.assignedRoleNames[0].replace(/[\s-]+/g, '_');
      }

      if (this.derivedPermissionRoleKey) {
        return this.derivedPermissionRoleKey;
      }

      return 'staff';
    },
    isOwner() {
      return String(this.user?.role || '').toLowerCase() === 'owner';
    },
    roleTitle() {
      if (this.isOwner) return 'Owner Portal';

      const explicitName = this.dashboard?.role_profile?.role_name || this.user?.custom_role_profile?.role_name;
      if (explicitName) return explicitName;

      return this.currentUserRoleLabel || 'Custom Role';
    },
    sidebarPortalLabel() {
      const label = this.roleTitle || 'Custom Role';
      return /portal$/i.test(label) ? label : `${label} Portal`;
    },
    roleKeyLabel() {
      if (this.isOwner) return 'owner';
      return this.effectiveRoleKey.replace(/_/g, ' ');
    },
    currentUserRoleLabel() {
      const toLabel = (value) => String(value || '')
        .replace(/_/g, ' ')
        .trim()
        .split(/\s+/)
        .filter(Boolean)
        .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
        .join(' ');

      const explicitRoleName = this.dashboard?.role_profile?.role_name || this.user?.custom_role_profile?.role_name;
      if (explicitRoleName) return explicitRoleName;

      const fallbackRole = this.effectiveRoleKey || this.roleKeyLabel;
      return toLabel(fallbackRole) || 'User';
    },
    profileDisplayName() {
      const firstName = String(this.user?.first_name || '').trim();
      const lastName = String(this.user?.last_name || '').trim();
      const fullName = [firstName, lastName].filter(Boolean).join(' ').trim();

      return fullName
        || this.user?.name
        || this.user?.full_name
        || this.user?.email
        || 'User';
    },
    profileInitial() {
      return this.profileDisplayName?.charAt(0)?.toUpperCase() || 'U';
    },
    trainingCenterName() {
      return this.dashboard?.training_center?.name || this.user?.belongs_to_training_center?.center_name || this.user?.training_center?.center_name || 'Training Center';
    },
    heroSubtitle() {
      if (this.isOwner) return 'Owner read-only workspace across Employee Management, Finance, and Frontdesk.';
      return 'Auto-generated from owner-defined role permissions and records.';
    },
    isNewRbacAccount() {
      if (this.isOwner) return false;
      return Boolean(
        this.dashboard?.role_profile
        || this.user?.custom_role_profile
        || this.user?.custom_role_profile_id
        || this.user?.role_profile_id,
      );
    },
    activeTitle() {
      const titles = {
        dashboard: 'Dashboard',
        calendar: 'Calendar',
        attendance: 'Attendance',
        'my-payslips': 'My Payslips',
        people: 'Staff Members',
        leaves: 'Leaves',
        'employee-management': 'Employee Management',
        payroll: 'Payroll',
        finance: 'Finance',
        frontdesk: 'Frontdesk',
        reports: 'Dashboard Reports',
        'staff-accounts': 'Staff Accounts',
        'training-management': 'Training Management',
        location: 'Location Management',
        settings: 'Settings',
      };
      return titles[this.activeTab] || 'Dashboard';
    },
    effectivePermissionNames() {
      const source = Array.isArray(this.dashboard?.permission_names) && this.dashboard.permission_names.length > 0
        ? this.dashboard.permission_names
        : (Array.isArray(this.user?.permission_names) ? this.user.permission_names : []);
      return Array.from(new Set(source.map((p) => String(p || ''))));
    },
    hasStaffPeopleAccess() {
      const perms = this.effectivePermissionNames;
      return perms.some((p) => String(p || '').toLowerCase().startsWith('employees_'));
    },
    hasLeaveManagementAccess() {
      const perms = this.effectivePermissionNames;
      return perms.some((p) => String(p || '').toLowerCase().startsWith('leave_management_'));
    },
    hasPayrollAccess() {
      const perms = this.effectivePermissionNames;
      return perms.some((p) => String(p || '').toLowerCase().startsWith('payroll_'));
    },
    hasEmployeeManagementAccess() {
      return this.hasStaffPeopleAccess || this.hasLeaveManagementAccess || this.hasPayrollAccess || this.hasStaffAccountsAccess;
    },
    hasSelfServiceAccess() {
      if (this.isOwner) return false;
      return this.isNewRbacAccount || Boolean(this.user?.training_center_id || this.user?.created_by_user_id);
    },
    hasMyPayslipsAccess() {
      return this.hasSelfServiceAccess;
    },
    hasTrainingSessionsAccess() {
      const perms = this.effectivePermissionNames;
      return perms.some((p) => String(p || '').toLowerCase().startsWith('training_sessions_'));
    },
    canViewReportsSessions() {
      const perms = this.effectivePermissionNames;
      return perms.some((p) => {
        const s = String(p || '').toLowerCase();
        return s.startsWith('training_sessions_') || s.startsWith('dashboard_reports_');
      });
    },
    canManageTrainingSessionRequests() {
      if (this.isOwner) return false;
      return this.hasAnyExactPermission([
        'training_sessions_approve_reject',
        'training_sessions_full_access',
      ]);
    },
    canManageTrainingSessions() {
      if (this.isOwner) return false;
      return this.hasAnyExactPermission([
        'training_sessions_manage',
        'training_sessions_approve_reject',
        'training_sessions_full_access',
      ]);
    },
    todayTrainingSessions() {
      const today = new Date();
      return (this.trainingSessions || []).filter((session) => {
        const raw = session?.start_at || session?.session_date || session?.date || session?.start_date;
        const date = new Date(raw);
        return !Number.isNaN(date.getTime()) && this.isSameDay(date, today);
      });
    },
    weekTrainingSessions() {
      const today = new Date();
      return (this.trainingSessions || []).filter((session) => {
        const raw = session?.start_at || session?.session_date || session?.date || session?.start_date;
        const date = new Date(raw);
        return !Number.isNaN(date.getTime()) && this.isSameWeek(date, today);
      });
    },
    filteredTrainingSessions() {
      if (this.sessionView === 'today') return this.todayTrainingSessions;
      if (this.sessionView === 'week') return this.weekTrainingSessions;
      return this.trainingSessions || [];
    },
    sortedFilteredSessions() {
      return [...this.filteredTrainingSessions].sort((a, b) => {
        const aStart = new Date(a?.start_at || a?.session_date || a?.date || a?.start_date || 0).getTime();
        const bStart = new Date(b?.start_at || b?.session_date || b?.date || b?.start_date || 0).getTime();
        return aStart - bStart;
      });
    },
    trainingCalendarLabel() {
      return this.trainingCalendarMonth.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    },
    trainingCalendarDays() {
      const year = this.trainingCalendarMonth.getFullYear();
      const month = this.trainingCalendarMonth.getMonth();
      const firstOfMonth = new Date(year, month, 1);
      const lastOfMonth = new Date(year, month + 1, 0);
      const startOffset = firstOfMonth.getDay();
      const totalDays = lastOfMonth.getDate();
      const days = [];

      for (let i = 0; i < startOffset; i += 1) {
        days.push({ date: null, sessionsCount: 0 });
      }

      for (let day = 1; day <= totalDays; day += 1) {
        const date = new Date(year, month, day);
        const sessionsCount = (this.trainingSessions || []).filter((session) => {
          const raw = session?.start_at || session?.session_date || session?.date || session?.start_date;
          const sessionDate = new Date(raw);
          return !Number.isNaN(sessionDate.getTime()) && this.isSameDay(sessionDate, date);
        }).length;
        days.push({ date, sessionsCount });
      }

      return days;
    },
    trainingCalendarSelectedSessions() {
      if (!this.selectedTrainingCalendarDate) return [];
      return (this.trainingSessions || []).filter((session) => {
        const raw = session?.start_at || session?.session_date || session?.date || session?.start_date;
        const date = new Date(raw);
        return !Number.isNaN(date.getTime()) && this.isSameDay(date, this.selectedTrainingCalendarDate);
      }).sort((a, b) => {
        const aStart = new Date(a?.start_at || a?.session_date || a?.date || a?.start_date || 0).getTime();
        const bStart = new Date(b?.start_at || b?.session_date || b?.date || b?.start_date || 0).getTime();
        return aStart - bStart;
      });
    },
    hasFinanceWorkspaceBaseAccess() {
      if (this.isOwner) return true;
      return this.hasAnyExactPermission(['finance_view', 'finance_manage', 'finance_approve_reject', 'finance_full_access']);
    },
    hasFinanceAccountingAccess() {
      return this.isOwner || this.hasFinanceWorkspaceBaseAccess || this.hasAnyPermissionPrefix(['finance_accounting_']);
    },
    hasFinanceReceivablesAccess() {
      return this.isOwner || this.hasFinanceWorkspaceBaseAccess || this.hasAnyPermissionPrefix(['finance_receivables_']);
    },
    hasFinancePayablesAccess() {
      return this.isOwner || this.hasFinanceWorkspaceBaseAccess || this.hasAnyPermissionPrefix(['finance_payables_']);
    },
    hasFinancePayrollAuthorizationAccess() {
      return this.isOwner || this.hasFinanceWorkspaceBaseAccess || this.hasAnyPermissionPrefix(['finance_payroll_']);
    },
    hasFinanceAnySubmoduleAccess() {
      return this.hasFinanceAccountingAccess
        || this.hasFinanceReceivablesAccess
        || this.hasFinancePayablesAccess
        || this.hasFinancePayrollAuthorizationAccess;
    },
    canFinancePayrollReview() {
      if (this.isOwner) return false;
      return this.hasAnyExactPermission([
        'finance_manage',
        'finance_approve_reject',
        'finance_full_access',
        'finance_payroll_manage',
        'finance_payroll_approve_reject',
        'finance_payroll_full_access',
      ]);
    },
    canFinanceReceivablesReview() {
      if (this.isOwner) return false;
      return this.hasAnyExactPermission([
        'finance_manage',
        'finance_approve_reject',
        'finance_full_access',
        'finance_receivables_manage',
        'finance_receivables_approve_reject',
        'finance_receivables_full_access',
      ]);
    },
    financePendingReviewRows() {
      return (this.financePayrollQueue || []).filter((row) => row?.status === 'hr_approved');
    },
    financePendingOwnerRows() {
      return (this.financePayrollQueue || []).filter((row) => row?.status === 'finance_approved');
    },
    financeReleasedRows() {
      return (this.financePayrollQueue || []).filter((row) => row?.status === 'released');
    },
    financeRejectedRows() {
      return (this.financePayrollQueue || []).filter((row) => ['finance_rejected', 'owner_rejected'].includes(String(row?.status || '')));
    },
    financeCollectedAmount() {
      return (this.financePayments || []).reduce((sum, payment) => {
        const status = String(payment?.status || '').toLowerCase();
        if (status === 'received_by_finance') {
          return sum + Number(payment?.amount || 0);
        }
        return sum;
      }, 0);
    },
    financePendingCollectionAmount() {
      return (this.financePayments || []).reduce((sum, payment) => {
        const status = String(payment?.status || '').toLowerCase();
        if (['awaiting_frontdesk_payment', 'received_by_frontdesk', 'remitted_to_finance'].includes(status)) {
          return sum + Number(payment?.amount || 0);
        }
        return sum;
      }, 0);
    },
    financePayrollLiabilityAmount() {
      return [...this.financePendingReviewRows, ...this.financePendingOwnerRows].reduce((sum, row) => sum + Number(row?.net_pay || 0), 0);
    },
    hasStaffAccountsAccess() {
      const perms = this.effectivePermissionNames;
      const normalized = perms.map((p) => String(p || '').toLowerCase());
      return normalized.includes('staff_accounts_manage')
        || normalized.includes('staff_accounts_approve_reject')
        || normalized.includes('staff_accounts_full_access')
        || normalized.includes('employees_manage')
        || normalized.includes('employees_approve_reject')
        || normalized.includes('employees_full_access');
    },
    hasReportsAccess() {
      return this.isOwner || this.hasAnyPermissionPrefix(['dashboard_reports_']);
    },
    hasLocationAccess() {
      return this.isOwner || this.hasAnyPermissionPrefix(['location_management_']);
    },
    navTabs() {
      const perms = this.effectivePermissionNames;
      const hasPerm = (prefix) => perms.some((p) => String(p || '').toLowerCase().startsWith(String(prefix || '').toLowerCase()));

      const tabs = [
        {
          key: 'dashboard',
          label: 'Dashboard',
          icon: 'M4 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v7a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zM14 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1v-3z',
        },
        {
          key: 'calendar',
          label: 'Calendar',
          icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        },
        {
          key: 'attendance',
          label: 'Attendance',
          icon: 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
        },
      ];

      if (this.hasSelfServiceAccess) {
        tabs.push({
          key: 'leaves',
          label: 'My Leaves',
          icon: 'M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z',
        });
      }

      if (this.hasMyPayslipsAccess) {
        tabs.push({
          key: 'my-payslips',
          label: 'My Payslips',
          icon: 'M9 14h6m-8 4h10M8 6h8l2 2v10a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2z',
        });
      }

      const hasStaffPeopleAccess = hasPerm('employees_');
      const hasStaffAccountsAccess = hasPerm('staff_accounts_manage')
        || hasPerm('staff_accounts_approve_reject')
        || hasPerm('staff_accounts_full_access')
        || hasPerm('employees_manage')
        || hasPerm('employees_approve_reject')
        || hasPerm('employees_full_access');

      if (
        hasPerm('leave_management_')
        || hasPerm('payroll_')
        || hasStaffPeopleAccess
        || hasStaffAccountsAccess
      ) {
        tabs.push({
          key: 'employee-management',
          label: 'Employee Management',
          icon: 'M17 20h5v-2a3 3 0 00-4.356-2.643M9 20H4v-2a3 3 0 015.356-2.643M15 7a3 3 0 11-6 0 3 3 0 016 0z',
        });
      }

      if (hasPerm('training_sessions_')) {
        tabs.push({
          key: 'training-management',
          label: 'Training Management',
          icon: 'M19 11H5m14-7H5a2 2 0 00-2 2v12a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2zM9 15h6',
        });
      }

      if (this.isOwner || this.hasFinanceAccountingAccess || this.hasFinanceReceivablesAccess || this.hasFinancePayablesAccess || this.hasFinancePayrollAuthorizationAccess) {
        tabs.push({
          key: 'finance',
          label: 'Finance',
          icon: 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        });
      }

      if (this.isOwner || this.hasFrontdeskAnySubmoduleAccess) {
        tabs.push({
          key: 'frontdesk',
          label: 'Frontdesk',
          icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 00-1-1h-2a1 1 0 00-1 1v5m4 0H9',
        });
      }


      if (hasPerm('dashboard_reports_')) {
        tabs.push({
          key: 'reports',
          label: 'Reports',
          icon: 'M9 17v-6m4 6V7m4 10v-4M5 21h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2z',
        });
      }

      if (hasPerm('location_management_')) {
        tabs.push({
          key: 'location',
          label: 'Location',
          icon: 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z',
        });
      }

      return tabs.sort((a, b) => String(a.label || '').localeCompare(String(b.label || '')));
    },
    currentTrainingCenter() {
      return this.user?.training_center
        || this.user?.belongs_to_training_center
        || this.user?.belongsToTrainingCenter
        || null;
    },
    resolvedTrainingCenter() {
      return this.currentTrainingCenter
        || this.dashboard?.training_center
        || this.user?.trainingCenter
        || null;
    },
    canEditLocation() {
      if (this.isOwner) return true;
      const perms = this.effectivePermissionNames;
      return perms.some((p) => {
        const perm = String(p || '').toLowerCase();
        return perm === 'location_management_manage'
          || perm === 'location_management_approve_reject'
          || perm === 'location_management_full_access';
      });
    },
    canManageLeave() {
      const perms = this.effectivePermissionNames;
      return perms.some((p) => {
        const perm = String(p || '').toLowerCase();
        return perm === 'leave_management_manage' || perm === 'leave_management_approve_reject' || perm === 'leave_management_full_access';
      });
    },
    canApproveLeave() {
      const perms = this.effectivePermissionNames;
      return perms.some((p) => {
        const perm = String(p || '').toLowerCase();
        return perm === 'leave_management_approve_reject' || perm === 'leave_management_full_access';
      });
    },
    selectedLeaveBalance() {
      if (!this.leaveRequestForm.leave_type || !this.leaveBalances.length) return null;
      return this.leaveBalances.find((b) => b.leave_type === this.leaveRequestForm.leave_type) || null;
    },
    conversionCashPreview() {
      if (!this.conversionForm.days_requested || this.conversionForm.days_requested <= 0) return null;
      const salary = parseFloat(this.user?.salary ?? 0);
      if (!salary) return null;
      const dailyRate = salary / 26;
      return Math.round(dailyRate * this.conversionForm.days_requested * 100) / 100;
    },
    leaveTotalDays() {
      if (!this.leaveRequestForm.start_date || !this.leaveRequestForm.end_date) return '0';
      return this.calculateLeaveDays(this.leaveRequestForm.start_date, this.leaveRequestForm.end_date);
    },
    todayDateISO() {
      const now = new Date();
      const year = now.getFullYear();
      const month = String(now.getMonth() + 1).padStart(2, '0');
      const day = String(now.getDate()).padStart(2, '0');
      return `${year}-${month}-${day}`;
    },
    leaveRequestMinEndDate() {
      const startDate = String(this.leaveRequestForm.start_date || '');
      if (startDate && startDate > this.todayDateISO) {
        return startDate;
      }
      return this.todayDateISO;
    },
    canManagePayroll() {
      const perms = this.effectivePermissionNames;
      return perms.some((p) => {
        const perm = String(p || '').toLowerCase();
        return perm === 'payroll_manage' || perm === 'payroll_approve_reject' || perm === 'payroll_full_access';
      });
    },
    canApprovePayroll() {
      const perms = this.effectivePermissionNames;
      return perms.some((p) => {
        const perm = String(p || '').toLowerCase();
        return perm === 'payroll_approve_reject' || perm === 'payroll_full_access';
      });
    },
    canReleasePayroll() {
      const perms = this.effectivePermissionNames;
      return perms.some((p) => {
        const perm = String(p || '').toLowerCase();
        return perm === 'finance_manage' || perm === 'finance_approve_reject' || perm === 'finance_full_access';
      });
    },
    canManageFrontdesk() {
      const perms = this.effectivePermissionNames;
      return perms.some((p) => {
        const perm = String(p || '').toLowerCase();
        return perm === 'frontdesk_manage'
          || perm === 'frontdesk_approve_reject'
          || perm === 'frontdesk_full_access'
          || perm === 'frontdesk_memberships_manage'
          || perm === 'frontdesk_memberships_approve_reject'
          || perm === 'frontdesk_memberships_full_access'
          || perm === 'frontdesk_announcements_manage'
          || perm === 'frontdesk_announcements_approve_reject'
          || perm === 'frontdesk_announcements_full_access';
      });
    },
    hasFrontdeskWorkspaceBaseAccess() {
      if (this.isOwner) return true;
      return this.hasAnyExactPermission(['frontdesk_view', 'frontdesk_manage', 'frontdesk_approve_reject', 'frontdesk_full_access']);
    },
    hasFrontdeskMembershipsAccess() {
      return this.isOwner || this.hasFrontdeskWorkspaceBaseAccess || this.hasAnyPermissionPrefix(['frontdesk_memberships_']);
    },
    hasFrontdeskAnnouncementsAccess() {
      return this.isOwner || this.hasFrontdeskWorkspaceBaseAccess || this.hasAnyPermissionPrefix(['frontdesk_announcements_']);
    },
    hasFrontdeskAnySubmoduleAccess() {
      return this.hasFrontdeskMembershipsAccess || this.hasFrontdeskAnnouncementsAccess;
    },
    focusAreas() {
      return Array.isArray(this.dashboard?.focus_areas) ? this.dashboard.focus_areas : [];
    },
    fdFilteredApplications() {
      const search = String(this.fdApplicationSearch || '').trim().toLowerCase();
      const statusFilter = String(this.fdApplicationStatusFilter || 'all').toLowerCase();
      return (this.frontdeskMemberships || []).filter((app) => {
        const name = this.fdGetMemberName(app).toLowerCase();
        const email = String(app.member?.email || app.user?.email || '').toLowerCase();
        const matchesSearch = !search || name.includes(search) || email.includes(search);
        const matchesStatus = statusFilter === 'all' || String(app.status || '').toLowerCase() === statusFilter;
        return matchesSearch && matchesStatus;
      });
    },
    fdApplicationSummary() {
      const apps = this.frontdeskMemberships || [];
      return {
        total: apps.length,
        pendingApproval: apps.filter((a) => ['pending_approval', 'pending'].includes(String(a.status || '').toLowerCase())).length,
        approved: apps.filter((a) => String(a.status || '').toLowerCase() === 'approved').length,
        rejected: apps.filter((a) => String(a.status || '').toLowerCase() === 'rejected').length,
      };
    },
    employeeRoleOptions() {
      const roles = this.employees
        .map((employee) => this.employeeRole(employee))
        .map((role) => String(role || '').trim())
        .filter((role) => role !== '' && role !== 'Unassigned Role');

      return Array.from(new Set(roles)).sort((a, b) => a.localeCompare(b));
    },
    filteredEmployees() {
      const query = String(this.employeeSearchQuery || '').trim().toLowerCase();
      const selectedStatus = String(this.employeeStatusFilter || 'all').toLowerCase();
      const selectedRole = String(this.employeeRoleFilter || 'all').toLowerCase();

      return this.employees.filter((employee) => {
        const status = String(this.employeeField(employee, ['status', 'employment_status'], 'active')).toLowerCase().trim();
        const role = String(this.employeeRole(employee)).toLowerCase().trim();

        const matchesStatus = selectedStatus === 'all' || status === selectedStatus;
        const matchesRole = selectedRole === 'all' || role === selectedRole;

        if (!matchesStatus || !matchesRole) {
          return false;
        }

        if (!query) {
          return true;
        }

        const searchableParts = [
          this.employeeDisplayName(employee),
          this.employeeRole(employee),
          this.employeeField(employee, ['email', 'work_email', 'personal_email'], ''),
          this.employeeField(employee, ['phone', 'mobile', 'contact_number', 'phone_number'], ''),
          this.employeeField(employee, ['sex', 'gender'], ''),
          this.employeeStatusLabel(employee),
        ].map((value) => String(value || '').toLowerCase());

        return searchableParts.some((value) => value.includes(query));
      });
    },
    ownerWeekTrainingSessions() {
      const now = new Date();
      const start = new Date(now);
      start.setDate(now.getDate() - now.getDay());
      start.setHours(0, 0, 0, 0);

      const end = new Date(start);
      end.setDate(start.getDate() + 7);

      return (this.trainingSessions || []).filter((session) => {
        const rawStart = session?.start_at || session?.start_date || session?.session_date || session?.date;
        if (!rawStart) return false;

        const startAt = new Date(rawStart);
        if (Number.isNaN(startAt.getTime())) return false;

        return startAt >= start && startAt < end;
      });
    },
    dssInsights() {
      const insights = [];
      const {
        monthlyRevenue, monthlyRevenueChange,
        totalMembers, totalMembersChange,
        classesThisWeek, classesThisWeekChange,
        activeToday,
      } = this.reportStats;

      if (monthlyRevenue === 0) {
        insights.push({
          type: 'danger', category: 'Revenue',
          title: 'No Revenue This Month',
          description: 'No membership payments have been recorded yet this month.',
          action: 'Ensure membership fees are configured and payment collection is active. Consider launching an early-bird promotion to encourage sign-ups.',
        });
      } else if (monthlyRevenueChange <= -30) {
        insights.push({
          type: 'danger', category: 'Revenue',
          title: `Revenue Down ${Math.abs(monthlyRevenueChange)}% vs Last Month`,
          description: 'Significant revenue decline detected compared to the previous month.',
          action: 'Launch a re-enrollment campaign, offer discounted multi-month packages, or introduce premium services to recover income.',
        });
      } else if (monthlyRevenueChange < 0) {
        insights.push({
          type: 'warning', category: 'Revenue',
          title: `Revenue Down ${Math.abs(monthlyRevenueChange)}% vs Last Month`,
          description: 'Revenue has declined slightly from last month.',
          action: 'Consider a limited-time membership discount, referral incentives, or promoting underutilized time slots to boost bookings.',
        });
      } else if (monthlyRevenueChange >= 20) {
        insights.push({
          type: 'success', category: 'Revenue',
          title: `Revenue Up ${monthlyRevenueChange}% — Great Month!`,
          description: 'Revenue is growing strongly compared to last month.',
          action: 'Sustain momentum with consistent session quality and member satisfaction initiatives.',
        });
      }

      if (this.reportRevenueMonthly.length >= 3) {
        const last3 = this.reportRevenueMonthly.slice(-3);
        if (
          last3[0].amount > last3[1].amount
          && last3[1].amount > last3[2].amount
          && last3[2].amount < last3[0].amount * 0.7
        ) {
          insights.push({
            type: 'danger', category: 'Revenue Trend',
            title: 'Consistent 3-Month Revenue Decline',
            description: 'Revenue has fallen each of the past three months.',
            action: 'Review pricing tiers and run retention campaigns to re-engage members.',
          });
        }
      }

      if (totalMembers === 0) {
        insights.push({
          type: 'info', category: 'Members',
          title: 'No Active Members Yet',
          description: 'No approved memberships are on record for your center.',
          action: 'Promote your center through local events and free trial classes to attract your first members.',
        });
      } else if (totalMembersChange <= -15) {
        insights.push({
          type: 'danger', category: 'Members',
          title: `Member Base Shrinking (${Math.abs(totalMembersChange)}% Drop)`,
          description: 'A notable decline in active membership has been detected.',
          action: 'Reach out to lapsed members and improve retention with loyalty rewards.',
        });
      } else if (totalMembersChange < 0) {
        insights.push({
          type: 'warning', category: 'Members',
          title: 'Member Count Declined',
          description: 'Fewer active members compared to last month.',
          action: 'Start a referral program where existing members earn rewards for new sign-ups.',
        });
      }

      if (totalMembers > 0 && activeToday === 0) {
        insights.push({
          type: 'info', category: 'Acquisition',
          title: 'No New Members Today',
          description: 'No new member sign-ups have been recorded today.',
          action: 'Post a one-day promotion or member success story to boost visibility.',
        });
      }

      if (this.canViewReportsSessions) {
        const ownerScheduledSessions = Number(this.ownerWeekTrainingSessions.length || 0);
        const weeklySessions = ownerScheduledSessions > 0 ? ownerScheduledSessions : Number(classesThisWeek || 0);

        if (weeklySessions === 0) {
          insights.push({
            type: 'danger', category: 'Sessions',
            title: 'No Trainer Sessions Scheduled This Week',
            description: 'No trainer classes are scheduled this week.',
            action: 'Coordinate with trainers to publish class schedules for this week.',
          });
        } else if (classesThisWeekChange <= -40) {
          insights.push({
            type: 'warning', category: 'Sessions',
            title: `Session Count Down ${Math.abs(classesThisWeekChange)}% This Week`,
            description: 'Significantly fewer trainer sessions than last week.',
            action: 'Review trainer availability and restore a predictable class schedule.',
          });
        }
      }

      const totalAttendance = this.reportWeeklyAttendance.reduce((sum, d) => sum + (Number(d?.count) || 0), 0);
      if (totalMembers > 5 && totalAttendance === 0) {
        insights.push({
          type: 'warning', category: 'Attendance',
          title: 'No Member Check-ins This Week',
          description: 'No member attendance has been logged in the past 7 days.',
          action: 'Ensure members are checking in so weekly attendance records remain accurate.',
        });
      }

      if (insights.length === 0 && totalMembers > 0) {
        insights.push({
          type: 'success', category: 'Overview',
          title: 'All Metrics Looking Good',
          description: 'Your training center is performing well across tracked metrics.',
          action: 'Keep execution consistent and consider seasonal campaigns to grow further.',
        });
      }

      return insights;
    },
    notifications() {
      return Array.isArray(this.dashboard?.notifications) ? this.dashboard.notifications : [];
    },
    unreadCount() {
      return this.notifications.filter((notification) => !notification.is_read).length;
    },
    monthHolidays() {
      const month = this.calendarMonth.getMonth();
      const year = this.calendarMonth.getFullYear();
      return (this.holidays || []).filter((holiday) => {
        const date = new Date(holiday.date);
        return date.getMonth() === month && date.getFullYear() === year;
      });
    },
    calendarLabel() {
      return this.calendarMonth.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
    },
    holidayMap() {
      const map = {};
      (this.holidays || []).forEach((holiday) => {
        if (holiday?.date) {
          map[holiday.date] = holiday;
        }
      });
      return map;
    },
    calendarCells() {
      const base = new Date(this.calendarMonth.getFullYear(), this.calendarMonth.getMonth(), 1);
      const year = base.getFullYear();
      const month = base.getMonth();
      const startDay = base.getDay();
      const totalDays = new Date(year, month + 1, 0).getDate();
      const cells = [];

      for (let i = 0; i < startDay; i += 1) {
        const date = new Date(year, month, i - startDay + 1);
        const dateKey = this.formatDateKey(date);
        cells.push({
          key: `prev-${dateKey}`,
          day: date.getDate(),
          inMonth: false,
          isToday: dateKey === this.formatDateKey(new Date()),
          holiday: this.holidayMap[dateKey] || null,
        });
      }

      for (let day = 1; day <= totalDays; day += 1) {
        const date = new Date(year, month, day);
        const dateKey = this.formatDateKey(date);
        cells.push({
          key: dateKey,
          day,
          inMonth: true,
          isToday: dateKey === this.formatDateKey(new Date()),
          holiday: this.holidayMap[dateKey] || null,
        });
      }

      while (cells.length % 7 !== 0) {
        const date = new Date(year, month, totalDays + (cells.length - startDay - totalDays) + 1);
        const dateKey = this.formatDateKey(date);
        cells.push({
          key: `next-${dateKey}`,
          day: date.getDate(),
          inMonth: false,
          isToday: dateKey === this.formatDateKey(new Date()),
          holiday: this.holidayMap[dateKey] || null,
        });
      }

      return cells;
    },
    staffSelectedPermissionCount() {
      let count = 0;
      const permissions = this.staffCreateForm?.permissions || {};
      Object.values(permissions).forEach((actions) => {
        Object.values(actions || {}).forEach((checked) => {
          if (checked) count += 1;
        });
      });
      return count;
    },
    staffPermissionModules() {
      const search = String(this.modulePermissionSearch || '').toLowerCase().trim();
      const excludedModuleKeys = new Set(['member_portal', 'member_dashboard', 'member']);
      const modules = (this.savedRoleProfiles || []).filter((module) => !excludedModuleKeys.has(String(module?.key || '').toLowerCase()));

      if (!search) return modules;
      return modules.filter((module) => {
        const moduleName = String(module?.name || '').toLowerCase();
        const permissionNames = (module?.permissions || []).map((perm) => String(perm?.label || perm?.key || '').toLowerCase()).join(' ');
        return moduleName.includes(search) || permissionNames.includes(search);
      });
    },
  },
  watch: {
    activeTab() {
      if (typeof window !== 'undefined' && window.innerWidth < 1024) {
        this.sidebarOpen = false;
      }
    },
  },
  async mounted() {
    document.addEventListener('click', this.handleDocumentClick);
    this.updateDateTime();
    this.clockTimer = setInterval(() => this.updateDateTime(), 1000);
    this.staffCreateForm.hire_date = new Date().toISOString().split('T')[0];
    await this.loadAllData();
    this.applyInitialTabFromQuery();
  },
  beforeUnmount() {
    document.removeEventListener('click', this.handleDocumentClick);
    if (this.clockTimer) {
      clearInterval(this.clockTimer);
      this.clockTimer = null;
    }
    if (this.staffEmailDebounceTimer) {
      clearTimeout(this.staffEmailDebounceTimer);
      this.staffEmailDebounceTimer = null;
    }
    this.destroyReportCharts();
  },
  methods: {
    updateDateTime() {
      const now = new Date();
      this.currentDateTime = now.toLocaleString('en-US', {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      });
    },
    isSidebarTabActive(tab) {
      if (tab?.key === 'employee-management') {
        const employeeTabs = new Set([
          'employee-management',
          'people',
          'staff-accounts',
          'payroll',
        ]);
        return employeeTabs.has(this.activeTab);
      }
      if (tab?.key === 'finance') {
        return this.activeTab === 'finance';
      }
      if (tab?.key === 'frontdesk') {
        return this.activeTab === 'frontdesk';
      }
      return this.activeTab === tab?.key;
    },
    async onSidebarTabClick(tab) {
      if (tab?.key === 'employee-management') {
        if (this.isOwner) {
          this.employeeManagementSidebarExpanded = true;
          await this.setActiveTab('employee-management');
          return;
        }

        const employeeTabs = new Set([
          'employee-management',
          'people',
          'staff-accounts',
          'payroll',
        ]);
        const currentlyInEmployeeManagement = employeeTabs.has(this.activeTab);
        if (currentlyInEmployeeManagement) {
          this.employeeManagementSidebarExpanded = !this.employeeManagementSidebarExpanded;
          return;
        }
        this.employeeManagementSidebarExpanded = true;
        if (this.hasStaffAccountsAccess) {
          await this.openEmployeeManagementSubtab('staff-accounts');
        } else if (this.hasStaffPeopleAccess) {
          await this.openEmployeeManagementSubtab('people');
        } else if (this.hasLeaveManagementAccess) {
          await this.openEmployeeManagementSubtab('leave-requests');
        } else if (this.hasPayrollAccess) {
          await this.openEmployeeManagementSubtab('payroll');
        } else {
          await this.setActiveTab('employee-management');
        }
        return;
      }

      if (tab?.key === 'finance') {
        if (this.activeTab === 'finance') {
          this.financeSidebarExpanded = !this.financeSidebarExpanded;
          return;
        }

        this.financeSidebarExpanded = true;
        if (this.hasFinanceAccountingAccess) {
          await this.openFinanceSubtab('financial-accounting');
        } else if (this.hasFinanceReceivablesAccess) {
          await this.openFinanceSubtab('receivables-management');
        } else if (this.hasFinancePayablesAccess) {
          await this.openFinanceSubtab('payables-disbursements');
        } else if (this.hasFinancePayrollAuthorizationAccess) {
          await this.openFinanceSubtab('payroll-authorization');
        } else {
          await this.setActiveTab('finance');
        }
        return;
      }

      if (tab?.key === 'frontdesk') {
        if (this.activeTab === 'frontdesk') {
          this.frontdeskSidebarExpanded = !this.frontdeskSidebarExpanded;
          return;
        }

        this.frontdeskSidebarExpanded = true;
        if (this.hasFrontdeskMembershipsAccess) {
          await this.openFrontdeskSubtab('memberships-desk');
        } else if (this.hasFrontdeskAnnouncementsAccess) {
          await this.openFrontdeskSubtab('announcements-desk');
        } else {
          await this.setActiveTab('frontdesk');
        }
        return;
      }

      this.employeeManagementSidebarExpanded = false;
      this.financeSidebarExpanded = false;
      this.frontdeskSidebarExpanded = false;
      await this.setActiveTab(tab.key);
    },
    async openEmployeeManagementSubtab(subtab) {
      this.employeeManagementSidebarExpanded = true;
      this.employeeManagementSubtab = subtab;
      if (subtab === 'leave-requests') {
        await this.setActiveTab('employee-management');
        return;
      }
      if (subtab === 'leave-conversions') {
        await this.setActiveTab('employee-management');
        await this.loadHrConversions();
        return;
      }

      await this.setActiveTab(subtab);
    },
    async openFinanceSubtab(subtab) {
      this.financeSidebarExpanded = true;
      this.financeSubtab = subtab;
      await this.setActiveTab('finance');
    },
    async openFrontdeskSubtab(subtab) {
      this.frontdeskSidebarExpanded = true;
      this.frontdeskSubtab = subtab;
      await this.setActiveTab('frontdesk');
    },
    async setActiveTab(tab) {
      if (tab === 'settings') {
        this.showNotifications = false;
      }

      if (tab === 'staff-accounts' && !this.hasStaffAccountsAccess) {
        this.activeTab = this.hasStaffPeopleAccess ? 'people' : 'dashboard';
        return;
      }

      if (tab === 'people' && !this.hasStaffPeopleAccess) {
        this.activeTab = this.hasStaffAccountsAccess ? 'staff-accounts' : 'dashboard';
        return;
      }

      if (tab === 'leaves' && !this.hasSelfServiceAccess) {
        this.activeTab = 'dashboard';
        return;
      }

      if (tab === 'payroll' && !this.hasPayrollAccess) {
        this.activeTab = 'dashboard';
        return;
      }

      if (tab === 'my-payslips' && !this.hasMyPayslipsAccess) {
        this.activeTab = 'dashboard';
        return;
      }

      if (tab === 'training-management' && !this.hasTrainingSessionsAccess) {
        this.activeTab = 'dashboard';
        return;
      }

      this.activeTab = tab;
      this.showNotifications = false;
      const employeeTabs = new Set([
        'employee-management',
        'people',
        'staff-accounts',
        'payroll',
      ]);
      this.employeeManagementSidebarExpanded = employeeTabs.has(tab);
      this.financeSidebarExpanded = tab === 'finance';
      this.frontdeskSidebarExpanded = tab === 'frontdesk';

      if (tab === 'attendance') {
        await this.fetchAttendanceData();
      }

      if (tab === 'my-payslips') {
        await this.loadMyReleasedPayslips();
      }

      if (tab === 'calendar') {
        await this.fetchHolidays(this.calendarMonth.getFullYear());
      }

      if (tab === 'people') {
        this.employeeManagementSubtab = 'people';
        await this.loadEmployees();
      }

      if (tab === 'leaves') {
        await Promise.all([this.loadLeaveRequests(), this.loadLeaveBalances(), this.loadMyConversions()]);
      }

      if (tab === 'employee-management') {
        if (this.isOwner) {
          this.ownerEmployeeManagementView = this.ownerEmployeeManagementView || 'employees';
          await Promise.all([
            this.loadEmployees(),
            this.loadManagedLeaveRequests(),
          ]);
          return;
        }

        if (this.employeeManagementSubtab === 'people' && this.hasStaffPeopleAccess) {
          this.activeTab = 'people';
          await this.loadEmployees();
        } else if (this.employeeManagementSubtab === 'staff-accounts' && this.hasStaffAccountsAccess) {
          this.activeTab = 'staff-accounts';
          await this.loadStaffPermissionCards();
        } else if (this.employeeManagementSubtab === 'payroll' && this.hasPayrollAccess) {
          this.activeTab = 'payroll';
          if (this.canManagePayroll) {
            await this.fetchPayrollPeriods();
            await this.computePayroll();
          } else {
            await this.loadPayrollRecords();
          }
        } else if (this.hasLeaveManagementAccess) {
          if (!['leave-requests', 'leave-conversions'].includes(this.employeeManagementSubtab)) {
            this.employeeManagementSubtab = 'leave-requests';
          }
          if (this.employeeManagementSubtab === 'leave-conversions') {
            await this.loadHrConversions();
          } else {
            await this.loadManagedLeaveRequests();
          }
        } else if (this.hasPayrollAccess) {
          this.employeeManagementSubtab = 'payroll';
          this.activeTab = 'payroll';
          if (this.canManagePayroll) {
            await this.fetchPayrollPeriods();
            await this.computePayroll();
          } else {
            await this.loadPayrollRecords();
          }
        } else if (this.hasStaffAccountsAccess) {
          this.employeeManagementSubtab = 'staff-accounts';
          this.activeTab = 'staff-accounts';
          await this.loadStaffPermissionCards();
        } else if (this.hasStaffPeopleAccess) {
          this.employeeManagementSubtab = 'people';
          this.activeTab = 'people';
          await this.loadEmployees();
        } else {
          this.activeTab = 'dashboard';
        }
      }

      if (tab === 'payroll') {
        if (this.canManagePayroll) {
          await this.fetchPayrollPeriods();
          await this.computePayroll();
        } else {
          await this.loadPayrollRecords();
        }
      }

      if (tab === 'finance') {
        if (!this.hasFinanceAccountingAccess && !this.hasFinanceReceivablesAccess && !this.hasFinancePayablesAccess && !this.hasFinancePayrollAuthorizationAccess && !this.isOwner) {
          this.activeTab = 'dashboard';
          return;
        }

        if (this.isOwner) {
          this.ownerFinanceView = this.ownerFinanceView || 'financial-accounting';
        }

        if (!this.hasFinanceAccountingAccess && this.financeSubtab === 'financial-accounting') {
          this.financeSubtab = this.hasFinanceReceivablesAccess
            ? 'receivables-management'
            : this.hasFinancePayablesAccess
              ? 'payables-disbursements'
              : 'payroll-authorization';
        }

        if (!this.hasFinanceReceivablesAccess && this.financeSubtab === 'receivables-management') {
          this.financeSubtab = this.hasFinanceAccountingAccess
            ? 'financial-accounting'
            : this.hasFinancePayablesAccess
              ? 'payables-disbursements'
              : 'payroll-authorization';
        }

        if (!this.hasFinancePayablesAccess && this.financeSubtab === 'payables-disbursements') {
          this.financeSubtab = this.hasFinanceAccountingAccess
            ? 'financial-accounting'
            : this.hasFinanceReceivablesAccess
              ? 'receivables-management'
              : 'payroll-authorization';
        }

        if (!this.hasFinancePayrollAuthorizationAccess && this.financeSubtab === 'payroll-authorization') {
          this.financeSubtab = this.hasFinanceAccountingAccess
            ? 'financial-accounting'
            : this.hasFinanceReceivablesAccess
              ? 'receivables-management'
              : 'payables-disbursements';
        }

        await this.loadFinanceData();
        return;
      }

      if (tab === 'frontdesk') {
        if (!this.hasFrontdeskAnySubmoduleAccess && !this.isOwner) {
          this.activeTab = 'dashboard';
          return;
        }

        if (this.isOwner) {
          this.ownerFrontdeskView = this.ownerFrontdeskView || 'memberships-desk';
        }

        if (!this.hasFrontdeskMembershipsAccess && ['memberships-desk', 'fd-membership-fees', 'fd-member-responses'].includes(this.frontdeskSubtab)) {
          this.frontdeskSubtab = this.hasFrontdeskAnnouncementsAccess ? 'announcements-desk' : 'memberships-desk';
        }

        if (!this.hasFrontdeskAnnouncementsAccess && this.frontdeskSubtab === 'announcements-desk') {
          this.frontdeskSubtab = this.hasFrontdeskMembershipsAccess ? 'memberships-desk' : 'announcements-desk';
        }

        await this.loadFrontdeskData();
        return;
      }

      if (tab === 'location') {
        this.syncLocationForm();
        await this.$nextTick();
        this.initLocationMap();
      }

      if (tab === 'training-management') {
        await this.loadTrainingSessions();
      }

      if (tab === 'reports') {
        await this.refreshOwnerReportsPanel();
      }

      if (tab === 'staff-accounts') {
        this.employeeManagementSubtab = 'staff-accounts';
        await this.loadStaffPermissionCards();
      }
    },
    async loadAllData() {
      this.loading = true;

      try {
        const userResponse = await api.get('/user');
        this.user = userResponse.data;

        if (String(this.user?.role || '').toLowerCase() === 'owner') {
          this.$router.replace('/training-dashboard');
          return;
        }

        const dashboardResponse = await api.get('/dashboard/custom-role');
        this.dashboard = dashboardResponse.data;

        this.syncLocationForm();
        const startupLoads = [
          this.fetchAttendanceData(),
          this.loadMyReleasedPayslips(),
          this.fetchHolidays(this.calendarMonth.getFullYear()),
          this.loadDashboardReportStats(),
        ];

        if (this.canViewReportsSessions) {
          startupLoads.push(this.loadTrainingSessions());
        }

        await Promise.all(startupLoads);

      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Dashboard unavailable',
          text: error.response?.data?.message || 'Failed to load role dashboard.',
          confirmButtonColor: '#dc2626',
        });
        this.$router.push('/login');
      } finally {
        this.loading = false;
      }
    },
    buildOwnerDashboardPayload() {
      return {
        role_profile: {
          role_name: 'Owner Portal',
          role_key: 'owner',
        },
        training_center: {
          name: this.user?.training_center?.center_name
            || this.user?.belongs_to_training_center?.center_name
            || this.user?.belongsToTrainingCenter?.center_name
            || 'Training Center',
        },
        stats: [],
        focus_areas: [
          {
            title: 'Department Oversight',
            description: 'Review Employee Management, Finance, and Frontdesk activity in read-only mode.',
          },
          {
            title: 'Owner Governance',
            description: 'Monitor data and outcomes while staff execute operational changes in their dedicated workspaces.',
          },
        ],
        notifications: [],
      };
    },
    destroyReportCharts() {
      if (this.reportChartAttendance) {
        this.reportChartAttendance.stop();
        this.reportChartAttendance.destroy();
        this.reportChartAttendance = null;
      }
      if (this.reportChartDiscipline) {
        this.reportChartDiscipline.stop();
        this.reportChartDiscipline.destroy();
        this.reportChartDiscipline = null;
      }
      if (this.reportChartRevenue) {
        this.reportChartRevenue.stop();
        this.reportChartRevenue.destroy();
        this.reportChartRevenue = null;
      }
    },
    renderReportCharts() {
      if (this.activeTab !== 'reports') return;
      this.destroyReportCharts();

      const attendanceCtx = this.$refs.reportAttendanceChart?.getContext?.('2d');
      if (attendanceCtx) {
        this.reportChartAttendance = new Chart(attendanceCtx, {
          type: 'bar',
          data: {
            labels: this.reportWeeklyAttendance.map((d) => d.day),
            datasets: [{
              label: 'Member Check-ins',
              data: this.reportWeeklyAttendance.map((d) => d.count),
              backgroundColor: 'rgba(239,68,68,0.5)',
              borderColor: 'rgba(239,68,68,0.9)',
              borderWidth: 2,
              borderRadius: 6,
            }],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
          },
        });
      }

      const disciplineCtx = this.$refs.reportDisciplineChart?.getContext?.('2d');
      if (disciplineCtx) {
        const hasFeeData = this.reportMembersByFee.length > 0 && this.reportMembersByFee.some((d) => d.count > 0);
        this.reportChartDiscipline = new Chart(disciplineCtx, {
          type: 'doughnut',
          data: {
            labels: hasFeeData ? this.reportMembersByFee.map((d) => d.label) : ['No tier data'],
            datasets: [{
              data: hasFeeData ? this.reportMembersByFee.map((d) => d.count) : [1],
              backgroundColor: hasFeeData
                ? ['#ef4444', '#f97316', '#eab308', '#22c55e', '#3b82f6', '#8b5cf6', '#ec4899']
                : ['rgba(148,163,184,0.25)'],
              borderWidth: 1,
            }],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: {
                position: 'right',
                labels: { boxWidth: 12, font: { size: 11 } },
              },
            },
          },
        });
      }

      const revenueCtx = this.$refs.reportRevenueChart?.getContext?.('2d');
      if (revenueCtx) {
        this.reportChartRevenue = new Chart(revenueCtx, {
          type: 'line',
          data: {
            labels: this.reportRevenueMonthly.map((d) => d.month),
            datasets: [{
              label: 'Revenue (PHP)',
              data: this.reportRevenueMonthly.map((d) => d.amount),
              borderColor: '#ef4444',
              backgroundColor: 'rgba(239,68,68,0.08)',
              fill: true,
              tension: 0.35,
              pointRadius: 4,
            }],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
          },
        });
      }
    },
    async loadDashboardReportStats() {
      this.reportStatsLoading = true;
      try {
        const res = await api.get('/dashboard/statistics');
        this.reportStats = {
          totalMembers: res.data?.totalMembers || 0,
          totalMembersChange: res.data?.totalMembersChange || 0,
          activeToday: res.data?.activeToday || 0,
          activeTodayChange: res.data?.activeTodayChange || 0,
          classesThisWeek: res.data?.classesThisWeek || 0,
          classesThisWeekChange: res.data?.classesThisWeekChange || 0,
          monthlyRevenue: res.data?.monthlyRevenue || 0,
          monthlyRevenueChange: res.data?.monthlyRevenueChange || 0,
        };
        this.reportSessionsThisWeek = Array.isArray(res.data?.sessionsThisWeek) ? res.data.sessionsThisWeek : [];
        this.reportWeeklyAttendance = Array.isArray(res.data?.weeklyAttendance) ? res.data.weeklyAttendance : [];
        this.reportRevenueMonthly = Array.isArray(res.data?.revenueMonthly) ? res.data.revenueMonthly : [];
        this.reportMembersByFee = Array.isArray(res.data?.membersByFee) ? res.data.membersByFee : [];

        if (this.activeTab === 'reports') {
          await this.$nextTick();
          this.renderReportCharts();
        }
      } catch (error) {
        this.reportStats = {
          totalMembers: 0,
          totalMembersChange: 0,
          activeToday: 0,
          activeTodayChange: 0,
          classesThisWeek: 0,
          classesThisWeekChange: 0,
          monthlyRevenue: 0,
          monthlyRevenueChange: 0,
        };
        this.reportWeeklyAttendance = [];
        this.reportRevenueMonthly = [];
        this.reportMembersByFee = [];
      } finally {
        this.reportStatsLoading = false;
      }
    },
    async fetchAttendanceData() {
      this.attendanceLoading = true;
      try {
        const [todayRes, recordsRes] = await Promise.all([
          api.get('/attendance/today'),
          api.get('/attendance/my-records'),
        ]);
        this.todayAttendance = todayRes.data?.id ? todayRes.data : null;
        this.attendanceRecords = Array.isArray(recordsRes.data) ? recordsRes.data.slice(0, 12) : [];
      } catch (error) {
        this.todayAttendance = null;
        this.attendanceRecords = [];
      } finally {
        this.attendanceLoading = false;
      }
    },
    async checkIn() {
      this.attendanceActionLoading = true;
      try {
        const location = await this.getAttendanceLocation();
        await api.post('/attendance/check-in', {
          latitude: location.latitude,
          longitude: location.longitude,
        });
        await this.fetchAttendanceData();
        await Swal.fire({
          icon: 'success',
          title: 'Checked in',
          text: 'Your attendance check-in has been recorded.',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Check in failed',
          text: error.response?.data?.message || 'Unable to check in right now.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.attendanceActionLoading = false;
      }
    },
    async checkOut() {
      this.attendanceActionLoading = true;
      try {
        const location = await this.getAttendanceLocation();
        await api.post('/attendance/check-out', {
          latitude: location.latitude,
          longitude: location.longitude,
        });
        await this.fetchAttendanceData();
        await Swal.fire({
          icon: 'success',
          title: 'Checked out',
          text: 'Your attendance check-out has been recorded.',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Check out failed',
          text: error.response?.data?.message || 'Unable to check out right now.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.attendanceActionLoading = false;
      }
    },
    getAttendanceLocation() {
      return new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
          reject(new Error('Your browser does not support location services.'));
          return;
        }

        navigator.geolocation.getCurrentPosition(
          (position) => {
            resolve({
              latitude: position.coords.latitude,
              longitude: position.coords.longitude,
            });
          },
          (error) => {
            if (error.code === error.PERMISSION_DENIED) {
              reject(new Error('Location permission is required for attendance check-in and check-out.'));
              return;
            }
            reject(new Error('Unable to get your current location. Please try again.'));
          },
          {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0,
          }
        );
      });
    },
    sortMyPayslipRecords(records) {
      return [...records].sort((a, b) => {
        const aDate = new Date(a?.released_at || a?.finance_approved_at || a?.updated_at || 0).getTime();
        const bDate = new Date(b?.released_at || b?.finance_approved_at || b?.updated_at || 0).getTime();
        return bDate - aDate;
      });
    },
    async loadMyReleasedPayslips() {
      this.myPayslipLoading = true;
      try {
        const res = await api.get('/hr/payroll/my-released');
        const payload = Array.isArray(res.data) ? res.data : (Array.isArray(res.data?.data) ? res.data.data : []);
        this.myPayslipRecords = this.sortMyPayslipRecords(payload);
      } catch (error) {
        this.myPayslipRecords = [];
      } finally {
        this.myPayslipLoading = false;
      }
    },
    getPayslipEmployeeName(payroll) {
      const employee = payroll?.employee || {};
      return employee.name
        || [employee.first_name, employee.last_name].filter(Boolean).join(' ')
        || this.user?.name
        || 'Employee';
    },
    getPayslipEmployeeEmail(payroll) {
      const employee = payroll?.employee || {};
      return employee.email || this.user?.email || '';
    },
    getPayslipTotalDeductions(payroll) {
      const declaredTotal = Number(payroll?.deductions ?? payroll?.statutory_total);
      if (Number.isFinite(declaredTotal) && declaredTotal > 0) return declaredTotal;

      const breakdownTotal = Number(payroll?.sss || 0)
        + Number(payroll?.philhealth || 0)
        + Number(payroll?.pagibig || 0)
        + Number(payroll?.withholding_tax || 0)
        + Number(payroll?.late_undertime_deduction || 0);

      return breakdownTotal;
    },
    getPayslipNetPay(payroll) {
      const net = Number(payroll?.net_pay);
      if (Number.isFinite(net) && net > 0) return net;

      const gross = Number(payroll?.gross_pay || 0);
      const deductions = this.getPayslipTotalDeductions(payroll);
      return Math.max(0, gross - deductions);
    },
    openMyPayslipView(payroll) {
      if (!payroll) return;
      this.selectedMyPayslip = payroll;
    },
    closeMyPayslipView() {
      this.selectedMyPayslip = null;
    },
    printMyPayslip() {
      if (!this.selectedMyPayslip) return;

      const payroll = this.selectedMyPayslip;
      const trainingCenter = this.trainingCenterName || 'Training Center';
      const employeeName = this.getPayslipEmployeeName(payroll);
      const payslipTitle = 'Payslip';
      const employeeEmail = this.getPayslipEmployeeEmail(payroll) || 'No email on record';
      const payPeriod = payroll.pay_period || 'N/A';
      const releaseDate = this.formatDateOnly(payroll.released_at || payroll.finance_approved_at || payroll.updated_at);
      const basicSalary = this.formatCurrency(payroll.basic_salary || 0);
      const overtimePay = this.formatCurrency(payroll.overtime_pay || 0);
      const leaveConversionPay = this.formatCurrency(payroll.leave_conversion_pay || 0);
      const grossPay = this.formatCurrency(payroll.gross_pay || 0);
      const sss = this.formatCurrency(payroll.sss || 0);
      const philhealth = this.formatCurrency(payroll.philhealth || 0);
      const pagibig = this.formatCurrency(payroll.pagibig || 0);
      const withholdingTax = this.formatCurrency(payroll.withholding_tax || 0);
      const lateUndertime = this.formatCurrency(payroll.late_undertime_deduction || 0);
      const totalDeductions = this.formatCurrency(this.getPayslipTotalDeductions(payroll));
      const netPay = this.formatCurrency(this.getPayslipNetPay(payroll));

      const popup = window.open('', '_blank', 'width=920,height=700');
      if (!popup) return;

      popup.document.write(`
        <html>
          <head>
            <title>Payslip - ${payPeriod}</title>
            <style>
              body { font-family: Arial, sans-serif; color: #111827; padding: 24px; }
              .sheet { border: 1px solid #d1d5db; border-radius: 12px; padding: 20px; }
              .head { display: flex; justify-content: space-between; border-bottom: 1px solid #e5e7eb; padding-bottom: 14px; margin-bottom: 14px; }
              .kicker { color: #dc2626; font-size: 11px; letter-spacing: 0.16em; text-transform: uppercase; font-weight: 700; }
              .title { font-size: 24px; font-weight: 800; margin: 6px 0 0; }
              .sub { color: #6b7280; font-size: 12px; }
              .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px; }
              .card { border: 1px solid #e5e7eb; background: #f9fafb; border-radius: 10px; padding: 12px; }
              .label { color: #9ca3af; font-size: 10px; text-transform: uppercase; letter-spacing: 0.16em; font-weight: 700; }
              .value { margin-top: 8px; font-size: 13px; font-weight: 700; }
              .tableCard { border: 1px solid #e5e7eb; border-radius: 10px; padding: 12px; }
              .row { display: flex; justify-content: space-between; margin: 7px 0; font-size: 13px; }
              .row strong { font-weight: 700; }
              .money { font-family: Consolas, Monaco, monospace; font-weight: 700; }
              .total { border-top: 1px solid #e5e7eb; margin-top: 8px; padding-top: 8px; font-weight: 800; }
              .net { margin-top: 12px; border: 1px solid #a7f3d0; background: #ecfdf5; border-radius: 10px; padding: 12px; display: flex; justify-content: space-between; }
              .netLabel { font-size: 12px; font-weight: 800; color: #065f46; text-transform: uppercase; letter-spacing: 0.1em; }
              .netValue { font-size: 21px; font-weight: 800; color: #065f46; }
            </style>
          </head>
          <body>
            <div class="sheet">
              <div class="head">
                <div>
                  <div class="kicker">${trainingCenter}</div>
                  <div class="title">${payslipTitle}</div>
                </div>
                <div style="text-align:right;">
                  <div class="label">Release Date</div>
                  <div class="value">${releaseDate}</div>
                </div>
              </div>

              <div class="grid">
                <div class="card">
                  <div class="label">Employee Information</div>
                  <div class="value">${employeeName}</div>
                  <div class="sub">${employeeEmail}</div>
                </div>
                <div class="card">
                  <div class="label">Payroll Information</div>
                  <div class="value">Pay Period: ${payPeriod}</div>
                </div>
              </div>

              <div class="grid">
                <div class="tableCard">
                  <div class="label">Earnings</div>
                  <div class="row"><span>Basic Salary</span><span class="money">${basicSalary}</span></div>
                  <div class="row"><span>Overtime Pay</span><span class="money">${overtimePay}</span></div>
                  <div class="row"><span>Leave Conversion</span><span class="money">${leaveConversionPay}</span></div>
                  <div class="row total"><strong>Gross Pay</strong><span class="money">${grossPay}</span></div>
                </div>

                <div class="tableCard">
                  <div class="label">Deductions</div>
                  <div class="row"><span>SSS</span><span class="money">${sss}</span></div>
                  <div class="row"><span>PhilHealth</span><span class="money">${philhealth}</span></div>
                  <div class="row"><span>Pag-IBIG</span><span class="money">${pagibig}</span></div>
                  <div class="row"><span>Withholding Tax</span><span class="money">${withholdingTax}</span></div>
                  <div class="row"><span>Late / Undertime</span><span class="money">${lateUndertime}</span></div>
                  <div class="row total"><strong>Total Deductions</strong><span class="money" style="color:#b91c1c;">${totalDeductions}</span></div>
                </div>
              </div>

              <div class="net">
                <span class="netLabel">Net Pay</span>
                <span class="netValue">${netPay}</span>
              </div>
            </div>
          </body>
        </html>
      `);

      popup.document.close();
      popup.focus();
      popup.print();
      popup.close();
    },
    async fetchHolidays(year) {
      this.holidaysLoading = true;
      try {
        const response = await api.get('/holidays', { params: { year } });
        this.holidays = response.data?.data || [];
      } catch (error) {
        this.holidays = [];
      } finally {
        this.holidaysLoading = false;
      }
    },
    async changeCalendarMonth(offset) {
      const next = new Date(this.calendarMonth);
      next.setMonth(next.getMonth() + offset);
      this.calendarMonth = next;
      await this.fetchHolidays(next.getFullYear());
    },
    async markAsRead(notification) {
      this.notificationsBusy = true;
      try {
        await api.post(`/notifications/${notification.id}/mark-read`);
        notification.is_read = true;
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Unable to update notification',
          text: error.response?.data?.message || 'Please try again.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.notificationsBusy = false;
      }
    },
    async markAllRead() {
      if (this.unreadCount === 0) return;
      this.notificationsBusy = true;
      try {
        await api.post('/notifications/mark-all-read');
        this.notifications.forEach((notification) => {
          notification.is_read = true;
        });
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Unable to mark all read',
          text: error.response?.data?.message || 'Please try again.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.notificationsBusy = false;
      }
    },
    toggleNotifications() {
      this.showNotifications = !this.showNotifications;
    },
    handleDocumentClick(event) {
      if (!this.showNotifications) return;

      const panel = this.$refs.notificationPanel;
      const button = this.$refs.notificationButton;
      const target = event.target;

      const clickedInsidePanel = panel && panel.contains(target);
      const clickedButton = button && button.contains(target);

      if (!clickedInsidePanel && !clickedButton) {
        this.showNotifications = false;
      }
    },
    async openNotification(notification) {
      if (!notification) return;

      if (!notification.is_read) {
        await this.markAsRead(notification);
      }

      await Swal.fire({
        title: notification.title || 'Notification',
        text: notification.message || 'No details available.',
        footer: `<span style="font-size:11px;color:#6b7280;text-transform:uppercase;letter-spacing:0.08em;">${this.formatDate(notification.created_at)}</span>`,
        confirmButtonColor: '#dc2626',
      });
    },
    handleProfileUpdated(data) {
      if (!data) return;
      this.user = { ...this.user, ...data };
    },

    handlePhotoUpdated(photo) {
      if (!this.user) return;
      const value = photo ? String(photo) : null;
      const normalized = !value
        ? null
        : (value.startsWith('http')
          ? value
          : storageUrl(value.replace(/^\/?storage\//, '').replace(/^\/+/, '')));
      this.user = { ...this.user, profile_photo: normalized };
    },
    resolvePhotoUrl(photo) {
      if (!photo) return null;
      const value = String(photo);
      if (value.startsWith('http')) return value;
      return storageUrl(value.replace(/^\/?storage\//, '').replace(/^\/+/, ''));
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
        reverseButtons: true,
        background: '#ffffff',
        color: '#111827',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' },
      });

      if (result.isConfirmed) {
        try {
          await api.post('/logout');
        } catch (error) {
          // Ignore logout API failures and clear local session anyway.
        }

        localStorage.removeItem('token');
        localStorage.removeItem('member_token');

        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Logged Out Successfully</span>',
          html: '<span style="color: #6b7280;">You have been logged out. See you next time!</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          timer: 1500,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });

        this.$router.push('/');
      }
    },
    hasAnyPermissionPrefix(prefixes = []) {
      const granted = this.effectivePermissionNames.map((permission) => String(permission || '').toLowerCase());
      return prefixes.some((prefix) => granted.some((permission) => permission.startsWith(String(prefix || '').toLowerCase())));
    },
    hasAnyExactPermission(permissionNames = []) {
      const granted = new Set(this.effectivePermissionNames.map((permission) => String(permission || '').toLowerCase()));
      return permissionNames.some((permissionName) => granted.has(String(permissionName || '').toLowerCase()));
    },
    payrollQueueEmployeeName(row) {
      return row?.employee?.name
        || row?.employee_name
        || row?.employee?.full_name
        || row?.employee?.first_name
        || '-';
    },
    financePaymentStatusLabel(status) {
      const normalized = String(status || 'awaiting_frontdesk_payment').toLowerCase().trim();
      const labels = {
        awaiting_frontdesk_payment: 'Awaiting Frontdesk Payment',
        received_by_frontdesk: 'Received by Frontdesk',
        remitted_to_finance: 'Remitted to Finance',
        received_by_finance: 'Received by Finance',
        rejected: 'Rejected',
      };
      return labels[normalized] || String(status || 'pending').replace(/_/g, ' ').trim();
    },
    financePaymentStatusClass(status) {
      const normalized = String(status || 'awaiting_frontdesk_payment').toLowerCase().trim();
      if (normalized === 'received_by_finance') {
        return 'bg-emerald-50 text-emerald-600 border border-emerald-200';
      }
      if (normalized === 'remitted_to_finance') {
        return 'bg-blue-50 text-blue-600 border border-blue-200';
      }
      if (normalized === 'received_by_frontdesk') {
        return 'bg-indigo-50 text-indigo-600 border border-indigo-200';
      }
      if (normalized === 'rejected') {
        return 'bg-red-50 text-red-600 border border-red-200';
      }
      return 'bg-amber-50 text-amber-600 border border-amber-200';
    },
    trainerRequestTypeLabel(item) {
      const type = String(item?.request_type || '').toLowerCase();
      const sparringWith = String(item?.sparring_with || '').toLowerCase();

      if (type === 'class') return 'Class Request';
      if (type === 'sparring' && sparringWith === 'member') return 'Sparring Request (Member)';
      if (type === 'sparring') return 'Sparring Request (Trainer)';
      return 'Session Request';
    },
    trainerRequestStatusClass(status) {
      const normalized = String(status || 'pending').toLowerCase().trim();
      if (normalized === 'approved') {
        return 'bg-emerald-50 text-emerald-600 border border-emerald-200';
      }
      if (normalized === 'rejected') {
        return 'bg-red-50 text-red-600 border border-red-200';
      }
      return 'bg-amber-50 text-amber-600 border border-amber-200';
    },
    sessionCategoryKey(session) {
      const type = String(session?.type || '').toLowerCase();
      const label = String(session?.class_name || session?.title || session?.name || '').toLowerCase();

      if (label.includes('sparring')) return 'sparring';
      if (type === 'coaching') return 'one_on_one';
      return 'class';
    },
    sessionCategoryLabel(session) {
      const key = this.sessionCategoryKey(session);
      if (key === 'sparring') return 'Sparring';
      if (key === 'one_on_one') return '1-on-1';
      return 'Class';
    },
    sessionCategoryBadgeClass(session) {
      const key = this.sessionCategoryKey(session);
      if (key === 'sparring') return 'border-red-200 bg-red-50 text-red-700';
      if (key === 'one_on_one') return 'border-blue-200 bg-blue-50 text-blue-700';
      return 'border-emerald-200 bg-emerald-50 text-emerald-700';
    },
    membershipStatusLabel(status) {
      const normalized = String(status || 'pending').replace(/_/g, ' ').trim();
      return normalized.charAt(0).toUpperCase() + normalized.slice(1);
    },
    membershipStatusClass(status) {
      const normalized = String(status || 'pending').toLowerCase().trim();
      if (normalized === 'approved') {
        return 'bg-emerald-50 text-emerald-600 border border-emerald-200';
      }
      if (normalized === 'rejected') {
        return 'bg-red-50 text-red-600 border border-red-200';
      }
      return 'bg-amber-50 text-amber-600 border border-amber-200';
    },
    payrollWorkflowStatusLabel(status) {
      const labels = {
        pending: 'Pending',
        hr_approved: 'HR Approved',
        finance_approved: 'Finance Approved',
        finance_rejected: 'Finance Rejected',
        owner_rejected: 'Owner Rejected',
        released: 'Released',
      };
      return labels[String(status || 'pending')] || this.membershipStatusLabel(status);
    },
    payrollWorkflowStatusClass(status) {
      const normalized = String(status || 'pending').toLowerCase().trim();
      if (normalized === 'released') {
        return 'bg-emerald-50 text-emerald-600 border border-emerald-200';
      }
      if (normalized === 'finance_approved' || normalized === 'hr_approved') {
        return 'bg-blue-50 text-blue-600 border border-blue-200';
      }
      if (normalized === 'finance_rejected' || normalized === 'owner_rejected') {
        return 'bg-red-50 text-red-600 border border-red-200';
      }
      return 'bg-amber-50 text-amber-600 border border-amber-200';
    },
    employeeField(employee, keys = [], fallback = '-') {
      for (const key of keys) {
        const value = employee?.[key];
        if (value !== undefined && value !== null && String(value).trim() !== '') {
          return String(value);
        }
      }
      return fallback;
    },
    employeeDisplayName(employee) {
      const fromFullName = this.employeeField(employee, ['name', 'full_name'], '').trim();
      if (fromFullName) return fromFullName;

      const firstName = this.employeeField(employee, ['first_name', 'firstname'], '').trim();
      const lastName = this.employeeField(employee, ['last_name', 'lastname'], '').trim();
      const combined = [firstName, lastName].filter(Boolean).join(' ').trim();
      return combined || 'Unnamed Employee';
    },
    employeeRole(employee) {
      return this.employeeField(employee, ['role', 'role_name', 'position', 'job_title'], 'Unassigned Role');
    },
    employeeStatusLabel(employee) {
      const status = this.employeeField(employee, ['status', 'employment_status'], 'active');
      const normalized = String(status).replace(/_/g, ' ').trim();
      return normalized.charAt(0).toUpperCase() + normalized.slice(1);
    },
    employeeStatusClass(employee) {
      const normalized = String(this.employeeField(employee, ['status', 'employment_status'], 'active')).toLowerCase().trim();
      return normalized === 'active'
        ? 'bg-emerald-50 text-emerald-600 border border-emerald-200'
        : 'bg-gray-100 text-gray-500 border border-gray-200';
    },
    employeeJoinedDate(employee) {
      const joined = this.employeeField(employee, ['hired_at', 'hire_date', 'start_date', 'joined_at', 'created_at'], '');
      if (!joined || joined === '-') return '-';
      return this.formatDateOnly(joined);
    },
    employeeInitials(employee) {
      const name = this.employeeDisplayName(employee);
      const parts = String(name).trim().split(/\s+/).filter(Boolean);
      if (parts.length === 0) return 'NA';
      if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
      return `${parts[0][0] || ''}${parts[1][0] || ''}`.toUpperCase();
    },
    async loadEmployees() {
      this.employeesLoading = true;
      try {
        const res = await api.get('/hr/employees');

        // Handle different response formats: { employees: [] } or [ ] or { data: [] }
        let empData = [];
        if (res.data?.employees && Array.isArray(res.data.employees)) {
          empData = res.data.employees;
        } else if (Array.isArray(res.data)) {
          empData = res.data;
        } else if (res.data?.data && Array.isArray(res.data.data)) {
          empData = res.data.data;
        }

        this.employees = empData;
      } catch (error) {
        this.employees = [];
      } finally {
        this.employeesLoading = false;
      }
    },
    async loadLeaveRequests() {
      this.leaveLoading = true;
      try {
        const res = await api.get('/hr/leave-requests/my');
        this.leaveRequests = Array.isArray(res.data) ? res.data : (res.data?.data || []);
      } catch (error) {
        this.leaveRequests = [];
      } finally {
        this.leaveLoading = false;
      }
    },
    async loadLeaveBalances() {
      this.leaveBalancesLoading = true;
      try {
        const res = await api.get('/hr/leave-balances');
        this.leaveBalances = Array.isArray(res.data) ? res.data : (res.data?.data || []);
      } catch (error) {
        this.leaveBalances = [];
      } finally {
        this.leaveBalancesLoading = false;
      }
    },
    // -----------------------------------------------------------------------
    // Leave Conversion (monetisation)
    // -----------------------------------------------------------------------
    async loadMyConversions() {
      this.myConversionsLoading = true;
      try {
        const res = await api.get('/hr/leave-conversions/my');
        this.myConversions = Array.isArray(res.data) ? res.data : [];
      } catch {
        this.myConversions = [];
      } finally {
        this.myConversionsLoading = false;
      }
    },
    openConversionModal(balance) {
      this.conversionForm = {
        leave_type: balance?.leave_type || '',
        days_requested: '',
        reason: '',
      };
      this.showConversionModal = true;
    },
    async submitLeaveConversion() {
      if (!this.conversionForm.leave_type || !this.conversionForm.days_requested) return;
      this.conversionSubmitting = true;
      try {
        await api.post('/hr/leave-conversions', {
          leave_type: this.conversionForm.leave_type,
          days_requested: this.conversionForm.days_requested,
          reason: this.conversionForm.reason || null,
        });
        this.showConversionModal = false;
        await Promise.all([this.loadLeaveBalances(), this.loadMyConversions()]);
        await Swal.fire({
          icon: 'success',
          title: 'Request submitted',
          text: 'Your leave conversion request has been submitted for approval.',
          confirmButtonColor: '#d97706',
        });
      } catch (error) {
        const msg = error.response?.data?.message
          || (error.response?.data?.errors ? Object.values(error.response.data.errors)?.[0]?.[0] : null)
          || 'Failed to submit conversion request.';
        await Swal.fire({ icon: 'error', title: 'Error', text: msg, confirmButtonColor: '#dc2626' });
      } finally {
        this.conversionSubmitting = false;
      }
    },
    async cancelLeaveConversion(id) {
      const confirm = await Swal.fire({
        icon: 'question',
        title: 'Cancel conversion request?',
        showCancelButton: true,
        confirmButtonText: 'Yes, cancel it',
        cancelButtonText: 'No',
        confirmButtonColor: '#dc2626',
      });
      if (!confirm.isConfirmed) return;
      try {
        await api.post(`/hr/leave-conversions/${id}/cancel`);
        await this.loadMyConversions();
      } catch (error) {
        await Swal.fire({ icon: 'error', title: 'Error', text: error.response?.data?.message || 'Failed to cancel.', confirmButtonColor: '#dc2626' });
      }
    },
    // HR management methods
    async loadHrConversions() {
      this.hrConversionsLoading = true;
      try {
        const res = await api.get('/hr/leave-conversions');
        this.hrConversions = Array.isArray(res.data) ? res.data : [];
      } catch {
        this.hrConversions = [];
      } finally {
        this.hrConversionsLoading = false;
      }
    },
    async approveLeaveConversion(conv) {
      if (!this.canApproveLeave) return;
      const confirm = await Swal.fire({
        icon: 'question',
        title: 'Approve Conversion?',
        html: `<b>${conv.employee?.name}</b> — ${conv.leave_type_label || conv.leave_type}<br>${conv.days_requested} day(s) → <b>₱${Number(conv.total_amount).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</b>`,
        showCancelButton: true,
        confirmButtonText: 'Approve',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#059669',
      });
      if (!confirm.isConfirmed) return;
      this.conversionActionLoading = true;
      try {
        await api.post(`/hr/leave-conversions/${conv.id}/approve`);
        await this.loadHrConversions();
        await Swal.fire({ icon: 'success', title: 'Approved', text: 'Conversion approved and leave balance updated.', confirmButtonColor: '#059669' });
      } catch (error) {
        await Swal.fire({ icon: 'error', title: 'Error', text: error.response?.data?.message || 'Failed to approve.', confirmButtonColor: '#dc2626' });
      } finally {
        this.conversionActionLoading = false;
      }
    },
    openConversionReject(conv) {
      if (!this.canApproveLeave) return;
      this.selectedConversion = conv;
      this.conversionRejectNote = '';
      this.showConversionRejectModal = true;
    },
    async rejectLeaveConversionConfirm() {
      if (!this.canApproveLeave) return;
      if (!this.selectedConversion) return;
      this.conversionActionLoading = true;
      try {
        await api.post(`/hr/leave-conversions/${this.selectedConversion.id}/reject`, {
          decision_note: this.conversionRejectNote || null,
        });
        this.showConversionRejectModal = false;
        this.selectedConversion = null;
        await this.loadHrConversions();
        await Swal.fire({ icon: 'success', title: 'Rejected', text: 'Conversion request has been rejected.', confirmButtonColor: '#dc2626' });
      } catch (error) {
        await Swal.fire({ icon: 'error', title: 'Error', text: error.response?.data?.message || 'Failed to reject.', confirmButtonColor: '#dc2626' });
      } finally {
        this.conversionActionLoading = false;
      }
    },
    async loadManagedLeaveRequests() {
      this.managedLeaveLoading = true;
      try {
        const res = await api.get('/hr/leave-requests');
        this.managedLeaveRequests = Array.isArray(res.data) ? res.data : (res.data?.data || []);
      } catch (error) {
        this.managedLeaveRequests = [];
      } finally {
        this.managedLeaveLoading = false;
      }
    },
    resetLeaveRequestForm() {
      this.leaveRequestForm = {
        leave_type: '',
        start_date: '',
        end_date: '',
        reason: '',
        attachment: null,
      };
    },
    onLeaveAttachmentChange(event) {
      const file = event?.target?.files?.[0] || null;
      this.leaveRequestForm.attachment = file;
    },
    async submitLeaveRequest() {
      if (!this.leaveRequestForm.leave_type || !this.leaveRequestForm.start_date || !this.leaveRequestForm.end_date) {
        await Swal.fire({
          icon: 'warning',
          title: 'Incomplete form',
          text: 'Leave type, start date, and end date are required.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      if (this.leaveRequestForm.start_date < this.todayDateISO || this.leaveRequestForm.end_date < this.todayDateISO) {
        await Swal.fire({
          icon: 'warning',
          title: 'Invalid leave dates',
          text: 'Leave dates cannot be earlier than today.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      if (this.leaveRequestForm.end_date < this.leaveRequestForm.start_date) {
        await Swal.fire({
          icon: 'warning',
          title: 'Invalid leave range',
          text: 'End date must be the same as or after the start date.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      this.leaveSubmitting = true;
      try {
        const formData = new FormData();
        formData.append('leave_type', this.leaveRequestForm.leave_type);
        formData.append('start_date', this.leaveRequestForm.start_date);
        formData.append('end_date', this.leaveRequestForm.end_date);
        formData.append('reason', this.leaveRequestForm.reason || '');
        if (this.leaveRequestForm.attachment) {
          formData.append('attachment', this.leaveRequestForm.attachment);
        }

        await api.post('/hr/leave-requests', formData, {
          headers: {
            'Content-Type': 'multipart/form-data',
          },
        });

        this.resetLeaveRequestForm();
        await Promise.all([this.loadLeaveRequests(), this.loadLeaveBalances(), this.loadMyConversions()]);
        if (this.canManageLeave) {
          await this.loadManagedLeaveRequests();
        }
        await Swal.fire({
          icon: 'success',
          title: 'Leave request submitted',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        const validationErrors = error?.response?.data?.errors;
        const firstValidationError = validationErrors
          ? Object.values(validationErrors).flat().find((message) => typeof message === 'string')
          : null;

        await Swal.fire({
          icon: 'error',
          title: 'Failed to submit leave request',
          text: firstValidationError || error.response?.data?.error || error.response?.data?.message || 'Please try again.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.leaveSubmitting = false;
      }
    },
    async cancelLeaveRequest(id) {
      try {
        const confirmation = await Swal.fire({
          icon: 'warning',
          title: 'Are you sure you want to cancel this leave request?',
          showCancelButton: true,
          confirmButtonText: 'Yes, cancel it',
          cancelButtonText: 'No',
          confirmButtonColor: '#dc2626',
          cancelButtonColor: '#6b7280',
          reverseButtons: true,
        });

        if (!confirmation.isConfirmed) {
          return;
        }

        await api.post(`/hr/leave-requests/${id}/cancel`);
        await this.loadLeaveRequests();
        if (this.canManageLeave) {
          await this.loadManagedLeaveRequests();
        }
        await Swal.fire({
          icon: 'success',
          title: 'Leave request cancelled',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Failed to cancel request',
          text: error.response?.data?.error || error.response?.data?.message || 'Please try again.',
          confirmButtonColor: '#dc2626',
        });
      }
    },
    openLeaveReview(request) {
      if (!this.canApproveLeave) return;
      this.selectedLeave = request;
      this.selectedLeaveEmployeeBalance = {
        entitled_days: request.entitled_days ?? null,
        used_days: request.used_days ?? null,
        remaining_days: request.remaining_days ?? null,
      };
      this.leaveReviewNote = String(request.decision_note || '');
      this.leaveIsPaid = request.is_paid !== null && request.is_paid !== undefined
        ? request.is_paid
        : (request.remaining_days != null ? request.remaining_days >= (request.days_requested ?? 1) : true);
      this.showLeaveReviewModal = true;
    },
    closeLeaveReview() {
      this.showLeaveReviewModal = false;
      this.selectedLeave = null;
      this.leaveReviewNote = '';
      this.leaveIsPaid = null;
      this.selectedLeaveEmployeeBalance = null;
    },
    async reviewLeaveRequest(status) {
      if (!this.canApproveLeave) return;
      if (!this.selectedLeave?.id) return;
      if (status === 'rejected' && !String(this.leaveReviewNote || '').trim()) {
        await Swal.fire({
          icon: 'warning',
          title: 'Reason required',
          text: 'Please provide a rejection reason before rejecting this leave request.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }
      this.leaveReviewLoading = true;
      try {
        await api.put(`/hr/leave-requests/${this.selectedLeave.id}`, {
          status,
          is_paid: this.leaveIsPaid,
          decision_note: String(this.leaveReviewNote || '').trim() || null,
        });
        await this.loadManagedLeaveRequests();
        await Swal.fire({
          icon: 'success',
          title: status === 'approved' ? 'Leave approved' : 'Leave rejected',
          confirmButtonColor: '#dc2626',
        });
        this.closeLeaveReview();
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Review failed',
          text: error.response?.data?.error || error.response?.data?.message || 'Please try again.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.leaveReviewLoading = false;
      }
    },
    getLeaveAttachmentUrl(path) {
      if (!path) return null;
      return storageUrl(path);
    },
    storageUrl(path) {
      return storageUrl(path);
    },
    formatLeaveDate(dateString) {
      if (!dateString) return '-';
      const date = new Date(dateString);
      if (Number.isNaN(date.getTime())) return '-';
      return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
    },
    calculateLeaveDays(startDate, endDate) {
      if (!startDate || !endDate) return 0;
      const start = new Date(startDate);
      const end = new Date(endDate);
      if (Number.isNaN(start.getTime()) || Number.isNaN(end.getTime())) return 0;
      const diff = end.setHours(0, 0, 0, 0) - start.setHours(0, 0, 0, 0);
      if (diff < 0) return 0;
      return Math.floor(diff / (1000 * 60 * 60 * 24)) + 1;
    },
    formatLeaveStatus(status) {
      if (!status) return 'Pending';
      const normalized = String(status).replace('_', ' ');
      return normalized.charAt(0).toUpperCase() + normalized.slice(1);
    },
    async fetchPayrollPeriods() {
      this.payrollPeriodsLoading = true;
      try {
        const response = await api.get('/hr/payroll/periods');
        const periods = response.data?.periods ?? response.data;
        this.payrollPeriods = Array.isArray(periods) ? periods : [];
      } catch (error) {
        this.payrollPeriods = [];
      } finally {
        this.payrollPeriodsLoading = false;
      }
    },
    async computePayroll() {
      this.payrollLoading = true;
      try {
        const payload = this.selectedPayrollPeriod ? { pay_period: this.selectedPayrollPeriod } : {};
        const response = await api.post('/hr/payroll/compute', payload);
        const employees = response.data?.employees || [];
        this.payrollResults = Array.isArray(employees) ? employees : Object.values(employees);
        this.selectedPayrollPreview = null;
        this.showPayrollDetailsModal = false;
        this.payrollPeriodLabel = response.data?.period?.label || '';
        this.payrollAttendanceLabel = response.data?.attendance_period?.label || response.data?.period?.label || '';
      } catch (error) {
        this.payrollResults = [];
        await Swal.fire({
          icon: 'error',
          title: 'Failed to compute payroll',
          text: error.response?.data?.error || error.response?.data?.message || 'Please try again.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.payrollLoading = false;
      }
    },
    viewPayrollPreview(row) {
      this.selectedPayrollPreview = row || null;
      this.showPayrollDetailsModal = !!row;
    },
    closePayrollPreview() {
      this.showPayrollDetailsModal = false;
      this.selectedPayrollPreview = null;
    },
    async approvePayroll(row) {
      if (!this.canApprovePayroll) return;
      if (!row?.hr_employee_id || !row?.pay_period) return;
      this.payrollApproving = true;
      try {
        await api.post('/hr/payroll/approve', {
          employee_id: row.hr_employee_id,
          pay_period: row.pay_period,
          basic_salary: row.basic_salary ?? row.earnings?.basic ?? row.earnings?.gross ?? 0,
          gross_pay: row.gross_pay ?? row.earnings?.gross ?? 0,
          overtime_pay: row.overtime_pay ?? row.earnings?.overtime ?? 0,
          leave_conversion_pay: row.leave_conversion_pay ?? row.earnings?.leave_conversion ?? 0,
          pending_conversion_ids: row.pending_conversion_ids ?? [],
          late_undertime_deduction: row.late_undertime_deduction ?? row.deductions?.late_undertime ?? 0,
          sss: row.sss ?? row.deductions?.sss ?? 0,
          philhealth: row.philhealth ?? row.deductions?.philhealth ?? 0,
          pagibig: row.pagibig ?? row.deductions?.pagibig ?? 0,
          withholding_tax: row.withholding_tax ?? row.deductions?.withholding_tax ?? 0,
          statutory_total: row.statutory_total ?? row.deductions?.statutory_total ?? 0,
          deductions: row.deductions?.total ?? row.deductions ?? 0,
          net_pay: row.earnings?.net ?? row.net_pay ?? 0,
        });
        await this.computePayroll();
        await this.fetchPayrollPeriods();
        await Swal.fire({
          icon: 'success',
          title: 'Payroll approved',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Failed to approve payroll',
          text: error.response?.data?.error || error.response?.data?.message || 'Please try again.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.payrollApproving = false;
      }
    },
    async loadPayrollRecords() {
      this.payrollLoading = true;
      try {
        const res = await api.get('/hr/payroll');
        this.payrollRecords = Array.isArray(res.data) ? res.data : (res.data?.data || []);
      } catch (error) {
        this.payrollRecords = [];
      } finally {
        this.payrollLoading = false;
      }
    },
    async loadFinanceData() {
      this.financeLoading = true;
      try {
        const [paymentsRes, membershipsRes, feesRes, queueRes] = await Promise.all([
          api.get('/finance/payments').catch(() => ({ data: [] })),
          api.get('/memberships').catch(() => ({ data: [] })),
          api.get('/membership-fees').catch(() => ({ data: [] })),
          api.get('/hr/payroll/approval-queue').catch(() => ({ data: [] })),
        ]);
        this.financePayments = Array.isArray(paymentsRes.data) ? paymentsRes.data : (paymentsRes.data?.data || []);
        this.frontdeskMemberships = Array.isArray(membershipsRes.data) ? membershipsRes.data : (membershipsRes.data?.data || []);
        this.financeMembershipFees = Array.isArray(feesRes.data) ? feesRes.data : (feesRes.data?.data || []);
        this.financePayrollQueue = Array.isArray(queueRes.data) ? queueRes.data : (queueRes.data?.data || []);
      } catch (error) {
        this.financePayments = [];
        this.frontdeskMemberships = [];
        this.financeMembershipFees = [];
        this.financePayrollQueue = [];
      } finally {
        this.financeLoading = false;
      }
    },
    async loadFrontdeskData() {
      this.frontdeskLoading = true;
      try {
        const [membershipsRes, announcementsRes] = await Promise.all([
          api.get('/memberships').catch(() => ({ data: [] })),
          api.get('/announcements').catch(() => ({ data: [] })),
        ]);
        this.frontdeskMemberships = Array.isArray(membershipsRes.data) ? membershipsRes.data : (membershipsRes.data?.data || []);
        this.frontdeskAnnouncements = Array.isArray(announcementsRes.data) ? announcementsRes.data : (announcementsRes.data?.data || []);
      } catch (error) {
        this.frontdeskMemberships = [];
        this.frontdeskAnnouncements = [];
      } finally {
        this.frontdeskLoading = false;
      }
      // Also load fees and member responses in background
      this.fdFeesLoading = true;
      api.get('/membership-fees').then((res) => {
        this.frontdeskMembershipFees = Array.isArray(res.data) ? res.data : (res.data?.data || []);
      }).catch(() => { this.frontdeskMembershipFees = []; }).finally(() => { this.fdFeesLoading = false; });
      this.fdResponsesLoading = true;
      api.get('/memberships?with_responses=1').then((res) => {
        const all = Array.isArray(res.data) ? res.data : (res.data?.data || []);
        this.frontdeskMemberResponses = all.filter((a) => a.responses && a.responses !== '[]' && a.responses !== null && a.responses !== '');
      }).catch(() => { this.frontdeskMemberResponses = []; }).finally(() => { this.fdResponsesLoading = false; });
    },
    fdCanReceivePayment(app) {
      if (!this.canManageFrontdesk) return false;
      if (String(app?.payment?.channel || 'cash').toLowerCase() !== 'cash') {
        return false;
      }
      const s = String(app.payment?.status || '').toLowerCase();
      return s === 'awaiting_frontdesk_payment' || s === 'pending' || s === 'rejected' || s === '';
    },
    fdCanRemitPayment(app) {
      return this.canManageFrontdesk
        && String(app?.payment?.channel || 'cash').toLowerCase() === 'cash'
        && String(app.payment?.status || '').toLowerCase() === 'received_by_frontdesk';
    },
    fdGetMemberName(app) {
      if (app.member) {
        const fn = app.member.first_name || '';
        const ln = app.member.last_name || '';
        if (fn || ln) return (fn + ' ' + ln).trim();
        return app.member.name || app.member.email || 'Unknown';
      }
      if (app.user) return app.user.name || app.user.email || 'Unknown';
      return 'Unknown Member';
    },
    fdGetEmergencyContactName(app) {
      return app.emergency_contact_name || app.emergency_contact?.name || 'N/A';
    },
    fdGetSubscriptionAvailed(app) {
      const fee = app?.membership_fee || app?.membershipFee || null;
      const membershipType = fee?.membership_type || app?.membership_type || app?.type || null;
      const duration = Number(fee?.duration_months ?? app?.duration_months);

      const typeLabel = membershipType ? String(membershipType) : 'N/A';
      if (!Number.isFinite(duration) || duration <= 0) {
        return typeLabel;
      }

      const suffix = duration > 1 ? 'months' : 'month';
      return `${typeLabel} (${duration} ${suffix})`;
    },
    fdGetApplicationAmount(app) {
      const paymentAmount = Number(app?.payment?.amount);
      if (Number.isFinite(paymentAmount) && paymentAmount >= 0) {
        return paymentAmount;
      }

      const fee = app?.membership_fee || app?.membershipFee || null;
      const feeAmount = Number(fee?.price ?? app?.amount ?? 0);
      return Number.isFinite(feeAmount) ? feeAmount : 0;
    },
    fdGetEmergencyContactNumber(app) {
      return app.emergency_contact_number || app.emergency_contact?.number || 'N/A';
    },
    fdFormatStatus(status) {
      const map = {
        pending_payment: 'Pending Payment',
        pending_approval: 'Pending Approval',
        pending: 'Pending',
        approved: 'Approved',
        rejected: 'Rejected',
      };
      return map[String(status || '').toLowerCase()] || String(status || 'Unknown');
    },
    fdFormatPaymentStatus(status) {
      const map = {
        awaiting_frontdesk_payment: 'Awaiting Frontdesk or Finance Review',
        pending: 'Pending',
        received_by_frontdesk: 'Cash Received by Frontdesk',
        remitted_to_finance: 'Ready for Finance Review',
        received_by_finance: 'Received by Finance',
        verified: 'Verified',
        rejected: 'Rejected',
      };
      return map[String(status || '').toLowerCase()] || String(status || 'N/A');
    },
    fdFormatPaymentChannel(channel) {
      const map = {
        cash: 'Cash at Training Center',
        online: 'Online via PayMongo',
        gcash: 'GCash',
        card: 'Card',
        bank_transfer: 'Bank Transfer',
        online_gateway: 'Online Gateway',
        other: 'Other',
      };
      return map[String(channel || '').toLowerCase()] || 'Not selected';
    },
    getPaymentReference(payment) {
      if (!payment) return '-';
      return payment.receipt_number
        || payment.paymongo_payment_reference
        || payment.remittance_reference
        || payment.reference_no
        || payment.reference_number
        || `PAY-${payment.id}`;
    },
    fdParseResponses(responses) {
      if (!responses) return [];
      try {
        const parsed = typeof responses === 'string' ? JSON.parse(responses) : responses;
        if (Array.isArray(parsed)) return parsed;
        if (typeof parsed === 'object') {
          return Object.entries(parsed).map(([question, answer]) => ({ question, answer }));
        }
        return [];
      } catch {
        return [];
      }
    },
    fdEditFee(fee) {
      this.fdEditingFee = fee;
      this.fdFeeForm = { membership_type: fee.membership_type, duration_months: fee.duration_months, price: fee.price, description: fee.description || '' };
      const presetTypes = ['Basic', 'Premium', 'VIP', 'Student', 'Senior'];
      this.fdFeeTypeSelection = presetTypes.includes(fee.membership_type) ? fee.membership_type : 'custom';
      const presetDurations = [1, 2, 3, 6, 12];
      this.fdFeeDurationSelection = presetDurations.includes(Number(fee.duration_months)) ? String(fee.duration_months) : 'custom';
      this.showFdCreateFeeModal = true;
    },
    async fdDeleteFee(fee) {
      const result = await Swal.fire({ title: 'Delete Fee?', text: `Delete "${fee.membership_type}" (${fee.duration_months} months)?`, icon: 'warning', showCancelButton: true, confirmButtonText: 'Delete', confirmButtonColor: '#dc2626', cancelButtonText: 'Cancel' });
      if (!result.isConfirmed) return;
      try {
        await api.delete(`/membership-fees/${fee.id}`);
        Swal.fire({ icon: 'success', title: 'Fee Deleted', timer: 1500, showConfirmButton: false, confirmButtonColor: '#dc2626' });
        this.frontdeskMembershipFees = this.frontdeskMembershipFees.filter((f) => f.id !== fee.id);
      } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err?.response?.data?.message || 'Could not delete fee.', confirmButtonColor: '#dc2626' });
      }
    },
    async fdSaveFee() {
      const payload = { ...this.fdFeeForm };
      if (this.fdFeeTypeSelection !== 'custom') payload.membership_type = this.fdFeeTypeSelection;
      if (this.fdFeeDurationSelection !== 'custom') payload.duration_months = Number(this.fdFeeDurationSelection);
      if (!payload.membership_type || !payload.duration_months) {
        Swal.fire({ icon: 'warning', title: 'Validation Error', text: 'Please fill all required fields.', confirmButtonColor: '#dc2626' }); return;
      }
      try {
        if (this.fdEditingFee) {
          const res = await api.put(`/membership-fees/${this.fdEditingFee.id}`, payload);
          const updated = res.data?.fee || res.data;
          const idx = this.frontdeskMembershipFees.findIndex((f) => f.id === this.fdEditingFee.id);
          if (idx > -1) this.frontdeskMembershipFees.splice(idx, 1, updated);
        } else {
          const res = await api.post('/membership-fees', payload);
          const created = res.data?.fee || res.data;
          this.frontdeskMembershipFees.push(created);
        }
        this.fdCloseFeeModal();
        Swal.fire({ icon: 'success', title: this.fdEditingFee ? 'Fee Updated' : 'Fee Created', timer: 1500, showConfirmButton: false, confirmButtonColor: '#dc2626' });
      } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err?.response?.data?.message || 'Could not save fee.', confirmButtonColor: '#dc2626' });
      }
    },
    fdCloseFeeModal() {
      this.showFdCreateFeeModal = false;
      this.fdEditingFee = null;
      this.fdFeeTypeSelection = '';
      this.fdFeeDurationSelection = '';
      this.fdFeeForm = { membership_type: '', duration_months: 1, price: 0, description: '' };
    },
    fdOnFeeTypeChange() {
      if (this.fdFeeTypeSelection !== 'custom') this.fdFeeForm.membership_type = this.fdFeeTypeSelection;
      else this.fdFeeForm.membership_type = '';
    },
    fdOnFeeDurationChange() {
      if (this.fdFeeDurationSelection !== 'custom') this.fdFeeForm.duration_months = Number(this.fdFeeDurationSelection);
    },
    async fdSaveAnnouncement() {
      if (!this.fdAnnouncementForm.title.trim() || !this.fdAnnouncementForm.content.trim()) {
        Swal.fire({ icon: 'warning', title: 'Validation Error', text: 'Title and content are required.', confirmButtonColor: '#dc2626' }); return;
      }
      try {
        const res = await api.post('/announcements', this.fdAnnouncementForm);
        const created = res.data?.announcement || res.data;
        this.frontdeskAnnouncements.unshift(created);
        this.showFdAnnouncementModal = false;
        this.fdAnnouncementForm = { title: '', content: '' };
        Swal.fire({ icon: 'success', title: 'Announcement Published', timer: 1500, showConfirmButton: false, confirmButtonColor: '#dc2626' });
      } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err?.response?.data?.message || 'Could not publish announcement.', confirmButtonColor: '#dc2626' });
      }
    },
    async fdDeleteAnnouncement(announcement) {
      const result = await Swal.fire({ title: 'Delete Announcement?', text: `Delete "${announcement.title}"?`, icon: 'warning', showCancelButton: true, confirmButtonText: 'Delete', confirmButtonColor: '#dc2626', cancelButtonText: 'Cancel' });
      if (!result.isConfirmed) return;
      try {
        await api.delete(`/announcements/${announcement.id}`);
        this.frontdeskAnnouncements = this.frontdeskAnnouncements.filter((a) => a.id !== announcement.id);
        Swal.fire({ icon: 'success', title: 'Announcement Deleted', timer: 1500, showConfirmButton: false, confirmButtonColor: '#dc2626' });
      } catch (err) {
        Swal.fire({ icon: 'error', title: 'Error', text: err?.response?.data?.message || 'Could not delete announcement.', confirmButtonColor: '#dc2626' });
      }
    },
    async submitFrontdeskPaymentReceive(membership) {
      const paymentId = membership?.payment?.id;
      if (!paymentId) {
        await Swal.fire({
          icon: 'warning',
          title: 'Missing payment record',
          text: 'This membership application has no payment record yet.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      if (String(membership?.payment?.channel || 'cash').toLowerCase() !== 'cash') {
        await Swal.fire({
          icon: 'info',
          title: 'Online payments skip frontdesk receiving',
          text: 'This payment was completed online and is already queued for finance review.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      const modal = await Swal.fire({
        title: 'Generate cash receipt',
        html: `
          <div style="display:flex;flex-direction:column;gap:10px;text-align:left;">
            <div style="padding:10px 12px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:10px;font-size:12px;color:#374151;">
              Confirm that the member paid ${this.formatCurrency(membership?.payment?.amount || 0)} in cash at the training center. A receipt number will be generated automatically.
            </div>
            <label style="font-size:12px;color:#4b5563;font-weight:600;">Notes (optional)</label>
            <textarea id="swal-payment-notes" rows="3" style="padding:8px;border:1px solid #d1d5db;border-radius:8px;font-size:12px;"></textarea>
          </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Generate Receipt',
        confirmButtonColor: '#dc2626',
        cancelButtonText: 'Cancel',
        focusConfirm: false,
        preConfirm: () => {
          const notesInput = document.getElementById('swal-payment-notes');
          return {
            notes: notesInput?.value || '',
          };
        },
      });

      if (!modal.isConfirmed) return;

      this.frontdeskPaymentBusy = paymentId;
      try {
        const response = await api.post(`/frontdesk/payments/${paymentId}/receive`, {
          channel: 'cash',
          remittance_notes: modal.value.notes || '',
        });

        await Swal.fire({
          icon: 'success',
          title: 'Receipt generated & member approved',
          text: response.data?.payment?.receipt_number
            ? `Receipt ${response.data.payment.receipt_number} generated. The member's membership has been automatically approved.`
            : (response.data?.message || 'Cash payment received and membership approved.'),
          confirmButtonColor: '#dc2626',
        });

        await this.loadFrontdeskData();
        if (this.activeTab === 'finance' || this.isOwner) {
          await this.loadFinanceData();
        }
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Receive failed',
          text: error.response?.data?.message || 'Unable to receive payment.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.frontdeskPaymentBusy = false;
      }
    },
    async submitFrontdeskPaymentRemit(membership) {
      const paymentId = membership?.payment?.id;
      if (!paymentId) return;

      const modal = await Swal.fire({
        title: 'Remit to Finance',
        html: `
          <div style="display:flex;flex-direction:column;gap:10px;text-align:left;">
            <label style="font-size:12px;color:#4b5563;font-weight:600;">Remittance Reference (optional)</label>
            <input id="swal-remit-reference" type="text" style="padding:8px;border:1px solid #d1d5db;border-radius:8px;font-size:12px;" />
            <label style="font-size:12px;color:#4b5563;font-weight:600;">Notes (optional)</label>
            <textarea id="swal-remit-notes" rows="3" style="padding:8px;border:1px solid #d1d5db;border-radius:8px;font-size:12px;"></textarea>
          </div>
        `,
        showCancelButton: true,
        confirmButtonText: 'Remit',
        confirmButtonColor: '#dc2626',
        cancelButtonText: 'Cancel',
        focusConfirm: false,
        preConfirm: () => ({
          remittance_reference: document.getElementById('swal-remit-reference')?.value || '',
          remittance_notes: document.getElementById('swal-remit-notes')?.value || '',
        }),
      });

      if (!modal.isConfirmed) return;

      this.frontdeskPaymentBusy = paymentId;
      try {
        const response = await api.post(`/frontdesk/payments/${paymentId}/remit`, {
          remittance_reference: modal.value.remittance_reference,
          remittance_notes: modal.value.remittance_notes,
        });

        await Swal.fire({
          icon: 'success',
          title: 'Remitted to finance',
          text: response.data?.message || 'Payment remitted to finance.',
          confirmButtonColor: '#dc2626',
        });

        await this.loadFrontdeskData();
        if (this.activeTab === 'finance' || this.isOwner) {
          await this.loadFinanceData();
        }
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Remittance failed',
          text: error.response?.data?.message || 'Unable to remit payment.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.frontdeskPaymentBusy = false;
      }
    },
    async submitFinancePaymentReceive(payment) {
      if (!payment?.id) return;

      const modal = await Swal.fire({
        title: 'Receive Remittance',
        input: 'textarea',
        inputLabel: 'Finance notes (optional)',
        inputPlaceholder: 'Add any receipt note...',
        showCancelButton: true,
        confirmButtonText: 'Receive',
        confirmButtonColor: '#dc2626',
      });

      if (!modal.isConfirmed) return;

      this.financePaymentBusy = payment.id;
      try {
        const response = await api.post(`/finance/payments/${payment.id}/receive`, {
          finance_notes: modal.value || '',
        });

        await Swal.fire({
          icon: 'success',
          title: 'Remittance received',
          text: response.data?.message || 'Remittance received by finance.',
          confirmButtonColor: '#dc2626',
        });

        await this.loadFinanceData();
        if (this.activeTab === 'frontdesk') {
          await this.loadFrontdeskData();
        }
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Receive failed',
          text: error.response?.data?.message || 'Unable to receive remittance.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.financePaymentBusy = false;
      }
    },
    async submitFinancePaymentReject(payment) {
      if (!payment?.id) return;

      const modal = await Swal.fire({
        title: 'Reject Remittance',
        input: 'textarea',
        inputLabel: 'Rejection reason',
        inputPlaceholder: 'Reason for rejection...',
        inputValidator: (value) => (!value || !String(value).trim() ? 'Rejection reason is required.' : undefined),
        showCancelButton: true,
        confirmButtonText: 'Reject',
        confirmButtonColor: '#dc2626',
      });

      if (!modal.isConfirmed) return;

      this.financePaymentBusy = payment.id;
      try {
        const response = await api.post(`/finance/payments/${payment.id}/reject`, {
          rejection_reason: modal.value,
        });

        await Swal.fire({
          icon: 'success',
          title: 'Remittance rejected',
          text: response.data?.message || 'Remittance rejected.',
          confirmButtonColor: '#dc2626',
        });

        await this.loadFinanceData();
        if (this.activeTab === 'frontdesk') {
          await this.loadFrontdeskData();
        }
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Reject failed',
          text: error.response?.data?.message || 'Unable to reject remittance.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.financePaymentBusy = false;
      }
    },
    async openFinancePaymentDetails(payment) {
      if (!payment?.id) return;

      const canReview = this.canFinanceReceivablesReview && payment.status === 'remitted_to_finance';
      const member = payment.application?.member || {};
      const application = payment.application || {};

      const result = await Swal.fire({
        title: 'Payment Details',
        width: 760,
        html: `
          <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;text-align:left;">
            <div style="padding:12px;border:1px solid #e5e7eb;border-radius:12px;background:#f9fafb;">
              <div style="font-size:10px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:#9ca3af;">Member</div>
              <div style="margin-top:6px;font-size:14px;font-weight:700;color:#111827;">${this.fdGetMemberName(application)}</div>
              <div style="margin-top:4px;font-size:12px;color:#6b7280;">${member.email || '-'}</div>
              <div style="margin-top:4px;font-size:12px;color:#6b7280;">${application.home_address || '-'}</div>
            </div>
            <div style="padding:12px;border:1px solid #e5e7eb;border-radius:12px;background:#f9fafb;">
              <div style="font-size:10px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:#9ca3af;">Membership</div>
              <div style="margin-top:6px;font-size:14px;font-weight:700;color:#111827;">${application.membership_fee?.membership_type || application.membershipFee?.membership_type || '-'}</div>
              <div style="margin-top:4px;font-size:12px;color:#6b7280;">Amount: ${this.formatCurrency(payment.amount || 0)}</div>
              <div style="margin-top:4px;font-size:12px;color:#6b7280;">Status: ${this.financePaymentStatusLabel(payment.status)}</div>
            </div>
            <div style="padding:12px;border:1px solid #e5e7eb;border-radius:12px;background:#fff;">
              <div style="font-size:10px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:#9ca3af;">Channel</div>
              <div style="margin-top:6px;font-size:14px;font-weight:700;color:#111827;">${this.fdFormatPaymentChannel(payment.channel)}</div>
              <div style="margin-top:4px;font-size:12px;color:#6b7280;">Reference: ${this.getPaymentReference(payment)}</div>
              <div style="margin-top:4px;font-size:12px;color:#6b7280;">Date: ${this.formatDateOnly(payment.payment_date || payment.created_at)}</div>
              ${String(payment.channel || '').toLowerCase() === 'cash' ? `
                <div style="margin-top:10px;font-size:10px;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:#9ca3af;">Cash Receipt Details</div>
                <div style="margin-top:6px;font-size:12px;color:#374151;">Receipt No: ${payment.receipt_number || 'Not generated'}</div>
                <div style="margin-top:4px;font-size:12px;color:#374151;">Collected At: ${payment.frontdesk_received_at ? this.formatDateOnly(payment.frontdesk_received_at) : 'Not yet collected'}</div>
                <div style="margin-top:4px;font-size:12px;color:#374151;">Frontdesk Notes: ${payment.remittance_notes || 'None'}</div>
              ` : ''}
            </div>
          </div>
        `,
        showCancelButton: canReview,
        showDenyButton: canReview,
        confirmButtonText: canReview ? 'Accept Payment' : 'Close',
        denyButtonText: 'Reject Payment',
        cancelButtonText: 'Close',
        confirmButtonColor: canReview ? '#059669' : '#dc2626',
        denyButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
      });

      if (result.isConfirmed && canReview) {
        await this.submitFinancePaymentReceive(payment);
      }

      if (result.isDenied && canReview) {
        await this.submitFinancePaymentReject(payment);
      }
    },
    async loadTrainingSessions() {
      this.trainingSessionsLoading = true;
      try {
        const res = await api.get('/trainer-sessions');
        this.trainingSessions = Array.isArray(res.data) ? res.data : (res.data?.data || []);
        this.trainingSessions.forEach((session) => {
          if (!this.classNames[session.id]) {
            this.classNames[session.id] = session.class_name || '';
          }
          if (!this.classLevels[session.id]) {
            this.classLevels[session.id] = session.class_level || '';
          }
        });
      } catch (error) {
        this.trainingSessions = [];
      } finally {
        this.trainingSessionsLoading = false;
      }

      await this.loadTrainerSessionRequests();
    },
    resetClassForm() {
      this.classForm = {
        type: 'class',
        date: '',
        start_time: '',
        end_time: '',
        max_capacity: 1,
        class_name: '',
        class_level: '',
        is_recurring: false,
        recurrence_days: [],
        recurrence_until: '',
      };
    },
    openCreateClassModal() {
      this.resetClassForm();
      this.showCreateClassModal = true;
    },
    closeCreateClassModal() {
      this.showCreateClassModal = false;
    },
    async createClass() {
      if (!this.canManageTrainingSessions) return;
      if (!this.classForm.date || !this.classForm.start_time || !this.classForm.end_time) return;

      if (this.classForm.start_time >= this.classForm.end_time) {
        await Swal.fire({
          icon: 'warning',
          title: 'Invalid time range',
          text: 'End time must be after the start time.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      if (this.classForm.is_recurring && !this.classForm.recurrence_until) {
        await Swal.fire({
          icon: 'warning',
          title: 'Missing repeat-until date',
          text: 'Please set a repeat-until date for recurring classes.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      this.classCreating = true;
      try {
        let recurrenceDays = this.classForm.recurrence_days;
        if (this.classForm.is_recurring && recurrenceDays.length === 0 && this.classForm.date) {
          recurrenceDays = [new Date(`${this.classForm.date}T00:00:00`).getDay()];
        }

        await api.post('/trainer-sessions/self', {
          type: this.classForm.type,
          date: this.classForm.date,
          start_time: this.classForm.start_time,
          end_time: this.classForm.end_time,
          max_capacity: this.classForm.max_capacity,
          class_name: this.classForm.class_name || null,
          class_level: this.classForm.class_level || null,
          is_recurring: this.classForm.is_recurring,
          recurrence_days: this.classForm.is_recurring ? recurrenceDays : null,
          recurrence_until: this.classForm.is_recurring ? this.classForm.recurrence_until : null,
        });

        await this.loadTrainingSessions();
        this.closeCreateClassModal();
        await Swal.fire({
          icon: 'success',
          title: 'Class created',
          text: 'Your class has been added.',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Create failed',
          text: error.response?.data?.message || 'Failed to create class.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.classCreating = false;
      }
    },
    async saveClassDetails(session) {
      if (!this.canManageTrainingSessions || !session?.id) return;

      if (!session.max_capacity || Number(session.max_capacity) < 1) {
        await Swal.fire({
          icon: 'warning',
          title: 'Missing max capacity',
          text: 'Please set max capacity first before saving class details.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      this.savingClass = {
        ...this.savingClass,
        [session.id]: true,
      };

      try {
        await api.put(`/trainer-sessions/${session.id}/details`, {
          class_name: this.classNames[session.id],
          class_level: this.classLevels[session.id],
        });
        await this.loadTrainingSessions();
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Save failed',
          text: error.response?.data?.message || 'Unable to save class details.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.savingClass = {
          ...this.savingClass,
          [session.id]: false,
        };
      }
    },
    async cancelTrainingSession(session) {
      if (!this.canManageTrainingSessions || !session?.id) return;

      const result = await Swal.fire({
        title: 'Cancel this class?',
        input: 'textarea',
        inputLabel: 'Reason for cancellation',
        inputPlaceholder: 'Please provide the reason. Members who booked this class will be notified.',
        inputValidator: (value) => (!value || !String(value).trim() ? 'Cancellation reason is required.' : undefined),
        showCancelButton: true,
        confirmButtonText: 'Cancel Class',
        cancelButtonText: 'Keep Class',
        confirmButtonColor: '#dc2626',
      });

      if (!result.isConfirmed) return;

      this.sessionCancelBusy = {
        ...this.sessionCancelBusy,
        [session.id]: true,
      };

      try {
        await api.post(`/trainer-sessions/${session.id}/cancel`, {
          cancellation_reason: String(result.value || '').trim(),
        });

        await this.loadTrainingSessions();

        await Swal.fire({
          icon: 'success',
          title: 'Class cancelled',
          text: 'Booked members were notified about the cancellation.',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Cancellation failed',
          text: error.response?.data?.error || error.response?.data?.message || 'Unable to cancel class right now.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.sessionCancelBusy = {
          ...this.sessionCancelBusy,
          [session.id]: false,
        };
      }
    },
    getSessionAttendance(session) {
      if (!session?.attendance || !Array.isArray(session.attendance) || session.attendance.length === 0) {
        return null;
      }
      return session.attendance[0];
    },
    getSessionDisplayStatus(session) {
      if (!session) return 'pending';
      if (session.status === 'cancelled') return 'cancelled';

      const attendance = this.getSessionAttendance(session);
      if (attendance?.check_in) return 'present';

      // Session has ended with no check-in recorded
      if (this.isSessionEnded(session)) {
        const hasBookings = Number(session.booked_count || 0) > 0 || (session.active_paid_bookings || []).length > 0;
        return hasBookings ? 'absent' : 'ended';
      }

      const todayKey = this.formatDateKey(new Date());
      const sessionKey = this.formatDateKey(session.start_at || session.session_date || session.date || session.start_date);
      if (sessionKey && sessionKey < todayKey) return 'absent';

      return 'pending';
    },
    isSessionEnded(session) {
      const endAt = session.end_at || session.end_time;
      if (!endAt) return false;
      return new Date(endAt) < new Date();
    },
    isSessionToday(session) {
      const sessionKey = this.formatDateKey(session?.start_at || session?.session_date || session?.date || session?.start_date);
      const todayKey = this.formatDateKey(new Date());
      return Boolean(sessionKey) && sessionKey === todayKey;
    },
    isSessionAbsent(session) {
      return this.getSessionDisplayStatus(session) === 'absent';
    },
    isSessionPending(session) {
      return this.getSessionDisplayStatus(session) === 'pending';
    },
    getSessionMinutes(session) {
      const attendance = this.getSessionAttendance(session);
      if (!attendance) return '-';

      if (attendance.check_in && attendance.check_out) {
        const start = new Date(attendance.check_in);
        const end = new Date(attendance.check_out);
        const diff = Math.max(0, (end - start) / 60000);
        return `${diff.toFixed(0)} mins`;
      }

      if (attendance.minutes_worked !== null && attendance.minutes_worked !== undefined) {
        return `${parseFloat(attendance.minutes_worked).toFixed(0)} mins`;
      }

      return '-';
    },
    toTimeOnly(value) {
      return this.extractTimeHHmm(value);
    },
    getCheckInMinTime(session) {
      const startTime = this.extractTimeHHmm(session?.start_at || session?.start_time);
      if (!startTime) return '';

      const [hourStr, minuteStr] = startTime.split(':');
      const startMinutes = Number(hourStr) * 60 + Number(minuteStr);
      if (!Number.isFinite(startMinutes)) return '';

      // Keep min/max valid for HTML time input. Cross-day handling is enforced server-side.
      const minMinutes = Math.max(0, startMinutes - 5);
      return `${String(Math.floor(minMinutes / 60)).padStart(2, '0')}:${String(minMinutes % 60).padStart(2, '0')}`;
    },
    getCheckInMaxTime(session) {
      return this.extractTimeHHmm(session?.start_at || session?.start_time);
    },
    getEndTime(session) {
      return this.extractTimeHHmm(session?.end_at || session?.end_time);
    },
    async checkInSession(session) {
      if (!this.canManageTrainingSessions || !session?.id) return;
      if (!this.isSessionToday(session)) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Not Available Yet</span>',
          html: '<span style="color: #6b7280;">Session attendance can only be checked in on the same date as the session.</span>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      const checkInTime = this.sessionCheckInAt[session.id] || this.extractTimeHHmm(new Date());
      if (!checkInTime) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Missing Check-in Time</span>',
          html: '<span style="color: #6b7280;">Please select a check-in time first.</span>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      const checkInConfirmation = await Swal.fire({
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        title: '<span style="color: #dc2626;">Confirm Session Check In</span>',
        html: `<span style="color: #6b7280;">Record check in at <strong style="color: #111827;">${checkInTime}</strong>?</span>`,
        showCancelButton: true,
        confirmButtonText: 'Yes, Check In',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
        background: '#ffffff',
        color: '#111827',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        reverseButtons: true,
      });

      if (!checkInConfirmation.isConfirmed) {
        return;
      }

      this.sessionActionLoading = true;
      try {
        await api.post(`/trainer-sessions/${session.id}/check-in`, {
          check_in_at: checkInTime,
        });
        this.sessionCheckInAt = {
          ...this.sessionCheckInAt,
          [session.id]: '',
        };
        await this.loadTrainingSessions();
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Checked In</span>',
          html: '<span style="color: #6b7280;">Session attendance check in has been recorded.</span>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          timer: 1500,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Check-in Failed</span>',
          html: `<span style="color: #6b7280;">${error.response?.data?.message || 'Unable to check in session.'}</span>`,
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.sessionActionLoading = false;
      }
    },
    async checkOutSession(session) {
      if (!this.canManageTrainingSessions || !session?.id) return;
      if (!this.isSessionToday(session)) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Not Available Yet</span>',
          html: '<span style="color: #6b7280;">Session attendance can only be checked out on the same date as the session.</span>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      const checkOutTime = this.sessionCheckOutAt[session.id] || this.extractTimeHHmm(new Date());
      if (!checkOutTime) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Missing Check-out Time</span>',
          html: '<span style="color: #6b7280;">Please select a check-out time first.</span>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      const checkOutConfirmation = await Swal.fire({
        iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        title: '<span style="color: #dc2626;">Confirm Session Check Out</span>',
        html: `<span style="color: #6b7280;">Record check out at <strong style="color: #111827;">${checkOutTime}</strong>?</span>`,
        showCancelButton: true,
        confirmButtonText: 'Yes, Check Out',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#d1d5db',
        background: '#ffffff',
        color: '#111827',
        customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold', cancelButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        reverseButtons: true,
      });

      if (!checkOutConfirmation.isConfirmed) {
        return;
      }

      this.sessionActionLoading = true;
      try {
        await api.post(`/trainer-sessions/${session.id}/check-out`, {
          check_out_at: checkOutTime,
        });
        this.sessionCheckOutAt = {
          ...this.sessionCheckOutAt,
          [session.id]: '',
        };
        await this.loadTrainingSessions();
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Checked Out</span>',
          html: '<span style="color: #6b7280;">Session attendance check out has been recorded.</span>',
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          timer: 1500,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Check-out Failed</span>',
          html: `<span style="color: #6b7280;">${error.response?.data?.message || 'Unable to check out session.'}</span>`,
          background: '#ffffff',
          color: '#111827',
          confirmButtonColor: '#dc2626',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.sessionActionLoading = false;
      }
    },
    isSameDay(a, b) {
      if (!(a instanceof Date) || Number.isNaN(a.getTime()) || !(b instanceof Date) || Number.isNaN(b.getTime())) {
        return false;
      }
      return a.getFullYear() === b.getFullYear()
        && a.getMonth() === b.getMonth()
        && a.getDate() === b.getDate();
    },
    isSameWeek(date, reference) {
      if (!(date instanceof Date) || Number.isNaN(date.getTime())) return false;
      const ref = reference instanceof Date ? new Date(reference) : new Date();
      const day = ref.getDay();
      const diffToMonday = (day === 0 ? -6 : 1) - day;
      const start = new Date(ref);
      start.setDate(ref.getDate() + diffToMonday);
      start.setHours(0, 0, 0, 0);

      const end = new Date(start);
      end.setDate(start.getDate() + 6);
      end.setHours(23, 59, 59, 999);

      return date >= start && date <= end;
    },
    changeTrainingCalendarMonth(offset) {
      const current = this.trainingCalendarMonth;
      const next = new Date(current.getFullYear(), current.getMonth() + offset, 1);
      this.trainingCalendarMonth = next;

      if (this.selectedTrainingCalendarDate) {
        const selected = this.selectedTrainingCalendarDate;
        if (selected.getFullYear() !== next.getFullYear() || selected.getMonth() !== next.getMonth()) {
          this.selectedTrainingCalendarDate = new Date(next.getFullYear(), next.getMonth(), 1);
        }
      }
    },
    selectTrainingCalendarDate(date) {
      if (!date) return;
      this.selectedTrainingCalendarDate = date;
    },
    async refreshOwnerReportsPanel() {
      const reportLoads = [this.loadDashboardReportStats()];
      if (this.hasTrainingSessionsAccess) {
        reportLoads.push(this.loadTrainingSessions());
      }
      await Promise.all(reportLoads);
    },
    async loadTrainerSessionRequests() {
      this.trainerSessionRequestsLoading = true;
      try {
        const res = await api.get('/trainer-sessions/requests');
        this.trainerSessionRequests = Array.isArray(res.data) ? res.data : [];
        this.initializeTrainerSessionRequestForms(this.trainerSessionRequests);
      } catch (error) {
        this.trainerSessionRequests = [];
        this.initializeTrainerSessionRequestForms([]);
      } finally {
        this.trainerSessionRequestsLoading = false;
      }
    },
    initializeTrainerSessionRequestForms(items) {
      const expanded = {};
      const forms = {};
      const memberOptions = {};
      const memberLoading = {};
      const memberSearch = {};

      items.forEach((item) => {
        const itemId = Number(item?.id);
        if (!Number.isFinite(itemId) || itemId <= 0) return;

        expanded[itemId] = Boolean(this.trainerRequestDetailsExpanded?.[itemId]);
        forms[itemId] = this.defaultTrainerSessionRequestApprovalForm(item);
        memberOptions[itemId] = Array.isArray(this.trainerSessionRequestMemberOptions?.[itemId])
          ? this.trainerSessionRequestMemberOptions[itemId]
          : [];
        memberLoading[itemId] = Boolean(this.trainerSessionRequestMemberOptionsLoading?.[itemId]);
        memberSearch[itemId] = String(this.trainerSessionRequestMemberSearch?.[itemId] || '');
      });

      this.trainerRequestDetailsExpanded = expanded;
      this.trainerSessionRequestApprovalForms = forms;
      this.trainerSessionRequestMemberOptions = memberOptions;
      this.trainerSessionRequestMemberOptionsLoading = memberLoading;
      this.trainerSessionRequestMemberSearch = memberSearch;
    },
    defaultTrainerSessionRequestApprovalForm(item) {
      return {
        partnerMemberId: item?.sparring_partner_member_id ? Number(item.sparring_partner_member_id) : null,
      };
    },
    requiresTrainerRequestPartner(item) {
      return String(item?.request_type || '').toLowerCase() === 'sparring'
        && String(item?.sparring_with || '').toLowerCase() === 'member';
    },
    async toggleTrainerRequestDetails(item) {
      const itemId = Number(item?.id);
      if (!Number.isFinite(itemId) || itemId <= 0) return;

      const nextOpen = !this.trainerRequestDetailsExpanded[itemId];
      this.trainerRequestDetailsExpanded = {
        ...this.trainerRequestDetailsExpanded,
        [itemId]: nextOpen,
      };

      if (!nextOpen) return;
      if (!this.requiresTrainerRequestPartner(item)) return;

      await this.loadTrainerRequestMemberOptions(itemId);
    },
    async loadTrainerRequestMemberOptions(itemId) {
      const requestId = Number(itemId);
      if (!Number.isFinite(requestId) || requestId <= 0) return;

      if (Array.isArray(this.trainerSessionRequestMemberOptions?.[requestId])
        && this.trainerSessionRequestMemberOptions[requestId].length > 0) {
        return;
      }

      this.trainerSessionRequestMemberOptionsLoading = {
        ...this.trainerSessionRequestMemberOptionsLoading,
        [requestId]: true,
      };

      try {
        const membersRes = await api.get(`/trainer-sessions/requests/${requestId}/member-options`);
        const memberOptions = Array.isArray(membersRes.data) ? membersRes.data : [];
        this.trainerSessionRequestMemberOptions = {
          ...this.trainerSessionRequestMemberOptions,
          [requestId]: memberOptions,
        };
      } catch (error) {
        this.trainerSessionRequestMemberOptions = {
          ...this.trainerSessionRequestMemberOptions,
          [requestId]: [],
        };
      } finally {
        this.trainerSessionRequestMemberOptionsLoading = {
          ...this.trainerSessionRequestMemberOptionsLoading,
          [requestId]: false,
        };
      }
    },
    filteredTrainerRequestMemberOptions(itemId) {
      const requestId = Number(itemId);
      const options = Array.isArray(this.trainerSessionRequestMemberOptions?.[requestId])
        ? this.trainerSessionRequestMemberOptions[requestId]
        : [];
      const query = String(this.trainerSessionRequestMemberSearch?.[requestId] || '').trim().toLowerCase();

      if (!query) return options;

      return options.filter((member) => {
        const name = String(member?.name || '').toLowerCase();
        const email = String(member?.email || '').toLowerCase();
        return name.includes(query) || email.includes(query);
      });
    },
    async approveTrainerSessionRequest(item) {
      if (!this.canManageTrainingSessionRequests) return;
      if (!item?.id) return;

      const requestId = Number(item.id);
      const form = this.trainerSessionRequestApprovalForms?.[requestId];
      if (!form) return;

      const requiresPartnerSelection = this.requiresTrainerRequestPartner(item);
      if (requiresPartnerSelection) {
        if (!Array.isArray(this.trainerSessionRequestMemberOptions?.[requestId])
          || this.trainerSessionRequestMemberOptions[requestId].length === 0) {
          await this.loadTrainerRequestMemberOptions(requestId);
        }

        const allMemberOptions = Array.isArray(this.trainerSessionRequestMemberOptions?.[requestId])
          ? this.trainerSessionRequestMemberOptions[requestId]
          : [];

        if (!Number.isFinite(Number(form.partnerMemberId)) || Number(form.partnerMemberId) <= 0) {
          await Swal.fire({
            icon: 'warning',
            title: 'Select sparring member',
            text: 'Please choose a sparring member before approving this request.',
            confirmButtonColor: '#dc2626',
          });
          return;
        }

        if (allMemberOptions.length === 0) {
          await Swal.fire({
            icon: 'warning',
            title: 'No available sparring members',
            text: 'No active members are available to assign for this sparring request.',
            confirmButtonColor: '#dc2626',
          });
          return;
        }

        const hasSelectedMember = allMemberOptions.some((member) => Number(member?.id) === Number(form.partnerMemberId));
        if (!hasSelectedMember) {
          await Swal.fire({
            icon: 'warning',
            title: 'Invalid member selection',
            text: 'Please choose a valid sparring member from the list.',
            confirmButtonColor: '#dc2626',
          });
          return;
        }
      }

      this.trainerSessionRequestBusy = item.id;
      try {
        await api.post(`/trainer-sessions/requests/${item.id}/approve`, {
          decision_note: null,
          sparring_partner_member_id: requiresPartnerSelection ? Number(form.partnerMemberId) : null,
        });
        await this.loadTrainerSessionRequests();
        await this.loadTrainingSessions();
        await Swal.fire({
          icon: 'success',
          title: 'Request approved',
          text: 'Trainer session request approved successfully.',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Approve failed',
          text: error.response?.data?.message || 'Unable to approve this request.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.trainerSessionRequestBusy = null;
      }
    },
    normalizeRequestTime(value) {
      const raw = String(value || '').trim();
      if (!raw) return '';

      const match = raw.match(/^(\d{1,2}):(\d{2})(?::\d{2})?/);
      if (!match) return '';

      const hours = Number(match[1]);
      const minutes = Number(match[2]);

      if (!Number.isInteger(hours) || !Number.isInteger(minutes) || hours < 0 || hours > 23 || minutes < 0 || minutes > 59) {
        return '';
      }

      return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
    },
    extractDateValue(value) {
      const raw = String(value || '').trim();
      if (!raw) return '';

      const dateMatch = raw.match(/^(\d{4})-(\d{2})-(\d{2})/);
      if (dateMatch) {
        return `${dateMatch[1]}-${dateMatch[2]}-${dateMatch[3]}`;
      }

      const parsed = new Date(raw);
      if (Number.isNaN(parsed.getTime())) return '';

      const year = parsed.getFullYear();
      const month = String(parsed.getMonth() + 1).padStart(2, '0');
      const day = String(parsed.getDate()).padStart(2, '0');
      return `${year}-${month}-${day}`;
    },
    async rejectTrainerSessionRequest(item) {
      if (!this.canManageTrainingSessionRequests) return;
      if (!item?.id) return;

      const confirm = await Swal.fire({
        title: 'Reject Request',
        input: 'textarea',
        inputLabel: 'Reason',
        inputPlaceholder: 'Please provide reason for rejection.',
        inputValidator: (value) => (!value || !String(value).trim() ? 'Reason is required.' : undefined),
        showCancelButton: true,
        confirmButtonText: 'Reject',
        confirmButtonColor: '#dc2626',
      });

      if (!confirm.isConfirmed) return;

      this.trainerSessionRequestBusy = item.id;
      try {
        await api.post(`/trainer-sessions/requests/${item.id}/reject`, {
          decision_note: confirm.value,
        });
        await this.loadTrainerSessionRequests();
        await Swal.fire({
          icon: 'success',
          title: 'Request rejected',
          text: 'Trainer session request rejected successfully.',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Reject failed',
          text: error.response?.data?.message || 'Unable to reject this request.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.trainerSessionRequestBusy = null;
      }
    },
    isValidEmailFormat(email) {
      const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
      return emailRegex.test(email);
    },
    getEmailDomain(email) {
      const parts = String(email || '').split('@');
      return parts.length === 2 ? parts[1].toLowerCase() : null;
    },
    isValidProvider(domain) {
      return this.validEmailProviders.includes(String(domain || '').toLowerCase());
    },
    levenshteinDistance(str1, str2) {
      const m = str1.length;
      const n = str2.length;
      const dp = Array(m + 1).fill(null).map(() => Array(n + 1).fill(0));

      for (let i = 0; i <= m; i += 1) dp[i][0] = i;
      for (let j = 0; j <= n; j += 1) dp[0][j] = j;

      for (let i = 1; i <= m; i += 1) {
        for (let j = 1; j <= n; j += 1) {
          if (str1[i - 1] === str2[j - 1]) {
            dp[i][j] = dp[i - 1][j - 1];
          } else {
            dp[i][j] = Math.min(dp[i - 1][j - 1] + 1, dp[i - 1][j] + 1, dp[i][j - 1] + 1);
          }
        }
      }

      return dp[m][n];
    },
    checkForMisspelling(domain) {
      const lowerDomain = String(domain || '').toLowerCase();
      if (this.emailMisspellings[lowerDomain]) {
        return this.emailMisspellings[lowerDomain];
      }

      for (const [misspelled, correct] of Object.entries(this.emailMisspellings)) {
        if (lowerDomain.endsWith(misspelled)) {
          const baseDomain = lowerDomain.slice(0, -misspelled.length);
          return baseDomain + correct;
        }
      }

      const commonProviders = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'icloud.com'];
      for (const provider of commonProviders) {
        if (this.levenshteinDistance(lowerDomain, provider) <= 2) {
          return provider;
        }
      }

      return null;
    },
    validateStaffEmail(email) {
      this.staffEmailError = '';
      this.staffEmailSuggestion = '';
      this.staffEmailAvailable = false;

      if (!email) return { valid: false, error: '' };
      if (!this.isValidEmailFormat(email)) {
        return { valid: false, error: 'Please enter a valid email format (name@domain.com)' };
      }

      const domain = this.getEmailDomain(email);
      if (!domain) {
        return { valid: false, error: 'Invalid email domain' };
      }

      const correction = this.checkForMisspelling(domain);
      if (correction && correction !== domain) {
        const username = String(email).split('@')[0];
        return {
          valid: false,
          error: `${domain} appears to be misspelled`,
          suggestion: `${username}@${correction}`,
        };
      }

      if (!this.isValidProvider(domain)) {
        const tld = String(domain).split('.').pop();
        const validTLDs = ['com', 'net', 'org', 'edu', 'gov', 'co', 'io', 'ph', 'uk', 'au', 'ca', 'de', 'fr', 'jp', 'in'];
        if (!validTLDs.includes(String(tld || '').toLowerCase())) {
          return {
            valid: false,
            error: `${domain} is not a recognized email provider. Please use a valid email address.`,
          };
        }
      }

      return { valid: true };
    },
    applyStaffEmailSuggestion() {
      if (!this.staffEmailSuggestion) return;
      this.staffCreateForm.email = this.staffEmailSuggestion;
      this.staffEmailSuggestion = '';
      this.checkStaffEmailDebounced();
    },
    checkStaffEmailDebounced() {
      this.staffEmailError = '';
      this.staffEmailSuggestion = '';
      this.staffEmailAvailable = false;
      clearTimeout(this.staffEmailDebounceTimer);

      if (!this.staffCreateForm.email) return;

      const validation = this.validateStaffEmail(this.staffCreateForm.email);
      if (!validation.valid) {
        this.staffEmailError = validation.error;
        if (validation.suggestion) {
          this.staffEmailSuggestion = validation.suggestion;
        }
        return;
      }

      this.staffEmailDebounceTimer = setTimeout(() => {
        this.checkStaffEmailAvailability();
      }, 500);
    },
    async checkStaffEmailAvailability() {
      if (!this.staffCreateForm.email) return;
      const validation = this.validateStaffEmail(this.staffCreateForm.email);
      if (!validation.valid) return;

      this.checkingStaffEmail = true;
      try {
        const response = await api.post('/check-email', { email: this.staffCreateForm.email });
        if (response.data?.available) {
          this.staffEmailAvailable = true;
          this.staffEmailError = '';
        } else {
          this.staffEmailAvailable = false;
          this.staffEmailError = 'This email is already registered';
        }
      } catch (error) {
        this.staffEmailAvailable = false;
      } finally {
        this.checkingStaffEmail = false;
      }
    },
    formatStaffContactNumber() {
      let value = String(this.staffCreateForm.phone || '');

      if (!value.startsWith('+63')) {
        if (value.startsWith('+6')) {
          value = '+63';
        } else if (value.startsWith('+')) {
          value = '+63';
        } else if (value.startsWith('63')) {
          value = '+63' + value.substring(2);
        } else if (value.startsWith('0')) {
          value = '+63' + value.substring(1);
        } else if (!value.startsWith('+')) {
          value = '+63' + value.replace(/^\+?63?/, '');
        }
      }

      const prefix = '+63';
      const rest = value.substring(3).replace(/\D/g, '');
      value = prefix + rest.substring(0, 10);

      this.staffCreateForm.phone = value;
      this.validateStaffContactNumber();
    },
    handleStaffContactPaste(event) {
      event.preventDefault();
      let pastedText = (event.clipboardData || window.clipboardData).getData('text').trim();

      if (pastedText.startsWith('+63')) {
        this.staffCreateForm.phone = pastedText.substring(0, 13);
      } else if (pastedText.startsWith('63')) {
        this.staffCreateForm.phone = `+${pastedText.substring(0, 12)}`;
      } else if (pastedText.startsWith('0')) {
        this.staffCreateForm.phone = `+63${pastedText.substring(1, 11)}`;
      } else if (pastedText.startsWith('9')) {
        this.staffCreateForm.phone = `+63${pastedText.substring(0, 10)}`;
      } else {
        const digits = pastedText.replace(/\D/g, '');
        if (digits.startsWith('63')) {
          this.staffCreateForm.phone = `+${digits.substring(0, 12)}`;
        } else if (digits.startsWith('0')) {
          this.staffCreateForm.phone = `+63${digits.substring(1, 11)}`;
        } else {
          this.staffCreateForm.phone = `+63${digits.substring(0, 10)}`;
        }
      }

      this.validateStaffContactNumber();
    },
    validateStaffContactNumber() {
      const phone = String(this.staffCreateForm.phone || '');
      this.staffContactValid = false;

      if (!phone || phone === '+63') return;
      if (!phone.startsWith('+63')) return;
      if (phone.length !== 13) return;

      const mobileNumber = phone.substring(3);
      if (!mobileNumber.startsWith('9')) return;
      if (!/^\d{10}$/.test(mobileNumber)) return;

      this.staffContactValid = true;
    },
    async loadStaffPermissionCards() {
      this.loadingSavedRoleProfiles = true;
      try {
        const response = await api.get('/users/department-permission-matrix');
        this.savedRoleProfiles = Array.isArray(response.data?.departments) ? response.data.departments : [];

        const nextPermissions = {};
        this.savedRoleProfiles.forEach((module) => {
          const actionState = {};
          (module.permissions || []).forEach((perm) => {
            actionState[perm.key] = Boolean(this.staffCreateForm.permissions?.[module.key]?.[perm.key]);
          });
          nextPermissions[module.key] = actionState;
        });
        this.staffCreateForm.permissions = nextPermissions;
      } catch (error) {
        this.savedRoleProfiles = [];
        this.staffCreateForm.permissions = {};
        if (error?.response?.status === 403) {
          await Swal.fire({
            icon: 'error',
            title: 'Access denied',
            text: 'This account does not currently have permission to load staff account modules.',
            confirmButtonColor: '#dc2626',
          });
        }
      } finally {
        this.loadingSavedRoleProfiles = false;
      }
    },
    isStaffPermissionChecked(moduleKey, permissionKey) {
      return Boolean(this.staffCreateForm.permissions?.[moduleKey]?.[permissionKey]);
    },
    toggleStaffPermission(moduleKey, permissionKey, checked) {
      const current = { ...(this.staffCreateForm.permissions?.[moduleKey] || {}) };
      current[permissionKey] = Boolean(checked);

      if (permissionKey === 'manage' && checked) {
        current.view = true;
      }

      if (permissionKey === 'approve_reject' && checked) {
        current.view = true;
        current.manage = true;
      }

      if (permissionKey === 'view' && !checked) {
        current.manage = false;
        current.approve_reject = false;
      }

      if (permissionKey === 'manage' && !checked) {
        current.approve_reject = false;
      }

      this.staffCreateForm.permissions = {
        ...this.staffCreateForm.permissions,
        [moduleKey]: current,
      };
    },
    getSelectedStaffPermissionIds() {
      const ids = [];
      const moduleMap = Object.fromEntries((this.savedRoleProfiles || []).map((module) => [module.key, module]));

      Object.entries(this.staffCreateForm.permissions || {}).forEach(([moduleKey, actions]) => {
        const module = moduleMap[moduleKey];
        if (!module) return;

        const permMap = Object.fromEntries((module.permissions || []).map((perm) => [perm.key, perm]));
        Object.entries(actions || {}).forEach(([actionKey, enabled]) => {
          if (!enabled) return;
          const perm = permMap[actionKey];
          if (perm?.id) ids.push(perm.id);
        });
      });

      return Array.from(new Set(ids));
    },
    async createStaffAccount() {
      if (!this.staffCreateForm.first_name || !this.staffCreateForm.last_name || !this.staffCreateForm.email || !this.staffCreateForm.sex || !this.staffCreateForm.role_name) {
        await Swal.fire({
          icon: 'warning',
          title: 'Missing required fields',
          text: 'Please complete first name, last name, email, gender, and role name.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      const emailValidation = this.validateStaffEmail(this.staffCreateForm.email);
      if (!emailValidation.valid) {
        await Swal.fire({
          icon: 'warning',
          title: 'Invalid email',
          text: emailValidation.error || 'Please enter a valid email address.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      await this.checkStaffEmailAvailability();
      if (this.staffEmailError) {
        await Swal.fire({
          icon: 'warning',
          title: 'Invalid email',
          text: this.staffEmailError,
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      this.validateStaffContactNumber();
      if (this.staffCreateForm.phone && this.staffCreateForm.phone !== '+63' && !this.staffContactValid) {
        await Swal.fire({
          icon: 'warning',
          title: 'Invalid contact number',
          text: 'Please enter a valid PH mobile number (+639XXXXXXXXX).',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      const salaryValue = Number(this.staffCreateForm.salary);
      if (this.staffCreateForm.salary === '' || this.staffCreateForm.salary === null || !Number.isFinite(salaryValue) || salaryValue < 0) {
        await Swal.fire({
          icon: 'warning',
          title: 'Salary required',
          text: 'Please enter a valid monthly salary amount before creating this account.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      const typedRole = String(this.staffCreateForm.role_name || '')
        .trim()
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '_')
        .replace(/^_+|_+$/g, '');

      const reservedRoles = new Set(['admin', 'owner', 'member', 'member_applicant', 'platform_admin', 'super_admin']);
      if (!/^[a-z0-9_]{2,50}$/.test(typedRole) || reservedRoles.has(typedRole)) {
        await Swal.fire({
          icon: 'warning',
          title: 'Invalid role name',
          text: 'Use 2-50 lowercase letters, numbers, or underscore. Reserved roles are not allowed.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      const selectedPermissionIds = this.getSelectedStaffPermissionIds();
      if (selectedPermissionIds.length === 0) {
        await Swal.fire({
          icon: 'warning',
          title: 'No permissions selected',
          text: 'Select at least one permission to create this staff account.',
          confirmButtonColor: '#dc2626',
        });
        return;
      }

      const confirm = await Swal.fire({
        icon: 'question',
        title: 'Create staff account?',
        text: 'An account will be created and permission modules will be assigned immediately.',
        showCancelButton: true,
        confirmButtonText: 'Create Account',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
      });

      if (!confirm.isConfirmed) return;

      this.creatingStaffFromRole = true;
      try {
        const response = await api.post('/staff/create-with-roles', {
          first_name: this.staffCreateForm.first_name,
          last_name: this.staffCreateForm.last_name,
          email: this.staffCreateForm.email,
          sex: this.staffCreateForm.sex,
          phone: this.staffContactValid ? this.staffCreateForm.phone : null,
          salary: salaryValue,
          hire_date: this.staffCreateForm.hire_date || null,
          status: 'active',
          roles: [typedRole],
          permissions: selectedPermissionIds,
        });

        await Swal.fire({
          icon: 'success',
          title: 'Account created',
          text: response.data?.message || 'Staff account created successfully.',
          confirmButtonColor: '#dc2626',
        });

        this.staffCreateForm = {
          first_name: '',
          last_name: '',
          email: '',
          sex: '',
          phone: '+63',
          role_name: '',
          salary: '',
          hire_date: new Date().toISOString().split('T')[0],
          permissions: this.staffCreateForm.permissions,
        };
        this.staffEmailError = '';
        this.staffEmailSuggestion = '';
        this.staffEmailAvailable = false;
        this.staffContactValid = false;
      } catch (error) {
        const errorMessage = error.response?.data?.message
          || (error.response?.data?.errors
            ? Object.values(error.response.data.errors)?.[0]?.[0]
            : 'Failed to create account.');

        await Swal.fire({
          icon: 'error',
          title: 'Account creation failed',
          text: errorMessage,
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.creatingStaffFromRole = false;
      }
    },
    async releasePayroll(id) {
      const confirm = await Swal.fire({
        icon: 'question',
        title: 'Release payroll?',
        text: 'This marks payroll as released to the employee.',
        showCancelButton: true,
        confirmButtonText: 'Release',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
      });

      if (!confirm.isConfirmed) return;

      try {
        await api.post('/hr/payroll/release', { payroll_id: id });
        await this.loadPayrollRecords();
        await Swal.fire({
          icon: 'success',
          title: 'Payroll released',
          text: 'Payroll has been released successfully.',
          confirmButtonColor: '#dc2626',
        });
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Release failed',
          text: error.response?.data?.message || 'Unable to release payroll.',
          confirmButtonColor: '#dc2626',
        });
      }
    },
    async submitFinancePayrollReview(row, decision) {
      if (!row?.employee_id || !row?.pay_period) return;

      const confirm = await Swal.fire({
        icon: 'question',
        title: decision === 'approve' ? 'Approve payroll?' : 'Reject payroll?',
        text: decision === 'approve'
          ? 'This will forward payroll to owner review.'
          : 'This will mark payroll as rejected for correction.',
        showCancelButton: true,
        confirmButtonText: decision === 'approve' ? 'Approve' : 'Reject',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
      });

      if (!confirm.isConfirmed) return;

      this.financeApprovalBusy = row.id || `${row.employee_id}-${row.pay_period}-${decision}`;
      try {
        const response = await api.post('/hr/payroll/finance-review', {
          employee_id: row.employee_id,
          pay_period: row.pay_period,
          decision,
        });

        await Swal.fire({
          icon: 'success',
          title: decision === 'approve' ? 'Forwarded to owner' : 'Payroll rejected',
          text: response.data?.message || 'Payroll review updated.',
          confirmButtonColor: '#dc2626',
        });

        await this.loadFinanceData();
        if (this.activeTab === 'payroll' && !this.canManagePayroll) {
          await this.loadPayrollRecords();
        }
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Review failed',
          text: error.response?.data?.message || 'Unable to review payroll.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.financeApprovalBusy = null;
      }
    },
    async submitOwnerPayrollReview(row, decision) {
      if (!row?.employee_id || !row?.pay_period) return;

      const confirm = await Swal.fire({
        icon: 'question',
        title: decision === 'approve' ? 'Release payroll now?' : 'Reject payroll?',
        text: decision === 'approve'
          ? 'This will finalize and release payroll.'
          : 'This will reject payroll back to finance/HR.',
        showCancelButton: true,
        confirmButtonText: decision === 'approve' ? 'Release' : 'Reject',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc2626',
      });

      if (!confirm.isConfirmed) return;

      this.financeApprovalBusy = row.id || `${row.employee_id}-${row.pay_period}-${decision}`;
      try {
        const response = await api.post('/hr/payroll/owner-review', {
          employee_id: row.employee_id,
          pay_period: row.pay_period,
          decision,
        });

        await Swal.fire({
          icon: 'success',
          title: decision === 'approve' ? 'Payroll released' : 'Payroll rejected',
          text: response.data?.message || 'Owner review updated.',
          confirmButtonColor: '#dc2626',
        });

        await this.loadFinanceData();
      } catch (error) {
        await Swal.fire({
          icon: 'error',
          title: 'Owner review failed',
          text: error.response?.data?.message || 'Unable to complete owner review.',
          confirmButtonColor: '#dc2626',
        });
      } finally {
        this.financeApprovalBusy = null;
      }
    },
    applyInitialTabFromQuery() {
      const requestedTabRaw = String(this.$route?.query?.tab || '').trim();
      if (!requestedTabRaw) return;
      const requestedTab = requestedTabRaw === 'leave'
        ? 'leaves'
        : requestedTabRaw === 'training-sessions'
          ? 'training-management'
          : requestedTabRaw;
      const allowedTabs = new Set(this.navTabs.map((tab) => tab.key));
      const employeeChildTabs = new Set(['people', 'staff-accounts', 'leave-requests', 'payroll']);
      const financeChildTabs = new Set(['financial-accounting', 'receivables-management', 'payables-disbursements', 'payroll-authorization']);
      const frontdeskChildTabs = new Set(['memberships-desk', 'announcements-desk']);
      const isStaffChildTab = employeeChildTabs.has(requestedTab);
      const isFinanceChildTab = financeChildTabs.has(requestedTab);
      const isFrontdeskChildTab = frontdeskChildTabs.has(requestedTab);
      if (!allowedTabs.has(requestedTab) && !isStaffChildTab && !isFinanceChildTab && !isFrontdeskChildTab) return;

      if (requestedTab === 'people' && !this.hasStaffPeopleAccess) return;
      if (requestedTab === 'staff-accounts' && !this.hasStaffAccountsAccess) return;
      if (requestedTab === 'leave-requests' && !this.hasLeaveManagementAccess) return;
      if (requestedTab === 'leaves' && !this.hasSelfServiceAccess) return;
      if (requestedTab === 'payroll' && !this.hasPayrollAccess) return;
      if (requestedTab === 'my-payslips' && !this.hasMyPayslipsAccess) return;
      if (requestedTab === 'training-management' && !this.hasTrainingSessionsAccess) return;
      if (requestedTab === 'financial-accounting' && !this.hasFinanceAccountingAccess && !this.isOwner) return;
      if (requestedTab === 'receivables-management' && !this.hasFinanceReceivablesAccess && !this.isOwner) return;
      if (requestedTab === 'payables-disbursements' && !this.hasFinancePayablesAccess && !this.isOwner) return;
      if (requestedTab === 'payroll-authorization' && !this.hasFinancePayrollAuthorizationAccess && !this.isOwner) return;
      if (requestedTab === 'memberships-desk' && !this.hasFrontdeskMembershipsAccess && !this.isOwner) return;
      if (requestedTab === 'announcements-desk' && !this.hasFrontdeskAnnouncementsAccess && !this.isOwner) return;
      if (isStaffChildTab) {
        this.employeeManagementSidebarExpanded = true;
      }
      if (isFinanceChildTab) {
        this.financeSidebarExpanded = true;
        this.financeSubtab = requestedTab;
        this.setActiveTab('finance');
        return;
      }
      if (isFrontdeskChildTab) {
        this.frontdeskSidebarExpanded = true;
        this.frontdeskSubtab = requestedTab;
        this.setActiveTab('frontdesk');
        return;
      }
      if (requestedTab === 'leave-requests') {
        this.openEmployeeManagementSubtab('leave-requests');
        return;
      }
      this.setActiveTab(requestedTab);
    },
    syncLocationForm() {
      const center = this.resolvedTrainingCenter;
      this.currentLocation.lat = center?.lat != null ? Number(center.lat) : null;
      this.currentLocation.lng = center?.lng != null ? Number(center.lng) : null;
    },
    async loadLeaflet() {
      if (this.leafletPromise) return this.leafletPromise;

      this.leafletPromise = new Promise((resolve, reject) => {
        if (window.L) {
          delete window.L.Icon.Default.prototype._getIconUrl;
          window.L.Icon.Default.mergeOptions({
            iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
            iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
          });
          resolve(window.L);
          return;
        }

        const cssId = 'leaflet-css';
        let cssLoaded = false;

        if (!document.getElementById(cssId)) {
          const link = document.createElement('link');
          link.id = cssId;
          link.rel = 'stylesheet';
          link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
          link.onload = () => { cssLoaded = true; };
          document.head.appendChild(link);
        } else {
          cssLoaded = true;
        }

        const loadScript = () => {
          const script = document.createElement('script');
          script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
          script.async = true;
          script.onload = () => {
            const L = window.L;
            delete L.Icon.Default.prototype._getIconUrl;
            L.Icon.Default.mergeOptions({
              iconRetinaUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon-2x.png',
              iconUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-icon.png',
              shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
            });
            resolve(L);
          };
          script.onerror = () => reject(new Error('Failed to load map library'));
          document.body.appendChild(script);
        };

        if (cssLoaded) {
          loadScript();
        } else {
          setTimeout(loadScript, 100);
        }
      });

      return this.leafletPromise;
    },
    async initLocationMap() {
      try {
        await this.loadLeaflet();
      } catch (error) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Map Error</span>',
          html: '<span style="color: #6b7280;">Failed to load map library. Please refresh the page.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      const L = window.L;
      const trainingCenterIcon = createBuildingMapIcon(L);
      const canEditLocation = this.canEditLocation;

      if (this.locationMap) {
        this.locationMap.remove();
        this.locationMap = null;
        this.locationMarker = null;
        this.locationBoundary = null;
      }

      const mapElement = document.getElementById('dynamic-location-map');
      if (!mapElement) return;

      const trainingCenter = this.resolvedTrainingCenter;
      if (!trainingCenter) return;

      const barangay = trainingCenter.barangay || '';
      const city = trainingCenter.city || '';

      if (!barangay || !city) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">Incomplete Address</span>',
          html: '<span style="color: #6b7280;">Please ensure your training center has a registered barangay and city.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      Swal.fire({
        title: '<span style="color: #3b82f6;">Loading Map...</span>',
        html: '<span style="color: #6b7280;">Geocoding your registered area</span>',
        background: '#ffffff',
        color: '#111827',
        customClass: { popup: 'rounded-2xl' },
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        },
      });

      try {
        this.barangayCenter = await this.geocodeAddress(`${barangay}, ${city}, Philippines`);
        if (!this.barangayCenter) {
          Swal.fire({
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
            title: '<span style="color: #dc2626;">Geocoding Failed</span>',
            text: `Unable to find coordinates for ${barangay}, ${city}. Please ensure your registered address is correct.`,
            confirmButtonColor: '#dc2626',
            background: '#ffffff',
            color: '#111827',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
          });
          return;
        }
        Swal.close();
      } catch (error) {
        Swal.close();
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Error</span>',
          html: '<span style="color: #6b7280;">Failed to geocode your registered area. Please try again.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      let initialLat = this.barangayCenter.lat;
      let initialLng = this.barangayCenter.lng;

      if (trainingCenter?.lat && trainingCenter?.lng) {
        const dbLat = parseFloat(trainingCenter.lat);
        const dbLng = parseFloat(trainingCenter.lng);
        const distance = this.calculateDistance(
          this.barangayCenter.lat,
          this.barangayCenter.lng,
          dbLat,
          dbLng
        );

        if (distance <= this.allowedRadius) {
          this.currentLocation.lat = dbLat;
          this.currentLocation.lng = dbLng;
          initialLat = dbLat;
          initialLng = dbLng;
        }
      }

      this.locationMap = L.map('dynamic-location-map').setView([initialLat, initialLng], 15);

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
      }).addTo(this.locationMap);

      this.locationBoundary = L.circle([this.barangayCenter.lat, this.barangayCenter.lng], {
        color: '#3b82f6',
        fillColor: '#3b82f6',
        fillOpacity: 0.1,
        radius: this.allowedRadius,
        weight: 2,
      }).addTo(this.locationMap);

      L.marker([this.barangayCenter.lat, this.barangayCenter.lng], {
        icon: L.divIcon({
          className: 'barangay-center-marker',
          html: '<div style="background: #3b82f6; color: white; padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; white-space: nowrap;">Location: ' + barangay + '</div>',
          iconSize: [120, 30],
          iconAnchor: [60, 15],
        }),
      }).addTo(this.locationMap);

      if (this.currentLocation.lat && this.currentLocation.lng) {
        this.locationMarker = L.marker([this.currentLocation.lat, this.currentLocation.lng], {
          draggable: canEditLocation,
          icon: trainingCenterIcon,
        }).addTo(this.locationMap);

        if (canEditLocation) {
          this.locationMarker.on('dragend', (e) => {
            const latLng = e.target.getLatLng();
            const distance = this.calculateDistance(
              this.barangayCenter.lat,
              this.barangayCenter.lng,
              latLng.lat,
              latLng.lng
            );

            if (distance > this.allowedRadius) {
              Swal.fire({
                iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
                title: '<span style="color: #d97706;">Outside Allowed Area</span>',
                text: `You can only pin your location within ${barangay}. The marker has been moved back.`,
                confirmButtonColor: '#dc2626',
                background: '#ffffff',
                color: '#111827',
                customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
              });
              this.locationMarker.setLatLng([this.currentLocation.lat, this.currentLocation.lng]);
            } else {
              this.currentLocation.lat = latLng.lat;
              this.currentLocation.lng = latLng.lng;
            }
          });
        }
      }

      if (!canEditLocation) return;

      this.locationMap.on('click', (e) => {
        const distance = this.calculateDistance(
          this.barangayCenter.lat,
          this.barangayCenter.lng,
          e.latlng.lat,
          e.latlng.lng
        );

        if (distance > this.allowedRadius) {
          Swal.fire({
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
            title: '<span style="color: #d97706;">Outside Allowed Area</span>',
            text: `You can only pin your location within your registered barangay: ${barangay}. Please click within the blue highlighted area.`,
            confirmButtonColor: '#dc2626',
            background: '#ffffff',
            color: '#111827',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
          });
          return;
        }

        this.currentLocation.lat = e.latlng.lat;
        this.currentLocation.lng = e.latlng.lng;

        if (this.locationMarker) {
          this.locationMap.removeLayer(this.locationMarker);
        }

        this.locationMarker = L.marker([e.latlng.lat, e.latlng.lng], {
          draggable: true,
          icon: trainingCenterIcon,
        }).addTo(this.locationMap);

        this.locationMarker.on('dragend', (dragEvent) => {
          const latLng = dragEvent.target.getLatLng();
          const dragDistance = this.calculateDistance(
            this.barangayCenter.lat,
            this.barangayCenter.lng,
            latLng.lat,
            latLng.lng
          );

          if (dragDistance > this.allowedRadius) {
            Swal.fire({
              iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
              title: '<span style="color: #d97706;">Outside Allowed Area</span>',
              text: `You can only pin your location within ${barangay}. The marker has been moved back.`,
              confirmButtonColor: '#dc2626',
              background: '#ffffff',
              color: '#111827',
              customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
            });
            this.locationMarker.setLatLng([this.currentLocation.lat, this.currentLocation.lng]);
          } else {
            this.currentLocation.lat = latLng.lat;
            this.currentLocation.lng = latLng.lng;
          }
        });
      });
    },
    getCityProvince(city) {
      const cityProvinceMap = {
        'bacoor': 'Cavite',
        'cavite city': 'Cavite',
        'dasmarinas': 'Cavite',
        'dasmarinas': 'Cavite',
        'imus': 'Cavite',
        'kawit': 'Cavite',
        'maragondon': 'Cavite',
        'rosario': 'Cavite',
        'tagaytay': 'Cavite',
        'trece martires': 'Cavite',
        'aguinaldo': 'Cavite',
        'amadeo': 'Cavite',
        'general trias': 'Cavite',
        'indang': 'Cavite',
        'magallanes': 'Cavite',
        'naic': 'Cavite',
        'noveleta': 'Cavite',
        'silang': 'Cavite',
        'teresa': 'Cavite',
        'sungay': 'Cavite',
      };

      const lowerCity = (city || '').toLowerCase().trim();
      return cityProvinceMap[lowerCity] || 'Cavite';
    },
    async geocodeAddress(address) {
      try {
        await this.sleep(450);

        let url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=ph&q=${encodeURIComponent(address)}`;
        let res = await fetch(url, {
          headers: {
            Accept: 'application/json',
            'Accept-Language': 'en',
          },
        });

        if (!res.ok) return null;

        let data = await res.json();

        if (!Array.isArray(data) || data.length === 0) {
          const trainingCenter = this.resolvedTrainingCenter;
          if (trainingCenter && trainingCenter.city) {
            const province = this.getCityProvince(trainingCenter.city);
            const fallbackAddress = `${trainingCenter.city}, ${province}, Philippines`;

            url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=ph&q=${encodeURIComponent(fallbackAddress)}`;
            res = await fetch(url, {
              headers: {
                Accept: 'application/json',
                'Accept-Language': 'en',
              },
            });

            if (!res.ok) return null;
            data = await res.json();
          }
        }

        if (!Array.isArray(data) || data.length === 0) {
          url = `https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=ph&q=${encodeURIComponent('Cavite, Philippines')}`;
          res = await fetch(url, {
            headers: {
              Accept: 'application/json',
              'Accept-Language': 'en',
            },
          });

          if (!res.ok) return null;
          data = await res.json();
        }

        if (!Array.isArray(data) || data.length === 0) return null;

        const lat = Number(data[0].lat);
        const lng = Number(data[0].lon);
        if (Number.isNaN(lat) || Number.isNaN(lng)) return null;
        return { lat, lng };
      } catch (error) {
        console.error('Geocoding error:', error);
        return null;
      }
    },
    sleep(ms) {
      return new Promise((resolve) => setTimeout(resolve, ms));
    },
    calculateDistance(lat1, lng1, lat2, lng2) {
      const R = 6371e3;
      const phi1 = lat1 * Math.PI / 180;
      const phi2 = lat2 * Math.PI / 180;
      const deltaPhi = (lat2 - lat1) * Math.PI / 180;
      const deltaLambda = (lng2 - lng1) * Math.PI / 180;

      const a = Math.sin(deltaPhi / 2) * Math.sin(deltaPhi / 2)
        + Math.cos(phi1) * Math.cos(phi2)
        * Math.sin(deltaLambda / 2) * Math.sin(deltaLambda / 2);
      const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

      return R * c;
    },
    useCurrentLocation() {
      if (!this.canEditLocation) {
        return;
      }

      if (!navigator.geolocation) {
        Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Geolocation Not Supported</span>',
          html: '<span style="color: #6b7280;">Your browser does not support geolocation.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      if (!this.barangayCenter) {
        Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Map Not Ready</span>',
          html: '<span style="color: #6b7280;">Please wait for the map to finish loading.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      navigator.geolocation.getCurrentPosition(
        (position) => {
          const L = window.L;
          const trainingCenterIcon = createBuildingMapIcon(L);
          const lat = position.coords.latitude;
          const lng = position.coords.longitude;
          const distance = this.calculateDistance(
            this.barangayCenter.lat,
            this.barangayCenter.lng,
            lat,
            lng
          );

          if (distance > this.allowedRadius) {
            const trainingCenter = this.resolvedTrainingCenter;
            const barangay = trainingCenter?.barangay || 'your registered barangay';

            Swal.fire({
              iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
              title: '<span style="color: #d97706;">Location Outside Allowed Area</span>',
              text: `Your current location is outside ${barangay}. You can only pin locations within your registered barangay area (shown in blue).`,
              confirmButtonColor: '#dc2626',
              background: '#ffffff',
              color: '#111827',
              customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
            });
            return;
          }

          this.currentLocation.lat = lat;
          this.currentLocation.lng = lng;

          if (this.locationMap) {
            this.locationMap.setView([lat, lng], 17);
            if (this.locationMarker) {
              this.locationMap.removeLayer(this.locationMarker);
            }

            this.locationMarker = L.marker([lat, lng], {
              draggable: true,
              icon: trainingCenterIcon,
            }).addTo(this.locationMap);

            this.locationMarker.on('dragend', (e) => {
              const latLng = e.target.getLatLng();
              const dragDistance = this.calculateDistance(
                this.barangayCenter.lat,
                this.barangayCenter.lng,
                latLng.lat,
                latLng.lng
              );

              if (dragDistance > this.allowedRadius) {
                const trainingCenter = this.resolvedTrainingCenter;
                const barangay = trainingCenter?.barangay || 'your registered barangay';

                Swal.fire({
                  iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
                  title: '<span style="color: #d97706;">Outside Allowed Area</span>',
                  text: `You can only pin your location within ${barangay}. The marker has been moved back.`,
                  confirmButtonColor: '#dc2626',
                  background: '#ffffff',
                  color: '#111827',
                  customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
                });
                this.locationMarker.setLatLng([this.currentLocation.lat, this.currentLocation.lng]);
              } else {
                this.currentLocation.lat = latLng.lat;
                this.currentLocation.lng = latLng.lng;
              }
            });
          }
        },
        (error) => {
          Swal.fire({
            iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
            title: '<span style="color: #dc2626;">Location Error</span>',
            html: '<span style="color: #6b7280;">Unable to get your current location. Please check your browser permissions.</span>',
            confirmButtonColor: '#dc2626',
            background: '#ffffff',
            color: '#111827',
            customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
          });
          console.error(error);
        }
      );
    },
    async saveLocation() {
      if (!this.canEditLocation) {
        return;
      }

      if (!this.currentLocation.lat || !this.currentLocation.lng) {
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#d97706" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
          title: '<span style="color: #d97706;">No Location Set</span>',
          html: '<span style="color: #6b7280;">Please click on the map to set your location first.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
        return;
      }

      this.locationSaving = true;
      try {
        await api.post('/training-center/update-location', {
          lat: this.currentLocation.lat,
          lng: this.currentLocation.lng,
        });

        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#059669" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>',
          title: '<span style="color: #059669;">Location Saved</span>',
          html: '<span style="color: #6b7280;">Your training center location has been updated successfully.</span>',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          timer: 2000,
          timerProgressBar: true,
          showConfirmButton: false,
          customClass: { popup: 'rounded-2xl' },
        });

        if (this.user?.training_center) {
          this.user.training_center.lat = this.currentLocation.lat;
          this.user.training_center.lng = this.currentLocation.lng;
        } else if (this.user?.belongs_to_training_center) {
          this.user.belongs_to_training_center.lat = this.currentLocation.lat;
          this.user.belongs_to_training_center.lng = this.currentLocation.lng;
        }
      } catch (error) {
        console.error('Failed to save location:', error);
        await Swal.fire({
          iconHtml: '<svg class="w-12 h-12" fill="none" stroke="#dc2626" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
          title: '<span style="color: #dc2626;">Save Failed</span>',
          text: error.response?.data?.message || 'Failed to save location. Please try again.',
          confirmButtonColor: '#dc2626',
          background: '#ffffff',
          color: '#111827',
          customClass: { popup: 'rounded-2xl', confirmButton: 'rounded-xl px-6 py-2.5 font-semibold' },
        });
      } finally {
        this.locationSaving = false;
      }
    },
    formatDate(value) {
      if (!value) return 'Just now';
      const date = new Date(value);
      if (Number.isNaN(date.getTime())) return 'Just now';
      return date.toLocaleString('en-PH', {
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      });
    },
    formatDateOnly(value) {
      if (!value) return 'N/A';

      const dateKey = this.formatDateKey(value);
      const parts = dateKey.match(/^(\d{4})-(\d{2})-(\d{2})$/);
      if (!parts) return 'N/A';

      const date = new Date(Number(parts[1]), Number(parts[2]) - 1, Number(parts[3]));
      if (Number.isNaN(date.getTime())) return 'N/A';

      return new Intl.DateTimeFormat('en-PH', {
        month: 'short',
        day: '2-digit',
        year: 'numeric',
      }).format(date);
    },
    formatDateKey(value) {
      if (!value) return '';

      const raw = String(value).trim();
      if (!raw) return '';

      const dateOnly = raw.match(/^(\d{4})-(\d{2})-(\d{2})$/);
      if (dateOnly) {
        return `${dateOnly[1]}-${dateOnly[2]}-${dateOnly[3]}`;
      }

      const hasTimezone = /[zZ]$|[+-]\d{2}:\d{2}$/.test(raw);
      if (!hasTimezone) {
        const naiveDate = raw.match(/^(\d{4})-(\d{2})-(\d{2})/);
        if (naiveDate) {
          return `${naiveDate[1]}-${naiveDate[2]}-${naiveDate[3]}`;
        }
      }

      const date = value instanceof Date ? value : new Date(value);
      if (Number.isNaN(date.getTime())) return '';

      const parts = new Intl.DateTimeFormat('en-CA', {
        timeZone: 'Asia/Manila',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
      }).formatToParts(date);

      const year = parts.find((part) => part.type === 'year')?.value;
      const month = parts.find((part) => part.type === 'month')?.value;
      const day = parts.find((part) => part.type === 'day')?.value;

      if (!year || !month || !day) return '';
      return `${year}-${month}-${day}`;
    },
    formatTime(value) {
      const hhmm = this.extractTimeHHmm(value);
      if (!hhmm) return '--:--';

      const [hour, minute] = hhmm.split(':');
      const temp = new Date(2000, 0, 1, Number(hour), Number(minute));
      return temp.toLocaleTimeString('en-PH', { hour: '2-digit', minute: '2-digit' });
    },
    formatDateTime(value) {
      if (!value) return 'N/A';
      const date = new Date(value);
      if (Number.isNaN(date.getTime())) return 'N/A';
      return date.toLocaleString('en-PH', {
        timeZone: 'Asia/Manila',
        month: 'short',
        day: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
      });
    },
    extractTimeHHmm(value) {
      if (!value) return '';

      const raw = String(value).trim();
      if (!raw) return '';

      const plainTime = raw.match(/^(\d{1,2}):(\d{2})(?::\d{2})?$/);
      if (plainTime) {
        const hours = Number(plainTime[1]);
        const minutes = Number(plainTime[2]);
        if (!Number.isInteger(hours) || !Number.isInteger(minutes) || hours < 0 || hours > 23 || minutes < 0 || minutes > 59) {
          return '';
        }
        return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
      }

      const hasTimezone = /[zZ]$|[+-]\d{2}:\d{2}$/.test(raw);
      if (!hasTimezone) {
        const naiveDateTime = raw.match(/^\d{4}-\d{2}-\d{2}[ T](\d{1,2}):(\d{2})(?::\d{2})?/);
        if (naiveDateTime) {
          const hours = Number(naiveDateTime[1]);
          const minutes = Number(naiveDateTime[2]);
          if (!Number.isInteger(hours) || !Number.isInteger(minutes) || hours < 0 || hours > 23 || minutes < 0 || minutes > 59) {
            return '';
          }
          return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
        }
      }

      const date = new Date(value);
      if (Number.isNaN(date.getTime())) return '';

      const parts = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Asia/Manila',
        hour12: false,
        hour: '2-digit',
        minute: '2-digit',
      }).formatToParts(date);

      const hours = parts.find((part) => part.type === 'hour')?.value;
      const minutes = parts.find((part) => part.type === 'minute')?.value;

      if (!hours || !minutes) return '';
      return `${hours}:${minutes}`;
    },
    formatCurrency(amount) {
      return `PHP ${Number(amount || 0).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    },
  },
};
</script>
