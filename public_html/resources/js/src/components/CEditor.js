export default {
  data() {
    return {
      body: null,
      editorConfig: {
        height: 400,
        uploadUrl: "/ckfinder/connector?command=QuickUpload&type=Files&responseType=json",
        filebrowserBrowseUrl: "/ckfinder/browser",
        filebrowserImageBrowseUrl: "/ckfinder/browser?type=Images",
        filebrowserUploadUrl: "/ckfinder/connector?command=QuickUpload&type=Files",
        filebrowserImageUploadUrl: "/ckfinder/connector?command=QuickUpload&type=Images",
        extraPlugins: "filemanager,font,justify,basicstyles",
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
    };
  },
  methods: {
    savePost(apiEndpoint, postData) {
      this.$vs.loading({ scale: 0.9 });
      axios
        .post(apiEndpoint, postData)
        .then(() => {
          this.$vs.notify({
            title: "Success",
            text: "Post saved successfully!",
            color: "success",
            iconPack: "feather",
            position: "bottom-center",
            icon: "icon-check-circle",
          });
          this.body = null;
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
  },
};
