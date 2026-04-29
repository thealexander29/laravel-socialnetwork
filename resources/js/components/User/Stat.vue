<template>
    <div class="flex justify-between mb-8 text-sm text-center">
        <div v-for="stat in stats">
            <div>{{ stat.title }}</div>
            <div>{{ stat.value }}</div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'UserStatComponent',
    props: [
        'userId'
    ],
    data() {
        return {
            stats: {
                subscribers: {title: 'Subscribers', value: null},
                likes: {title: 'Likes', value: null},
                posts: {title: 'Posts', value: null},
                followings: {title: 'Follows', value: null},
            },
        }
    },
    mounted() {
        this.getStats();
    },
    methods: {
        getStats() {
            axios.post('/api/users/stats', {user_id: this.userId})
            .then(res => {
                const data = res.data.data;
                this.stats.subscribers.value = data.subscribers_count;
                this.stats.likes.value = data.likes_count;
                this.stats.posts.value = data.posts_count;
                this.stats.followings.value = data.followings_count;
            })
        }
    }
}
</script>

<style scoped>

</style>
