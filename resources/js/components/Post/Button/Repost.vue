<template>
    <div class="flex">
        <svg @click.prevent="toggleRepost"
             xmlns="http://www.w3.org/2000/svg"
             viewBox="0 0 24 24"
             stroke-width="1.5"
             stroke="currentColor"
             :class="['mx-2 stroke-sky-500 cursor-pointer hover:fill-sky-500 w-6 h-6 fill-white']"
        >
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314m0 0a2.25 2.25 0 103.935 2.186 2.25 2.25 0 00-3.935-2.186zm0-12.814a2.25 2.25 0 103.933-2.185 2.25 2.25 0 00-3.933 2.185z"
            />
        </svg>
        <p>{{ post.reposted_by_posts_count }}</p>
    </div>
</template>

<script>
export default {
    name: 'PostButtonRepostComponent',
    props: [
        'post',
        'isRepost'
    ],
    methods: {
        toggleRepost() {
            if (this.isPersonal()) {
                return;
            }
            this.$emit('change-is-repost', !this.isRepost);
        },
        isPersonal() {
            return this.$route.name === 'user.personal';
        }
    }
}
</script>

<style scoped>

</style>
