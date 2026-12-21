<template>
  <div
    id="page-login"
    class="login-page-wrapper h-screen flex w-full items-center justify-center"
  >
    <div class="login-card">
      <div class="login-card__form">
        <div class="login-card__logo">
          <img src="/assets/images/hs-mobile-logo.png" alt="HS Portal" />
        </div>

        <h4 class="login-card__title">Welcome to HS Portal</h4>
        <p class="login-card__subtitle">please login to your account.</p>

        <ValidationObserver ref="form">
          <form @keyup.enter="login()">
            <div>
              <ValidationProvider v-slot="{ errors }" name="Email" rules="required|email">
                <vs-input
                  v-model="email"
                  name="email"
                  icon-no-border
                  icon="icon icon-user"
                  icon-pack="feather"
                  label-placeholder="Email"
                  class="w-full"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
              <ValidationProvider v-slot="{ errors }" name="Password" rules="required">
                <vs-input
                  v-model="password"
                  type="password"
                  name="password"
                  icon-no-border
                  icon="icon icon-lock"
                  icon-pack="feather"
                  label-placeholder="Password"
                  class="w-full mt-6"
                />
                <span class="text-danger text-sm">{{ errors[0] }}</span>
              </ValidationProvider>
              <div class="flex flex-wrap justify-between items-center my-5">
                <vs-checkbox v-model="checkbox_remember_me" class="mb-3"
                  >Remember Me</vs-checkbox
                >
                <router-link to="/admin/forgot-password">Forget Password?</router-link>
              </div>
              <vs-button
                id="button-with-loading"
                class="login-card__button w-full"
                @click.prevent="login()"
                >Login</vs-button
              >
            </div>
          </form>
        </ValidationObserver>
      </div>

      <div class="login-card__panel">
        <div class="login-card__panel-glow login-card__panel-glow--1"></div>
        <div class="login-card__panel-glow login-card__panel-glow--2"></div>

        <div class="login-card__panel-icons">
          <div class="login-card__panel-icon login-card__panel-icon--top">
            <feather-icon icon="MessageCircleIcon" svgClasses="h-5 w-5" />
          </div>
          <div class="login-card__panel-icon login-card__panel-icon--left">
            <feather-icon icon="CameraIcon" svgClasses="h-5 w-5" />
          </div>
          <div class="login-card__panel-icon login-card__panel-icon--bottom">
            <feather-icon icon="UsersIcon" svgClasses="h-5 w-5" />
          </div>

          <div class="login-card__panel-mock">
            <div class="login-card__panel-mock-dots">
              <span></span><span></span><span></span>
            </div>
            <div class="login-card__panel-mock-row" v-for="n in 3" :key="n">
              <div class="login-card__panel-mock-avatar"></div>
              <div class="login-card__panel-mock-lines"><span></span><span></span></div>
            </div>
          </div>
        </div>

        <div class="login-card__panel-text">
          <h3>Connect with every application</h3>
          <p>Everything you need in one customizable dashboard.</p>
        </div>

        <div class="login-card__panel-dots">
          <span class="is-active"></span><span></span><span></span>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      email: "",
      password: "",
      checkbox_remember_me: false,
      backgroundLoading: "primary",
      colorLoading: "#fff",
      counselorQuery: null,
    };
  },
  mounted() {
    if (localStorage.getItem("token")) {
      this.$router.push("/admin/dashboard");
    }
  },
  methods: {
    login() {
      this.$vs.loading({
        color: this.colorLoading,
        container: "#button-with-loading",
        scale: 0.45,
      });
      this.$refs.form.validate().then((success) => {
        if (!success) {
          this.$vs.loading.close("#button-with-loading > .con-vs-loading");
          return;
        }
        axios
          .post(route("admin.authenticate"), {
            email: this.email,
            password: this.password,
          })
          .then((res) => {
            if (res.data.token) {
              this.setAfterLoginData(res.data);
              this.$router.replace({ name: "admin-home" }).then(() => {
                this.$vs.notify({
                  title: `Welcome ${res.data.admin_user.name}`,
                  text: "You have successfully logged in.",
                  color: "success",
                  iconPack: "feather",
                  position: "top-right",
                  icon: "icon-check-circle",
                });
              });
            } else {
              this.ToasterFailed("Something went wrong.");
            }
          })
          .catch((err) => {
            this.ToasterFailed(err.response.data.message);
          })
          .finally(() => {
            this.$vs.loading.close("#button-with-loading > .con-vs-loading");
          });
      });
    },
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
    setAfterLoginData(res) {
      this.$store.dispatch("updateActiveCounselors", res.active_users);
      this.$store.dispatch("updateAllCounselors", res.users);
      this.$store.commit("setOnlineUsers", res.active_users);

      Ls.set("token", res.token);
      Ls.set("admin_user", JSON.stringify(res.admin_user));

      axios.defaults.headers.common["Authorization"] = `Bearer ${res.token}`;
      Echo.connector.options.auth.headers.Authorization = `Bearer ${res.token}`;

      this.setRolesAndPermissions(res.roles, res.permissions);
    },
    setRolesAndPermissions(roles, permissions) {
      this.$gates.setRoles(roles);
      this.$gates.setPermissions(permissions);
    },
  },
};
</script>

