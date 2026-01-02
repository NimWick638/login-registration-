<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('User Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                    <div class="space-y-4">
                        <div>
                            <label class="text-gray-600 dark:text-gray-400 text-sm">ID</label>
                            <p class="text-gray-900 dark:text-gray-100 font-semibold">{{ $user->id }}</p>
                        </div>

                        <div>
                            <label class="text-gray-600 dark:text-gray-400 text-sm">Name</label>
                            <p class="text-gray-900 dark:text-gray-100 font-semibold">{{ $user->name }}</p>
                        </div>

                        <div>
                            <label class="text-gray-600 dark:text-gray-400 text-sm">Email</label>
                            <p class="text-gray-900 dark:text-gray-100 font-semibold">{{ $user->email }}</p>
                        </div>

                        <div>
                            <label class="text-gray-600 dark:text-gray-400 text-sm">Admin</label>
                            <p class="text-gray-900 dark:text-gray-100 font-semibold">
                                <span class="px-2 py-1 rounded text-xs {{ $user->is_admin ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $user->is_admin ? 'Yes' : 'No' }}
                                </span>
                            </p>
                        </div>

                        <div>
                            <label class="text-gray-600 dark:text-gray-400 text-sm">Joined</label>
                            <p class="text-gray-900 dark:text-gray-100 font-semibold">{{ $user->created_at->format('M d, Y H:i') }}</p>
                        </div>
                    </div>

                    <div class="mt-6 flex space-x-2">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">
                            Edit
                        </a>
                        <a href="{{ route('admin.users') }}" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                            Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>