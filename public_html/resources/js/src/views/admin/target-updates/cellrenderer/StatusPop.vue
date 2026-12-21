<template>
  <div>
    <span v-if="truncatedText.length <= 20">{{ truncatedText }}</span>
    <span v-else>
      {{ truncatedText }}
      <!-- <vs-button @click="showFullText" class="view-button">View</vs-button> -->
      <a
        href="javascript:void(0)"
        class="bg-primary text-white p-2"
        @click="showFullText()"
        ><small>View</small></a
      >
    </span>

    <vs-popup title="Target Updates" :active.sync="showModal">
      <div class="modal-content">
        <p>{{ fullText }}</p>
        <div class="vx-row">
          <div class="vx-col w-full">
            <div class="mt-8 flex flex-wrap items-center justify-end">
              <vs-button @click="showModal = false">Close</vs-button>
            </div>
          </div>
        </div>
      </div>
    </vs-popup>
  </div>
</template>

<script>
export default {
  props: {
    data: Object, // Expecting `params.data`
  },
  data() {
    return {
      showModal: false,
      fullText: "",
    };
  },
  computed: {
    truncatedText() {
      console.log("hn", this.params.data.target_update?.length);
      return this.params.data.target_update?.length > 20
        ? this.params.data.target_update.substring(0, 20) + "....."
        : this.params.data.target_update || "";
    },
  },
  methods: {
    showFullText() {
      this.fullText = this.params.data.target_update;
      this.showModal = true;
    },
  },
};
</script>

<style>
.modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
}
.modal-content {
  background: white;
  padding: 20px;
  border-radius: 5px;
}
</style>
