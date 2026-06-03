/**
 * ========================================
 * TEXT-TO-SPEECH MODULE - OPTIMIZED VERSION
 * ========================================
 * 
 * Fitur Optimasi untuk Cerita Anak-Anak:
 * ✅ Optimal rate (0.85) untuk mudah diikuti anak
 * ✅ Warm pitch (1.1) untuk terdengar friendly
 * ✅ Smart voice selection (Indonesian female preferred)
 * ✅ Text processing untuk natural intonation
 * ✅ Playback speed presets
 * ✅ Clear volume balancing
 * 
 * Browser Support: Chrome, Edge, Safari, Firefox
 * 
 * File: public/js/text-to-speech-optimized.js
 */

class TextToSpeechOptimized {
    /**
     * Constructor
     */
    constructor() {
        // Get Web Speech API instance
        this.synth = window.speechSynthesis;
        
        // Track speech state
        this.isSpeaking = false;
        this.isPaused = false;
        
        // Store utterance for pause/resume
        this.currentUtterance = null;
        
        // Store current story text
        this.currentStoryText = '';
        
        // DOM elements
        this.speakButton = null;
        this.stopButton = null;
        this.pauseButton = null;
        this.resumeButton = null;
        this.statusIndicator = null;
        this.storyContent = null;
        
        // ✅ OPTIMIZED: Voice management
        this.availableVoices = [];
        this.selectedVoice = null;
        
        // ✅ NEW: Track current language untuk auto-switch voice
        this.currentLanguage = 'id-ID';
        
        // ✅ OPTIMIZED: Configuration untuk anak-anak dengan suara lebih natural
        this.config = {
            rate: 0.80,              // ✅ Lebih lambat lagi = lebih jelas & mudah diikuti
            pitch: 1.25,             // ✅ Lebih tinggi = lebih lembut & ramah (cocok untuk anak)
            volume: 0.90,            // ✅ Sedikit lebih tinggi = lebih jelas
            language: 'id-ID',
            preferredGender: 'female', // ✅ Prefer female untuk ekspresif & warm
            enableNaturalPauses: true  // ✅ More lifelike reading
        };
        
        // ✅ NEW: Rate presets untuk berbagai usia
        this.ratePresets = {
            verySlow: 0.75,   // 7-8 tahun, pemula
            slow: 0.85,       // 8-10 tahun (DEFAULT)
            normal: 1.0,      // 11-14 tahun
            fast: 1.2         // Adult speed
        };
        
        // ✅ NEW: Pitch presets
        this.pitchPresets = {
            friendly: 1.15,   // Higher pitch = more engaging
            natural: 1.0,     // Normal pitch
            deep: 0.85        // Lower pitch = storyteller voice
        };
        
        // Event handlers
        this.boundHandlers = {};
    }

    /**
     * ========================================
     * INITIALIZATION
     * ========================================
     */

    /**
     * Initialize Text-to-Speech module
     * Setup DOM elements dan event listeners
     * 
     * @return {boolean} True jika initialization berhasil
     */
    initialize() {
        // Check browser support
        if (!this.checkBrowserSupport()) {
            console.warn('Web Speech API tidak didukung browser ini');
            return false;
        }

        // Get DOM elements
        if (!this.setupDOM()) {
            console.warn('DOM elements untuk TTS tidak ditemukan');
            return false;
        }

        // ✅ NEW: Detect current language dari HTML lang attribute
        this.currentLanguage = this.getCurrentLanguage();
        this.config.language = this.currentLanguage;

        // ✅ NEW: Load dan select best voice untuk language saat ini
        this.loadAvailableVoices();
        this.selectBestVoiceForLanguage(this.currentLanguage);

        // ✅ NEW: Setup voice change listener untuk respons perubahan voice
        if (this.synth.onvoiceschanged !== undefined) {
            this.synth.onvoiceschanged = () => {
                console.log('🔄 Voices changed, re-selecting best voice...');
                this.selectBestVoiceForLanguage(this.currentLanguage);
            };
        }

        // ✅ NEW: Monitor language changes
        this.observeLanguageChange();

        // Setup event listeners
        this.setupEventListeners();

        console.log('✅ Text-to-Speech OPTIMIZED module initialized');
        console.log(`🌍 Current Language: ${this.currentLanguage}`);
        console.log(`📢 Selected Voice: ${this.selectedVoice?.name || 'Default'}`);
        console.log(`⏱️ Config: Rate=${this.config.rate}, Pitch=${this.config.pitch}, Volume=${this.config.volume}`);
        
        return true;
    }

