<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white py-6 dark:bg-gray-900">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <article class="flex flex-col items-start justify-between">
                    <div class="group relative flex justify-between items-center w-full">
                        <h3 class="my-3 text-2xl font-semibold text-gray-900 group-hover:text-gray-600 dark:text-white dark:group-hover:text-gray-300">
                            <a href="{{ route('posts.show', $post) }}">
                                <span class="inset-0"></span>
                                {{ $post->title }}
                            </a>
                        </h3>
                        @canany(['update', 'delete'], $post)
                            <div class="flex items-center gap-2">
                                <button type="submit" title="Edit" class="rounded-md bg-white px-2.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-white/10 dark:text-white dark:shadow-none dark:ring-white/5 dark:hover:bg-white/20">
                                    <a href="{{ route('posts.edit', $post) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                                        </svg>
                                    </a>
                                </button>
                                <form action="{{ route('posts.destroy', $post) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Delete" onclick="return confirm('Are you sure you want to delete this post?')" class="rounded-md bg-white px-2.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm ring-2 ring-inset ring-red-300 hover:bg-gray-50 dark:bg-white/10 dark:text-white dark:shadow-none dark:ring-white/5 dark:hover:bg-white/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="red" class="size-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endcanany
                    </div>
                    <div class="flex items-center gap-x-4 text-xs">
                        <time datetime="2020-03-16" class="text-gray-500 dark:text-gray-400">{{ $post->created_at->toFormattedDateString() }}</time>
                        @foreach($post->categories as $category)
                            <span class="relative z-10 rounded-full bg-gray-50 px-3 py-1.5 font-medium text-gray-600 hover:bg-gray-100 dark:bg-gray-800/60 dark:text-gray-300 dark:hover:bg-gray-800">{{ $category->name }}</span>
                        @endforeach
                    </div>
                    <div>
                        <p class="mt-5 line-clamp-3 text-sm/6 text-gray-600 dark:text-gray-400">{{ $post->content }}</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between gap-x-4 w-full">
                        <div class="text-sm/6">
                            <p class="font-semibold text-gray-900 dark:text-white">
                                By {{ $post->author->name }}
                            </p>
                        </div>
                    </div>
                </article>
                <div class="mt-8">
                    <ul role="list" class="space-y-2">
                        @foreach($post->comments as $comment)
                            <li class="relative flex gap-x-4">
                                <div class="flex-auto rounded-md p-3 ring-1 ring-inset ring-gray-200 dark:ring-white/15">
                                    <div class="flex justify-between gap-x-4">
                                        <div class="py-0.5 text-xs/5 text-gray-500 dark:text-gray-400"><span class="font-medium text-gray-900 dark:text-white">{{ $comment->author->name }}</span> commented</div>
                                        <time datetime="2023-01-23T15:56" class="flex-none py-0.5 text-xs/5 text-gray-500 dark:text-gray-400">{{ $comment->created_at->diffForHumans() }}</time>
                                    </div>
                                    <div class="flex justify-between">
                                        <p class="text-sm/6 text-gray-500 dark:text-gray-400">{{ $comment->content }}</p>
                                        @can('delete', $comment)
                                            <form action="{{ route('posts.comments.destroy', [$post, $comment]) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Delete" onclick="return confirm('Are you sure you want to delete this comment?')" class="rounded-md bg-white px-1.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-2 ring-inset ring-red-300 hover:bg-gray-50 dark:bg-white/10 dark:text-white dark:shadow-none dark:ring-white/5 dark:hover:bg-white/20">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="red" class="size-3">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <!-- New comment form -->
                    <div class="mt-6 flex gap-x-3">
                        <form method="POST" action="{{ route('posts.comments.store', $post) }}" class="relative flex-auto">
                            @csrf
                            <div class="overflow-hidden rounded-lg pb-12 outline outline-1 -outline-offset-1 outline-gray-300 focus-within:outline focus-within:outline-2 focus-within:-outline-offset-2 focus-within:outline-indigo-600 dark:bg-white/5 dark:outline-white/10 dark:focus-within:outline-indigo-500">
                                <label for="content" class="sr-only">Add your comment</label>
                                <textarea id="content" name="content" rows="2" placeholder="Add your comment..." class="block w-full resize-none bg-transparent px-3 py-1.5 text-base text-gray-900 placeholder:text-gray-400 focus:outline focus:outline-0 sm:text-sm/6 dark:text-white dark:placeholder:text-gray-500"></textarea>
                                @error('content')
                                    <x-input-error :messages="$errors->get('content')" class="mt-2" />
                                @enderror
                            </div>

                            <div class="absolute inset-x-0 bottom-0 flex justify-end py-2 pl-3 pr-2">
                                <button type="submit" class="rounded-md bg-white px-2.5 py-1.5 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 dark:bg-white/10 dark:text-white dark:shadow-none dark:ring-white/5 dark:hover:bg-white/20">Comment</button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

