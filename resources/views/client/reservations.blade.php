@extends('layouts.app')
@section('titre', $titre)

@section('contenu')
<h1>{{ $titre }}</h1>

@forelse ($reservations as $r)
    <article>
        <h2>{{ $r->annonce->titre ?? 'Annonce #' . $r->id_annonce }}</h2>
        <p>Du {{ $r->date_debut }} au {{ $r->date_fin }} · Statut : {{ $r->statut }}</p>
    </article>
@empty
    <p>Vous n'avez aucune réservation.</p>
@endforelse
@endsection