<template>
  <vx-card
    ref="filterCard"
    v-permission="'target_enqueries'"
    :title="title"
    class="user-list-filters mb-4"
    action-buttons
    :filter-card="true"
    @refresh="resetColFilters"
    @remove="resetColFilters"
  >
    <div class="vx-row">
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <v-select
          v-model="filter.target_id"
          placeholder="Select Target"
          label-placeholder="Select Target"
          label="title"
          :clearable="false"
          :reduce="target => target.id"
          :options="targets"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <v-select
          v-model="filter.intake_year"
          placeholder="Select Intake Year"
          label-placeholder="Select Intake Year"
          :clearable="false"
          :options="intakeYears"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <v-select
          v-model="filter.intake_month"
          placeholder="Select Intake Month"
          label-placeholder="Select Intake Month"
          label="name"
          :clearable="false"
          :reduce="intakeMonth => intakeMonth.id"
          :options="intakeMonths"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
        <v-select
          v-model="filter.university"
          placeholder="Select University"
          label-placeholder="Select University"
          label="title"
          :clearable="false"
          :reduce="university => university.id"
          :options="universities"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full ">
        <v-select
          v-model="filter.country_id"
          class="w-full"
          placeholder="Select Country"
          label-placeholder="Select Country"
          label="name"
          :clearable="false"
          :reduce="country => country.id"
          :options="countries"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
        <v-select
          v-model="filter.pathway"
          placeholder="Select Pathway"
          label-placeholder="Select Pathway"
          :clearable="false"
          :options="pathways"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
        <v-select
          v-model="filter.program"
          placeholder="Select Program"
          label-placeholder="Select Program"
          :clearable="false"
          :options="programs"
          @input="updateQuery"
        />
      </div>

      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
        <v-select
          v-model="filter.event_id"
          placeholder="Select Event"
          label-placeholder="Select Event"
          label="name"
          :clearable="false"
          :reduce="event => event.id"
          :options="events"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
        <v-select
          v-model="filter.social_source"
          class="w-full"
          placeholder="Select Social Source"
          label-placeholder="Select Social Source"
          :clearable="false"
          :options="socialSources"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
        <v-select
          v-model="filter.region"
          placeholder="Select Region"
          label-placeholder="Select Region"
          label="name"
          :clearable="false"
          :reduce="province => province.id"
          :options="provinces"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
        <v-select
          v-model="filter.user_id"
          class="w-full"
          placeholder="Select Counselor"
          label-placeholder="Select Counselor"
          label="name"
          :clearable="false"
          :reduce="counselor => counselor.id"
          :options="counselors"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
        <v-select
          v-model="filter.visa_status"
          :disabled="statusDisabled"
          class="w-full"
          placeholder="Select Status"
          label-placeholder="Select Status"
          :clearable="false"
          :options="statuses"
          @input="updateQuery"
        />
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full mt-3">
        <flat-pickr
          v-model="date"
          :config="pickerConfig"
          class="w-full"
          label="Date"
          placeholder="Date"
          @on-change="filterDateRangeEnquiries"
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
import '@sass/vuexy/extraComponents/agGridStyleOverride.scss'
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
import { targetMonths } from './../includes/targetMonths.js'
import { SocialSources } from '../includes/SocialSources.js'
import { programs } from '../includes/Programs.js'
import { pathways } from '../includes/Pathways.js'
import { Statuses } from '../includes/VisaCenterStatus.js'

import vSelect from 'vue-select'
export default {

  components: {
    vSelect,
    flatPickr
  },
  props: ['title', 'statusDisabled'],
  data () {
    return {
      socialSources: SocialSources,
      activeTarget: null,
      intakeYears: [],
      intakeMonths: [],
      months: targetMonths,
      enquiryId: null,
      statuses: Statuses,
      agentName:['abc','123'],
      programs,
      pathways,
      provinces: [],
      countries: [],
      date: null,
      pickerConfig: {
        mode: 'range',
        dateFormat: 'Y-m-d'
      },
      filter: {},
      targets: [],
      events: [],
      universities: [],
      counselors: []
    }
  },
  watch: {
    activeTarget (target) {
      if (target) {
        this.populateTarget(target)
      }
    },
    'filter.target_id' (targetId) {
      this.activeTarget = this.targets.find(item => targetId === item.id)
    },
    'filter.region' (region) {
      if (region) {
        this.filter.target_id = null
        this.fetchTargetsByRegions(region)
      }
    }
  },
  async created () {
    this.counselors = this.$store.state.activeCounselors
    await this.fetchEvents()
    await this.fetchProvinces()
    await this.fetchUniversities()
    await this.fetchCountries()
     if(this.$route.params.eventId){
        this.filter.event_id = Number(this.$route.params.eventId)
    }
  },
  methods: {
    updateQuery () {
      this.$emit('filter-change', this.filter)
    },
    populateTarget () {
      const startMonth = this.activeTarget.start_month
      const endMonth = this.activeTarget.end_month
      this.intakeYears.push(new Date(startMonth).getFullYear())

      const startMonthIndex = new Date(startMonth).getMonth()
      const endMonthIndex = new Date(endMonth).getMonth()

      this.intakeMonths = this.monthsArray(
        startMonthIndex,
        endMonthIndex
      )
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
    monthsArray (startMonthIndex, endMonthIndex) {
      const monthsArr = []
      for (let index = startMonthIndex; index <= endMonthIndex; index++) {
        monthsArr.push(this.months.find(item => index === item.id))
      }
      return monthsArr
    },
    fetchTargetsByRegions (region) {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.target.fetch', region))
        .then(response => {
          this.targets = response.data
          this.$vs.loading.close()
        })
        .catch(err => {
          this.$vs.loading.close()
          if (err.response.status === 404) {
            this.ToasterFailed('Target not found.')
          }
        })
    },
    fetchProvinces () {
      axios
        .get(route('admin.provinces'))
        .then(response => {
          this.provinces = response.data
        })
        .finally(() => {})
    },
    fetchUniversities () {
      axios
        .get(route('admin.application.universities'))
        .then(response => {
          this.universities = response.data
        })
    },
    fetchEvents () {
      this.$vs.loading({
        scale: 0.9
      })
      axios.get(route('admin.events.index')).then(response => {
        this.events = response.data
        this.$vs.loading.close()
      })
    },

    filterDateRangeEnquiries (date) {
      if (date.length > 1) {
        const updated_start_date = moment(date[0]).format('MM/DD/YYYY')
        const updated_end_date = moment(date[1]).format('MM/DD/YYYY')
        this.filter.updated_start_date = updated_start_date
        this.filter.updated_end_date = updated_end_date
        this.$emit('filter-change', this.filter)
      }
    },
    resetColFilters () {
      this.filter = {}
      this.$refs.filterCard.removeRefreshAnimation()
      this.$emit('filter-reset')
    }
  }
}
</script>

<style lang="scss" scoped></style>
