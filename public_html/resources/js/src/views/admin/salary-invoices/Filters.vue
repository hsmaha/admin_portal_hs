<template>
  <vx-card
    ref="filterCard"
    class="user-list-filters mb-4"
    :filter-card="true"
    action-buttons
    @refresh="resetColFilters"
    @remove="resetColFilters"
  >
    <div class="vx-row">
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
        <v-select
          v-model="filter.user_id"
          class="w-full"
          placeholder="Select User"
          label-placeholder="Select User"
          label="name"
          :clearable="false"
          :reduce="user => user.id"
          :options="users"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
        <v-select
          v-model="filter.payment_for"
          class="w-full"
          placeholder="Select Payment Mode"
          label-placeholder="Select Payment Mode"
          :clearable="false"
          :options="paymentModeTypes"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
        <flat-pickr
          v-model="salaryMonth"
          :config="pickerConfig"
          class="w-full"
          label="Salary"
          placeholder="Salary"
          @on-change="filterMonthlySalary"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
        <flat-pickr
          v-model="dateRange"
          :config="pickerConfigDate"
          class="w-full"
          label="Date Range"
          placeholder="Date Range"
          @on-change="filterDateRangeApplications"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
        <vs-button @click="resetColFilters()">
          Reset
        </vs-button>
      </div>
    </div>
  </vx-card>
</template>
<script>
import moment from 'moment'
import vSelect from 'vue-select'
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
import 'flatpickr/dist/plugins/monthSelect/style.css'
import monthSelectPlugin from 'flatpickr/dist/plugins/monthSelect/index.js'

import { paymentModeTypes } from '../includes/paymentModeTypes.js'

export default {
  components: {
    vSelect,
    flatPickr
  },
  props: ['title'],
  data () {
    return {
      paymentModeTypes,
      salaryMonth: null,
      dateRange: null,
      users: [],
      filter: {},
      pickerConfigDate: {
        mode: 'range',
        dateFormat: 'Y-m-d'
      },
      pickerConfig: {
        plugins: [
          new monthSelectPlugin({
            shorthand: false,
            dateFormat: 'm/Y',
            altFormat: 'M Y'
          })
        ]
      }
    }
  },
  created () {
    this.fetchUsers()
  },
  methods: {
    updateQuery () {
      this.$emit('filter-change', this.filter)
    },
    filterMonthlySalary (date) {
      if (date.length > 0) {
        const month = moment(date[0]).format('MM/YYYY')
        this.filter.salary_month = month
        this.$emit('filter-change', this.filter)
      }
    },

    filterDateRangeApplications (date) {
      if (date.length > 1) {
        const start_date = moment(date[0]).format('MM/DD/YYYY')
        const end_date = moment(date[1]).format('MM/DD/YYYY')
        this.filter.start_date = start_date
        this.filter.end_date = end_date
        this.$emit('filter-change', this.filter)
      }
    },
    fetchUsers () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.users.index'), {
          params: {
            status: 1
          }
        })
        .then(response => {
          this.users = response.data
          this.$vs.loading.close()
        })
    },

    resetColFilters () {
      this.filter = {}
      this.dateRange = null
      this.$refs.filterCard.removeRefreshAnimation()
      this.$emit('filter-reset')
    }
  }
}
</script>

<style lang="scss" scoped></style>
