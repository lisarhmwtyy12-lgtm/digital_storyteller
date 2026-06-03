<?php
/**
 * ========================================
 * KONFIGURASI GLOBAL APLIKASI
 * ========================================
 * 
 * File ini berisi semua konfigurasi yang dibutuhkan aplikasi
 * Pisahkan dari production secrets (gunakan environment variables)
 */

return [
    /**
     * ========================================
     * Konfigurasi Aplikasi Umum
     * ========================================
     */
    'app' => [
        'name' => 'AI Digital Storyteller',
        'version' => '1.0.0',
        'description' => 'Aplikasi untuk membuat cerita digital interaktif bagi anak-anak',
        'environment' => 'development', // 'development', 'production'
        'timezone' => 'Asia/Jakarta',
        'locale' => 'id_ID',
    ],

    /**
     * ========================================
     * Konfigurasi Database (untuk fase 2)
     * ========================================
     */
    'database' => [
        'driver' => 'mysql',
        'host' => 'localhost',
        'port' => 3306,
        'database' => 'ai_storyteller',
        'username' => 'root',
        'password' => '', // Kosong untuk XAMPP default
        'charset' => 'utf8mb4',
        'prefix' => 'app_',
    ],

    /**
     * ========================================
     * Konfigurasi AI API (untuk fase 3)
     * ========================================
     * 
     * GROQ FREE (Recommended - Paling Cepat!):
     * - Model: mixtral-8x7b-32768 (gratis, sangat cepat)
     * - API Key dari: https://console.groq.com/keys
     * - Speed: 50x lebih cepat dari competitor
     */
    'ai' => [
        'provider' => 'groq', // ✅ Menggunakan Groq (paling cepat!)
        'openai' => [
            'api_key' => '', // TODO: Akan di-load dari env() di Phase 3
            'model' => 'gpt-3.5-turbo',
            'max_tokens' => 1000,
            'temperature' => 0.7,
        ],
        'gemini' => [
            'api_key' => '', // Placeholder - tidak digunakan sekarang
            'model' => 'gemini-pro',
        ],
        'groq' => [
            'api_key' => '"YOUR_GROQ_API_KEY"', // ✅ GROQ API KEY ANDA
            'model' => 'meta-llama/llama-4-scout-17b-16e-instruct', // ✅ Current active model (460+ tokens/sec!)
        ],
        'claude' => [
            'api_key' => '', // TODO: Akan di-load dari env() di Phase 3
            'model' => 'claude-3-sonnet',
        ],
    ],

    /**
     * ========================================
     * Konfigurasi Story Templates
     * ========================================
     */
    'story_types' => [
        'adventure' => [
            'label' => '🗻 Petualangan',
            'description' => 'Cerita penuh aksi dan eksplorasi',
            'prompt_hint' => 'Karakter, tempat petualangan, tantangan yang dihadapi...',
        ],
        'fantasy' => [
            'label' => '🧙 Fantasi Magis',
            'description' => 'Dunia magis dan penuh keajaiban',
            'prompt_hint' => 'Karakter spesial, kekuatan magis, musuh, tujuan...',
        ],
        'mystery' => [
            'label' => '🔍 Misteri',
            'description' => 'Cerita penuh teka-teki dan kejutan',
            'prompt_hint' => 'Misteri apa yang harus dipecahkan? Petunjuk awal...',
        ],
        'friendship' => [
            'label' => '👯 Persahabatan',
            'description' => 'Cerita tentang ikatan teman',
            'prompt_hint' => 'Karakter utama, bagaimana mereka bertemu, nilai persahabatan...',
        ],
        'nature' => [
            'label' => '🌳 Alam & Binatang',
            'description' => 'Cerita dengan latar alam dan hewan',
            'prompt_hint' => 'Binatang apa? Setting alam mana? Pesan apa?',
        ],
        'space' => [
            'label' => '🚀 Luar Angkasa',
            'description' => 'Petualangan di galaksi yang jauh',
            'prompt_hint' => 'Planet mana? Alien seperti apa? Misi apa?',
        ],
    ],

    /**
     * ========================================
     * Konfigurasi Upload File
     * ========================================
     */
    'upload' => [
        'enabled' => false, // Set true di fase dengan upload fitur
        'max_size' => 5 * 1024 * 1024, // 5MB
        'allowed_ext' => ['jpg', 'jpeg', 'png', 'gif'],
        'upload_path' => STORAGE_PATH . '/uploads/',
    ],

    /**
     * ========================================
     * Konfigurasi Security
     * ========================================
     */
    'security' => [
        'csrf_enabled' => true,
        'csrf_token_length' => 32,
        'password_hash_algo' => 'bcrypt',
        'password_hash_cost' => 10,
        'session_lifetime' => 3600, // 1 jam
    ],

    /**
     * ========================================
     * Konfigurasi Email (untuk fase dengan email)
     * ========================================
     */
    'mail' => [
        'driver' => 'smtp', // 'smtp' atau 'sendmail'
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'encryption' => 'tls',
        'username' => '', // TODO: Akan di-load dari env() di Phase 4
        'password' => '', // TODO: Akan di-load dari env() di Phase 4
        'from' => [
            'address' => 'noreply@aistoryteller.com',
            'name' => 'AI Storyteller',
        ],
    ],

    /**
     * ========================================
     * Konfigurasi Logging
     * ========================================
     */
    'logging' => [
        'enabled' => true,
        'channel' => 'file', // 'file' atau 'database'
        'log_path' => STORAGE_PATH . '/logs/',
        'log_level' => 'debug', // 'debug', 'info', 'warning', 'error'
    ],

    /**
     * ========================================
     * Konfigurasi Cache (untuk fase optimization)
     * ========================================
     */
    'cache' => [
        'driver' => 'file', // 'file', 'redis', 'memcache'
        'ttl' => 3600, // Time to live dalam detik
        'cache_path' => STORAGE_PATH . '/cache/',
    ],

    /**
     * ========================================
     * Konfigurasi Pagination
     * ========================================
     */
    'pagination' => [
        'per_page' => 15,
        'links' => 5,
    ],
];

/**
 * ========================================
 * HELPER FUNCTIONS
 * ========================================
 * NOTE: Functions env() dan config() dipindah ke app/helpers/FunctionHelpers.php
 * untuk menghindari conflict dengan helper functions lainnya
 */
?>
