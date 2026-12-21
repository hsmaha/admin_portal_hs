<template>
  <div>
    <h2 class="text-center mt-4 mb-4">Commission Details</h2>
    <vs-table class="m-4" pagination stripe :data="agentlists">
      <template slot="thead">
        <vs-th>Student ID</vs-th>
        <vs-th>Student Name</vs-th>
        <vs-th>Agent</vs-th>
        <vs-th>Pay In Rupees</vs-th>
        <vs-th>Rate </vs-th>
        <vs-th>Company Share</vs-th>
        <!-- <vs-th>Actions</vs-th> -->
      </template>

      <template slot-scope="{ data }">
        <vs-tr v-for="(agentlist, index) in data" :key="index">
          <vs-td :data="agentlist.std_id"> {{ agentlist.std_id }} </vs-td>
          <vs-td :data="agentlist.student_name"> {{ agentlist.student_name }} </vs-td>
          <vs-td :data="agentlist.ag_name"> {{ agentlist.ag_name }} </vs-td>
          <vs-td :data="agentlist.pay_rupees"> {{ agentlist.pay_rupees }}</vs-td>
          <vs-td :data="agentlist.rate_today"> {{ agentlist.rate_today }} </vs-td>
          <vs-td :data="agentlist.company_share"> {{ agentlist.company_share }} </vs-td>
        </vs-tr>
      </template>
    </vs-table>
    <div class="float-right">
      <h5>Total:</h5>
      <div><b>Paid in PKR: </b> {{ this.$route.params.data.total_pay + "PKR" }}</div>

      <div>
        <b>Company Share in PKR: </b> {{ this.$route.params.data.total_share + "PKR" }}
      </div>
    </div>
  </div>
</template>
<script>
export default {
  data() {
    return {
      agentlists: [],
    };
  },
  mounted() {
    console.log("the view", this.$route.params.data);
    this.fetchAgentData();
  },
  methods: {
    fetchAgentData() {
      console.log("chala to");
      this.$vs.loading({
        scale: 0.9,
      });
      // const queryString = this.$helpers.convertObjectToQueryString(this.filter);
      axios
        .get(`/api/admin/agentSummary`)
        .then((response) => {
          // this.agentlists = response.data.record;
          this.agentlists = response.data.record.filter(
            (item) => item.ag_name === this.$route.params.data.ag_name
          );

          console.log("stdRec", this.agentlists);
          // this.calculateTotalProfit(response.data)
          this.$vs.loading.close();
        })
        .catch((err) => {
          this.$vs.loading.close();
        });
    },
  },
};
</script>
