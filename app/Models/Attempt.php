<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attempt extends Model
{
    protected $fillable = ['test_id','candidate_name','mode','status','started_at','submitted_at','elapsed_seconds'];
    protected $casts = ['started_at' => 'datetime','submitted_at' => 'datetime'];
    public function test(): BelongsTo { return $this->belongsTo(ExamTest::class, 'test_id'); }
    public function answers(): HasMany { return $this->hasMany(AttemptAnswer::class, 'attempt_id'); }
}
