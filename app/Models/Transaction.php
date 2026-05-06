<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'type',
        'amount',
        'note',
        'date'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function getFormattedAmountAttribute()
    {
        return number_format($this->amount, 0, ',', '.');
    }

    // RELATION
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // SCOPE
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeIncome($query)
    {
        return $query->where('type', 'income');
    }

    public function scopeExpense($query)
    {
        return $query->where('type', 'expense');
    }

    // HELPER
    public static function totalIncome($userId)
    {
        return self::forUser($userId)->income()->sum('amount');
    }

    public static function totalExpense($userId)
    {
        return self::forUser($userId)->expense()->sum('amount');
    }

    public static function balance($userId)
    {
        return self::totalIncome($userId) - self::totalExpense($userId);
    }
}
