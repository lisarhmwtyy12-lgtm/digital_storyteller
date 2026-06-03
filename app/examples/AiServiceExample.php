<?php
/**
 * ========================================
 * AI SERVICE USAGE EXAMPLES
 * ========================================
 * 
 * File ini menunjukkan berbagai cara menggunakan AiService
 * dengan Strategy Pattern untuk manage AI Providers.
 * 
 * IMPORTANT: Ini adalah CONTOH ONLY - tidak langsung digunakan di production
 * Ini menunjukkan berbagai use cases dan best practices
 * 
 * File: app/examples/AiServiceExample.php
 */

namespace App\Examples;

use App\Services\AiService;
use App\Providers\GeminiProvider;
use App\Providers\GroqProvider;

/**
 * Class AiServiceExample
 * 
 * Demonstrasi penggunaan AiService dengan Strategy Pattern
 */
class AiServiceExample
{
    /**
     * ========================================
     * EXAMPLE 1: BASIC USAGE
     * ========================================
     * 
     * Setup dasar dengan 2 provider dan generate story
     */
    public static function basicUsage(): void
    {
        echo "=== EXAMPLE 1: Basic Usage ===\n\n";

        // Step 1: Create AiService
        $aiService = new AiService();

        // Step 2: Create provider instances
        $geminiProvider = new GeminiProvider('gemini-api-key-here');
        $groqProvider = new GroqProvider('groq-api-key-here');

        // Step 3: Register providers (dengan method chaining!)
        $aiService
            ->registerProvider('gemini', $geminiProvider)
            ->registerProvider('groq', $groqProvider);

        // Step 4: Generate story (uses default provider - Gemini)
        $result = $aiService->generateStory(
            characterName: 'Anak Petualang',
            theme: 'adventure',
            moralMessage: 'Keberanian menghadapi tantangan'
        );

        // Step 5: Display result
        echo "Provider Used: " . $result['provider'] . "\n";
        echo "Status: " . ($result['success'] ? 'SUCCESS' : 'FAILED') . "\n";
        if ($result['success']) {
            echo "Story:\n" . $result['story'] . "\n";
        } else {
            echo "Error: " . $result['error'] . "\n";
        }

        echo "\n";
    }

    /**
     * ========================================
     * EXAMPLE 2: SWITCH PROVIDER AT RUNTIME
     * ========================================
     * 
     * Menunjukkan flexibility dari Strategy Pattern
     * Bisa switch provider tanpa mengubah client code
     */
    public static function switchProviderAtRuntime(): void
    {
        echo "=== EXAMPLE 2: Switch Provider at Runtime ===\n\n";

        $aiService = new AiService();
        $aiService
            ->registerProvider('gemini', new GeminiProvider('gemini-api-key'))
            ->registerProvider('groq', new GroqProvider('groq-api-key'));

        // ============ SCENARIO A: Dengan Gemini ============
        echo "--- Scenario A: Using Gemini (default) ---\n";
        $aiService->setActiveProvider('gemini');
        echo "Active Provider: " . $aiService->getActiveProviderName() . "\n";

        $result1 = $aiService->generateStory(
            'Putri Aurora',
            'fantasy',
            'Kepercayaan diri'
        );
        echo "Result Provider: " . $result1['provider'] . "\n\n";

        // ============ SCENARIO B: Switch ke Groq ============
        echo "--- Scenario B: Switch to Groq ---\n";
        $aiService->setActiveProvider('groq'); // SWITCH PROVIDER!
        echo "Active Provider: " . $aiService->getActiveProviderName() . "\n";

        $result2 = $aiService->generateStory(
            'Anak Pemberani',
            'mystery',
            'Teamwork'
        );
        echo "Result Provider: " . $result2['provider'] . "\n";

        echo "\n🎯 KEY INSIGHT: Same generateStory() call, different provider!\n";
        echo "   This is the power of Strategy Pattern!\n\n";
    }

    /**
     * ========================================
     * EXAMPLE 3: CHECK AVAILABLE PROVIDERS
     * ========================================
     * 
     * Menunjukkan cara check provider availability
     */
    public static function checkProviderAvailability(): void
    {
        echo "=== EXAMPLE 3: Check Provider Availability ===\n\n";

        $aiService = new AiService();
        $aiService
            ->registerProvider('gemini', new GeminiProvider('gemini-api-key'))
            ->registerProvider('groq', new GroqProvider('')) // Empty key - not available!
            ->registerProvider('openai', new GroqProvider('another-key')); // Using GroqProvider as mock

        // Check availability
        echo "All Registered Providers: " . implode(', ', $aiService->getAllProviders()) . "\n";
        echo "Available Providers: " . implode(', ', $aiService->getAvailableProviders()) . "\n\n";

        // Check specific provider
        echo "Is Gemini available? " . ($aiService->isProviderAvailable('gemini') ? 'YES' : 'NO') . "\n";
        echo "Is Groq available? " . ($aiService->isProviderAvailable('groq') ? 'YES' : 'NO') . "\n";

        // Get provider info
        $info = $aiService->getProviderInfo();
        echo "\nProvider Info:\n";
        echo json_encode($info, JSON_PRETTY_PRINT);

        echo "\n";
    }

