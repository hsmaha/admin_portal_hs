<template>
  <vx-card class="mb-base mt-4" title="Completed Applications">
    <vs-table pagination stripe :data="applications" :search="true">
      <template slot="thead">
        <vs-th>ID</vs-th>
        <vs-th>Status</vs-th>
        <vs-th>Portal</vs-th>
        <vs-th>Uni ID</vs-th>
        <vs-th>Name</vs-th>
        <vs-th>University</vs-th>
        <vs-th>Counselor</vs-th>
        <vs-th>Agent</vs-th>
        <vs-th>Program</vs-th>
        <vs-th>Program Study</vs-th>
        <vs-th>Created At</vs-th>
        <!-- <vs-th>Actions</vs-th> -->
      </template>

      <template slot-scope="{ data }">
        <vs-tr v-for="(application, index) in data" :key="index">
          <vs-td :data="application.id">
            {{ application.id }}
          </vs-td>
          <vs-td :data="statuses[application.id]">
            <template v-if="Array.isArray(statuses[application.id]) && statuses[application.id].length">
              <div v-for="(req, i) in statuses[application.id]" :key="i">
                <a v-if="req.detail_url" :href="req.detail_url" target="_blank" rel="noopener">{{ req.name }}</a>
                <span v-else>{{ req.name }}</span>
              </div>
            </template>
            <template v-else>
              {{ statuses[application.id] || "No status available" }}
            </template>
          </vs-td>
          <vs-td :data="application.pathways">
            {{ application.pathways }}
          </vs-td>
          <vs-td :data="application.external_uni_id">
            {{ application.external_uni_id }}
          </vs-td>
          <vs-td :data="application.enquiry.name">
            {{ application.enquiry.name }}
          </vs-td>
          <vs-td :data="application.university.title">
            {{ application.university.title }}
          </vs-td>
          <vs-td :data="application.enquiry.user.name">
            {{ application.enquiry.user.name }}
          </vs-td>
          <vs-td :data="application.agent_details">
            {{ application.agent_details }}
          </vs-td>
          <vs-td :data="application.program">
            {{ application.program }}
          </vs-td>
          <vs-td :data="application.program_study">
            {{ application.program_study }}
          </vs-td>

          <vs-td :data="application.created_at">
            {{ application.created_at }}
          </vs-td>
          <!-- <vs-td :data="data[index].purpose">
                        <vs-button
                            color="danger"
                            type="flat"
                            icon-pack="feather"
                            icon="icon-trash"
                            @click="deleteFeesConfirmation(data[index].id)"
                        ></vs-button>
                    </vs-td> -->
        </vs-tr>
      </template>
    </vs-table>
  </vx-card>
</template>

<script>
export default {
  data() {
    return {
      applications: [],
      statuses: {},
    };
  },
  mounted() {
    this.fetchApplications();
  },
  methods: {
    fetchApplications() {
      this.$vs.loading({ scale: 0.9 });
      const queryString = this.$helpers.convertObjectToQueryString({
        status: "Completed",
        enquiry_id: this.$route.params.id,
      });
      axios
        .get(`/api/admin/applications?${queryString}`)
        .then((response) => {
          console.log("app", response);

          this.applications = response.data.data;
          this.applications.forEach((app) => this.fetchAppStatus(app));
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    fetchAppStatus(application) {
      const pathway = application.pathways;

      if (pathway === "Applyboard") {
        axios
          .get(
            `http://localhost:8000/applyboard/open-application/${application.external_uni_id}`
          )
          .then((response) => {
            console.log("apply board", response);

            this.$set(
              this.statuses,
              application.id,
              response.data.requirements.pending
            );
          })
          .catch(() => {
            this.$set(this.statuses, application.id, "No status available");
          });
      } else if (pathway === "BPP North America") {
        axios
          .post(`http://localhost:8000/bpp/record`, {
            record_id: application.external_uni_id,
          })
          .then((response) => {
            console.log("Bpp", response);

            this.$set(this.statuses, application.id, response.data);
          })
          .catch(() => {
            this.$set(this.statuses, application.id, "No status available");
          });
      } else if (pathway === "Arden") {
        axios
          .get(
            `http://localhost:8000/arden/open-applicant/${application.external_uni_id}`
          )
          .then((response) => {
            console.log("arden", response);

            this.$set(this.statuses, application.id, [
              {
                name:
                  response.data.application_folder ||
                  "No status available",
                detail_url: response.data.applicant_url,
              },
            ]);
          })
          .catch(() => {
            this.$set(this.statuses, application.id, "No status available");
          });
      } else {
        this.$set(this.statuses, application.id, "No status available");
      }
    },
  },
};
</script>
