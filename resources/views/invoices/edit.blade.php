
@extends('layouts.app')

@section('title', 'Edit Invoice')
@section('page-heading', 'Edit Invoice')

@section('content')

<style>
    .form-container {
        max-width: 700px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #334155;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
        background: white;
        outline: none;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #2563eb;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        margin-top: 25px;
    }

    .cancel-btn {
        padding: 10px 17px;
        border-radius: 6px;
        background: #e2e8f0;
        color: #334155;
        text-decoration: none;
    }

    .info-box {
        padding: 13px;
        background: #eff6ff;
        color: #1e40af;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 13px;
    }
</style>

<div class="form-container">

    <h2>Update Invoice Information</h2>

    <p style="color: #64748b; margin: 8px 0 25px;">
        Editing invoice: {{ $invoice->invoice_number }}
    </p>

    <div class="info-box">
        Amount already paid:
        <strong>₹{{ number_format($invoice->paid_amount, 2) }}</strong>.
        The existing payment records will be preserved.
    </div>

    <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="invoice_number">Invoice Number *</label>
            <input
                type="text"
                id="invoice_number"
                name="invoice_number"
                value="{{ old('invoice_number', $invoice->invoice_number) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="customer_id">Select Customer *</label>

            <select id="customer_id" name="customer_id" required>
                @foreach($customers as $customer)
                    <option
                        value="{{ $customer->id }}"
                        {{ old('customer_id', $invoice->customer_id) == $customer->id ? 'selected' : '' }}
                    >
                        {{ $customer->name }} ({{ $customer->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="invoice_date">Invoice Date *</label>
            <input
                type="date"
                id="invoice_date"
                name="invoice_date"
                value="{{ old('invoice_date', $invoice->invoice_date->format('Y-m-d')) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="due_date">Due Date *</label>
            <input
                type="date"
                id="due_date"
                name="due_date"
                value="{{ old('due_date', $invoice->due_date->format('Y-m-d')) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="invoice_amount">Invoice Amount (₹) *</label>
            <input
                type="number"
                id="invoice_amount"
                name="invoice_amount"
                value="{{ old('invoice_amount', $invoice->invoice_amount) }}"
                min="0.01"
                step="0.01"
                required
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">
                Update Invoice
            </button>

            <a href="{{ route('invoices.index') }}" class="cancel-btn">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection
