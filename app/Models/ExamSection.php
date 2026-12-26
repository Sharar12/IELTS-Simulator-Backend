<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamSection extends Model
{
    protected $fillable = ['test_id','module','title','sort_order','content_markdown','question_numbers','question_count','time_limit_seconds'];
    protected $casts = ['question_numbers' => 'array'];
    public function test(): BelongsTo { return $this->belongsTo(ExamTest::class, 'test_id'); }
    public function answers(): HasMany { return $this->hasMany(AttemptAnswer::class, 'section_id'); }
}
