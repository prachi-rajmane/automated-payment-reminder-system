
@extends('layouts.app')

@section('title', 'Record Payment')
@section('page-heading', 'Record Payment')

@section('content')
    <h2>Payment Details</h2>

    <p style="margin: 15px 0;">
        <strong>Invoice Number:</strong> {{ $invoice->invoice_number }}
    </p>

    <p style="margin-bottom: 15px;">
        <strong>Outstanding Amount:</strong>
        ₹{{ number_format($invoice->outstanding_amount, 2) }}
    </p>

    <form action="{{ route('payments.store', $invoice->id) }}" method="POST">
        @csrf

        <div style="margin-bottom: 18px;">
            <label>Payment Amount (₹)</label><br>
            <input
                type="number"
                name="amount"
                step="0.01"
                min="0.01"
                max="{{ $invoice->outstanding_amount }}"
                value="{{ old('amount') }}"
                required
                style="width: 100%; padding: 11px; margin-top: 7px; border: 1px solid #cbd5e1; border-radius: 6px;"
            >
        </div>

        <div style="margin-bottom: 18px;">
            <label>Payment Date</label><br>
            <input
                type="date"
                name="payment_date"
                value="{{ old('payment_date', date('Y-m-d')) }}"
                required
                style="width: 100%; padding: 11px; margin-top: 7px; border: 1px solid #cbd5e1; border-radius: 6px;"
            >
        </div>

        <div style="margin-bottom: 18px;">
            <label>Payment Method</label><br>
            <select name="payment_method"
                style="width: 100%; padding: 11px; margin-top: 7px; border: 1px solid #cbd5e1; border-radius: 6px;">
                <option value="">Select Method</option>
                <option value="Cash">Cash</option>
                <option value="Bank Transfer">Bank Transfer</option>
                <option value="UPI">UPI</option>
                <option value="Card">Card</option>
            </select>
        </div>

        <div style="margin-bottom: 18px;">
            <label>Transaction Reference</label><br>
            <input
                type="text"
                name="transaction_reference"
                value="{{ old('transaction_reference') }}"
                style="width: 100%; padding: 11px; margin-top: 7px; border: 1px solid #cbd5e1; border-radius: 6px;"
            >
        </div>

        <div style="margin-bottom: 20px;">
            <label>Notes</label><br>
            <textarea
                name="notes"
                rows="3"
                style="width: 100%; padding: 11px; margin-top: 7px; border: 1px solid #cbd5e1; border-radius: 6px;"
            >{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="btn">Save Payment</button>

        <a href="{{ route('invoices.show', $invoice->id) }}"
           class="btn"
           style="background: #64748b;">
            Cancel
        </a>
    </form>
@endsection
