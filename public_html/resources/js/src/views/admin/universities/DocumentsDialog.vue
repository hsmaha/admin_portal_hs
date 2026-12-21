<template>
  <div>
    <vs-popup
      title="MANAGE DOCUMENTS"
      :active.sync="activePrompt"
      @close="closePopup()"
    >
      <vx-card
        ref="filterCard"
        class="user-list-filters mb-4"
      >
        <file-manager
          v-if="fileManager"
          :settings="settings"
        />
      </vx-card>
    </vs-popup>
  </div>
</template>
<script>
export default {
  components: {},
  data () {
    return {
      fileManager: false,
      activePrompt: false,
      universityId: null,
      counselors: [],
      settings: {
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Authorization': `Bearer ${window.localStorage.getItem(
            'token'
          )}`
        },
        baseUrl: `${window.location.origin  }/file-manager`,
        windowsConfig: 1 // overwrite config
      }
    }
  },
  watch: {
    activePrompt () {
      if (this.activePrompt === true) {
      }
    }
  },
  mounted () {
    this.$root.$on('uni-documents', obj => {
      this.activePrompt = true
      this.fetchUniversity(obj.id)

      const params = {
        leftPath: `universities/${  obj.id}`,
        leftDisk: 'public'
      }
      history.pushState(
        {},
        null,
        `${this.$route.path 
        }?${ 
          Object.keys(params)
            .map(key => {
              return (
                `${encodeURIComponent(key) 
                }=${ 
                  encodeURIComponent(params[key])}`
              )
            })
            .join('&')}`
      )

            
    })
  },
  methods: {
    fetchUniversity (universityId) {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.universities.edit', [universityId]))
        .then(response => {
          this.fileManager = true
        })
        .catch(err => {})
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    closePopup () {
      this.fileManager = false
    }
  }
}
</script>
<style lang="scss">
@import "https://use.fontawesome.com/releases/v5.7.0/css/all.css";
@import "https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css";
.btn-group button {
    padding: 0.375rem 0.75rem !important;
}
.con-vs-popup .vs-popup {
    width: 50% !important;
}
.fm {
    height: 400px;
}
.fm-body {
    height: 310px !important;
}
</style>
