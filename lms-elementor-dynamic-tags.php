<?php
/**
 * Plugin Name:       Learndash Elementor Dynamic Tags
 * Plugin URI:        https://github.com/shakib6472/lms-elementor-dynamic-tags
 * Description:       Adds dynamic metadata tags for LearnDash to Elementor.
 * Version:           1.0.0
 * Requires at least: 5.2
 * Requires PHP:      7.2 
 * Author:            Shakib Shown
 * Author URI:        https://github.com/shakib6472/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       learndash-elementor-dynamic-tags
 * Domain Path:       /languages
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

final class LMS_Elementor_Dynamic_Tags
{

    public function __construct()
    {
        register_activation_hook(__FILE__, [$this, 'activate']);
        register_deactivation_hook(__FILE__, [$this, 'deactivate']);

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
        add_action('init', [$this, 'lms_elementor_learnDash']);
    }

    public function activate()
    {

        flush_rewrite_rules();

    }

    public function deactivate()
    {
        flush_rewrite_rules();
    }

    public function admin_notice_missing_dependencies()
    {
        if (!class_exists('SFWD_LMS')) {
            echo '<div class="notice notice-error"><p><strong>LMS Elementor Dynamic Tags</strong> requires <a href="https://www.learndash.com/" target="_blank">LearnDash</a> to be installed and active.</p></div>';
        }
        if (!defined('ELEMENTOR_VERSION')) {
            echo '<div class="notice notice-error"><p><strong>LMS Elementor Dynamic Tags</strong> requires <a href="https://wordpress.org/plugins/elementor/" target="_blank">Elementor</a> to be installed and active.</p></div>';
        }
        if (!defined('ELEMENTOR_PRO_VERSION')) {
            echo '<div class="notice notice-error"><p><strong>LMS Elementor Dynamic Tags</strong> requires <a href="https://elementor.com/pro/" target="_blank">Elementor Pro</a> to be installed and active.</p></div>';
        }
    }

    public function init_tags($dynamic_tags)
    {
        require_once __DIR__ . '/includes/base/class-tag-base.php';
        require_once __DIR__ . '/includes/class-tag-manager.php';
        new \LMS_EDT\Tag_Manager($dynamic_tags);
    }

    /**
     * Helper Function For LearnDash
     */

    public function lms_elementor_learnDash()
    {
        if (class_exists('SFWD_LMS')) {
            require_once __DIR__ . '/includes/plugin/learndash/helpers.php';
        }
    }

}

new LMS_Elementor_Dynamic_Tags();