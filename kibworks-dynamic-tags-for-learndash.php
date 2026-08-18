<?php
/**
 * Plugin Name:       Kibworks Dynamic Tags for LearnDash
 * Plugin URI:        https://github.com/shakib6472/kibworks-dynamic-tags-for-learndash
 * Description:       Adds LearnDash course, progress and step data to Elementor as dynamic tags.
 * Version:           1.0.0
 * Requires at least: 6.0
 * Requires PHP:      7.2
 * Requires Plugins:  elementor
 * Author:            Shakib Shown
 * Author URI:        https://github.com/shakib6472/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       kibworks-dynamic-tags-for-learndash
 * Domain Path:       /languages
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

final class Kibworks_Dynamic_Tags_Plugin
{

    public function __construct()
    {
        /**
         * Dependencies must be checked on `plugins_loaded`, not here.
         * LearnDash only defines SFWD_LMS on `plugins_loaded` (priority 0), which runs
         * after every plugin file has been included - so checking it at include time
         * would always fail and the tags would never be registered.
         */
        add_action('plugins_loaded', [$this, 'boot']);
    }

    /**
     * If LearnDash & Elementor are active, initialize the plugin's dynamic tags.
     * Otherwise show an admin notice about the missing dependencies.
     */
    public function boot()
    {
        if (!class_exists('SFWD_LMS') || !defined('ELEMENTOR_VERSION') || !defined('ELEMENTOR_PRO_VERSION')) {
            add_action('admin_notices', [$this, 'admin_notice_missing_dependencies']);
            return;
        }
        add_action('elementor/dynamic_tags/register', [$this, 'init_tags']);
    }

    public function admin_notice_missing_dependencies()
    {
        if (!current_user_can('activate_plugins')) {
            return;
        }

        $missing = [];

        if (!class_exists('SFWD_LMS')) {
            $missing['LearnDash'] = 'https://www.learndash.com/';
        }

        if (!defined('ELEMENTOR_VERSION')) {
            $missing['Elementor'] = 'https://wordpress.org/plugins/elementor/';
        }

        if (!defined('ELEMENTOR_PRO_VERSION')) {
            $missing['Elementor Pro'] = 'https://elementor.com/pro/';
        }

        foreach ($missing as $name => $url) {
            printf(
                '<div class="notice notice-error"><p>%s</p></div>',
                sprintf(
                    /* translators: 1: plugin name of this plugin, 2: link to the required plugin. */
                    esc_html__('%1$s requires %2$s to be installed and active.', 'kibworks-dynamic-tags-for-learndash'),
                    '<strong>' . esc_html__('Kibworks Dynamic Tags for LearnDash', 'kibworks-dynamic-tags-for-learndash') . '</strong>',
                    '<a href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer">' . esc_html($name) . '</a>'
                )
            );
        }
    }

    public function init_tags($dynamic_tags)
    {
        require_once __DIR__ . '/includes/base/class-tag-base.php';
        require_once __DIR__ . '/includes/class-tag-manager.php';
        new \Kibworks_Dynamic_Tags\Tag_Manager($dynamic_tags);
    }
}

new Kibworks_Dynamic_Tags_Plugin();