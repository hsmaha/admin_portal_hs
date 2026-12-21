<template>
  <div
    v-if="params.data.apply_link"
    class="flex items-center"
  >
    <a
      :href="params.data.apply_link"
      class="text-inherit hover:text-primary"
      target="_blank"
    >{{ params.data.apply_link }}</a>
  </div>
</template>

<script>
export default {
  name: 'CellRendererApplyLink',
  computed: {
      
  }
}
</script>
