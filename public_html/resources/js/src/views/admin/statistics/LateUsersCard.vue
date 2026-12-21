<template>
  <vx-card title="Late Users" class="attendance-users">
    <div slot="no-body" v-if="lateUsers != ''">
      <!-- CHART DATA -->
      <ul class="mb-1">
        <vs-list-item
          v-for="lateUser in lateUsers"
          :key="lateUser.id"
          :title="lateUser.name"
        >
          <template slot="avatar">
            <vs-avatar v-if="lateUser.user" :src="lateUser.user.avatar" />
            <vs-avatar v-else :text="lateUser.name" />
          </template>
        </vs-list-item>
      </ul>
    </div>
    <div v-else class="slide-content" slot="no-body">
      <span class="center-text">Awaiting upload</span>
    </div>
  </vx-card>
</template>

<script>
export default {
  props: {
    lateUsers: {
      type: Array,
      default: [],
    },
  },
};
</script>
<style>
.slide-content {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 290px; /* Adjust the height of the carousel slide */
  /* background-color: #f0f0f0; Background color for better visibility */
}

.center-text {
  text-align: center;
  font-size: 11px;
  font-weight: bold;
  position: absolute; /* Ensure it's properly centered */
  left: 50%;
  top: 40%;
  transform: translate(-50%, -50%);
}
</style>
