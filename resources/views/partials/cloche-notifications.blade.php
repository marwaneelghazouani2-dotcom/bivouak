{{-- Cloche des notifications du client, à côté du bouton clair / sombre.
     $notificationsNonLues vient de AppServiceProvider (View::composer) --}}
<span class="cloche-boite">
    <a class="cloche-notifs" href="{{ route('client.notifications') }}" title="Notifications"
       aria-label="Notifications{{ $notificationsNonLues > 0 ? ' : ' . $notificationsNonLues . ' non lue(s)' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 16.5V11a6 6 0 1 1 12 0v5.5l1.5 2h-15l1.5-2ZM10 21h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        @if ($notificationsNonLues > 0)
            <span class="cloche-notifs__nombre" aria-hidden="true">{{ $notificationsNonLues > 99 ? '99+' : $notificationsNonLues }}</span>
        @endif
    </a>
</span>
