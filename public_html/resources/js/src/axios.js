// axios
import axios from 'axios'
import router from './router'
import Vue from 'vue'
const domain = ""
const token = window.localStorage.getItem("token");

const adapter = axios.create({
    domain,
})

if (token) {
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
    axios.defaults.headers.common['Accept'] = "application/json";
}

axios.interceptors.response.use(
    response => response,
    error => {
        // const { config, response: { status } } = error
        const {
            config,
            response
        } = error
        const originalRequest = config

        // if (status === 401) {
        if (response && response.status === 401) {

            const msg = response.data.message ?
                response.data.message :
                'Unauthorized'
            logOut(msg);
        } else if (response && response.status === 500) {
        }
        return Promise.reject(error)
    },
)

export const logOut = (msg) => {
    Ls.remove("activeChatUser");
    Ls.remove("counselors");
    Ls.remove("users");
    Ls.remove("roles");
    Ls.remove("token");
    Ls.remove("admin_user");
    Echo.leave("online");
    router.replace({
        name: "admin-login"
    }).then(() => {
        Vue.$toast.open({
            message: msg,
            type: 'error',
            position: 'top-right'
        });
    }).catch(() =>{
    });
}

export default adapter
