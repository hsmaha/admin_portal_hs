<template>
  <div id="page-user-list">
    <vx-card
      ref="filterCard"
      :filter-card="true"
      action-buttons
      class="user-list-filters mb-4"
      @refresh="resetColFilters"
      @remove="resetColFilters"
    >
      <div class="vx-row">
        <!-- <div
          v-permission="'attendance_display'"
          class="vx-col md:w-1/6 sm:w-1/2 w-full"
        >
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
        </div> -->
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          
                <flat-pickr
                  v-model="date"
                  class="w-full"
                  label="Date"
                  placeholder="Date"
                   @change="filterDateRangeEnquiries"
                 
                />
          <!-- <flat-pickr
            v-model="date"
            :config="pickerConfig"
            class="w-full"
            label="Date"
            placeholder="Date"
            @on-change="filterDateRangeEnquiries"
          /> -->
        </div>
        <!-- <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          
          
    <flat-pickr
      v-model="date"
      
      class="w-full"
      label="Date"
      placeholder="Date"
      @on-change="filterDateRangeEnquiries"
    />
  </div> -->
        <div class="vx-col md:w-1/6 sm:w-1/2 w-full">
          <vs-button @click="resetColFilters()">
            Reset
          </vs-button>
        </div>
      </div>
    </vx-card>
    <div class="vx-row">
      <!-- <div class="vx-col md:w-1/6  mt-4">
        <vs-button
          class="bg-primary-gradient w-full"
          icon-pack="feather"
          icon="icon-calendar"
          :to="{ name: 'admin-attendance-calendar' }"
        >Calendar View</vs-button>
      </div> -->
      <!-- <div class="vx-col md:w-1/6  mt-4">
        <import-daily-dialog
          v-permission="'attendance_import'"
        />
      </div> -->
      <div class="vx-col md:w-1/6  mt-4">
        <import-dialog
          v-permission="'attendance_import'"
          @import-success="fetchAttendanceLogs"
        />
      </div>

      <div class="vx-col md:w-1/6  mt-4">
        <manage-holidays-popup v-permission="'manage_holidays'" />
      </div>
    </div>
    <div class="vx-card p-6 mt-3">
      <!-- <div class="vx-row">
        <div class="vx-col md:w-1/4  mt-4">
          <h3>Total Hours: {{ totalAttendanceHours }}</h3>
        </div>
        <div class="vx-col md:w-1/4  mt-4">
          <h3>Total Leave: {{ totalAbsents }}</h3>
        </div>
      </div> -->
      <vs-table
        :data="attendanceLogs"
        pagination
        search
        max-items="25"
      >
        <template slot="thead">
          <vs-th>Avatar</vs-th>
          <vs-th>ID</vs-th>
          <vs-th>Name</vs-th>
          <vs-th>Date</vs-th>
          <vs-th>Day</vs-th>
          <vs-th>Check In</vs-th>
          <vs-th>Check Out</vs-th>
          <vs-th>Late</vs-th>
          <vs-th>Penalty</vs-th>
          <vs-th>Half Day</vs-th>
          <vs-th>Holiday</vs-th>
          <vs-th>Absent</vs-th>
          <vs-th>Justification</vs-th>

        </template>

        <template slot-scope="{ data }">
          <vs-tr
            v-for="(tr, indextr) in data"
            :key="indextr"
            :state="
              data[indextr].is_absent == true ? 'danger' : null
            "
          >
            <vs-td :data="data[indextr].user">
              <vs-avatar
                v-if="data[indextr].user"
                :src="data[indextr].user.avatar"
                class="flex-shrink-0 mr-2"
                size="30px"
              />
            </vs-td>
            <vs-td :data="data[indextr].attendance_machine_id">
              {{ data[indextr].attendance_machine_id }}
            </vs-td>
            <vs-td :data="data[indextr].name">
              {{ data[indextr].name }}
            </vs-td>
            <vs-td :data="data[indextr].date">
              {{ data[indextr].date }}
            </vs-td>
            <vs-td :data="data[indextr].day">
              {{ data[indextr].day }}
            </vs-td>
            <vs-td :data="data[indextr].check_in">
              {{ data[indextr].check_in }}
            </vs-td>
            <vs-td :data="data[indextr].check_out">
              {{ data[indextr].check_out }}
            </vs-td>
            <vs-td :data="data[indextr].late">
              {{ data[indextr].late }}
            </vs-td>
            <vs-td :data="data[indextr].penalty">
              {{ data[indextr].penalty }}
            </vs-td>
            <vs-td :data="data[indextr].half_days">
              {{ data[indextr].half_days == 1 ? "Yes" : "No"  }}
            </vs-td>
            <vs-td :data="data[indextr].holiday">
              {{ data[indextr].holiday }}
            </vs-td>
            <vs-td :data="data[indextr].is_absent">
              {{ data[indextr].is_absent == true ? "Yes" : "No" }}
            </vs-td>
            <vs-td :data="data[indextr].justify_reason">
              {{ data[indextr].justify_reason}}
            </vs-td>
          </vs-tr>
        </template>
      </vs-table>
    </div>
  </div>
