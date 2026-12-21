<template>
  <div>
    <div v-if="this.params.data.attachment == 'No Attachment'">No Attachment</div>

    <div v-if="this.params.data.attachment != 'No Attachment'">
      <a href="javascript:void(0)" class="bg-primary text-white p-2" @click="ViewPopop()"
        ><small>View</small></a
      >
    </div>

    <vs-popup title="Payment Details" :active.sync="imgPop">
      <iframe :src="pdfUrl" width="100%" height="600px"></iframe>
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
    };
  },
  mounted() {
    // this.fetchPDF();
  },
  methods: {
    // fetchPDF() {
    //   // Construct the URL for the PDF file
    //   // const baseUrl = 'https://your-laravel-app-url.com/storage/';
    //   this.pdfUrl = "/storage/company_book/" + this.params.data.attachment;
    // },
    ViewPopop() {
      console.log("pop up chala", this.imgPop);
      this.imgPop = true;
      this.pdfUrl = "/storage/company_book/" + this.params.data.attachment;
      console.log("after update", this.imgPop);
      console.log("image", this.params.data.attachment);
    },
  },
};
</script>
