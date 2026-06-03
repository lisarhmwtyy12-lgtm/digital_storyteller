<?php
/**
 * ========================================
 * GEMINI PROVIDER
 * ========================================
 * 
 * Class ini mengimplementasikan AiProviderInterface untuk Google Gemini API.
 * Bertanggung jawab untuk generate story menggunakan Gemini AI.
 * 
 * Strategy Pattern:
 * - Interface: AiProviderInterface (define contract)
 * - Strategy 1: GeminiProvider (konkrit implementation untuk Gemini)
 * - Strategy 2: GroqProvider (konkrit implementation untuk Groq)
 * 
 * Keuntungan Strategy Pattern:
 * - Bisa swap provider tanpa mengubah kode utama
 * - Setiap provider bisa punya logic berbeda
 * - Easy testing dengan mock provider
 * - Mudah menambah provider baru
 * 
 * File: app/providers/GeminiProvider.php
 */

namespace App\Providers;

use App\Interfaces\AiProviderInterface;

/**
 * GeminiProvider
 * 
 * Class untuk generate story menggunakan Google Gemini API
 * Implements interface AiProviderInterface
 * 
 * Fitur:
 * - Generate story dengan Gemini
 * - Error handling
 * - Response formatting
 * - Token counting
 * 
 * Usage:
 * $provider = new GeminiProvider('your-api-key');
 * $result = $provider->generateStory('Anak Hero', 'adventure', 'Keberanian');
 */
class GeminiProvider implements AiProviderInterface
{
    /**
     * API Key untuk Gemini
     * @var string
     */
    private string $apiKey;

    /**
     * Nama provider
     * @var string
     */
    private string $providerName = 'Gemini';

    /**
     * URL endpoint Gemini API
     * @var string
     */
    private string $apiUrl = 'https://generativelanguage.googleapis.com/v1/models/{MODEL}:generateContent';

    /**
     * Model yang digunakan
     * Opsi: 'gemini-pro' (free tier), 'gemini-1.5-pro', 'gemini-1.5-flash' (paid)
     * @var string
     */
    private string $model = 'gemini-pro';

    /**
     * Status availability
     * @var bool
     */
    private bool $available = false;

    /**
     * Request timeout dalam detik
     * @var int
     */
    private int $timeout = 30;

    /**
     * Constructor
     * 
     * @param string $apiKey API Key untuk Gemini
     * @param string $model Model yang digunakan (default: gemini-pro untuk free tier)
     */
    public function __construct(string $apiKey = '', string $model = 'gemini-pro')
    {
        $this->apiKey = $apiKey;
        $this->model = $model;
        $this->available = !empty($apiKey);
    }

