const routes = [
    {
      path: '/admin/remittance-against-commission',
      name: 'admin-remittance-against-commission',
      component: () => import('../../views/admin/expense-heads/RemittAgainstCom.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Remittance Against Commission',
            active: true
          }
        ],
        pageTitle: 'Remittance Against Commission',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/student-commission-income',
      name: 'admin-student-commission-income',
      component: () => import('../../views/admin/expense-heads/StdComIncome.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Student Commission Income',
            active: true
          }
        ],
        pageTitle: 'Student Commission Income',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/remittance-against-marketing',
      name: 'admin-remittance-against-marketing',
      component: () => import('../../views/admin/expense-heads/RemittAgainstMarket.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Remittance Against Marketing',
            active: true
          }
        ],
        pageTitle: 'Remittance Against Marketing',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/student-income',
      name: 'admin-student-income',
      component: () => import('../../views/admin/expense-heads/StdIncome.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Student Income',
            active: true
          }
        ],
        pageTitle: 'Student Income',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/insurance-expense',
      name: 'admin-insurance-expense',
      component: () => import('../../views/admin/expense-heads/InsuranceExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Insurance Expense',
            active: true
          }
        ],
        pageTitle: 'Insurance Expense',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/insurance-claim',
      name: 'admin-insurance-claim',
      component: () => import('../../views/admin/expense-heads/InsurClaim.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Insurance Claim',
            active: true
          }
        ],
        pageTitle: 'Insurance Claim',
        rule: 'DualAdmin'
      }
    },
    
    {
      path: '/admin/salary-expense',
      name: 'admin-salary-expense',
      component: () => import('../../views/admin/expense-heads/SalaryExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Salary Expense',
            active: true
          }
        ],
        pageTitle: 'Salary Expense',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/director-loan',
      name: 'admin-director-loan',
      component: () => import('../../views/admin/expense-heads/DirecLoan.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Director Loan(Receivable)',
            active: true
          }
        ],
        pageTitle: 'Director Loan(Receivable)',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/rental-expense',
      name: 'admin-rental-expense',
      component: () => import('../../views/admin/expense-heads/RentExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Rental Expense',
            active: true
          }
        ],
        pageTitle: 'Rental Expense',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/with-holding-tax',
      name: 'admin-with-holding-tax',
      component: () => import('../../views/admin/expense-heads/WithHoldingTax.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'With Holding Tax',
            active: true
          }
        ],
        pageTitle: 'With Holding Tax',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/office-expenses',
      name: 'admin-office-expenses',
      component: () => import('../../views/admin/expense-heads/OfficeExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Office Expense',
            active: true
          }
        ],
        pageTitle: 'Office Expense',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/legal-and-professional-expense',
      name: 'admin-legal-and-professional-expense',
      component: () => import('../../views/admin/expense-heads/LegalAndProfes.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Professional And Legal Expense',
            active: true
          }
        ],
        pageTitle: 'Professional And Legal Expense',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/mobile-expense',
      name: 'admin-mobile-expense',
      component: () => import('../../views/admin/expense-heads/MobileExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Mobile Expenses',
            active: true
          }
        ],
        pageTitle: 'Mobile Expenses',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/computer-expenses',
      name: 'admin-computer-expenses',
      component: () => import('../../views/admin/expense-heads/ComputerExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Computer Expenses',
            active: true
          }
        ],
        pageTitle: 'Computer Expenses',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/loan-receivable',
      name: 'admin-loan-receivable',
      component: () => import('../../views/admin/expense-heads/LoanReceivable.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Loan Receivable',
            active: true
          }
        ],
        pageTitle: 'Loan Receivable',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/event-expenses',
      name: 'admin-event-expenses',
      component: () => import('../../views/admin/expense-heads/ExpAgainstEvent.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Event Expenses',
            active: true
          }
        ],
        pageTitle: 'Event Expenses',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/shopboard-expenses',
      name: 'admin-shopboard-expenses',
      component: () => import('../../views/admin/expense-heads/ShopBoardExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Shop Board Expense',
            active: true
          }
        ],
        pageTitle: 'Shop Board Expense',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/travel-expenses',
      name: 'admin-travel-expenses',
      component: () => import('../../views/admin/expense-heads/TravelExpenses.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Travelling Expense',
            active: true
          }
        ],
        pageTitle: 'Travelling Expense',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/utility-expenses',
      name: 'admin-utility-expenses',
      component: () => import('../../views/admin/expense-heads/UtilityExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Utility Expenses',
            active: true
          }
        ],
        pageTitle: 'Utility Expenses',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/building-maintainance',
      name: 'admin-building-maintainance',
      component: () => import('../../views/admin/expense-heads/BuildingMaintain.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Building Maintainance',
            active: true
          }
        ],
        pageTitle: 'Building Maintainance',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/internet-expenses',
      name: 'admin-internet-expenses',
      component: () => import('../../views/admin/expense-heads/InternetExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Internet Expenses',
            active: true
          }
        ],
        pageTitle: 'Internet Expenses',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/medical-expenses',
      name: 'admin-medical-expenses',
      component: () => import('../../views/admin/expense-heads/MedicalExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Medical Expenses',
            active: true
          }
        ],
        pageTitle: 'Medical Expenses',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/entertainment-expenses',
      name: 'admin-entertainment-expenses',
      component: () => import('../../views/admin/expense-heads/EntertainmentExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Entertainment Expenses',
            active: true
          }
        ],
        pageTitle: 'Entertainment Expenses',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/ptcl-expenses',
      name: 'admin-ptcl-expenses',
      component: () => import('../../views/admin/expense-heads/PTCLExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'PTCL Expenses',
            active: true
          }
        ],
        pageTitle: 'PTCL Expenses',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/stipend-expenses',
      name: 'admin-stipend-expenses',
      component: () => import('../../views/admin/expense-heads/StipendExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Stipend Expenses',
            active: true
          }
        ],
        pageTitle: 'Stipend Expenses',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/bank-charges',
      name: 'admin-bank-charges',
      component: () => import('../../views/admin/expense-heads/BankCharges.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Bank Charges',
            active: true
          }
        ],
        pageTitle: 'Bank Charges',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/marketing-expense',
      name: 'admin-marketing-expense',
      component: () => import('../../views/admin/expense-heads/MarketingExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Marketing Expense',
            active: true
          }
        ],
        pageTitle: 'Marketing Expense',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/maintainance-and-repair',
      name: 'admin-maintainance-and-repair',
      component: () => import('../../views/admin/expense-heads/Maintain&Repair.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Maintainance And Repair',
            active: true
          }
        ],
        pageTitle: 'Maintainance And Repair',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/construction-expense',
      name: 'admin-construction-expense',
      component: () => import('../../views/admin/expense-heads/ContrunctionExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Construction Expense',
            active: true
          }
        ],
        pageTitle: 'Construction Expense',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/incentive-expense',
      name: 'admin-incentive-expense',
      component: () => import('../../views/admin/expense-heads/IncentiveExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Incentive Expense',
            active: true
          }
        ],
        pageTitle: 'Incentive Expense',
        rule: 'DualAdmin'
      }
    },
    
    {
      path: '/admin/other-expenses',
      name: 'admin-other-expenses',
      component: () => import('../../views/admin/expense-heads/OtherExp.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Other Expense',
            active: true
          }
        ],
        pageTitle: 'Other Expense',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/medical-allowance',
      name: 'admin-medical-allowance',
      component: () => import('../../views/admin/expense-heads/medical-allowance/Index.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Medical Allowance',
            active: true
          }
        ],
        pageTitle: 'Medical Allowance',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/special-allowance',
      name: 'admin-special-allowance',
      component: () => import('../../views/admin/expense-heads/special-allowance/Index.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Special Allowance',
            active: true
          }
        ],
        pageTitle: 'Special Allowance',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/annual-bonus',
      name: 'admin-annual-bonus',
      component: () => import('../../views/admin/expense-heads/annual-bonus/Index.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Annual Bonus',
            active: true
          }
        ],
        pageTitle: 'Annual Bonus',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/miscellaneous-allowance',
      name: 'admin-miscellaneous-allowance',
      component: () => import('../../views/admin/expense-heads/misc-allowance/Index.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Miscellaneous Allowance',
            active: true
          }
        ],
        pageTitle: 'Miscellaneous Allowance',
        rule: 'DualAdmin'
      }
    },
    {
      path: '/admin/employee-loan',
      name: 'admin-employee-loan',
      component: () => import('../../views/admin/expense-heads/loan/Index.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Employee Loan',
            active: true
          }
        ],
        pageTitle: 'Employee Loan',
        rule: 'DualAdmin',
        // permission: 'view-incentive-slip'
      }
    },
    {
      path: '/admin/registration-refund',
      name: 'admin-registration-refund',
      component: () => import('../../views/admin/expense-heads/regis-refund/Index.vue'),
      meta: {
        breadcrumb: [
          {
            title: 'Dashboard',
            url: '/admin/dashboard'
          },
          {
            title: 'Registration Refund',
            active: true
          }
        ],
        pageTitle: 'Registration Refund',
        rule: 'DualAdmin',
        // permission: 'view-incentive-slip'
      }
    },
    {
      path: '/admin/voucher',
      name: 'admin-voucher',
      component: () => import('../../views/admin/expense-heads/cell-renderer/Voucher.vue'),
      
    },
    
]
export default routes