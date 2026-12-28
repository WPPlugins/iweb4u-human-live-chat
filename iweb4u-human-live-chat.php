<?php
/**
 * Plugin Name:       iweb4u Human Live Chat
 * Plugin URI:        https://chatbell.io/en/wordpress/
 * Description:       Live chat answered by real people, with the ChatBell service: visitors write, your phone rings, you or your team answer. Enter the key of your chat under Settings → ChatBell.
 * Version:           1.1.4
 * Requires at least: 5.0
 * Requires PHP:      7.2
 * Author:            ChatBell
 * Author URI:        https://chatbell.io
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       iweb4u-human-live-chat
 */

if (!defined('ABSPATH')) {
    exit;
}

define('CHATBELL_WP_VERSION', '1.1.4');
define('CHATBELL_WP_SCRIPT', 'https://webcheck-pro.ch/chat.js');

/** German admin texts when the site runs in German, English otherwise. */
function chatbell_wp_text($key)
{
    $de = strpos((string) get_locale(), 'de') === 0;
    $t = array(
        'title'    => array('ChatBell', 'ChatBell'),
        'key'      => array('Key of your chat', 'Schlüssel Ihres Chats'),
        'help'     => array(
            'You find the key in your ChatBell account under “Account and team” → “Install” (for a chat set up by a web agency: in the agency panel on the page “ChatBell”, “Set up” → “Install”). You can also paste the whole line of code; the key is taken from it.',
            'Den Schlüssel finden Sie in Ihrem ChatBell-Konto unter «Konto und Team» → «Einbauen» (bei einem Chat, den eine Web-Agentur eingerichtet hat: im Agentur-Panel auf der Seite «ChatBell» unter «Einrichten» → «Einbauen»). Sie können auch die ganze Code-Zeile einfügen; der Schlüssel wird herausgelesen.',
        ),
        'on'       => array('The chat window is shown on your website.', 'Das Chat-Fenster wird auf Ihrer Website angezeigt.'),
        'off'      => array('No valid key yet: the chat window is not shown.', 'Noch kein gültiger Schlüssel: Das Chat-Fenster wird nicht angezeigt.'),
        'domain'   => array(
            'The chat only runs on the websites entered for this chat.',
            'Der Chat läuft nur auf den Websites, die beim Chat eingetragen sind.',
        ),
        'settings' => array('Settings', 'Einstellungen'),
        'noaccount' => array('No account yet?', 'Noch kein Konto?'),
        'trial'    => array('Try free for 30 days', '30 Tage kostenlos testen'),
        'trialnote' => array(
            'ChatBell is a paid service (29 a month, plus VAT where applicable). The first month is free; people from your team answer.',
            'ChatBell ist ein bezahlter Dienst (29 pro Monat, zuzüglich MWST, wo sie anfällt). Der erste Monat ist kostenlos; es antworten Menschen aus Ihrem Team.',
        ),
    );
    return isset($t[$key]) ? $t[$key][$de ? 1 : 0] : '';
}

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
        <h1><?php echo esc_html(chatbell_wp_text('title')); ?></h1>
        <form method="post" action="options.php">
            <?php settings_fields('chatbell'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="chatbell_key"><?php echo esc_html(chatbell_wp_text('key')); ?></label></th>
                    <td>
                        <input type="text" id="chatbell_key" name="chatbell_key" value="<?php echo esc_attr($key); ?>" class="regular-text code" autocomplete="off" spellcheck="false">
                        <p class="description"><?php echo esc_html(chatbell_wp_text('help')); ?></p>
                        <p class="description"><strong><?php echo esc_html(chatbell_wp_text($key !== '' ? 'on' : 'off')); ?></strong> <?php echo esc_html(chatbell_wp_text('domain')); ?></p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
        <?php if ($key === '') : ?>
            <div class="card" style="max-width: 640px;">
                <h2 class="title"><?php echo esc_html(chatbell_wp_text('noaccount')); ?></h2>
                <p><?php echo esc_html(chatbell_wp_text('trialnote')); ?></p>
                <p><a class="button button-primary" href="<?php echo esc_url(chatbell_wp_trial_url()); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(chatbell_wp_text('trial')); ?></a></p>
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
    array_unshift($links, '<a href="' . esc_url(admin_url('options-general.php?page=chatbell')) . '">' . esc_html(chatbell_wp_text('settings')) . '</a>');
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'chatbell_wp_links');
