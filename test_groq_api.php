<?php
/**
 * ========================================
 * GROQ API INTEGRATION TEST
 * ========================================
 * 
 * File untuk testing Groq API integration
 * Copy-paste URL ke browser untuk run test
 * 
 * URL: http://localhost/ai-storyteller/test_groq_api.php
 * 
 * Expected Output:
 * - API Key validation: ✅ PASS
 * - Model check: ✅ llama-3.1-70b-versatile
 * - Story generation: [Generated story text]
 * 
 * File: test_groq_api.php
 */

// Set headers untuk plain text response
header('Content-Type: text/plain; charset=utf-8');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Definisi path konstanta
define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');

// Load config
$config = require 'config.php';

// Load helpers
require_once 'app/helpers/Helpers.php';

// Autoloader
spl_autoload_register(function($class) {
    if (strpos($class, 'App\\') === 0) {
        $classPath = substr($class, 4);
        $file = APP_PATH . '/' . str_replace('\\', '/', $classPath) . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
    $file = APP_PATH . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// ========================================
// TEST GROQ INTEGRATION
// ========================================

echo "===========================================\n";
echo "GROQ API INTEGRATION TEST\n";
echo "===========================================\n\n";

// Test 1: Check API Key
echo "[TEST 1] Checking Groq API Key...\n";
$groq_api_key = config('ai.groq.api_key');
if (empty($groq_api_key)) {
    echo "❌ FAIL: Groq API Key tidak dikonfigurasi di config.php\n";
    echo "Silakan set GROQ_API_KEY di config.php pada bagian 'ai' => 'groq'\n";
    exit;
}
echo "✅ PASS: API Key ditemukan (length: " . strlen($groq_api_key) . " chars)\n";
echo "Key (masked): " . substr($groq_api_key, 0, 10) . "..." . substr($groq_api_key, -4) . "\n\n";

// Test 2: Check Model
echo "[TEST 2] Checking Groq Model...\n";
$groq_model = config('ai.groq.model', 'mixtral-8x7b-32768');
echo "✅ Model configured: {$groq_model}\n";
if ($groq_model === 'mixtral-8x7b-32768') {
    echo "⚠️  WARNING: Model 'mixtral-8x7b-32768' has been decommissioned by Groq!\n";
    echo "Consider switching to 'llama-3.1-70b-versatile' or check Groq docs for current models.\n";
}
echo "\n";

// Test 3: Initialize Groq Provider
echo "[TEST 3] Initializing Groq Provider...\n";
try {
    $groqProvider = new \App\Providers\GroqProvider($groq_api_key, $groq_model);
    echo "✅ PASS: GroqProvider instantiated\n";
    echo "Provider Name: " . $groqProvider->getProviderName() . "\n";
    echo "Provider Available: " . ($groqProvider->isAvailable() ? "Yes" : "No") . "\n";
    echo "Model: " . $groqProvider->getModel() . "\n\n";
} catch (\Exception $e) {
    echo "❌ FAIL: Error initializing GroqProvider\n";
    echo "Error: " . $e->getMessage() . "\n";
    exit;
}

// Test 4: Test Story Generation
echo "[TEST 4] Testing Story Generation...\n";
echo "Generating story with:\n";
echo "- Character: Anak Berani\n";
echo "- Theme: adventure\n";
echo "- Moral: Keberanian menghadapi ketakutan\n\n";

try {
    $result = $groqProvider->generateStory(
        'Anak Berani',
        'adventure',
        'Keberanian menghadapi ketakutan'
    );

    if ($result['success']) {
        echo "✅ PASS: Story generated successfully!\n";
        echo "Provider: " . $result['provider'] . "\n";
        echo "Timestamp: " . $result['timestamp'] . "\n";
        echo "\n--- GENERATED STORY ---\n";
        echo $result['story'] . "\n";
        echo "--- END STORY ---\n";
    } else {
        echo "❌ FAIL: Story generation failed\n";
        echo "Error: " . $result['error'] . "\n";
        if (isset($result['provider'])) {
            echo "Provider: " . $result['provider'] . "\n";
        }
    }
} catch (\Exception $e) {
    echo "❌ FAIL: Exception during story generation\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}

echo "\n===========================================\n";
echo "TEST COMPLETE\n";
echo "===========================================\n";
?>
