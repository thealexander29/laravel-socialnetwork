<template>
    <PostIndexComponent :isFollowing="true"></PostIndexComponent>
</template>

<script>
import PostIndexComponent from "../../components/Post/Index.vue";

export default {
    name: 'UserFeed',
    components: {
        PostIndexComponent
    }
}
</script>

<style scoped>

</style>
