<?php
/**
 * ========================================
 * GROQ PROVIDER
 * ========================================
 * 
 * Class ini mengimplementasikan AiProviderInterface untuk Groq API.
 * Bertanggung jawab untuk generate story menggunakan Groq AI.
 * 
 * Groq adalah AI provider yang fokus pada kecepatan inference.
 * Sangat cocok untuk aplikasi real-time seperti storytelling.
 * 
 * Strategy Pattern:
 * - Interface: AiProviderInterface (define contract)
 * - Strategy 1: GeminiProvider (implementasi untuk Gemini)
 * - Strategy 2: GroqProvider (implementasi untuk Groq) ← INI
 * 
 * Setiap provider punya implementation berbeda, tapi interface sama.
 * Ini memungkinkan kita swap provider tanpa mengubah code utama.
 * 
 * File: app/providers/GroqProvider.php
 */

namespace App\Providers;

use App\Interfaces\AiProviderInterface;

/**
 * GroqProvider
 * 
 * Class untuk generate story menggunakan Groq API
 * Implements interface AiProviderInterface
 * 
 * Karakteristik Groq:
 * - Fast inference (lebih cepat dari provider lain)
 * - Cost-effective
 * - Support multiple models (LLaMA, Mixtral, etc.)
 * - Perfect untuk real-time applications
 * 
 * Fitur:
 * - Generate story dengan Groq
 * - Error handling
 * - Response formatting
 * - Token counting
 * - Rate limiting handling
 * 
 * Usage:
 * $provider = new GroqProvider('your-api-key');
 * $result = $provider->generateStory('Anak Petualang', 'adventure', 'Kerja sama');
 */
class GroqProvider implements AiProviderInterface
{
    /**
     * API Key untuk Groq
     * @var string
     */
    private string $apiKey;

    /**
     * Nama provider
     * @var string
     */
    private string $providerName = 'Groq';

    /**
     * URL endpoint Groq API
     * @var string
     */
    private string $apiUrl = 'https://api.groq.com/openai/v1/chat/completions';

    /**
     * Model yang digunakan di Groq
     * Pilihan aktif (as of May 2026 - Llama 4 Release):
     * - 'meta-llama/llama-4-scout-17b-16e-instruct' (RECOMMENDED - 460+ tokens/sec!)
     * - 'meta-llama/llama-4-maverick-400b-128e-instruct' (More powerful but slower)
     * - 'llama-3.3-70b-specdec' (Older, may be deprecated soon)
     * @var string
     */
    private string $model = 'meta-llama/llama-4-scout-17b-16e-instruct';

    /**
     * Status availability
     * @var bool
     */
    private bool $available = false;

    /**
     * Request timeout dalam detik
     * @var int
     */
    private int $timeout = 20; // Groq lebih cepat, jadi timeout lebih kecil

    /**
     * Max retries untuk failed requests
     * @var int
     */
    private int $maxRetries = 3;

    /**
     * Current retry count
     * @var int
     */
    private int $retryCount = 0;

    /**
     * Current language for story generation
     * @var string 'id' untuk Indonesia, 'en' untuk English
     */
    private string $language = 'id';

    /**
     * Constructor
     * 
     * @param string $apiKey API Key untuk Groq
     * @param string $model Model yang digunakan (optional, default: mixtral-8x7b-32768)
     * @param string $language Language untuk story generation (optional, default: 'id')
     */
    public function __construct(string $apiKey = '', string $model = '', string $language = 'id')
    {
        $this->apiKey = $apiKey;
        if (!empty($model)) {
            $this->model = $model;
        }
        if (in_array($language, ['id', 'en'])) {
            $this->language = $language;
        }
        $this->available = !empty($apiKey);
    }

