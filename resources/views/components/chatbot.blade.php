{{--
    Chatbot floating widget.
    - session_id generated once in localStorage, reused across tabs/reloads
    - History loaded lazily on first open (not on every page load)
    - User messages rendered with x-text (XSS-safe)
    - Bot messages rendered with x-text (XSS-safe)
    - Reuses <x-spinner> component for the send-button loading state
    - Responsive: full-width bottom-sheet on mobile, floating card on sm+
--}}
<div id="chatbot"
     x-data="chatbot()"
     @keydown.escape.window="if (open) close(true)"
     @click.outside="if (open) close()"
     data-chatbot-identity="{{ auth()->check() ? 'user-'.auth()->id().'-profile-'.(session('active_profile_id') ?? 'default') : 'guest' }}"
     data-chatbot-authenticated="{{ auth()->check() ? 'true' : 'false' }}"
     data-chat-history-url="{{ route('chat.history', absolute: false) }}"
     data-chat-conversations-url="{{ route('chat.conversations', absolute: false) }}"
     data-chat-message-url="{{ route('chat.message', absolute: false) }}"
     data-chat-clear-url="{{ route('chat.clear', absolute: false) }}"
     data-chat-rename-base="{{ url('/chat/conversations') }}"
     data-chat-delete-base="{{ url('/chat/conversations') }}"
     data-chat-feedback-url="{{ route('chat.feedback', ['message' => '__MESSAGE__'], absolute: false) }}"
     class="fixed bottom-5 right-5 z-40 flex flex-col items-end gap-3
            max-sm:bottom-0 max-sm:right-0 max-sm:left-0 max-sm:items-stretch">

    {{-- ── Chat window ──────────────────────────────────────────────────── --}}
    <div id="fhChatDialog" x-show="userOpened && open"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="chatbot-window w-80 sm:w-96 bg-gray-900 border border-gray-700 rounded-2xl shadow-2xl flex flex-col overflow-hidden
                max-sm:w-full max-sm:rounded-b-none max-sm:rounded-t-2xl max-sm:border-x-0 max-sm:border-b-0
                max-h-[520px] max-sm:max-h-[70vh]"
         role="dialog" aria-modal="false" aria-label="FanHub Assistant"
         x-cloak>

        {{-- Header --}}
        <div class="chatbot-header flex items-center justify-between px-4 py-3 shrink-0">
            <div class="chatbot-brand flex min-w-0 items-center gap-3">
                <div class="chatbot-brand-mark" aria-hidden="true">
                    <img src="{{ asset('favicon.png') }}" alt="" class="chatbot-brand-favicon" />
                    <span class="chatbot-status-dot" aria-label="Assistant online"></span>
                </div>
                <div>
                    <span class="block text-white text-sm font-semibold">FanHub Assistant</span>
                    <span class="chatbot-subtitle block text-[10px] text-violet-200/80">@auth Your fandom guide @else Chat with FanHub @endauth</span>
                </div>
            </div>
            <div class="chatbot-header-actions flex items-center gap-2">
                @auth
                <button @click="showConversations = !showConversations; loadConversations()" title="Conversation history"
                        class="chatbot-header-action text-indigo-200 hover:text-white transition text-xs">History</button>
                <button @click="newChat()" title="Start a new chat"
                        class="chatbot-header-action text-indigo-200 hover:text-white transition text-xs">New chat</button>
                <button @click="clearChat()" :disabled="typing" title="Clear messages"
                        class="chatbot-header-action chatbot-header-action--clear text-indigo-200 hover:text-white transition text-xs">Clear</button>
                @endauth
                <button type="button" @click.stop.prevent="close(true)"
                        class="chatbot-close text-indigo-200 hover:text-white transition"
                        aria-label="Close chat">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="flex flex-1 min-h-0 overflow-hidden">
        @auth
        <aside x-show="showConversations" x-cloak class="w-52 shrink-0 border-r border-gray-700/70 bg-black/10 p-2 overflow-y-auto max-sm:absolute max-sm:inset-x-0 max-sm:top-14 max-sm:bottom-20 max-sm:z-20 max-sm:w-full max-sm:bg-gray-950/95">
            <div class="mb-2 flex items-center justify-between px-2 py-1">
                <span class="text-[10px] font-semibold uppercase tracking-wider text-gray-400">Your chats</span>
                <button type="button" @click="loadConversations()" aria-label="Refresh chat history" class="text-xs text-violet-300 hover:text-white">Refresh</button>
            </div>
            <template x-for="conversation in conversations" :key="conversation.session_id">
                <div class="group mb-1 flex items-center gap-1 rounded-lg" :class="conversation.session_id === sessionId ? 'bg-violet-500/15' : 'hover:bg-white/5'">
                    <button type="button" @click="selectConversation(conversation.session_id)" class="min-w-0 flex-1 px-2 py-2 text-left text-xs text-gray-200">
                        <span class="block truncate" x-text="conversation.title"></span>
                        <span class="mt-0.5 block text-[10px] leading-relaxed text-gray-500">
                            <span x-text="conversation.messages_count + ' messages'"></span>
                            <span aria-hidden="true"> · </span>
                            <time :datetime="conversation.updated_at" x-text="formatConversationTime(conversation.updated_at)"></time>
                        </span>
                    </button>
                    <button type="button" @click.stop="renameConversation(conversation)" :aria-label="'Rename '+conversation.title" title="Rename" class="px-1 text-gray-500 hover:text-white">✎</button>
                    <button type="button" @click.stop="deleteConversation(conversation)" :aria-label="'Delete '+conversation.title" title="Delete" class="px-2 text-gray-500 hover:text-rose-300">×</button>
                </div>
            </template>
            <p x-show="!conversations.length && !conversationsLoading" class="px-2 py-3 text-xs text-gray-500">Your saved conversations will appear here.</p>
        </aside>
        @endauth

        {{-- Messages --}}
        <div id="chatMessages" role="log" aria-live="polite" aria-relevant="additions text" class="chatbot-messages min-w-0 w-full @auth flex-1 min-h-0 overflow-y-auto overflow-x-hidden overscroll-contain @else flex-none @endauth px-4 py-3 space-y-3 text-sm">

            {{-- First-visit welcome and common tasks --}}
            <div x-show="messages.length === 0 && !typing && !loading"
                 class="chatbot-welcome">
                <div class="chatbot-welcome__icon" aria-hidden="true">✦</div>
                <p class="text-sm font-semibold text-white">Welcome to FanHub+</p>
                @auth
                <p class="mt-1 text-xs leading-relaxed text-gray-400">Discover fan stories, videos, events and more. I can help you find your way around.</p>
                <p class="mt-3 text-xs font-medium text-gray-300">What can I help you with?</p>
                <div class="chatbot-prompts mt-3 grid gap-2">
                    <button type="button" @click="ask('How do I manage my profile?')" class="fh-chat-prompt">Manage my profile</button>
                    <button type="button" @click="ask('Where are my event bookings?')" class="fh-chat-prompt">My event bookings</button>
                    <button type="button" @click="ask('Where can I find videos and content?')" class="fh-chat-prompt">Find content</button>
                    <button type="button" @click="ask('Recommend anime for me')" class="fh-chat-prompt">Get recommendations</button>
                </div>
                @else
                <p class="mt-2 text-sm leading-relaxed text-gray-300">Create a free account or sign in to chat with the FanHub Assistant. You can still watch videos and read comments without an account.</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('login') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-500">Sign in</a>
                    <a href="{{ route('register') }}" class="rounded-lg border border-violet-400/30 px-4 py-2 text-xs font-semibold text-violet-200 transition hover:bg-violet-500/10">Create free account</a>
                </div>
                @endauth
            </div>

            @auth
            <div x-show="historyError && messages.length === 0" x-cloak role="status" class="mb-3 rounded-lg border border-amber-400/20 bg-amber-400/5 px-3 py-2 text-xs leading-relaxed text-amber-100/80" x-text="historyError"></div>
            @endauth

            {{-- Loading history spinner --}}
            @auth
            <div x-show="loading" x-cloak role="status" class="flex items-center justify-center gap-2 py-4 text-xs text-gray-400">
                <x-spinner size="md" class="border-gray-600 border-t-indigo-400" />
                <span>Loading your chat…</span>
            </div>
            @endauth

            <template x-for="(msg, i) in messages" :key="i">
                <div class="chatbot-message-row flex min-w-0 w-full flex-col" :class="msg.sender === 'user' ? 'items-end' : 'items-start'">
                    {{-- User messages: x-text (XSS-safe, no HTML rendered) --}}
                    <div x-show="msg.sender === 'user'"
                         x-text="msg.message"
                         class="chatbot-user-message max-w-[85%] min-w-0 bg-indigo-600 text-white rounded-2xl rounded-tr-sm px-3 py-2 break-words whitespace-pre-wrap">
                    </div>
                    <div x-show="msg.sender === 'bot' && msg.kind !== 'guest-gate'"
                         x-html="renderChatMarkdown(msg.message)"
                         class="chatbot-bot-message max-w-[85%] min-w-0 bg-gray-800 text-gray-200 rounded-2xl rounded-tl-sm px-3 py-2 break-words whitespace-pre-wrap">
                    </div>
                    <div x-show="msg.sender === 'bot' && msg.kind === 'guest-gate'"
                         class="chatbot-bot-message max-w-[85%] min-w-0 bg-gray-800 text-gray-200 rounded-2xl rounded-tl-sm px-3 py-2 break-words">
                        Please log in or create a free account to use the FanHub Assistant.
                        <a href="{{ route('login') }}" class="font-semibold text-violet-300 underline underline-offset-2 hover:text-white">Log in</a>
                        <span aria-hidden="true">·</span>
                        <a href="{{ route('register') }}" class="font-semibold text-violet-300 underline underline-offset-2 hover:text-white">Create an account</a>
                    </div>
                    <div x-show="msg.sender === 'bot' && msg.id" class="fh-chat-feedback" aria-label="Rate this response">
                        <button type="button" @click="rateMessage(msg, 1)" :class="msg.feedback === 1 ? 'is-selected' : ''" :aria-pressed="msg.feedback === 1" aria-label="Helpful response" title="Helpful">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 10v11H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3Zm0 0 4-8a3 3 0 0 1 2 3v5h5.2a2.5 2.5 0 0 1 2.45 3l-1.4 7A2.5 2.5 0 0 1 16.8 22H7"/></svg>
                        </button>
                        <button type="button" @click="rateMessage(msg, -1)" :class="msg.feedback === -1 ? 'is-selected' : ''" :aria-pressed="msg.feedback === -1" aria-label="Unhelpful response" title="Not helpful">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 14V3h3a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2h-3Zm0 0-4 8a3 3 0 0 1-2-3v-5H5.8a2.5 2.5 0 0 1-2.45-3l1.4-7A2.5 2.5 0 0 1 7.2 2H17"/></svg>
                        </button>
                        <span x-show="msg.feedback" x-text="msg.feedback === 1 ? 'Thanks for the feedback!' : 'We will improve this response.'" role="status" aria-live="polite"></span>
                    </div>
                    <div x-show="msg.sender === 'bot' && msg.id" class="flex items-center gap-2 px-1 pb-1 text-[10px] text-gray-500">
                        <button type="button" @click="copyMessage(msg)" class="hover:text-violet-300">Copy</button>
                        <button type="button" x-show="i >= messages.length - 2" @click="regenerateLast()" class="hover:text-violet-300">Regenerate</button>
                    </div>
                </div>
            </template>

            {{-- Typing indicator --}}
            @auth
            <div x-show="typing" x-cloak class="chatbot-typing-row flex justify-start" role="status" aria-label="FanHub Assistant is typing">
                <div class="chatbot-typing bg-gray-800 rounded-2xl rounded-tl-sm px-4 py-3 flex gap-1">
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay:0ms"></span>
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay:150ms"></span>
                    <span class="w-1.5 h-1.5 bg-gray-400 rounded-full animate-bounce" style="animation-delay:300ms"></span>
                </div>
            </div>
            @endauth
        </div>
        </div>

        {{-- Chat input is member-only. Guests only receive the sign-in guide above. --}}
        @auth
        <div class="px-3 py-3 border-t border-gray-800 shrink-0">
            <form @submit.prevent="sendMessage()" class="flex gap-2">
                <input x-ref="chatInput" x-model="input"
                       type="text"
                       placeholder="Type a message…"
                       maxlength="1000"
                       aria-label="Chat message input"
                       class="min-w-0 flex-1 bg-gray-800 border border-gray-700 text-white text-sm rounded-xl px-3 py-2
                              focus:outline-none focus:border-indigo-500"
                       :disabled="typing" />
                <button type="button" x-show="typing" @click="stopGeneration()" class="rounded-xl border border-rose-400/30 px-3 text-xs font-medium text-rose-200 hover:bg-rose-400/10" aria-label="Stop response generation">Stop</button>
                <button type="submit" x-show="!typing"
                        :disabled="!input.trim() || typing"
                        class="w-10 shrink-0 px-3 py-2 bg-indigo-600 hover:bg-indigo-500 disabled:opacity-40 text-white rounded-xl transition flex items-center justify-center"
                        aria-label="Send message">
                    {{-- Spinner shown while waiting for reply --}}
                    <span x-show="typing">
                        <x-spinner size="sm" />
                    </span>
                    {{-- Send icon when idle --}}
                    <span x-show="!typing">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                    </span>
                </button>
            </form>
        </div>
        @endauth
    </div>

    {{-- ── Toggle button ────────────────────────────────────────────────── --}}
    <button x-ref="chatToggle" type="button" @click="toggle()"
            data-chatbot-toggle
            aria-controls="fhChatDialog"
            :aria-label="userOpened && open ? 'Close chat assistant' : 'Open chat assistant'"
            :aria-expanded="(userOpened && open).toString()"
            class="chatbot-launcher w-14 h-14 bg-indigo-600 hover:bg-indigo-500 text-white rounded-full shadow-lg
                   flex items-center justify-center transition-all duration-200 relative
                   max-sm:self-end max-sm:mr-5 max-sm:mb-5">
        <svg x-show="!userOpened || !open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-3 3v-3z"/>
        </svg>
        <svg x-show="userOpened && open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
        {{-- Unread badge --}}
        <span x-show="unread > 0 && !(userOpened && open)"
              class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center"
              x-text="unread" x-cloak></span>
    </button>
