
@extends('layouts.app')

@section('title', 'Customer Details')
@section('page-heading', 'Customer Details')

@section('content')

<style>
    .details-container {
        max-width: 700px;
    }

    .details-card {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 20px;
    }

    .details-row {
        display: flex;
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .details-row:last-child {
        border-bottom: none;
    }

    .details-label {
        width: 180px;
        font-weight: 600;
        color: #64748b;
    }

    .details-value {
        color: #263247;
        flex: 1;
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

    @media (max-width: 500px) {
        .details-row {
            flex-direction: column;
            gap: 6px;
        }
    }
</style>

<div class="details-container">

    <h2>{{ $customer->name }}</h2>

    <p style="color: #64748b; margin-top: 6px;">
        Customer ID: #{{ $customer->id }}
    </p>

    <div class="details-card">

        <div class="details-row">
            <div class="details-label">Customer Name</div>
            <div class="details-value">{{ $customer->name }}</div>
        </div>

        <div class="details-row">
            <div class="details-label">Email Address</div>
            <div class="details-value">{{ $customer->email }}</div>
        </div>

        <div class="details-row">
            <div class="details-label">Phone Number</div>
            <div class="details-value">
                {{ $customer->phone ?? 'Not provided' }}
            </div>
        </div>

        <div class="details-row">
            <div class="details-label">Address</div>
            <div class="details-value">
                {{ $customer->address ?? 'Not provided' }}
            </div>
        </div>

        <div class="details-row">
            <div class="details-label">Registered On</div>
            <div class="details-value">
                {{ $customer->created_at->format('d M Y, h:i A') }}
            </div>
        </div>

    </div>

    <a href="{{ route('customers.index') }}" class="back-btn">
        Back to Customers
    </a>

    <a href="{{ route('customers.edit', $customer->id) }}"
       class="btn"
       style="margin-top: 20px;">
        Edit Customer
    </a>

</div>

@endsection
