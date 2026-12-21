<template>
    <div>
      <vs-button @click="ComposeEmail()"> Compose Email </vs-button>
  
      <!-- <vs-input v-model="email" @input="filterSuggestions" placeholder="Enter your email" />
      <ul v-if="filteredSuggestions.length" class="suggestions">
        <li
          v-for="(suggestion, index) in filteredSuggestions"
          @click="selectSuggestion(index)"
        >
          {{ suggestion }}
        </li>
      </ul> -->
      <vs-popup title=""  :active.sync="prompt" @close="close()">
      
        <ckeditor
          v-model="editorContent"
          :config="editorConfig"
          :height="editorHeight"
        ></ckeditor>
      
      <vs-button @click="PostEmail()">post
      </vs-button>
      </vs-popup>
    </div>
  </template>
  <script>
import CKEditor from 'ckeditor4-vue';
  export default {
    components: {
      ckeditor: CKEditor.component,
    },
    data() {
      return {
   editorContent: '',
        editorConfig: {
          // CKEditor configuration options
          toolbar: [
            ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript'],
            ['NumberedList', 'BulletedList', 'Outdent', 'Indent', 'Blockquote'],
            ['JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock'], // Align options
            ['Link', 'Unlink', 'Image', 'Table', 'HorizontalRule'],
            ['RemoveFormat', 'Source', 'Normal'], // Normal text style
          ],
          extraPlugins: 'justify',
          
        },
        editorHeight: '400px', // Adjust the height as needed
         
        test:"",
        prompt:false,
        email: "", // User's input
        emailSuggestions: [], // List of previously entered emails
        filteredSuggestions: [], // Filtered suggestions based on user input
      };
    },
  
    methods: {
      
      PostEmail(){
         const dataToPost = {
          content: this.editorContent,
        };
        console.log("log1",this.editorContent);
        console.log("log2",dataToPost);
        // Assuming you're using Axios for HTTP requests
        // axios
        //   .post('/api/your-endpoint', dataToPost)
        //   .then((response) => {
        //     // Handle the API response here
        //     console.log('Data posted to API:', response.data);
        //   })
        //   .catch((error) => {
        //     // Handle errors, e.g., show an error message
        //     console.error('Error posting data:', error);
        //   });
      },
      ComposeEmail(){
        this.prompt=true;
      },
      filterSuggestions() {
        console.log("ghg", this.email);
        if (this.email) {
          console.log("ifchala");
  
          this.emailSuggestions = [
            "john@example.com",
            "jane@example.com",
            "test@example.com",
          ];
        } else {
          console.log("elsechala");
          this.emailSuggestions = [];
        }
        const input = this.email.toLowerCase();
        this.filteredSuggestions = this.emailSuggestions.filter((suggestion) =>
          suggestion.toLowerCase().includes(input)
        );
      },
      selectSuggestion(index) {
        this.email = this.filteredSuggestions[index];
        // Optionally, you can hide the suggestions dropdown here
      },
    },
  };
  </script>
  <style>
  .editor{height: 400px;}
  /* CSS for CKEditor image popup */
  .ckeditor-image-popup {
    z-index: 1000000; /* Adjust this value as needed */
  }
  
  /* CSS for CKEditor table popup */
  .ckeditor-table-popup {
    z-index: 1000000; /* Adjust this value as needed */
  }
  .vue-popup {
    z-index: 900; /* Adjust this value as needed */
  }
  /* .cke_dialog_contents_body {
    
  } */
  /* .cke_dialog_body {} */
  /* class="cke_reset_all cke_dialog_container cke_1 cke_editor_editor1_dialog " */
  /* .cke_reset_all .cke_dialog_container .cke_1 .cke_editor_editor1_dialog {
    z-index: 210010
  } */
  .cke_dialog_container {
    z-index: 210010 !important;
  }
  
  </style>