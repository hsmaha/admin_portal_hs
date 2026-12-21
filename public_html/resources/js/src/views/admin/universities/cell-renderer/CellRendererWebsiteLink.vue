<template>
  <div
    v-if="params.data.website_link"
    class="flex items-center"
  >
    <a
      :href="params.data.website_link"
      class="text-inherit hover:text-primary"
      target="_blank"
    >{{ params.data.website_link }}</a>
  </div>
</template>

<script>
export default {
  name: 'CellRendererWebsiteLink',
  computed: {
       
  }
}
</script>
