<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ielts_tests', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->integer('book_number')->nullable();
            $table->integer('test_number')->nullable();
            $table->enum('exam_type', ['Academic', 'General Training'])->default('Academic');
            $table->integer('duration_minutes')->default(165);
            $table->timestamps();
            $table->index(['book_number', 'test_number']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('ielts_tests');
    }
};
