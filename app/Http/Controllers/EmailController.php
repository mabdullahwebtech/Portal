<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\Email; // Make sure you have this model if you're using Email::create()

class EmailController extends Controller
{
    public function index()
    {
        $emails = Reservation::all(); // This should be from Email model, not Reservation
        return view('emails.index', compact('emails'));
    }

   public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:reservations,email',
        ]);

        // Add a new reservation with email only
        Reservation::create([
            'email' => $request->email,
          
        ]);

        return redirect()->back()->with('success', 'Email added successfully.');
    }

    public function destroy($id)
    {
       Reservation::destroy($id);
        return redirect()->back()->with('success', 'Email deleted.');
    }
}
