<template>
  <vuescroll>
    <ul class="vx-timeline" style="height: 300px; padding-right: 10px">
      <li v-for="item in data" :key="item.id">
        <div class="timeline-icon" :class="`bg-${item.action.color}`">
          <feather-icon
            :icon="item.action.icon"
            svgClasses="text-white stroke-current w-5 h-5"
          />
        </div>
        <div class="timeline-info">
          <p class="font-semibold">{{ item.action.title }}</p>
          <span class="activity-desc">{{ item.remarks }}</span>
        </div>
        <small class="text-grey activity-e-time">
          <timeago :datetime="Date.parse(item.created_at)"></timeago>
        </small>
        <p class="text-right">
          <feather-icon
            icon="TrashIcon"
            svgClasses="w-5 h-5 hover:text-danger  cursor-pointer"
            class="ml-2"
            @click="confirmDeleteRecord1(item.id)"
          />
        </p>
      </li>
    </ul>
  </vuescroll>
</template>

<script>
import vuescroll from "vuescroll";

export default {
  name: "vx-timeline",
  props: {
    data: {
      required: true,
    },
  },
  components: {
    vuescroll,
  },
  data() {
    return {
      remarksId: null,
      bar: {
        keepShow: true,
      },
    };
  },

  methods: {
    confirmDeleteRecord1(remarksId) {
      this.remarksId = remarksId;
      this.$vs.dialog({
        type: "confirm",
        color: "danger",
        title: `Confirm Delete`,
        text: `You are about to delete student remarks, This action is parmanent. `,
        accept: this.deleteRecord,
        acceptText: "Delete",
      });
    },
    deleteRecord() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .delete(route("admin.remarks.destroy", [this.remarksId]))
        .then((resp) => {
          if (resp.data.status == true) {
            this.$emit("remarks_deleted");
            this.ToasterSuccess(resp.data.message);
          } else {
            this.ToasterFailed("Something went wrong.");
          }
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.ToasterFailed(err.data.message);
          this.$vs.loading.close();
        });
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
  },
};
</script>

<style lang="scss">
@import "../../../../sass/vuexy/components/vxTimeline.scss";
// @import "@sass/vuexy/components/vxTimeline.scss";
</style>
