<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\QuizController as AdminQuizController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\QuestionImportExportController;
use App\Http\Controllers\QuizPlayController;
use App\Http\Controllers\QuizController as UserQuizController;
use App\Models\QuizAttempt;
use App\Models\Quiz;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public home page
Route::get('/', function () {
    return view('welcome');
});

// Shared dashboard for both roles (redirect logic)
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes (for all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Admins only)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Admin Dashboard
    Route::get('/dashboard', function () {
        $totalQuizzes = \App\Models\Quiz::count();
        $totalUsers = \App\Models\User::count();
        $totalAttempts = \App\Models\QuizAttempt::count();
        $averageScore = \App\Models\QuizAttempt::avg('percentage') ?? 0;
        $mostAttemptedQuiz = \App\Models\QuizAttempt::select('quiz_id', \Illuminate\Support\Facades\DB::raw('count(*) as attempts'))
            ->groupBy('quiz_id')
            ->orderBy('attempts', 'desc')
            ->first();
        $highestPerformer = \App\Models\QuizAttempt::with('user')
            ->orderBy('percentage', 'desc')
            ->first();

        $mostAttemptedQuizName = $mostAttemptedQuiz ? \App\Models\Quiz::find($mostAttemptedQuiz->quiz_id)->title : 'N/A';
        $highestPerformerName = $highestPerformer ? $highestPerformer->user->name . ' – ' . $highestPerformer->percentage . '%' : 'N/A';

        return view('admin.dashboard', compact(
            'totalQuizzes',
            'totalUsers',
            'totalAttempts',
            'averageScore',
            'mostAttemptedQuizName',
            'highestPerformerName'
        ));
    })->name('dashboard');

    // Quiz & Question Management
    Route::resource('quizzes', AdminQuizController::class);
    Route::resource('questions', QuestionController::class);

    // Question Import/Export
    Route::get('/questions/export', [QuestionImportExportController::class, 'export'])->name('questions.export');
    Route::post('/questions/import', [QuestionImportExportController::class, 'import'])->name('questions.import');
    Route::get('/questions/sample', [QuestionImportExportController::class, 'sample'])->name('questions.sample');

    // User Management
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::get('users/{user}/attempts', [\App\Http\Controllers\Admin\UserController::class, 'getAttempts'])->name('users.attempts');
    Route::delete('users/{user}/attempts/{attempt}', [\App\Http\Controllers\Admin\UserController::class, 'resetAttempt'])->name('users.resetAttempt');

    // Results Management
    Route::resource('results', \App\Http\Controllers\Admin\ResultController::class)->only(['index', 'destroy']);
});

/*
|--------------------------------------------------------------------------
| USER ROUTES (For normal users)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // User Dashboard
    Route::get('/user/dashboard', function () {
        $userId = Auth::id();

        $totalQuizzes = QuizAttempt::where('user_id', $userId)->count();
        $averageScore = round(QuizAttempt::where('user_id', $userId)->avg('percentage') ?? 0, 2);
        $passedCount = QuizAttempt::where('user_id', $userId)->where('percentage', '>=', 50)->count();
        $failedCount = QuizAttempt::where('user_id', $userId)->where('percentage', '<', 50)->count();

        $completedQuizIds = QuizAttempt::where('user_id', $userId)->pluck('quiz_id');
        $availableQuizzes = Quiz::whereNotIn('id', $completedQuizIds)->count();

        $recentAttempts = QuizAttempt::where('user_id', $userId)
            ->with('quiz')
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact('totalQuizzes', 'averageScore', 'passedCount', 'failedCount', 'availableQuizzes', 'recentAttempts'));
    })->name('user.dashboard');

    // Quiz routes
    Route::get('/quizzes', [QuizPlayController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{quiz}', [QuizPlayController::class, 'show'])->name('quizzes.show');
    Route::get('/quizzes/{quiz}/play', [QuizPlayController::class, 'play'])->name('quizzes.play');
    Route::post('/quizzes/{quiz}/submit', [QuizPlayController::class, 'submit'])->name('quizzes.submit');
    Route::get('/quizzes/{quiz}/review', [UserQuizController::class, 'review'])->name('quizzes.review');
    Route::get('/history', [QuizPlayController::class, 'history'])->name('quizzes.history');

    // Additional user routes
    Route::get('/user/quizzes', [QuizPlayController::class, 'index'])->name('user.quizzes');
    Route::get('/user/history', [QuizPlayController::class, 'history'])->name('user.history');

});

require __DIR__.'/auth.php';