</div>

@push('scripts')
<script>
function chatbot() {
    return {
        open:      false,
        userOpened: false,
        input:     '',
        messages:  [],
        typing:    false,
        loading:   false,
        unread:    0,
        historyLoaded: false,
        historyError: '',
        sessionId: null,
        storageKey: null,
        sessionRetrying: false,
        authenticated: false,
        endpoints: {},
        conversations: [],
        conversationsLoading: false,
        showConversations: false,
        activeRequest: null,
        userStopped: false,

        init() {
            // Never restore an expanded widget after a reload or BFCache return.
            this.open = false;
            this.typing = false;
            this.unread = 0;
            window.addEventListener('pageshow', () => {
                this.open = false;
                this.userOpened = false;
                this.typing = false;
                this.unread = 0;
            });

            // Separate chat histories per account/profile so switching logins
            // cannot reuse a session owned by someone else.
            const identity = this.$el.dataset.chatbotIdentity || 'guest';
            this.authenticated = this.$el.dataset.chatbotAuthenticated === 'true';
            this.endpoints = {
                history: this.$el.dataset.chatHistoryUrl,
                conversations: this.$el.dataset.chatConversationsUrl,
                message: this.$el.dataset.chatMessageUrl,
                clear: this.$el.dataset.chatClearUrl,
                feedback: this.$el.dataset.chatFeedbackUrl,
                rename: this.$el.dataset.chatRenameBase,
                delete: this.$el.dataset.chatDeleteBase,
            };
            this.storageKey = 'chat_session_id:' + identity;
            try {
                this.sessionId = localStorage.getItem(this.storageKey);
            } catch {
                this.sessionId = null;
            }
            if (!this.sessionId) {
                this.sessionId = this.createSessionId();
                this.persistSessionId();
            }
        },

        createSessionId() {
            return window.crypto?.randomUUID
                ? window.crypto.randomUUID()
                : Math.random().toString(36).slice(2) + Date.now().toString(36);
        },

        persistSessionId() {
            try {
                localStorage.setItem(this.storageKey, this.sessionId);
            } catch {
                // In-memory session remains usable when browser storage is blocked.
            }
        },

        formatConversationTime(value) {
            if (!value) return 'Date unavailable';
            const timestamp = new Date(value);
            if (Number.isNaN(timestamp.getTime())) return 'Date unavailable';

            return new Intl.DateTimeFormat('en-PK', {
                timeZone: 'Asia/Karachi',
                dateStyle: 'medium',
                timeStyle: 'short',
            }).format(timestamp);
        },

        ask(prompt) {
            this.input = prompt;
            this.sendMessage();
        },

        // Lazy: load history only on first open
        toggle() {
            this.open = !(this.userOpened && this.open);
            this.userOpened = true;
            if (this.open) {
                this.unread = 0;
                this.$nextTick(() => this.$refs.chatInput?.focus({ preventScroll: true }));
                if (!this.historyLoaded) {
                    this.loadHistory();
                } else {
                    this.$nextTick(() => this.scrollToBottom());
                }
            }
        },

        close(returnFocus = false) {
            this.open = false;
            this.userOpened = false;
            if (returnFocus) this.$nextTick(() => this.$refs.chatToggle?.focus({ preventScroll: true }));
        },

        async loadHistory() {
            if (!this.authenticated) {
                this.historyLoaded = true;
                return;
            }
            if (this.loading) return;
            this.loading = true;
            this.historyError = '';
            const controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), 7000);
            try {
                const historyUrl = new URL(this.endpoints.history, window.location.href);
                historyUrl.searchParams.set('session_id', this.sessionId);
                const res  = await fetch(historyUrl, { signal: controller.signal });
                if (res.status === 403) {
                    this.sessionId = this.createSessionId();
                    this.persistSessionId();
                    this.messages = [];
                    return;
                }
                if (!res.ok) throw new Error(`HTTP ${res.status}`);

                const data = await res.json();
                if (!Array.isArray(data)) throw new Error('Invalid history response');
                this.messages = data
                    .filter((message) => message && ['user', 'bot'].includes(message.sender) && String(message.message ?? '').trim() !== '')
                    .map((message) => ({ ...message, message: String(message.message ?? '') }));
                if (this.messages.length === 0) {
                    await this.loadConversations();
                    const latest = this.conversations[0];
                    if (latest && latest.session_id !== this.sessionId) {
                        this.sessionId = latest.session_id;
                        this.persistSessionId();
                        const latestUrl = new URL(this.endpoints.history, window.location.href);
                        latestUrl.searchParams.set('session_id', this.sessionId);
                        const latestResponse = await fetch(latestUrl, { signal: controller.signal });
                        if (!latestResponse.ok) throw new Error(`HTTP ${latestResponse.status}`);
                        const latestMessages = await latestResponse.json();
                        if (!Array.isArray(latestMessages)) throw new Error('Invalid history response');
                        this.messages = latestMessages
                            .filter((message) => message && ['user', 'bot'].includes(message.sender) && String(message.message ?? '').trim() !== '')
                            .map((message) => ({ ...message, message: String(message.message ?? '') }));
                    }
                }
            } catch (error) {
                this.historyError = error.name === 'AbortError'
                    ? 'Chat history took too long to load. You can still start a new message.'
                    : 'Chat history is temporarily unavailable. You can still start a new message.';
                // History load failure is non-fatal — widget still works
            } finally {
                clearTimeout(timeout);
                this.historyLoaded = true;
                this.loading = false;
                this.$nextTick(() => this.scrollToBottom());
            }
        },

        async sendMessage(regenerate = false, textOverride = null) {
            const text = String(textOverride ?? this.input).trim();
            if (!text) return;
            this.userStopped = false;

            // Keep the original user turn in place when regenerating its reply.
            if (regenerate) {
                const lastBotIndex = this.messages.map((message) => message.sender).lastIndexOf('bot');
                if (lastBotIndex >= 0) this.messages.splice(lastBotIndex, 1);
            } else {
                this.messages.push({ sender: 'user', message: text });
            }
            this.input   = '';
            this.typing  = true;
            this.historyError = '';
            this.$nextTick(() => this.scrollToBottom());

            if (!this.authenticated) {
                this.typing = false;
                this.messages.push({ sender: 'bot', kind: 'guest-gate' });
                this.$nextTick(() => this.scrollToBottom());
                return;
            }

            const controller = new AbortController();
            this.activeRequest = controller;
            const timeout = setTimeout(() => controller.abort(), 60000);
            let botMessageIndex = null;
            try {
                const res = await fetch(this.endpoints.message, {
                    method:  'POST',
                    signal: controller.signal,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'text/event-stream',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ session_id: this.sessionId, message: text, regenerate }),
                });

                if (!res.ok) throw new Error(`HTTP ${res.status}`);

                const botMessage = { sender: 'bot', message: '', id: null, feedback: null };
                this.messages.push(botMessage);
                // Mutate the Alpine proxy in the array. Updating the raw local
                // object can leave the bubble blank until a page refresh.
                botMessageIndex = this.messages.length - 1;
                const reader = res.body.getReader();
                const decoder = new TextDecoder();
                let buffer = '';
                while (true) {
                    const { value, done } = await reader.read();
                    if (done) break;
                    buffer += decoder.decode(value, { stream: true });
                    const frames = buffer.split('\n\n');
                    buffer = frames.pop() || '';
                    for (const frame of frames) {
                        const line = frame.split('\n').find((part) => part.startsWith('data: '));
                        if (!line) continue;
                        const event = JSON.parse(line.slice(6));
                        if (event.error) throw new Error('AI_ERROR:' + event.error);
                        if (event.delta) this.messages[botMessageIndex].message += event.delta;
                        if (event.message_id) this.messages[botMessageIndex].id = event.message_id;
                        this.$nextTick(() => this.scrollToBottom());
                    }
                }
                if (buffer.trim()) {
                    const line = buffer.split('\n').find((part) => part.startsWith('data: '));
                    if (line) {
                        const event = JSON.parse(line.slice(6));
                        if (event.error) throw new Error('AI_ERROR:' + event.error);
                        if (event.delta) this.messages[botMessageIndex].message += event.delta;
                        if (event.message_id) this.messages[botMessageIndex].id = event.message_id;
                    }
                }
                if (!this.messages[botMessageIndex].message) {
                    this.messages[botMessageIndex].message = 'I could not get a reply right now. Please try again shortly.';
                }
                this.sessionRetrying = false;
                this.loadConversations();
                if (!this.open) this.unread++;
            } catch (error) {
                if (error.name === 'AbortError' && this.userStopped) {
                    if (botMessageIndex === null) this.messages.push({ sender: 'bot', message: 'Response generation stopped.' });
                    this.userStopped = false;
                    return;
                }
                if (error.message === 'HTTP 403' && !this.sessionRetrying) {
                    // Recover once from legacy sessions made before chats were account-scoped.
                    this.sessionRetrying = true;
                    this.sessionId = this.createSessionId();
                    this.persistSessionId();
                    this.historyLoaded = false;
                    if (botMessageIndex !== null) this.messages.splice(botMessageIndex, 1);
                    if (!regenerate && this.messages.at(-1)?.sender === 'user' && this.messages.at(-1)?.message === text) this.messages.pop();
                    this.input = text;
                    setTimeout(() => this.sendMessage(), 0);
                    return;
                }
                let message = error.name === 'AbortError'
                    ? 'The assistant took too long to respond. Please try again.'
                    : 'I could not connect just now. Please try again.';
                if (error.message === 'HTTP 419') {
                    message = 'Your page session expired. Refresh the page, then send your message again.';
                } else if (error.message === 'HTTP 403') {
                    message = 'This chat session could not be opened. Please refresh the page and try again.';
                } else if (error.message === 'HTTP 429') {
                    message = 'You have reached the chat limit for now. Please try again later.';
                } else if (error.message.startsWith('AI_ERROR:')) {
                    message = error.message.slice('AI_ERROR:'.length);
                }
                if (botMessageIndex !== null) {
                    this.messages[botMessageIndex].message = message;
                } else {
                    this.messages.push({ sender: 'bot', message });
                }
                this.loadConversations();
            } finally {
                clearTimeout(timeout);
                this.activeRequest = null;
                this.typing = false;
                this.$nextTick(() => this.scrollToBottom());
            }
        },

        async clearChat() {
            if (!confirm('Clear chat history?')) return;
            try {
                const res = await fetch(this.endpoints.clear, {
                    method:  'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({ session_id: this.sessionId }),
                });
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                this.messages = [];
                this.historyLoaded = true;
            } catch {
                // Keep the local history when the server could not clear it.
            }
        },

        stopGeneration() {
            this.userStopped = true;
            this.activeRequest?.abort();
        },

        newChat() {
            if (this.typing) this.stopGeneration();
            this.sessionId = this.createSessionId();
            this.persistSessionId();
            this.messages = [];
            this.historyLoaded = true;
            this.historyError = '';
            this.showConversations = false;
            this.$nextTick(() => this.scrollToBottom());
        },

        async loadConversations() {
            if (!this.authenticated || this.conversationsLoading) return;
            this.conversationsLoading = true;
            try {
                const response = await fetch(this.endpoints.conversations, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('Could not load chat history.');
                this.conversations = await response.json();
            } catch {
                this.historyError = 'Saved chats could not be loaded right now.';
            } finally {
                this.conversationsLoading = false;
            }
        },

        async selectConversation(id) {
            if (this.typing || id === this.sessionId) {
                this.showConversations = false;
                return;
            }
            this.sessionId = id;
            this.persistSessionId();
            this.messages = [];
            this.historyLoaded = false;
            this.showConversations = false;
            await this.loadHistory();
        },

        async renameConversation(conversation) {
            const title = (window.prompt('Rename this chat', conversation.title) || '').trim().slice(0, 80);
            if (!title || title === conversation.title) return;
            const response = await fetch(this.endpoints.rename + '/' + encodeURIComponent(conversation.session_id), {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ title }),
            });
            if (response.ok) {
                conversation.title = title.slice(0, 80);
            } else {
                this.historyError = 'This chat could not be renamed. Please try again.';
            }
        },

        async deleteConversation(conversation) {
            if (!window.confirm('Delete this conversation permanently?')) return;
            const response = await fetch(this.endpoints.delete + '/' + encodeURIComponent(conversation.session_id), {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            });
            if (!response.ok) {
                this.historyError = 'This chat could not be deleted. Please try again.';
                return;
            }
            this.conversations = this.conversations.filter((item) => item.session_id !== conversation.session_id);
            if (conversation.session_id === this.sessionId) this.newChat();
        },

        async copyMessage(message) {
            try { await navigator.clipboard.writeText(message.message); } catch { this.historyError = 'Clipboard access is unavailable.'; }
        },

        regenerateLast() {
            const last = [...this.messages].reverse().find((message) => message.sender === 'user');
            if (last && !this.typing) this.sendMessage(true, last.message);
        },

        async rateMessage(message, score) {
            const response = await fetch(this.endpoints.feedback.replace('__MESSAGE__', encodeURIComponent(message.id)), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ session_id: this.sessionId, score }),
            });
            if (response.ok) message.feedback = score;
        },

        scrollToBottom() {
            const el = document.getElementById('chatMessages');
            if (el) el.scrollTop = el.scrollHeight;
        },
    };
}

