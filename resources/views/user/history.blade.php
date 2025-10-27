<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Quiz History') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto py-10 px-6">
        <h1 class="text-3xl font-bold mb-8 text-gray-900 text-center">Your Quiz History</h1>

        @if($attempts->isEmpty())
            <div class="text-center py-16 bg-gray-50 rounded-2xl shadow-sm">
                <p class="text-gray-600 text-lg">You haven’t taken any quizzes yet.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($attempts as $attempt)
                    <div class="bg-white shadow-md rounded-2xl p-6 border border-gray-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-200">
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-xl font-semibold text-gray-800">
                                {{ $attempt->quiz->title }}
                            </h3>
                            <span class="text-sm text-gray-400">
                                {{ $attempt->created_at->format('M d, Y') }}
                            </span>
                        </div>

                        <div class="mt-4">
                            <p class="text-sm text-gray-600 mb-2">
                                <strong>Score:</strong> {{ $attempt->score }} / {{ $attempt->total }}
                            </p>
                            <div class="flex items-center justify-between">
                                <p class="text-sm text-gray-600">
                                    <strong>Percentage:</strong>
                                    <span class="font-bold text-blue-600">{{ $attempt->percentage }}%</span>
                                </p>
                                @if($attempt->percentage >= 70)
                                    <span class="text-green-600 text-xs font-medium bg-green-100 px-2 py-1 rounded-full">
                                        Passed
                                    </span>
                                @else
                                    <span class="text-red-600 text-xs font-medium bg-red-100 px-2 py-1 rounded-full">
                                        Failed
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-6 flex justify-between items-center">
                            <a href="{{ route('quizzes.review', $attempt->quiz->id) }}" 
                               class="text-gray-700 bg-gray-100 px-4 py-2 rounded-lg font-medium text-sm hover:bg-gray-200 transition">
                                Review
                            </a>

                            <!-- <a href="{{ route('quizzes.play', $attempt->quiz->id) }}" 
                               class="text-white bg-blue-600 px-4 py-2 rounded-lg font-medium text-sm hover:bg-blue-700 transition">
                                Retake
                            </a> -->
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
