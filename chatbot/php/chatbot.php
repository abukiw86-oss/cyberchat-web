<?php
require_once 'config.php';

// Set CORS headers
Config::setCORSHeaders();

// Set content type to JSON
header('Content-Type: application/json');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['message']) || empty(trim($input['message']))) {
    http_response_code(400);
    echo json_encode(['error' => 'Message is required']);
    exit;
}

$userMessage = trim($input['message']);

try {
    $response = getAIResponse($userMessage);
    echo json_encode(['response' => $response]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

function getAIResponse($message) {
    // Prepare the request data for Google Gemini API
    $data = [
        'contents' => [
            [
                'parts' => [
                    [
                        'text' => $message
                    ]
                ]
            ]
        ],
        'generationConfig' => [
            'temperature' => 0.7,
            'topK' => 40,
            'topP' => 0.95,
            'maxOutputTokens' => 1024,
        ]
    ];
    
    $ch = curl_init();
    
    curl_setopt_array($ch, [
        CURLOPT_URL => Config::getGeminiUrl(),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
        ],
        CURLOPT_TIMEOUT => 30,
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    
    curl_close($ch);
    
    if ($curlError) {
        throw new Exception('CURL Error: ' . $curlError);
    }
    
    if ($httpCode !== 200) {
        // Log the error response for debugging
        error_log("Google API Error ($httpCode): " . $response);
        
        if ($httpCode === 403) {
            throw new Exception('API key is invalid or has insufficient permissions');
        } elseif ($httpCode === 429) {
            throw new Exception('Rate limit exceeded. Please try again later.');
        } else {
            throw new Exception('API request failed with code: ' . $httpCode);
        }
    }
    
    $responseData = json_decode($response, true);
    
    if (isset($responseData['candidates'][0]['content']['parts'][0]['text'])) {
        return trim($responseData['candidates'][0]['content']['parts'][0]['text']);
    } elseif (isset($responseData['error']['message'])) {
        throw new Exception('API Error: ' . $responseData['error']['message']);
    } else {
        throw new Exception('Unexpected response format from API');
    }
}

// Fallback response function (if API fails)
function getFallbackResponse($message) {
    $fallbackResponses = [
        "I understand you're saying: \"$message\". However, I'm currently having trouble connecting to my AI service.",
        "Thanks for your message! I'd love to help, but I'm experiencing some technical difficulties right now.",
        "I received your message about \"$message\", but I'm unable to process it fully at the moment.",
        "Interesting point! Unfortunately, I can't access my full capabilities right now. Please try again later."
    ];
    
    return $fallbackResponses[array_rand($fallbackResponses)];
}
?>