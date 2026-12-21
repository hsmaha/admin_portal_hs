<template>
  <div
    v-if="canSee"
    class="vs-sidebar--item"
    :class="[
      { 'vs-sidebar-item-active': activeLink },
      { 'disabled-item pointer-events-none': isDisabled },
    ]"
  >
    <router-link
      tabindex="-1"
      v-if="to"
      exact
      :class="[{ 'router-link-active': activeLink }]"
      :to="to"
      :target="target"
    >
      <vs-icon v-if="!featherIcon" :icon-pack="iconPack" :icon="icon" />
      <feather-icon v-else :class="{ 'w-3 h-3': iconSmall }" :icon="icon" />
      <slot />
    </router-link>

    <a v-else :target="target" :href="href" tabindex="-1">
      <vs-icon v-if="!featherIcon" :icon-pack="iconPack" :icon="icon" />
      <feather-icon v-else :class="{ 'w-3 h-3': iconSmall }" :icon="icon" />
      <slot />
    </a>
  </div>
</template>

<script>
export default {
  name: "v-nav-menu-item",
  props: {
    icon: { type: String, default: "" },
    iconSmall: { type: Boolean, default: false },
    iconPack: { type: String, default: "material-icons" },
    href: { type: [String, null], default: "#" },
    to: { type: [String, Object, null], default: null },
    slug: { type: String, default: null },
    index: { type: [String, Number], default: null },
    featherIcon: { type: Boolean, default: true },
    target: { type: String, default: "_self" },
    isDisabled: { type: Boolean, default: false },
  },
  computed: {
    canSee() {
      // const userPermissions = JSON.parse(localStorage.getItem("permissions")) || [];
      // const requiredPermission = this.$router.match(this.to).meta.permission;
      // return userPermissions.includes(requiredPermission);

      var role = JSON.parse(localStorage.getItem("roles"))[0];
      if (
        this.$router.match(this.to).meta.rule == "Any" &&
        role != this.$router.match(this.to).meta.rule
      ) {
        return true;
      } else if (
        (this.$router.match(this.to).meta.rule === "Administrator" &&
          role === this.$router.match(this.to).meta.rule) ||
        (this.$router.match(this.to).meta.rule === "DualAdmin" &&
          (role === "Administrator" ||
            role === "SubAdmin" ||
            role === "Assistant Operations Manager"))
      ) {
        return true;
      } else if (
        this.$router.match(this.to).meta.rule === "Administrator" &&
        this.$router.match(this.to).meta.authorCheck === role
      ) {
        return true;
      }
 
      return false;
    },
    activeLink() {
      return this.to == this.$route.path ||
        (this.$route.meta.parent == this.slug && this.to)
        ? true
        : false;
    },
  },
};
</script>