</template>
<script>
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
import ImportDialog from './ImportDialog.vue'
import ImportDailyDialog from './ImportDailyDialog.vue'
import ManageHolidaysPopup from './ManageHolidaysPopup.vue'
import moment from 'moment'

export default {
  components: {
    ImportDialog,
    flatPickr,
    ManageHolidaysPopup,
    ImportDailyDialog
  },
  data () {
    return {
      users: [],
      date: [moment().format('YYYY-MM-DD')],
      totalAttendanceHours: null,
      totalAbsents: 0,
      userFilter: null,
      pickerConfig: {
        mode: 'range',
        dateFormat: 'Y-m-d'
      },
      initialQuery: {
        start_date: moment().format('YYYY-MM-DD')
      },
      attendanceLogs: [],
      queryString: {
        start_date: moment().format('YYYY-MM-DD')
      },
    }
  },
  watch: {
    userFilter (userId) {
      console.log("userFilter watcher called with userId:", userId);
      this.queryString = {
        ...this.queryString,
        user_id: userId
      }
      this.fetchAttendanceLogs()
    }
  },
  created() {
    console.log("created hook called");
    this.initialQueryString()
  },
  methods: {
    fetchUsers () {
      console.log("fetchUsers called");
      this.$vs.loading({ scale: 0.9 })
      axios.get(route('admin.users.index')).then(response => {
        this.users = response.data
        this.$vs.loading.close()
      })
    },
    fetchAttendanceLogs () {
      console.log("fetchAttendanceLogs called with queryString:", this.queryString);
      this.$vs.loading({ scale: 0.9 })

      const queryString = this.$helpers.convertObjectToQueryString(this.queryString);
      axios.get(`/api/admin/attendance/logs?${queryString}`).then(response => {
        this.attendanceLogs = response.data.logs
        // Uncomment and adjust the following lines if necessary
        // this.totalAttendanceHours = response.data.totalAttendaceTime.totalTime
        // this.totalAbsents = response.data.totalAbsents.totalAbsents
      }).finally(() => {
        this.$vs.loading.close()
      })
    },
    resetColFilters () {
      console.log("resetColFilters called");
      this.userFilter = null
      this.date = [moment().format('YYYY-MM-DD')]
      this.initialQueryString()
      this.fetchAttendanceLogs()
      this.$refs.filterCard.removeRefreshAnimation()
    }, 
    filterDateRangeEnquiries (date) {
      console.log("filterDateRangeEnquiries called with date:", date)
      if (date.length >= 1) {
        const start_date = moment(date[0]).format('YYYY-MM-DD')
        console.log("start date set to", start_date)

        this.queryString = {
          ...this.queryString,
          start_date
        }
      }
      this.updateCurrentUrl(this.queryString)
    },
    updateCurrentUrl(params) {
      console.log("updateCurrentUrl called with params:", params);
      this.$router.push(
        {
          query: Object.assign({ ...this.$route.query }, params),
        },
        () => {
          this.fetchAttendanceLogs()
        }
      )
    },
    initialQueryString () {
      console.log("initialQueryString called");
      const start_date = moment(this.date[0]).format('YYYY-MM-DD')
      const role = JSON.parse(localStorage.getItem('roles'))[0]
      const user = JSON.parse(localStorage.getItem('admin_user'))

      if (role === 'Administrator') {
        this.queryString = {
          start_date,
          ...this.queryString
        }
      } else {
        this.queryString = {
          user_id: user.id,
          start_date,
          ...this.queryString
        }
      }
      this.fetchAttendanceLogs()
    }
  }
}
</script>


<style lang="scss">
#page-user-list {
    .user-list-filters {
        .vs__actions {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-58%);
        }
    }
}
.ag-unselectable {
    -webkit-user-select: auto !important;
    -moz-user-select: auto !important;
    -ms-user-select: auto !important;
    user-select: auto !important;
}
.vs-con-table .vs-con-tbody .vs-table--tbody-table .tr-values .vs-table--td {
    padding: 4px 15px !important;
}
</style>
