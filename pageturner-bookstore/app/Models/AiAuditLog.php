<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiAuditLog extends Model
{
    protected $fillable = ['ai_message_id','action','notes','context'];
    protected $casts = ['context' => 'array'];
}
