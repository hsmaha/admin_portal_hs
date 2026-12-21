<template>
  <div>
    <div class="flex items-center gap-2" @click="viewHistory">
      <vs-button size="small">View History</vs-button>
    </div>
  </div>
</template>
<script>
import Vue from "vue";
export default Vue.extend({
  name: "InterviewPrepCellRenderer",
  methods: {
    viewHistory() {
      this.$router.push({
        name: "admin-interview-history",
        params: {
          id: this.params.data.id,
        },
      });
    },
  },
});
</script>
