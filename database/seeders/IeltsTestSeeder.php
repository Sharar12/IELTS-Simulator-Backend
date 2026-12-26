<?php

namespace Database\Seeders;

use App\Models\ExamTest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class IeltsTestSeeder extends Seeder
{
    public function run(): void
    {
        $path = __DIR__.'/data/ielts-tests.json';
        if (!is_file($path)) throw new RuntimeException('IELTS source data file not found: '.$path);
        $records = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        foreach ($records as $record) {
            DB::transaction(function () use ($record) {
                $test = ExamTest::updateOrCreate(['source_filename' => $record['source_filename']], [
                    'title' => $record['title'], 'series' => $record['series'],
                    'book_number' => $record['book_number'], 'test_number' => $record['test_number'],
                    'source_checksum' => $record['source_checksum'], 'source_markdown' => $record['source_markdown'],
                    'modules' => $record['modules'], 'total_questions' => $record['total_questions'],
                ]);
                $test->sections()->delete();
                foreach ($record['sections'] as $section) {
                    $test->sections()->create($section);
                }
            });
        }
    }
}
