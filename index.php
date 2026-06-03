<?php
/**
 * ========================================
 * AI DIGITAL STORYTELLER UNTUK ANAK
 * ========================================
 * 
 * Project: Web App Storytelling AI
 * Author: Your Name
 * Version: 1.0.0
 * Description: Aplikasi untuk membuat cerita digital interaktif bagi anak-anak
 * 
 * Struktur MVC:
 * - app/models/   : Logika data dan business logic
 * - app/controllers/ : Pengontrol alur aplikasi
 * - app/views/    : Template HTML
 * - public/       : Assets (CSS, JS, Images)
 * - storage/      : File sementara dan logs
 * - resources/    : File resources (language, config)
 */

// ==========================================
// NAMESPACE IMPORTS
// ==========================================
use App\Services\AiService;
use App\Providers\GeminiProvider;

// ==========================================
// 1. KONFIGURASI DASAR
// ==========================================

// Error handling untuk development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Konfigurasi timezone
date_default_timezone_set('Asia/Jakarta');

// Definisi path konstanta
define('BASE_PATH', __DIR__);
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');

// Load config
require_once 'config.php';

// Load helpers
require_once 'app/helpers/Helpers.php';
require_once 'app/helpers/Language.php';

// Get config
$appConfig = config();

// ==========================================
// 2. AUTOLOADER - Memuat class otomatis
// ==========================================

/**
 * Fungsi untuk autoload class dari folder app
 * Handles: App\Services\AiService → app/Services/AiService.php
 * @param string $class Nama class yang akan dimuat (dengan namespace)
 */
