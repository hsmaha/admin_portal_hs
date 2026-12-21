<template>
  <div id="page-agent-list">
    <vs-button v-permission="'agents_add_action'" to="/admin/agents/add/">
      Add New Agent
    </vs-button>
    <vs-button
      v-permission="'agents_compose_email'"
      class="float-right"
      @click="ComposeEmail()"
      >Compose Email</vs-button
    >

    <div v-permission="'agents_display'" class="vx-card p-6 mt-3">
      <div class="flex flex-wrap items-center">
        <!-- ITEMS PER PAGE -->
        <div class="flex-grow">
          <vs-dropdown vs-trigger-click class="cursor-pointer">
            <div
              class="p-4 border border-solid d-theme-border-grey-light rounded-full d-theme-dark-bg cursor-pointer flex items-center justify-between font-medium"
            >
              <span class="mr-2"
                >{{ currentPage * paginationPageSize - (paginationPageSize - 1) }}
                -
                {{
                  agents.length - currentPage * paginationPageSize > 0
                    ? currentPage * paginationPageSize
                    : agents.length
                }}
                of {{ agents.length }}</span
              >
              <feather-icon icon="ChevronDownIcon" svg-classes="h-4 w-4" />
            </div>
            <!-- <vs-button class="btn-drop" type="line" color="primary" icon-pack="feather" icon="icon-chevron-down"></vs-button> -->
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
        <vs-input
          v-model="searchQuery"
          class="sm:mr-4 mr-0 sm:w-auto w-full sm:order-normal order-3 sm:mt-0 mt-4"
          placeholder="Search..."
          @input="updateSearchQuery"
        />
        <!-- <vs-button class="mb-4 md:mb-0" @click="gridApi.exportDataAsCsv()">Export as CSV</vs-button> -->

        <!-- ACTION - DROPDOWN -->
        <export-excel
          :data="agents"
          :header-val="headerVal"
          :header-title="headerTitle"
        />
      </div>

      <!-- AgGrid Table -->
      <ag-grid-vue
        ref="agGridTable"
        :components="components"
        :grid-options="gridOptions"
        class="ag-theme-material w-100 my-4 ag-grid-table"
        :column-defs="columnDefs"
        :default-col-def="defaultColDef"
        :row-data="agents"
        col-resize-default="shift"
        :animate-rows="true"
        row-selection="multiple"
        :pagination="true"
        :pagination-page-size="paginationPageSize"
        :suppress-pagination-panel="true"
      />
      <vs-popup title="" :active.sync="prompt" @close="close()">
        <ValidationObserver ref="form">
          <form>
            <div v-if="this.isChecked == false">
              <ValidationProvider
                v-slot="{ errors }"
                name="Email"
                vid="email_"
                rules="required|email"
              >
                <lable>Agent Email</lable>
                <vs-input
                  type="email"
                  aria-placeholder="Type email address"
                  class="w-full"
                  v-model="email_"
                  @input="handleInputChange"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <!-- <ValidationProvider
              name="Checked"
              rules="required|accepted"
              vid="isChecked"
              v-slot="{ errors }"
            >
              <input type="checkbox" v-model="isChecked" @change="toggleCheckbox" />
              <label class="mb-4" for="checkbox">To all agents</label><br />
              <span class="text-danger text-sm">
                {{ errors[0] }}
              </span>
            </ValidationProvider> -->
            <div>
              <ValidationProvider rules="required" vid="my-checkbox">
                <div>
                  <vs-checkbox
                    v-model="isChecked"
                    v-validate="'required:my-checkbox'"
                    @input="handleInputChange"
                  />
                  <div class="error" v-if="!isChecked">
                    <span v-if="Ondisplay"
                      >Please agree to the terms and conditions.</span
                    >
                  </div>
                </div>
                <!-- <span>{{ errors[0] }}</span> -->
              </ValidationProvider>
            </div>
            <label>Email Subject</label>
            <vs-input
              type="text"
              aria-placeholder="Type email subject here"
              class="w-full mb-4"
              v-model="email_subject"
            />
            <quill-editor
              v-model="emailContent"
              class="mb-3"
              id="rich-text"
              rows="20"
              :options="editorOption"
              ref="myQuillEditor"
              @blur="onEditorBlur($event)"
              @focus="onEditorFocus($event)"
              @ready="onEditorReady($event)"
            >
            </quill-editor>
            <div class="container">
              <div class="large-12 medium-12 small-12 cell text-center">
                <div>
                  <img
                    v-bind:src="imagePreview"
                    v-show="showPreview"
                    style="height: 500px; width: 350px"
                  />
                </div>
                <!-- <label
              >File Preview -->
                <div v-if="this.showPreview == false">
                  <div
                    style="padding-top: 50px; padding-bottom: 50px; margin-bottom: 10px"
                  >
                    No Image
                  </div>
                  <vs-button @click="chooseFiles()">Upload Screenshot</vs-button>
                </div>
                <input
                  type="file"
                  id="file"
                  ref="file"
                  accept="image/*"
                  v-on:change="handleFileUpload()"
                  style="display: none"
                />
                <!-- <input
              type="file"
              id="file"
              ref="file"
              accept="image/*"
              v-on:change="handleFileUpload()"
            /> -->
                <!-- </label> -->
                <button
                  v-if="showPreview == true"
                  v-on:click="removeFile()"
                  style="
                    padding: 12px 25px;
                    background-color: #990000;
                    border-radius: 4%;
                    color: white;
                    border: none;
                  "
                >
                  Remove
                </button>
                <!-- <vs-button v-if="showPreview == true" v-on:click="submitFile()"
            >Submit</vs-button 
          >-->
              </div>
            </div>
            <vs-button class="float-right" @click="SendEmail()">Send</vs-button>
          </form>
        </ValidationObserver>
      </vs-popup>
      <vs-pagination v-model="currentPage" :total="totalPages" :max="7" />
    </div>
    <not-authorized v-permission:unless="'agents_display'" />
  </div>
