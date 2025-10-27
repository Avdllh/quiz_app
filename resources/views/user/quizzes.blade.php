<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            {{ __('Available Quizzes') }}
        </h2>
    </x-slot>

    <div class="min-h-[80vh] flex items-center justify-center bg-gradient-to-b from-blue-50 to-white">
        <div class="w-full max-w-7xl mx-auto px-6 py-16">
            <div class="mb-12 text-center">
                <h1 class="text-4xl font-extrabold text-gray-900 mb-4 tracking-tight">
                    Explore Available Quizzes
                </h1>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    Challenge yourself and test your knowledge across different topics. 
                    Select a quiz below to get started.
                </p>
            </div>

            @if($quizzes->isEmpty())
                <div class="text-center py-20 bg-white rounded-3xl shadow-md border border-blue-100">
                    <h3 class="text-xl font-semibold text-blue-700 mb-2">No quizzes available yet.</h3>
                    <p class="text-gray-500">Please check back later or explore other categories.</p>
                </div>
            @else
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($quizzes as $quiz)
                        <div class="group bg-white border border-blue-100 rounded-3xl shadow-sm hover:shadow-xl hover:border-blue-300 transition-all duration-300 overflow-hidden">
                            <div class="p-6 flex flex-col h-full">
                                <h2 class="text-2xl font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">
                                    {{ $quiz->title }}
                                </h2>
                                <p class="text-gray-600 mt-3 flex-grow leading-relaxed">
                                    {{ Str::limit($quiz->description, 120, '...') }}
                                </p>

                                <div class="mt-5">
                                    <a href="{{ route('quizzes.show', $quiz->id) }}"
                                       class="inline-flex items-center text-blue-600 font-medium hover:text-blue-800 transition">
                                        View Quiz
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" 
                                             stroke-width="1.5" stroke="currentColor" class="w-4 h-4 ml-1">
                                            <path stroke-linecap="round" stroke-linejoin="round" 
                                                  d="M13.5 4.5L21 12l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
