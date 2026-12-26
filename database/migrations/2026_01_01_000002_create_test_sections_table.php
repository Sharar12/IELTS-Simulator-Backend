<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('test_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')->constrained('ielts_tests')->cascadeOnDelete();
            $table->enum('section_type', ['listening', 'reading', 'writing', 'speaking']);
            $table->string('title', 100);
            $table->integer('duration_minutes');
            $table->longText('content_markdown');
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->timestamps();
            $table->unique(['test_id', 'section_type']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('test_sections');
    }
};
