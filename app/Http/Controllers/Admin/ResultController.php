<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuizAttempt;
use App\Models\Result;

class ResultController extends Controller
{
    /**
     * Display a listing of all quiz results.
     */
    public function index()
    {
        $recentAttempts = QuizAttempt::with(['quiz', 'user'])
            ->latest()
            ->paginate(20);

        return view('admin.results.result', compact('recentAttempts'));
    }

    /**
     * Remove the specified result from storage.
     */
    public function destroy($id)
    {
        $attempt = QuizAttempt::findOrFail($id);
        $attempt->delete();

        // Also delete associated result
        Result::where('quiz_attempt_id', $id)->delete();

        return redirect()->back()->with('success', 'Result deleted successfully.');
    }
}
