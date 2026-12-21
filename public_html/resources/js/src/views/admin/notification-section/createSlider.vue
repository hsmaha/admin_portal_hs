<template>
  <div>
    <div class="vx-row text-center">
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <vs-card>
          <div class="radio-option">
            <input type="radio" name="options" value="1" v-model="selectedOption" />
            <h4>Slide One</h4>
          </div>
        </vs-card>
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <vs-card>
          <div class="radio-option">
            <input type="radio" name="options" value="2" v-model="selectedOption" />
            <h4>Slide Two</h4>
          </div>
        </vs-card>
      </div>
      <div class="vx-col md:w-1/5 sm:w-1/2 w-full">
        <vs-card>
          <div class="radio-option">
            <input type="radio" name="options" value="3" v-model="selectedOption" />
            <h4>Slide Three</h4>
          </div>
        </vs-card>
      </div>
    </div>

    <div class="vx-row mb-6 mt-4">
      <div class="vx-col w-full">
        <ValidationProvider v-slot="{ errors }" name="Body" rules="required" vid="body">
          <ckeditor
            id="post_editor"
            v-model="body"
            :config="editorConfig"
            tag-name="textarea"
            editor-url="/ckeditor/ckeditor.js"
          />
          <span class="text-danger text-sm">{{ errors[0] }}</span>
        </ValidationProvider>
      </div>
    </div>
    <div class="vx-row">
      <div class="vx-col w-full">
        <div class="mt-8 flex flex-wrap items-center justify-end">
          <vs-button
            class="button-with-loading vs-con-loading__container"
            @click.prevent="savePost()"
            >Save Post</vs-button
          >
        </div>
      </div>
    </div>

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
import CKEditor from "ckeditor4-vue";
import VueSlickCarousel from "vue-slick-carousel";
import "vue-slick-carousel/dist/vue-slick-carousel.css";
// import "ckeditor4-vue/styles.css";
export default {
  components: {
    ckeditor: CKEditor.component,
    VueSlickCarousel,
  },
  data() {
    return {
      selectedOption: "",
      items: [
        {
          id: 1,
          content:
            '<p><span style="color:#f39c12"><span style="font-family:Courier New,Courier,monospace"><span style="font-size:22px"><strong><span style="background-color:#2980b9">sfsfdgdg</span></strong></span></span></span></p>',
        },
        { id: 2, content: "Item 2" },
      ],
      editorConfig: {
        height: 400,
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
      body: null,
      editorData: "<p>Type your content here!</p>",
      slickSettings: {
        dots: true, // Show navigation dots
        arrows: true, // Show next/prev arrows
        infinite: true, // Enable infinite scrolling
        slidesToShow: 1, // Number of visible slides
        slidesToScroll: 1, // Number of slides to scroll at a time
        autoplay: true, // Enable auto slide
        autoplaySpeed: 2000, // Speed of auto slide in milliseconds (2 seconds)
        pauseOnHover: true, // Pause auto slide when hovered
      },
    };
  },
  methods: {
    savePost() {
      console.log("body", this.body);

      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .post(`/api/admin/createSlide`, {
          body: this.body,
          order: this.selectedOption,
        })
        .then((response) => {
          console.log(response);
          this.ToasterSuccess("Slide Added successfully");
          this.$root.$emit("update-slide");
          this.body = null;
        })
        .finally(() => {
          this.$vs.loading.close();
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
.radio-option {
  display: flex; /* Makes the radio button and text side by side */
  align-items: center; /* Aligns them vertically in the center */
  gap: 8px; /* Adds spacing between the radio button and the text */
}

.radio-option h4 {
  margin: 0; /* Removes default margin for the heading */
}
/* Container for the carousel */
/* .carou */
/* Individual slides */
.slick-myslide {
  /* text-align: center; */
  padding: 20px;
  box-sizing: border-box;
  background: #fff; /* White background for each slide */
  border: 1px solid #ccc;
  border-radius: 10px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Optional shadow */
}
</style>
