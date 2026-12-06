
@extends('layouts.app')

@section('title', 'Invoice Details')
@section('page-heading', 'Invoice Details')

@section('content')

<style>
    .invoice-details {
        max-width: 850px;
    }

    .details-card {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 20px;
    }

    .details-row {
        display: flex;
        padding: 14px 18px;
        border-bottom: 1px solid #e2e8f0;
    }

    .details-row:last-child {
        border-bottom: none;
    }

    .details-label {
        width: 200px;
        font-weight: 600;
        color: #64748b;
    }

    .details-value {
        flex: 1;
        color: #263247;
    }

    .section-heading {
        margin-top: 30px;
        margin-bottom: 15px;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    .data-table th,
    .data-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13px;
    }

    .data-table th {
        background: #f8fafc;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .back-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 10px 17px;
        background: #e2e8f0;
        color: #334155;
        text-decoration: none;
        border-radius: 6px;
    }

    .status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        background: #dbeafe;
        color: #1d4ed8;
    }

    @media (max-width: 500px) {
        .details-row {
            flex-direction: column;
            gap: 6px;
        }
    }
</style>

<div class="invoice-details">

    <h2>{{ $invoice->invoice_number }}</h2>

    <p style="color: #64748b; margin-top: 6px;">
        Invoice ID: #{{ $invoice->id }}
    </p>

    <div class="details-card">

        <div class="details-row">
            <div class="details-label">Customer Name</div>
            <div class="details-value">{{ $invoice->customer->name }}</div>
        </div>

        <div class="details-row">
            <div class="details-label">Customer Email</div>
            <div class="details-value">{{ $invoice->customer->email }}</div>
        </div>

        <div class="details-row">
            <div class="details-label">Invoice Date</div>
            <div class="details-value">
                {{ $invoice->invoice_date->format('d M Y') }}
            </div>
        </div>

        <div class="details-row">
            <div class="details-label">Due Date</div>
            <div class="details-value">
                {{ $invoice->due_date->format('d M Y') }}
            </div>
        </div>

        <div class="details-row">
            <div class="details-label">Invoice Amount</div>
            <div class="details-value">
                ₹{{ number_format($invoice->invoice_amount, 2) }}
            </div>
        </div>

        <div class="details-row">
            <div class="details-label">Paid Amount</div>
            <div class="details-value">
                ₹{{ number_format($invoice->paid_amount, 2) }}
            </div>
        </div>

        <div class="details-row">
            <div class="details-label">Outstanding Amount</div>
            <div class="details-value">
                ₹{{ number_format($invoice->outstanding_amount, 2) }}
            </div>
        </div>

        <div class="details-row">
            <div class="details-label">Payment Status</div>
            <div class="details-value">
                <span class="status">{{ $invoice->payment_status }}</span>
            </div>
        </div>

    </div>

    <h3 class="section-heading">Payment History</h3>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Payment Date</th>
                    <th>Amount</th>
                    <th>Payment Method</th>
                    <th>Reference</th>
                </tr>
            </thead>

            <tbody>
                @forelse($invoice->payments as $payment)
                    <tr>
                        <td>{{ $payment->payment_date->format('d M Y') }}</td>
                        <td>₹{{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->payment_method ?? 'Not specified' }}</td>
                        <td>{{ $payment->transaction_reference ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            No payments recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <h3 class="section-heading">Reminder History</h3>

    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Reminder Stage</th>
                    <th>Recipient Email</th>
                    <th>Sent Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($invoice->reminderHistories as $history)
                    <tr>
                        <td>{{ $history->reminderSetting->name }}</td>
                        <td>{{ $history->recipient_email }}</td>
                        <td>
                            {{ $history->sent_at
                                ? $history->sent_at->format('d M Y h:i A')
                                : 'Not sent' }}
                        </td>
                        <td>{{ ucfirst($history->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">
                            No reminders sent yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('invoices.index') }}" class="back-btn">
        Back to Invoices
    </a>

    <a href="{{ route('invoices.edit', $invoice->id) }}"
       class="btn"
       style="margin-top: 20px;">
        Edit Invoice
    </a>

    <a href="{{ route('payments.create', $invoice->id) }}"
       class="btn"
       style="margin-top: 20px;">
        + Record Payment
    </a>

</div>

@endsection
