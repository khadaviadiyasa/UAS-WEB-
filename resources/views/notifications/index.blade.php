@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                Notification Inbox
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Automated status transitions, delay warnings, and exception alerts (Slide 10)
            </p>
        </div>

        @if(auth()->user()->unreadNotifications()->count() > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs rounded-xl shadow-sm transition flex items-center space-x-2">
                    <i class="fa-solid fa-check-double"></i>
                    <span>Mark All as Read</span>
                </button>
            </form>
        @endif
    </div>

    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden divide-y divide-slate-100">
        @forelse($notifications as $notif)
            @php
                $iconClass = match($notif->type) {
                    'DELAY_ALERT' => 'bg-amber-100 text-amber-700 fa-solid fa-clock-rotate-left',
                    'EXCEPTION_LOGGED' => 'bg-rose-100 text-rose-700 fa-solid fa-triangle-exclamation',
                    'EXCEPTION_RESOLVED' => 'bg-emerald-100 text-emerald-700 fa-solid fa-circle-check',
                    default => 'bg-sky-100 text-sky-700 fa-solid fa-truck-fast'
                };
            @endphp
            <div class="p-4 sm:p-5 flex items-start justify-between gap-4 {{ $notif->is_read ? 'opacity-70 bg-slate-50/50' : 'bg-white' }} hover:bg-slate-50 transition">
                <div class="flex items-start space-x-3.5">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 {{ explode(' ', $iconClass)[0] }} {{ explode(' ', $iconClass)[1] }}">
                        <i class="{{ substr($iconClass, strpos($iconClass, 'fa-solid')) }} text-base"></i>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                            <h4 class="text-xs font-bold text-slate-900">{{ $notif->title }}</h4>
                            @if(!$notif->is_read)
                                <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            {{ $notif->message }}
                        </p>
                        <div class="mt-2 text-[10px] text-slate-400 flex items-center space-x-3">
                            <span>{{ $notif->created_at->diffForHumans() }}</span>
                            @if($notif->shipment_id)
                                <span>•</span>
                                <a href="{{ route('shipments.show', $notif->shipment_id) }}" class="text-sky-600 hover:underline font-semibold">
                                    View Shipment Detail →
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                @if(!$notif->is_read)
                    <form action="{{ route('notifications.read', $notif) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-2.5 py-1 text-[11px] font-semibold text-slate-500 hover:text-sky-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition whitespace-nowrap">
                            Mark Read
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="p-12 text-center text-slate-400 text-sm">
                <i class="fa-regular fa-bell-slash text-3xl mb-2 block text-slate-300"></i>
                You have no notifications in your inbox.
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
</div>
@endsection

