<template>
  <div style="display: contents">
    <vs-button @click="activePrompt = true"> Export </vs-button>
    <vs-prompt
      title="Export To Excel"
      class="export-options"
      accept-text="Export"
      :active.sync="activePrompt"
      @cancel="clearFields"
      @accept="exportToExcel"
      @close="clearFields"
    >
      <vs-input v-model="fileName" placeholder="Enter File Name.." class="w-full" />

      <vs-select v-model="selectedFormat" class="my-4 w-full" autocomplete>
        <vs-select-item
          v-for="(format, index) in formats"
          :key="index"
          :value="format"
          :text="format"
          class="w-full"
        />
      </vs-select>

      <div class="flex">
        <span class="mr-4">Cell Auto Width:</span>

        <vs-switch v-model="cellAutoWidth"> Cell Auto Width </vs-switch>
      </div>
    </vs-prompt>
  </div>
</template>
<script>
export default {
  props: ["data", "headerTitle", "headerVal"],
  data() {
    return {
      fileName: "",
      formats: ["xlsx", "csv", "txt"],
      cellAutoWidth: true,
      selectedFormat: "xlsx",
      activePrompt: false,
    };
  },
  methods: {
    clearFields() {
      this.fileName = "";
      this.cellAutoWidth = true;
      this.selectedFormat = "xlsx";
    },
    exportToExcel() {
      this.$helpers.exportToExcel(
        this.data,
        this.headerVal,
        this.fileName,
        this.cellAutoWidth,
        this.headerTitle,
        this.selectedFormat
      );
    },
  },
};
</script>
