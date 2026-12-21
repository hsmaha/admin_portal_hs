const routes = [
  {
    path: '/admin/create-slider',
    name: 'admin-create-slider',
    component: () => import('../../views/admin/notification-section/createSlider.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Create Slider',
          active: true
        }
      ],
      pageTitle: 'Create Slider',
      rule: 'DualAdmin'
    }
  },
  {
    path: '/admin/create-alert',
    name: 'admin-create-alert',
    component: () => import('../../views/admin/notification-section/createAlert.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Create Alert',
          active: true
        }
      ],
      pageTitle: 'Create Alert',
      rule: 'DualAdmin'
    }
  },
  {
    path: '/admin/target-updates',
    name: 'admin-target-updates',
    component: () => import('../../views/admin/target-updates/Index.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Target Updates',
          active: true
        }
      ],
      pageTitle: 'Target Updates',
      rule: 'DualAdmin'
    }
  },
  {
    path: '/admin/salary-invoices',
    name: 'admin-salary-invoices',
    component: () => import('../../views/admin/salary-slip/Index.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Salary Invoices',
          active: true
        }
      ],
      pageTitle: 'Salary Invoices',
      rule: 'DualAdmin'
    }
  },
  {
    path: '/admin/salary-tax-report',
    name: 'admin-salary-tax-report',
    component: () => import('../../views/admin/salary-slip/TaxReport.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Salary Invoices',
          url: '/admin/salary-invoices'
        },
        {
          title: 'Salary & Tax Report',
          active: true
        }
      ],
      pageTitle: 'Salary & Tax Report',
      rule: 'DualAdmin'
    }
  },
  {
    path: '/admin/salary-slip-view',
    name: 'admin-salary-slip-view',
    component: () => import('../../views/admin/salary-slip/dialogs/GenerateSlip.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Salary Slip View',
          active: true
        }
      ],
      pageTitle: 'Salary Slip View',
      rule: 'DualAdmin' 
    }
  },
  {
    path: '/admin/payments',
    name: 'admin-payments',
    component: () => import('../../views/admin/payments/Index.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Payments',
          active: true
        }
      ],
      pageTitle: 'Payments',
      rule: 'Any'
    }
  },
  {
    path: '/admin/credit-card-logs',
    name: 'admin-credit-card-logs',
    component: () => import('../../views/admin/credit-card-logs/Index.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Credit Card Logs',
          active: true
        }
      ],
      pageTitle: 'Credit Card Logs',
      rule: 'Any'
    }
  },
  
  {
    path: '/admin/office-utilities',
    name: 'admin-office-utilities',
    component: () => import('../../views/admin/office-utilities/Index.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Office Utilities',
          active: true
        }
      ],
      pageTitle: 'Office Utilities',
      rule: 'Any'
    }
  },
  {
    path: '/admin/petty-cash',
    name: 'admin-petty-cash',
    component: () => import('../../views/admin/expense-heads/petty-cash/Index.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Petty Cash',
          active: true
        }
      ],
      pageTitle: 'Petty Cash',
      rule: 'Any',
      allowedRoles:'Counselor'
    }
  },
   {
    path: '/admin/registration-audit',
    name: 'admin-registration-audit',
    component: () => import('../../views/admin/refund_audit/Index.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Registration Audit',
          active: true
        }
      ],
      pageTitle: 'Registration Audit',
      rule: 'DualAdmin'
    }
  },
  {
    path: '/admin/petty-cash/voucher/:id',
    name: 'admin-petty-cash-voucher',
    component: () => import('../../views/admin/expense-heads/petty-cash/Voucher.vue')
  },
  {
    path: '/admin/incentives',
    name: 'admin-incentives',
    component: () => import('../../views/admin/incentives/Index.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Incentives',
          active: true
        }
      ],
      pageTitle: 'Incentives',
      rule: 'Any'
    }
  },
  
]

export default routes
