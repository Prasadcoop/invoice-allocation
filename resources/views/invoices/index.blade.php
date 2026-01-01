<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1>Invoice List</h1>
        <p class="lead">All invoices sorted by due date</p>
        
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Invoice No</th>
                    <th>Invoice Amount</th>
                    <th>Accepted Amount</th>
                    <th>Accepted PP Amount</th>
                    <th>Invoice Due Date</th>
                    <th>Allocated Amount</th>
                    <th>Adjusted Amount</th>
                    <th>Invoice Balance</th>
                    <th>Final Pay</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>₹{{ number_format($invoice->invoice_amount, 2) }}</td>
                    <td>₹{{ number_format($invoice->accepted_amount, 2) }}</td>
                    <td>₹{{ number_format($invoice->accepted_pp_amount, 2) }}</td>
                    <td>{{ $invoice->invoice_due_date->format('d-m-Y') }}</td>
                    <td>₹{{ number_format($invoice->allocated_amount, 2) }}</td>
                    <td>₹{{ number_format($invoice->adjusted_amount, 2) }}</td>
                    <td>₹{{ number_format($invoice->invoice_balance, 2) }}</td>
                    <td>{{ $invoice->final_pay ? '✓' : '✗' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="mt-3">
           
            <a href="/" class="btn btn-secondary">Back to Home</a>
        </div>
    </div>
</body>
</html>