<template>
  <vx-card
    ref="filterCard"
    v-permission="'new_applications_view'"
    class="user-list-filters mb-4"
    :filter-card="true"
    action-buttons
    @refresh="resetColFilters"
    @remove="resetColFilters"
  >
    <div class="vx-row">
			
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <v-select
          v-model="filter.bank_id"
          class="w-full"
          placeholder="Select Bank"
          label-placeholder="Select Bank"
          label="title"
          :clearable="false"
          :reduce="(bank) => bank.id"
          :options="banks"
          @input="updateQuery"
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

export default {
  components: {
    vSelect,
    flatPickr
  },
  props: {
    title: {
      required: true
    },
    statusDisabled: {},
    banks: {}
  },
  data () {
    return {
      dateRange: null,
      filter: {},
      pickerConfigDate: {
        mode: 'range',
        dateFormat: 'Y-m-d'
      }
    }
  },
  methods: {
    updateQuery () {
      this.$emit('filter-change', this.filter)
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
    resetColFilters () {
      this.filter = {}
      this.dateRange = null
      this.$refs.filterCard.removeRefreshAnimation()
      this.$emit('filter-reset')
    }
  }
}
</script>
