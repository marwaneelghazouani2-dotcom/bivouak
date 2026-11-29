{{-- Mes notifications — CU7 · BF-13 · RG23 — Propriétaire : Marouane --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p class="a-faire">Page à réaliser : CU7 · BF-13 · RG23.</p>
@endsection
