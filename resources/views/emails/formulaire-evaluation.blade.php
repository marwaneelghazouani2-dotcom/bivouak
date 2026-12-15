{{-- Email — CU15 · RG17 — Propriétaire : Lamiae --}}
<p>Bonjour,</p>
<p>Comment s'est passée votre location concernant <strong>{{ $donnees['reservation']->annonce->titre }}</strong> ?</p>
<p>
    Du {{ \Illuminate\Support\Carbon::parse($donnees['reservation']->date_debut)->format('d/m/Y') }}
    au {{ \Illuminate\Support\Carbon::parse($donnees['reservation']->date_fin)->format('d/m/Y') }}.
</p>
<p>
    <a href="{{ $donnees['url_client'] ?? $donnees['url_partenaire'] ?? url('/') }}">
        Envoyer mon évaluation
    </a>
</p>
<p>Votre avis sera publié lorsque les deux parties auront répondu ou au plus tard une semaine après la fin de la location.</p>
