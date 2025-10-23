    <x-app-layout>
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Quizzes') }}
            </h2>

        </x-slot>

        @section('content')
        <div class="py-12" x-data="{ quizToDelete: null, quizToEdit: null, quizData: null }">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="flex justify-between items-center mb-4 text-blue-700">
                            <h3 class="text-lg font-medium">Quiz List</h3>
                            <x-primary-button x-on:click.prevent="$dispatch('open-modal', 'create-quiz')">
                                Create New Quiz
                            </x-primary-button>

                        </div>
                    

                        @if (session('success'))
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if($quizzes->count() > 0)
                            <table class="min-w-full bg-white">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Title</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Description</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($quizzes as $quiz)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $quiz->id }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $quiz->title }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $quiz->description }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">

                                            
                                                <x-primary-button x-on:click.prevent="$dispatch('open-modal', 'edit-quiz'); quizToEdit = {{ $quiz->id }}; quizData = { title: '{{ $quiz->title }}', description: '{{ $quiz->description }}' }">
                                                    Edit
                                                </x-primary-button>
                                                <x-danger-button x-on:click.prevent="$dispatch('open-modal', 'confirm-quiz-deletion'); quizToDelete = {{ $quiz->id }}">
                                                    Delete
                                                </x-danger-button>

                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-gray-500">No quizzes found.</p>
                        @endif
                    </div>
                </div>
            </div>


            <x-modal name="edit-quiz" focusable x-cloak>
                <form method="post" x-bind:action="'/admin/quizzes/' + quizToEdit" class="p-6">
                    @csrf
                    @method('PUT')

                    <div>
                                <x-input-label for="title" :value="__('Title')" />
                                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" x-model="quizData.title" required autofocus autocomplete="title" />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="4" x-model="quizData.description" required></textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-end mt-6">
                                <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'edit-quiz')">
                                    {{ __('Cancel') }}
                                </x-secondary-button>

                                <x-primary-button class="ms-3">
                                    {{ __('Update Quiz') }}
                                </x-primary-button>
                            </div>
                </form>
            </x-modal>


            <x-modal name="confirm-quiz-deletion" focusable x-cloak>
                <form method="post" x-bind:action="'/admin/quizzes/' + quizToDelete" class="p-6">
                    @csrf
                    @method('DELETE')

                    <h2 class="text-lg font-medium text-gray-900">
                        {{ __('Are you sure you want to delete this quiz?') }}
                    </h2>

                    <div class="mt-6 flex justify-end">
                        <x-secondary-button x-on:click="$dispatch('close-modal', 'confirm-quiz-deletion')">
                            {{ __('Cancel') }}
                        </x-secondary-button>

                        <x-danger-button class="ms-3">
                            {{ __('Delete Quiz') }}
                        </x-danger-button>
                    </div>
                </form>
            </x-modal>


            <x-modal name="create-quiz" focusable x-cloak>
                <form method="post" action="{{ route('admin.quizzes.store') }}" class="p-6">
                    @csrf
                            <div>
                                <x-input-label for="title" :value="__('Title')" />
                                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" required autofocus autocomplete="title" />
                                <x-input-error :messages="$errors->get('title')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="description" :value="__('Description')" />
                                <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" rows="4" required>{{ old('description') }}</textarea>
                                <x-input-error :messages="$errors->get('description')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-end mt-3">
                                <x-secondary-button type="button" x-on:click="$dispatch('close-modal', 'create-quiz')">
                                    {{ __('Cancel') }}
                                </x-secondary-button>

                                <x-primary-button class="ms-3">
                                    {{ __('Create Quiz') }}
                                </x-primary-button>
                            </div>
                </form>
            </x-modal>


        </div>
        
        @endsection
    </x-app-layout>
