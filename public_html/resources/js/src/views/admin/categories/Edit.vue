<template>
  <div class="vx-row">
   
    <div
      v-permission="'categories_edit_action'"
      class="vx-col sm:w-1/2 "
    >
      <vs-button
        style="display: inline-flex"
        icon-pack="feather"
        icon="icon-arrow-left"
        to="/admin/categories"
      >Back to Categories</vs-button>
      <vx-card class="mt-4">
        <ValidationObserver ref="form">
          <form @keyup.enter="saveCategory()">
            <div class="vx-row">
              <div class="vx-col sm:w-1/1 w-full mt-4">
                <ValidationProvider
                  v-slot="{ errors }"
                  name="Title"
                  rules="required"
                  vid="title"
                >
                  <vs-input
                    v-model="title"
                    class="w-full"
                    label="Category Title"
                  />
                  <span class="text-danger text-sm">{{ errors[0] }}</span>
                </ValidationProvider>
              </div>
            </div>

            <div class="vx-row">
              <div class="vx-col sm:w-1/1 w-full mt-4">
                <vs-select
                  v-model="parent_category_id"
                  class="w-full select-large"
                  label="Select Category"
                  placeholder="Select Category"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(item, index) in categories"
                    :key="index"
                    :value="item.id"
                    :text="item.title"
                    class="w-full"
                  />
                </vs-select>
              </div>
            </div>
            <div class="vx-row">
              <div class="vx-col w-full">
                <div class="mt-8 flex flex-wrap items-center justify-end">
                  <vs-button
                    class="button-with-loading vs-con-loading__container"
                    @click.prevent="saveCategory()"
                  >Update Category</vs-button>
                  <vs-button
                    class="ml-4"
                    type="border"
                    color="warning"
                    @click="clearFields"
                  >Reset</vs-button>
                </div>
              </div>
            </div>
          </form>
        </ValidationObserver>
      </vx-card>
    </div>
    <not-authorized v-permission:unless="'categories_edit_action'" />

  </div>
</template>
<script>
export default {
  data () {
    return {
      activePrompt: false,
      title: null,
      parent_category_id: null,
      categories: []
    }
  },

  created () {
    this.fetchCategory()
    this.fetchCategories()
  },

  methods: {
    saveCategory () {
      this.$vs.loading({
        container: '.button-with-loading',
        scale: 0.45
      })
      this.$refs.form.validate().then(success => {
        if (!success) {
          this.$vs.loading.close('.button-with-loading > .con-vs-loading')
          return
        }
        axios
          .put(route('admin.categories.update', this.$route.params.id), {
            title: this.title,
            parent_id: this.parent_category_id
          })
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.$emit('categoriesaved')
            } else {
              this.ToasterFailed('Something went wrong.')
            }
          })
          .catch(error => {
            if (error.response.status === 422) {
              this.$refs.form.setErrors(error.response.data.errors)
            }
            this.ToasterFailed(error.response.data.message)
          })
          .finally(() => {
            this.$vs.loading.close('.button-with-loading > .con-vs-loading')
          })
      })
    },
    fetchCategories () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.categories.index'))
        .then(response => {
          this.categories = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    clearFields () {
      this.title = null
      this.parent_category_id = null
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
    },
    fetchCategory () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.categories.show', this.$route.params.id))
        .then(resp => {
          this.title = resp.data.title
          this.parent_category_id = resp.data.parent_id
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    }
  }
}
</script>
