<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
 public function up(): void { Schema::create('attempts', function (Blueprint $table) {
  $table->id(); $table->foreignId('test_id')->constrained('exam_tests')->cascadeOnDelete();
  $table->string('candidate_name',120)->nullable(); $table->enum('mode',['practice','full'])->default('practice');
  $table->enum('status',['in_progress','submitted'])->default('in_progress');
  $table->timestamp('started_at'); $table->timestamp('submitted_at')->nullable(); $table->unsignedInteger('elapsed_seconds')->nullable();
  $table->timestamps(); $table->index(['test_id','status']);
 }); }
 public function down(): void { Schema::dropIfExists('attempts'); }
};