function renderChatMarkdown(value) {
    const escapeHtml = (text) => String(text)
        .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    const safeHref = (rawHref) => {
        const href = String(rawHref).replace(/&amp;/g, '&');
        if (!href || /^(undefined|null|about:blank)$/i.test(href) || /\/undefined(?:[/?#]|$)/i.test(href)) return null;
        if (/^\/(?!\/)/.test(href) && !/[\\\s]/.test(href)) return href;
        try {
            const url = new URL(href, window.location.origin);
            return ['http:', 'https:'].includes(url.protocol) ? url.href : null;
        } catch {
            return null;
        }
    };

    const codeBlocks = [];
    let html = escapeHtml(value || '').replace(/```([a-z0-9_-]*)\n?([\s\S]*?)```/gi, (match, language, code) => {
        const index = codeBlocks.push(`<pre class="fh-chat-code"><code${language ? ` data-language="${escapeHtml(language)}"` : ''}>${code.replace(/\n$/, '')}</code></pre>`) - 1;
        return `\u0000CODE${index}\u0000`;
    })
        .replace(/\[([^\]]+)\]\(([^)\s]+)\)/g, (match, label, rawHref) => {
            const href = safeHref(rawHref);
            if (!href) return label;
            const isExternal = /^https?:\/\//i.test(href) && new URL(href).origin !== window.location.origin;
            return `<a href="${escapeHtml(href)}"${isExternal ? ' target="_blank" rel="noopener noreferrer"' : ''}>${label}</a>`;
        })
        .split(/(<[^>]+>)/g)
        .map((part) => part.startsWith('<') ? part : part.replace(/\/(explore|merchandise|events|categories|articles|faqs|feedback|profile|bookmarks|dashboard|contents|category)(?=[/?#\s.,!)]|$)([A-Za-z0-9/_?=&%-]*)/g, (match) => {
            const href = safeHref(match);
            return href ? `<a href="${escapeHtml(href)}">${match}</a>` : match;
        }))
        .join('');

    html = html.replace(/(?:^|\n)((?:[-*] .+(?:\n|$))+)/g, (match, list) => {
        const items = list.trim().split('\n').map((line) => `<li>${line.replace(/^[-*] /, '')}</li>`).join('');
        return `<ul class="fh-chat-list">${items}</ul>`;
    }).replace(/(?:^|\n)((?:\d+\. .+(?:\n|$))+)/g, (match, list) => {
        const items = list.trim().split('\n').map((line) => `<li>${line.replace(/^\d+\. /, '')}</li>`).join('');
        return `<ol class="fh-chat-list">${items}</ol>`;
    });

    return html
        .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
        .replace(/`([^`]+)`/g, '<code>$1</code>')
        .replace(/\n/g, '<br>')
        .replace(/\u0000CODE(\d+)\u0000/g, (match, index) => codeBlocks[Number(index)] || '');
}
</script>
@endpush
