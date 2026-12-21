const routes = [
  {
    path: '/admin/course/add/:university',
    name: 'admin-course-add',
    component: () => import('../../views/admin/courses/AddCourse.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Add Course',
          active: true
        }
      ],
      pageTitle: 'Add Course',
      rule: 'Administrator'
    }
  },
  {
    path: '/admin/course/edit/:id',
    name: 'admin-course-edit',
    component: () => import('../../views/admin/courses/EditCourse.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Edit Course',
          active: true
        }
      ],
      pageTitle: 'Edit Course',
      rule: 'Administrator'
    }
  },
  {
    path: '/admin/courses/:university',
    name: 'admin-courses',
    component: () => import('../../views/admin/courses/CourseList.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Courses',
          active: true
        }
      ],
      pageTitle: 'Courses',
      rule: 'Administrator'
    }
  },
  {
    path: '/admin/expired-courses',
    name: 'admin-courses-expired',
    component: () => import('../../views/admin/courses/CoursesListExpired.vue'),
    meta: {
      breadcrumb: [
        {
          title: 'Dashboard',
          url: '/admin/dashboard'
        },
        {
          title: 'Expired Courses',
          active: true
        }
      ],
      pageTitle: 'Expired Courses',
      rule: 'Administrator'
    }
  }
]

export default routes