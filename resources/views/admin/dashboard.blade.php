<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>

    </x-slot>

    <div class="py-12">
        <div class="sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class=" max-w-7xl p-6 text-gray-900">

                    <p class="mb-6">Welcome, {{ auth()->user()->name }} </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="bg-blue-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-blue-800 mb-2">Total Quizzes</h3>
                            <p class="text-3xl font-bold text-blue-600">{{ $totalQuizzes }}</p>
                        </div>

                        <div class="bg-green-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-green-800 mb-2">Total Users</h3>
                            <p class="text-3xl font-bold text-green-600">{{ $totalUsers }}</p>
                        </div>

                        <div class="bg-purple-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-purple-800 mb-2">Total Attempts</h3>
                            <p class="text-3xl font-bold text-purple-600">{{ number_format($totalAttempts) }}</p>
                        </div>

                        <div class="bg-yellow-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-yellow-800 mb-2">Average Score</h3>
                            <p class="text-3xl font-bold text-yellow-600">{{ number_format($averageScore, 1) }}%</p>
                        </div>

                        <div class="bg-red-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-red-800 mb-2">Most Attempted Quiz</h3>
                            <p class="text-lg font-medium text-red-600">{{ $mostAttemptedQuizName }}</p>
                        </div>

                        <div class="bg-indigo-50 p-6 rounded-lg">
                            <h3 class="text-lg font-semibold text-indigo-800 mb-2">Highest Performer</h3>
                            <p class="text-lg font-medium text-indigo-600">{{ $highestPerformerName }}</p>
                        </div>
                    </div>

                    <div class="mt-8">
                        <a href="{{ route('admin.results.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition">
                            View All Results
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>