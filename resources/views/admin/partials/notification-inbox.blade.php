<section class="fh-admin-notification-inbox mb-5 rounded-xl border border-violet-400/20 bg-gray-900/70 p-4 sm:p-5"
         aria-label="{{ $kind === 'comment' ? 'Comment' : 'Contact' }} notifications"
         data-endpoint="{{ route('notifications.index', ['kind' => $kind]) }}"
         data-read-all-url="{{ route('notifications.read-all', ['kind' => $kind]) }}"
         data-clear-url="{{ route('notifications.clear', ['kind' => $kind]) }}"
         data-delete-base="{{ url('/notifications') }}"
         data-read-base="{{ url('/notifications') }}"
         x-data="{
            notifications:[], unreadCount:0, loading:true, error:'',
            async load(){
                try{
                    const response=await fetch(this.$root.dataset.endpoint,{headers:{Accept:'application/json'}});
                    if(!response.ok) throw new Error('Notifications could not be loaded.');
                    const data=await response.json();
                    this.notifications=Array.isArray(data.notifications)?data.notifications:[];
                    this.unreadCount=Number(data.unread_count)||0;
                }catch(error){this.error=error.message||'Notifications could not be loaded.'}
                finally{this.loading=false}
            },
            async markRead(item){
                if(item.read_at) return;
                try{
                    const response=await fetch(this.$root.dataset.readBase+'/'+encodeURIComponent(item.id)+'/read',{method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}});
                    if(!response.ok) throw new Error('Could not mark this item as read.');
                    item.read_at=new Date().toISOString();
                    this.unreadCount=Math.max(0,this.unreadCount-1);
                    this.error='';
                }catch(error){this.error=error.message||'Could not mark this item as read.'}
            },
            async readAll(){
                try{
                    const response=await fetch(this.$root.dataset.readAllUrl,{method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}});
                    if(!response.ok) throw new Error('Could not mark notifications as read.');
                    this.notifications=this.notifications.map(item=>({...item,read_at:item.read_at||new Date().toISOString()}));
                    this.unreadCount=0; this.error='';
                }catch(error){this.error=error.message||'Could not mark notifications as read.'}
            },
            async remove(item){
                try{
                    const response=await fetch(this.$root.dataset.deleteBase+'/'+encodeURIComponent(item.id),{method:'DELETE',headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}});
                    if(!response.ok) throw new Error('Could not clear this notification.');
                    this.notifications=this.notifications.filter(row=>row.id!==item.id);
                    if(!item.read_at) this.unreadCount=Math.max(0,this.unreadCount-1);
                    this.error='';
                }catch(error){this.error=error.message||'Could not clear this notification.'}
            },
            async clearAll(){
                if(!this.notifications.length || !window.confirm('Clear all notifications in this section?')) return;
                try{
                    const response=await fetch(this.$root.dataset.clearUrl,{method:'DELETE',headers:{Accept:'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]')?.content||''}});
                    if(!response.ok) throw new Error('Could not clear notifications.');
                    this.notifications=[]; this.unreadCount=0; this.error='';
                }catch(error){this.error=error.message||'Could not clear notifications.'}
            }
         }"
         x-init="load()">
    <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="font-semibold text-white">{{ $kind === 'comment' ? 'Comment notifications' : 'Contact notifications' }}</h2>
            <p class="mt-0.5 text-xs text-gray-400"><span x-text="unreadCount"></span> unread</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" @click="readAll()" :disabled="unreadCount===0" class="rounded-lg border border-emerald-400/25 px-3 py-2 text-xs font-semibold text-emerald-300 transition hover:bg-emerald-500/10 disabled:cursor-not-allowed disabled:opacity-40">Mark all read</button>
            <button type="button" @click="clearAll()" :disabled="notifications.length===0" class="rounded-lg border border-rose-400/25 px-3 py-2 text-xs font-semibold text-rose-300 transition hover:bg-rose-500/10 disabled:cursor-not-allowed disabled:opacity-40">Clear all</button>
        </div>
    </div>
    <p x-show="error" x-text="error" class="mb-2 text-xs text-rose-400" role="alert"></p>
    <p x-show="loading" class="text-sm text-gray-400">Loading notifications…</p>
    <p x-show="!loading && !error && notifications.length===0" class="text-sm text-gray-500">No notifications in this section.</p>
    <div x-show="notifications.length" class="max-h-72 space-y-2 overflow-y-auto pr-1">
        <template x-for="item in notifications" :key="item.id">
            <article class="flex flex-wrap items-start justify-between gap-3 rounded-lg border border-gray-800 bg-gray-950/50 p-3" :class="item.read_at?'opacity-75':'border-emerald-500/20 bg-emerald-500/5'">
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-white" x-text="item.title"></p>
                    <p class="mt-0.5 text-xs text-gray-400" x-text="item.message"></p>
                    <p class="mt-1 text-[11px] text-gray-500" x-text="item.created_at"></p>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <button type="button" x-show="!item.read_at" @click="markRead(item)" class="rounded-md border border-emerald-400/25 px-2.5 py-1.5 text-xs font-semibold text-emerald-300 hover:bg-emerald-500/10">Mark read</button>
                    <span x-show="item.read_at" x-cloak class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-400" aria-label="Read"><span aria-hidden="true">✓</span> Read</span>
                    <button type="button" @click="remove(item)" class="rounded-md border border-rose-400/20 px-2.5 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/10">Clear</button>
                </div>
            </article>
        </template>
    </div>
</section>
