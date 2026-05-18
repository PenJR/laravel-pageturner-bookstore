<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackupLog extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'status',
        'output',
        'file_path',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
