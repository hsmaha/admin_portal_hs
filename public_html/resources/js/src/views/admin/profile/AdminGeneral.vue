<template>
  <div id="page-user-view">
    <div v-if="user" id="user-data">
      <vx-card title="Account" class="mb-base">
        <!-- Avatar -->
        <div class="vx-row">
          <!-- Avatar Col -->
          <div id="avatar-col" class="vx-col">
            <div class="img-container mb-4">
              <img :src="user.avatar" class="rounded w-full" />
            </div>
            <vs-avatar
              v-if="avatar"
              :src="avatar"
              size="70px"
              class="mr-4 mb-4"
              style="display: block"
            />
            <vs-button id="pick-avatar" class="mr-4 sm:mb-0 mb-2 p-1">
              Update Photo
            </vs-button>
            <p class="text-sm mt-2">Allowed JPG, GIF or PNG</p>
            <avatar-cropper
              :labels="{ submit: 'Submit', cancel: 'Cancel' }"
              :cropper-options="cropperOptions"
              :output-options="cropperOutputOptions"
              :output-quality="0.8"
              :upload-handler="cropperHandler"
              trigger="#pick-avatar"
              @changed="setFileObject"
              @error="handleUploadError"
            />
          </div>
          <div class="vx-row mt-5">
            <div class="vx-col md:w-1/3 w-full" />
          </div>

          <!-- Information - Col 1 -->
          <div id="account-info-col-1" class="vx-col flex-1">
            <table>
              <tr>
                <td class="font-semibold">Name</td>
                <td>{{ user.name }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Sur Name</td>
                <td>{{ user.sur_name }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Father Name</td>
                <td>{{ user.father_name }}</td>
              </tr>
              <tr>
                <td class="font-semibold">HS Email Address</td>
                <td>{{ user.email }}</td>
              </tr>
            </table>
          </div>
          <!-- /Information - Col 1 -->

          <!-- Information - Col 2 -->
          <div id="account-info-col-2" class="vx-col flex-1">
            <table>
              <tr>
                <td class="font-semibold">Status</td>
                <td>
                  <vs-chip class="ag-grid-cell-chip" :color="chipColor(user.status)">
                    <span>{{ user.status == 1 ? "Active" : "Deactive" }}</span>
                  </vs-chip>
                </td>
              </tr>
              <tr>
                <td class="font-semibold">Role</td>
                <td>{{ user.roles[0] ? user.roles[0].name : '-' }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Joining Date</td>
                <td>{{ user.joining_date }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Gender</td>
                <td>
                  {{ user.gender == 0 ? "Female" : "Male" }}
                </td>
              </tr>
            </table>
          </div>
        </div>
      </vx-card>

      <div class="vx-row">
        <div class="vx-col lg:w-1/2 w-full">
          <vx-card
            title="Personal Information"
            class="mb-base"
            style="overflow-y: auto; height: 100%"
          >
            <table>
              <tr>
                <td class="font-semibold">Gender</td>
                <td>
                  {{ user.gender == 0 ? "Female" : "Male" }}
                </td>
              </tr>
              <tr>
                <td class="font-semibold">DOB</td>
                <td>{{ user.dob }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Address</td>
                <td>{{ user.address }}</td>
              </tr>
              <tr>
                <td class="font-semibold">City</td>
                <td>{{ user.city }}</td>
              </tr>
              <tr>
                <td class="font-semibold">NIC Number</td>
                <td>{{ user.nic_number }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Personal Email</td>
                <td>{{ user.personal_email }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Personal Number</td>
                <td>{{ user.personal_mobile }}</td>
              </tr>
            </table>
          </vx-card>
        </div>
        <div class="vx-col lg:w-1/2 w-full">
          <vx-card
            title="Additional Information"
            class="mb-base"
            style="overflow-y: auto; height: 100%"
          >
            <table>
              <tr>
                <td class="font-semibold">HS Mobile Number</td>
                <td>{{ user.hs_mobile }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Highest Education</td>
                <td>{{ user.education }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Area of Expertise</td>
                <td>
                  <template v-for="expertise in user.expertise"
                    >{{ expertise }},</template
                  >
                </td>
              </tr>
              <tr>
                <td class="font-semibold">HS Designation</td>
                <td>{{ user.designation }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Countries Expertise</td>
                <td>
                  <template v-for="country_expertise in user.countries_expertise"
                    >{{ country_expertise }},</template
                  >
                </td>
              </tr>
              <tr>
                <td class="font-semibold">Counseling Experience</td>
                <td>{{ user.counseling_experience }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Study Abroad Experience</td>
                <td>{{ user.abroad_experience }}</td>
              </tr>
              <tr>
                <td class="font-semibold">HS Experience</td>
                <td>{{ user.hs_consultants_experience }}</td>
              </tr>
              <tr>
                <td class="font-semibold">HS Joining Date</td>
                <td>{{ user.joining_date }}</td>
              </tr>
            </table>
          </vx-card>
        </div>
      </div>
      <div class="vx-row mt-5">
        <div class="vx-col lg:w-1/2 w-full">
          <vx-card
            title="Consultancy Record"
            class="mb-base"
            style="overflow-y: auto; height: 100%"
          >
            <table>
              <tr>
                <td class="font-semibold">Total Receiving:</td>
                <td class="pl-4">{{ totalPayments ? totalPayments : 0 }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Total Dues:</td>
                <td class="pl-4">{{ totalDues ? totalDues : 0 }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Total Discount:</td>
                <td class="pl-4">{{ totalDiscounts ? totalDiscounts : 0 }}</td>
              </tr>
            </table>
          </vx-card>
        </div>
        <div class="vx-col lg:w-1/2 w-full">
          <vx-card
            title="Business Performance"
            class="mb-base"
            style="overflow-y: auto; height: 100%"
          >
            <table>
              <tr>
                <td class="font-semibold" colspan="1">Launch Applications:</td>
                <td class="pl-4" colspan="2">
                  {{ totalApplications ? totalApplications : 0 }}
                </td>
              </tr>
              <tr>
                <td class="font-semibold">Visa Holder:</td>
                <td class="pl-4">{{ totalVisaGrants ? totalVisaGrants : 0 }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Pathway Visa Holder:</td>
                <td class="pl-4">{{ totalPathway ? totalPathway : 0 }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Direct University Visa Holder:</td>
                <td class="pl-4">{{ directUniversity ? directUniversity : 0 }}</td>
              </tr>
            </table>
          </vx-card>
        </div>
      </div>
      <div class="vx-row mt-5">
        <div class="vx-col lg:w-1/2 w-full">
          <vx-card
            title="Incentives"
            class="mb-base"
            style="overflow-y: auto; height: 100%"
          >
            <table>
              <tr>
                <td class="font-semibold">Current Month Incentives:</td>
                <td class="pl-4">{{ CurrentMonthIc ? CurrentMonthIc : 0 }}</td>
              </tr>
              <tr>
                <td class="font-semibold">Total Claim Incentives:</td>
                <td class="pl-4">{{ totalIncentives ? totalIncentives : 0 }}</td>
              </tr>
            </table>
          </vx-card>
        </div>
        <div class="vx-col lg:w-1/2 w-full">
          <vx-card
            title="Leads Detail"
            class="mb-base"
            style="overflow-y: auto; height: 100%"
          >
            <table>
              <tr>
                <td class="font-semibold">Total Leads</td>
                <td class="pl-4">xxx</td>
              </tr>
              <tr>
                <td class="font-semibold">Visited</td>
                <td class="pl-4">xxx</td>
              </tr>
              <tr>
                <td class="font-semibold">Non Potential</td>
                <td class="pl-4">xxx</td>
              </tr>
              <tr>
                <td class="font-semibold">Important Leads</td>
                <td class="pl-4">xxx</td>
              </tr>
              <tr>
                <td class="font-semibold">Whatsapp Leads</td>
                <td class="pl-4">xxx</td>
              </tr>
            </table>
          </vx-card>
        </div>
      </div>
      <div class="vx-row mt-5">
        <div class="vx-col w-full">
          <vx-card title="" class="mb-base">
            <table class="w-full">
              <tr>
                <td>
                  <b>Current Month Attendance</b>
                  <table>
                    <tr>
                      <td class="font-semibold">On Time</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Leaves</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Medical Leave</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Annual Leave</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Official Leave</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Half Day</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Remaining Leaves</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                  </table>
                </td>
                <td>
                  <b>2023 Year Attendance</b>
                  <table>
                    <tr>
                      <td class="font-semibold">On Time</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Leaves</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Medical Leave</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Annual Leave</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Official Leave</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Half Day</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                    <tr>
                      <td class="font-semibold">Remaining Leaves</td>
                      <td class="pl-4">xxx</td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </vx-card>
        </div>
      </div>
      <!-- --------------------- -->
      <div class="vx-row mt-5">
        <div class="vx-col lg:w-1/2 w-full">
          <vx-card
            title="In Hand Cases (Alpha-January to June) 2023"
            class="mb-base"
            style="overflow-y: auto; height: 100%"
          >
            <table>
              <tr>
                <td class="font-semibold">Target Student Number</td>
                <td class="pl-4">xxx</td>
              </tr>
              <tr>
                <td class="font-semibold">Paid Tuition Fee</td>
                <td class="pl-4">xxx</td>
              </tr>
              <tr>
                <td class="font-semibold">Visa Holder</td>
                <td class="pl-4">xxx</td>
              </tr>
            </table>
          </vx-card>
        </div>
        <div class="vx-col lg:w-1/2 w-full">
          <vx-card
            title="In Hand Cases (Beta-July to December) 2023"
            class="mb-base"
            style="overflow-y: auto; height: 100%"
          >
            <table>
              <tr>
                <td class="font-semibold">Target Student Number</td>
                <td class="pl-4">xxx</td>
              </tr>
              <tr>
                <td class="font-semibold">Paid Tuition Fee</td>
                <td class="pl-4">xxx</td>
              </tr>
              <tr>
                <td class="font-semibold">Visa Holder</td>
                <td class="pl-4">xxx</td>
              </tr>
            </table>
          </vx-card>
        </div>
      </div>
      <div class="vx-row mt-5">
        <div class="vx-col lg:w-2/3 w-full">
          <vx-card
            title="Application Points"
            class="mb-base"
            style="overflow-y: auto; height: 100%"
          >
            <table>
              <tr>
                <td class="font-semibold">Add Section Human Resources</td>
                <td class="pl-4">xxx</td>
              </tr>
              <tr>
                <td class="font-semibold">Add value to Users by Admins</td>
                <td class="pl-4">xxx</td>
              </tr>
              <tr>
                <td class="font-semibold">Transfer Credit to any Users</td>
                <td class="pl-4">xxx</td>
              </tr>
              <tr>
                <td class="font-semibold">Email hit Transfer Credit</td>
                <td class="pl-4">xxx</td>
              </tr>
              <tr>
                <td class="font-semibold">
                  Credit Closing Month 25 December for Cash Value
                </td>
                <td class="pl-4">xxx</td>
              </tr>
            </table>
          </vx-card>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import AvatarCropper from "vue-avatar-cropper";
const puser = JSON.parse(localStorage.getItem("admin_user"));
export default {
  components: { AvatarCropper },
  data() {
    return {
      totalPayments: "loading...",
      totalDiscounts: "loading...",
      totalDues: "loading...",
      totalApplications: "loading...",
      totalVisaGrants: "loading...",
      totalPathway: "loading...",
      directUniversity: "loading...",
      CurrentMonthIc: "loading...",
      totalIncentives: "loading...",
      user: null,
      user_not_found: false,
      fileObject: null,
      previewAvatar: null,
      avatar: null,
      token: localStorage.getItem("token"),
      backgroundLoading: "primary",
      colorLoading: "#fff",
      imageChange: false,
      cropperOutputOptions: {
        width: 150,
        height: 150,
      },
      cropperOptions: {
        autoCropArea: 1,
        viewMode: 0,
        movable: true,
        zoomable: true,
      },
    };
  },
  computed: {
    chipColor() {
      return (value) => {
        if (value === 1) return "success";
        else return "danger";
      };
    },
  },
  mounted() {
    this.getUser();
    this.TotalPayment();

    this.TotalApp();
    this.VisaCenEnq();
    this.PathwayVisaHol();
    this.UniVisaHolder();
    this.TotalInc();
    this.CurrenntMonInc();
  },
  methods: { 
    getUser() {
      this.$vs.loading({
        scale: 0.9,
      });
      axios
        .get(route("admin.profile.data"), {
          headers: {
            Authorization: `Bearer ${this.token}`,
            Accept: "application/json",
          },
        })
        .then((response) => {
          console.log("user data", response.data);
          this.user = response.data;
          console.log("user datas", this.user.id);
        })
        .catch((err) => {
          this.ToasterFailed(err.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    TotalPayment() {
      axios
        .get(`/api/admin/payments?user_id=16`, {
          headers: {
            Authorization: `Bearer ${this.token}`,
            Accept: "application/json",
          },
        })
        .then((response) => {
          console.log("user datais", response.data);
          // this.receiving = response.data
          this.calculateTotal(response.data);
          this.calculateDues(response.data);
          this.calculateDiscount(response.data);
        })
        .catch((err) => {
          this.ToasterFailed(err.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    TotalApp() {
      axios
        .get(`/api/admin/applications?status=Completed&counselor_id=${puser.id}`, {
          headers: {
            Authorization: `Bearer ${this.token}`,
            Accept: "application/json",
          },
        })
        .then((response) => {
          console.log("applications", response.data.length);
          this.totalApplications = response.data.length;
        })
        .catch((err) => {
          this.ToasterFailed(err.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    VisaCenEnq() {
      axios
        .get(
          `/api/admin/visa-center/enquiries?user_id=${puser.id}&process_status=visa-center&visa_status=Visa%20Grant`,
          {
            headers: {
              Authorization: `Bearer ${this.token}`,
              Accept: "application/json",
            },
          }
        )
        .then((response) => {
          console.log("visa Grant", response.data);
          this.totalVisaGrants = response.data.length;
          // this.totalApplications=response.data.length;
        })
        .catch((err) => {
          this.ToasterFailed(err.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    PathwayVisaHol() {
      axios
        .get(`/api/admin/pathwayVisaHolder/${puser.id}`, {
          headers: {
            Authorization: `Bearer ${this.token}`,
            Accept: "application/json",
          },
        })
        .then((response) => {
          console.log("visa holder", response.data);
          this.totalPathway = response.data.length;
          // this.totalApplications=response.data.length;
        })
        .catch((err) => {
          this.ToasterFailed(err.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    UniVisaHolder() {
      axios
        .get(`/api/admin/UniversityVisaHolder/${puser.id}`, {
          headers: {
            Authorization: `Bearer ${this.token}`,
            Accept: "application/json",
          },
        })
        .then((response) => {
          console.log("direct University ", response.data);
          this.directUniversity = response.data.length;
          // this.totalApplications=response.data.length;
        })
        .catch((err) => {
          this.ToasterFailed(err.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    TotalInc() {
      axios
        .get(`/api/admin/IncTotal/16`, {
          headers: {
            Authorization: `Bearer ${this.token}`,
            Accept: "application/json",
          },
        })
        .then((response) => {
          console.log("total incentive", response.data.adaa);
          this.totalIncentives = response.data.data;
        })
        .catch((err) => {
          this.ToasterFailed(err.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },

    CurrenntMonInc() {
      axios
        .get(`/api/admin/IncTotal/16`, {
          headers: {
            Authorization: `Bearer ${this.token}`,
            Accept: "application/json",
          },
        })
        .then((response) => {
          console.log("total current incentive", response.data.data);
          // this.calculateIncentiveAmount(response.data)
          this.CurrentMonthIc = response.data.data2;
        })
        .catch((err) => {
          this.ToasterFailed(err.response.data.message);
        })
        .finally(() => {
          this.$vs.loading.close();
        });
    },
    updateProfile() {
      this.$vs.loading({
        scale: 0.9,
      });

      axios
        .post(route("admin.profile"), {
          image_change: this.imageChange,
          avatar: this.user.avatar,
        })
        .then((res) => {
          this.$vs.loading.close();
          if (res.data.status) {
            this.$root.$emit("profileUpdate", res.data.admin_user);
            localStorage.setItem("admin_user", JSON.stringify(res.data.admin_user));
            this.ToasterSuccess("Profile Image updated!");
          } else {
            this.ToasterFailed("Something went wrong.");
          }
        })
        .catch((err) => {
          this.$vs.loading.close();
        });
    },
    calculateTotal(payments) {
      let totalPayments = 0;
      payments.forEach((payment) => {
        totalPayments += Number(payment.amount);
      });
      this.totalPayments = totalPayments;
    },
    calculateDues(payments) {
      // let arr = payments.map((v) => v.enquiry.id); // Take only the `Input1` value
      // return arr
      //   .filter((v, idx) => arr.indexOf(v) == idx) // Discard values that are present already (= lower index)
      //   .map((v) => { return console.log({v});}); // Transform value into object with property `text` of value

      let totalDues = 0;
      payments.forEach((payment) => {
        totalDues += Number(payment.enquiry.remaining_fees);
      });
      this.totalDues = totalDues;
    },
    calculateDiscount(payments) {
      let totalDiscounts = 0;
      payments.forEach((payment) => {
        totalDiscounts += Number(payment.enquiry.discount);
        console.log("discount", totalDiscounts ? totalDiscounts : "no data");
      });
      this.totalDiscounts = totalDiscounts;
    },
    calculateIncentiveAmount(incentives) {
      let totalIncentives = 0;
      incentives.forEach((incentive) => {
        totalIncentives += Number(incentive.amount);
        console.log("discount", totalIncentives ? totalIncentives : "no data");
      });
      this.totalIncentives = totalIncentives;
    },
    cropperHandler(cropper) {
      this.user.avatar = cropper.getCroppedCanvas().toDataURL(this.cropperOutputMime);
      this.imageChange = true;
      this.updateProfile();
    },
    setFileObject(file) {
      this.fileObject = file;
    },
    handleUploadError(message, type, xhr) {},
    ToasterSuccess(message) {
      this.$vs.notify({
        title: "Success",
        text: message,
        color: "success",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-check-circle",
      });
    },
    ToasterFailed(message) {
      this.$vs.notify({
        title: "Failed",
        text: message,
        color: "danger",
        iconPack: "feather",
        position: "bottom-center",
        icon: "icon-alert-circle",
      });
    },
  },
};
</script>
<style lang="scss">
#avatar-col {
  width: 10rem;
}

#page-user-view {
  table {
    td {
      vertical-align: top;
      // min-width: 240px;
      padding-bottom: 0.8rem;
      word-break: break-all;
    }

    &:not(.permissions-table) {
      td {
        @media screen and (max-width: 370px) {
          display: block;
        }
      }
    }
  }
}

#account-info-col-1 {
  // flex-grow: 1;
  width: 30rem !important;
  // @media screen and (min-width: 1200px) {
  //     & {
  //         flex-grow: unset !important;
  //     }
  // }
}

@media screen and (min-width: 1201px) and (max-width: 1211px),
  only screen and (min-width: 636px) and (max-width: 991px) {
  #account-info-col-1 {
    width: calc(100% - 12rem) !important;
  }

  // #account-manage-buttons {
  //   width: 12rem !important;
  //   flex-direction: column;

  //   > button {
  //     margin-right: 0 !important;
  //     margin-bottom: 1rem;
  //   }
  // }
}
</style>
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
}
</style>