</template>

<script>
import Vue from "vue";
import { AgGridVue } from "ag-grid-vue";
import "@sass/vuexy/extraComponents/agGridStyleOverride.scss";
import ExportExcel from "../../ExportExcel";
import CellRendererStatus from "../cell-renderer/CellRendererStatus.vue";
import CellRendererLink from "../cell-renderer/CellRendererLink.vue";
import CellRendererActions from "../cell-renderer/CellRendererActions.vue";
import "quill/dist/quill.core.css";
import "quill/dist/quill.snow.css";
import "quill/dist/quill.bubble.css";
import { quillEditor, Quill } from "vue-quill-editor";
import ImageResize from "quill-image-resize";

// Register ImageResize module
Quill.register("modules/imageResize", ImageResize);

// Set toolbar options
const toolbarOptions = [
  ["bold", "italic", "underline", "strike"],
  ["blockquote", "code-block"],
  ["table"],
  [{ header: 1 }, { header: 2 }],
  [{ list: "ordered" }, { list: "bullet" }],
  [{ script: "sub" }, { script: "super" }],
  [{ indent: "-1" }, { indent: "+1" }],
  [{ direction: "rtl" }],

  [{ size: ["small", false, "large", "huge"] }],
  [{ header: [1, 2, 3, 4, 5, 6, false] }],

  [{ color: [] }, { background: [] }],
  [{ font: [] }],
  [{ align: [] }],
  // ['link', 'image', 'video'],
  ["clean"],
];

