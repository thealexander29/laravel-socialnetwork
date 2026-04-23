<template>
    <div class="mb-8 pb-8 border-b border-gray-400">
        <h1 class="text-xl">{{ post.title }}</h1>
        <img v-if="post.image_url" class="my-3 mx-auto" :src="post.image_url" :alt="post.title"/>
        <p>{{ post.content }}</p>
        <p class="text-right text-slate-500 text-sm mt-2">{{ post.date }}</p>
    </div>
</template>

<script>
export default {
    name: "Post",
    props: [
        'post'
    ]
}
</script>

<style scoped>

</style>
