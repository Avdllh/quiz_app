<x-app-layout>
    <div class="min-h-[80vh] flex items-center justify-center bg-gradient-to-b from-blue-50 to-white px-4 py-10">
        <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-lg border border-blue-100 text-center relative overflow-hidden">
            
            <!-- Title -->
            <h1 class="text-3xl font-bold text-gray-900 mb-4">
                {{ $quiz->title }} Results
            </h1>

            <!-- Score Summary -->
            <div class="space-y-3 mb-6">
                <p class="text-lg text-gray-700">
                    You scored 
                    <strong class="text-blue-700">{{ $score }}</strong> 
                    out of 
                    <strong class="text-gray-900">{{ $total }}</strong>
                </p>

                <p class="text-xl font-semibold 
                    @if($percentage >= 70) text-green-600 
                    @elseif($percentage >= 40) text-yellow-500 
                    @else text-red-600 
                    @endif">
                    Percentage: {{ $percentage }}%
                </p>
            </div>

            <!-- Circular Progress Indicator -->
            <div class="flex justify-center mb-6">
                <div class="relative w-32 h-32">
                    <svg class="w-full h-full transform -rotate-90">
                        <circle class="text-blue-100" stroke-width="8" stroke="currentColor" fill="transparent" r="52" cx="64" cy="64" />
                        <circle class="text-blue-600" stroke-width="8" stroke-linecap="round" stroke="currentColor" fill="transparent" r="52" cx="64" cy="64"
                            stroke-dasharray="326"
                            stroke-dashoffset="{{ 326 - (326 * $percentage / 100) }}"
                            style="transition: stroke-dashoffset 1s ease-out;" />
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <span class="text-2xl font-bold text-blue-700">{{ $percentage }}%</span>
                    </div>
                </div>
            </div>

            <!-- Feedback Message -->
            <p class="text-gray-600 mb-8">
                @if ($percentage >= 70)
                     Excellent work! Keep it up.
                @elseif ($percentage >= 40)
                     Good effort! You can do even better next time.
                @else
                     Don’t give up — review your mistakes and try again!
                @endif
            </p>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <!-- Back to Quizzes -->
                <a href="{{ route('quizzes.index') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-full font-medium transition">
                    ← Back to Quizzes
                </a>

                <!-- Review Answers -->
                <a href="{{ route('quizzes.review', $quiz->id) }}" 
                   class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-full font-medium transition">
                     Review Answers
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
