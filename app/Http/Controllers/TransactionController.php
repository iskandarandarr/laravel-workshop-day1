<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $data['transactions'] = Transaction::get();
        $data['var2'] = 'value';

        return view('transactions.index', $data);
    }

    public function create(){
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        // Transaction::create($request->all());
        $transaction = new Transaction();
        $transaction->transaction_number = $request->input('transaction_number');
        $transaction->category_id = $request->input('category_id');
        $transaction->amount = $request->input('amount');
        $transaction->save(); // Save the transaction to the database
        
        return redirect('transactions');
    }

    public function edit($id) 
    {
        $data['transaction'] = Transaction::find($id);
        return view('transactions.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::find($id);
        if ($transaction) {
            $transaction->transaction_number = $request->input('transaction_number');
            $transaction->category_id = $request->input('category_id');
            $transaction->amount = $request->input('amount');
            $transaction->save();
        }
        return redirect('transactions');
    }

    public function destroy($id)
    {
        $transaction = Transaction::find($id);
        if ($transaction) {
            $transaction->delete();
        }
        return redirect('transactions');
    }
}
