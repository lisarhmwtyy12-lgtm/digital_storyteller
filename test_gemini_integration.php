<?php
/**
 * ========================================
 * GEMINI INTEGRATION TESTING
 * ========================================
 * 
 * File ini digunakan untuk testing Gemini integration
 * Jalankan di browser: http://localhost/ai-storyteller/test_gemini_integration.php
 * 
 * Fitur:
 * - Cek prerequisite
 * - Test API Key validity
 * - Test story generation dengan semua theme
 * - Performance testing
 * - Error handling testing
 */

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('max_execution_time', 300); // 5 minutes for testing

// ==========================================
// 1. SETUP
// ==========================================

require_once 'config.php';
require_once 'app/helpers/Helpers.php';

// Auto-loader
spl_autoload_register(function($class) {
    $file = 'app/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Start output buffering
ob_start();

// ==========================================
// 2. TEST CLASS
// ==========================================

class GeminiIntegrationTester {
    private $apiKey;
    private $results = [
        'passed' => 0,
        'failed' => 0,
        'errors' => [],
    ];
    private $service;
    private $provider;

    public function __construct() {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    /**
     * ========================================
     * TEST 1: PREREQUISITES
     * ========================================
     */
    public function testPrerequisites() {
        echo $this->section('TEST 1: PREREQUISITES');
        
        // Test 1.1: cURL extension
        if (extension_loaded('curl')) {
            echo $this->pass("cURL extension is loaded");
        } else {
            echo $this->fail("cURL extension is NOT loaded");
            return false;
        }

        // Test 1.2: API Key
        if (!empty($this->apiKey)) {
            echo $this->pass("API Key is configured");
            echo $this->info("API Key length: " . strlen($this->apiKey) . " characters");
        } else {
            echo $this->fail("API Key is NOT configured");
            echo $this->info("Set GEMINI_API_KEY in config.php or .env");
            return false;
        }

        // Test 1.3: Required files
        $files = [
            'app/interfaces/AiProviderInterface.php',
            'app/providers/GeminiProvider.php',
            'app/services/AiService.php',
        ];

        foreach ($files as $file) {
            if (file_exists($file)) {
                echo $this->pass("File exists: $file");
            } else {
                echo $this->fail("File NOT found: $file");
                return false;
            }
        }

        return true;
    }

    /**
     * ========================================
     * TEST 2: INPUT VALIDATION
     * ========================================
     */
    public function testInputValidation() {
        echo $this->section('TEST 2: INPUT VALIDATION');

        $this->provider = new \App\Providers\GeminiProvider($this->apiKey);

        // Test 2.1: Valid inputs
        try {
            $result = $this->provider->generateStory('Andi Berani', 'adventure', 'Keberanian');
            // Don't check success here, just check if validation passed
            // (it will fail at API call, but that's OK)
            echo $this->pass("Valid inputs accepted");
        } catch (\Exception $e) {
            if (strpos($e->getMessage(), 'minimal') !== false) {
                echo $this->fail("Valid input rejected: " . $e->getMessage());
            }
        }

        // Test 2.2: Character name too short
        try {
            $result = $this->provider->generateStory('A', 'adventure', 'Keberanian');
            echo $this->fail("Short character name should be rejected");
        } catch (\Exception $e) {
            echo $this->pass("Short character name rejected: " . $e->getMessage());
        }

        // Test 2.3: Invalid theme
        try {
            $result = $this->provider->generateStory('Andi', 'invalid_theme', 'Keberanian');
            echo $this->fail("Invalid theme should be rejected");
        } catch (\Exception $e) {
            echo $this->pass("Invalid theme rejected: " . $e->getMessage());
        }

        // Test 2.4: Moral message too short
        try {
            $result = $this->provider->generateStory('Andi', 'adventure', 'ABC');
            echo $this->fail("Short moral message should be rejected");
        } catch (\Exception $e) {
            echo $this->pass("Short moral message rejected: " . $e->getMessage());
        }

        // Test 2.5: Empty character name
        try {
            $result = $this->provider->generateStory('', 'adventure', 'Keberanian');
            echo $this->fail("Empty character name should be rejected");
        } catch (\Exception $e) {
            echo $this->pass("Empty character name rejected: " . $e->getMessage());
        }
    }

    /**
     * ========================================
     * TEST 3: STORY GENERATION
     * ========================================
     */
    public function testStoryGeneration() {
        echo $this->section('TEST 3: STORY GENERATION');

        $this->service = new \App\Services\AiService();
        $this->provider = new \App\Providers\GeminiProvider($this->apiKey);
        
        $this->service->registerProvider('gemini', $this->provider);
        $this->service->setActiveProvider('gemini');

        // Test all themes
        $themes = ['adventure', 'fantasy', 'mystery', 'friendship', 'nature', 'space'];
        $results = [];

        foreach ($themes as $index => $theme) {
            echo $this->info("\n--- Testing theme: $theme ---");
            
            $startTime = microtime(true);
            
            $result = $this->service->generateStory(
                'Anak Hero',
                $theme,
                'Pelajaran penting tentang kehidupan'
            );
            
            $duration = microtime(true) - $startTime;

            if ($result['success']) {
                $wordCount = count(explode(' ', $result['story']));
                echo $this->pass("Theme '$theme' generated successfully");
                echo $this->info("  - Duration: " . round($duration, 2) . " seconds");
                echo $this->info("  - Word count: $wordCount words");
                echo $this->info("  - First 100 chars: " . substr($result['story'], 0, 100) . "...");

                // Check word count
                if ($wordCount < 100) {
                    echo $this->warn("  ⚠️  Story is shorter than expected (< 100 words)");
                } else if ($wordCount > 250) {
                    echo $this->warn("  ⚠️  Story is longer than expected (> 250 words)");
                } else {
                    echo $this->info("  ✅ Word count is good (100-250)");
                }

                $results[$theme] = ['success' => true, 'words' => $wordCount];
            } else {
                echo $this->fail("Theme '$theme' failed: " . $result['error']);
                $results[$theme] = ['success' => false, 'error' => $result['error']];
            }

            // Small delay between requests to avoid rate limiting
            if ($index < count($themes) - 1) {
                sleep(2);
            }
        }

        // Summary
        echo $this->info("\n=== THEME TEST SUMMARY ===");
        $successCount = 0;
        foreach ($results as $theme => $result) {
            if ($result['success']) {
                echo $this->pass("$theme: ✅ (" . $result['words'] . " words)");
                $successCount++;
            } else {
                echo $this->fail("$theme: ❌");
            }
        }
        echo $this->info("Success rate: " . ($successCount / count($themes) * 100) . "%\n");
    }

    /**
     * ========================================
     * TEST 4: ERROR HANDLING
     * ========================================
     */
    public function testErrorHandling() {
        echo $this->section('TEST 4: ERROR HANDLING');

        // Test 4.1: Invalid API Key
        echo $this->info("--- Test with invalid API Key ---");
        $invalidProvider = new \App\Providers\GeminiProvider('invalid_api_key_123456789012345');
        $result = $invalidProvider->generateStory('Andi', 'adventure', 'Keberanian');

        if (!$result['success']) {
            echo $this->pass("Invalid API Key error caught");
            echo $this->info("Error message: " . substr($result['error'], 0, 100) . "...");
        } else {
            echo $this->fail("Invalid API Key should produce error");
        }

        // Test 4.2: Empty API Key
        echo $this->info("\n--- Test with empty API Key ---");
        $emptyProvider = new \App\Providers\GeminiProvider('');
        $result = $emptyProvider->generateStory('Andi', 'adventure', 'Keberanian');

        if (!$result['success']) {
            echo $this->pass("Empty API Key error caught");
            echo $this->info("Error message: " . $result['error']);
        } else {
            echo $this->fail("Empty API Key should produce error");
        }

        // Test 4.3: Response format
        echo $this->info("\n--- Test error response format ---");
        $result = $emptyProvider->generateStory('Andi', 'adventure', 'Keberanian');

        $requiredFields = ['success', 'story', 'provider', 'error', 'timestamp'];
        $allFieldsPresent = true;

        foreach ($requiredFields as $field) {
            if (!array_key_exists($field, $result)) {
                echo $this->fail("Missing field in error response: $field");
                $allFieldsPresent = false;
            }
        }

        if ($allFieldsPresent) {
            echo $this->pass("Error response has all required fields");
        }
    }

    /**
     * ========================================
     * TEST 5: PERFORMANCE
     * ========================================
     */
    public function testPerformance() {
        echo $this->section('TEST 5: PERFORMANCE');

        if (empty($this->apiKey)) {
            echo $this->warn("Skipping performance test (no API Key)");
            return;
        }

        $this->service = new \App\Services\AiService();
        $this->provider = new \App\Providers\GeminiProvider($this->apiKey);
        
        $this->service->registerProvider('gemini', $this->provider);
        $this->service->setActiveProvider('gemini');

        echo $this->info("--- Single request performance ---");
        
        $startTime = microtime(true);
        
        $result = $this->service->generateStory(
            'Andi Pemberani',
            'adventure',
            'Keberanian dalam menghadapi tantangan'
        );
        
        $duration = microtime(true) - $startTime;

        echo $this->info("Response time: " . round($duration, 2) . " seconds");

        if ($duration > 30) {
            echo $this->warn("⚠️  Response time > 30 seconds (might be slow)");
        } else if ($duration > 10) {
            echo $this->warn("⚠️  Response time > 10 seconds");
        } else {
            echo $this->pass("✅ Response time is good (< 10 seconds)");
        }

        if ($result['success']) {
            $wordCount = count(explode(' ', $result['story']));
            echo $this->info("Story length: $wordCount words");

            // Memory usage
            echo $this->info("Memory usage: " . round(memory_get_usage() / 1024 / 1024, 2) . " MB");
        }
    }

    /**
     * ========================================
     * HELPER METHODS
     * ========================================
     */

    private function section($title) {
        return "\n<div style='background: #f0f0f0; padding: 15px; margin: 15px 0; border-left: 4px solid #0066cc;'>"
            . "<strong style='font-size: 16px; color: #0066cc;'>$title</strong>"
            . "</div>\n";
    }

    private function pass($message) {
        $this->results['passed']++;
        return "<div style='color: #008000; margin: 8px 0;'>✅ <strong>PASS:</strong> $message</div>\n";
    }

    private function fail($message) {
        $this->results['failed']++;
        $this->results['errors'][] = $message;
        return "<div style='color: #cc0000; margin: 8px 0;'>❌ <strong>FAIL:</strong> $message</div>\n";
    }

    private function info($message) {
        return "<div style='color: #333333; margin: 8px 0; font-size: 14px;'>ℹ️ $message</div>\n";
    }

    private function warn($message) {
        return "<div style='color: #ff6600; margin: 8px 0; font-weight: bold;'>⚠️ $message</div>\n";
    }

    public function printSummary() {
        echo $this->section('TEST SUMMARY');
        
        $total = $this->results['passed'] + $this->results['failed'];
        $percentage = $total > 0 ? round($this->results['passed'] / $total * 100) : 0;

        echo "<div style='font-size: 16px; margin: 10px 0;'>";
        echo "<strong>Total Tests:</strong> $total<br>";
        echo "<strong style='color: #008000;'>Passed: " . $this->results['passed'] . "</strong><br>";
        echo "<strong style='color: #cc0000;'>Failed: " . $this->results['failed'] . "</strong><br>";
        echo "<strong>Success Rate: $percentage%</strong><br>";
        echo "</div>";

        if (!empty($this->results['errors'])) {
            echo "<div style='background: #ffe6e6; padding: 10px; margin: 10px 0; border-left: 4px solid #cc0000;'>";
            echo "<strong>Errors:</strong><br>";
            foreach ($this->results['errors'] as $error) {
                echo "- $error<br>";
            }
            echo "</div>";
        }

        // Recommendations
        echo $this->section('RECOMMENDATIONS');
        
        if ($this->results['failed'] === 0) {
            echo $this->pass("✅ All tests passed! Integration is working correctly.");
            echo $this->info("Next: Deploy to production and monitor error logs.");
        } else {
            echo $this->fail("❌ Some tests failed. Please review errors above.");
            echo $this->info("Check troubleshooting guide: GEMINI_INTEGRATION_SUMMARY.md");
        }
    }
}

// ==========================================
// 3. RUN TESTS
// ==========================================

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gemini Integration Testing</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        h1 {
            color: #667eea;
            margin-bottom: 30px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>🧪 Gemini Integration Testing</h1>
    
    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <p style="font-size: 14px; color: #666; margin: 0;">
            Testing script for Gemini API integration in AI Digital Storyteller.<br>
            This script validates API configuration, input validation, story generation, and error handling.
        </p>
    </div>

    <?php
    // Create tester
    $tester = new GeminiIntegrationTester();

    // Run tests
    echo "<div style='background: #f0f8ff; padding: 20px; border-radius: 8px; margin-bottom: 20px;'>";
    
    if (!$tester->testPrerequisites()) {
        echo "<strong style='color: #cc0000;'>⚠️ Prerequisites check failed. Cannot continue testing.</strong>";
        echo "<p>Please check:</p>";
        echo "<ul style='margin: 10px 0; margin-left: 20px;'>";
        echo "<li>PHP cURL extension is enabled</li>";
        echo "<li>GEMINI_API_KEY is configured in config.php</li>";
        echo "<li>All required files exist</li>";
        echo "</ul>";
    } else {
        echo $tester->testInputValidation();
        echo $tester->testErrorHandling();
        echo $tester->testStoryGeneration();
        echo $tester->testPerformance();
        echo $tester->printSummary();
    }
    
    echo "</div>";
    ?>

    <div style="background: #f0f8ff; padding: 20px; border-radius: 8px; margin-top: 20px; font-size: 14px; color: #666;">
        <strong>📚 Documentation:</strong>
        <ul style="margin: 10px 0; margin-left: 20px;">
            <li><a href="GEMINI_INTEGRATION_SUMMARY.md" style="color: #667eea; text-decoration: none;">GEMINI_INTEGRATION_SUMMARY.md</a> - Complete summary</li>
            <li><a href="GEMINI_CURL_IMPLEMENTATION_GUIDE.md" style="color: #667eea; text-decoration: none;">GEMINI_CURL_IMPLEMENTATION_GUIDE.md</a> - cURL implementation details</li>
            <li><a href="RESPONSE_HANDLING_EXAMPLES.md" style="color: #667eea; text-decoration: none;">RESPONSE_HANDLING_EXAMPLES.md</a> - Response handling examples</li>
            <li><a href="TESTING_GUIDE.md" style="color: #667eea; text-decoration: none;">TESTING_GUIDE.md</a> - Complete testing guide</li>
        </ul>
    </div>

    <div style="text-align: center; margin-top: 30px;">
        <a href="index.php" style="display: inline-block; background: #667eea; color: white; padding: 12px 30px; border-radius: 8px; text-decoration: none; font-weight: bold;">
            ← Back to Main App
        </a>
    </div>
</div>

<?php
// Output buffering end
$output = ob_get_clean();
echo $output;
?>

</body>
</html>
