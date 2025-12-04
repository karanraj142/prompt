<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Check if request method is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Get the prompt text
$prompt = $_POST['prompt'] ?? '';
if (empty($prompt)) {
    echo json_encode(['success' => false, 'error' => 'Prompt is required']);
    exit;
}

// Log the request for debugging
error_log("API Request - Prompt: " . substr($prompt, 0, 100) . "...");

// Get uploaded image if any
$imageFile = $_FILES['image'] ?? null;
$imageData = null;

if ($imageFile && $imageFile['error'] === UPLOAD_ERR_OK) {
    // Convert image to base64
    $imageData = base64_encode(file_get_contents($imageFile['tmp_name']));
    $imageMimeType = $imageFile['type'];
}

// Google Gemini API configuration
$apiKey = 'AIzaSyA-H8OZxbCvGVez1lRa77_eWR5w_2rUnXI';
$apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash-image:generateContent';

// Log API configuration for debugging
error_log("API Key: " . substr($apiKey, 0, 10) . "...");
error_log("API URL: " . $apiUrl);

// Prepare the request payload
$payload = [
    'contents' => [
        [
            'parts' => [
                [
                    'text' => $prompt
                ]
            ]
        ]
    ]
];

// Add image if provided
if ($imageData) {
    $payload['contents'][0]['parts'][] = [
        'inline_data' => [
            'mime_type' => $imageMimeType,
            'data' => $imageData
        ]
    ];
}

// Make API request to Google Gemini
$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $apiUrl . '?key=' . $apiKey,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode($payload),
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'x-goog-api-key: ' . $apiKey
    ],
    CURLOPT_TIMEOUT => 60
]);

$response = curl_exec($ch);
$err = curl_error($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($err) {
    echo json_encode([
        'success' => false,
        'error' => 'cURL Error: ' . $err,
        'debug' => 'cURL error occurred during API request'
    ]);
    exit;
}

if ($httpCode !== 200) {
    // Try to parse the error response
    $errorResponse = json_decode($response, true);
    $errorMessage = 'API request failed with code: ' . $httpCode;
    
    if (isset($errorResponse['error'])) {
        $errorMessage = $errorResponse['error'];
    }
    
    // Provide a more user-friendly error message
    if ($httpCode === 500 && strpos($errorMessage, 'Failed to fetch response from Gemini API') !== false) {
        $errorMessage = 'API service temporarily unavailable. Please check your RapidAPI subscription or try again later.';
    }
    
    echo json_encode([
        'success' => false,
        'error' => $errorMessage,
        'response' => $response,
        'debug' => [
            'http_code' => $httpCode,
            'api_url' => $apiUrl,
            'payload' => $payload
        ]
    ]);
    exit;
}

$responseData = json_decode($response, true);

// Check if response contains generated image
if (isset($responseData['candidates'][0]['content']['parts'][0]['inline_data']['data'])) {
    $imageBase64 = $responseData['candidates'][0]['content']['parts'][0]['inline_data']['data'];
    $imageDataUrl = 'data:image/png;base64,' . $imageBase64;
    
    echo json_encode([
        'success' => true,
        'imageUrl' => $imageDataUrl,
        'generatedText' => 'Image generated successfully using Gemini'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'error' => 'No image generated',
        'response' => $responseData
    ]);
}
?>
