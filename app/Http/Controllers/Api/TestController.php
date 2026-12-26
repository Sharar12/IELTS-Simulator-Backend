<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExamTest;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'book' => ['sometimes','integer','min:1','max:99'],
            'module' => ['sometimes','string','in:listening,reading,writing,speaking'],
            'q' => ['sometimes','string','max:120'],
        ]);
        $query = ExamTest::query()->with('sections:id,test_id,module,title,sort_order,question_count,question_numbers,time_limit_seconds');
        if (!empty($validated['book'])) $query->where('book_number', $validated['book']);
        if (!empty($validated['module'])) $query->whereHas('sections', fn ($q) => $q->where('module', $validated['module']));
        if (!empty($validated['q'])) $query->where('title', 'like', '%'.$validated['q'].'%');
        $tests = $query->orderBy('book_number')->orderBy('test_number')->get();
        return response()->json(['data' => $tests]);
    }

    public function show(ExamTest $test)
    {
        $test->load('sections');
        return response()->json(['data' => $test]);
    }
}
