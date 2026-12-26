<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attempt;
use App\Models\ExamSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AttemptController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'test_id' => ['required','integer','exists:exam_tests,id'],
            'mode' => ['sometimes','in:practice,full'],
            'candidate_name' => ['nullable','string','max:120'],
        ]);
        $attempt = Attempt::create([
            'test_id' => $data['test_id'], 'mode' => $data['mode'] ?? 'practice',
            'candidate_name' => $data['candidate_name'] ?? null, 'status' => 'in_progress', 'started_at' => now(),
        ]);
        return response()->json(['data' => $attempt->load(['test.sections','answers'])], 201);
    }

    public function show(Attempt $attempt)
    {
        return response()->json(['data' => $attempt->load(['test.sections','answers'])]);
    }

    public function saveAnswers(Request $request, Attempt $attempt)
    {
        if ($attempt->status === 'submitted') {
            throw ValidationException::withMessages(['attempt' => 'This attempt has already been submitted.']);
        }
        $data = $request->validate([
            'answers' => ['required','array','max:250'],
            'answers.*.section_id' => ['required','integer'],
            'answers.*.question_number' => ['required','integer','min:1','max:100'],
            'answers.*.answer' => ['nullable','string','max:100000'],
            'answers.*.notes' => ['nullable','string','max:5000'],
            'answers.*.is_flagged' => ['sometimes','boolean'],
        ]);
        DB::transaction(function () use ($attempt, $data) {
            foreach ($data['answers'] as $item) {
                $section = ExamSection::query()->where('id', $item['section_id'])->where('test_id', $attempt->test_id)->first();
                if (!$section) throw ValidationException::withMessages(['answers' => 'One or more answer sections do not belong to this test.']);
                $attempt->answers()->updateOrCreate(
                    ['section_id' => $section->id, 'question_number' => $item['question_number']],
                    ['answer' => $item['answer'] ?? null, 'notes' => $item['notes'] ?? null, 'is_flagged' => $item['is_flagged'] ?? false]
                );
            }
        });
        return response()->json(['message' => 'Progress saved.', 'data' => $attempt->answers()->get()]);
    }

    public function uploadRecording(Request $request, Attempt $attempt)
    {
        if ($attempt->status === 'submitted') throw ValidationException::withMessages(['attempt' => 'This attempt has already been submitted.']);
        $data = $request->validate([
            'section_id' => ['required','integer'], 'question_number' => ['required','integer','min:1','max:100'],
            'recording' => ['required','file','mimes:webm,mp3,wav,m4a,ogg','max:51200'],
        ]);
        $section = ExamSection::query()->where('id', $data['section_id'])->where('test_id', $attempt->test_id)->where('module','speaking')->firstOrFail();
        $path = $request->file('recording')->store('recordings/'.$attempt->id, 'public');
        $answer = $attempt->answers()->updateOrCreate(
            ['section_id' => $section->id, 'question_number' => $data['question_number']],
            ['recording_path' => $path]
        );
        return response()->json(['message' => 'Recording uploaded.', 'data' => $answer]);
    }

    public function submit(Attempt $attempt)
    {
        if ($attempt->status !== 'submitted') {
            $attempt->update(['status' => 'submitted','submitted_at' => now(),'elapsed_seconds' => max(0, $attempt->started_at->diffInSeconds(now()))]);
        }
        return response()->json(['message' => 'Attempt submitted. This source collection does not include a complete answer key, so objective answers are stored for review rather than automatically scored.', 'data' => $attempt->load(['test.sections','answers'])]);
    }
}
