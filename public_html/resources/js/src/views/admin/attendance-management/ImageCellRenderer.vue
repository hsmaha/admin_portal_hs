<template>
  <div class="flex items-center">
    <vs-avatar
      :src="params.data.user.avatar"
      class="flex-shrink-0 mr-2"
      size="30px"
      @click="$router.push(url)"
    />
    <router-link
      :to="url"
      class="text-inherit hover:text-primary"
      @click.stop.prevent
    />
  </div>
</template>

<script>
export default {
  name: 'ImageCellRenderer',
  computed: {
    url () {
      if (this.$gates.hasPermission('users_view_action')) {
        return `/admin/users/view/${  this.params.data.id}`
      }
      return null
    }
  }
}
</script>
