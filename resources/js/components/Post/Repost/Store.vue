<template>
    <div class="mt-4">
        <div class="mb-3">
            <input v-model="title"
                   class="w-96 rounded-3xl border border-slate-300 p-2"
                   type="text"
                   placeholder="title"
            >
            <div v-if="errors.title">
                <p v-for="error in errors.title" class="text-sm mt-2 text-red-500">{{ error }}</p>
            </div>
        </div>
        <div class="mb-3">
            <textarea v-model="content"
                      class="w-96 rounded-3xl border border-slate-300 p-2"
                      placeholder="content"
            ></textarea>
            <div v-if="errors.content">
                <p v-for="error in errors.content" class="text-sm mt-2 text-red-500">{{ error }}</p>
            </div>
        </div>
        <div>
            <a @click.prevent="repost"
               href="#"
               :class="[
                   'block p-2 w-32 border border-green-600 box-border ml-auto rounded-3xl',
                   'text-center text-white bg-green-600 hover:bg-white hover:text-green-600'
               ]"
            >Publish</a>
        </div>
    </div>
</template>

<script>
export default {
    name: 'PostRepostStoreComponent',
    props: [
        'post'
    ],
    data() {
        return {
            title: '',
            content: '',
            errors: [],
        }
    },
    methods: {
        repost() {
            this.errors = [];
            axios.post(`/api/posts/${this.post.id}/repost`, {
                title: this.title,
                content: this.content,
            })
            .then(res => {
                if (res.data.success) {
                    let post = this.post;
                    post.reposted_by_posts_count++;
                    this.$emit('change-post', post);
                }
                this.$emit('change-is-repost', false);
                this.title = '';
                this.content = '';
            })
            .catch(e => {
                this.errors = e.response.data.errors;
            })
        }
    }
}
</script>

<style scoped>

</style>
