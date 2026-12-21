<template>
  <vs-popup
    class="internship-view-popup"
    title="Internship Application Details"
    :active.sync="active"
    @close="close"
  >
    <div v-if="application" class="p-2">
      <!-- Status Badge + Update -->
      <div class="flex items-center justify-between mb-6">
        <span
          class="px-3 py-1 rounded-full text-sm font-semibold"
          :class="statusClass(application.status)"
          >{{ application.status | capitalize }}</span
        >

        <vs-select v-model="selectedStatus" class="w-40" placeholder="Change status">
          <vs-select-item value="pending" text="Pending" />
          <vs-select-item value="shortlisted" text="Shortlisted" />
          <vs-select-item value="rejected" text="Rejected" />
        </vs-select>
        <vs-button size="small" class="ml-2" @click="updateStatus">Update</vs-button>
      </div>

      <!-- Section helper -->
        <div v-for="(section, si) in sections" :key="si" class="mb-5">
          <p
            class="font-bold text-primary text-sm mb-2 uppercase tracking-wide border-b pb-1"
          >
            {{ section.title }}
          </p>
          <div class="vx-row">
            <div
              v-for="(field, fi) in section.fields"
              :key="fi"
              class="vx-col w-full sm:w-1/2 mb-3"
            >
              <p class="text-xs text-grey mb-1">{{ field.label }}</p>

              <!-- Document links -->
              <template v-if="field.type === 'file'">
                <a
                  v-if="application[field.key]"
                  :href="`/${application[field.key]}`"
                  target="_blank"
                  class="flex items-center text-primary hover:underline"
                >
                  <feather-icon icon="PaperclipIcon" svg-classes="h-4 w-4 mr-1" />
                  View {{ field.label }}
                </a>
                <span v-else class="text-grey-light text-sm">—</span>
              </template>

              <!-- Skills (array) -->
              <template v-else-if="field.type === 'skills'">
                <div class="flex flex-wrap gap-1 mt-1">
                  <span
                    v-for="(skill, idx) in application.skills || []"
                    :key="idx"
                    class="bg-grey-light text-sm px-2 py-1 rounded mr-1 mb-1"
                    >{{ skill }}</span
                  >
                  <span
                    v-if="!application.skills || !application.skills.length"
                    class="text-grey-light text-sm"
                    >—</span
                  >
                </div>
              </template>

              <!-- Long text (short answers) -->
              <template v-else-if="field.type === 'textarea'">
                <p class="text-sm whitespace-pre-wrap bg-grey-lightest rounded p-2">
                  {{ application[field.key] || "—" }}
                </p>
              </template>

              <!-- Default plain text -->
              <template v-else>
                <p class="text-sm font-medium">{{ displayValue(field.key, application[field.key]) }}</p>
              </template>
            </div>
          </div>
        </div>
    </div>
  </vs-popup>
</template>

<script>
export default {
  name: "ViewDialog",

  filters: {
    capitalize(val) {
      if (!val) return "";
      return val.charAt(0).toUpperCase() + val.slice(1);
    },
  },

  data() {
    return {
      active: false,
      application: null,
      selectedStatus: null,
      cityMap: {
        '1': 'Islamabad', '2': 'Lahore', '3': 'Karachi',
        '6': 'Faisalabad', '7': 'Gujranwala', '8': 'Sheikhupura',
        '9': 'Sialkot', '10': 'Hyderabad',
      },
      sections: [
        {
          title: "Personal Information",
          fields: [
            { label: "First Name", key: "first_name" },
            { label: "Last Name", key: "last_name" },
            { label: "Email", key: "email" },
            { label: "Phone Number", key: "mobile_number" },
            { label: "City", key: "city" },
            { label: "Applied At", key: "created_at" },
          ],
        },
        {
          title: "Academic Background",
          fields: [
            { label: "University / Institution", key: "university" },
            { label: "Degree Program", key: "degree_program" },
            { label: "Year of Study", key: "year_of_study" },
            { label: "CGPA", key: "cgpa" },
            { label: "Expected Graduation", key: "graduation_date" },
          ],
        },
        {
          title: "Internship Preferences",
          fields: [
            { label: "Department", key: "department" },
            { label: "Days Per Week", key: "days_per_week" },
            { label: "Source of Visit", key: "source_of_visit" },
          ],
        },
        {
          title: "Experience & Skills",
          fields: [
            { label: "Has Prior Experience", key: "has_experience" },
            {
              label: "Experience Description",
              key: "experience_description",
              type: "textarea",
            },
            { label: "Skills", key: "skills", type: "skills" },
            { label: "Other Skills", key: "skills_other" },
            { label: "Languages", key: "languages" },
          ],
        },
        {
          title: "Short Answer Questions",
          fields: [
            { label: "Why HS Consultants?", key: "why_hs", type: "textarea" },
            {
              label: "What do you hope to learn?",
              key: "learning_goals",
              type: "textarea",
            },
            {
              label: "Initiative / Problem-Solving Example",
              key: "initiative_example",
              type: "textarea",
            },
          ],
        },
        {
          title: "Documents",
          fields: [
            { label: "CV / Resume", key: "cv_file", type: "file" },
            { label: "Portfolio", key: "portfolio_file", type: "file" },
          ],
        },
      ],
    };
  },

  mounted() {
    this.$root.$on("internship-view", (data) => {
      this.application = { ...data };
      this.selectedStatus = data.status;
      this.active = true;
    });
  },

  beforeDestroy() {
    this.$root.$off("internship-view");
  },

  methods: {
    close() {
      this.active = false;
      this.application = null;
    },

    displayValue(key, value) {
      if (!value && value !== 0) return '—';
      if (key === 'city') return this.cityMap[String(value)] || value;
      return value;
    },

    statusClass(status) {
      const map = {
        pending: "bg-warning text-white",
        shortlisted: "bg-success text-white",
        rejected: "bg-danger text-white",
      };
      return map[status] || "bg-grey text-white";
    },

    updateStatus() {
      if (!this.selectedStatus || this.selectedStatus === this.application.status) return;
      const appId = this.application.int_id || this.application.id;
      if (!appId) {
        this.$vs.notify({
          title: 'Error',
          text: 'Application ID is missing.',
          color: 'danger',
          iconPack: 'feather',
          icon: 'icon-alert-circle',
          position: 'bottom-center'
        });
        return;
      }
      this.$vs.loading({ scale: 0.9 });
      axios
        .post(`/api/admin/internships/${appId}/status`, {
          status: this.selectedStatus,
        })
        .then(() => {
          this.application.status = this.selectedStatus;
          this.$root.$emit("internship-status-updated");
          this.$vs.notify({
            title: "Updated",
            text: "Status updated successfully.",
            color: "success",
            iconPack: "feather",
            icon: "icon-check-circle",
            position: "bottom-center",
          });
        })
        .catch(() => {
          this.$vs.notify({
            title: "Error",
            text: "Failed to update status.",
            color: "danger",
            iconPack: "feather",
            icon: "icon-alert-circle",
            position: "bottom-center",
          });
        })
        .finally(() => this.$vs.loading.close());
    },
  },
};
</script>

<style>
.internship-view-popup .vs-popup {
  width: 780px !important;
  max-width: 96vw !important;
}
</style>
