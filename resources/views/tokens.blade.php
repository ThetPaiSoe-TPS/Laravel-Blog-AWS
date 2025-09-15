<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('API Tokens') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-6">
                        <h3 class="text-lg font-medium">Manage API Tokens</h3>
                        <p class="mt-1 text-sm text-gray-600">
                            Create and manage API tokens for accessing the application's API.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="mb-4 font-medium text-sm text-green-600">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="mt-4">
                        <form method="POST" action="{{ route('tokens.create') }}">
                            @csrf

                            <div class="flex items-center">
                                <x-primary-button>
                                    Create API Token
                                </x-primary-button>

                                @if (auth()->user()->tokens->count() > 0)
                                    <x-danger-button class="ml-4" form="revoke-form">
                                        Revoke All Tokens
                                    </x-danger-button>
                                @endif
                            </div>
                        </form>

                        <form method="POST" action="{{ route('tokens.destroy') }}" id="revoke-form" class="hidden">
                            @csrf
                            @method('DELETE')
                        </form>
                    </div>

                    @if (auth()->user()->tokens->count() > 0)
                        <div class="mt-4">
                            <h4 class="font-medium">Current Tokens:</h4>
                            <ul class="list-disc list-inside mt-2">
                                @foreach (auth()->user()->tokens as $token)
                                    <li class="text-sm">
                                        Token created at: {{ $token->created_at->format('Y-m-d H:i:s') }}
                                        (last used:
                                        {{ $token->last_used_at ? $token->last_used_at->format('Y-m-d H:i:s') : 'Never' }})
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('token'))
                        <div class="mt-4 p-4 bg-green-100 border border-green-400 rounded">
                            <h4 class="font-medium text-green-800">New API Token:</h4>
                            <p class="text-sm text-green-600 break-all">{{ session('token') }}</p>
                            <p class="text-xs text-green-600 mt-2">Make sure to copy your new API token now. You won't
                                be able to see it again!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