export default {
  components: {
    AgGridVue,
    ExportExcel,
    quillEditor,
  },
  data() {
    return {
      sender: "",
      email_: "",
      Ondisplay: false,
      isChecked: false,
      agents: [],
      list1: [],
      list2: [],
      roles: [],
      imgPop: false,
      file: "",
      showPreview: false,
      showImage: true,
      imagePreview: "",
      SsPreview: "",
      selectedImage: null,
      updateEv: false,
      prompt: false,
      emailContent: "",
      email_subject: "",
      editorOption: {
        modules: {
          toolbar: {
            container: toolbarOptions,
          },
          history: {
            delay: 1000,
            maxStack: 50,
            userOnly: false,
          },
          imageResize: {
            displayStyles: {
              backgroundColor: "black",
              border: "none",
              color: "white",
            },
            modules: ["Resize", "DisplaySize", "Toolbar"],
          },
        },
      },
      gridOptions: {
        rowHeight: 40,
        headerHeight: 40,
        onGridReady(params) {
          this.gridApi = params.api;
          this.gridColumnApi = params.columnApi;
          params.api.sizeColumnsToFit();
        },
      },
      headerTitle: [
        "ID",
        "Applications",
        "Company Name",
        "Agent Name",
        "Agent Email",
        "Branch",
        "Agent NIC",
        "Manager Name",
        "Company City",
        "Manager Email",
        "Mobile",
        "Secondary Person Name",
        "Secondary Number",
        "Address",
        "Account Title",
        "Account Number",
        "Bank Name",
        "Bank City",
        "Bank Address",
        "Of Kin Name",
        "Of Kin Contact",
        "Of Kin Email",
        "Relation with Agent",
        "Of Kin NIC",
      ],
      headerVal: [
        "ag_id",
        "total_rows",
        "company_name",
        "agent_name",
        "agent_email",
        "category",
        "nic_number",
        "manager_name",
        "company_city",
        "manager_email",
        "mobile",
        "secondary_contact_person",
        "secondary_contact_number",
        "address",
        "account_title",
        "account_number",
        "bank_name",
        "bank_city",
        "bank_address",
        "name",
        "ofkin_mobile",
        "email_address",
        "relation",
        "ofkin_nic",
      ],
      gridApi: null,
      searchQuery: "",
      // AgGrid
      defaultColDef: {
        sortable: true,
        resizable: true,
        suppressMenu: true,
      },
      columnDefs: [
        {
          headerName: "Avatar",
          field: "avatar",
          // width: 100,
          cellRendererFramework: Vue.extend(CellRendererLink),
        },
        {
          headerName: "ID",
          field: "ag_id",
          // width: 80,
        },
        {
          headerName: "Applications",
          field: "total_rows",
          // width: 150,
        },
        {
          headerName: "Company Name",
          field: "company_name",
          // width: 150,
        },

        {
          headerName: "Agent Name",
          field: "agent_name",
          // width: 150,
        },
        {
          headerName: "Agent Email",
          field: "agent_email",
          // width: 150,
        },
        // {
        //   headerName: "Role",
        //   field: this.$gates.hasRole("Administrator") ? "roles.0.name" : "",
        // },
        // {
        //   headerName: "Agent NIC",
        //   field: "nic_number",
        // },
        {
          headerName: "Branch",
          field: "category",
          // width: 150,
        },
        {
          headerName: "Manager Name",
          field: "manager_name",
          // width: 150,
        },
        {
          headerName: "Company City",
          field: "company_city",
          // width: 150,
        },
        {
          headerName: "Manager Email",
          field: "manager_email",
          // width: 150,
        },
        {
          headerName: "Mobile",
          field: "mobile",
          // width: 150,
        },
        // {
        //   headerName: "Secondary Person Name",
        //   field: "secondary_contact_person",
        // width: 150,
        // },
        // {
        //   headerName: "Secondary Number",
        //   field: "secondary_contact_number",
        // width: 150,
        // },

        // {
        //   headerName: "Address",
        //   field: "address",
        // width: 150,
        // },
        // {
        //   headerName: "Account Title",
        //   field: "account_title",
        // width: 150,
        // },
        // {
        //   headerName: "Account Number",
        //   field: "account_number",
        // width: 150,
        // },
        // {
        //   headerName: "Bank Name",
        //   field: "bank_name",
        // width: 150,
        // },
        // {
        //   headerName: "Bank City",
        //   field: "bank_city",
        // width: 150,
        // },
        // {
        //   headerName: "Bank Address",
        //   field: "bank_address",
        // width: 150,
        // },
        // {
        //   headerName: "Of Kin Name",
        //   field: "name",
        // width: 150,
        // },
        // {
        //   headerName: "Of Kin Contact",
        //   field: "ofkin_mobile",
        // width: 150,
        // },
        // {
        //   headerName: "Of Kin Email",
        //   field: "email_address",
        // width: 150,
        // },
        // {
        //   headerName: "Relation with Agent",
        //   field: "relation",
        // width: 150,
        // },
        // {
        //   headerName: "Of Kin NIC",
        //   field: "ofkin_nic",
        // width: 150,
        // },
        {
          headerName: "Status",
          field: "status",
          cellRendererFramework: Vue.extend(CellRendererStatus),
        },
        {
          headerName: "Actions",
          field: "actions",
          width: 300,
          cellRendererFramework: Vue.extend(CellRendererActions),
        },
      ],
      // Cell Renderer Components
      components: {},
    };
  },
  computed: {
    paginationPageSize() {
      if (this.gridApi) return this.gridApi.paginationGetPageSize();
      else return 30;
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
    editor() {
      return this.$refs.myQuillEditor.quill;
    },
  },
  mounted() {
    this.gridApi = this.gridOptions.api;
    this.fetchagents();
  },
  created() {
    this.fetchagents();
  },
  methods: {
    handleInputChange() {
      // This method will be called whenever the input value changes
      console.log("Input value changed:", this.email_);
      if (this.email_) {
        this.Ondisplay = false;
      }
      // You can perform any action or validation here
    },
    toggleCheckbox() {
      // The 'isChecked' variable holds the current state of the checkbox.
      console.log("Checkbox is checked: ", this.isChecked);
    },
    fetchagents() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios.get(`/api/admin/agentlist/1`).then((response) => {
        console.log("agents", response.data);

        this.agents = response.data.data;

        this.$vs.loading.close();
      });
    },
    updateSearchQuery(val) {
      this.gridApi.setQuickFilter(val);
    },

    handleFileUpload() {
      console.log("logss");
      /* Set the local file variable to what the user has selected.*/
      this.file = this.$refs.file.files[0];

      /*Initialize a File Reader object*/
      let reader = new FileReader();
      /*
          Add an event listener to the reader that when the file
          has been loaded, we flag the show preview as true and set the
          image to be what was read from the reader.
        */
      reader.addEventListener(
        "load",
        function () {
          this.showPreview = true;
          this.imagePreview = reader.result;
        }.bind(this),
        false
      );
      if (this.file) {
        if (/\.(jpe?g|png|gif)$/i.test(this.file.name)) {
          /*
              Fire the readAsDataURL method which will read the file in and
              upon completion fire a 'load' event which we will listen to and
              display the image in the preview.
            */
          reader.readAsDataURL(this.file);
        }
      }
    },
    chooseFiles() {
      let fileInputElement = this.$refs.file;
      fileInputElement.click();
      // document.getElementById("file").click();
    },
    removeUpdFile() {
      this.selectedImage = null;
      this.updateEv = false;
    },
    removeFile() {
      this.showPreview = false;
    },
    UpdateImage() {
      let fileInput = this.$refs.update;
      fileInput.click();
    },

    handleFileChange(event) {
      // const file = this.$refs.update.files[0];
      this.SsPreview = this.$refs.update.files[0];
      this.selectedImage = URL.createObjectURL(this.SsPreview);
      this.updateEv = true;
    },

    ComposeEmail() {
      const user = JSON.parse(localStorage.getItem("admin_user"));
      console.log(user.id);
      axios
        .get(`/api/admin/userget/${user.id}`)
        .then((response) => {
          // Handle the API response here
          console.log("agent call:", response.data.data.email);
          this.sender = response.data.data.email;
        })
        .catch((error) => {
          // Handle errors, e.g., show an error message
          console.error("Error posting data:", error);
          this.$vs.loading.close();
          this.ToasterFailed("Something went wrong.");
        });
      this.prompt = true;
    },
    SendEmail() {
      if (this.email_ == "") {
        this.Ondisplay = true;
      } else {
        this.Ondisplay = false;
      }
      this.$refs.form.validate().then((success) => {
        if (!success && !this.isChecked) {
          this.$vs.loading.close();
          return;
          // } else if (!this.isChecked) {
          //   console.log("dis", this.Ondisplay, "checked", this.isChecked);
          //   this.$vs.loading.close();
          //   return;
        } else if (this.isChecked) {
          this.$vs.dialog({
            type: "confirm",
            color: "danger",
            title: "Confirm Recipient",
            text: "This email will be forwarded to all agents.",
            accept: this.SendingEmail,
            acceptText: "Ok",
          });
        } else if (!this.isChecked && this.email_) {
          this.$vs.dialog({
            type: "confirm",
            color: "danger",
            title: "Confirm Recipient",
            text: "This email will be forwarded to " + this.email_,
            accept: this.SendingEmail,
            acceptText: "Ok",
          });
        }
      });
    },
    SendingEmail() {
      this.$vs.loading({
        scale: 0.9,
      });
      console.log("log", this.emailContent);
      console.log(this.file);
      let formData = new FormData();
      formData.append("sender", this.sender);
      formData.append("check", this.isChecked);
      formData.append("email", this.email_);
      formData.append("subject", this.email_subject);
      formData.append("image", this.file);
      formData.append("content", this.emailContent);
      axios
        .post("/api/admin/emailCompose", formData)
        .then((response) => {
          // Handle the API response here
          console.log("Data posted to API:", response.data);
          this.prompt = false;
          this.email_subject = "";
          this.emailContent = "";
          this.file = "";
          this.showPreview = false;
          this.$vs.loading.close();
          this.ToasterSuccess(response.data);
        })
        .catch((error) => {
          // Handle errors, e.g., show an error message
          console.error("Error posting data:", error);
          this.$vs.loading.close();
          this.ToasterFailed("Something went wrong.");
        });
    },
    onEditorBlur(editor) {
      // console.log('editor blur!', editor)
    },
    onEditorFocus(editor) {
      // console.log('editor focus!', editor)
    },
    onEditorReady(editor) {
      // console.log('editor ready!', editor)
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
.ag-unselectable {
  -webkit-agent-select: auto !important;
  -moz-agent-select: auto !important;
  -ms-agent-select: auto !important;
  agent-select: auto !important;
}
.con-vs-dialog {
  z-index: 252006 !important;
}
</style>
