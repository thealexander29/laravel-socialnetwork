<template>
    <div class="mb-8 pb-8">
        <div>
            <input v-model="email"
                   type="email"
                   placeholder="email"
                   class="w-96 p-1 mb-2 border border-inherit rounded-lg"
            >
        </div>
        <div>
            <input v-model="password"
                   type="password"
                   placeholder="password"
                   class="w-96 p-1 mb-2 border border-inherit rounded-lg"
            >
        </div>
        <div>
            <input @click.prevent="login"
                   type="submit"
                   value="login"
                   class="block float-right mx-auto w-32 p-1 bg-sky-400 text-white rounded-lg"
            >
        </div>
    </div>
</template>

<script>
import App from "../../App.vue";

export default {
    name: 'UserLoginComponent',
    components: {
        App
    },
    data() {
        return {
            email: null,
            password: null,
        }
    },
    methods: {
        login() {
            axios.get('/sanctum/csrf-cookie')
            .then(res => {
                this.sendLogin();
            })
        },
        sendLogin() {
            axios.post('/login', {email: this.email, password: this.password})
            .then(res => {
                App.methods.applyToken();
                this.$router.push({name: 'user.personal'});
            })
            .catch(err => {
            })
        }
    }
}
</script>

<style scoped>

</style>
