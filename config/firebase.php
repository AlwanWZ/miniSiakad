<?php

return [
    /**
     * Firebase Authentication (OAuth 2.0 Service Account)
     * Required for FCM API v1 desktop notifications
     * 
     * Download from Firebase Console:
     * Project Settings → Service Accounts → Generate New Private Key
     * Place JSON file in: storage/app/firebase/firebase-credentials.json
     */
    'credentials_path' => env('FIREBASE_CREDENTIALS_PATH', 'storage/app/firebase/firebase-credentials.json'),
    
    /**
     * Firebase Project ID
     * Found in Firebase Console Project Settings
     */
    'project_id' => env('FIREBASE_PROJECT_ID', 'khs-mhs-7d450'),
    
    /**
     * FCM Configuration (Firebase Cloud Messaging)
     * Uses FCM API v1 with OAuth 2.0 Service Account
     * 
     * NOTE: Legacy Server Key (AAAA...) is DEPRECATED and no longer supported
     * Use Service Account credentials instead (see credentials_path above)
     */
    'fcm_enabled' => true,
    
    // Frontend VAPID key (for Web Push from browser)
    'vapid_key' => env('FIREBASE_VAPID_KEY'),
    
    /**
     * Firestore Configuration
     * Optional: For storing notifications, calendars, or other data
     */
    'firestore_enabled' => true,
    'database_type' => env('FIREBASE_DATABASE_TYPE', 'firestore'),
    
    /**
     * Realtime Database Configuration (legacy)
     * Optional: If using Firebase Realtime Database
     */
    'database_url' => env('FIREBASE_DATABASE_URL', 'https://khs-mhs-7d450-default-rtdb.firebaseio.com'),
];
