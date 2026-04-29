<template>
    <UserStatComponent></UserStatComponent>
    <PostStoreComponent></PostStoreComponent>
    <PostIndexComponent></PostIndexComponent>
</template>

<script>
import PostIndexComponent from "../../components/Post/Index.vue";
import PostStoreComponent from "../../components/Post/Store.vue";
import UserStatComponent from "../../components/User/Stat.vue";

export default {
    name: 'UserPersonal',
    components: {
        PostIndexComponent,
        PostStoreComponent,
        UserStatComponent
    }
}
</script>

<style scoped>

</style>
