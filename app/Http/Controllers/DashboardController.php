<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\FiscalYear;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $company_id = Auth::user()->company_id;

        // Get active fiscal year
        $activeFiscalYear = FiscalYear::where('company_id', $company_id)
            ->where('is_active', 1)
            ->first();

        // Get latest transaction to show current balance
        $latestTransaction = Transaction::where('company_id', $company_id)
            ->when($activeFiscalYear, function ($query) use ($activeFiscalYear) {
                return $query->where('fiscal_year_id', $activeFiscalYear->id);
            })
            ->orderBy('transaction_date_ad', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        $currentBalance = $latestTransaction ? $latestTransaction->balance : ($activeFiscalYear->opening_balance ?? 0);

        // Calculate totals for active fiscal year
        $totalIncome = Transaction::where('company_id', $company_id)
            ->when($activeFiscalYear, function ($query) use ($activeFiscalYear) {
                return $query->where('fiscal_year_id', $activeFiscalYear->id);
            })
            ->where('transaction_type', 'credit')
            ->sum('amount');

        $totalExpenses = Transaction::where('company_id', $company_id)
            ->when($activeFiscalYear, function ($query) use ($activeFiscalYear) {
                return $query->where('fiscal_year_id', $activeFiscalYear->id);
            })
            ->where('transaction_type', 'debit')
            ->sum('amount');

        // Recent transactions (last 10)
        $recentTransactions = Transaction::with('category')
            ->where('company_id', $company_id)
            ->orderBy('transaction_date_ad', 'desc')
            ->orderBy('id', 'desc')
            ->limit(10)
            ->get();

        // Category-wise expenses for active fiscal year
        $categoryExpenses = Transaction::select('category_id', DB::raw('SUM(amount) as total'))
            ->where('company_id', $company_id)
            ->where('transaction_type', 'debit')
            ->when($activeFiscalYear, function ($query) use ($activeFiscalYear) {
                return $query->where('fiscal_year_id', $activeFiscalYear->id);
            })
            ->groupBy('category_id')
            ->with('category')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Monthly trend for current year (last 6 months)
        $monthlyData = Transaction::select(
            DB::raw('DATE_FORMAT(transaction_date_ad, "%Y-%m") as month'),
            DB::raw('SUM(CASE WHEN transaction_type = "credit" THEN amount ELSE 0 END) as income'),
            DB::raw('SUM(CASE WHEN transaction_type = "debit" THEN amount ELSE 0 END) as expense')
        )
            ->where('company_id', $company_id)
            ->where('transaction_date_ad', '>=', Carbon::now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Total transactions count
        $totalTransactions = Transaction::where('company_id', $company_id)
            ->when($activeFiscalYear, function ($query) use ($activeFiscalYear) {
                return $query->where('fiscal_year_id', $activeFiscalYear->id);
            })
            ->count();

        return view('dashboard', compact(
            'currentBalance',
            'totalIncome',
            'totalExpenses',
            'recentTransactions',
            'categoryExpenses',
            'monthlyData',
            'totalTransactions',
            'activeFiscalYear'
        ));
    }
}
