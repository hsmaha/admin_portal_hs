import Vue from 'vue'
import App from './App.vue'

// Vuesax Component Framework
import Vuesax from 'vuesax'
Vue.use(Vuesax)


// Vue TinyMCE
import VueMce from 'vue-mce';

Vue.use(VueMce);
// copy
import Clipboard from 'v-clipboard'
Vue.use(Clipboard)

// axios
import axios from "./axios.js"
Vue.prototype.$http = axios
window.axios = require('axios');

import VueGates from 'vue-gates';
Vue.use(VueGates, {
    persistent: true
});
import 'slick-carousel/slick/slick.css';
import 'slick-carousel/slick/slick-theme.css';
import 'vue-multiselect/dist/vue-multiselect.min.css';
// import "ckeditor4-vue/ckeditor.js";
// import "ckeditor4-vue/plugins/clipboard/plugin.js";
// import "ckeditor4-vue/plugins/link/plugin.js";
// import "ckeditor4-vue/plugins/image/plugin.js";

import VueTimeago from 'vue-timeago'

Vue.use(VueTimeago, {
    name: 'Timeago', // Component name, `Timeago` by default
    locale: 'en', // Default locale
});


import VueToast from 'vue-toast-notification';
// Import one of the available themes
//import 'vue-toast-notification/dist/theme-default.css';
import 'vue-toast-notification/dist/theme-sugar.css';

Vue.use(VueToast);


// Vue scroll
import vuescroll from 'vuescroll';
Vue.use(vuescroll, {
    ops: {
        rail: {
            opacity: '0.1',
            size: '15px'
          },
        bar: {
            showDelay: 500,
            onlyShowBarOnScroll: true,
            keepShow: false,
            opacity: 1,
            hoverStyle: false,
            specifyBorderRadius: false,
            minSize: 0.3,
            background: "rgb(74 201 103)",
            size: '10px',
            disable: false
        },
        scrollButton: {
            enable: true,
            background: '#cecece',
        },
        scrollPanel: {
            easing: 'easeInQuad',
            speed: 800,
        },
        vuescroll: {
            mode: 'native',
            detectResize: true,
            locking: true,
            wheelScrollDuration: 0,
            wheelDirectionReverse: false,
            checkShifKey: true,
        },
    },

});



// Theme Configurations
import '../themeConfig.js'


// Globally Registered Components
import './globalComponents.js'


// Vue Router
import router from './router'


// Vuex Store
import store from './store/store'

// Helpers functions
import {
    helpers
} from './helpers.js'

Vue.prototype.$helpers = helpers
// Vuejs - Vue wrapper for hammerjs
import {
    VueHammer
} from 'vue2-hammer'
Vue.use(VueHammer)

// Vtooltip
import VTooltip from 'v-tooltip'

Vue.use(VTooltip)


// Vee Validate

import * as VeeValidate from 'vee-validate'
import {
    ValidationObserver,
    ValidationProvider,
    extend
} from "vee-validate";

import * as rules from "vee-validate/dist/rules";
Object.keys(rules).forEach(rule => {
    extend(rule, rules[rule]);
});
extend("decimal", {
    validate: (value, {
        decimals = '*',
        separator = '.'
    } = {}) => {
        if (value === null || value === undefined || value === '') {
            return {
                valid: false
            };
        }
        if (Number(decimals) === 0) {
            return {
                valid: /^-?\d*$/.test(value),
            };
        }
        const regexPart = decimals === '*' ? '+' : `{1,${decimals}}`;
        const regex = new RegExp(`^[-+]?\\d*(\\${separator}\\d${regexPart})?([eE]{1}[-]?\\d+)?$`);
        return {
            valid: regex.test(value),
        };
    },
    message: 'The {_field_} field must contain only decimal values'
})

Vue.use(VeeValidate)

// PrismJS
import 'prismjs'
import 'prismjs/themes/prism-tomorrow.css';

// Vuesax Admin Filters
import './filters/filters'

// File Manager

import FileManager from 'laravel-file-manager'
Vue.use(FileManager, {
    store
})


// Local Storage

import Ls from './services/ls.js';
window.Ls = Ls;
let token = document.head.querySelector('meta[name="csrf-token"]');

if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}
import Echo from 'laravel-echo'

window.Pusher = require('pusher-js');
const authToken = window.localStorage.getItem("token");
var url = window.location.origin;
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: process.env.MIX_PUSHER_APP_KEY,
    cluster: process.env.MIX_PUSHER_APP_CLUSTER,
    authEndpoint: url + '/api/broadcasting/auth',
    encrypted: true,
    auth: {
        headers: {
            Accept: 'application/json',
            Authorization: 'Bearer ' + authToken
        },
    },
});


// let laravelEcho = new Echo({
//     broadcaster: 'pusher',
//     key: 'app-key',
//     wsHost: '127.0.0.1',
//     wsPort: 6001,
//     forceTLS: false,
//     encrypted: true,
//     disableStats: true,
//     enabledTransports: ['ws', 'wss'],
//     authEndpoint: url + '/api/broadcasting/auth',
//     auth: {
//         headers: {
//             Accept: 'application/json',
//             Authorization: 'Bearer ' + authToken
//         },
//     },
// });
// window.Echo =laravelEcho;

// Vue.config.productionTip = false
Vue.config.productionTip = false
Vue.component('ValidationObserver', ValidationObserver);
Vue.component('ValidationProvider', ValidationProvider);
new Vue({
    router,
    store,
    render: h => h(App)
}).$mount('#app')
