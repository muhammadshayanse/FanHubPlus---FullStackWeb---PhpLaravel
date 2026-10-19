<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\LogsAdminActivity;
use App\Models\User;
use App\Models\Feedback;
use App\Support\AvatarStorage;
use App\Support\DeleteUserAccountData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;
use Illuminate\View\View;

class UserController extends Controller
{
    use LogsAdminActivity;
    public function index(Request $request): View
    {
        $users = User::withTrashed()
            ->when($request->search, fn($q, $s) => $q->where(fn ($search) => $search
                ->where('name', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%")))
            ->when($request->filter === 'admin', fn($q) => $q->where(fn ($admin) => $admin
                ->where('is_admin', true)))
            ->when($request->filter === 'banned',  fn($q) => $q->whereNotNull('banned_at'))
            ->when($request->filter === 'deleted', fn($q) => $q->onlyTrashed())
            ->orderByRaw('CASE WHEN id = ? THEN 0 ELSE 1 END', [config('fanhub.super_admin_id', 1)])
            ->latest()->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(int $id): View
    {
        $user = User::withTrashed()->findOrFail($id);
        $ratings = $user->ratings()->with('content:id,title')->latest()->get();
        $comments = $user->contentComments()->with('content:id,title')->latest()->limit(20)->get();
        $feedbackMessages = Feedback::where('user_id', $user->id)->where('channel', 'contact')->latest()->limit(20)->get();
        $firstSiteRecord = collect(['users', 'contents', 'categories', 'articles', 'feedback'])
            ->map(fn (string $table) => DB::table($table)->min('created_at'))
            ->filter()
            ->min();
        $firstSiteRecordAt = $firstSiteRecord ? Carbon::parse($firstSiteRecord) : null;

        return view('admin.users.show', compact('user', 'ratings', 'comments', 'feedbackMessages', 'firstSiteRecordAt'));
    }

    public function promote(User $user): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Only the Super Admin can appoint administrators.');
        abort_if($user->isSuperAdmin(), 403, 'The owner account cannot be changed here.');

        $user->is_admin = true;
        $user->role = 'admin';
        $user->save();
        $this->auditLog('user.promote', 'User', $user->id, "Promoted {$user->name} to admin");
        return back()->with('success', "{$user->name} promoted to admin.");
    }

    public function demote(User $user): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Only the Super Admin can change administrator access.');
        abort_if($user->isSuperAdmin(), 403, 'The owner account cannot be demoted.');
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot demote yourself.');
        }
        $user->is_admin = false;
        $user->role = 'user';
        $user->save();
        $this->auditLog('user.demote', 'User', $user->id, "Demoted {$user->name}");
        return back()->with('success', "{$user->name} demoted.");
    }

    public function promoteOrganizer(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Administrators already have event-management access.');
        }

        $user->role = 'organizer';
        $user->save();
        $this->auditLog('user.promote_organizer', 'User', $user->id, "Promoted {$user->name} to organizer");

        return back()->with('success', "{$user->name} can now manage their own events.");
    }

    public function demoteOrganizer(User $user): RedirectResponse
    {
        if ($user->role !== 'organizer') {
            return back()->with('error', 'This user is not an organizer.');
        }

        $user->role = 'user';
        $user->save();
        $this->auditLog('user.demote_organizer', 'User', $user->id, "Removed organizer access from {$user->name}");

        return back()->with('success', "{$user->name} no longer has event-management access.");
    }

    public function ban(User $user): RedirectResponse
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot ban yourself.');
        }
        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot ban another admin.');
        }
        $user->banned_at = now();
        $user->save();
        $this->auditLog('user.ban', 'User', $user->id, "Banned {$user->name}");
        return back()->with('success', "{$user->name} has been suspended.");
    }

    public function unban(User $user): RedirectResponse
    {
        abort_if($user->isSuperAdmin(), 403, 'The owner account cannot be suspended.');
        $user->banned_at = null;
        $user->save();
        $this->auditLog('user.unban', 'User', $user->id, "Unbanned {$user->name}");
        return back()->with('success', "{$user->name} suspension lifted.");
    }

    public function destroy(int $id): RedirectResponse
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403, 'Only the Super Admin can permanently delete user accounts.');
        $user = User::withTrashed()->findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete yourself.');
        }
        if ($user->isSuperAdmin()) {
            return back()->with('error', 'The owner account cannot be deleted.');
        }
        $userName = $user->name;
        $userId = $user->id;
        $ownedFiles = $this->ownedUploadFiles($user);

        app(DeleteUserAccountData::class)->delete($user);

        foreach ($ownedFiles as $file) {
            try {
                Storage::disk($file['disk'])->delete($file['path']);
            } catch (Throwable $exception) {
                report($exception);
            }
        }
        try {
            AvatarStorage::delete($user->avatar);
        } catch (Throwable $exception) {
            report($exception);
        }

        $this->auditLog('user.force_delete', 'User', $userId, "Permanently deleted {$userName}");

        return back()->with('success', "{$userName}'s account was permanently deleted. Public comments, contact requests, and notifications remain with the account identity anonymized as Unavailable.");
    }

    private function ownedUploadFiles(User $user): array
    {
        $files = [];

        foreach ([
            'contents' => ['thumbnail', 'video_path', 'audio_path'],
            'articles' => ['cover_image'],
            'events' => ['cover_image'],
            'merchandise' => ['image'],
        ] as $table => $columns) {
            DB::table($table)->where('user_id', $user->id)->get($columns)->each(function ($row) use (&$files, $columns): void {
                foreach ($columns as $column) {
                    $files[] = ['disk' => 'public', 'path' => $row->{$column} ?? null];
                }
            });
        }

        $merchandiseIds = DB::table('merchandise')->where('user_id', $user->id)->pluck('id');
        if ($merchandiseIds->isNotEmpty()) {
            DB::table('merchandise_images')->whereIn('merchandise_id', $merchandiseIds)
                ->pluck('image_path')->each(fn ($path) => $files[] = ['disk' => 'public', 'path' => $path]);
        }

        DB::table('characters')
            ->join('contents', 'contents.id', '=', 'characters.content_id')
            ->where('contents.user_id', $user->id)
            ->pluck('characters.image')
            ->each(fn ($path) => $files[] = ['disk' => 'public', 'path' => $path]);

        DB::table('resources')->where('user_id', $user->id)->get(['file_path', 'thumbnail_path'])->each(function ($resource) use (&$files): void {
            $files[] = ['disk' => 'local', 'path' => $resource->file_path];
            $files[] = ['disk' => 'public', 'path' => $resource->thumbnail_path];
        });

        return collect($files)
            ->filter(fn (array $file) => filled($file['path']) && ! filter_var($file['path'], FILTER_VALIDATE_URL))
            ->unique(fn (array $file) => $file['disk'] . ':' . $file['path'])
            ->values()
            ->all();
    }

    public function restore(int $id): RedirectResponse
    {
        $user = User::withTrashed()->findOrFail($id);
        abort_if($user->isSuperAdmin(), 403, 'The owner account cannot be restored through user management.');
        $user->restore();
        return back()->with('success', "User restored.");
    }
}
