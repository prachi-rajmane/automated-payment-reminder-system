
@extends('layouts.app')

@section('title', 'Edit Customer')
@section('page-heading', 'Edit Customer')

@section('content')

<style>
    .form-container {
        max-width: 650px;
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
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #2563eb;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 90px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        align-items: center;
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

    <h2>Update Customer Information</h2>

    <p style="color: #64748b; margin: 8px 0 25px;">
        Editing customer: {{ $customer->name }}
    </p>

    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Customer Name *</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $customer->name) }}"
                placeholder="Enter customer name"
                required
            >
        </div>

        <div class="form-group">
            <label for="email">Email Address *</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $customer->email) }}"
                placeholder="Enter email address"
                required
            >
        </div>

        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input
                type="text"
                id="phone"
                name="phone"
                value="{{ old('phone', $customer->phone) }}"
                placeholder="Enter phone number"
            >
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea
                id="address"
                name="address"
                placeholder="Enter customer address"
            >{{ old('address', $customer->address) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">
                Update Customer
            </button>

            <a href="{{ route('customers.index') }}" class="cancel-btn">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection
