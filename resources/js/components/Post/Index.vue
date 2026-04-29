<template>
    <div v-if="posts">
        <h1 class="mb-8 pb-8 border-b border-gray-400">Posts</h1>
        <template v-for="post in posts">
            <PostShowComponent :post="post"
                               @change-post="(newPost) => post = newPost"
            ></PostShowComponent>
        </template>
    </div>
</template>

<script>
import PostShowComponent from "./Show.vue";
import PostCommentStoreComponent from "@/components/Post/Repost/Store.vue";

export default {
    name: 'PostIndexComponent',
    props: [
        'userId',
        'isFollowing',
    ],
    data() {
        return {
            posts: [],
        }
    },
    components: {
        PostCommentStoreComponent,
        PostShowComponent
    },
    mounted() {
        this.getPosts();
    },
    methods: {
        getPosts() {
            if (this.isFollowing) {
                this.getFollowingPosts();
                return;
            }
            this.userId ? this.getPostsByUserId(this.userId) : this.getPostsByAuthUser();
        },
        getPostsByAuthUser() {
            axios.get('/api/posts')
            .then(res => {
                this.posts = res.data.data;
            })
        },
        getPostsByUserId(userId) {
            axios.get(`/api/users/${userId}/posts`)
            .then(res => {
                this.posts = res.data.data;
            })
        },
        getFollowingPosts() {
            axios.get(`/api/users/following_posts`)
            .then(res => {
                this.posts = res.data.data;
            })
        }
    }
}
</script>

<style scoped>

</style>
