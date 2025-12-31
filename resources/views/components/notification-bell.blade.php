<!-- Top-right corner -->
<div class="notification-bell">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
    </svg>
    
    @if(auth()->user()?->unreadNotifications->count() > 0)
        <span class="notification-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
    @endif

    <div class="notification-dropdown">
        @foreach(auth()->user()?->notifications ?? [] as $notification)
            <div class="notification-item">
                <p>{{ $notification->data['message'] }}</p>
                <small>{{ $notification->created_at->diffForHumans() }}</small>
            </div>
        @endforeach
    </div>
</div>