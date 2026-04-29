<template>
    <div class="flex justify-between p-8 w-96 mx-auto">
        <template v-if="token">
            <router-link :to="{ name: 'user.index'}">Users</router-link>
            <router-link :to="{ name: 'user.feed'}">Feed</router-link>
            <router-link :to="{ name: 'user.personal'}">Personal</router-link>
            <a @click.prevent="logout" href="#">Logout</a>
        </template>
        <template v-else>
            <router-link :to="{ name: 'user.login'}">Login</router-link>
            <router-link :to="{ name: 'user.registration'}">Registration</router-link>
        </template>
    </div>
    <div class="w-96 mx-auto">
        <router-view></router-view>
    </div>
    <div class="flex justify-between m-4 w-96 mx-auto">
        <a target="_blank" href="https://laravel.com/">Laravel</a>
        <a target="_blank" href="https://vuejs.org/">Vue</a>
        <a target="_blank" href="http://laravel-internetshop/">Internetshop</a>
        <a target="_blank" href="https://github.com/thealexander29/laravel-socialnetwork">Github</a>
    </div>
</template>

<script>
export default {
    name: 'App',
    data() {
        return {
            token: null,
        }
    },
    mounted() {
        this.getToken();
    },
    watch: {
        $route(to, from) {
            this.getToken();
        }
    },
    methods: {
        applyToken() {
            const value = `; ${document.cookie}`;
            const parts = value.split('; XSRF-TOKEN=');
            let token = false;
            if (parts.length === 2) {
                token = decodeURIComponent(parts.pop().split(';').shift());
            }
            localStorage.setItem('x_xsrf_token', token);
        },
        getToken() {
            this.token = localStorage.getItem('x_xsrf_token');
        },
        logout() {
            axios.post('/logout')
            .then( res => {
                localStorage.removeItem('x_xsrf_token');
                this.$router.push({name: 'user.login'});
            })
        }
    }
}
</script>

<style scoped>

</style>
