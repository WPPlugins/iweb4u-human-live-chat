<?php
// Runs when the plugin is deleted in WordPress: remove the stored key.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}
delete_option('chatbell_key');
