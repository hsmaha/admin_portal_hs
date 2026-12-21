<template>
  <div>
    <div class="vx-row">
      <div class="vx-col sm:w-1/4 mt-4">
        <vx-card>
          <add-new-entry
            :categories="categories"
            @library-refresh="fetchLibrary()"
          />

          <edit-library
            :categories="categories"
            @library-refresh="fetchLibrary()"
          />
          <vs-divider />

          <div>
            <VuePerfectScrollbar
              :key="$vs.rtl"
              class="todo-scroll-area"
              :settings="settings"
            >
              <h6 class="font-bold mb-4">
                Category
              </h6>

              <div>
                <ul>
                  <li
                    v-for="item in categories"
                    :key="item.id"
                    class="flex items-center cursor-pointer py-1"
                  >
                    <vs-radio
                      v-model="categoryRadio"
                      :vs-value="item.id"
                      @change="filterLibraryData"
                    >{{ item.name }}</vs-radio>
                  </li>
                </ul>
              </div>
            </VuePerfectScrollbar>
          </div>
          <vs-button
            class="mt-4 mr-2 shadow-lg"
            type="gradient"
            color="#7367F0"
            size="small"
            gradient-color-secondary="#CE9FFC"
            @click="resetList()"
          >Reset</vs-button>
        </vx-card>
      </div>
      <div class="vx-col sm:w-3/4  mt-4">
        <div class="vx-row">
          <div
            v-for="item in itemsAll"
            :key="item.id"
            class="vx-col w-full sm:w-1/3 lg:w-1/3 mb-base"
          >
            <vx-card class="library-item">
              <div slot="no-body">
                <img
                  :src="`/uploads/library/${item.picture}`"
                  alt="content-img"
                  class="responsive card-img-top library-img"
                >
              </div>
              <h6
                v-if="item.university"
                class="mb-2 font-bold"
              >
                {{ item.university.title }}
              </h6>
              <p
                v-if="item.country"
                class="font-bold"
              >
                {{ item.country.name }}
              </p>
              <vs-divider />
              <div
                class="flex justify-between flex-wrap font-bold"
              >
                <span>
                  <p class="text-base m-0">
                    {{ item.library_title }}
                  </p>
                  <p class="text-gry m-0">
                    {{ item.deadline | formatDate }}
                  </p>
                </span>
                <span>
                  <p
                    v-show="item.category_id == 1"
                    class="text-base m-0"
                  >
                    {{ item.amount_or_percentage }}
                  </p>
                  <p
                    v-show="item.category_id == 10"
                    class="text-base m-0"
                  >
                    {{ item.test_price }}
                  </p>
                  <p
                    v-show="
                      [1, 3].includes(item.category_id)
                    "
                    class="text-base m-0"
                  >
                    {{ item.program }}
                  </p>
                </span>
              </div>
              <div class="flex justify-between flex-wrap">
                <vs-button
                  class="mt-4 mr-2 shadow-lg"
                  type="gradient"
                  color="#7367F0"
                  size="small"
                  gradient-color-secondary="#CE9FFC"
                  @click="
                    $router.push({
                      name:
                        'admin-central-library-details',
                      params: { id: item.id }
                    })
                  "
                >Details</vs-button>
                <vs-button
                  class="mt-4 mr-2 shadow-lg"
                  type="gradient"
                  color="#7367F0"
                  size="small"
                  gradient-color-secondary="#CE9FFC"
                  @click="editLibrary(item.id)"
                >Edit</vs-button>
                <vs-button
                  class="mt-4"
                  type="border"
                  color="#b9b9b9"
                  size="small"
                  @click="confirmDeleteRecord(item)"
                >Remove</vs-button>
              </div>
            </vx-card>
          </div>
        </div>
        <div
          v-if="pagination"
          class="btn-group ml-4"
        >
          <span
            v-for="(link, index) in pagination.links"
            :key="index"
          >
            <vs-button
              v-if="link.active"
              :disabled="!link.active"
              class="ml-2"
              @click="gotoPreviousPage(link.url)"
            >{{ link.label }}</vs-button>
            <vs-button
              v-if="!link.active"
              class="ml-2"
              @click="gotoNextPage(link.url)"
            >{{ link.label }}</vs-button>
          </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import AddNewEntry from './AddLibrary.vue'
