<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Result;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizPlayController extends Controller
{
    // Show all quizzes available to play
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $completedQuizIds = $user->quizAttempts()->pluck('quiz_id');

        $quizzes = Quiz::whereNotIn('id', $completedQuizIds)->get();

        return view('user.quizzes', compact('quizzes'));
    }

    // Show quiz details and start page
    public function show(Quiz $quiz)
    {
        return view('user.show', compact('quiz'));
    }

    // Display the questions to the user
    public function play(Quiz $quiz)
    {
        $questions = $quiz->questions;

        return view('user.play', compact('quiz', 'questions'));
    }

    // Handle submission of quiz answers
    public function submit(Request $request, Quiz $quiz)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $questions = $quiz->questions;
        $score = 0;
        $answers = [];

        foreach ($questions as $question) {
            $userAnswer = $request->input('answers.' . $question->id);
            $answers[$question->question_text] = $userAnswer;

            if (
                $userAnswer &&
                strtolower(trim($userAnswer)) === strtolower(trim($question->correct_answer))
            ) {
                $score++;
            }
        }

        $total = $questions->count();
        $percentage = $total > 0 ? round(($score / $total) * 100, 2) : 0;

        // Save attempt first to get the ID
        $attempt = QuizAttempt::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'score' => $score,
            'total' => $total,
            'percentage' => $percentage,
        ]);

        // Save result to database with quiz_attempt_id
        Result::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'quiz_attempt_id' => $attempt->id,
            'score' => $percentage,
            'answers' => json_encode($answers),
        ]);

        return view('user.result', compact('quiz', 'score', 'total', 'percentage'));
    }

    // Show user quiz history
    public function history()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $attempts = $user
            ->quizAttempts()
            ->with('quiz')
            ->latest()
            ->get();

        return view('user.history', compact('attempts'));
    }
}
