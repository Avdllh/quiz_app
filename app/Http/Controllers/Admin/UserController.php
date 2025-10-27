<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::withCount('quizAttempts')
            ->with(['quizAttempts' => function ($query) {
                $query->selectRaw('user_id, AVG(percentage) as avg_score')
                    ->groupBy('user_id');
            }])
            ->get()
            ->map(function ($user) {
                $user->avg_score = $user->quizAttempts->first()->avg_score ?? 0;
                return $user;
            });

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
        $user = User::with('quizAttempts.quiz')->findOrFail($id);
        return view('admin.users.show', compact('user'));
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
        $user = User::findOrFail($id);

        // if ($request->has('promote')) {
        //     $user->role = 'admin';
        //     $user->save();
        //     return redirect()->back()->with('success', 'User promoted to admin.');
        // }

        // if ($request->has('demote')) {
        //     $user->role = 'user';
        //     $user->save();
        //     return redirect()->back()->with('success', 'User demoted to user.');
        // }

        if ($request->has('reset_attempts')) {
            QuizAttempt::where('user_id', $id)->delete();
            \App\Models\Result::where('user_id', $id)->delete();
            return redirect()->back()->with('success', 'User attempts reset.');
        }

        if ($request->has('deactivate')) {
            // Prevent deletion of admin users
            if ($user->role === 'admin') {
                return redirect()->back()->with('error', 'Cannot delete admin users.');
            }
            $user->delete();
            return redirect()->route('admin.users.index')->with('success', 'User deactivated.');
        }

        return redirect()->back();
    }

    /**
     * Get user attempts for modal.
     */
    public function getAttempts(string $id)
    {
        $user = User::findOrFail($id);
        $attempts = QuizAttempt::with('quiz')->where('user_id', $id)->get();

        return response()->json($attempts);
    }

    /**
     * Allow admin to reset a specific quiz attempt for a user.
     */
    public function resetAttempt(Request $request, $userId, $attemptId)
    {
        $attempt = QuizAttempt::where('user_id', $userId)->where('id', $attemptId)->firstOrFail();
        $attempt->delete();

        // Also delete associated result
        \App\Models\Result::where('quiz_attempt_id', $attemptId)->delete();

        return redirect()->back()->with('success', 'Quiz attempt reset successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
