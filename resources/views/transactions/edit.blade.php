<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaction</title>
</head>
<body>
    <h2>Edit Transaction</h2>
    
    <form action="{{ url('transactions/update/'.$transaction->id) }}" method="POST">
    @method('PUT')
    @csrf
        <div>
            <label for="transaction_number">Transaction Number:</label>
            <input type="text" id="transaction_number" name="transaction_number" value="{{$transaction->transaction_number}}">
        </div>
        
        <div>
            <label for="category_id">Category ID:</label>
            <input type="number" id="category_id" name="category_id" value="{{$transaction->category_id}}" required>
        </div>
        
        <div>
            <label for="amount">Amount:</label>
            <input type="number" step="0.01" id="amount" name="amount" value="{{$transaction->amount}}" required>
        </div>
        
        <button type="submit">Submit</button>
    </form>
</body>
</html>