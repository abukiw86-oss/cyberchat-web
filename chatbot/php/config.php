<?php
// Configuration file for API keys and settings
class Config {
    // Google AI API Key - Replace with your actual key
    const GOOGLE_API_KEY = 'AIzaSyCRGi8SNN4cVyRn0SOw47Bxfc8rItekG0s';
    
    // API endpoints (you might need to adjust these based on the specific Google AI service)
    const GEMINI_API_URL = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent';
    
    // CORS headers
    public static function setCORSHeaders() {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            exit(0);
        }
    }
    
    // Get full API URL with key
    public static function getGeminiUrl() {
        return self::GEMINI_API_URL . '?key=' . self::GOOGLE_API_KEY;
    }
}
?>