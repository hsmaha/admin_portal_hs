<template>
    <div id="component-chat-log" class="m-8" v-if="userId">
        <div
            v-for="(message, index) in messages"
            class="msg-grp-container"
            :key="index"
        >
            <!-- If previous msg is older than current time -->
            <template v-if="messages[index - 1]">
                <vs-divider
                    v-if="
                        !isSameDay(
                            message.created_at,
                            messages[index - 1].created_at
                        )
                    "
                    class="msg-time"
                >
                    <span>{{ toDate(message.created_at) }}</span>
                </vs-divider>

                <div
                    class="spacer mt-8"
                    v-if="
                        !hasSentPreviousMsg(
                            messages[index - 1].is_sent,
                            message.is_sent
                        )
                    "
                ></div>
            </template>
            <template v-if="messages[index - 1]">
                <div
                    v-if="
                        !message.is_sent &&
                            !hasSentPreviousMsg(
                                messages[index - 1].is_sent,
                                message.is_sent
                            )
                    "
                    class="time-left"
                >
                    <span>
                        {{ message.sender.name }}
                        {{ toTime(message.created_at) }}</span
                    >
                </div>
                <div v-if="message.is_sent" class="time-right">
                    <span> {{ toTime(message.created_at) }}</span>
                </div>
            </template>

            <div
                class="flex items-start chat-item"
                :class="[{ 'flex-row-reverse': message.is_sent }]"
            >
                <template v-if="messages[index - 1]">
                    <template
                        v-if="
                            !hasSentPreviousMsg(
                                messages[index - 1].is_sent,
                                message.is_sent
                            ) ||
                                !isSameDay(
                                    message.created_at,
                                    messages[index - 1].created_at
                                )
                        "
                    >
                        <vs-avatar
                            size="40px"
                            class="border-2 shadow border-solid border-white m-0 flex-shrink-0"
                            :class="
                                message.is_sent
                                    ? 'sm:ml-5 ml-3'
                                    : 'sm:mr-5 mr-3'
                            "
                            :src="message.sender.avatar"
                        ></vs-avatar>
                    </template>
                </template>

                <template v-if="index == 0 && message.receiver">
                    <vs-avatar
                        size="40px"
                        class="border-2 shadow border-solid border-white m-0 flex-shrink-0"
                        :class="
                            message.is_sent ? 'sm:ml-5 ml-3' : 'sm:mr-5 mr-3'
                        "
                        :src="message.receiver.avatar"
                    ></vs-avatar>
                </template>

                <template v-if="messages[index - 1]">
                    <div
                        class="mr-16"
                        v-if="
                            !(
                                !hasSentPreviousMsg(
                                    messages[index - 1].is_sent,
                                    message.is_sent
                                ) ||
                                !isSameDay(
                                    message.created_at,
                                    messages[index - 1].created_at
                                )
                            )
                        "
                    ></div>
                </template>
                <template
                                            functional
                                            v-if="message.sender.id == loggedInUser.id"
                                        >
                                            <vs-dropdown
                                                vs-trigger-click
                                                class="cursor-pointer ml-1 feather-icon select-none relative hide chat-actions"
                                            >
                                                <small
                                                    class="flex cursor-pointer"
                                                >
                                                    <feather-icon
                                                        icon="MoreVerticalIcon"
                                                        svgClasses="h-4 w-4"
                                                        class="ml-1"
                                                    />
                                                </small>
                                                <vs-dropdown-menu class="w-32">
                                                    <vs-dropdown-item
                                                        @click="
                                                            deleteMessageConfirm(
                                                                message
                                                            )
                                                        "
                                                        >Remove</vs-dropdown-item
                                                    >
                                                    <vs-dropdown-item
                                                        @click="
                                                            copyMessage(
                                                                message
                                                            )
                                                        "
                                                    >
                                                        Copy
                                                    </vs-dropdown-item>
                                                </vs-dropdown-menu>
                                            </vs-dropdown>
                                        </template>
                <div
                    class="msg break-words relative shadow-md rounded py-3 px-4 mb-2 rounded-lg max-w-sm"
                    :class="{
                        'bg-primary-gradient text-white': message.is_sent,
                        'border border-solid border-grey-light bg-white': !message.is_sent
                    }"
                >
                   
                     <div class="image-preview" v-if="message.file_type == 'file' && ['png','jpg','gif','jpeg'].includes(message.file_extension)">
                        <img class="preview" :src="createBlobFile(message.attachment)">
                     </div>
                    <span>{{ message.body }}  <a
                        class="file-download"
                        :class="{
                            'text-white icon-left': message.is_sent,
                            'text-blue icon-right': !message.is_sent
                        }"
                        :download="message.name"
                        v-if="message.file_type == 'file'"
                        :href="createBlobFile(message.attachment)"
                        ><download-icon
                            size="1.2x"
                            class="custom-class"
                        ></download-icon
                    ></a></span>

                           <!-- <div
                            v-if="message.is_sent"
                                :class="{
                                    'message-green' : message.is_seen,
                                    'message-grey' : !message.is_seen
                               }">
                                <check-icon size="15"></check-icon>
                           </div> -->

                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { DownloadIcon, CheckIcon } from "vue-feather-icons";
