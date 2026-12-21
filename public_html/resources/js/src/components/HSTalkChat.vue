<template>
  <div class="chat-list">
    <vs-row>
      <vx-card v-if="tasks != ''" :title="title" class="overflow-hidden scroll-container">
        <div class="blinking-text">You have new Tasks!</div>
        <div class="vx-card__body">
          <badger-accordion>
            <!-- First Item -->
            <badger-accordion-item
              v-for="(task, index) in tasks"
              :key="task.id"
              class="accor"
            >
              <!-- Dynamic Header -->
              <template slot="header">
                <div class="accordion-header">
                  Task {{ index + 1 }} - Deadline: {{ task.deadline }}
                </div>
              </template>
              <!-- Dynamic Content -->
              <template slot="content">
                <div class="accordion-content">
                  <div>{{ task.body }}</div>
                  <div v-if="task.progress == 0" class="text-right">
                    <vs-button
                      class="p-2"
                      size="small"
                      type="border"
                      color="success"
                      @click="updateProgress(task.id)"
                      >Completed</vs-button
                    >
                  </div>
                  <div v-else>
                    <vs-chip class="ag-grid-cell-chip text-right mt-2" color="success">
                      <span>Completed</span>
                    </vs-chip>
                  </div>
                </div>
              </template>
            </badger-accordion-item>
          </badger-accordion>
          <!-- Second Item
          <badger-accordion>
            <badger-accordion-item>
              <template slot="header">
                <div class="accordion-header">Task2</div>
              </template>
              <template slot="content">
                <div class="accordion-content">Second Accordion Content</div>
              </template>
            </badger-accordion-item>
          </badger-accordion>

          <badger-accordion>
            <badger-accordion-item>
              <template slot="header">
                <div class="accordion-header">Task3</div>
              </template>
              <template slot="content">
                <div class="accordion-content">Second Accordion Content</div>
              </template>
            </badger-accordion-item>
          </badger-accordion>

          <badger-accordion>
            <badger-accordion-item>
              <template slot="header">
                <div class="accordion-header">Task4</div>
              </template>
              <template slot="content">
                <div class="accordion-content">Second Accordion Content</div>
              </template>
            </badger-accordion-item>
          </badger-accordion> -->
        </div>
      </vx-card>
      <vx-card :title="title" v-else class="scroll-container"
        ><div class="slide-content">
          <p class="center-text">No task available</p>
        </div></vx-card
      >
    </vs-row>
  </div>
</template>

<script>
import vuescroll from "vuescroll";
import { Mentionable } from "vue-mention";
import { BadgerAccordion, BadgerAccordionItem } from "vue-badger-accordion";

