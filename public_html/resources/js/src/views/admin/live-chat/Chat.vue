<template>
  <div
    id="chat-app"
    class="border border-solid d-theme-border-grey-light rounded relative overflow-hidden"
  >
    <vs-sidebar
      id="chat-list-sidebar"
      v-model="isChatSidebarActive"
      class="items-no-padding"
      parent="#chat-app"
      :click-not-close="clickNotClose"
      :hidden-background="clickNotClose"
    >
      <!-- USER PROFILE SIDEBAR -->
      <user-profile
        v-if="activeChatUser"
        :active="activeProfileSidebar"
        :user-id="userProfileId"
        :user-details="activeChatUser"
        class="user-profile-container"
        :is-logged-in-user="isLoggedInUserProfileView"
        @closeProfileSidebar="closeProfileSidebar"
      />

      <div class="chat__profile-search flex p-4">
        <div class="relative inline-flex">
          <vs-avatar
            v-if="loggedInUser"
            class="m-0 border-2 border-solid border-white"
            :src="loggedInUser.avatar"
            size="40px"
          />
          <div
            class="h-3 w-3 border-white border border-solid rounded-full absolute right-0 bottom-0"
            :class="'bg-' + getStatusColor(true)"
          />
        </div>
        <vs-input
          v-model="searchContact"
          icon-no-border
          icon="icon-search"
          icon-pack="feather"
          class="w-full mx-5 input-rounded-full"
          placeholder="Search or start a new chat"
        />

        <feather-icon
          class="md:inline-flex lg:hidden -ml-3 cursor-pointer"
          icon="XIcon"
          @click="toggleChatSidebar(false)"
        />
      </div>

      <vs-divider class="d-theme-border-grey-light m-0" />
      <div
        v-show="contact_loading"
        class="contact-loading"
      >
        <i class="fa fa-spinner fa-spin fa-2x" />
      </div>
      <VuePerfectScrollbar
        :key="$vs.rtl"
        class="chat-scroll-area pt-4"
        :settings="settings"
      >
        <div
          id="div-with-loading"
          class="chat__chats-list mb-8 vs-con-loading__container"
        >
          <h3 class="text-primary mb-5 px-4">
            Chats
          </h3>
          <ul class="chat__active-chats bordered-items">
            <li
              v-for="(contact, index) in allActiveUsers"
              :key="index"
              class="cursor-pointer"
              @click="updateActiveChatUser(contact)"
            >
              <chat-contact
                show-last-msg
                :contact="contact"
                :is-active-chat-user="isActiveChatUser(contact.id)"
              />
            </li>
          </ul>
        </div>
      </VuePerfectScrollbar>
    </vs-sidebar>

    <div
      class="chat__bg no-scroll-content chat-content-area border border-solid d-theme-border-grey-light border-t-0 border-r-0 border-b-0"
      :class="{
        'sidebar-spacer--wide': clickNotClose,
        'flex items-center justify-center': activeChatUser === null
      }"
    >
      <template v-if="activeChatUser">
        <div class="chat__navbar">
          <chat-navbar
            :is-sidebar-collapsed="!clickNotClose"
            :user-details="activeChatUser"
            :is-pinned-prop="isChatPinned"
            @openContactsSidebar="toggleChatSidebar(true)"
            @showProfileSidebar="showProfileSidebar"
            @toggleIsChatPinned="toggleIsChatPinned"
          />
        </div>
        <div
          v-if="pagination.next_page_url"
          style="text-align: center"
          class="load-more"
        >
          <button
            class="loadmore-btn"
            @click="nextPage()"
          >
            <i
              v-show="loading"
              class="fa fa-spinner fa-spin"
            />Load more
          </button>
        </div>
        <VuePerfectScrollbar
          ref="liveChat"
          :key="$vs.rtl"
          class="chat-content-scroll-area border border-solid d-theme-border-grey-light"
          :settings="settings"
        >
          <div
            ref="chatLog"
            class="chat__log"
          >
            <div class="chat-loading">
              <i
                v-show="loading"
                class="fa fa-spinner fa-spin fa-2x"
              />
            </div>

            <chat-log
              v-if="activeChatUser && messages"
              :user-id="activeChatUser.id"
              :messages="messages"
            />
          </div>
        </VuePerfectScrollbar>
        <div
          v-if="file"
          class="file-preview-area"
        >
          <div class="file-upload">
            <button
              type="button"
              class="btn-x-file"
              @click="clear"
            >
              <i
                translate="translate"
                class="material-icons notranslate"
              >
                clear
              </i>
            </button>
            <div
              v-if="
                imagePreview &&
                  ['png', 'jpg', 'gif', 'jpeg'].includes(
                    fileExtension
                  )
              "
              class="image-preview"
            >
              <img
                class="preview"
                :src="imagePreview"
              >
            </div>
            <h4 class="text-archive">
              <i
                translate="translate"
                class="material-icons notranslate"
              >
                description </i><span> {{ file.name }} </span>
            </h4>
          </div>
        </div>
        <span class="help-block typing-indication">
          {{ typingUser }} is typing...
        </span>
        <div class="chat__input flex p-4 bg-white">
          <vs-input
            v-model="typedMessage"
            class="flex-1 w-full msg-input"
            placeholder="Type Your Message"
            :disabled="isInputDisabled"
            @keyup="sendTypingEvent"
            @keyup.enter="sentMessage"
          />

          <template v-if="emojiOpened">
            <transition
              name="vac-slide-up"
              appear
            >
              <div v-click-outside="onClickOutsideOfEmoji">
                <div class="vac-emoji-picker">
                  <emoji-picker
                    v-if="emojiOpened"
                    ref="emojiPicker"
                  />
                </div>
              </div>
            </transition>
          </template>

          <vx-input-group class="mb-base">
            <template slot="append">
              <div class="append-text btn-addon">
                <input
                  ref="fileInput"
                  type="file"
                  style="display:none"
                  @input="onSelectFile"
                >
                <vs-button
                  type="border"
                  @click="openEmoji"
                ><meh-icon
                  size="1.2x"
                  class="custom-class"
                /></vs-button>
                <vs-button
                  color="primary"
                  icon-pack="feather"
                  type="border"
                  icon="icon-paperclip"
                  @click="onFileChange"
                />
                <vs-button
                  :disabled="isSentDisabled"
                  color="primary"
                  icon-pack="feather"
                  type="border"
                  icon="icon-send"
                  @click="sentMessage"
                />
              </div>
            </template>
          </vx-input-group>
        </div>
      </template>
      <template v-else>
        <div class="flex flex-col items-center">
          <feather-icon
            icon="MessageSquareIcon"
            class="mb-4 bg-white p-8 shadow-md rounded-full"
            svg-classes="w-16 h-16"
          />
          <h4
            class=" py-2 px-4 bg-white shadow-md rounded-full cursor-pointer"
            @click.stop="toggleChatSidebar(true)"
          >
            Start Conversation
          </h4>
        </div>
      </template>
    </div>
  </div>