    /**
     * Check browser support untuk Web Speech API
     * 
     * @return {boolean}
     */
    checkBrowserSupport() {
        const SpeechSynthesisUtterance = window.SpeechSynthesisUtterance;
        const speechSynthesis = window.speechSynthesis;

        if (!SpeechSynthesisUtterance || !speechSynthesis) {
            console.error('Web Speech API tidak tersedia di browser ini');
            return false;
        }

        return true;
    }

    /**
     * Setup DOM elements
     * Cari elemen-elemen yang diperlukan di halaman
     * 
     * @return {boolean} True jika semua elemen ditemukan
     */
    setupDOM() {
        // Cari tombol speak (main button)
        this.speakButton = document.getElementById('tts-speak-btn');
        
        // Cari stop button
        this.stopButton = document.getElementById('tts-stop-btn');
        
        // Cari pause button
        this.pauseButton = document.getElementById('tts-pause-btn');
        
        // Cari resume button
        this.resumeButton = document.getElementById('tts-resume-btn');
        
        // Cari status indicator
        this.statusIndicator = document.getElementById('tts-status');
        
        // Cari story content
        this.storyContent = document.getElementById('tts-story-content');

        // Verify elemen penting ada
        if (!this.speakButton || !this.storyContent) {
            console.error('TTS: Missing required DOM elements');
            return false;
        }

        return true;
    }

    /**
     * Setup event listeners
     */
    setupEventListeners() {
        // Speak button click (main control)
        this.speakButton.addEventListener('click', () => this.handleSpeakClick());
        
        // Stop button click
        if (this.stopButton) {
            this.stopButton.addEventListener('click', () => this.stop());
        }
        
        // Pause button click
        if (this.pauseButton) {
            this.pauseButton.addEventListener('click', () => this.pause());
        }
        
        // Resume button click
        if (this.resumeButton) {
            this.resumeButton.addEventListener('click', () => this.resume());
        }
    }

    /**
     * ========================================
     * VOICE SELECTION & MANAGEMENT
     * ========================================
     */

    /**
     * ✅ NEW: Load available voices dari system
     * Browser load voices asynchronously
     * 
     * @return {array} List of available voices
     */
    loadAvailableVoices() {
        this.availableVoices = this.synth.getVoices();
        
        console.log(`📢 Available voices found: ${this.availableVoices.length}`);
        
        // Log available voices untuk debugging
        if (this.availableVoices.length > 0) {
            this.availableVoices.forEach((voice, index) => {
                const defaultMark = voice.default ? ' [DEFAULT]' : '';
                console.log(
                    `  ${index}: ${voice.name} (${voice.lang})${defaultMark}`
                );
            });
        }
        
        return this.availableVoices;
    }

    /**
     * ========================================
     * LANGUAGE DETECTION & VOICE SELECTION
     * ========================================
     */

    /**
     * ✅ NEW: Get current language dari HTML lang attribute
     * Map: id → id-ID, en → en-US
     * 
     * @return {string} Language code (e.g., 'id-ID', 'en-US')
     */
    getCurrentLanguage() {
        const htmlLang = document.documentElement.lang || 'id';
        
        // Map short codes ke full language codes
        if (htmlLang.startsWith('id')) return 'id-ID';
        if (htmlLang.startsWith('en')) return 'en-US';
        
        return 'id-ID'; // Default ke Indonesian
    }

