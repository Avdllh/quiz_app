<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Play Quiz') }}
        </h2>
    </x-slot>

    <div class="min-h-[85vh] flex items-center justify-center bg-gradient-to-b from-blue-50 to-white py-8 px-4">
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-md border border-blue-100 p-6"
             x-data="quizApp({{ count($questions) }}, {{ $quiz->duration * 60 }})"
             x-init="startTimer()">

            <!-- Quiz Title -->
            <div class="text-center mb-6">
                <h1 class="text-2xl font-bold text-gray-900 mb-1">{{ $quiz->title }}</h1>
                <p class="text-sm text-gray-500">
                    Duration: {{ $quiz->duration }} minute{{ $quiz->duration > 1 ? 's' : '' }}
                </p>
                <p class="text-gray-600 text-sm">Answer each question carefully before time runs out!</p>
            </div>

            <!-- Timer -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-1">
                    <span class="text-sm font-medium text-gray-700">Time Remaining</span>
                    <span class="text-sm font-semibold text-blue-600" x-text="formattedTime"></span>
                </div>
                <div class="w-full bg-gray-200 h-2 rounded-full overflow-hidden">
                    <div class="bg-blue-500 h-2 rounded-full transition-all duration-300"
                         :style="`width: ${(remaining / duration) * 100}%`"></div>
                </div>
            </div>

            <p class="text-left text-gray-600 text-sm mb-2">
                Question <span x-text="currentQuestion + 1"></span> of <span x-text="totalQuestions"></span>
            </p>

            <!-- Quiz Form -->
            <form action="{{ route('quizzes.submit', $quiz->id) }}" method="POST" id="quizForm">
                @csrf

                @foreach($questions as $index => $question)
                    <div 
                        x-show="currentQuestion === {{ $index }}" 
                        x-transition
                        class="space-y-3">
                        
                        <h2 class="text-base font-semibold text-gray-800">
                            {{ $index + 1 }}. {{ $question->question_text }}
                        </h2>

                        <div class="space-y-2">
                            @if($question->question_type === 'multiple_choice')
                                @foreach($question->options as $option)
                                    <label class="flex items-center gap-2 p-2 border rounded-lg hover:bg-blue-50 cursor-pointer transition text-sm">
                                        <input type="radio" 
                                               name="answers[{{ $question->id }}]" 
                                               value="{{ $option }}" 
                                               required
                                               x-on:change="markAnswered({{ $index }})"
                                               class="text-blue-600 focus:ring-blue-500">
                                        <span class="text-gray-700">{{ $option }}</span>
                                    </label>
                                @endforeach
                            @elseif($question->question_type === 'true_false')
                                @foreach(['True', 'False'] as $value)
                                    <label class="flex items-center gap-2 p-2 border rounded-lg hover:bg-blue-50 cursor-pointer transition text-sm">
                                        <input type="radio" 
                                               name="answers[{{ $question->id }}]" 
                                               value="{{ $value }}" 
                                               required
                                               x-on:change="markAnswered({{ $index }})"
                                               class="text-blue-600 focus:ring-blue-500">
                                        <span class="text-gray-700">{{ $value }}</span>
                                    </label>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endforeach

                <!-- Navigation Buttons -->
                <div class="flex justify-between items-center mt-8">
                    <button 
                        type="button" 
                        class="bg-gray-200 text-gray-700 px-4 py-1.5 rounded-full hover:bg-gray-300 transition text-sm font-medium" 
                        x-bind:disabled="currentQuestion === 0"
                        x-on:click="if (currentQuestion > 0) currentQuestion--">
                        ← Previous
                    </button>

                    <button 
                        type="button" 
                        class="bg-blue-600 text-white px-4 py-1.5 rounded-full hover:bg-blue-700 transition text-sm font-medium"
                        x-show="currentQuestion < totalQuestions - 1"
                        x-on:click="if (currentQuestion < totalQuestions - 1) currentQuestion++">
                        Next →
                    </button>

                    <!-- Submit Button (Only on Last Question) -->
                    <button 
                        type="submit"
                        class="bg-green-600 text-white px-5 py-1.5 rounded-full hover:bg-green-700 transition text-sm font-semibold"
                        x-show="currentQuestion === totalQuestions - 1">
                        Submit Quiz
                    </button>
                </div>

                <!-- Circle Progress Tracker -->
                <div class="mt-10">
                    <div class="flex justify-center items-center space-x-3">
                        <template x-for="i in totalQuestions" :key="i">
                            <div class="flex items-center justify-center w-8 h-8 rounded-full text-sm font-semibold border transition-all duration-300"
                                 :class="{
                                     'bg-blue-600 text-white border-blue-600': i - 1 === currentQuestion,   // Current question
                                     'bg-green-600 text-white border-green-600': answered[i - 1],          // Answered
                                     'bg-white text-gray-700 border-gray-300': !answered[i - 1] && i - 1 !== currentQuestion // Default
                                 }"
                                 x-text="i">
                            </div>
                        </template>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Timer + Quiz Logic -->
    <script>
        function quizApp(total, durationInSeconds) {
            return {
                currentQuestion: 0,
                totalQuestions: total,
                answered: Array(total).fill(false),
                duration: durationInSeconds,
                remaining: durationInSeconds,
                formattedTime: '',
                timer: null,

                startTimer() {
                    this.updateDisplay();
                    this.timer = setInterval(() => {
                        if (this.remaining > 0) {
                            this.remaining--;
                            this.updateDisplay();
                        } else {
                            clearInterval(this.timer);
                            alert("⏰ Time's up! Your quiz will be submitted automatically.");
                            document.getElementById('quizForm').submit();
                        }
                    }, 1000);
                },

                updateDisplay() {
                    const min = Math.floor(this.remaining / 60);
                    const sec = this.remaining % 60;
                    this.formattedTime = `${min}:${sec.toString().padStart(2, '0')}`;
                },

                markAnswered(index) {
                    this.answered[index] = true;
                }
            }
        }
    </script>
</x-app-layout>
