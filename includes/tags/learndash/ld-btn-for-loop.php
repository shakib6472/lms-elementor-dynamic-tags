<?php
namespace Kibworks_Dynamic_Tags\Tags\LearnDash;

use Kibworks_Dynamic_Tags\Base\Tag_Base;
use Kibworks_Dynamic_Tags\Integrations\LearnDash;

if (!defined('ABSPATH')) {
    exit;
}

class LD_Btn_For_Loop_Tag extends Tag_Base
{

    public function get_name()
    {
        return 'kbw_dt_btn_for_loop';
    }

    public function get_title()
    {
        return __('CTA Button Text', 'kibworks-dynamic-tags-for-learndash');
    }

    public function render()
    {
        $course_id = $this->get_course_id();

        if (!$course_id) {
            return;
        }

        if (is_user_logged_in() && LearnDash::user_has_access($course_id, get_current_user_id())) {
            echo esc_html__('Start Learning', 'kibworks-dynamic-tags-for-learndash');
        } else {
            echo esc_html__('Enroll Now', 'kibworks-dynamic-tags-for-learndash');
        }
    }
}
