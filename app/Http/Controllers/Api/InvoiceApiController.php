<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvoiceApiController extends Controller
{
    // Get all invoices
    public function index(Request $request)
    {
        // Update overdue invoice statuses
        Invoice::where('outstanding_amount', '>', 0)
            ->whereDate('due_date', '<', today())
            ->update(['payment_status' => 'Overdue']);

        $query = Invoice::with('customer');

        // Filter by payment status
        $status = $request->query('status');

        if (in_array($status, [
            'Unpaid',
            'Partially Paid',
            'Paid',
            'Overdue'
        ])) {
            $query->where('payment_status', $status);
        }

        $invoices = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Invoices retrieved successfully.',
            'data' => $invoices
        ], 200);
    }

    // Create an invoice
    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => 'required|string|max:255|unique:invoices,invoice_number',
            'customer_id' => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'invoice_amount' => 'required|numeric|min:0.01',
        ]);

        $validated['paid_amount'] = 0;
        $validated['outstanding_amount'] = $validated['invoice_amount'];

        $validated['payment_status'] =
            $validated['due_date'] < today()->toDateString()
                ? 'Overdue'
                : 'Unpaid';

        $invoice = Invoice::create($validated);
        $invoice->load('customer');

        return response()->json([
            'success' => true,
            'message' => 'Invoice created successfully.',
            'data' => $invoice
        ], 201);
    }

    // Get one invoice
    public function show(string $id)
    {
        $invoice = Invoice::with([
            'customer',
            'payments',
            'reminderHistories'
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $invoice
        ], 200);
    }

    // Update an invoice
    public function update(Request $request, string $id)
    {
        $invoice = Invoice::findOrFail($id);

        $validated = $request->validate([
            'invoice_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('invoices', 'invoice_number')
                    ->ignore($invoice->id)
            ],
            'customer_id' => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'invoice_amount' => 'required|numeric|min:0.01',
        ]);

        if ((float) $validated['invoice_amount'] < (float) $invoice->paid_amount) {
            return response()->json([
                'success' => false,
                'message' => 'Invoice amount cannot be less than the amount already paid.'
            ], 422);
        }

        $outstanding = (float) $validated['invoice_amount']
            - (float) $invoice->paid_amount;

        $validated['outstanding_amount'] = $outstanding;

        if ($outstanding <= 0) {
            $validated['payment_status'] = 'Paid';
        } elseif ($validated['due_date'] < today()->toDateString()) {
            $validated['payment_status'] = 'Overdue';
        } elseif ((float) $invoice->paid_amount > 0) {
            $validated['payment_status'] = 'Partially Paid';
        } else {
            $validated['payment_status'] = 'Unpaid';
        }

        $invoice->update($validated);
        $invoice->load('customer');

        return response()->json([
            'success' => true,
            'message' => 'Invoice updated successfully.',
            'data' => $invoice
        ], 200);
    }

    // Delete an invoice
    public function destroy(string $id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();

        return response()->json([
            'success' => true,
            'message' => 'Invoice deleted successfully.'
        ], 200);
    }
}