    /**
     * ========================================
     * MAIN METHOD: Generate Story
     * ========================================
     * 
     * Method utama yang menghasilkan cerita dari Gemini
     * Mengimplementasikan interface AiProviderInterface
     */
    public function generateStory(
        string $characterName,
        string $theme,
        string $moralMessage
    ): array
    {
        try {
            // Validasi input
            $this->validateInputs($characterName, $theme, $moralMessage);

            // Check apakah provider available
            if (!$this->isAvailable()) {
                return $this->errorResponse('Gemini provider tidak tersedia atau API key tidak dikonfigurasi');
            }

            // Build prompt untuk Gemini
            $prompt = $this->buildPrompt($characterName, $theme, $moralMessage);

            // Call Gemini API (placeholder - akan diimplementasi di Phase 3)
            $story = $this->callGeminiApi($prompt);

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
     * Build prompt untuk Gemini
     * 
     * Membuat prompt yang akan dikirim ke Gemini dengan struktur yang jelas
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
        $systemPrompt = <<<PROMPT
Kamu adalah penulis cerita digital yang kreatif untuk anak-anak.
Buatlah cerita yang:
- Menarik dan menghibur
- Sesuai dengan tema yang diminta
- Mengandung pesan moral yang bermakna
- Bahasa yang mudah dipahami anak-anak (7-14 tahun)
- Panjang: 200-300 kata

PROMPT;

        $userPrompt = <<<PROMPT
Buatkan cerita dengan detail berikut:

Karakter Utama: {$characterName}
Tema Cerita: {$theme}
Pesan Moral: {$moralMessage}

Silakan mulai cerita sekarang:
PROMPT;

        return $systemPrompt . "\n\n" . $userPrompt;
    }

    /**
     * ========================================
     * CALL GEMINI API - IMPLEMENTATION
     * ========================================
     * 
     * Method ini memanggil Google Gemini API menggunakan cURL POST request
     * Implementasi production-ready dengan error handling lengkap
     * 
     * API Endpoint: https://generativelanguage.googleapis.com/v1/models/gemini-pro:generateContent
     * Method: POST
     * Format: JSON
     * 
     * @param string $prompt Prompt untuk Gemini
     * @return string Story yang dihasilkan
     * @throws \Exception Jika API call gagal
     */
    private function callGeminiApi(string $prompt): string
    {
        try {
            // ========================================
            // STEP 1: VALIDATE API KEY
            // ========================================
            if (empty($this->apiKey)) {
                throw new \Exception('Gemini API Key tidak dikonfigurasi. Set via constructor atau setApiKey().');
            }

            // ========================================
            // STEP 2: BUILD REQUEST PAYLOAD
            // ========================================
            $requestPayload = $this->buildRequestPayload($prompt);

            // ========================================
            // STEP 3: PREPARE CURL REQUEST
            // ========================================
            $curl = curl_init();

            // ========================================
            // STEP 4: SET CURL OPTIONS
            // ========================================
            // Build endpoint URL dengan model yang dipilih
            $apiUrl = str_replace('{MODEL}', $this->model, $this->apiUrl);
            $apiEndpoint = $apiUrl . '?key=' . urlencode($this->apiKey);

            curl_setopt_array($curl, [
                // URL endpoint
                CURLOPT_URL => $apiEndpoint,

                // HTTP Method: POST
                CURLOPT_CUSTOMREQUEST => 'POST',

                // Request Headers
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'User-Agent: PHP-Gemini-Provider/1.0',
                ],

                // Request Body (JSON payload)
                CURLOPT_POSTFIELDS => $requestPayload,

                // Timeout: 30 detik
                CURLOPT_TIMEOUT => $this->timeout,

                // Connection timeout: 5 detik
                CURLOPT_CONNECTTIMEOUT => 5,

                // Return response sebagai string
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
                throw new \Exception(
                    "cURL Error [{$curlErrorNumber}]: {$curlErrorMessage}"
                );
            }

            // ========================================
            // STEP 7: CHECK HTTP STATUS CODE
            // ========================================
            if ($httpStatusCode !== 200) {
                throw new \Exception(
                    "Gemini API returned HTTP {$httpStatusCode}. Response: {$response}"
                );
            }

            // ========================================
            // STEP 8: VALIDATE RESPONSE
            // ========================================
            if (empty($response)) {
                throw new \Exception('Gemini API returned empty response');
            }

            // ========================================
            // STEP 9: PARSE JSON RESPONSE
            // ========================================
            $decodedResponse = json_decode($response, true);

            // Check if JSON decode failed
            if ($decodedResponse === null) {
                $jsonError = json_last_error_msg();
                throw new \Exception(
                    "Failed to decode Gemini API response: {$jsonError}. Raw: {$response}"
                );
            }

            // ========================================
            // STEP 10: EXTRACT STORY FROM RESPONSE
            // ========================================
            $story = $this->extractStoryFromResponse($decodedResponse);

            if (empty($story)) {
                throw new \Exception('No story content found in Gemini API response');
            }

            return $story;

        } catch (\Exception $e) {
            // Log error untuk debugging
            error_log('GeminiProvider API Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * ========================================
     * BUILD REQUEST PAYLOAD FOR GEMINI API
     * ========================================
     * 
     * Membangun JSON payload untuk Gemini API request
     * Format sesuai dengan Gemini API specification
     * 
     * Reference: https://ai.google.dev/docs
     * 
     * @param string $prompt User prompt (story idea)
     * @return string JSON payload
     */
    private function buildRequestPayload(string $prompt): string
    {
        // ========================================
        // SYSTEM PROMPT (Personality)
        // ========================================
        // Definisikan personality & behavior dari AI
        $systemPrompt = <<<SYSTEM
Anda adalah pendongeng profesional untuk anak-anak usia 7-14 tahun.

Instruksi:
1. Buat cerita yang ceria, menyenangkan, dan mudah dipahami
2. Gunakan bahasa sederhana tanpa kata-kata sulit
3. Cerita harus mengandung pesan moral yang bermakna
4. Panjang cerita: 150-200 kata MAKSIMAL
5. Gunakan dialog jika memungkinkan
6. Akhiri dengan pesan moral yang jelas
7. Jangan gunakan kekerasan atau topik menakutkan
8. Buat cerita yang menghibur dan edukatif

Format Response:
Berikan cerita dalam format paragraf yang rapi, tanpa markup khusus.
SYSTEM;

        // ========================================
        // BUILD REQUEST STRUCTURE
        // ========================================
        // Gemini Pro format: System + contents terpisah
        $requestData = [
            // User content (prompt) - WITHOUT system field untuk Gemini Pro
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        [
                            'text' => $systemPrompt . "\n\n" . $prompt
                        ]
                    ]
                ]
            ],
            // Generation config
            'generationConfig' => [
                'temperature' => 0.7,           // Creativity level (0-1)
                'topK' => 40,                   // Token diversity
                'topP' => 0.95,                 // Nucleus sampling
                'maxOutputTokens' => 500,       // Max output length (untuk 150-200 kata)
            ],
            // Safety settings
            'safetySettings' => [
                [
                    'category' => 'HARM_CATEGORY_HARASSMENT',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ],
                [
                    'category' => 'HARM_CATEGORY_HATE_SPEECH',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ],
                [
                    'category' => 'HARM_CATEGORY_SEXUALLY_EXPLICIT',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ],
                [
                    'category' => 'HARM_CATEGORY_DANGEROUS_CONTENT',
                    'threshold' => 'BLOCK_MEDIUM_AND_ABOVE'
                ],
            ]
        ];

        // ========================================
        // ENCODE TO JSON
        // ========================================
        $jsonPayload = json_encode($requestData, JSON_UNESCAPED_UNICODE);

        // Validate JSON encoding
        if ($jsonPayload === false) {
            $jsonError = json_last_error_msg();
            throw new \Exception("Failed to encode request payload to JSON: {$jsonError}");
        }

        return $jsonPayload;
    }

    /**
     * ========================================
     * EXTRACT STORY FROM GEMINI RESPONSE
     * ========================================
     * 
     * Parse Gemini API response dan ekstrak story text
     * Response structure dari Gemini:
     * {
     *     "candidates": [
     *         {
     *             "content": {
     *                 "parts": [
     *                     {
     *                         "text": "story content here"
     *                     }
     *                 ]
     *             }
     *         }
     *     ]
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
        
        // Check if 'candidates' key exists
        if (!isset($decodedResponse['candidates'])) {
            throw new \Exception('Response missing "candidates" field');
        }

        if (!is_array($decodedResponse['candidates'])) {
            throw new \Exception('"candidates" field is not an array');
        }

        // Check if candidates array has at least one element
        if (count($decodedResponse['candidates']) === 0) {
            throw new \Exception('Gemini API returned empty candidates array');
        }

        // ========================================
        // GET FIRST CANDIDATE
        // ========================================
        $firstCandidate = $decodedResponse['candidates'][0];

        // Validate candidate structure
        if (!isset($firstCandidate['content'])) {
            throw new \Exception('Candidate missing "content" field');
        }

        if (!isset($firstCandidate['content']['parts'])) {
            throw new \Exception('Candidate content missing "parts" field');
        }

        // ========================================
        // EXTRACT TEXT FROM PARTS
        // ========================================
        $parts = $firstCandidate['content']['parts'];

        if (!is_array($parts) || count($parts) === 0) {
            throw new \Exception('No parts found in candidate content');
        }

        // Get first part
        $firstPart = $parts[0];

        if (!isset($firstPart['text'])) {
            throw new \Exception('Part missing "text" field');
        }

        // ========================================
        // VALIDATE & CLEAN TEXT
        // ========================================
        $storyText = $firstPart['text'];

        // Remove whitespace
        $storyText = trim($storyText);

        // Validate not empty
        if (empty($storyText)) {
            throw new \Exception('Extracted story text is empty');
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
