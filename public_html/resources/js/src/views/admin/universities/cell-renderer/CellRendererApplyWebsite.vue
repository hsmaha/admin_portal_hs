<template>
  <div
    v-if="params.data.apply_website"
    class="flex items-center"
  >
    <a
      :href="params.data.apply_website"
      class="text-inherit hover:text-primary"
      target="_blank"
    >{{ params.data.apply_website }}</a>
  </div>
</template>

<script>
export default {
  name: 'CellRendererApplyWebsite',
  computed: {
      
  }
}
</script>
