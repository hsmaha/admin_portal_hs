<template>
  <div>
    <vs-button @click="getActiveLoan">Genarate Loan Email</vs-button>
    <vs-popup title="Email Loan Update" :active.sync="slipPrompt" @close="close()">
      <div class="modal-body">
        <p class="text-muted small mb-3">
          An automated loan update will be sent to the following addresses:
        </p>

        <div class="d-flex flex-wrap gap-2">
          <ul
            v-for="loan in activeloans"
            :key="loan.id"
            class="badge rounded-pill bg-light text-dark border p-2"
          >
            <li class="fas fa-envelope me-1">
              <feather-icon icon="TargetIcon" svg-classes="w-4 h-4" />
              {{ loan.employee.email }}
            </li>
          </ul>
        </div>
      </div>
      <!-- <div v-for="loan in activeloans" :key="loan.id" class="loan-card">
        <p>Email: {{ loan.employee.email }}</p>
      </div> -->
    </vs-popup>
  </div>
</template>
<script>
import axios from "axios";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import "flatpickr/dist/plugins/monthSelect/style.css";
export default {
  components: {
    flatPickr,
  },
  data() {
    return {
      slipPrompt: false,
      activeloans: [],
    };
  },
  mounted() {
    // this.getActiveLoan();
  },
  methods: {
    getActiveLoan() {
      this.slipPrompt = true;
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(`/api/admin/getActiveLoan`)
        .then((response) => {
          console.log("get active loan", response.data.data);
          this.activeloans = response.data.data;
          // this.EmpLoan = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
  },
};
</script>
<style lang="scss" scpoped>
.ag-grid-cell-chip {
  &.vs-chip-success {
    background: rgba(var(--vs-success), 0.15);
    color: rgba(var(--vs-success), 1) !important;
    font-weight: 500;
  }
  &.vs-chip-warning {
    background: rgba(var(--vs-warning), 0.15);
    color: rgba(var(--vs-warning), 1) !important;
    font-weight: 500;
  }
  &.vs-chip-danger {
    background: rgba(var(--vs-danger), 0.15);
    color: rgba(var(--vs-danger), 1) !important;
    font-weight: 500;
  }
  &.vs-chip-primary {
    background: rgba(var(--vs-primary), 0.15);
    color: rgba(var(--vs-primary), 1) !important;
    font-weight: 500;
  }
  &.vs-chip-dark {
    background: rgba(var(--vs-dark), 0.15);
    color: rgba(var(--vs-dark), 1) !important;
    font-weight: 500;
  }
}
</style>
