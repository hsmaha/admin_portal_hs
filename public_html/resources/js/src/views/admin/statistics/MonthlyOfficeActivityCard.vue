<template>
  <vx-card
    :title="`30 Days Office Activity From ${new Date(
      new Date().setDate(new Date().getDate() - 30)
    )
      .toISOString()
      .slice(0, 10)}`"
  >
    <div slot="no-body" v-if="monthlyLeads != ''">
      <!-- CHART DATA -->
      <ul class="mb-1">
        <li
          class="flex justify-between py-3 px-6 border d-theme-border-grey-light border-solid border-r-0 border-l-0 border-b-0"
          v-for="(monthlyLead, index) in monthlyLeads"
          :key="index"
        >
          <span class="flex items-center">
            <span class="inline-block h-3 w-3 rounded-full mr-2 bg-danger" />
            <span class="font-semibold">Leads {{ monthlyLead.province.name }}</span>
          </span>
          <span>{{ monthlyLead.total }}</span>
        </li>
      </ul>
    </div>
    <div slot="no-body" v-else>
      <!-- CHART DATA -->
      <ul class="mb-1">
        <li
          class="flex justify-between py-3 px-6 border d-theme-border-grey-light border-solid border-r-0 border-l-0 border-b-0"
        >
          <span class="flex items-center">
            <span class="inline-block h-3 w-3 rounded-full mr-2 bg-danger" />
            <span class="font-semibold">Leads Islamabad</span>
          </span>
          <span>0</span>
        </li>
        <li
          class="flex justify-between py-3 px-6 border d-theme-border-grey-light border-solid border-r-0 border-l-0 border-b-0"
        >
          <span class="flex items-center">
            <span class="inline-block h-3 w-3 rounded-full mr-2 bg-danger" />
            <span class="font-semibold">Leads Lahore</span>
          </span>
          <span>0</span>
        </li>
        <li
          class="flex justify-between py-3 px-6 border d-theme-border-grey-light border-solid border-r-0 border-l-0 border-b-0"
        >
          <span class="flex items-center">
            <span class="inline-block h-3 w-3 rounded-full mr-2 bg-danger" />
            <span class="font-semibold">Leads Karachi</span>
          </span>
          <span>0</span>
        </li>
      </ul>
    </div>
  </vx-card>
</template>

<script>
export default {
  props: {
    monthlyLeads: {
      type: Array,
      default: () => 0,
    },
  },
  mounted() {
    console.log(this.monthlyLeads);
  },
};
</script>
