<form method="GET" action="{{ route('courriers.index') }}" style="margin-bottom: 20px; display: flex; gap: 10px;">

    <input type="text"
           name="numero_ordre"
           placeholder="Rechercher par N° ordre"
           value="{{ request('numero_ordre') }}"
           style="padding: 10px; width: 220px; border: 1px solid #ccc; border-radius: 6px;">

    <input type="text"
           name="cin"
           placeholder="Rechercher par CIN"
           value="{{ request('cin') }}"
           style="padding: 10px; width: 220px; border: 1px solid #ccc; border-radius: 6px;">

    <button type="submit"
            style="padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 6px;">
        Rechercher
    </button>

    <a href="{{ route('courriers.index') }}"
       style="padding: 10px 20px; background: gray; color: white; border-radius: 6px; text-decoration: none;">
        Réinitialiser
    </a>

</form>