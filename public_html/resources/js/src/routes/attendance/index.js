const routes = [
  {
    path: '/admin/attendance',
    name: 'admin-attendance',
    component: () => import('../../views/admin/attendance-management/Index.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Attendance Managment',
          active: true
        }
      ],
      pageTitle: 'Attendance Managment',
      rule: 'Any'
    }
  },
  {
    path: '/admin/attendance/calendar',
    name: 'admin-attendance-calendar',
    component: () => import('../../views/admin/attendance-management/Calendar.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Attendance Managment',
          active: true
        }
      ],
      pageTitle: 'Attendance Managment',
      rule: 'Any'
    }
  },
  {
    path: '/admin/attendance/leaves',
    name: 'admin-attendance-leaves',
    component: () => import('../../views/admin/attendance-management/leave-management/Index.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Leave Management',
          active: true
        }
      ],
      pageTitle: 'Leave Management',
      rule: 'Any'
    }
  }

]

export default routes