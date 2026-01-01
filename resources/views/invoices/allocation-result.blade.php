<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allocation Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fa;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .summary-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        .summary-card:hover {
            transform: translateY(-5px);
        }
        .summary-card h3 {
            margin: 0;
            color: #333;
            font-size: 1.8rem;
        }
        .summary-card p {
            margin: 0;
            color: #666;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        table {
            margin: 0;
        }
        thead {
            background: #2c3e50;
            color: white;
        }
        th {
            padding: 15px !important;
            font-weight: 600;
            text-align: center;
        }
        td {
            padding: 12px !important;
            text-align: center;
            vertical-align: middle;
        }
        .check-mark {
            color: #27ae60;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .cross-mark {
            color: #e74c3c;
            font-weight: bold;
            font-size: 1.2rem;
        }
        .allocated-cell {
            background-color: rgba(39, 174, 96, 0.1) !important;
            font-weight: bold;
        }
        .balance-cell {
            background-color: rgba(231, 76, 60, 0.1) !important;
            font-weight: bold;
        }
        .btn-back {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            color: white;
        }
        .due-date {
            font-weight: 600;
            color: #2c3e50;
        }
        tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.05) !important;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="header">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1> Invoice Allocation Result</h1>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('home') }}" class="btn btn-light">
                         New Allocation
                    </a>
                </div>
            </div>
        </div>

        <div class="summary-cards">
            <div class="summary-card">
                <h3>₹{{ number_format($initial_amount, 2) }}</h3>
                <p>Initial Amount</p>
            </div>
            <div class="summary-card">
                <h3>₹{{ number_format($total_allocated, 2) }}</h3>
                <p>Total Allocated</p>
            </div>
            <div class="summary-card">
                <h3>₹{{ number_format($remaining_amount, 2) }}</h3>
                <p>Remaining Amount</p>
            </div>
            <div class="summary-card">
                <h3>{{ $fully_paid }} / {{ $total_invoices }}</h3>
                <p>Fully Paid Invoices</p>
            </div>
            <div class="summary-card">
                <h3>₹{{ number_format($total_adjusted, 2) }}</h3>
                <p>Total Adjusted</p>
            </div>
        </div>

        <div class="table-container">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Invoice No</th>
                        <th>Invoice Amount</th>
                        <th>Accepted Amount</th>
                        <th>Due Date</th>
                        <th>Allocated Amount</th>
                        <th>Adjusted Amount</th>
                        <th>Invoice Balance</th>
                        <th>Final Pay</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $invoice)
                    <tr>
                        <td><strong>{{ $invoice['invoice_number'] }}</strong></td>
                        <td>₹{{ number_format($invoice['invoice_amount'], 2) }}</td>
                        <td>₹{{ number_format($invoice['accepted_amount'], 2) }}</td>
                        <td class="due-date">{{ $invoice['invoice_due_date'] }}</td>
                        <td class="allocated-cell">₹{{ number_format($invoice['allocated_amount'], 2) }}</td>
                        <td>₹{{ number_format($invoice['adjusted_amount'], 2) }}</td>
                        <td class="balance-cell">₹{{ number_format($invoice['invoice_balance'], 2) }}</td>
                        <td>
                            <span class="{{ $invoice['final_pay'] === '✓' ? 'check-mark' : 'cross-mark' }}">
                                {{ $invoice['final_pay'] }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    
    </div>
</body>
</html>`