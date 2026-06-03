<?php
/**
 * ========================================
 * HELPER FUNCTIONS
 * ========================================
 * 
 * Kumpulan fungsi-fungsi utility yang berguna
 * Dipanggil di mana-mana untuk keperluan umum
 */

/**
 * Get config value (Load config array once and cache it)
 * @param string $key Dot notation: 'app.name'
 * @param mixed $default
 * @return mixed
 */
if (!function_exists('config')) {
    function config($key = null, $default = null)
    {
        static $config = null;

        if ($config === null) {
            // Path dari app/helpers/ ke root config.php: naik 2 level
            $config = require __DIR__ . '/../../config.php';
        }

        if ($key === null) {
            return $config;
        }

        $keys = explode('.', $key);
        $value = $config;

        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }

        return $value;
    }
}

/**
 * Get environment variable
 * Prioritas: $_ENV → $_SERVER → config → default
 * @param string $key
 * @param mixed $default
 * @return mixed
 */
if (!function_exists('env')) {
    function env($key, $default = null)
    {
        // Cek $_ENV dulu
        if (isset($_ENV[$key])) {
            return $_ENV[$key];
        }
        
        // Cek $_SERVER (untuk environment variable yang di-set di server)
        if (isset($_SERVER[$key])) {
            return $_SERVER[$key];
        }
        
        // Cek di config.php
        // Contoh: env('GEMINI_API_KEY') akan cek config('ai.gemini.api_key')
        $configMap = [
            'GEMINI_API_KEY' => 'ai.gemini.api_key',
            'OPENAI_API_KEY' => 'ai.openai.api_key',
            'CLAUDE_API_KEY' => 'ai.claude.api_key',
        ];
        
        if (isset($configMap[$key])) {
            $configValue = config($configMap[$key]);
            if ($configValue !== null && $configValue !== '') {
                return $configValue;
            }
        }
        
        // Return default jika tidak ditemukan
        return $default;
    }
}

/**
 * Sanitize string input (prevent XSS)
 * @param string $string
 * @return string
 */
function sanitize($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email format
 * @param string $email
 * @return bool
 */
function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Generate random token
 * @param int $length
 * @return string
 */
function generateToken($length = 32)
{
    return bin2hex(random_bytes($length / 2));
}

/**
 * Check if request is AJAX
 * @return bool
 */
function isAjax()
{
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Check if request method is POST
 * @return bool
 */
function isPost()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Check if request method is GET
 * @return bool
 */
function isGet()
{
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

/**
 * Get current URL
 * @return string
 */
function currentUrl()
{
    $scheme = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $uri = $_SERVER['REQUEST_URI'];
    return $scheme . '://' . $host . $uri;
}

/**
 * Get base URL
 * @return string
 */
function baseUrl()
{
    $scheme = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    return $scheme . '://' . $host;
}

/**
 * Redirect dengan flash message
 * @param string $url
 * @param string $message
 * @param string $type 'success', 'error', 'warning', 'info'
 * @return void
 */
function redirectWith($url, $message, $type = 'info')
{
    $_SESSION['flash'][$type] = $message;
    header("Location: {$url}");
    exit;
}

/**
 * Format currency (Rupiah)
 * @param float $amount
 * @return string
 */
function formatCurrency($amount)
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

/**
 * Format date/time
 * @param string $datetime
 * @param string $format
 * @return string
 */
function formatDate($datetime, $format = 'd/m/Y H:i')
{
    return date($format, strtotime($datetime));
}

/**
 * Get time ago (misal: 5 menit yang lalu)
 * @param string $datetime
 * @return string
 */
function timeAgo($datetime)
{
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;

    if ($diff < 60) {
        return "baru saja";
    } elseif ($diff < 3600) {
        $minutes = intdiv($diff, 60);
        return "{$minutes} menit yang lalu";
    } elseif ($diff < 86400) {
        $hours = intdiv($diff, 3600);
        return "{$hours} jam yang lalu";
    } elseif ($diff < 604800) {
        $days = intdiv($diff, 86400);
        return "{$days} hari yang lalu";
    } else {
        $weeks = intdiv($diff, 604800);
        return "{$weeks} minggu yang lalu";
    }
}

/**
 * Truncate string dengan elipsis
 * @param string $string
 * @param int $length
 * @param string $suffix
 * @return string
 */
function truncate($string, $length = 100, $suffix = '...')
{
    if (strlen($string) <= $length) {
        return $string;
    }

    return substr($string, 0, $length) . $suffix;
}

/**
 * Convert array to string (untuk debug)
 * @param array $array
 * @return string
 */
function arrayToString($array)
{
    return '<pre>' . print_r($array, true) . '</pre>';
}

/**
 * Dump variable dan stop execution
 * @param mixed $var
 * @return void
 */
function dd($var)
{
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
    exit;
}

/**
 * Dump variable tanpa stop execution
 * @param mixed $var
 * @return void
 */
function dump($var)
{
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
}

/**
 * Check if string contains substring
 * @param string $haystack
 * @param string $needle
 * @return bool
 */
function strContains($haystack, $needle)
{
    return strpos($haystack, $needle) !== false;
}

/**
 * Check if string starts with
 * @param string $haystack
 * @param string $needle
 * @return bool
 */
function strStartsWith($haystack, $needle)
{
    return strpos($haystack, $needle) === 0;
}

/**
 * Check if string ends with
 * @param string $haystack
 * @param string $needle
 * @return bool
 */
function strEndsWith($haystack, $needle)
{
    $length = strlen($needle);
    return substr($haystack, -$length) === $needle;
}

/**
 * Generate slug dari string
 * @param string $string
 * @return string
 */
function slug($string)
{
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

/**
 * Create directory jika belum ada
 * @param string $path
 * @param int $mode
 * @return bool
 */
function makeDir($path, $mode = 0755)
{
    if (!is_dir($path)) {
        return mkdir($path, $mode, true);
    }
    return true;
}

/**
 * Delete file
 * @param string $path
 * @return bool
 */
function deleteFile($path)
{
    if (file_exists($path)) {
        return unlink($path);
    }
    return false;
}

/**
 * Get file size readable
 * @param int $bytes
 * @return string
 */
function formatBytes($bytes)
{
    $sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
    for ($i = 0; $bytes > 1024 && $i < count($sizes) - 1; $i++) {
        $bytes /= 1024;
    }
    return round($bytes, 2) . ' ' . $sizes[$i];
}
?>
