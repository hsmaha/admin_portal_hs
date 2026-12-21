<template>
  <div id="simple-calendar-app">
    <vx-card
      v-if="['Administrator','SubAdmin'].includes(userRole)"
      ref="filterCard"
      :filter-card="true"
      action-buttons
      class="user-list-filters mb-4"
    >
      <div class="vx-row">
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-select
            v-model="userFilter"
            class="w-full select-large"
            placeholder="Select User"
            autocomplete
          >
            <vs-select-item
              v-for="(user, index) in users"
              :key="index"
              :value="user.id"
              :text="user.name"
              class="w-full"
            />
          </vs-select>
        </div>
      </div>
    </vx-card>
    <div class="vx-card no-scroll-content">
      <calendar-view
        ref="calendar"
        :display-period-uom="calendarView"
        :show-date="showDate"
        :items="items"
        :show-times="true"
        :time-format-options="{ hour: 'numeric', minute: '2-digit' }"
        :event-top="windowWidth <= 400 ? '2rem' : '3rem'"
        event-border-height="0px"
        event-content-height="1.65rem"
        class="theme-default"
        @click-date="openAddNewEvent"
      >
        <div
          slot="header"
          class="mb-4"
        >
          <div class="vx-row no-gutter">
            <!-- Month Name -->
            <div class="vx-col md:w-1/6  mt-4">
              <vs-button
                class="bg-primary-gradient w-full"
                icon-pack="feather"
                icon="icon-list"
                :to="{ name: 'admin-attendance' }"
              >Back to List View</vs-button>
              <!-- Add new event button -->
              <!-- <vs-button
                                icon-pack="feather"
                                icon="icon-plus"
                                @click="promptAddNewEvent(new Date())"
                                >Add Leave</vs-button
                            > -->
            </div>

            <!-- Current Month -->
            <div
              class="vx-col sm:w-1/3 w-full sm:my-0 my-3 flex sm:justify-end justify-center order-last"
            >
              <div class="flex items-center">
                <feather-icon
                  :icon="
                    $vs.rtl
                      ? 'ChevronRightIcon'
                      : 'ChevronLeftIcon'
                  "
                  svg-classes="w-5 h-5 m-1"
                  class="cursor-pointer bg-primary text-white rounded-full"
                  @click="updateMonth(-1)"
                />

                <span
                  class="mx-3 text-xl font-medium whitespace-no-wrap"
                >{{ showDate | month }}</span>

                <feather-icon
                  :icon="
                    $vs.rtl
                      ? 'ChevronLeftIcon'
                      : 'ChevronRightIcon'
                  "
                  svg-classes="w-5 h-5 m-1"
                  class="cursor-pointer bg-primary text-white rounded-full"
                  @click="updateMonth(1)"
                />
              </div>
            </div>

            <div class="vx-col sm:w-1/3 w-full flex justify-center">
              <template
                v-for="(view, index) in calendarViewTypes"
              >
                <vs-button
                  v-if="calendarView === view.val"
                  :key="String(view.val) + 'filled'"
                  type="filled"
                  class="p-3 md:px-8 md:py-3"
                  :class="{
                    'border-l-0 rounded-l-none': index,
                    'rounded-r-none':
                      calendarViewTypes.length !==
                      index + 1
                  }"
                  @click="calendarView = view.val"
                >{{ view.label }}</vs-button>
                <vs-button
                  v-else
                  :key="String(view.val) + 'border'"
                  type="border"
                  class="p-3 md:px-8 md:py-3"
                  :class="{
                    'border-l-0 rounded-l-none': index,
                    'rounded-r-none':
                      calendarViewTypes.length !==
                      index + 1
                  }"
                  @click="calendarView = view.val"
                >{{ view.label }}</vs-button>
              </template>
            </div>
          </div>

          <div class="vx-row sm:flex hidden mt-4">
            <div class="vx-col w-full flex">
              <!-- Labels -->
              <div
                class="flex flex-wrap sm:justify-start justify-center"
              >
                <div
                  v-for="(label, index) in labels"
                  :key="index"
                  class="flex items-center mr-4 mb-2"
                >
                  <div
                    class="h-3 w-3 inline-block rounded-full mr-2"
                    :class="'bg-' + label.color"
                  />
                  <span>{{ label.text }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </calendar-view>
    </div>
    <!-- Add Leave -->
    <vs-prompt
      class="calendar-event-dialog"
      title="Add Leave"
      accept-text="Add Leave"
      :active.sync="activePromptAddEvent"
    >
      <vs-input
        v-model="leave_title"
        v-validate="'required'"
        name="event-name"
        class="w-full"
        label-placeholder="Leave Title"
      />
      <div class="my-4">
        <small class="date-label">Start Date</small>
        <datepicker
          v-model="startDate"
          name="start-date"
          :disabled="disabledFrom"
        />
      </div>
      <div class="my-4">
        <small class="date-label">End Date</small>
        <datepicker
          v-model="endDate"
          name="end-date"
        />
      </div>
    </vs-prompt>
  </div>
</template>

<script>
import { CalendarView, CalendarViewHeader } from 'vue-simple-calendar'
require('vue-simple-calendar/static/css/default.css')

import Datepicker from 'vuejs-datepicker'
export default {
  components: {
    CalendarView,
    Datepicker
  },
  data () {
    return {
      users: [],
      userFilter: null,
      queryString: null,
      selectUser: null,
      userRole: null,
      leave_title: '',
      startDate: '',
      endDate: '',
      disabledFrom: false,
      activePromptAddEvent: false,
      showDate: this.thisMonth(1),
      calendarView: 'month',
      calendarViewTypes: [
        {
          label: 'Month',
          val: 'month'
        },
        {
          label: 'Week',
          val: 'week'
        }
      ],

      items: [],
      labels: [
        { text: 'Work', value: 'work', color: 'primary' },
        { text: 'Late', value: 'late', color: 'warning' },
        { text: 'Holiday/Off', value: 'holiday', color: 'danger' }
      ]
    }
  },
  computed: {
    labelColor () {
      return label => {
        if (label === 'work') return 'primary'
        else if (label === 'late') return 'warning'
        else if (label === 'holiday') return 'danger'
      }
    },

    windowWidth () {
      return this.$store.state.windowWidth
    }
  },
  watch: {
    userFilter (userId) {
      this.queryString = {
        user_id: userId
      }
      this.fetchCalendarData()
    }
  },
  mounted () {
    this.fetchUsers()
    this.userRole = JSON.parse(localStorage.getItem('roles'))[0]
  },
  created () {
    this.initialQueryString()
    this.fetchCalendarData()
  },
  methods: {
    addEvent () {
      const obj = {
        leave_title: this.leave_title,
        startDate: this.startDate,
        endDate: this.endDate
      }
    },
    promptAddNewEvent (date) {
      this.disabledFrom = false
      this.addNewEventDialog(date)
    },
    addNewEventDialog (date) {
      this.startDate = date
      this.endDate = date
      this.activePromptAddEvent = true
    },
    openAddNewEvent (date) {
      this.disabledFrom = true
      this.addNewEventDialog(date)
    },
    fetchUsers () {
      this.$vs.loading({
        scale: 0.9
      })
      axios.get(route('admin.users.index')).then(response => {
        this.users = response.data
        this.$vs.loading.close()
      })
    },
    fetchCalendarData () {
      this.$vs.loading({
        scale: 0.9
      })

      axios
        .get(
          route('admin.attendance.calendar', { ...this.queryString })
        )
        .then(response => {
          this.items = response.data
          this.$vs.loading.close()
        })
    },
    updateMonth (val) {
      this.showDate = this.$refs.calendar.getIncrementedPeriod(val)
    },
    thisMonth (d, h, m) {
      const t = new Date()
      return new Date(t.getFullYear(), t.getMonth(), d, h || 0, m || 0)
    },
    initialQueryString () {
      const role = JSON.parse(localStorage.getItem('roles'))[0]
      const user = JSON.parse(localStorage.getItem('admin_user'))
      if (role !== 'Administrator') {
        this.queryString = {
          user_id: user.id
        }
      }
    }
  }
}
</script>

<style lang="scss">
@import "@sass/vuexy/apps/simple-calendar.scss";

.cv-item {
    margin-top: 15px;
    position: absolute;
    white-space: nowrap;
    overflow: hidden;
    background-color: #f7f7f7;
    border-width: 1px;
    direction: ltr;
}
.cv-item.span1 {
    width: calc(14.28571% - 0.3em);
}
</style>
