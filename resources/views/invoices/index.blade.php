
@extends('layouts.app')

@section('title', 'Invoices')
@section('page-heading', 'Invoice Management')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .page-header p {
        color: #64748b;
        margin-top: 5px;
    }

    .filter-section {
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-section select {
        padding: 10px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: white;
        min-width: 190px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .invoice-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .invoice-table th,
    .invoice-table td {
        padding: 14px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13px;
    }

    .invoice-table th {
        background: #f8fafc;
        color: #475569;
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .status-unpaid {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-partial {
        background: #fef3c7;
        color: #92400e;
    }

    .status-paid {
        background: #dcfce7;
        color: #166534;
    }

    .status-overdue {
        background: #fce7f3;
        color: #9d174d;
    }

    .action-links {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
    }

    .action-links a,
    .delete-btn {
        padding: 7px 10px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 11px;
        border: none;
        cursor: pointer;
    }

    .view-btn {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .edit-btn {
        background: #fef3c7;
        color: #92400e;
    }

    .delete-btn {
        background: #fee2e2;
        color: #b91c1c;
    }

    .empty-message {
        text-align: center !important;
        padding: 30px !important;
        color: #64748b;
    }
</style>

<div class="page-header">
    <div>
        <h2>Invoice List</h2>
        <p>Manage invoices and monitor payment status.</p>
    </div>

    <a href="{{ route('invoices.create') }}" class="btn">
        + Create Invoice
    </a>
</div>



{{-- Upcoming Due Invoices --}}
<div style="background: white; padding: 20px; border-radius: 10px; margin-bottom: 25px; border: 1px solid #e2e8f0;">

    <h3 style="margin-bottom: 8px;">Upcoming Due Invoices</h3>

    <p style="color: #64748b; margin-bottom: 15px;">
        Unpaid invoices due within the next 7 days.
    </p>

    @if($upcomingInvoices->count() > 0)

        <div class="table-wrapper">
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th>Invoice Number</th>
                        <th>Customer</th>
                        <th>Due Date</th>
                        <th>Outstanding Amount</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($upcomingInvoices as $invoice)
                        <tr>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->customer->name }}</td>
                            <td>{{ $invoice->due_date->format('d M Y') }}</td>
                            <td>₹{{ number_format($invoice->outstanding_amount, 2) }}</td>
                            <td>{{ $invoice->payment_status }}</td>
                            <td>
                                <a href="{{ route('invoices.show', $invoice->id) }}"
                                   class="view-btn"
                                   style="padding: 7px 10px; border-radius: 5px; text-decoration: none;">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else
        <p style="color: #64748b;">
            No upcoming invoices due within the next 7 days.
        </p>
    @endif

</div>


{{-- Invoice Status Filter --}}
<form action="{{ route('invoices.index') }}"
      method="GET"
      class="filter-section">

    <label for="status"><strong>Filter by Status:</strong></label>

    <select name="status"
            id="status"
            onchange="this.form.submit()">

        <option value="" {{ ($status ?? '') === '' ? 'selected' : '' }}>
            All Invoices
        </option>

        <option value="Unpaid"
            {{ ($status ?? '') === 'Unpaid' ? 'selected' : '' }}>
            Unpaid
        </option>

        <option value="Partially Paid"
            {{ ($status ?? '') === 'Partially Paid' ? 'selected' : '' }}>
            Partially Paid
        </option>

        <option value="Paid"
            {{ ($status ?? '') === 'Paid' ? 'selected' : '' }}>
            Paid
        </option>

        <option value="Overdue"
            {{ ($status ?? '') === 'Overdue' ? 'selected' : '' }}>
            Overdue
        </option>

    </select>
</form>

<div class="table-wrapper">
    <table class="invoice-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Invoice Number</th>
                <th>Customer</th>
                <th>Invoice Date</th>
                <th>Due Date</th>
                <th>Invoice Amount</th>
                <th>Paid Amount</th>
                <th>Outstanding</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($invoices as $invoice)
                @php
                    $statusClass = match($invoice->payment_status) {
                        'Paid' => 'status-paid',
                        'Partially Paid' => 'status-partial',
                        'Overdue' => 'status-overdue',
                        default => 'status-unpaid',
                    };
                @endphp

                <tr>
                    <td>{{ $invoices->firstItem() + $loop->index }}</td>

                    <td>{{ $invoice->invoice_number }}</td>

                    <td>{{ $invoice->customer->name }}</td>

                    <td>{{ $invoice->invoice_date->format('d M Y') }}</td>

                    <td>{{ $invoice->due_date->format('d M Y') }}</td>

                    <td>₹{{ number_format($invoice->invoice_amount, 2) }}</td>

                    <td>₹{{ number_format($invoice->paid_amount, 2) }}</td>

                    <td>₹{{ number_format($invoice->outstanding_amount, 2) }}</td>

                    <td>
                        <span class="status {{ $statusClass }}">
                            {{ $invoice->payment_status }}
                        </span>
                    </td>

                    <td>
                        <div class="action-links">

                            <a href="{{ route('invoices.show', $invoice->id) }}"
                               class="view-btn">View</a>

                            <a href="{{ route('invoices.edit', $invoice->id) }}"
                               class="edit-btn">Edit</a>

                            <form action="{{ route('invoices.destroy', $invoice->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this invoice?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="10" class="empty-message">
                        No invoices found for this status.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 20px;">
    {{ $invoices->links() }}
</div>

@endsection
