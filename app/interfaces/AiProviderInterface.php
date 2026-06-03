<?php
/**
 * ========================================
 * AI PROVIDER INTERFACE
 * ========================================
 * 
 * Interface ini mendefinisikan contract (kontrak) untuk semua AI Provider.
 * Semua class yang mengimplementasikan interface ini HARUS memiliki method
 * yang didefinisikan di sini.
 * 
 * Konsep: Interface adalah blueprint yang menentukan apa yang harus dilakukan,
 * bukan BAGAIMANA cara melakukannya (implementation).
 * 
 * Keuntungan:
 * - Memastikan konsistensi method di semua provider
 * - Mudah menambah provider baru
 * - Mudah di-test (testing interface, bukan implementation)
 * - Code lebih flexible dan maintainable
 * 
 * File: app/interfaces/AiProviderInterface.php
 */

namespace App\Interfaces;

/**
 * AiProviderInterface
 * 
 * Interface untuk semua AI Provider (Gemini, Groq, OpenAI, etc.)
 * Menetapkan method yang HARUS ada di setiap provider
 * 
 * Usage:
 * class GeminiProvider implements AiProviderInterface { ... }
 * class GroqProvider implements AiProviderInterface { ... }
 */
interface AiProviderInterface
{
    /**
     * Generate story berdasarkan parameter yang diberikan
     * 
     * Method ini menghasilkan cerita digital dengan parameter:
     * - characterName: Nama karakter utama dalam cerita
     * - theme: Tema cerita (adventure, fantasy, mystery, dll)
     * - moralMessage: Pesan moral yang ingin disampaikan dalam cerita
     * 
     * @param string $characterName Nama karakter utama
     * @param string $theme Tema cerita (adventure, fantasy, mystery, friendship, nature, space)
     * @param string $moralMessage Pesan moral untuk cerita
     * 
     * @return array Response array dengan struktur:
     *         [
     *             'success' => bool,                    // Status berhasil/gagal
     *             'story' => string,                    // Isi cerita
     *             'provider' => string,                 // Nama provider yang digunakan
     *             'tokens_used' => int|null,            // Jumlah tokens yang digunakan
     *             'error' => string|null,               // Error message jika gagal
     *             'timestamp' => datetime,              // Waktu generate
     *         ]
     * 
     * @throws \Exception Jika ada error saat generate story
     * 
     * Example:
     * $provider = new GeminiProvider();
     * $result = $provider->generateStory(
     *     'Putri Aurora',
     *     'fantasy',
     *     'Keberanian dalam menghadapi ketakutan'
     * );
     * 
     * if ($result['success']) {
     *     echo $result['story'];
     * } else {
     *     echo "Error: " . $result['error'];
     * }
     */
    public function generateStory(
        string $characterName,
        string $theme,
        string $moralMessage
    ): array;

    /**
     * Get provider name/identifier
     * 
     * @return string Nama provider (e.g., 'Gemini', 'Groq', 'OpenAI')
     */
    public function getProviderName(): string;

    /**
     * Check if provider is available/configured
     * 
     * @return bool True jika provider siap digunakan
     */
    public function isAvailable(): bool;
}
?>
