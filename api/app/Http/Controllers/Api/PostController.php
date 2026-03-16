<?php
namespace App\Http\Controllers\Api;
use App\Models\Post;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of all posts.
     */
    public function index()
    {
        return Post::with('user')->latest()->paginate(10);
    }

    /**
     * Display the specified post.
     */
    public function show(string $id)
    {
        $post = Post::with('user')->findOrFail($id);
        return $post;
    }

    /**
     * Display a listing of the authenticated user's posts.
     */
    public function indexUser()
    {
        $user = Auth::user();
        return Post::with('user')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);
    }

    /**
     * Display the specified post belonging to the authenticated user.
     */
    public function showUser(string $id)
    {
        $user = Auth::user();
        $post = Post::with('user')
            ->where('user_id', $user->id)
            ->findOrFail($id);
        return $post;
    }

    /**
     * Store a newly created post.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $post = Post::create([
            'description' => $request->description,
            'image' => $request->image,
            'user_id' => $user->id,
        ]);
        $post->load('user');
        return $post;
    }

    /**
     * Update the specified post.
     */
    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        $post = Post::where('user_id', $user->id)->findOrFail($id);
        $post->update([
            'description' => $request->description,
            'image' => $request->image,
        ]);
        $post->load('user');
        return $post;
    }

    /**
     * Remove the specified post.
     */
    public function destroy(string $id)
    {
        $user = Auth::user();
        $post = Post::where('user_id', $user->id)->findOrFail($id);
        $post->delete();
        return response()->json(['message' => 'Post deleted']);
    }
}
