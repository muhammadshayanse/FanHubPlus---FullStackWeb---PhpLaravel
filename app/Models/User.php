<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use App\Support\AvatarStorage;
use App\Models\Merchandise;
use App\Models\Event;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SoftDeletes;

    // Privilege and moderation fields are deliberately excluded from generic
    // mass assignment. Admin actions set them explicitly in trusted code.
    protected $fillable = ['name', 'email', 'phone', 'password', 'avatar'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password_changed_at' => 'datetime',
            'password'          => 'hashed',
            'is_admin'          => 'boolean',
            'banned_at'         => 'datetime',
            'role'              => 'string',
        ];
    }

    public function isBanned(): bool
    {
        return $this->banned_at !== null;
    }

    /** The database flag is the single source of truth for administrator access. */
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    /** The owner account is fixed by ID so an administrator cannot transfer ownership. */
    public function isSuperAdmin(): bool
    {
        return $this->isAdmin() && (int) $this->getKey() === (int) config('fanhub.super_admin_id', 1);
    }

    public function roleLabel(): string
    {
        return $this->isSuperAdmin() ? 'Super Admin · Owner' : ($this->isAdmin() ? 'Admin' : ucfirst($this->role ?? 'user'));
    }

    public function displayName(): string
    {
        return $this->isSuperAdmin() ? 'Shayan Developer' : $this->name;
    }

    public function isOrganizer(): bool
    {
        return $this->isAdmin() || $this->role === 'organizer';
    }

    public function contents(): HasMany
    {
        return $this->hasMany(Content::class);
    }

    public function securityQuestions(): HasMany
    {
        return $this->hasMany(UserSecurityQuestion::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ContentNote::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function contentComments(): HasMany
    {
        return $this->hasMany(ContentComment::class);
    }

    public function profiles(): HasMany
    {
        return $this->hasMany(Profile::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function merchandise(): HasMany
    {
        return $this->hasMany(Merchandise::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function eventRsvps(): HasMany
    {
        return $this->hasMany(EventRsvp::class);
    }

    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class);
    }

    public function avatarUrl(): string
    {
        $storedAvatar = AvatarStorage::normalize($this->avatar);

        if ($storedAvatar && AvatarStorage::exists($storedAvatar)) {
            $path = implode('/', array_map('rawurlencode', explode('/', $storedAvatar)));
            // Avatars on Laravel's public disk use the app route, so they work
            // on shared hosts that do not allow a public/storage symlink.
            $isDirectPublicFile = is_file(public_path($storedAvatar));
            $url = $isDirectPublicFile
                ? asset($path)
                : route('media.public', ['path' => $storedAvatar]);

            if ($this->updated_at) {
                $url .= '?v='.$this->updated_at->getTimestamp();
            }

            return $url;
        }

        return $this->defaultAvatarUrl();
    }

    public function hasAvatarPhoto(): bool
    {
        return AvatarStorage::exists($this->avatar);
    }

    public function avatarSource(): string
    {
        $path = AvatarStorage::normalize($this->avatar);
        $filename = strtolower(basename((string) $path));

        if (str_starts_with($filename, 'google-')) {
            return 'google';
        }

        if (str_starts_with($filename, 'upload-')) {
            return 'upload';
        }

        if (! $this->firebase_uid) {
            return 'upload';
        }

        // Older avatars predate source markers. Google thumbnails were stored
        // at 96px; manually uploaded profile photos are normally larger.
        if ($path) {
            $imagePath = public_path($path);
            if (! is_file($imagePath) && Storage::disk('public')->exists($path)) {
                $imagePath = Storage::disk('public')->path($path);
            }

            if (is_file($imagePath)) {
                $dimensions = @getimagesize($imagePath);
                if (is_array($dimensions) && max($dimensions[0], $dimensions[1]) > 128) {
                    return 'upload';
                }
            }
        }

        return 'google';
    }

    public function defaultAvatarUrl(): string
    {
        return asset('images/fanhub-avatar.svg');
    }
}