    /**
     * ✅ NEW: Monitor language changes di HTML
     * Gunakan MutationObserver untuk detect perubahan lang attribute
     */
    observeLanguageChange() {
        const observer = new MutationObserver(() => {
            const newLang = this.getCurrentLanguage();
            
            // Jika language berubah, update voice
            if (newLang !== this.currentLanguage) {
                console.log(`🔄 Language changed detected: ${this.currentLanguage} → ${newLang}`);
                this.updateLanguageAndVoice(newLang);
            }
        });
        
        // Monitor lang attribute pada <html> element
        observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['lang']
        });
        
        console.log('👁️ Language change observer activated');
    }

    /**
     * ✅ NEW: Update language dan voice saat language berubah
     * 
     * @param {string} newLanguage Language code (e.g., 'id-ID', 'en-US')
     */
    updateLanguageAndVoice(newLanguage) {
        // Update current language
        this.currentLanguage = newLanguage;
        this.config.language = newLanguage;
        
        // Re-select voice untuk language baru
        this.selectBestVoiceForLanguage(newLanguage);
        
        console.log(`✅ Language updated: ${newLanguage}`);
        console.log(`🎤 Voice updated: ${this.selectedVoice?.name || 'Default'}`);
    }

    /**
     * ========================================
     * VOICE SELECTION & MANAGEMENT
     * ========================================
     */

    /**
     * ✅ NEW: Load available voices dari system
     * Browser load voices asynchronously
     * 
     * @return {array} List of available voices
     */
    loadAvailableVoices() {
        this.availableVoices = this.synth.getVoices();
        
        console.log(`📢 Available voices found: ${this.availableVoices.length}`);
        
        // Log available voices untuk debugging
        if (this.availableVoices.length > 0) {
            this.availableVoices.forEach((voice, index) => {
                const defaultMark = voice.default ? ' [DEFAULT]' : '';
                console.log(
                    `  ${index}: ${voice.name} (${voice.lang})${defaultMark}`
                );
            });
        }
        
        return this.availableVoices;
    }

    /**
     * ✅ NEW: Select best voice berdasarkan language
     * Dispatch ke method spesifik untuk setiap language
     * 
     * @param {string} language Language code (e.g., 'id-ID', 'en-US')
     * @return {Voice|null} Best available voice
     */
    selectBestVoiceForLanguage(language) {
        if (language.startsWith('en')) {
            // English language
            return this.selectEnglishVoice();
        } else {
            // Indonesian language (default)
            return this.selectIndonesianVoice();
        }
    }

    /**
     * ✅ NEW: Select best Indonesian voice
     * 
     * Priority order:
     * 1. Google Indonesian (BEST untuk cerita anak)
     * 2. Indonesian female voice (ekspresif & warm)
     * 3. Any Indonesian voice
     * 4. First available voice (last resort)
     * 
     * @return {Voice|null} Best Indonesian voice
     */
    selectIndonesianVoice() {
        // Ensure voices loaded
        if (this.availableVoices.length === 0) {
            this.loadAvailableVoices();
        }
        
        // ==========================================
        // PRIORITY 1: Google Indonesian (BEST untuk cerita anak)
        // Google voices memiliki artikulasi lebih baik & lebih natural
        // ==========================================
        this.selectedVoice = this.availableVoices.find(voice => 
            voice.lang.startsWith('id') && 
            voice.name.toLowerCase().includes('google')
        );
        
        if (this.selectedVoice) {
            console.log(`✅ SELECTED: ${this.selectedVoice.name} [Google Indonesian - BEST]`);
            return this.selectedVoice;
        }
        
        // ==========================================
        // PRIORITY 2: Indonesian female voice (ekspresif & warm)
        // ==========================================
        this.selectedVoice = this.availableVoices.find(voice => 
            voice.lang.startsWith('id') && 
            (voice.name.toLowerCase().includes('female') ||
             voice.name.toLowerCase().includes('woman') ||
             voice.name.toLowerCase().includes('native'))
        );
        
        if (this.selectedVoice) {
            console.log(`✅ SELECTED: ${this.selectedVoice.name} [Indonesian Female]`);
            return this.selectedVoice;
        }
        
        // ==========================================
        // PRIORITY 3: Any Indonesian voice
        // ==========================================
        this.selectedVoice = this.availableVoices.find(voice => 
            voice.lang.startsWith('id')
        );
        
        if (this.selectedVoice) {
            console.log(`✅ SELECTED: ${this.selectedVoice.name} [Indonesian - 3rd Choice]`);
            return this.selectedVoice;
        }
        
        // ==========================================
        // PRIORITY 4: First available voice (last resort)
        // ==========================================
        this.selectedVoice = this.availableVoices[0] || null;
        if (this.selectedVoice) {
            console.log(`⚠️  SELECTED: ${this.selectedVoice.name} [Default - Last Resort]`);
        } else {
            console.error('❌ No voices available at all!');
        }
        
        return this.selectedVoice;
    }

    /**
     * ✅ NEW: Select best English voice
     * 
     * Priority order:
     * 1. Google English (US/GB) - BEST untuk native pronunciation
     * 2. English female voice (US/GB) - clear & natural
     * 3. English male voice (US/GB) - alternative
     * 4. Any English voice
     * 5. First available voice (last resort)
     * 
     * @return {Voice|null} Best English voice
     */
    selectEnglishVoice() {
        // Ensure voices loaded
        if (this.availableVoices.length === 0) {
            this.loadAvailableVoices();
        }
        
        // ==========================================
        // PRIORITY 1: Google English (US/GB)
        // Google voices memiliki pronunciation native & natural
        // ==========================================
        this.selectedVoice = this.availableVoices.find(voice => 
            (voice.lang === 'en-US' || voice.lang === 'en-GB' || voice.lang.startsWith('en')) && 
            voice.name.toLowerCase().includes('google')
        );
        
        if (this.selectedVoice) {
            console.log(`✅ SELECTED: ${this.selectedVoice.name} [Google English - BEST]`);
            return this.selectedVoice;
        }
        
        // ==========================================
        // PRIORITY 2: English female voice (clear & natural)
        // ==========================================
        this.selectedVoice = this.availableVoices.find(voice => 
            (voice.lang === 'en-US' || voice.lang === 'en-GB' || voice.lang.startsWith('en')) && 
            (voice.name.toLowerCase().includes('female') ||
             voice.name.toLowerCase().includes('woman') ||
             voice.name.toLowerCase().includes('samantha') ||
             voice.name.toLowerCase().includes('victoria') ||
             voice.name.toLowerCase().includes('moira') ||
             voice.name.toLowerCase().includes('karen'))
        );
        
        if (this.selectedVoice) {
            console.log(`✅ SELECTED: ${this.selectedVoice.name} [English Female]`);
            return this.selectedVoice;
        }
        
        // ==========================================
        // PRIORITY 3: English male voice (alternative)
        // ==========================================
        this.selectedVoice = this.availableVoices.find(voice => 
            (voice.lang === 'en-US' || voice.lang === 'en-GB' || voice.lang.startsWith('en')) && 
            (voice.name.toLowerCase().includes('male') ||
             voice.name.toLowerCase().includes('man') ||
             voice.name.toLowerCase().includes('daniel') ||
             voice.name.toLowerCase().includes('david') ||
             voice.name.toLowerCase().includes('alex'))
        );
        
        if (this.selectedVoice) {
            console.log(`✅ SELECTED: ${this.selectedVoice.name} [English Male]`);
            return this.selectedVoice;
        }
        
        // ==========================================
        // PRIORITY 4: Any English voice
        // ==========================================
        this.selectedVoice = this.availableVoices.find(voice => 
            voice.lang === 'en-US' || voice.lang === 'en-GB' || voice.lang.startsWith('en')
        );
        
        if (this.selectedVoice) {
            console.log(`✅ SELECTED: ${this.selectedVoice.name} [English - 4th Choice]`);
            return this.selectedVoice;
        }
        
        // ==========================================
        // PRIORITY 5: First available voice (last resort)
        // ==========================================
        this.selectedVoice = this.availableVoices[0] || null;
        if (this.selectedVoice) {
            console.log(`⚠️  SELECTED: ${this.selectedVoice.name} [Default - Last Resort]`);
        } else {
            console.error('❌ No voices available at all!');
        }
        
        return this.selectedVoice;
    }

    /**
     * ========================================
     * TEXT PROCESSING
     * ========================================
     */

    /**
     * ✅ NEW: Process text untuk lebih natural intonation
     * 
     * Processing:
     * - Normalize whitespace
     * - Clean up special quotes
     * - Fix common issues
     * - Prepare untuk speech engine
     * 
     * @param {string} text Raw story text
     * @return {string} Processed text optimized untuk TTS
     */
    processTextForNaturalReading(text) {
        if (!text) return text;
        
        let processed = text;
        
        // ✅ Normalize multiple spaces ke single space
        processed = processed.replace(/\s+/g, ' ').trim();
        
        // ✅ Add natural pauses setelah sentence endings
        processed = processed.replace(/([.!?])\s+/g, '$1 ');
        
        // ✅ Remove special quotes yang bisa confuse speech engine
        processed = processed.replace(/[""]|['']/g, '');
        
        // ✅ Fix lowercase 'i' (should be 'I')
        processed = processed.replace(/\bi\b/g, 'I');
        
        // ✅ Fix common abbreviations untuk clearer pronunciation
        processed = processed.replace(/Dr\./g, 'Doctor');
        processed = processed.replace(/Mr\./g, 'Mister');
        processed = processed.replace(/Mrs\./g, 'Missus');
        
        return processed;
    }

    /**
     * ========================================
     * MAIN PLAYBACK CONTROLS
     * ========================================
     */

    /**
     * Handle speak button click
     * Toggle antara play dan stop
     */
    handleSpeakClick() {
        if (this.isSpeaking) {
            // Sedang speaking, stop
            this.stop();
        } else {
            // Tidak speaking, play
            this.play();
        }
    }

    /**
     * Play/Read story dengan settings yang sudah dioptimalkan
     * 
     * ✅ OPTIMIZED: Semua parameter sudah tuned untuk anak
     * ✅ IMPROVED: Better error handling & configuration
     * ✅ NEW: Language-aware voice selection
     */
    play() {
        try {
            // Get story text dari HTML
            this.currentStoryText = this.getStoryText();

            if (!this.currentStoryText) {
                this.showError('Cerita belum tersedia. Silakan generate cerita terlebih dahulu.');
                return;
            }

            // Cancel any ongoing speech dengan safety check
            if (this.synth && typeof this.synth.cancel === 'function') {
                this.synth.cancel();
            }

            // ✅ NEW: Ensure voice is correct untuk current language
            // Jika language sudah berubah, re-select voice
            const currentLang = this.getCurrentLanguage();
            if (currentLang !== this.currentLanguage) {
                this.updateLanguageAndVoice(currentLang);
            }

            // ✅ NEW: Process text untuk natural reading
            let processedText = this.processTextForNaturalReading(this.currentStoryText);

            // Create utterance dengan processed text
            this.currentUtterance = new SpeechSynthesisUtterance(processedText);

            // ✅ IMPROVED: Set semua configuration untuk suara lebih natural
            this.currentUtterance.lang = this.currentLanguage;  // ✅ Use currentLanguage, not config.language
            this.currentUtterance.rate = this.config.rate;      // 0.80 - lebih jelas & mudah diikuti
            this.currentUtterance.pitch = this.config.pitch;    // 1.25 - lebih lembut & ramah
            this.currentUtterance.volume = this.config.volume;  // 0.90 - lebih jelas
            
            // ✅ CRITICAL: Assign selected voice (PENTING untuk kualitas!)
            // Voice sudah di-select berdasarkan language
            if (this.selectedVoice) {
                this.currentUtterance.voice = this.selectedVoice;
                console.log(`🎤 Using voice: ${this.selectedVoice.name} (${this.selectedVoice.lang})`);
                console.log(`🌍 Language: ${this.currentLanguage}`);
            } else {
                console.warn('⚠️ No voice selected, using browser default');
            }

            // Setup event handlers
            this.currentUtterance.onstart = () => this.handleSpeechStart();
            this.currentUtterance.onend = () => this.handleSpeechEnd();
            this.currentUtterance.onerror = (event) => this.handleSpeechError(event);
            
            // ✅ NEW: Handle word/sentence boundaries untuk potential visual feedback
            this.currentUtterance.onboundary = (event) => this.handleBoundary(event);

            // ✅ SAFETY: Check before speak
            if (this.synth && typeof this.synth.speak === 'function') {
                this.synth.speak(this.currentUtterance);
                this.isSpeaking = true;
                this.isPaused = false;
                this.updateUI();
            } else {
                throw new Error('Web Speech API tidak tersedia');
            }

        } catch (error) {
            console.error('❌ Error saat play:', error.message);
            this.showError(`Error: ${error.message}`);
            this.isSpeaking = false;
            this.updateUI();
        }
    }

        // Update state
        this.isSpeaking = true;
        this.isPaused = false;

        // Update UI
        this.updateUI();
    }

    /**
     * Stop speech
     * Hentikan pembacaan cerita
     */
    stop() {
        try {
            // Cancel dengan safety check
            if (this.synth && typeof this.synth.cancel === 'function') {
                this.synth.cancel();
            }
            
            this.isSpeaking = false;
            this.isPaused = false;
            this.currentUtterance = null;
            this.updateUI();
            this.updateStatus('Berhenti');
            
            console.log('✅ Playback stopped successfully');
            
        } catch (error) {
            console.error('Error saat stop playback:', error);
            this.isSpeaking = false;
            this.isPaused = false;
            this.updateUI();
        }
    }

    /**
     * Pause speech
     * Jeda pembacaan cerita
     */
    pause() {
        if (this.synth.speaking && !this.isPaused) {
            this.synth.pause();
            this.isPaused = true;
            this.updateUI();
            this.updateStatus('Dijeda...');
        }
    }

    /**
     * Resume speech
     * Lanjutkan pembacaan cerita
     */
    resume() {
        if (this.synth.paused) {
            this.synth.resume();
            this.isPaused = false;
            this.updateUI();
            this.updateStatus('Membaca Lagi...');
        }
    }

    /**
     * ========================================
     * PLAYBACK SPEED CONTROL
     * ========================================
     */

    /**
     * ✅ NEW: Set playback speed dengan preset
     * 
     * @param {string} preset 'verySlow' | 'slow' | 'normal' | 'fast'
     * @return {boolean} True jika valid
     */
    setPlaybackSpeed(preset) {
        if (preset in this.ratePresets) {
            this.config.rate = this.ratePresets[preset];
            console.log(`⏱️ Playback speed: ${preset} (${this.config.rate}x)`);
            return true;
        }
        console.error(`Invalid preset: ${preset}`);
        return false;
    }

    /**
     * ✅ NEW: Set playback speed dengan custom value
     * 
     * @param {number} rate Value dari 0.1 sampai 10
     * @return {boolean} True jika valid
     */
    setPlaybackSpeedCustom(rate) {
        if (rate >= 0.1 && rate <= 10) {
            this.config.rate = rate;
            console.log(`⏱️ Playback speed: ${rate}x`);
            return true;
        }
        console.error('Rate harus antara 0.1 dan 10');
        return false;
    }

    /**
     * ✅ NEW: Set pitch dengan custom value
     * 
     * @param {number} pitch Value dari 0.1 sampai 2
     * @return {boolean} True jika valid
     */
    setPitchCustom(pitch) {
        if (pitch >= 0.1 && pitch <= 2) {
            this.config.pitch = pitch;
            console.log(`🎵 Pitch: ${pitch}`);
            return true;
        }
        console.error('Pitch harus antara 0.1 dan 2');
        return false;
    }

    /**
     * ✅ NEW: Set volume dengan custom value
     * 
     * @param {number} volume Value dari 0 sampai 1
     * @return {boolean} True jika valid
     */
    setVolumeCustom(volume) {
        if (volume >= 0 && volume <= 1) {
            this.config.volume = volume;
            console.log(`🔊 Volume: ${volume}`);
            return true;
        }
        console.error('Volume harus antara 0 dan 1');
        return false;
    }

    /**
     * ========================================
     * HELPER METHODS
     * ========================================
     */

    /**
     * Get story text dari HTML
     * Cari text dari story content div
     * 
     * @return {string} Story text atau empty string
     */
    getStoryText() {
        if (!this.storyContent) {
            return '';
        }

        // Get text content dari div
        const text = this.storyContent.innerText || this.storyContent.textContent;
        return text.trim();
    }

    /**
     * Update UI elements
     * Update tombol dan status indicator
     */
    updateUI() {
        if (this.isSpeaking) {
            // Sedang speaking
            this.updateButtonState('speaking');
        } else {
            // Tidak speaking
            this.updateButtonState('stopped');
        }
    }

    /**
     * Update button state
     * 
     * @param {string} state 'speaking' atau 'stopped'
     */
    updateButtonState(state) {
        if (state === 'speaking') {
            // Change speak button to stop appearance
            this.speakButton.innerHTML = '⏹️ Hentikan';
            this.speakButton.classList.remove('hover:scale-105');
            this.speakButton.classList.add('bg-red-500', 'hover:bg-red-600');
            this.speakButton.classList.remove('bg-gradient-to-r', 'from-green-400', 'to-green-500');
            
            // Show pause button jika ada
            if (this.pauseButton) {
                this.pauseButton.classList.remove('hidden');
            }
            
            // Show resume button jika paused
            if (this.resumeButton && this.isPaused) {
                this.resumeButton.classList.remove('hidden');
            }
        } else {
            // Change stop button back to speak appearance
            this.speakButton.innerHTML = '🔊 Dengarkan Cerita';
            this.speakButton.classList.remove('bg-red-500', 'hover:bg-red-600');
            this.speakButton.classList.add('bg-gradient-to-r', 'from-green-400', 'to-green-500', 'hover:scale-105');
            
            // Hide pause/resume buttons
            if (this.pauseButton) {
                this.pauseButton.classList.add('hidden');
            }
            if (this.resumeButton) {
                this.resumeButton.classList.add('hidden');
            }
        }
    }

    /**
     * Update status indicator
     * 
     * @param {string} message Status message
     */
    updateStatus(message) {
        if (!this.statusIndicator) return;

        if (this.isSpeaking && !this.isPaused) {
            this.statusIndicator.innerHTML = `
                <span class="inline-block">
                    <span class="inline-block w-2 h-2 bg-green-500 rounded-full animate-pulse mr-2"></span>
                    ${message}
                </span>
            `;
            this.statusIndicator.classList.remove('hidden');
        } else {
            this.statusIndicator.classList.add('hidden');
        }
    }

    /**
     * Show error message
     * 
     * ✅ FIXED: Tidak menampilkan alert
     * Hanya log ke console
     * 
     * @param {string} message Error message
     */
    showError(message) {
        console.error('TTS Error:', message);
        // ✅ NO ALERT - Only log to console
    }

    /**
     * ========================================
     * EVENT HANDLERS
     * ========================================
     */

    /**
     * Handle speech start event
     */
    handleSpeechStart() {
        console.log('🔊 Mulai membaca cerita... (Rate: ' + this.config.rate + ', Pitch: ' + this.config.pitch + ')');
        this.isSpeaking = true;
        this.updateUI();
        this.updateStatus('Sedang Membaca...');
    }

    /**
     * Handle speech end event
     */
    handleSpeechEnd() {
        console.log('✅ Selesai membaca cerita');
        this.isSpeaking = false;
        this.isPaused = false;
        this.updateUI();
        this.updateStatus('Selesai');
        
        // Hide status after 2 seconds
        setTimeout(() => {
            if (!this.isSpeaking && this.statusIndicator) {
                this.statusIndicator.classList.add('hidden');
            }
        }, 2000);
    }

    /**
     * Handle speech error event
     * 
     * ✅ FIXED: Tidak menampilkan alert error
     * Hanya log ke console untuk debugging
     * 
     * @param {Event} event
     */
    handleSpeechError(event) {
        // ✅ CRITICAL FIX: Jangan show alert sama sekali
        // Hanya log ke console untuk debugging
        // Ini mencegah false positive error saat user stop
        
        if (!event.error) {
            console.log('ℹ️ Playback ended or cancelled');
            return;
        }
        
        // Log error details untuk debugging saja
        console.error('⚠️ Speech error:', event.error);
        
        switch (event.error) {
            case 'network':
                console.log('ℹ️ Network issue (non-critical)');
                break;
            case 'synthesis':
                console.error('❌ Synthesis error - voice not available');
                break;
            case 'not-allowed':
                console.error('❌ Web Speech API not allowed in this browser');
                break;
            case 'no-speech':
                console.error('❌ No speech input detected');
                break;
            case 'abort':
                console.log('ℹ️ Playback aborted by user');
                break;
            default:
                console.error(`❌ Unknown error: ${event.error}`);
        }
        
        // ✅ NO ALERT SHOWN - Errors only logged to console
    }

    /**
     * ✅ NEW: Handle word/sentence boundary events
     * Bisa digunakan untuk highlight kata yang sedang dibaca
     * 
     * @param {Event} event Boundary event
     */
    handleBoundary(event) {
        if (event.name === 'sentence') {
            // Sentence boundary detected
            console.log(`📖 Reading sentence at position: ${event.charIndex}`);
            // Bisa highlight sentence jika diperlukan
        } else if (event.name === 'word') {
            // Word boundary detected (optional - bisa berat)
            // Uncomment untuk debug word-level tracking
            // console.log(`Reading word at position: ${event.charIndex}`);
        }
    }

    /**
     * ========================================
     * DEBUG & INFO METHODS
     * ========================================
     */

    /**
     * Get info tentang current configuration
     */
    getConfig() {
        return {
            rate: `${this.config.rate}x`,
            pitch: `${this.config.pitch}`,
            volume: `${this.config.volume * 100}%`,
            language: this.config.language,
            voice: this.selectedVoice?.name || 'Not set',
            voiceLanguage: this.selectedVoice?.lang || 'N/A'
        };
    }

    /**
     * Log current configuration ke console
     */
    logConfig() {
        console.table(this.getConfig());
    }

    /**
     * List all available voices
     */
    listAllVoices() {
        console.log('\n📢 Available Voices:');
        if (this.availableVoices.length === 0) {
            console.log('  (No voices available)');
            return;
        }
        this.availableVoices.forEach((voice, index) => {
            console.log(`  ${index}: ${voice.name} (${voice.lang}) ${voice.default ? '[DEFAULT]' : ''}`);
        });
    }
}

/**
 * ========================================
 * INITIALIZATION KE WINDOW
 * ========================================
 */

// Create global instance
let ttsInstance = null;

/**
 * Initialize TTS ketika document siap
 */
document.addEventListener('DOMContentLoaded', function() {
    ttsInstance = new TextToSpeechOptimized();
    
    // Try to initialize
    if (ttsInstance.initialize()) {
        console.log('✅ Text-to-Speech OPTIMIZED module ready!');
        console.log('💡 Use ttsInstance.logConfig() di console untuk lihat settings');
        console.log('💡 Use ttsInstance.listAllVoices() di console untuk lihat available voices');
    } else {
        console.warn('⚠️ Text-to-Speech initialization failed');
    }
});

// Export untuk use di module lain jika perlu
if (typeof module !== 'undefined' && module.exports) {
    module.exports = TextToSpeechOptimized;
}
