<x-admin-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-lg font-semibold text-white">My Profile</h1>
            <p class="text-sm text-gray-400 mt-1">Update your admin account details and password.</p>
        </div>
    </x-slot>

    <div class="fh-admin-profile max-w-5xl space-y-6">
        <section class="fh-admin-profile-card">
            <header class="fh-admin-profile-heading">
                <span class="fh-admin-profile-heading__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="4"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 21a7 7 0 0 1 14 0"/></svg></span>
                <div><h2>Profile information</h2><p>Update your public identity, email, and mobile number.</p></div>
            </header>

            <form id="admin-remove-avatar-form" method="POST" action="{{ route('admin.profile.avatar.destroy') }}" hidden>@csrf @method('DELETE')</form>
            <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PATCH')

                <div class="fh-admin-profile-avatar-row">
                    <button type="button" class="fh-admin-profile-avatar-preview fh-admin-avatar-corner-hover fh-admin-avatar-hover-zoom" data-avatar-lightbox-trigger data-avatar-target="#avatarPreview" aria-label="Preview profile photo" title="Preview profile photo">
                        <img id="avatarPreview" src="{{ $user->avatarUrl() }}" data-original-src="{{ $user->avatarUrl() }}" data-saved-src="{{ $user->avatarUrl() }}" data-fallback-src="{{ $user->defaultAvatarUrl() }}" alt="Profile photo preview" onerror="this.onerror=null;this.src=this.dataset.fallbackSrc">
                        <span class="fh-admin-profile-avatar-overlay fh-avatar-hover-indicator" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m13-5h3a2 2 0 0 1 2 2v3M21 16v3a2 2 0 0 1-2 2h-3M8 21H5a2 2 0 0 1-2-2v-3"/><path d="M9 9 4 4m11 5 5-5M9 15l-5 5m11-5 5 5"/></svg></span>
                    </button>
                    <div class="fh-admin-profile-avatar-actions">
                        <p class="fh-admin-profile-avatar-label">Profile picture</p>
                        <div class="fh-admin-profile-avatar-buttons">
                            <label for="avatar" class="fh-admin-profile-upload">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7 9m5-5 5 5M5 15v4a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-4"/></svg>
                                <span>{{ $user->avatar ? 'Change profile picture' : 'Add profile picture' }}</span>
                                <input id="avatar" name="avatar" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-avatar-crop-input data-crop-preview-target="#avatarPreview" data-crop-status-target="#avatarPreviewStatus" aria-describedby="avatarHelp avatarPreviewStatus">
                            </label>
                            @if ($user->avatar)
                                <button type="submit" form="admin-remove-avatar-form" class="fh-admin-profile-remove">Remove picture</button>
                            @endif
                        </div>
                        <p id="avatarHelp" class="fh-admin-profile-help">JPG, JPEG, PNG, or WebP · Maximum 2 MB. Drag, zoom, and crop your photo before saving.</p>
                        <p id="avatarPreviewStatus" class="fh-admin-profile-crop-status" role="status" aria-live="polite"></p>
                        <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
                    </div>
                </div>

                <div class="fh-admin-profile-fields">
                    <div>
                        <label for="name" class="fh-admin-profile-label">Name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name" class="fh-admin-profile-input">
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <div>
                        <label for="email" class="fh-admin-profile-label">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email" pattern="[^@\s]+@(?:[A-Za-z0-9](?:[A-Za-z0-9-]{0,61}[A-Za-z0-9])?\.)+(?:[A-Za-z]{2,63}|xn--[A-Za-z0-9-]{2,59})" title="Enter an email address with a dotted domain, such as name@example.com." class="fh-admin-profile-input">
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        @if ($user->email_verified_at)
                            <p class="fh-admin-profile-help fh-admin-profile-help--success">Email address is verified.</p>
                        @else
                            <p class="fh-admin-profile-help fh-admin-profile-help--warning">Email is not verified. Changing it requires verification again.</p>
                        @endif
                    </div>
                    <div class="fh-admin-profile-field--full">
                        <label for="phone" class="fh-admin-profile-label">Mobile number</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" placeholder="03XXXXXXXXX" inputmode="tel" autocomplete="tel" maxlength="16" class="fh-admin-profile-input">
                        <p class="fh-admin-profile-help">Enter 11 digits. The +92 format is also accepted.</p>
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>
                </div>

                <div class="fh-admin-profile-save-row">
                    <button type="submit" class="fh-admin-profile-save">Save profile</button>
                    <span>Changes are saved to your FanHub+ account.</span>
                </div>
            </form>
            <div class="fh-admin-security-status mt-5 rounded-xl border border-violet-400/15 bg-gradient-to-r from-violet-500/10 to-pink-500/5 p-4" aria-label="Password security status">
                <p class="text-xs font-semibold uppercase tracking-[.14em] text-violet-300">Security status</p>
                <p class="mt-2 text-xs text-gray-400">Last password changed</p>
                <p class="fh-admin-security-status__date mt-1 text-sm font-semibold text-white">{{ $user->password_changed_at?->timezone(config('app.timezone'))->format('d F Y \\a\\t h:i A') ?? 'Never' }}</p>
                <p class="mt-1 text-xs text-gray-500">Your password is securely hashed and protected.</p>
            </div>
        </section>

        <section class="fh-admin-profile-card">
            <header class="fh-admin-profile-heading">
                <span class="fh-admin-profile-heading__icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="10" width="16" height="11" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 10V7a4 4 0 1 1 8 0v3m-4 5v2"/></svg></span>
                <div><h2>Change password</h2><p>Confirm your current password before choosing a new one.</p></div>
            </header>

            <form method="POST" action="{{ route('admin.profile.password.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="fh-admin-profile-label">Current password</label>
                    <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                           class="fh-admin-profile-input">
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                </div>

                <div>
                    <label for="password" class="fh-admin-profile-label">New password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password"
                           class="fh-admin-profile-input">
                    <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                </div>

                <div>
                    <label for="password_confirmation" class="fh-admin-profile-label">Confirm new password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                           class="fh-admin-profile-input">
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                </div>

                <div class="fh-admin-profile-save-row">
                    <button type="submit" class="fh-admin-profile-save">Update password</button>
                </div>
            </form>
        </section>
    </div>

<x-avatar-cropper />

@push('scripts')
<script>
(() => {
    const input = document.getElementById('avatar');
    const preview = document.getElementById('avatarPreview');
    const status = document.getElementById('avatarPreviewStatus');
    if (!input || !preview || !status) return;

    let previewUrl = null;
    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (!file) {
            preview.src = preview.dataset.originalSrc;
            status.textContent = '';
            return;
        }

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!allowedTypes.includes(file.type) || file.size > 2 * 1024 * 1024) {
            input.value = '';
            preview.src = preview.dataset.originalSrc;
            status.textContent = file.size > 2 * 1024 * 1024
                ? 'Choose an image smaller than 2 MB.'
                : 'Choose a JPG, PNG, or WebP image.';
            return;
        }

        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        status.textContent = 'New photo preview. Save profile to apply it.';
    });
})();
</script>
@endpush
</x-admin-layout>
