<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestSection extends Model {
    protected $fillable = ['test_id', 'section_type', 'title', 'duration_minutes', 'content_markdown', 'sort_order'];
    public function test(): BelongsTo {
        return $this->belongsTo(IeltsTest::class, 'test_id');
    }
}
