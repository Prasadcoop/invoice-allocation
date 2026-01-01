<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Allocation System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    
        .container {
            max-width: 800px;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            margin-top: 50px;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .header h1 {
            color: #333;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .header p {
            color: #666;
            font-size: 1.1rem;
        }
        .form-group {
            margin-bottom: 25px;
        }
        .form-control-lg {
            padding: 15px;
            font-size: 1.2rem;
            border-radius: 10px;
            border: 2px solid #ddd;
            transition: all 0.3s;
        }
        .form-control-lg:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 15px 30px;
            font-size: 1.1rem;
            border-radius: 10px;
            width: 100%;
            transition: transform 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
       
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1> Invoice Allocation</h1>
        </div>

        <form method="POST" action="{{ route('allocate.process') }}">
            @csrf
            
            <div class="form-group">
                <label for="unallocated_amount" class="form-label">
                    <h4> Enter Unallocated Amount</h4>
                </label>
                <input type="number" 
                       class="form-control form-control-lg" 
                       id="unallocated_amount" 
                       name="unallocated_amount" 
                       value="2000" 
                       min="0" 
                       step="0.01"
                       required>
                <div class="form-text text-muted">
                    Enter the amount for allocation
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                 Allocate to Invoices
            </button>

            <div class="mt-3">
                <a href="{{ route('invoices.list') }}" class="btn btn-outline-secondary" style="width: 100%;">
                    View All Invoices
                </a>
            </div>
        </form>
    </div>
</body>
</html>