<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AiMessage extends Model
{
    use SoftDeletes;

    protected $fillable = ['conversation_id','user_id','role','content','response_meta','processed'];

    protected $casts = ['response_meta' => 'array', 'processed' => 'boolean'];

    public function conversation()
    {
        return $this->belongsTo(AiConversation::class, 'conversation_id');
    }
}
