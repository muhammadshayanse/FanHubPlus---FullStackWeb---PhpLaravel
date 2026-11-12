<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Rating;
use App\Http\Requests\StoreRatingRequest;
use App\Support\SiteNotifications;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class RatingController extends Controller
{
    public function store(StoreRatingRequest $request, Content $content): JsonResponse|RedirectResponse
    {
        abort_unless($content->isPublished() || $request->user()->isAdmin(), 404);

        $profileId = session('active_profile_id');
        if ($profileId) {
            $profileExists = $request->user()->profiles()->whereKey($profileId)->exists();
            if (! $profileExists) {
                // A removed or stale profile must not prevent account-level ratings.
                $request->session()->forget('active_profile_id');
                $profileId = null;
            }
        }

        Rating::updateOrCreate(
            ['user_id' => $request->user()->id, 'content_id' => $content->id],
            ['rating' => $request->rating, 'profile_id' => $profileId]
        );

        SiteNotifications::notifyAdmins(
            'New content rating',
            $request->user()->displayName().' rated '.$content->title.' '.$request->rating.'/5.',
            route('contents.show', $content),
            'rating',
            (int) $request->user()->id,
            array_merge(
                SiteNotifications::actorMeta($request->user(), $content->title),
                ['content_id' => $content->id, 'rating' => (int) $request->rating],
            ),
        );


        if (! $request->expectsJson()) {
            return back()->with('rating_saved', 'Your rating has been saved.');
        }

        return response()->json([
            'average' => $content->averageRating(),
            'count'   => $content->ratingsCount(),
            'user_rating' => $request->rating,
        ]);
    }
}
