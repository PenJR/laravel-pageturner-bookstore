<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiRecommendationLog extends Model
{
    protected $table = 'ai_recommendation_logs';
    protected $fillable = ['user_id','query','results','provider_used'];
    protected $casts = ['results' => 'array'];
}
