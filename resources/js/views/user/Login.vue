<template>
    <div class="w-96 mx-auto">
        <div>
            <input v-model="email" type="email" placeholder="email" class="w-96 p-1 mb-2 border border-inherit rounded-lg">
        </div>
        <div>
            <input v-model="password" type="password" placeholder="password" class="w-96 p-1 mb-2 border border-inherit rounded-lg">
        </div>
        <div>
            <input @click.prevent="login" type="submit" value="login" class="block float-right mx-auto w-32 p-1 bg-sky-400 text-white rounded-lg">
        </div>
    </div>
</template>

<script>
export default {
    name: "Login",

    data() {
        return {
            email: null,
            password: null,
        }
    },

    methods: {
        login() {
            axios.get('/sanctum/csrf-cookie')
            .then(response => {
                console.log(response);
                axios.post('/login', {email: this.email, password: this.password})
                .then(r => {
                    const value = `; ${document.cookie}`;
                    const parts = value.split('; XSRF-TOKEN=');
                    let token = false;
                    if (parts.length === 2) {
                        token = decodeURIComponent(parts.pop().split(';').shift());
                    }
                    localStorage.setItem('x_xsrf_token', token)
                    this.$router.push({name: 'user.personal'})
                })
                .catch(err => {
                })
            })
        }
    }
}
</script>

<style scoped>

</style>
