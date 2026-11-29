{{-- Messages — CU5 · BF-11, BF-40 · RG15 — Propriétaire : Marouane --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/messagerie.js') }}"></script>
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p class="a-faire">Page à réaliser : CU5 · BF-11, BF-40 · RG15.</p>
@endsection
