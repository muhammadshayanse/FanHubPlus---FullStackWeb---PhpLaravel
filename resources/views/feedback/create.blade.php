<x-app-layout>
    @php
        $contactEmail = \App\Models\SiteSetting::get('contact_email', config('mail.from.address'));
        $topics = ['general_question' => ['General question', 'Ask how a FanHub+ feature works.'], 'account_access' => ['Account or sign-in', 'Get help accessing or updating your account.'], 'technical_issue' => ['Website problem', 'Tell us what is not working and where.'], 'privacy' => ['Privacy or personal data', 'Ask about your account information.'], 'partnership' => ['Business or partnership', 'Discuss a collaboration with our team.'], 'other' => ['Something else', 'Send any other private support request.']];
    @endphp

    <style>
        .fh-contact{max-width:76rem;margin:0 auto;padding:2.5rem 1.25rem 3.5rem;color:var(--fh-text,#f3f4f6)}
        .fh-contact__hero{max-width:46rem;margin:0 auto 2rem;text-align:center}
        .fh-contact__eyebrow{color:#c4b5fd;font-size:.7rem;font-weight:750;letter-spacing:.16em;text-transform:uppercase}
        .fh-contact__hero h1{margin:.55rem 0;font-size:clamp(1.9rem,4vw,3rem);font-weight:800;letter-spacing:-.04em;line-height:1.1}
        .fh-contact__hero p{margin:0;color:var(--fh-text-muted,#9ca3af);font-size:1rem;line-height:1.7}
        .fh-contact__layout{display:grid;grid-template-columns:minmax(0,1.55fr) minmax(16rem,.8fr);gap:1.2rem;align-items:start}
        .fh-contact__panel{min-width:0;padding:clamp(1.15rem,3vw,2rem);border:1px solid var(--fh-border,rgba(255,255,255,.08));border-radius:1.35rem;background:linear-gradient(145deg,rgba(255,255,255,.045),rgba(255,255,255,.018));box-shadow:0 24px 65px rgba(0,0,0,.2),inset 0 1px rgba(255,255,255,.04)}
        .fh-contact__form{display:grid;gap:1.05rem}
        .fh-contact__fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem}
        .fh-contact__field{display:grid;min-width:0;gap:.4rem}
        .fh-contact__field label{color:#d1d5db;font-size:.82rem;font-weight:650}
        .fh-contact__field input,.fh-contact__field select,.fh-contact__field textarea{width:100%;min-width:0;border:1px solid rgba(255,255,255,.1);border-radius:.78rem;background:rgba(8,9,17,.62);padding:.78rem .85rem;color:#f9fafb;font:inherit;font-size:.9rem;transition:border-color .2s,box-shadow .2s,background .2s}
        .fh-contact__field select{color-scheme:dark}
        .fh-contact__field textarea{min-height:9rem;resize:vertical;line-height:1.6}
        .fh-contact__field input::placeholder,.fh-contact__field textarea::placeholder{color:#6b7280}
        .fh-contact__field input:focus,.fh-contact__field select:focus,.fh-contact__field textarea:focus{outline:none;border-color:#a78bfa;background:rgba(15,12,29,.85);box-shadow:0 0 0 3px rgba(139,92,246,.17)}
        .fh-contact__field [aria-invalid="true"]{border-color:#f87171;box-shadow:0 0 0 3px rgba(248,113,113,.12)}
        .fh-contact__hint{color:#777487;font-size:.74rem;line-height:1.5}
        .fh-contact__submit{display:inline-flex;min-height:48px;align-items:center;justify-content:center;gap:.55rem;width:fit-content;padding:.75rem 1.15rem;border:1px solid rgba(196,181,253,.2);border-radius:.8rem;background:linear-gradient(110deg,#7c3aed,#9333ea 58%,#c026d3);color:#fff;font-size:.9rem;font-weight:700;box-shadow:0 12px 28px -14px rgba(139,92,246,.9);cursor:pointer;transition:transform .2s,filter .2s,box-shadow .2s}
        .fh-contact__submit:hover{transform:translateY(-2px);filter:brightness(1.08);box-shadow:0 16px 32px -14px rgba(139,92,246,.8)}
        [data-theme="light"] .fh-contact__submit{border-color:#6d28d9;background:linear-gradient(110deg,#6d28d9,#7e22ce 58%,#a21caf);color:#fff;box-shadow:0 10px 24px -14px rgba(109,40,217,.55)}
        [data-theme="light"] .fh-contact__submit:hover{filter:brightness(1.06);box-shadow:0 14px 28px -14px rgba(109,40,217,.5)}
        .fh-contact__submit:focus-visible,.fh-contact a:focus-visible{outline:2px solid #c4b5fd;outline-offset:3px}
        .fh-contact__submit:disabled{cursor:wait;opacity:.72;transform:none}
        .fh-contact__side{display:grid;gap:1rem}
        .fh-contact__info-card{padding:1.2rem;border:1px solid rgba(167,139,250,.17);border-radius:1.1rem;background:radial-gradient(ellipse at top left,rgba(124,58,237,.16),transparent 65%),rgba(255,255,255,.025)}
        .fh-contact__info-card h2{margin:0 0 .55rem;color:#f3f4f6;font-size:1rem;font-weight:750}
        .fh-contact__info-card p{margin:0;color:#9ca3af;font-size:.85rem;line-height:1.65}
        .fh-contact__info-card a{color:#c4b5fd;text-decoration:none;overflow-wrap:anywhere}
        .fh-contact__info-card a:hover{color:#fff;text-decoration:underline}
        .fh-contact__email-link{display:inline-flex;align-items:center;gap:.45rem;margin-top:.8rem;padding:.55rem .75rem;border:1px solid rgba(196,181,253,.22);border-radius:.7rem;background:rgba(139,92,246,.1);font-size:.82rem;font-weight:700;transition:background .18s,border-color .18s}
        .fh-contact__email-link:hover{border-color:rgba(196,181,253,.5);background:rgba(139,92,246,.2);text-decoration:none!important}
        .fh-contact__info-icon{display:grid;width:2.25rem;height:2.25rem;margin-bottom:.9rem;place-items:center;border:1px solid rgba(167,139,250,.24);border-radius:.7rem;background:rgba(139,92,246,.13);color:#c4b5fd}
        .fh-contact__info-icon svg{width:1.1rem;height:1.1rem}
        .fh-contact__tracking{scroll-margin-top:7rem;padding:1.2rem;border:1px solid rgba(167,139,250,.2);border-radius:1.1rem;background:linear-gradient(145deg,rgba(124,58,237,.11),rgba(255,255,255,.025))}
        .fh-contact__tracking h2{margin:0 0 .4rem;color:#f3f4f6;font-size:1rem;font-weight:750}
        .fh-contact__tracking-copy{margin:0 0 1rem;color:#9ca3af;font-size:.82rem;line-height:1.6}
        .fh-contact__tracking-form{display:flex;gap:.65rem}
        .fh-contact__tracking-form input{min-width:0;flex:1;border:1px solid rgba(255,255,255,.12);border-radius:.7rem;background:rgba(8,9,17,.62);padding:.7rem .8rem;color:#f9fafb;font:inherit;font-size:.88rem;text-transform:uppercase}
        .fh-contact__tracking-form input:focus{outline:none;border-color:#a78bfa;box-shadow:0 0 0 3px rgba(139,92,246,.17)}
        .fh-contact__tracking-form button{flex:none;padding:.7rem .9rem;border:1px solid rgba(196,181,253,.2);border-radius:.7rem;background:#6d45e8;color:white;font-size:.82rem;font-weight:700;cursor:pointer}
        .fh-contact__tracking-results{display:grid;gap:.65rem;margin-top:1rem}
        .fh-contact__tracking-result{padding:.85rem;border:1px solid rgba(255,255,255,.08);border-radius:.75rem;background:rgba(8,9,17,.35)}
        .fh-contact__tracking-result-head{display:flex;justify-content:space-between;align-items:flex-start;gap:.7rem;flex-wrap:wrap}
        .fh-contact__tracking-result h3{margin:0;color:#f3f4f6;font-size:.88rem;font-weight:700}
        .fh-contact__tracking-meta{margin-top:.25rem;color:#9290a1;font-size:.7rem}
        .fh-contact__tracking-meta code{color:#c4b5fd}
        .fh-contact__tracking-status{padding:.25rem .55rem;border:1px solid rgba(167,139,250,.25);border-radius:999px;color:#ddd6fe;font-size:.68rem;font-weight:700}
        .fh-contact__tracking-message{margin:.7rem 0 0;color:#c4c7d0;font-size:.78rem;line-height:1.55;overflow-wrap:anywhere}
        .fh-contact__tracking-reply{margin-top:.7rem;padding-top:.7rem;border-top:1px solid rgba(255,255,255,.08)}
        .fh-contact__tracking-reply strong{display:block;margin-bottom:.25rem;color:#c4b5fd;font-size:.72rem}
        .fh-contact__tracking-empty{margin:1rem 0 0;padding:.8rem;border:1px solid rgba(251,191,36,.2);border-radius:.7rem;background:rgba(251,191,36,.06);color:#fcd34d;font-size:.78rem;line-height:1.5}
        .fh-contact__alert{margin:0 0 1rem;padding:1rem 1.1rem;border:1px solid rgba(52,211,153,.25);border-radius:.9rem;background:rgba(16,185,129,.08);color:#a7f3d0;font-size:.9rem;line-height:1.6}
        .fh-contact__alert strong{color:#fff;font-family:ui-monospace,monospace;letter-spacing:.08em}
        .fh-contact__topics{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.65rem}
        .fh-contact__topic{position:relative;display:block;cursor:pointer}
        .fh-contact__topic input{position:absolute;width:1px;height:1px;opacity:0}
        .fh-contact__topic span{display:grid;min-height:4.2rem;align-content:center;gap:.2rem;padding:.7rem .8rem;border:1px solid rgba(255,255,255,.1);border-radius:.8rem;background:rgba(8,9,17,.42);transition:border-color .18s,background .18s,box-shadow .18s}
        .fh-contact__topic strong{color:#e5e7eb;font-size:.82rem}
        .fh-contact__topic small{color:#9290a1;font-size:.7rem;line-height:1.4}
        .fh-contact__topic input:checked+span{border-color:#a78bfa;background:rgba(124,58,237,.16);box-shadow:0 0 0 2px rgba(139,92,246,.14)}
        .fh-contact__topic input:focus-visible+span{outline:2px solid #c4b5fd;outline-offset:2px}
        [data-theme="light"] .fh-contact__topic span{border-color:#d1d5db;background:#fff}
        [data-theme="light"] .fh-contact__topic strong{color:#1f2937}
        [data-theme="light"] .fh-contact__topic small{color:#5b6473}
        [data-theme="light"] .fh-contact__topic input:checked+span{border-color:#8b5cf6;background:#f5f3ff}
        [data-theme="light"] .fh-contact__eyebrow{color:#6d28d9}
        [data-theme="light"] .fh-contact__panel{border-color:#e5e7eb;background:linear-gradient(145deg,#fff,#f9f8ff);box-shadow:0 18px 45px rgba(31,41,55,.08),inset 0 1px #fff}
        [data-theme="light"] .fh-contact__field label{color:#374151}
        [data-theme="light"] .fh-contact__field input,[data-theme="light"] .fh-contact__field select,[data-theme="light"] .fh-contact__field textarea{border-color:#d1d5db;background:#fff;color:#111827;color-scheme:light}
        [data-theme="light"] .fh-contact__field select{color-scheme:light}
        [data-theme="light"] .fh-contact__field input::placeholder,[data-theme="light"] .fh-contact__field textarea::placeholder{color:#6b7280}
        [data-theme="light"] .fh-contact__field input:focus,[data-theme="light"] .fh-contact__field select:focus,[data-theme="light"] .fh-contact__field textarea:focus{border-color:#8b5cf6;background:#fff;box-shadow:0 0 0 3px rgba(139,92,246,.14)}
        [data-theme="light"] .fh-contact__hint{color:#5b6473}
        [data-theme="light"] .fh-contact__info-card{border-color:#e5e7eb;background:radial-gradient(ellipse at top left,rgba(124,58,237,.08),transparent 65%),#fff}
        [data-theme="light"] .fh-contact__info-card h2{color:#1f2937}
        [data-theme="light"] .fh-contact__info-card p{color:#4b5563}
        [data-theme="light"] .fh-contact__info-card a{color:#6d28d9}
        [data-theme="light"] .fh-contact__info-card a:hover{color:#4c1d95}
        [data-theme="light"] .fh-contact__info-icon{border-color:#ddd6fe;background:#f5f3ff;color:#6d28d9}
        [data-theme="light"] .fh-contact__alert{border-color:#a7f3d0;background:#ecfdf5;color:#065f46}
        [data-theme="light"] .fh-contact__alert strong{color:#064e3b}
        [data-theme="light"] .fh-contact__tracking{border-color:#ddd6fe;background:linear-gradient(145deg,#f5f3ff,#fff)}
        [data-theme="light"] .fh-contact__tracking h2,[data-theme="light"] .fh-contact__tracking-result h3{color:#1f2937}
        [data-theme="light"] .fh-contact__tracking-copy,[data-theme="light"] .fh-contact__tracking-meta{color:#5b6473}
        [data-theme="light"] .fh-contact__tracking-form input{border-color:#d1d5db;background:#fff;color:#111827}
        [data-theme="light"] .fh-contact__tracking-result{border-color:#e5e7eb;background:#fff}
        [data-theme="light"] .fh-contact__tracking-message{color:#374151}
        [data-theme="light"] .fh-contact__tracking-reply{border-color:#e5e7eb}
        [data-theme="light"] .fh-contact__tracking-reply strong{color:#6d28d9}
        [data-theme="light"] .fh-contact__tracking-status{border-color:#ddd6fe;color:#6d28d9}
        [data-theme="light"] .fh-contact__tracking-empty{border-color:#fde68a;background:#fffbeb;color:#92400e}
        @media(max-width:760px){.fh-contact__layout{grid-template-columns:1fr}.fh-contact__side{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(max-width:520px){.fh-contact{padding:2rem .9rem 2.5rem}.fh-contact__hero{margin-bottom:1.35rem}.fh-contact__fields,.fh-contact__side{grid-template-columns:1fr}.fh-contact__panel{border-radius:1rem}.fh-contact__submit{width:100%}.fh-contact__tracking-form{flex-direction:column}.fh-contact__tracking-form button{width:100%}}
        @media(prefers-reduced-motion:reduce){.fh-contact *{scroll-behavior:auto!important;transition-duration:.01ms!important}}
    </style>

    <section class="fh-contact" id="fh-contact">
        <x-breadcrumb :crumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Contact support']]" />
        <header class="fh-contact__hero">
            <span class="fh-contact__eyebrow">FanHub Plus support</span>
            <h1>How can we help?</h1>
            <p>Send a private message to the FanHub+ support team. Share the details and the page involved so we can understand your request.</p>
            @guest
                <a href="{{ route('login') }}" class="fh-contact__submit mx-auto mt-5">Sign in to contact support</a>
            @endguest
        </header>

        @if (session('success'))
            <div class="fh-contact__alert" role="status" aria-live="polite">
                {{ session('success') }}
                @if (session('feedback_reference'))
                    <span> Your reference code is <strong>{{ session('feedback_reference') }}</strong>. <a href="#track-request" class="underline">View support updates</a>.</span>
                    @auth
                        <a href="{{ route('feedback.mine') }}" class="ml-2 underline">View my messages and team replies</a>
                    @endauth
                @endif
            </div>
        @endif

        <div class="fh-contact__layout">
            <section class="fh-contact__panel" aria-labelledby="fh-contact-form-title">
                <h2 id="fh-contact-form-title" class="mb-1 text-lg font-bold text-white">Contact support</h2>
                <p class="mb-5 text-sm text-gray-400">Only you and the support team can see this request. Public discussion belongs in the comments below each video or content page.</p>
                @guest
                    <p class="mb-5 rounded-xl border border-violet-400/20 bg-violet-500/10 p-3 text-sm text-violet-200">You can view the contact options here. Sign in to send a private support message.</p>
                @endguest
                <form method="POST" action="{{ route('contact.store') }}" id="contactForm" class="fh-contact__form">
                    @csrf
                    <fieldset @guest disabled @endguest class="contents" style="border:0;padding:0;margin:0;min-width:0">
                    <div class="fh-contact__fields">
                        <div class="fh-contact__field">
                            <label for="name">Name</label>
                            <input id="name" name="name" type="text" autocomplete="name" maxlength="100" value="{{ old('name', auth()->user()?->name) }}" @guest required @endguest aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" aria-describedby="name-error">
                            <x-input-error id="name-error" :messages="$errors->get('name')" class="text-red-400" />
                        </div>
                        <div class="fh-contact__field">
                            <label for="email">Email</label>
                            <input id="email" name="email" type="email" autocomplete="email" maxlength="255" value="{{ old('email', auth()->user()?->email) }}" @guest required @endguest aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" aria-describedby="email-error">
                            <x-input-error id="email-error" :messages="$errors->get('email')" class="text-red-400" />
                        </div>
                        <div class="fh-contact__field">
                            <label for="subject">Subject</label>
                            <input id="subject" name="subject" type="text" maxlength="255" value="{{ old('subject') }}" placeholder="What can we help with?" required aria-invalid="{{ $errors->has('subject') ? 'true' : 'false' }}" aria-describedby="subject-error">
                            <x-input-error id="subject-error" :messages="$errors->get('subject')" class="text-red-400" />
                        </div>
                    </div>
                    <fieldset class="fh-contact__field" aria-describedby="topic-hint topic-error">
                        <legend class="text-sm font-semibold text-gray-200">What is this about?</legend>
                        <p id="topic-hint" class="fh-contact__hint">Choose one reason so we can route your request.</p>
                        <div class="fh-contact__topics">
                            @foreach ($topics as $value => [$label, $description])
                                <label class="fh-contact__topic"><input type="radio" name="topic" value="{{ $value }}" required @checked(old('topic') === $value || (!old('topic') && $loop->first))><span><strong>{{ $label }}</strong><small>{{ $description }}</small></span></label>
                            @endforeach
                        </div>
                        <x-input-error id="topic-error" :messages="$errors->get('topic')" class="text-red-400" />
                    </fieldset>
                    <div class="fh-contact__field">
                        <label for="context_url">Related page (optional)</label>
                        <input id="context_url" name="context_url" type="url" inputmode="url" maxlength="2048" value="{{ old('context_url') }}" placeholder="https://fanhubplus.com/contents/..." aria-invalid="{{ $errors->has('context_url') ? 'true' : 'false' }}" aria-describedby="context-url-hint context-url-error">
                        <span id="context-url-hint" class="fh-contact__hint">If this is about a page or video, paste its link here.</span>
                        <x-input-error id="context-url-error" :messages="$errors->get('context_url')" class="text-red-400" />
                    </div>
                    <div class="fh-contact__field">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" maxlength="5000" rows="6" placeholder="Share the details with us…" required aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}" aria-describedby="message-hint message-error">{{ old('message') }}</textarea>
                        <div class="flex items-center justify-between gap-3"><span id="message-hint" class="fh-contact__hint">Please don’t include passwords or sensitive account details.</span><span id="charCount" class="fh-contact__hint shrink-0">{{ mb_strlen(old('message', '')) }} / 5000</span></div>
                        <x-input-error id="message-error" :messages="$errors->get('message')" class="text-red-400" />
                    </div>
                    </fieldset>
                    <div>
                        @auth
                            <button type="submit" id="submitBtn" class="fh-contact__submit"><span id="submitText">Send private message</span><x-spinner class="hidden" id="submitSpinner" /></button>
                        @else
                            <a href="{{ route('login') }}" class="fh-contact__submit">Sign in to send message</a>
                        @endauth
                    </div>
                </form>
            </section>

            <aside class="fh-contact__side" aria-label="Contact information and help">
                <section class="fh-contact__info-card" aria-labelledby="fh-contact-email-title">
                    <span class="fh-contact__info-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 7.5 12 13l9-5.5M5 5h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/></svg></span>
                    <h2 id="fh-contact-email-title">Direct email</h2>
                    @if ($contactEmail)
                        @auth
                        <p>For FanHub+ support, feedback, collaborations, or any other enquiry, you can contact me directly at this address—even if it is not related to the website.</p>
                        <a class="fh-contact__email-link" href="mailto:{{ $contactEmail }}" aria-label="Email {{ $contactEmail }}">{{ $contactEmail }} <span aria-hidden="true">↗</span></a>
                        @else
                            <p>Sign in to view the direct contact option. You can browse the FAQs without an account.</p>
                            <a class="fh-contact__email-link" href="{{ route('login') }}">Sign in to contact support <span aria-hidden="true">↗</span></a>
                        @endauth
                    @else
                        <p>Sign in to send a private message using the support form.</p>
                    @endif
                </section>
                <section class="fh-contact__info-card">
                    <span class="fh-contact__info-icon" aria-hidden="true"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2h-5l-5 5v-5Z"/></svg></span>
                    <h2>Need a quick answer?</h2>
                    <p>Browse the <a href="{{ route('faqs.index') }}">frequently asked questions</a> or track a previous message below with its reference code.</p>
                </section>
                <section class="fh-contact__tracking" id="track-request" aria-labelledby="fh-contact-tracking-title">
                    <h2 id="fh-contact-tracking-title">Track a support request</h2>
                    <p class="fh-contact__tracking-copy">Enter the reference code shown after you contact support to see the latest status and any team reply.</p>
                    @guest
                        <form class="fh-contact__tracking-form" aria-label="Sign in required to track requests">
                            <input type="text" placeholder="Reference code" disabled aria-label="Sign in to enter your reference code">
                            <button type="button" disabled>Check status</button>
                        </form>
                        <a href="{{ route('login') }}" class="mt-3 inline-flex rounded-lg bg-violet-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-violet-500">Sign in to check status</a>
                    @else
                    <form method="POST" action="{{ route('feedback.status') }}" class="fh-contact__tracking-form">
                        @csrf
                        <input id="contact-tracking-code" name="query" type="text" inputmode="text" autocomplete="off" maxlength="8" minlength="8" pattern="[A-Za-z0-9]{8}" placeholder="Reference code" value="{{ old('query', $trackingReference ?? '') }}" required aria-label="Support request reference code" aria-describedby="contact-tracking-error">
                        <button type="submit">Check status</button>
                    </form>
                    <x-input-error id="contact-tracking-error" :messages="$errors->get('query')" class="mt-2 text-red-400" />
                    @if (!empty($searched))
                        <div class="fh-contact__tracking-results" aria-live="polite">
                            @forelse ($feedback as $item)
                                <article class="fh-contact__tracking-result">
                                    <div class="fh-contact__tracking-result-head">
                                        <div>
                                            <h3>{{ $item->subject }}</h3>
                                            <p class="fh-contact__tracking-meta">Reference <code>{{ $item->reference_code }}</code> · {{ $item->created_at->format('M j, Y') }}</p>
                                        </div>
                                        <span class="fh-contact__tracking-status">{{ $item->statusLabel() }}</span>
                                    </div>
                                    <p class="fh-contact__tracking-message">{{ $item->message }}</p>
                                    @if ($item->admin_notes)
                                        <div class="fh-contact__tracking-reply"><strong>Reply from the FanHub+ team</strong><p class="fh-contact__tracking-message">{{ $item->admin_notes }}</p></div>
                                    @endif
                                    @if ($item->admin_reaction)
                                        <p class="fh-contact__tracking-meta inline-flex items-center gap-1.5">Team reaction: <x-reaction-emoji :reaction="$item->admin_reaction" /></p>
                                    @endif
                                </article>
                            @empty
                                <p class="fh-contact__tracking-empty">We couldn’t find a request with that reference code. Check the code and try again.</p>
                            @endforelse
                        </div>
                    @endif
                    @endguest
                </section>
            </aside>
        </div>
    </section>

    @push('scripts')
    <script>
        (() => {
            const form = document.getElementById('contactForm');
            const message = document.getElementById('message');
            const counter = document.getElementById('charCount');
            const button = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            const spinner = document.getElementById('submitSpinner');
            message?.addEventListener('input', () => { counter.textContent = `${message.value.length} / 5000`; });
            form?.addEventListener('submit', () => {
                if (!form.checkValidity()) return;
                spinner?.classList.remove('hidden');
                submitText.textContent = 'Sending…';
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
            });
        })();
    </script>
    @endpush
</x-app-layout>
