export default
[
  {
    url: '/admin/dashboard',
    name: 'Dashboard',
    slug: 'home',
    icon: 'HomeIcon'
  },
  // {
  //   url: '/admin/chat',
  //   name: 'Live Chat',
  //   icon: 'MessageSquareIcon',
  //   i18n: 'Live Chat',
  //   slug: 'admin-chat',
  //   permission: 'live-chat',

  // },
  {
    header: 'Data',
    icon: 'ListIcon',
    i18n: 'Apps',
    items: [
      {
        url: null, 
        name: 'Master Leads', 
        icon: 'SlidersIcon',
        i18n: 'Master Leads',
        submenu: [
          
          {
            url: '/admin/all-enquiries',
            name: 'Master Leads',
            slug: 'admin-all-enquiries'
          },
          {
            url: '/admin/whatsapp-enquiries',
            name: 'Whatsapp Leads',
            slug: 'admin-whatsapp-enquiries'
          },
          {
            url: '/admin/walkin-leads',
            name: 'WalkIn Leads',
            slug: 'admin-walkin-leads'
          },
            {
            url: '/admin/counselor-whatsapp-enquiries',
            name: 'Counselor Whatsapp Leads',
            slug: 'admin-counselor-whatsapp-enquiries'
          },
          
          // {
          //   url: '/admin/call-center',
          //   name: 'Call Center',
          //   slug: 'admin-call-center'
          // },
          {
            url: '/admin/all-enquiries-trashed',
            name: 'Master Trashed Leads',
            slug: 'admin-all-enquiries'
          }

        ]
      },

      {
        url: '/admin/targets', 
        name: 'Targets',
        icon: 'TargetIcon',
        i18n: 'Targets',
        slug: 'admin-targets'

      },

      {
        url: '/admin/visa-centers',
        name: 'Visa Center',
        icon: 'SendIcon',
        i18n: 'Targets',
        slug: 'admin-visa-centers'

      },
      {
        url: '/admin/applications',
        name: 'Applications',
        icon: 'MapPinIcon',
        i18n: 'Applications',
        slug: 'admin-applications'

      },
      {
        url: null,
        name: 'Agents Business',
        icon: 'SlidersIcon',
        i18n: 'Agents Business',
        submenu: [
          
          {
            url: null,
            name: 'Agent Commissions',
            icon: 'ListIcon',
            i18n: 'Agent Commissions',
            submenu: [
              {
                url: '/admin/agent-commission',
                name: 'Agent Commission',
                slug: 'admin-agent-commission'
    
              },
              {
                url: '/admin/agent-payment',
                name: 'Agent Payments',
                slug: 'admin-agent-payment'
    
              },
              {
                url: '/admin/agent/paid-commission',
                name: 'Agent Paid Commission',
                slug: 'admin-agent-paid-commission'
    
              },
            ]
          },
          
        ]
      }, 
      {
        url: null,
        name: 'Attendance',
        icon: 'CalendarIcon',
        i18n: 'Attendance',
        submenu: [
          {
            url: '/admin/attendance', 
            name: 'Attendance',
            slug: 'admin-attendance'
          },
          {
            url: '/admin/attendance/leaves', 
            name: 'Leaves',
            slug: 'admin-attendance-leaves'
          },
        ]
      },
     
      {
        url: null,
        name: 'Heads',
        icon: 'SlidersIcon',
        i18n: 'Heads',
        submenu: [
          {
            url: '/admin/remittance-against-commission',
            name: 'Remittance Against Commission',
            slug: 'admin-remittance-against-commission',

          },
          // {
          //   url: '/admin/student-commission-income',
          //   name: 'Student Commission Income',
          //   slug: 'admin-student-commission-income'

          // },
          // {
          //   url: '/admin/remittance-against-marketing',
          //   name: 'Remittance Against Marketing',
          //   slug: 'admin-remittance-against-marketing'

          // },
          // {
          //   url: '/admin/student-income',
          //   name: 'Student Income',
          //   slug: 'admin-student-income'

          // },
          // {
          //   url: '/admin/agent-summary',
          //   name: 'Agent Commmission',
          //   slug: 'admin-agent-summary'

          // },
          // {
          //   url: '/admin/insurance-expense',
          //   name: 'Insurance Expense',
          //   slug: 'admin-insurance-expense'

          // },
          // {
          //   url: '/admin/insurance-claim',
          //   name: 'Insurance Claim',
          //   slug: 'admin-insurance-claim'

          // },
          // {
          //   url: '/admin/agent-commission',
          //   name: 'Agent Commmission',
          //   slug: 'admin-agent-commission'

          // },
          // {
          //   url: '/admin/salary-expense',
          //   name: 'Salary Expense',
          //   slug: 'admin-salary-expense'
          // },
          // {
          //   url: '/admin/director-loan',
          //   name: 'Director Loan(Receivable)',
          //   slug: 'admin-director-loan'
          // },
          // {
          //   url: '/admin/rental-expense',
          //   name: 'Rental Expense',
          //   slug: 'admin-rental-expense'
          // },
          {
            url: '/admin/with-holding-tax',
            name: 'With Holding Tax',
            slug: 'admin-with-holding-tax'
          },
          // {
          //   url: '/admin/office-expenses',
          //   name: 'Office Expense',
          //   slug: 'admin-office-expenses'
          // },
          // {
          //   url: '/admin/legal-and-professional-expense',
          //   name: 'Professional And Legal Expense',
          //   slug: 'admin-legal-and-professional-expense'
          // },
          // {
          //   url: '/admin/mobile-expense',
          //   name: 'Mobile Expense',
          //   slug: 'admin-mobile-expense'
          // },
          // {
          //   url: '/admin/computer-expenses',
          //   name: 'Computer Expense',
          //   slug: 'admin-computer-expenses'
          // },
          // {
          //   url: '/admin/loan-receivable',
          //   name: 'Loan Receivable',
          //   slug: 'admin-loan-receivable'
          // },
          // {
          //   url: '/admin/event-expenses',
          //   name: 'Event Expenses',
          //   slug: 'admin-event-expenses'
          // },
          {
            url: '/admin/petty-cash',
            name: 'Petty Cash',
            slug: 'petty-cash'
          },
          // {
          //   url: '/admin/shopboard-expenses',
          //   name: 'Shop Board Expense',
          //   slug: 'admin-shopboard-expenses'
          // },
          // {
          //   url: '/admin/travel-expenses',
          //   name: 'Travelling Expense',
          //   slug: 'admin-travel-expenses'
          // },
          // {
          //   url: '/admin/utility-expenses',
          //   name: 'Utility Expenses',
          //   slug: 'admin-utility-expenses'
          // },
          // {
          //   url: '/admin/building-maintainance',
          //   name: 'Building Maintainance',
          //   slug: 'admin-building-maintainance'
          // },
          // {
          //   url: '/admin/internet-expenses',
          //   name: 'Internet Expenses',
          //   slug: 'admin-internet-expenses'
          // },
          // {
          //   url: '/admin/medical-expenses',
          //   name: 'Medical Expenses',
          //   slug: 'admin-medical-expenses'
          // },
          // {
          //   url: '/admin/entertainment-expenses',
          //   name: 'Entertainment Expenses',
          //   slug: 'admin-entertainment-expenses'
          // },
          // {
          //   url: '/admin/ptcl-expenses',
          //   name: 'PTCL Expenses',
          //   slug: 'admin-ptcl-expenses'
          // },
          // {
          //   url: '/admin/stipend-expenses',
          //   name: 'Stipend Expenses',
          //   slug: 'admin-stipend-expenses'
          // },
          // {
          //   url: '/admin/bank-charges',
          //   name: 'Bank Charges',
          //   slug: 'admin-bank-charges'
          // },
          // {
          //   url: '/admin/marketing-expense',
          //   name: 'Marketing Expense',
          //   slug: 'admin-marketing-expense'
          // },
          // {
          //   url: '/admin/maintainance-and-repair',
          //   name: 'Maintainance And Repair',
          //   slug: 'admin-maintainance-and-repair'
          // },
          // {
          //   url: '/admin/construction-expense',
          //   name: 'Construction Expense',
          //   slug: 'admin-construction-expense'
          // },
          // {
          //   url: '/admin/incentive-expense',
          //   name: 'Incentive Expense',
          //   slug: 'admin-incentive-expense'
          // },
          
          // {
          //   url: '/admin/other-expenses',
          //   name: 'Other Expense',
          //   slug: 'admin-other-expenses'
          // },
          {
            url: '/admin/medical-allowance',
            name: 'Medical Allowance',
            slug: 'admin-medical-allowance'
          },
          {
            url: '/admin/special-allowance',
            name: 'Special Allowance',
            slug: 'admin-special-allowance'
          },
          {
            url: '/admin/annual-bonus',
            name: 'Annual Bonus',
            slug: 'admin-annual-bonus'
          },
          {
            url: '/admin/miscellaneous-allowance',
            name: 'Miscellaneous Allowance',
            slug: 'admin-miscellaneous-allowance'
          },
          {
            url: '/admin/employee-loan',
            name: 'Employee Loan',
            slug: 'admin-employee-loan'
          },
          {
            url: '/admin/registration-refund',
            name: 'Registration Refund',
            slug: 'admin-registration-refund'
          },
        ]   
      },
      {
        url: null,
        name: 'Human Resources',
        icon: 'SlidersIcon',
        i18n: 'Human Resources',
        submenu: [
          {
            url: '/admin/payments',
            name: 'Payments',
            slug: 'admin-payments'

          }, 
          {
            url: '/admin/credit-card-logs',
            name: 'Credit Card Logs',
            slug: 'admin-card'
          }, {
            url: '/admin/office-utilities',
            name: 'Office Utilities',
            slug: 'office-utilities'
          },

          {
            url: '/admin/salary-invoices',
            name: 'Salary Invoices',
            slug: 'salary-invoices'
          },
          {
            url: '/admin/salary-tax-report',
            name: 'Salary & Tax Report',
            slug: 'salary-tax-report'
          },
          {
            url: '/admin/incentives',
            name: 'Incentives',
            slug: 'incentives'
          },
          {
            url: '/admin/staff-commission',
            name: 'Staff commission',
            slug: 'staff-commission'
          },
          {
            url: '/admin/asset-management',
            name: 'Asset Management',
            slug: 'admin-asset-management'
          }
        ]
      },
      {
        url: null,
        name: 'Company Insights',
        icon: 'SlidersIcon',
        i18n: 'Company Insights',
        submenu: [
          
          {
              url: '/admin/target-updates',
              name: 'Target Updates',
              slug: 'admin-target-updates' 
          },
          {
            url: '/admin/performance-report',
            name: 'Performance Report',
            slug: 'admin-performance-report'
          },
          {
            url: '/admin/create-head',
            name: 'Create Head',
            slug: 'admin-create-head'
          },
          {
            url: '/admin/company-book',
            name: 'Company Book',
            slug: 'admin-company-book'
          },
           {
             url: '/admin/data-analysis',
            name: 'Data Analysis',
            slug: 'admin-data-analysis'
          },
          {
            url: '/admin/registration-audit',
            name: 'Registration Refund Audit',
            slug: 'admin-registration-audit'
            
          },
         {
            url: '/admin/internships',
            name: 'Internships',
            slug: 'admin-internships'
          },
          {
            url: null,
            name: 'Portal Notifications',
            icon: 'SlidersIcon',
            i18n: 'Portal Notifications',
            submenu: [
              {
                url: '/admin/create-slider',
                name: 'Create Slider',
                slug: 'admin-create-slider'
              },
              {
                url: '/admin/create-alert',
                name: 'Create Alert',
                slug: 'admin-create-alert'
              },
            ]
          },
          {
            url: null,
            name: 'Company Commission',
            icon: 'ListIcon',
            i18n: 'Company Commission',
            submenu: [
              {
                url: '/admin/company-commission',
                name: 'Commissions',
                slug: 'admin-company-commission'
    
              },
              {
                url: '/admin/company-commission-payments',
                name: 'Commission Payments',
                slug: 'admin-company-payments'
    
              },
              {
                url: '/admin/company-paid-commission',
                name: 'Paid Commissions',
                slug: 'admin-company-paid-commission'

              },
            ]
          },
           
        ]
    },
      // {
      //   url: '/admin/commissions',
      //   name: 'Commissions',
      //   icon: 'BookIcon',
      //   i18n: 'Commissions',
      //   slug: 'admin-commissions'

      // },
      {
        url: '/admin/central-library',
        name: 'Central Library',
        icon: 'BookIcon',
        i18n: 'Central Library',
        slug: 'admin-central-library'

      },
      {
        url: null,
        name: 'Universities/Courses',
        icon: 'BookOpenIcon',
        i18n: 'Universities/Courses',
        submenu: [
          {
            url: '/admin/universites/uk',
            name: 'UK',
            slug: 'universites-uk'
          }, {
            url: '/admin/universites/usa',
            name: 'USA',
            slug: 'universites-usa'
          },
          {
            url: '/admin/universites/canada',
            name: 'Canada',
            slug: 'universites-canada'
          },
          {
            url: '/admin/universites/australia',
            name: 'Australia',
            slug: 'universites-australia'
          },
          {
            url: '/admin/universites/malaysia',
            name: 'Malaysia',
            slug: 'universites-malaysia'
          },
          {
            url: '/admin/universites/germany',
            name: 'Germany',
            slug: 'universites-germany'
          },
          {
            url: '/admin/universites/ireland',
            name: 'Ireland',
            slug: 'universites-ireland'
          },
          {
            url: '/admin/universites/sweden',
            name: 'Sweden',
            slug: 'universites-sweden'
          },
          {
            url: '/admin/universites/uae',
            name: 'UAE',
            slug: 'universites-uae'
          },
          {
            url: '/admin/universites/netherland',
            name: 'Netherland',
            slug: 'universites-netherland'
          },
          {
            url: '/admin/universites/france',
            name: 'France',
            slug: 'universites-france'
          },
          {
            url: '/admin/universites/new_zealand',
            name: 'New Zealand',
            slug: 'universites-new_zealand'
          },
          {
            url: '/admin/universites/turkey',
            name: 'Turkey',
            slug: 'universites-turkey'
          }
        ]
      },
      {
        url: null,
        name: 'Users Management',
        icon: 'UsersIcon',
        i18n: 'Users Management',
        submenu: [
          {
            url: '/admin/users',
            name: 'Users',
            slug: 'admin-users'

          },
          {
            url: '/admin/roles',
            name: 'Roles',
            slug: 'admin-roles'

          },
          {
            url: '/admin/permissions',
            name: 'Permissions',
            slug: 'admin-permissions'

          },
          {
            url: '/admin/agents',
            name: 'Agents',
            slug: 'admin-agents'
          },
        ]
      },
      {
        
        url: null,
        name: 'Social Media Audit',
        icon: 'SlidersIcon',
        i18n: 'Social Media Audit',
        submenu: [
          {
            url: '/admin/social-audit',
            name: 'View Audit',
            slug: 'admin-social-audit'

          },
        ]
      },
      {
        url: null,
        name: 'QR (Visit)',
        icon: 'MaximizeIcon',
        i18n: 'QR (Visit)',
        submenu: [
          {
            url: '/admin/qrcodes',
            name: 'Codes',
            slug: 'admin-qrcodes'

          }, {
            url: '/admin/qrcodes/leads',
            name: 'Leads',
            slug: 'admin-qrcodes-leads'
          }
        ]
      },
      {
        url: null,
        name: 'Extra Resources',
        icon: 'SlidersIcon',
        i18n: 'Extra Resources',
        submenu: [
          {
            url: '/admin/enquiries',
            name: 'Website Traffic',
            slug: 'admin-enquiries'

          },
          {
            url: '/admin/backup',
            name: 'Backup',
            slug: 'admin-backup'

          },
          {
            url: '/admin/events',
            name: 'Campaigns',
            slug: 'admin-campaign'

          },
          {
            url: '/admin/categories',
            name: 'Categories',
            slug: 'admin-categories'

          },
          {
            url: '/admin/locations',
            name: 'Locations',
            slug: 'admin-locations'

          },
          {
            url: '/admin/expired-courses',
            name: 'Expired Courses',
            slug: 'admin-courses-expired'
          }, {
            url: '/admin/deleted-universities',
            name: 'Deleted Universites',
            slug: 'admin-deleted-universities'
          },
          {
            url: '/admin/content/home-page',
            name: 'Home Page',
            slug: 'admin-home-page'

          },
          {
            url: null,
            name: 'Blogs',
            icon: 'ListIcon',
            i18n: 'Blogs',
            submenu: [
              {
                url: '/admin/posts',
                name: 'Posts',
                slug: 'admin-posts'

              },
              {
                url: '/admin/tags',
                name: 'Posts Tags',
                slug: 'admin-tags'
              }
            ]
          }
        ]
      },
      {
        url: '/admin/sop',
        name: 'SOP',
        slug: 'sop',
        icon: 'ListIcon'
       
      }, 
      {
        url: '/admin/portal-task',
        name: 'Portal task',
        slug: 'portal-task',
        icon: 'CalendarIcon'
       
      },
            
    ]
  }
]
