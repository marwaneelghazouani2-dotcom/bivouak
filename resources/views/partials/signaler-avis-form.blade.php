<details class="avis-signalement" @if ($errors->has('avis')) open @endif>
    <summary>Signaler cet avis</summary>
    <form method="POST" action="{{ $action }}">
        @csrf
        @if ($errors->has('avis'))
            <p class="avis-signalement-erreur" role="alert">{{ $errors->first('avis') }}</p>
        @endif
        <label>Motif
            <select name="motif" required>
                @foreach (\App\Models\SignalementAvis::MOTIFS as $motif)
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
