<?php
namespace LMS_EDT\Tags\LearnDash;

use LMS_EDT\Base\Tag_Base;
use LMS_EDT\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_Btn_For_Loop_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'lms_ld_btn_for_loop';
    }

    public function get_title()
    {
        return __('CTA Button Text', 'lms-elementor-dynamic-tags');
    }

    public function render()
    {
        $course_id = $this->get_course_id();

        if (!$course_id) {
            return;
        }

        if (is_user_logged_in() && LearnDash::user_has_access($course_id, get_current_user_id())) {
            echo esc_html__('Start Learning', 'lms-elementor-dynamic-tags');
        } else {
            echo esc_html__('Enroll Now', 'lms-elementor-dynamic-tags');
        }
    }
}
