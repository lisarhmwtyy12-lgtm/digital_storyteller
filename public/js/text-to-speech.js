/**
 * ========================================
 * TEXT-TO-SPEECH MODULE
 * ========================================
 * 
 * Module untuk membaca cerita menggunakan Web Speech API
 * Browser Support: Chrome, Edge, Safari, Firefox
 * 
 * Fitur:
 * - Play/Stop/Pause/Resume cerita
 * - Bahasa Indonesia (id-ID)
 * - Status indicator (Sedang Membaca / Berhenti)
 * - Toggle pause/resume
 * - Responsive UI dengan Tailwind CSS
 * 
 * Usage:
 * const tts = new TextToSpeech();
 * tts.initialize();
 * 
 * File: public/js/text-to-speech.js
 */

class TextToSpeech {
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
        this.statusIndicator = null;
        this.storyContent = null;
        
        // Configuration
        this.config = {
            rate: 1,           // Speech rate (0.1 - 10, default 1)
            pitch: 1,          // Pitch (0.1 - 2, default 1)
            volume: 1,         // Volume (0 - 1, default 1)
            language: 'id-ID'  // Indonesian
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

        // Setup event listeners
        this.setupEventListeners();

        console.log('✅ Text-to-Speech module initialized');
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
            console.error('Web Speech API tidak tersedia');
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
        // Cari tombol speak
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

        // Verify semua elemen ada
        if (!this.speakButton || !this.storyContent) {
            console.error('TTS: Missing required DOM elements');
            console.log('speakButton:', this.speakButton);
            console.log('storyContent:', this.storyContent);
            return false;
        }

        return true;
    }

    /**
     * Setup event listeners
     */
    setupEventListeners() {
        // Speak button click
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

        // Cleanup ketika speech berakhir
        this.synth.onend = () => {
            this.handleSpeechEnd();
        };
    }

    /**
     * ========================================
     * MAIN CONTROLS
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
     * Play/Read story
     * Ambil isi cerita dan bacakan
     */
    play() {
        // Get story text dari HTML
        this.currentStoryText = this.getStoryText();

        if (!this.currentStoryText) {
            this.showError('Cerita belum tersedia. Silakan generate cerita terlebih dahulu.');
            return;
        }

        // Cancel any ongoing speech
        this.synth.cancel();

        // Create utterance
        this.currentUtterance = new SpeechSynthesisUtterance(this.currentStoryText);

        // Set configuration
        this.currentUtterance.lang = this.config.language;
        this.currentUtterance.rate = this.config.rate;
        this.currentUtterance.pitch = this.config.pitch;
        this.currentUtterance.volume = this.config.volume;

        // Setup event handlers
        this.currentUtterance.onstart = () => this.handleSpeechStart();
        this.currentUtterance.onend = () => this.handleSpeechEnd();
        this.currentUtterance.onerror = (event) => this.handleSpeechError(event);

        // Start speaking
        this.synth.speak(this.currentUtterance);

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
        this.synth.cancel();
        this.isSpeaking = false;
        this.isPaused = false;
        this.updateUI();
        this.updateStatus('Berhenti');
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
            // Change speak button to stop button appearance
            this.speakButton.innerHTML = '⏹️ Hentikan';
            this.speakButton.classList.remove('hover:scale-105');
            this.speakButton.classList.add('bg-red-500', 'hover:bg-red-600');
            this.speakButton.classList.remove('bg-gradient-to-r', 'from-green-400', 'to-green-500');
            
            // Show pause/resume buttons
            if (this.pauseButton) {
                this.pauseButton.classList.remove('hidden');
            }
            if (this.resumeButton && this.isPaused) {
                this.resumeButton.classList.remove('hidden');
            }
        } else {
            // Change stop button back to speak button appearance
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
        console.log('🔊 Mulai membaca cerita...');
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
     * ========================================
     * CONFIGURATION METHODS
     * ========================================
     */

    /**
     * Set speech rate
     * 
     * @param {number} rate Speech rate (0.1 - 10)
     */
    setRate(rate) {
        if (rate >= 0.1 && rate <= 10) {
            this.config.rate = rate;
        }
    }

    /**
     * Set pitch
     * 
     * @param {number} pitch Pitch (0.1 - 2)
     */
    setPitch(pitch) {
        if (pitch >= 0.1 && pitch <= 2) {
            this.config.pitch = pitch;
        }
    }

    /**
     * Set volume
     * 
     * @param {number} volume Volume (0 - 1)
     */
    setVolume(volume) {
        if (volume >= 0 && volume <= 1) {
            this.config.volume = volume;
        }
    }

    /**
     * Set language
     * 
     * @param {string} language Language code (e.g., 'id-ID', 'en-US')
     */
    setLanguage(language) {
        this.config.language = language;
    }

    /**
     * Get available voices
     * 
     * @return {array} List of available voices
     */
    getAvailableVoices() {
        return this.synth.getVoices();
    }

    /**
     * Get voices by language
     * 
     * @param {string} language Language code
     * @return {array} Voices yang match language
     */
    getVoicesByLanguage(language) {
        const voices = this.getAvailableVoices();
        return voices.filter(voice => voice.lang === language);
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
    ttsInstance = new TextToSpeech();
    
    // Try to initialize
    if (ttsInstance.initialize()) {
        console.log('✅ Text-to-Speech module ready!');
    } else {
        console.warn('⚠️ Text-to-Speech initialization failed');
    }
});

// Export untuk use di module lain jika perlu
if (typeof module !== 'undefined' && module.exports) {
    module.exports = TextToSpeech;
}
