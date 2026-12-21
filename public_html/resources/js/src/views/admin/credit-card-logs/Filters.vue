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
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <v-select
          v-model="filter.university_id"
          class="w-full"
          placeholder="Select University"
          label-placeholder="Select University"
          label="title"
          :clearable="false"
          :reduce="(university) => university.id"
          :options="universities"
          @input="updateQuery"
        />
      </div>

      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <v-select
          v-model="filter.country_id"
          class="w-full"
          placeholder="Select Country"
          label-placeholder="Select Country"
          label="name"
          :clearable="false"
          :reduce="(country) => country.id"
          :options="countries"
          @input="updateQuery"
        />
      </div>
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
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <v-select
          v-model="filter.program"
          class="w-full"
          placeholder="Select Payment Received"
          label-placeholder="Select Payment Received"
          :clearable="false"
          :options="paymentReceivedTypes"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <v-select
          v-model="filter.payment_for"
          class="w-full"
          placeholder="Select Payment For"
          label-placeholder="Select Payment For"
          :clearable="false"
          :options="paymentModeTypes"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
        <flat-pickr
          v-model="dateRange"
          :config="pickerConfigDate"
          class="w-full"
          label="Date Range"
          placeholder="Date Range"
          @on-change="filterDateRangeApplications"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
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
import { paymentModeTypes } from '../includes/paymentModeTypes.js'
import { paymentReceivedTypes } from '../includes/paymentReceivedTypes.js'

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
      paymentModeTypes,
      paymentReceivedTypes,
      dateRange: null,
      applications: [],
      countries: [],
      universities: [],
      filter: {},
      pickerConfigDate: {
        mode: 'range',
        dateFormat: 'Y-m-d'
      }
    }
  },
  watch: {
    'filter.country_id' (newValue, oldValue) {
      this.fetchUniversities()
    }
  },
  created () {
    this.fetchCountries()
    this.fetchUniversities()
  },
  mounted () {},
  methods: {
    updateQuery () {
      this.$emit('filter-change', this.filter)
    },
    fetchUniversities () {
      axios
        .get(route('admin.application.universities'), {
          params: {
            country_id: this.filter.country_id
          }
        })
        .then(response => {
          this.universities = response.data
        })
    },
    fetchCountries () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.courses.countries'))
        .then(response => {
          this.countries = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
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
