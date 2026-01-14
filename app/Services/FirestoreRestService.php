<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class FirestoreRestService
{
    protected $projectId;
    protected $baseUrl;
    protected $credentialsFile;

    public function __construct()
    {
        $this->projectId = config('firebase.project_id');
        $this->baseUrl = "https://firestore.googleapis.com/v1/projects/{$this->projectId}/databases/(default)/documents";
        $this->credentialsFile = config('firebase.credentials_path');
    }

    /**
     * Get access token from service account credentials
     */
    protected function getAccessToken()
    {
        try {
            $credentials = json_decode(file_get_contents(storage_path($this->credentialsFile)), true);
            
            $now = time();
            $payload = [
                'iss' => $credentials['client_email'],
                'scope' => 'https://www.googleapis.com/auth/cloud-platform',
                'aud' => 'https://oauth2.googleapis.com/token',
                'exp' => $now + 3600,
                'iat' => $now
            ];

            $header = json_encode(['alg' => 'RS256', 'typ' => 'JWT']);
            $payload = json_encode($payload);

            $signatureInput = base64_encode($header) . '.' . base64_encode($payload);
            
            $privateKey = openssl_pkey_get_private($credentials['private_key']);
            openssl_sign($signatureInput, $signature, $privateKey, 'sha256');

            $jwt = $signatureInput . '.' . base64_encode($signature);

            $response = Http::post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => $jwt
            ]);

            if ($response->ok()) {
                return $response->json()['access_token'];
            }

            throw new Exception('Failed to get access token');

        } catch (Exception $e) {
            \Log::error('Error getting Firestore access token: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Save KHS document
     */
    public function saveKhs($nim, $data)
    {
        try {
            $token = $this->getAccessToken();
            $docPath = "khs/{$nim}";

            $fields = $this->encodeFields($data);

            $response = Http::withToken($token)->patch(
                "{$this->baseUrl}/{$docPath}",
                [
                    'fields' => $fields
                ]
            );

            if ($response->ok()) {
                \Log::info("Firestore: Saved KHS for $nim");
                return true;
            }

            \Log::error("Firestore: Failed to save KHS - " . $response->body());
            return false;

        } catch (Exception $e) {
            \Log::error("Firestore: Error saving KHS - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Create calendar event
     */
    public function createCalendarEvent($eventId, $data)
    {
        try {
            $token = $this->getAccessToken();
            $docPath = "calendar/{$eventId}";

            $fields = $this->encodeFields($data);

            $response = Http::withToken($token)->patch(
                "{$this->baseUrl}/{$docPath}",
                [
                    'fields' => $fields
                ]
            );

            if ($response->ok()) {
                \Log::info("Firestore: Created event $eventId");
                return true;
            }

            \Log::error("Firestore: Failed to create event - " . $response->body());
            return false;

        } catch (Exception $e) {
            \Log::error("Firestore: Error creating event - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Encode fields for Firestore REST API
     */
    protected function encodeFields($data)
    {
        $fields = [];

        foreach ($data as $key => $value) {
            $fields[$key] = $this->encodeValue($value);
        }

        return $fields;
    }

    /**
     * Encode value based on type
     */
    protected function encodeValue($value)
    {
        if (is_null($value)) {
            return ['nullValue' => null];
        } elseif (is_bool($value)) {
            return ['booleanValue' => $value];
        } elseif (is_int($value) || is_float($value)) {
            return ['doubleValue' => (float)$value];
        } elseif (is_string($value)) {
            return ['stringValue' => $value];
        } elseif (is_array($value)) {
            // Check if it's an associative array (map) or indexed array (array)
            if ($this->isAssociativeArray($value)) {
                $mapValue = [];
                foreach ($value as $k => $v) {
                    $mapValue[$k] = $this->encodeValue($v);
                }
                return ['mapValue' => ['fields' => $mapValue]];
            } else {
                $arrayValue = [];
                foreach ($value as $v) {
                    $arrayValue[] = $this->encodeValue($v);
                }
                return ['arrayValue' => ['values' => $arrayValue]];
            }
        }

        return ['stringValue' => (string)$value];
    }

    /**
     * Check if array is associative
     */
    protected function isAssociativeArray($array)
    {
        if (empty($array)) {
            return false;
        }
        return array_keys($array) !== range(0, count($array) - 1);
    }
}
