<template>
    <div class="w-96 mx-auto">
        <div class="mb-4">
            <div>
                <input v-model="title" class="w-96 mb-3 rounded-3xl border border-slate-300 p-2" type="text" placeholder="title">
            </div>
            <div>
                <textarea v-model="content" class="w-96 mb-3 rounded-3xl border border-slate-300 p-2" placeholder="content"></textarea>
            </div>
            <div class="flex mb-3 items-center">
                <div>
                    <input @change="storeImage" ref="file" type="file" class="hidden">
                    <a href="#" class="block p-2 w-16 text-center text-sm rounded-3xl bg-sky-500 text-white"
                       @click.prevent="selectFile()">Image</a>
                </div>
                <div v-if="image">
                    <a @click.prevent="image = null" class="ml-3" href="#">Cancel</a>
                </div>
            </div>
            <div v-if="image" class="ml-3">
                <img :src="image.url" alt="preview">
            </div>
            <div>
                <a @click.prevent="store" href="#" class="block p-2 w-32 text-center rounded-3xl bg-green-600 text-white hover:bg-white hover:border hover:border-green-600 hover:text-green-600 box-border ml-auto">Publish</a>
            </div>
        </div>
        <div v-if="posts">
            <h1 class="mb-8 pb-8 border-b border-gray-400">Posts</h1>
            <div v-for="post in posts" class="mb-8 pb-8 border-b border-gray-400">
                <h1 class="text-xl">{{ post.title }}</h1>
                <img v-if="post.image_url" class="my-3 mx-auto" :src="post.image_url" :alt="post.title"/>
                <p>{{ post.content }}</p>
                <p class="text-right text-slate-500 text-sm mt-2">{{ post.date }}</p>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: "Personal",
    data() {
        return {
            title: '',
            content: '',
            image: null,
            posts: [],
        }
    },
    mounted() {
        this.getPosts();
    },
    methods: {
        getPosts() {
            axios.get('/api/posts')
            .then(res => {
                this.posts = res.data.data;
            })
        },
        store() {
            const imageId = this.image ? this.image.id : null;
            axios.post('/api/posts', {
                title: this.title,
                content: this.content,
                image_id: imageId
            })
            .then(res => {
                console.log(res);
                this.title = '';
                this.content = '';
                this.image = null;
                this.posts.unshift(res.data.data);
            })
        },
        selectFile() {
            this.fileInput = this.$refs.file;
            this.fileInput.click();
        },
        storeImage(e) {
            const file = e.target.files[0];
            const formData = new FormData();
            formData.append('image', file);
            axios.post('/api/post_images', formData)
            .then(res => {
                this.image = res.data.data;
            })
        }
    }
}
</script>

<style scoped>

</style>
