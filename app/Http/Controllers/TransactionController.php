<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\FiscalYear;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // Show transaction list
    public function index(Request $request)
    {
        $company_id = Auth::user()->company_id;

        $query = Transaction::with('category', 'fiscalYear')
            ->forCompany($company_id);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('particulars', 'like', "%{$search}%")
                    ->orWhere('pan_bill_no', 'like', "%{$search}%")
                    ->orWhere('est_bill_no', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Type filter
        if ($request->filled('type')) {
            $query->where('transaction_type', $request->type);
        }

        $transactions = $query->orderBy('transaction_date_ad', 'desc')
            ->paginate(20)
            ->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    // Show add form
    public function create()
    {
        $company_id = Auth::user()->company_id;

        $categories = Category::where('company_id', $company_id)
            ->where('is_active', 1)
            ->get();

        $fiscal_years = FiscalYear::where('company_id', $company_id)
            ->where('is_active', 1)
            ->get();

        return view('transactions.create', compact('categories', 'fiscal_years'));
    }

    // Store transaction
    public function store(Request $request)
    {
        $request->validate([
            'fiscal_year_id' => 'required|exists:fiscal_years,id',
            'category_id' => 'required|exists:categories,id',
            'transaction_date_ad' => 'required|date',
            'transaction_type' => 'required|in:debit,credit',
            'particulars' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $company_id = Auth::user()->company_id;

        // Get last balance for this fiscal year
        $lastTransaction = Transaction::where('company_id', $company_id)
            ->where('fiscal_year_id', $request->fiscal_year_id)
            ->orderBy('transaction_date_ad', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        $lastBalance = $lastTransaction ? $lastTransaction->balance : $lastTransaction?->fiscalYear?->opening_balance ?? 0;

        $amount = $request->amount;
        $balance = $request->transaction_type === 'debit'
            ? $lastBalance - $amount
            : $lastBalance + $amount;

        Transaction::create([
            'company_id' => $company_id,
            'fiscal_year_id' => $request->fiscal_year_id,
            'category_id' => $request->category_id,
            'transaction_date_ad' => $request->transaction_date_ad,
            'transaction_date_bs' => $request->transaction_date_bs,
            'transaction_type' => $request->transaction_type,
            'particulars' => $request->particulars,
            'pan_bill_no' => $request->pan_bill_no,
            'est_bill_no' => $request->est_bill_no,
            'amount' => $amount,
            'balance' => $balance,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaction added successfully.');
    }

    // Show edit form
    public function edit(Transaction $transaction)
    {
        $this->authorizeCompany($transaction);

        $company_id = Auth::user()->company_id;

        $categories = Category::where('company_id', $company_id)
            ->where('is_active', 1)
            ->get();

        $fiscal_years = FiscalYear::where('company_id', $company_id)
            ->where('is_active', 1)
            ->get();

        return view('transactions.edit', compact('transaction', 'categories', 'fiscal_years'));
    }

    // Update transaction
    public function update(Request $request, Transaction $transaction)
    {
        $this->authorizeCompany($transaction);

        $request->validate([
            'fiscal_year_id' => 'required|exists:fiscal_years,id',
            'category_id' => 'required|exists:categories,id',
            'transaction_date_ad' => 'required|date',
            'transaction_type' => 'required|in:debit,credit',
            'particulars' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $transaction->update([
            'fiscal_year_id' => $request->fiscal_year_id,
            'category_id' => $request->category_id,
            'transaction_date_ad' => $request->transaction_date_ad,
            'transaction_date_bs' => $request->transaction_date_bs,
            'transaction_type' => $request->transaction_type,
            'particulars' => $request->particulars,
            'pan_bill_no' => $request->pan_bill_no,
            'est_bill_no' => $request->est_bill_no,
            'amount' => $request->amount,
        ]);

        // Recalculate balances for this fiscal year after this transaction
        $this->recalculateBalances($transaction->fiscal_year_id, $transaction->company_id);

        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    // Delete transaction
    public function destroy(Transaction $transaction)
    {
        $this->authorizeCompany($transaction);

        $fiscal_year_id = $transaction->fiscal_year_id;
        $company_id = $transaction->company_id;

        $transaction->delete();

        // Recalculate balances after deletion
        $this->recalculateBalances($fiscal_year_id, $company_id);

        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }

    // Ensure transaction belongs to logged-in company
    private function authorizeCompany(Transaction $transaction)
    {
        if ($transaction->company_id !== Auth::user()->company_id) {
            abort(403, 'Unauthorized action.');
        }
    }

    // Recalculate balances for all transactions in a fiscal year
    private function recalculateBalances($fiscal_year_id, $company_id)
    {
        $fiscalYear = FiscalYear::find($fiscal_year_id);
        $balance = $fiscalYear->opening_balance;

        $transactions = Transaction::where('company_id', $company_id)
            ->where('fiscal_year_id', $fiscal_year_id)
            ->orderBy('transaction_date_ad', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        foreach ($transactions as $transaction) {
            $balance = $transaction->transaction_type === 'debit'
                ? $balance - $transaction->amount
                : $balance + $transaction->amount;

            $transaction->balance = $balance;
            $transaction->save();
        }
    }
}
