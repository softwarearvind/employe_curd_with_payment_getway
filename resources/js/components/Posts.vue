<template>
    <div class="max-w-lg mx-auto p-6 bg-white shadow rounded mt-10">

        <h1 class="text-2xl font-bold mb-6">
            Create Post
        </h1>

        <form @submit.prevent="savePost">

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Title
                </label>

                <input
                    type="text"
                    v-model="form.title"
                    class="w-full border border-gray-300 rounded px-3 py-2"
                    placeholder="Enter title"
                />
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">
                    Content
                </label>

                <textarea
                    v-model="form.conent"
                    rows="5"
                    class="w-full border border-gray-300 rounded px-3 py-2"
                    placeholder="Enter content"
                ></textarea>
            </div>

            <button
                type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded"
            >
                Save Post
            </button>

        </form>

 <div
            v-for="post in posts.data"
            :key="post.id"
            class="mb-4 bg-white p-4 shadow rounded"
        >
            <h3 class="text-xl font-semibold">
                {{ post.title }}
            </h3>

            <p class="text-gray-700">
                {{ post.content }}
            </p>

            <div class="mt-3 flex gap-2">

                <button
                    class="bg-blue-500 text-white px-4 py-2 rounded"
                >
                    Edit
                </button>

                <button
                    class="bg-red-500 text-white px-4 py-2 rounded"
                >
                    Delete
                </button>

            </div>
        </div>

        <!-- Pagination -->
        <div class="flex gap-2 mt-6">

            <button
                v-if="posts.prev_page_url"
                @click="fetchPosts(posts.prev_page_url)"
                class="bg-gray-500 text-white px-4 py-2 rounded"
            >
                Previous
            </button>

            <button
                v-if="posts.next_page_url"
                @click="fetchPosts(posts.next_page_url)"
                class="bg-gray-500 text-white px-4 py-2 rounded"
            >
                Next
            </button>

        </div>

    </div>
</template>

<script>
import axios from 'axios';

export default {
    name: 'App',

    data() {
        return {
            posts: [],

            form: {
                title: '',
                conent: ''
            }
        }
    },

    methods: {
        async fetchPosts(url = "/api/posts") {

            const { data } = await axios.get(url);

            this.posts = data;
        },

       async savePost() {

    await axios.post('/api/posts', this.form);

    this.form = {
        title: '',
        conent: ''
    };

    this.fetchPosts();
}
    },

    mounted() {
        this.fetchPosts();
    }
}
</script>