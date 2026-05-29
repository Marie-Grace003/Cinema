<x-guest-layout>
    <div class="max-w-2xl mx-auto p-6 bg-white rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-4">Réserver pour la projection</h2>

        <form method="POST" action="{{ route('reservations.store') }}">
            @csrf
            <input type="hidden" name="projection_id" value="{{ $projection->id }}">

            <div class="mb-4">
                <label class="block mb-1">Film</label>
                <input type="text" value="{{ $projection->film->titre }}" class="w-full border p-2 rounded bg-gray-100" readonly>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Salle</label>
                <input type="text" value="{{ $projection->salle->nom }}" class="w-full border p-2 rounded bg-gray-100" readonly>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Nom</label>
                <input type="text" name="nom" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Prénom</label>
                <input type="text" name="prenom" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Email</label>
                <input type="email" name="email" class="w-full border p-2 rounded" required>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Téléphone</label>
                <input type="text" name="telephone" class="w-full border p-2 rounded">
            </div>

            <div class="mb-4">
                <label class="block mb-1">Tarif</label>
                <select name="tarif" class="w-full border p-2 rounded" required>
                    <option value="Normal">Normal : 6000fr</option>
                    <option value="Senior">Seniors : 4000fr</option>
                    <option value="Étudiant">Étudiant : 3500fr</option>
                    <option value="Enfant">Enfant(+3) : 3500fr</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Nombre de tickets</label>
                <input type="number" name="nombre_tickets" id="nombre_tickets"
                       min="1" max="10" value="1"
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>


            <div class="mb-4">
                <label class="block mb-1">Moyen de paiement</label>
                <select name="moyen_paiement" class="w-full border p-2 rounded" required>
                    <option value="">-- Sélectionnez --</option>
                    <option value="Carte Bancaire">Carte Bancaire</option>
                    <option value="Mobile Money">Mobile Money</option>
                </select>
            </div>


            <button type="submit" class="bg-cinema-accent text-white px-4 py-2 rounded hover:bg-cinema-glacier font-bold">
                <i class="bi bi-ticket-detailed-fill"> Valider mon ticket</i>
            </button>
        </form>
    </div>


</x-guest-layout>
