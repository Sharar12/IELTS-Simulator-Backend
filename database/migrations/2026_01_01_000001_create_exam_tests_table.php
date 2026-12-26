<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
 public function up(): void { Schema::create('exam_tests', function (Blueprint $table) {
  $table->id(); $table->string('title',190); $table->string('series',100);
  $table->unsignedSmallInteger('book_number'); $table->unsignedTinyInteger('test_number');
  $table->string('source_filename')->unique(); $table->char('source_checksum',64);
  $table->longText('source_markdown'); $table->json('modules'); $table->unsignedSmallInteger('total_questions')->default(0);
  $table->timestamps(); $table->index(['book_number','test_number']);
 }); }
 public function down(): void { Schema::dropIfExists('exam_tests'); }
};
