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

    public function get_group()
    {
        return 'lms-learndash';
    }

    public function render()
    {
        $course_id = get_the_ID();
        if (is_user_logged_in()) {
            $user_id = get_current_user_id();
            if (function_exists('sfwd_lms_has_access') && sfwd_lms_has_access($course_id, $user_id)) {
                echo 'Start Learning';

            } else {
                echo 'Enroll Now';
            }
        } else {
            echo 'Enroll Now';
        }
    }


}