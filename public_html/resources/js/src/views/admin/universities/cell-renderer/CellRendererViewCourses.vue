<template>
  <div class="flex items-center">
    <router-link
        
      v-permission="'universities_courses_action'"
      :to="url"
      class="text-inherit hover:text-primary"
      @click.stop.prevent
    >View Courses</router-link>
  </div>
</template>

<script>
export default {
  name: 'CellRendererViewCourses',
  computed: {
    url () {
      return `/admin/courses/${  this.params.data.id}`
    }
  }
}
</script>
