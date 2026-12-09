<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Batch extends Model
{
    protected $table = 'batches';
    protected $fillable = ['medicine_id', 'batch_number', 'quantity', 'expiry_date'];
    protected $casts = [
        'expiry_date' => 'date',
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    public function getAvailableStock()
    {
        return $this->quantity;
    }

    public function isExpired()
    {
        return $this->expiry_date < now();
    }




}
