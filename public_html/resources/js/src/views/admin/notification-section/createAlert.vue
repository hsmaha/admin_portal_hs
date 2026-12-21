<template>
  <div>
    <vx-card>
      <ValidationObserver ref="form">
        <div class="vx-row">
          <div class="vx-col sm:w-1/3 mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Select Counselor"
              vid="counselor"
              rules="required"
            >
              <vs-select
                v-model="user_id"
                class="w-full select-large"
                placeholder="Select Counselor"
                autocomplete
              >
                <vs-select-item
                  v-for="(counselor, index) in counselors"
                  :key="index"
                  :value="counselor.id"
                  :text="counselor.name"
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
          <div class="vx-col sm:w-1/3 mt-4">
            <ValidationProvider
              v-slot="{ errors }"
              name="Date"
              rules="required"
              vid="start_date"
            >
              <flat-pickr v-model="date" class="w-full" label="Date" placeholder="Date" />
              <span class="text-danger text-sm">
                {{ errors[0] }}
              </span>
            </ValidationProvider>
          </div>
        </div>
        <div class="vx-row mb-6 mt-4">
          <div class="vx-col w-full">
            <ValidationProvider
              v-slot="{ errors }"
              name="Body"
              rules="required"
              vid="body"
            >
              <!-- <ckeditor
            id="post_editor"
            v-model="body"
            :config="editorConfig"
            tag-name="textarea"
            editor-url="/ckeditor/ckeditor.js"
          /> -->
              <div class="textarea-container">
                <textarea
                  v-model="textareaContent"
                  class="custom-textarea"
                  placeholder="Write something..."
                  maxlength="500"
                ></textarea>
                <div class="character-counter-div">
                  <span class="text-danger text-sm">{{ errors[0] }}</span>
                  <span class="character-counter"
                    >{{ textareaContent.length }} / 500</span
                  >
                </div>
              </div>
              <!-- <span class="text-danger text-sm">{{ errors[0] }}</span> -->
            </ValidationProvider>
          </div>
        </div>
        <div class="vx-row">
          <div class="vx-col w-full">
            <div class="mt-8 flex flex-wrap items-center justify-end">
              <vs-button
                class="button-with-loading vs-con-loading__container"
                @click.prevent="savePost()"
                >Submit</vs-button
              >
            </div>
          </div>
        </div>
      </ValidationObserver>
    </vx-card>

    <vx-card v-permission="'hsalert_view'" class="mt-3">
      <!-- TABLE ACTION ROW -->

      <div class="flex flex-wrap justify-between items-center">
        <!-- ITEMS PER PAGE -->

        <div class="mb-4 md:mb-0 mr-4 ag-grid-table-actions-left">
          <vs-dropdown vs-trigger-click class="cursor-pointer">
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2">
                {{ currentPage * paginationPageSize - (paginationPageSize - 1) }}

                -

                {{
                  tasks.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : tasks.length
                }}

                of {{ tasks.length }}
              </span>

              <feather-icon icon="ChevronDownIcon" svg-classes="h-4 w-4" />
            </div>

            <vs-dropdown-menu>
              <vs-dropdown-item @click="gridApi.paginationSetPageSize(10)">
                <span>10</span>
              </vs-dropdown-item>

              <vs-dropdown-item @click="gridApi.paginationSetPageSize(20)">
                <span>20</span>
              </vs-dropdown-item>

              <vs-dropdown-item @click="gridApi.paginationSetPageSize(25)">
                <span>25</span>
              </vs-dropdown-item>

              <vs-dropdown-item @click="gridApi.paginationSetPageSize(30)">
                <span>30</span>
              </vs-dropdown-item>
            </vs-dropdown-menu>
          </vs-dropdown>
        </div>

        <!-- TABLE ACTION COL-2: SEARCH & EXPORT AS CSV -->

        <div
          class="flex flex-wrap items-center justify-between ag-grid-table-actions-right"
        >
          <vs-input
            v-model="searchQuery"
            class="mb-4 md:mb-0 mr-4"
            placeholder="Search..."
            @input="updateSearchQuery"
          />
        </div>
      </div>

      <ag-grid-vue
        ref="agGridTable"
        :components="components"
        :grid-options="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :column-defs="columnDefs"
        :default-col-def="defaultColDef"
        :row-data="tasks"
        col-resize-default="shift"
        :animate-rows="true"
        :row-selection="rowSelection"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
        @application-added="enquirytasks()"
      />

      <vs-pagination v-model="currentPage" :total="totalPages" />
    </vx-card>
    <!-- 
      <VueSlickCarousel :autoplay="true" :autoplaySpeed="2000">
        <div
          v-for="item in items"
          :key="item.id"
          class="slick-myslide"
          v-html="item.content"
        ></div>
      </VueSlickCarousel> -->
  </div>
