<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentApiController extends Controller
{
    public function index()
    {
        $payments = Payment::with('invoice.customer')
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Payments retrieved successfully.',
            'data' => $payments
        ], 200);
    }

    public function store(Request $request, string $invoiceId)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method' => 'nullable|string|max:100',
            'transaction_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string'
        ]);

        $payment = DB::transaction(function () use ($validated, $invoiceId) {

            $invoice = Invoice::whereKey($invoiceId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($invoice->outstanding_amount <= 0) {
                abort(422, 'This invoice is already fully paid.');
            }

            if ((float) $validated['amount'] >
                (float) $invoice->outstanding_amount) {
                abort(422, 'Payment amount cannot exceed the outstanding amount.');
            }

            $payment = $invoice->payments()->create($validated);

            $invoice->paid_amount =
                (float) $invoice->paid_amount + (float) $validated['amount'];

            $invoice->outstanding_amount =
                (float) $invoice->invoice_amount - (float) $invoice->paid_amount;

            if ($invoice->outstanding_amount <= 0) {
                $invoice->payment_status = 'Paid';
            } elseif ($invoice->due_date->lt(today())) {
                $invoice->payment_status = 'Overdue';
            } else {
                $invoice->payment_status = 'Partially Paid';
            }

            $invoice->save();

            return $payment;
        });

        $payment->load('invoice.customer');

        return response()->json([
            'success' => true,
            'message' => 'Payment recorded successfully.',
            'data' => $payment
        ], 201);
    }

    public function show(string $id)
    {
        $payment = Payment::with('invoice.customer')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $payment
        ], 200);
    }
}
