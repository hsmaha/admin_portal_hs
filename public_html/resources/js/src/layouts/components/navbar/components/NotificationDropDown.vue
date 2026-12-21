<template>
  <!-- NOTIFICATIONS -->
  <vs-dropdown
    vs-custom-content
    vs-trigger-click
    class="cursor-pointer"
  >
    <feather-icon
      icon="BellIcon"
      class="cursor-pointer mt-1 sm:mr-6 mr-2"
      :badge="total"
      color="danger"
    />

    <vs-dropdown-menu
      class="notification-dropdown dropdown-custom vx-navbar-dropdown"
    >
      <div class="notification-top text-center p-5 bg-primary text-white">
        <h3 class="text-white">
          {{ total }} New
        </h3>
        <p class="opacity-75">
          App Notifications
        </p>
      </div>

      <VuePerfectScrollbar
        ref="mainSidebarPs"
        :key="$vs.rtl"
        class="scroll-area--nofications-dropdown p-0 mb-10"
        :settings="settings"
      >
        <ul class="bordered-items">
          <li
            v-for="(notify, index) in notifications"
            :key="index"
            class="flex justify-between px-4 py-4 notification cursor-pointer"
            @click="markAsRead(notify.id,notify.sender.id)"
          >
            <div class="flex items-start">
              <feather-icon
                icon="MessageSquareIcon"
                :svg-classes="[
                  `text-primary`,
                  'stroke-current mr-1 h-6 w-6'
                ]"
              />
              <div class="mx-2">
                <span
                  class="font-medium block notification-title"
                  :class="[`text-primary`]"
                >{{ notify.title }}</span>
                <small>{{ notify.body }}</small>
              </div>
            </div>
            <small class="mt-1 whitespace-no-wrap">{{
              elapsedTime(notify.created)
            }}</small>
          </li>
        </ul>
      </VuePerfectScrollbar>

      <div
        class="
        checkout-footer
        fixed
        bottom-0
        rounded-b-lg
        text-primary
        w-full
        p-2
        font-semibold
        text-center
        border
        border-b-0
        border-l-0
        border-r-0
        border-solid
        d-theme-border-grey-light
        cursor-pointer"
      >
        <span v-if="total == 0">You don't have any unread notifications.</span>
        <span
          v-else
          @click.prevent="markAllRead()"
        >Mark All as Read</span>
      </div>
    </vs-dropdown-menu>
  </vs-dropdown>
</template>

<script>
import VuePerfectScrollbar from 'vue-perfect-scrollbar'

export default {
  components: {
    VuePerfectScrollbar
  },
  data () {
    return {
      hold: '',
      total: 0,
      notifications: [],
      user: JSON.parse(localStorage.getItem('admin_user')),
      settings: {
        maxScrollbarLength: 60,
        wheelSpeed: 0.6
      }
    }
  },
  computed: {
    hasUnread () {
      return this.total > 0
    }
  },

  mounted () {
    this.fetchNotifications()

    if (window.Echo) {
      this.listen()
    }
  },
  methods: {
    fetchNotifications (limit = 5) {
      axios
        .get(route('admin.notifications'), { params: { limit } })
        .then(({ data: { total, notifications } }) => {
          this.total = total
          // this.notifications = notifications.data;
          this.notifications = notifications.map(
            ({ id, data, created, type }) => {
              return {
                id,
                title: data.title,
                body: data.body,
                created,
                type,
                sender: {
                  id: data.sender.id ? data.sender.id : 0
                }
              }
            }
          )

        })
    },
    markAsRead (id, senderId) {
      const index = this.notifications.findIndex(n => n.id === id)
      if (index > -1 && senderId > 0) {
        this.total--
        axios.post(route('admin.notifications.markread', id)).then(() => {
          this.$router.push({ name: 'admin-chat', query: { user: senderId }}).catch(e => {
          })
        })
        this.notifications.splice(index, 1)
      }
    },

    markAllRead () {
      this.total = 0
      this.notifications = []
      axios.post(route('admin.notifications.markallread'))
    },

    playSound () {
      const audio = new Audio('/message-tone.mp3')
      audio.play()
    },

    listen () {
      window.Echo.private(`App.User.${  this.user.id}`).notification(
        notification => {
          this.playSound()
          this.total++
          this.notifications.unshift(notification)
        }
      )
    },
    elapsedTime (startTime) {
      const x = new Date(startTime)
      const now = new Date()
      let timeDiff = now - x
      timeDiff /= 1000

      const seconds = Math.round(timeDiff)
      timeDiff = Math.floor(timeDiff / 60)

      const minutes = Math.round(timeDiff % 60)
      timeDiff = Math.floor(timeDiff / 60)

      const hours = Math.round(timeDiff % 24)
      timeDiff = Math.floor(timeDiff / 24)

      const days = Math.round(timeDiff % 365)
      timeDiff = Math.floor(timeDiff / 365)

      const years = timeDiff

      if (years > 0) {
        return `${years + (years > 1 ? ' Years ' : ' Year ')  }ago`
      } else if (days > 0) {
        return `${days + (days > 1 ? ' Days ' : ' Day ')  }ago`
      } else if (hours > 0) {
        return `${hours + (hours > 1 ? ' Hrs ' : ' Hour ')  }ago`
      } else if (minutes > 0) {
        return `${minutes + (minutes > 1 ? ' Mins ' : ' Min ')  }ago`
      } else if (seconds > 0) {
        return seconds + (seconds > 1 ? ' sec ago' : 'just now')
      }

      return 'Just Now'
    }
       
  }
}
</script>