import EditLibrary from './EditLibrary.vue'
export default {
  components: {
    AddNewEntry,
    EditLibrary,
    VuePerfectScrollbar
  },
  data () {
    return {
      categoryRadio: false,
      page: 1,
      selectCategory: null,
      selectItem: null,
      settings: {
        maxScrollbarLength: 120,
        wheelSpeed: 0.3
      },
      categories: [
        {
          id: 1,
          name: 'Scholarships'
        },
        {
          id: 2,
          name: 'No IELTS & University Interview'
        },
        {
          id: 3,
          name: 'No GRE,GMAT & SAT'
        },
        {
          id: 4,
          name: '2.3+ CGPA USA Program'
        },
        {
          id: 5,
          name: 'No Experience MBA'
        },
        {
          id: 6,
          name: 'Visa Apply Charges'
        },
        {
          id: 7,
          name: 'Visa Documents Check List'
        },
        {
          id: 8,
          name: 'MBBS & Density'
        },
        {
          id: 9,
          name: 'Bar at Law (GDL)'
        },
        {
          id: 10,
          name: 'Other Test'
        }
      ],
      itemsAll: [],
      pagination: [],

      // Filter Sidebar
      isFilterSidebarActive: true,
      clickNotClose: true,
      currentItemView: 'item-grid-view'
    }
  },
  computed: {
    toValue () {
      return (value, range) => [
        value.min !== null ? value.min : range.min,
        value.max !== null ? value.max : range.max
      ]
    },
    windowWidth () {
      return this.$store.state.windowWidth
    }
  },
  watch: {
    windowWidth () {
      this.setSidebarWidth()
    }
  },
  created () {
    this.setSidebarWidth()
  },
  mounted () {
    this.fetchLibrary()
  },
  methods: {
    gotoPreviousPage (pageLink) {
      const url = new URL(pageLink)
      const pageNo =  url.searchParams.get('page')
      this.page = pageNo
      this.fetchLibrary()
    },
    gotoNextPage (pageLink) {
      const url = new URL(pageLink)
      const pageNo =  url.searchParams.get('page')
      this.page = pageNo
      this.fetchLibrary()
    },
    resetList () {
      this.selectCategory = null
      this.categoryRadio = false
      this.fetchLibrary()
    },
    filterLibraryData (ev) {
      this.selectCategory = ev.target.value
      this.fetchLibrary()
    },
    editLibrary (id) {
      this.$root.$emit('edit-library', {
        id
      })
    },
    confirmDeleteRecord (item) {
      this.selectItem = item
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Delete',
        text: 'You are about to delete a record, This actions is parmanent.',
        accept: this.deleteRecord,
        acceptText: 'Delete'
      })
    },
    deleteRecord () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .delete(route('admin.library.destroy', [this.selectItem.id]))
        .then(resp => {
          if (resp.data.status === true) {
            this.ToasterSuccess(resp.data.message)
            const index = this.itemsAll.indexOf(this.selectItem)
            this.itemsAll.splice(index, 1)
          } else {
            this.ToasterFailed('Something went wrong.')
          }
          this.$vs.loading.close()
        })
        .catch(err => {
          this.ToasterFailed(err.response.data.message)
          this.$vs.loading.close()
        })
    },
    fetchLibrary () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.library.index'), {
          params: {
            category_id: this.selectCategory,
            page: this.page
          }
        })
        .then(response => {
          this.itemsAll = response.data.data
          this.pagination = response.data.meta
          this.$vs.loading.close()
        })
    },
    setSidebarWidth () {
      if (this.windowWidth < 992) {
        this.isFilterSidebarActive = this.clickNotClose = false
      } else {
        this.isFilterSidebarActive = this.clickNotClose = true
      }
    },
    ToasterSuccess (message) {
      this.$vs.notify({
        title: 'Success',
        text: message,
        color: 'success',
        iconPack: 'feather',
        position: 'bottom-center',
        icon: 'icon-check-circle'
      })
    },
    ToasterFailed (message) {
      this.$vs.notify({
        title: 'Failed',
        text: message,
        color: 'danger',
        iconPack: 'feather',
        position: 'bottom-center',
        icon: 'icon-alert-circle'
      })
    }
  }
}
</script>

<style lang="scss">
.library-img {
    height: 150px;
    object-fit: cover;
}
.library-item {
    height: 360px;
}
</style>
