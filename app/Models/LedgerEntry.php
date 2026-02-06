<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Models\Transaction;
use App\Models\User;

class LedgerEntry extends Model
{
    use HasFactory, HasUuids;

    protected $primaryKey = 'entry_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'tx_id',
        'user_id',
        'account',
        'debit',
        'credit',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'tx_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
