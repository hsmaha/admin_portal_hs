<template>
  <div>
    <vs-button @click="activePrompt = true">Add Record </vs-button>
    <vs-popup title="Add Employee Salary" :active.sync="activePrompt" @close="close()">
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:8 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Head"
                vid="headName"
                rules="required"
              >
                <label class="text-sm">Select Head</label>
                <vs-select
                  v-model="headName"
                  class="w-full"
                  placeholder="Select Head"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(head, index) in heads"
                    :key="index"
                    :value="head.name"
                    :text="head.name"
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
            <div class="vx-col sm:8 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Bank"
                vid="bank_name"
                rules="required"
              >
                <label class="text-sm">Select Bank</label>
                <vs-select
                  v-model="bank_name"
                  class="w-full"
                  placeholder="Select Bank"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(bank, index) in banks"
                    :key="index"
                    :value="bank.title"
                    :text="bank.title"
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
            <div class="vx-col sm:8 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Cheque No."
                vid="recanChequeno"
                rules="required"
              >
                <vs-input
                  v-model="recanChequeno"
                  class="w-full"
                  label-placeholder="Enter Cheque No."
                  name="recanChequeno"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>

          <div class="vx-row">
            <div class="vx-col sm:8 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Amount"
                vid="recanAmount"
                rules="required"
              >
                <vs-input
                  v-model="recanAmount"
                  class="w-full"
                  label-placeholder="Enter Amount"
                  name="recanAmount"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>

          <div class="vx-row">
            <div class="vx-col sm:8 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Description"
                vid="recanDesc"
                rules="required"
              >
                <vs-input
                  v-model="recanDesc"
                  class="w-full"
                  label-placeholder="Enter Description"
                  name="recanDesc"
                />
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
                name="Date"
                rules="required"
                vid="start_date"
              >
                <flat-pickr
                  v-model="date"
                  class="w-full"
                  label="Date"
                  placeholder="Date"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:8 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Type"
                rules="required"
                vid="Select Type"
              >
                <vs-select
                  v-model="recanType"
                  class="w-full select-large"
                  placeholder="Select Type"
                  autocomplete
                >
                  <vs-select-item value="Debited" text="Debited" class="w-full" />
                  <vs-select-item value="Credited" text="Credited" class="w-full" />
                </vs-select>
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
      headName: "",
      banks: [],
      bank_name: "",
      recanAmount: "",
      recanDesc: "",
      recanType: "",
      date: null,
      recanChequeno: "",
      selectedFile: null,
      pdfUrl: null,
      // file: "",
      isChecked: false,
      heads: [],
    };
  },
  mounted() {
    this.fetchBanks();
    this.fetchHeads();
  },
  watch: {
    isChecked() {
      console.log("check hoa", this.isChecked);
    },
  },
  methods: {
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
        formData.append("posting_date", this.date);
        formData.append("cheque_no", this.recanChequeno);
        formData.append("bank_name", this.bank_name);
        formData.append("amount", this.recanAmount);
        formData.append("description", this.recanDesc);
        formData.append("type", this.recanType);
        formData.append("file", this.selectedFile); // Assuming this.selectedFile holds the file data
        formData.append("bank_cat", "Dubai Islamic Bank");
        formData.append("head_cat", this.headName);

        axios
          .post(
            `/api/admin/AddCompanyBook`,
            formData, // Use formData here instead of an object
            {
              headers: {
                "Content-Type": "multipart/form-data",
              },
            }
          )
          .then((response) => {
            console.log("add company book", response);
            this.ToasterSuccess(response.data.message);
            this.activePrompt = false;
            this.date = null;
            this.recanChequeno = "";
            this.bank_name = "";
            this.recanAmount = "";
            this.recanDesc = "";
            this.headName = "";
            this.recanType = "";
            this.selectedFile = null;
            this.pdfUrl = null;
            this.$emit("company-bk");
            // company-bk
          })
          .catch((err) => {
            this.ToasterFailed(err);
          })
          .finally(() => {
            this.$vs.loading.close("#button-with-loading > .con-vs-loading");
          });
      });
    },
    fetchBanks() {
      axios
        .get(route("admin.banks.index"))
        .then((resp) => {
          this.banks = resp.data;
          console.log("banks api", this.banks);
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {});
    },
    fetchHeads() {
      axios
        .get(`/api/admin/getHead`)
        .then((resp) => {
          this.heads = resp.data.data;
          console.log("heads api", this.heads);
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {});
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
    uploadFile() {
      console.log("upload");
      // if (!this.selectedFile) {
      //   alert("Please select a PDF file.");
      //   return;
      // }

      // let formData = new FormData();
      // formData.append("file", this.selectedFile);

      // axios
      //   .post("/upload", formData, {
      //     headers: {
      //       "Content-Type": "multipart/form-data",
      //     },
      //   })
      //   .then((response) => {
      //     console.log(response.data);
      //   })
      //   .catch((error) => {
      //     console.error(error);
      //   });
    },
  },
};
</script>
