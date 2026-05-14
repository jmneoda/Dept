<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_number',
        'customer_name',
        'description',
        'amount',
        'status',
    ];

    public static function generateNumber(): string
    {
        return 'TXN-' . strtoupper(uniqid());
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'pending'    => 'bg-yellow-100 text-yellow-800',
            'completed'  => 'bg-green-100 text-green-800',
            'failed'  => 'bg-red-100 text-red-800',
            default      => 'bg-gray-100 text-gray-800',
        };
    }
}