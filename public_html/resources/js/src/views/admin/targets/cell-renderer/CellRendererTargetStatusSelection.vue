<template>
  <div>
    <!-- <select v-model="target_status" @change="openConfirm()">
      <option value="" disabled>Select</option>
      <option v-for="(status, index) in statuses" :key="index" :value="status.title">
        {{ status.title }}
      </option>
    </select> -->

    <vs-select
      v-model="target_status"
      class="w-full select-small"
      placeholder="Select Status"
    >
      <!-- Show all predefined options -->
      <vs-select-item
        v-for="(statusItem, index) in statuses"
        :key="index"
        :value="statusItem.title"
        :text="statusItem.title"
      />

      <!-- Show selected status if not in the list -->
      <vs-select-item
        v-if="!statuses.some((s) => s.title === target_status)"
        :value="target_status"
        :text="target_status"
        disabled
      />
    </vs-select>

    <vs-popup title="Payment Details" :active.sync="paymntPrompt">
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Visa Letter"
                rules="required"
              >
                <vs-select
                  v-model="visa_letter"
                  class="w-full select-large"
                  placeholder="Select Visa Letter"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(item, index) in visaletters"
                    :key="index"
                    :value="item.title"
                    :text="item.title"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Payment Date"
                rules="required"
                vid="pay_date"
              >
                <label>Payment Date</label>
                <vs-input v-model="pay_date" class="w-full" name="pay_date" type="date" />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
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
                <vs-button class="mr-3" @click.prevent="changePayStatus()"
                  >Update</vs-button
                >
                <vs-button color="danger" @click="paymntPrompt = false">Cancel</vs-button>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>

<script>
import { Statuses } from "../../includes/TargetStatuses.js";
export default {
  name: "CellRendererTargetStatusSelection",
  components: {},
  data() {
    return {
      target_status: "",
      paymntPrompt: false,
      pay_date: "",
      selectedFile: null,
      pdfUrl: null,
      visaletters: [],
      visa_letter: "",
      hasMounted: false,
    };
  },
  computed: {
    statuses() {
      return this.$store.getters.targetStatus;
    },
  },
  watch: {
    target_status(newValue) {
      if (this.hasMounted) {
        console.log("Watcher Triggered: ", newValue);
        this.openConfirm();
      }
    },
  },
  mounted() {
    // this.target_status = this.params.data.target_status;
    JSON.parse(JSON.stringify(this.$store.getters.targetStatus));
    this.$store.dispatch("fetchTargetStatus");
    const foundStatus = this.statuses.find(
      (s) => s.title === this.params.data.target_status
    );
    this.target_status = foundStatus ? foundStatus.title : this.params.data.target_status; // Keep unlisted value
    this.$nextTick(() => {
      this.hasMounted = true;
    });
  },
  methods: {
    openConfirm() {
      console.log("Target Status:", this.target_status);
      if (String(this.target_status).trim() === "Visa Letter") {
        this.getVisaLetters();
        this.paymntPrompt = true;
      } else if (this.visa_letter == "") {
        this.$vs.dialog({
          type: "confirm",
          color: "danger",
          title: "Confirm",
          text: "Are you sure? This action will change the lead status",
          accept: this.changeStatus,
        });
      }
    },
    chooseFiles() {
      let fileInputElement = this.$refs.file;
      fileInputElement.click();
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
    changeStatus() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.enquiry.target-status"), {
          enquiry_id: this.params.data.id,
          target_status: this.target_status,
        })
        .then((response) => {
          if (response.data.status === true) {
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
    getVisaLetters() {
      axios
        .get("/api/admin/visa-letter")
        .then((response) => {
          console.log("hrl", response.data);
          this.visaletters = response.data;
        })
        .catch((error) => {
          this.ToasterFailed(error);
        })
        .finally(() => {});
    },
    changePayStatus() {
      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }
        const formData = new FormData();
        formData.append("file", this.selectedFile);
        formData.append("enquiry_id", this.params.data.id);
        formData.append("pay_date", this.pay_date);

        axios
          .post(`/api/admin/uploadSwift`, formData, {
            headers: {
              "Content-Type": "multipart/form-data",
            },
          })
          .then((response) => {
            console.log("pay response", response);
            if (response.data.status == 200) {
              this.paymntPrompt = false;
              this.target_status = this.visa_letter;
              console.log("last log", this.target_status);
              this.changeStatus();
              console.log("completehogaya");
            } else {
              this.ToasterFailed("Attachment must be provided");
            }
          })
          .catch((error) => {
            this.ToasterFailed(error.response.data.message);
          })
          .finally(() => {
            this.$vs.loading.close();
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
  },
};
</script>
