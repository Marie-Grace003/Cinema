<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Projection;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReservationController extends Controller
{
    public function create($projectionId)
    {
        $projection = Projection::findOrFail($projectionId);
        return view('reservations.create', compact('projection'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'projection_id' => 'required|exists:projections,id',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'tarif' => 'required|string|max:255',
            'moyen_paiement' => 'required|string|max:255',
        ]);

        $reservation = Reservation::create($validated);

        // Après création, rediriger vers la page de confirmation
        return redirect()->route('reservations.thankyou', ['reservation' => $reservation->id]);
    }

    public function thankyou($reservationId)
    {
        $reservation = Reservation::with('projection.film')->findOrFail($reservationId);

        return view('reservations.thankyou', compact('reservation'));
    }

    public function downloadTicket($reservationId)
    {
        $reservation = Reservation::with('projection.film')->findOrFail($reservationId);

        $pdf = Pdf::loadView('reservations.ticket', [
            'reservation' => $reservation,
        ]);

        return $pdf->download('ticket_reservation.pdf');
    }
}