</template>
<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import CKEditor from "ckeditor4-vue";
import VueSlickCarousel from "vue-slick-carousel";
import "vue-slick-carousel/dist/vue-slick-carousel.css";
import RemoveBtn from "./dialogs/RemoveBtn.vue";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import statusCellrenderer from "./cell-renderer/statusCellrenderer";
export default {
  components: {
    ckeditor: CKEditor.component,
    VueSlickCarousel,
    AgGridVue,
    flatPickr,
  },
  data() {
    return {
      date: null,
      isOpen: false,
      counselors: [],
      user_id: "",
      // selectedOption: "",
      items: [
        {
          id: 1,
          content:
            '<p><span style="color:#f39c12"><span style="font-family:Courier New,Courier,monospace"><span style="font-size:22px"><strong><span style="background-color:#2980b9">sfsfdgdg</span></strong></span></span></span></p>',
        },
        { id: 2, content: "Item 2" },
      ],
      editorConfig: {
        height: 100,
        uploadUrl: "/ckfinder/connector?command=QuickUpload&type=Files&responseType=json",
        filebrowserBrowseUrl: "/ckfinder/browser",
        filebrowserImageBrowseUrl: "/ckfinder/browser?type=Images",
        filebrowserUploadUrl: "/ckfinder/connector?command=QuickUpload&type=Files",
        filebrowserImageUploadUrl: "/ckfinder/connector?command=QuickUpload&type=Images",
        extraPlugins: "filemanager,font,justify,basicstyles", // Ensure 'filemanager' is listed here
        toolbar: [
          "Bold",
          "Italic",
          "Underline",
          { name: "document", items: ["Source", "-", "Save", "FileManager"] },
          { name: "clipboard", items: ["Paste", "PasteText", "PasteFromWord"] },
          { name: "editing", items: ["Find", "Replace"] },
          { name: "insert", items: ["Image", "Table", "HorizontalRule"] },
          { name: "styles", items: ["Font", "FontSize"] },
          { name: "colors", items: ["TextColor", "BGColor"] },
          {
            name: "alignment",
            items: ["JustifyLeft", "JustifyCenter", "JustifyRight", "JustifyBlock"],
          },
          {
            name: "textStyles",
            items: ["Bold", "Italic", "Underline"],
          },
        ],
      },
      activePromptForPost: false,
      editorData: "<p>Type your content here!</p>",
      slickSettings: {
        dots: true,
        arrows: true,
        infinite: true,
        slidesToShow: 1,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 2000,
        pauseOnHover: true,
      },
      items: [],
      activeIndex: null,
      loading: true,
      error: null,
      textareaContent: "",
      rowSelection: null,
      headerTitle: [
        "Enquiry ID",
        "Name",
        "Amount",
        "Total Received",
        "Dues",
        "Waveoff",
        "Discount",
        "Reason",
        "Booking Amount",
        "After Discount",
        "Counselor",
        "Installment",
        "Country",
        "Bank",
        "Purpose",
        "Payment Mode",
        "Added By",
        "Date",
        "Created At",
      ],
      headerVal: [
        "enquiry.id",
        "enquiry.name",
        "amount",
        "enquiry.tasks_sum_amount",
        "enquiry.remaining_fees",
        "enquiry.waveoff",
        "enquiry.discount",
        "enquiry.reason",
        "enquiry.total_fees",
        "enquiry.after_discount",
        "enquiry.user.name",
        "installment",
        "country.name",
        "bank.title",
        "purpose",
        "payment_mode",
        "user.name",
        "date",
        "created_at",
      ],
      tasks: [],
      searchQuery: "",
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady(params) {
          this.gridApi = params.api;
          this.gridColumnApi = params.columnApi;
        },
      },
      gridApi: null,
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true,
      },
      columnDefs: [
        { headerName: "ID", field: "id", width: 80 },
        { headerName: "Name", field: "user.name", width: 150 },
        { headerName: "Task", field: "body", width: 300 },
        { headerName: "Deadline", field: "deadline", width: 150 },

        {
          headerName: "Progress",
          field: "progress",
          width: 150,
          cellRendererFramework: Vue.extend(statusCellrenderer),
        },
        {
          headerName: "Status",
          field: "status",
          width: 150,
          cellRendererFramework: Vue.extend(RemoveBtn),
        },
        {
          headerName: "Created At",
          field: "created_at",
          width: 150,
          cellRenderer: (data) => {
            return new Date(data.value).toLocaleDateString();
          },
        },
      ],
    };
  },
  computed: {
    paginationPageSize() {
      if (this.gridApi) return this.gridApi.paginationGetPageSize();
      else return 14;
    },
    totalPages() {
      if (this.gridApi) return this.gridApi.paginationGetTotalPages();
      else return 0;
    },
    currentPage: {
      get() {
        if (this.gridApi) return this.gridApi.paginationGetCurrentPage() + 1;
        else return 1;
      },
      set(val) {
        this.gridApi.paginationGoToPage(val - 1);
      },
    },
  },
  mounted() {
    this.gridApi = this.gridOptions.api;
    this.counselors = this.$store.state.activeCounselors;

    this.$root.$on("update-task-status", (obj) => {
      this.initialQueryString();
    });
  },

  methods: {
    initialQueryString() {
      this.fetchData();
    },
    toggle(index) {
      this.activeIndex = this.activeIndex === index ? null : index;
    },
    fetchData() {
      // this.items = [{ title: "item.title", content: "item.body" }];
      // this.loading = false;
      axios
        .get(`/api/admin/getTargetAlert`)
        .then((response) => {
          console.log("bodyget", response);
          this.tasks = response.data.data;
          this.fetchData();
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    // Fetch data when the component is mounted
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },
    savePost() {
      console.log("body", this.textareaContent);

      this.$vs.loading({
        scale: 0.9,
      });

      this.$refs.form.validate().then((success) => {
        if (!success) {
          console.log("if chala");

          this.$vs.loading.close();
        }
        axios
          .post(`/api/admin/createTargetAlert`, {
            body: this.textareaContent,
            user_id: this.user_id,
            deadline: this.date,
          })
          .then((response) => {
            console.log(response);
            this.ToasterSuccess("Added successfully");
            this.textareaContent = "";
            this.user_id = "";
            this.date = "";
          })
          .finally(() => {
            this.$vs.loading.close();
          });
      });
    },
    deleteItem(id) {
      this.items = this.items.filter((item) => item.id !== id);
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
  created() {
    this.initialQueryString();
  },
};
</script>
<style>
/* Loading indicator styling */
.editor-loading {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  height: 400px; /* Match editor height */
  color: #555;
  font-size: 18px;
}
.editor-loading p {
  margin-top: 10px;
  color: #888;
}
.accordion-item {
  border: 1px solid #ccc;
  margin-bottom: 10px;
  border-radius: 5px;
}
.accordion-header {
  display: flex;
  justify-content: space-between;
  padding: 10px;
  cursor: pointer;
  background-color: #f5f5f5;
}
.accordion-content {
  padding: 10px;
  border-top: 1px solid #ccc;
}
.accordion-enter-active,
.accordion-leave-active {
  transition: max-height 0.3s ease;
}
.accordion-enter,
.accordion-leave-to {
  max-height: 0;
  overflow: hidden;
}
.textarea-container {
  max-width: 900px;
  /* height: 400px; */
  /* margin: auto;
  position: relative; */
}

.custom-textarea {
  width: 100%;
  padding: 15px;
  font-size: 16px;
  border: 1px solid #ccc;
  border-radius: 5px;
  outline: none;
  resize: vertical; /* Only allow vertical resizing */
  transition: all 0.3s ease;
}

.custom-textarea:focus {
  border-color: #007bff; /* Blue border on focus */
  box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

.character-counter {
  text-align: right;
  font-size: 14px;
  color: #888;
  margin-top: 5px;
}
.character-counter-div {
  font-size: 14px;
  color: #888;
  margin-top: 5px;
}
</style>
