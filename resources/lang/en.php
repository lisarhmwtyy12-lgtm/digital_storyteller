<?php
/**
 * ========================================
 * ENGLISH - Language File
 * ========================================
 * 
 * This file contains all English language strings
 * Organized in nested array structure
 * 
 * File: resources/lang/en.php
 */

return [
    // ========================================
    // APP / APPLICATION
    // ========================================
    'app' => [
        'name' => 'AI Digital Storyteller',
        'title' => 'Create Magical Stories with AI',
        'subtitle' => '🌙 Create Magical Stories with AI 🌙',
        'description' => 'Write your dream story prompt, and let AI create amazing stories!',
        'tagline' => 'Amazing Stories for Children Around the World',
    ],

    // ========================================
    // FORM LABELS
    // ========================================
    'form' => [
        'title' => '📖 Let\'s Create a Story!',
        'character_name' => '👤 Main Character Name:',
        'character_name_hint' => '💡 Who is the main character in the story? (minimum 2 characters)',
        'character_name_placeholder' => 'Example: Princess Aurora, Brave Child, Young Explorer...',
        'theme' => '🎭 Choose Story Type:',
        'theme_placeholder' => '-- Select Theme --',
        'moral_message' => '💭 Story Moral Message:',
        'moral_message_hint' => '💡 What message/value do you want to convey in the story? (minimum 5 characters)',
        'moral_message_placeholder' => 'Example: Courage in facing fears, Importance of friendship, Teamwork makes everything possible...',
        'submit_button' => '✨ Create Story Now ✨',
        'reset_button' => '🔄 Reset',
    ],

    // ========================================
    // THEMES
    // ========================================
    'themes' => [
        'adventure' => '🗻 Adventure',
        'fantasy' => '🧙 Magical Fantasy',
        'mystery' => '🔍 Mystery',
        'friendship' => '👯 Friendship',
        'nature' => '🌳 Nature & Animals',
        'space' => '🚀 Space',
    ],

    // ========================================
    // ALERTS / MESSAGES
    // ========================================
    'alerts' => [
        'success' => '✨ Story created successfully!',
        'error_title' => '⚠️ Oops!',
        'error_subtitle' => '⚠️ Oops! An Error Occurred',
    ],

    // ========================================
    // VALIDATION ERRORS
    // ========================================
    'validation' => [
        'character_name_required' => '👤 Character name cannot be empty!',
        'character_name_min' => '👤 Character name must be at least 2 characters!',
        'theme_required' => '🎭 Please select a story theme!',
        'moral_message_required' => '💭 Moral message cannot be empty!',
        'moral_message_min' => '💭 Moral message must be at least 5 characters!',
    ],

    // ========================================
    // API ERRORS
    // ========================================
    'api_errors' => [
        'groq_key_not_configured' => '⚠️ Groq API Key is not configured. Please set GROQ_API_KEY in config.php',
        'api_failed' => '❌ API failed to process the request',
        'invalid_response' => '❌ Invalid API response',
        'network_error' => '❌ Network error occurred',
    ],

    // ========================================
    // RESULT SECTION
    // ========================================
    'result' => [
        'title' => '📚 Your Story Result 📚',
        'moral_message_label' => '💭 Story Moral Message:',
        'story_content_label' => '📖 AI Generated Story:',
        'provider_label' => 'Provider:',
        'story_badges' => [
            'character' => '👤',
            'theme' => '🎭',
            'provider' => 'Provider:',
        ],
        'buttons' => [
            'new_story' => '📝 Create New Story',
            'save_story' => '💾 Save Story',
            'share_story' => '📤 Share',
        ],
    ],

    // ========================================
    // INFO CARDS
    // ========================================
    'info_cards' => [
        'step1_title' => '🎯 Write Your Story Idea',
        'step1_desc' => 'Tell your dream story idea with complete details and your favorite character!',
        'step2_title' => '🤖 AI Creates Magic',
        'step2_desc' => 'Let AI transform your idea into an amazing and captivating story!',
        'step3_title' => '📖 Read & Enjoy',
        'step3_desc' => 'Read the AI-generated story, save it, and share it with your friends!',
    ],

    // ========================================
    // FOOTER
    // ========================================
    'footer' => [
        'copyright' => '🌟 AI Digital Storyteller v%s 🌟',
        'tagline' => 'Made with ❤️ for children who love storytelling',
        'rights' => '&copy; 2026 - All rights reserved',
    ],

    // ========================================
    // LANGUAGE SELECTOR
    // ========================================
    'language' => [
        'title' => '🌐 Select Language:',
        'indonesian' => '🇮🇩 Indonesia',
        'english' => '🇬🇧 English',
    ],
];
?>
