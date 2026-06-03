<?php
/**
 * ========================================
 * BAHASA INDONESIA - Language File
 * ========================================
 * 
 * File ini berisi semua string bahasa Indonesia
 * Diorganisir dalam struktur nested array
 * 
 * File: resources/lang/id.php
 */

return [
    // ========================================
    // APP / APLIKASI
    // ========================================
    'app' => [
        'name' => 'AI Digital Storyteller',
        'title' => 'Buat Cerita Ajaib dengan AI',
        'subtitle' => '🌙 Buat Cerita Ajaib Bersama AI 🌙',
        'description' => 'Tulis prompt cerita impianmu, dan biarkan AI menciptakan cerita yang menakjubkan!',
        'tagline' => 'Cerita yang Menakjubkan untuk Anak-anak Indonesia',
    ],

    // ========================================
    // FORM LABELS
    // ========================================
    'form' => [
        'title' => '📖 Mari Membuat Cerita!',
        'character_name' => '👤 Nama Karakter Utama:',
        'character_name_hint' => '💡 Siapa tokoh utama dalam cerita? (minimal 2 karakter)',
        'character_name_placeholder' => 'Contoh: Putri Aurora, Anak Berani, Anak Petualang...',
        'theme' => '🎭 Pilih Jenis Cerita:',
        'theme_placeholder' => '-- Pilih Tema --',
        'moral_message' => '💭 Pesan Moral Cerita:',
        'moral_message_hint' => '💡 Apa pesan/nilai yang ingin disampaikan dalam cerita? (minimal 5 karakter)',
        'moral_message_placeholder' => 'Contoh: Keberanian dalam menghadapi ketakutan, Pentingnya persahabatan, Kerja sama membuat segalanya mungkin...',
        'submit_button' => '✨ Buat Cerita Sekarang ✨',
        'reset_button' => '🔄 Reset',
    ],

    // ========================================
    // THEMES
    // ========================================
    'themes' => [
        'adventure' => '🗻 Petualangan',
        'fantasy' => '🧙 Fantasi Magis',
        'mystery' => '🔍 Misteri',
        'friendship' => '👯 Persahabatan',
        'nature' => '🌳 Alam & Binatang',
        'space' => '🚀 Luar Angkasa',
    ],

    // ========================================
    // ALERTS / PESAN
    // ========================================
    'alerts' => [
        'success' => '✨ Cerita berhasil dibuat!',
        'error_title' => '⚠️ Oops!',
        'error_subtitle' => '⚠️ Oops! Terjadi Kesalahan',
    ],

    // ========================================
    // VALIDATION ERRORS
    // ========================================
    'validation' => [
        'character_name_required' => '👤 Nama karakter tidak boleh kosong!',
        'character_name_min' => '👤 Nama karakter minimal 2 karakter!',
        'theme_required' => '🎭 Pilih tema cerita!',
        'moral_message_required' => '💭 Pesan moral tidak boleh kosong!',
        'moral_message_min' => '💭 Pesan moral minimal 5 karakter!',
    ],

    // ========================================
    // API ERRORS
    // ========================================
    'api_errors' => [
        'groq_key_not_configured' => '⚠️ Groq API Key tidak dikonfigurasi. Silakan set GROQ_API_KEY di config.php',
        'api_failed' => '❌ API gagal memproses permintaan',
        'invalid_response' => '❌ Respons API tidak valid',
        'network_error' => '❌ Terjadi kesalahan jaringan',
    ],

    // ========================================
    // RESULT SECTION
    // ========================================
    'result' => [
        'title' => '📚 Hasil Cerita Kamu 📚',
        'moral_message_label' => '💭 Pesan Moral Cerita:',
        'story_content_label' => '📖 Cerita Hasil AI:',
        'provider_label' => 'Provider:',
        'story_badges' => [
            'character' => '👤',
            'theme' => '🎭',
            'provider' => 'Provider:',
        ],
        'buttons' => [
            'new_story' => '📝 Buat Cerita Baru',
            'save_story' => '💾 Simpan Cerita',
            'share_story' => '📤 Bagikan',
        ],
    ],

    // ========================================
    // INFO CARDS
    // ========================================
    'info_cards' => [
        'step1_title' => '🎯 Tulis Ide Cerita',
        'step1_desc' => 'Ceritakan ide cerita impianmu dengan detail lengkap dan karakter favorit!',
        'step2_title' => '🤖 AI Menciptakan',
        'step2_desc' => 'Biarkan AI mengubah ide mu menjadi cerita yang menakjubkan dan menarik!',
        'step3_title' => '📖 Baca & Nikmati',
        'step3_desc' => 'Baca cerita hasil AI, simpan, dan bagikan dengan teman-teman mu!',
    ],

    // ========================================
    // FOOTER
    // ========================================
    'footer' => [
        'copyright' => '🌟 AI Digital Storyteller v%s 🌟',
        'tagline' => 'Dibuat dengan ❤️ untuk anak-anak yang suka bercerita',
        'rights' => '&copy; 2026 - Semua hak dilindungi',
    ],

    // ========================================
    // LANGUAGE SELECTOR
    // ========================================
    'language' => [
        'title' => '🌐 Pilih Bahasa:',
        'indonesian' => '🇮🇩 Indonesia',
        'english' => '🇬🇧 English',
    ],
];
?>
