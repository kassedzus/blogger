<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $posts = Post::query()
            ->with('author', 'categories')
            ->withCount('comments')
            ->when($request->filled('search'), function (Builder $query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('title', 'LIKE', '%' . $request->search . '%')
                        ->orWhere('content', 'LIKE', '%' . $request->search . '%');
                });
            })
            ->when($request->filled('author_id'), function (Builder $query) use ($request) {
                $query->where('author_id', $request->author_id);
            })
            ->latest()
            ->paginate(10);

        return view('home', [
            'posts' => $posts,
            'search' => $request->search,
            'author' => User::query()->find($request->input('author_id'))?->name
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('posts.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $post = Post::query()->create([
            'title' => $request->validated('title'),
            'content' => $request->validated('content'),
            'author_id' => $request->user()->id
        ]);

        if ($request->filled('categories')) {
            $post->categories()->attach($request->array('categories'));
        }

        return redirect()->route('posts.show', compact('post'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        $post->load('comments.author', 'categories');

        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        Gate::authorize('update', $post);

        $categories = Category::all();

        return view('posts.edit', compact('post', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, Post $post)
    {
        $post->update([
            'title'   => $request->validated('title'),
            'content' => $request->validated('content'),
        ]);

        $post->categories()->sync($request->validated('categories'));

        return redirect()->route('posts.show', $post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);

        $post->comments()->delete();
        $post->categories()->detach();
        $post->delete();

        return redirect()->route('home', ['author_id' => $post->author_id]);
    }
}
