<template>
    <div class="mt-4">
        <div class="mb-3">
            <div class="flex items-center" v-if="parentComment">
                <p class="mr-2">Answered for {{ parentComment.user.name }}</p>
                <p @click="$emit('reset-parent-comment')"
                   class="cursor-pointer text-sm text-sky-400"
                >Cancel</p>
            </div>
            <input v-model="body"
                   class="w-96 mb-3 rounded-3xl border border-slate-300 p-2"
                   type="text"
                   placeholder="title"
            >
            <div v-if="errors.body">
                <p v-for="error in errors.body" class="text-sm text-red-500">{{ error }}</p>
            </div>
        </div>
        <div>
            <a @click.prevent="storeComment"
               href="#"
               :class="[
                   'block p-2 w-32 border border-green-600 box-border ml-auto rounded-3xl',
                   'text-center text-white bg-green-600 hover:bg-white hover:text-green-600'
               ]"
            >Comment</a>
        </div>
    </div>
</template>

<script>
export default {
    name: 'PostCommentStoreComponent',
    props: [
        'post',
        'parentComment',
        'comments'
    ],
    data() {
        return {
            body: '',
            errors: [],
        }
    },
    methods: {
        storeComment() {
            this.errors = [];
            axios.post(`/api/posts/${this.post.id}/comment`, {
                body: this.body,
                parent_id: this.parentComment?.id
            })
            .then(res => {
                this.body = '';
                this.$emit('reset-parent-comment');
                let comments = this.comments;
                comments.unshift(res.data.data);
                this.$emit('change-comments', this.comments);
                let post = this.post;
                post.comments_count++;
                this.$emit('change-post', post);
                this.$emit('show-comments');
            })
            .catch( e => {
                this.errors = e.response.data.errors;
            })
        }
    }
}
</script>

<style scoped>

</style>
