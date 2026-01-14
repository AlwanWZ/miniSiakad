@extends('layouts.app')

@section('title', 'Send FCM Notification')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Send FCM Notification</h1>
            <p class="text-gray-600 dark:text-gray-400">Send push notifications to users via Firebase Cloud Messaging</p>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded dark:bg-green-900 dark:border-green-700 dark:text-green-100">
                <p class="font-semibold">✅ {{ session('success') }}</p>
            </div>
        @endif

        <!-- Error Message -->
        @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded dark:bg-red-900 dark:border-red-700 dark:text-red-100">
                <p class="font-semibold">❌ {{ session('error') }}</p>
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('admin.fcm.store') }}" method="POST" class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
            @csrf

            <!-- Recipient Type -->
            <div class="mb-6">
                <label for="recipient_type" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">
                    Recipient Type <span class="text-red-500">*</span>
                </label>
                <select name="recipient_type" id="recipient_type" required
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">-- Select Recipient --</option>
                    <option value="user">Single User</option>
                    <option value="role">By Role</option>
                    <option value="all">All Users</option>
                </select>
                @error('recipient_type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- User Selection (shown when recipient_type = user) -->
            <div id="user-selection" class="mb-6 hidden">
                <label for="user_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">
                    Select User <span class="text-red-500">*</span>
                </label>
                <select name="user_id" id="user_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">-- Select User --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->nim ?? $user->nidn }})</option>
                    @endforeach
                </select>
                @error('user_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Role Selection (shown when recipient_type = role) -->
            <div id="role-selection" class="mb-6 hidden">
                <label for="role" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">
                    Select Role <span class="text-red-500">*</span>
                </label>
                <select name="role" id="role"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <option value="">-- Select Role --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
                @error('role')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Title -->
            <div class="mb-6">
                <label for="title" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">
                    Title <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" id="title" placeholder="Notification Title"
                       value="{{ old('title') }}" required maxlength="100"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Body -->
            <div class="mb-6">
                <label for="body" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">
                    Message <span class="text-red-500">*</span>
                </label>
                <textarea name="body" id="body" placeholder="Notification Message" rows="4"
                          value="{{ old('body') }}" required maxlength="500"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                @error('body')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image URL (Optional) -->
            <div class="mb-6">
                <label for="image_url" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">
                    Image URL (Optional)
                </label>
                <input type="url" name="image_url" id="image_url" placeholder="https://example.com/image.jpg"
                       value="{{ old('image_url') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                @error('image_url')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Data (JSON) -->
            <div class="mb-6">
                <label for="data" class="block text-sm font-semibold text-gray-700 dark:text-gray-200 mb-2">
                    Data (JSON, Optional)
                </label>
                <textarea name="data" id="data" placeholder='{"url": "/tasks", "action": "view_task"}'
                          rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white font-mono text-sm">{{ old('data') }}</textarea>
                <p class="text-gray-500 text-sm mt-1">Enter valid JSON data (optional)</p>
                @error('data')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button type="submit"
                        class="flex-1 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-200">
                    <i class="fas fa-paper-plane mr-2"></i> Send Notification
                </button>
                <a href="{{ route('admin.fcm.status') }}"
                   class="flex-1 px-6 py-3 bg-gray-600 text-white font-semibold rounded-lg hover:bg-gray-700 transition duration-200 text-center">
                    <i class="fas fa-chart-bar mr-2"></i> View Status
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('recipient_type').addEventListener('change', function() {
    const userSelection = document.getElementById('user-selection');
    const roleSelection = document.getElementById('role-selection');

    userSelection.classList.add('hidden');
    roleSelection.classList.add('hidden');

    if (this.value === 'user') {
        userSelection.classList.remove('hidden');
        document.getElementById('user_id').required = true;
    } else if (this.value === 'role') {
        roleSelection.classList.remove('hidden');
        document.getElementById('role').required = true;
    }
});
</script>
@endsection
