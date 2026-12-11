<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function myTickets(): View|RedirectResponse
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login')->with('warning', 'Mlebu akun dhisit nggo ndeleng tiket sampeyan.');
        }

        $activeTickets = Ticket::with('movie.category')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->where('valid_until', '>', now())
            ->orderBy('created_at', 'desc')
            ->get();

        $expiredTickets = Ticket::with('movie.category')
            ->where('user_id', $user->id)
            ->where(function ($q): void {
                $q->where('status', '!=', 'active')
                    ->orWhere('valid_until', '<=', now());
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('tickets.my-tickets', compact('activeTickets', 'expiredTickets'));
    }
}
