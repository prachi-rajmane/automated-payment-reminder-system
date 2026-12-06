<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    // Display all invoices
   
public function index(Request $request)
{
    // Update overdue invoice statuses
    Invoice::where('outstanding_amount', '>', 0)
        ->whereDate('due_date', '<', today())
        ->update(['payment_status' => 'Overdue']);

    // Get selected status filter
    $status = $request->query('status');

    // Build invoice query
    $query = Invoice::with('customer');

    if (in_array($status, [
        'Unpaid',
        'Partially Paid',
        'Paid',
        'Overdue'
    ])) {
        $query->where('payment_status', $status);
    }

    $invoices = $query->latest()->paginate(10)->withQueryString();

    // Get unpaid invoices due within the next 7 days
    $upcomingInvoices = Invoice::with('customer')
        ->where('outstanding_amount', '>', 0)
        ->whereDate('due_date', '>=', today())
        ->whereDate('due_date', '<=', today()->addDays(7))
        ->orderBy('due_date')
        ->get();

    return view('invoices.index', compact(
        'invoices',
        'status',
        'upcomingInvoices'
    ));
}


    // Show create invoice form
    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        return view('invoices.create', compact('customers'));
    }

    // Save new invoice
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
        $validated['payment_status'] = 'Unpaid';

        Invoice::create($validated);

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice created successfully!');
    }

    // Display one invoice
    public function show(string $id)
    {
        $invoice = Invoice::with(['customer', 'payments', 'reminderHistories'])
            ->findOrFail($id);

        return view('invoices.show', compact('invoice'));
    }

    // Show edit invoice form
    public function edit(string $id)
    {
        $invoice = Invoice::findOrFail($id);
        $customers = Customer::orderBy('name')->get();

        return view('invoices.edit', compact('invoice', 'customers'));
    }

    // Update invoice
    public function update(Request $request, string $id)
    {
        $invoice = Invoice::findOrFail($id);

        $validated = $request->validate([
            'invoice_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('invoices', 'invoice_number')->ignore($invoice->id),
            ],
            'customer_id' => 'required|exists:customers,id',
            'invoice_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:invoice_date',
            'invoice_amount' => 'required|numeric|min:0.01',
        ]);

        if ((float) $validated['invoice_amount'] < (float) $invoice->paid_amount) {
            return back()
                ->withInput()
                ->withErrors([
                    'invoice_amount' => 'Invoice amount cannot be less than the amount already paid.',
                ]);
        }

        $outstanding = (float) $validated['invoice_amount']
            - (float) $invoice->paid_amount;

        $validated['outstanding_amount'] = $outstanding;

        if ($outstanding <= 0) {
            $validated['payment_status'] = 'Paid';
        } elseif ((float) $invoice->paid_amount > 0) {
            $validated['payment_status'] = 'Partially Paid';
        } else {
            $validated['payment_status'] = 'Unpaid';
        }

        $invoice->update($validated);

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice updated successfully!');
    }

    // Delete invoice
    public function destroy(string $id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted successfully!');
    }
}