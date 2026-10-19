@props(['user', 'unavailable' => false])

@if ($unavailable)
    <span {{ $attributes->class('fh-role-badge fh-role-badge--unavailable inline-flex shrink-0 items-center whitespace-nowrap rounded-full border border-rose-400/45 bg-rose-500/15 px-2.5 py-1 text-[11px] font-semibold leading-none text-rose-300') }}>
        Unavailable
    </span>
@elseif ($user?->isBanned())
    <span {{ $attributes->class('fh-role-badge fh-role-badge--banned inline-flex shrink-0 items-center whitespace-nowrap rounded-full border border-rose-400/40 bg-rose-500/15 px-2.5 py-1 text-[11px] font-semibold leading-none text-rose-300') }}>
        Banned
    </span>
@elseif ($user?->isSuperAdmin())
    <span {{ $attributes->class('fh-role-badge fh-role-badge--owner inline-flex shrink-0 items-center whitespace-nowrap rounded-full border border-amber-400/40 bg-amber-400/10 px-2.5 py-1 text-[11px] font-semibold leading-none text-amber-200') }}>
        Super Admin · Owner
    </span>
@elseif ($user?->isAdmin())
    <span {{ $attributes->class('fh-role-badge fh-role-badge--admin inline-flex shrink-0 items-center whitespace-nowrap rounded-full border border-violet-400/30 bg-violet-400/10 px-2.5 py-1 text-[11px] font-semibold leading-none text-violet-200') }}>
        Admin
    </span>
@elseif ($user?->isOrganizer())
    <span {{ $attributes->class('fh-role-badge fh-role-badge--organizer inline-flex shrink-0 items-center whitespace-nowrap rounded-full border border-sky-400/30 bg-sky-400/10 px-2.5 py-1 text-[11px] font-semibold leading-none text-sky-200') }}>
        Organizer
    </span>
@endif
