<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <vs-dropdown vs-custom-content vs-trigger-click class="cursor-pointer">
      <feather-icon
        icon="SettingsIcon"
        svg-classes="h-5 w-5 hover:text-danger cursor-pointer"
      />
      <vs-dropdown-menu>
        <ul style="min-width: 15rem">
          <li
            v-permission="'enqueries_leads_details'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="viewEnquiry()"
          >
            <feather-icon icon="EyeIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">View Enquiry</span>
          </li>
          <li
            v-permission="'enquiry_move_to_target'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmMoveToTarget()"
          >
            <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Move to Target</span>
          </li>
          <li
            v-permission="'enquiry_move_to_target'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmMoveToVisaCenter()"
          >
            <feather-icon icon="SendIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Move to Visa Center</span>
          </li>
          <li
            v-if="$route.path == '/admin/all-enquiries-trashed'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmMoveToMaster()"
          >
            <feather-icon icon="MoveIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Move to Master Leads</span>
          </li>
          <li
            v-if="$route.path == '/admin/all-enquiries'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmMoveToTrashed()"
          >
            <feather-icon icon="TrashIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Move to Trash</span>
          </li>
          <li
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="sendOfficeAddress()"
          >
            <feather-icon icon="TrashIcon" svg-classes="w-4 h-4" />
            <span class="ml-2">Send Office Address</span>
          </li>
          <vs-divider class="m-1" />
          <li
            v-permission="'enqueries_delete_action'"
            class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
            @click="confirmDeleteRecord()"
          >
            <feather-icon icon="Trash2Icon" svg-classes="w-4 h-4" />
            <span class="ml-2">Delete</span>
          </li>
        </ul>
      </vs-dropdown-menu>
    </vs-dropdown>
  </div>
</template>

<script>
export default {
  name: "CellRendererActions",
  components: {},
  data() {
    return {
      activePrompt: false,
      universities: [],
      enquiryId: null,
      programs: [
        "Foundation",
        "Bachelor's",
        "Master's",
        "Pre Master's'",
        "International Year One",
        "Diploma",
        "US acceleration year one",
      ],
      form: {
        university_id: null,
        intake: null,
        program: null,
        program_study: null,
      },
    };
  },
  methods: {
    confirmMoveToVisaCenter() {
      this.$root.$emit("visa-center-move", this.params.data);
    },
    sendOfficeAddress() {
      this.$root.$emit("send-location", { id: this.params.data.id });
    },
    viewEnquiry() {
      const routeData = this.$router.resolve({
        name: "admin-view-enquiry",
        params: {
          id: this.params.data.id,
        },
        query: {
          leftPath: `applications/${this.params.data.id}`,
          leftDisk: "public",
        },
      });
      window.open(routeData.href, "_blank");
    },
    confirmMoveToMaster() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Move",
        text: "You are about to move trash enquiry to master leads.",
        accept: this.moveRecordToMaster,
        acceptText: "Confirm",
      });
    },
    moveRecordToMaster() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.enquiry.process.status"), {
          id: this.params.data.id,
          process_status: "None",
        })
        .then((resp) => {
          if (resp.data.status === true) {
            this.removeSelected();
            this.ToasterSuccess(resp.data.message);
          } else {
            this.ToasterFailed("Something went wrong.");
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.ToasterFailed(err.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    confirmDeleteRecord() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Delete",
        text: "You are about to delete enquiry. This Action is irreversible",
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },
    confirmMoveToTarget() {
      this.$root.$emit("target-move", this.params.data);
    },

    confirmMoveToTrashed() {
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Confirm Move To Trash",
        text: "Are you sure you are about to move this enquiry to Trash section?",
        accept: this.moveToTrash,
        acceptText: "Move",
      });
    },
    moveToTrash() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.enquiry.process.status"), {
          id: this.params.data.id,
          process_status: "trashed",
        })
        .then((resp) => {
          if (resp.data.status === true) {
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
    deleteRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(route("admin.enquiry.delete"), {
          id: this.params.data.id,
        })
        .then((resp) => {
          if (resp.data.status === true) {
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
