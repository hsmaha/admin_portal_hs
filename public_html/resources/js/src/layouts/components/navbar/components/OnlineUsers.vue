<template>
  <VuePerfectScrollbar :key="$vs.rtl" class="" :settings="settings">
    <ul v-if="allActiveUsers" class="page-suggestions-list inline-flex">
      <li
        v-for="(user, index) in allActiveUsers"
        :key="index"
        class="page-suggestion flex items-center mb-0 mr-2"
        :class="{
          'offline-user': !user.isOnline,
        }"
      >
        <router-link :to="{ name: 'admin-chat', query: { user: user.id } }">
          <div class="mr-3">
            <vs-chip v-if="user.unseen_messages" class="number" color="danger"
              >{{ user.unseen_messages }}
            </vs-chip>

            <div class="relative inline-block">
              <vs-avatar class="m-0" :src="user.avatar" size="35px" />
              <span v-if="user.isOnline" class="badge-circle m-0" />
            </div>
            <p class="font-medium m-0">
              {{ user.name | capitalize }}
            </p>
          </div>
        </router-link>
      </li>
    </ul>
  </VuePerfectScrollbar>
</template>
<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
export default {
  components: {
    VuePerfectScrollbar,
  },
  data() {
    return {
      loggedUser: JSON.parse(localStorage.getItem("admin_user")),
      settings: {
        maxScrollbarLength: 60,
        wheelSpeed: 0.6,
      },
    };
  },
  computed: {
    allActiveUsers() {
      this.$store.state.onlineUsers.sort((a, b) => {
        // Check if 'status' is defined and equal to 'true'
        const aStatus = "status" in a ? a.isOnline === true : false;
        const bStatus = "status" in b ? b.isOnline === true : false;

        // Sort users based on the 'status' condition
        if (aStatus && !bStatus) {
          return -1;
        } else if (!aStatus && bStatus) {
          return 1;
        }

        // If both have the same 'status' condition or both lack the 'status' property
        return 0;
      });
      return this.$store.state.onlineUsers.filter(
        (user) => user.id !== this.loggedUser.id
      );
    },
  },
  mounted() {
    this.loggedUser = JSON.parse(localStorage.getItem("admin_user"));
    Echo.join("online")
      .here((onlineUsers) => {
        onlineUsers.forEach((onlineUser) => {
          this.$store.commit("addUserToOnline", onlineUser);
        });
      })
      .joining((user) => {
        this.$store.commit("addUserToOnline", user);
      })
      .leaving((LeavingUser) => {
        this.$store.commit("removeOnlineUser", LeavingUser);
      });

    // Echo.private(`message.${this.loggedUser.id}`).listen(
    //   'MessageSent',
    //   e => {
    //     this.$store.commit('onlineUserUnseenMessageIncreament', {
    //       id: e.payload.sender_id
    //     })
    //   }
    // )
  },
};
</script>

<style lang="scss">
.offline-user {
  filter: grayscale(100%);
}

.badge-circle {
  position: absolute;
  bottom: 0;
  right: 0;
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background-color: #28c76f;
  border: 2px solid #fff;
  box-sizing: content-box;
}
</style>
