{{-- Mes notifications — CU7 · BF-13 · RG23 — Propriétaire : Marouane --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/notifications.js') }}"></script>
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>

    <section class="notif-reglage">
        <label class="notif-interrupteur">
            <input type="checkbox" id="notifications-actives" @checked($actives)>
            <span>Me prévenir quand une annonce est ajoutée ou modifiée</span>
        </label>
        <p id="notif-message" class="notif-message" hidden></p>
    </section>

    <section>
        <h2>Notifications reçues</h2>

        @if ($notifications->isEmpty())
            <p class="notif-vide">Aucune notification pour le moment.</p>
        @else
            <ul class="notif-liste">
                @foreach ($notifications as $notification)
                    <li class="notif {{ $notification->lue ? '' : 'notif-nouvelle' }}">
                        @unless ($notification->lue)
                            <span class="notif-badge">Nouveau</span>
                        @endunless
                        <p>{{ $notification->contenu }}</p>
                        @if ($notification->annonce)
                            <a href="{{ route('annonces.afficher', $notification->annonce->id_annonce) }}">
                                Voir l'annonce : {{ $notification->annonce->titre }}
                            </a>
                        @endif
                        <small>{{ $notification->date_envoi?->format('d/m/Y à H:i') }}</small>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection