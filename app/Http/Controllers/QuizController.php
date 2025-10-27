<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Result;

class QuizController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return "Quiz Index Page";
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Review the quiz results.
     */
    public function review($quizId)
    {
        $quiz = Quiz::with('questions')->findOrFail($quizId);
        $user = auth()->user();

        // Get the latest attempt for this quiz by the user
        $attempt = \App\Models\QuizAttempt::with('user')->where('user_id', $user->id)
            ->where('quiz_id', $quizId)
            ->latest()
            ->first();

        if (!$attempt) {
            return redirect()->route('quizzes.show', $quizId)->with('error', 'No attempt found for this quiz.');
        }

        // Get the result for this attempt (answers are stored as JSON)
        $result = Result::where('quiz_attempt_id', $attempt->id)->first();

        // Prepare data for the view
        $questions = $quiz->questions;
        $answers = $result ? json_decode($result->answers, true) : [];
        $answersById = [];

        foreach ($questions as $question) {
            $answersById[$question->id] = $answers[$question->question_text] ?? null;
        }

        return view('user.review', compact('quiz', 'attempt', 'questions', 'answersById'));
    }
}
