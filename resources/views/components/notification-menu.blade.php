@auth
    <div class="fh-notification-menu"
         data-endpoint="{{ route('notifications.index') }}"
         data-read-base="{{ url('/notifications') }}"
         data-read-all-url="{{ route('notifications.read-all') }}"
         data-delete-base="{{ url('/notifications') }}"
         data-clear-url="{{ route('notifications.clear') }}"
         x-data="{
            open:false, loading:false, error:'', notifications:[], unreadCount:0, refreshTimer:null,
            init(){ this.load(); this.refreshTimer=setInterval(()=>{ if(!document.hidden) this.load() },60000) },
            async load(){
                this.loading=true; this.error='';
                try{
                    const response=await fetch(this.$root.dataset.endpoint,{headers:{Accept:'application/json'}});
                    if(!response.ok) throw new Error('Notifications could not be loaded.');
                    const data=await response.json();
                    this.notifications=Array.isArray(data.notifications)?data.notifications:[];
                    this.unreadCount=Number(data.unread_count)||0;
                }catch(error){this.error=error.message||'Notifications could not be loaded.'}
                finally{this.loading=false}
            },
            async readAll(){
                const token=document.querySelector('meta[name=csrf-token]')?.content||'';
                try{
                    const response=await fetch(this.$root.dataset.readAllUrl,{method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':token}});
                    if(!response.ok) throw new Error('Could not update notifications.');
                    this.notifications=this.notifications.map(item=>({...item,read_at:item.read_at||new Date().toISOString()}));
                    this.unreadCount=0;
                }catch(error){this.error=error.message}
            },
            async markRead(item){
                if(item.read_at) return;
                const token=document.querySelector('meta[name=csrf-token]')?.content||'';
                try{
                    const response=await fetch(this.$root.dataset.readBase+'/'+encodeURIComponent(item.id)+'/read',{method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':token}});
                    if(!response.ok) throw new Error('Could not mark this notification as read.');
                    const data=await response.json();
                    item.read_at=new Date().toISOString();
                    this.unreadCount=Number(data.unread_count)||0;
                    this.error='';
                }catch(error){this.error=error.message||'Could not mark this notification as read.'}
            },
            async clearAll(){
                if(!this.notifications.length) return;
                if(!window.confirm('Clear all notifications?')) return;
                const token=document.querySelector('meta[name=csrf-token]')?.content||'';
                try{
                    const response=await fetch(this.$root.dataset.clearUrl,{method:'DELETE',headers:{Accept:'application/json','X-CSRF-TOKEN':token}});
                    if(!response.ok) throw new Error('Could not clear notifications.');
                    this.notifications=[]; this.unreadCount=0; this.error='';
                }catch(error){this.error=error.message}
            },
            async removeNotification(item){
                const token=document.querySelector('meta[name=csrf-token]')?.content||'';
                try{
                    const response=await fetch(this.$root.dataset.deleteBase+'/'+encodeURIComponent(item.id),{method:'DELETE',headers:{Accept:'application/json','X-CSRF-TOKEN':token}});
                    if(!response.ok) throw new Error('Could not clear this notification. Please try again.');
                    const data=await response.json();
                    this.notifications=this.notifications.filter(notification=>notification.id!==item.id);
                    if(data.unread_count!==null && data.unread_count!==undefined) this.unreadCount=Number(data.unread_count)||0;
                    this.error='';
                }catch(error){this.error=error.message||'Could not remove this notification.'}
            },
            async openNotification(item){
                if(!item.read_at){
                    const token=document.querySelector('meta[name=csrf-token]')?.content||'';
                    try{
                        const response=await fetch(this.$root.dataset.readBase+'/'+encodeURIComponent(item.id)+'/read',{method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':token}});
                        if(response.ok){item.read_at=new Date().toISOString();this.unreadCount=Math.max(0,this.unreadCount-1)}
                    }catch(_){ }
                }
                window.location.assign(item.url||'{{ route('home') }}');
            }
         }"
         @keydown.escape.window="open=false">
        <button x-ref="notificationToggle" type="button" class="fh-notification-toggle" @click="open=!open; if(open) load()"
                :aria-expanded="open" aria-controls="fh-notifications-panel"
                aria-label="Open notifications" title="Notifications" data-fh-notification-toggle>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2c0 .53-.21 1.04-.59 1.41L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"/>
            </svg>
            <span x-show="unreadCount>0" x-text="unreadCount>99?'99+':unreadCount" class="fh-notification-badge" x-cloak></span>
        </button>

        <section id="fh-notifications-panel" x-show="open" x-cloak @click.outside="if (!$event.target.closest('[data-fh-notification-toggle]')) open=false" @keydown.escape.stop.prevent="open=false; $refs.notificationToggle.focus()"
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2 scale-[.98]" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 -translate-y-2 scale-[.98]"
                 class="fh-notifications-panel" role="region" aria-label="Notifications">
            <div class="fh-notifications-panel__heading">
                <div><h2>Notifications</h2><p>Messages and activity from your community</p></div>
                <div class="fh-notifications-panel__actions">
                    <button type="button" class="fh-notification-bulk fh-notification-bulk--clear" @click="clearAll()" :disabled="notifications.length===0">Clear all</button>
                    <button type="button" class="fh-notification-bulk fh-notification-bulk--read" @click="readAll()" :disabled="unreadCount===0">Mark all read</button>
                    <button type="button" class="fh-notifications-close" @click="open=false; $nextTick(() => $refs.notificationToggle.focus())" aria-label="Close notifications" title="Close">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m7 7 10 10M17 7 7 17" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </button>
                </div>
            </div>
            <p x-show="error" x-text="error" class="fh-notifications-error" role="alert"></p>
            <div x-show="loading && notifications.length===0" class="fh-notifications-empty">Loading notifications…</div>
            <template x-for="notification in notifications" :key="notification.id">
                <div class="fh-notification-item" :class="notification.read_at?'is-read':'is-unread'">
                    <button type="button" class="fh-notification-item__delete" @click.stop="removeNotification(notification)" :aria-label="'Clear notification from '+(notification.meta?.actor_name || 'FanHub+')" title="Clear notification">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m6 6 8 8M14 6l-8 8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                    </button>
                    <button type="button" class="fh-notification-item__read" x-show="!notification.read_at" @click.stop="markRead(notification)" :aria-label="'Mark notification from '+(notification.meta?.actor_name || 'FanHub+')+' as read'" title="Mark as read">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Mark read</span>
                    </button>
                    <span class="fh-notification-item__read-status" x-show="notification.read_at" x-cloak aria-label="Read">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span>Read</span>
                    </span>
                    <a class="fh-notification-item__link" :href="notification.url||'{{ route('home') }}'" @click.prevent="openNotification(notification)">
                        <span class="fh-notification-item__avatar">
                            <img :src="notification.meta?.actor_avatar || '{{ asset('images/fanhub-avatar.svg') }}'" :alt="(notification.meta?.actor_name || 'FanHub+') + ' profile photo'" loading="lazy" x-on:error.once="$el.src='{{ asset('images/fanhub-avatar.svg') }}'">
                        </span>
                        <span class="fh-notification-item__copy">
                            <span class="fh-notification-item__sender">
                                <span class="fh-notification-item__sender-line">
                                    <strong x-text="notification.meta?.actor_name || 'FanHub+'" :class="notification.meta?.actor_deleted ? 'text-rose-300' : ''"></strong>
                                    <span x-show="notification.meta?.actor_deleted" x-cloak class="fh-role-badge fh-role-badge--unavailable inline-flex shrink-0 items-center whitespace-nowrap rounded-full border border-rose-400/45 bg-rose-500/15 px-2.5 py-1 text-[11px] font-semibold leading-none text-rose-300">Unavailable</span>
                                    <span x-show="!notification.meta?.actor_deleted && notification.meta?.actor_is_banned" x-cloak class="fh-role-badge fh-role-badge--banned inline-flex shrink-0 items-center whitespace-nowrap rounded-full border border-rose-400/40 bg-rose-500/15 px-2.5 py-1 text-[11px] font-semibold leading-none text-rose-300">Banned</span>
                                    <span x-show="!notification.meta?.actor_deleted && !notification.meta?.actor_is_banned && notification.meta?.actor_is_super_admin" x-cloak class="fh-role-badge fh-role-badge--owner inline-flex shrink-0 items-center whitespace-nowrap rounded-full border border-amber-400/40 bg-amber-400/10 px-2.5 py-1 text-[11px] font-semibold leading-none text-amber-200">Super Admin · Owner</span>
                                    <span x-show="!notification.meta?.actor_deleted && !notification.meta?.actor_is_banned && !notification.meta?.actor_is_super_admin && notification.meta?.actor_is_admin" x-cloak class="fh-role-badge fh-role-badge--admin inline-flex shrink-0 items-center whitespace-nowrap rounded-full border border-violet-400/30 bg-violet-400/10 px-2.5 py-1 text-[11px] font-semibold leading-none text-violet-200">Admin</span>
                                </span>
                            </span>
                            <small class="fh-notification-item__email" x-show="notification.meta?.actor_email" x-text="notification.meta?.actor_email"></small>
                            <span x-show="notification.category" x-text="notification.category" class="fh-notification-item__category" :class="notification.category==='Contact Form'?'is-contact':'is-comment'"></span>
                            <strong class="fh-notification-item__title" x-text="notification.meta?.heading || notification.title"></strong>
                            <span class="fh-notification-item__message-label">Message details</span>
                            <span class="fh-notification-item__message" x-text="notification.message"></span>
                            <small class="fh-notification-item__time" x-text="notification.created_at"></small>
                        </span>
                        <span x-show="!notification.read_at" class="fh-notification-item__dot" aria-label="Unread"></span>
                    </a>
                    <a x-show="notification.admin_url" x-cloak :href="notification.admin_url" @click.stop.prevent="openNotification({...notification,url:notification.admin_url})" class="fh-notification-item__admin-link">Open in Admin <span aria-hidden="true">→</span></a>
                </div>
            </template>
            <div x-show="!loading && !error && notifications.length===0" class="fh-notifications-empty">
                <span class="fh-notifications-empty__icon" aria-hidden="true">✦</span>
                <p class="fh-notifications-empty__title">You're all caught up</p>
                <p class="fh-notifications-empty__copy">New updates will appear here.</p>
                <div class="fh-notifications-panel__links">
                    <a href="{{ route('explore') }}">Explore content</a>
                    <a href="{{ route('events.index') }}">Browse events</a>
                </div>
            </div>
        </section>
    </div>
@endauth
