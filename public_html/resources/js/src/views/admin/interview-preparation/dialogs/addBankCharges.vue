<template>
  <div>
    <div class="vx-row">
      <div class="vx-col w-full">
        <!-- <div class="mt-8 flex flex-wrap items-center justify-start">
          {{ $route.params.id }}
        </div> -->
        <div class="mt-8 flex flex-wrap items-center justify-end">
          <vs-button @click="slipPrompt = true" class="flex justify-end"
            >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add New Record
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</vs-button
          >
        </div>
      </div>
    </div>

    <vs-popup title="Add New Record" :active.sync="slipPrompt" @close="close()">
      <ValidationObserver ref="form">
        <form>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Meeting Date"
                rules="required"
                vid="meeting_date"
              >
                <flat-pickr
                  v-model="meeting_date"
                  class="w-full"
                  label="Meeting Date"
                  placeholder="Meeting Date"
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
                name="Attended Date"
                rules="required"
                vid="attended_date"
              >
                <flat-pickr
                  v-model="attended_date"
                  class="w-full"
                  label="Attended Date"
                  placeholder="Attended Date"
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
                name="Select Meeting Mode"
                rules="required"
                vid="meeting_mode"
              >
                <vs-select
                  v-model="meeting_mode"
                  class="w-full select-large"
                  placeholder="Select Meeting Mode"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(mode, index) in meetingModes"
                    :key="index"
                    :value="mode"
                    :text="mode"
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
                name="Enter Duration"
                rules="required"
                vid="duration"
              >
                <vs-input v-model="duration" class="w-full" label="Enter Duration" />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Meeting Details"
                rules="required"
                vid="meeting_details"
              >
                <vs-input
                  v-model="meeting_details"
                  class="w-full"
                  label="Enter Meeting Details"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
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
                <div class="ml-auto float-right">
                  <vs-button
                    id="button-with-loading"
                    class="mt-2"
                    @click="AddRecordHistory"
                    >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Add&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</vs-button
                  >
                </div>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>
<script>
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
export default {
  components: {
    flatPickr,
  },
  data() {
    return {
      slipPrompt: false,
      form: {
        date: "",
      },
      expenseAmount: "",
      province_id: "",
      meetingModes: ["In-Person", "Online", "WhatsApp Call", "Phone Call"],
      meeting_mode: "",
      meeting_date: "",
      attended_date: "",
      isChecked: false,
      selectedFile: null,
      pdfUrl: null,
      meeting_details: "",
    };
  },
  methods: {
    AddRecordHistory() {
      console.log(
        "ye chala",
        this.meeting_date,
        this.attended_date,
        this.meeting_mode,
        this.duration,
        this.meeting_details,
        this.selectedFile,
        this.isChecked
      );
      // const formData = {
      //   enquiry_id: this.$route.params.id,
      //   meeting_date: this.meeting_date,
      //   attended_date: this.attended_date,
      //   meeting_mode: this.meeting_mode,
      //   duration: this.duration,
      //   meeting_details: this.meeting_details,
      //   selectedFile: this.selectedFile,
      // };
      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }

        const data = new FormData();

        // 2. Append all your fields individually
        data.append("enquiry_id", this.$route.params.id);
        data.append("meeting_date", this.meeting_date);
        data.append("attended_date", this.attended_date);
        data.append("meeting_mode", this.meeting_mode);
        data.append("duration", this.duration);
        data.append("meeting_details", this.meeting_details);

        // 3. Append the file (Ensure this.selectedFile is the actual File object)
        if (this.selectedFile) {
          data.append("selectedFile", this.selectedFile);
        }
        console.log("chala");
        axios
          .post(`/api/admin/addInterviewHistory`, data)
          .then((response) => {
            console.log("add", response);
            if (response.data.status == 200) {
              this.$vs.loading.close();
              this.$emit("bank-char");
              this.meeting_mode = "";
              this.meeting_date = "";
              this.attended_date = "";
              this.isChecked = false;
              this.selectedFile = null;
              this.pdfUrl = null;
              this.meeting_details = "";
              this.duration = "";
              this.slipPrompt = false;
              this.ToasterSuccess("Added Successfully");
            } else {
              this.$vs.loading.close();
              this.ToasterFailed("Something went wrong.");
            }
          })
          .finally(() => {
            this.$vs.loading.close();
          });
      });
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
    AddBankCharges() {
      this.$vs.loading({
        scale: 0.9,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close();
          return;
        }
        console.log("chala");
        axios
          .post(`/api/admin/AddHeadExp`, {
            heads: "Bank Charges",
            expenseAmount: this.expenseAmount,
            province_id: this.province_id,
            meeting_details: this.meeting_details,
          })
          .then((response) => {
            console.log("add", response);
            if (response.data.status == 200) {
              this.$vs.loading.close();
              this.$emit("bank-char");
              this.meeting_details = "";
              this.expenseAmount = "";
              this.slipPrompt = false;
              this.ToasterSuccess("Added Successfully");
            } else {
              this.$vs.loading.close();
              this.ToasterFailed("Something went wrong.");
            }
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
