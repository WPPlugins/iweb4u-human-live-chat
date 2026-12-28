<?php
/**
 * Plugin Name:       iweb4u Human Live Chat
 * Plugin URI:        https://chatbell.io/en/wordpress/
 * Description:       Live chat for your website, with the ChatBell service: your team answers in person, a chatbot answers, or both. You decide. Enter the key of your chat under Settings → ChatBell.
 * Version:           1.2.3
 * Requires at least: 5.0
 * Requires PHP:      7.2
 * Author:            ChatBell
 * Author URI:        https://chatbell.io
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       iweb4u-human-live-chat
 * Domain Path:       /languages
 */

if (!defined('ABSPATH')) {
    exit;
}

define('CHATBELL_WP_VERSION', '1.2.3');
define('CHATBELL_WP_SCRIPT', 'https://webcheck-pro.ch/chat.js');

/**
 * Texts of the settings page: a language pack from WordPress.org comes first, otherwise the files in /languages are used.
 * One file serves all variants of a language (de_CH, de_AT, es_MX …); Portuguese has one for Portugal and one for Brazil.
 */
function chatbell_wp_load_texts()
{
    $locale = function_exists('determine_locale') ? determine_locale() : get_locale();
    if (file_exists(WP_LANG_DIR . '/plugins/iweb4u-human-live-chat-' . $locale . '.mo')) {
        return;
    }
    $lang = $locale === 'pt_BR' ? 'pt_BR' : substr((string) $locale, 0, 2);
    if (in_array($lang, array('de', 'fr', 'it', 'es', 'pt', 'pt_BR', 'ru'), true)) {
        load_textdomain('iweb4u-human-live-chat', plugin_dir_path(__FILE__) . 'languages/iweb4u-human-live-chat-' . $lang . '.mo');
    }
}
add_action('init', 'chatbell_wp_load_texts');

/** Sign-up page on chatbell.io in the language of the site; ?quelle=wordpress marks where the visitor came from. */
function chatbell_wp_trial_url()
{
    $lang = strpos((string) get_locale(), 'de') === 0 ? 'de' : 'en';
    return 'https://chatbell.io/' . $lang . '/?quelle=wordpress#start';
}

/** The key is 24 lowercase hex characters. A pasted line of code is accepted; anything else is stored as empty. */
function chatbell_wp_sanitize_key($value)
{
    $value = trim((string) $value);
    if (preg_match('/data-id=["\']?([0-9a-f]{24})/i', $value, $m)) {
        $value = $m[1];
    }
    $value = strtolower($value);
    return preg_match('/^[0-9a-f]{24}$/', $value) ? $value : '';
}

function chatbell_wp_key()
{
    return chatbell_wp_sanitize_key(get_option('chatbell_key', ''));
}

function chatbell_wp_register()
{
    register_setting('chatbell', 'chatbell_key', array(
        'type'              => 'string',
        'sanitize_callback' => 'chatbell_wp_sanitize_key',
        'default'           => '',
    ));
}
add_action('admin_init', 'chatbell_wp_register');

function chatbell_wp_menu()
{
    add_options_page('ChatBell', 'ChatBell', 'manage_options', 'chatbell', 'chatbell_wp_page');
}
add_action('admin_menu', 'chatbell_wp_menu');

function chatbell_wp_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    $key = chatbell_wp_key();
    ?>
    <div class="wrap">
        <h1>ChatBell</h1>
        <form method="post" action="options.php">
            <?php settings_fields('chatbell'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="chatbell_key"><?php echo esc_html(__('Key of your chat', 'iweb4u-human-live-chat')); ?></label></th>
                    <td>
                        <input type="text" id="chatbell_key" name="chatbell_key" value="<?php echo esc_attr($key); ?>" class="regular-text code" autocomplete="off" spellcheck="false">
                        <p class="description"><?php echo esc_html(__('You find the key in your ChatBell account under “Account and team” → “Install” (for a chat set up by a web agency: in the agency panel on the page “ChatBell”, “Set up” → “Install”). You can also paste the whole line of code; the key is taken from it.', 'iweb4u-human-live-chat')); ?></p>
                        <p class="description"><strong><?php echo esc_html($key !== '' ? __('The chat window is shown on your website.', 'iweb4u-human-live-chat') : __('No valid key yet: the chat window is not shown.', 'iweb4u-human-live-chat')); ?></strong> <?php echo esc_html(__('The chat only runs on the websites entered for this chat.', 'iweb4u-human-live-chat')); ?></p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        <?php if ($key === '') : ?>
            <div class="card" style="max-width: 640px;">
                <h2 class="title"><?php echo esc_html(__('No account yet?', 'iweb4u-human-live-chat')); ?></h2>
                <p><?php echo esc_html(__('ChatBell is a paid service: 29 a month in CHF, EUR or USD, plus VAT where applicable. The first month is free. Your team answers, and if you like a chatbot does too, at no extra cost.', 'iweb4u-human-live-chat')); ?></p>
                <p><a class="button button-primary" href="<?php echo esc_url(chatbell_wp_trial_url()); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(__('Try free for 30 days', 'iweb4u-human-live-chat')); ?></a></p>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * The one script that loads the chat, enqueued in the footer. Nothing is loaded without a valid key, and never in the
 * admin area. The script is part of the ChatBell service (see "External services" in readme.txt).
 */
function chatbell_wp_enqueue()
{
    if (chatbell_wp_key() === '' || is_admin()) {
        return;
    }
    // WordPress 6.3+ takes an array (async, footer); older versions read it as "in footer" = true.
    wp_enqueue_script('chatbell', CHATBELL_WP_SCRIPT, array(), CHATBELL_WP_VERSION, array('in_footer' => true, 'strategy' => 'async'));
}
add_action('wp_enqueue_scripts', 'chatbell_wp_enqueue');

/** The chat script needs the key as data-id (and async on WordPress before 6.3). */
function chatbell_wp_script_tag($tag, $handle, $src)
{
    if ($handle !== 'chatbell') {
        return $tag;
    }
    $key = chatbell_wp_key();
    if ($key === '') {
        return '';
    }
    $extra = ' data-id="' . esc_attr($key) . '"';
    if (strpos($tag, ' async') === false) {
        $extra .= ' async';
    }
    return preg_replace('/<script\b/', '<script' . $extra, $tag, 1);
}
add_filter('script_loader_tag', 'chatbell_wp_script_tag', 10, 3);

function chatbell_wp_links($links)
{
    array_unshift($links, '<a href="' . esc_url(admin_url('options-general.php?page=chatbell')) . '">' . esc_html(__('Settings', 'iweb4u-human-live-chat')) . '</a>');
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'chatbell_wp_links');
