@php
    $notifications = $user->notifications()->limit(20)->get();
@endphp

@if ($notifications->isNotEmpty())
    @php
        $user->unreadNotifications->markAsRead();
    @endphp
    <div class="mp-form-card" style="margin-top:1rem;">
        <h2 class="mp-account-section-title">Notifications</h2>
        <ul class="mp-account-notifications" style="list-style:none;padding:0;margin:0.75rem 0 0;">
            @foreach ($notifications as $notification)
                @php
                    $data = $notification->data;
                    $title = (string) ($data['title'] ?? 'Notification');
                    $message = (string) ($data['message'] ?? '');
                    $url = (string) ($data['url'] ?? '');
                @endphp
                <li style="padding:0.65rem 0;border-bottom:1px solid var(--mp-border, rgba(0,0,0,0.08));">
                    <strong style="display:block;">{{ $title }}</strong>
                    @if ($message !== '')
                        <span class="mp-field-hint" style="display:block;margin-top:0.25rem;">{{ $message }}</span>
                    @endif
                    @if ($url !== '')
                        <a href="{{ $url }}" style="display:inline-block;margin-top:0.35rem;font-size:0.9rem;">View details</a>
                    @endif
                    <span class="mp-sr-only">{{ $notification->created_at?->diffForHumans() }}</span>
                </li>
            @endforeach
        </ul>
    </div>
@endif