</template>

<script>
import 'emoji-picker-element'
import ChatContact from './ChatContact.vue'
import ChatLog from './ChatLog.vue'
import ChatNavbar from './ChatNavbar.vue'
import UserProfile from './UserProfile.vue'
import VuePerfectScrollbar from 'vue-perfect-scrollbar'
import $ from 'jquery'
import { MehIcon } from 'vue-feather-icons'
import vClickOutside from 'v-click-outside'
export default {
  components: {
    VuePerfectScrollbar,
    ChatContact,
    UserProfile,
    ChatNavbar,
    ChatLog,
    MehIcon
  },
  directives: {
    clickOutside: vClickOutside.directive
  },
  data () {
    return {
      contact_loading: false,
      isInputDisabled: false,
      isSentDisabled: true,
      emojiOpened: false,
      isTyping: false,
      typingUser: null,
      loading: true,
      active: true,
      imagePreview: null,
      fileExtension: null,
      file: null,
      pagination: [],
      messages: {},
      moreMessages: [],
      searchContact: '',
      activeProfileSidebar: false,
      loggedInUser: null,
      activeChatUser: null,
      userProfileId: -1,
      typedMessage: '',
      isChatPinned: false,
      page: 1,
      settings: {
        maxScrollbarLength: 60,
        wheelSpeed: 0.7
      },
      clickNotClose: true,
      isChatSidebarActive: true,
      isLoggedInUserProfileView: false
    }
  },
  computed: {
    allActiveUsers () {
      return this.$store.state.onlineUsers.filter(item => {
        return (
          item.name
            .toLowerCase()
            .indexOf(this.searchContact.toLowerCase()) > -1
        )
      })
    },
    getStatusColor () {
      return isActiveUser => {
        const userStatus = this.getUserStatus(isActiveUser)

        if (userStatus == 'online') {
          return 'success'
        } else if (userStatus == 'do not disturb') {
          return 'danger'
        } else if (userStatus == 'away') {
          return 'warning'
        } else {
          return 'grey'
        }
      }
    },
    isActiveChatUser () {
      return userId => userId == this.activeChatUser
    },
    windowWidth () {
      return this.$store.state.windowWidth
    }
  },
  watch: {
    page (newVal, oldVal) {
      const diff = newVal - oldVal
      this.fetchMessages(false)
    },
    windowWidth () {
      this.setSidebarWidth()
    },
    emojiOpened (val) {
      if (val) {
        setTimeout(() => {
          document
            .querySelector('emoji-picker')
            .addEventListener('emoji-click', ({ detail }) => {
              this.typedMessage =
                                this.typedMessage + detail.unicode
            })
        }, 0)
      }
    },
    typedMessage (val) {
      this.isSentDisabled = false
      if (!val) {
        this.isSentDisabled = true
      }
    }
  },

  created () {
    this.updateLinkActiveChatUser()
    this.setSidebarWidth()
    this.loggedInUser = JSON.parse(localStorage.getItem('admin_user'))
  },
  mounted () {
    this.loggedInUser = JSON.parse(localStorage.getItem('admin_user'))
    Echo.private(`typing.${this.loggedInUser.id}`).listenForWhisper(
      'typing',
      e => {
        if (e.user.id == this.activeChatUser.id) {
          this.typingUser = e.user.name

          $('.typing-indication').attr(
            'style',
            'visibility: visible'
          )
          setTimeout(() => {
            $('.typing-indication').attr(
              'style',
              'visibility: hidden'
            )
          }, 1500)
        }
      }
    )
  },
  methods: {
    nextPage () {
      this.page += 1
      // this.scrollToTop();
    },
    onClickOutsideOfEmoji (event) {
      this.emojiOpened = false
    },
    onFileChange (e) {
      this.$refs.fileInput.click()
    },
    onSelectFile () {
      const input = this.$refs.fileInput
      const files = input.files
      if (files && files[0]) {
        this.file = files[0]
        this.fileExtension = input.files[0].name
          .split('.')
          .pop()
          .toLowerCase()
        this.isInputDisabled = true
        this.typedMessage = this.file.name
        this.scrollToEnd()

        const reader = new FileReader()
        reader.onload = e => {
          this.imagePreview = e.target.result
        }
        reader.readAsDataURL(files[0])
      }
    },
    clear () {
      this.file = null
      this.typedMessage = ''
      this.isInputDisabled = false
    },
    scrollToBottom () {
      this.$nextTick(() => {
        this.$refs.liveChat.scrollTop = this.$refs.liveChat.scrollHeight
      })
    },
    scrollToEnd () {
      setTimeout(() => {
        const container = this.$el.querySelector(
          '.chat-content-scroll-area'
        )
        container.scrollTop = container.scrollHeight
      }, 0)
    },
    scrollToTop () {
      this.$nextTick(() => {
        this.$refs.liveChat.$el.scrollTop = 9999999
      })
    },
    openEmoji (ev) {
      this.emojiOpened = !this.emojiOpened
    },

    fetchChatUsers () {
      this.contact_loading = true
      axios
        .get(route('admin.message.users'))
        .then(response => {
          this.chatContacts = response.data
          this.updateLinkActiveChatUser()
        })
        .finally(() => {
          this.contact_loading = false
        })
    },
    getUserStatus (isActiveUser) {
      return 'active'
    },
    closeProfileSidebar (value) {
      this.activeProfileSidebar = value
    },
    updateLinkActiveChatUser () {
      if (this.$route.query.user) {
        const LinkUserId = this.$route.query.user
        this.allActiveUsers.forEach(userDetails => {
          if (userDetails.id == LinkUserId) {
            this.updateActiveChatUser(userDetails)
          }
        })
      }
    },
    updateActiveChatUser (userDetails) {
      this.activeChatUser = userDetails
      localStorage.setItem('activeChatUser', JSON.stringify(userDetails))
      const params = {
        user: userDetails.id
      }
      history.pushState(
        {},
        null,
        `${this.$route.path 
        }?${ 
          Object.keys(params)
            .map(key => {
              return (
                `${encodeURIComponent(key) 
                }=${ 
                  encodeURIComponent(params[key])}`
              )
            })
            .join('&')}`
      )

      this.fetchMessages(true)

      this.$store.commit('onlineUserUnseenMessageReset', { id: userDetails.id })
      this.toggleChatSidebar()
      this.typedMessage = ''
    },
    showProfileSidebar (userId, openOnLeft = false) {
      this.userProfileId = userId
      this.isLoggedInUserProfileView = openOnLeft
      this.activeProfileSidebar = !this.activeProfileSidebar
    },
    fetchMessages (userchange) {
      const userId = this.activeChatUser.id
      this.loading = true
      axios
        .get(route('admin.messages.fetch'), {
          params: {
            id: userId,
            page: this.page
          }
        })
        .then(response => {
          this.pagination = response.data

          if (response.data.data.length > 0) {
            if (userchange) {
              this.messages = response.data.data.reverse()
            } else if (this.messages.length > 0) {
              this.moreMessages = response.data.data
              this.messages = [
                ...this.moreMessages,
                ...this.messages
              ]
            } else {
              this.messages = response.data.data.reverse()
            }
          } else {
            this.messages = []
          }

          if (this.page == 1) {
            this.scrollToEnd()
          }
        })
        .finally(() => {
          this.loading = false
        })
    },
    sentMessage () {
      let payload = {},
        fileObj = {}
      this.emojiOpened = false
      payload = {
        body: this.typedMessage,
        receiver_id: this.activeChatUser.id,
        sender_id: this.loggedInUser.id,
        is_seen: false,
        is_sent: true,
        sender: { avatar: this.loggedInUser.avatar },
        created_at: String(new Date())
      }

      const formData = new FormData()
      if (this.file) {
        this.loading = true
        fileObj = {
          file_type: 'file',
          file_extension: this.fileExtension,
          name: this.file.name,
          attachment: this.file
        }
        formData.append('file', this.file, this.file.name)
      }
      const payloadData = { ...payload, ...fileObj }
      this.messages.push(payloadData)
      this.clear()
      formData.append('data', JSON.stringify(payloadData))
      axios
        .post(route('admin.message.send'), formData)
        .then(response => {})
        .finally(() => {
          this.loading = false
        })
      this.scrollToEnd()
      // this.$refs.liveChat.$el.scrollTop = this.$refs.chatLog.scrollHeight;
    },

    toggleIsChatPinned (value) {
      this.isChatPinned = value
    },
    setSidebarWidth () {
      if (this.windowWidth < 1200) {
        this.isChatSidebarActive = this.clickNotClose = false
      } else {
        this.isChatSidebarActive = this.clickNotClose = true
      }
    },
    toggleChatSidebar (value = false) {
      if (!value && this.clickNotClose) return
      this.isChatSidebarActive = value
    },
    sendTypingEvent () {
      Echo.private(`typing.${this.activeChatUser.id}`).whisper('typing', {
        user: this.loggedInUser
      })
    },
    findById (source, id) {
      for (let i = 0; i < source.length; i++) {
        if (source[i].id === id) {
          return source[i]
        }
      }
      throw `Couldn't find object with id: ${  id}`
    }
  }
}
</script>

