
@extends('layouts.app')

@section('title', 'Customers')
@section('page-heading', 'Customers')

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

    .customer-table {
        width: 100%;
        border-collapse: collapse;
    }

    .customer-table th,
    .customer-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .customer-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
    }

    .customer-table td {
        font-size: 14px;
    }

    .action-links {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .action-links a,
    .delete-btn {
        padding: 7px 11px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 12px;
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

    .table-wrapper {
        overflow-x: auto;
    }
</style>

<div class="page-header">
    <div>
        <h2>Customer List</h2>
        <p>Manage your registered customers.</p>
    </div>

    <a href="{{ route('customers.create') }}" class="btn">
        + Add Customer
    </a>
</div>

<div class="table-wrapper">
    <table class="customer-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($customers as $customer)
                <tr>
                    <td>{{ $customers->firstItem() + $loop->index }}</td>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone ?? 'Not provided' }}</td>

                    <td>
                        <div class="action-links">
                            <a href="{{ route('customers.show', $customer->id) }}"
                               class="view-btn">View</a>

                            <a href="{{ route('customers.edit', $customer->id) }}"
                               class="edit-btn">Edit</a>

                            <form action="{{ route('customers.destroy', $customer->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this customer?');">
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
                    <td colspan="5" class="empty-message">
                        No customers found. Click "Add Customer" to create one.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 20px;">
    {{ $customers->links() }}
</div>

@endsection
