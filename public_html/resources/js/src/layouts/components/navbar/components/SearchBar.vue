<template>
  <div class="flex">
    <div
      v-show="showFullSearch"
      class="search-full-container w-full h-full absolute left-0 top-0"
      :class="{ flex: showFullSearch }"
    >
      <vx-auto-suggest
        ref="navbarSearch"
        :auto-focus="showFullSearch"
        :data="searchData"
        search_key="title"
        background-overlay
        class="w-full"
        input-classses="w-full vs-input-no-border vs-input-no-shdow-focus"
        icon="SearchIcon"
        placeholder="Full Search..."
        @input="searchQuery"
        @selected="selected"
        @closeSearchbar="closeFullSearch()"
      >
        <template #group="{ group_name }">
          <p class="font-semibold text-primary m-0">
            {{ group_name }}
          </p>
        </template>

        <!-- Enquiry Suggestion -->
        <template #Enquiry="{ suggestion }">
          <div
            class="flex items-end leading-none py-1"
            @click="viewEnquiry(suggestion)"
          >
            <feather-icon
              icon="EyeIcon"
              svg-classes="h-5 w-5"
              class="mr-4"
            />
            <span class="mt-1">{{ suggestion.id }} {{ suggestion.name }} {{ suggestion.mobile_number }} -
              ({{ processStatus(suggestion.process_status,suggestion) }}) -
              <span v-if="suggestion.user">({{ suggestion.user.name }})</span>
            </span>
          </div>
        </template>

        <!-- User Suggestion -->
        <template #User="{ suggestion }">
          <div
            class="flex items-end leading-none py-1"
            @click="viewUser(suggestion.id)"
          >
            <feather-icon
              icon="UsersIcon"
              svg-classes="h-5 w-5"
              class="mr-4"
            />
            <span class="mt-1">({{ suggestion.id }}) {{ suggestion.name }} {{ suggestion.sur_name }} ({{
              suggestion.designation
            }})
            </span>
          </div>
        </template>

        <!-- Application Suggestion -->
        <template #Application="{ suggestion }">
          <div class="flex items-end leading-none py-1">
            <feather-icon
              icon="MapInIcon"
              svg-classes="h-5 w-5"
              class="mr-4"
            />
            <span class="mt-1">({{ suggestion.id }})
              <template v-if="suggestion.enquiry">{{ suggestion.enquiry.name ? suggestion.enquiry.name : '' }} </template>({{ suggestion.program }}) {{ suggestion.program_study }} ({{
                suggestion.status
              }})
            </span>
          </div>
        </template>

        <!-- No Items Slot -->
        <template #noResult="{}">
          <div class="flex items-center">
            <feather-icon
              icon="InfoIcon"
              svg-classes="h-5 w-5"
              class="mr-4"
            />
            <span>No results found.</span>
          </div>
        </template>
      </vx-auto-suggest>

      <div class="absolute right-0 h-full z-50">
        <feather-icon
          icon="XIcon"
          class="px-4 cursor-pointer h-full close-search-icon"
          @click="showFullSearch = false"
        />
      </div>
    </div>
    <feather-icon
      icon="SearchIcon"
      class="cursor-pointer navbar-fuzzy-search mr-4"
      @click="showFullSearch = true"
    />
  </div>
</template>

<script>
import VxAutoSuggest from '@/components/vx-auto-suggest/VxAutoSuggest.vue'
import throttle from 'lodash/throttle'
export default {
  components: {
    VxAutoSuggest
  },
  data () {
    return {
      searchData: {},
      showFullSearch: false
    }
  },
  methods: {
    closeFullSearch () {
      this.showFullSearch = false
      this.searchData = {}
    },
    processStatus (processStatus, enquiry) {
      if (processStatus === 'target') {
        return `In Targets - Tab ${  enquiry.target_status}`
      } else if (processStatus === 'None') {
        return 'In Master Leads'
      } else if (processStatus === 'trashed') {
        return 'In Trashed Leads'
      } else if (processStatus === 'visa-center') {
        return `In Visa Center - Status ${  enquiry.visa_status}`
      }
    },
    viewUser (id) {
      const routeData = this.$router.resolve({
        name: 'admin-users-view',
        params: {
          id
        }
      })
      window.open(routeData.href, '_blank')
    },
    viewEnquiry (enquiry) {
      let routeName = ''
      if (enquiry.process_status === 'target') {
        routeName = 'admin-view-target'
      } else {
        routeName = 'admin-view-enquiry'
      }
      const routeData = this.$router.resolve({
        name: routeName,
        params: {
          id: enquiry.id
        },
        query: {
          leftPath: `applications/${  enquiry.id}`,
          leftDisk: 'public'
        }
      })
      window.open(routeData.href, '_blank')
    },
    selected (item) {
    },
    searchQuery: throttle(function (query)  {
      axios
        .get(route('admin.full.search', { search_query: query }))
        .then(res => {
          this.searchData = res.data
        })
        .catch(err => {
          console.log(err)
        })
        .finally(() => {})
    }, 500)
  }
}
</script>
