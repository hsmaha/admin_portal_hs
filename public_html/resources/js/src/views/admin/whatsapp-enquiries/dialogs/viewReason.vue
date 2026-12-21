<template>
  <div>
    <div>
      <a href="javascript:void(0)" class="bg-primary text-white p-2" @click="ViewPopop()"
        ><small>View</small></a
      >
    </div>

    <vs-popup title="Reason" :active.sync="imgPop">
      <div>
        <div class="container">
          <div class="large-12 medium-12 small-12 cell text-center">
            <div>
              {{ this.params.data.reason }}
            </div>
          </div>
        </div>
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
  methods: {
    ViewPopop() {
      console.log("pop up chala", this.imgPop);
      this.imgPop = true;
      this.selectedImage = "/storage/payments/" + this.params.data.img;
      console.log("after update", this.imgPop);
      console.log("image", this.params.data.img);
    },
  },
};
</script>
