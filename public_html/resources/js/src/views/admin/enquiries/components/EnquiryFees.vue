<template>
  <vx-card
    class="mb-base mt-4"
    title="Fees Entries"
  >
    <vs-table
      pagination
      stripe
      :data="fees"
      :search="true"
    >
      <template slot="thead">
        <vs-th>ID</vs-th>
        <vs-th>Amount</vs-th>
        <vs-th>Date</vs-th>
        <vs-th>Purpose</vs-th>
        <vs-th>Created At</vs-th>
        <vs-th>Actions</vs-th>
      </template>

      <template slot-scope="{ data }">
        <vs-tr
          v-for="(tr, index) in data"
          :key="index"
        >
          <vs-td :data="data[index].id">
            {{ data[index].id }}
          </vs-td>
          <vs-td :data="data[index].amount">
            {{ data[index].amount }}
          </vs-td>
          <vs-td :data="data[index].date">
            {{ data[index].date }}
          </vs-td>
          <vs-td :data="data[index].purpose">
            {{ data[index].purpose }}
          </vs-td>
          <vs-td :data="data[index].created_at">
            {{ data[index].created_at }}
          </vs-td>
        </vs-tr>
      </template>
    </vs-table>
    <vs-button
      size="small"
      type="border"
      style="display: inline-flex"
      :to="`/admin/enquiry/slip/` + $route.params.id"
    >GENERATE RECIEPT</vs-button>
  </vx-card>
</template>

<script>
export default {
  props: {
    fees: {
      type: Array,
      required: true
    }
  },
  data () {
    return {
      feesId: null
    }
  },
  methods: {
  }
}
</script>