<template>
  <div id="page-user-view">
    <div id="user-data">
      <vx-card class="mb-base">
        <add-target @target-refresh="fetchTargets" />
        <edit-target
          :is-edit-active="editActive"
          :target="editTarget"
          @close="closeEdit()"
          @target-refresh="fetchTargets"
        />

        <vs-table
          :data="targets"
          pagination
          search
          max-items="10"
        >
          <template slot="thead">
            <vs-th>Title</vs-th>
            <vs-th>Start Month</vs-th>
            <vs-th>End Month</vs-th>
            <vs-th>Year</vs-th>
            <vs-th>Office Branch</vs-th>
            <vs-th>User Target</vs-th>
            <vs-th>Status</vs-th>
            <vs-th>Dashhboard Active</vs-th>
            <vs-th>Actions</vs-th>
          </template>

          <template slot-scope="{ data }">
            <vs-tr
              v-for="(target, indextr) in data"
              :key="indextr"
            >
              <vs-td>
                {{ target.title }}
              </vs-td>
              <vs-td>
                {{ target.start_month }}
              </vs-td>

              <vs-td>
                {{ target.end_month }}
              </vs-td>
              <vs-td>
                {{ target.year }}
              </vs-td>
              <vs-td>
                {{ target.province.name }}
              </vs-td>
              <vs-td>
                {{ target.user_target }}
              </vs-td>
              <vs-td>
                {{ target.status ? 'Active' : 'Inactive' }}
              </vs-td>
              <vs-td>
                {{ target.dashboard_active ? 'Show' : 'Dont Show' }}
              </vs-td>
              <vs-td class="whitespace-no-wrap">
                <feather-icon
                  icon="EditIcon"
                  svg-classes="w-5 h-5 hover:text-primary stroke-current"
                  @click.stop="editTargetForm(target)"
                />
                <!-- <feather-icon icon="TrashIcon" svgClasses="w-5 h-5 hover:text-danger stroke-current" class="ml-2" @click.stop="deleteData(tr.id)" /> -->
              </vs-td>
            </vs-tr>
          </template>
        </vs-table>
      </vx-card>
    </div>
  </div>
</template>

<script>
import AddTarget from './AddTarget.vue'
import EditTarget from './EditTarget.vue'
export default {
  components: { AddTarget, EditTarget },
  data () {
    return {
      editTarget: {},
      editActive: false,
      targets: []
    }
  },
  mounted () {
    this.fetchTargets()
  },
  methods: {
    closeEdit () {
      this.toggleEditTarget(false)
    },
    editTargetForm (data) {
      this.editTarget = data
      this.toggleEditTarget(true)
    },
    toggleEditTarget (val = false) {
      this.editActive = val
    },
    updateTarget () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .post(route('admin.settings.update'), this.form)
        .then(response => {
          if (response.data.status === true) {
            this.ToasterSuccess(response.data.message)
          } else {
            this.ToasterFailed('Something went wrong.')
          }
        })
        .catch(err => {})
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    fetchTargets () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.target.index'))
        .then(resp => {
          this.targets = resp.data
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
