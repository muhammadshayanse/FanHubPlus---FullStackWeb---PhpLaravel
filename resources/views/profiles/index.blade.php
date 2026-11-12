<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-meta title="Choose a profile" robots="noindex, nofollow" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .fh-profiles-bg {
            position: fixed; inset: 0; z-index: -1;
            background: radial-gradient(ellipse at 30% 20%, rgba(124,58,237,.18), transparent 50%),
                        radial-gradient(ellipse at 75% 80%, rgba(219,39,119,.12), transparent 45%),
                        #080912;
        }
        .fh-profiles-bg::before {
            content: "";
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .fh-profiles-title {
            animation: fh-profiles-title-in .65s cubic-bezier(.2,.7,.2,1) both;
        }
        @keyframes fh-profiles-title-in {
            from { opacity: 0; translate: 0 -16px; filter: blur(4px); }
            to   { opacity: 1; translate: 0 0;     filter: blur(0); }
        }
        .fh-profiles-subtitle {
            animation: fh-profiles-title-in .65s .1s cubic-bezier(.2,.7,.2,1) both;
        }
        .fh-profiles-grid {
            animation: fh-profiles-title-in .65s .18s cubic-bezier(.2,.7,.2,1) both;
        }
        .fh-profile-avatar-wrap {
            position: relative;
            display: inline-block;
        }
        .fh-profile-avatar-wrap::after {
            content: "";
            position: absolute; inset: -3px;
            border-radius: 14px;
            background: linear-gradient(135deg, #8b5cf6, #ec4899);
            opacity: 0;
            z-index: -1;
            transition: opacity .3s ease;
        }
        .fh-profile-card:hover .fh-profile-avatar-wrap::after { opacity: 1; }
        .fh-profile-avatar-btn {
            display: block;
            width: 96px; height: 96px;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid transparent;
            transition: transform .32s cubic-bezier(.2,.7,.2,1), box-shadow .32s ease, border-color .32s;
            will-change: transform;
        }
        .fh-profile-card:hover .fh-profile-avatar-btn {
            transform: translateY(-6px) scale(1.06);
            box-shadow: 0 22px 44px -12px rgba(139,92,246,.6);
            border-color: rgba(196,181,253,.6);
        }
        .fh-profile-avatar-btn:active { transform: scale(.95) !important; }
        .fh-profile-name {
            transition: color .2s;
        }
        .fh-profile-card:hover .fh-profile-name { color: #fff; }
        .fh-profile-add-btn {
            display: flex; align-items: center; justify-content: center;
            width: 96px; height: 96px;
            border-radius: 12px;
            border: 2px dashed rgba(107,114,128,.5);
            color: #6b7280;
            transition: transform .3s cubic-bezier(.2,.7,.2,1), border-color .3s, color .3s, box-shadow .3s;
        }
        .fh-profile-add-btn:hover {
            transform: translateY(-4px) scale(1.04);
            border-color: rgba(139,92,246,.7);
            color: #a78bfa;
            box-shadow: 0 14px 28px -10px rgba(139,92,246,.35);
        }
        .fh-profiles-continue {
            animation: fh-profiles-title-in .65s .35s cubic-bezier(.2,.7,.2,1) both;
            transition: color .2s, translate .2s;
        }
        .fh-profiles-continue:hover { color: #d1d5db; translate: 4px 0; }
        @media (prefers-reduced-motion: reduce) {
            .fh-profiles-title, .fh-profiles-subtitle, .fh-profiles-grid,
            .fh-profiles-continue, .fh-profile-card { animation: none !important; }
            .fh-profile-avatar-btn, .fh-profile-add-btn { transition: none !important; }
        }
    </style>
</head>
<body class="bg-gray-950 text-white font-sans antialiased min-h-screen flex flex-col items-center justify-center px-4 py-12">

    <div class="fh-profiles-bg" aria-hidden="true"></div>

    <h1 class="fh-profiles-title text-3xl font-bold mb-2">Who's Watching?</h1>
    <p class="fh-profiles-subtitle text-gray-400 text-sm mb-10">Select a profile to personalise your experience.</p>

    <div class="fh-profiles-grid flex flex-wrap justify-center gap-6 mb-10">

        @foreach ($profiles as $i => $profile)
        <div class="fh-profile-card flex flex-col items-center gap-3 group" style="--i:{{ $i }}">
            <form method="POST" action="{{ route('profiles.select', $profile) }}">
                @csrf
                <button type="submit" class="fh-profile-avatar-wrap focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-400 focus-visible:ring-offset-2 focus-visible:ring-offset-gray-950 rounded-xl">
                    <span class="fh-profile-avatar-btn">
                        <img src="{{ $profile->avatarUrl() }}" alt="{{ $profile->name }}"
                             class="w-full h-full object-cover">
                    </span>
                </button>
            </form>
            <span class="fh-profile-name text-sm text-gray-300">{{ $profile->displayName() }}</span>
            <x-user-role-badge :user="$profile" />
            @if ($profile->is_kid)
                <span class="text-[10px] bg-yellow-500/20 text-yellow-300 px-2 py-0.5 rounded-full">Kids</span>
            @endif
            <form method="POST" action="{{ route('profiles.destroy', $profile) }}"
                  onsubmit="return confirm('Delete profile {{ $profile->name }}?')">
                @csrf @method('DELETE')
                <button class="text-[10px] text-gray-600 hover:text-red-400 transition">Remove</button>
            </form>
        </div>
        @endforeach

        @if ($profiles->count() < 5)
        <div x-data="{ open: false }" @click.outside="open=false" @keydown.escape.stop.prevent="if(open){open=false;$nextTick(()=>$refs.addProfile.focus())}" class="fh-profile-card flex flex-col items-center gap-3" style="--i:{{ $profiles->count() }}">
            <button x-ref="addProfile" @click="open = !open; if(open) $nextTick(() => $refs.profileName.focus())" :aria-expanded="open" aria-controls="fh-add-profile-form" class="fh-profile-add-btn focus:outline-none focus-visible:ring-2 focus-visible:ring-violet-400 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
            </button>
            <span class="text-sm text-gray-500">Add Profile</span>

            <div id="fh-add-profile-form" role="dialog" aria-label="Add profile" x-show="open" x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 x-cloak
                 class="mt-2 bg-gray-900 border border-gray-800 rounded-xl p-5 w-64">
                <form method="POST" action="{{ route('profiles.store') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs text-gray-400 mb-1">Profile Name</label>
                        <input x-ref="profileName" name="name" required maxlength="50"
                               class="w-full bg-gray-800 border border-gray-700 text-white text-sm rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                               placeholder="e.g. Alex">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-gray-300 cursor-pointer">
                        <input type="checkbox" name="is_kid" value="1"
                               class="rounded border-gray-600 bg-gray-800 text-indigo-500 focus:ring-indigo-500">
                        Kids profile
                    </label>
                    <button type="submit"
                            class="fh-btn-pop w-full bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-medium py-2 rounded-lg transition">
                        Create Profile
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <a href="{{ route('home') }}" class="fh-profiles-continue text-sm text-gray-500">
        Continue without a profile →
    </a>

</body>
</html>
