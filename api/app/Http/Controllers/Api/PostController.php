<?php
namespace App\Http\Controllers\Api;
use App\Models\Post;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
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
        $imagePath = $request->image;

        if ($request->filled('image') && str_starts_with($request->image, 'data:image')) {
            $imageParts = explode(";base64,", $request->image);
            $imageBase64 = base64_decode($imageParts[1]);
            $fileName = Str::uuid() . '.png';
            Storage::disk('public')->put('posts/' . $fileName, $imageBase64);
            $imagePath = asset('storage/posts/' . $fileName);
        }

        $post = Post::create([
            'description' => $request->description,
            'image' => $imagePath,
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
        $imagePath = $request->image;

        if ($request->filled('image') && str_starts_with($request->image, 'data:image')) {
            $imageParts = explode(";base64,", $request->image);
            $imageBase64 = base64_decode($imageParts[1]);
            $fileName = Str::uuid() . '.png';
            Storage::disk('public')->put('posts/' . $fileName, $imageBase64);
            $imagePath = asset('storage/posts/' . $fileName);
        }

        $post->update([
            'description' => $request->description,
            'image' => $imagePath,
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
