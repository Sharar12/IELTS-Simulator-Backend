<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttemptAnswer extends Model
{
    protected $fillable = ['attempt_id','section_id','question_number','answer','notes','is_flagged','recording_path'];
    protected $casts = ['is_flagged' => 'boolean'];
    public function attempt(): BelongsTo { return $this->belongsTo(Attempt::class, 'attempt_id'); }
    public function section(): BelongsTo { return $this->belongsTo(ExamSection::class, 'section_id'); }
}
