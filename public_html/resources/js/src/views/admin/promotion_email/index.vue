<template>
  <div>
    <vs-button @click="ComposeEmail()">Compose Email</vs-button>
    <vs-popup title="" :active.sync="prompt" @close="close()">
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
            <div style="padding-top: 50px; padding-bottom: 50px; margin-bottom: 10px">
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
    </vs-popup>
  </div>
</template>

<script>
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
    quillEditor,
  },
  data() {
    return {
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
    };
  },
  methods: {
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
      this.prompt = true;
    },
    SendEmail() {
      this.$vs.loading({
        scale: 0.9,
      });
      console.log("log", this.emailContent);
      console.log(this.file);
      let formData = new FormData();
      formData.append("email", this.email_subject);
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
  computed: {
    editor() {
      return this.$refs.myQuillEditor.quill;
    },
  },
};
</script>
