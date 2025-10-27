<x-app-layout>
    <div class="min-h-[80vh] flex items-center justify-center bg-gradient-to-b from-blue-50 to-white">
        <div class="container max-w-3xl mx-auto text-center px-6 py-16 bg-white rounded-3xl shadow-md border border-blue-100">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4">{{ $quiz->title }}</h1>
            <p class="text-gray-600 text-lg mb-8 leading-relaxed">{{ $quiz->description }}</p>

            <a href="{{ route('quizzes.play', $quiz->id) }}" 
               class="inline-block bg-blue-600 text-white font-semibold px-6 py-3 rounded-full shadow hover:bg-blue-700 hover:shadow-lg transition-all duration-300">
                Start Quiz →
            </a>
        </div>
    </div>
</x-app-layout>
