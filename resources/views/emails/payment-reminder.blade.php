
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payment Reminder</title>
</head>
<body style="margin:0; padding:25px; background:#f4f6fb; font-family:Arial,sans-serif; color:#263247;">

    <div style="max-width:600px; margin:auto; background:#ffffff; padding:30px; border-radius:10px;">

        <h2 style="color:#2563eb;">Payment Reminder</h2>

        <p>Dear {{ $invoice->customer->name }},</p>

        <p>
            This is a friendly reminder regarding your pending invoice.
            Please review the details below and arrange payment.
        </p>

        <div style="background:#f1f5f9; padding:20px; border-radius:8px;">

            <h3>Invoice Details</h3>

            <p><strong>Invoice Number:</strong> {{ $invoice->invoice_number }}</p>

            <p><strong>Invoice Date:</strong> {{ $invoice->invoice_date->format('d M Y') }}</p>

            <p><strong>Due Date:</strong> {{ $invoice->due_date->format('d M Y') }}</p>

            <p><strong>Invoice Amount:</strong> ₹{{ number_format((float)$invoice->invoice_amount, 2) }}</p>

            <p><strong>Paid Amount:</strong> ₹{{ number_format((float)$invoice->paid_amount, 2) }}</p>

            <p style="color:#dc2626;">
                <strong>Outstanding Amount:</strong>
                ₹{{ number_format((float)$invoice->outstanding_amount, 2) }}
            </p>

        </div>

        <p>
            <strong>Reminder Stage:</strong> {{ $setting->name }}
        </p>

        <p>
            Kindly complete the outstanding payment at your earliest convenience.
            If you have already paid, please ignore this reminder.
        </p>

        <p>
            Thank you for your business.
        </p>

        <p>
            Regards,<br>
            <strong>Accounts Department</strong>
        </p>

    </div>

</body>
</html>
