<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Services\Reservations\ReservationApprovalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReservationApprovalController extends Controller
{
    public function __construct(private readonly ReservationApprovalService $approvalService)
    {
    }

    public function approve(Request $request, Reservation $reservation): JsonResponse
    {
        // Optional gate for admin; only enforce when the ability exists to avoid blocking until roles are wired.
        if (Gate::has('approve-reservations') && !Gate::allows('approve-reservations')) {
            abort(403, 'Action non autorisée');
        }

        $approved = $this->approvalService->approve($reservation);

        return response()->json([
            'success' => true,
            'reservation_id' => $approved->id_reservation,
            'status' => $approved->id_status_reservation,
        ]);
    }
}
