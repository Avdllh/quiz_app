<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\QuestionStoreRequest;
use App\Http\Requests\QuestionUpdateRequest;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Question::with('quiz');

        // Search
        if ($request->has('search') && !empty($request->search)) {
            $query->where('question_text', 'like', '%' . $request->search . '%');
        }

        // Filter by quiz
        if ($request->has('quiz_id') && !empty($request->quiz_id)) {
            $query->where('quiz_id', $request->quiz_id);
        }

        // Filter by type
        if ($request->has('type') && !empty($request->type)) {
            $query->where('question_type', $request->type);
        }

        $questions = $query->orderBy('order')->paginate(10);

        $quizzes = Quiz::all(); // For filter dropdown

        return view('admin.questions.index', compact('questions', 'quizzes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.questions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(QuestionStoreRequest $request)
    {
        $validated = $request->validate([
            'quiz_id' => 'required|integer|exists:quizzes,id',
            'question_text' => 'required|string|max:255',
            'question_type' => 'required|in:multiple_choice,true_false',
        ]);

        if ($request->question_type === 'multiple_choice') {
            $options = $request->input('options');
            $correctIndex = $request->input('correct_option');
            $validated['options'] = $options;
            $validated['correct_answer'] = $options[$correctIndex] ?? null;
        } else {
            $validated['options'] = ['True', 'False'];
            $validated['correct_answer'] = $request->input('correct_option_tf');
        }

        $validated['order'] = Question::where('quiz_id', $validated['quiz_id'])->max('order') + 1;

        Question::create($validated);

        return redirect()->route('admin.questions.index')->with('success', 'Question created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $question = Question::with('quiz')->findOrFail($id);
        return view('admin.questions.edit', compact('question'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(QuestionUpdateRequest $request, Question $question)
    {
        $validated = $request->validate([
            'question_text' => 'required|string|max:255',
            'question_type' => 'required|in:multiple_choice,true_false',
            'order' => 'nullable|integer|min:0',
        ]);

        if ($request->question_type === 'multiple_choice') {
            $options = $request->input('options');
            $correctIndex = $request->input('correct_option');
            $validated['options'] = $options;
            $validated['correct_answer'] = $options[$correctIndex] ?? null;
        } else {
            $validated['options'] = ['True', 'False'];
            $validated['correct_answer'] = $request->input('correct_option_tf');
        }

        $question->update($validated);

        return redirect()->route('admin.questions.index')->with('success', 'Question updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return redirect()->route('admin.questions.index')->with('success', 'Question deleted successfully.');
    }
}
