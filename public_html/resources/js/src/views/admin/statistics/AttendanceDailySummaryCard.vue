<template>
    <vx-card title="Daily Attendance Summary" style="height: 260px">
        <div slot="no-body">
            <!-- CHART DATA -->
            <ul class="mb-1">
                <li
                    class="flex justify-between py-3 px-6 border d-theme-border-grey-light border-solid border-r-0 border-l-0 border-b-0"
                >
                    <span class="flex items-center">
                        <span
                            class="inline-block h-3 w-3 rounded-full mr-2 bg-success"
                        />
                        <span class="font-semibold">Punctual</span>
                    </span>
                    <span v-if="punctual">{{ punctual.length }}</span>
                </li>
                <li
                    class="flex justify-between py-3 px-6 border d-theme-border-grey-light border-solid border-r-0 border-l-0 border-b-0"
                >
                    <span class="flex items-center">
                        <span
                            class="inline-block h-3 w-3 rounded-full mr-2 bg-warning"
                        />
                        <span class="font-semibold">Late</span>
                    </span>
                    <span v-if="late">{{ late.length }}</span>
                </li>
                <li
                    class="flex justify-between py-3 px-6 border d-theme-border-grey-light border-solid border-r-0 border-l-0 border-b-0"
                >
                    <span class="flex items-center">
                        <span
                            class="inline-block h-3 w-3 rounded-full mr-2 bg-danger"
                        />
                        <span class="font-semibold">Absent</span>
                    </span>
                    <span v-if="absent">{{ absent.length }}</span>
                </li>
            </ul>
        </div>
    </vx-card>
</template>

<script>
export default {
    props: {
        punctual: {
            type: Array,
            default: () => 0
        },
        late: {
            type: Array,
            default: () => 0
        },
        absent: {
            type: Array,
            default: () => 0
        },

    },
};
</script>

<style lang="scss" scoped></style>
