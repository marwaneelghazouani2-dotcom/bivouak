<details class="annonce-signalement" @if ($errors->has('annonce')) open @endif>
    <summary>Signaler cette annonce</summary>
    <form method="POST" action="{{ $action }}">
        @csrf
        @if ($errors->has('annonce'))
            <p class="avis-signalement-erreur" role="alert">{{ $errors->first('annonce') }}</p>
        @endif
        <label>Motif
            <select name="motif" required>
                @foreach (\App\Models\SignalementAnnonce::MOTIFS as $motif)
                    <option value="{{ $motif }}" @selected(old('motif') === $motif)>{{ $motif }}</option>
                @endforeach
            </select>
        </label>
        <label>Précisions (facultatif)
            <textarea name="description" rows="2" maxlength="2000">{{ old('description') }}</textarea>
        </label>
        <button class="btn btn-secondaire" type="submit">Envoyer</button>
    </form>
</details>
