<template>
    <div class="mb-8 pb-8">
        <div>
            <input v-model="name"
                   type="text"
                   placeholder="name"
                   class="w-96 p-1 mb-2 border border-inherit rounded-lg"
            >
        </div>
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
            <input v-model="password_confirmation"
                   type="password"
                   placeholder="password_confirmation"
                   class="w-96 p-1 mb-2 border border-inherit rounded-lg"
            >
        </div>
        <input @click.prevent="register"
               type="submit"
               value="register"
               class="block float-right mx-auto w-32 p-1 bg-sky-400 text-white rounded-lg"
        >
    </div>
</template>

<script>
import App from "../../App.vue";

export default {
    name: 'UserRegistrationComponent',
    components: {
        App
    },
    data() {
        return {
            name: null,
            email: null,
            password: null,
            password_confirmation: null,
        }
    },
    methods: {
        register() {
            axios.get('/sanctum/csrf-cookie')
            .then(res => {
                this.sendRegister();
            })
        },
        sendRegister() {
            axios.post('/register', {
                name: this.name,
                email: this.email,
                password: this.password,
                password_confirmation: this.password_confirmation
            })
            .then(res => {
                App.methods.applyToken();
                this.$router.push({name: 'user.personal'});
            })
        }
    }
}
</script>

<style scoped>

</style>
