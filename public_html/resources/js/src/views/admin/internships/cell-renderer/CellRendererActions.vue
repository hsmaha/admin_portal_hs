<template>
  <div :style="{ direction: $vs.rtl ? 'rtl' : 'ltr' }">
    <feather-icon
      icon="EyeIcon"
      svg-classes="h-5 w-5 hover:text-primary cursor-pointer"
      @click="viewRecord"
    />
  </div>
</template>

<script>
export default {
  name: 'CellRendererActions',
  methods: {
    viewRecord () {
      this.$root.$emit('internship-view', this.params.data)
    }
  }
}
</script>
