<?php
/**
 * ========================================
 * AI SERVICE
 * ========================================
 * 
 * Service class yang menggunakan Strategy Pattern untuk mengelola AI Providers.
 * 
 * STRATEGY PATTERN EXPLANATION:
 * 
 * Strategy Pattern adalah design pattern yang memungkinkan kita memilih algorithm
 * (atau dalam hal ini, AI Provider) pada runtime.
 * 
 * Komponen:
 * 1. Strategy Interface: AiProviderInterface (define contract)
 * 2. Concrete Strategies: GeminiProvider, GroqProvider (implementasi konkrit)
 * 3. Context: AiService (gunakan strategy dan manage switching)
 * 
 * Keuntungan:
 * - Mudah menambah provider baru tanpa mengubah kode existing
 * - Bisa switch provider pada runtime
 * - Testing jadi lebih mudah (bisa mock provider)
 * - Separation of concerns (setiap provider punya logic sendiri)
 * - Open/Closed Principle (open for extension, closed for modification)
 * 
 * Workflow:
 * Client → AiService → Strategy (Provider) → generateStory()
 *                         ↓
 *                    Gemini Provider
 *                         atau
 *                    Groq Provider
 * 
 * File: app/services/AiService.php
 */

namespace App\Services;

use App\Interfaces\AiProviderInterface;
use App\Providers\GeminiProvider;
use App\Providers\GroqProvider;

/**
 * AiService
 * 
 * Service yang mengatur AI Providers menggunakan Strategy Pattern.
 * Berfungsi sebagai "Context" dalam Strategy Pattern.
 * 
 * Fitur:
 * - Register & manage multiple providers
 * - Switch provider secara dynamic
 * - Generate story menggunakan selected provider
 * - Fallback ke provider lain jika ada error
 * - Provider availability checking
 * 
 * Usage:
 * $service = new AiService();
 * $service->setProvider('gemini', new GeminiProvider('api-key'));
 * $result = $service->generateStory('Anak', 'adventure', 'Keberanian');
 */
class AiService
{
    /**
     * Array untuk menyimpan registered providers
     * @var array<string, AiProviderInterface>
     */
    private array $providers = [];

    /**
     * Provider yang sedang aktif
     * @var AiProviderInterface|null
     */
    private ?AiProviderInterface $activeProvider = null;

    /**
     * Nama provider yang sedang aktif
     * @var string|null
     */
    private ?string $activeProviderName = null;

    /**
     * Default provider (fallback)
     * @var string|null
     */
    private ?string $defaultProvider = null;

    /**
     * Enable fallback ke provider lain jika gagal
     * @var bool
     */
    private bool $enableFallback = true;

    /**
     * Providers yang sudah dicoba (untuk fallback)
     * @var array
     */
    private array $triedProviders = [];

    /**
     * Constructor
     */
    public function __construct()
    {
        // Constructor kosong - provider akan di-register kemudian
    }

    /**
     * ========================================
     * PROVIDER MANAGEMENT
     * ========================================
     */

    /**
     * Register provider baru
     * 
     * @param string $name Nama provider (e.g., 'gemini', 'groq')
     * @param AiProviderInterface $provider Instance provider
     * @return self (untuk method chaining)
     * 
     * Example:
     * $service->registerProvider('gemini', new GeminiProvider('api-key'));
     * $service->registerProvider('groq', new GroqProvider('api-key'));
     */
    public function registerProvider(string $name, AiProviderInterface $provider): self
    {
        $name = strtolower($name);
        $this->providers[$name] = $provider;

        // Set sebagai default provider jika ini provider pertama
        if ($this->defaultProvider === null) {
            $this->defaultProvider = $name;
            $this->activeProvider = $provider;
            $this->activeProviderName = $name;
        }

        return $this; // Method chaining
    }

    /**
     * Get provider berdasarkan nama
     * 
     * @param string $name Nama provider
     * @return AiProviderInterface|null
     */
    public function getProvider(string $name): ?AiProviderInterface
    {
        $name = strtolower($name);
        return $this->providers[$name] ?? null;
    }

    /**
     * Set provider yang aktif
     * 
     * STRATEGY PATTERN: INI ADALAH BAGIAN PENTING!
     * Mengubah strategy (provider) yang digunakan tanpa mengubah kode utama.
     * 
     * @param string $name Nama provider yang ingin diaktifkan
     * @return bool True jika berhasil, false jika provider tidak ditemukan
     * 
     * Example:
     * $service->setActiveProvider('groq');  // Switch ke Groq
     * $service->setActiveProvider('gemini'); // Switch ke Gemini
     */
    public function setActiveProvider(string $name): bool
    {
        $name = strtolower($name);

        if (!isset($this->providers[$name])) {
            return false;
        }

        $this->activeProvider = $this->providers[$name];
        $this->activeProviderName = $name;

        return true;
    }

    /**
     * Get active provider
     * 
     * @return AiProviderInterface|null
     */
    public function getActiveProvider(): ?AiProviderInterface
    {
        return $this->activeProvider;
    }

