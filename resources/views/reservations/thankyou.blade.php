<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Merci pour votre réservation !</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>

    <div id="loading-overlay" class="fixed inset-0 flex flex-col items-center justify-center bg-white dark:bg-gray-900 z-50 text-center">
        <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-blue-600"></div>
        <p class="mt-4 text-gray-700 dark:text-white text-lg font-semibold">Votre ticket est en cours de téléchargement...<br>Redirection en cours ✨</p>
    </div>

    <script>
        window.onload = function() {
            // Télécharger le ticket en premier
            window.location.href = "{{ route('reservations.downloadTicket', ['reservation' => $reservation->id]) }}";

            // Puis redirection vers la page publique du film
            setTimeout(function() {
                window.location.href = "{{ route('showFilm', ['film' => $reservation->projection->film->id]) }}";
            }, 3000); // après 3 secondes
        };
    </script>
</body>
</html>