    /**
     * ========================================
     * MAIN METHOD: Generate Story
     * ========================================
     * 
     * Method utama yang menghasilkan cerita dari Groq
     * Mengimplementasikan interface AiProviderInterface
     * 
     * Perbedaan dengan Gemini:
     * - Groq menggunakan OpenAI-compatible API format
     * - Lebih cepat (faster inference)
     * - Support retry mechanism dengan exponential backoff
     */
    public function generateStory(
        string $characterName,
        string $theme,
        string $moralMessage
    ): array
    {
        try {
            // Reset retry count
            $this->retryCount = 0;

            // Validasi input
            $this->validateInputs($characterName, $theme, $moralMessage);

            // Check apakah provider available
            if (!$this->isAvailable()) {
                return $this->errorResponse('Groq provider tidak tersedia atau API key tidak dikonfigurasi');
            }

            // Build prompt untuk Groq
            $prompt = $this->buildPrompt($characterName, $theme, $moralMessage);

            // Call Groq API dengan retry mechanism
            $story = $this->callGroqApiWithRetry($prompt);

            // Format response
            return [
                'success' => true,
                'story' => $story,
                'provider' => $this->getProviderName(),
                'tokens_used' => null, // Akan diisi saat API integration
                'error' => null,
                'timestamp' => date('Y-m-d H:i:s'),
            ];

        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage());
        }
    }

    /**
     * ========================================
     * PRIVATE HELPER METHODS
     * ========================================
     */

    /**
     * Validasi input parameters
     * 
     * @param string $characterName
     * @param string $theme
     * @param string $moralMessage
     * @throws \Exception Jika ada input yang invalid
     */
    private function validateInputs(
        string $characterName,
        string $theme,
        string $moralMessage
    ): void
    {
        // Validasi character name
        if (empty(trim($characterName))) {
            throw new \Exception('Character name tidak boleh kosong');
        }

        if (strlen($characterName) < 2) {
            throw new \Exception('Character name minimal 2 karakter');
        }

        if (strlen($characterName) > 100) {
            throw new \Exception('Character name maksimal 100 karakter');
        }

        // Validasi theme
        $validThemes = ['adventure', 'fantasy', 'mystery', 'friendship', 'nature', 'space'];
        if (!in_array(strtolower($theme), $validThemes)) {
            throw new \Exception("Theme '{$theme}' tidak valid. Pilihan: " . implode(', ', $validThemes));
        }

        // Validasi moral message
        if (empty(trim($moralMessage))) {
            throw new \Exception('Moral message tidak boleh kosong');
        }

        if (strlen($moralMessage) < 5) {
            throw new \Exception('Moral message minimal 5 karakter');
        }

        if (strlen($moralMessage) > 500) {
            throw new \Exception('Moral message maksimal 500 karakter');
        }
    }

    /**
     * Build prompt untuk Groq (Language-Aware)
     * 
     * Groq menggunakan OpenAI-compatible format.
     * Prompt structure serupa dengan OpenAI tapi optimized untuk Groq models.
     * 
     * METHOD DIMULAI DENGAN LANGUAGE DETECTION
     * Prompt akan dibuat dalam bahasa yang sesuai dengan setting aplikasi
     * 
     * @param string $characterName
     * @param string $theme
     * @param string $moralMessage
     * @return string Prompt yang sudah di-format
     */
    private function buildPrompt(
        string $characterName,
        string $theme,
        string $moralMessage
    ): string
    {
        // Determine language instruction based on current language setting
        if ($this->language === 'id') {
            return $this->buildIndonesianPrompt($characterName, $theme, $moralMessage);
        } else {
            return $this->buildEnglishPrompt($characterName, $theme, $moralMessage);
        }
    }

    /**
     * Build Indonesian Prompt
     * 
     * Prompts dalam Bahasa Indonesia untuk menghasilkan cerita dalam bahasa Indonesia
     * 
     * @param string $characterName
     * @param string $theme
     * @param string $moralMessage
     * @return string Prompt Indonesian
     */
    private function buildIndonesianPrompt(
        string $characterName,
        string $theme,
        string $moralMessage
    ): string
    {
        $systemPrompt = <<<PROMPT
Anda adalah seorang pencerita kreatif untuk anak-anak berusia 7-14 tahun.
Buat cerita yang menarik dengan:
- Awal, tengah, dan akhir yang jelas
- Karakter yang diberikan sebagai tokoh utama
- Tema dan pesan moral dimasukkan secara natural
- Bahasa yang sederhana dan mudah dipahami anak-anak
- Panjang: 200-300 kata
- Membuat cerita yang menyenangkan, menarik, dan mendidik
- Hindari kekerasan atau konten yang menakutkan
- Akhiri dengan pesan moral yang jelas

PENTING: Tulis seluruh cerita dalam Bahasa Indonesia!
PROMPT;

        $userPrompt = <<<PROMPT
Karakter: {$characterName}
Tema: {$theme}
Pesan Moral: {$moralMessage}

Tulis cerita sekarang dalam Bahasa Indonesia:
PROMPT;

        return $systemPrompt . "\n\n" . $userPrompt;
    }

    /**
     * Build English Prompt
     * 
     * Prompts dalam Bahasa Inggris untuk menghasilkan cerita dalam bahasa Inggris
     * 
     * @param string $characterName
     * @param string $theme
     * @param string $moralMessage
     * @return string Prompt English
     */
    private function buildEnglishPrompt(
        string $characterName,
        string $theme,
        string $moralMessage
    ): string
    {
        $systemPrompt = <<<PROMPT
You are a creative storyteller for children aged 7-14.
Create an engaging story with:
- A clear beginning, middle, and end
- Simple, age-appropriate language (no difficult words)
- The given character as the main protagonist
- The specified theme incorporated naturally
- The moral message woven throughout the story
- Length: 200-300 words maximum
- Make it exciting, engaging, and educational
- No violence or scary content
- End with a clear moral message

Format: Write the story as continuous paragraphs without special formatting.
PROMPT;

        $userPrompt = <<<PROMPT
Character: {$characterName}
Theme: {$theme}
Moral Message: {$moralMessage}

Write the story now in English:
PROMPT;

        return $systemPrompt . "\n\n" . $userPrompt;
    }

    /**
     * Call Groq API dengan retry mechanism
     * 
     * Groq adalah service yang reliable tapi kadang ada temporary issues.
     * Dengan retry mechanism, kita bisa handle transient failures.
     * 
     * Exponential backoff strategy:
     * - Retry 1: wait 1 detik
     * - Retry 2: wait 2 detik
     * - Retry 3: wait 4 detik
     * 
     * @param string $prompt Prompt untuk Groq
     * @return string Story yang dihasilkan
     * @throws \Exception Jika semua retry gagal
     */
    private function callGroqApiWithRetry(string $prompt): string
    {
        while ($this->retryCount < $this->maxRetries) {
            try {
                return $this->callGroqApi($prompt);
            } catch (\Exception $e) {
                $this->retryCount++;

                if ($this->retryCount >= $this->maxRetries) {
                    throw new \Exception("Groq API failed after {$this->maxRetries} retries: " . $e->getMessage());
                }

                // Exponential backoff
                $waitTime = pow(2, $this->retryCount - 1);
                sleep($waitTime);
            }
        }

        throw new \Exception('Groq API call failed');
    }

    /**
     * Call Groq API
     * 
     * Method ini memanggil Groq API untuk generate story
     * Groq menggunakan OpenAI-compatible format untuk API-nya
     * 
     * Perbedaan dengan Gemini:
     * - Groq lebih cepat (fokus pada inference speed)
     * - Format mirip OpenAI (messages array dengan role & content)
     * - Support streaming (tapi kita gunakan non-streaming untuk simplicity)
     * 
     * @param string $prompt Prompt untuk Groq
     * @return string Story yang dihasilkan
     * @throws \Exception Jika API call gagal
     */
    private function callGroqApi(string $prompt): string
    {
        try {
            // ========================================
            // STEP 1: VALIDATE API KEY
            // ========================================
            if (empty($this->apiKey)) {
                throw new \Exception('Groq API Key tidak dikonfigurasi. Set via constructor atau setApiKey().');
            }

            // ========================================
            // STEP 2: BUILD REQUEST PAYLOAD
            // ========================================
            $requestPayload = $this->buildRequestPayload($prompt);

            // ========================================
            // STEP 3: INITIALIZE CURL
            // ========================================
            $curl = curl_init();

            // ========================================
            // STEP 4: SET CURL OPTIONS
            // ========================================
            curl_setopt_array($curl, [
                // URL endpoint
                CURLOPT_URL => $this->apiUrl,

                // HTTP Method: POST
                CURLOPT_CUSTOMREQUEST => 'POST',

                // Request Headers
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $this->apiKey,  // Groq uses Bearer token
                    'User-Agent: PHP-Groq-Provider/1.0',
                ],

                // Request Body (JSON payload)
                CURLOPT_POSTFIELDS => $requestPayload,

                // Timeout: 20 detik (Groq lebih cepat)
                CURLOPT_TIMEOUT => $this->timeout,

                // Connection timeout: 5 detik
                CURLOPT_CONNECTTIMEOUT => 5,

                // Return response as string
                CURLOPT_RETURNTRANSFER => true,

                // SSL verification
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,

                // Follow redirects
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_MAXREDIRS => 3,
            ]);

            // ========================================
            // STEP 5: EXECUTE CURL REQUEST
            // ========================================
            $response = curl_exec($curl);

            // ========================================
            // STEP 6: CHECK FOR CURL ERRORS
            // ========================================
            $curlErrorNumber = curl_errno($curl);
            $curlErrorMessage = curl_error($curl);
            $httpStatusCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

            curl_close($curl);

            // Error handling untuk curl
            if ($curlErrorNumber !== 0) {
                throw new \Exception("cURL Error [{$curlErrorNumber}]: {$curlErrorMessage}");
            }

            // ========================================
            // STEP 7: CHECK HTTP STATUS CODE
            // ========================================
            if ($httpStatusCode !== 200) {
                throw new \Exception("Groq API returned HTTP {$httpStatusCode}. Response: {$response}");
            }

            // ========================================
            // STEP 8: VALIDATE RESPONSE
            // ========================================
            if (empty($response)) {
                throw new \Exception('Groq API returned empty response');
            }

            // ========================================
            // STEP 9: PARSE JSON RESPONSE
            // ========================================
            $decodedResponse = json_decode($response, true);

            // Check if JSON decode failed
            if ($decodedResponse === null) {
                $jsonError = json_last_error_msg();
                throw new \Exception(
                    "Failed to decode Groq API response: {$jsonError}. Raw: {$response}"
                );
            }

            // ========================================
            // STEP 10: EXTRACT STORY FROM RESPONSE
            // ========================================
            $story = $this->extractStoryFromResponse($decodedResponse);

            if (empty($story)) {
                throw new \Exception('No story content found in Groq API response');
            }

            return $story;

        } catch (\Exception $e) {
            // Log error untuk debugging
            error_log('GroqProvider API Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Build Request Payload for Groq API
     * 
     * Groq menggunakan OpenAI-compatible format
     * Format: messages array dengan role (system/user) dan content
     * 
     * @param string $prompt User prompt (story idea)
     * @return string JSON payload
     */
    private function buildRequestPayload(string $prompt): string
    {
        // Define system message untuk AI behavior
        $systemMessage = <<<SYSTEM
You are a creative storyteller for children aged 7-14.
Create an engaging and fun story with:
1. A clear beginning, middle, and end
2. Simple, age-appropriate language (no difficult words)
3. The given character as the main protagonist
4. The specified theme incorporated naturally
5. The moral message woven throughout the story
6. Length: 200-300 words maximum
7. Make it exciting, engaging, and educational
8. No violence or scary content
9. End with a clear moral message

Format: Write the story as continuous paragraphs without special formatting.
SYSTEM;

        // Build OpenAI-compatible request format
        $requestData = [
            'model' => $this->model,  // e.g., 'mixtral-8x7b-32768'
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $systemMessage
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.7,           // Balanced creativity
            'top_p' => 0.95,                // Nucleus sampling
            'max_tokens' => 500,            // Max output (200-300 words)
            'stream' => false,              // Non-streaming for simplicity
        ];

        // Encode to JSON
        $jsonPayload = json_encode($requestData, JSON_UNESCAPED_UNICODE);

        // Validate JSON encoding
        if ($jsonPayload === false) {
            $jsonError = json_last_error_msg();
            throw new \Exception("Failed to encode request payload to JSON: {$jsonError}");
        }

        return $jsonPayload;
    }

    /**
     * Extract Story from Groq Response
     * 
     * Groq API response format (OpenAI-compatible):
     * {
     *     "choices": [
     *         {
     *             "message": {
     *                 "role": "assistant",
     *                 "content": "story text here"
     *             },
     *             "finish_reason": "stop"
     *         }
     *     ],
     *     "usage": {
     *         "prompt_tokens": X,
     *         "completion_tokens": Y,
     *         "total_tokens": Z
     *     }
     * }
     * 
     * @param array $decodedResponse Decoded JSON response dari API
     * @return string Story text atau empty string jika tidak ada
     */
    private function extractStoryFromResponse(array $decodedResponse): string
    {
        // ========================================
        // VALIDATE RESPONSE STRUCTURE
        // ========================================
        
        // Check if 'choices' key exists
        if (!isset($decodedResponse['choices'])) {
            throw new \Exception('Response missing "choices" field');
        }

        if (!is_array($decodedResponse['choices'])) {
            throw new \Exception('"choices" field is not an array');
        }

        // Check if choices array has at least one element
        if (count($decodedResponse['choices']) === 0) {
            throw new \Exception('Groq API returned empty choices array');
        }

        // ========================================
        // GET FIRST CHOICE
        // ========================================
        $firstChoice = $decodedResponse['choices'][0];

        // Validate choice structure
        if (!isset($firstChoice['message'])) {
            throw new \Exception('Choice missing "message" field');
        }

        if (!isset($firstChoice['message']['content'])) {
            throw new \Exception('Choice message missing "content" field');
        }

        // ========================================
        // EXTRACT TEXT FROM MESSAGE
        // ========================================
        $storyText = $firstChoice['message']['content'];

        // Remove whitespace
        $storyText = trim($storyText);

        // Validate not empty
        if (empty($storyText)) {
            throw new \Exception('Story text is empty');
        }

        return $storyText;
    }

    /**
     * Error response helper
     * 
     * @param string $message Error message
     * @return array Error response array
     */
    private function errorResponse(string $message): array
    {
        return [
            'success' => false,
            'story' => null,
            'provider' => $this->getProviderName(),
            'tokens_used' => null,
            'error' => $message,
            'timestamp' => date('Y-m-d H:i:s'),
        ];
    }

    /**
     * ========================================
     * INTERFACE IMPLEMENTATION METHODS
     * ========================================
     */

    /**
     * Get provider name
     * 
     * @return string Nama provider
     */
    public function getProviderName(): string
    {
        return $this->providerName;
    }

    /**
     * Check if provider is available
     * 
     * @return bool True jika provider siap digunakan
     */
    public function isAvailable(): bool
    {
        return $this->available;
    }

    /**
     * ========================================
     * UTILITY METHODS
     * ========================================
     */

    /**
     * Set language untuk story generation
     * 
     * @param string $language 'id' atau 'en'
     * @return void
     */
    public function setLanguage(string $language): void
    {
        if (in_array($language, ['id', 'en'])) {
            $this->language = $language;
        }
    }

    /**
     * Get current language setting
     * 
     * @return string 'id' atau 'en'
     */
    public function getLanguage(): string
    {
        return $this->language;
    }

    /**
     * Set API Key
     * 
     * @param string $apiKey
     * @return void
     */
    public function setApiKey(string $apiKey): void
    {
        $this->apiKey = $apiKey;
        $this->available = !empty($apiKey);
    }

    /**
     * Set model yang digunakan
     * 
     * @param string $model Model name (e.g., 'mixtral-8x7b-32768', 'llama2-70b-4096')
     * @return void
     */
    public function setModel(string $model): void
    {
        $this->model = $model;
    }

    /**
     * Get model yang digunakan
     * 
     * @return string
     */
    public function getModel(): string
    {
        return $this->model;
    }

    /**
     * Set timeout untuk API call
     * 
     * @param int $seconds
     * @return void
     */
    public function setTimeout(int $seconds): void
    {
        $this->timeout = $seconds;
    }

    /**
     * Set max retries
     * 
     * @param int $retries
     * @return void
     */
    public function setMaxRetries(int $retries): void
    {
        $this->maxRetries = $retries;
    }

    /**
     * Get API URL
     * 
     * @return string
     */
    public function getApiUrl(): string
    {
        return $this->apiUrl;
    }
}
?>
