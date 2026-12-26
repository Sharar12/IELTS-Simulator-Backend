<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IeltsTest extends Model {
    protected $fillable = ['title', 'slug', 'book_number', 'test_number', 'exam_type', 'duration_minutes'];
    public function sections(): HasMany {
        return $this->hasMany(TestSection::class, 'test_id')->orderBy('sort_order');
    }
}
