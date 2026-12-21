<template>
  <div>
    <div v-if="this.params.data.attachment == 'No Attachment'">No Attachment</div>

    <div v-if="this.params.data.attachment != 'No Attachment'">
      <a href="javascript:void(0)" class="bg-primary text-white p-2" @click="ViewPopop()"
        ><small>View</small></a
      >
    </div>

    <vs-popup title="Payment Details" :active.sync="imgPop">
      <div>
        <template v-if="isPdf">
          <embed
            :src="this.selectedImage"
            type="application/pdf"
            width="100%"
            height="600px"
          />
        </template>

        <template v-else-if="isImage">
          <img
            :key="this.selectedImage"
            :src="this.selectedImage"
            alt="Preview"
            style="max-width: 100%; height: auto; display: block"
          />
        </template>

        <p v-else>Unsupported file format</p>
      </div>
    </vs-popup>
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";

export default {
  name: "ImagePopup",
  data() {
    return {
      imgPop: false,
      file: "",
      showPreview: false,
      showImage: true,
      imagePreview: "",
      SsPreview: "",
      selectedImage: null,
      updateEv: false,
    };
  },
  computed: {
    isPdf() {
      return this.selectedImage?.toLowerCase().endsWith(".pdf");
    },
    isImage() {
      const imageExtensions = [".jpg", ".jpeg", ".png", ".gif", ".webp", ".svg"];
      return imageExtensions.some((ext) =>
        this.selectedImage?.toLowerCase().endsWith(ext)
      );
    },
  },
  methods: {
    ViewPopop() {
      console.log("pop up chala", this.imgPop);
      this.imgPop = true;
      this.selectedImage = "/storage/interview_history/" + this.params.data.attachment;
      console.log("after update", this.imgPop);
      console.log("image", this.params.data.attachment);
      console.log("imagef", this.selectedImage);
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
div.container img {
  max-width: 200px;
  max-height: 200px;
}
</style>
