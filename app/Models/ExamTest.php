<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamTest extends Model
{
    protected $fillable = ['title','series','book_number','test_number','source_filename','source_checksum','source_markdown','modules','total_questions'];
    protected $casts = ['modules' => 'array'];
    protected $hidden = ['source_markdown', 'source_checksum'];
    public function sections(): HasMany { return $this->hasMany(ExamSection::class, 'test_id')->orderBy('sort_order'); }
    public function attempts(): HasMany { return $this->hasMany(Attempt::class, 'test_id'); }
}