    /**
     * Get nama active provider
     * 
     * @return string|null
     */
    public function getActiveProviderName(): ?string
    {
        return $this->activeProviderName;
    }

    /**
     * Check apakah provider tersedia
     * 
     * @param string $name Nama provider
     * @return bool
     */
    public function isProviderAvailable(string $name): bool
    {
        $name = strtolower($name);
        return isset($this->providers[$name]) && $this->providers[$name]->isAvailable();
    }

    /**
     * Get list of available providers
     * 
     * @return array Array names dari providers yang tersedia
     */
    public function getAvailableProviders(): array
    {
        $available = [];

        foreach ($this->providers as $name => $provider) {
            if ($provider->isAvailable()) {
                $available[] = $name;
            }
        }

        return $available;
    }

    /**
     * ========================================
     * STORY GENERATION (MAIN METHOD)
     * ========================================
     */

    /**
     * Generate story menggunakan active provider
     * 
     * STRATEGY PATTERN IMPLEMENTATION:
     * Method ini menggunakan interface AiProviderInterface untuk memanggil
     * generateStory(). Concrete implementation (GeminiProvider atau GroqProvider)
     * akan ditentukan saat runtime berdasarkan active provider.
     * 
     * @param string $characterName Nama karakter
     * @param string $theme Tema cerita
     * @param string $moralMessage Pesan moral
     * @return array Response dari provider
     */
    public function generateStory(
        string $characterName,
        string $theme,
        string $moralMessage
    ): array
    {
        // Cek apakah ada active provider
        if ($this->activeProvider === null) {
            return [
                'success' => false,
                'story' => null,
                'provider' => null,
                'error' => 'Tidak ada provider yang aktif',
                'timestamp' => date('Y-m-d H:i:s'),
            ];
        }

        // Reset tried providers untuk fallback
        $this->triedProviders = [];

        // Try generate dengan active provider
        return $this->tryGenerateStory($characterName, $theme, $moralMessage);
    }

    /**
     * Try generate story dengan fallback mechanism
     * 
     * @param string $characterName
     * @param string $theme
     * @param string $moralMessage
     * @return array
     */
    private function tryGenerateStory(
        string $characterName,
        string $theme,
        string $moralMessage
    ): array
    {
        // Try dengan active provider
        $result = $this->activeProvider->generateStory(
            $characterName,
            $theme,
            $moralMessage
        );

        // Jika berhasil, return langsung
        if ($result['success']) {
            return $result;
        }

        // Jika gagal dan fallback enabled, try provider lain
        if ($this->enableFallback) {
            $result['fallback_attempted'] = true;
            return $this->tryFallbackProvider($characterName, $theme, $moralMessage, $result);
        }

        return $result;
    }

    /**
     * Try fallback ke provider lain jika yang aktif gagal
     * 
     * @param string $characterName
     * @param string $theme
     * @param string $moralMessage
     * @param array $originalResult Result dari provider sebelumnya
     * @return array
     */
    private function tryFallbackProvider(
        string $characterName,
        string $theme,
        string $moralMessage,
        array $originalResult
    ): array
    {
        $availableProviders = $this->getAvailableProviders();

        foreach ($availableProviders as $providerName) {
            // Skip provider yang sudah dicoba
            if ($providerName === $this->activeProviderName) {
                continue;
            }

            // Switch ke provider fallback
            $this->setActiveProvider($providerName);
            $this->triedProviders[] = $providerName;

            // Try generate
            $result = $this->activeProvider->generateStory(
                $characterName,
                $theme,
                $moralMessage
            );

            if ($result['success']) {
                $result['fallback_from'] = $originalResult['provider'];
                return $result;
            }
        }

        // Semua provider gagal
        $originalResult['fallback_tried_providers'] = $this->triedProviders;
        return $originalResult;
    }

    /**
     * ========================================
     * CONFIGURATION
     * ========================================
     */

    /**
     * Set default provider
     * 
     * @param string $name Nama provider
     * @return bool
     */
    public function setDefaultProvider(string $name): bool
    {
        $name = strtolower($name);

        if (!isset($this->providers[$name])) {
            return false;
        }

        $this->defaultProvider = $name;
        return true;
    }

    /**
     * Enable/disable fallback mechanism
     * 
     * @param bool $enable
     * @return void
     */
    public function setEnableFallback(bool $enable): void
    {
        $this->enableFallback = $enable;
    }

    /**
     * ========================================
     * INFORMATION METHODS
     * ========================================
     */

    /**
     * Get list of all registered providers
     * 
     * @return array
     */
    public function getAllProviders(): array
    {
        return array_keys($this->providers);
    }

    /**
     * Get provider information
     * 
     * @return array
     */
    public function getProviderInfo(): array
    {
        return [
            'active_provider' => $this->activeProviderName,
            'available_providers' => $this->getAvailableProviders(),
            'all_providers' => $this->getAllProviders(),
            'fallback_enabled' => $this->enableFallback,
            'default_provider' => $this->defaultProvider,
        ];
    }
}
?>
