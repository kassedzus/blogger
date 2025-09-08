<form
    action="{{ isset($post) ? route('posts.update', $post) : route('posts.store') }}"
    method="POST"
>
    @csrf
    @if(isset($post))
        @method('PUT')
    @endif

    <div class="mb-4">
        <label for="title" class="block text-sm/6 font-medium text-gray-900 dark:text-white">
            Title
        </label>
        <div class="mt-2">
            <input
                id="title"
                type="text"
                name="title"
                value="{{ old('title', $post->title ?? '') }}"
                class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6 dark:bg-white/5 dark:text-white dark:outline-white/10 dark:placeholder:text-gray-500 dark:focus:outline-indigo-500"
            />
            @error('title')
            <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="mb-4">
        <label for="content" class="block text-sm/6 font-medium text-gray-900 dark:text-white">
            Content
        </label>
        <div class="mt-2">
            <textarea
                id="content"
                name="content"
                rows="4"
                class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6 dark:bg-white/5 dark:text-white dark:outline-white/10 dark:placeholder:text-gray-500 dark:focus:outline-indigo-500"
            >{{ old('content', $post->content ?? '') }}</textarea>
            @error('content')
            <span class="text-sm text-red-600">{{ $message }}</span>
            @enderror
        </div>
    </div>

    <div class="mb-4">
        <label for="categories" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
            Select categories
        </label>
        <select
            multiple
            id="categories"
            name="categories[]"
            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
                   focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5
                   dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400
                   dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
        >
            @foreach($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @if(collect(old('categories', isset($post) ? $post->categories->pluck('id') : []))->contains($category->id))
                        selected
                    @endif
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('categories')
        <span class="text-sm text-red-600">{{ $message }}</span>
        @enderror
    </div>

    <div class="flex justify-end">
        <button
            type="submit"
            class="rounded-md bg-indigo-600 px-3.5 py-2.5 text-sm font-semibold text-white shadow-sm
                   hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2
                   focus-visible:outline-offset-2 focus-visible:outline-indigo-600
                   dark:bg-indigo-500 dark:shadow-none dark:hover:bg-indigo-400
                   dark:focus-visible:outline-indigo-500"
        >
            {{ isset($post) ? 'Update' : 'Submit' }}
        </button>
    </div>
</form>
