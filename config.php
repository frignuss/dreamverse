<?php
/**
 * Dreamverse Configuration
 * API Keys and Settings
 */

// OpenRouter API Configuration
define('OPENROUTER_API_KEY', getenv('OPENROUTER_API_KEY') ?: '');
define('OPENROUTER_API_URL', 'https://openrouter.ai/api/v1/chat/completions');

// AI Model - Using a fast and capable model
define('AI_MODEL', getenv('AI_MODEL') ?: '');

// Paths
define('ENTITIES_PATH', __DIR__ . '/entities');
define('ENTITIES_INDEX', ENTITIES_PATH . '/index.json');
define('INTERACTIONS_PATH', __DIR__ . '/interactions');
define('INTERACTIONS_RULES', INTERACTIONS_PATH . '/rules.json');

// CORS Headers for API
function setCorsHeaders() {
    header('Content-Type: application/json');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
}

// Ensure entities directory exists
if (!file_exists(ENTITIES_PATH)) {
    mkdir(ENTITIES_PATH, 0755, true);
}

// Ensure index file exists
if (!file_exists(ENTITIES_INDEX)) {
    file_put_contents(ENTITIES_INDEX, json_encode([], JSON_PRETTY_PRINT));
}
