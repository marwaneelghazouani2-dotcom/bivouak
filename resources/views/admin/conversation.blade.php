{{-- Consultation administrative en lecture seule d’une conversation --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <section class="admin-page admin-conversation-page" aria-labelledby="titre-conversation-admin">
        <a class="admin-conversation-retour" href="{{ route('admin.reclamations') }}">← Retour aux réclamations</a>

        <header class="admin-page__entete">
            <h1 id="titre-conversation-admin">{{ $titre }}</h1>
        </header>

        <section class="admin-conversation-contexte" aria-label="Participants et annonce">
            <div>
                <span>Annonce</span>
                <strong>{{ $conversation->annonce?->titre ?? 'Annonce indisponible' }}</strong>
            </div>
            <div>
                <span>Client</span>
                <strong>{{ $conversation->client?->surnom ?? 'Compte indisponible' }}</strong>
            </div>
            <div>
                <span>Partenaire</span>
                <strong>{{ $conversation->annonce?->partenaire?->surnom ?? 'Compte indisponible' }}</strong>
            </div>
            <div>
                <span>Créée le</span>
                <strong>{{ \Illuminate\Support\Carbon::parse($conversation->date_creation)->format('d/m/Y à H\hi') }}</strong>
            </div>
        </section>

        <section class="admin-conversation-messages" aria-labelledby="titre-messages-admin">
            <header>
                <h2 id="titre-messages-admin">Messages</h2>
                <span class="admin-compteur">{{ $messages->total() }}</span>
            </header>

            @forelse ($messages as $message)
                @php
                    $estClient = $message->expediteur_type === \App\Models\Message::EXPEDITEUR_CLIENT;
                    $nomExpediteur = $estClient
                        ? ($conversation->client?->surnom ?? 'Client')
                        : ($conversation->annonce?->partenaire?->surnom ?? 'Partenaire');
                @endphp
                <article class="admin-conversation-message {{ $estClient ? 'admin-conversation-message--client' : 'admin-conversation-message--partenaire' }}">
                    <header>
                        <strong>{{ $nomExpediteur }}</strong>
                        <span>Message #{{ $message->num_message }} · {{ \Illuminate\Support\Carbon::parse($message->date_envoi)->format('d/m/Y à H\hi') }}</span>
                    </header>
                    <p>{{ $message->contenu }}</p>
                </article>
            @empty
                <p class="reclamation-vide">Cette conversation ne contient aucun message.</p>
            @endforelse

            {{ $messages->links() }}
        </section>
    </section>
@endsection
