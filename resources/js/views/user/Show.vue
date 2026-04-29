<template>
    <UserStatComponent :userId="this.userId"></UserStatComponent>
    <PostIndexComponent :userId="this.userId"></PostIndexComponent>
</template>

<script>
import PostIndexComponent from "../../components/Post/Index.vue";
import UserStatComponent from "../../components/User/Stat.vue";

export default {
    name: 'UserShow',
    components: {
        PostIndexComponent,
        UserStatComponent
    },
    data() {
        return {
            userId: this.$route.params.id,
        }
    }
}
</script>

<style scoped>

</style>
