{{-- Cloche du partenaire : une demande mène aux demandes, un message mène à sa conversation.
     $demandesCloche et $conversationsCloche viennent de AppServiceProvider (View::composer) --}}
@php($total = $demandesCloche->count() + $conversationsCloche->count())
<details class="cloche-boite cloche-menu" data-cloche>
    <summary class="cloche-notifs" title="Notifications" aria-label="Notifications{{ $total > 0 ? ' : ' . $total . ' à traiter' : '' }}">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 16.5V11a6 6 0 1 1 12 0v5.5l1.5 2h-15l1.5-2ZM10 21h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        @if ($total > 0)
            <span class="cloche-notifs__nombre" aria-hidden="true">{{ $total > 99 ? '99+' : $total }}</span>
        @endif
    </summary>
    <div class="cloche-liste">
        <p class="cloche-liste__titre">Notifications</p>
        @foreach ($demandesCloche->take(5) as $demande)
            <a href="{{ route('partenaire.demandes') }}">
                <strong>Demande de location</strong>
                <span>{{ $demande->client->surnom }} veut louer « {{ $demande->annonce->titre }} »
                    du {{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m') }} au {{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}</span>
            </a>
        @endforeach
        @foreach ($conversationsCloche->take(5) as $conversation)
            <a href="{{ route('partenaire.messages', ['conversation' => $conversation->id_conversation]) }}">
                <strong>{{ $conversation->non_lus > 1 ? $conversation->non_lus . ' nouveaux messages' : 'Nouveau message' }}</strong>
                <span>{{ $conversation->client->surnom }} · {{ $conversation->annonce->titre }}</span>
            </a>
        @endforeach
        @if ($total === 0)
            <p class="cloche-liste__vide">Rien de nouveau pour le moment.</p>
        @endif
        {{-- Au-delà de 5 lignes, un lien mène à la liste complète --}}
        @if ($demandesCloche->count() > 5)
            <a class="cloche-liste__tout" href="{{ route('partenaire.demandes') }}">Voir les {{ $demandesCloche->count() }} demandes</a>
        @endif
        @if ($conversationsCloche->count() > 5)
            <a class="cloche-liste__tout" href="{{ route('partenaire.messages') }}">Voir tous les messages</a>
        @endif
    </div>
</details>
