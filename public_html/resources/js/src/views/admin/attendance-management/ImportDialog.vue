<template>
  <div>
    <vs-button
      class="bg-primary-gradient w-full"
      icon-pack="feather"
      icon="icon-arrow-up-circle"
      @click="activePrompt = true"
      >Import Monthly</vs-button
    >
    <vs-popup title="Import Monthly Attendance File" :active.sync="activePrompt">
      <ValidationObserver ref="form">
        <form @keyup.enter="importFile()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <import-excel
                :on-success="loadDataInTable"
                @excelUpload="uploadExcelFile"
              />
            </div>
            <!-- <vs-button
                            class="bg-primary-gradient"
                            icon-pack="feather"
                            icon="icon-arrow-up-circle"
                            @click="activePromptData = true"
                            >View Data</vs-button
                        > -->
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
    <vs-popup
      title="Import Attendance File"
      :active.sync="activePromptData"
      :fullscreen="true"
      class="excel-data"
    >
      <vx-card v-if="tableData.length && header.length">
        <vs-table stripe pagination :max-items="10" :data="tableData">
          <template slot="header">
            <h4>{{ sheetName }}</h4>
          </template>

          <template slot="thead">
            <vs-th v-for="heading in header" :key="heading" :sort-key="heading">{{
              heading
            }}</vs-th>
          </template>

          <template slot-scope="{ data }">
            <vs-tr v-for="(tr, indextr) in data" :key="indextr" :data="tr">
              <vs-td
                v-for="(col, indexcol) in data[indextr]"
                :key="indexcol + col"
                :data="col"
              >
                {{ col }}
              </vs-td>
            </vs-tr>
          </template>
        </vs-table>
      </vx-card>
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
      activePromptData: false,
      tableData: [],
      header: [],
      sheetName: "",
    };
  },

  methods: {
    uploadExcelFile(event) {
      this.excelFile = event;
    },
    loadDataInTable({ results, header, meta }) {
      this.header = header;
      this.tableData = results;
      this.sheetName = meta.sheetName;
    },
    importFile() {
      // axios
      //   .post(`/api/admin/getAttendance`, {
      //     lateTime: "00:33",
      //   })
      //   .then((response) => {
      //     console.log("response time", response);
      //   })
      //   .catch((err) => {
      //     this.ToasterFailed(err);
      //   })
      //   .finally(() => {
      //     this.$vs.loading.close();
      //   });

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
        axios
          .post(route("admin.attendance.import"), formData)
          .then((response) => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message);
              this.$emit("import-success");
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

<style lang="scss">
.excel-data {
  z-index: 100000;
}
</style>
