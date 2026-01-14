@extends('layouts.app')

@section('title', 'FCM Status & Tokens')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">FCM Status & Management</h1>
        <p class="text-gray-600 dark:text-gray-400">Monitor and manage Firebase Cloud Messaging configuration</p>
    </div>

    <!-- Status Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Configuration Status -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Configuration</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                        @if($is_configured)
                            <span class="text-green-600">✅ Ready</span>
                        @else
                            <span class="text-red-600">❌ Error</span>
                        @endif
                    </p>
                </div>
                <i class="fas fa-cog text-3xl text-gray-300 dark:text-gray-600"></i>
            </div>
        </div>

        <!-- Total Tokens -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Total Tokens</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $total_tokens }}</p>
                </div>
                <i class="fas fa-key text-3xl text-blue-300"></i>
            </div>
        </div>

        <!-- Active Tokens -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Active Tokens</p>
                    <p class="text-2xl font-bold text-green-600 dark:text-green-400 mt-1">{{ $active_tokens }}</p>
                </div>
                <i class="fas fa-check-circle text-3xl text-green-300"></i>
            </div>
        </div>

        <!-- Users with Tokens -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 dark:text-gray-400 text-sm font-medium">Users Registered</p>
                    <p class="text-2xl font-bold text-blue-600 dark:text-blue-400 mt-1">{{ $users_with_tokens }}</p>
                </div>
                <i class="fas fa-users text-3xl text-blue-300"></i>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex gap-4 mb-8">
        <a href="{{ route('admin.fcm.send') }}"
           class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition duration-200">
            <i class="fas fa-paper-plane mr-2"></i> Send Notification
        </a>
        <a href="{{ route('admin.fcm.tokens') }}"
           class="px-6 py-3 bg-purple-600 text-white font-semibold rounded-lg hover:bg-purple-700 transition duration-200">
            <i class="fas fa-list mr-2"></i> View Tokens
        </a>
    </div>

    <!-- FCM Configuration Info -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">FCM Configuration</h2>
        
        @if($is_configured)
            <div class="bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-100 p-4 rounded">
                <p class="font-semibold">✅ Firebase Cloud Messaging is properly configured</p>
                <p class="text-sm mt-2">Your system is ready to send push notifications to registered devices.</p>
            </div>
        @else
            <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-100 p-4 rounded">
                <p class="font-semibold">❌ Firebase Cloud Messaging is not configured</p>
                <ul class="text-sm mt-2 list-disc list-inside">
                    <li>Check if firebase-credentials.json exists</li>
                    <li>Verify FIREBASE_CREDENTIALS_PATH in .env</li>
                    <li>Ensure Firebase project ID is correct</li>
                </ul>
            </div>
        @endif
    </div>

    <!-- Documentation -->
    <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-6">
        <h3 class="text-lg font-bold text-blue-900 dark:text-blue-100 mb-4">
            <i class="fas fa-info-circle mr-2"></i> How to Use FCM
        </h3>
        <div class="text-blue-800 dark:text-blue-200 space-y-2 text-sm">
            <p><strong>1. Send Notification:</strong> Go to Send Notification page and select recipient type (user, role, or all users)</p>
            <p><strong>2. View Tokens:</strong> Monitor all registered FCM tokens and their activity</p>
            <p><strong>3. Token Management:</strong> Deactivate or delete tokens as needed</p>
            <p><strong>4. Frontend Setup:</strong> Include FCM registration script in your layout to auto-register user devices</p>
        </div>
    </div>
</div>
@endsection
