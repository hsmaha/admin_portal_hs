<template>
  <div>
    <div v-if="this.params.data.target_update">
      <a href="javascript:void(0)" class="bg-warning text-white p-2" @click="ViewPopop()"
        ><small>View</small></a
      >
    </div>
    <div v-else>
      <a href="javascript:void(0)" class="bg-primary text-white p-2" @click="ViewPopop()"
        ><small>Add</small></a
      >
    </div>

    <vs-popup title="Target Update" :active.sync="imgPop">
      <div class="vx-row mb-6 mt-4">
        <div class="vx-col w-full">
          <ValidationProvider v-slot="{ errors }" name="Body" rules="required" vid="body">
            <div class="textarea-container">
              <textarea
                v-model="textareaContent"
                class="custom-textarea"
                placeholder="Write something..."
                maxlength="500"
              ></textarea>
              <div class="character-counter-div">
                <span class="text-danger text-sm">{{ errors[0] }}</span>
                <span class="character-counter">{{ textareaContent.length }} / 500</span>
              </div>
            </div>
            <div class="vx-row">
              <div class="vx-col w-full">
                <div class="mt-8 flex flex-wrap items-center justify-end">
                  <vs-button
                    class="button-with-loading vs-con-loading__container"
                    @click.prevent="UpdateStatus()"
                    >Update</vs-button
                  >
                </div>
              </div>
            </div>
            <!-- <span class="text-danger text-sm">{{ errors[0] }}</span> -->
          </ValidationProvider>
        </div>
      </div>
    </vs-popup>
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";

export default {
  name: "filePopup",
  data() {
    return {
      imgPop: false,
      pdfUrl: "",
      editorData: "<p>Type your content here!</p>",
      textareaContent: "",
    };
  },
  mounted() {
    // this.fetchPDF();
  },
  methods: {
    ViewPopop() {
      console.log("pop up chala", this.imgPop);
      this.imgPop = true;
      this.textareaContent = this.params.data.target_update;
    },
    UpdateStatus() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/updateStatus`, {
          enquiry_id: this.params.data.id,
          target_status: this.textareaContent,
        })
        .then((response) => {
          console.log("respt", response.data.status);

          if (response.data.status == 200) {
            this.imgPop = false;
            this.$root.$emit("targettab-status");
            this.ToasterSuccess(response.data.message);
          } else {
            this.ToasterFailed("Something went wrong.");
          }
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    ToasterSuccess(message) {
      this.$vs.notify({
        title: "Success",
        text: message,
        color: "success",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-check-circle",
      });
    },
    ToasterFailed(message) {
      this.$vs.notify({
        title: "Failed",
        text: message,
        color: "danger",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-alert-circle",
      });
    },
  },
};
</script>
<style>
.custom-textarea {
  width: 100%;
  min-height: 100px; /* Adjust height as needed */
  resize: vertical; /* Allows resizing */
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 5px;
  font-size: 14px;
}

.textarea-container {
  width: 100%;
}
</style>
