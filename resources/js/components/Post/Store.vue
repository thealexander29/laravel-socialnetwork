<template>
    <div class="mb-4">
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
        <div class="flex mb-3 items-center">
            <div>
                <input @change="storeImage"
                       ref="file"
                       type="file"
                       class="hidden"
                >
                <a href="#"
                   class="block p-2 w-16 text-center text-sm rounded-3xl bg-sky-500 text-white"
                   @click.prevent="selectFile()"
                >Image</a>
            </div>
            <div v-if="image">
                <a @click.prevent="image = null" class="ml-3" href="#">Cancel</a>
            </div>
        </div>
        <div v-if="image" class="ml-3 mb-2">
            <img :src="image.url" alt="preview">
        </div>
        <div>
            <a @click.prevent="store"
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
    name: 'PostStoreComponent',
    data() {
        return {
            title: '',
            content: '',
            image: null,
            errors: [],
        }
    },
    methods: {
        store() {
            this.errors = [];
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
            .catch(e => {
                this.errors = e.response.data.errors;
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
