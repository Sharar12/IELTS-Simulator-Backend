<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class UserAttempt extends Model {
    protected $fillable = ['user_id', 'test_id', 'section_type', 'answers_json', 'band_score', 'time_spent_seconds', 'status', 'started_at', 'completed_at'];
    protected $casts = ['answers_json' => 'array', 'completed_at' => 'datetime', 'started_at' => 'datetime'];
}
