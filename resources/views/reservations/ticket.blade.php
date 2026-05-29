<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ticket de Réservation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        .ticket {
            border: 2px dashed #333;
            padding: 20px;
        }
    </style>
</head>

<body>

    <div class="ticket">
        <h1>Ticket de Réservation</h1>
        <p><strong>Nom & Prénoms :</strong> {{ $reservation->nom }} {{ $reservation->prenom }}</p>
        <p><strong>Email :</strong> {{ $reservation->email }}</p>
        <p><strong>Film :</strong>
            @if ($reservation->projection && $reservation->projection->film)
                {{ $reservation->projection->film->titre }}
            @else
                Information non disponible
            @endif
        </p>
        <p><strong>Projection :</strong> le {{ $reservation->projection->date_projection }} à {{ $reservation->projection->heure_projection }}</p>
        <p><strong>Salle :</strong> {{ $reservation->projection->salle->nom }}</p>
        <p><strong>Tarif :</strong> {{ $reservation->tarif }}</p>
        <p><strong>Mode de Paiement :</strong> {{ $reservation->moyen_paiement }}</p>
        <p><strong>Date/heure réservation :</strong> {{ $reservation->created_at->format('d/m/Y à H:i') }}</p>
    </div>

</body>

</html>
