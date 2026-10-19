<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Notifications\SiteNotification;
use App\Support\SiteNotifications;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function contact(Request $request): View
    {
        $this->clearOrphanedContactNotifications();

        return $this->listing($request, 'contact');
    }

    public function clearAll(Request $request): RedirectResponse
    {
        $filters = $request->validate([
            'topic' => 'nullable|in:general_question,account_access,technical_issue,privacy,partnership,other',
            'status' => 'nullable|in:new,reviewed,resolved,dismissed',
        ]);

        $requests = Feedback::where('channel', 'contact')
            ->when($filters['topic'] ?? null, fn ($query, $topic) => $query->where('topic', $topic))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->get(['id', 'reference_code']);

        $deleted = $requests->count();
        if ($deleted) {
            Feedback::whereKey($requests->pluck('id'))->delete();
        }
        $this->clearOrphanedContactNotifications($requests->pluck('reference_code'));

        return redirect()->route('admin.contact.index')
            ->with('success', $deleted ? "{$deleted} contact request(s) deleted." : 'No matching contact requests to clear.');
    }

    private function listing(Request $request, string $channel): View
    {
        $feedback = Feedback::with('user')
            ->where('channel', $channel)
            ->when($request->topic, fn ($q, $v) => $q->where('topic', $v))
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.feedback.index', compact('feedback', 'channel'));
    }

    public function show(Request $request, Feedback $feedback): View
    {
        abort_unless($feedback->channel === 'contact', 404);
        $channel = 'contact';

        return view('admin.feedback.show', compact('feedback', 'channel'));
    }

    public function update(Request $request, Feedback $feedback): \Illuminate\Http\JsonResponse|RedirectResponse
    {
        abort_unless($feedback->channel === 'contact', 404);
        $data = $request->validate([
            'status'      => 'required|in:new,reviewed,resolved,dismissed',
            'admin_notes' => 'nullable|string|max:2000',
            'admin_reaction' => 'nullable|in:like,heart,thanks,laugh,wow,celebrate,fire,clap,sad,thinking,love,party,handshake,wave,raised_hands,ok_hand,fingers_crossed,heart_hands',
        ]);
        $previous = $feedback->only(['status', 'admin_notes', 'admin_reaction']);
        $feedback->update($data);

        $changes = collect($previous)->filter(fn ($value, $field) => $value !== $feedback->{$field});
        if ($changes->isNotEmpty()) {
            $updates = [];
            if ($changes->has('status')) {
                $updates[] = 'Your message is now marked as '.str_replace('_', ' ', $feedback->status).'.';
            }
            if ($changes->has('admin_notes') && filled($feedback->admin_notes)) {
                $updates[] = 'Team reply: “'.\Illuminate\Support\Str::limit($feedback->admin_notes, 350).'”';
            }
            if ($changes->has('admin_reaction') && filled($feedback->admin_reaction)) {
                $updates[] = 'FanHub reacted '.match ($feedback->admin_reaction) { 'like' => '👍', 'heart' => '❤️', 'thanks' => '🙏', 'laugh' => '😂', 'wow' => '😮', 'celebrate' => '🎉', 'fire' => '🔥', 'clap' => '👏', 'sad' => '😢', 'thinking' => '🤔', 'love' => '😍', 'party' => '🥳', 'handshake' => '🤝', 'wave' => '👋', 'raised_hands' => '🙌', 'ok_hand' => '👌', 'fingers_crossed' => '🤞', 'heart_hands' => '🫶', default => '✨' }.'.';
            }

            $message = 'Feedback ref '.$feedback->reference_code.'. '.implode(' ', $updates);
            $url = $feedback->user
                ? route('feedback.mine', ['feedback' => $feedback->id])
                : route('feedback.status');
            $notification = new SiteNotification(
                'Update on your message: '.$feedback->subject,
                $message,
                $url,
                'feedback',
                true,
                (bool) $feedback->user,
                SiteNotifications::actorMeta($request->user(), $feedback->subject),
            );

            if ($feedback->user) {
                $feedback->user->notify($notification);
            } elseif (filled($feedback->email)) {
                $feedback->notify($notification);
            }
        }

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Feedback updated.');
    }

    public function destroy(Feedback $feedback): RedirectResponse
    {
        abort_unless($feedback->channel === 'contact', 404);
        $reference = $feedback->reference_code;
        $feedback->delete();
        $this->clearOrphanedContactNotifications(collect([$reference]));

        return redirect()->route('admin.contact.index')->with('success', 'Contact request deleted.');
    }

    private function clearOrphanedContactNotifications(?Collection $deletedReferences = null): void
    {
        $deletedReferences = ($deletedReferences ?? collect())->filter()->flip();
        $activeReferences = Feedback::query()
            ->where('channel', 'contact')
            ->pluck('reference_code')
            ->filter()
            ->flip();

        $orphanedIds = DB::table('notifications')
            ->where('data->kind', 'feedback')
            ->get(['id', 'data'])
            ->filter(function ($notification) use ($deletedReferences, $activeReferences): bool {
                $data = is_array($notification->data)
                    ? $notification->data
                    : json_decode((string) $notification->data, true);
                $reference = data_get($data, 'meta.reference');

                return filled($reference)
                    && ($deletedReferences->has($reference) || ! $activeReferences->has($reference));
            })
            ->pluck('id');

        if ($orphanedIds->isNotEmpty()) {
            DB::table('notifications')->whereIn('id', $orphanedIds)->delete();
        }
    }
}
