<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::latest()->paginate(10);
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        return view('transactions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'description'   => 'required|string|max:500',
            'amount'        => 'required|numeric|min:0',
        ]);

        Transaction::create([
            'transaction_number' => Transaction::generateNumber(),
            'customer_name'      => $request->customer_name,
            'description'        => $request->description,
            'amount'             => $request->amount,
            'status'             => 'pending',
        ]);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction created successfully.');
    }

    public function show(Transaction $transaction)
    {
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'description'   => 'required|string|max:500',
            'amount'        => 'required|numeric|min:0',
            'status'        => 'required|in:pending,completed,failed',
        ]);

        $previousStatus = $transaction->status;

        $transaction->update($request->only([
            'customer_name', 'description', 'amount', 'status'
        ]));

        // If status changed TO completed, save to reports table
        if ($request->status === 'completed' && $previousStatus !== 'completed') {
            Report::updateOrCreate(
                ['transaction_id' => $transaction->id],
                [
                    'transaction_number' => $transaction->transaction_number,
                    'customer_name'      => $transaction->customer_name,
                    'description'        => $transaction->description,
                    'amount'             => $transaction->amount,
                    'completed_at'       => now(),
                ]
            );
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction updated successfully.');
    }

    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction deleted successfully.');
    }
}