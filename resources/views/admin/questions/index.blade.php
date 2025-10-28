<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Questions') }}
        </h2>
    </x-slot>

    <div class="py-12"
         x-data="{ questionToDelete: null, questionToEdit: null, questionData: { question_text: '', question_type: 'multiple_choice', options: [], correct_option: null, correct_option_tf: 'true' }, selectedQuestions: [], searchQuery: '', filterQuiz: '', filterType: '' }">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4 text-blue-700">
                        <h3 class="text-lg font-medium">Questions List</h3>
                        <x-primary-button x-on:click.prevent="$dispatch('open-modal', 'create-question')">
                            Create New Question
                        </x-primary-button>
                    </div>

                    <div class="mb-6">
                        <div class="space-x-3">
                            <!-- Export Button -->
                            <div class="inline-flex items-center space-x-2">
                                <select id="export_quiz" class="border border-gray-300 rounded-lg text-sm px-2 py-2">
                                    <option value="">All Questions</option>
                                    @foreach($quizzes as $quiz)
                                        <option value="{{ $quiz->id }}">{{ $quiz->title }}</option>
                                    @endforeach
                                </select>
                                <a id="export-link" href="{{ route('admin.questions.export') }}"
                                   class="bg-green-600 text-white md:p-2 lg:px-2 lg:py-2 rounded-lg hover:bg-green-700 transition">
                                    Export Questions
                                </a>
                            </div>

                            <!-- Import Form -->
                            <form action="{{ route('admin.questions.import') }}" method="POST" enctype="multipart/form-data" class="inline-flex items-center space-x-2">
                                @csrf
                                <select name="quiz_id" class="border border-gray-300 z-1000 rounded-lg text-sm px-2 py-2" required>
                                    <option value="">Select Quiz</option>
                                    @foreach($quizzes as $quiz)
                                        <option value="{{ $quiz->id }}">{{ $quiz->title }}</option>
                                    @endforeach
                                </select>
                                <input type="file" name="file" accept=".xlsx,.csv" required
                                       class="border border-gray-300 rounded-lg text-sm py-1">
                                <button type="submit"
                                        class="bg-blue-600 text-white px-1 py-2 rounded-lg hover:bg-blue-700 transition">
                                     Import <x-bx-import />
                                </button>
                            </form>

                            <!-- Download Sample -->
                            <a href="{{ route('admin.questions.sample') }}"
                               class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                                Download Sample
                            </a>
                        </div>
                    </div>

                    {{-- Success message --}}
                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error message --}}
                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Search and Filter --}}
                    <div class="mb-4 flex flex-wrap gap-4">
                        <form method="GET" class="flex gap-2">
                            <input type="text" name="search" placeholder="Search questions..." value="{{ request('search') }}" class="border border-gray-300 rounded px-3 py-2">
                            <select name="quiz_id" class="border border-gray-300 rounded px-3 py-2">
                                <option value="">All Quizzes</option>
                                @foreach($quizzes as $quiz)
                                    <option value="{{ $quiz->id }}" {{ request('quiz_id') == $quiz->id ? 'selected' : '' }}>{{ $quiz->title }}</option>
                                @endforeach
                            </select>
                            <select name="type" class="border border-gray-300 rounded px-3 py-2">
                                <option value="">All Types</option>
                                <option value="multiple_choice" {{ request('type') == 'multiple_choice' ? 'selected' : '' }}>Multiple Choice</option>
                                <option value="true_false" {{ request('type') == 'true_false' ? 'selected' : '' }}>True/False</option>
                            </select>
                            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Filter</button>
                        </form>
                    </div>

                    {{-- Questions Table --}}
                    @if($questions->count() > 0)
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Question Text</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Options</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($questions as $question)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $question->id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $question->question_text }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ ucfirst($question->question_type) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            @if($question->options)
                                                @if($question->question_type === 'multiple_choice')
                                                    <ul class="list-disc list-inside">
                                                        @foreach($question->options as $option)
                                                            <li class="{{ $option == $question->correct_answer ? 'text-green-600 font-semibold' : 'text-gray-700' }}">
                                                                {{ $option }} {{ $option == $question->correct_answer ? '(Correct)' : '' }}
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @elseif($question->question_type === 'true_false')
                                                    <ul class="list-disc list-inside">
                                                        @foreach($question->options as $option)
                                                            <li class="{{ $question->correct_answer == 'true' && $option == 'True' || $question->correct_answer == 'false' && $option == 'False' ? 'text-green-600 font-semibold' : 'text-gray-700' }}">
                                                                {{ $option }} {{ $question->correct_answer == 'true' && $option == 'True' || $question->correct_answer == 'false' && $option == 'False' ? '(Correct)' : '' }}
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button x-on:click.prevent="$dispatch('open-modal', 'edit-question');questionToEdit = {{ $question->id }};
                                                        questionData = {
                                                        question_text: '{{ $question->question_text }}',
                                                        question_type: '{{ $question->question_type }}',
                                                        options: {{ $question->options ? json_encode($question->options) : '[]' }},
                                                        correct_option: {{ $question->correct_answer }},
                                                        correct_option_tf: '{{ $question->correct_answer }}'
                                                    };
                                                " class="text-blue-600 hover:text-blue-900 mr-2">
                                                Edit
                                            </button>

                                            <button x-on:click.prevent="$dispatch('open-modal', 'confirm-question-deletion'); questionToDelete = {{ $question->id }};" class="text-red-600 hover:text-red-900">
                                                Delete
                                            <button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500">No questions found.</p>
                    @endif

                    {{-- Pagination --}}
                    @if($questions->hasPages())
                        <div class="mt-4">
                            {{ $questions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Edit Question Modal --}}
        <x-modal name="edit-question" focusable x-cloak>
            <form method="post" x-bind:action="'/admin/questions/' + questionToEdit" class="p-6">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="question_text" :value="__('Question Text')" />
                    <x-text-input id="question_text" name="question_text" type="text" class="mt-1 block w-full"
                                  x-model="questionData.question_text" required autofocus />
                    <x-input-error :messages="$errors->get('question_text')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="question_type" :value="__('Question Type')" />
                    <select id="question_type" name="question_type"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            x-model="questionData.question_type">
                        <option value="multiple_choice">Multiple Choice</option>
                        <option value="true_false">True/False</option>
                    </select>
                    <x-input-error :messages="$errors->get('question_type')" class="mt-2" />
                </div>

                <div class="mt-4" x-show="questionData.question_type === 'multiple_choice'">
                    <x-input-label :value="__('Options')" />
                    <div id="options-container-edit">
                        <template x-for="(option, index) in questionData.options" :key="index">
                            <div class="option-item mb-2">
                                <div class="flex items-center">
                                    <x-text-input x-bind:name="'options[' + index + ']'" type="text" class="mt-1 block w-full mr-2" placeholder="Option text" x-model="questionData.options[index]" required />
                                    <input x-bind:name="'correct_option'" type="radio" x-bind:value="index" x-model="questionData.correct_option" class="mr-2">
                                    <label class="mr-2 text-sm text-gray-600">Correct</label>
                                    <button type="button" x-on:click="questionData.options.splice(index, 1)" class="text-red-500">Remove</button>
                                </div>
                            </div>
                        </template>
                    </div>
                    <button type="button" x-on:click="questionData.options.push('')" class="mt-2 text-blue-500">Add Option</button>
                </div>

                <div class="mt-4" x-show="questionData.question_type === 'true_false'">
                    <x-input-label :value="__('Correct Answer')" />
                    <select name="correct_option_tf" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" x-model="questionData.correct_option_tf" required>
                        <option value="true">True</option>
                        <option value="false">False</option>
                    </select>
                </div>

                <div class="flex items-center justify-end mt-6">
                    <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'edit-question')">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-primary-button class="ms-3">
                        {{ __('Update Question') }}
                    </x-primary-button>
                </div>
            </form>
        </x-modal>

        {{-- Delete Confirmation Modal --}}
        <x-modal name="confirm-question-deletion" focusable x-cloak>
            <form method="post" x-bind:action="'/admin/questions/' + questionToDelete" class="p-6">
                @csrf
                @method('DELETE')

                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Are you sure you want to delete this question?') }}
                </h2>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close-modal', 'confirm-question-deletion')">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-danger-button class="ms-3">
                        {{ __('Delete Question') }}
                    </x-danger-button>
                </div>
            </form>
        </x-modal>

        {{-- Create Question Modal --}}
        <x-modal name="create-question" focusable x-cloak>
            <form method="post" action="{{ route('admin.questions.store') }}" class="p-6">
                @csrf
                <div>
                    <x-input-label for="quiz_id" :value="__('Select Quiz')" />
                    <select name="quiz_id" class="mt-1 block w-md border-gray-300 focus:border-indigo-500 z-1000 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="">Select a Quiz</option>
                        @foreach(\App\Models\Quiz::all() as $quiz)
                            <option value="{{ $quiz->id }}">{{ $quiz->title }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('quiz_id')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="question_text" :value="__('Question Text')" />
                    <x-text-input id="question_text" name="question_text" type="text" class="mt-1 block w-full"
                                  :value="old('question_text')" required autofocus />
                    <x-input-error :messages="$errors->get('question_text')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="question_type" :value="__('Question Type')" />
                    <select id="question_type" name="question_type"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="multiple_choice">Multiple Choice</option>
                        <option value="true_false">True/False</option>
                    </select>
                    <x-input-error :messages="$errors->get('question_type')" class="mt-2" />
                </div>

                <!-- Multiple Choice Section -->
                <div id="multiple_choice_section" class="mt-4">
                    <h4 class="text-lg font-medium text-gray-900">Options</h4>
                    <div class="mb-2">
                        <x-text-input name="options[]" type="text" class="mt-1 block w-full mr-2" placeholder="Option 1" required />
                        <input type="radio" name="correct_option" value="0" class="mr-2">
                        <label class="text-sm text-gray-600">Correct</label>
                    </div>
                    <div class="mb-2">
                        <x-text-input name="options[]" type="text" class="mt-1 block w-full mr-2" placeholder="Option 2" />
                        <input type="radio" name="correct_option" value="1" class="mr-2">
                        <label class="text-sm text-gray-600">Correct</label>
                    </div>
                    <div class="mb-2">
                        <x-text-input name="options[]" type="text" class="mt-1 block w-full mr-2" placeholder="Option 3" />
                        <input type="radio" name="correct_option" value="2" class="mr-2">
                        <label class="text-sm text-gray-600">Correct</label>
                    </div>
                    <div class="mb-2">
                        <x-text-input name="options[]" type="text" class="mt-1 block w-full mr-2" placeholder="Option 4" />
                        <input type="radio" name="correct_option" value="3" class="mr-2">
                        <label class="text-sm text-gray-600">Correct</label>
                    </div>
                </div>

                <!-- True/False Section -->
                <div id="true_false_section" class="mt-4" style="display:none;">
                    <x-input-label :value="__('Correct Answer')" />
                    <select name="correct_option_tf" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                        <option value="true">True</option>
                        <option value="false">False</option>
                    </select>
                </div>

                <div class="flex items-center justify-end mt-6">
                    <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'create-question')">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-primary-button class="ms-3">
                        {{ __('Create Question') }}
                    </x-primary-button>
                </div>
            </form>

            <script>
                // Show/Hide dynamic fields based on question type
                const typeSelect = document.getElementById('question_type');
                const mcSection = document.getElementById('multiple_choice_section');
                const tfSection = document.getElementById('true_false_section');

                typeSelect.addEventListener('change', function () {
                    if (this.value === 'multiple_choice') {
                        mcSection.style.display = 'block';
                        tfSection.style.display = 'none';
                    } else {
                        mcSection.style.display = 'none';
                        tfSection.style.display = 'block';
                    }
                });

                // Update export link based on selected quiz
                const exportQuizSelect = document.getElementById('export_quiz');
                const exportLink = document.getElementById('export-link');

                exportQuizSelect.addEventListener('change', function () {
                    const quizId = this.value;
                    const baseUrl = '{{ route("admin.questions.export") }}';
                    if (quizId) {
                        exportLink.href = baseUrl + '?quiz_id=' + quizId;
                    } else {
                        exportLink.href = baseUrl;
                    }
                });
            </script>
        </x-modal>
    </div>

</x-app-layout>
