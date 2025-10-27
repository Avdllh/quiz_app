<x-app-layout>
    <div class="min-h-[85vh] flex items-center justify-center bg-gradient-to-b from-blue-50 to-white px-4 py-10">
        <div class="bg-white shadow-lg rounded-2xl p-8 w-full max-w-3xl border border-blue-100">

            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Review — {{ $quiz->title }}
                </h1>
                <p class="text-gray-600 text-sm">Check your answers below</p>
            </div>

            <!-- Questions Review -->
            <div class="space-y-8">
                @foreach($questions as $index => $question)
                    @php
                        $selected = $answersById[$question->id] ?? null;
                        $correct = $question->correct_answer ?? null;
                    @endphp

                    <div class="border border-gray-200 rounded-xl p-5 shadow-sm hover:shadow-md transition">
                        <!-- Question -->
                        <h2 class="font-semibold text-gray-900 mb-3">
                            {{ $index + 1 }}. {{ $question->question_text }}
                        </h2>

                        <!-- Options -->
                        <div class="space-y-2 text-sm">
                            @foreach($question->options as $option)
                                <div class="flex items-center gap-2 p-2 rounded-md border transition
                                    @if($option === $correct)
                                        bg-green-100 border-green-300 text-green-800 font-medium
                                    @elseif($option === $selected && $selected !== $correct)
                                        bg-red-100 border-red-300 text-red-700 font-medium
                                    @else
                                        bg-gray-50 border-gray-200 text-gray-700
                                    @endif">
                                    <input type="radio" disabled
                                           @checked($option === $selected)
                                           class="text-blue-600">
                                    <span>{{ $option }}</span>
                                </div>
                            @endforeach
                        </div>

                        <!-- Status -->
                        <div class="mt-3">
                            @if(strtolower(trim($selected ?? '')) === strtolower(trim($correct ?? '')))
                                <p class="text-green-700 font-semibold flex items-center gap-1">
                                    ✅ Correct
                                </p>
                            @elseif($selected)
                                <p class="text-red-600 font-semibold flex items-center gap-1">
                                    ❌ Your answer: {{ $selected }}
                                </p>
                                <p class="text-green-700 text-sm">✅ Correct answer: {{ $correct }}</p>
                            @else
                                <p class="text-yellow-600 font-semibold">⚠️ You didn’t answer this question.</p>
                                <p class="text-green-700 text-sm">✅ Correct answer: {{ $correct }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Footer Actions -->
            <div class="text-center mt-10">
                <a href="{{ route('quizzes.index') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-full font-medium transition">
                    ← Back to Quizzes
                </a>
             
            </div>
        </div>
    </div>
</x-app-layout>
