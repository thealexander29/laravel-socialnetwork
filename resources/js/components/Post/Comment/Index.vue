<template>
    <div class="mt-4">
        <template v-if="isShowComments === false">
            <p class="cursor-pointer" @click="getComments">Show {{ post.comments_count }} comments</p>
        </template>
        <template v-else>
            <p class="cursor-pointer" @click="$emit('hide-comments')">Close</p>
        </template>
        <div v-if="comments && isShowComments">
            <div v-for="comment in comments" class="mt-4 pt-4 border-t border-gray-300">
                <div class="flex mb-2">
                    <p class="text-sm mr-2">{{ comment.user.name }}</p>
                    <p @click="$emit('set-parent-comment', comment)"
                       class="text-sm text-sky-500 cursor-pointer"
                    >Answer</p>
                </div>
                <p>
            <span v-if="comment.answered_for_user"
                  class="text-sky-400"
            >{{ comment.answered_for_user }},</span> {{ comment.body }}
                </p>
                <p class="text-right text-slate-500 text-sm">{{ comment.date }}</p>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'PostCommentIndexComponent',
    props: [
        'comments',
        'post',
        'isShowComments'
    ],
    methods: {
        getComments() {
            axios.get(`/api/posts/${this.post.id}/comment`)
            .then(res => {
                let comments = res.data.data;
                this.$emit('change-comments', comments);
                this.$emit('show-comments');
            })
        }
    }
}
</script>

<style scoped>

</style>
