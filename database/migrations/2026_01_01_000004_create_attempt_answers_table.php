<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
 public function up(): void { Schema::create('attempt_answers', function (Blueprint $table) {
  $table->id(); $table->foreignId('attempt_id')->constrained('attempts')->cascadeOnDelete();
  $table->foreignId('section_id')->constrained('exam_sections')->cascadeOnDelete();
  $table->unsignedSmallInteger('question_number'); $table->longText('answer')->nullable(); $table->text('notes')->nullable();
  $table->boolean('is_flagged')->default(false); $table->string('recording_path',500)->nullable();
  $table->timestamps(); $table->unique(['attempt_id','section_id','question_number']);
 }); }
 public function down(): void { Schema::dropIfExists('attempt_answers'); }
};
