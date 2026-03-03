@csrf

<div class="mb-4">
    <label for="film_id" class="block text-gray-700">Film</label>
    <select name="film_id" id="film_id" class="w-full border rounded px-3 py-2 mt-1" required>
        <option value="">-- Choisir un film --</option>
        @foreach ($films as $film)
            <option value="{{ $film->id }}" {{ old('film_id', $projection->film_id) == $film->id ? 'selected' : '' }}>
                {{ $film->titre }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label for="salle_id" class="block text-gray-700">Salle</label>
    <select name="salle_id" id="salle_id" class="w-full border rounded px-3 py-2 mt-1" required>
        <option value="">-- Choisir une salle --</option>
        @foreach ($salles as $salle)
            <option value="{{ $salle->id }}" {{ old('salle_id', $projection->salle_id) == $salle->id ? 'selected' : '' }}>
                {{ $salle->nom }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label for="date_projection" class="block text-gray-700">Date de projection</label>
    <input type="date" name="date_projection" id="date_projection"
           value="{{ old('date_projection', $projection->date_projection) }}"
           class="w-full border rounded px-3 py-2 mt-1" required>
</div>

<div class="mb-4">
    <label for="heure_projection" class="block text-gray-700">Heure de projection</label>
    <input type="time" name="heure_projection" id="heure_projection"
           value="{{ old('heure_projection', $projection->heure_projection) }}"
           class="w-full border rounded px-3 py-2 mt-1" required>
</div>

<div class="flex justify-end">
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Enregistrer</button>
</div>