export default {
  components: {
    Mentionable,
    vuescroll,
    BadgerAccordion,
    BadgerAccordionItem,
  },
  props: {
    title: {
      type: String,
    },
    type: {
      type: String,
    },
  },
  data() {
    return {
      chatMsg: "",
      page: 1,
      moreMessages: 0,
      selectChat: 0,
      loading: false,
      pagination: [],
      users: [],
      user: JSON.parse(localStorage.getItem("admin_user")),
      messages: [],
      tasks: [],
    };
  },
  computed: {
    usersMapped() {
      return this.users.map((user) => {
        return {
          value: user.name,
          label: user.name,
        };
      });
    },
    hasSentPreviousMsg() {
      return (last_sender, current_sender) => last_sender == current_sender;
    },
  },
  watch: {
    page(newVal, oldVal) {
      this.fetchMessages();
      this.scrollToTop();
    },
  },
  updated() {
    if (this.moreMessages === 0) {
      this.scrollToBottom();
    }
  },
  mounted() {
    this.scrollToBottom();
  },
  beforeMount() {
    console.log("workinf");
    this.getTask();
    this.users = this.$store.state.onlineUsers;
  },
  created() {
    Echo.private("openchat").listen("OpenMessageSent", (e) => {
      const new_message = {
        is_sent: false,
        message: e.message,
        created_at: new Date(),
        type: this.type,
        sender: {
          id: e.user.id,
          avatar: e.user.avatar,
        },
      };
      this.messages.push(new_message);
      if (!this.loading) {
        this.scrollToBottom();
      }
    });
  },
  methods: {
    updateProgress(value) {
      this.$vs.dialog({
        type: "confirm",
        color: "success",
        title: "Confirm Update",
        text: `Mark it as completed?`,
        accept: () => this.UpdateRecord(value), // Use function reference
        acceptText: "Mark",
      });
    },
    UpdateRecord(val) {
      console.log("Update triggered for:", val);

      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/updateUNotif/${val}`)
        .then((response) => {
          this.ToasterSuccess("Updated");
          this.$root.$emit("update-task-status");
        })
        .catch((error) => {
          this.ToasterFailed(error.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    getTask() {
      const user = JSON.parse(localStorage.getItem("admin_user"));

      axios
        .get(`/api/admin/getSingleTargAlert/${user.id}`)
        .then((response) => {
          console.log("task", response.data);
          this.tasks = response.data.data;
        })
        .catch((error) => {
          this.ToasterFailed(error);
        })
        .finally(() => {});
    },

    fetchMessages() {
      this.loading = true;
      axios
        .get(route("admin.openchat.index"), {
          params: {
            page: this.page,
            type: this.type,
          },
        })
        .then((response) => {
          this.pagination = response.data;
          if (this.messages.length > 0) {
            this.moreMessages = response.data.data;
            this.messages = [...this.moreMessages, ...this.messages];
          } else {
            this.messages = response.data.data.reverse();
          }
        })
        .finally(() => {
          this.loading = false;
        });
    },

    isSameDay(time_to, time_from) {
      const date_time_to = new Date(Date.parse(time_to));
      const date_time_from = new Date(Date.parse(time_from));
      return (
        date_time_to.getFullYear() === date_time_from.getFullYear() &&
        date_time_to.getMonth() === date_time_from.getMonth() &&
        date_time_to.getDate() === date_time_from.getDate()
      );
    },
    toDate(time) {
      const locale = "en-us";
      const date_obj = new Date(Date.parse(time));
      const monthName = date_obj.toLocaleString(locale, {
        month: "short",
      });
      return `${date_obj.getDate()} ${monthName}`;
    },
    copyMessage(value) {
      this.$clipboard(value);
      this.ToasterSuccess("Copied to clipboard");
    },
    ToasterSuccess(message) {
      this.$vs.notify({
        title: "Success",
        text: message,
        color: "success",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-check-circle",
      });
    },
    ToasterFailed(message) {
      this.$vs.notify({
        title: "Failed",
        text: message,
        color: "danger",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-alert-circle",
      });
    },
    nextPage() {
      this.page += 1;
      this.scrollToTop();
    },
    scrollToBottom() {
      this.$refs["chatContainer"].scrollTo({ y: "100%" });
    },
    scrollToTop() {
      this.$nextTick(() => {
        this.$refs.chatContainer.$el.scrollTop = 9999999;
      });
    },
    profileLink(id) {
      if (this.$gates.hasPermission("users_view_action")) {
        return `/admin/users/view/${id}`;
      }
    },
    deleteMessageConfirm(item) {
      this.selectChat = item;
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: "Remove Message",
        text: "Are you sure you want to remove this message?",
        accept: this.deleteMessage,
      });
    },
    deleteMessage() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .delete(route("admin.openchat.destroy", [this.selectChat.id]))
        .then((resp) => {
          if (resp.data.status) {
            const index = this.messages.indexOf(this.selectChat);
            this.messages.splice(index, 1);
            this.ToasterSuccess(resp.data.message);
          } else {
            this.ToasterFailed("Something went wrong.");
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
          this.ToasterFailed(err.data.message);
        });
    },
  },
};
</script>
<style lang="scss" scoped>
.scroll-container {
  height: 380px; /* Set a max height for the scrollable area */
  overflow-y: auto; /* Enable vertical scrolling */
  border: 1px solid #ddd; /* Optional border for clarity */
  // padding: 10px;
}

.vx-card .vx-card__body {
  max-height: 300px; /* Set a maximum height for the content area */
  overflow-y: auto; /* Enable vertical scrolling */
  padding: 0;
}

.badger-accordion-item {
  margin-bottom: 10px; /* Spacing between accordion items */
}

.accordion-header {
  background-color: #091352; /* Purple background */
  color: white; /* White text */
  padding: 10px;
  font-weight: bold;
  margin: 8px;
}

.accordion-content {
  background-color: #f9f9f9; /* Light gray for content */
  padding: 10px;
}
.blinking-text {
  font-size: 15px; /* Adjust the font size */
  font-weight: bold;
  color: #e1ae08; /* Red color for visibility */
  animation: blink-animation 1s steps(2, start) infinite;
}

@keyframes blink-animation {
  50% {
    opacity: 0;
  }
}
.slide-content {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 290px; /* Adjust the height of the carousel slide */
  background-color: #f0f0f0; /* Background color for better visibility */
}

.center-text {
  text-align: center;
  font-size: 11px;
  font-weight: bold;
  position: absolute; /* Ensure it's properly centered */
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
}
.ag-grid-cell-chip {
  &.vs-chip-success {
    background: rgba(var(--vs-success), 0.15);
    color: rgba(var(--vs-success), 1) !important;
    font-weight: 500;
  }
  &.vs-chip-warning {
    background: rgba(var(--vs-warning), 0.15);
    color: rgba(var(--vs-warning), 1) !important;
    font-weight: 500;
  }
  &.vs-chip-danger {
    background: rgba(var(--vs-danger), 0.15);
    color: rgba(var(--vs-danger), 1) !important;
    font-weight: 500;
  }
  &.vs-chip-primary {
    background: rgba(var(--vs-primary), 0.15);
    color: rgba(var(--vs-primary), 1) !important;
    font-weight: 500;
  }
  &.vs-chip-dark {
    background: rgba(var(--vs-dark), 0.15);
    color: rgba(var(--vs-dark), 1) !important;
    font-weight: 500;
  }
}
</style>