export default {
    components: {
        DownloadIcon,
        CheckIcon
    },
    data() {
        return {
            activeChatUser: null,
            loggedInUser: null,
            selectChat: null,
        };
    },
    props: {
        messages: {
            required: true
        },
        userId: {
            type: Number,
            required: true
        }
    },
    computed: {
        hasSentPreviousMsg() {
            return (last_sender, current_sender) =>
                last_sender == current_sender;
        },
        senderImg() {
            return isSentByActiveUser => {
                if (!isSentByActiveUser) return this.activeChatUser.avatar;
                else return this.loggedInUser.avatar;
            };
        }
    },
    methods: {
        createBlobFile(file) {
            if (!this.isBlob(file)) {
                return file;
            }
            var blob = new Blob([file]);
            return URL.createObjectURL(blob);
        },
        isBlob(input) {
            if ("Blob" in window && input instanceof Blob) return true;
            else return false;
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
                month: "short"
            });
            return date_obj.getDate() + " " + monthName;
        },
        toTime(time) {
            const locale = "en-us";
            const date_obj = new Date(Date.parse(time));
            return date_obj.toLocaleTimeString([], {
                hour: "2-digit",
                minute: "2-digit"
            });
        },
        scrollToBottom() {
            this.$nextTick(() => {
                this.$parent.$el.scrollTop = this.$parent.$el.scrollHeight;
            });
        },
        deleteMessageConfirm(item) {
            this.selectChat = item;
            this.$vs.dialog({
                type: "confirm",
                color: "danger",
                title: `Remove Message`,
                text: "Are you sure you want to remove this message?",
                accept: this.deleteMessage
            });
        },
         copyMessage(value) {
            this.$clipboard(value);
            this.ToasterSuccess("Copied to clipboard");
        },
        deleteMessage() {
            this.$vs.loading({
                scale: 0.9
            });
            axios
                .delete(route("admin.message.delete", [this.selectChat.id]))
                .then(resp => {
                    if (resp.data.status === true) {
                        let index = this.messages.indexOf(this.selectChat);
                        this.messages.splice(index, 1);
                        this.ToasterSuccess(resp.data.message);
                    } else {
                        this.ToasterFailed("Something went wrong.");
                    }
                    this.$vs.loading.close();
                })
                .catch(err => {
                    this.$vs.loading.close();
                    this.ToasterFailed(err.data.message);
                });
        },
          ToasterSuccess(message) {
            this.$vs.notify({
                title: "Success",
                text: message,
                color: "success",
                iconPack: "feather",
                position: "bottom-center",
                icon: "icon-check-circle"
            });
        },
        ToasterFailed(message) {
            this.$vs.notify({
                title: "Failed",
                text: message,
                color: "danger",
                iconPack: "feather",
                position: "bottom-center",
                icon: "icon-alert-circle"
            });
        }
    },
    updated() {
        // this.scrollToBottom();
    },
    mounted() {
        this.activeChatUser = JSON.parse(
            localStorage.getItem("activeChatUser")
        );
    },
    watch: {
        userId(newValue, oldValue) {
           
        }
    },
    created() {
        this.loggedInUser = JSON.parse(localStorage.getItem("admin_user"));
        Echo.private(`message.${this.loggedInUser.id}`).listen(
            "MessageSent",
            e => {
                if(e.payload.sender_id == this.userId){
                    this.$store.commit("onlineUserUnseenMessageReset", { id: e.payload.sender_id });
                    var payload = {},
                        fileObj = {};
                        payload = {
                        body: e.payload.body,
                        sender_id: e.payload.sender_id,
                        receiver_id: e.payload.receiver_id,
                        is_seen: true,
                        is_sent: false,
                        receiver: { avatar: this.loggedInUser.avatar },
                        sender: { avatar: this.activeChatUser.avatar },
                        created_at: e.payload.created_at
                    };
                    if (e.payload.file_type == "file") {
                        fileObj = {
                            file_type: "file",
                            file_extension: e.payload.file_extension,
                            name: e.payload.name,
                            attachment: e.payload.attachment
                        };
                    }
                    let payloadData = { ...payload, ...fileObj };
                    this.messages.push(payloadData);
                    this.scrollToBottom();
                }
            }
        );
    }
};
</script>

<style lang="scss">
.chat-item:hover .chat-actions {
    visibility: visible !important;
}
.time-left {
    margin-left: 58px;
}
.time-right {
    text-align: right;
    margin-right: 59px;
}
.file-download {
    display: inline-block;
}
.icon-right{
    float: right;
    margin-left: 10px;
}
.icon-left{
    float: left;
    margin-right: 10px;
}
.image-preview{
    width: 200px;
    height: 100%;
}
.image-preview img{
    width: 100%;
}
.message-green{
    color: #50ea5c;
}
.message-grey{
    color: #626161;
}
</style>
