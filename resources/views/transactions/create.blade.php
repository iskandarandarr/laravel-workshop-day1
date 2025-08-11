<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Transaction</title>
</head>
<body>
    <h2>Create Transaction</h2>
    
    <form action="{{ url('transactions/store') }}" method="POST">
        @csrf
        <div>
            <label for="transaction_number">Transaction Number:</label>
            <input type="text" id="transaction_number" name="transaction_number" required>
        </div>
        
        <div>
            <label for="category_id">Category ID:</label>
            <input type="number" id="category_id" name="category_id" required>
        </div>
        
        <div>
            <label for="amount">Amount:</label>
            <input type="number" step="0.01" id="amount" name="amount" required>
        </div>
        
        <button type="submit">Submit</button>
    </form>
</body>
</html>