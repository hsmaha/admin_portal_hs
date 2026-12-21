<template>
  <div>
    <vs-button
      class="bg-primary-gradient"
      icon-pack="feather"
      icon="icon-arrow-up-circle"
      @click="activePrompt = true"
      >Import Leads</vs-button
    >
    <vs-popup title="Import Leads" :active.sync="activePrompt">
      <ValidationObserver ref="form">
        <form @keyup.enter="importFile()">
          <div class="vx-row">
            <div class="vx-col md:w-1/1 sm:w-1/1 w-full">
              <vs-select
                v-model="eventId"
                class="w-full select-large"
                placeholder="Select Event"
                autocomplete
              >
                <vs-select-item
                  v-for="(event, index) in events"
                  :key="index"
                  :value="event.id"
                  :text="event.name"
                  class="w-full"
                />
              </vs-select>
            </div>
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <import-excel
                :on-success="loadDataInTable"
                @excelUpload="uploadExcelFile"
              />
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="importFile()"
                  >Import</vs-button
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
import ImportExcel from "@/components/ImportExcel.vue";
export default {
  components: {
    ImportExcel,
  },
  data() {
    return {
      excelFile: null,
      activePrompt: false,
      eventId: false,
      events: [],
    };
  },
  watch: {
    activePrompt() {
      if (this.activePrompt) {
        this.fetchevents();
      }
    },
  },
  methods: {
    loadDataInTable({ results, header, meta }) {
      this.header = header;
      this.tableData = results;
      this.sheetName = meta.sheetName;
    },
    fetchevents() {
      axios.get(route("admin.events.index")).then((response) => {
        this.events = response.data;
      });
    },
    uploadExcelFile(event) {
      this.excelFile = event;
    },
    importFile() {
      this.$vs.loading({
        container: ".button-with-loading",
        scale: 0.45,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close(".button-with-loading > .con-vs-loading");
          return;
        }
        const formData = new FormData();
        formData.append("file", this.excelFile);
        formData.append("event_id", this.eventId);
        axios
          .post(`/api/admin/callCenterLeads`, formData)
          .then((response) => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message);
              this.activePrompt = false;
              this.$emit("leads-imported");
            } else {
              this.ToasterFailed("Something went wrong.");
            }
          })
          .catch((error) => {
            if (error.response.status === 422) {
              this.$refs.form.setErrors(error.response.data.errors);
            }
            this.ToasterFailed(error.response.data.message);
          })
          .finally(() => {
            this.$vs.loading.close(".button-with-loading > .con-vs-loading");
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
