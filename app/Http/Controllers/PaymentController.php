<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    // Show payment form
    public function create(Invoice $invoice)
    {
        return view('payments.create', compact('invoice'));
    }

    // Store payment and update invoice balance
    public function store(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|gt:0',
            'payment_date' => 'required|date',
            'payment_method' => 'nullable|string|max:100',
            'transaction_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        DB::transaction(function () use ($invoice, $validated) {
            $invoice = Invoice::whereKey($invoice->id)
                ->lockForUpdate()
                ->firstOrFail();

            $amount = (float) $validated['amount'];
            $outstanding = (float) $invoice->outstanding_amount;

            if ($amount > $outstanding) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment cannot exceed the outstanding amount.',
                ]);
            }

            Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $amount,
                'payment_date' => $validated['payment_date'],
                'payment_method' => $validated['payment_method'] ?? null,
                'transaction_reference' => $validated['transaction_reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $newPaidAmount = (float) $invoice->paid_amount + $amount;
            $newOutstanding = (float) $invoice->invoice_amount - $newPaidAmount;

            $invoice->paid_amount = $newPaidAmount;
            $invoice->outstanding_amount = max(0, $newOutstanding);

            if ($invoice->outstanding_amount <= 0) {
                $invoice->payment_status = 'Paid';
            } else {
                $invoice->payment_status = 'Partially Paid';
            }

            $invoice->save();
        });

        return redirect()->route('invoices.show', $invoice->id)
            ->with('success', 'Payment recorded successfully!');
    }
}