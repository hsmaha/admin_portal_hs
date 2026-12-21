<template>
  <vx-card title="Enquiry Information" class="mb-base">
    <table class="vs-table vs-table--tbody-table">
      <tr>
        <td>
          <span><vs-icon icon="person" size="22px" color="primary" class="mr-3" /></span
          >ID
        </td>
        <td>{{ enquiry.id }}</td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="person" size="22px" color="primary" class="mr-3" /></span
          >First Name
        </td>
        <td>{{ enquiry.first_name }}</td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="person" size="22px" color="primary" class="mr-3" /></span
          >Last Name
        </td>
        <td>{{ enquiry.last_name }}</td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="email" size="22px" color="primary" class="mr-3" /></span
          >Email
        </td>
        <td>{{ enquiry.email }}</td>
      </tr>
      <tr>
        <td>
          <span
            ><vs-icon icon="smartphone" size="22px" color="primary" class="mr-3" /></span
          >Mobile
        </td>
        <td>
          {{ enquiry.mobile_number }}
        </td>
      </tr>
      <tr>
        <td>
          <span
            ><vs-icon icon="smartphone" size="22px" color="primary" class="mr-3" /></span
          >Type
        </td>
        <td>
          {{ enquiry.type }}
        </td>
      </tr>
      <tr>
        <td>
          <span
            ><vs-icon icon="smartphone" size="22px" color="primary" class="mr-3" /></span
          >Event
        </td>
        <td v-if="enquiry.event">
          {{ enquiry.event.name }}
        </td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="explore" size="22px" color="primary" class="mr-3" /></span
          >Study Destination
        </td>
        <td>{{ enquiry.study_destination }}</td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="school" size="22px" color="primary" class="mr-3" /></span
          >Last Qualification
        </td>
        <td>{{ enquiry.last_qualification }}</td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="today" size="22px" color="primary" class="mr-3" /></span
          >Year Completion
        </td>
        <td>{{ enquiry.year_completion }}</td>
      </tr>
      <tr>
        <td>
          <span
            ><vs-icon
              icon="import_contacts"
              size="22px"
              color="primary"
              class="mr-3" /></span
          >Have you done IELTS?
        </td>
        <td>{{ enquiry.is_done_ielts }}</td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="tv" size="22px" color="primary" class="mr-3" /></span
          >Sponsor
        </td>
        <td>{{ enquiry.study_sponsor }}</td>
      </tr>

      <tr v-if="enquiry.province">
        <td>
          <span><vs-icon icon="place" size="22px" color="primary" class="mr-3" /></span
          >Region
        </td>
        <td>
          {{ enquiry.province.name }}
        </td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="near_me" size="22px" color="primary" class="mr-3" /></span
          >Source Of Visit
        </td>
        <td>
          {{ enquiry.source_of_visit }}
        </td>
      </tr>

      <tr v-if="enquiry.source_of_visit == 'Any Referral'">
        <td>
          <span
            ><vs-icon icon="person_pin" size="22px" color="primary" class="mr-3" /></span
          >Any Referral Comment
        </td>
        <td>
          {{ enquiry.referral_comment }}
        </td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="public" size="22px" color="primary" class="mr-3" /></span
          >Social Source
        </td>
        <td>
          {{ enquiry.social_source }}
        </td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="public" size="22px" color="primary" class="mr-3" /></span
          >Program
        </td>
        <td>
          {{ enquiry.program }}
        </td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="public" size="22px" color="primary" class="mr-3" /></span
          >Counselling Mode
        </td>
        <td>
          {{ enquiry.counselling_mode }}
        </td>
      </tr>

      <tr>
        <td>
          <span><vs-icon icon="today" size="22px" color="primary" class="mr-3" /></span
          >DateTime
        </td>
        <td>
          {{ enquiry.created_at }}
        </td>
      </tr>

      <tr>
        <td>
          <span><vs-icon icon="person" size="22px" color="primary" class="mr-3" /></span
          >Assigned Counselor
        </td>
        <td v-if="enquiry.user">
          {{ enquiry.user.name }}
        </td>
        <td v-else>No Counselor Assigned.</td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="public" size="22px" color="primary" class="mr-3" /></span
          >Link Source
        </td>
        <td>
          {{ enquiry.source_link }}
        </td>
      </tr>
      <tr>
        <td>
          <span><vs-icon icon="public" size="22px" color="primary" class="mr-3" /></span
          >Agent Details
        </td>
        <td>
          {{ enquiry.agent_details }}
        </td>
      </tr>
    </table>
  </vx-card>
</template>

<script>
export default {
  props: {
    enquiry: {
      type: Object,
      required: true,
    },
  },
  mounted() {
    console.log("enq data", this.enquiry);
  },
};
</script>
