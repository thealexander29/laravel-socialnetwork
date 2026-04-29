<template>
    <div v-if="post" class="bg-gray-100 p-4 my-4 border border-gray-200">
        <h1 class="text-xl">{{ post.title }}</h1>
        <router-link class="text-sm text-gray-800"
                     :to="{name: 'user.show', params: {id: post.user.id}}"
        >{{ post.user.name }}</router-link>
        <img v-if="post.image_url"
             class="my-3 mx-auto"
             :src="post.image_url"
             :alt="post.title"
        />
        <p>{{ post.content }}</p>
    </div>
</template>

<script>
export default {
    name: 'PostRepostShowComponent',
    props: [
        'post'
    ]
}
</script>

<style scoped>

</style>
