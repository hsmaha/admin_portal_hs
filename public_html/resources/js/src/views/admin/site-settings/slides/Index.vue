<template>
  <div id="page-user-view">
    <div id="user-data">
      <vx-card class="mb-base">

        <AddSlide @slides-refresh="fetchSlides" />
        <vs-table
          pagination
          stripe
          :data="slides"
          :search="true"
        >
          <template slot="thead">
            <vs-th>ID</vs-th>
            <vs-th>Image</vs-th>
            <vs-th>Tab</vs-th>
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
              <vs-td :data="trData.tab">
                {{ trData.tab }}
              </vs-td>
              <vs-td :data="trData.image">
                  <img :src="`/uploads/slides/${trData.image}`" class="w-32" />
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
import AddSlide from './AddSlide.vue'
export default {
  components: {
    AddSlide,
  },
  data () {
    return {
      editActive: false,
      slides: []
    }
  },
  mounted () {
    this.fetchSlides()
  },
  methods: {
    deleteConfirmation (slide) {
      this.slideId = slide.id
      this.$vs.dialog({
        type: 'confirm',
        color: 'danger',
        title: 'Confirm Delete',
        text: 'You are about to delete slide. are you sure?',
        accept: this.deleteSlide,
        acceptText: 'Delete'
      })
    },
    deleteSlide () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .delete(route('admin.slides.destroy', [this.slideId]))
        .then(resp => {
          if (resp.data.status === true) {
            this.ToasterSuccess(resp.data.message)
            this.fetchSlides()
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
    fetchSlides () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.slides.index'))
        .then(resp => {
          this.slides = resp.data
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
