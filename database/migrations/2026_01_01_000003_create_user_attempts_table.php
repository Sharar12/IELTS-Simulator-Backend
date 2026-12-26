<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('user_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('test_id')->constrained('ielts_tests')->cascadeOnDelete();
            $table->enum('section_type', ['listening', 'reading', 'writing', 'speaking', 'full'])->default('full');
            $table->longText('answers_json')->nullable();
            $table->decimal('band_score', 2, 1)->nullable();
            $table->unsignedInteger('time_spent_seconds')->default(0);
            $table->enum('status', ['in_progress', 'completed'])->default('in_progress');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('user_attempts');
    }
};
