<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return Payment::with('reservation')->paginate(10);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'required|string|max:255',
            'payment_proof' => 'nullable|string',
            'status' => 'nullable|string'
        ]);
        $payment = Payment::create($data);
        return response()->json($payment->load('reservation'), 201);
    }

    public function show(Payment $payment)
    {
        return $payment->load('reservation');
    }

    public function update(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'amount' => 'sometimes|numeric|min:0',
            'method' => 'sometimes|string|max:255',
            'payment_proof' => 'nullable|string',
            'status' => 'nullable|string'
        ]);
        $payment->update($data);
        return $payment->load('reservation');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return response()->noContent();
    }
}

