<template>
  <vx-card
    ref="filterCard"
    class="user-list-filters mb-4"
    action-buttons
    :filter-card="true"
    @refresh="resetColFilters"
    @remove="resetColFilters"
  >
    <div class="vx-row">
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
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'

export default {
  components: {
    flatPickr
  },
  data () {
    return {
      dateRange: [
        moment().endOf('month').format('YYYY-MM-DD'),
        moment()
          .startOf('month')
          .format('YYYY-MM-DD')
      ],
      initialQuery: {
        start_date: moment()
          .startOf('month')
          .format('YYYY-MM-DD'),
        end_date: moment().endOf('month').format('YYYY-MM-DD')
      },
      provinces: [],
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

<style lang="scss" scoped></style>
