<template>
  <div>
    <vs-popup
      title="EDIT MARKETING PAYMENT LOG"
      :active.sync="activePrompt"
      @close="close()"
    >
      <ValidationObserver ref="form">
        <form @keyup.enter="saveMarkettingPayment()">
          <div class="vx-row">
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Title"
                rules="required"
                vid="title"
              >
                <vs-input
                  v-model="form.title"
                  class="w-full"
                  placeholder="Title"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Card Holder Name"
                rules="required"
                vid="card_holder_name"
              >
                <vs-input
                  v-model="form.card_holder_name"
                  class="w-full"
                  placeholder="Card Holder Name"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Card Last 4 Digits"
                rules="required"
                vid="card_last_digits"
              >
                <vs-input
                  v-model="form.card_last_digits"
                  class="w-full"
                  placeholder="Card Last 4 Digits"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Select Bank"
                rules="required"
              >
                <vs-select
                  v-model="form.bank_id"
                  class="w-full select-large"
                  placeholder="Select Bank"
                  autocomplete
                >
                  <vs-select-item
                    v-for="(bank, index) in banks"
                    :key="index"
                    :value="bank.id"
                    :text="bank.title"
                    class="w-full"
                  />
                </vs-select>
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Date"
                rules="required"
                vid="start_date"
              >
                <flat-pickr
                  v-model="form.date_range"
                  :config="pickerConfigDate"
                  class="w-full"
                  label="Date Range"
                  placeholder="Date Range"
                />
                <span class="text-danger text-sm">
                  {{ errors[0] }}
                </span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Amount"
                rules="required|decimal:2"
                vid="amount"
              >
                <vs-input
                  v-model="form.amount"
                  class="w-full"
                  placeholder="Amount"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
            <div class="vx-col sm:w-1/2 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Total Amount"
                rules="required|decimal:2"
                vid="total_amount"
              >
                <vs-input
                  v-model="form.total_amount"
                  class="w-full"
                  placeholder="Total Amount"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col sm:w-1/1 w-full mt-4">
              <ValidationProvider
                v-slot="{ errors }"
                name="Description"
                vid="Description"
              >
                <vs-textarea
                  v-model="form.description"
                  class="w-full"
                  label="Description"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
            </div>
          </div>
          <div class="vx-row">
            <div class="vx-col w-full">
              <div class="mt-8 flex flex-wrap items-center justify-end">
                <vs-button
                  class="button-with-loading vs-con-loading__container"
                  @click.prevent="saveMarkettingPayment()"
                >Update</vs-button>
              </div>
            </div>
          </div>
        </form>
      </ValidationObserver>
    </vs-popup>
  </div>
</template>
<script>
import flatPickr from 'vue-flatpickr-component'
import 'flatpickr/dist/flatpickr.css'
export default {
  components: {
    flatPickr
  },
  props: {
    banks: {
      required: true,
	  type: Array
    },
    isMarketingPaymentEditActive: {
      type: Boolean
    },
    editMarketingPayment: {
      required: true
    }
  },
  data () {
    return {
      activePrompt: false,
      pickerConfigDate: {
        mode: 'range',
        dateFormat: 'Y-m-d'
      },
      form: {
        amount: null,
        total_amount: null,
        date_range: null,
        description: null,
        bank_id: null,
        title: null,
        card_holder_name: null,
        card_last_digits: null
      }
    }
  },
  watch: {
    editMarketingPayment (marketingPayment) {
      this.form = marketingPayment
    },
    isMarketingPaymentEditActive (val) {
      this.activePrompt = val
    }
  },
  methods: {
    saveMarkettingPayment () {
      this.$vs.loading({
        container: '.button-with-loading',
        scale: 0.45
      })
      this.$refs.form.validate().then(success => {
        if (!success) {
          this.$vs.loading.close('.button-with-loading > .con-vs-loading')
          return
        }
        axios
          .put(route('admin.marketing-payments.update', { id: this.form.id }), this.form)
          .then(response => {
            if (response.data.status === true) {
              this.ToasterSuccess(response.data.message)
              this.activePrompt = false
              this.close()
              this.$emit('marketting-payment-saved')
            } else {
              this.ToasterFailed('Something went wrong.')
            }
          })
          .catch(error => {
            if (error.response.status === 422) {
              this.$refs.form.setErrors(error.response.data.errors)
            }
            this.ToasterFailed(error.response.data.message)
          })
          .finally(() => {
            this.$vs.loading.close('.button-with-loading > .con-vs-loading')
          })
      })
    },
    clearFields () {
      this.form.amount = null
      this.form.date_range = null
      this.form.description = null
      this.form.bank_id = null
      this.form.card_last_digits = null
      this.form.card_holder_name = null
      this.form.title = null
    },
    close () {
      this.$emit('close')
    },
    ToasterSuccess (message) {
      this.$vs.notify({
        title: 'Success',
        text: message,
        color: 'success',
        iconPack: 'feather',
        position: 'bottom-center',
        icon: 'icon-check-circle'
      })
    },
    ToasterFailed (message) {
      this.$vs.notify({
        title: 'Failed',
        text: message,
        color: 'danger',
        iconPack: 'feather',
        position: 'bottom-center',
        icon: 'icon-alert-circle'
      })
    }
  }
}
</script>
