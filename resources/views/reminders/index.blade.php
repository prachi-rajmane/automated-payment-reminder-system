@extends('layouts.app')

@section('title', 'Reminders')
@section('page-heading', 'Reminder Management')

@section('content')

<style>
    .status-active {
        color: #15803d;
        font-size: 12px;
        font-weight: bold;
    }

    .status-disabled {
        color: #dc2626;
        font-size: 12px;
        font-weight: bold;
    }
</style>

<div class="card" style="margin-bottom: 25px;">
    <h2>Reminder Settings</h2>
    <p style="color: #64748b; margin-bottom: 20px;">
        Enable or disable automatic payment reminder stages.
    </p>

    @foreach ($settings as $setting)
    <form action="{{ route('reminders.update', $setting->id) }}"
        method="POST"
        style="padding: 15px 0; border-bottom: 1px solid #e2e8f0;">
        @csrf
        @method('PUT')

        <input type="hidden" name="name" value="{{ $setting->name }}">
        <input type="hidden" name="days_offset" value="{{ $setting->days_offset }}">
        <input type="hidden" name="timing" value="{{ $setting->timing }}">

        <div style="display: flex; justify-content: space-between; align-items: center; gap: 15px; flex-wrap: wrap;">
            <div>
                <strong>{{ $setting->name }}</strong>
                <div style="font-size: 13px; color: #64748b; margin-top: 5px;">
                    {{ ucfirst($setting->timing) }} — {{ $setting->days_offset }} days
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 12px;">

                <input type="hidden" name="is_enabled" value="0">

                <label style="display: flex; align-items: center; gap: 6px;">
                    <input type="checkbox"
                        name="is_enabled"
                        value="1"
                        @checked((bool) $setting->is_enabled)>
                    Enabled
                </label>

                <span class="{{ $setting->is_enabled ? 'status-active' : 'status-disabled' }}">
                    {{ $setting->is_enabled ? 'Active' : 'Disabled' }}
                </span>

                <button type="submit" class="btn">
                    Save
                </button>
            </div>
        </div>
    </form>
    @endforeach
</div>

<div class="card" style="margin-bottom: 25px;">
    <h2>Run Reminders Manually</h2>
    <p style="color: #64748b; margin: 10px 0 15px;">
        Check eligible invoices and process their payment reminders.
    </p>

    <form action="{{ route('reminders.trigger') }}" method="POST">
        @csrf
        <button type="submit" class="btn">
            Run Reminder Process
        </button>
    </form>
</div>

<div class="card">
    <h2>Reminder History</h2>

    <div style="overflow-x: auto; margin-top: 20px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="background: #f1f5f9;">
                    <th style="padding: 12px;">Invoice</th>
                    <th style="padding: 12px;">Customer</th>
                    <th style="padding: 12px;">Reminder Stage</th>
                    <th style="padding: 12px;">Email</th>
                    <th style="padding: 12px;">Sent At</th>
                    <th style="padding: 12px;">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($histories as $history)
                <tr style="border-bottom: 1px solid #e2e8f0;">
                    <td style="padding: 12px;">
                        {{ $history->invoice->invoice_number }}
                    </td>

                    <td style="padding: 12px;">
                        {{ $history->invoice->customer->name }}
                    </td>

                    <td style="padding: 12px;">
                        {{ $history->reminderSetting->name }}
                    </td>

                    <td style="padding: 12px;">
                        {{ $history->recipient_email }}
                    </td>

                    <td style="padding: 12px;">
                        {{ $history->sent_at ? $history->sent_at->format('d M Y, h:i A') : '-' }}
                    </td>

                    <td style="padding: 12px;">
                        @if ($history->status === 'sent')
                        <span class="status-active">Sent</span>
                        @else
                        <span class="status-disabled">Failed</span>
                        @endif
                    </td>
                </tr>

                @if ($history->error_message)
                <tr>
                    <td colspan="6" style="padding: 10px 12px; color: #dc2626; font-size: 13px;">
                        Error: {{ $history->error_message }}
                    </td>
                </tr>
                @endif
                @empty
                <tr>
                    <td colspan="6" style="padding: 20px; text-align: center; color: #64748b;">
                        No reminder history available yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $histories->links() }}
    </div>
</div>

@endsection