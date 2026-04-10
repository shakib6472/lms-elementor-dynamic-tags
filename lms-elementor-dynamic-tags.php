<?php
/**
 * Plugin Name:       LMS Elementor Dynamic Tags
 * Plugin URI:        https://github.com/shakib6472/lms-elementor-dynamic-tags
 * Description:       Adds dynamic metadata tags for LearnDash and TutorLMS to Elementor.
 * Version:           1.0.0
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Shakib Shown
 * Author URI:        https://github.com/shakib6472/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       lms-elementor-dynamic-tags
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

final class LMS_Elementor_Dynamic_Tags {

    public function __construct() {
        register_activation_hook( __FILE__, [ $this, 'activate' ] );
        register_deactivation_hook( __FILE__, [ $this, 'deactivate' ] );
        add_action( 'elementor/dynamic_tags/register', [ $this, 'init_tags' ] );
        add_action( 'init', [ $this, 'lms_elementor_learnDash' ] );
    }

    public function activate() {
        if ( ! did_action( 'elementor/loaded' ) ) {
            deactivate_plugins( plugin_basename( __FILE__ ) );
            wp_die( __( 'Please install and activate Elementor before activating this plugin.', 'lms-elementor-dynamic-tags' ) );
        }
        flush_rewrite_rules();
    }

    public function deactivate() {
        flush_rewrite_rules();
    }

    public function init_tags( $dynamic_tags ) {
        require_once __DIR__ . '/includes/base/class-tag-base.php';
        require_once __DIR__ . '/includes/class-tag-manager.php';
        new \LMS_EDT\Tag_Manager( $dynamic_tags );
    }

    /**
     * Helper Function For LearnDash
     */

    public function lms_elementor_learnDash(){
        if ( class_exists( 'SFWD_LMS' ) ) {
            require_once __DIR__ . '/includes/plugin/learndash/helpers.php';
        }
    }
     
}

new LMS_Elementor_Dynamic_Tags();