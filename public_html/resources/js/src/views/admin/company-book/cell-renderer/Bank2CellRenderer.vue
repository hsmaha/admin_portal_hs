<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown vs-custom-content vs-trigger-click vs-drop-right class="cursor-pointer">
      <feather-icon
        icon="SettingsIcon"
        svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      />
      <vs-dropdown-menu>
        <ul style="min-width: 11rem">
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="editSalRecord()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Edit</span>
          </li>
          <li
            v-permission="'recan_delete_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmDeleteRecord()"
          >
            <feather-icon icon="Trash2Icon" svg-classes="w-4 h-4" />
            <span class="ml-2">Delete</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
    <vs-popup title="Edit Record" :active.sync="EditPrompt">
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
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Amount"
                rules="required|integer"
                vid="updatedAmount"
              >
                <vs-input v-model="updatedAmount" class="w-full" label="Enter Amount" />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Enter Description"
                rules="required|integer"
                vid="updatedDesc"
              >
                <vs-input
                  v-model="updatedDesc"
                  class="w-full"
                  label="Enter Description"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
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
          <div class="mt-4" v-if="this.params.data.attachment == 'No Attachment'">
            <p>No attachment available</p>
            <label>
              <input type="checkbox" v-model="isChecked" />
              Update Attachment
            </label>
          </div>
          <div
            class="vx-row"
            v-if="this.params.data.attachment != 'No Attachment' || isChecked"
          >
            <div class="vx-col sm:8 w-full mt-4">
              <div v-if="!selectedFile">
                <vs-button @click="chooseFiles()">Update Attachment</vs-button>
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
                  <vs-button id="button-with-loading" class="mt-2" @click="UpdateRecord()"
                    >Update</vs-button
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
  name: "Bank2CellRenderer",
  components: {
    flatPickr,
    // ExportExcel,
  },
  data() {
    return {
      EditPrompt: false,
      banks: [],
      bank_name: "",
      updatedAmount: "",
      updatedDesc: "",
      recanType: "",
      recanChequeno: "",
      date: null,
      selectedFile: null,
      pdfUrl: null,
      isChecked: false,
      attachment: "",
      heads: [],
      headName: "",
    };
  },
  mounted() {
    console.log("params.data", this.params.data);
    this.fetchBanks();
    this.fetchHeads();
  },
  watch: {
    isChecked() {
      console.log("check hoa", this.isChecked);
    },
  },
  methods: {
    UpdateRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      const formData = new FormData();
      formData.append("posting_date", this.date);
      formData.append("cheque_no", this.recanChequeno);
      formData.append("bank_name", this.bank_name);
      formData.append("amount", this.updatedAmount);
      formData.append("description", this.updatedDesc);
      formData.append("type", this.recanType);
      formData.append("file", this.selectedFile);
      formData.append("isChecked", this.isChecked);
      formData.append("attachment", this.attachment);
      formData.append("head_cat", this.headName);

      axios
        .post(`/api/admin/UpdateRecord/${this.params.data.recan_id}`, formData)
        .then((resp) => {
          console.log(resp);
          if (resp.data.status == 200) {
            this.EditPrompt = false;
            this.ToasterSuccess("Updated Successfully");
            this.$root.$emit("update-recan");
          } else {
            this.ToasterFailed("Something went wrong.");
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          this.ToasterFailed(err.response.data.message);
        });
    },

    editSalRecord() {
      console.log(this.params.data.recan_id, this.params.data);
      this.EditPrompt = true;
      this.updatedAmount = this.params.data.amount;
      this.updatedDesc = this.params.data.description;
      this.recanType = this.params.data.type;
      this.bank_name = this.params.data.bank_name;
      this.recanChequeno = this.params.data.cheque_no;
      this.date = this.params.data.posting_date;
      this.attachment = this.params.data.attachment;
      this.headName = this.params.data.head_name;
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text: "You are about to delete an entry. This Action is irreversible",
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },
    deleteRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .delete(`/api/admin/DeleteRecan/${this.params.data.recan_id}`)
        .then((resp) => {
          if (resp.data.status == 200) {
            this.removeSelected();
            this.ToasterSuccess(resp.data.message);
          } else {
            this.ToasterFailed("Something went wrong.");
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          this.ToasterFailed(err.response.data.message);
        });
    },
    removeSelected() {
      const selectedData = this.params.api.getSelectedRows();
      this.params.api.updateRowData({ remove: selectedData });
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
    chooseFiles() {
      let fileInputElement = this.$refs.file;
      fileInputElement.click();
    },
  },
};
</script>
