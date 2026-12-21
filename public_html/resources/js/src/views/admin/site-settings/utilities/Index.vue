<template>
  <div id="page-user-view">
    <div id="user-data">
      <vx-card class="mb-base">
        <edit-utility
          :edit-active="editActive"
          :edit-data="editData"
          @utilities-refresh="fetchUtilities"
          @close="closeEditUtility()"
        />

        <add-utility @utilities-refresh="fetchUtilities" />
        <vs-table
          pagination
          stripe
          :data="utilities"
          :search="true"
        >
          <template slot="thead">
            <vs-th>ID</vs-th>
            <vs-th>Title</vs-th>
            <vs-th>Actions</vs-th>
          </template>

          <template slot-scope="{ data }">
            <vs-tr
              v-for="(trData, index) in data"
              :key="index"
            >
              <vs-td :data="trData.id">
                {{ trData.id }}
              </vs-td>

              <vs-td :data="trData.title">
                {{ trData.title }}
              </vs-td>
              <vs-td :data="trData.id">
                <div class="inline-flex">
                  <vs-button
                    color="danger"
                    type="flat"
                    icon-pack="feather"
                    icon="icon-trash"
                    @click.stop="deleteConfirmation(trData)"
                  />
                  <vs-button
                    color="danger"
                    type="flat"
                    icon-pack="feather"
                    icon="icon-edit"
                    @click.stop="editDataForm(trData)"
                  />
                </div>
              </vs-td>
            </vs-tr>
          </template>
        </vs-table>
      </vx-card>
    </div>
  </div>
</template>

<script>
import AddUtility from './AddUtility.vue'
import EditUtility from './EditUtility.vue'
export default {
  components: {
    AddUtility,
    EditUtility
  },
  data () {
    return {
      editActive: false,
      editData: null,
      utilityId: 0,
      utilities: []
    }
  },
  mounted () {
    this.fetchUtilities()
  },
  methods: {
    deleteConfirmation (utility) {
      this.utilityId = utility.id
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Delete',
        text: 'You are about to delete Utility. This Action is irreversible',
        accept: this.deleteRecord,
        acceptText: 'Delete'
      })
    },
    deleteRecord () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .delete(route('admin.utilities.destroy', [this.utilityId]))
        .then(resp => {
          if (resp.data.status === true) {
            this.ToasterSuccess(resp.data.message)
            this.fetchUtilities()
          } else {
            this.ToasterFailed('Something went wrong.')
          }
          this.$vs.loading.close()
        })
        .catch(err => {
          this.$vs.loading.close()
          this.ToasterFailed(err.response.data.message)
        })
    },
    closeEditUtility () {
      this.editActive = false
    },
    editDataForm (data) {
      this.editData = data
      this.toggleEditTarget(true)
    },
    toggleEditTarget (val = false) {
      this.editActive = val
    },
    fetchUtilities () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.utilities.index'))
        .then(resp => {
          this.utilities = resp.data
        })
        .catch(error => {
          this.ToasterFailed(error.response.data.message)
        })
        .finally(() => {
          this.$vs.loading.close()
        })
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