    /**
     * ========================================
     * EXAMPLE 4: FALLBACK MECHANISM
     * ========================================
     * 
     * Jika provider utama gagal, automatic fallback ke provider lain
     */
    public static function fallbackMechanism(): void
    {
        echo "=== EXAMPLE 4: Fallback Mechanism ===\n\n";

        $aiService = new AiService();
        $aiService
            ->registerProvider('gemini', new GeminiProvider('gemini-api-key'))
            ->registerProvider('groq', new GroqProvider('groq-api-key'));

        // Enable fallback (default is true)
        $aiService->setEnableFallback(true);
        echo "Fallback Enabled: YES\n\n";

        // Set Gemini as active
        $aiService->setActiveProvider('gemini');
        echo "Initial Active Provider: " . $aiService->getActiveProviderName() . "\n";

        // Generate story
        // Jika Gemini gagal, automatic fallback ke Groq
        $result = $aiService->generateStory(
            'Anak Cerdas',
            'mystery',
            'Pentingnya belajar'
        );

        echo "Result Provider: " . $result['provider'] . "\n";

        // Check if fallback happened
        if (isset($result['fallback_from'])) {
            echo "Fallback Happened: From " . $result['fallback_from'] . " to " . $result['provider'] . "\n";
        } else {
            echo "No Fallback Needed\n";
        }

        echo "\n";
    }

    /**
     * ========================================
     * EXAMPLE 5: METHOD CHAINING
     * ========================================
     * 
     * Menunjukkan fluent interface dengan method chaining
     */
    public static function methodChaining(): void
    {
        echo "=== EXAMPLE 5: Method Chaining ===\n\n";

        // One-liner setup dengan method chaining!
        $aiService = (new AiService())
            ->registerProvider('gemini', new GeminiProvider('gemini-api-key'))
            ->registerProvider('groq', new GroqProvider('groq-api-key'));

        echo "Setup dengan method chaining - clean & readable!\n\n";

        // Set default provider
        $aiService->setDefaultProvider('groq');
        echo "Default Provider set to: Groq\n\n";

        // Generate story
        $result = $aiService->generateStory(
            'Anak Berani',
            'fantasy',
            'Percaya diri'
        );

        echo "Story Generated Successfully!\n";
        echo "Provider Used: " . $result['provider'] . "\n";
    }

    /**
     * ========================================
     * EXAMPLE 6: MULTIPLE THEMES
     * ========================================
     * 
     * Generate stories dengan berbagai themes
     */
    public static function multipleThemes(): void
    {
        echo "=== EXAMPLE 6: Generate Stories with Different Themes ===\n\n";

        $aiService = new AiService();
        $aiService->registerProvider('gemini', new GeminiProvider('gemini-api-key'));

        $themes = ['adventure', 'fantasy', 'mystery', 'friendship', 'nature', 'space'];

        foreach ($themes as $theme) {
            echo "Generating {$theme} story...\n";

            $result = $aiService->generateStory(
                characterName: 'Anak Hero',
                theme: $theme,
                moralMessage: 'Be brave and kind'
            );

            if ($result['success']) {
                echo "✓ {$theme} story created successfully\n";
            } else {
                echo "✗ {$theme} story failed: " . $result['error'] . "\n";
            }
        }

        echo "\n";
    }

