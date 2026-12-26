<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
 public function up(): void { Schema::create('exam_sections', function (Blueprint $table) {
  $table->id(); $table->foreignId('test_id')->constrained('exam_tests')->cascadeOnDelete();
  $table->string('module',20); $table->string('title',190); $table->unsignedTinyInteger('sort_order')->default(1);
  $table->longText('content_markdown'); $table->json('question_numbers'); $table->unsignedSmallInteger('question_count')->default(0);
  $table->unsignedInteger('time_limit_seconds')->nullable(); $table->timestamps(); $table->unique(['test_id','module']);
 }); }
 public function down(): void { Schema::dropIfExists('exam_sections'); }
};
