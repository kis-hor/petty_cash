<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'fiscal_year_id',
        'category_id',
        'transaction_date_ad',
        'transaction_date_bs',
        'transaction_type',
        'particulars',
        'pan_bill_no',
        'est_bill_no',
        'amount',
        'balance',
        'created_by'
    ];

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function fiscalYear()
    {
        return $this->belongsTo(FiscalYear::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scope for multi-company filtering
    public function scopeForCompany($query, $company_id)
    {
        return $query->where('company_id', $company_id);
    }
}
