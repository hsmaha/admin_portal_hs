<template>
  <div>
    <div
      v-for="(counselor, index) in counselors"
      :key="index"
      v-permission="'counselor_selection_view'"
    >
      <span v-if="counselor.id == params.data.user_id">{{
        counselor.name
      }}</span>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CellRendererCounselor',
  components: {},
  data () {
    return {
      counselors: this.$store.state.allCounselors,
      counselor_id: null
    }
  },
  mounted () {
    if (this.params.data.user) {
      this.counselor_id = this.params.data.user.id
    }
  },
  methods: {
  }
}
</script>
