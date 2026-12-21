<template>
    <div class="the-navbar__user-meta flex items-center" v-if="name">
        <div class="text-right leading-tight hidden sm:block">
            <p class="font-semibold">{{ name }}</p>
            <small>Available</small>
        </div>

        <vs-dropdown vs-custom-content vs-trigger-click class="cursor-pointer">
            <div class="con-img ml-3">
                <img
                    v-if="avatar"
                    :src="avatar"
                    alt="user-img"
                    width="40"
                    height="40"
                    class="rounded-full shadow-md cursor-pointer block"
                />
                <img
                    v-else
                    src="/assets/images/hs-mobile-logo.png"
                    alt="user-img"
                    width="40"
                    height="40"
                    class="rounded-full shadow-md cursor-pointer block"
                />
            </div>

            <vs-dropdown-menu class="vx-navbar-dropdown">
                <ul style="min-width: 9rem">
                    <!-- v-if="canSee" -->
                    <li
                        class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
                        @click="
                            $router
                                .push({ name: 'admin-profile' })
                                .catch(() => {})
                        "
                    >
                        <feather-icon icon="UserIcon" svgClasses="w-4 h-4" />
                        <span class="ml-2">Profile</span>
                    </li>

                    <li
                        class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
                        @click="
                            $router
                                .push({ name: 'admin-settings' })
                                .catch(() => {})
                        "
                    >
                        <feather-icon
                            icon="SettingsIcon"
                            svgClasses="w-4 h-4"
                        />
                        <span class="ml-2">Settings</span>
                    </li>
                    <vs-divider class="m-1" />

                    <li
                        class="flex py-2 px-4 cursor-pointer hover:bg-primary hover:text-white"
                        @click="logout"
                    >
                        <feather-icon icon="LogOutIcon" svgClasses="w-4 h-4" />
                        <span class="ml-2">Logout</span>
                    </li>
                </ul>
            </vs-dropdown-menu>
        </vs-dropdown>
    </div>
</template>

<script>
export default {
    data() {
        return {
            name: JSON.parse(localStorage.getItem("admin_user")).name,
            avatar: JSON.parse(localStorage.getItem("admin_user")).avatar,
            token: localStorage.getItem("token")
        };
    },
    computed: {
        // canSee() {
        //     this.$acl.check(localStorage.getItem("admin_user").role);
        //     return '/admin/profile'
        //         ? this.$acl.check(this.$router.match('/admin/profile').meta.rule)
        //         : true;
        // }
    },
    methods: {
        logout() {
            axios.post(route('admin.logout')).then((resp)=>{
            })
            Ls.remove("activeChatUser");
            Ls.remove("counselors");
            Ls.remove("users");
            Ls.remove("roles");
            Ls.remove("token");
            Ls.remove("admin_user");
            Echo.leave("online");
            this.$router.replace({ name: "admin-login" }).then(() => {
                this.$vs.notify({
                    title: `Bye ${this.name}`,
                    text: "You have successfully logged out.",
                    color: "success",
                    iconPack: "feather",
                    position: "top-right",
                    icon: "icon-check-circle"
                });
            });
        },
    },
    mounted: function() {
        this.$root.$on("profileUpdate", obj => {
            this.name = obj.name;
            this.avatar = obj.avatar;
        });
    }
};
</script>
