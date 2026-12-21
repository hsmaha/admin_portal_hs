import Vue from 'vue'
import Router from 'vue-router'

import humanResourcesRoutes from './routes/human-resources'
import attendanceRoutes from './routes/attendance'
import courseRoutes from './routes/course'
import expenseHeads from './routes/expense-heads/index'
import assetManagementRoutes from './routes/asset-management'

Vue.use(Router)
const router = new Router({
  mode: 'history',
  base: process.env.BASE_URL,
  scrollBehavior () {
    return {
      x: 0,
      y: 0
    }
  },
  routes: [ 
    {
      path: '',
      component: () => import('./layouts/main/Main.vue'),
      meta: {
        requiresAuth: true
      },
      children: [
        ...humanResourcesRoutes,
        ...attendanceRoutes,
        ...courseRoutes,
        ...expenseHeads,
        ...assetManagementRoutes,
                
        {
          path: '/admin/dashboard',
          name: 'admin-home',
          component: () => import('./views/admin/Dashboard.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard',
                active: true
              }
            ],
            pageTitle: 'Dashboard',
            rule: 'Any'
          }
        },
        {
          path: '/admin/profile',
          name: 'admin-profile',
          component: () => import('./views/admin/profile/Profile.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Profile',
                active: true
              }
            ],
            pageTitle: 'Profile',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/settings',
          name: 'admin-settings',
          component: () => import('./views/admin/site-settings/Settings.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Settings',
                active: true
              }
            ],
            pageTitle: 'Settings',
            rule: 'Administrator'
          }
        },
       
        {
          path: '/admin/universites/:country',
          name: 'admin-universites',
          component: () => import(
            './views/admin/universities/Index.vue'
          ),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Universities/Courses',
                active: true
              }
            ],
            pageTitle: 'Universities',
            rule: 'Administrator',
            authorCheck:'Senior Operations Manager'
          }
        },
        {
          path: '/admin/university/add/:country',
          name: 'admin-universites-add',
          component: () => import('./views/admin/universities/AddUniversity.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Add University',
                active: true
              }
            ],
            pageTitle: 'Add University',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/university/edit/:id',
          name: 'admin-universites-edit',
          component: () => import('./views/admin/universities/EditUniversity.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Edit University',
                active: true
              }
            ],
            pageTitle: 'Edit University',
            rule: 'Administrator'
          }
        },

       
        {
          path: '/admin/deleted-universities',
          name: 'admin-deleted-universities',
          component: () => import(
            './views/admin/universities/DeletedUniversitesList.vue'
          ),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Deleted Universities',
                active: true
              }
            ],
            pageTitle: 'Deleted Universities',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/events',
          name: 'admin-events',
          component: () => import('./views/admin/events/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Campaigns',
                active: true
              }
            ],
            pageTitle: 'Campaigns',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/all-enquiries',
          name: 'admin-all-enquiries',
          component: () => import('./views/admin/all-enquiries/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Master Enquiries',
                active: true
              }
            ],
            pageTitle: 'Master Enquiries',
            rule: 'Any'
          }
        },
        {
        path: '/admin/call-center',
        name: 'admin-call-center',
        component: () => import('./views/admin/call-enquiries/Index.vue'),
        meta: {
          breadcrumb: [
            {
              title: 'Dashboard',
              url: '/admin/dashboard'
            },
            {
              title: 'Call Center',
              active: true
            }
          ],
          pageTitle: 'Call Center',
          rule: 'Any'
        }
      },
      {
        path: '/admin/walkin-leads',
        name: 'admin-walkin-leads',
        component: () => import('./views/admin/walkin-leads/Index.vue'),
        meta: {
          breadcrumb: [
            {
              title: 'Dashboard',
              url: '/admin/dashboard'
            },
            {
              title: 'WalkIn Leads',
              active: true
            }
          ],
          pageTitle: 'WalkIn Leads',
          rule: 'Any'
        }
      },
        {
          path: '/admin/all-enquiries-trashed',
          name: 'admin-all-enquiries-trashed',
          component: () => import('./views/admin/all-enquiries/TrashIndex.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Master Trashed Enquiries',
                active: true
              }
            ],
            pageTitle: 'Master Trashed Enquiries',
            rule: 'Any'
          }
        },
        {
          path: '/admin/events/enquiries/:eventId?',
          name: 'admin-events-enquiries',
          component: () => import('./views/admin/events/EventEnquiries.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Campaigns',
                url: '/admin/events'
              },
              {
                title: 'Campaigns Enquiries',
                active: true
              }
            ],
            pageTitle: 'Campaigns Enquiries',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/enquiries/:id?',
          name: 'admin-enquiries',
          component: () => import('./views/admin/enquiries/EnquiriesList.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Website Traffic',
                active: true
              }
            ],
            pageTitle: 'Website Traffic',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/enquiry/:id',
          name: 'admin-view-enquiry',
          component: () => import('./views/admin/enquiries/View.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'View Enquiry',
                active: true
              }
            ],
            pageTitle: 'View Enquiry',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/categories',
          name: 'admin-categories',
          component: () => import('./views/admin/categories/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Categories',
                active: true
              }
            ],
            pageTitle: 'Categories',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/categories/edit/:id',
          name: 'admin-categories-edit',
          component: () => import('./views/admin/categories/Edit.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Edit Category',
                active: true
              }
            ],
            pageTitle: 'Edit Category',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/events/edit/:id',
          name: 'admin-events-edit',
          component: () => import('./views/admin/events/EditEvent.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Edit Event',
                active: true
              }
            ],
            pageTitle: 'Edit Event',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/qrcodes',
          name: 'admin-qrcodes',
          component: () => import('./views/admin/qrcodes/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'QrCodes',
                active: true
              }
            ],
            pageTitle: 'QrCodes',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/qrcodes/leads',
          name: 'admin-qrcodes-leads',
          component: () => import('./views/admin/qrcodes-leads/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'QrCodes Leads',
                active: true
              }
            ],
            pageTitle: 'QrCodes Leads',
            rule: 'Any'
          }
        },
        {
          path: '/admin/qrcodes/lead/:id',
          name: 'admin-qrcode-lead',
          component: () => import('./views/admin/qrcodes-leads/View.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'QrCodes Lead',
                active: true
              }
            ],
            pageTitle: 'QrCodes Lead',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/users',
          name: 'admin-users',
          component: () => import('./views/admin/users/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Users',
                active: true
              }
            ],
            pageTitle: 'Users',
            rule: 'Any'
          }
        },

        {
          path: '/admin/users/add',
          name: 'admin-users-add',
          component: () => import('./views/admin/users/Add.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Add User',
                active: true
              }
            ],
            pageTitle: 'Add User',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/users/edit/:id',
          name: 'admin-users-edit',
          component: () => import('./views/admin/users/Edit.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Edit User',
                active: true
              }
            ],
            pageTitle: 'Edit User',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/users/view/:id',
          name: 'admin-users-view',
          component: () => import('./views/admin/users/View.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'View User',
                active: true
              }
            ],
            pageTitle: 'View User',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/agents',
          name: 'admin-agents',
          component: () => import('./views/admin/agents/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Agents',
                active: true
              }
            ],
            pageTitle: 'Agents',
            rule: 'Any'
          }
        },
        {
          path: '/admin/agents/add',
          name: 'admin-agents-add',
          component: () => import('./views/admin/agents/Add.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Add Agent',
                active: true
              }
            ],
            pageTitle: 'Add Agent',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/agents/edit/:id',
          name: 'admin-agents-edit',
          component: () => import('./views/admin/agents/Edit.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Edit Agent',
                active: true
              }
            ],
            pageTitle: 'Edit Agent',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/agents/view/:id',
          name: 'admin-agents-view',
          component: () => import('./views/admin/agents/View.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'View Agent',
                active: true
              }
            ],
            pageTitle: 'View Agent',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/roles',
          name: 'admin-roles',
          component: () => import('./views/admin/roles/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Roles',
                active: true
              }
            ],
            pageTitle: 'Roles',
            rule: 'Administrator'
          }
        },

        {
          path: '/admin/roles/edit/:id',
          name: 'admin-roles-edit',
          component: () => import('./views/admin/roles/Edit.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Edit Role',
                active: true
              }
            ],
            pageTitle: 'Edit Role',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/permissions',
          name: 'admin-permissions',
          component: () => import('./views/admin/permissions/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Permissions',
                active: true
              }
            ],
            pageTitle: 'Permissions',
            rule: 'Administrator'
          }
        },

        {
          path: '/admin/permissions/edit/:id',
          name: 'admin-permissions-edit',
          component: () => import('./views/admin/permissions/Edit.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Edit Permission',
                active: true
              }
            ],
            pageTitle: 'Edit Permission',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/posts',
          name: 'admin-posts',
          component: () => import('./views/admin/posts/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Posts',
                active: true
              }
            ],
            pageTitle: 'Posts',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/tags',
          name: 'admin-tags',
          component: () => import('./views/admin/tags/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Blog Tags',
                active: true
              }
            ],
            pageTitle: 'Blog Tags',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/tags/edit/:id',
          name: 'admin-blog-tag-edit',
          component: () => import('./views/admin/tags/EditTagDialog.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Blog Tags',
                url: '/admin/blog/tags',
                active: false
              },
              {
                title: 'Edit Blog Tag',
                active: true
              }
            ],
            pageTitle: 'Edit Blog Tag',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/locations',
          name: 'admin-locations',
          component: () => import('./views/admin/locations/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Locations',
                active: true
              }
            ],
            pageTitle: 'Locations',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/locations/edit/:id',
          name: 'admin-locations-edit',
          component: () => import('./views/admin/locations/EditDialogue.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Location',
                url: '/admin/locations',
                active: false
              },
              {
                title: 'Edit Location',
                active: true
              }
            ],
            pageTitle: 'Edit Location',
            rule: 'Administrator'
          }
        },{
          path: '/admin/sop',
          name: 'admin-sop',
          component: () => import('./views/admin/sop/Sop.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Sop',
                url: '/admin/sop',
                active: true
              }
            ],
            pageTitle: 'Sop',
            rule: 'Any'
          }
        },
        {
          path: '/admin/promotion-email',
          name: 'admin-promotion-email',
          component: () => import('./views/admin/promotion_email/index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Promotional Email',
                url: '/admin/promotion-email',
                active: true
              }
            ],
            pageTitle: 'Promotional Email',
            rule: 'Any'
          }
        }
        ,{
          path: '/admin/portal-task',
          name: 'admin-portal-task',
          component: () => import('./views/admin/portal-task/taskAssignment.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Portal task',
                url: '/admin/portal-task',
                active: true
              }
            ],
            pageTitle: 'Portal task',
            rule: 'Any'
          }
        },
        {
          path: '/admin/targets',
          name: 'admin-targets',
          component: () => import('./views/admin/targets/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Targets',
                active: true
              }
            ],
            pageTitle: 'Targets',
            rule: 'Any'
          }
        },
        {
          path: '/admin/target/:id',
          name: 'admin-view-target',
          component: () => import('./views/admin/targets/View.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'View Target',
                active: true
              }
            ],
            pageTitle: 'View Target',
            rule: 'Any'
          } 
        },
        {
          path: '/admin/visa-centers',
          name: 'admin-visa-centers',
          component: () => import('./views/admin/visa-centers/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Visa Center',
                active: true
              }
            ],
            pageTitle: 'Visa Center',
            rule: 'Any'
          }
        },
        {
          path: '/admin/visa-center/:id',
          name: 'admin-view-visa-center',
          component: () => import('./views/admin/visa-centers/View.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'View Visa Center',
                active: true
              }
            ],
            pageTitle: 'View Visa Center',
            rule: 'Any'
          }
        },
        {
          path: '/admin/content/home-page',
          name: 'admin-home-page',
          component: () => import('./views/admin/manage-content/home-page/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Manage Content',
                active: true
              }
            ],
            pageTitle: 'Manage Content',
            rule: 'Any'
          }
        },
        {
          path: '/admin/applications',
          name: 'admin-applications',
          component: () => import('./views/admin/applications/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Applications',
                active: true
              }
            ],
            pageTitle: 'Applications',
            rule: 'Any'
          }
        },
        {
          path: '/admin/commissions',
          name: 'admin-commissions',
          component: () => import('./views/admin/commissions/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Commissions',
                active: true
              }
            ],
            pageTitle: 'Commissions',
            rule: 'Any'
          }
        },
        {
          path: '/admin/agent/paid-commission',
          name: 'admin-agent-paid-commission',
          component: () => import('./views/admin/agent_payments/PaidCommission.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Paid Commission',
                active: true
              }
            ],
            pageTitle: 'Paid Commission',
            rule: 'DualAdmin'
          }
        },
        ,
        {
          path: '/admin/agent-payment',
          name: 'admin-agent-payment',
          component: () => import('./views/admin/agent_payments/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Agent Payments',
                active: true
              }
            ],
            pageTitle: 'Agent Payments',
            rule: 'DualAdmin'
          }
        },
        {
          path: '/admin/company-commission',
          name: 'admin-company-commission',
          component: () => import('./views/admin/company_commissions/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Company Commission',
                active: true
              }
            ],
            pageTitle: 'Company Commission',
            rule: 'Administrator'
          }
        }, 
        {
          path: '/admin/company-commission-payments',
          name: 'admin-company-commission-payments',
          component: () => import('./views/admin/company_commissions/CommissionPayment.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Commission Payments',
                active: true
              }
            ],
            pageTitle: 'Commission Payments',
            rule: 'Administrator'
          }
        }, 
        {
          path: '/admin/company-paid-commission',
          name: 'admin-company-paid-commission',
          component: () => import('./views/admin/company_commissions/PaidCommission.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Paid Commission',
                active: true
              }
            ],
            pageTitle: 'Paid Commission',
            rule: 'Administrator'
          }
        }, 
        {
          path: '/admin/agent-commission',
          name: 'admin-agent-commission',
          component: () => import('./views/admin/agent-commission/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Agent Commission',
                active: true
              }
            ],
            pageTitle: 'Agent Commission',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/social-audit',
          name: 'admin-social-audit',
          component: () => import('./views/admin/social_audit/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Social Media Audi',
                active: true
              }
            ],
            pageTitle: 'Social Media Audi',
            rule: 'Administrator'
          }
        },
        {
          path: '/admin/agent-summary',
          name: 'admin-agent-summary',
          component: () => import('./views/admin/expense-heads/agent-summary/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Agent Summary',
                active: true
              }
            ],
            pageTitle: 'Agent Summary',
            rule: 'DualAdmin'
          }
          
        },
        {
          path: '/admin/agent-summary-view',
          name: 'admin-agent-summary-view',
          component: () => import('./views/admin/expense-heads/agent-summary/View.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Agent Summary View',
                active: true
              }
            ],
            pageTitle: 'Agent Summary View',
            rule: 'DualAdmin' 
          }
        },
        {
          path: '/admin/central-library',
          name: 'admin-central-library',
          component: () => import('./views/admin/central-library/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Central Library',
                active: true
              }
            ],
            pageTitle: 'Central Library',
            rule: 'Any'
          }
        },
        {
          path: '/admin/create-head',
          name: 'admin-create-head',
          component: () => import('./views/admin/expense-heads/create-head/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Create Head',
                active: true
              }
            ],
            pageTitle: 'Create Head',
            rule: 'DualAdmin'
          }
        },
        {
          path: '/admin/company-book',
          name: 'admin-company-book',
          component: () => import('./views/admin/company-book/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Company Book',
                active: true
              }
            ],
            pageTitle: 'Company Book',
            rule: 'DualAdmin'
          }
        },
          {
          path: '/admin/data-analysis',
          name: 'admin-data-analysis',
          component: () => import('./views/admin/data-analysis/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Data Analysis',
                active: true
              }
            ],
            pageTitle: 'Data Analysis',
            rule: 'DualAdmin'
          }
        },
        {
          path: '/admin/whatsapp-enquiries',
          name: 'admin-whatsapp-enquiries',
          component: () => import('./views/admin/whatsapp-enquiries/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Whatsapp Leads',
                active: true
              }
            ],
            pageTitle: 'Whatsapp Leads',
            rule: 'Any'
          }
        },
        
         {
          path: '/admin/counselor-whatsapp-enquiries',
          name: 'admin-counselor-whatsapp-enquiries',
          component: () => import('./views/admin/counselor-whatsapp-enquiries/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Counselor Whatsapp Leads',
                active: true
              }
            ],
            pageTitle: 'CounselorWhatsapp Leads',
            rule: 'Any'
          }
        },
        {
          path: '/admin/performance-report',
          name: 'admin-performance-report',
          component: () => import('./views/admin/evaluation-report/Index.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Performance Report',
                active: true
              }
            ],
            pageTitle: 'Performance Report',
            rule: 'DualAdmin'
          }
        },
        {
      path: '/admin/interview/history/:id',
      name: 'admin-interview-history',
      component: () => import('./views/admin/interview-preparation/Index.vue'),
       meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Interview Preparation Record',
            active: true
          }
        ],
        pageTitle: 'Tracking',
        rule: 'Any'
      }
    },
        {
          path: '/admin/central-library/:id',
          name: 'admin-central-library-details',
          component: () => import('./views/admin/central-library/LibraryDetails.vue'),
          meta: {
            breadcrumb: [
              {
                title: 'Dashboard',
                url: '/admin/dashboard'
              },
              {
                title: 'Central Library',
                active: true
              }
            ],
            pageTitle: 'Central Library',
            rule: 'Any'
          }
        },

        {
          path: '/admin/chat',
          name: 'admin-chat',
          component: () => import('./views/admin/live-chat/Chat.vue'),
          meta: {
            rule: 'Any'
          }
        },
        {
          path: '/admin/internships',
          name: 'admin-internships',
          component: () => import('./views/admin/internships/Index.vue'),
          meta: {
            breadcrumb: [
              { title: 'Dashboard', url: '/admin/dashboard' },
              { title: 'Internship Applications', active: true }
            ],
            pageTitle: 'Internship Applications',
            rule: 'Any'
          }
        },
        {
          path: '/admin/backup',
          name: 'admin-backup',
          component: () => import('./views/admin/backup/Backup.vue'),
          meta: {
            rule: 'Any'
          }
        }
      ]
    },
    {
      path: '/admin/enquiry/slip/:id',
      name: 'admin-enquiry-slip',
      component: () => import('./views/admin/enquiries/InvoiceSlip.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Profile',
            active: true
          }
        ],
        pageTitle: 'Profile',
        rule: 'Any'
      }
    },
    {
      path: '/admin/incentive/slip/:id',
      name: 'admin-incentive-slip',
      component: () => import('./views/admin/incentives/InvoiceSlip.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Incentive Slip',
            active: true
          }
        ],
        pageTitle: 'Incentive Slip',
        rule: 'Any'
      }
    },
   
   
    {
      path: '/admin/office-utility/voucher/:id',
      name: 'admin-office-utility-voucher',
      component: () => import('./views/admin/office-utilities/Voucher.vue')
    },
    {
      path: '/admin/salary/slip/:id',
      name: 'admin-salary-slip',
      component: () => import('./views/admin/salary-invoices/InvoiceSlip.vue')
    },
    {
      path: '/admin/commission/slip/:id',
      name: 'admin-commission-slip',
      component: () => import('./views/admin/commissions/Slip.vue')
    },
    {
      path: '/admin/cred-card/slip/:id',
      name: 'admin-cred-card-slip',
      component: () => import('./views/admin/credit-card-logs/InvoiceSlip.vue')
    },
    {
      path: '',
      component: () => import('@/layouts/full-page/FullPage.vue'),
      children: [
        {
          path: '/admin/login',
          name: 'admin-login',
          component: () => import('@/views/auth/Login.vue'),
          meta: {
            rule: 'public'
          }
        },
        {
          path: '/admin/forgot-password',
          name: 'admin-forgot-password',
          component: () => import('@/views/auth/ForgotPassword.vue'),
          meta: {
            rule: 'public'
          }
        },
        {
          path: '/admin/password/reset/:token',
          name: 'admin-password-reset',
          component: () => import('@/views/auth/ResetPassword.vue'),
          meta: {
            rule: 'public'
          }
        },
        {
          path: '/admin/not-authorized',
          name: 'page-not-authorized',
          component: () => import('@/views/admin/NotAuthorized.vue'),
          meta: {
            rule: 'public'
          }
        },
        {
          path: '/error-404',
          name: 'page-error-404',
          component: () => import('@/views/admin/Error404.vue'),
          meta: {
            rule: 'public'
          }
        }
      ]
    },
    // Redirect to 404 page, if no match found
    {
      path: '*',
      redirect: '/admin/error-404'
    }
  ]
})

router.afterEach(() => {
  // Remove initial loading
  // const appLoading = document.getElementById('loading-bg')
  // if (appLoading) {
  //     appLoading.style.display = "none";
  // }
})

router.beforeEach((to, from, next) => {
  //  If the next route is requires user to be Logged IN
  if (to.matched.some(m => m.meta.requiresAuth)) {
    
    const token = localStorage.getItem('token')
    
    if (!token) {
      next('/admin/login')
    }
  }

  return next()
})

export default router
