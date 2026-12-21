<template>
  <div>
    <vs-popup
      title="Edit Post"
      :active.sync="activePromptForPost"
    >
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Title"
                rules="required"
                vid="title"
              >
                <vs-input
                  v-model="form.title"
                  class="w-full"
                  label="Post Title"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Tags"
                rules="required"
                vid="tags"
              >
                <label class="text-sm">Tags</label>
                <v-select
                  v-model="form.tags"
                  placeholder="Tags"
                  multiple
                  label="name"
                  :close-on-select="false"
                  :options="tagsOptions"
                  :dir="$vs.rtl ? 'rtl' : 'ltr'"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4 ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Excerpt"
                rules="required"
                vid="excerpt"
              >
                <label class="text-sm">Post Excerpt</label>
                <vs-textarea
                  v-model="form.excerpt"
                  type="text"
                  class="w-full"
                  label="Post Excerpt"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full">
              <label class="text-sm">Post Status</label>
              <vs-switch
                v-model="form.published"
                style="width:90px;"
              >
                <span slot="on">Published</span>
                <span slot="off">Not Published</span>
              </vs-switch>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <div class="con-input-upload">
                <input
                  type="file"
                  accept="image/*"
                  @change="successUpload"
                >
                <span class="text-input">
                  Upload Post Thumbnail Image
                </span>
              </div>

              <div
                v-if="form.featured_image"
                class="con-upload"
              >
                <div class="con-img-upload">
                  <div class="img-upload">
                    <button
                      type="button"
                      class="btn-x-file"
                      @click="form.featured_image = null"
                    >
                      <i
                        translate="translate"
                        class="material-icons notranslate"
                      >
                        clear
                      </i>
                    </button>
                    <img
                      v-if="feature_image_pre"
                      :src="feature_image_pre"
                      alt=""
                    >
                    <img
                      :src="
                        '/storage/' +
                          form.featured_image
                      "
                      alt=""
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="vx-row mb-6 mt-4">
            <div class="vx-col w-full ">
              <ValidationProvider
                v-slot="{ errors }"
                name="Body"
                rules="required"
                vid="body"
              >
                <label class="text-sm">Body</label>
                <ckeditor
                  id="post_editor"
                  v-model="form.body"
                  :config="editorConfig"
                  tag-name="textarea"
                  editor-url="https://cdn.ckeditor.com/4.15.0/full/ckeditor.js"
                />
                <span class="text-danger text-sm">{{
                  errors[0]
                }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div
                class="mt-8 flex flex-wrap items-center justify-end"
              >
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="updatePost()"
                >Update Post</vs-button>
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
    </vs-popup>
  </div>
</template>

<script>
import vSelect from 'vue-select'
import CKEditor from 'ckeditor4-vue'

export default {
  components: {
    ckeditor: CKEditor.component,
    vSelect
  },
  data () {
    return {
      editorConfig: {
        uploadUrl:
                    '/ckfinder/connector?command=QuickUpload&type=Files&responseType=json',
        filebrowserBrowseUrl: '/ckfinder/browser',
        filebrowserImageBrowseUrl: '/ckfinder/browser?type=Images',
        filebrowserUploadUrl:
                    '/ckfinder/connector?command=QuickUpload&type=Files',
        filebrowserImageUploadUrl:
                    '/ckfinder/connector?command=QuickUpload&type=Images'
      },
      activePromptForPost: false,
      tagsOptions: [],
      feature_image_pre: null,
      postId: null,
      imageChanged: false,
      form: {
        title: null,
        excerpt: null,
        published: true,
        meta: null,
        featured_image: null,
        body: null,
        tags: []
      }
    }
  },
  watch: {},
  created () {
    this.fetchTags()
  },
  mounted () {
    this.$root.$on('edit-post', obj => {
      this.activePromptForPost = true
      this.postId = obj.id
      this.fetchPost()
    })
    this.$root.$on('tagsaved', obj => {
      this.fetchTags()
    })
  },

  methods: {
    clearFields () {
      this.$nextTick(() => {
        this.form.title = null
        this.form.excerpt = null
        this.form.published = true
        this.feature_image_pre = null
        this.form.featured_image = null
        this.form.body = null
        this.form.tags = []
      })
    },

    fetchTags () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.tags.index'))
        .then(response => {
          this.tagsOptions = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    fetchPost () {
      this.$vs.loading({
        scale: 0.9
      })
      axios
        .get(route('admin.posts.show', { id: this.postId }))
        .then(response => {
          this.form = response.data
        })
        .finally(() => {
          this.$vs.loading.close()
        })
    },
    successUpload (input) {
      if (input.target.files && input.target.files[0]) {
        const reader = new FileReader()
        reader.onload = e => {
          this.feature_image_pre = e.target.result
          this.form.featured_image = input.target.files[0]
        }
        reader.readAsDataURL(input.target.files[0])
        this.imageChanged = true
      }
    },
    updatePost () {
      this.$vs.loading({
        container: '.button-with-loading',
        scale: 0.45
      })
      this.$refs.form.validate().then(success => {
        if (!success) {
          this.$vs.loading.close(
            '.button-with-loading > .con-vs-loading'
          )
          return
        }

        const rawData = JSON.stringify(this.form)
        const formData = new FormData()
        if (
          typeof this.form.featured_image !== 'undefined' &&
                    this.form.featured_image !== null && this.imageChanged === true
        ) {
          formData.append(
            'featured_image',
            this.form.featured_image,
            this.form.featured_image.name
          )
        }
        formData.append('data', rawData)
        formData.append('_method', 'PATCH')
        axios
          .post(
            route('admin.posts.update', { id: this.postId }),
            formData
          )
          .then(response => {
            if (response.data.status) {
              this.ToasterSuccess(response.data.message)
              this.$emit('post-updated')
              this.feature_image_pre = null
              this.form = response.data.post
            } else {
              this.ToasterFailed('Something went wrong.')
            }
          })
          .catch(error => {
            if (error.response.status === 422) {
              this.$refs.form.setErrors(
                error.response.data.errors
              )
            }
            this.ToasterFailed(error.response.data.message)
          })
          .finally(() => {
            this.$vs.loading.close(
              '.button-with-loading > .con-vs-loading'
            )
          })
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
<style lang="scss">
.con-input-upload {
    height: 2.5rem;
    padding: 0px;
    margin: 0px;
    width: 100%;
}
.con-img-upload {
    padding: 0px;
    margin: 0px;
}
.vs-popup {
    width: 800px !important;
}
</style>
