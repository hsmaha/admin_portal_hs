<template>
    <vs-avatar
        icon-pack="feather"
        @click="themeMod()"
        :icon="`icon-${isDark ? 'sun' : 'moon'}`"
    />
</template>

<script>
export default {
    data() {
        return {
            isDark: false
        };
    },
    methods: {
        themeMod() {
            if (this.$store.state.theme == "light") {
                this.$store.dispatch("updateTheme", "semi-dark");
                this.isDark = true;
            } else {
                this.$store.dispatch("updateTheme", "light");
                this.isDark = false;
            }
        }
    }
};
</script>

<style></style>
