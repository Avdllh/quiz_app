<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Dashboard') }}
        </h2>
    </x-slot>


    <div class="py-8 px-6 bg-gradient-to-b from-blue-50 to-white min-h-[85vh]">
        <div class="max-w-6xl mx-auto space-y-8">

            <!-- Welcome Message -->
            <div class="text-center">
                <h1 class="text-2xl font-bold text-gray-800">
                    Welcome back, {{ Auth::user()->name }}
                </h1>
                <p class="text-gray-600 text-sm">Here’s a summary of your quiz performance.</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <div class="bg-blue-50 border border-blue-100 p-4 rounded-lg text-center shadow-sm">
                    <h3 class="text-2xl font-bold text-blue-700">{{ $totalQuizzes ?? 0 }}</h3>
                    <p class="text-sm text-gray-600">Total Taken</p>
                </div>

                <div class="bg-purple-50 border border-purple-100 p-4 rounded-lg text-center shadow-sm">
                    <h3 class="text-2xl font-bold text-purple-700">{{ $availableQuizzes ?? 0 }}</h3>
                    <p class="text-sm text-gray-600">Available</p>
                </div>

                <div class="bg-green-50 border border-green-100 p-4 rounded-lg text-center shadow-sm">
                    <h3 class="text-2xl font-bold text-green-700">{{ $averageScore ?? 0 }}%</h3>
                    <p class="text-sm text-gray-600">Average Score</p>
                </div>

                <div class="bg-yellow-50 border border-yellow-100 p-4 rounded-lg text-center shadow-sm">
                    <h3 class="text-2xl font-bold text-yellow-700">{{ $passedCount ?? 0 }}</h3>
                    <p class="text-sm text-gray-600">Passed</p>
                </div>

                <div class="bg-red-50 border border-red-100 p-4 rounded-lg text-center shadow-sm">
                    <h3 class="text-2xl font-bold text-red-700">{{ $failedCount ?? 0 }}</h3>
                    <p class="text-sm text-gray-600">Failed</p>
                </div>
            </div>


            <!-- Quick Navigation -->
            <div class="flex justify-center gap-4 mt-6">
                <a href="{{ route('user.quizzes') }}" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium shadow">
                    Available Quizzes
                </a>
                <a href="{{ route('user.history') }}" class="bg-gray-200 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-300 text-sm font-medium shadow">
                    Quiz History
                </a>
            </div>
        </div>
    </div>

</x-app-layout>

