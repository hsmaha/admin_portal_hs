const routes = [
  {
    path: '/admin/asset-management',
    name: 'admin-asset-management',
    component: () => import('../../views/admin/asset-management/Index.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Asset Management',
          active: true
        }
      ],
      pageTitle: 'Asset Management',
      rule: 'Any'
    }
  },
  {
    path: '/admin/asset-management/employees/:id',
    name: 'admin-asset-management-employee-history',
    component: () => import('../../views/admin/asset-management/EmployeeAssetHistory.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Asset Management',
          url: '/admin/asset-management'
        },
        {
          title: 'Employee Asset History',
          active: true
        }
      ],
      pageTitle: 'Employee Asset History',
      rule: 'Any'
    }
  },
  {
    path: '/admin/asset-management/:id',
    name: 'admin-asset-management-show',
    component: () => import('../../views/admin/asset-management/Show.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Asset Management',
          url: '/admin/asset-management'
        },
        {
          title: 'Asset Details',
          active: true
        }
      ],
      pageTitle: 'Asset Details',
      rule: 'Any'
    }
  }
]

export default routes
