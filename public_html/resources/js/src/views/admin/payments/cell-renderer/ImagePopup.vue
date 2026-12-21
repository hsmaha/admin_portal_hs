<template>
  <div>
    <div v-if="this.params.data.img == 'no image'">
      <a href="javascript:void(0)" class="bg-primary text-white p-2" @click="ViewPopop()"
        ><small>Upload</small></a
      >
    </div>

    <div v-if="this.params.data.img != 'no image'">
      <a href="javascript:void(0)" class="bg-primary text-white p-2" @click="ViewPopop()"
        ><small>View</small></a
      >
    </div>

    <vs-popup title="Payment Details" :active.sync="imgPop">
      <div v-if="this.params.data.img == 'no image'">
        <div class="container">
          <div class="large-12 medium-12 small-12 cell text-center">
            <div>
              <img v-bind:src="imagePreview" v-show="showPreview" />
            </div>
            <!-- <label
              >File Preview -->
            <div v-if="this.showPreview == false">
              <div style="padding-top: 50px; padding-bottom: 50px; margin-bottom: 10px">
                No Image
              </div>
              <vs-button @click="chooseFiles()">Upload Screenshot</vs-button>
            </div>
            <input
              type="file"
              id="file"
              ref="file"
              v-on:change="handleFileUpload()"
              style="display: none"
            />
            <!-- <input
              type="file"
              id="file"
              ref="file"
              accept="image/*"
              v-on:change="handleFileUpload()"
            /> -->
            <!-- </label> -->
            <button
              v-if="showPreview == true"
              v-on:click="removeFile()"
              style="
                padding: 12px 25px;
                background-color: #990000;
                border-radius: 4%;
                color: white;
                border: none;
              "
            >
              Remove
            </button>
            <vs-button v-if="showPreview == true" v-on:click="submitFile()"
              >Submit</vs-button
            >
          </div>
        </div>

        <!-- <div style="padding-top: 50px; padding-bottom: 50px; margin-bottom: 10px">
          No Image
        </div>
         <label for="upload"> 
        <vs-button @click="chooseFiles()">Upload Screenshot</vs-button>
        <input type="file" id="selectedFile" style="display: none" /> -->
        <!-- </label> -->
      </div>
      <div class="text-center" v-if="this.params.data.img != 'no image'">
        <!-- <div>
          <img v-bind:src="SsPreview" v-show="showImage" />
        </div> -->
        <div v-if="this.updateEv == false">
          <div>
            <img
              :src="'/storage/payments/' + this.params.data.img"
              height="50%"
              width="50%"
            />
            <!-- <img :src="selectedImage" alt="Selected Image" height="50%" width="50%" /> -->
            <!-- <img v-bind:src="SsPreview" v-show="showImage" /> -->
            <!-- <img :src="'/storage/payments/' + this.params.data.img" height="100%" width="100%"/> -->
          </div>
          <div>
            <vs-button v-on:click="UpdateImage()">Update</vs-button>
            <input
              type="file"
              id="update"
              ref="update"
              v-on:change="handleFileChange()"
              style="display: none"
            />
          </div>
        </div>
        <div v-else="this.updateEv == true">
          <div>
            <img :src="selectedImage" alt="Selected Image" height="50%" width="50%" />
          </div>
          <div>
            <button
              v-on:click="removeUpdFile()"
              style="
                padding: 12px 25px;
                background-color: #990000;
                border-radius: 4%;
                color: white;
                border: none;
              "
            >
              Remove
            </button>
            <vs-button v-on:click="PaymentEv()">Submit Update</vs-button>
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
    PaymentEv() {
      this.$vs.loading({
        scale: 0.9,
      });

      let formData = new FormData();
      formData.append("image", this.SsPreview);
      axios
        .post(`/api/admin/payEvidence/${this.params.data.id}`, formData, {
          headers: {
            "Content-Type": "multipart/form-data",
          },
        })
        .then((response) => {
          console.log("1", response.data.message);
          if (response.data.message) {
            this.$vs.loading.close();
            this.ToasterSuccess(response.data.message);
            this.$root.$emit("image-upload");
            this.imgPop = false;
          } else {
            this.$vs.loading.close();
            this.ToasterFailed("Something went wrong.");
          }
        })
        .catch(function () {
          this.ToasterFailed("Something went wrong.");
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    ViewPopop() {
      console.log("pop up chala", this.imgPop);
      this.imgPop = true;
      this.selectedImage = "/storage/payments/" + this.params.data.img;
      console.log("after update", this.imgPop);
      console.log("image", this.params.data.img);
    },
    chooseFiles() {
      let fileInputElement = this.$refs.file;
      fileInputElement.click();
      // document.getElementById("file").click();
    },
    removeUpdFile() {
      this.selectedImage = null;
      this.updateEv = false;
    },
    removeFile() {
      this.showPreview = false;
    },
    UpdateImage() {
      let fileInput = this.$refs.update;
      fileInput.click();
    },

    handleFileChange(event) {
      // const file = this.$refs.update.files[0];
      this.SsPreview = this.$refs.update.files[0];
      this.selectedImage = URL.createObjectURL(this.SsPreview);
      this.updateEv = true;
    },
    submitFile() {
      this.$vs.loading({
        scale: 0.9,
      });

      let formData = new FormData();
      formData.append("image", this.file);
      axios
        .post(`/api/admin/payEvidence/${this.params.data.id}`, formData, {
          headers: {
            "Content-Type": "multipart/form-data",
          },
        })
        .then((response) => {
          console.log("1", response.data.message);
          if (response.data.message) {
            this.ToasterSuccess(response.data.message);
            // this.$root.$emit("application-added");
            this.$root.$emit("image-upload");
            this.imgPop = false;
            // console.log("yahan tk chala");
            this.$vs.loading.close();
          } else {
            this.$vs.loading.close();
            this.ToasterFailed("Something went wrong.");
          }
        })
        .catch(function () {
          this.ToasterFailed("Something went wrong.");
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },

    /* Handles a change on the file upload */
    handleFileUpload() {
      console.log("logss");
      /* Set the local file variable to what the user has selected.*/
      this.file = this.$refs.file.files[0];

      /*Initialize a File Reader object*/
      let reader = new FileReader();
      /*
          Add an event listener to the reader that when the file
          has been loaded, we flag the show preview as true and set the
          image to be what was read from the reader.
        */
      reader.addEventListener(
        "load",
        function () {
          this.showPreview = true;
          this.imagePreview = reader.result;
        }.bind(this),
        false
      );
      if (this.file) {
        if (/\.(jpe?g|png|gif)$/i.test(this.file.name)) {
          /*
              Fire the readAsDataURL method which will read the file in and
              upon completion fire a 'load' event which we will listen to and
              display the image in the preview.
            */
          reader.readAsDataURL(this.file);
        }
      }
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
