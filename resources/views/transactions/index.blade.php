<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction</title>
</head>
<body>
    <h2>Transactions</h2>
    <a href="{{url('transactions/create')}}">Add New</a>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>TRX Number</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->id }}</td>
                    <td>{{ $transaction->transaction_number }}</td>
                    <td>{{ $transaction->category_id }}</td>
                    <td>{{ number_format($transaction->amount, 2) }}</td>
                    <td>
                        <a href="{{url('transactions/edit/'.$transaction->id)}}">Edit</a>
                        <form action="{{url('transactions/delete/'.$transaction->id)}}" method="POST" >
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>