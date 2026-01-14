@extends('layouts.app')

@section('title', 'FCM Tokens')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">FCM Tokens Management</h1>
        <p class="text-gray-600 dark:text-gray-400">View and manage all Firebase Cloud Messaging tokens</p>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded dark:bg-green-900 dark:border-green-700 dark:text-green-100">
            <p class="font-semibold">✅ {{ session('success') }}</p>
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <form action="" method="GET" class="flex gap-4 flex-wrap">
            <input type="text" name="search" placeholder="Search by user name or email"
                   value="{{ request('search') }}"
                   class="flex-1 min-w-64 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                <option value="">All Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>

            <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-200">
                <i class="fas fa-search mr-2"></i> Search
            </button>

            <a href="{{ route('admin.fcm.tokens') }}" class="px-6 py-2 bg-gray-600 text-white font-semibold rounded-lg hover:bg-gray-700 transition duration-200">
                <i class="fas fa-redo mr-2"></i> Reset
            </a>
        </form>
    </div>

    <!-- Tokens Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        @if($tokens->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-300 dark:border-gray-600">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-200">User</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-200">Device</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-200">Browser</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-200">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-200">Last Used</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-200">Registered</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 dark:text-gray-200">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($tokens as $token)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <p class="font-semibold text-gray-900 dark:text-white">{{ $token->user->name }}</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $token->user->email }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                    <i class="fas fa-mobile mr-2"></i> {{ $token->device_name ?? 'Unknown' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                    {{ $token->browser_type ?? 'Web' }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($token->is_active)
                                        <span class="inline-block px-3 py-1 bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-100 text-xs font-semibold rounded">
                                            ✅ Active
                                        </span>
                                    @else
                                        <span class="inline-block px-3 py-1 bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-100 text-xs font-semibold rounded">
                                            ❌ Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                    @if($token->last_used_at)
                                        {{ $token->last_used_at->diffForHumans() }}
                                    @else
                                        <span class="text-gray-400">Never</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                    {{ $token->created_at->format('d M Y, H:i') }}
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <div class="flex gap-2">
                                        @if($token->is_active)
                                            <form action="{{ route('admin.fcm.tokens', ['id' => $token->id, 'action' => 'deactivate']) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3 py-1 bg-yellow-500 text-white text-xs font-semibold rounded hover:bg-yellow-600 transition"
                                                        onclick="return confirm('Deactivate this token?')">
                                                    <i class="fas fa-ban mr-1"></i> Deactivate
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('admin.fcm.tokens', ['id' => $token->id, 'action' => 'activate']) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-3 py-1 bg-green-500 text-white text-xs font-semibold rounded hover:bg-green-600 transition">
                                                    <i class="fas fa-check mr-1"></i> Activate
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.fcm.tokens', ['id' => $token->id, 'action' => 'delete']) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-500 text-white text-xs font-semibold rounded hover:bg-red-600 transition"
                                                    onclick="return confirm('Delete this token?')">
                                                <i class="fas fa-trash mr-1"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                {{ $tokens->links() }}
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <i class="fas fa-inbox text-4xl text-gray-300 dark:text-gray-600 mb-4"></i>
                <p class="text-gray-600 dark:text-gray-400 text-lg">No FCM tokens registered yet</p>
                <p class="text-gray-500 dark:text-gray-500 text-sm mt-2">Tokens will appear here once users register their devices</p>
            </div>
        @endif
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Total Tokens</p>
            <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                {{ \App\Models\FcmToken::count() }}
            </p>
        </div>
        
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Active Tokens</p>
            <p class="text-3xl font-bold text-green-600 dark:text-green-400 mt-2">
                {{ \App\Models\FcmToken::where('is_active', true)->count() }}
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Users Registered</p>
            <p class="text-3xl font-bold text-blue-600 dark:text-blue-400 mt-2">
                {{ \App\Models\FcmToken::distinct('user_id')->count('user_id') }}
            </p>
        </div>
    </div>
</div>
@endsection
