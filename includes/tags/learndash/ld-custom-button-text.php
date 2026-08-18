<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Course Grid custom button text, falling back to the access-aware default so a
 * button never renders blank on courses that leave the field empty.
 */
class LD_Custom_Button_Text_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_custom_button_text';
    }

    public function get_title()
    {
        return __('Custom Button Text', 'lms-elementor-dynamic-tags');
    }

    public function render()
    {
        $course_id = $this->get_course_id();

        if (!$course_id) {
            return;
        }

        $text = LearnDash::get_grid_field($course_id, 'button_text');

        if ('' !== $text) {
            echo esc_html($text);
            return;
        }

        if (is_user_logged_in() && LearnDash::user_has_access($course_id, get_current_user_id())) {
            echo esc_html__('Start Learning', 'lms-elementor-dynamic-tags');
            return;
        }

        echo esc_html__('Enroll Now', 'lms-elementor-dynamic-tags');
    }
}
