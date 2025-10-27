<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users') }}
        </h2>
    </x-slot>

    <div class="py-12" x-data="userManagement()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4 text-blue-700">
                        <h3 class="text-lg font-medium">User Management</h3>
                    </div>

                    @if (session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if($users->count() > 0)
                        <table class="min-w-full bg-white">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Quizzes Taken</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Avg Score</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-900 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($users as $user)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $user->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $user->quiz_attempts_count }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ number_format($user->avg_score, 1) }}%</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ ucfirst($user->role) }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button x-on:click.prevent="fetchAttempts({{ $user->id }}, '{{ $user->name }}'); $dispatch('open-modal', 'view_attempts');" class="text-blue-600 hover:text-blue-900 mr-2">View Attempts</button>
                                            <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <!-- @if($user->role === 'user')
                                                    <button type="submit" name="promote" class="text-green-600 hover:text-green-900 mr-2">Promote</button>
                                                @else
                                                    <button type="submit" name="demote" class="text-yellow-600 hover:text-yellow-900 mr-2">Demote</button>
                                                @endif -->
                                                <button type="submit" name="reset_attempts" class="text-orange-600 hover:text-orange-900 mr-2" onclick="return confirm('Reset all attempts for this user?')">Reset Attempts</button>
                                                <button type="submit" name="deactivate" class="text-red-600 hover:text-red-900" onclick="return confirm('Deactivate this user?')">Delete User</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500">No users found.</p>
                    @endif
                </div>
            </div>
        </div>
    <x-modal name="view_attempts" focusable x-cloak>
    <div class="p-6">
        <!-- Modal Title -->
        <h3 class="text-lg font-semibold text-gray-900 mb-4" 
            x-text="selectedUser ? 'Quiz History for ' + selectedUser : 'Quiz History'">
        </h3>


        <!-- Empty State -->
        <div x-show="!loading && attempts.length === 0" class="text-center py-6">
            <p class="text-gray-500 text-sm">No quiz attempts found for this user.</p>
        </div>

        <!-- Attempts Cards -->
        <div x-show="!loading && attempts.length > 0" class="space-y-4 max-h-[70vh] overflow-y-auto">
            <template x-for="attempt in attempts" :key="attempt.id">
                <div class="p-5 rounded-2xl border border-gray-200 bg-white shadow-sm hover:shadow-md transition duration-200">
                    <!-- Quiz Title -->
                    <h4 class="text-lg font-semibold text-gray-800" 
                        x-text="attempt.quiz ? attempt.quiz.title : 'Quiz Deleted'"></h4>

                    <!-- Details -->
                    <div class="mt-2 text-sm text-gray-600 space-y-1">
                        <p>
                            <span class="font-medium text-gray-700">Score:</span>
                            <span x-text="attempt.score + '/' + attempt.total"></span>
                        </p>
                        <p>
                            <span class="font-medium text-gray-700">Percentage:</span>
                            <span x-text="attempt.percentage + '%'"></span>
                        </p>
                        <p>
                            <span class="font-medium text-gray-700">Date:</span>
                            <span x-text="new Date(attempt.created_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })"></span>
                        </p>
                    </div>

                    <!-- Admin Reset Button -->
                    <div class="mt-4">
                        <form method="POST" :action="`/admin/users/{{ $user->id }}/attempts/${attempt.id}`" class="inline" onsubmit="return confirm('Are you sure you want to reset this quiz attempt?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-block bg-red-600 text-white text-sm font-medium px-4 py-1.5 rounded-full hover:bg-red-700 transition">
                                Reset Attempt
                            </button>
                        </form>
                    </div>
                </div>
            </template>
        </div>
    </div>
</x-modal>

    </div>

    

    <script>
        function userManagement() {
            return {
                attempts: [],
                loading: false,
                selectedUser: null,
                fetchAttempts(userId, userName) {
                    this.loading = true;
                    this.selectedUser = userName;
                    fetch(`/admin/users/${userId}/attempts`)
                        .then(response => response.json())
                        .then(data => {
                            this.attempts = data;
                            this.loading = false;
                        })
                        .catch(error => {
                            console.error('Error fetching attempts:', error);
                            this.loading = false;
                        });
                }
            }
        }
    </script>
</x-app-layout>
