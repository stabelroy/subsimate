<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'message',
        'read_at',
        'project_id',
        'opportunity_id',
    ];

    protected $casts = [
        'read_at' => 'datetime',
    ];
}
