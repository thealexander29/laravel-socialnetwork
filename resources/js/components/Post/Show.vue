<template>
    <div class="mb-8 pb-8 border-b border-gray-400">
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
        <PostRepostShowComponent :post="post.reposted_post"></PostRepostShowComponent>
        <div class="flex justify-between mt-2 items-center">
            <div class="flex">
                <PostButtonLikeComponent :post="post"
                                         @change-post="(newPost) => $emit('change-post', newPost)"
                ></PostButtonLikeComponent>
                <PostButtonRepostComponent :post="post"
                                           :isRepost="isRepost"
                                           @change-is-repost="(newIsRepost) => isRepost = newIsRepost"
                ></PostButtonRepostComponent>
            </div>
            <p class="text-right text-slate-500 text-sm">{{ post.date }}</p>
        </div>
        <template v-if="isRepost">
            <PostRepostStoreComponent :post="post"
                                      @change-post="(newPost) => $emit('change-post', newPost)"
                                      @change-is-repost="(newIsRepost) => isRepost = newIsRepost"
            ></PostRepostStoreComponent>
        </template>
        <template v-if="post.comments_count > 0">
            <PostCommentIndexComponent :comments="comments"
                                       :isShowComments="isShowComments"
                                       :post="post"
                                       @change-comments="(newComments) => this.comments = newComments"
                                       @set-parent-comment="(newParent) => setParentComment(newParent)"
                                       @show-comments="this.isShowComments = true"
                                       @hide-comments="this.isShowComments = false"
            ></PostCommentIndexComponent>
        </template>
        <PostCommentStoreComponent :comments="comments"
                                   :parentComment="parentComment"
                                   :post="post"
                                   @change-comments="(newComments) => this.comments = newComments"
                                   @change-post="(newPost) => $emit('change-post', newPost)"
                                   @reset-parent-comment="setParentComment(null)"
                                   @show-comments="this.isShowComments = true"
        ></PostCommentStoreComponent>
    </div>
</template>

<script>
import PostButtonLikeComponent from "./Button/Like.vue";
import PostButtonRepostComponent from "./Button/Repost.vue";
import PostCommentIndexComponent from "./Comment/Index.vue";
import PostCommentStoreComponent from "./Comment/Store.vue";
import PostRepostShowComponent from "./Repost/Show.vue";
import PostRepostStoreComponent from "./Repost/Store.vue";

export default {
    name: 'PostShowComponent',
    components: {
        PostButtonLikeComponent,
        PostButtonRepostComponent,
        PostCommentIndexComponent,
        PostCommentStoreComponent,
        PostRepostShowComponent,
        PostRepostStoreComponent
    },
    props: [
        'post'
    ],
    data() {
        return {
            isRepost: false,
            repostedId: null,
            comments: [],
            isShowComments: false,
            parentComment: null,
        }
    },
    methods: {
        setParentComment(comment) {
            this.parentComment = comment;
        }
    }
}
</script>

<style scoped>

</style>
