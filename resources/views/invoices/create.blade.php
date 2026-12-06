
@extends('layouts.app')

@section('title', 'Create Invoice')
@section('page-heading', 'Create New Invoice')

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
</style>

<div class="form-container">

    <h2>Invoice Information</h2>

    <p style="color: #64748b; margin: 8px 0 25px;">
        Enter the invoice details below.
    </p>

    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="invoice_number">Invoice Number *</label>
            <input
                type="text"
                id="invoice_number"
                name="invoice_number"
                value="{{ old('invoice_number') }}"
                placeholder="Example: INV-001"
                required
            >
        </div>

        <div class="form-group">
            <label for="customer_id">Select Customer *</label>

            <select id="customer_id" name="customer_id" required>
                <option value="">-- Select Customer --</option>

                @foreach($customers as $customer)
                    <option
                        value="{{ $customer->id }}"
                        {{ old('customer_id') == $customer->id ? 'selected' : '' }}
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
                value="{{ old('invoice_date', date('Y-m-d')) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="due_date">Due Date *</label>
            <input
                type="date"
                id="due_date"
                name="due_date"
                value="{{ old('due_date') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="invoice_amount">Invoice Amount (₹) *</label>
            <input
                type="number"
                id="invoice_amount"
                name="invoice_amount"
                value="{{ old('invoice_amount') }}"
                placeholder="Enter invoice amount"
                min="0.01"
                step="0.01"
                required
            >
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">
                Save Invoice
            </button>

            <a href="{{ route('invoices.index') }}" class="cancel-btn">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection
