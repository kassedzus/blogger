<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white py-8 dark:bg-gray-900">
            <div class="mx-5">
                <h2 class="text-4xl font-semibold mb-8 text-gray-900 dark:text-white">
                    Edit post
                </h2>
                @include('posts.post_form', ['post' => $post, 'categories' => $categories])
            </div>
        </div>
    </div>
</x-app-layout>