spl_autoload_register(function($class) {
    // Handle App\ namespace
    if (strpos($class, 'App\\') === 0) {
        // Remove 'App\' prefix
        $classPath = substr($class, 4);
        
        // Convert namespace to file path (Linux case-sensitive hosting fix)
        $parts = explode('\\', $classPath);
        if (!empty($parts)) {
            $parts[0] = strtolower($parts[0]);
        }
        $file = APP_PATH . '/' . implode('/', $parts) . '.php';
        
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
    
    // Fallback untuk class tanpa namespace
    $file = APP_PATH . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// ==========================================
// 3. KONEKSI DATABASE (Placeholder - akan diimplementasi kemudian)
// ==========================================

// TODO: Setup database connection nanti
// $db = new Database($config['db']);

// ==========================================
// 4. SESSION MANAGEMENT & LANGUAGE
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Initialize language in session jika belum ada
if (!isset($_SESSION['language'])) {
    $_SESSION['language'] = 'id'; // Default Indonesian
}

// Handle language switching
if (isset($_GET['lang']) && in_array($_GET['lang'], ['id', 'en'])) {
    setLanguage($_GET['lang']);
    // Clear any language-related cache if needed
    // Redirect to remove ?lang parameter from URL
    header('Location: ?');
    exit;
}

// ==========================================
// 5. ROUTING DASAR
// ==========================================

// Ambil request method dan path
$request_method = $_SERVER['REQUEST_METHOD'];
$request_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Hapus prefix path jika ada
$base_url = '/ai-storyteller'; // Sesuaikan dengan folder project Anda
$current_page = str_replace($base_url, '', $request_path);
if (empty($current_page)) {
    $current_page = '/';
}

// ==========================================
// 6. HANDLE REQUEST
// ==========================================

// Jika form disubmit (POST request)
$form_data = [];
$result_story = null;
$ai_service_result = null;

if ($request_method === 'POST' && isset($_POST['submit'])) {
    // Ambil input dari form
    $character_name = isset($_POST['character_name']) ? trim($_POST['character_name']) : '';
    $theme = isset($_POST['theme']) ? trim($_POST['theme']) : '';
    $moral_message = isset($_POST['moral_message']) ? trim($_POST['moral_message']) : '';
    
    // Validasi input
    $errors = [];
    
    if (empty($character_name)) {
        $errors[] = lang('validation.character_name_required');
    } else if (strlen($character_name) < 2) {
        $errors[] = lang('validation.character_name_min');
    }
    
    if (empty($theme)) {
        $errors[] = lang('validation.theme_required');
    }
    
    if (empty($moral_message)) {
        $errors[] = lang('validation.moral_message_required');
    } else if (strlen($moral_message) < 5) {
        $errors[] = lang('validation.moral_message_min');
    }
    
    // Jika ada error validasi
    if (!empty($errors)) {
        $form_data['error'] = implode('<br>', $errors);
    } else {
        // Simpan data form
        $form_data['character_name'] = htmlspecialchars($character_name);
        $form_data['theme'] = htmlspecialchars($theme);
        $form_data['moral_message'] = htmlspecialchars($moral_message);
        
        // ========================================
        // CALL AI SERVICE - Generate Story
        // ========================================
        try {
            // Get Groq API Key dan Model dari config
            $groq_api_key = config('ai.groq.api_key');
            $groq_model = config('ai.groq.model', 'mixtral-8x7b-32768');
            
            // Get current language dari session
            $currentLanguage = currentLanguage(); // This gets from $_SESSION['language']
            
            // Jika API key tidak ada, tampilkan error
            if (empty($groq_api_key)) {
                $form_data['error'] = lang('api_errors.groq_key_not_configured');
            } else {
                // Instantiate AiService
                $aiService = new \App\Services\AiService();
                
                // Register Groq Provider dengan API Key, Model, dan Language
                // PENTING: Pass language dari session ke provider!
                $groqProvider = new \App\Providers\GroqProvider($groq_api_key, $groq_model, $currentLanguage);
                $aiService->registerProvider('groq', $groqProvider);
                
                // Set Groq as active provider
                $aiService->setActiveProvider('groq');
                
                // Call generateStory method
                $ai_service_result = $aiService->generateStory(
                    $character_name,
                    $theme,
                    $moral_message
                );
                
                // Check result
                if ($ai_service_result['success']) {
                    $form_data['success'] = '✨ Cerita berhasil dibuat!';
                    $form_data['story'] = $ai_service_result['story'];
                    $form_data['provider'] = $ai_service_result['provider'];
                } else {
                    $form_data['error'] = '❌ ' . $ai_service_result['error'];
                }
            }
        } catch (\Exception $e) {
            $form_data['error'] = '❌ Error: ' . $e->getMessage();
        }
    }
}

// ==========================================
// 7. LOAD VIEW (TEMPLATE HTML)
// ==========================================

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <!-- ============================================
         METADATA & CHARSET
         ============================================ -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Aplikasi storytelling AI untuk anak-anak yang interaktif dan menyenangkan">
    <meta name="keywords" content="cerita, storytelling, AI, anak-anak, digital">
    <meta name="author" content="Your Name">
    
    <!-- ============================================
         TITLE
         ============================================ -->
    <title><?php echo sanitize(lang('app.name')); ?> - <?php echo sanitize(lang('app.title')); ?></title>
    
    <!-- ============================================
         TAILWIND CSS CDN - Untuk styling
         ============================================ -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- ============================================
         CUSTOM STYLE - Warna ramah anak
         ============================================ -->
    <style>
        /* Warna dasar yang soft dan aman untuk anak */
        :root {
            --primary: #FF6B9D;      /* Pink lembut */
            --secondary: #4ECDC4;    /* Teal cerah */
            --accent: #FFE66D;       /* Kuning hangat */
            --success: #95E1D3;      /* Mint lembut */
            --warning: #F38181;      /* Salmon lembut */
        }

        /* Animasi sederhana */
        @keyframes bounce-subtle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        @keyframes fade-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .bounce-subtle {
            animation: bounce-subtle 2s infinite;
        }

        .fade-in {
            animation: fade-in 0.5s ease-out;
        }

        /* Custom card dengan shadow halus */
        .card-child {
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(255, 107, 157, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-child:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(255, 107, 157, 0.2);
        }

        /* Tombol custom ramah anak */
        .btn-child {
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 16px;
            padding: 12px 24px;
        }

        .btn-child-primary {
            background: linear-gradient(135deg, #FF6B9D 0%, #FF8A9B 100%);
            color: white;
        }

        .btn-child-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(255, 107, 157, 0.4);
        }

        /* Textarea custom */
        .textarea-child {
            border-radius: 12px;
            border: 2px solid #FFE66D;
            font-size: 16px;
            padding: 12px 16px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            transition: border-color 0.3s ease;
        }

        .textarea-child:focus {
            outline: none;
            border-color: #FF6B9D;
            box-shadow: 0 0 10px rgba(255, 107, 157, 0.2);
        }

        /* Select custom */
        .select-child {
            border-radius: 12px;
            border: 2px solid #4ECDC4;
            padding: 10px 12px;
            font-size: 16px;
            cursor: pointer;
            transition: border-color 0.3s ease;
        }

        .select-child:focus {
            outline: none;
            border-color: #FF6B9D;
        }

        /* Alert messages */
        .alert-container {
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
            animation: fade-in 0.4s ease-out;
        }

        .alert-success {
            background-color: #E8F8F5;
            border-left: 4px solid #95E1D3;
            color: #0B7285;
        }

        .alert-error {
            background-color: #FDF2F0;
            border-left: 4px solid #F38181;
            color: #922B21;
        }

        /* Header gradient */
        .header-gradient {
            background: linear-gradient(135deg, #FF6B9D 0%, #4ECDC4 100%);
            color: white;
        }

        /* Result card animation */
        .result-card {
            animation: fade-in 0.6s ease-out;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-purple-100 via-pink-50 to-blue-100 min-h-screen">
    
    <!-- ============================================
         HEADER APLIKASI - RESPONSIVE
         ============================================ -->
    <header class="header-gradient shadow-lg">
        <div class="max-w-5xl mx-auto px-4 md:px-6 lg:px-8 py-6 md:py-8 lg:py-10 text-center">
            <!-- Logo/Title - Responsive Font Sizes -->
            <h1 class="text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold mb-2 md:mb-3 bounce-subtle">
                ✨ <?php echo sanitize(lang('app.name')); ?> ✨
            </h1>
            <!-- Subtitle - Responsive Font Sizes -->
            <p class="text-sm sm:text-base md:text-lg lg:text-xl opacity-90 mb-2">
                <?php echo lang('app.subtitle'); ?>
            </p>
        
            <!-- Description - Responsive Font Sizes -->
            <p class="text-xs sm:text-sm md:text-base opacity-80 max-w-2xl mx-auto mb-4 md:mb-6">
                <?php echo lang('app.description'); ?>
            </p>

            <!-- Language Selector - Responsive -->
            <div class="mt-4 md:mt-6 flex justify-center gap-2 md:gap-3 flex-wrap">
                <span class="text-white font-semibold text-xs sm:text-sm"><?php echo lang('language.title'); ?></span>
                <?php foreach (getAvailableLanguages() as $langCode => $langInfo): ?>
                    <a href="?lang=<?php echo $langCode; ?>" 
                       class="px-3 sm:px-4 py-1.5 sm:py-2 rounded-full font-semibold text-xs sm:text-sm transition-all <?php echo (currentLanguage() === $langCode) ? 'bg-white text-pink-500 shadow-lg' : 'bg-white/20 text-white hover:bg-white/30'; ?>"
                       title="Switch to <?php echo $langInfo['name']; ?>">
                        <?php echo $langInfo['flag']; ?> <?php echo $langInfo['name']; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <!-- ============================================
         MAIN CONTAINER - RESPONSIVE
         ============================================ -->
    <main class="max-w-5xl mx-auto px-4 md:px-6 lg:px-8 py-8 md:py-12 lg:py-16">
        
        <!-- ============================================
             FORM AREA - Input untuk cerita - RESPONSIVE
             ============================================ -->
        <section class="mb-8 md:mb-12 lg:mb-16">
            <div class="card-child bg-white p-6 sm:p-8 md:p-10">
                
                <!-- Form Title - Responsive -->
                <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold mb-4 md:mb-6 text-center" style="color: var(--primary);">
                    <?php echo lang('form.title'); ?>
                </h2>

                <!-- Alert Messages - Responsive -->
                <?php if (isset($form_data['error'])): ?>
                    <div class="alert-container alert-error mb-4 md:mb-6 text-sm sm:text-base">
                        <p class="font-semibold text-base sm:text-lg"><?php echo lang('alerts.error_title'); ?></p>
                        <p><?php echo $form_data['error']; ?></p>
                    </div>
                <?php endif; ?>

                <?php if (isset($form_data['success'])): ?>
                    <div class="alert-container alert-success mb-4 md:mb-6 text-sm sm:text-base">
                        <p class="font-semibold text-base sm:text-lg">✅ Berhasil!</p>
                        <p><?php echo lang('alerts.success'); ?></p>
                    </div>
                <?php endif; ?>

                <!-- Form - Responsive Spacing -->
                <form method="POST" action="" class="space-y-4 md:space-y-6">
                    
                    <!-- Input 1: Nama Karakter - Responsive -->
                    <div>
                        <label for="character_name" class="block text-base sm:text-lg md:text-lg font-semibold mb-2 md:mb-3" style="color: var(--secondary);">
                            <?php echo lang('form.character_name'); ?>
                        </label>
                        <input 
                            type="text"
                            id="character_name" 
                            name="character_name"
                            class="textarea-child w-full text-sm sm:text-base min-h-[44px]"
                            placeholder="<?php echo lang('form.character_name_placeholder'); ?>"
                            value="<?php echo isset($form_data['character_name']) ? $form_data['character_name'] : ''; ?>"
                            required
                        >
                        <p class="text-xs sm:text-sm mt-2 text-gray-600">
                            <?php echo lang('form.character_name_hint'); ?>
                        </p>
                    </div>

                    <!-- Input 2: Tema Cerita - Responsive -->
                    <div>
                        <label for="theme" class="block text-base sm:text-lg md:text-lg font-semibold mb-2 md:mb-3" style="color: var(--secondary);">
                            <?php echo lang('form.theme'); ?>
                        </label>
                        <select 
                            id="theme" 
                            name="theme" 
                            class="select-child w-full text-sm sm:text-base min-h-[44px]"
                            required
                        >
                            <option value=""><?php echo lang('form.theme_placeholder'); ?></option>
                            <option value="adventure" <?php echo (isset($form_data['theme']) && $form_data['theme'] === 'adventure') ? 'selected' : ''; ?>><?php echo lang('themes.adventure'); ?></option>
                            <option value="fantasy" <?php echo (isset($form_data['theme']) && $form_data['theme'] === 'fantasy') ? 'selected' : ''; ?>><?php echo lang('themes.fantasy'); ?></option>
                            <option value="mystery" <?php echo (isset($form_data['theme']) && $form_data['theme'] === 'mystery') ? 'selected' : ''; ?>><?php echo lang('themes.mystery'); ?></option>
                            <option value="friendship" <?php echo (isset($form_data['theme']) && $form_data['theme'] === 'friendship') ? 'selected' : ''; ?>><?php echo lang('themes.friendship'); ?></option>
                            <option value="nature" <?php echo (isset($form_data['theme']) && $form_data['theme'] === 'nature') ? 'selected' : ''; ?>><?php echo lang('themes.nature'); ?></option>
                            <option value="space" <?php echo (isset($form_data['theme']) && $form_data['theme'] === 'space') ? 'selected' : ''; ?>><?php echo lang('themes.space'); ?></option>
                        </select>
                    </div>

                    <!-- Input 3: Pesan Moral - Responsive -->
                    <div>
                        <label for="moral_message" class="block text-base sm:text-lg md:text-lg font-semibold mb-2 md:mb-3" style="color: var(--secondary);">
                            <?php echo lang('form.moral_message'); ?>
                        </label>
                        <textarea
                            id="moral_message"
                            name="moral_message"
                            class="textarea-child w-full text-sm sm:text-base min-h-[80px] md:min-h-[100px]"
                            rows="3"
                            placeholder="<?php echo lang('form.moral_message_placeholder'); ?>"
                            required
                        ><?php echo isset($form_data['moral_message']) ? htmlspecialchars($form_data['moral_message']) : ''; ?></textarea>
                        <p class="text-xs sm:text-sm mt-2 text-gray-600">
                            <?php echo lang('form.moral_message_hint'); ?>
                        </p>
                    </div>

                    <!-- Input 4: Submit Button - Responsive -->
                    <div class="flex flex-col sm:flex-row gap-3 md:gap-4 justify-center pt-4 md:pt-6">
                        <button 
                            type="submit" 
                            name="submit" 
                            value="1"
                            class="btn-child btn-child-primary w-full sm:w-auto text-sm sm:text-base min-h-[44px]"
                        >
                            <?php echo lang('form.submit_button'); ?>
                        </button>
                        <button 
                            type="button"
                            id="reset-btn"
                            class="btn-child w-full sm:w-auto text-sm sm:text-base min-h-[44px]"
                            style="background-color: var(--accent); color: #333;"
                            onclick="resetForm()"
                        >
                            <?php echo lang('form.reset_button'); ?>
                        </button>
                    </div>
                </form>

            </div>
        </section>

        <!-- ============================================
             RESULT AREA - Menampilkan hasil cerita - RESPONSIVE
             ============================================ -->
        <?php if (isset($form_data['success']) || isset($form_data['error'])): ?>
        <section class="result-card mb-8 md:mb-12 lg:mb-16">
            <div class="card-child bg-gradient-to-br from-yellow-50 to-pink-50 p-6 sm:p-8 md:p-10 border-2" style="border-color: var(--accent);">
                
                <!-- Result Title - Responsive -->
                <h2 class="text-xl sm:text-2xl md:text-3xl lg:text-4xl font-bold mb-4 md:mb-6 text-center" style="color: var(--primary);">
                    <?php echo lang('result.title'); ?>
                </h2>

                <!-- Result Badges - Responsive -->
                <?php if (isset($form_data['success'])): ?>
                    <div class="flex gap-2 md:gap-3 mb-4 md:mb-6 flex-col sm:flex-row flex-wrap justify-center">
                        <span class="px-3 sm:px-4 py-2 rounded-full font-semibold text-xs sm:text-sm" style="background-color: var(--secondary); color: white;">
                            <?php echo lang('result.story_badges.character'); ?> <?php echo htmlspecialchars($form_data['character_name']); ?>
                        </span>
                        <span class="px-3 sm:px-4 py-2 rounded-full font-semibold text-xs sm:text-sm" style="background-color: var(--success); color: #333;">
                            <?php echo lang('result.story_badges.theme'); ?> <?php echo lang('themes.' . htmlspecialchars($form_data['theme'])); ?>
                        </span>
                        <span class="px-3 sm:px-4 py-2 rounded-full font-semibold text-xs sm:text-sm" style="background-color: var(--primary); color: white;">
                            <?php echo lang('result.story_badges.provider'); ?> <?php echo htmlspecialchars($form_data['provider']); ?>
                        </span>
                    </div>

                    <!-- Story Content - Responsive -->
                    <div class="bg-white rounded-12 p-4 sm:p-6 md:p-8 border-2 mb-4 md:mb-6" style="border-color: var(--accent);">
                        <h3 class="text-base sm:text-lg md:text-lg font-semibold mb-3 md:mb-4" style="color: var(--primary);"><?php echo lang('result.moral_message_label'); ?></h3>
                        <p class="text-sm sm:text-base text-gray-700 mb-4 md:mb-6 italic"><?php echo htmlspecialchars($form_data['moral_message']); ?></p>

                        <h3 class="text-base sm:text-lg md:text-lg font-semibold mb-3 md:mb-4" style="color: var(--primary);"><?php echo lang('result.story_content_label'); ?></h3>
                        
                        <!-- Story Content Container - Responsive -->
                        <div class="story-content prose prose-sm sm:prose md:prose-lg max-w-none text-gray-800 leading-relaxed text-sm sm:text-base">
                            <?php echo nl2br(htmlspecialchars($form_data['story'])); ?>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- Error Display - Responsive -->
                    <div class="bg-white rounded-12 p-4 sm:p-6 md:p-8 border-2" style="border-color: var(--accent);">
                        <div class="alert-container alert-error text-sm sm:text-base">
                            <p class="font-semibold text-base sm:text-lg"><?php echo lang('alerts.error_subtitle'); ?></p>
                            <p><?php echo $form_data['error']; ?></p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- ============================================
             INFO SECTION - Penjelasan & Petunjuk - RESPONSIVE
             ============================================ -->
        <section class="mt-12 md:mt-16 lg:mt-20">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                
                <!-- Card 1 - Responsive -->
                <div class="card-child bg-white p-4 sm:p-6 md:p-6 text-center">
                    <p class="text-4xl sm:text-5xl md:text-5xl lg:text-6xl mb-3 md:mb-4">🎯</p>
                    <h3 class="text-lg sm:text-xl md:text-xl font-bold mb-2 md:mb-3" style="color: var(--primary);"><?php echo lang('info_cards.step1_title'); ?></h3>
                    <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                        <?php echo lang('info_cards.step1_desc'); ?>
                    </p>
                </div>

                <!-- Card 2 - Responsive -->
                <div class="card-child bg-white p-4 sm:p-6 md:p-6 text-center">
                    <p class="text-4xl sm:text-5xl md:text-5xl lg:text-6xl mb-3 md:mb-4">🤖</p>
                    <h3 class="text-lg sm:text-xl md:text-xl font-bold mb-2 md:mb-3" style="color: var(--secondary);"><?php echo lang('info_cards.step2_title'); ?></h3>
                    <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                        <?php echo lang('info_cards.step2_desc'); ?>
                    </p>
                </div>

                <!-- Card 3 - Responsive -->
                <div class="card-child bg-white p-4 sm:p-6 md:p-6 text-center">
                    <p class="text-4xl sm:text-5xl md:text-5xl lg:text-6xl mb-3 md:mb-4">📖</p>
                    <h3 class="text-lg sm:text-xl md:text-xl font-bold mb-2 md:mb-3" style="color: var(--accent); text-shadow: 0 2px 4px rgba(0,0,0,0.1);"><?php echo lang('info_cards.step3_title'); ?></h3>
                    <p class="text-sm sm:text-base text-gray-700 leading-relaxed">
                        <?php echo lang('info_cards.step3_desc'); ?>
                    </p>
                </div>

            </div>
        </section>

    </main>

    <!-- ============================================
         FOOTER - RESPONSIVE
         ============================================ -->
    <footer class="mt-16 md:mt-20 lg:mt-24 py-6 md:py-8 lg:py-10 text-center" style="background-color: rgba(255, 107, 157, 0.1);">
        <div class="max-w-5xl mx-auto px-4 md:px-6 lg:px-8">
            <p class="text-gray-600 text-xs sm:text-sm">
                <?php echo sprintf(lang('footer.copyright'), sanitize($appConfig['app']['version'])); ?>
            </p>
            <p class="text-gray-600 text-xs sm:text-sm mt-2">
                <?php echo lang('footer.tagline'); ?>
            </p>
            <p class="text-gray-500 text-xs mt-3 md:mt-4">
                <?php echo lang('footer.rights'); ?>
            </p>
        </div>
    </footer>

    <!-- ============================================
         SCRIPT JAVASCRIPT
         ============================================ -->
    <script>
        /**
         * Form submission validation & helper functions
         */
        
        // Validasi form sebelum submit
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const characterName = document.getElementById('character_name').value.trim();
                const theme = document.getElementById('theme').value.trim();
                const moralMessage = document.getElementById('moral_message').value.trim();
                
                // Validasi character name
                if (characterName.length < 2) {
                    alert('⚠️ Nama karakter harus minimal 2 karakter!');
                    e.preventDefault();
                    return false;
                }
                
                // Validasi theme
                if (!theme) {
                    alert('⚠️ Pilih tema cerita!');
                    e.preventDefault();
                    return false;
                }
                
                // Validasi moral message
                if (moralMessage.length < 5) {
                    alert('⚠️ Pesan moral harus minimal 5 karakter!');
                    e.preventDefault();
                    return false;
                }
            });
        }

        /**
         * Clear alert messages setelah beberapa detik
         */
        const alerts = document.querySelectorAll('.alert-container');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.animation = 'fadeOut 0.5s ease-out forwards';
                setTimeout(() => alert.remove(), 500);
            }, 8000);
        });

        // CSS untuk fade out animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeOut {
                to { opacity: 0; transform: translateY(-10px); }
            }
        `;
        document.head.appendChild(style);

        /**
         * ========================================
         * RESET FORM FUNCTION
         * ========================================
         * 
         * Mengembalikan halaman ke kondisi awal:
         * 1. Kosongkan form fields
         * 2. Hapus result section
         * 3. Hapus alert messages
         * 4. Scroll ke atas
         */
        function resetForm() {
            // 1. Clear form fields
            document.getElementById('character_name').value = '';
            document.getElementById('theme').value = '';
            document.getElementById('moral_message').value = '';
            
            // 2. Remove result section dari DOM
            const resultSection = document.querySelector('.result-card');
            if (resultSection) {
                resultSection.remove();
            }
            
            // 3. Remove alert messages
            const alerts = document.querySelectorAll('.alert-container');
            alerts.forEach(alert => alert.remove());
            
            // 4. Scroll ke atas dengan smooth animation
            window.scrollTo({ 
                top: 0, 
                behavior: 'smooth' 
            });
            
            // 5. Log untuk debugging
            console.log('✅ Form reset successfully - halaman kembali ke kondisi awal');
        }
    </script>

    </body>
</html>
