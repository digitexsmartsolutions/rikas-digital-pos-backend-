<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\ActivityLog\Traits\LogsActivity;
use Spatie\ActivityLog\LogOptions;

class Payment extends Model
{
    use LogsActivity;

    protected $fillable = [
        'sale_id',
        'method',
        'amount',
        'reference',
        'status',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('payment_activity')
            ->logAll();
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}
