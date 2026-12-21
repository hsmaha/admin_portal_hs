<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown vs-custom-content vs-trigger-click vs-drop-right class="cursor-pointer">
      <feather-icon
        icon="SettingsIcon"
        svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      />
      <vs-dropdown-menu>
        <ul style="min-width: 15rem">
          <li
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="viewRecord()"
          >
            <feather-icon icon="EyeIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">View Record</span>
          </li>

          <vs-divider class="m-1" />
          <li
            v-permission="'enqueries_delete_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="DownloadPDF()"
          >
            <feather-icon icon="Trash2Icon" svg-classes="w-4 h-4" />
            <span class="ml-2">Download</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
    <!-- <vs-popup title="Commission Details" :active.sync="commPrompt">
      <div>
        <div class="p-2 m-2">
          <div class="p-2 m-2">
            <div class="vx-row">
              <div class="vx-col sm:w-1/2">
                <img
                  src="https://hsconsultants.net/assets/images/hs-logo-50.png"
                  height="55%"
                  width="60%"
                />
              </div>
            </div>
            <div class="vx-row p-1 mt-4">
              <div class="vx-col sm:w-1/2" style="font-size: smaller">
                <p style="font-size: smaller">
                  <b>Agent Name:</b> &nbsp;{{ this.slipAgent }}
                </p>
              </div>
              <div class="vx-col sm:w-1/2">
                <p class="float-right" style="font-size: 8px">
                  Dated: {{ this.currentDate }}
                </p>
                <br />
                <p class="float-right" style="font-size: 8px">Ref no.:xxxxxx</p>
              </div>
            </div> 
            <div class="invoice-box mt-4 pt-4 mb-4 pb-4">
              <table class="table-responsive">
                <thead class="p-1">
                  <tr>
                    <th><small>Student Name</small></th>
                    <th><small>Country</small></th>
                    <th><small>University</small></th>
                    <th><small>Installment</small></th>
                    <th><small>At Rate</small></th>
                  </tr>
                </thead>
                <tbody class="p-1">
                <tr v-for="(paydata, index) in paymentSlip" :key="index">
                    <td style="font-size: 8px">
                      {{ paydata.student_name }}
                    </td>
                    <td style="font-size: 8px">
                      {{ paydata.country }}
                    </td>
                    <td style="font-size: 8px">
                      {{ paydata.institute }}
                    </td>
                    <td style="font-size: 8px">
                      {{ paydata.installment }}
                    </td>
                    <td style="font-size: 8px">
                      {{ paydata.rate_today }}
                    </td> -->

    <!-- </tr> 
                </tbody>
              </table>
            </div>
            <div>
              <div class="vx-row mt-4 pt-4 mb-4 pb-4">
                <div class="vx-col sm:w-1/2"></div>
                <div class="vx-col sm:w-1/2"></div>
              </div>
              <div class="vx-row mt-4 pt-4 mb-4 pb-4">
                <div class="vx-col sm:w-1/2"></div>
                <div class="vx-col sm:w-1/2"></div>
              </div>
              <div class="vx-row mt-4 pt-4 mb-4 pb-4">
                <div class="vx-col sm:w-1/2"></div>
                <div class="vx-col sm:w-1/2"></div>
              </div>
              <div class="vx-row mt-4 pt-4 mb-4 pb-4">
                <div class="vx-col sm:w-1/2"></div>
                <div class="vx-col sm:w-1/2"></div>
              </div>
            </div>

            <div>
              <div class="vx-row mt-4 pt-4 mb-4 pb-4">
                <div class="vx-col sm:w-1/2"></div>
                <div class="vx-col sm:w-1/2"></div>
              </div>
            </div>
            <div class="vx-row mt-4 pt-4 mb-4 pb-4">
              <div class="vx-col sm:w-1/1">
                <div class="float-right" style="font-size: 8px">
                  <b>Cheque No.:</b> xxxxxxxxxxx <br />
                  <b>Bank Name:</b> xxxxxxxxxxx <br />

                  <br />
                  <b>After Less 1%:</b> <br />
                  <b>Total Paid Commission:</b>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="vx-row mt-4">
          <div class="vx-col sm:w-1/2"></div>
          <div class="vx-col sm:w-1/2">
            <div class="float-right">
              <vs-button class="btn btn-secondary">Close</vs-button>
            </div>
          </div>
        </div>
      </div>
    <div>No data selected</div> 
    </vs-popup> -->
  </div>
</template>

<script>
export default {
  name: "CellRendererActions",
  components: {},
  data() {
    return {
      commPrompt: false,
      agent_name: null,
      country: null,
      institute: null,
    };
  },
  methods: {
    viewRecord() {
      console.log("view record", this.params.data);
      // this.commPrompt = true;
      // console.log("popup", this.params.data[this.params.colDef.params.additionalData]);
      this.$router.push({
        name: "admin-agent-summary-view",
        params: {
          data: this.params.data,
        },
      });
    },
    DownloadPDF() {
      // Replace 'your-backend-url' with the actual URL of your Laravel backend
      // const apiUrl = "your-backend-url/generate-pdf";
      console.log("content data", this.params.data);
      const content = this.params.data;
      axios
        .post(`/api/admin/generatePdf`, { content }, { responseType: "blob" })
        .then((response) => {
          const url = window.URL.createObjectURL(new Blob([response.data]));
          const link = document.createElement("a");
          link.href = url;
          link.setAttribute("download", "generated.pdf");
          document.body.appendChild(link);
          link.click();
        })
        .catch((error) => {
          console.error("Error generating PDF:", error);
        });
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text:
          "You are about to delete enquiry " +
          this.params.data.id +
          ". This Action is irreversible",
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },

    deleteRecord() {
      console.log("delete");
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/deleteCom/${this.params.data.id}`)
        .then((resp) => {
          if (resp.data.status === 200) {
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
