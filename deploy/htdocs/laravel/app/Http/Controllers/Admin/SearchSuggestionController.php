<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Content;
use App\Models\Character;
use App\Models\Event;
use App\Models\Feedback;
use App\Models\Merchandise;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchSuggestionController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'scope' => 'required|in:users,contents,articles,events,merchandise,categories,characters,feedback',
            'q' => 'required|string|min:1|max:100',
        ]);

        $term = trim($data['q']);
        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';
        $items = match ($data['scope']) {
            'users' => User::withTrashed()->where(fn ($query) => $query->where('name', 'like', $like)->orWhere('email', 'like', $like))
                ->orderBy('name')->limit(7)->get()->map(fn ($item) => ['label' => $item->name.' — '.$item->email, 'value' => $item->name]),
            'contents' => Content::withTrashed()->whereNotIn('type', ['music', 'podcast'])->where('title', 'like', $like)
                ->orderBy('title')->limit(7)->pluck('title')->map(fn ($title) => ['label' => $title, 'value' => $title]),
            'articles' => Article::withTrashed()->where('title', 'like', $like)->orderBy('title')->limit(7)->pluck('title')->map(fn ($title) => ['label' => $title, 'value' => $title]),
            'events' => Event::withTrashed()->where('title', 'like', $like)->orderBy('title')->limit(7)->pluck('title')->map(fn ($title) => ['label' => $title, 'value' => $title]),
            'merchandise' => Merchandise::withTrashed()->where('title', 'like', $like)->orderBy('title')->limit(7)->pluck('title')->map(fn ($title) => ['label' => $title, 'value' => $title]),
            'categories' => Category::where('name', 'like', $like)->orderBy('name')->limit(7)->pluck('name')->map(fn ($name) => ['label' => $name, 'value' => $name]),
            'characters' => Character::where('name', 'like', $like)->orderBy('name')->limit(7)->pluck('name')->map(fn ($name) => ['label' => $name, 'value' => $name]),
            'feedback' => Feedback::where(fn ($query) => $query->where('subject', 'like', $like)->orWhere('message', 'like', $like))
                ->latest()->limit(7)->get(['subject', 'reference_code'])->map(fn ($item) => ['label' => ($item->subject ?: 'Feedback').' · '.$item->reference_code, 'value' => $item->subject ?: $term]),
        };

        return response()->json($items->values());
    }
}
