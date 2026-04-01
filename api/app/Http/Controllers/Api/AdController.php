<?php
namespace App\Http\Controllers\Api;

use App\Models\Ad;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdController extends Controller
{
    /**
     * Display a listing of ads sorted by distance.
     */
    public function index(Request $request)
    {
        $lat = $request->query('lat');
        $lng = $request->query('lng');

        $ads = Ad::with('user')
            ->selectRaw('*, DISTANCE(lat, lng, ?, ?) as distance', [$lat, $lng])
            ->orderBy('distance')
            ->paginate(20);

        return $ads;
    }

    /**
     * Display a listing of the authenticated user's ads.
     */
    public function indexUser()
    {
        $user = Auth::user();
        return Ad::with('user')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(20);
    }

    /**
     * Display the specified ad.
     */
    public function show(string $id)
    {
        return Ad::with('user')->findOrFail($id);
    }

    /**
     * Store a newly created ad.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $ad = Ad::create([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $request->image,
            'city' => $request->city,
            'lat' => $request->lat,
            'lng' => $request->lng,
            'user_id' => $user->id,
        ]);
        $ad->load('user');
        return $ad;
    }

    /**
     * Update the specified ad.
     */
    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        $ad = Ad::where('user_id', $user->id)->findOrFail($id);
        $ad->update([
            'title' => $request->title,
            'description' => $request->description,
            'image' => $request->image,
            'city' => $request->city,
            'lat' => $request->lat,
            'lng' => $request->lng,
        ]);
        $ad->load('user');
        return $ad;
    }

    /**
     * Remove the specified ad.
     */
    public function destroy(string $id)
    {
        $user = Auth::user();
        $ad = Ad::where('user_id', $user->id)->findOrFail($id);
        $ad->delete();
        return response()->json(['message' => 'Ad deleted']);
    }
}