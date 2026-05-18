<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiEmbedding extends Model
{
    protected $fillable = ['embeddable_type','embeddable_id','vector'];
    protected $casts = ['vector' => 'array'];

    public function embeddable()
    {
        return $this->morphTo();
    }
}