<style lang="scss">
$c-navy: #10163a;
$c-charcoal: #19212b;
$c-gold: #fdda0d;

.login-page-wrapper {
  background: $c-charcoal;
}

.login-card {
  display: flex;
  width: 100%;
  height: 100vh;
  margin: 0;
  border-radius: 0;
  overflow: hidden;
  background: #fff;

  &__form {
    flex: 1 1 50%;
    padding: 3.5rem 4rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;

    > * {
      width: 100%;
      max-width: 400px;
    }
  }

  &__logo {
    margin-bottom: 1.5rem;

    img {
      width: 56px;
    }
  }

  &__title {
    color: $c-navy;
    font-weight: 700;
    margin-bottom: 0.5rem;
  }

  &__subtitle {
    color: #6b7280;
    margin-bottom: 2rem;
  }

  &__button {
    background: $c-navy !important;
    color: #fff !important;
    border-radius: 0.5rem;
    font-weight: 600;
    height: 3rem;
  }

  a {
    color: $c-navy;
    font-weight: 500;

    &:hover {
      color: $c-gold;
    }
  }

  &__panel {
    flex: 1 1 50%;
    position: relative;
    background: linear-gradient(160deg, $c-navy 0%, $c-charcoal 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem 2.5rem;
    overflow: hidden;

    &-glow {
      position: absolute;
      border-radius: 50%;
      filter: blur(10px);
      opacity: 0.35;

      &--1 {
        width: 320px;
        height: 320px;
        background: radial-gradient(circle, rgba($c-gold, 0.4), transparent 70%);
        top: -60px;
        right: -80px;
      }

      &--2 {
        width: 260px;
        height: 260px;
        background: radial-gradient(circle, rgba(#fff, 0.15), transparent 70%);
        bottom: -60px;
        left: -60px;
      }
    }

    &-icons {
      position: relative;
      width: 100%;
      max-width: 260px;
      height: 220px;
      margin-bottom: 2rem;
    }

    &-icon {
      position: absolute;
      width: 52px;
      height: 52px;
      border-radius: 50%;
      background: rgba(#fff, 0.08);
      border: 1px solid rgba($c-gold, 0.4);
      display: flex;
      align-items: center;
      justify-content: center;
      color: $c-gold;
      font-size: 1.25rem;

      &--top {
        top: 0;
        left: 20%;
      }

      &--left {
        top: 45%;
        left: -10px;
      }

      &--bottom {
        bottom: 0;
        left: 25%;
      }
    }

    &-mock {
      position: absolute;
      right: 0;
      top: 20%;
      width: 170px;
      background: #fff;
      border-radius: 0.75rem;
      padding: 0.75rem;
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);

      &-dots {
        display: flex;
        gap: 4px;
        margin-bottom: 0.5rem;

        span {
          width: 6px;
          height: 6px;
          border-radius: 50%;
          background: #e5e7eb;

          &:first-child {
            background: #ef4444;
          }
          &:nth-child(2) {
            background: $c-gold;
          }
          &:nth-child(3) {
            background: #22c55e;
          }
        }
      }

      &-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.5rem;
      }

      &-avatar {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: $c-navy;
        flex-shrink: 0;
      }

      &-lines {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 4px;

        span {
          display: block;
          height: 5px;
          border-radius: 3px;
          background: #e5e7eb;

          &:first-child {
            width: 80%;
          }
          &:last-child {
            width: 55%;
          }
        }
      }
    }

    &-text {
      position: relative;
      text-align: center;
      color: #fff;

      h3 {
        font-size: 1.35rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
      }

      p {
        color: rgba(#fff, 0.7);
        font-size: 0.9rem;
      }
    }

    &-dots {
      position: relative;
      display: flex;
      gap: 6px;
      margin-top: 1.5rem;

      span {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: rgba(#fff, 0.3);

        &.is-active {
          background: $c-gold;
          width: 22px;
          border-radius: 4px;
        }
      }
    }
  }
}

@media (max-width: 767px) {
  .login-card {
    flex-direction: column;

    &__panel {
      display: none;
    }
  }
}
</style>