    /**
     * ========================================
     * EXAMPLE 7: ERROR HANDLING
     * ========================================
     * 
     * Handling berbagai error scenarios
     */
    public static function errorHandling(): void
    {
        echo "=== EXAMPLE 7: Error Handling ===\n\n";

        $aiService = new AiService();
        $aiService->registerProvider('gemini', new GeminiProvider('gemini-api-key'));

        // Scenario 1: Empty character name
        echo "--- Scenario 1: Empty Character Name ---\n";
        $result = $aiService->generateStory(
            characterName: '',
            theme: 'adventure',
            moralMessage: 'Keberanian'
        );
        echo "Status: " . ($result['success'] ? 'SUCCESS' : 'FAILED') . "\n";
        if (!$result['success']) {
            echo "Error: " . $result['error'] . "\n";
        }
        echo "\n";

        // Scenario 2: Invalid theme
        echo "--- Scenario 2: Invalid Theme ---\n";
        $result = $aiService->generateStory(
            characterName: 'Anak Hero',
            theme: 'invalid_theme',
            moralMessage: 'Keberanian'
        );
        echo "Status: " . ($result['success'] ? 'SUCCESS' : 'FAILED') . "\n";
        if (!$result['success']) {
            echo "Error: " . $result['error'] . "\n";
        }
        echo "\n";

        // Scenario 3: Short moral message
        echo "--- Scenario 3: Too Short Moral Message ---\n";
        $result = $aiService->generateStory(
            characterName: 'Anak Hero',
            theme: 'adventure',
            moralMessage: 'abc'
        );
        echo "Status: " . ($result['success'] ? 'SUCCESS' : 'FAILED') . "\n";
        if (!$result['success']) {
            echo "Error: " . $result['error'] . "\n";
        }
        echo "\n";
    }

    /**
     * ========================================
     * EXAMPLE 8: REAL WORLD SCENARIO
     * ========================================
     * 
     * Simulasi real-world usage di aplikasi
     */
    public static function realWorldScenario(): void
    {
        echo "=== EXAMPLE 8: Real World Scenario ===\n\n";

        echo "Scenario: User submits story request form\n\n";

        // Simulate form submission
        $formData = [
            'character_name' => 'Putri Cantik',
            'theme' => 'fantasy',
            'moral_message' => 'Kebaikan selalu menang'
        ];

        echo "Form Data: " . json_encode($formData) . "\n\n";

        try {
            // Initialize AI Service
            $aiService = new AiService();
            $aiService
                ->registerProvider('gemini', new GeminiProvider('gemini-api-key'))
                ->registerProvider('groq', new GroqProvider('groq-api-key'));

            // Let user choose provider (atau set via config)
            $selectedProvider = 'groq'; // User selection
            $aiService->setActiveProvider($selectedProvider);

            // Generate story
            $result = $aiService->generateStory(
                characterName: $formData['character_name'],
                theme: $formData['theme'],
                moralMessage: $formData['moral_message']
            );

            // Handle result
            if ($result['success']) {
                echo "✓ Story generated successfully!\n";
                echo "Provider: " . $result['provider'] . "\n";
                echo "Generated at: " . $result['timestamp'] . "\n\n";
                echo "Story:\n" . $result['story'] . "\n";
            } else {
                echo "✗ Story generation failed\n";
                echo "Error: " . $result['error'] . "\n";
            }

        } catch (\Exception $e) {
            echo "✗ Exception occurred: " . $e->getMessage() . "\n";
        }

        echo "\n";
    }

    /**
     * ========================================
     * RUN ALL EXAMPLES
     * ========================================
     */
    public static function runAll(): void
    {
        echo "\n";
        echo "╔════════════════════════════════════════════════════════════╗\n";
        echo "║     AI SERVICE STRATEGY PATTERN - ALL EXAMPLES             ║\n";
        echo "╚════════════════════════════════════════════════════════════╝\n";
        echo "\n";

        self::basicUsage();
        self::switchProviderAtRuntime();
        self::checkProviderAvailability();
        self::fallbackMechanism();
        self::methodChaining();
        self::multipleThemes();
        self::errorHandling();
        self::realWorldScenario();

        echo "╔════════════════════════════════════════════════════════════╗\n";
        echo "║     ALL EXAMPLES COMPLETED!                               ║\n";
        echo "║                                                            ║\n";
        echo "║  KEY TAKEAWAYS:                                            ║\n";
        echo "║  ✓ Strategy Pattern = Flexibility                          ║\n";
        echo "║  ✓ Easy to add new providers                              ║\n";
        echo "║  ✓ Switch providers at runtime                            ║\n";
        echo "║  ✓ Fallback mechanism for reliability                     ║\n";
        echo "║  ✓ Clean & maintainable code                              ║\n";
        echo "╚════════════════════════════════════════════════════════════╝\n";
        echo "\n";
    }
}

/**
 * UNCOMMENT BELOW TO RUN EXAMPLES
 * Buka file ini di browser atau run via CLI:
 * php app/examples/AiServiceExample.php
 */

// Uncomment salah satu untuk run:
// AiServiceExample::basicUsage();
// AiServiceExample::switchProviderAtRuntime();
// AiServiceExample::runAll();
?>