<style lang="scss">
@import "@sass/vuexy/apps/chat.scss";

.chat-loading {
    text-align: center;
    position: fixed;
    left: 70%;
    top: 50%;
}
.contact-loading {
    position: absolute;
    top: 50%;
    left: 50%;
    z-index: 1;
}
.typing-indication {
    font-style: italic;
    bottom: 11%;
    position: absolute;
    visibility: hidden;
    z-index: 1111;
}
.vac-emoji-picker {
    position: absolute;
    z-index: 9999;
    bottom: 32px;
    right: 12%;
    bottom: 57px;
    width: 300px;
    padding-top: 4px;
    box-sizing: border-box;
    border-radius: 0.5rem;
    background: var(--chat-emoji-bg-color);
    box-shadow: 0 1px 2px -2px rgb(0 0 0 / 10%), 0 1px 2px -1px rgb(0 0 0 / 10%),
        0 1px 2px 1px rgb(0 0 0 / 10%);
    scrollbar-width: none;
}
.msg-input input {
    border-radius: 5px 0px 0px 5px !important;
    padding: 0.6rem !important;
}
.file-upload {
    -webkit-backface-visibility: hidden;
    backface-visibility: hidden;
    background: rgba(0, 80, 0, 0.5);
    background: #fff;
    -webkit-box-shadow: 0 5px 20px 0 rgb(0 0 0 / 10%);
    box-shadow: 0 5px 20px 0 rgb(0 0 0 / 10%);
    -webkit-transition: all 0.3s ease;
    transition: all 0.3s ease;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
    -webkit-box-orient: vertical;
    -webkit-box-direction: normal;
    -ms-flex-direction: column;
    flex-direction: column;
    width: 200px;
    height: 100px;
    margin: 5px;
    cursor: pointer;
}
.file-upload .btn-x-file {
    right: 5px;
}
.file-upload .text-archive span {
    position: relative;
    padding: 5px;
}
.file-upload .text-archive i {
    position: absolute;
    font-size: 7rem;
    opacity: 0.05;
}
.file-upload {
    position: relative;
    border-radius: 10px;
    overflow: hidden;
}
.file-upload .text-archive {
    font-size: 15px;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
    position: relative;
    text-align: center;
    padding: 5px;
}
.file-upload .btn-x-file {
    display: block;
    position: absolute;
    top: 5px;
    padding: 0;
    margin: 0;
    z-index: 300;
    opacity: 1;
    border: 0;
    cursor: pointer;
    -webkit-transition: all 0.2s ease;
    transition: all 0.2s ease;
    border-radius: 50%;
    -webkit-transform: scale(0.99);
    background: rgba(var(--vs-danger), 1);
    transform: scale(0.99);
    -webkit-box-shadow: 0 0 0 0 rgb(0 0 0 / 10%);
    box-shadow: 0 0 0 0 rgb(0 0 0 / 10%);
}

.file-upload .btn-x-file {
    opacity: 1;
    -webkit-transform: translate(0);
    transform: translate(0);
}

.file-upload .btn-x-file i {
    -webkit-transition: all 0.2s ease;
    transition: all 0.2s ease;
    position: relative;
    padding: 4px;
    font-size: 1.4rem;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    justify-content: center;
    border-radius: 5px;
    background: rgba(0, 0, 0, 0.1);
    color: #fff;
    text-shadow: 0 3px 10px rgb(0 0 0 / 50%);
}
.file-preview-area {
    padding: 10px;
    background-color: gainsboro;
    position: absolute;
    bottom: 56px;
    width: 100%;
}
.load-more {
    position: absolute;
    right: 0;
    left: 0;
    z-index: 10000;
}
</style>
