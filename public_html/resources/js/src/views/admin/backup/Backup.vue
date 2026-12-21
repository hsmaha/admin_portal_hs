<template>
    <div id="ag-grid-demo">
        <vx-card  v-permission="'backup'">
            <!-- TABLE ACTION ROW -->
            <div class="flex flex-wrap justify-between items-center mt-3 ">
                 <vs-button @click="openLink()">
                    Open Backup Portal
                </vs-button>
            </div>
        </vx-card>
        <not-authorized v-permission:unless="'backup'" /> 
    </div>
</template>
<script>
    export default {
        methods: {
            openLink() {
                window.open('/login', '_blank');
            }
        },
    }
</script>
