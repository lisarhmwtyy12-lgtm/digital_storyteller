<?php
/**
 * ========================================
 * LANGUAGE HELPER
 * ========================================
 * 
 * Helper untuk manajemen multi-bahasa
 * Mendukung: Indonesia (default), English
 * 
 * Usage:
 * lang('form.character_name') // Ambil teks dari language file
 * lang('form.theme') // Bahasa akan ditentukan oleh session/config
 * 
 * File: app/helpers/Language.php
 */

// Language cache
$_lang_cache = [];
$_lang_current_language = null;

/**
 * Get language string
 * Menggunakan dot notation untuk nested keys
 * 
 * @param string $key Dot notation key (e.g., 'form.character_name')
 * @param string $default Default value jika key tidak ditemukan
 * @return string Language string
 */
if (!function_exists('lang')) {
    function lang($key = null, $default = null)
    {
        global $_lang_current_language;
        static $language = null;
        static $translations = [];
        
        // Get current language dari session
        $sessionLanguage = isset($_SESSION['language']) ? $_SESSION['language'] : 'id';
        if (!in_array($sessionLanguage, ['id', 'en'])) {
            $sessionLanguage = 'id';
        }
        
        // Check if language has changed (force reload if needed)
        if ($language !== $sessionLanguage) {
            $language = $sessionLanguage;
            
            // Load language file
            $langFile = __DIR__ . '/../../resources/lang/' . $language . '.php';
            if (file_exists($langFile)) {
                $translations = require $langFile;
            } else {
                // Fallback ke Indonesian jika file tidak ada
                $langFile = __DIR__ . '/../../resources/lang/id.php';
                if (file_exists($langFile)) {
                    $translations = require $langFile;
                }
            }
        }
        
        // Jika key null, return semua translations
        if ($key === null) {
            return $translations;
        }
        
        // Parse dot notation (e.g., 'form.character_name')
        $keys = explode('.', $key);
        $value = $translations;
        
        foreach ($keys as $k) {
            if (is_array($value) && isset($value[$k])) {
                $value = $value[$k];
            } else {
                // Key tidak ditemukan
                return $default ?? "[$key]";
            }
        }
        
        return $value;
    }
}

/**
 * Get current language
 * @return string 'id' atau 'en'
 */
if (!function_exists('currentLanguage')) {
    function currentLanguage()
    {
        return isset($_SESSION['language']) ? $_SESSION['language'] : 'id';
    }
}

/**
 * Set language
 * @param string $lang 'id' atau 'en'
 * @return void
 */
if (!function_exists('setLanguage')) {
    function setLanguage($lang)
    {
        if (in_array($lang, ['id', 'en'])) {
            $_SESSION['language'] = $lang;
        }
    }
}

/**
 * Get all available languages
 * @return array
 */
if (!function_exists('getAvailableLanguages')) {
    function getAvailableLanguages()
    {
        return [
            'id' => [
                'code' => 'id',
                'name' => 'Bahasa Indonesia',
                'flag' => '🇮🇩',
            ],
            'en' => [
                'code' => 'en',
                'name' => 'English',
                'flag' => '🇬🇧',
            ],
        ];
    }
}
?>
