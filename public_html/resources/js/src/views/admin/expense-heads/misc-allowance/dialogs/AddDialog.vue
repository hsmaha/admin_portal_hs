<template>
  <div>
    <vs-button @click="activePrompt = true">Add Record </vs-button>
    <vs-popup
      title="Add Miscellaneous Allowance"
      :active.sync="activePrompt"
      @close="close()"
    >
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:8 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Employee"
                rules="required"
                vid="Select Employee"
              >
                <vs-select
                  v-model="username"
                  class="w-full select-large"
                  placeholder="Select Employee"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(counselor, index) in counselors"
                    :key="index"
                    :value="counselor"
                    :text="counselor.first_name + ' ' + counselor.last_name"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Allowance"
                rules="required|integer"
                vid="miscAllowance"
              >
                <vs-input
                  v-model="miscAllowance"
                  class="w-full"
                  label="Enter Allowance"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>

          <div class="vx-row">
            <div class="vx-col sm:8 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Description"
                vid="miscDesc"
                rules="required"
              >
                <vs-input
                  v-model="miscDesc"
                  class="w-full"
                  label-placeholder="Enter Description"
                  name="miscDesc"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>

          <div class="mt-4">
            <label>
              <input type="checkbox" v-model="isChecked" />
              No Attachment
            </label>
          </div>

          <div class="vx-row" v-if="!isChecked">
            <div class="vx-col sm:8 w-full mt-4">
              <div v-if="!selectedFile">
                <vs-button @click="chooseFiles()">Upload Attachment</vs-button>
              </div>

              <input
                type="file"
                id="file"
                ref="file"
                @change="handleFileChange"
                style="display: none"
              />
              <div class="text-right">
                <button
                  v-if="selectedFile"
                  @click="removeFile"
                  style="
                    padding: 12px 25px;
                    background-color: #990000;
                    border-radius: 4%;
                    color: white;
                    border: none;
                    margin-bottom: 5px;
                  "
                >
                  X
                </button>
              </div>
              <!-- <div v-if="selectedFile">{{ selectedFile.name }}</div> -->
              <div v-if="pdfUrl">
                <embed :src="pdfUrl" type="application/pdf" width="100%" height="600px" />
              </div>
              <!-- <button @click="uploadFile">Upload</button> -->
            </div>
          </div>

          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  id="button-with-loading"
                  class="ml-auto mt-2 float-right"
                  @click.prevent="AddRecord()"
                  >Submit</vs-button
                >
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import pdfjsLib from "pdfjs-dist";
export default {
  components: {
    AgGridVue,
    flatPickr,
    // ExportExcel,
  },
  data() {
    return {
      activePrompt: false,
      miscAllowance: "",
      miscDesc: "",
      miscChequeno: "",
      selectedFile: null,
      pdfUrl: null,
      // file: "",
      isChecked: false,
      counselors: [],
      username: [],
    };
  },
  watch: {
    isChecked() {
      console.log("check hoa", this.isChecked);
    },
    activePrompt() {
      if (this.activePrompt === true) {
        this.EmployeeList();
      }
    },
    username() {
      console.log("username", this.username);
      console.log("user seperate", this.username.first_name);
    },
  },
  methods: {
    EmployeeList() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/employeeList`)
        .then((response) => {
          console.log(response);
          this.counselors = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    chooseFiles() {
      let fileInputElement = this.$refs.file;
      fileInputElement.click();
    },
    AddRecord() {
      this.$vs.loading({
        container: "#button-with-loading",
        scale: 0.45,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close("#button-with-loading > .con-vs-loading");
          return;
        }
        const formData = new FormData();
        formData.append("emp_id", this.username.emp_id);
        formData.append(
          "emp_name",
          this.username.first_name + " " + this.username.last_name
        );
        formData.append("amount", this.miscAllowance);
        formData.append("description", this.miscDesc);
        formData.append("file", this.selectedFile); // Assuming this.selectedFile holds the file data

        axios
          .post(
            `/api/admin/AddMiscAllowance`,
            formData, // Use formData here instead of an object
            {
              headers: {
                "Content-Type": "multipart/form-data",
              },
            }
          )
          .then((response) => {
            console.log("add misc allowance", response);
            this.ToasterSuccess(response.data.message);
            this.activePrompt = false;
            this.miscAllowance = "";
            this.miscDesc = "";
            this.selectedFile = null;
            this.isChecked = false;
            this.username = [];
            this.pdfUrl = null;
            this.$emit("misc-allow");
          })
          .catch((err) => {
            this.ToasterFailed(err);
          })
          .finally(() => {
            this.$vs.loading.close("#button-with-loading > .con-vs-loading");
          });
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
    handleFileChange(event) {
      this.selectedFile = event.target.files[0];
      this.displayPDF();
    },
    removeFile() {
      this.selectedFile = null;
      this.pdfUrl = null;
    },
    displayPDF() {
      if (!this.selectedFile) return;
      let reader = new FileReader();
      reader.onload = (e) => {
        this.pdfUrl = e.target.result;
      };
      reader.readAsDataURL(this.selectedFile);
    },
  },
};
</script>
