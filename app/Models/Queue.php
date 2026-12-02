<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    protected $fillable = [
        'queue_number',
        'status',
        'admin_id',
        'called_at',
    ];

    public function admin(){
        return $this->belongsTo(User::class, 'admin_id');
    }
}
